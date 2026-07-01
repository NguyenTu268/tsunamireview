<?php
/**
 * Puva Dashboard Functionalities
 *
 * Handles theme dashboard pages, menu items, scripts, and redirections.
 */

// Load required files
require get_parent_theme_file_path('/inc/theme-dashboard/tgmpa/tgmpa.php');

/**
 * Add Puva Theme dashboard menu and submenu pages.
 */
function puva_dashboard_submenu_page() {
    add_menu_page(
        esc_html__('Puva Theme', 'puva'),
        esc_html__('Puva Theme', 'puva'),
        'manage_options',
        'puva-dashboard',
        '',
        get_template_directory_uri() . '/inc/theme-dashboard/images/dashboard.svg',
        2
    );

    // Define submenu pages
    $submenus = array(
        'puva-dashboard'      => array('title' => __('Getting Started', 'puva'), 'callback' => 'puva_screen_welcome'),
        'puva-admin-plugins'  => array('title' => __('Plugins', 'puva'), 'callback' => 'puva_screen_plugin'),
        'puva-activation'     => array('title' => __('Activation', 'puva'), 'callback' => 'puva_activation_page'),
        'puva-demo-import'    => array('title' => __('Demo Import', 'puva'), 'callback' => 'puva_demo_page'),
        'puva_opt'            => array('title' => __('Theme Options', 'puva'), 'callback' => 'puva_options_page'),
        'puva-support'        => array('title' => __('Support + Others', 'puva'), 'callback' => 'puva_support_page'),
        'puva-more-themes'    => array('title' => __('+ More Themes', 'puva'), 'callback' => 'puva_more_themes_page'),
    );

    if (!function_exists('puva_function_pcs')) {
        unset($submenus['puva-activation']);
        unset($submenus['puva-demo-import']);
        unset($submenus['puva_opt']);
    }

    foreach ($submenus as $slug => $menu) {
        add_submenu_page(
            'puva-dashboard',
            $menu['title'],
            $menu['title'],
            'manage_options',
            $slug,
            $menu['callback']
        );
    }
}
add_action('admin_menu', 'puva_dashboard_submenu_page');

/**
 * Load the "Getting Started" page.
 */
function puva_screen_welcome() {
	echo '<div class="wrap" style="height:0;overflow:hidden;"><h2></h2></div>';
    locate_template('/inc/theme-dashboard/welcome.php', true, true);
}

/**
 * Load the "Support" page.
 */
function puva_support_page() {
	echo '<div class="wrap" style="height:0;overflow:hidden;"><h2></h2></div>';
    locate_template('/inc/theme-dashboard/theme-support.php', true, true);
}

/**
 * Load the "Demo Import" page.
 */
function puva_demo_page() {
	echo '<div class="wrap" style="height:0;overflow:hidden;"><h2></h2></div>';
    locate_template('/inc/theme-dashboard/theme-demo.php', true, true);
}

/**
 * Load the "More Themes" page.
 */
function puva_more_themes_page() {
	echo '<div class="wrap" style="height:0;overflow:hidden;"><h2></h2></div>';
    locate_template('/inc/theme-dashboard/theme-more-themes.php', true, true);
}

/**
 * Load the "Plugin Installation" page.
 */
function puva_screen_plugin() {
	echo '<div class="wrap" style="height:0;overflow:hidden;"><h2></h2></div>';
    locate_template('/inc/theme-dashboard/install-plugins.php', true, true);
}

// Load admin-related files if in the admin dashboard
if (is_admin()) {
    include_once get_template_directory() . '/inc/theme-dashboard/et-admin.php';
}

/**
 * Enqueue admin dashboard styles and scripts.
 */
function puva_enqueue_scripts() {
    wp_enqueue_style('puva-admin-styles', PUVA_THEME_URI . '/inc/theme-dashboard/css/admin-pages.css', array(), wp_get_theme()->get('Version'));
    wp_enqueue_script('puva-admin', PUVA_THEME_URI . '/inc/theme-dashboard/js/theme-admin.min.js', array('jquery'), wp_get_theme()->get('Version'), true);
}
add_action('admin_enqueue_scripts', 'puva_enqueue_scripts');

