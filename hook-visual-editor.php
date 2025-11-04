<?php
/**
 * Plugin Name: Hook Visual Editor
 * Plugin URI: https://example.com/hook-visual-editor
 * Description: Visual, live interface for editing and injecting content into WordPress hooks
 * Version: 1.0.0
 * Requires at least: 5.8
 * Requires PHP: 7.4
 * Author: Your Name
 * Author URI: https://example.com
 * License: GPL v2 or later
 * Text Domain: hook-visual-editor
 * Domain Path: /languages
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Define constants
define( 'HVE_VERSION', '1.0.0' );
define( 'HVE_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );
define( 'HVE_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'HVE_PLUGIN_BASENAME', plugin_basename( __FILE__ ) );
define( 'HVE_PLUGIN_FILE', __FILE__ );

// Include autoloader or manual includes
require_once HVE_PLUGIN_DIR . 'includes/class-hve-plugin.php';

// Activation hook
register_activation_hook( __FILE__, 'hve_activate_plugin' );
function hve_activate_plugin() {
    // Create database tables if needed
    // Set default options
    add_option( 'hve_version', HVE_VERSION );
    add_option( 'hve_settings', array(
        'enable_editor' => true,
        'enable_logging' => false,
    ) );

    // Flush rewrite rules if needed
    flush_rewrite_rules();
}

// Deactivation hook
register_deactivation_hook( __FILE__, 'hve_deactivate_plugin' );
function hve_deactivate_plugin() {
    // Clear any transients
    delete_transient( 'hve_hooks_' . md5( home_url( '/' ) ) );

    // Flush rewrite rules if needed
    flush_rewrite_rules();
}

// Initialize the plugin
function hve_run_plugin() {
    $plugin = HVE_Plugin::get_instance();
    $plugin->hve_run();
}

// Start the plugin
hve_run_plugin();