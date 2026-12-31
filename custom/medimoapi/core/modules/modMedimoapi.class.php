<?php
/**
 * Medimo ERP accounting API module.
 *
 * @copyright 2026 Medimo
 * @license   https://www.gnu.org/licenses/gpl-3.0.html GPL-3.0-or-later
 */

include_once DOL_DOCUMENT_ROOT.'/core/modules/DolibarrModules.class.php';

/**
 * Module descriptor for the Medimo accounting API.
 */
class modMedimoapi extends DolibarrModules
{
    /**
     * Constructor.
     *
     * @param DoliDB $db Database handler
     */
    public function __construct($db)
    {
        $this->db = $db;
        $this->numero = 990001;
        $this->rights_class = 'medimoapi';
        $this->family = 'interface';
        $this->module_position = '90';
        $this->name = 'Medimoapi';
        $this->description = 'Medimo ERP accounting API';
        $this->version = '1.0.0';
        $this->const_name = 'MAIN_MODULE_MEDIMOAPI';
        $this->picto = 'technic';

        $this->module_parts = array();
        $this->dirs = array();
        $this->config_page_url = array();

        $this->depends = array('modApi', 'modAccounting');
        $this->requiredby = array();
        $this->conflictwith = array();
        $this->phpmin = array(7, 0);
        $this->need_dolibarr_version = array(24, 0, 0);

        $this->langfiles = array();
        $this->const = array();
        $this->tabs = array();
        $this->rights = array();
        $this->menu = array();
    }
}
