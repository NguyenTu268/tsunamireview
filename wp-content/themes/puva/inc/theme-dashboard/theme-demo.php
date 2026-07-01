<?php
/**
 * Puva Dashboard - Support Page
 *
 * @package puva
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>
<div class="wrap about-wrap et-admin-wrap">
    <?php puva_admin_navigation_tabs( 'puva-demo-import' ); ?>

    <div id="puva-dashboard" class="wrap about-wrap">
        <div class="welcome-content w-clearfix extra">
            <div class="w-row">
                <!-- Automatic Import Section -->
                <div class="w-col-sm-6">
                    <div class="w-box">
                        <div class="w-box-head">
                            <?php esc_html_e( '🚀 Automatic Import', 'puva' ); ?>
                            <b><?php esc_html_e( 'Recommended', 'puva' ); ?></b>
                        </div>
                        <div class="w-box-content">
                            <div class="demo-import-notice">
                                <p>
                                    <?php esc_html_e( 'Using this demo import method will delete your existing data and import a fresh copy of the demo content. Additionally, please ensure that cURL is enabled on your server. If you encounter any difficulties, we recommend trying the Alternative Demo Import method.', 'puva' ); ?>
                                </p>

                                <!-- Display warnings and notices based on conditions -->
                                <?php if ( ! defined( 'FW' ) ) : ?>
                                    <div class="demo-import-warning">
                                        <p>
                                            <strong><?php esc_html_e( 'Warning:', 'puva' ); ?></strong> 
                                            <?php esc_html_e( 'The Envy Demo Importer plugin is required to automatically import demo data. Please install and activate the plugin from', 'puva' ); ?> 
                                            <strong><?php esc_html_e( 'Puva Theme → Plugins', 'puva' ); ?></strong>.
                                        </p>
                                    </div>
                                <?php elseif ( get_option( 'puva_purchase_code_status' ) === 'valid' ) : ?>
                                    <div class="demo-import-note">
                                        <p>
                                            <strong><?php esc_html_e( 'Note:', 'puva' ); ?></strong> 
                                            <?php esc_html_e( 'After completing the demo import, you can deactivate the Envy Demo Importer plugin.', 'puva' ); ?>
                                        </p>
                                    </div>
                                <?php endif; ?>

                                <?php if ( get_option( 'puva_purchase_code_status' ) !== 'valid' ) : ?>
                                    <div class="demo-import-note">
                                        <p>
                                            <strong><?php esc_html_e( 'Note:', 'puva' ); ?></strong> 
                                            <?php esc_html_e( 'Activate the theme to unlock access to the demo import feature and seamlessly set up your website.', 'puva' ); ?>
                                        </p>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <!-- Import Button (if conditions met) -->
                            <?php if ( defined( 'FW' ) && get_option( 'puva_purchase_code_status' ) === 'valid' ) : ?>
                                <div class="w-button-link">
                                    <a href="<?php echo esc_url( self_admin_url( 'tools.php?page=fw-backups-demo-content' ) ); ?>">
                                        <i class="wp-menu-image dashicons-before dashicons-download"></i>
                                        <?php esc_html_e( 'Import Demo Data', 'puva' ); ?>
                                    </a>
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>

                <!-- Alternative Import Section -->
                <div class="w-col-sm-6">
                    <div class="w-box">
                        <div class="w-box-head">
                            <?php esc_html_e( '💡 Alternative Import', 'puva' ); ?>
                        </div>
                        <div class="w-box-content">
                            <div class="demo-import-alternative">
                                <p>
                                    <?php 
                                        echo esc_html__( 'With this method, your existing data will not be lost. Note: If you prefer a fresh start and do not want to keep your existing data, you can reset your site using ', 'puva' ) . 
                                        '<a href="https://wordpress.org/plugins/wp-reset/" target="_blank" rel="noopener noreferrer">' . esc_html__( 'WP Reset', 'puva' ) . '</a> ' . 
                                        esc_html__( 'before importing the demo data.', 'puva' ); 
                                    ?>
                                </p>

                                <!-- Step-by-Step Alternative Import Instructions -->
                                <ol>
                                    <li>
                                        <strong><?php esc_html_e( 'Install and activate the One Click Demo Import plugin.', 'puva' ); ?></strong><br>
                                        <a href="https://wordpress.org/plugins/one-click-demo-import/" target="_blank" rel="noopener noreferrer">
                                            <?php esc_html_e( '👉 Download Plugin', 'puva' ); ?>
                                        </a>
                                    </li>
                                    <li>
                                        <strong><?php esc_html_e( 'Navigate to the demo import page:', 'puva' ); ?></strong><br>
                                        <?php esc_html_e( 'Go to', 'puva' ); ?>
                                        <strong><?php esc_html_e( 'Appearance → Import Demo Data', 'puva' ); ?></strong>.<br>
                                        <?php esc_html_e( 'Click the "Import" button to install your preferred demo. The process may take some time to complete.', 'puva' ); ?>
                                    </li>
                                    <li>
                                        <strong><?php esc_html_e( 'Update Permalink Settings (After Import is Complete):', 'puva' ); ?></strong><br>
                                        <?php esc_html_e( 'Go to', 'puva' ); ?>
                                        <strong><?php esc_html_e( 'Settings → Permalinks', 'puva' ); ?></strong>.<br>
                                        <?php esc_html_e( 'Click the "Save Changes" button.', 'puva' ); ?>
                                    </li>
                                </ol>
                            </div>
                        </div>
                    </div>
                </div>
            </div> <!-- End Row -->
        </div>
    </div>
</div> <!-- End Wrap -->