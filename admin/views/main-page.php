<?php
/**
 * Main Admin Page Template
 *
 * @package HookVisualEditor
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>

<div class="wrap">
    <h1><?php esc_html_e( 'Hook Visual Editor', 'hook-visual-editor' ); ?></h1>

    <div class="hve-main-content">
        <div class="hve-section">
            <h2><?php esc_html_e( 'Getting Started', 'hook-visual-editor' ); ?></h2>
            <p><?php esc_html_e( 'Welcome to Hook Visual Editor! This tool allows you to visually edit content that gets injected into WordPress hooks.', 'hook-visual-editor' ); ?></p>

            <div class="hve-instructions">
                <h3><?php esc_html_e( 'How to Use:', 'hook-visual-editor' ); ?></h3>
                <ol>
                    <li><?php esc_html_e( 'Go to any page or post on your site', 'hook-visual-editor' ); ?></li>
                    <li><?php esc_html_e( 'Click the "Edit Hooks" link in the admin bar', 'hook-visual-editor' ); ?></li>
                    <li><?php esc_html_e( 'Select a hook from the list and add your content', 'hook-visual-editor' ); ?></li>
                    <li><?php esc_html_e( 'Save your changes and see them live on the page', 'hook-visual-editor' ); ?></li>
                </ol>
            </div>
        </div>

        <div class="hve-section">
            <h2><?php esc_html_e( 'Available Hooks', 'hook-visual-editor' ); ?></h2>
            <p><?php esc_html_e( 'Here are some common hooks you can edit:', 'hook-visual-editor' ); ?></p>

            <div class="hve-hooks-list">
                <div class="hve-hook-category">
                    <h4><?php esc_html_e( 'WordPress Core Hooks', 'hook-visual-editor' ); ?></h4>
                    <ul>
                        <li><code>wp_head</code> - <?php esc_html_e( 'Add content to the &lt;head&gt; section', 'hook-visual-editor' ); ?></li>
                        <li><code>wp_footer</code> - <?php esc_html_e( 'Add content before closing &lt;/body&gt; tag', 'hook-visual-editor' ); ?></li>
                        <li><code>the_content</code> - <?php esc_html_e( 'Modify post content', 'hook-visual-editor' ); ?></li>
                        <li><code>wp_body_open</code> - <?php esc_html_e( 'Add content after opening &lt;body&gt; tag', 'hook-visual-editor' ); ?></li>
                    </ul>
                </div>

                <div class="hve-hook-category">
                    <h4><?php esc_html_e( 'Theme Hooks', 'hook-visual-editor' ); ?></h4>
                    <ul>
                        <li><code>genesis_before_header</code> - <?php esc_html_e( 'Genesis theme hook', 'hook-visual-editor' ); ?></li>
                        <li><code>astra_header_after</code> - <?php esc_html_e( 'Astra theme hook', 'hook-visual-editor' ); ?></li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="hve-section">
            <h2><?php esc_html_e( 'Quick Actions', 'hook-visual-editor' ); ?></h2>
            <p>
                <a href="<?php echo esc_url( add_query_arg( 'hve_editor', '1', home_url( '/' ) ) ); ?>" class="button button-primary" target="_blank">
                    <?php esc_html_e( 'Open Editor on Homepage', 'hook-visual-editor' ); ?>
                </a>
                <a href="<?php echo esc_url( admin_url( 'admin.php?page=hve-settings' ) ); ?>" class="button">
                    <?php esc_html_e( 'Settings', 'hook-visual-editor' ); ?>
                </a>
                <a href="<?php echo esc_url( admin_url( 'admin.php?page=hve-help' ) ); ?>" class="button">
                    <?php esc_html_e( 'Help & Documentation', 'hook-visual-editor' ); ?>
                </a>
            </p>
        </div>
    </div>
</div>

<style>
.hve-main-content .hve-section {
    margin-bottom: 30px;
    padding: 20px;
    background: #fff;
    border: 1px solid #ddd;
    border-radius: 4px;
}

.hve-main-content h2 {
    margin-top: 0;
    color: #23282d;
}

.hve-main-content h3 {
    color: #23282d;
}

.hve-main-content h4 {
    color: #23282d;
    margin-bottom: 10px;
}

.hve-hooks-list {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
    gap: 20px;
}

.hve-hook-category {
    background: #f8f9fa;
    padding: 15px;
    border-radius: 4px;
}

.hve-hook-category code {
    background: #e1e1e1;
    padding: 2px 4px;
    border-radius: 3px;
    font-family: monospace;
}

.hve-hook-category ul {
    margin: 0;
    padding-left: 20px;
}

.hve-hook-category li {
    margin-bottom: 5px;
}
</style>