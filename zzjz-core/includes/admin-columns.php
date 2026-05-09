<?php
/**
 * Admin list table columns for ZZJZ content types.
 *
 * @package ZZJZCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register plugin admin hooks.
 *
 * @return void
 */
function zzjz_core_register_admin_columns() {
	add_filter( 'manage_novost_posts_columns', 'zzjz_core_novost_columns' );
	add_action( 'manage_novost_posts_custom_column', 'zzjz_core_render_novost_column', 10, 2 );

	add_filter( 'manage_konkurs_posts_columns', 'zzjz_core_konkurs_columns' );
	add_action( 'manage_konkurs_posts_custom_column', 'zzjz_core_render_konkurs_column', 10, 2 );

	add_filter( 'manage_bilten_posts_columns', 'zzjz_core_bilten_columns' );
	add_action( 'manage_bilten_posts_custom_column', 'zzjz_core_render_bilten_column', 10, 2 );

	add_filter( 'manage_sluzba_posts_columns', 'zzjz_core_sluzba_columns' );
	add_action( 'manage_sluzba_posts_custom_column', 'zzjz_core_render_sluzba_column', 10, 2 );

	add_action( 'admin_head', 'zzjz_core_admin_column_styles' );
}
add_action( 'admin_init', 'zzjz_core_register_admin_columns' );

/**
 * Novosti columns.
 *
 * @param array<string, string> $columns Existing columns.
 * @return array<string, string>
 */
function zzjz_core_novost_columns( $columns ) {
	$new_columns = array();

	foreach ( $columns as $key => $label ) {
		if ( 'date' === $key ) {
			$new_columns['zzjz_thumbnail'] = __( 'Slika', 'zzjz-core' );
		}

		$new_columns[ $key ] = $label;
	}

	return $new_columns;
}

/**
 * Render Novosti custom columns.
 *
 * @param string $column  Column key.
 * @param int    $post_id Post ID.
 * @return void
 */
function zzjz_core_render_novost_column( $column, $post_id ) {
	if ( 'zzjz_thumbnail' === $column ) {
		zzjz_core_render_admin_thumbnail( $post_id );
	}
}

/**
 * Konkurs columns.
 *
 * @param array<string, string> $columns Existing columns.
 * @return array<string, string>
 */
function zzjz_core_konkurs_columns( $columns ) {
	$new_columns = array();

	foreach ( $columns as $key => $label ) {
		if ( 'date' === $key ) {
			$new_columns['zzjz_vrsta']    = __( 'Vrsta', 'zzjz-core' );
			$new_columns['zzjz_document'] = __( 'Dokument', 'zzjz-core' );
		}

		$new_columns[ $key ] = $label;
	}

	return $new_columns;
}

/**
 * Render Konkurs custom columns.
 *
 * @param string $column  Column key.
 * @param int    $post_id Post ID.
 * @return void
 */
function zzjz_core_render_konkurs_column( $column, $post_id ) {
	if ( 'zzjz_vrsta' === $column ) {
		zzjz_core_render_vrsta_column( $post_id );
		return;
	}

	if ( 'zzjz_document' === $column ) {
		zzjz_core_render_document_column( $post_id );
	}
}

/**
 * Bilten columns.
 *
 * @param array<string, string> $columns Existing columns.
 * @return array<string, string>
 */
function zzjz_core_bilten_columns( $columns ) {
	$new_columns = array();

	foreach ( $columns as $key => $label ) {
		if ( 'date' === $key ) {
			$new_columns['zzjz_document'] = __( 'Dokument', 'zzjz-core' );
		}

		$new_columns[ $key ] = $label;
	}

	return $new_columns;
}

/**
 * Render Bilten custom columns.
 *
 * @param string $column  Column key.
 * @param int    $post_id Post ID.
 * @return void
 */
function zzjz_core_render_bilten_column( $column, $post_id ) {
	if ( 'zzjz_document' === $column ) {
		zzjz_core_render_document_column( $post_id );
	}
}

