<?php
/* Copyright (C) 2026 Media Store RTL
 * License: GPL-3.0-or-later
 */
header('Content-Type: text/css; charset=UTF-8');
?>

/* Local system fonts only; no external font service dependency. */
/* MedimoUI — clean light interface for Dolibarr 24.
 * Presentation only. No DOM, routing, authentication or business logic changes.
 * Keep selectors restrained so native Dolibarr components remain functional.
 */
:root {
    --mm-page: #f4f7fb;
    --mm-surface: #ffffff;
    --mm-surface-soft: #f8fafc;
    --mm-ink: #172b4d;
    --mm-muted: #64748b;
    --mm-line: #e4eaf1;
    --mm-primary: #176b87;
    --mm-primary-hover: #11566e;
    --mm-accent: #14a38b;
    --mm-radius: 12px;
    --mm-shadow: 0 2px 8px rgba(15, 35, 60, .045);
    --mm-shadow-raised: 0 8px 22px rgba(15, 35, 60, .08);
}

html, body {
    min-height: 100%;
    color: var(--mm-ink);
    background: var(--mm-page);
    font-family: Tahoma, "Vazirmatn", "Segoe UI", Arial, sans-serif;
    -webkit-font-smoothing: antialiased;
}

body, button, input, select, textarea {
    font-family: "Vazirmatn", Tahoma, "Segoe UI", Arial, sans-serif;
}

#id-container, #mainbody, #id-right, #id-left {
    color: var(--mm-ink);
}

#id-container, #mainbody {
    background: transparent;
}

a {
    color: var(--mm-primary);
    text-decoration: none;
    transition: color .15s ease;
}
a:hover, a:focus {
    color: var(--mm-primary-hover);
    text-decoration: none;
}

/* Main navigation: preserve Dolibarr structure, soften its surfaces. */
#id-top, #id-top .tmenu, .tmenu, .topmenu, header.navbar {
    background: #fff;
    color: var(--mm-ink);
    border-color: var(--mm-line);
    box-shadow: 0 1px 5px rgba(15, 35, 60, .035);
}
#id-top a, .tmenu a, .topmenu a {
    color: #52657b;
}
#id-top a:hover, .tmenu a:hover, .topmenu a:hover,
#id-top a:focus, .tmenu a:focus, .topmenu a:focus {
    color: var(--mm-primary);
}
#id-left, #id-right, #id-left .menu, #id-right .menu {
    color: var(--mm-ink);
    background: #fff;
    border-color: var(--mm-line);
}
#id-left a, #id-right a {
    color: #52657b;
}
#id-left a:hover, #id-right a:hover,
#id-left a:focus, #id-right a:focus {
    color: var(--mm-primary);
    background: #f1f7fa;
}
#id-left .active > a, #id-left .selected > a {
    color: var(--mm-primary);
    background: #eaf4f7;
    border-radius: 8px;
}

/* Page headings and content panels. */
div.titre, .titre, h1, h2, h3, h4 {
    color: var(--mm-ink);
}
div.titre {
    margin-bottom: 14px;
}
div.fiche, div.fichecenter, div.fichethirdleft, div.fichethirdright,
div.fichehalfleft, div.fichehalfright, div.tabBar, div.box,
div.info-box, .ficheaddleft {
    color: var(--mm-ink);
    border-color: var(--mm-line);
    border-radius: var(--mm-radius);
}
div.tabBar {
    padding: 16px;
    background: var(--mm-surface);
    border: 1px solid var(--mm-line);
    box-shadow: var(--mm-shadow);
}
div.box, div.info-box {
    background: var(--mm-surface);
    border: 1px solid var(--mm-line);
    box-shadow: var(--mm-shadow);
}
div.tabs, ul.tabs {
    border-color: var(--mm-line);
}
div.tabs a, ul.tabs a {
    color: var(--mm-muted);
}
div.tabs a.tabactive, ul.tabs a.tabactive,
div.tabs .tabactive a, ul.tabs .tabactive a {
    color: var(--mm-primary);
    border-color: var(--mm-primary);
}

