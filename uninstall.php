<?php
/**
 * Uninstall Thread Lytics.
 *
 * Removes the stored pixel ID. No other data is stored by this
 * plugin, and nothing is sent anywhere on uninstall.
 *
 * @package Thread_Lytics
 */

if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
	exit;
}

delete_option( 'thread_lytics_pixel_id' );

// Multisite: remove the option from every site in the network.
if ( is_multisite() ) {
	$thread_lytics_site_ids = get_sites( array( 'fields' => 'ids' ) );
	foreach ( $thread_lytics_site_ids as $thread_lytics_site_id ) {
		switch_to_blog( $thread_lytics_site_id );
		delete_option( 'thread_lytics_pixel_id' );
		restore_current_blog();
	}
}
