<?php
/**
 * Settings Page Template
 *
 * @package HookVisualEditor
 * @since 1.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>

<div class="wrap">
    <h1><?php esc_html_e( 'Hook Visual Editor Settings', 'hook-visual-editor' ); ?></h1>

    <form method="post" action="options.php">
        <?php
        settings_fields( 'hve_settings_group' );
        do_settings_sections( 'hve-settings' );
        submit_button();
        ?>
    </form>

    <div class="hve-settings-info">
        <h2><?php esc_html_e( 'About Hook Scopes', 'hook-visual-editor' ); ?></h2>
        <p><?php esc_html_e( 'Hook Visual Editor supports different scopes for your content:', 'hook-visual-editor' ); ?></p>

        <ul>
            <li><strong><?php esc_html_e( 'Global:', 'hook-visual-editor' ); ?></strong> <?php esc_html_e( 'Content appears on all pages where the hook is fired.', 'hook-visual-editor' ); ?></li>
            <li><strong><?php esc_html_e( 'Post Type:', 'hook-visual-editor' ); ?></strong> <?php esc_html_e( 'Content appears on all posts of a specific post type.', 'hook-visual-editor' ); ?></li>
            <li><strong><?php esc_html_e( 'Current Post:', 'hook-visual-editor' ); ?></strong> <?php esc_html_e( 'Content appears only on the specific post being edited.', 'hook-visual-editor' ); ?></li>
        </ul>

        <h2><?php esc_html_e( 'Security Note', 'hook-visual-editor' ); ?></h2>
        <p><?php esc_html_e( 'Only users with the "manage_options" capability can access the hook editor. All content is sanitized and escaped properly.', 'hook-visual-editor' ); ?></p>
    </div>
</div>