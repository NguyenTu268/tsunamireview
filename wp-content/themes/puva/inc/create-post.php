<?php 

/*
Template Name: Review Submission
*/

/**
 * Add required acf_form_head() function to head of page
 * @uses Advanced Custom Fields Pro
 */


add_action( 'get_header', 'puva_do_acf_form_head', 1 );
function puva_do_acf_form_head() {
	// Bail if not logged in or not able to post
	if ( ! ( is_user_logged_in() || current_user_can('publish_posts') ) ) {
		return;
	}
    if( function_exists('acf_add_options_page') ) {
	    acf_form_head();
    }
}

/**
 * Deregister the admin styles outputted when using acf_form
 */
add_action( 'wp_print_styles', 'puva_deregister_admin_styles', 999 );
function puva_deregister_admin_styles() {
	// Bail if not logged in or not able to post
	if ( ! ( is_user_logged_in() || current_user_can('publish_posts') ) ) {
		return;
	}
	wp_deregister_style( 'wp-admin' );
}

get_header();

global $current_user;

$current_user = wp_get_current_user();
$current_userid = $current_user->ID;
$is_confirmed = get_user_meta($current_user->ID, 'is_activated', true);

/**
 * Page Control
 */
if( function_exists('acf_add_options_page') ) {
	$hide_banner 		= get_field( 'enable_page_banner' );
	$hide_breadcrumb 	= get_field( 'hide_breadcrumb' );
}else {
	$hide_banner 		= false;
	$hide_breadcrumb 	= false;
}
// After Hiding Banner add spacing
if( $hide_banner == true ) {
    $page_spac = 'mt-80';
} else {
    $page_spac = '';
}

// Get Id
if( isset($_GET['postid']) ){
    $post_id = $_GET['postid'];
} else {
    $post_id = '';
}

$submit_post_btn 		= !empty($puva_opt['submit_post_btn']) ? $puva_opt['submit_post_btn'] : 'Submit Post';
$preview_post_btn 		= !empty($puva_opt['preview_post_btn']) ? $puva_opt['preview_post_btn'] : '';
$updated_message_btn    = !empty($puva_opt['updated_message_btn']) ? $puva_opt['updated_message_btn'] : '';

// start Resend button
if( isset($_GET['resendact']) ){
    $resendact = $_GET['resendact'];
} else {
    $resendact = '';
}