/**
 * Generate Puva Admin Navigation Tabs.
 *
 * @param string $active_tab Active tab identifier.
 */
function puva_admin_navigation_tabs($active_tab) {
    $puva_my_theme = wp_get_theme();
    $plugin_active = function_exists('puva_function_pcs');

    if ($puva_my_theme->parent_theme) {
        $puva_my_theme = wp_get_theme(basename(get_template_directory()));
    }

    // Determine theme activation status class
    $theme_status = '';
    if ($plugin_active) {
        $theme_status = get_option('puva_purchase_code_status') === 'valid' ? 'et-valid-nav' : 'et-not-valid-nav';
    }

    ?>
    <div class="et-header">
        <h1><?php echo esc_html__('Welcome to ', 'puva') . esc_html($puva_my_theme->Name) . esc_html__(' Theme', 'puva'); ?></h1>
        <div class="about-text"><?php printf(esc_html__('Version: %s', 'puva'), esc_html($puva_my_theme->Version)); ?></div>
        <div class="about-text">
            <?php echo esc_html__('Thank you for choosing ', 'puva') . esc_html($puva_my_theme->Name) . esc_html__(' WordPress Theme! Get started building your stunning site by easily importing theme prebuilt demos and customizing the theme options to suit your needs.', 'puva'); ?>
        </div>
        <img class="welcome-shape" src="<?php echo esc_url(get_template_directory_uri() . '/screenshot.png'); ?>" alt="<?php echo esc_attr__('Banner', 'puva'); ?>">
        <a href="https://themeforest.net/downloads" target="_blank" class="etd-rating">
            <span class="dashicons dashicons-star-filled"></span>
            <?php echo esc_html__('Rate ', 'puva') . esc_html($puva_my_theme->Name) . esc_html__(' Theme on ThemeForest', 'puva'); ?>
        </a>
    </div>

    <?php
    $tabs = array(
        'dashboard'          => array('title' => __('Getting Started', 'puva'), 'url' => 'admin.php?page=puva-dashboard'),
        'puva-admin-plugins' => array('title' => __('Plugins', 'puva'), 'url' => 'admin.php?page=puva-admin-plugins'),
        'puva-activation'    => array('title' => __('Activation', 'puva'), 'url' => 'admin.php?page=puva-activation'),
        'puva-demo-import'   => array('title' => __('Demo Import', 'puva'), 'url' => 'admin.php?page=puva-demo-import'),
        'options'            => array('title' => __('Theme Options', 'puva'), 'url' => 'admin.php?page=puva_opt'),
        'puva-support'      => array('title' => __('Support + Others', 'puva'), 'url' => 'admin.php?page=puva-support'),
        'puva-more-themes'  => array('title' => __('+ More Themes', 'puva'), 'url' => 'admin.php?page=puva-more-themes'),
    );

    $disabled_tabs = array('puva-activation', 'puva-demo-import', 'options');
    ?>
    <h2 class="nav-tab-wrapper wp-clearfix <?php echo esc_attr($theme_status); ?>">
        <?php
        foreach ($tabs as $key => $tab) {
            $is_disabled = (!$plugin_active && in_array($key, $disabled_tabs));
            $class = 'et-nav-' . $key . ' nav-tab' . ($active_tab === $key ? ' nav-tab-active' : '') . ($is_disabled ? ' et-disabled-tab' : '');
            $href = $is_disabled ? '#' : esc_url(self_admin_url($tab['url']));
            $tooltip = $is_disabled ? 'title="' . esc_attr__('Required: Puva Toolkit Plugin!', 'puva') . '"' : '';

            echo '<a class="' . esc_attr($class) . '" href="' . esc_url($href) . '" ' . $tooltip . '>';
            echo esc_html($tab['title']);
            echo '</a>';
        }
        ?>
    </h2>
    <?php
}

/**
 * Redirect to theme dashboard after activation.
 */
function puva_theme_redirect_on_activation() {
    if (is_admin() && isset($_GET['activated']) && !function_exists('puva_function_pcs')) {
        wp_safe_redirect(admin_url('admin.php?page=puva-dashboard'));
        exit;
    }
}
add_action('after_switch_theme', 'puva_theme_redirect_on_activation');