/* Tables: calm headers, clear row separation and restrained hover. */
table.liste, table.noborder, table.border, .div-table-responsive table {
    color: var(--mm-ink);
    border-color: var(--mm-line);
    background: var(--mm-surface);
}
table.liste thead th, table.noborder thead th,
table.liste tr.liste_titre, table.noborder tr.liste_titre,
tr.liste_titre, .liste_titre {
    color: #43566c;
    background: #f1f5f9;
    border-color: var(--mm-line);
    font-weight: 700;
}
table.liste td, table.noborder td, table.border td,
table.liste th, table.noborder th {
    border-color: var(--mm-line);
}
table.liste tbody tr:hover, table.noborder tbody tr:hover {
    background: #f7fbfd;
}
tr.liste_titre_filter, .liste_titre_filter,
tr.liste_titre_filter td {
    background: #f8fafc;
}

/* Forms: consistent height, readable contrast and visible keyboard focus. */
input[type="text"], input[type="password"], input[type="email"],
input[type="number"], input[type="search"], input[type="tel"],
select, textarea,
.select2-container--default .select2-selection--single,
.select2-container--default .select2-selection--multiple {
    min-height: 38px;
    color: var(--mm-ink);
    background: #fff;
    border: 1px solid #d5dee8;
    border-radius: 8px;
    box-shadow: none;
    font: inherit;
    transition: border-color .15s ease, box-shadow .15s ease;
}
textarea {
    min-height: 88px;
}
input::placeholder, textarea::placeholder {
    color: #94a3b8;
    opacity: 1;
}
input[type="text"]:focus, input[type="password"]:focus,
input[type="email"]:focus, input[type="number"]:focus,
input[type="search"]:focus, input[type="tel"]:focus,
select:focus, textarea:focus,
.select2-container--default.select2-container--focus .select2-selection--multiple,
.select2-container--default.select2-container--open .select2-selection--single {
    border-color: #69a9bb;
    outline: 0;
    box-shadow: 0 0 0 3px rgba(23, 107, 135, .11);
}
.select2-dropdown {
    color: var(--mm-ink);
    background: #fff;
    border-color: var(--mm-line);
}
.select2-container--default .select2-results__option--highlighted[aria-selected] {
    color: var(--mm-ink);
    background: #eaf4f7;
}

/* Actions: clear primary action, quiet secondary controls. */
button, input[type="submit"], input[type="button"], .button,
.butAction, .butActionRefused, .butActionDelete, .butActionNew {
    min-height: 34px;
    border-radius: 8px;
    font-family: inherit;
    transition: background-color .15s ease, border-color .15s ease, box-shadow .15s ease;
}
.butAction, .butActionNew, input[type="submit"].button {
    color: #fff;
    background: var(--mm-primary);
    border: 1px solid var(--mm-primary);
    box-shadow: 0 1px 2px rgba(15, 35, 60, .08);
    font-weight: 700;
}
.butAction:hover, .butActionNew:hover, input[type="submit"].button:hover {
    color: #fff;
    background: var(--mm-primary-hover);
    border-color: var(--mm-primary-hover);
}
.butActionRefused, .butActionDelete {
    color: #a33b43;
    background: #fff7f7;
    border-color: #f0d6d8;
}
button:focus-visible, a:focus-visible, input:focus-visible,
select:focus-visible, textarea:focus-visible {
    outline: 2px solid rgba(23, 107, 135, .55);
    outline-offset: 2px;
}

/* Statuses and feedback messages. */
div.warning, .warning, .alert-warning {
    color: #805b16;
    background: #fff8e8;
    border-color: #f0dfb6;
}
div.error, .error, .alert-danger {
    color: #963d45;
    background: #fff3f3;
    border-color: #f0d3d5;
}
div.ok, .ok, .alert-success {
    color: #176b50;
    background: #effaf5;
    border-color: #ccebdd;
}
div.warning, div.error, div.ok, .alert {
    border-radius: 9px;
}

