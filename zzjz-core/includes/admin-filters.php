<?php
/**
 * Admin list filters for ZZJZ content types.
 *
 * @package ZZJZCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register admin filter hooks.
 *
 * @return void
 */
function zzjz_core_register_admin_filters() {
	add_action( 'restrict_manage_posts', 'zzjz_core_render_admin_filters' );
	add_action( 'pre_get_posts', 'zzjz_core_apply_document_admin_filter' );
}
add_action( 'admin_init', 'zzjz_core_register_admin_filters' );

/**
 * Render filters above admin post tables.
 *
 * @return void
 */
function zzjz_core_render_admin_filters() {
	global $typenow;

	if ( 'konkurs' === $typenow ) {
		zzjz_core_render_taxonomy_admin_filter(
			'vrsta',
			__( 'Sve vrste', 'zzjz-core' )
		);

		zzjz_core_render_document_admin_filter();
		return;
	}

	if ( 'novost' === $typenow ) {
		zzjz_core_render_taxonomy_admin_filter(
			'kategorija-novosti',
			__( 'Sve kategorije novosti', 'zzjz-core' )
		);
		return;
	}

	if ( 'bilten' === $typenow ) {
		zzjz_core_render_document_admin_filter();
	}
}

/**
 * Render a taxonomy dropdown filter.
 *
 * @param string $taxonomy Taxonomy name.
 * @param string $label    Default dropdown label.
 * @return void
 */
function zzjz_core_render_taxonomy_admin_filter( $taxonomy, $label ) {
	if ( ! taxonomy_exists( $taxonomy ) ) {
		return;
	}

	$selected = '';

	if ( isset( $_GET[ $taxonomy ] ) ) {
		$selected = sanitize_key( wp_unslash( $_GET[ $taxonomy ] ) );
	}

	wp_dropdown_categories(
		array(
			'show_option_all' => $label,
			'taxonomy'        => $taxonomy,
			'name'            => $taxonomy,
			'orderby'         => 'name',
			'selected'        => $selected,
			'hierarchical'    => true,
			'depth'           => 3,
			'show_count'      => false,
			'hide_empty'      => false,
			'value_field'     => 'slug',
		)
	);
}

/**
 * Render document-status filter.
 *
 * @return void
 */
function zzjz_core_render_document_admin_filter() {
	$selected = '';

	if ( isset( $_GET['zzjz_document_status'] ) ) {
		$selected = sanitize_key( wp_unslash( $_GET['zzjz_document_status'] ) );
	}

	$options = array(
		''            => __( 'Svi dokumenti', 'zzjz-core' ),
		'with_doc'    => __( 'Ima dokument', 'zzjz-core' ),
		'without_doc' => __( 'Nema dokument', 'zzjz-core' ),
	);

	?>
	<select name="zzjz_document_status" id="zzjz-document-status">
		<?php foreach ( $options as $value => $label ) : ?>
			<option value="<?php echo esc_attr( $value ); ?>" <?php selected( $selected, $value ); ?>>
				<?php echo esc_html( $label ); ?>
			</option>
		<?php endforeach; ?>
	</select>
	<?php
}

/**
 * Apply document-status filter.
 *
 * @param WP_Query $query Query object.
 * @return void
 */
function zzjz_core_apply_document_admin_filter( $query ) {
	if ( ! is_admin() || ! $query->is_main_query() ) {
		return;
	}

	$post_type = $query->get( 'post_type' );

	if ( ! in_array( $post_type, array( 'konkurs', 'bilten' ), true ) ) {
		return;
	}

	if ( empty( $_GET['zzjz_document_status'] ) ) {
		return;
	}

	$status = sanitize_key( wp_unslash( $_GET['zzjz_document_status'] ) );

	if ( 'with_doc' === $status ) {
		$query->set(
			'meta_query',
			array(
				'relation' => 'OR',
				array(
					'key'     => '_zzjz_doc_url',
					'value'   => '',
					'compare' => '!=',
				),
				array(
					'key'     => 'pdf_url',
					'value'   => '',
					'compare' => '!=',
				),
			)
		);

		return;
	}

	if ( 'without_doc' === $status ) {
		$query->set(
			'meta_query',
			array(
				'relation' => 'AND',
				array(
					'relation' => 'OR',
					array(
						'key'     => '_zzjz_doc_url',
						'compare' => 'NOT EXISTS',
					),
					array(
						'key'     => '_zzjz_doc_url',
						'value'   => '',
						'compare' => '=',
					),
				),
				array(
					'relation' => 'OR',
					array(
						'key'     => 'pdf_url',
						'compare' => 'NOT EXISTS',
					),
					array(
						'key'     => 'pdf_url',
						'value'   => '',
						'compare' => '=',
					),
				),
			)
		);
	}
}