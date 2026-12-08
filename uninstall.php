<?php
/**
 * Uninstall: remove all plugin data.
 *
 * @package Elephanta\ReviewSlider
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

$elrs_cache_keys = get_option( 'elrs_cache_keys', array() );

if ( is_array( $elrs_cache_keys ) ) {
	foreach ( $elrs_cache_keys as $elrs_cache_key ) {
		delete_transient( 'elrs_place_' . sanitize_key( $elrs_cache_key ) );
		delete_transient( 'elrs_stale_' . sanitize_key( $elrs_cache_key ) );
	}
}

delete_option( 'elrs_cache_keys' );
delete_option( 'elrs_settings' );
