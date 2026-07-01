<?php
/**
 * This file represents an example of the code that themes would use to register
 * the required plugins.
 *
 * It is expected that theme authors would copy and paste this code into their
 * functions.php file, and amend to suit.
 *
 * @package    TGM-Plugin-Activation
 * @subpackage Example
 * @version    2.4.1
 * @author     Thomas Griffin
 * @author     Gary Jones
 * @copyright  Copyright (c) 2011, Thomas Griffin
 * @license    //opensource.org/licenses/gpl-2.0.php GPL v2 or later
 * @link       //github.com/thomasgriffin/TGM-Plugin-Activation
 */

require_once get_template_directory() . '/inc/theme-dashboard/tgmpa/class-tgm-plugin-activation.php';

/**
 * Undocumented function
 */
function puva_register_required_plugins() {
	$plugins = array(

		// Puva Toolkit
		array(
			'name'               => esc_html__('Puva Toolkit', 'puva'),
			'slug'               => 'puva-toolkit',
			'source'             => get_template_directory() . '/lib/plugins/puva-toolkit.zip', 
			'required'           => true,
		),

		// Elemantor Page Builder
		array(
			'name'               => esc_html__('Elementor Page Builder', 'puva'),
			'slug'               => 'elementor',
			'required'           => true,
		),

		// Advanced Custom Fields Pro
		array(
			'name'               => esc_html__('Advanced Custom Fields Pro', 'puva'),
			'slug'               => 'advanced-custom-fields-pro',
			'source'             => 'https://themes.envytheme.com/tools/advanced-custom-fields-pro.zip',
			'required'           => true,
		),

		// Puva Plugins
		array(
			'name'      => esc_html__('Advance Custom Field Font Awesome', 'puva'),
			'slug'      => 'advanced-custom-fields-font-awesome',
			'required'  => true,
		),
		array(
			'name'      => esc_html__('Contact Form 7', 'puva'),
			'slug'      => 'contact-form-7',
			'required'  => false,
		),
		array(
			'name'      => esc_html__('Newsletter', 'puva'),
			'slug'      => 'newsletter',
			'required'  => false,
		),
		array(
			'name'      => esc_html__('Custom Post Type Widgets', 'puva'),
			'slug'      => 'custom-post-type-widgets',
			'required'  => false,
		),
		array(
			'name'      => esc_html__('WooCommerce', 'puva'),
			'slug'      => 'woocommerce',
			'required'  => false,
		),
		// Envy Demo Importer
		array(
			'name'       => esc_html__('Envy Demo Importer', 'puva'),
			'slug'       => 'envy-demo-importer',
			'source'     => 'https://themes.envytheme.com/tools/envy-demo-importer.zip',
			'required'   => false,
		),
		array(
			'name'      => esc_html__('Elementor Header & Footer Builder', 'puva'),
			'slug'      => 'header-footer-elementor',
			'required'  => false,
		),
	);

	$config = array(
		'id'           => 'tgmpa',                 // Unique ID for hashing notices for multiple instances of TGMPA.
		'default_path' => '',                      // Default absolute path to bundled plugins.
		'menu'         => 'tgmpa-install-plugins', // Menu slug.
		'parent_slug'  => 'themes.php',            // Parent menu slug.
		'capability'   => 'edit_theme_options',    // Capability needed to view plugin install page, should be a capability associated with the parent menu used.
		'has_notices'  => true,                    // Show admin notices or not.
		'dismissable'  => true,                    // If false, a user cannot dismiss the nag message.
		'dismiss_msg'  => '',                      // If 'dismissable' is false, this message will be output at top of nag.
		'is_automatic' => true,                    // Automatically activate plugins after installation or not.
		'message'      => '',                      // Message to output right before the plugins table.
		
	);

	tgmpa( $plugins, $config );

}
add_action( 'tgmpa_register', 'puva_register_required_plugins' );
