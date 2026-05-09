<?php
/**
 * Shared helper functions.
 *
 * @package ZZJZCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Normalize konkurs section aliases.
 *
 * @param string $value Raw value.
 * @return string
 */
function zzjz_normalize_konkurs_section( $value ) {
	$value = sanitize_key( (string) $value );

	$map = array(
		'konkurs'  => 'konkurs',
		'konkursi' => 'konkurs',
		'odluka'   => 'odluka',
		'odluke'   => 'odluka',
	);

	return isset( $map[ $value ] ) ? $map[ $value ] : '';
}

/**
 * Get the public archive URL for a konkurs section.
 *
 * @param string $section Section slug.
 * @return string
 */
function zzjz_get_konkurs_archive_url( $section = '' ) {
	$section = zzjz_normalize_konkurs_section( $section );

	if ( 'odluka' === $section ) {
		return home_url( user_trailingslashit( 'odluke' ) );
	}

	if ( 'konkurs' === $section ) {
		return home_url( user_trailingslashit( 'konkursi' ) );
	}

	return home_url( user_trailingslashit( 'odluke-konkursi' ) );
}

/**
 * Get accepted term slugs for a section.
 *
 * Supports old plural term slugs too, because your old plugin used both forms.
 *
 * @param string $section Section.
 * @return array<int, string>
 */
function zzjz_get_konkurs_term_slugs_for_section( $section ) {
	$section = zzjz_normalize_konkurs_section( $section );

	if ( 'odluka' === $section ) {
		return array( 'odluka', 'odluke' );
	}

	return array( 'konkurs', 'konkursi' );
}

/**
 * Find which konkurs section belongs to a post.
 *
 * @param int $post_id Post ID.
 * @return string
 */
function zzjz_get_konkurs_section_for_post( $post_id ) {
	$terms = wp_get_post_terms(
		$post_id,
		'vrsta',
		array(
			'fields' => 'slugs',
		)
	);

	if ( is_wp_error( $terms ) || empty( $terms ) ) {
		return 'konkurs';
	}

	foreach ( $terms as $term_slug ) {
		$section = zzjz_normalize_konkurs_section( $term_slug );

		if ( $section ) {
			return $section;
		}
	}

	return 'konkurs';
}

/**
 * Get human-readable label for a konkurs section.
 *
 * @param string $section Section.
 * @return string
 */
function zzjz_get_konkurs_term_label( $section ) {
	$section = zzjz_normalize_konkurs_section( $section );

	if ( 'odluka' === $section ) {
		return __( 'Odluke', 'zzjz-core' );
	}

	return __( 'Konkursi', 'zzjz-core' );
}

/**
 * Get document extension from URL.
 *
 * @param string $url File URL.
 * @return string
 */
function zzjz_doc_ext_from_url( $url ) {
	$path = wp_parse_url( $url, PHP_URL_PATH );
	$ext  = $path ? strtolower( pathinfo( $path, PATHINFO_EXTENSION ) ) : '';

	return $ext ? sanitize_key( $ext ) : '';
}

/**
 * Build wp:file block content for an external or uploaded file URL.
 *
 * @param string $url   File URL.
 * @param string $title Optional title.
 * @return string
 */
function zzjz_build_file_block_content( $url, $title = '' ) {
	$url   = esc_url_raw( trim( (string) $url ) );
	$title = trim( (string) $title );

	if ( ! $url ) {
		return '';
	}

	if ( '' === $title ) {
		$path  = wp_parse_url( $url, PHP_URL_PATH );
		$title = $path ? basename( $path ) : __( 'Dokument', 'zzjz-core' );
	}

	$ext    = zzjz_doc_ext_from_url( $url );
	$att_id = function_exists( 'attachment_url_to_postid' ) ? (int) attachment_url_to_postid( $url ) : 0;

	$attrs = array(
		'href' => $url,
	);

	if ( $att_id ) {
		$attrs['id'] = $att_id;
	}

	if ( 'pdf' === $ext ) {
		$attrs['displayPreview'] = true;

		return '<!-- wp:file ' . wp_json_encode( $attrs ) . ' -->' . "\n"
			. '<div class="wp-block-file">'
			. '<object class="wp-block-file__embed" data="' . esc_url( $url ) . '" type="application/pdf" style="width:100%;height:600px" aria-label="' . esc_attr( $title ) . '"></object>'
			. '<a href="' . esc_url( $url ) . '">' . esc_html( $title ) . '</a>'
			. '<a href="' . esc_url( $url ) . '" class="wp-block-file__button wp-element-button" download>' . esc_html__( 'Download', 'zzjz-core' ) . '</a>'
			. '</div>' . "\n"
			. '<!-- /wp:file -->';
	}

	return '<!-- wp:file ' . wp_json_encode( $attrs ) . ' -->' . "\n"
		. '<div class="wp-block-file">'
		. '<a href="' . esc_url( $url ) . '">' . esc_html( $title ) . '</a>'
		. '<a href="' . esc_url( $url ) . '" class="wp-block-file__button wp-element-button" download>' . esc_html__( 'Download', 'zzjz-core' ) . '</a>'
		. '</div>' . "\n"
		. '<!-- /wp:file -->';
}