<?php
/**
 * Medimo ERP accounting endpoints.
 *
 * @copyright 2026 Medimo
 * @license   https://www.gnu.org/licenses/gpl-3.0.html GPL-3.0-or-later
 */

use Luracast\Restler\RestException;

/**
 * API class for Medimo accounting operations.
 *
 * @access protected
 * @class DolibarrApiAccess {@requires user}
 */
class MedimoApi extends DolibarrApi
{
    /** @var BookKeeping */
    public $bookkeeping;

    /** @var AccountingAccount */
    public $accountingaccount;

    /** @var AccountingJournal */
    public $accountingjournal;

    /**
     * Constructor.
     */
    public function __construct()
    {
        global $db;

        $this->db = $db;

        require_once DOL_DOCUMENT_ROOT.'/accountancy/class/bookkeeping.class.php';
        require_once DOL_DOCUMENT_ROOT.'/accountancy/class/accountingaccount.class.php';
        require_once DOL_DOCUMENT_ROOT.'/accountancy/class/accountingjournal.class.php';

        $this->bookkeeping = new BookKeeping($this->db);
        $this->accountingaccount = new AccountingAccount($this->db);
        $this->accountingjournal = new AccountingJournal($this->db);
    }

    /**
     * Check that accounting is enabled and the user can read ledger entries.
     *
     * @return void
     * @throws RestException
     */
    private function checkReadAccess()
    {
        if (!isModEnabled('accounting')) {
            throw new RestException(503, 'Accounting module is disabled');
        }
        if (!DolibarrApiAccess::$user->hasRight('accounting', 'mouvements', 'lire')) {
            throw new RestException(403, 'No permission to read accounting entries');
        }
    }

    /**
     * Check that the user can create or edit ledger entries.
     *
     * @return void
     * @throws RestException
     */
    private function checkWriteAccess()
    {
        $this->checkReadAccess();
        if (!DolibarrApiAccess::$user->hasRight('accounting', 'mouvements', 'creer')) {
            throw new RestException(403, 'No permission to create or edit accounting entries');
        }
    }

    /**
     * Convert and validate a YYYY-MM-DD date.
     *
     * @param string $date Date
     * @return int
     * @throws RestException
     */
    private function parseDate($date)
    {
        if (!is_string($date) || !preg_match('/^(\d{4})-(\d{2})-(\d{2})$/', $date, $matches)) {
            throw new RestException(400, 'doc_date must use YYYY-MM-DD format');
        }

        $year = (int) $matches[1];
        $month = (int) $matches[2];
        $day = (int) $matches[3];

        if (!checkdate($month, $day, $year)) {
            throw new RestException(400, 'Invalid doc_date');
        }

        return dol_mktime(0, 0, 0, $month, $day, $year);
    }

    /**
     * Validate an account number and return its Dolibarr account object.
     *
     * @param string $number Account number
     * @return AccountingAccount
     * @throws RestException
     */
    private function getActiveAccount($number)
    {
        if (!is_string($number) || trim($number) === '') {
            throw new RestException(400, 'Each line requires account_number');
        }

        $account = new AccountingAccount($this->db);
        $result = $account->fetch(0, trim($number), true);

        if ($result <= 0 || (int) $account->active !== 1) {
            throw new RestException(400, 'Accounting account not found or inactive: '.dol_escape_htmltag($number));
        }

        return $account;
    }

    /**
     * Validate the journal code and return its Dolibarr journal object.
     *
     * @param string $code Journal code
     * @return AccountingJournal
     * @throws RestException
     */
    private function getActiveJournal($code)
    {
        if (!is_string($code) || trim($code) === '') {
            throw new RestException(400, 'code_journal is required');
        }

        $journal = new AccountingJournal($this->db);
        $result = $journal->fetch(0, trim($code));

        if ($result <= 0 || (int) $journal->active !== 1) {
            throw new RestException(400, 'Accounting journal not found or inactive');
        }

        return $journal;
    }

    /**
     * Validate a debit/credit pair.
     *
     * @param mixed $debit Debit
     * @param mixed $credit Credit
     * @return array
     * @throws RestException
     */
    private function validateAmounts($debit, $credit)
    {
        if (!is_numeric($debit) || !is_numeric($credit)) {
            throw new RestException(400, 'debit and credit must be numeric');
        }

        $debit = (float) price2num($debit, 'MT');
        $credit = (float) price2num($credit, 'MT');

        if ($debit < 0 || $credit < 0 || (($debit > 0) === ($credit > 0))) {
            throw new RestException(400, 'Each line must contain either a positive debit or a positive credit');
        }

        return array($debit, $credit);
    }

