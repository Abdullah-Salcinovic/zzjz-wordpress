# ZZJZ Admin Tools

This folder is for one-time migration, repair, and import tools.

These files are not loaded during normal plugin runtime.

To enable them temporarily, define this constant in `wp-config.php` or local development config:

```php
define( 'ZZJZ_CORE_ENABLE_ADMIN_TOOLS', true );
````

Then visit:

```txt
WP Admin → Tools → ZZJZ Admin Tools
```

## Rules

* Do not enable these tools permanently.
* Do not run these tools without a database backup.
* Do not put normal plugin functionality here.
* Every destructive action must use:

  * `current_user_can( 'manage_options' )`
  * `check_admin_referer()`
  * clear confirmation UI
  * a dry-run mode where possible

## Examples of code that belongs here

* importing old posts into `novost`
* repairing legacy page content
* migrating classic menus to navigation blocks
* fixing empty konkurs records
* syncing old document fields after an import

## Examples of code that does not belong here

* custom post type registration
* taxonomy registration
* frontend shortcodes
* public rewrite rules
* admin list columns
* normal editor UI