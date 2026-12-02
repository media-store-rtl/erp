<?php
/* Copyright (C) 2026 Media Store RTL
 * License: GPL-3.0-or-later
 */
header('Content-Type: text/css; charset=UTF-8');
?>

@import url('https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;600;700;800&display=swap');

/* Shared typography and login-page presentation moved out of Dolibarr core. */
body {
    font-family: 'Vazirmatn', Tahoma, 'Segoe UI', Arial, sans-serif;
}

/* Medimo ERP login refresh: presentation-only overrides; keep Dolibarr auth flow intact. */
body.bodylogin {
  min-height: 100vh;
  margin: 0;
  background: #eef5fc !important;
  font-family: 'Vazirmatn', Tahoma, sans-serif !important;
}
body.bodylogin .login_center {
  position: relative;
  display: flex;
  direction: ltr;
  align-items: center;
  justify-content: flex-end;
  box-sizing: border-box;
  width: 100%;
  min-height: 100vh;
  padding: 42px clamp(22px, 5vw, 88px);
  overflow: hidden;
  background:
    radial-gradient(ellipse at 18% 18%, rgba(255,255,255,.98) 0, rgba(255,255,255,.78) 28%, transparent 56%),
    radial-gradient(ellipse at 42% 82%, rgba(91,177,239,.32), transparent 48%),
    linear-gradient(125deg, #eaf5ff 0%, #c8e3fa 48%, #0c4c88 100%) !important;
}
body.bodylogin .login_center::before {
  content: "M   Medimo\A      ERP Solution\A\Aبه سامانه مدیریت یکپارچه مدیمو خوش آمدید\Aمدیریت هوشمند، کسب‌وکار پویا\A\A✓  مدیریت جامع کسب‌وکار\A✓  امنیت بالا و دسترسی مطمئن\A✓  سرعت و کارایی بیشتر";
  white-space: pre-line;
  position: absolute;
  z-index: 1;
  left: clamp(24px, 6vw, 100px);
  top: 50%;
  transform: translateY(-50%);
  width: min(48%, 650px);
  box-sizing: border-box;
  padding: 48px 34px;
  color: #123d70;
  font-size: clamp(17px, 1.55vw, 24px);
  font-weight: 600;
  line-height: 2.35;
  text-align: left;
  direction: rtl;
  text-shadow: 0 1px 0 rgba(255,255,255,.45);
  border-radius: 28px;
  background: linear-gradient(135deg, rgba(255,255,255,.38), rgba(255,255,255,.08));
  box-shadow: inset 0 1px 0 rgba(255,255,255,.55);
}
body.bodylogin .login_vertical_align {
  position: relative;
  z-index: 2;
  direction: rtl;
  width: min(100%, 470px);
  box-sizing: border-box;
  margin: 0;
  padding: clamp(28px, 4vw, 48px);
  border: 1px solid rgba(255,255,255,.85);
  border-radius: 26px;
  background: rgba(255,255,255,.97);
  box-shadow: 0 22px 65px rgba(8,43,82,.22);
}
body.bodylogin .login_table_title {
  margin: 0 0 24px;
  padding: 0;
  color: #123d70;
  font-size: 25px;
  font-weight: 800;
  line-height: 1.6;
}
body.bodylogin .login_table_title::before {
  content: "\f0fa";
  font-family: "FontAwesome";
  font-weight: normal;
  display: block;
  width: 66px;
  height: 66px;
  margin: 0 auto 12px;
  border-radius: 50%;
  background: #e4f2ff;
  font-size: 29px;
  line-height: 66px;
}
body.bodylogin .login_table_title::after {
  content: "لطفاً اطلاعات کاربری خود را وارد کنید";
  display: block;
  margin-top: 4px;
  color: #64748b;
  font-size: 14px;
  font-weight: 400;
}
body.bodylogin .login_table {
  width: 100%;
}
body.bodylogin .trinputlogin {
  margin: 0 0 15px;
}
body.bodylogin .tdinputlogin {
  display: flex;
  align-items: center;
  box-sizing: border-box;
  min-height: 58px;
  padding: 0 15px;
  border: 1px solid #dce6f1;
  border-radius: 13px;
  background: #fff;
}
body.bodylogin .tdinputlogin:focus-within {
  border-color: #60a5fa;
  box-shadow: 0 0 0 3px rgba(37,99,235,.1);
}
body.bodylogin .tdinputlogin > .fa {
  color: #64748b;
  flex: 0 0 22px;
}
body.bodylogin .tdinputlogin input {
  width: 100%;
  min-width: 0;
  height: 48px;
  border: 0 !important;
  box-shadow: none !important;
  background: transparent;
  color: #172b4d;
  font: inherit;
  text-align: right;
}
body.bodylogin #login-submit-wrapper {
  margin-top: 20px;
}
body.bodylogin .butActionLogin {
  width: 100%;
  min-height: 58px;
  border: 0 !important;
  border-radius: 13px;
  background: linear-gradient(110deg, #087bc5, #073b75) !important;
  color: #fff !important;
  font: 700 18px 'Vazirmatn', Tahoma, sans-serif !important;
  box-shadow: 0 8px 20px rgba(7,75,137,.2);
  cursor: pointer;
}
body.bodylogin .butActionLogin:hover {
  filter: brightness(1.06);
  transform: translateY(-1px);
}
body.bodylogin .alogin {
  color: #174b7e;
}
body.bodylogin .login_main_message {
  margin-top: 16px;
}
@media (max-width: 900px) {
  body.bodylogin .login_center {
    justify-content: center;
    padding: 24px 16px;
  }
  body.bodylogin .login_center::before {
    display: none;
  }
  body.bodylogin .login_vertical_align {
    margin: 0;
  }
}
@media (max-width: 480px) {
  body.bodylogin .login_vertical_align {
    padding: 26px 20px;
    border-radius: 20px;
  }
  body.bodylogin .login_table_title {
    font-size: 22px;
  }
}
/*
 * Medimo UI — presentation layer only.
 * Keep selectors conservative: no DOM changes, JavaScript, or workflow overrides.
 */

:root {
    --medimo-ink: #172b4d;
    --medimo-muted: #64748b;
    --medimo-primary: #2457a7;
    --medimo-primary-hover: #194783;
    --medimo-accent: #0f9b8e;
    --medimo-border: #e2e8f0;
    --medimo-surface: #ffffff;
    --medimo-page: #f5f7fb;
    --medimo-radius: 10px;
    --medimo-shadow: 0 2px 10px rgba(20, 42, 75, .06);
}

html, body {
    color: var(--medimo-ink);
}

body {
    background: var(--medimo-page);
    font-family: "Vazirmatn", Tahoma, "Segoe UI", Arial, sans-serif;
    -webkit-font-smoothing: antialiased;
}

#id-container,
#mainbody,
div.fiche {
    color: var(--medimo-ink);
}

a {
    transition: color .15s ease;
}

a:hover {
    color: var(--medimo-primary-hover);
}

div.fiche,
div.tabBar,
div.fichecenter,
div.fichethirdleft,
div.fichethirdright,
div.login_table,
div.titre,
div.box,
div.info-box {
    border-radius: var(--medimo-radius);
}

div.fiche,
div.tabBar {
    border-color: var(--medimo-border);
}

div.titre,
h1, h2, h3 {
    color: var(--medimo-ink);
}

div.titre {
    margin-bottom: 12px;
}

div.tabBar {
    background: var(--medimo-surface);
    box-shadow: var(--medimo-shadow);
    padding: 14px;
}

table.liste,
table.noborder,
table.border {
    border-color: var(--medimo-border);
    border-radius: 8px;
    overflow: hidden;
}

table.liste thead th,
table.noborder thead th {
    background: #f1f5f9;
    color: #334155;
    font-weight: 600;
}

table.liste tr.liste_titre,
table.noborder tr.liste_titre {
    background: #f1f5f9;
}

table.liste tbody tr:hover,
table.noborder tbody tr:hover {
    background: #f8fbff;
}

input[type="text"],
input[type="password"],
input[type="email"],
input[type="number"],
input[type="search"],
select,
textarea,
.select2-container--default .select2-selection--single {
    border: 1px solid #cbd5e1;
    border-radius: 7px;
    min-height: 34px;
    box-shadow: none;
    transition: border-color .15s ease, box-shadow .15s ease;
}

input[type="text"]:focus,
input[type="password"]:focus,
input[type="email"]:focus,
input[type="number"]:focus,
input[type="search"]:focus,
select:focus,
textarea:focus {
    border-color: var(--medimo-primary);
    outline: 0;
    box-shadow: 0 0 0 3px rgba(36, 87, 167, .12);
}

button,
input[type="submit"],
input[type="button"],
.button,
.butAction,
.butActionRefused,
.butActionDelete,
.butActionNew {
    border-radius: 7px;
    transition: background-color .15s ease, border-color .15s ease, box-shadow .15s ease;
}

.butAction,
.butActionNew,
input[type="submit"].button {
    box-shadow: 0 1px 2px rgba(20, 42, 75, .08);
}

button:hover,
input[type="submit"]:hover,
.button:hover,
.butAction:hover,
.butActionNew:hover {
    filter: brightness(.97);
}

div.tabs,
ul.tabs {
    border-bottom-color: var(--medimo-border);
}

div.tabs a,
ul.tabs a {
    border-radius: 7px 7px 0 0;
}

div.box,
div.info-box,
div.warning,
div.error,
div.ok {
    border-radius: var(--medimo-radius);
}

div.box {
    box-shadow: var(--medimo-shadow);
}

#id-right,
#id-left {
    border-color: var(--medimo-border);
}

