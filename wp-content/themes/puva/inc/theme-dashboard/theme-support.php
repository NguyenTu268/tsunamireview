<?php
/**
 * Puva Dashboard Support Page
 *
 * @package puva
 */

// Exit if accessed directly.
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}
?>

<div class="wrap about-wrap et-admin-wrap">

	<?php puva_admin_navigation_tabs( 'puva-support' ); ?>

    <div id="puva-dashboard" class="wrap about-wrap">
        <div class="welcome-content w-clearfix extra">
            <ul class="support-sub-menu">
                <li><a href="#support"><?php esc_html_e('Support', 'puva'); ?></a></li>
                <li><a href="#child-theme"><?php esc_html_e('Child Theme', 'puva'); ?></a></li>
                <li><a href="#theme-update"><?php esc_html_e('Theme Update', 'puva'); ?></a></li>
                <li><a href="#pro-plugin-update"><?php esc_html_e('Pro Plugins Update', 'puva'); ?></a></li>
                <li><a href="#error-404"><?php esc_html_e('404 Error', 'puva'); ?></a></li>
                <li><a href="#elementor-issue"><?php esc_html_e('Elementor Edit Page Not Loading', 'puva'); ?></a></li>
            </ul>

            <!-- Support Section -->
            <div id="support" class="et-support-section">
                <div class="et-section-title"><?php esc_html_e('👨🏻‍💻 Support', 'puva'); ?></div>
                <div class="et-support-content">
                    <p><?php printf(
                        esc_html__('Puva comes with %s and %s. Once your initial support period ends, you can extend it for an additional %s.', 'puva'),
                        '<strong>' . esc_html__('6 months of support', 'puva') . '</strong>',
                        '<strong>' . esc_html__('free lifetime updates', 'puva') . '</strong>',
                        '<strong>' . esc_html__('6 or 12 months', 'puva') . '</strong>'
                    ); ?></p>
                    
                    <p><?php esc_html_e('Even if you choose not to extend support, you can still submit', 'puva'); ?>
                        <strong><?php esc_html_e('bug reports', 'puva'); ?></strong>
                        <?php 
                        printf(
                            esc_html__('via email at %s or item comments.', 'puva'),
                            '<a href="mailto:' . esc_attr('hello@envytheme.com') . '">hello@envytheme.com</a>'
                        ); 
                        ?>
                    </p>

                    <br>

                    <p><?php esc_html_e( 'If you encounter any issues, please submit a ticket through our support system. Our dedicated support team is highly enthusiastic and committed to resolving your concerns as quickly as possible—just give them the opportunity.', 'puva' ); ?> <a href="<?php echo esc_url( 'https://support.envytheme.com/' ); ?>" target="_blank" rel="noopener noreferrer"><i class="wp-menu-image dashicons-before dashicons-tag et-sat-icon"></i> <?php esc_html_e( 'Submit a ticket here', 'puva' ); ?></a></p>

                    <div class="w-row">
                        <div class="w-col-sm-6"><h3>
                            <?php esc_html_e("🔹 What's Included in Support?", 'puva'); ?></h3>
                            <ul>
                                <li><?php esc_html_e('Assistance with theme features and issues related to the theme.', 'puva'); ?></li>
                                <li><?php esc_html_e('Bug fixes and guidance on using the theme.', 'puva'); ?></li>
                            </ul>
                        </div>
                        <div class="w-col-sm-6 not-included">
                            <h3><?php esc_html_e("🚫 What's Not Included?", 'puva'); ?></h3>
                            <ul>
                                <li><?php esc_html_e('Custom coding or modifications.', 'puva'); ?></li>
                                <li><?php esc_html_e('Support for third-party plugins.', 'puva'); ?></li>
                            </ul>
                        </div>
                    </div>

                    <p><?php esc_html_e('➤ For more details, please check', 'puva'); ?>
                        <a href="<?php echo esc_url('https://themeforest.net/page/item_support_policy'); ?>" target="_blank" rel="noopener noreferrer">
                            <?php esc_html_e("Envato’s Item Support Policy", 'puva'); ?>
                        </a>
                    </p>

                    <p><?php esc_html_e('➤ If you need advanced customization or custom work, we recommend', 'puva'); ?>
                        <a href="<?php echo esc_url('https://shop.envytheme.com/submit-your-service-order/'); ?>"  target="_blank" rel="noopener noreferrer"> 
                            <?php esc_html_e('submitting your order here', 'puva'); ?>
                        </a>
                    </p>
                </div>
            </div>

            <!-- Child Theme Section -->
            <div id="child-theme" class="et-support-section">
            <div class="et-section-title"><?php esc_html_e('📝 Child Theme', 'puva'); ?></div>
                <div class="et-support-content">
                    <div class="puva-install-guide">
                        <ol>
                            <li>
                                <strong><?php esc_html_e('Find Puva Child Theme', 'puva'); ?></strong><br>
                                <?php esc_html_e('You will find the Puva Child Theme inside the theme bundle after purchasing.', 'puva'); ?><br>
                                <?php esc_html_e('Ensure that you have downloaded the full theme package from', 'puva'); ?>
                                <a href="<?php echo esc_url('https://themeforest.net/downloads'); ?>" target="_blank" rel="noopener noreferrer">
                                    <?php esc_html_e('ThemeForest.', 'puva'); ?>
                                </a>
                            </li>

                            <li>
                                <strong><?php esc_html_e('Prepare the Child Theme', 'puva'); ?></strong><br>
                                <?php esc_html_e('Extract the downloaded ZIP file and locate the', 'puva'); ?> 
                                <strong><?php esc_html_e('puva-child.zip', 'puva'); ?></strong> 
                                <?php esc_html_e('file.', 'puva'); ?>
                            </li>

                            <li>
                                <strong><?php esc_html_e('Install the Child Theme', 'puva'); ?></strong><br>
                                <?php esc_html_e('Go to', 'puva'); ?> 
                                <strong><?php esc_html_e('Dashboard', 'puva'); ?> → <?php esc_html_e('Appearance', 'puva'); ?> → <?php esc_html_e('Themes', 'puva'); ?> → <?php esc_html_e('Add New', 'puva'); ?> → <?php esc_html_e('Upload Theme.', 'puva'); ?></strong><br>
                                <?php esc_html_e('Click "Choose File", select', 'puva'); ?> 
                                <strong><?php esc_html_e('puva-child.zip', 'puva'); ?></strong>, 
                                <?php esc_html_e('and click "Install Now".', 'puva'); ?>
                            </li>

                            <li>
                                <strong><?php esc_html_e('Activate the Child Theme', 'puva'); ?></strong><br>
                                <?php esc_html_e('Once installed, click', 'puva'); ?> 
                                <strong><?php esc_html_e('"Activate"', 'puva'); ?></strong> 
                                <?php esc_html_e('to start using the Puva Child Theme.', 'puva'); ?>
                            </li>

                            <li>
                                <strong><?php esc_html_e('Verify Theme Installation', 'puva'); ?></strong><br>
                                <?php esc_html_e('Ensure that Puva Parent Theme is installed and active before using the child theme.', 'puva'); ?><br>
                                <?php esc_html_e('You can check this in', 'puva'); ?> 
                                <strong><?php esc_html_e('Dashboard', 'puva'); ?> → <?php esc_html_e('Appearance', 'puva'); ?> → <?php esc_html_e('Themes.', 'puva'); ?></strong>
                            </li>

                            <li>
                                <strong><?php esc_html_e('Customize Puva Theme with Child Theme', 'puva'); ?></strong><br>
                                <?php esc_html_e('Use the child theme to customize your website without affecting parent theme updates.', 'puva'); ?><br>
                                <?php esc_html_e('For more details on using child themes, visit the', 'puva'); ?> 
                                <a href="<?php echo esc_url('https://developer.wordpress.org/themes/advanced-topics/child-themes/'); ?>" target="_blank" rel="noopener">
                                    <?php esc_html_e('WordPress Child Theme Documentation.', 'puva'); ?>
                                </a>
                            </li>
                        </ol>

                    </div>
                </div>
            </div>

            <!-- Theme Update Section -->
            <div id="theme-update" class="et-support-section">
            <div class="et-section-title"><?php esc_html_e('🔄 Theme Update', 'puva'); ?></div>
                <div class="et-support-content">
                    <div class="puva-install-guide">
                        <ol>
                            <li>
                                <strong><?php esc_html_e('Download the Puva Files', 'puva'); ?></strong><br>
                                <?php esc_html_e('Log in to your', 'puva'); ?> 
                                <a href="<?php echo esc_url('https://themeforest.net/downloads'); ?>" target="_blank" rel="noopener noreferrer">
                                    <?php esc_html_e('ThemeForest account.', 'puva'); ?>
                                </a> 
                                <?php esc_html_e('Navigate to the Downloads tab and locate Puva.', 'puva'); ?>
                            </li>

                            <li>
                                <strong><?php esc_html_e('Choose the Correct File', 'puva'); ?></strong><br>
                                <?php esc_html_e('Select', 'puva'); ?> 
                                <em><?php esc_html_e('"All files and documentation" (full ZIP folder).', 'puva'); ?></em>
                                <?php esc_html_e('Extract the ZIP file and locate the', 'puva'); ?> 
                                <strong><?php esc_html_e('puva.zip', 'puva'); ?></strong> 
                                <?php esc_html_e('file.', 'puva'); ?>
                            </li>

                            <li>
                                <strong><?php esc_html_e('Install the Theme', 'puva'); ?></strong><br>
                                <?php esc_html_e('Go to', 'puva'); ?> 
                                <strong><?php esc_html_e('Dashboard', 'puva'); ?> → <?php esc_html_e('Appearance', 'puva'); ?> → <?php esc_html_e('Themes', 'puva'); ?> → <?php esc_html_e('Add New', 'puva'); ?> → <?php esc_html_e('Upload Theme.', 'puva'); ?></strong><br>
                                <?php esc_html_e('Click "Choose File", select', 'puva'); ?> 
                                <strong><?php esc_html_e('puva.zip', 'puva'); ?></strong>, 
                                <?php esc_html_e('and click "Install Now".', 'puva'); ?>
                            </li>

                            <li>
                                <strong><?php esc_html_e('Update the Puva Toolkit Plugin', 'puva'); ?></strong><br>
                                <?php esc_html_e('Delete the old Puva Toolkit plugin.', 'puva'); ?><br>
                                <?php esc_html_e('Install the updated version from:', 'puva'); ?>
                                <strong><?php esc_html_e('Dashboard', 'puva'); ?> → <?php esc_html_e('Puva Theme', 'puva'); ?> → <?php esc_html_e('Plugins.', 'puva'); ?></strong>
                            </li>

                            <li>
                                <strong><?php esc_html_e('Updating the Theme', 'puva'); ?></strong><br>
                                <?php esc_html_e('For different update methods and detailed instructions, please check the', 'puva'); ?>
                                <a href="<?php echo esc_url('https://docs.envytheme.com/envydoc/puva-theme-documentation/'); ?>" target="_blank" rel="noopener noreferrer">
                                    <?php esc_html_e('Puva Theme Documentation.', 'puva'); ?>
                                </a>
                            </li>
                        </ol>
                    </div>
                </div>
            </div>

            <!-- Pro Plugins Update Section -->
            <div id="pro-plugin-update" class="et-support-section">
                <div class="et-section-title"><?php esc_html_e('🔄 Pro Plugins Update', 'puva'); ?></div>
                <div class="et-support-content">
                    <div class="puva-install-guide">
                        <ol>
                            <li>
                                <strong><?php esc_html_e('Note:', 'puva'); ?></strong><br>
                                <?php esc_html_e("We do not provide licenses for Pro plugins, so automatic updates are not available.", "puva"); ?>
                                <?php esc_html_e("To receive automatic updates directly from the dashboard, you will need to purchase the Pro plugin separately.", "puva"); ?>
                                <?php esc_html_e("However, we provide the latest plugin files. Please follow the steps below to update Pro plugins:", "puva"); ?>
                            </li>

                            <li>
                                <strong><?php esc_html_e('Step 1:', 'puva'); ?></strong>
                                <?php esc_html_e('Delete the old Pro plugin from your Dashboard.', 'puva'); ?>
                            </li>

                            <li>
                                <strong><?php esc_html_e('Step 2:', 'puva'); ?></strong>
                                <?php esc_html_e('Install the updated version from:', 'puva'); ?>
                                <strong><?php esc_html_e('Dashboard → Puva Theme → Plugins.', 'puva'); ?></strong>
                            </li>
                        </ol>
                    </div>
                </div>
            </div>

            <!-- 404 Error Section -->
            <div id="error-404" class="et-support-section">
                <div class="et-section-title"><?php esc_html_e('🛠 Fix 404 Page Not Found Issue', 'puva'); ?></div>
                <div class="et-support-content">
                    <div class="puva-install-guide">
                        <ol>
                            <li>
                                <strong><?php esc_html_e('Step 1: Reset Permalinks(Most Common Fix)', 'puva'); ?></strong><br>
                                <?php esc_html_e('Go to', 'puva'); ?>
                                <strong><?php esc_html_e('Dashboard → Settings → Permalinks', 'puva'); ?></strong>.<br>
                                <?php esc_html_e('Select', 'puva'); ?>
                                <strong><?php esc_html_e('Post name', 'puva'); ?></strong>
                                <?php esc_html_e('(or your preferred permalink structure).', 'puva'); ?><br>
                                <?php esc_html_e('Click', 'puva'); ?>
                                <strong><?php esc_html_e('Save Changes', 'puva'); ?></strong>
                                <?php esc_html_e('(even if it was already selected).', 'puva'); ?><br>
                                <?php esc_html_e('Refresh your website and check if the issue is resolved.', 'puva'); ?>
                            </li>

                            <li>
                                <strong><?php esc_html_e('Step 2:', 'puva'); ?></strong>
                                <?php esc_html_e('If the issue persists, ensure your .htaccess file is correctly configured. You may need to update or reset it.', 'puva'); ?>
                            </li>

                            <li>
                                <strong><?php esc_html_e('Step 3:', 'puva'); ?></strong>
                                <?php esc_html_e('Deactivate all plugins to check for conflicts, then reactivate them one by one.', 'puva'); ?>
                            </li>
                        </ol>
                    </div>
                </div>
            </div>

            <!-- Elementor Page Not Loading Issue Section -->
            <div id="elementor-issue" class="et-support-section">
                <div class="et-section-title"><?php esc_html_e('⏳ Fix Elementor Page Not Loading Issue', 'puva'); ?></div>
                <div class="et-support-content">
                    <div class="puva-install-guide">
                        <ol>

                            <li>
                                <strong><?php esc_html_e('Step 1: Increase PHP Memory Limit(Most Common Fix)', 'puva'); ?></strong><br>
                                <?php esc_html_e('Elementor may require more memory. Increase it by adding the following line to your wp-config.php file:', 'puva'); ?>
                                <code>define( 'WP_MEMORY_LIMIT', '256M' );</code>
                            </li>

                            <li>
                                <strong><?php esc_html_e('Step 2: Enable Switch Editor Loader(Most Common Fix)', 'puva'); ?></strong><br>
                                <?php esc_html_e('Go to', 'puva'); ?>
                                <strong><?php esc_html_e('Elementor → Settings → Advanced', 'puva'); ?></strong>.<br>
                                <?php esc_html_e('Enable', 'puva'); ?>
                                <strong><?php esc_html_e('"Switch Editor Loader Method"', 'puva'); ?></strong>
                                <?php esc_html_e('option and save changes.', 'puva'); ?>
                            </li>

                            <li>
                                <strong><?php esc_html_e('Step 3: Reset Permalinks', 'puva'); ?></strong><br>
                                <?php esc_html_e('Go to', 'puva'); ?>
                                <strong><?php esc_html_e('Dashboard → Settings → Permalinks', 'puva'); ?></strong>.<br>
                                <?php esc_html_e('Select', 'puva'); ?>
                                <strong><?php esc_html_e('Post name', 'puva'); ?></strong>
                                <?php esc_html_e('(or your preferred permalink structure).', 'puva'); ?><br>
                                <?php esc_html_e('Click', 'puva'); ?>
                                <strong><?php esc_html_e('Save Changes', 'puva'); ?></strong>
                                <?php esc_html_e('(even if it was already selected).', 'puva'); ?><br>
                                <?php esc_html_e('Refresh your website and check if the issue is resolved.', 'puva'); ?>
                            </li>

                            <li>
                                <strong><?php esc_html_e('Step 4: Plugin Conflict Check', 'puva'); ?></strong><br>
                                <?php esc_html_e('Deactivate all plugins except Elementor to check for conflicts, then reactivate them one by one.', 'puva'); ?>
                            </li>
                        </ol>
                    </div>
                </div>
            </div>

            <div class="more-et-theme-doc"></div>

        </div>
    </div>

</div> <!-- end wrap -->
