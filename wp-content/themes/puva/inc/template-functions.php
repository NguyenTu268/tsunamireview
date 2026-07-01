<?php
/**
 * Functions which enhance the theme by hooking into WordPress
 *
 * @package Puva
 */

/**
 * Adds custom classes to the array of body classes.
 *
 * @param array $classes Classes for the body element.
 * @return array
 */

function puva_body_classes( $classes ) {
	// Adds a class of hfeed to non-singular pages.

	global $puva_opt;

	$enable_product_meta     = !empty( $puva_opt['enable_product_meta'] ) ? $puva_opt['enable_product_meta'] : '';
	$enable_product_review   = !empty( $puva_opt['enable_product_review'] ) ? $puva_opt['enable_product_review'] : '';

	if ( ! is_singular() ) {
		$classes[] = 'hfeed';
	}

	// Adds a class of no-sidebar when there is no sidebar present.
	if ( ! is_active_sidebar( 'article-sidebar' ) ) {
		$classes[] = 'no-sidebar';
	}

	if( $enable_product_meta == '1' ){ }else{
		$classes[] = 'hide-shop-meta';
	}
	if( $enable_product_review == '1' ){ }else{
		$classes[] = 'hide-shop-review';
	}

	if( function_exists('acf_add_options_page') ) {
		$choose_body_color		= get_field( 'choose_body_color' );
		if( is_home() ) {
			$post_page_id   = get_option( 'page_for_posts' );
			$choose_body_color   = get_field( 'choose_body_color' , $post_page_id );
		}
	} else {
		$choose_body_color		= '';
	}

	if( $choose_body_color == 'san_fonts' ){
		$classes[] = 'home-with-public-sans-fonts';
	}elseif( $choose_body_color == 'san_fonts_nc' ){
		$classes[] = 'home-with-public-sans-fonts bg-transparent';
	}

	return $classes;
}
add_filter( 'body_class', 'puva_body_classes' );

/**
 * Add a pingback url auto-discovery header for single posts, pages, or attachments.
 */
function puva_pingback_header() {
	if ( is_singular() && pings_open() ) {
		printf( '<link rel="pingback" href="%s">', esc_url( get_bloginfo( 'pingback_url' ) ) );
	}
}
add_action( 'wp_head', 'puva_pingback_header' );

 /*
 * Pagination
 */
if ( ! function_exists( 'puva_pagination' ) ) :
    function puva_pagination() {
        ?>
        <div class="pagination-area">
			<nav aria-label="navigation">
			<?php echo paginate_links( array(
				'format' => '?paged=%#%',
				'prev_text' => '<i class="bx bx-chevrons-left"></i>',
				'next_text' => '<i class="bx bx-chevrons-right"></i>',
				)
			) ?>
			</nav>
		</div>
        <?php
    }
endif;

/**
 * If page edited by elementor
 */
if ( ! function_exists( 'puva_is_elementor' ) ) :
	function puva_is_elementor(){
		if ( function_exists( 'elementor_fail_php_version' ) ):
			global $post;
			return \Elementor\Plugin::$instance->db->is_built_with_elementor($post->ID);
		endif;
	}
endif;

