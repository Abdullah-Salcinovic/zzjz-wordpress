<?php
/**
 * Custom block styles.
 *
 * @package ZZJZ
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register custom block styles.
 *
 * @return void
 */
function zzjz_theme_register_block_styles() {
	register_block_style(
		'core/group',
		array(
			'name'  => 'card',
			'label' => __( 'Kartica', 'zzjz' ),
		)
	);

	register_block_style(
		'core/post-date',
		array(
			'name'  => 'pill',
			'label' => __( 'Pill', 'zzjz' ),
		)
	);

	register_block_style(
		'core/button',
		array(
			'name'  => 'outline',
			'label' => __( 'Outline', 'zzjz' ),
		)
	);

	register_block_style(
		'core/group',
		array(
			'name'  => 'alert-info',
			'label' => __( 'Hero – Info', 'zzjz' ),
		)
	);

	register_block_style(
		'core/group',
		array(
			'name'  => 'alert-warning',
			'label' => __( 'Hero – Upozorenje', 'zzjz' ),
		)
	);

	register_block_style(
		'core/group',
		array(
			'name'  => 'alert-success',
			'label' => __( 'Hero – Uspjeh', 'zzjz' ),
		)
	);

	register_block_style(
		'core/group',
		array(
			'name'  => 'card-hover',
			'label' => __( 'Kartica (Hover)', 'zzjz' ),
		)
	);

	register_block_style(
		'core/group',
		array(
			'name'  => 'card-gradient',
			'label' => __( 'Kartica (Gradijent)', 'zzjz' ),
		)
	);
}
add_action( 'init', 'zzjz_theme_register_block_styles' );

/**
 * Register custom pattern category.
 *
 * @return void
 */
function zzjz_theme_register_block_pattern_category() {
	if ( ! function_exists( 'register_block_pattern_category' ) ) {
		return;
	}

	register_block_pattern_category(
		'zzjz',
		array(
			'label' => __( 'ZZJZ', 'zzjz' ),
		)
	);
}
add_action( 'init', 'zzjz_theme_register_block_pattern_category', 1 );