@media (max-width: 768px) {
    div.tabBar {
        padding: 9px;
    }

    table.liste,
    table.noborder {
        display: block;
        max-width: 100%;
        overflow-x: auto;
    }

    input[type="text"],
    input[type="password"],
    input[type="email"],
    input[type="number"],
    select,
    textarea {
        max-width: 100%;
    }
}


/* Dashboard polish: style Dolibarr's existing workboard markup only. */
.opened-dash-board-wrap {
    margin: 4px 0 18px;
}

.opened-dash-board-wrap .box-flex-container {
    display: flex;
    flex-wrap: wrap;
    align-items: stretch;
}

.opened-dash-board-wrap .box-flex-item:not(.filler) {
    flex: 1 1 250px;
    min-width: 220px;
    max-width: 100%;
}

.opened-dash-board-wrap .box-flex-item-with-margin {
    height: calc(100% - 12px);
    margin: 0 6px 12px;
}

.opened-dash-board-wrap .info-box {
    min-height: 124px;
    height: 100%;
    overflow: hidden;
    border: 1px solid var(--medimo-border);
    border-radius: 12px;
    background: var(--medimo-surface);
    box-shadow: var(--medimo-shadow);
}

.opened-dash-board-wrap .info-box-icon {
    border-radius: 0;
}

