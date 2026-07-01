<?php
/**
 * Single Team
 */
get_header();

    global $puva_opt;

    $hide_team_banner      = $puva_opt['hide_team_banner'];
    $hide_team_breadcrumb  = $puva_opt['hide_team_breadcrumb'];

    if( $hide_team_banner == true ) {
        $page_spac = 'mt-80';
    } else {
        $page_spac = '';
    }

    // ACF Fields
    if ( class_exists( 'ACF') ) {
        $designation    = get_field('team_designation');
        $rating         = get_field('team_rating');
        $contact        = get_field('contact_title');
        $contact_link   = get_field('number_link');
        $contact_number = get_field('contact_number');
        $email_link     = get_field('email_link');
        $email_address  = get_field('email_address');
        $form_shortcode = get_field('contact_form_shortcode');
    }else {
        $designation    = '';
        $rating         = '';
        $contact        = '';
        $contact_link   = '';
        $contact_number = '';
        $email_link     = '';
        $email_address  = '';
        $form_shortcode = '';
    }

    if( isset( $puva_opt['enable_lazyloader'] ) ):
        $is_lazyloader = $puva_opt['enable_lazyloader'];
    else:
        $is_lazyloader = true;
    endif;

    if( $is_lazyloader == true ):
        $lazy_class = 'smartify';
        $lazy_attr = 'sm-';
    else:
        $lazy_class = '';
        $lazy_attr = '';
    endif;

    $tag    = !empty($puva_opt['page_title_tag']) ? $puva_opt['page_title_tag'] : 'h2';

?>
    <!-- Start Page Title Area -->
    <?php if( $hide_team_banner == false ): ?>
        <div class="page-title-area">
            <div class="container">
                <div class="page-title-content">
                    <div class="row align-items-center">
                        <div class="col-lg-9 col-md-8">
                            <<?php echo esc_attr( $tag ); ?>><?php the_title(); ?></<?php echo esc_attr( $tag ); ?>>
                        </div>

                        <div class="col-lg-3 col-md-4">
							<?php if( $hide_team_breadcrumb == false ) : ?>
                                <?php if ( function_exists('yoast_breadcrumb') ) {
										yoast_breadcrumb( '<p class="puva-seo-breadcrumbs" id="breadcrumbs">','</p>' );
									} else { ?>
                                    <ul>
                                        <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'puva' ); ?></a></li>
                                        <li><?php the_title(); ?></li>
                                    </ul>
                                <?php } ?>
							<?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
    <!-- End Page Title Area -->
    <div class="author-area ptb-100">
        <div class="container">
            <div class="row">
                <?php while ( have_posts() ) : the_post(); ?>
                    <div class="col-lg-8 col-md-12">
                        <div class="author-desc">
                            <div class="user-profile">
                                <div class="d-flex align-items-center">
                                    <?php if( has_post_thumbnail() ) { ?>
                                        <img class="<?php echo esc_attr($lazy_class); ?>" <?php echo esc_attr($lazy_attr); ?>src="<?php the_post_thumbnail_url('full') ?>" alt="<?php the_title_attribute(); ?>">
                                    <?php $mleft = ''; ?>
                                    <?php } else {
                                        $mleft = 'm-left-0';
                                    } ?>
                                    <div class="title <?php echo esc_attr( $mleft ); ?>">
                                        <h4><?php the_title(); ?></h4>
                                        <span class="sub-title"><?php echo esc_html( $designation ); ?></span>
                                    </div>
                                </div>
                            </div>
                            <?php the_content(); ?>
                            <ul class="profile-stats">
                                <!-- Loop -->
                                <?php if ( class_exists( 'ACF') ) { while( have_rows('single_profile_info') ): the_row(); ?>
                                    <li><?php echo esc_html( get_sub_field('info_label') ); ?> <span><?php echo esc_html( get_sub_field('info_value') ); ?></span></li>
                                <?php endwhile; } ?>
                                <!-- End Loop -->

                                <?php if( $rating !='' ) { ?>
                                    <li>
                                        <div class="rating">
                                            <?php if( $rating == 1 ){ ?>
                                                <i class='bx bxs-star'></i>
                                                <i class='bx bx-star'></i>
                                                <i class='bx bx-star'></i>
                                                <i class='bx bx-star'></i>
                                                <i class='bx bx-star'></i><?php
                                            } elseif( $rating == 2 ){ ?>
                                                <i class='bx bxs-star'></i>
                                                <i class='bx bxs-star'></i>
                                                <i class='bx bx-star'></i>
                                                <i class='bx bx-star'></i>
                                                <i class='bx bx-star'></i><?php
                                            } elseif( $rating == 3 ){ ?>
                                                <i class='bx bxs-star'></i>
                                                <i class='bx bxs-star'></i>
                                                <i class='bx bxs-star'></i>
                                                <i class='bx bx-star'></i>
                                                <i class='bx bx-star'></i><?php
                                            } elseif( $rating == 4 ){ ?>
                                                <i class='bx bxs-star'></i>
                                                <i class='bx bxs-star'></i>
                                                <i class='bx bxs-star'></i>
                                                <i class='bx bxs-star'></i>
                                                <i class='bx bx-star'></i><?php
                                            } elseif( $rating == 5 ) { ?>
                                                <i class='bx bxs-star'></i>
                                                <i class='bx bxs-star'></i>
                                                <i class='bx bxs-star'></i>
                                                <i class='bx bxs-star'></i>
                                                <i class='bx bxs-star'></i><?php
                                            } ?>
                                        </div>
                                    </li>
                                <?php } ?>

                            </ul>
                        </div>
                    </div>

                    <!-- Sidebar -->
                    <div class="col-lg-4 col-md-12">
                        <div class="user-contact-info">
                            <?php if( !empty( $contact ) ) { ?>
                                <h3><?php echo esc_html( $contact ); ?></h3>
                            <?php } ?>
                            
                            <ul class="user-contact">
                                <?php if( !empty( $contact_number ) ) { ?>
                                    <li><a href="<?php echo esc_url( $contact_link ); ?>"><i class='bx bx-phone-call'></i> <?php echo esc_html( $contact_number ); ?></a></li>
                                <?php } ?>

                                <?php if( !empty( $email_address ) ) { ?>
                                    <li><a href="<?php echo esc_url( $email_link ); ?>"><i class='bx bx-envelope'></i> <?php echo esc_html( $email_address ); ?></a></li>
                                <?php } ?>
                            </ul>
                            <?php if ( class_exists( 'ACF') ) { if( have_rows('choose_social_icons') ) { ?>
                                <ul class="social-profiles">
                                    <?php while( have_rows('choose_social_icons') ): the_row();
                                        $show_social  = get_sub_field( 'show_sidebar' );
                                        if( $show_social == true ) { ?>
                                            <li><a href="<?php echo esc_url( get_sub_field('link') ); ?>" class="facebook" target="_blank"><i class='fa <?php echo esc_attr( get_sub_field('choose_icon') ); ?>'></i> <?php echo esc_html( get_sub_field( 'social_text' )); ?></a></li> <?php
                                        }
                                    endwhile; ?>
                                </ul>
                            <?php } } ?>

                            <!-- Form Shortcode -->
                            <?php echo do_shortcode( $form_shortcode ); ?>

                        </div>
                    </div>
                <?php endwhile; ?>
            </div>
        </div>
    </div>

<?php get_footer();