    /**
     * Format a ledger line for API output.
     *
     * @param BookKeepingLine|BookKeeping $line Ledger line
     * @return array
     */
    private function formatLine($line)
    {
        return array(
            'id' => (int) $line->id,
            'doc_date' => !empty($line->doc_date) ? dol_print_date($line->doc_date, '%Y-%m-%d') : null,
            'doc_type' => $line->doc_type,
            'doc_ref' => $line->doc_ref,
            'piece_num' => (int) $line->piece_num,
            'ref' => $line->ref,
            'code_journal' => $line->code_journal,
            'journal_label' => $line->journal_label,
            'account_number' => $line->numero_compte,
            'account_label' => $line->label_compte,
            'subledger_account' => $line->subledger_account,
            'subledger_label' => $line->subledger_label,
            'label_operation' => $line->label_operation,
            'debit' => (float) $line->debit,
            'credit' => (float) $line->credit,
            'thirdparty_code' => $line->thirdparty_code
        );
    }

    /**
     * List ledger entries.
     *
     * @param string $date_from Start date YYYY-MM-DD
     * @param string $date_to End date YYYY-MM-DD
     * @param string $journal Journal code
     * @param string $account Account number
     * @param int $limit Maximum rows (1-200)
     * @param int $page Page number, starting at 0
     *
     * @url GET /entries
     *
     * @return array
     * @throws RestException
     */
    public function getEntries($date_from = '', $date_to = '', $journal = '', $account = '', $limit = 100, $page = 0)
    {
        $this->checkReadAccess();

        $limit = max(1, min(200, (int) $limit));
        $page = max(0, (int) $page);
        $filter = array();

        if ($date_from !== '') {
            $filter['t.doc_date>='] = $this->parseDate($date_from);
        }
        if ($date_to !== '') {
            $filter['t.doc_date<='] = dol_get_last_hour($this->parseDate($date_to));
        }
        if ($journal !== '') {
            $filter['t.code_journal'] = $journal;
        }
        if ($account !== '') {
            $filter['t.numero_compte'] = $account;
        }

        $count = $this->bookkeeping->fetchAll('ASC', 't.doc_date, t.piece_num, t.rowid', $limit, $page * $limit, $filter);

        if ($count < 0) {
            throw new RestException(500, $this->bookkeeping->errorsToString());
        }

        $entries = array();
        foreach ($this->bookkeeping->lines as $line) {
            $entries[] = $this->formatLine($line);
        }

        return array(
            'total_returned' => count($entries),
            'limit' => $limit,
            'page' => $page,
            'entries' => $entries
        );
    }

    /**
     * Get one ledger line by row ID.
     *
     * @param int $id Ledger line ID
     *
     * @url GET /entries/@id
     *
     * @return array
     * @throws RestException
     */
    public function getEntry($id)
    {
        $this->checkReadAccess();

        $result = $this->bookkeeping->fetch((int) $id);
        if ($result <= 0) {
            throw new RestException($result < 0 ? 500 : 404, $result < 0 ? $this->bookkeeping->errorsToString() : 'Ledger entry not found');
        }

        return $this->formatLine($this->bookkeeping);
    }