/**
  * Puva Preloader
*/
if ( ! function_exists( 'puva_preloader' ) ) :
	function puva_preloader() { 
		global $puva_opt;

		if( isset( $puva_opt['enable_preloader'] ) ) :
			$is_preloader = $puva_opt['enable_preloader'];
		else:
			$is_preloader = true;
		endif;
		
        $preloader_style  = !empty($puva_opt['preloader_style']) ? $puva_opt['preloader_style'] : 'circle-spin';

        if( $is_preloader == true ) : 
            if ( defined( 'ELEMENTOR_VERSION' ) ) :
                if (\Elementor\Plugin::$instance->preview->is_preview_mode()) :
                    echo '';
                else:
                    if ( $preloader_style == 'text' ) :
                        if (!empty( $puva_opt['loading_text'] ) ) : ?>
                            <div class="loader-wrapper">
								<p class="text-center"> <?php echo esc_html( $puva_opt['loading_text'] ) ?> </p>
                            </div>
                        <?php endif;
                    elseif( $preloader_style == 'circle-spin' ) : ?>
						<div class="loader-wrapper">
							<div class="loader"></div>
							<div class="loader-section section-left"></div>
							<div class="loader-section section-right"></div>
						</div>
                    <?php else: ?>
                        <div class="loader-wrapper preloader-img">
						</div>
                    <?php endif;
                endif;
            else:
                if ( $preloader_style == 'text' ) :
                    if (!empty( $puva_opt['loading_text'] ) ) : ?>
                        <div class="loader-wrapper">
                            <p class="text-center"> <?php echo esc_html( $puva_opt['loading_text'] ) ?> </p>
                        </div>
                    <?php endif;
                elseif( $preloader_style == 'circle-spin' ) :
                    ?>
                    <div class="loader-wrapper">
						<div class="loader"></div>
						<div class="loader-section section-left"></div>
						<div class="loader-section section-right"></div>
					</div>
				<?php else : ?>
					<div class="loader-wrapper preloader-img">
                    </div>
                    <?php 
                endif;
            endif;
        endif;
	}
endif;

/**
 * Puva Main Logo
*/
if ( ! function_exists( 'main_logo' ) ) :
	function main_logo(){
		global $puva_opt;
		// puva Logo
		if ( isset( $puva_opt['main_logo']['url'] ) && $puva_opt['main_logo']['url'] !='' ) :
			$main_logo = $puva_opt['main_logo']['url'];
		else :
			$main_logo = 'null';
		endif;
		?>
			<?php if ( $main_logo != 'null' ) : ?>
				<img src="<?php echo esc_url( $main_logo ); ?>" alt="<?php bloginfo( 'name' ); ?>"><?php
			else : ?>
				<h1 class="optional-title"><?php bloginfo( 'name' ); ?></h1> <?php  
			endif; ?>
		<?php
	}
endif;

/**
 * Puva Main Logo White
*/
if ( ! function_exists( 'main_white_logo' ) ) :
	function main_white_logo(){
		global $puva_opt;
		// puva Logo
		if ( isset( $puva_opt['main_white_logo']['url'] ) && $puva_opt['main_white_logo']['url'] !='' ) :
			$main_white_logo = $puva_opt['main_white_logo']['url'];
		else :
			$main_white_logo = 'null';
		endif;
		?>
			<?php if ( $main_white_logo != 'null' ) : ?>
				<img src="<?php echo esc_url( $main_white_logo ); ?>" alt="<?php bloginfo( 'name' ); ?>"><?php
			else : ?>
				<h1 class="optional-title2"><?php bloginfo( 'name' ); ?></h1> <?php  
			endif; ?>
		<?php
	}
endif;

/**
 * Puva Footer Logo
 */
if ( ! function_exists( 'footer_logo' ) ) :
	function footer_logo(){
		global $puva_opt;
		// puva Logo
		if ( isset( $puva_opt['footer_logo']['url']) && $puva_opt['footer_logo']['url'] !='' ) :
			$puva_logo = $puva_opt['footer_logo']['url'];
		else :
			$puva_logo = 'null';
		endif;
		?>
			<?php if ( $puva_logo != 'null' ) : ?>
				<img src="<?php echo esc_url( $puva_logo ); ?>" alt="<?php bloginfo( 'name' ); ?>"><?php
			else : ?>
				<h1 class="main-title"><?php bloginfo( 'name' ); ?></h1> <?php  
			endif; ?>
		<?php
	}
endif;

/**
 * Puva Mobile Logo
*/
if ( ! function_exists( 'mobile_logo' ) ) :
	function mobile_logo(){
		global $puva_opt;
		// Puva Logo
		if ( isset( $puva_opt['mobile_logo']['url']) && $puva_opt['mobile_logo']['url'] !='' ) :
			$puva_logo = $puva_opt['mobile_logo']['url'];
		else :
			$puva_logo = 'null';
		endif;
		?>
			<?php if ( $puva_logo != 'null' ) : ?>
				<img src="<?php echo esc_url($puva_logo); ?>" alt="<?php bloginfo( 'name' ); ?>"><?php
			else : ?>
				<h1 class="main-title"><?php bloginfo( 'name' ); ?></h1> <?php  
			endif; ?>
		<?php
	}
