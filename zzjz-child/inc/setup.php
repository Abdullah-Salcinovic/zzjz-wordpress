<?php
/**
 * Theme setup.
 *
 * @package ZZJZ
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register theme supports and image sizes.
 *
 * @return void
 */
function zzjz_theme_setup() {
	load_child_theme_textdomain( 'zzjz', ZZJZ_THEME_PATH . '/languages' );

	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'post-thumbnails' );

	add_editor_style( 'style.css' );

	add_image_size( 'zzjz-hero', 1920, 700, true );
	add_image_size( 'zzjz-card', 800, 450, true );
}
add_action( 'after_setup_theme', 'zzjz_theme_setup' );