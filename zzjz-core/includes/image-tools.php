<?php
/**
 * Editor image tools for Novosti/posts.
 *
 * @package ZZJZCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Get post types where image tools should appear.
 *
 * @return array<int, string>
 */
function zzjz_core_image_tool_post_types() {
	return array( 'post', 'novost' );
}

/**
 * Register image prompt post meta.
 *
 * @return void
 */
function zzjz_core_register_image_prompt_meta() {
	foreach ( zzjz_core_image_tool_post_types() as $post_type ) {
		register_post_meta(
			$post_type,
			'_zzjz_image_prompt',
			array(
				'type'              => 'string',
				'description'       => __( 'Editorial image prompt or image direction.', 'zzjz-core' ),
				'single'            => true,
				'show_in_rest'      => true,
				'sanitize_callback' => 'sanitize_textarea_field',
				'auth_callback'     => 'zzjz_core_can_edit_image_prompt_meta',
			)
		);
	}
}
add_action( 'init', 'zzjz_core_register_image_prompt_meta' );

/**
 * Check if user can edit image prompt meta.
 *
 * @param bool   $allowed Existing permission value.
 * @param string $meta_key Meta key.
 * @param int    $post_id Post ID.
 * @return bool
 */
function zzjz_core_can_edit_image_prompt_meta( $allowed, $meta_key, $post_id ) {
	unset( $allowed, $meta_key );

	return current_user_can( 'edit_post', (int) $post_id );
}

/**
 * Enqueue editor image tools.
 *
 * @return void
 */
function zzjz_core_enqueue_editor_image_tools() {
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;

	if ( ! $screen || ! in_array( $screen->post_type, zzjz_core_image_tool_post_types(), true ) ) {
		return;
	}

	$script_path = ZZJZ_CORE_PATH . 'assets/js/editor-image-tools.js';
	$script_url  = ZZJZ_CORE_URL . 'assets/js/editor-image-tools.js';

	wp_enqueue_script(
		'zzjz-core-editor-image-tools',
		$script_url,
		array(
			'wp-api-fetch',
			'wp-components',
			'wp-compose',
			'wp-data',
			'wp-edit-post',
			'wp-element',
			'wp-i18n',
			'wp-plugins',
		),
		file_exists( $script_path ) ? (string) filemtime( $script_path ) : ZZJZ_CORE_VERSION,
		true
	);
}
add_action( 'enqueue_block_editor_assets', 'zzjz_core_enqueue_editor_image_tools' );

/**
 * Register image tools REST routes.
 *
 * @return void
 */
function zzjz_core_register_image_tool_routes() {
	register_rest_route(
		'zzjz-core/v1',
		'/featured-image/(?P<post_id>\d+)/check',
		array(
			'methods'             => WP_REST_Server::READABLE,
			'callback'            => 'zzjz_core_rest_check_featured_image',
			'permission_callback' => 'zzjz_core_rest_can_edit_post',
			'args'                => array(
				'post_id' => array(
					'type'              => 'integer',
					'required'          => true,
					'sanitize_callback' => 'absint',
				),
			),
		)
	);

	register_rest_route(
		'zzjz-core/v1',
		'/featured-image/(?P<post_id>\d+)/regenerate',
		array(
			'methods'             => WP_REST_Server::CREATABLE,
			'callback'            => 'zzjz_core_rest_regenerate_featured_image',
			'permission_callback' => 'zzjz_core_rest_can_edit_post',
			'args'                => array(
				'post_id' => array(
					'type'              => 'integer',
					'required'          => true,
					'sanitize_callback' => 'absint',
				),
			),
		)
	);
}
add_action( 'rest_api_init', 'zzjz_core_register_image_tool_routes' );

/**
 * REST permission callback.
 *
 * @param WP_REST_Request $request Request object.
 * @return bool
 */
function zzjz_core_rest_can_edit_post( WP_REST_Request $request ) {
	$post_id = absint( $request->get_param( 'post_id' ) );

	return $post_id && current_user_can( 'edit_post', $post_id );
}

