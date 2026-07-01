<?php
/**
 * Functions which enhance the theme by hooking into WordPress
 * @package Puva
 */

/**
 * Filter the categories archive widget to add a span around post count
 */
if ( ! function_exists( 'puva_cat_count_span' ) ) {
	function puva_cat_count_span( $links ) {
		$links = str_replace( '</a> (', '</a><span class="post-count">(', $links );
		$links = str_replace( ')', ')</span>', $links );
		return $links;
	}
}
add_filter( 'wp_list_categories', 'puva_cat_count_span' );

/**
 * Filter the archives widget to add a span around post count
 */
if ( ! function_exists( 'puva_archive_count_span' ) ) {
	function puva_archive_count_span( $links ) {
		$links = str_replace( '</a>&nbsp;(', '</a><span class="post-count">(', $links );
		$links = str_replace( ')', ')</span>', $links );
		return $links;
	}
}
add_filter( 'get_archives_link', 'puva_archive_count_span' );

/**
 * Excerpt more text
 */
if ( ! function_exists( 'puva_excerpt_more' ) ) :
	function puva_excerpt_more( $more ) {
		return ' ';
	}
endif;
add_filter('excerpt_more', 'puva_excerpt_more');

/**
 * Remove pages from search result
*/
if ( ! function_exists( 'puva_remove_pages_from_search' ) ) :
	function puva_remove_pages_from_search() {
		global $puva_opt;
		global $wp_post_types;

		if( isset( $puva_opt['puva_search_page'] ) ) {
			if( $puva_opt['puva_search_page'] != true ) {
				$wp_post_types['page']->exclude_from_search = true;
				if ( post_type_exists( 'service' ) ) {
					$wp_post_types['service']->exclude_from_search = true;
				}
			} else {
				$wp_post_types['page']->exclude_from_search = false;
			}
		} else {
			$wp_post_types['page']->exclude_from_search = false;
			if ( post_type_exists( 'service' ) ) {
				$wp_post_types['service']->exclude_from_search = true;
			}
		}
	}
endif;
add_action('init', 'puva_remove_pages_from_search');

/**
 * Menu Registration
*/
if ( ! function_exists( 'puva_register_primary_menus' ) ) :
	function puva_register_primary_menus(){
		register_nav_menus(
			array(
				'primary' 		=> esc_html__('Primary Menu', 'puva'),
				'top-header' 	=> esc_html__('Top Header Menu', 'puva'),
				'helpful-link' 	=> esc_html__( 'Helpful Link', 'puva' ),
				'footer-menu' 	=> esc_html__( 'Footer Menu', 'puva' ),
			)
		);
	}
endif;
add_action('init', 'puva_register_primary_menus');

// Remove auto p from Contact Form 7 shortcode output
if ( ! function_exists( 'puva_remove_wpcf7_extra_p' ) ) {
	function puva_remove_wpcf7_extra_p() {
		return false;
	}
}
add_filter('wpcf7_autop_or_not', 'puva_remove_wpcf7_extra_p');