<?php
/* Copyright (C) 2026 Media Store RTL
 * License: GPL-3.0-or-later
 */
header('Content-Type: text/css; charset=UTF-8');
?>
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
    font-family: Tahoma, "Segoe UI", Arial, sans-serif;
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
div.titre inline-block,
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
