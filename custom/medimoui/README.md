# Medimo UI module

A small, independent presentation layer for the Medimo Dolibarr installation.

## Safety design

- Does not edit Dolibarr core files.
- Does not run SQL or alter the database schema.
- Does not change accounting, inventory, invoice, or permission logic.
- Loads one stylesheet through Dolibarr's module CSS mechanism.
- Can be disabled by deactivating the module.
- Kept under `custom/medimoui`, separate from the core application.

The module is intended for Dolibarr 24.0+.

## Installation

1. Deploy this directory to the Dolibarr custom modules directory:
   `htdocs/custom/medimoui`.
2. Make sure the custom modules directory is enabled in the Dolibarr configuration.
3. As an administrator, open **Home → Setup → Modules/Applications**.
4. Find **MedimoUI** and activate it.
5. Clear the Dolibarr/browser cache and reload the page.

To roll back, deactivate **MedimoUI**. No database or business data cleanup is required.

## Upgrade notes

The module is isolated from Dolibarr core. During a Dolibarr upgrade, preserve the
`custom/medimoui` directory and verify the stylesheet after the upgrade. A major
Dolibarr UI change may require small CSS compatibility adjustments; the module
prevents core-file overwrite but cannot guarantee that every future UI selector
remains unchanged.