.opened-dash-board-wrap .info-box-content {
    min-width: 0;
    padding: 14px 15px;
}

.opened-dash-board-wrap .info-box-title {
    margin-bottom: 9px;
    color: var(--medimo-ink);
    font-size: 14px;
    font-weight: 700;
}

.opened-dash-board-wrap .info-box-line {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 8px;
    min-width: 0;
    padding: 4px 0;
    border-top: 1px solid #f1f5f9;
}

.opened-dash-board-wrap .info-box-line-text {
    min-width: 0;
    color: var(--medimo-muted);
}

.opened-dash-board-wrap .info-box-text-a {
    color: var(--medimo-ink);
    text-decoration: none;
}

.opened-dash-board-wrap .info-box-text-a:hover {
    color: var(--medimo-primary);
}

.opened-dash-board-wrap .badge {
    border-radius: 6px;
    font-weight: 600;
}

#boxhalfleft > .box,
#boxhalfright > .box {
    border: 1px solid var(--medimo-border);
    border-radius: 12px;
    background: var(--medimo-surface);
    box-shadow: var(--medimo-shadow);
}

@media (max-width: 768px) {
    .opened-dash-board-wrap .box-flex-item:not(.filler) {
        flex: 1 1 100%;
        min-width: 0;
    }

    .opened-dash-board-wrap .box-flex-item-with-margin {
        margin-right: 0;
        margin-left: 0;
    }

    .opened-dash-board-wrap .info-box {
        min-height: 0;
    }
}



