<?php
/**
 * Single Post Layout
 */
get_header();

    global $puva_opt;

    $hide_pagelayout_banner      = $puva_opt['hide_pagelayout_banner'];
    $hide_pagelayout_breadcrumb  = $puva_opt['hide_pagelayout_breadcrumb'];

    if( $hide_pagelayout_banner == true ) {
        $page_spac = 'mt-80';
    } else {
        $page_spac = '';
    }

    // Blog sidebar
    if( isset( $puva_opt['puva_pagelayout_sidebar'] ) ) {
        if( $puva_opt['puva_pagelayout_sidebar'] == 'puva_without_sidebar_center' ) :
            $puva_sidebar_class = 'col-lg-8 col-md-12 offset-lg-2';
            $puva_con_class = 'container';
        elseif( $puva_opt['puva_pagelayout_sidebar'] == 'puva_without_sidebar' ) :
            $puva_sidebar_class = 'col-lg-12 col-md-12';
            $puva_con_class = 'container';
        elseif( $puva_opt['puva_pagelayout_sidebar'] == 'puva_without_sidebar_full' ) :
            $puva_sidebar_class = 'col-lg-12 col-md-12';
            $puva_con_class = 'container-fluid';
        else:
            if( is_active_sidebar( 'postlayout-sidebar' ) ):
                $puva_sidebar_class = 'col-lg-8 col-md-12';
            else:
                $puva_sidebar_class = 'col-lg-8 col-md-12 offset-lg-2';
            endif;
            $puva_con_class = 'container';
        endif;
        $sidebar_hide = $puva_opt['puva_pagelayout_sidebar'];
    } else {
        if( is_active_sidebar( 'postlayout-sidebar' ) ):
            $puva_sidebar_class = 'col-lg-8 col-md-12';
            $sidebar_hide        = 'puva_with_sidebar';
        else:
            $puva_sidebar_class = 'col-lg-8 col-md-12 offset-lg-2';
            $sidebar_hide        = 'puva_without_sidebar';
        endif;
        $puva_con_class = 'container';
    }

    // Author Info
    if( isset($puva_opt['blog_title']) ) {
        $hide_author_info       = $puva_opt['hide_page_author_info'];
    } else {
        $hide_author_info       = true;
    }

    // ACF field
    $post_layout   = function_exists( 'get_field' ) ? get_field( 'choose_layout_style' ) : '';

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

    <?php if ( $post_layout == 'fullimage' ){ ?>
        <section class="products-review-details-area pb-100">
            <div class="fullwidth-article-image" style="background: url('<?php the_post_thumbnail_url('full'); ?>');">
                <div class="container">
                    <div class="content">
                        <?php
                            $terms = wp_get_post_terms(get_the_ID(), 'page_layout_cat');
                            if ($terms) {?>
                                <a href="<?php echo esc_url(get_term_link( $terms[0]->term_id ), 'puva'); ?>" class="category"><?php echo esc_html($terms[0]->name); ?></a>
                                <?php
                            }
                        ?>
                        <<?php echo esc_attr( $tag ); ?>><?php the_title() ?></<?php echo esc_attr( $tag ); ?>>
                        <ul class="meta">
                            <li>
                                <i class="bx bx-calendar"></i>
                                <?php echo esc_html(get_the_date('M d, Y')) ?>
                            </li>
                            <li>
                                <i class="bx bx-comment"></i> 
                                <?php comments_number(); ?>
                            </li>
                        </ul>
                    </div>

                </div>
            </div>

            <div class="container">
                <div class="row">
                    <?php while ( have_posts() ) : the_post(); 
                        $terms = wp_get_post_terms(get_the_ID(), 'page_layout_cat'); 
                        $tags = wp_get_post_terms(get_the_ID(), 'page_layout_tag');
                    ?>
                        <div class="col-lg-8 col-md-12 offset-lg-2">
                            <div class="blog-details article-details-desc">
                                <div class="blog-details-content puva-article-content">
                                    <?php the_content(); ?>
                                    
                                    <?php wp_link_pages( array(
                                        'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'puva' ),
                                        'after'  => '</div>',
                                    ) );
                                    ?>

                                    <?php if ( $tags ) :  ?>
                                        <div class="post-tag-media">
                                            <ul class="tag">
                                                <li><span><?php echo esc_html_e('Tags:', 'puva') ?></span></li>
                                                <?php //$tags = get_the_tags();
                                                foreach ( $tags as $tag ) {  ?>
                                                        <li><a href="<?php echo esc_url(get_tag_link( $tag->term_id )); ?>">
                                                            <?php echo esc_html( $tag->name ) ?></a>
                                                        </li>
                                                    <?php
                                                } ?>
                                            </ul>
                                        </div>
                                    <?php endif; ?>

                                    
                                    <?php if( $hide_author_info != true ): ?>
                                        <div class="article-author">
                                            <div class="author-profile-header"></div>
                                            <div class="author-profile">
                                                <div class="author-profile-title">
                                                    <?php 
                                                        $user       = get_the_author_meta('ID');
                                                        $user_image = get_avatar_url($user, ['size' => '100']); 
                                                    ?>
                                                
                                                    <img class="<?php echo esc_attr($lazy_class); ?> shadow-sm rounded-circle" <?php echo esc_attr($lazy_attr); ?>src="<?php echo esc_url( $user_image ); ?>" alt="<?php echo esc_attr(get_the_author()); ?>">
                                                
                                                    <div class="author-profile-title-details d-flex justify-content-between">
                                                        <div class="author-profile-details">
                                                            <h4><?php echo esc_html(get_the_author()); ?></h4>
                                                            <span class="d-block"></span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <?php if( get_the_author_meta( 'description' ) != '' ): ?>
                                                    <p><?php echo esc_html(get_the_author_meta( 'description' )); ?></p>
                                                <?php else: ?>
                                                    <p><?php esc_html_e('Twenty years from now you will be more disappointed by the things that you didn’t do than by the ones you did do. Sail away from the safe harbor.', 'puva'); ?></p>
                                                <?php endif ?>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>

                            <?php
                            // If comments are open or we have at least one comment, load up the comment template.
                            if ( comments_open() || get_comments_number() ) :
                                comments_template();
                            endif;
                            ?>

                        </div>
                    <?php endwhile; ?>
                    
                </div>
            </div>

        </section>
    <?php } else { ?>
        <?php if( $hide_pagelayout_banner == false ): ?>
            <div class="page-title-area">
                <div class="container">
                    <div class="page-title-content">
                        <div class="row align-items-center">
                            <div class="col-lg-9 col-md-8">
                                <<?php echo esc_attr( $tag ); ?>><?php the_title(); ?></<?php echo esc_attr( $tag ); ?>>
                            </div>

                            <div class="col-lg-3 col-md-4">
                                <?php if( $hide_pagelayout_breadcrumb == false ) : ?>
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

        <div class="blog-details-area page-layout-details ptb-100">
            <div class="<?php echo esc_attr( $puva_con_class ); ?>">
                <div class="row">
                    <?php while ( have_posts() ) : the_post(); 
                        $terms = wp_get_post_terms(get_the_ID(), 'page_layout_cat'); 
                        $tags = wp_get_post_terms(get_the_ID(), 'page_layout_tag');
                    ?>
                        <div class="<?php echo esc_attr( $puva_sidebar_class ); ?>">
                            <div class="blog-details article-details-desc">
                                <?php if( has_post_thumbnail() ) {
                                    if( $post_layout == 'standard' ) { ?>
                                        <div class="review-thumbnail-box">
                                            <img class="<?php echo esc_attr($lazy_class); ?>" <?php echo esc_attr($lazy_attr); ?>src="<?php the_post_thumbnail_url('full') ?>" alt="<?php the_title_attribute(); ?>">
                                            <div class="content">
                                                <?php if ($terms) { ?>
                                                    <a href="<?php echo esc_url(get_term_link( $terms[0]->term_id ), 'puva'); ?>" class="category"><?php echo esc_html($terms[0]->name); ?></a>
                                                    <?php
                                                } ?>
                                                <h3><?php the_title(); ?></h3>
                                                <ul class="meta">
                                                    <li> <i class="bx bx-group"></i>
                                                        <a href="<?php echo esc_url( get_author_posts_url( get_the_author_meta( 'ID' ), get_the_author_meta( 'user_nicename' ) ) ) ?>">
                                                            <?php the_author() ?>
                                                        </a>
                                                    </li>
                                                    <li>
                                                        <i class="bx bx-calendar"></i>
                                                        <?php echo esc_html(get_the_date('M d, Y')) ?>
                                                    </li>
                                                    <li>
                                                        <i class="bx bx-comment"></i> 
                                                        <?php comments_number(); ?>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div> <?php
                                    } elseif( $post_layout == 'video' ){ ?>
                                        <div class="review-video-box">
                                            <img class="<?php echo esc_attr($lazy_class); ?>" <?php echo esc_attr($lazy_attr); ?>src="<?php the_post_thumbnail_url('full') ?>" alt="<?php the_title_attribute(); ?>">
                                            <?php $video_url   = function_exists( 'get_field' ) ? get_field( 'video_url' ) : '';

                                            if( !empty( $video_url ) ) { ?>
                                                <a href="<?php echo esc_url( $video_url ); ?>" class="video-btn popup-youtube"><i class='bx bx-play'></i></a>
                                            <?php } ?>
                                    
                                        </div> <?php
                                    } elseif ( $post_layout == 'carousel' ) { ?>
                                        <div class="article-image-slides owl-carousel owl-theme">
                                            <?php while( have_rows('images') ): the_row(); ?>
                                                <div class="article-image">
                                                    <img src="<?php echo esc_url( get_sub_field( 'carousel_image' ) ); ?>" alt="<?php the_title_attribute(); ?>">
                                                </div>
                                            <?php endwhile; ?>
                                        </div>
                                    <?php } else { ?>
                                        <div class="article-img">
                                            <img class="<?php echo esc_attr($lazy_class); ?>" <?php echo esc_attr($lazy_attr); ?>src="<?php the_post_thumbnail_url('full') ?>" alt="<?php the_title_attribute(); ?>">
                                        </div> <?php
                                    }
                                } ?>

                                <div class="blog-details-content puva-article-content">
                                    <?php if( $post_layout != 'standard') { ?>
                                        <ul class="entry-meta">
                                            <li> <i class="bx bx-group"></i>
                                                <a href="<?php echo esc_url( get_author_posts_url( get_the_author_meta( 'ID' ), get_the_author_meta( 'user_nicename' ) ) ) ?>">
                                                    <?php the_author() ?>
                                                </a>
                                            </li>
                                            <li>
                                                <i class="bx bx-calendar"></i>
                                                <?php echo esc_html(get_the_date('M d, Y')) ?>
                                            </li>
                                            <li>
                                                <i class="bx bx-comment"></i> 
                                                <?php comments_number(); ?>
                                            </li>
                                        </ul>
                                    <?php } ?>
                                    <?php the_content(); ?>
                                    
                                    <?php wp_link_pages( array(
                                        'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'puva' ),
                                        'after'  => '</div>',
                                    ) );
                                    ?>

                                    <?php if ( $tags ) :  ?>
                                        <div class="post-tag-media">
                                            <ul class="tag">
                                                <li><span><?php echo esc_html_e('Tags:', 'puva') ?></span></li>
                                                <?php //$tags = get_the_tags();
                                                foreach ( $tags as $tag ) {  ?>
                                                        <li><a href="<?php echo esc_url(get_tag_link( $tag->term_id )); ?>">
                                                            <?php echo esc_html( $tag->name ) ?></a>
                                                        </li>
                                                    <?php
                                                } ?>
                                            </ul>
                                        </div>
                                    <?php endif; ?>

                                    <?php if( $hide_author_info != true ): ?>
                                        <div class="article-author">
                                            <div class="author-profile-header"></div>
                                            <div class="author-profile">
                                                <div class="author-profile-title">
                                                    <?php 
                                                        $user       = get_the_author_meta('ID');
                                                        $user_image = get_avatar_url($user, ['size' => '100']); 
                                                    ?>
                                                
                                                    <img class="<?php echo esc_attr($lazy_class); ?> shadow-sm rounded-circle" <?php echo esc_attr($lazy_attr); ?>src="<?php echo esc_url( $user_image ); ?>" alt="<?php echo esc_attr(get_the_author()); ?>">
                                                
                                                    <div class="author-profile-title-details d-flex justify-content-between">
                                                        <div class="author-profile-details">
                                                            <h4><?php echo esc_html(get_the_author()); ?></h4>
                                                            <span class="d-block"></span>
                                                        </div>
                                                    </div>
                                                </div>
                                                <?php if( get_the_author_meta( 'description' ) != '' ): ?>
                                                    <p><?php echo esc_html(get_the_author_meta( 'description' )); ?></p>
                                                <?php else: ?>
                                                    <p><?php esc_html_e('Twenty years from now you will be more disappointed by the things that you didn’t do than by the ones you did do. Sail away from the safe harbor.', 'puva'); ?></p>
                                                <?php endif ?>
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>


                            <?php
                            // If comments are open or we have at least one comment, load up the comment template.
                            if ( comments_open() || get_comments_number() ) :
                                comments_template();
                            endif;
                            ?>

                        </div>
                    <?php endwhile; ?>

                    <!-- Custom Post Sidebar -->
                    <?php if( $sidebar_hide == 'puva_with_sidebar' ): ?>
                        <?php get_sidebar('layoutpost');  ?>
                    <?php endif; ?>
                    
                </div>
            </div>
        </div>

    <?php } ?>

<?php get_footer();