// Resend function call
if ( $resendact == 'mail_confirmation') {
    $hidewarning = 'hidewarning';
    resendmail( $current_userid );
} else {
    $hidewarning = '';
}
// End resend button
?>
	<?php if( $hide_banner == false ) { ?><!-- Start Page Title Area -->
		<div class="page-title-area bg-main-color">
            <div class="container">
                <div class="page-title-content">
                    <div class="row align-items-center">
                        <div class="col-lg-9 col-md-8">
                            <h2><?php the_title(); ?></h2>
                        </div>

                        <div class="col-lg-3 col-md-4">
							<?php if( $hide_breadcrumb == false ) : ?>
								<ul>
									<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'puva' ); ?></a></li>
									<li><?php the_title(); ?></li>
								</ul>
							<?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
	<?php } ?><!-- End Page Title Area -->

    <div class="page-main-content review-submit">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="submit-review-form">
                        
                        <?php

                        if( isset($_GET['postid']) ){ ?>
                            <div class="btn-box preview-post">
                                <a href="<?php echo get_the_permalink($post_id)?>" class="default-btn"><?php echo esc_html($preview_post_btn); ?> </a>
                            </div>
                        <?php }

                        // Bail if not logged in or able to post
                        if ( ! ( is_user_logged_in()|| current_user_can('publish_posts') ) ) { ?>
                            <p><?php esc_html_e('You must be a registered author to post.', 'puva'); ?>
                                <a data-toggle="modal" data-target="#loginRegisterModal" href="#" class="default-btn"> <?php esc_html_e('Login', 'puva'); ?></a>
                            </p>
                        <?php
                        } else {

                            if ( !current_user_can('administrator') ) {
                                if( !$is_confirmed ) {
                                    $new_post = array(
                                        'post_id'            => 'new_post', // Create a new post
                                        'new_post'		     => array(
                                            'post_type'	  => 'post',
                                            'post_status' => 'pending'
                                        ),
                                        'post_title'	     => true,
                                        'post_content'	     => true,
                                        // Put your ACF Fields key
                                        'field_groups'       => array('group_54dfc93792c38','group_5f8c1e44a99ae'),
                                        'form'               => true,
                                        'form_attributes'    => array(
                                            'class' => 'new-review-form',
                                            'id'    => 'modalAjaxTrying'
                                        ),
                                        //'uploader'      	    => 'basic',
                                        //'return'              => '%post_url%', // Redirect to new post url
                                        'html_before_fields'    => '',
                                        'html_after_fields'     => '',
                                        //'submit_value'          => $submit_post_btn ,

                                        'html_submit_button'  => '<input type="submit" disabled title="You need to confirm registration" class="acf-button button button-primary button-large btn btn-primary" value="'.$submit_post_btn.'" />',

                                        'html_updated_message'  => '<div class="alert alert-success"><button type="button" class="close" data-dismiss="alert">x</button>'.$updated_message_btn.'</div>',
                                    );
                                } else {
                                    $new_post = array(
                                        'post_id'            => 'new_post', // Create a new post
                                        'new_post'		     => array(
                                            'post_type'	  => 'post',
                                            'post_status' => 'pending'
                                        ),
                                        'post_title'	     => true,
                                        'post_content'	     => true,
                                        // Put your ACF Fields key
                                        'field_groups'       => array('group_54dfc93792c38','group_5f8c1e44a99ae'),
                                        'form'               => true,
                                        'form_attributes'    => array(
                                            'class' => 'new-review-form',
                                            'id'    => 'modalAjaxTrying'
                                        ),
                                        'html_before_fields'    => '',
                                        'html_after_fields'     => '',
    
                                        'html_submit_button'  => '<input type="submit" class="acf-button button button-primary button-large btn btn-primary" value="'.$submit_post_btn.'" />',
    
                                        'html_updated_message'  => '<div class="alert alert-success"><button type="button" class="close" data-dismiss="alert">x</button>'.$updated_message_btn.'</div>',
                                    );
                                }
                            } else {
                                $new_post = array(
                                    'post_id'            => 'new_post', // Create a new post
                                    'new_post'		     => array(
                                        'post_type'	  => 'post',
                                        'post_status' => 'pending'
                                    ),
                                    'post_title'	     => true,
                                    'post_content'	     => true,
                                    // Put your ACF Fields key
                                    'field_groups'       => array('group_54dfc93792c38','group_5f8c1e44a99ae'),
                                    'form'               => true,
                                    'form_attributes'    => array(
                                        'class' => 'new-review-form',
                                        'id'    => 'modalAjaxTrying'
                                    ),
                                    'html_before_fields'    => '',
                                    'html_after_fields'     => '',

                                    'html_submit_button'  => '<input type="submit" class="acf-button button button-primary button-large btn btn-primary" value="'.$submit_post_btn.'" />',

                                    'html_updated_message'  => '<div class="alert alert-success"><button type="button" class="close" data-dismiss="alert">x</button>'.$updated_message_btn.'</div>',
                                );
                            }

                            if( function_exists('acf_add_options_page') ) {
                                acf_form( $new_post );
                            }
                        } ?>
                    </div>

                    <?php if( is_user_logged_in() ) {
                        if ( !current_user_can('administrator') ) {
                            if( !$is_confirmed ) { ?>
                            <div class="alert alert-warning warning-class <?php echo esc_attr( $hidewarning ); ?>">
                            <?php esc_html_e('Please confirm your email, if you not confirmed yet. Please', 'puva'); ?>
                                <a role="button" href="?resendact=mail_confirmation" class="resendbtn"><?php esc_html_e('Resend', 'puva'); ?></a>
                            </div>

                            <?php }
                        }
                    } ?>
                </div>
            </div>
        </div>
    </div>

<?php get_footer();