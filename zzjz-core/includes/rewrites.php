<?php
/**
 * Custom rewrite rules for konkurs/odluka URLs.
 *
 * @package ZZJZCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Add custom rewrite rules.
 *
 * @return void
 */
function zzjz_add_vrsta_rewrite_rules() {
	add_rewrite_rule(
		'^konkursi/?$',
		'index.php?post_type=konkurs&zzjz_konkurs_section=konkurs',
		'top'
	);

	add_rewrite_rule(
		'^odluke/?$',
		'index.php?post_type=konkurs&zzjz_konkurs_section=odluka',
		'top'
	);

	add_rewrite_rule(
		'^konkurs/?$',
		'index.php?post_type=konkurs&zzjz_konkurs_section=konkurs&zzjz_legacy_archive=1',
		'top'
	);

	add_rewrite_rule(
		'^odluka/?$',
		'index.php?post_type=konkurs&zzjz_konkurs_section=odluka&zzjz_legacy_archive=1',
		'top'
	);

	add_rewrite_rule(
		'^(konkurs|odluka)/([^/]+)/?$',
		'index.php?post_type=konkurs&name=$matches[2]&zzjz_konkurs_section=$matches[1]',
		'top'
	);

	add_rewrite_rule(
		'^(konkursi|odluke)/([^/]+)/?$',
		'index.php?post_type=konkurs&name=$matches[2]&zzjz_konkurs_section=$matches[1]&zzjz_legacy_konkurs=1',
		'top'
	);
}
add_action( 'init', 'zzjz_add_vrsta_rewrite_rules', 20 );

/**
 * Register custom query vars.
 *
 * @param array<int, string> $vars Query vars.
 * @return array<int, string>
 */
function zzjz_core_register_query_vars( $vars ) {
	$vars[] = 'zzjz_konkurs_section';
	$vars[] = 'zzjz_legacy_konkurs';
	$vars[] = 'zzjz_legacy_archive';

	return $vars;
}
add_filter( 'query_vars', 'zzjz_core_register_query_vars' );

/**
 * Filter konkurs archive/single queries by section.
 *
 * @param WP_Query $query Query object.
 * @return void
 */
function zzjz_core_filter_konkurs_queries( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}

	$section = zzjz_normalize_konkurs_section( $query->get( 'zzjz_konkurs_section' ) );

	if ( ! $section ) {
		return;
	}

	$query->set( 'post_type', 'konkurs' );

	$query->set(
		'tax_query',
		array(
			array(
				'taxonomy' => 'vrsta',
				'field'    => 'slug',
				'terms'    => zzjz_get_konkurs_term_slugs_for_section( $section ),
				'operator' => 'IN',
			),
		)
	);
}
add_action( 'pre_get_posts', 'zzjz_core_filter_konkurs_queries', 20 );

/**
 * Generate canonical single URLs for konkurs posts.
 *
 * @param string  $post_link Current permalink.
 * @param WP_Post $post      Post object.
 * @return string
 */
function zzjz_core_konkurs_permalink( $post_link, $post ) {
	if ( ! $post instanceof WP_Post || 'konkurs' !== $post->post_type ) {
		return $post_link;
	}

	$section = zzjz_get_konkurs_section_for_post( $post->ID );

	return home_url( user_trailingslashit( $section . '/' . $post->post_name ) );
}
add_filter( 'post_type_link', 'zzjz_core_konkurs_permalink', 20, 2 );

/**
 * Generate canonical vrsta term URLs.
 *
 * @param string  $termlink Term URL.
 * @param WP_Term $term     Term object.
 * @param string  $taxonomy Taxonomy name.
 * @return string
 */
function zzjz_core_vrsta_term_link( $termlink, $term, $taxonomy ) {
	if ( 'vrsta' !== $taxonomy || ! $term instanceof WP_Term ) {
		return $termlink;
	}

	$section = zzjz_normalize_konkurs_section( $term->slug );

	if ( ! $section ) {
		return $termlink;
	}

	return zzjz_get_konkurs_archive_url( $section );
}
add_filter( 'term_link', 'zzjz_core_vrsta_term_link', 20, 3 );

/**
 * Prevent WordPress canonical redirects from fighting custom routes.
 *
 * @param string|false $redirect  Redirect URL.
 * @param string       $requested Requested URL.
 * @return string|false
 */
function zzjz_core_disable_custom_route_canonical_redirects( $redirect, $requested ) {
	$path = trim( (string) wp_parse_url( $requested, PHP_URL_PATH ), '/' );

	if ( preg_match( '#^(konkurs|odluka|konkursi|odluke)(/.*)?$#', $path ) ) {
		return false;
	}

	return $redirect;
}
add_filter( 'redirect_canonical', 'zzjz_core_disable_custom_route_canonical_redirects', 20, 2 );

/**
 * Redirect legacy konkurs URLs to canonical URLs.
 *
 * @return void
 */
function zzjz_core_redirect_legacy_konkurs_urls() {
	if ( get_query_var( 'zzjz_legacy_archive' ) ) {
		$section = zzjz_normalize_konkurs_section( get_query_var( 'zzjz_konkurs_section' ) );
		$target  = zzjz_get_konkurs_archive_url( $section );

		if ( $target ) {
			wp_safe_redirect( $target, 301 );
			exit;
		}
	}

	if ( is_singular( 'konkurs' ) ) {
		$target = get_permalink();

		if ( ! $target ) {
			return;
		}

		$request_uri  = isset( $_SERVER['REQUEST_URI'] )
			? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) )
			: '/';

		$current_path = untrailingslashit( (string) wp_parse_url( $request_uri, PHP_URL_PATH ) );
		$target_path  = untrailingslashit( (string) wp_parse_url( $target, PHP_URL_PATH ) );

		if ( $current_path && $target_path && $current_path !== $target_path ) {
			wp_safe_redirect( $target, 301 );
			exit;
		}
	}
}
add_action( 'template_redirect', 'zzjz_core_redirect_legacy_konkurs_urls', 20 );