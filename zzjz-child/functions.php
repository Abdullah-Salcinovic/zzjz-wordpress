<?php
/**
 * Theme bootstrap file.
 *
 * @package ZZJZ
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$zzjz_theme = wp_get_theme();

define( 'ZZJZ_THEME_VERSION', $zzjz_theme->get( 'Version' ) ? $zzjz_theme->get( 'Version' ) : '1.0.0' );
define( 'ZZJZ_THEME_PATH', get_stylesheet_directory() );
define( 'ZZJZ_THEME_URL', get_stylesheet_directory_uri() );

require_once ZZJZ_THEME_PATH . '/inc/setup.php';
require_once ZZJZ_THEME_PATH . '/inc/assets.php';
require_once ZZJZ_THEME_PATH . '/inc/block-styles.php';
require_once ZZJZ_THEME_PATH . '/inc/block-patterns.php';
require_once ZZJZ_THEME_PATH . '/inc/shortcodes.php';
require_once ZZJZ_THEME_PATH . '/inc/archive.php';