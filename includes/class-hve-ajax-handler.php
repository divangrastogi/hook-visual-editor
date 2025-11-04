<?php
/**
 * AJAX Handler Class
 * Handles all AJAX requests from the editor
 *
 * @package HookVisualEditor
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class HVE_Ajax_Handler {

    /**
     * Constructor
     */
    public function __construct() {
        $this->hve_register_ajax_actions();
    }

    /**
     * Register all AJAX actions
     *
     * @since 1.0.0
     * @return void
     */
    private function hve_register_ajax_actions() {
        $actions = array(
            'get_hooks',
            'get_hook_content',
            'save_hook_content',
            'delete_hook_content',
            'get_hook_metadata',
            'export_hooks',
            'import_hooks'
        );

        foreach ( $actions as $action ) {
            add_action( 'wp_ajax_hve_' . $action, array( $this, 'hve_ajax_' . $action ) );
        }
    }

    /**
     * Get available hooks for current page
     *
     * @since 1.0.0
     * @return void
     */
    public function hve_ajax_get_hooks() {
        check_ajax_referer( 'hve_nonce', 'nonce' );

        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( array(
                'message' => __( 'Insufficient permissions.', 'hook-visual-editor' )
            ) );
        }

        $url = isset( $_POST['url'] ) ? esc_url_raw( $_POST['url'] ) : home_url( '/' );

        // Check cache
        $cache_key = 'hve_hooks_' . md5( $url );
        $cached = get_transient( $cache_key );

        if ( false !== $cached ) {
            wp_send_json_success( array(
                'hooks' => $cached,
                'cached' => true
            ) );
        }

        // Detect hooks
        $detector = new HVE_Hooks_Detector();
        $hooks = $detector->hve_detect_hooks_for_url( $url );

        // Cache for 5 minutes
        set_transient( $cache_key, $hooks, 5 * MINUTE_IN_SECONDS );

        wp_send_json_success( array(
            'hooks' => $hooks,
            'cached' => false
        ) );
    }

    /**
     * Get content for specific hook
     *
     * @since 1.0.0
     * @return void
     */
    public function hve_ajax_get_hook_content() {
        check_ajax_referer( 'hve_nonce', 'nonce' );

        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( array(
                'message' => __( 'Insufficient permissions.', 'hook-visual-editor' )
            ) );
        }

        $hook_name = isset( $_POST['hook'] ) ? sanitize_text_field( $_POST['hook'] ) : '';
        $post_id = isset( $_POST['post_id'] ) ? absint( $_POST['post_id'] ) : 0;

        if ( empty( $hook_name ) ) {
            wp_send_json_error( array(
                'message' => __( 'Hook name is required.', 'hook-visual-editor' )
            ) );
        }

        $content_manager = new HVE_Content_Manager();
        $hook_data = $content_manager->hve_get_hook_content( $hook_name, $post_id );

        $detector = new HVE_Hooks_Detector();
        $metadata = $detector->hve_get_hook_metadata( $hook_name );

        $response_data = array_merge( $hook_data, $metadata );

        wp_send_json_success( $response_data );
    }

    /**
     * Save hook content
     *
     * @since 1.0.0
     * @return void
     */
    public function hve_ajax_save_hook_content() {
        check_ajax_referer( 'hve_nonce', 'nonce' );

        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( array(
                'message' => __( 'Insufficient permissions.', 'hook-visual-editor' )
            ) );
        }

        // Get and sanitize parameters
        $hook_name = isset( $_POST['hook'] ) ? sanitize_text_field( $_POST['hook'] ) : '';
        $content = isset( $_POST['content'] ) ? wp_kses_post( $_POST['content'] ) : '';
        $scope = isset( $_POST['scope'] ) ? sanitize_text_field( $_POST['scope'] ) : 'global';
        $priority = isset( $_POST['priority'] ) ? absint( $_POST['priority'] ) : 10;
        $post_id = isset( $_POST['post_id'] ) ? absint( $_POST['post_id'] ) : 0;
        $post_type = isset( $_POST['post_type'] ) ? sanitize_text_field( $_POST['post_type'] ) : '';

        if ( empty( $hook_name ) ) {
            wp_send_json_error( array(
                'message' => __( 'Hook name is required.', 'hook-visual-editor' )
            ) );
        }

        // Validate priority
        $priority = max( 1, min( 999, $priority ) );

        $content_manager = new HVE_Content_Manager();

        $data = array(
            'content' => $content,
            'scope' => $scope,
            'priority' => $priority,
            'post_type' => $post_type,
            'modified' => current_time( 'mysql' ),
            'modified_by' => get_current_user_id()
        );

        $result = false;

        switch ( $scope ) {
            case 'current':
                if ( $post_id > 0 ) {
                    $result = $content_manager->hve_save_hook_content_for_post( $hook_name, $data, $post_id );
                }
                break;

            case 'post-type':
                if ( ! empty( $post_type ) ) {
                    $result = $content_manager->hve_save_hook_content_for_post_type( $hook_name, $data, $post_type );
                }
                break;

            case 'global':
            default:
                $result = $content_manager->hve_save_hook_content_global( $hook_name, $data );
                break;
        }

        if ( $result ) {
            $this->hve_clear_hook_caches( $hook_name, $scope, $post_id );
            $this->hve_log_action( 'save', $hook_name, $scope, $post_id );

            wp_send_json_success( array(
                'message' => __( 'Changes saved successfully!', 'hook-visual-editor' )
            ) );
        } else {
            wp_send_json_error( array(
                'message' => __( 'Failed to save changes.', 'hook-visual-editor' )
            ) );
        }
    }

    /**
     * Delete hook content
     *
     * @since 1.0.0
     * @return void
     */
    public function hve_ajax_delete_hook_content() {
        check_ajax_referer( 'hve_nonce', 'nonce' );

        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( array(
                'message' => __( 'Insufficient permissions.', 'hook-visual-editor' )
            ) );
        }

        $hook_name = isset( $_POST['hook'] ) ? sanitize_text_field( $_POST['hook'] ) : '';
        $scope = isset( $_POST['scope'] ) ? sanitize_text_field( $_POST['scope'] ) : 'global';
        $post_id = isset( $_POST['post_id'] ) ? absint( $_POST['post_id'] ) : 0;

        if ( empty( $hook_name ) ) {
            wp_send_json_error( array(
                'message' => __( 'Hook name is required.', 'hook-visual-editor' )
            ) );
        }

        $content_manager = new HVE_Content_Manager();
        $result = $content_manager->hve_delete_hook_content( $hook_name, $scope, $post_id );

        if ( $result ) {
            $this->hve_clear_hook_caches( $hook_name, $scope, $post_id );
            $this->hve_log_action( 'delete', $hook_name, $scope, $post_id );

            wp_send_json_success( array(
                'message' => __( 'Content deleted successfully!', 'hook-visual-editor' )
            ) );
        } else {
            wp_send_json_error( array(
                'message' => __( 'Failed to delete content.', 'hook-visual-editor' )
            ) );
        }
    }

    /**
     * Get hook metadata
     *
     * @since 1.0.0
     * @return void
     */
    public function hve_ajax_get_hook_metadata() {
        check_ajax_referer( 'hve_nonce', 'nonce' );

        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( array(
                'message' => __( 'Insufficient permissions.', 'hook-visual-editor' )
            ) );
        }

        $hook_name = isset( $_POST['hook'] ) ? sanitize_text_field( $_POST['hook'] ) : '';

        if ( empty( $hook_name ) ) {
            wp_send_json_error( array(
                'message' => __( 'Hook name is required.', 'hook-visual-editor' )
            ) );
        }

        $detector = new HVE_Hooks_Detector();
        $metadata = $detector->hve_get_hook_metadata( $hook_name );

        wp_send_json_success( $metadata );
    }

    /**
     * Export hooks
     *
     * @since 1.0.0
     * @return void
     */
    public function hve_ajax_export_hooks() {
        check_ajax_referer( 'hve_nonce', 'nonce' );

        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( array(
                'message' => __( 'Insufficient permissions.', 'hook-visual-editor' )
            ) );
        }

        $content_manager = new HVE_Content_Manager();
        $export_data = $content_manager->hve_export_hooks();

        wp_send_json_success( $export_data );
    }

    /**
     * Import hooks
     *
     * @since 1.0.0
     * @return void
     */
    public function hve_ajax_import_hooks() {
        check_ajax_referer( 'hve_nonce', 'nonce' );

        if ( ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( array(
                'message' => __( 'Insufficient permissions.', 'hook-visual-editor' )
            ) );
        }

        $import_data = isset( $_POST['import_data'] ) ? json_decode( stripslashes( $_POST['import_data'] ), true ) : array();

        if ( empty( $import_data ) ) {
            wp_send_json_error( array(
                'message' => __( 'Invalid import data.', 'hook-visual-editor' )
            ) );
        }

        $content_manager = new HVE_Content_Manager();
        $result = $content_manager->hve_import_hooks( $import_data );

        if ( $result ) {
            wp_send_json_success( array(
                'message' => __( 'Hooks imported successfully!', 'hook-visual-editor' )
            ) );
        } else {
            wp_send_json_error( array(
                'message' => __( 'Failed to import hooks.', 'hook-visual-editor' )
            ) );
        }
    }

    /**
     * Clear hook-related caches
     *
     * @since 1.0.0
     * @param string $hook_name Hook name
     * @param string $scope Scope type
     * @param int $post_id Post ID
     * @return void
     */
    private function hve_clear_hook_caches( $hook_name, $scope, $post_id = 0 ) {
        delete_transient( 'hve_hook_' . $hook_name );
        delete_transient( 'hve_hooks_' . md5( home_url( '/' ) ) );

        if ( $post_id > 0 ) {
            clean_post_cache( $post_id );
        }

        do_action( 'hve_after_clear_caches', $hook_name, $scope, $post_id );
    }

    /**
     * Log action
     *
     * @since 1.0.0
     * @param string $action Action type
     * @param string $hook_name Hook name
     * @param string $scope Scope
     * @param int $post_id Post ID
     * @return void
     */
    private function hve_log_action( $action, $hook_name, $scope, $post_id = 0 ) {
        if ( ! get_option( 'hve_enable_logging', false ) ) {
            return;
        }

        $log_entry = array(
            'action' => $action,
            'hook' => $hook_name,
            'scope' => $scope,
            'post_id' => $post_id,
            'user_id' => get_current_user_id(),
            'timestamp' => current_time( 'mysql' )
        );

        $logs = get_option( 'hve_action_logs', array() );
        $logs[] = $log_entry;

        // Keep only last 100 entries
        if ( count( $logs ) > 100 ) {
            $logs = array_slice( $logs, -100 );
        }

        update_option( 'hve_action_logs', $logs );
    }
}