<?php
/**
 * Legacy one-time migration/repair tools.
 *
 * Put old importer, repair, and migration callbacks here only when needed.
 *
 * @package ZZJZCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Render legacy tools overview.
 *
 * @return void
 */
function zzjz_core_render_legacy_tools() {
	?>
	<h2><?php echo esc_html__( 'Legacy Tools', 'zzjz-core' ); ?></h2>

	<p>
		<?php echo esc_html__( 'No active migration tools are currently registered. Move old one-time repair/import code here only when you need to run it.', 'zzjz-core' ); ?>
	</p>

	<ul>
		<li><?php echo esc_html__( 'Post to Novosti migration', 'zzjz-core' ); ?></li>
		<li><?php echo esc_html__( 'Legacy page cleanup', 'zzjz-core' ); ?></li>
		<li><?php echo esc_html__( 'Menu import/conversion', 'zzjz-core' ); ?></li>
		<li><?php echo esc_html__( 'Konkurs/Odluka repair tools', 'zzjz-core' ); ?></li>
		<li><?php echo esc_html__( 'Document import helpers', 'zzjz-core' ); ?></li>
	</ul>
	<?php
}