endif;


/**
 * 
 * puva Modal
 * 
*/
if ( ! function_exists( 'puva_modal' ) ) {
	function puva_modal() { 
		global $puva_opt;

		// Modal Data
		if ( isset( $puva_opt['modal_contact'] ) ) :
			$enable_burger_menu		= $puva_opt['enable_burger_menu'];
			$modal_gallery          = $puva_opt['modal_gallery'];
			$modal_contact          = $puva_opt['modal_contact'];
			$modal_contact_link     = $puva_opt['modal_contact_link'];
			$modal_or               = $puva_opt['modal_or'];
			$modal_email            = $puva_opt['modal_email'];
			$modal_email_link       = $puva_opt['modal_email_link'];
			$social_link            = $puva_opt['social_link'];
			$follow_text            = $puva_opt['follow_text'];
		else:
			$enable_burger_menu		= false;
			$social_link            = false;
			$modal_gallery 	        = '';
			$modal_contact 	        = '';
			$modal_contact_link 	= '';
			$modal_or 		        = '';
			$modal_email 		    = '';
			$modal_email_link 		= '';
			$follow_text 		    = '';
		endif;

		// WP admin bar
		$hide_wp_nav = 'hide-wp-nav';
		?>
		<?php if ( $enable_burger_menu == true ) : ?>
			<div class="sidebarModal modal right fade <?php if ( is_user_logged_in() ) { echo esc_attr( $hide_wp_nav ); } ?>" id="sidebarModal" tabindex="-1" role="dialog">
				<div class="modal-dialog" role="document">
					<div class="modal-content">
						<button type="button" class="close" data-dismiss="modal"><i class='bx bx-x'></i></button>

						<div class="modal-body">
							<div class="logo">
								<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="d-inline-block">
									<?php main_logo() ?>
								</a>
							</div>

							<div class="instagram-list">
								<div class="row">
									<?php $modal_gallerys = explode(",", $modal_gallery); 

									if( $modal_gallerys[0] !='') { ?>
										<?php foreach( $modal_gallerys as $image ) { ?>
											<div class="col-lg-4 col-md-4 col-sm-4 col-6">
												<div class="box">
													<img src="<?php $imag_var = wp_get_attachment_image_src($image, 'full'); echo esc_url($imag_var[0]); ?>" alt="<?php esc_attr_e( 'Gallery Images', 'puva' ); ?>">
												</div>
											</div>
										<?php } ?>
									<?php } ?>

								</div>
							</div>
							
							<div class="sidebar-contact-info">
								<h2>
									<a href="<?php echo esc_url( $modal_contact_link ); ?>"><?php echo esc_html( $modal_contact ); ?></a>
									<span><?php echo esc_html( $modal_or ); ?></span>
									<a href="<?php echo esc_url( $modal_email_link ); ?>"><?php echo esc_html( $modal_email ); ?></a>
								</h2>
							</div>

							<?php if ( $social_link == true ) : ?>
								<ul class="social-list">
									<li><span><?php echo esc_html( $follow_text ); ?></span></li>
									<?php puva_social_link(); ?>
								</ul>
							<?php endif; ?>
						</div>
					</div>
				</div>
			</div>
		<?php endif; ?>
		
		<?php
	}
}

