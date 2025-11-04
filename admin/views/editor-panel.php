<?php
/**
 * Editor Panel Template
 *
 * @package HookVisualEditor
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>

<!-- Hook Visual Editor Panel -->
<div id="hve-editor-panel" class="hve-editor-panel">
    <div class="hve-panel-header">
        <h2><?php esc_html_e( 'Hook Visual Editor', 'hook-visual-editor' ); ?></h2>
        <button id="hve-close-btn" class="hve-close-btn" title="<?php esc_attr_e( 'Close Editor', 'hook-visual-editor' ); ?>">
            <span class="dashicons dashicons-no"></span>
        </button>
    </div>

    <div class="hve-panel-content">
        <!-- Hook Search -->
        <div class="hve-section">
            <input type="text" id="hve-hook-search" placeholder="<?php esc_attr_e( 'Search hooks...', 'hook-visual-editor' ); ?>" class="hve-hook-search">
        </div>

        <!-- Hook Categories -->
        <div class="hve-hooks-container">
            <div class="hve-hooks-tabs">
                <button class="hve-tab active" data-category="core"><?php esc_html_e( 'Core', 'hook-visual-editor' ); ?></button>
                <button class="hve-tab" data-category="theme"><?php esc_html_e( 'Theme', 'hook-visual-editor' ); ?></button>
                <button class="hve-tab" data-category="plugins"><?php esc_html_e( 'Plugins', 'hook-visual-editor' ); ?></button>
            </div>

            <div class="hve-hooks-list">
                <div class="hve-hooks-category active" data-category="core">
                    <h3><?php esc_html_e( 'WordPress Core Hooks', 'hook-visual-editor' ); ?></h3>
                    <div class="hve-hooks" data-category="wordpress"></div>
                </div>
                <div class="hve-hooks-category" data-category="theme">
                    <h3><?php esc_html_e( 'Theme Hooks', 'hook-visual-editor' ); ?></h3>
                    <div class="hve-hooks" data-category="theme"></div>
                </div>
                <div class="hve-hooks-category" data-category="plugins">
                    <h3><?php esc_html_e( 'Plugin Hooks', 'hook-visual-editor' ); ?></h3>
                    <div class="hve-hooks" data-category="plugin"></div>
                </div>
            </div>
        </div>

        <!-- Hook Info -->
        <div class="hve-hook-info" style="display: none;">
            <div class="hve-hook-name"><?php esc_html_e( 'Hook:', 'hook-visual-editor' ); ?> <span></span></div>
            <div class="hve-hook-type"><?php esc_html_e( 'Type:', 'hook-visual-editor' ); ?> <span></span></div>
            <div class="hve-hook-source"><?php esc_html_e( 'Source:', 'hook-visual-editor' ); ?> <span></span></div>
            <div class="hve-hook-callbacks"><?php esc_html_e( 'Callbacks:', 'hook-visual-editor' ); ?> <span></span></div>
        </div>

        <!-- Content Editor -->
        <div class="hve-content-editor" style="display: none;">
            <div class="hve-editor-tabs">
                <button class="hve-editor-tab active" data-tab="visual"><?php esc_html_e( 'Visual', 'hook-visual-editor' ); ?></button>
                <button class="hve-editor-tab" data-tab="html"><?php esc_html_e( 'HTML', 'hook-visual-editor' ); ?></button>
                <button class="hve-editor-tab" data-tab="shortcode"><?php esc_html_e( 'Shortcode', 'hook-visual-editor' ); ?></button>
            </div>

            <div class="hve-editor-panes">
                <div class="hve-editor-pane active" data-pane="visual">
                    <textarea id="hve-visual-editor" class="hve-editor-content"></textarea>
                </div>
                <div class="hve-editor-pane" data-pane="html">
                    <textarea id="hve-html-editor" class="hve-editor-content" placeholder="<?php esc_attr_e( 'Enter HTML content...', 'hook-visual-editor' ); ?>"></textarea>
                </div>
                <div class="hve-editor-pane" data-pane="shortcode">
                    <textarea id="hve-shortcode-editor" class="hve-editor-content" placeholder="<?php esc_attr_e( 'Enter shortcodes and content...', 'hook-visual-editor' ); ?>"></textarea>
                </div>
            </div>
        </div>

        <!-- Scope Settings -->
        <div class="hve-scope-settings" style="display: none;">
            <h4><?php esc_html_e( 'Scope', 'hook-visual-editor' ); ?></h4>
            <div class="hve-scope-options">
                <label><input type="radio" name="hve-scope" value="global" checked> <?php esc_html_e( 'Global', 'hook-visual-editor' ); ?></label>
                <label><input type="radio" name="hve-scope" value="post-type"> <?php esc_html_e( 'Post Type', 'hook-visual-editor' ); ?></label>
                <label><input type="radio" name="hve-scope" value="current"> <?php esc_html_e( 'Current Post', 'hook-visual-editor' ); ?></label>
            </div>
            <div class="hve-post-type-selector" style="display: none;">
                <select id="hve-post-type-select">
                    <?php
                    $post_types = get_post_types( array( 'public' => true ), 'objects' );
                    foreach ( $post_types as $post_type ) {
                        echo '<option value="' . esc_attr( $post_type->name ) . '">' . esc_html( $post_type->label ) . '</option>';
                    }
                    ?>
                </select>
            </div>
        </div>

        <!-- Priority Settings -->
        <div class="hve-priority-settings" style="display: none;">
            <h4><?php esc_html_e( 'Priority', 'hook-visual-editor' ); ?></h4>
            <div class="hve-priority-controls">
                <div class="hve-preset-buttons">
                    <button class="hve-preset-btn" data-priority="1"><?php esc_html_e( 'Very Early', 'hook-visual-editor' ); ?></button>
                    <button class="hve-preset-btn active" data-priority="10"><?php esc_html_e( 'Normal', 'hook-visual-editor' ); ?></button>
                    <button class="hve-preset-btn" data-priority="50"><?php esc_html_e( 'Late', 'hook-visual-editor' ); ?></button>
                    <button class="hve-preset-btn" data-priority="999"><?php esc_html_e( 'Very Late', 'hook-visual-editor' ); ?></button>
                </div>
                <input type="number" id="hve-priority" value="10" min="1" max="999">
            </div>
        </div>
    </div>

    <div class="hve-panel-footer">
        <button id="hve-preview-btn" class="button"><?php esc_html_e( 'Preview', 'hook-visual-editor' ); ?></button>
        <button id="hve-clear-btn" class="button"><?php esc_html_e( 'Clear', 'hook-visual-editor' ); ?></button>
        <button id="hve-save-btn" class="button button-primary"><?php esc_html_e( 'Save Changes', 'hook-visual-editor' ); ?></button>
    </div>
</div>

<!-- Preview Frame -->
<iframe id="hve-preview-frame" src="<?php echo esc_url( get_permalink() ); ?>" style="display: none;"></iframe>

<!-- Loading Overlay -->
<div class="hve-loading-overlay" style="display: none;">
    <div class="hve-loading-spinner"></div>
    <div class="hve-loading-text"><?php esc_html_e( 'Loading...', 'hook-visual-editor' ); ?></div>
</div>