/**
 * Check featured image.
 *
 * @param WP_REST_Request $request Request object.
 * @return WP_REST_Response
 */
function zzjz_core_rest_check_featured_image( WP_REST_Request $request ) {
	$post_id = absint( $request->get_param( 'post_id' ) );

	return rest_ensure_response( zzjz_core_get_featured_image_report( $post_id ) );
}

/**
 * Regenerate image sizes for the featured image.
 *
 * @param WP_REST_Request $request Request object.
 * @return WP_REST_Response|WP_Error
 */
function zzjz_core_rest_regenerate_featured_image( WP_REST_Request $request ) {
	$post_id       = absint( $request->get_param( 'post_id' ) );
	$attachment_id = get_post_thumbnail_id( $post_id );

	if ( ! $attachment_id ) {
		return new WP_Error(
			'zzjz_no_featured_image',
			__( 'This post does not have a featured image.', 'zzjz-core' ),
			array( 'status' => 400 )
		);
	}

	if ( ! current_user_can( 'edit_post', $attachment_id ) ) {
		return new WP_Error(
			'zzjz_cannot_edit_attachment',
			__( 'You are not allowed to edit this image.', 'zzjz-core' ),
			array( 'status' => 403 )
		);
	}

	$file = get_attached_file( $attachment_id );

	if ( ! $file || ! file_exists( $file ) ) {
		return new WP_Error(
			'zzjz_missing_file',
			__( 'The image file could not be found on disk.', 'zzjz-core' ),
			array( 'status' => 404 )
		);
	}

	require_once ABSPATH . 'wp-admin/includes/image.php';

	$metadata = wp_generate_attachment_metadata( $attachment_id, $file );

	if ( is_wp_error( $metadata ) || empty( $metadata ) ) {
		return new WP_Error(
			'zzjz_regeneration_failed',
			__( 'Image size regeneration failed.', 'zzjz-core' ),
			array( 'status' => 500 )
		);
	}

	wp_update_attachment_metadata( $attachment_id, $metadata );

	return rest_ensure_response( zzjz_core_get_featured_image_report( $post_id ) );
}

/**
 * Build a featured image report.
 *
 * @param int $post_id Post ID.
 * @return array<string, mixed>
 */
function zzjz_core_get_featured_image_report( $post_id ) {
	$post_id       = absint( $post_id );
	$attachment_id = get_post_thumbnail_id( $post_id );

	if ( ! $attachment_id ) {
		return array(
			'hasImage' => false,
			'message'  => __( 'No featured image selected.', 'zzjz-core' ),
		);
	}

	$metadata = wp_get_attachment_metadata( $attachment_id );
	$file     = get_attached_file( $attachment_id );

	$width  = isset( $metadata['width'] ) ? absint( $metadata['width'] ) : 0;
	$height = isset( $metadata['height'] ) ? absint( $metadata['height'] ) : 0;

	$sizes = isset( $metadata['sizes'] ) && is_array( $metadata['sizes'] )
		? $metadata['sizes']
		: array();

	$requirements = array(
		'hero' => array(
			'label'     => 'Hero',
			'size'      => 'zzjz-hero',
			'width'     => 1920,
			'height'    => 700,
			'ok'        => $width >= 1920 && $height >= 700,
			'generated' => isset( $sizes['zzjz-hero'] ),
		),
		'card' => array(
			'label'     => 'Card',
			'size'      => 'zzjz-card',
			'width'     => 800,
			'height'    => 450,
			'ok'        => $width >= 800 && $height >= 450,
			'generated' => isset( $sizes['zzjz-card'] ),
		),
	);

	return array(
		'hasImage'      => true,
		'attachmentId'  => $attachment_id,
		'filename'      => $file ? basename( $file ) : '',
		'width'         => $width,
		'height'        => $height,
		'requirements'  => $requirements,
		'editImageUrl'  => get_edit_post_link( $attachment_id, 'raw' ),
		'message'       => __( 'Featured image checked.', 'zzjz-core' ),
	);
}