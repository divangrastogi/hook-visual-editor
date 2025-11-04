<?php
/**
 * Content Manager Class
 * Handles saving, retrieving, and deleting hook content
 *
 * @package HookVisualEditor
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

class HVE_Content_Manager {

    /**
     * Option name for storing global hooks
     *
     * @var string
     */
    private $option_name = 'hve_hook_contents';

    /**
     * Meta key for post-specific hooks
     *
     * @var string
     */
    private $meta_key = '_hve_hook_contents';

    /**
     * Cache group
     *
     * @var string
     */
    private $cache_group = 'hve_hooks';

    /**
     * Constructor
     */
    public function __construct() {
        // Initialize if needed
    }

    /**
     * Get post-type specific hooks
     *
     * @since 1.0.0
     * @param string $post_type Post type
     * @return array Post-type hooks
     */
    private function hve_get_post_type_hooks( $post_type ) {
        $all_hooks = get_option( $this->option_name, array() );

        return array_filter( $all_hooks, function( $hook_data ) use ( $post_type ) {
            return isset( $hook_data['scope'] ) &&
                    'post-type' === $hook_data['scope'] &&
                    isset( $hook_data['post_type'] ) &&
                    $post_type === $hook_data['post_type'];
        });
    }

    /**
     * Get post-specific hooks
     *
     * @since 1.0.0
     * @param int $post_id Post ID
     * @return array Post hooks
     */
    private function hve_get_post_hooks( $post_id ) {
        $post_hooks = get_post_meta( $post_id, $this->meta_key, true );

        if ( ! is_array( $post_hooks ) ) {
            return array();
        }

        return $post_hooks;
    }

    /**
     * Register hook content to WordPress
     *
     * @since 1.0.0
     * @param string $hook_name Hook name
     * @param array $hook_data Hook data
     * @return void
     */
    private function hve_register_hook_content( $hook_name, $hook_data ) {
        if ( empty( $hook_data['content'] ) ) {
            return;
        }

        $priority = isset( $hook_data['priority'] ) ? absint( $hook_data['priority'] ) : 10;

        // Determine hook type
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
     * Get context cache key
     *
     * @since 1.0.0
     * @return string Cache key
     */
    private function hve_get_context_cache_key() {
        $key_parts = array( 'hve_hooks' );

        if ( is_singular() ) {
            $key_parts[] = 'singular';
            $key_parts[] = get_post_type();
            $key_parts[] = get_the_ID();
        } elseif ( is_archive() ) {
            $key_parts[] = 'archive';
        } elseif ( is_home() ) {
            $key_parts[] = 'home';
        }

        return implode( '_', $key_parts );
    }

    /**
     * Get hook content for specific hook
     *
     * @since 1.0.0
     * @param string $hook_name Hook name
     * @param int $post_id Post ID (optional)
     * @return array Hook data
     */
    public function hve_get_hook_content( $hook_name, $post_id = 0 ) {
        // Try post-specific first (highest priority)
        if ( $post_id > 0 ) {
            $post_hooks = get_post_meta( $post_id, $this->meta_key, true );

            if ( isset( $post_hooks[ $hook_name ] ) ) {
                return $post_hooks[ $hook_name ];
            }
        }

        // Try global/post-type hooks
        $all_hooks = get_option( $this->option_name, array() );

        if ( isset( $all_hooks[ $hook_name ] ) ) {
            return $all_hooks[ $hook_name ];
        }

        // Return empty structure
        return array(
            'content' => '',
            'scope' => 'global',
            'priority' => 10,
            'type' => 'action'
        );
    }

    /**
     * Save hook content globally
     *
     * @since 1.0.0
     * @param string $hook_name Hook name
     * @param array $data Hook data
     * @return bool Success status
     */
    public function hve_save_hook_content_global( $hook_name, $data ) {
        $all_hooks = get_option( $this->option_name, array() );

        $all_hooks[ $hook_name ] = array_merge(
            array(
                'scope' => 'global',
                'priority' => 10,
                'content' => '',
                'type' => 'action'
            ),
            $data
        );

        $result = update_option( $this->option_name, $all_hooks );

        if ( $result ) {
            do_action( 'hve_after_save_hook_content', $hook_name, 'global' );
        }

        return $result;
    }

    /**
     * Save hook content for specific post
     *
     * @since 1.0.0
     * @param string $hook_name Hook name
     * @param array $data Hook data
     * @param int $post_id Post ID
     * @return bool Success status
     */
    public function hve_save_hook_content_for_post( $hook_name, $data, $post_id ) {
        $post_hooks = get_post_meta( $post_id, $this->meta_key, true );

        if ( ! is_array( $post_hooks ) ) {
            $post_hooks = array();
        }

        $post_hooks[ $hook_name ] = array_merge(
            array(
                'scope' => 'current',
                'priority' => 10,
                'content' => '',
                'type' => 'action'
            ),
            $data
        );

        $result = update_post_meta( $post_id, $this->meta_key, $post_hooks );

        if ( $result ) {
            do_action( 'hve_after_save_hook_content', $hook_name, 'post' );
        }

        return $result;
    }

    /**
     * Save hook content for post type
     *
     * @since 1.0.0
     * @param string $hook_name Hook name
     * @param array $data Hook data
     * @param string $post_type Post type
     * @return bool Success status
     */
    public function hve_save_hook_content_for_post_type( $hook_name, $data, $post_type ) {
        $data['post_type'] = $post_type;
        return $this->hve_save_hook_content_global( $hook_name, $data );
    }

    /**
     * Delete hook content
     *
     * @since 1.0.0
     * @param string $hook_name Hook name
     * @param string $scope Scope type
     * @param int $post_id Post ID if applicable
     * @return bool Success status
     */
    public function hve_delete_hook_content( $hook_name, $scope = 'global', $post_id = 0 ) {
        if ( 'current' === $scope && $post_id > 0 ) {
            $post_hooks = get_post_meta( $post_id, $this->meta_key, true );

            if ( isset( $post_hooks[ $hook_name ] ) ) {
                unset( $post_hooks[ $hook_name ] );
                return update_post_meta( $post_id, $this->meta_key, $post_hooks );
            }
        } else {
            $all_hooks = get_option( $this->option_name, array() );

            if ( isset( $all_hooks[ $hook_name ] ) ) {
                unset( $all_hooks[ $hook_name ] );
                return update_option( $this->option_name, $all_hooks );
            }
        }

        return false;
    }

    /**
     * Clear hook cache
     *
     * @since 1.0.0
     * @param string $hook_name Hook name
     * @param string $scope Scope type
     * @return void
     */
    public function hve_clear_hook_cache( $hook_name, $scope ) {
        wp_cache_delete( $this->hve_get_context_cache_key(), $this->cache_group );

        // Clear all related transients
        delete_transient( 'hve_hook_' . $hook_name );
        delete_transient( 'hve_hooks_' . md5( home_url( '/' ) ) );
    }

    /**
     * Get all saved hooks
     *
     * @since 1.0.0
     * @return array All hook contents
     */
    public function hve_get_all_hooks() {
        return get_option( $this->option_name, array() );
    }

    /**
     * Clear all hook contents
     *
     * @since 1.0.0
     * @return bool Success status
     */
    public function hve_clear_all_hooks() {
        return delete_option( $this->option_name );
    }

    /**
     * Export hook contents
     *
     * @since 1.0.0
     * @return array Export data
     */
    public function hve_export_hooks() {
        return array(
            'version' => HVE_VERSION,
            'hooks' => $this->hve_get_all_hooks(),
            'exported' => current_time( 'mysql' ),
            'site_url' => get_site_url()
        );
    }

    /**
     * Import hook contents
     *
     * @since 1.0.0
     * @param array $import_data Import data
     * @return bool Success status
     */
    public function hve_import_hooks( $import_data ) {
        if ( ! isset( $import_data['hooks'] ) || ! is_array( $import_data['hooks'] ) ) {
            return false;
        }

        // Validate version compatibility
        if ( isset( $import_data['version'] ) && version_compare( $import_data['version'], HVE_VERSION, '>' ) ) {
            error_log( 'HVE: Importing from newer version - may have compatibility issues' );
        }

        return update_option( $this->option_name, $import_data['hooks'] );
    }
}