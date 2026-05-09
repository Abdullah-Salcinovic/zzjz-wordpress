<?php
/**
 * Plugin shortcodes.
 *
 * @package ZZJZCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Render a document/PDF button.
 *
 * Used by:
 * - [konkurs_pdf]
 * - [zzjz_pdf]
 *
 * @param array<string, mixed> $atts Shortcode attributes.
 * @return string
 */
function zzjz_core_document_button_shortcode( $atts ) {
	$atts = shortcode_atts(
		array(
			'label' => __( 'Preuzmi PDF', 'zzjz-core' ),
			'class' => 'zzjz-pdf-btn',
		),
		$atts,
		'zzjz_pdf'
	);

	$post_id = get_the_ID();

	if ( ! $post_id ) {
		return '';
	}

	$url = zzjz_core_get_document_url( $post_id );

	if ( ! $url ) {
		return '';
	}

	return sprintf(
		'<a class="%1$s" href="%2$s" target="_blank" rel="noopener">%3$s</a>',
		esc_attr( sanitize_html_class( $atts['class'] ) ),
		esc_url( $url ),
		esc_html( $atts['label'] )
	);
}
add_shortcode( 'konkurs_pdf', 'zzjz_core_document_button_shortcode' );
add_shortcode( 'zzjz_pdf', 'zzjz_core_document_button_shortcode' );