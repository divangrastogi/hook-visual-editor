<?php
/**
 * Hooks Wrapper Class
 * Wraps hook outputs with visual markers for editing
 *
 * @package HookVisualEditor
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class HVE_Hooks_Wrapper {

    /**
     * Wrapped hooks
     *
     * @var array
     */
    private $wrapped_hooks = array();

    /**
     * Constructor
     */
    public function __construct() {
        // Initialize
    }

    /**
     * Initialize wrapping system
     */
    public function hve_init_wrapping() {
        if ( ! isset( $_GET['hve_editor'] ) || '1' !== $_GET['hve_editor'] ) {
            return;
        }

        if ( ! current_user_can( 'manage_options' ) ) {
            return;
        }

        $this->hve_setup_hook_wrapping();
    }

    /**
     * Setup hook wrapping
     */
    private function hve_setup_hook_wrapping() {
        // Get all available hooks for current context
        $detector = new HVE_Hooks_Detector();
        $hooks = $detector->hve_detect_hooks_for_url( get_permalink() );

        // Flatten hooks array
        $all_hooks = array();
        foreach ( $hooks as $category => $category_hooks ) {
            $all_hooks = array_merge( $all_hooks, $category_hooks );
        }

        // Wrap each hook
        foreach ( $all_hooks as $hook_name => $hook_data ) {
            if ( ! $detector->hve_is_hook_blacklisted( $hook_name ) ) {
                $this->hve_wrap_hook( $hook_name, $hook_data );
            }
        }
    }

    /**
     * Wrap a single hook
     *
     * @param string $hook_name Hook name
     * @param array  $hook_data Hook data
     */
    private function hve_wrap_hook( $hook_name, $hook_data ) {
        $hook_type = isset( $hook_data['type'] ) ? $hook_data['type'] : 'action';

        if ( 'filter' === $hook_type ) {
            // For filters, wrap the content
            add_filter( $hook_name, array( $this, 'hve_wrap_filter_output' ), 9999, 2 );
        } else {
            // For actions, add markers before and after
            add_action( $hook_name, array( $this, 'hve_add_hook_start_marker' ), -9999 );
            add_action( $hook_name, array( $this, 'hve_add_hook_end_marker' ), 9999 );
        }
    }

    /**
     * Add hook start marker
     */
    public function hve_add_hook_start_marker() {
        $hook_name = current_filter();
        $this->hve_output_hook_marker( $hook_name, 'start' );
    }

    /**
     * Add hook end marker
     */
    public function hve_add_hook_end_marker() {
        $hook_name = current_filter();
        $this->hve_output_hook_marker( $hook_name, 'end' );
    }

    /**
     * Wrap filter output
     *
     * @param string $content Original content
     * @return string Wrapped content
     */
    public function hve_wrap_filter_output( $content ) {
        $hook_name = current_filter();

        // Only wrap if content is being added
        $original_content = $content;

        // Add markers around the content
        $wrapped = $this->hve_get_hook_marker( $hook_name, 'start' );
        $wrapped .= $content;
        $wrapped .= $this->hve_get_hook_marker( $hook_name, 'end' );

        return $wrapped;
    }

    /**
     * Output hook marker
     *
     * @param string $hook_name Hook name
     * @param string $position start|end
     */
    private function hve_output_hook_marker( $hook_name, $position ) {
        echo $this->hve_get_hook_marker( $hook_name, $position );
    }

    /**
     * Get hook marker HTML
     *
     * @param string $hook_name Hook name
     * @param string $position start|end
     * @return string Marker HTML
     */
    private function hve_get_hook_marker( $hook_name, $position ) {
        $classes = array( 'hve-hook-marker' );
        $classes[] = 'hve-hook-' . $position;

        $attributes = array(
            'data-hook' => esc_attr( $hook_name ),
            'data-position' => esc_attr( $position ),
            'class' => esc_attr( implode( ' ', $classes ) ),
            'style' => 'display: none;' // Hidden by default, shown via JS
        );

        $attr_string = '';
        foreach ( $attributes as $key => $value ) {
            $attr_string .= ' ' . $key . '="' . $value . '"';
        }

        return '<div' . $attr_string . '></div>';
    }

    /**
     * Get wrapped hooks
     *
     * @return array Wrapped hooks
     */
    public function hve_get_wrapped_hooks() {
        return $this->wrapped_hooks;
    }
}