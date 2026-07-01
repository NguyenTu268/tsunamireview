<?php
/**
 * Puva functions and definitions
 * @package Puva
 */

/**
 * Shorthand contents for theme assets url
 */
define('PUVA_VERSION', time());
define('PUVA_THEME_URI', get_template_directory_uri());
define('PUVA_THEME_DIR', get_template_directory());
define('PUVA_IMG',PUVA_THEME_URI . '/assets/img');
define('PUVA_CSS',PUVA_THEME_URI . '/assets/css');
define('PUVA_JS',PUVA_THEME_URI . '/assets/js');
if( !defined('PUVA_FRAMEWORK_VAR') ) define('PUVA_FRAMEWORK_VAR', 'puva_opt');

/**
 * Sets up theme defaults and registers support for various WordPress features.
*/
if ( ! function_exists( 'puva_setup' ) ) :

	function puva_setup() {

		// Make theme available for translation.
		load_theme_textdomain( 'puva', PUVA_THEME_DIR. '/languages' );

		// Add default posts and comments RSS feed links to head.
		add_theme_support( 'automatic-feed-links' );

		// Let WordPress manage the document title.
		add_theme_support( 'title-tag' );

		// Enable support for Post Thumbnails on posts and pages.
		add_theme_support( 'post-thumbnails' );

		// Puva custom image size
		add_image_size( 'puva_post_thumb_495x278', 495, 278, true );
		add_image_size( 'puva_post_thumb_580x540', 580, 540, true );
		add_image_size( 'puva_post_thumb_810x612', 810, 612, true );
		add_image_size( 'puva_post_thumb_390x288', 390, 288, true );
		add_image_size( 'puva_post_thumb_811x503', 811, 503, true );
		add_image_size( 'puva_post_thumb_500x500', 500, 500, true );
		add_image_size( 'puva_post_thumb_790x700', 790, 700, true );
		add_image_size( 'puva_post_thumb_450x450', 450, 450, true );
		add_image_size( 'puva_post_thumb_715x520', 715, 520, true );
		add_image_size( 'puva_post_thumb_790x790', 790, 790, true );
		add_image_size( 'puva_post_thumb_790x527', 790, 527, true );
		add_image_size( 'puva_post_thumb_812x743', 812, 743, true );
		add_image_size( 'puva_product_thumb_670x800', 670, 800, true );
		add_image_size( 'puva_post_thumb_780x1250', 780, 1250, true );
		add_image_size( 'puva_post_thumb_450x410', 450, 410, true );
		add_image_size( 'puva_post_thumb_550x350', 550, 350, true );
		add_image_size( 'puva_post_thumb_584x584', 584, 584, true );
		add_image_size( 'puva_post_thumb_780x970', 780, 970, true );
		add_image_size( 'puva_post_thumb_650x370', 650, 370, true );
		add_image_size( 'puva_post_thumb_780x1000', 780, 1000, true );
		add_image_size( 'puva_post_thumb_612x612', 612, 612, true );
		add_image_size( 'puva_post_thumb_375x375', 375, 375, true );
		add_image_size( 'puva_post_thumb_848x478', 848, 478, true );
		add_image_size( 'puva_post_thumb_64x64', 64, 64, true );
		add_image_size( 'puva_post_thumb_382x210', 382, 210, true );

		// Switch default core markup for search form, comment form, and comments
		add_theme_support( 'html5', array(
			'search-form',
			'comment-form',
			'comment-list',
			'gallery',
			'caption',
		) );

		// Add theme support for selective refresh for widgets.
		add_theme_support( 'customize-selective-refresh-widgets' );

		remove_theme_support( 'widgets-block-editor' );
	}
endif;
add_action( 'after_setup_theme', 'puva_setup' );

/**
 * Set the content width in pixels, based on the theme's design and stylesheet.
*/
function puva_content_width() {
	// This variable is intended to be overruled from themes.
	$GLOBALS['content_width'] = apply_filters( 'puva_content_width', 640 );
}
add_action( 'after_setup_theme', 'puva_content_width', 0 );

/**
 * Enqueue scripts and styles.
 */
require PUVA_THEME_DIR . '/inc/enqueue.php';

if ( ! function_exists( 'puva_fonts' ) ) {
	function puva_fonts() {
		wp_enqueue_style( 'puva-fonts', "//fonts.googleapis.com/css?family=DM+Sans:ital,wght@0,400;0,500;0,700;1,400;1,500;1,700&display=swap", '', '1.0.0', 'screen' );
	}
}
add_action( 'wp_enqueue_scripts', 'puva_fonts' );

/**
 * Custom template tags for this theme.
 */
require PUVA_THEME_DIR. '/inc/template-tags.php';

/**
 * Functions which enhance the theme by hooking into WordPress.
 */
require PUVA_THEME_DIR. '/inc/template-functions.php';

/**
 * Customizer additions.
 */
require PUVA_THEME_DIR. '/inc/customizer.php';

/**
 * Load Jetpack compatibility file.
 */
if ( defined( 'JETPACK__VERSION' ) ) {
	require PUVA_THEME_DIR. '/inc/jetpack.php';
}

/**
 * Load bootstrap navwalker 
 */
require PUVA_THEME_DIR. '/inc/bootstrap-navwalker.php';

/**
 * Load theme widgets
 */
require PUVA_THEME_DIR. '/inc/widget.php';

/**
 * Custom style
 */
require PUVA_THEME_DIR. '/inc/custom-style.php';

/**
 * Social link
*/
require PUVA_THEME_DIR. '/inc/social-link.php';

/**
 * Theme's filters and actions
*/
require PUVA_THEME_DIR . '/inc/filter_actions.php';

// Load WooCommerce compatibility file.
if ( class_exists( 'WooCommerce' ) ) {
	require get_template_directory() . '/inc/woocommerce.php';
}

// Custom Post Search Result
if ( ! function_exists( 'puva_template_chooser' ) ) {
	function puva_template_chooser($template)   
	{    
	global $wp_query;   
	$post_type = get_query_var('post_type');   
	if( $wp_query->is_search && $post_type == 'layoutpost')   
	{
		if (!empty($post_type)){
			return locate_template('search-layoutpost.php');  //  redirect to search-layoutpost.php
		} else {
			return locate_template('content-none.php'); 
		}
	}  
	return $template;
	}
}
add_filter('template_include', 'puva_template_chooser');


/**
 * Puva Dashboard
*/
require get_parent_theme_file_path( '/inc/theme-dashboard/core.php' );