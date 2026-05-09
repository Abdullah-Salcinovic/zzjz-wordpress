=== ZZJZ Core ===
Contributors: Abdullah Salcinovic
Tags: custom-post-types, admin, documents
Requires at least: 6.0
Tested up to: 6.5
Requires PHP: 7.4
Stable tag: 1.0.0
License: GPLv2 or later

Core content types, taxonomies, metadata, admin columns, and permalink utilities for the ZZJZ website.

== Description ==

ZZJZ Core contains site-specific WordPress functionality for the ZZJZ website.

It registers and manages:

* Novosti
* Odluke i konkursi
* Bilteni
* Službe
* document metadata
* custom rewrite rules
* admin columns
* admin filters
* document download shortcodes

This plugin intentionally does not contain frontend templates or visual styling. Presentation belongs in the active theme.

== Installation ==

1. Upload the `zzjz-core` folder to `/wp-content/plugins/`.
2. Activate the plugin in WordPress admin.
3. Go to Settings → Permalinks and save changes.
4. Confirm that custom archives and single URLs work.

== Frequently Asked Questions ==

= Does uninstalling the plugin delete website content? =

No. The uninstall routine only removes plugin-owned options. It does not delete posts, attachments, metadata, or taxonomy terms.

= Why are Odluke and Konkursi stored in one post type? =

They share the same editorial structure and are separated by the `vrsta` taxonomy. This keeps admin management simpler while still allowing separate public archives and canonical URLs.

= Where should templates and CSS live? =

In the active theme or child theme, not in this plugin.

== Changelog ==

= 1.0.0 =
* Initial cleaned plugin structure.
* Added custom post types.
* Added taxonomies.
* Added document metadata.
* Added custom rewrite handling.
* Added admin columns.
* Added admin filters.
* Added uninstall cleanup.