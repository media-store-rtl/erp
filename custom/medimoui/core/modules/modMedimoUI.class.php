<?php
/* Copyright (C) 2026 Media Store RTL
 * License: GPL-3.0-or-later
 */

/**
 *  Module descriptor for the Medimo visual theme.
 *
 *  This module only loads a stylesheet. It does not change Dolibarr core,
 *  database schema, business logic, or existing document templates.
 */

include_once DOL_DOCUMENT_ROOT.'/core/modules/DolibarrModules.class.php';

class modMedimoUI extends DolibarrModules
{
    /**
     * Constructor.
     *
     * @param DoliDB $db Database handler
     */
    public function __construct($db)
    {
        global $conf;

        $this->db = $db;

        $this->numero = 500001;
        $this->rights_class = 'medimoui';
        $this->family = 'other';
        $this->module_position = 500;
        $this->name = 'MedimoUI';
        $this->description = 'Independent visual improvements for the Medimo Dolibarr interface';
        $this->descriptionlong = 'Loads a separate CSS file to improve spacing, typography, forms, buttons, tables and dashboard panels. No core files or business logic are modified.';
        $this->editor_name = 'Media Store RTL';
        $this->version = '1.1.0';
        $this->const_name = 'MAIN_MODULE_MEDIMOUI';
        $this->picto = 'fa-palette';

        $this->module_parts = array(
            'css' => array('/medimoui/css/medimoui.css.php'),
            'js' => array('/medimoui/js/medimoui.js')
        );

        $this->dirs = array();
        $this->config_page_url = array();
        $this->langfiles = array();
        $this->depends = array();
        $this->requiredby = array();
        $this->conflictwith = array();
        $this->phpmin = array(7, 2);
        $this->need_dolibarr_version = array(24, 0);

        $this->rights = array();
        $this->menu = array();
        $this->tabs = array();
        $this->dictionaries = array();
        $this->boxes = array();
        $this->cronjobs = array();
        $this->const = array();
    }
}
