<?php global $puva_opt;
/**
 * @package Puva
*/

if( isset( $puva_opt['header_contact_text'] ) ):
    $header_btn		         = $puva_opt['enable_header_btn'];
    $enable_header_contact	 = $puva_opt['enable_header_contact'];
    $header_btn_text	     = $puva_opt['header_btn_text'];

    $btn_link_type 	         = $puva_opt['btn_link_type'];

    if( $btn_link_type == 'link_to_page') {
        // Page link
        $btn_link 		= get_page_link( $puva_opt['btn_page_link'] );
    } else {
        $btn_link	    = $puva_opt['btn_ex_link'];
    }
else:
    $header_btn		        = false;
    $enable_header_contact  = false;
    $header_btn_text	    = '';
    $btn_link		        = '';
endif;

if( function_exists('acf_add_options_page') ) {
	$hide_banner  = get_field( 'enable_page_banner' );
} else {
	$hide_banner  = false;
}

if ( isset( $puva_opt['blog_title'] ) ) {
    $hide_blog_banner      = $puva_opt['hide_blog_banner'];
} else {
    $hide_blog_banner      = false;
}

$search_placeholder 	= !empty($puva_opt['search_placeholder_text']) ? $puva_opt['search_placeholder_text'] : '';
$btn_icon 				= !empty($puva_opt['btn_icon']) ? $puva_opt['btn_icon'] : '';
$header_button 			= !empty($puva_opt['header_button']) ? $puva_opt['header_button'] : '';
$link_type 				= !empty($puva_opt['link_type']) ? $puva_opt['link_type'] : '';
$link_to_page 			= !empty($puva_opt['link_to_page']) ? $puva_opt['link_to_page'] : '';
$ex_link 				= !empty($puva_opt['header_button_link']) ? $puva_opt['header_button_link'] : '';

// Button link
if( $link_type == '1' ):
    $button_link = get_page_link( $link_to_page );
elseif( $link_type == '2' ):
    $button_link = $ex_link;
else :
    $button_link = '#'; 
endif;

// WP admin bar
$hide_wp_nav = 'hide-wp-nav';

if ( !is_404() ) : ?>
    <div class="navbar-area product-review-navbar wrap3 <?php if ( is_user_logged_in() ) { echo esc_attr( $hide_wp_nav ); } ?>">
        <div class="puva-responsive-nav">
            <div class="container">
                <div class="puva-responsive-menu">
                    <div class="logo">
                        <a href="<?php echo esc_url( home_url( '/' ) ); ?>">
                            <?php mobile_logo(); ?>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="puva-nav">
            <div class="container-fluid">
                <nav class="navbar navbar-expand-md navbar-light">
                    <a class="navbar-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
                        <?php main_logo(); ?>
                    </a>

                    <div class="collapse navbar-collapse mean-menu">

                        <?php $primary_nav_arg = [
                                'menu'            => 'primary',
                                'theme_location'  => 'primary',
                                'container'       => null,
                                'menu_class'      => 'navbar-nav',
                                'depth'           => 3,
                                'walker'          => new Puva_Bootstrap_Navwalker(),
                                'fallback_cb'     => 'Puva_Bootstrap_Navwalker::fallback',
                            ];
                    
                            if ( has_nav_menu('primary') ) :
                                wp_nav_menu( $primary_nav_arg );
                            endif; 
                        ?>

                        <div class="others-option d-flex align-items-center">
                            <div class="option-item">
                                <div class="search-box">
                                    <i class='bx bx-search'></i>
                                </div>
                            </div>
                            <?php if( isset( $puva_opt['enable_submit_review'] ) && $puva_opt['enable_submit_review'] == true  ) : ?>
                                <?php if( $header_button != '' ): ?>
                                    <div class="option-item">
                                        <a href="<?php echo esc_url( $button_link ); ?>" class="default-btn"><i class="<?php echo esc_attr( $btn_icon ); ?>"></i> <?php echo esc_html( $header_button ); ?></a>
                                    </div>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </nav>
            </div>
        </div>

        <div class="others-option-for-responsive">
            <div class="container">
                <div class="dot-menu">
                    <div class="inner">
                        <div class="circle circle-one"></div>
                        <div class="circle circle-two"></div>
                        <div class="circle circle-three"></div>
                    </div>
                </div>
                
                <div class="container">
                    <div class="option-inner">
                        <div class="others-option">
                                
                            <?php if( isset( $puva_opt['enable_search'] ) && $puva_opt['enable_search'] == true  ) : ?>
                                <div class="option-item">
                                    <form class="navbar-search-box" method="get" action="<?php echo site_url( '/' ); ?>">
                                        <label><i class="bx bx-search-alt"></i></label>
                                        <input type="text"  value="" name="s" class="input-search" placeholder="<?php echo esc_attr( $search_placeholder ); ?>">
                                    </form>
                                </div>
                            <?php endif; ?>
                            
                            <?php if( isset( $puva_opt['enable_submit_review'] ) && $puva_opt['enable_submit_review'] == true  ) : ?>
                                <?php if( $header_button != '' ): ?>
                                    <div class="option-item">
                                        <a href="<?php echo esc_url( $button_link ); ?>" class="default-btn"><i class="<?php echo esc_attr( $btn_icon ); ?>"></i> <?php echo esc_html( $header_button ); ?></a>
                                    </div>
                                <?php endif; ?>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>
    <!-- End Navbar Area -->

<?php endif; ?>