/* Dashboard: flexible cards without forcing a new page structure. */
.opened-dash-board-wrap {
    margin: 4px 0 18px;
}
.opened-dash-board-wrap .box-flex-container {
    display: flex;
    flex-wrap: wrap;
    align-items: stretch;
    gap: 12px;
}
.opened-dash-board-wrap .box-flex-item:not(.filler) {
    flex: 1 1 230px;
    min-width: 210px;
    max-width: 100%;
}
.opened-dash-board-wrap .box-flex-item-with-margin {
    height: calc(100% - 4px);
    margin: 0 0 4px;
}
.opened-dash-board-wrap .info-box {
    display: flex;
    min-height: 116px;
    height: 100%;
    overflow: hidden;
    background: var(--mm-surface);
    border: 1px solid var(--mm-line);
    border-radius: 12px;
    box-shadow: var(--mm-shadow);
    transition: box-shadow .15s ease, transform .15s ease;
}
.opened-dash-board-wrap .info-box:hover {
    transform: translateY(-1px);
    box-shadow: var(--mm-shadow-raised);
}
.opened-dash-board-wrap .info-box-icon {
    display: flex;
    align-items: center;
    justify-content: center;
    flex: 0 0 54px;
    color: var(--mm-primary);
    background: #edf5f7;
}
.opened-dash-board-wrap .info-box-content {
    flex: 1 1 auto;
    min-width: 0;
    padding: 13px 14px;
}
.opened-dash-board-wrap .info-box-title {
    margin: 0 0 8px;
    color: var(--mm-ink);
    font-size: 14px;
    font-weight: 700;
}
.opened-dash-board-wrap .info-box-line {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    padding-top: 6px;
    border-top: 1px solid #eef2f6;
}
.opened-dash-board-wrap .info-box-line-text {
    color: var(--mm-muted);
}
.opened-dash-board-wrap .info-box-text-a {
    color: var(--mm-ink);
}
.opened-dash-board-wrap .info-box-text-a:hover {
    color: var(--mm-primary);
}
#boxhalfleft > .box, #boxhalfright > .box,
#boxhalfleft .box, #boxhalfright .box {
    min-width: 0;
    margin-bottom: 14px;
    padding: 14px;
    background: var(--mm-surface);
    border: 1px solid var(--mm-line);
    border-radius: 12px;
    box-shadow: var(--mm-shadow);
}

/* Login: simple, focused card; Dolibarr's native form remains untouched. */
body.bodylogin {
    min-height: 100vh;
    background: #f1f5f9;
}
body.bodylogin .login_center {
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    box-sizing: border-box;
    padding: 28px 18px;
    background:
        radial-gradient(circle at 12% 12%, rgba(20, 163, 139, .08), transparent 30%),
        radial-gradient(circle at 88% 88%, rgba(23, 107, 135, .08), transparent 32%),
        #f1f5f9;
}
body.bodylogin .login_center::before {
    display: none;
}
body.bodylogin .login_vertical_align {
    position: relative;
    width: min(100%, 430px);
    box-sizing: border-box;
    margin: 0;
    padding: 34px 32px;
    color: var(--mm-ink);
    background: #fff;
    border: 1px solid var(--mm-line);
    border-radius: 16px;
    box-shadow: 0 16px 42px rgba(15, 35, 60, .10);
}
body.bodylogin .login_table_title {
    margin: 0 0 22px;
    color: var(--mm-ink);
    font-size: 22px;
    font-weight: 800;
}
body.bodylogin .tdinputlogin {
    display: flex;
    align-items: center;
    min-height: 50px;
    padding: 0 12px;
    background: #fff;
    border: 1px solid #d5dee8;
    border-radius: 9px;
}
body.bodylogin .tdinputlogin:focus-within {
    border-color: #69a9bb;
    box-shadow: 0 0 0 3px rgba(23, 107, 135, .11);
}
body.bodylogin .tdinputlogin input {
    width: 100%;
    min-width: 0;
    height: 44px;
    color: var(--mm-ink);
    background: transparent;
    border: 0;
    box-shadow: none;
    font: inherit;
}
body.bodylogin .butActionLogin {
    width: 100%;
    min-height: 48px;
    color: #fff;
    background: var(--mm-primary);
    border: 1px solid var(--mm-primary);
    border-radius: 9px;
    font: 700 15px Tahoma, "Vazirmatn", sans-serif;
    box-shadow: none;
}
body.bodylogin .butActionLogin:hover {
    color: #fff;
    background: var(--mm-primary-hover);
}
body.bodylogin .alogin {
    color: var(--mm-primary);
}

