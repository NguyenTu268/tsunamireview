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
    $header_contact_text  = $puva_opt['header_contact_text'];
    $header_contact_num   = $puva_opt['header_contact_num'];
	$header_contact_icon  = $puva_opt['header_contact_icon'];
	$header_contact_link  = $puva_opt['header_contact_link'];
else:
    $header_btn		        = false;
    $enable_header_contact  = false;
    $header_btn_text	    = '';
    $btn_link		        = '';

    $header_contact_text  = '';
    $header_contact_num   = '';
    $header_contact_icon  = '';
    $header_contact_link  = '';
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
$header_login 			= !empty($puva_opt['header_login']) ? $puva_opt['header_login'] : '';
$header_user_login 		= !empty($puva_opt['header_user_login']) ? $puva_opt['header_user_login'] : '';

$puva_acc_text 		    = !empty($puva_opt['puva_acc_text']) ? $puva_opt['puva_acc_text'] : '';
$user_pending_article 	= !empty($puva_opt['user_pending_article']) ? $puva_opt['user_pending_article'] : '';
$user_publish_article 	= !empty($puva_opt['user_publish_article']) ? $puva_opt['user_publish_article'] : '';

$pending_link_type      = !empty($puva_opt['pending_link_type']) ? $puva_opt['pending_link_type'] : '';
$pending_link_internal	= !empty($puva_opt['pending_link_internal']) ? $puva_opt['pending_link_internal'] : '';
$pending_ex_link 		= !empty($puva_opt['pending_ex_link']) ? $puva_opt['pending_ex_link'] : '';

$publish_link_type      = !empty($puva_opt['publish_link_type']) ? $puva_opt['publish_link_type'] : '';
$publish_link_internal	= !empty($puva_opt['publish_link_internal']) ? $puva_opt['publish_link_internal'] : '';
$publish_ex_link 		= !empty($puva_opt['publish_ex_link']) ? $puva_opt['publish_ex_link'] : '';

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




