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