/**
 * Služba columns.
 *
 * @param array<string, string> $columns Existing columns.
 * @return array<string, string>
 */
function zzjz_core_sluzba_columns( $columns ) {
	$new_columns = array();

	foreach ( $columns as $key => $label ) {
		if ( 'date' === $key ) {
			$new_columns['zzjz_thumbnail'] = __( 'Slika', 'zzjz-core' );
		}

		$new_columns[ $key ] = $label;
	}

	return $new_columns;
}

/**
 * Render Služba custom columns.
 *
 * @param string $column  Column key.
 * @param int    $post_id Post ID.
 * @return void
 */
function zzjz_core_render_sluzba_column( $column, $post_id ) {
	if ( 'zzjz_thumbnail' === $column ) {
		zzjz_core_render_admin_thumbnail( $post_id );
	}
}

/**
 * Render admin thumbnail.
 *
 * @param int $post_id Post ID.
 * @return void
 */
function zzjz_core_render_admin_thumbnail( $post_id ) {
	if ( has_post_thumbnail( $post_id ) ) {
		echo get_the_post_thumbnail(
			$post_id,
			array( 72, 72 ),
			array(
				'class'   => 'zzjz-admin-thumb',
				'loading' => 'lazy',
			)
		);
		return;
	}

	echo '<span class="zzjz-admin-muted">' . esc_html__( 'Nema slike', 'zzjz-core' ) . '</span>';
}

/**
 * Render vrsta taxonomy column.
 *
 * @param int $post_id Post ID.
 * @return void
 */
function zzjz_core_render_vrsta_column( $post_id ) {
	$terms = get_the_terms( $post_id, 'vrsta' );

	if ( is_wp_error( $terms ) || empty( $terms ) ) {
		echo '<span class="zzjz-admin-muted">' . esc_html__( 'Nije postavljeno', 'zzjz-core' ) . '</span>';
		return;
	}

	$term_links = array();

	foreach ( $terms as $term ) {
		$filter_url = add_query_arg(
			array(
				'post_type' => 'konkurs',
				'vrsta'     => $term->slug,
			),
			admin_url( 'edit.php' )
		);

		$term_links[] = sprintf(
			'<a href="%1$s">%2$s</a>',
			esc_url( $filter_url ),
			esc_html( $term->name )
		);
	}

	echo wp_kses_post( implode( ', ', $term_links ) );
}

/**
 * Render document column.
 *
 * @param int $post_id Post ID.
 * @return void
 */
function zzjz_core_render_document_column( $post_id ) {
	$url = function_exists( 'zzjz_core_get_document_url' )
		? zzjz_core_get_document_url( $post_id )
		: '';

	if ( ! $url ) {
		echo '<span class="zzjz-admin-muted">' . esc_html__( 'Nema dokumenta', 'zzjz-core' ) . '</span>';
		return;
	}

	$type = function_exists( 'zzjz_core_get_document_type' )
		? zzjz_core_get_document_type( $post_id )
		: '';

	$label = $type ? strtoupper( $type ) : __( 'Otvori', 'zzjz-core' );

	printf(
		'<a class="button button-small" href="%1$s" target="_blank" rel="noopener">%2$s</a>',
		esc_url( $url ),
		esc_html( $label )
	);
}

/**
 * Admin column styles.
 *
 * @return void
 */
function zzjz_core_admin_column_styles() {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;

	if ( ! $screen || ! in_array( $screen->post_type, array( 'novost', 'konkurs', 'bilten', 'sluzba' ), true ) ) {
		return;
	}

	?>
	<style>
		.column-zzjz_thumbnail {
			width: 90px;
		}

		.column-zzjz_document {
			width: 120px;
		}

		.column-zzjz_vrsta {
			width: 160px;
		}

		.zzjz-admin-thumb {
			width: 72px;
			height: 72px;
			object-fit: cover;
			border-radius: 6px;
			background: #f0f0f1;
		}

		.zzjz-admin-muted {
			color: #646970;
			font-style: italic;
		}
	</style>
	<?php
}