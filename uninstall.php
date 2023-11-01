<?php

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit();
}

/**
 * プラグインuninstall時の処理
 */
function cloudsecurewp_uninstall() {
	global $wpdb;

	delete_option( 'cloudsecurewp_config' );

	$wpdb->query( "DROP TABLE IF EXISTS {$wpdb->prefix}cloudsecurewp_login" );
	$wpdb->query( "DROP TABLE IF EXISTS {$wpdb->prefix}cloudsecurewp_login_log" );
}

cloudsecurewp_uninstall();