/* Responsive behaviour: retain native table scrolling and stack dashboard cards. */
@media (max-width: 900px) {
    div.tabBar {
        padding: 12px;
    }
    .opened-dash-board-wrap .box-flex-item:not(.filler) {
        flex: 1 1 46%;
        min-width: 0;
    }
}
@media (max-width: 600px) {
    body.bodylogin .login_center {
        padding: 14px;
    }
    body.bodylogin .login_vertical_align {
        padding: 28px 20px;
        border-radius: 13px;
    }
    .opened-dash-board-wrap .box-flex-container {
        gap: 9px;
    }
    .opened-dash-board-wrap .box-flex-item:not(.filler) {
        flex: 1 1 100%;
    }
    .div-table-responsive {
        max-width: 100%;
        overflow-x: auto;
    }
    div.tabBar {
        padding: 9px;
    }
}


/* -------------------------------------------------------------------------
   MedimoUI visual design: preserve Dolibarr behavior and native navigation.
   Visual-only styling for native Dolibarr markup.
   ------------------------------------------------------------------------- */
body:not(.bodylogin) {
    direction: rtl;
    text-align: right;
    background: #f3f6fa;
    font-family: Tahoma, 'Segoe UI', Arial, sans-serif;
}
body:not(.bodylogin) #id-container,
body:not(.bodylogin) #mainbody {
    max-width: 100%;
}
body:not(.bodylogin) .fiche,
body:not(.bodylogin) .fichecenter,
body:not(.bodylogin) .fichecenterbis {
    color: #172b4d;
}
body:not(.bodylogin) .titre,
body:not(.bodylogin) .titreinline {
    font-weight: 750;
    letter-spacing: -.15px;
}

/* Native vertical menu becomes a readable navigation rail. */
#id-left, #id-right {
    box-sizing: border-box;
    padding: 12px 10px;
}
.menu_titre {
    position: relative;
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    min-height: 42px;
    margin: 14px 4px 5px;
    padding: 7px 10px;
    color: #8492a6;
    background: transparent;
    border: 0;
    border-radius: 9px;
    font-size: 11px;
    font-weight: 800;
    letter-spacing: .15px;
}
.menu_titre:first-of-type { margin-top: 4px; }
.menu_titre a.vmenu, .menu_titre .vmenu {
    color: #64748b;
    font-weight: 800;
}

