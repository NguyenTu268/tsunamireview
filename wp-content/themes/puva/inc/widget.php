<?php
/**
 * Register Theme Widget
 * @package Puva
 */


// Theme Sidebar
if ( ! function_exists( 'puva_widgets_init' ) ) {
    function puva_widgets_init() {
      register_sidebar( array(
        'name'          => esc_html__( 'Blog Sidebar', 'puva' ),
        'id'            => 'article-sidebar',
        'description'   => esc_html__( 'Add widgets here.', 'puva' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h2 class="widget-title">',
        'after_title'   => '</h2>',
        ) );

        register_sidebar( array(
        'name'          => esc_html__( 'Postlayout Sidebar', 'puva' ),
        'id'            => 'postlayout-sidebar',
        'description'   => esc_html__( 'Add widgets here.', 'puva' ),
        'before_widget' => '<div id="%1$s" class="widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h2 class="widget-title">',
        'after_title'   => '</h2>',
        ) );

        // Shop Sidebar
        if ( class_exists( 'WooCommerce' ) ){
          register_sidebar( array( 
              'name'          => esc_html__( 'Shop Sidebar', 'puva' ),
              'id'            => 'shop',
              'description'   => esc_html__( 'Add widgets here.', 'puva' ),
              'before_widget' => '<div class="widget %2$s">',
              'after_widget'  => '</div>',
              'before_title'  => '<h3>',
              'after_title'   => '</h3>',
          ) );
        }

        // Footer One
        register_sidebar( array( 
            'name'          => esc_html__( 'Footer First', 'puva' ),
            'id'            => 'footer-one',
            'description'   => esc_html__( 'Add widgets here.', 'puva' ),
            'before_widget' => '<div class="single-footer-widget %2$s">',
            'after_widget'  => '</div>',
            'before_title'  => '<h3>',
            'after_title'   => '</h3>',
        ) );
        
        // Footer Two
        register_sidebar( array( 
            'name'          => esc_html__( 'Footer Second', 'puva' ),
            'id'            => 'footer-two',
            'description'   => esc_html__( 'Add widgets here.', 'puva' ),
            'before_widget' => '<div class="single-footer-widget %2$s">',
            'after_widget'  => '</div>',
            'before_title'  => '<h3>',
            'after_title'   => '</h3>',
        ) ); 
    }
}
add_action( 'widgets_init', 'puva_widgets_init' );