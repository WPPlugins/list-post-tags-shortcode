<?php
/**
 * Uninstall routine: removes data created by List Post Tags Shortcode.
 *
 * @package List_Post_Tags_Shortcode
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

global $wpdb;

delete_option( 'wlpt_cache_version' );

// Remove cached tag lists (transients) left in the options table.
// phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
$wpdb->query(
	$wpdb->prepare(
		"DELETE FROM {$wpdb->options} WHERE option_name LIKE %s OR option_name LIKE %s",
		$wpdb->esc_like( '_transient_wlpt_tags_' ) . '%',
		$wpdb->esc_like( '_transient_timeout_wlpt_tags_' ) . '%'
	)
);