.menu_contenu {
    margin: 2px 4px;
    padding: 0;
    border-radius: 8px;
    transition: background .15s ease;
}
.menu_contenu a.vsmenu {
    display: block;
    padding: 8px 12px;
    color: #52657b;
    border-radius: 8px;
    font-size: 12px;
    line-height: 1.65;
    text-decoration: none;
}
.menu_contenu a.vsmenu:hover,
.menu_contenu a.vsmenu:focus {
    color: #125d76;
    background: #edf5f8;
}
.menu_contenu a.vsmenu[class*="here"],
.menu_contenu a.vsmenu.selected {
    color: #115c74;
    background: #e6f2f5;
    font-weight: 800;
    box-shadow: inset -3px 0 0 #16809a;
}
.menu_top, .menu_end { height: 4px; border: 0; background: transparent; }
/* Home page hierarchy: native widgets remain user-configurable. */
.titleforhome {
    position: relative;
    margin: 4px 0 20px !important;
    padding: 20px 22px !important;
    color: #17324d !important;
    background: linear-gradient(110deg, #fff 0%, #f5fafb 100%) !important;
    border: 1px solid #e2eaf0 !important;
    border-right: 4px solid #16809a !important;
    border-radius: 13px !important;
    box-shadow: 0 3px 14px rgba(20,42,70,.045) !important;
}
.titleforhome h1, .titleforhome .titre {
    margin: 0 !important;
    color: #17324d !important;
    font-size: 19px !important;
    font-weight: 800 !important;
}

.opened-dash-board-wrap {
    direction: rtl;
    margin: 0 0 20px;
}
.opened-dash-board-wrap .box-flex-container {
    display: grid !important;
    grid-template-columns: repeat(auto-fit, minmax(min(100%, 245px), 1fr));
    align-items: stretch;
    gap: 13px;
}
.opened-dash-board-wrap .box-flex-item,
.opened-dash-board-wrap .box-flex-item-with-margin {
    width: auto !important;
    min-width: 0;
    height: 100%;
    margin: 0 !important;
}
.opened-dash-board-wrap .info-box {
    min-height: 116px;
    height: 100%;
    overflow: hidden;
    border: 1px solid #e2eaf0 !important;
    border-radius: 12px !important;
    background: #fff !important;
    box-shadow: 0 3px 12px rgba(20,42,70,.045) !important;
    transition: transform .16s ease, box-shadow .16s ease;
}
.opened-dash-board-wrap .info-box:hover {
    transform: translateY(-2px);
    box-shadow: 0 9px 22px rgba(20,42,70,.09) !important;
}
.opened-dash-board-wrap .info-box-icon {
    display: grid;
    place-items: center;
    flex: 0 0 58px;
    color: #16809a !important;
    background: #edf6f8 !important;
    border: 0 !important;
}
.opened-dash-board-wrap .info-box-content {
    min-width: 0;
    padding: 14px 15px;
    text-align: right;
}
.opened-dash-board-wrap .info-box-title {
    margin: 0 0 9px;
    color: #263d55 !important;
    font-size: 13px;
    font-weight: 800;
}
.opened-dash-board-wrap .info-box-line {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    padding-top: 7px;
    border-top: 1px solid #edf1f5;
}
.opened-dash-board-wrap .info-box-line-text { color: #8291a3 !important; }
.opened-dash-board-wrap .info-box-text-a { color: #176b87 !important; }

/* Record lists and data-entry pages. */
.div-table-responsive {
    max-width: 100%;
    overflow-x: auto;
    border: 1px solid #e3eaf1;
    border-radius: 10px;
    background: #fff;
}
table.liste {
    width: 100%;
    border-collapse: separate;
    border-spacing: 0;
}
table.liste thead th, table.liste tr.liste_titre td {
    position: sticky;
    top: 0;
    z-index: 1;
    padding: 11px 10px;
    color: #52657b;
    background: #f5f8fb;
    font-size: 11px;
    font-weight: 800;
}
table.liste tbody td {
    padding: 10px;
    color: #43566c;
    border-bottom: 1px solid #edf1f5;
    font-size: 12px;
    vertical-align: middle;
}
table.liste tbody tr:last-child td { border-bottom: 0; }
table.liste tbody tr:hover td { background: #f7fbfd; }
table.border, table.noborder { border-color: #e3eaf1; }
table.border td, table.noborder td { padding-top: 7px; padding-bottom: 7px; }
td.titlefield, td.tdtop, td.titlefieldcreate { color: #52657b; font-weight: 700; }
input:not([type="checkbox"]):not([type="radio"]):not([type="submit"]):not([type="button"]),
select, textarea {
    max-width: 100%;
}
input[type="checkbox"], input[type="radio"] { accent-color: #176b87; }
label { color: #52657b; }
.select2-container { max-width: 100%; }
.select2-container--default .select2-selection--single .select2-selection__rendered {
    line-height: 36px;
    color: #263b53;
}
.select2-container--default .select2-selection--single .select2-selection__arrow { height: 36px; }
.pagination a, .pagination span { border-radius: 6px; }
.pagination a, .pagination span { font-weight: 600; }

/* Responsive: menu and cards stay usable on narrow screens. */
@media (max-width: 900px) {
    .opened-dash-board-wrap .box-flex-container { grid-template-columns: repeat(2, minmax(0, 1fr)); }
}
@media (max-width: 600px) {
    .opened-dash-board-wrap .box-flex-container { grid-template-columns: 1fr; }
    .titleforhome { padding: 15px !important; }
    table.liste thead th, table.liste tbody td { padding: 8px 7px; }
}

/* Native overlays and pagination: light surfaces, no behavior changes. */
.dropdown-menu,
.ui-autocomplete,
.select2-dropdown {
    color: #263b53;
    background: #fff;
    border: 1px solid #e2eaf0;
    border-radius: 9px;
    box-shadow: 0 8px 24px rgba(20, 42, 70, .10);
}
.dropdown-menu > li > a,
.dropdown-menu .dropdown-item,
.ui-menu .ui-menu-item-wrapper {
    color: #52657b;
}
.dropdown-menu > li > a:hover,
.dropdown-menu .dropdown-item:hover,
.ui-menu .ui-menu-item-wrapper.ui-state-active {
    color: #115c74;
    background: #edf5f8;
}
.pagination .active a,
.pagination .active span,
.pagination .current {
    color: #fff;
    background: #176b87;
    border-color: #176b87;
}
.pagination a:hover {
    color: #115c74;
    background: #edf5f8;
    border-color: #d7e6ec;
}


/* -------------------------------------------------------------------------
   Persian typography and final visual polish.
   Self-hosted Vazirmatn UI (SIL Open Font License 1.1).
   ------------------------------------------------------------------------- */
@font-face {
    font-family: "Vazirmatn UI";
    src: url("../fonts/Vazirmatn-UI-FD-NL-Regular.woff2") format("woff2");
    font-style: normal;
    font-weight: 100 900;
    font-display: swap;
}

html,
body,
body:not(.bodylogin),
body.bodylogin,
button,
input,
select,
textarea,
select option,
.menu_titre,
.menu_contenu a.vsmenu,
.titre,
.titreinline,
.titleforhome,
table.liste,
table.border,
table.noborder,
.dropdown-menu,
.select2-container,
.ui-menu {
    font-family: "Vazirmatn UI", Tahoma, "Segoe UI", Arial, sans-serif !important;
}

body:not(.bodylogin) {
    font-size: 13px;
    line-height: 1.75;
}

body.bodylogin .butActionLogin {
    font-family: "Vazirmatn UI", Tahoma, sans-serif !important;
}

input,
select,
textarea,
button {
    line-height: 1.6;
}

.menu_contenu a.vsmenu {
    font-size: 13px;
    line-height: 1.8;
}

table.liste thead th,
table.liste tbody td {
    line-height: 1.75;
}

div.tabBar,
div.box,
div.info-box,
#boxhalfleft > .box,
#boxhalfright > .box {
    border-radius: 12px;
}

@media (max-width: 600px) {
    body:not(.bodylogin) {
        font-size: 13px;
    }
}


/* MedimoUI refinement — visual-only finishing layer. */
:root {
    --mm-page: #f2f6fa;
    --mm-surface-soft: #f7fafc;
    --mm-ink: #172b45;
    --mm-muted: #718096;
    --mm-line: #e1e9f0;
    --mm-primary: #176b87;
    --mm-primary-hover: #10566f;
    --mm-accent: #19a58f;
    --mm-radius: 14px;
    --mm-shadow: 0 3px 14px rgba(21, 47, 73, .055);
    --mm-shadow-raised: 0 10px 26px rgba(21, 47, 73, .10);
}

/* Subtle depth and a restrained teal signature for native navigation. */
#id-top, #id-top .tmenu, .tmenu, .topmenu, header.navbar {
    border-bottom: 2px solid #e5f1f3;
    box-shadow: 0 3px 14px rgba(21, 47, 73, .055);
}
#id-top a, .tmenu a, .topmenu a {
    transition: color .16s ease, background-color .16s ease;
}
#id-top a:hover, .tmenu a:hover, .topmenu a:hover,
#id-top a:focus, .tmenu a:focus, .topmenu a:focus {
    color: var(--mm-primary);
}
#id-left, #id-right {
    border-color: #e4ebf1;
}
.menu_titre {
    color: #8795a6;
    letter-spacing: .1px;
}
.menu_contenu a.vsmenu {
    margin: 2px 0;
    transition: color .16s ease, background-color .16s ease;
}
.menu_contenu a.vsmenu:hover,
.menu_contenu a.vsmenu:focus {
    background: #eff7f8;
}
.menu_contenu a.vsmenu[class*="here"],
.menu_contenu a.vsmenu.selected {
    color: #105c73;
    background: #e8f4f5;
    box-shadow: inset -3px 0 0 var(--mm-accent);
}

/* Clearer page title and softer content surfaces. */
.titleforhome {
    background: linear-gradient(115deg, #ffffff 0%, #f2f9fa 100%) !important;
    border-color: #e0ebef !important;
    border-right-color: var(--mm-accent) !important;
    box-shadow: 0 5px 18px rgba(21, 47, 73, .055) !important;
}
div.tabBar, div.box, div.info-box,
#boxhalfleft > .box, #boxhalfright > .box {
    border-color: var(--mm-line);
    border-radius: 14px;
    box-shadow: var(--mm-shadow);
}
div.tabBar {
    padding: 18px;
}
div.titre, .titre, h1, h2, h3 {
    letter-spacing: -.2px;
}

/* More refined dashboard tiles without changing their native structure. */
.opened-dash-board-wrap .info-box {
    border-color: #e2ebf1 !important;
    border-radius: 14px !important;
    box-shadow: 0 4px 15px rgba(21, 47, 73, .055) !important;
}
.opened-dash-board-wrap .info-box:hover {
    box-shadow: 0 11px 25px rgba(21, 47, 73, .105) !important;
}
.opened-dash-board-wrap .info-box-icon {
    color: #13758a !important;
    background: linear-gradient(145deg, #eaf5f6, #f2f8fa) !important;
}
.opened-dash-board-wrap .info-box-title {
    color: #203b55 !important;
}
.opened-dash-board-wrap .info-box-line {
    border-top-color: #edf2f6;
}

/* Crisp tables and consistent form controls. */
.div-table-responsive {
    border-color: #e1e9f0;
    border-radius: 12px;
    box-shadow: 0 2px 10px rgba(21, 47, 73, .035);
}
table.liste thead th, table.liste tr.liste_titre td {
    color: #425a70;
    background: #f1f6f9;
}
table.liste tbody tr:nth-child(even) td {
    background-color: #fcfdfe;
}
input[type="text"], input[type="password"], input[type="email"],
input[type="number"], input[type="search"], input[type="tel"],
select, textarea,
.select2-container--default .select2-selection--single,
.select2-container--default .select2-selection--multiple {
    border-color: #d7e1e9;
    border-radius: 9px;
}
input:focus, select:focus, textarea:focus {
    border-color: #65a9b7;
}
label, td.titlefield, td.tdtop, td.titlefieldcreate {
    color: #4e6378;
}

/* Buttons retain their original actions and only receive visual polish. */
.butAction, .butActionNew, input[type="submit"].button {
    background: linear-gradient(135deg, #176b87, #167c88);
    border-color: #176b87;
    border-radius: 9px;
}
.butAction:hover, .butActionNew:hover, input[type="submit"].button:hover {
    background: #10566f;
    border-color: #10566f;
}
button, input[type="submit"], input[type="button"], .button {
    border-radius: 9px;
}

@media (max-width: 600px) {
    div.tabBar {
        padding: 11px;
        border-radius: 11px;
    }
    .titleforhome {
        border-radius: 11px !important;
    }
}
