<?php
/**
 * Fired when the plugin is uninstalled.
 *
 * @package FingerSwap
 * @since   1.0.0
 */

// If uninstall not called from WordPress, exit.
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
    exit;
}

/**
 * Delete all plugin options.
 */
delete_option( 'fingerswap_settings' );

/**
 * For multisite, delete options from all sites.
 */
if ( is_multisite() ) {
    global $wpdb;

    // phpcs:ignore WordPress.DB.DirectDatabaseQuery.DirectQuery, WordPress.DB.DirectDatabaseQuery.NoCaching
    $fingerswap_blog_ids = $wpdb->get_col( "SELECT blog_id FROM {$wpdb->blogs}" );

    foreach ( $fingerswap_blog_ids as $fingerswap_blog_id ) {
        switch_to_blog( $fingerswap_blog_id );
        delete_option( 'fingerswap_settings' );
        restore_current_blog();
    }
}
