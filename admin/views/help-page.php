<?php
/**
 * Help Page Template
 *
 * @package HookVisualEditor
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>

<div class="wrap">
    <h1><?php esc_html_e( 'Hook Visual Editor - Help & Documentation', 'hook-visual-editor' ); ?></h1>

    <div class="hve-help-content">
        <div class="hve-help-section">
            <h2><?php esc_html_e( 'Getting Started', 'hook-visual-editor' ); ?></h2>
            <ol>
                <li><?php esc_html_e( 'Navigate to any page or post on your website', 'hook-visual-editor' ); ?></li>
                <li><?php esc_html_e( 'Look for the "Edit Hooks" link in the WordPress admin bar', 'hook-visual-editor' ); ?></li>
                <li><?php esc_html_e( 'Click the link to open the visual hook editor', 'hook-visual-editor' ); ?></li>
                <li><?php esc_html_e( 'Select a hook from the list and start editing', 'hook-visual-editor' ); ?></li>
            </ol>
        </div>

        <div class="hve-help-section">
            <h2><?php esc_html_e( 'Understanding Hooks', 'hook-visual-editor' ); ?></h2>
            <p><?php esc_html_e( 'WordPress hooks are points in the code where you can add your own content or modify existing content. There are two types:', 'hook-visual-editor' ); ?></p>

            <h3><?php esc_html_e( 'Action Hooks', 'hook-visual-editor' ); ?></h3>
            <p><?php esc_html_e( 'Action hooks allow you to add content at specific points. For example, wp_head adds content to the &lt;head&gt; section.', 'hook-visual-editor' ); ?></p>

            <h3><?php esc_html_e( 'Filter Hooks', 'hook-visual-editor' ); ?></h3>
            <p><?php esc_html_e( 'Filter hooks allow you to modify existing content. For example, the_content modifies the post content.', 'hook-visual-editor' ); ?></p>
        </div>

        <div class="hve-help-section">
            <h2><?php esc_html_e( 'Editor Features', 'hook-visual-editor' ); ?></h2>
            <ul>
                <li><strong><?php esc_html_e( 'Visual Editor:', 'hook-visual-editor' ); ?></strong> <?php esc_html_e( 'Rich text editor with formatting options', 'hook-visual-editor' ); ?></li>
                <li><strong><?php esc_html_e( 'HTML Editor:', 'hook-visual-editor' ); ?></strong> <?php esc_html_e( 'Direct HTML editing for advanced users', 'hook-visual-editor' ); ?></li>
                <li><strong><?php esc_html_e( 'Shortcode Support:', 'hook-visual-editor' ); ?></strong> <?php esc_html_e( 'Use WordPress shortcodes in your content', 'hook-visual-editor' ); ?></li>
                <li><strong><?php esc_html_e( 'Live Preview:', 'hook-visual-editor' ); ?></strong> <?php esc_html_e( 'See changes instantly with live preview', 'hook-visual-editor' ); ?></li>
                <li><strong><?php esc_html_e( 'Scope Options:', 'hook-visual-editor' ); ?></strong> <?php esc_html_e( 'Control where your content appears', 'hook-visual-editor' ); ?></li>
            </ul>
        </div>

        <div class="hve-help-section">
            <h2><?php esc_html_e( 'Troubleshooting', 'hook-visual-editor' ); ?></h2>
            <h3><?php esc_html_e( 'Content Not Appearing', 'hook-visual-editor' ); ?></h3>
            <ul>
                <li><?php esc_html_e( 'Check that the hook is actually fired on the page', 'hook-visual-editor' ); ?></li>
                <li><?php esc_html_e( 'Verify the priority setting (higher numbers = later execution)', 'hook-visual-editor' ); ?></li>
                <li><?php esc_html_e( 'Clear any caching plugins', 'hook-visual-editor' ); ?></li>
            </ul>

            <h3><?php esc_html_e( 'Editor Not Loading', 'hook-visual-editor' ); ?></h3>
            <ul>
                <li><?php esc_html_e( 'Ensure you have manage_options capability', 'hook-visual-editor' ); ?></li>
                <li><?php esc_html_e( 'Check browser console for JavaScript errors', 'hook-visual-editor' ); ?></li>
                <li><?php esc_html_e( 'Disable other plugins temporarily', 'hook-visual-editor' ); ?></li>
            </ul>
        </div>

        <div class="hve-help-section">
            <h2><?php esc_html_e( 'FAQ', 'hook-visual-editor' ); ?></h2>
            <h3><?php esc_html_e( 'Is this safe to use?', 'hook-visual-editor' ); ?></h3>
            <p><?php esc_html_e( 'Yes, all content is properly sanitized and escaped. Only administrators can access the editor.', 'hook-visual-editor' ); ?></p>

            <h3><?php esc_html_e( 'Can I use shortcodes?', 'hook-visual-editor' ); ?></h3>
            <p><?php esc_html_e( 'Yes, shortcodes are fully supported and will be processed when the content is displayed.', 'hook-visual-editor' ); ?></p>

            <h3><?php esc_html_e( 'What happens if I deactivate the plugin?', 'hook-visual-editor' ); ?></h3>
            <p><?php esc_html_e( 'All hook content is safely stored and will be restored when you reactivate the plugin.', 'hook-visual-editor' ); ?></p>
        </div>
    </div>
</div>

<style>
.hve-help-content .hve-help-section {
    margin-bottom: 30px;
    padding: 20px;
    background: #fff;
    border: 1px solid #ddd;
    border-radius: 4px;
}

.hve-help-content h2 {
    margin-top: 0;
    color: #23282d;
    border-bottom: 1px solid #eee;
    padding-bottom: 10px;
}

.hve-help-content h3 {
    color: #23282d;
}

.hve-help-content ol,
.hve-help-content ul {
    padding-left: 20px;
}

.hve-help-content li {
    margin-bottom: 5px;
}
</style>