    /**
     * Create a balanced multi-line manual ledger document.
     *
     * @param array $request_data Document data
     *
     * @url POST /documents
     *
     * @return array
     * @throws RestException
     */
    public function createDocument($request_data)
    {
        global $conf;

        $this->checkWriteAccess();

        if (is_object($request_data)) {
            $request_data = get_object_vars($request_data);
        }
        if (!is_array($request_data) || empty($request_data['lines']) || !is_array($request_data['lines'])) {
            throw new RestException(400, 'Request must contain a lines array');
        }
        if (count($request_data['lines']) < 2 || count($request_data['lines']) > 100) {
            throw new RestException(400, 'A document must contain between 2 and 100 lines');
        }

        $docDate = $this->parseDate(isset($request_data['doc_date']) ? $request_data['doc_date'] : '');
        $docRef = isset($request_data['doc_ref']) ? trim((string) $request_data['doc_ref']) : '';
        $operationLabel = isset($request_data['label_operation']) ? trim((string) $request_data['label_operation']) : '';
        if ($docRef === '' || $operationLabel === '') {
            throw new RestException(400, 'doc_ref and label_operation are required');
        }

        $journal = $this->getActiveJournal(isset($request_data['code_journal']) ? $request_data['code_journal'] : '');
        $lines = array();
        $totalDebit = 0.0;
        $totalCredit = 0.0;

        foreach ($request_data['lines'] as $index => $input) {
            if (is_object($input)) {
                $input = get_object_vars($input);
            }
            if (!is_array($input)) {
                throw new RestException(400, 'Invalid line at index '.$index);
            }

            $accountNumber = isset($input['account_number']) ? trim((string) $input['account_number']) : '';
            $account = $this->getActiveAccount($accountNumber);
            list($debit, $credit) = $this->validateAmounts(
                isset($input['debit']) ? $input['debit'] : null,
                isset($input['credit']) ? $input['credit'] : null
            );

            $subledger = isset($input['subledger_account']) ? trim((string) $input['subledger_account']) : '';
            $subledgerLabel = isset($input['subledger_label']) ? trim((string) $input['subledger_label']) : '';
            if ($subledger !== '') {
                $this->getActiveAccount($subledger);
            }

            $lines[] = array(
                'account_number' => $accountNumber,
                'account_label' => $account->label,
                'subledger_account' => $subledger,
                'subledger_label' => $subledgerLabel,
                'debit' => $debit,
                'credit' => $credit
            );
            $totalDebit += $debit;
            $totalCredit += $credit;
        }

        if (price2num($totalDebit, 'MT') != price2num($totalCredit, 'MT')) {
            throw new RestException(400, 'Document is not balanced');
        }

        $this->db->begin();
        try {
            // Follow Dolibarr's native manual-entry workflow: stage the document
            // in the temporary ledger, then validate/transfer it atomically.
            $header = new BookKeeping($this->db);
            $header->doc_date = $docDate;
            $header->doc_type = 'manual';
            $header->doc_ref = $docRef;
            $header->fk_doc = 0;
            $header->fk_docdet = 0;
            $header->label_compte = '';
            $header->label_operation = $operationLabel;
            $header->debit = 0;
            $header->credit = 0;
            $header->montant = 0;
            $header->amount = 0;
            $header->code_journal = $journal->code;
            $header->journal_label = $journal->label;
            $header->piece_num = $this->bookkeeping->getNextNumMvt('_tmp');
            $header->entity = $conf->entity;

            if ((int) $header->piece_num <= 0) {
                throw new RestException(500, 'Unable to allocate a temporary document number');
            }

            $docNumber = $header->getNextNumRef();
            if (!is_string($docNumber) || $docNumber === '' || dol_strlen($docNumber) > 30) {
                throw new RestException(500, 'Unable to generate a valid accounting document reference');
            }
            $header->ref = $docNumber;

            $createdHeader = $header->createStd(DolibarrApiAccess::$user, 0, '_tmp');
            if ($createdHeader < 0) {
                throw new RestException(500, $header->errorsToString());
            }

            $tempPieceNum = (int) $header->piece_num;
            foreach ($lines as $lineData) {
                $line = new BookKeeping($this->db);
                $line->doc_date = $docDate;
                $line->doc_type = 'manual';
                $line->doc_ref = $docRef;
                $line->fk_doc = 0;
                $line->fk_docdet = 0;
                $line->numero_compte = $lineData['account_number'];
                $line->label_compte = $lineData['account_label'];
                $line->subledger_account = $lineData['subledger_account'] !== '' ? $lineData['subledger_account'] : null;
                $line->subledger_label = $lineData['subledger_label'] !== '' ? $lineData['subledger_label'] : null;
                $line->label_operation = $operationLabel;
                $line->debit = $lineData['debit'];
                $line->credit = $lineData['credit'];
                $line->montant = $lineData['debit'] > 0 ? $lineData['debit'] : $lineData['credit'];
                $line->amount = $line->montant;
                $line->sens = $lineData['debit'] > 0 ? 'D' : 'C';
                $line->code_journal = $journal->code;
                $line->journal_label = $journal->label;
                $line->piece_num = $tempPieceNum;
                $line->ref = $docNumber;
                $line->entity = $conf->entity;

                $created = $line->createStd(DolibarrApiAccess::$user, 0, '_tmp');
                if ($created < 0) {
                    throw new RestException(500, $line->errorsToString());
                }
            }

            $transferred = $this->bookkeeping->transformTransaction(0, $tempPieceNum);
            if ($transferred < 0) {
                throw new RestException(500, $this->bookkeeping->errorsToString());
            }

            $pieceNum = (int) $this->bookkeeping->piece_num;
            $count = $this->bookkeeping->fetchAll('ASC', 't.rowid', 0, 0, array('t.piece_num' => $pieceNum));
            if ($count < 0) {
                throw new RestException(500, $this->bookkeeping->errorsToString());
            }

            $lineIds = array();
            foreach ($this->bookkeeping->lines as $createdLine) {
                $lineIds[] = (int) $createdLine->id;
            }
            if (count($lineIds) !== count($lines)) {
                throw new RestException(500, 'Transferred document line count does not match the request');
            }

            $this->db->commit();
        } catch (Throwable $e) {
            $this->db->rollback();
            throw $e;
        }

        return array(
            'piece_num' => $pieceNum,
            'ref' => $docNumber,
            'line_ids' => $lineIds,
            'total_debit' => $totalDebit,
            'total_credit' => $totalCredit
        );
    }

