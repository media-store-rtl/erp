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
   MedimoUI workspace: usable navigation, clear hierarchy and RTL ergonomics.
   These enhancements skin native Dolibarr markup; no business workflow changes.
   ------------------------------------------------------------------------- */
body:not(.bodylogin) {
    direction: rtl;
    text-align: right;
    background: #f3f6fa;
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
.menu_titre .mm-menu-toggle {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    flex: 0 0 25px;
    width: 25px;
    height: 25px;
    padding: 0;
    color: #718096;
    background: transparent;
    border: 0;
    border-radius: 7px;
    cursor: pointer;
    font-size: 18px;
    line-height: 1;
}
.menu_titre .mm-menu-toggle:hover { color: #176b87; background: #eaf4f7; }
.menu_titre.mm-menu-collapsed .mm-menu-toggle span { transform: rotate(90deg); }
.menu_titre .mm-menu-toggle span { display: inline-block; transition: transform .16s ease; }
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
.mm-menu-filter-wrap {
    position: sticky;
    top: 0;
    z-index: 4;
    display: flex;
    align-items: center;
    gap: 8px;
    margin: 2px 3px 12px;
    padding: 0 11px;
    color: #8492a6;
    background: #f7f9fc;
    border: 1px solid #e3eaf1;
    border-radius: 9px;
}
.mm-menu-filter-wrap input {
    width: 100%;
    min-width: 0;
    height: 38px;
    min-height: 38px;
    padding: 0;
    color: #263b53;
    background: transparent;
    border: 0;
    outline: 0;
    box-shadow: none;
    font-size: 12px;
}
.mm-menu-filter-wrap input:focus { box-shadow: none; }

/* Fast navigation is always reachable and supports Ctrl/Cmd + K. */
.mm-command-trigger {
    position: fixed;
    top: 82px;
    right: 22px;
    z-index: 1000;
    display: inline-flex;
    align-items: center;
    gap: 9px;
    min-height: 38px;
    padding: 0 12px;
    color: #52657b;
    background: rgba(255,255,255,.96);
    border: 1px solid #dfe7ef;
    border-radius: 10px;
    box-shadow: 0 4px 16px rgba(20,42,70,.08);
    font-size: 12px;
    font-weight: 700;
    cursor: pointer;
    backdrop-filter: blur(8px);
}
.mm-command-trigger:hover { color: #125d76; border-color: #b8d5df; background: #fff; }
.mm-command-icon { color: #16809a; font-size: 21px; line-height: 1; }
.mm-command-trigger kbd {
    padding: 2px 5px;
    color: #8391a3;
    background: #f2f5f8;
    border: 1px solid #e4eaf0;
    border-radius: 5px;
    font: 10px Tahoma, sans-serif;
    direction: ltr;
}
.mm-command-overlay {
    position: fixed;
    inset: 0;
    z-index: 10020;
    display: flex;
    align-items: flex-start;
    justify-content: center;
    padding: min(14vh, 110px) 18px 24px;
    background: rgba(15, 29, 46, .42);
    backdrop-filter: blur(4px);
}
.mm-command-overlay[hidden] { display: none !important; }
.mm-command-dialog {
    width: min(100%, 560px);
    max-height: min(72vh, 620px);
    overflow: hidden;
    color: #172b4d;
    background: #fff;
    border: 1px solid rgba(220,230,239,.95);
    border-radius: 16px;
    box-shadow: 0 24px 80px rgba(12,31,53,.24);
}
.mm-command-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 15px 18px 10px;
    color: #53677d;
    font-size: 12px;
    font-weight: 800;
}
.mm-command-close {
    width: 30px;
    min-height: 30px;
    color: #718096;
    background: #f4f7fa;
    border: 0;
    border-radius: 8px;
    font-size: 20px;
    cursor: pointer;
}
.mm-command-input {
    display: block;
    box-sizing: border-box;
    width: calc(100% - 28px);
    height: 48px;
    margin: 0 14px;
    padding: 0 14px;
    border: 1px solid #cbd9e5 !important;
    border-radius: 10px !important;
    font-size: 14px !important;
}
.mm-command-hint {
    padding: 9px 18px 5px;
    color: #91a0b1;
    font-size: 10px;
}
.mm-command-results {
    max-height: 48vh;
    overflow-y: auto;
    padding: 5px 10px 12px;
}
.mm-command-result {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin: 2px 0;
    padding: 11px 12px;
    color: #42566d;
    border-radius: 9px;
    font-size: 12px;
    text-decoration: none;
}
.mm-command-result:hover, .mm-command-result.is-active {
    color: #125d76;
    background: #edf5f8;
}
.mm-command-result-icon { color: #9aabba; }
.mm-command-empty { padding: 22px 12px; color: #8492a6; text-align: center; font-size: 12px; }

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
.mm-home-caption {
    margin-top: 5px;
    color: #7a8b9e;
    font-size: 11px;
    font-weight: 400;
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

/* Responsive: menu and cards stay usable on narrow screens. */
@media (max-width: 900px) {
    .mm-command-trigger { top: auto; right: 14px; bottom: 16px; }
    .opened-dash-board-wrap .box-flex-container { grid-template-columns: repeat(2, minmax(0, 1fr)); }
}
@media (max-width: 600px) {
    .opened-dash-board-wrap .box-flex-container { grid-template-columns: 1fr; }
    .titleforhome { padding: 15px !important; }
    .mm-command-trigger { bottom: 12px; right: 12px; }
    .mm-command-trigger kbd { display: none; }
    table.liste thead th, table.liste tbody td { padding: 8px 7px; }
}