// Search Overlay
if ( ! function_exists( 'puva_search' ) ) {
	function puva_search() { 
		global $puva_opt; 
		if( isset( $puva_opt['search_placeholder_text'] ) && $puva_opt['search_placeholder_text'] != '' ) {
			$puva_search_placeholder = $puva_opt['search_placeholder_text'];
		} else {
			$puva_search_placeholder = esc_html__('Search here', 'puva');
		} ?>
		<div class="search-overlay">
			<div class="d-table">
				<div class="d-table-cell">
					<div class="search-overlay-layer"></div>
					<div class="search-overlay-layer"></div>
					<div class="search-overlay-layer"></div>
					
					<div class="search-overlay-close">
						<span class="search-overlay-close-line"></span>
						<span class="search-overlay-close-line"></span>
					</div>

					<div class="search-overlay-form">
						<form role="search" method="get" id="search" action="<?php echo esc_url( home_url( '/' ) ); ?>">
							<input type="text" class="input-search" placeholder="<?php echo esc_attr( $puva_search_placeholder ); ?>" value="<?php echo get_search_query(); ?>" name="s" id="s" required>
							<button type="submit"><i class="bx bx-search-alt"></i></button>
						</form>
					</div>
				</div>
			</div>
		</div>
		<?php
	}
}

/**
 * Puva RTL
*/
if( ! function_exists( 'puva_rtl' ) ):
	function puva_rtl() {
		global $puva_opt;

		if(	isset( $puva_opt['puva_enable_rtl'])  ):
			$puva_rtl_opt = $puva_opt['puva_enable_rtl'];
		else:
			$puva_rtl_opt = 'disable';
		endif;

		if ( isset( $_GET['rtl'] ) ) {
			$puva_rtl_opt = $_GET['rtl'];
		}

		if( $puva_rtl_opt == 'enable' ):
			$puva_rtl = true;
		else:
			$puva_rtl = false;
		endif;
		
		return $puva_rtl;
	}
endif;

/**
 * Puva Allowed HTML
 */
if ( ! function_exists( 'puva_kses_allowed_html' ) ) {
	function puva_kses_allowed_html($tags, $context) {
		$allowed_atts = array(
			'align'      => array(),
			'class'      => array(),
			'type'       => array(),
			'id'         => array(),
			'dir'        => array(),
			'lang'       => array(),
			'style'      => array(),
			'xml:lang'   => array(),
			'src'        => array(),
			'alt'        => array(),
			'href'       => array(),
			'rel'        => array(),
			'rev'        => array(),
			'target'     => array(),
			'novalidate' => array(),
			'value'      => array(),
			'name'       => array(),
			'tabindex'   => array(),
			'action'     => array(),
			'method'     => array(),
			'for'        => array(),
			'width'      => array(),
			'height'     => array(),
			'data'       => array(),
			'title'      => array(),
			'data-plugin-action'	=> array(),
		);
		switch($context) {
		case 'puvaallowedhtml':
			$tags = array(
				'form'    => $allowed_atts,
				'label'   => $allowed_atts,
				'input'   => $allowed_atts,
				'textarea'=> $allowed_atts,
				'iframe'  => $allowed_atts,
				'script'  => $allowed_atts,
				'style'   => $allowed_atts,
				'strong'  => $allowed_atts,
				'small'   => $allowed_atts,
				'table'   => $allowed_atts,
				'span'    => $allowed_atts,
				'abbr'    => $allowed_atts,
				'code'    => $allowed_atts,
				'pre'     => $allowed_atts,
				'div'     => $allowed_atts,
				'img'     => $allowed_atts,
				'h1'      => $allowed_atts,
				'h2'      => $allowed_atts,
				'h3'      => $allowed_atts,
				'h4'      => $allowed_atts,
				'h5'      => $allowed_atts,
				'h6'      => $allowed_atts,
				'ol'      => $allowed_atts,
				'ul'      => $allowed_atts,
				'li'      => $allowed_atts,
				'em'      => $allowed_atts,
				'hr'      => $allowed_atts,
				'br'      => $allowed_atts,
				'tr'      => $allowed_atts,
				'td'      => $allowed_atts,
				'p'       => $allowed_atts,
				'a'       => $allowed_atts,
				'b'       => $allowed_atts,
				'i'       => $allowed_atts,
				'del'     => $allowed_atts,
				'bdi'     => $allowed_atts,
				'button'  => $allowed_atts,
			);
			return $tags;
		default:
			return $tags;
		}
	}
}
add_filter( 'wp_kses_allowed_html', 'puva_kses_allowed_html', 10, 2);