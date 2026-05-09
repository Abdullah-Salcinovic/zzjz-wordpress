<?php
/**
 * Plugin Name: ZZJZ Core
 * Description: Core content types, taxonomies, metadata, and utilities for the ZZJZ website.
 * Version: 1.0.0
 * Author: Abdullah Salcinovic
 * Text Domain: zzjz-core
 * Domain Path: /languages
 *
 * @package ZZJZCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'ZZJZ_CORE_VERSION', '1.0.0' );
define( 'ZZJZ_CORE_FILE', __FILE__ );
define( 'ZZJZ_CORE_PATH', plugin_dir_path( __FILE__ ) );
define( 'ZZJZ_CORE_URL', plugin_dir_url( __FILE__ ) );

require_once ZZJZ_CORE_PATH . 'includes/helpers.php';
require_once ZZJZ_CORE_PATH . 'includes/content-types.php';
require_once ZZJZ_CORE_PATH . 'includes/meta.php';
require_once ZZJZ_CORE_PATH . 'includes/rewrites.php';
require_once ZZJZ_CORE_PATH . 'includes/shortcodes.php';
require_once ZZJZ_CORE_PATH . 'includes/admin-columns.php';
require_once ZZJZ_CORE_PATH . 'includes/admin-filters.php';
require_once ZZJZ_CORE_PATH . 'includes/document-metabox.php';
//require_once ZZJZ_CORE_PATH . 'includes/image-tools.php';

if ( defined( 'ZZJZ_CORE_ENABLE_ADMIN_TOOLS' ) && true === ZZJZ_CORE_ENABLE_ADMIN_TOOLS ) {
	require_once ZZJZ_CORE_PATH . 'admin-tools/loader.php';
}

/**
 * Plugin activation.
 *
 * @return void
 */
function zzjz_core_activate() {
	zzjz_core_register_content_types();
	zzjz_core_register_taxonomies();
	zzjz_core_ensure_default_terms();
	zzjz_add_vrsta_rewrite_rules();

	update_option( 'zzjz_core_version', ZZJZ_CORE_VERSION, false );

	flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'zzjz_core_activate' );

/**
 * Plugin deactivation.
 *
 * @return void
 */
function zzjz_core_deactivate() {
	flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'zzjz_core_deactivate' );