<?php
/**
 * Archive title cleanup.
 *
 * @package ZZJZ
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_filter( 'get_the_archive_title_prefix', '__return_empty_string' );

/**
 * Customize archive titles.
 *
 * @param string $title Archive title.
 * @return string
 */
function zzjz_theme_archive_title( $title ) {
	if ( is_tax( 'vrsta' ) ) {
		$term = get_queried_object();

		return $term instanceof WP_Term ? $term->name : $title;
	}

	return $title;
}
add_filter( 'get_the_archive_title', 'zzjz_theme_archive_title' );