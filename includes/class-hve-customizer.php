<?php
/**
 * Customizer-style Interface Loader
 *
 * @package HookVisualEditor
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class HVE_Customizer {

    /**
     * Constructor
     */
    public function __construct() {
        $this->hve_register_hooks();
    }

    /**
     * Register hooks
     *
     * @since 1.0.0
     * @return void
     */
    private function hve_register_hooks() {
        add_action( 'template_redirect', array( $this, 'hve_maybe_load_editor' ) );
        add_action( 'wp_enqueue_scripts', array( $this, 'hve_enqueue_assets' ) );
    }

    /**
     * Maybe load editor interface
     *
     * @since 1.0.0
     * @return void
     */
    public function hve_maybe_load_editor() {
        if ( ! isset( $_GET['hve_editor'] ) || $_GET['hve_editor'] !== '1' ) {
            return;
        }

        if ( ! current_user_can( 'manage_options' ) ) {
            wp_die( __( 'You do not have permission to access this feature.', 'hook-visual-editor' ) );
        }

        add_filter( 'show_admin_bar', '__return_false' );
        add_action( 'wp_footer', array( $this, 'hve_render_editor_interface' ), 999 );

        // Enable hook wrapping
        $wrapper = new HVE_Hooks_Wrapper();
        $wrapper->hve_init_wrapping();
    }

    /**
     * Enqueue assets
     *
     * @since 1.0.0
     * @return void
     */
    public function hve_enqueue_assets() {
        if ( ! isset( $_GET['hve_editor'] ) || $_GET['hve_editor'] !== '1' ) {
            return;
        }

        // Enqueue WordPress editor
        wp_enqueue_editor();

        // Enqueue styles
        wp_enqueue_style(
            'hve-editor',
            HVE_PLUGIN_URL . 'assets/css/hve-editor.css',
            array(),
            HVE_VERSION
        );

        wp_enqueue_style(
            'hve-frontend',
            HVE_PLUGIN_URL . 'assets/css/hve-frontend.css',
            array(),
            HVE_VERSION
        );

        // Enqueue scripts
        wp_enqueue_script(
            'hve-editor',
            HVE_PLUGIN_URL . 'assets/js/hve-editor.js',
            array( 'jquery', 'wp-util' ),
            HVE_VERSION,
            true
        );

        wp_enqueue_script(
            'hve-preview-handler',
            HVE_PLUGIN_URL . 'assets/js/hve-preview-handler.js',
            array(),
            HVE_VERSION,
            true
        );

        // Localize script
        wp_localize_script( 'hve-editor', 'hveData', array(
            'ajaxUrl' => admin_url( 'admin-ajax.php' ),
            'nonce' => wp_create_nonce( 'hve_nonce' ),
            'currentUrl' => get_permalink(),
            'postId' => get_the_ID(),
            'strings' => array(
                'loading' => __( 'Loading...', 'hook-visual-editor' ),
                'saving' => __( 'Saving...', 'hook-visual-editor' ),
                'saved' => __( 'Saved!', 'hook-visual-editor' ),
                'error' => __( 'An error occurred', 'hook-visual-editor' )
            )
        ) );
    }

    /**
     * Render editor interface
     *
     * @since 1.0.0
     * @return void
     */
    public function hve_render_editor_interface() {
        include HVE_PLUGIN_DIR . 'admin/views/editor-panel.php';
    }
}