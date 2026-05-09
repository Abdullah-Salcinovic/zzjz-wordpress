<?php
/**
 * Frontend assets.
 *
 * @package ZZJZ
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Return a file version based on filemtime, falling back to theme version.
 *
 * @param string $relative_path File path relative to the child theme root.
 * @return string
 */
function zzjz_theme_asset_version( $relative_path ) {
	$file_path = ZZJZ_THEME_PATH . '/' . ltrim( $relative_path, '/' );

	if ( file_exists( $file_path ) ) {
		return (string) filemtime( $file_path );
	}

	return ZZJZ_THEME_VERSION;
}

/**
 * Determine whether the carousel assets are needed.
 *
 * @return bool
 */
function zzjz_theme_needs_carousel_assets() {
	if ( is_front_page() ) {
		return true;
	}

	if ( ! is_singular() ) {
		return false;
	}

	$post = get_post();

	return $post instanceof WP_Post && has_shortcode( $post->post_content, 'zzjz_hero_carousel' );
}

/**
 * Enqueue frontend assets.
 *
 * @return void
 */
function zzjz_theme_enqueue_assets() {
	wp_enqueue_style(
		'zzjz-child',
		get_stylesheet_uri(),
		array(),
		zzjz_theme_asset_version( 'style.css' )
	);

	wp_enqueue_style(
		'zzjz-google-fonts',
		'https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&family=Roboto+Condensed:wght@600;700&display=swap',
		array(),
		null
	);

	if ( zzjz_theme_needs_carousel_assets() ) {
		wp_enqueue_script(
			'zzjz-carousel',
			ZZJZ_THEME_URL . '/js/carousel.js',
			array(),
			zzjz_theme_asset_version( 'js/carousel.js' ),
			true
		);

		if ( file_exists( ZZJZ_THEME_PATH . '/css/carousel.css' ) ) {
			wp_enqueue_style(
				'zzjz-carousel',
				ZZJZ_THEME_URL . '/css/carousel.css',
				array(),
				zzjz_theme_asset_version( 'css/carousel.css' )
			);
		}
	}

	if ( file_exists( ZZJZ_THEME_PATH . '/assets/js/app.js' ) ) {
		wp_enqueue_script(
			'zzjz-app',
			ZZJZ_THEME_URL . '/assets/js/app.js',
			array(),
			zzjz_theme_asset_version( 'assets/js/app.js' ),
			true
		);
	}
}
add_action( 'wp_enqueue_scripts', 'zzjz_theme_enqueue_assets', 20 );