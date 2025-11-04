<?php
/**
 * Hooks Detector Class
 * Captures and analyzes WordPress hooks
 *
 * @package HookVisualEditor
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class HVE_Hooks_Detector {

    /**
     * Detected hooks storage
     *
     * @var array
     */
    private $detected_hooks = array();

    /**
     * Hook metadata
     *
     * @var array
     */
    private $hook_metadata = array();

    /**
     * Blacklisted hooks
     *
     * @var array
     */
    private $blacklisted_hooks = array(
        'wp_head',
        'wp_footer',
        'admin_head',
        'admin_footer',
        'wp_print_scripts',
        'wp_print_styles',
        'shutdown',
        'wp_loaded',
        'init',
        'wp',
        'template_redirect',
        'get_header',
        'get_footer',
        'get_sidebar',
        'loop_start',
        'loop_end',
        'the_post',
        'pre_get_posts',
        'posts_selection',
        'wp_sitemaps_init',
        'parse_request',
        'send_headers',
        'wp_headers',
        'wp_body_open',
    );

    /**
     * Constructor
     */
    public function __construct() {
        $this->hve_setup_blacklist();
    }

    /**
     * Setup blacklist of hooks to ignore
     */
    private function hve_setup_blacklist() {
        // Add dynamic hooks to blacklist
        for ( $i = 1; $i <= 10; $i++ ) {
            $this->blacklisted_hooks[] = 'wp_print_scripts-' . $i;
            $this->blacklisted_hooks[] = 'wp_print_styles-' . $i;
        }
    }

    /**
     * Detect hooks for a specific URL
     *
     * @param string $url URL to analyze
     * @return array Detected hooks
     */
    public function hve_detect_hooks_for_url( $url ) {
        // This is a simplified implementation
        // In a real plugin, this would need to actually load the URL and capture hooks
        // For now, return some common hooks

        $hooks = array(
            'wordpress' => array(
                'wp_head' => array(
                    'name' => 'wp_head',
                    'type' => 'action',
                    'description' => 'Fires in the <head> section of the document',
                    'callbacks' => 5,
                    'source' => 'WordPress Core'
                ),
                'wp_footer' => array(
                    'name' => 'wp_footer',
                    'type' => 'action',
                    'description' => 'Fires before the closing </body> tag',
                    'callbacks' => 3,
                    'source' => 'WordPress Core'
                ),
                'the_content' => array(
                    'name' => 'the_content',
                    'type' => 'filter',
                    'description' => 'Filters the post content',
                    'callbacks' => 10,
                    'source' => 'WordPress Core'
                ),
                'wp_body_open' => array(
                    'name' => 'wp_body_open',
                    'type' => 'action',
                    'description' => 'Fires after the opening <body> tag',
                    'callbacks' => 1,
                    'source' => 'WordPress Core'
                ),
            ),
            'theme' => array(
                'genesis_before_header' => array(
                    'name' => 'genesis_before_header',
                    'type' => 'action',
                    'description' => 'Fires before the header',
                    'callbacks' => 2,
                    'source' => 'Genesis Framework'
                ),
                'astra_header_after' => array(
                    'name' => 'astra_header_after',
                    'type' => 'action',
                    'description' => 'Fires after the header',
                    'callbacks' => 1,
                    'source' => 'Astra Theme'
                ),
            ),
            'plugins' => array(
                'woocommerce_before_main_content' => array(
                    'name' => 'woocommerce_before_main_content',
                    'type' => 'action',
                    'description' => 'Fires before the main content area',
                    'callbacks' => 1,
                    'source' => 'WooCommerce'
                ),
                'learndash_before_main_content' => array(
                    'name' => 'learndash_before_main_content',
                    'type' => 'action',
                    'description' => 'Fires before LearnDash main content',
                    'callbacks' => 1,
                    'source' => 'LearnDash'
                ),
            )
        );

        return $hooks;
    }

    /**
     * Get hook metadata
     *
     * @param string $hook_name Hook name
     * @return array Hook metadata
     */
    public function hve_get_hook_metadata( $hook_name ) {
        // Return basic metadata for common hooks
        $metadata = array(
            'name' => $hook_name,
            'type' => 'action',
            'description' => 'WordPress hook',
            'callbacks' => 0,
            'source' => 'Unknown'
        );

        // Add specific metadata for known hooks
        $known_hooks = array(
            'wp_head' => array(
                'type' => 'action',
                'description' => 'Fires in the <head> section of the document',
                'source' => 'WordPress Core'
            ),
            'wp_footer' => array(
                'type' => 'action',
                'description' => 'Fires before the closing </body> tag',
                'source' => 'WordPress Core'
            ),
            'the_content' => array(
                'type' => 'filter',
                'description' => 'Filters the post content',
                'source' => 'WordPress Core'
            ),
            'wp_body_open' => array(
                'type' => 'action',
                'description' => 'Fires after the opening <body> tag',
                'source' => 'WordPress Core'
            ),
        );

        if ( isset( $known_hooks[ $hook_name ] ) ) {
            $metadata = array_merge( $metadata, $known_hooks[ $hook_name ] );
        }

        return $metadata;
    }

    /**
     * Check if hook is blacklisted
     *
     * @param string $hook_name Hook name
     * @return bool True if blacklisted
     */
    public function hve_is_hook_blacklisted( $hook_name ) {
        return in_array( $hook_name, $this->blacklisted_hooks, true );
    }

    /**
     * Get all detected hooks
     *
     * @return array Detected hooks
     */
    public function hve_get_detected_hooks() {
        return $this->detected_hooks;
    }

    /**
     * Clear detected hooks
     */
    public function hve_clear_detected_hooks() {
        $this->detected_hooks = array();
        $this->hook_metadata = array();
    }
}