    /**
     * Update all lines of a ledger document without changing its date, journal or line count.
     *
     * @param int $piece_num Document piece number
     * @param array $request_data Updated document lines
     *
     * @url PUT /documents/@piece_num
     *
     * @return array
     * @throws RestException
     */
    public function updateDocument($piece_num, $request_data)
    {
        $this->checkWriteAccess();

        $pieceNum = (int) $piece_num;
        if ($pieceNum <= 0) {
            throw new RestException(400, 'Invalid piece_num');
        }

        if (is_object($request_data)) {
            $request_data = get_object_vars($request_data);
        }
        if (!is_array($request_data) || empty($request_data['lines']) || !is_array($request_data['lines'])) {
            throw new RestException(400, 'Request must contain the complete lines array');
        }

        $result = $this->bookkeeping->fetchAll('ASC', 't.rowid', 0, 0, array('t.piece_num' => $pieceNum));
        if ($result < 0) {
            throw new RestException(500, $this->bookkeeping->errorsToString());
        }
        if ($result === 0 || empty($this->bookkeeping->lines)) {
            throw new RestException(404, 'Ledger document not found');
        }

        $existing = array();
        foreach ($this->bookkeeping->lines as $line) {
            $existing[(int) $line->id] = $line;
        }

        $updates = array();
        $totalDebit = 0.0;
        $totalCredit = 0.0;

        foreach ($request_data['lines'] as $input) {
            if (is_object($input)) {
                $input = get_object_vars($input);
            }
            if (!is_array($input) || empty($input['id']) || !isset($existing[(int) $input['id']])) {
                throw new RestException(400, 'Every line must include a valid existing id');
            }

            $id = (int) $input['id'];
            if (isset($updates[$id])) {
                throw new RestException(400, 'Duplicate line id');
            }

            $accountNumber = isset($input['account_number']) ? trim((string) $input['account_number']) : '';
            $account = $this->getActiveAccount($accountNumber);
            list($debit, $credit) = $this->validateAmounts(
                isset($input['debit']) ? $input['debit'] : null,
                isset($input['credit']) ? $input['credit'] : null
            );

            $subledger = isset($input['subledger_account']) ? trim((string) $input['subledger_account']) : '';
            $subledgerLabel = isset($input['subledger_label']) ? trim((string) $input['subledger_label']) : '';
            if ($subledger !== '') {
                $this->getActiveAccount($subledger);
            }

            $updates[$id] = array(
                'account_number' => $accountNumber,
                'account_label' => $account->label,
                'subledger_account' => $subledger,
                'subledger_label' => $subledgerLabel,
                'label_operation' => isset($input['label_operation']) ? trim((string) $input['label_operation']) : '',
                'debit' => $debit,
                'credit' => $credit
            );
            $totalDebit += $debit;
            $totalCredit += $credit;
        }

        if (count($updates) !== count($existing)) {
            throw new RestException(400, 'All existing document lines must be supplied; adding or removing lines is not supported');
        }
        if (price2num($totalDebit, 'MT') != price2num($totalCredit, 'MT')) {
            throw new RestException(400, 'Updated document is not balanced');
        }

        $this->db->begin();
        try {
            foreach ($updates as $id => $data) {
                $line = new BookKeeping($this->db);
                $fetched = $line->fetch($id);
                if ($fetched <= 0 || (int) $line->piece_num !== $pieceNum) {
                    throw new RestException(404, 'A ledger document line could not be found');
                }

                $line->numero_compte = $data['account_number'];
                $line->label_compte = $data['account_label'];
                $line->subledger_account = $data['subledger_account'] !== '' ? $data['subledger_account'] : null;
                $line->subledger_label = $data['subledger_label'] !== '' ? $data['subledger_label'] : null;
                $line->label_operation = $data['label_operation'];
                $line->debit = $data['debit'];
                $line->credit = $data['credit'];
                $line->montant = $data['debit'] > 0 ? $data['debit'] : $data['credit'];
                $line->amount = $line->montant;
                $line->sens = $data['debit'] > 0 ? 'D' : 'C';

                $updated = $line->update(DolibarrApiAccess::$user);
                if ($updated < 0) {
                    throw new RestException(500, $line->errorsToString());
                }
            }

            $this->db->commit();
        } catch (Throwable $e) {
            $this->db->rollback();
            throw $e;
        }

        return array(
            'piece_num' => $pieceNum,
            'updated_lines' => count($updates),
            'total_debit' => $totalDebit,
            'total_credit' => $totalCredit
        );
    }
}
