# ZZJZ HNK WordPress Website

Custom WordPress implementation for the Zavod za javno zdravstvo HNK website.

The project is split into a presentation layer handled by a child theme and a functionality layer handled by a custom core plugin.

## Project structure

```txt
wp-content/
├── themes/
│   └── zzjz-child/
│       ├── functions.php
│       ├── theme.json
│       ├── style.css
│       ├── templates/
│       ├── parts/
│       ├── patterns/
│       ├── inc/
│       └── js/
└── plugins/
    └── zzjz-core/
        ├── zzjz-core.php
        ├── includes/
        ├── admin-tools/
        └── uninstall.php
````

## Theme responsibilities

The child theme handles the visual presentation of the website:

* block templates for pages, archives, and single posts
* header and footer template parts
* custom block patterns
* responsive card/archive layouts
* homepage carousel JavaScript
* design tokens through `theme.json`
* frontend styling through `style.css`

## Plugin responsibilities

The custom plugin contains site-specific functionality:

* custom post types:

  * Novosti
  * Konkursi / Odluke
  * Bilteni
  * Službe
* custom taxonomies for document categorization
* metadata fields for document/PDF URLs
* custom admin columns and filters
* document metabox for editors
* shortcodes for document buttons
* custom rewrite rules and legacy redirects

## Architecture decisions

Theme and plugin responsibilities are intentionally separated.

The theme controls layout and presentation, while the plugin owns content types, metadata, admin functionality, and URL behavior. This keeps the content model available even if the theme is changed later.

## Editor workflow

Editors can manage documents directly from the WordPress admin using custom metabox fields. Document links are displayed on the frontend through reusable shortcodes and template blocks.

## Frontend features

* responsive archives
* document cards
* single post templates
* breadcrumb shortcode
* hero carousel
* reusable block patterns
* mobile-friendly layout

## Notes

This project was built as a custom WordPress solution rather than a generic page-builder implementation. The goal was to keep the site maintainable, editor-friendly, and structured around real institutional content.