<?php
/**
 * Enqueue scripts and styles.
 */
if ( ! function_exists( 'puva_scripts' ) ) :

	function puva_scripts() {

		global $puva_opt;

		if( isset( $puva_opt['enable_lazyloader'] ) ):
			$is_lazyloader = $puva_opt['enable_lazyloader'];
		else:
			$is_lazyloader = true;
		endif;

		if( isset( $puva_opt['enable_minify_css_js'] ) ):
			$is_minify = $puva_opt['enable_minify_css_js'];
		else:
			$is_minify = true;
		endif;

		wp_enqueue_style( 'puva-style', get_stylesheet_uri() );
		wp_style_add_data( 'puva-style', 'rtl', 'replace' );
		
		wp_enqueue_style( 'bootstrap', 			    PUVA_CSS . '/bootstrap.min.css', null, PUVA_VERSION );
		wp_enqueue_style( 'animate', 			    PUVA_CSS . '/animate.min.css', null, PUVA_VERSION );
		wp_enqueue_style( 'boxicons', 			    PUVA_CSS . '/boxicons.min.css', null, PUVA_VERSION );
		wp_enqueue_style( 'owl-carousel', 		    PUVA_CSS . '/owl.carousel.min.css', null, PUVA_VERSION );
		wp_enqueue_style( 'meanmenu', 			    PUVA_CSS . '/meanmenu.min.css', null, PUVA_VERSION );
		wp_enqueue_style( 'nice-select', 		    PUVA_CSS . '/nice-select.min.css', null, PUVA_VERSION );
		wp_enqueue_style( 'summernote', 			PUVA_CSS . '/summernote.min.css', null, PUVA_VERSION );
		wp_enqueue_style( 'magnific-popup', 	    PUVA_CSS . '/magnific-popup.min.css', null, PUVA_VERSION );
		wp_enqueue_style( 'fancybox', 		        PUVA_CSS . '/fancybox.min.css', null, PUVA_VERSION );
		wp_enqueue_style( 'dropzone', 			    PUVA_CSS . '/dropzone.min.css', null, PUVA_VERSION );

		// WooCommerce CSS
		if ( class_exists( 'WooCommerce' ) ):
			if( $is_minify == true ):
				wp_enqueue_style( 'puva-woocommerce', get_template_directory_uri() . '/assets/css/woocommerce.min.css');
			else :
				wp_enqueue_style( 'puva-woocommerce', get_template_directory_uri() . '/assets/css/woocommerce.css');
			endif;
		endif;

		wp_enqueue_style( 'puva-preloader', 	    PUVA_CSS . '/preloader.css', null, PUVA_VERSION );

		if( $is_minify == true ):
			wp_enqueue_style( 'puva-main-style', 	    PUVA_CSS . '/style.min.css', null, PUVA_VERSION );
			wp_enqueue_style( 'puva-responsive', 	    PUVA_CSS . '/responsive.min.css', null, PUVA_VERSION );
		else :
			wp_enqueue_style( 'puva-main-style', 	    PUVA_CSS . '/style.css', null, PUVA_VERSION );
			wp_enqueue_style( 'puva-responsive', 	    PUVA_CSS . '/responsive.css', null, PUVA_VERSION );
		endif;

		// RTL CSS
		if( puva_rtl() == true ) :
			wp_enqueue_style( 'puva-rtl', get_template_directory_uri() . '/style-rtl.css' );
		endif;

		/**
         * Enqueueing JavaScript Files
        */
		wp_enqueue_script( 'popper', 				PUVA_JS . '/popper.min.js', array('jquery'), PUVA_VERSION );
		wp_enqueue_script( 'bootstrap', 			PUVA_JS . '/bootstrap.min.js', array('jquery'), PUVA_VERSION );
		wp_enqueue_script( 'owl-carousel', 			PUVA_JS . '/owl.carousel.min.js', array('jquery'), PUVA_VERSION );
		wp_enqueue_script( 'nice-select', 	        PUVA_JS . '/nice-select.min.js', array('jquery'), PUVA_VERSION );
		wp_enqueue_script( 'meanmenu', 		        PUVA_JS . '/meanmenu.min.js', array('jquery'), PUVA_VERSION );
		wp_enqueue_script( 'fancybox', 				PUVA_JS . '/fancybox.min.js', array('jquery'), PUVA_VERSION );
		wp_enqueue_script( 'magnific-popup',        PUVA_JS . '/magnific-popup.min.js', array('jquery'), PUVA_VERSION );
		wp_enqueue_script( 'dropzone', 		        PUVA_JS . '/dropzone.min.js', array('jquery'), PUVA_VERSION );
        wp_enqueue_script( 'summernote', 			PUVA_JS . '/summernote.min.js', array('jquery'), PUVA_VERSION );
        wp_enqueue_script( 'wow', 		            PUVA_JS . '/wow.min.js', array('jquery'), PUVA_VERSION );

		// Smartify JS 
		if( $is_lazyloader == true ):
			wp_enqueue_script( 'jquery-smartify', get_template_directory_uri() . '/assets/js/jquery.smartify.js', array ( 'jquery' ), true);
			wp_enqueue_script( 'puva-smartify', get_template_directory_uri() . '/assets/js/smartify.js', array ( 'jquery' ), true);
		endif;

		if( $is_minify == true ):
			wp_enqueue_script( 'puva-main', 			PUVA_JS . '/main.min.js', array('jquery'), PUVA_VERSION );
		else :
			wp_enqueue_script( 'puva-main', 			PUVA_JS . '/main.js', array('jquery'), PUVA_VERSION );
		endif;

		
		if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
			wp_enqueue_script( 'comment-reply' );
		}
	}
	
endif;
add_action( 'wp_enqueue_scripts', 'puva_scripts' );
