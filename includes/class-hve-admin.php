<?php
/**
 * Admin Class
 * Handles admin menu, settings, and admin interface
 *
 * @package HookVisualEditor
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class HVE_Admin {

    /**
     * Constructor
     */
    public function __construct() {
        $this->hve_register_hooks();
    }

    /**
     * Register WordPress hooks
     *
     * @since 1.0.0
     * @return void
     */
    private function hve_register_hooks() {
        add_action( 'admin_menu', array( $this, 'hve_add_admin_menu' ) );
        add_action( 'admin_init', array( $this, 'hve_register_settings' ) );
        add_action( 'admin_bar_menu', array( $this, 'hve_add_admin_bar_link' ), 100 );
        add_action( 'admin_enqueue_scripts', array( $this, 'hve_enqueue_admin_assets' ) );
    }

    /**
     * Add admin menu pages
     *
     * @since 1.0.0
     * @return void
     */
    public function hve_add_admin_menu() {
        add_menu_page(
            __( 'Hook Visual Editor', 'hook-visual-editor' ),
            __( 'Hook Editor', 'hook-visual-editor' ),
            'manage_options',
            'hook-visual-editor',
            array( $this, 'hve_render_main_page' ),
            'dashicons-admin-generic',
            30
        );

        add_submenu_page(
            'hook-visual-editor',
            __( 'Settings', 'hook-visual-editor' ),
            __( 'Settings', 'hook-visual-editor' ),
            'manage_options',
            'hve-settings',
            array( $this, 'hve_render_settings_page' )
        );

        add_submenu_page(
            'hook-visual-editor',
            __( 'Help', 'hook-visual-editor' ),
            __( 'Help', 'hook-visual-editor' ),
            'manage_options',
            'hve-help',
            array( $this, 'hve_render_help_page' )
        );
    }

    /**
     * Add admin bar link
     *
     * @since 1.0.0
     * @param WP_Admin_Bar $wp_admin_bar Admin bar instance
     * @return void
     */
    public function hve_add_admin_bar_link( $wp_admin_bar ) {
        if ( ! current_user_can( 'manage_options' ) || is_admin() ) {
            return;
        }

        $wp_admin_bar->add_node( array(
            'id' => 'hve-editor',
            'title' => '<span class="ab-icon dashicons dashicons-admin-generic"></span>' .
                       __( 'Edit Hooks', 'hook-visual-editor' ),
            'href' => add_query_arg( 'hve_editor', '1', get_permalink() ),
            'meta' => array( 'class' => 'hve-admin-bar-link' )
        ) );
    }

    /**
     * Register settings
     *
     * @since 1.0.0
     * @return void
     */
    public function hve_register_settings() {
        register_setting(
            'hve_settings_group',
            'hve_settings',
            array( $this, 'hve_sanitize_settings' )
        );

        add_settings_section(
            'hve_general_section',
            __( 'General Settings', 'hook-visual-editor' ),
            array( $this, 'hve_render_general_section' ),
            'hve-settings'
        );

        add_settings_field(
            'hve_enable_editor',
            __( 'Enable Editor', 'hook-visual-editor' ),
            array( $this, 'hve_render_enable_editor_field' ),
            'hve-settings',
            'hve_general_section'
        );

        add_settings_field(
            'hve_enable_logging',
            __( 'Enable Logging', 'hook-visual-editor' ),
            array( $this, 'hve_render_enable_logging_field' ),
            'hve-settings',
            'hve_general_section'
        );
    }

    /**
     * Enqueue admin assets
     *
     * @since 1.0.0
     * @param string $hook_suffix Current admin page
     * @return void
     */
    public function hve_enqueue_admin_assets( $hook_suffix ) {
        if ( strpos( $hook_suffix, 'hook-visual-editor' ) === false ) {
            return;
        }

        wp_enqueue_style(
            'hve-admin',
            HVE_PLUGIN_URL . 'assets/css/hve-admin.css',
            array(),
            HVE_VERSION
        );

        wp_enqueue_script(
            'hve-admin',
            HVE_PLUGIN_URL . 'assets/js/hve-admin.js',
            array( 'jquery' ),
            HVE_VERSION,
            true
        );
    }

    /**
     * Render main admin page
     *
     * @since 1.0.0
     * @return void
     */
    public function hve_render_main_page() {
        include HVE_PLUGIN_DIR . 'admin/views/main-page.php';
    }

    /**
     * Render settings page
     *
     * @since 1.0.0
     * @return void
     */
    public function hve_render_settings_page() {
        include HVE_PLUGIN_DIR . 'admin/views/settings-page.php';
    }

    /**
     * Render help page
     *
     * @since 1.0.0
     * @return void
     */
    public function hve_render_help_page() {
        include HVE_PLUGIN_DIR . 'admin/views/help-page.php';
    }

    /**
     * Sanitize settings
     *
     * @since 1.0.0
     * @param array $input Settings input
     * @return array Sanitized settings
     */
    public function hve_sanitize_settings( $input ) {
        $sanitized = array();

        if ( isset( $input['enable_editor'] ) ) {
            $sanitized['enable_editor'] = (bool) $input['enable_editor'];
        }

        if ( isset( $input['enable_logging'] ) ) {
            $sanitized['enable_logging'] = (bool) $input['enable_logging'];
        }

        return $sanitized;
    }

    /**
     * Render general section
     */
    public function hve_render_general_section() {
        echo '<p>' . esc_html__( 'Configure the general settings for Hook Visual Editor.', 'hook-visual-editor' ) . '</p>';
    }

    /**
     * Render enable editor field
     */
    public function hve_render_enable_editor_field() {
        $settings = get_option( 'hve_settings', array() );
        $enabled = isset( $settings['enable_editor'] ) ? $settings['enable_editor'] : true;

        echo '<input type="checkbox" name="hve_settings[enable_editor]" value="1" ' . checked( $enabled, true, false ) . ' />';
        echo '<label for="hve_settings[enable_editor]">' . esc_html__( 'Enable the visual hook editor', 'hook-visual-editor' ) . '</label>';
    }

    /**
     * Render enable logging field
     */
    public function hve_render_enable_logging_field() {
        $settings = get_option( 'hve_settings', array() );
        $enabled = isset( $settings['enable_logging'] ) ? $settings['enable_logging'] : false;

        echo '<input type="checkbox" name="hve_settings[enable_logging]" value="1" ' . checked( $enabled, true, false ) . ' />';
        echo '<label for="hve_settings[enable_logging]">' . esc_html__( 'Enable action logging', 'hook-visual-editor' ) . '</label>';
    }
}