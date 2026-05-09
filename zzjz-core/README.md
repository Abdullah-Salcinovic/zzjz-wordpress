# ZZJZ Core

Core WordPress functionality for the ZZJZ website.

This plugin contains site-specific content architecture and admin utilities for:

- Novosti
- Odluke i konkursi
- Bilteni
- Službe
- document metadata
- custom archive/permalink handling
- admin list table improvements

Presentation, templates, layout, and frontend styling belong in the child theme.

## Structure

```txt
zzjz-core/
├── zzjz-core.php
├── uninstall.php
└── includes/
    ├── helpers.php
    ├── content-types.php
    ├── meta.php
    ├── rewrites.php
    ├── shortcodes.php
    ├── admin-columns.php
    └── admin-filters.php
````

## Responsibilities

### Plugin owns

* custom post types
* taxonomies
* registered metadata
* permalink/rewrite rules
* admin list columns
* admin filters
* document/PDF shortcodes

### Theme owns

* templates
* block patterns
* frontend layout
* styling
* visual shortcodes
* carousel display
* breadcrumbs

## Custom post types

### `novost`

Public news content.

Archive:

```txt
/novosti/
```

### `konkurs`

Used for both konkursi and odluke.

Canonical archives:

```txt
/konkursi/
/odluke/
```

Canonical singles:

```txt
/konkurs/example-title/
/odluka/example-title/
```

### `bilten`

Public bulletin/document content.

Archive:

```txt
/bilteni/
```

### `sluzba`

Public department/service content.

Archive:

```txt
/sluzbe/
```

## Taxonomies

### `kategorija-novosti`

Hierarchical taxonomy for Novosti.

### `vrsta`

Non-hierarchical taxonomy for Konkurs/Odluka classification.

Default terms:

* `konkurs`
* `odluka`

## Metadata

Document metadata is registered for:

* `konkurs`
* `bilten`

Supported keys:

```txt
pdf_url
_zzjz_doc_url
_zzjz_doc_type
```

The plugin keeps legacy and current document URL fields synchronized.

## Shortcodes

### `[zzjz_pdf]`

Renders a document download button using registered document metadata.

### `[konkurs_pdf]`

Legacy alias for `[zzjz_pdf]`.

## Admin features

### Novosti

Adds image preview column.

### Odluke i konkursi

Adds:

* Vrsta column
* Document column
* Vrsta filter
* document status filter

### Bilteni

Adds:

* Document column
* document status filter

### Službe

Adds image preview column.

## Development notes

After changing post type registration, taxonomy registration, or rewrite rules, flush permalinks:

```txt
WP Admin → Settings → Permalinks → Save Changes
```

## Safety

Uninstall cleanup removes only plugin-owned options.

It intentionally does not delete public content, uploaded media, document metadata, or taxonomy terms.