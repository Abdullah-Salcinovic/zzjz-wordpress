<?php
/**
 * Optional one-time admin tools loader.
 *
 * These tools are disabled by default and should never be enabled on
 * production unless a specific migration/repair task is being performed.
 *
 * @package ZZJZCore
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! is_admin() ) {
	return;
}

require_once ZZJZ_CORE_PATH . 'admin-tools/legacy-tools.php';

/**
 * Register admin tools page.
 *
 * @return void
 */
function zzjz_core_register_admin_tools_page() {
	add_management_page(
		__( 'ZZJZ Admin Tools', 'zzjz-core' ),
		__( 'ZZJZ Admin Tools', 'zzjz-core' ),
		'manage_options',
		'zzjz-admin-tools',
		'zzjz_core_render_admin_tools_page'
	);
}
add_action( 'admin_menu', 'zzjz_core_register_admin_tools_page' );

/**
 * Render admin tools page.
 *
 * @return void
 */
function zzjz_core_render_admin_tools_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to access this page.', 'zzjz-core' ) );
	}

	?>
	<div class="wrap">
		<h1><?php echo esc_html__( 'ZZJZ Admin Tools', 'zzjz-core' ); ?></h1>

		<div class="notice notice-warning inline">
			<p>
				<strong><?php echo esc_html__( 'Warning:', 'zzjz-core' ); ?></strong>
				<?php echo esc_html__( 'These are one-time migration and repair tools. Keep them disabled unless you are actively running a controlled migration.', 'zzjz-core' ); ?>
			</p>
		</div>

		<p>
			<?php echo esc_html__( 'Admin tools are currently enabled through the ZZJZ_CORE_ENABLE_ADMIN_TOOLS constant.', 'zzjz-core' ); ?>
		</p>

		<hr>

		<?php
		if ( function_exists( 'zzjz_core_render_legacy_tools' ) ) {
			zzjz_core_render_legacy_tools();
		} else {
			echo '<p>' . esc_html__( 'No legacy tools are registered.', 'zzjz-core' ) . '</p>';
		}
		?>
	</div>
	<?php
}