/* -------------------------------------------------------------------------
 * Accounting design system — applied consistently across all Dolibarr pages.
 * Visual reference: media-store-rtl/accounting (dark navy, mint accent,
 * Vazirmatn typography, restrained borders, rounded panels and controls).
 * Presentation only: no Dolibarr markup, routes, permissions or workflows.
 * ------------------------------------------------------------------------- */
:root {
    --medimo-ink: #e9f3fb;
    --medimo-muted: #8ba1b5;
    --medimo-primary: #6ee7d0;
    --medimo-primary-hover: #8cf2df;
    --medimo-accent: #67b7ff;
    --medimo-border: #1b354b;
    --medimo-surface: #0a1b2b;
    --medimo-surface-raised: #0d2235;
    --medimo-page: #07111f;
    --medimo-radius: 14px;
    --medimo-shadow: 0 12px 34px rgba(0, 0, 0, .18);
    color-scheme: dark;
}
html, body {
    background: var(--medimo-page) !important;
    color: var(--medimo-ink) !important;
    font-family: "Vazirmatn", Tahoma, "Segoe UI", Arial, sans-serif !important;
}
body, #id-container, #mainbody, #id-right, #id-left,
div.fiche, .fiche, .fichecenter, .fichehalfleft, .fichehalfright {
    color: var(--medimo-ink);
}
#id-container, #mainbody, div.fiche {
    background: transparent;
}
a, a:visited { color: #8dcaff; }
a:hover, a:focus { color: var(--medimo-primary); }
div.titre, h1, h2, h3, h4, .titre, .titreinline {
    color: #e9f3fb;
}
div.titre { border-color: var(--medimo-border); }
div.fiche, div.tabBar, div.fichecenter, div.fichethirdleft,
div.fichethirdright, div.box, div.info-box, .ficheaddleft,
div.card, .card, .panel, .fichehalfleft, .fichehalfright {
    background-color: var(--medimo-surface);
    border-color: var(--medimo-border);
    border-radius: var(--medimo-radius);
    color: var(--medimo-ink);
    box-shadow: var(--medimo-shadow);
}
div.tabBar { padding: 16px; }
div.tabs, ul.tabs { border-color: var(--medimo-border); }
div.tabs a, ul.tabs a, .tabs a {
    color: var(--medimo-muted);
    border-color: transparent;
}
div.tabs a:hover, ul.tabs a:hover,
div.tabs a.tabactive, ul.tabs a.tabactive,
div.tabs .tabactive a, ul.tabs .tabactive a {
    color: var(--medimo-primary);
    border-color: var(--medimo-primary);
    background: var(--medimo-surface-raised);
}
table, table.liste, table.noborder, table.border,
table.dataTable, .table {
    color: var(--medimo-ink);
    border-color: var(--medimo-border);
    background: var(--medimo-surface);
}
table.liste thead th, table.noborder thead th,
table.liste tr.liste_titre, table.noborder tr.liste_titre,
tr.liste_titre, .liste_titre, .div-table-responsive table thead {
    color: #dcebf6;
    background: #10283c !important;
    border-color: var(--medimo-border);
}
table.liste td, table.noborder td, table.border td,
table.liste th, table.noborder th, .table td, .table th {
    border-color: var(--medimo-border);
}
table.liste tbody tr, table.noborder tbody tr,
tr.oddeven, tr.impair, tr.pair {
    background: var(--medimo-surface);
    color: var(--medimo-ink);
}
table.liste tbody tr:hover, table.noborder tbody tr:hover,
tr.oddeven:hover, tr.impair:hover, tr.pair:hover {
    background: #10283c !important;
}
tr.liste_titre_filter, .liste_titre_filter, .liste_titre_filter td {
    background: #0d2235 !important;
}
input:not([type="checkbox"]):not([type="radio"]):not([type="submit"]):not([type="button"]),
select, textarea, .select2-container--default .select2-selection--single,
.select2-container--default .select2-selection--multiple {
    color: #e9f3fb !important;
    background: #071522 !important;
    border: 1px solid #28455b !important;
    border-radius: 10px !important;
    box-shadow: none !important;
    font-family: inherit;
}
input::placeholder, textarea::placeholder { color: #71879d !important; opacity: 1; }
input:focus, select:focus, textarea:focus,
.select2-container--default.select2-container--focus .select2-selection--multiple,
.select2-container--default.select2-container--open .select2-selection--single {
    border-color: var(--medimo-primary) !important;
    outline: 0;
    box-shadow: 0 0 0 3px rgba(110, 231, 208, .12) !important;
}
.select2-dropdown, .select2-results__option {
    color: var(--medimo-ink);
    background: #0a1b2b;
    border-color: var(--medimo-border);
}
.select2-container--default .select2-results__option--highlighted[aria-selected] {
    color: #07111f;
    background: var(--medimo-primary);
}
button, input[type="submit"], input[type="button"], .button,
.butAction, .butActionRefused, .butActionDelete, .butActionNew,
a.butAction, a.butActionNew {
    border-radius: 10px !important;
    font-family: inherit;
    transition: background-color .15s ease, border-color .15s ease, transform .15s ease;
}
.butAction, .butActionNew, input[type="submit"].button,
button.button, .button.button-primary {
    color: #04131b !important;
    background: var(--medimo-primary) !important;
    border: 1px solid var(--medimo-primary) !important;
    font-weight: 800;
}
.butAction:hover, .butActionNew:hover, input[type="submit"].button:hover,
button.button:hover, .button.button-primary:hover {
    color: #04131b !important;
    background: var(--medimo-primary-hover) !important;
    border-color: var(--medimo-primary-hover) !important;
}
.butActionRefused, .butActionDelete {
    color: #ffb8a8 !important;
    background: #3b2528 !important;
    border-color: #70404a !important;
}
.badge, .tag, .oddeven .badge {
    border-radius: 7px;
    font-weight: 700;
}
div.box, div.info-box, div.warning, div.error, div.ok,
.warning, .error, .ok, .alert {
    border-radius: 12px;
}
div.warning, .warning, .alert-warning {
    color: #f4d79a;
    background: #302719;
    border-color: #6a542d;
}
div.error, .error, .alert-danger {
    color: #ffc0c0;
    background: #351d26;
    border-color: #70404a;
}
div.ok, .ok, .alert-success {
    color: #9cebd4;
    background: #12372f;
    border-color: #28604f;
}
.pagination, .pagination a, .pagination span { color: var(--medimo-muted); }
hr, .hr, .opacitymedium { border-color: var(--medimo-border); }
.dropdown-menu, .ui-widget-content, .ui-dialog,
.popover, .tooltip-inner, .autocomplete-suggestions {
    color: var(--medimo-ink);
    background: #0a1b2b;
    border-color: var(--medimo-border);
}
.dropdown-menu > li > a, .dropdown-menu a { color: var(--medimo-ink); }
.dropdown-menu > li > a:hover, .dropdown-menu a:hover {
    color: var(--medimo-primary);
    background: #10283c;
}
.ui-widget-header, .ui-dialog-titlebar {
    color: var(--medimo-ink);
    background: #10283c;
    border-color: var(--medimo-border);
}
#id-top, #id-top div, .tmenu, .tmenu .mainmenu,
header, .navbar, .topmenu {
    border-color: var(--medimo-border);
}
#id-top, .tmenu, .navbar, header.navbar {
    color: var(--medimo-ink);
    background: #081522;
}
#id-left, #id-right, .side-nav, .sidebar, .menu {
    color: var(--medimo-ink);
    background: #091725;
    border-color: var(--medimo-border);
}
#id-left a, #id-right a, .side-nav a, .sidebar a, .menu a {
    color: #9eb2c4;
}
#id-left a:hover, #id-right a:hover, .side-nav a:hover,
.sidebar a:hover, .menu a:hover, #id-left .active > a {
    color: var(--medimo-primary);
    background: #10283c;
}
.opened-dash-board-wrap .info-box,
.opened-dash-board-wrap #boxhalfleft > .box,
.opened-dash-board-wrap #boxhalfright > .box {
    color: var(--medimo-ink);
    background: var(--medimo-surface);
    border: 1px solid var(--medimo-border);
    border-radius: 14px;
    box-shadow: var(--medimo-shadow);
}
.opened-dash-board-wrap .info-box-title,
.opened-dash-board-wrap .info-box-text-a { color: var(--medimo-ink); }
.opened-dash-board-wrap .info-box-line { border-color: #1b354b; }
.opened-dash-board-wrap .info-box-line-text { color: var(--medimo-muted); }

/* Login screen follows Accounting's compact dark card and mint action style. */
body.bodylogin {
    min-height: 100vh;
    color: #e9f3fb !important;
    background: #07111f !important;
}
body.bodylogin .login_center {
    min-height: 100vh;
    padding: 28px;
    justify-content: center;
    background:
        radial-gradient(circle at 12% 12%, rgba(110,231,208,.12), transparent 34%),
        radial-gradient(circle at 88% 88%, rgba(103,183,255,.13), transparent 32%),
        #07111f !important;
}
body.bodylogin .login_center::before {
    display: none;
}
body.bodylogin .login_vertical_align {
    width: min(100%, 460px);
    padding: 38px 34px;
    color: #e9f3fb;
    background: #0a1b2b;
    border: 1px solid #1b354b;
    border-radius: 20px;
    box-shadow: 0 24px 70px rgba(0,0,0,.38);
}
body.bodylogin .login_table_title {
    color: #e9f3fb;
    text-align: right;
    font-size: 23px;
    font-weight: 800;
}
body.bodylogin .login_table_title::before {
    color: #07111f;
    background: linear-gradient(135deg, #6ee7d0, #67b7ff);
}
body.bodylogin .login_table_title::after {
    color: #8ba1b5;
    font-size: 12px;
}
body.bodylogin .tdinputlogin {
    min-height: 52px;
    background: #071522;
    border: 1px solid #28455b;
    border-radius: 10px;
}
body.bodylogin .tdinputlogin:focus-within {
    border-color: #6ee7d0;
    box-shadow: 0 0 0 3px rgba(110,231,208,.12);
}
body.bodylogin .tdinputlogin > .fa { color: #8ba1b5; }
body.bodylogin .tdinputlogin input {
    color: #e9f3fb;
    background: transparent;
}
body.bodylogin .butActionLogin {
    min-height: 50px;
    color: #04131b !important;
    background: #6ee7d0 !important;
    border: 1px solid #6ee7d0 !important;
    border-radius: 10px;
    font: 800 15px "Vazirmatn", Tahoma, sans-serif !important;
    box-shadow: none;
}
body.bodylogin .butActionLogin:hover {
    background: #8cf2df !important;
    transform: translateY(-1px);
}
body.bodylogin .alogin { color: #8dcaff; }
body.bodylogin .login_main_message { color: #8ba1b5; }
@media (max-width: 700px) {
    body.bodylogin .login_center { padding: 16px; }
    body.bodylogin .login_vertical_align {
        width: 100%;
        padding: 30px 22px;
        border-radius: 17px;
    }
    div.tabBar { padding: 10px; }
    .div-table-responsive { max-width: 100%; }
}

/* -------------------------------------------------------------------------
 * Medimo home dashboard — first-page layout refinement.
 * Targets Dolibarr's existing index.php markup; no template or data changes.
 * ------------------------------------------------------------------------- */
body:not(.bodylogin) .fichecenter,
body:not(.bodylogin) .fichecenterbis {
    direction: rtl;
    text-align: right;
}
body:not(.bodylogin) .titleforhome,
body:not(.bodylogin) div.titre.titleforhome {
    margin: 0 0 18px;
    padding: 18px 22px;
    color: var(--medimo-ink) !important;
    background: linear-gradient(110deg, #0d263b 0%, #102f45 62%, #123b4b 100%);
    border: 1px solid var(--medimo-border);
    border-right: 4px solid var(--medimo-primary);
    border-radius: 14px;
    box-shadow: var(--medimo-shadow);
}
body:not(.bodylogin) .titleforhome h1,
body:not(.bodylogin) .titleforhome .titre {
    margin: 0;
    color: var(--medimo-ink) !important;
    font-size: 19px;
    font-weight: 800;
}
.opened-dash-board-wrap {
    margin: 0 0 22px;
    direction: rtl;
}
.opened-dash-board-wrap .box-flex-container {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(min(100%, 245px), 1fr));
    align-items: stretch;
    gap: 14px;
}
.opened-dash-board-wrap .box-flex-item,
.opened-dash-board-wrap .box-flex-item-with-margin {
    min-width: 0;
    width: auto;
    height: 100%;
    margin: 0;
}
.opened-dash-board-wrap .info-box {
    position: relative;
    display: flex;
    align-items: stretch;
    min-height: 132px;
    height: 100%;
    margin: 0;
    overflow: hidden;
    border: 1px solid var(--medimo-border);
    border-radius: 14px;
    background: linear-gradient(145deg, #0c2032, #0a1b2b);
    box-shadow: 0 8px 24px rgba(0,0,0,.16);
    transition: border-color .18s ease, transform .18s ease, box-shadow .18s ease;
}
.opened-dash-board-wrap .info-box:hover {
    transform: translateY(-2px);
    border-color: rgba(110,231,208,.48);
    box-shadow: 0 14px 30px rgba(0,0,0,.22);
}
.opened-dash-board-wrap .info-box-icon {
    display: grid;
    place-items: center;
    flex: 0 0 62px;
    min-width: 62px;
    color: var(--medimo-primary);
    background: #102b40 !important;
    border: 0;
    border-left: 1px solid var(--medimo-border);
}
.opened-dash-board-wrap .info-box-icon i {
    font-size: 22px;
}
.opened-dash-board-wrap .info-box-content {
    flex: 1 1 auto;
    min-width: 0;
    padding: 14px 16px;
    text-align: right;
}
.opened-dash-board-wrap .info-box-title {
    margin: 0 0 10px;
    color: #eaf4fb !important;
    font-size: 14px;
    font-weight: 800;
    line-height: 1.7;
}
.opened-dash-board-wrap .info-box-lines {
    display: grid;
    gap: 7px;
}
.opened-dash-board-wrap .info-box-line {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 10px;
    min-width: 0;
    padding-top: 7px;
    border-top: 1px solid rgba(139,161,181,.14);
}
.opened-dash-board-wrap .info-box-line > a:first-child {
    flex: 1 1 auto;
    min-width: 0;
}
.opened-dash-board-wrap .info-box-line-text {
    margin: 0 !important;
    color: var(--medimo-muted) !important;
    white-space: normal;
    line-height: 1.7;
}
.opened-dash-board-wrap .info-box-line > div,
.opened-dash-board-wrap .info-box-line > div a {
    flex: 0 0 auto;
    color: var(--medimo-ink);
    font-weight: 800;
}
.opened-dash-board-wrap .info-box-createlink {
    color: var(--medimo-primary) !important;
}
.opened-dash-board-wrap .info-box-weather {
    background: linear-gradient(145deg, #102d3a, #0a1b2b);
}
.opened-dash-board-wrap .info-box-weather .info-box-number {
    color: var(--medimo-primary);
    font-size: 24px;
    font-weight: 800;
}
.opened-dash-board-wrap .badge-info {
    color: #071522 !important;
    background: var(--medimo-primary) !important;
}
.opened-dash-board-wrap .badge-warning {
    color: #2a1b04 !important;
    background: #f5c66b !important;
}
#boxhalfleft > .box,
#boxhalfright > .box,
#boxhalfleft .box,
#boxhalfright .box {
    min-width: 0;
    margin-bottom: 16px;
    padding: 16px;
    color: var(--medimo-ink);
    background: var(--medimo-surface);
    border: 1px solid var(--medimo-border);
    border-radius: 14px;
    box-shadow: var(--medimo-shadow);
}
#boxhalfleft table,
#boxhalfright table {
    width: 100%;
}
#boxhalfleft tr.liste_titre,
#boxhalfright tr.liste_titre {
    background: #10283c !important;
}
.fichecenterbis .twocolumns {
    display: grid;
    grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
    gap: 16px;
    align-items: start;
}
.fichecenterbis .firstcolumn,
.fichecenterbis .secondcolumn {
    float: none;
    width: auto;
    min-width: 0;
}
@media (max-width: 900px) {
    .fichecenterbis .twocolumns {
        grid-template-columns: 1fr;
    }
}
@media (max-width: 600px) {
    .opened-dash-board-wrap .box-flex-container {
        grid-template-columns: 1fr;
        gap: 10px;
    }
    .opened-dash-board-wrap .info-box {
        min-height: 112px;
    }
    #boxhalfleft > .box,
    #boxhalfright > .box,
    #boxhalfleft .box,
    #boxhalfright .box {
        padding: 11px;
    }
}

