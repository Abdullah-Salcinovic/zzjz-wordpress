<?php
/**
 * Custom post types and taxonomies.
 *
 * @package ZZJZCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register custom post types.
 *
 * @return void
 */
function zzjz_core_register_content_types() {
	register_post_type(
		'novost',
		array(
			'labels'       => array(
				'name'          => __( 'Novosti', 'zzjz-core' ),
				'singular_name' => __( 'Novost', 'zzjz-core' ),
				'add_new_item'  => __( 'Dodaj novu novost', 'zzjz-core' ),
				'edit_item'     => __( 'Uredi novost', 'zzjz-core' ),
				'new_item'      => __( 'Nova novost', 'zzjz-core' ),
				'view_item'     => __( 'Pogledaj novost', 'zzjz-core' ),
				'search_items'  => __( 'Pretraži novosti', 'zzjz-core' ),
			),
			'public'       => true,
			'show_in_rest' => true,
			'has_archive'  => true,
			'rewrite'      => array(
				'slug'       => 'novosti',
				'with_front' => false,
			),
			'menu_icon'    => 'dashicons-megaphone',
			'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions', 'author', 'custom-fields' ),
		)
	);

	register_post_type(
		'konkurs',
		array(
			'labels'       => array(
				'name'          => __( 'Odluke i konkursi', 'zzjz-core' ),
				'singular_name' => __( 'Konkurs/Odluka', 'zzjz-core' ),
				'add_new_item'  => __( 'Dodaj odluku ili konkurs', 'zzjz-core' ),
				'edit_item'     => __( 'Uredi odluku ili konkurs', 'zzjz-core' ),
				'new_item'      => __( 'Nova odluka ili konkurs', 'zzjz-core' ),
				'view_item'     => __( 'Pogledaj odluku ili konkurs', 'zzjz-core' ),
				'search_items'  => __( 'Pretraži odluke i konkurse', 'zzjz-core' ),
			),
			'public'       => true,
			'show_in_rest' => true,
			'has_archive'  => 'odluke-konkursi',
			'rewrite'      => array(
				'slug'       => 'odluke-konkursi',
				'with_front' => false,
			),
			'menu_icon'    => 'dashicons-clipboard',
			'supports'     => array( 'title', 'editor', 'excerpt', 'thumbnail', 'revisions', 'author' ),
		)
	);

	register_post_type(
		'bilten',
		array(
			'labels'       => array(
				'name'          => __( 'Bilteni', 'zzjz-core' ),
				'singular_name' => __( 'Bilten', 'zzjz-core' ),
				'add_new_item'  => __( 'Dodaj bilten', 'zzjz-core' ),
				'edit_item'     => __( 'Uredi bilten', 'zzjz-core' ),
			),
			'public'       => true,
			'show_in_rest' => true,
			'has_archive'  => true,
			'rewrite'      => array(
				'slug'       => 'bilteni',
				'with_front' => false,
			),
			'menu_icon'    => 'dashicons-media-document',
			'supports'     => array( 'title', 'editor', 'thumbnail', 'revisions', 'author' ),
		)
	);

	register_post_type(
		'sluzba',
		array(
			'labels'       => array(
				'name'          => __( 'Službe', 'zzjz-core' ),
				'singular_name' => __( 'Služba', 'zzjz-core' ),
				'add_new_item'  => __( 'Dodaj službu', 'zzjz-core' ),
				'edit_item'     => __( 'Uredi službu', 'zzjz-core' ),
			),
			'public'       => true,
			'show_in_rest' => true,
			'has_archive'  => true,
			'rewrite'      => array(
				'slug'       => 'sluzbe',
				'with_front' => false,
			),
			'menu_icon'    => 'dashicons-building',
			'supports'     => array( 'title', 'editor', 'thumbnail', 'revisions', 'author' ),
		)
	);
}
add_action( 'init', 'zzjz_core_register_content_types' );

/**
 * Register custom taxonomies.
 *
 * @return void
 */
function zzjz_core_register_taxonomies() {
	register_taxonomy(
		'kategorija-novosti',
		array( 'novost' ),
		array(
			'labels'       => array(
				'name'          => __( 'Kategorije novosti', 'zzjz-core' ),
				'singular_name' => __( 'Kategorija novosti', 'zzjz-core' ),
			),
			'public'       => true,
			'show_in_rest' => true,
			'hierarchical' => true,
			'rewrite'      => array(
				'slug'       => 'kategorija-novosti',
				'with_front' => false,
			),
		)
	);

	register_taxonomy(
		'vrsta',
		array( 'konkurs' ),
		array(
			'labels'       => array(
				'name'          => __( 'Vrste', 'zzjz-core' ),
				'singular_name' => __( 'Vrsta', 'zzjz-core' ),
				'menu_name'     => __( 'Vrsta', 'zzjz-core' ),
			),
			'public'       => true,
			'show_in_rest' => true,
			'hierarchical' => false,
			'rewrite'      => false,
		)
	);
}
add_action( 'init', 'zzjz_core_register_taxonomies' );

/**
 * Ensure default vrsta terms exist.
 *
 * @return void
 */
function zzjz_core_ensure_default_terms() {
	if ( ! taxonomy_exists( 'vrsta' ) ) {
		zzjz_core_register_taxonomies();
	}

	if ( ! term_exists( 'odluka', 'vrsta' ) ) {
		wp_insert_term(
			'Odluka',
			'vrsta',
			array(
				'slug' => 'odluka',
			)
		);
	}

	if ( ! term_exists( 'konkurs', 'vrsta' ) ) {
		wp_insert_term(
			'Konkurs',
			'vrsta',
			array(
				'slug' => 'konkurs',
			)
		);
	}
}

/**
 * Ensure default terms exist after taxonomy registration.
 *
 * @return void
 */
function zzjz_core_maybe_ensure_default_terms() {
	zzjz_core_ensure_default_terms();
}
add_action( 'init', 'zzjz_core_maybe_ensure_default_terms', 20 );

/**
 * Default new konkurs posts to the konkurs term.
 *
 * @param int $post_id Post ID.
 * @return void
 */
function zzjz_core_default_konkurs_term( $post_id ) {
	if ( wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) ) {
		return;
	}

	$terms = wp_get_post_terms(
		$post_id,
		'vrsta',
		array(
			'fields' => 'ids',
		)
	);

	if ( is_wp_error( $terms ) || ! empty( $terms ) ) {
		return;
	}

	$term = get_term_by( 'slug', 'konkurs', 'vrsta' );

	if ( $term instanceof WP_Term ) {
		wp_set_post_terms( $post_id, array( (int) $term->term_id ), 'vrsta', false );
	}
}
add_action( 'save_post_konkurs', 'zzjz_core_default_konkurs_term' );