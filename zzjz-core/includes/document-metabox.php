<?php
/**
 * Document metabox for Konkurs and Bilten content.
 *
 * @package ZZJZCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register document metabox.
 *
 * @return void
 */
function zzjz_core_register_document_metabox() {
	$post_types = array( 'konkurs', 'bilten' );

	foreach ( $post_types as $post_type ) {
		add_meta_box(
			'zzjz-document-metabox',
			__( 'ZZJZ Dokument', 'zzjz-core' ),
			'zzjz_core_render_document_metabox',
			$post_type,
			'side',
			'default'
		);
	}
}
add_action( 'add_meta_boxes', 'zzjz_core_register_document_metabox' );

/**
 * Render document metabox.
 *
 * @param WP_Post $post Current post.
 * @return void
 */
function zzjz_core_render_document_metabox( $post ) {
	$document_url  = function_exists( 'zzjz_core_get_document_url' ) ? zzjz_core_get_document_url( $post->ID ) : '';
	$document_type = function_exists( 'zzjz_core_get_document_type' ) ? zzjz_core_get_document_type( $post->ID ) : '';

	wp_nonce_field( 'zzjz_save_document_meta', 'zzjz_document_nonce' );
	?>

	<p>
		<label for="zzjz-document-url">
			<strong><?php echo esc_html__( 'Dokument URL', 'zzjz-core' ); ?></strong>
		</label>
	</p>

	<input
		type="url"
		id="zzjz-document-url"
		name="zzjz_document_url"
		value="<?php echo esc_attr( $document_url ); ?>"
		class="widefat"
		placeholder="https://example.com/document.pdf"
	>

	<p class="description">
		<?php echo esc_html__( 'Odaberite PDF ili drugi dokument iz Media Library-ja, ili unesite URL ručno.', 'zzjz-core' ); ?>
	</p>

	<p>
		<button type="button" class="button" id="zzjz-select-document">
			<?php echo esc_html__( 'Odaberi dokument', 'zzjz-core' ); ?>
		</button>

		<button type="button" class="button-link-delete" id="zzjz-remove-document" style="<?php echo $document_url ? '' : 'display:none;'; ?>">
			<?php echo esc_html__( 'Ukloni', 'zzjz-core' ); ?>
		</button>
	</p>

	<p id="zzjz-document-preview" style="<?php echo $document_url ? '' : 'display:none;'; ?>">
		<strong><?php echo esc_html__( 'Tip:', 'zzjz-core' ); ?></strong>
		<span id="zzjz-document-type">
			<?php echo esc_html( $document_type ? strtoupper( $document_type ) : __( 'Nepoznato', 'zzjz-core' ) ); ?>
		</span>
	</p>

	<?php if ( $document_url ) : ?>
		<p>
			<a href="<?php echo esc_url( $document_url ); ?>" target="_blank" rel="noopener">
				<?php echo esc_html__( 'Otvori dokument', 'zzjz-core' ); ?>
			</a>
		</p>
	<?php endif; ?>

	<?php
}

/**
 * Save document metabox data.
 *
 * @param int     $post_id Post ID.
 * @param WP_Post $post    Post object.
 * @return void
 */
function zzjz_core_save_document_metabox( $post_id, $post ) {
	if ( ! $post instanceof WP_Post ) {
		return;
	}

	if ( ! in_array( $post->post_type, array( 'konkurs', 'bilten' ), true ) ) {
		return;
	}

	if ( wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) ) {
		return;
	}

	if ( ! isset( $_POST['zzjz_document_nonce'] ) ) {
		return;
	}

	$nonce = sanitize_text_field( wp_unslash( $_POST['zzjz_document_nonce'] ) );

	if ( ! wp_verify_nonce( $nonce, 'zzjz_save_document_meta' ) ) {
		return;
	}

	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$document_url = '';

	if ( isset( $_POST['zzjz_document_url'] ) ) {
		$document_url = esc_url_raw( wp_unslash( $_POST['zzjz_document_url'] ) );
	}

	if ( '' === $document_url ) {
		delete_post_meta( $post_id, '_zzjz_doc_url' );
		delete_post_meta( $post_id, '_zzjz_doc_type' );
		delete_post_meta( $post_id, 'pdf_url' );

		return;
	}

	$document_type = function_exists( 'zzjz_doc_ext_from_url' )
		? zzjz_doc_ext_from_url( $document_url )
		: '';

	update_post_meta( $post_id, '_zzjz_doc_url', $document_url );
	update_post_meta( $post_id, '_zzjz_doc_type', $document_type );
	update_post_meta( $post_id, 'pdf_url', $document_url );
}
add_action( 'save_post', 'zzjz_core_save_document_metabox', 20, 2 );

/**
 * Enqueue document metabox assets.
 *
 * @param string $hook Current admin hook.
 * @return void
 */
function zzjz_core_enqueue_document_metabox_assets( $hook ) {
	if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
		return;
	}

	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;

	if ( ! $screen || ! in_array( $screen->post_type, array( 'konkurs', 'bilten' ), true ) ) {
		return;
	}

	wp_enqueue_media();

	$script_path = ZZJZ_CORE_PATH . 'assets/js/document-metabox.js';

	wp_enqueue_script(
		'zzjz-document-metabox',
		ZZJZ_CORE_URL . 'assets/js/document-metabox.js',
		array( 'jquery' ),
		file_exists( $script_path ) ? (string) filemtime( $script_path ) : ZZJZ_CORE_VERSION,
		true
	);
}
add_action( 'admin_enqueue_scripts', 'zzjz_core_enqueue_document_metabox_assets' );