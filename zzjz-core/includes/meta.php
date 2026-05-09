<?php
/**
 * Registered post metadata.
 *
 * @package ZZJZCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Check whether the current user can edit registered post meta.
 *
 * @param bool   $allowed Existing allowed value.
 * @param string $meta_key Meta key.
 * @param int    $post_id Post ID.
 * @return bool
 */
function zzjz_core_can_edit_registered_meta( $allowed, $meta_key, $post_id ) {
	unset( $allowed, $meta_key );

	return current_user_can( 'edit_post', (int) $post_id );
}

/**
 * Register document metadata.
 *
 * Keeps both legacy and newer meta keys:
 * - pdf_url
 * - _zzjz_doc_url
 * - _zzjz_doc_type
 *
 * @return void
 */
function zzjz_core_register_document_meta() {
	$post_types = array( 'konkurs', 'bilten' );

	foreach ( $post_types as $post_type ) {
		register_post_meta(
			$post_type,
			'pdf_url',
			array(
				'type'              => 'string',
				'description'       => __( 'PDF dokument', 'zzjz-core' ),
				'single'            => true,
				'show_in_rest'      => true,
				'sanitize_callback' => 'esc_url_raw',
				'auth_callback'     => 'zzjz_core_can_edit_registered_meta',
			)
		);

		register_post_meta(
			$post_type,
			'_zzjz_doc_url',
			array(
				'type'              => 'string',
				'description'       => __( 'URL dokumenta', 'zzjz-core' ),
				'single'            => true,
				'show_in_rest'      => true,
				'sanitize_callback' => 'esc_url_raw',
				'auth_callback'     => 'zzjz_core_can_edit_registered_meta',
			)
		);

		register_post_meta(
			$post_type,
			'_zzjz_doc_type',
			array(
				'type'              => 'string',
				'description'       => __( 'Tip dokumenta', 'zzjz-core' ),
				'single'            => true,
				'show_in_rest'      => true,
				'sanitize_callback' => 'sanitize_key',
				'auth_callback'     => 'zzjz_core_can_edit_registered_meta',
			)
		);
	}
}
add_action( 'init', 'zzjz_core_register_document_meta' );

/**
 * Get the best available document URL for a post.
 *
 * @param int $post_id Post ID.
 * @return string
 */
function zzjz_core_get_document_url( $post_id ) {
	$post_id = absint( $post_id );

	if ( ! $post_id ) {
		return '';
	}

	$url = get_post_meta( $post_id, '_zzjz_doc_url', true );

	if ( ! $url ) {
		$url = get_post_meta( $post_id, 'pdf_url', true );
	}

	return $url ? esc_url_raw( $url ) : '';
}

/**
 * Get the document type/extension for a post.
 *
 * @param int $post_id Post ID.
 * @return string
 */
function zzjz_core_get_document_type( $post_id ) {
	$post_id = absint( $post_id );

	if ( ! $post_id ) {
		return '';
	}

	$type = get_post_meta( $post_id, '_zzjz_doc_type', true );

	if ( $type ) {
		return sanitize_key( $type );
	}

	$url = zzjz_core_get_document_url( $post_id );

	return $url ? zzjz_doc_ext_from_url( $url ) : '';
}

/**
 * Keep legacy/new document meta keys in sync.
 *
 * @param int     $post_id Post ID.
 * @param WP_Post $post    Post object.
 * @return void
 */
function zzjz_core_sync_document_meta( $post_id, $post ) {
	if ( ! $post instanceof WP_Post ) {
		return;
	}

	if ( wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) ) {
		return;
	}

	if ( ! in_array( $post->post_type, array( 'konkurs', 'bilten' ), true ) ) {
		return;
	}

	$doc_url = get_post_meta( $post_id, '_zzjz_doc_url', true );
	$pdf_url = get_post_meta( $post_id, 'pdf_url', true );

	$canonical_url = $doc_url ? $doc_url : $pdf_url;

	if ( ! $canonical_url ) {
		return;
	}

	$canonical_url = esc_url_raw( $canonical_url );

	update_post_meta( $post_id, '_zzjz_doc_url', $canonical_url );
	update_post_meta( $post_id, 'pdf_url', $canonical_url );

	$doc_type = get_post_meta( $post_id, '_zzjz_doc_type', true );

	if ( ! $doc_type ) {
		update_post_meta( $post_id, '_zzjz_doc_type', zzjz_doc_ext_from_url( $canonical_url ) );
	}
}
add_action( 'save_post_konkurs', 'zzjz_core_sync_document_meta', 20, 2 );
add_action( 'save_post_bilten', 'zzjz_core_sync_document_meta', 20, 2 );