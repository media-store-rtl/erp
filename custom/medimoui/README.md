# MedimoUI — Dolibarr presentation module

MedimoUI is an independently deployable presentation layer for the Medimo Dolibarr installation.

## Upgrade-safe design

- All MedimoUI styling is stored under `custom/medimoui`.
- Do not edit Dolibarr core templates or theme files for visual changes.
- The module loads its stylesheet and JavaScript through Dolibarr's module asset mechanism.
- The workspace adds a keyboard-accessible quick launcher (Ctrl/Cmd + K), navigation filtering, collapsible native menu groups, RTL dashboard hierarchy, and more readable list/form styling.
- Navigation enhancements only expose links already rendered for the signed-in user; they do not bypass Dolibarr permissions.
- Login-page styling is scoped to `body.bodylogin`; it does not replace the login form or alter authentication logic.
- The original Dolibarr login template, CSRF field, POST action, and icon markup remain upstream-owned.
- No SQL, schema changes, accounting, inventory, invoice, permission, or authentication logic is added.
- Deactivating MedimoUI removes its custom stylesheet; the upstream Dolibarr appearance is restored.

## Installation

1. Deploy this directory to `htdocs/custom/medimoui`.
2. Ensure the custom modules directory is enabled.
3. Activate **MedimoUI** under **Home → Setup → Modules/Applications**.
4. Clear Dolibarr and browser caches, then verify both the authenticated interface and login page.

## Upgrade procedure

For every Dolibarr upgrade:

1. Back up the application and database.
2. Upgrade a staging copy first; preserve `htdocs/custom/medimoui`.
3. Confirm that Dolibarr still loads the module stylesheet on both authenticated pages and the login page.
4. Check dashboard, navigation, list pages, forms, detail cards, alerts, and mobile layouts.
5. Check browser console and PHP logs; verify login form submission and CSRF handling without changing authentication code.
6. Record the tested Dolibarr version and results before production rollout.

Dolibarr may change markup and CSS classes between releases. The module avoids core-file overwrite, but no external stylesheet can guarantee identical rendering across every future version. If selectors become incompatible, adjust only this module and retest on staging.

## Compatibility and rollback

- Minimum declared Dolibarr version: 24.0.
- Current module release: 1.2.0.
- Rollback: deactivate MedimoUI. No database or business-data cleanup is required.

## Important limitation

The stylesheet's presence in the module does not itself prove that the login page receives module CSS in every Dolibarr configuration. Verify this on staging after activation. If the installed Dolibarr version does not enqueue module CSS before login, use a supported external integration point; do not reinsert custom CSS into `core/tpl/login.tpl.php`.
