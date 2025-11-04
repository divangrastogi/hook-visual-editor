<?php
/**
 * Uninstall Hook Visual Editor
 *
 * @package HookVisualEditor
 */

// Prevent direct access
if ( ! defined( 'WP_UNINSTALL_PLUGIN' ) ) {
    exit;
}

// Clean up plugin data
delete_option( 'hve_hook_contents' );
delete_option( 'hve_settings' );
delete_option( 'hve_version' );
delete_option( 'hve_action_logs' );

// Clear any transients
delete_transient( 'hve_hooks_' . md5( home_url( '/' ) ) );

// Clean up post meta
global $wpdb;
$wpdb->delete( $wpdb->postmeta, array( 'meta_key' => '_hve_hook_contents' ) );

// Clear any cached data
wp_cache_flush();