<div class="navbar-top-area">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-7 col-md-12">
                <div class="top-logo">
                    <div class="d-flex align-items-center">
                        <a class="logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
                            <?php main_logo(); ?>
                        </a>

                        <?php if( isset( $puva_opt['enable_search'] ) && $puva_opt['enable_search'] == true  ) : ?>
                            <form class="navbar-search-box" method="get" action="<?php echo site_url( '/' ); ?>">
                                <label><i class="bx bx-search-alt"></i></label>
                                <input type="text"  value="" name="s" class="input-search" placeholder="<?php echo esc_attr( $search_placeholder ); ?>">
                            </form>
                        <?php endif; ?>
                    </div>
                </div>
            </div>

            <div class="col-lg-5 col-md-12">
                <div class="top-others-option">
                    <div class="others-option">

                        <?php if( isset( $puva_opt['enable_cart_btn'] ) && $puva_opt['enable_cart_btn'] == true ) {
                        if ( class_exists( 'WooCommerce' ) ) { ?>
                            <div class="option-item">
                                <a class="cart-btn" href="<?php echo esc_url(wc_get_cart_url()) ?>">
                                    <i class='bx bx-shopping-bag'></i>
                                    <?php puva_custom_mini_cart_count(); ?>
                                </a>
                            </div>
                            <?php 
                            }
                        } ?>

                        <?php if( isset( $puva_opt['enable_account'] ) && $puva_opt['enable_account'] == true  ) : ?>
                            <?php if( $header_login != '' || $header_user_login != '' ): ?>
                                <div class="option-item">
                                    <?php if( !is_user_logged_in() ): ?>

                                    <?php else: ?>
                                        <div class="guest-account">
                                            <i class="bx bx-user-circle"></i> 
                                            <a href="<?php echo wp_logout_url( home_url() ); ?>" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                <?php echo esc_html( $puva_acc_text ); ?>
                                                <i class="fa fa-angle-down"></i>
                                            </a>

                                            <div class="dropdown-menu">
                                                <?php if( !empty( $user_pending_article ) ) { ?>
                                                    <?php if( $pending_link_type == 'external_link' ): ?>
                                                        <a href="<?php echo esc_url( $pending_ex_link ); ?>" class="dropdown-item">
                                                            <?php echo esc_html( $user_pending_article ); ?>
                                                        </a>
                                                    <?php elseif( $pending_link_type == 'internal_link' ): ?>
                                                        <a href="<?php echo esc_url( home_url($pending_link_internal) ); ?>" class="dropdown-item">
                                                            <?php echo esc_html( $user_pending_article ); ?>
                                                        </a>
                                                    <?php endif; ?>
                                                <?php } ?>

                                                <?php if( !empty( $user_publish_article ) ) { ?>
                                                    <?php if( $publish_link_type == 'external_link' ): ?>
                                                        <a href="<?php echo esc_url( $publish_ex_link ); ?>" class="dropdown-item">
                                                            <?php echo esc_html( $user_publish_article ); ?>
                                                        </a>
                                                    <?php elseif( $publish_link_type == 'internal_link' ): ?>
                                                        <a href="<?php echo esc_url( home_url($publish_link_internal) ); ?>" class="dropdown-item">
                                                            <?php echo esc_html( $user_publish_article ); ?>
                                                        </a>
                                                    <?php endif; ?>
                                                <?php } ?>

                                                <a href="<?php echo wp_logout_url( home_url() ); ?>" class="dropdown-item">
                                                    <?php echo esc_html( $header_user_login ); ?>
                                                </a>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>
                        <?php endif; ?>

                    
                        <?php if( !is_user_logged_in() ): ?>
                            <?php if( isset( $puva_opt['enable_account'] ) && $puva_opt['enable_account'] == true  ) : ?>
                                <?php if( $header_button != '' ): ?>
                                    <div class="option-item">
                                        <a data-toggle="modal" data-target="#loginRegisterModal" href="#" class="default-btn"><i class="<?php echo esc_attr( $btn_icon ); ?>"></i> <?php echo esc_html( $header_button ); ?></a>
                                    </div>
                                <?php endif; ?>
                            <?php endif; ?>
                        <?php else: ?>
                            <?php if( isset( $puva_opt['enable_submit_review'] ) && $puva_opt['enable_submit_review'] == true  ) : ?>
                                <?php if( $header_button != '' ): ?>
                                    <div class="option-item">
                                        <a href="<?php echo esc_url( $button_link ); ?>" class="default-btn"><i class="<?php echo esc_attr( $btn_icon ); ?>"></i> <?php echo esc_html( $header_button ); ?></a>
                                    </div>
                                <?php endif; ?>
                            <?php endif; ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


    <div class="navbar-area navbar-style-two <?php if ( is_user_logged_in() ) { echo esc_attr( $hide_wp_nav ); } ?>">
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
            <div class="container">
                <nav class="navbar navbar-expand-md navbar-light">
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

                            <?php if( isset( $puva_opt['enable_cart_btn'] ) && $puva_opt['enable_cart_btn'] == true ) {
                            if ( class_exists( 'WooCommerce' ) ) { ?>
                                <div class="option-item">
                                    <a class="cart-btn" href="<?php echo esc_url(wc_get_cart_url()) ?>">
                                        <i class='bx bx-shopping-bag'></i>
                                        <?php puva_custom_mini_cart_count(); ?>
                                    </a>
                                </div>
                                <?php 
                                }
                            } ?>

                            <?php if( isset( $puva_opt['enable_account'] ) && $puva_opt['enable_account'] == true  ) : ?>
                                <?php if( $header_login != '' || $header_user_login != '' ): ?>
                                    <div class="option-item">
                                        <?php if( !is_user_logged_in() ): ?>

                                        <?php else: ?>
                                            <div class="guest-account">
                                                <i class="bx bx-user-circle"></i> 
                                                <a href="<?php echo wp_logout_url( home_url() ); ?>" class="dropdown-toggle" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                    <?php echo esc_html( $puva_acc_text ); ?>
                                                    <i class="fa fa-angle-down"></i>
                                                </a>

                                                <div class="dropdown-menu">
                                                    <?php if( !empty( $user_pending_article ) ) { ?>
                                                        <?php if( $pending_link_type == 'external_link' ): ?>
                                                            <a href="<?php echo esc_url( $pending_ex_link ); ?>" class="dropdown-item">
                                                                <?php echo esc_html( $user_pending_article ); ?>
                                                            </a>
                                                        <?php elseif( $pending_link_type == 'internal_link' ): ?>
                                                            <a href="<?php echo esc_url( home_url($pending_link_internal) ); ?>" class="dropdown-item">
                                                                <?php echo esc_html( $user_pending_article ); ?>
                                                            </a>
                                                        <?php endif; ?>
                                                    <?php } ?>

                                                    <?php if( !empty( $user_publish_article ) ) { ?>
                                                        <?php if( $publish_link_type == 'external_link' ): ?>
                                                            <a href="<?php echo esc_url( $publish_ex_link ); ?>" class="dropdown-item">
                                                                <?php echo esc_html( $user_publish_article ); ?>
                                                            </a>
                                                        <?php elseif( $publish_link_type == 'internal_link' ): ?>
                                                            <a href="<?php echo esc_url( home_url($publish_link_internal) ); ?>" class="dropdown-item">
                                                                <?php echo esc_html( $user_publish_article ); ?>
                                                            </a>
                                                        <?php endif; ?>
                                                    <?php } ?>

                                                    <a href="<?php echo wp_logout_url( home_url() ); ?>" class="dropdown-item">
                                                        <?php echo esc_html( $header_user_login ); ?>
                                                    </a>
                                                </div>
                                            </div>
                                        <?php endif; ?>
                                    </div>
                                <?php endif; ?>
                            <?php endif; ?>

                            
                            <?php if( !is_user_logged_in() ): ?>
                                <?php if( isset( $puva_opt['enable_account'] ) && $puva_opt['enable_account'] == true  ) : ?>
                                    <?php if( $header_button != '' ): ?>
                                        <div class="option-item">
                                            <a data-toggle="modal" data-target="#loginRegisterModal" href="#" class="default-btn"><i class="<?php echo esc_attr( $btn_icon ); ?>"></i> <?php echo esc_html( $header_button ); ?></a>
                                        </div>
                                    <?php endif; ?>
                                <?php endif; ?>
                            <?php else: ?>
                                <?php if( isset( $puva_opt['enable_submit_review'] ) && $puva_opt['enable_submit_review'] == true  ) : ?>
                                    <?php if( $header_button != '' ): ?>
                                        <div class="option-item">
                                            <a href="<?php echo esc_url( $button_link ); ?>" class="default-btn"><i class="<?php echo esc_attr( $btn_icon ); ?>"></i> <?php echo esc_html( $header_button ); ?></a>
                                        </div>
                                    <?php endif; ?>
                                <?php endif; ?>

                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Start Login & Register Modal -->
    <?php
    if( !is_user_logged_in() ):
        $login_title		= !empty($puva_opt['login_title']) ? $puva_opt['login_title'] : '';
        $login_un_place		= !empty($puva_opt['login_un_placeholder']) ? $puva_opt['login_un_placeholder'] : '';
        $login_pw_place		= !empty($puva_opt['login_pw_placeholder']) ? $puva_opt['login_pw_placeholder'] : '';
        $login_btn_title	= !empty($puva_opt['login_btn_title']) ? $puva_opt['login_btn_title'] : '';
        $login_bottom_title	= !empty($puva_opt['login_bottom_title']) ? $puva_opt['login_bottom_title'] : '';
        $login_bottom_link	= !empty($puva_opt['login_bottom_link']) ? $puva_opt['login_bottom_link'] : '';
        $register_title		= !empty($puva_opt['register_title']) ? $puva_opt['register_title'] : '';
        $register_un_place	= !empty($puva_opt['register_un_placeholder']) ? $puva_opt['register_un_placeholder'] : '';
        $register_email_place	= !empty($puva_opt['register_email_placeholder']) ? $puva_opt['register_email_placeholder'] : '';
        $register_pw_place		= !empty($puva_opt['register_pw_placeholder']) ? $puva_opt['register_pw_placeholder'] : '';
        $register_pw2_place		= !empty($puva_opt['register_pw2_place']) ? $puva_opt['register_pw2_place'] : '';
        $register_btn_title		= !empty($puva_opt['register_btn_title']) ? $puva_opt['register_btn_title'] : '';
        $register_bottom_title	= !empty($puva_opt['register_bottom_title']) ? $puva_opt['register_bottom_title'] : '';
        $register_bottom_link	= !empty($puva_opt['register_bottom_link']) ? $puva_opt['register_bottom_link'] : '';
        ?>
        <div class="modal fade loginRegisterModal" id="loginRegisterModal" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close"><i class='bx bx-x'></i></button>

                    <ul class="nav nav-tabs" id="myTab" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active" id="login-tab" data-toggle="tab" href="#login-from" role="tab" aria-controls="login-from" aria-selected="true"><?php echo esc_html( $login_title ); ?></a>
                        </li>

                        <li class="nav-item">
                            <a class="nav-link" id="register-tab" data-toggle="tab" href="#register" role="tab" aria-controls="register" aria-selected="false"><?php echo esc_html( $register_title ); ?></a>
                        </li>
                    </ul>

                    <div class="tab-content" id="myTabContent">
                        <div class="tab-pane fade show active" id="login-from" role="tabpanel">
                            <div class="puva-login">
                                <form id="login" action="login" method="post">
                                    <div class="form-group">
                                        <input id="username" name="username" type="text" placeholder="<?php echo esc_attr( $login_un_place ); ?>" class="form-control" required="required">
                                    </div>

                                    <div class="form-group">
                                        <input id="password" name="password" type="password" placeholder="<?php echo esc_attr( $login_pw_place ); ?>" class="form-control" required="required">
                                    </div>

                                    <?php if( $login_btn_title ): ?>
                                        <button type="submit"><?php echo esc_html( $login_btn_title ); ?></button>
                                    <?php endif; ?>

                                    <div class="status"></div>									
                                    <?php wp_nonce_field( 'ajax-login-nonce', 'security' ); ?>    
                                </form>
                                <span class="dont-account"><?php echo esc_html( $login_bottom_title ); ?> <a  href="#register"><?php echo esc_html( $login_bottom_link ); ?></a></span>
                            </div>
                        </div>

                        <div class="tab-pane fade" id="register" role="tabpanel">
                            <div class="puva-register">
                                <form action="#" method="POST" name="register-form">
                                    <fieldset> 
                                        <div class="form-group">
                                            <input name="new_user_name" id="new_user_name" type="text" placeholder="<?php echo esc_attr( $register_un_place ); ?>" class="form-control" required="required">
                                        </div>

                                        <div class="form-group">
                                            <input name="new_user_email" id="new_user_email" type="email" placeholder="<?php echo esc_attr( $register_email_place ); ?>" class="form-control" required="required">
                                        </div>

                                        <div class="form-group">
                                            <input name="new_user_password" id="new_user_password" type="password" placeholder="<?php echo esc_attr( $register_pw_place ); ?>" class="form-control" required="required">
                                        </div>
                                        
                                        <div class="form-group">
                                            <input name="new_user_password2" id="new_user_password2" type="password" placeholder="<?php echo esc_attr( $register_pw2_place ); ?>" class="form-control" required="required">
                                        </div>

                                        <?php if( $register_btn_title != '' ): ?>
                                            <button id="register-button" type="submit"><?php echo esc_html( $register_btn_title ); ?></button>
                                        <?php endif; ?>
                                    </fieldset> 
                                </form>
                                
                                <p class="register-message alert alert-warning"></p>
                                <span class="already-account"><?php echo esc_html( $register_bottom_title ); ?> <a href="#login-from"><?php echo esc_html( $register_bottom_link ); ?></a></span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Login & Register Modal -->
        <?php
    endif;
    ?>

<?php endif; ?>