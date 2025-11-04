<?php
/**
 * Main plugin class using singleton pattern
 *
 * @package HookVisualEditor
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class HVE_Plugin {

    /**
     * Single instance of the plugin
     *
     * @var HVE_Plugin
     */
    private static $instance = null;

    /**
     * Get singleton instance
     *
     * @return HVE_Plugin
     */
    public static function get_instance() {
        if ( null === self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Constructor - private for singleton
     */
    private function __construct() {
        $this->hve_define_hooks();
        $this->hve_load_dependencies();
    }

    /**
     * Define core hooks
     */
    private function hve_define_hooks() {
        add_action( 'plugins_loaded', array( $this, 'hve_load_textdomain' ) );
        add_action( 'init', array( $this, 'hve_check_requirements' ) );
    }

    /**
     * Load plugin dependencies
     */
    private function hve_load_dependencies() {
        // Load core classes
        require_once HVE_PLUGIN_DIR . 'includes/class-hve-hooks-detector.php';
        require_once HVE_PLUGIN_DIR . 'includes/class-hve-content-manager.php';
        require_once HVE_PLUGIN_DIR . 'includes/class-hve-hooks-wrapper.php';
        require_once HVE_PLUGIN_DIR . 'includes/class-hve-ajax-handler.php';
        require_once HVE_PLUGIN_DIR . 'includes/class-hve-admin.php';
        require_once HVE_PLUGIN_DIR . 'includes/class-hve-customizer.php';
    }

    /**
     * Load plugin textdomain
     */
    public function hve_load_textdomain() {
        load_plugin_textdomain(
            'hook-visual-editor',
            false,
            dirname( HVE_PLUGIN_BASENAME ) . '/languages/'
        );
    }

    /**
     * Check system requirements
     */
    public function hve_check_requirements() {
        // Check PHP version
        if ( version_compare( PHP_VERSION, '7.4', '<' ) ) {
            add_action( 'admin_notices', array( $this, 'hve_php_version_notice' ) );
            return;
        }

        // Check WordPress version
        if ( version_compare( get_bloginfo( 'version' ), '5.8', '<' ) ) {
            add_action( 'admin_notices', array( $this, 'hve_wp_version_notice' ) );
            return;
        }

        // All checks passed, initialize services
        $this->hve_register_services();
        $this->hve_setup_hooks();
    }

    /**
     * Register all service classes
     */
    private function hve_register_services() {
        // Initialize admin interface
        if ( is_admin() ) {
            new HVE_Admin();
        }

        // Initialize AJAX handler
        new HVE_Ajax_Handler();

        // Initialize customizer for frontend editor
        new HVE_Customizer();

        // Initialize content manager
        new HVE_Content_Manager();
    }

    /**
     * Setup WordPress hooks
     */
    private function hve_setup_hooks() {
        // Register hook content on frontend
        if ( ! is_admin() ) {
            add_action( 'wp', array( $this, 'hve_register_hook_content' ) );
        }

        // Enqueue scripts conditionally
        add_action( 'wp_enqueue_scripts', array( $this, 'hve_enqueue_scripts' ) );
        add_action( 'admin_enqueue_scripts', array( $this, 'hve_enqueue_scripts' ) );
    }

    /**
     * Register saved hook content
     */
    public function hve_register_hook_content() {
        $content_manager = new HVE_Content_Manager();
        $hooks = $content_manager->hve_get_all_hooks();

        if ( empty( $hooks ) ) {
            return;
        }

        foreach ( $hooks as $hook_name => $hook_data ) {
            $this->hve_register_single_hook( $hook_name, $hook_data );
        }
    }

    /**
     * Register a single hook
     *
     * @param string $hook_name Hook name
     * @param array  $hook_data Hook data
     */
    private function hve_register_single_hook( $hook_name, $hook_data ) {
        if ( empty( $hook_data['content'] ) ) {
            return;
        }

        $priority = isset( $hook_data['priority'] ) ? absint( $hook_data['priority'] ) : 10;
        $hook_type = isset( $hook_data['type'] ) ? $hook_data['type'] : 'action';

        if ( 'filter' === $hook_type ) {
            add_filter( $hook_name, function( $content ) use ( $hook_data ) {
                return $content . do_shortcode( wp_kses_post( $hook_data['content'] ) );
            }, $priority );
        } else {
            add_action( $hook_name, function() use ( $hook_data ) {
                echo do_shortcode( wp_kses_post( $hook_data['content'] ) );
            }, $priority );
        }
    }

    /**
     * Enqueue scripts and styles
     */
    public function hve_enqueue_scripts() {
        // Only enqueue on frontend when editor is active
        if ( isset( $_GET['hve_editor'] ) && '1' === $_GET['hve_editor'] ) {
            wp_enqueue_style(
                'hve-frontend',
                HVE_PLUGIN_URL . 'assets/css/hve-frontend.css',
                array(),
                HVE_VERSION
            );
        }
    }

    /**
     * Run the plugin
     */
    public function hve_run() {
        // Plugin is initialized in constructor
    }

    /**
     * PHP version notice
     */
    public function hve_php_version_notice() {
        echo '<div class="notice notice-error"><p>';
        echo esc_html__( 'Hook Visual Editor requires PHP 7.4 or higher.', 'hook-visual-editor' );
        echo '</p></div>';
    }

    /**
     * WordPress version notice
     */
    public function hve_wp_version_notice() {
        echo '<div class="notice notice-error"><p>';
        echo esc_html__( 'Hook Visual Editor requires WordPress 5.8 or higher.', 'hook-visual-editor' );
        echo '</p></div>';
    }
}