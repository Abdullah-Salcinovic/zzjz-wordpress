<?php
/**
 * Uninstall cleanup for ZZJZ Core.
 *
 * This file intentionally does not delete public content such as Novosti,
 * Konkursi, Bilteni, Službe, attachments, or document metadata.
 *
 * @package ZZJZCore
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'zzjz_core_version' );
delete_site_option( 'zzjz_core_version' );