<?php
/**
 * The archive file
 * @package puva
 */
get_header();

// Blog Sidebar
if( isset( $puva_opt['puva_blog_sidebar'] ) ) {
    if( $puva_opt['puva_blog_sidebar'] == 'puva_without_sidebar_center' ) :
        $puva_sidebar_class = 'col-lg-8 col-md-12 offset-lg-2';
        $puva_con_class = 'container';
    elseif( $puva_opt['puva_blog_sidebar'] == 'puva_without_sidebar' ) :
        $puva_sidebar_class = 'col-lg-12 col-md-12';
        $puva_con_class = 'container';
    elseif( $puva_opt['puva_blog_sidebar'] == 'puva_without_sidebar_full' ) :
        $puva_sidebar_class = 'col-lg-12 col-md-12';
        $puva_con_class = 'container-fluid';
    else:
        if( is_active_sidebar( 'article-sidebar' ) ):
            $puva_sidebar_class = 'col-lg-8 col-md-12';
            $puva_con_class = 'container';
        else:
            $puva_sidebar_class = 'col-lg-8 col-md-12 offset-lg-2';
            $puva_con_class = 'container';
        endif;
    endif;
    $sidebar_hide = $puva_opt['puva_blog_sidebar'];
} else {
    if( is_active_sidebar( 'article-sidebar' ) ):
        $puva_sidebar_class = 'col-lg-8 col-md-12';
        $sidebar_hide = 'puva_with_sidebar';
    else:
        $puva_sidebar_class = 'col-lg-8 col-md-12 offset-lg-2';
        $sidebar_hide = 'puva_without_sidebar';
    endif;
    $puva_con_class = 'container';
}

// Blog title and breadcrumb
if ( isset( $puva_opt['blog_title'] ) ) {
    $hide_breadcrumb        = $puva_opt['hide_breadcrumb'];
    $hide_blog_banner       = $puva_opt['hide_blog_banner'];
} else {
    $hide_breadcrumb        = false;
    $hide_blog_banner       = false;
}

// After Hiding Banner add spacing
if( $hide_blog_banner == true ) {
    $page_spac = 'mt-80';
} else {
    $page_spac = '';
}
$blog_link    = get_permalink( get_option( 'page_for_posts' ));
$tag    = !empty($puva_opt['page_title_tag']) ? $puva_opt['page_title_tag'] : 'h2';
?>

    <!-- Start Page Title Area -->
    <?php if( $hide_blog_banner == false ) : ?>
        <div class="page-title-area">
            <div class="container">
                <div class="page-title-content">
                    <div class="row align-items-center">
                        <div class="col-lg-6 col-md-6">
                            <?php if ( isset( $puva_opt['blog_title'] ) && $puva_opt['blog_title'] != '' ) { ?>
                                <<?php echo esc_attr( $tag ); ?>><?php echo esc_html( $puva_opt['blog_title'] ); ?></<?php echo esc_attr( $tag ); ?>>
                            <?php } else { ?>
                                <<?php echo esc_attr( $tag ); ?>><?php esc_html_e( 'Blog', 'puva' ); ?></<?php echo esc_attr( $tag ); ?>>
                            <?php } ?>
                        </div>

                        <div class="col-lg-6 col-md-6">
							<?php if( $hide_breadcrumb == false ) : ?>
                                <?php if ( function_exists('yoast_breadcrumb') ) {
										yoast_breadcrumb( '<p class="puva-seo-breadcrumbs" id="breadcrumbs">','</p>' );
									} else { ?>
                                    <ul>
                                        <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'puva' ); ?></a></li>
                                        <?php if ( isset( $puva_opt['blog_title'] ) && $puva_opt['blog_title'] != '' ){ ?>
                                            <li class="active"><?php echo esc_html( $puva_opt['blog_title'] ); ?></li>
                                        <?php } else { ?>
                                            <li class="active"><?php esc_html_e( 'Blog', 'puva' ); ?></li>
                                        <?php } ?>
                                    </ul>
                                <?php } ?>
							<?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>

    <!-- Start Blog Area -->
    <div class="blog-area ptb-100 <?php echo esc_attr( $page_spac ); ?>">

        <div class="<?php echo esc_attr( $puva_con_class ); ?>">

            <div class="row">
                <!-- Start Blog Content -->
                <div class="<?php echo esc_attr( $puva_sidebar_class ); ?>">
                    <div class="row">
                        <?php
                        if ( have_posts() ) :
                            while ( have_posts() ) :
                                the_post();
                                get_template_part( 'template-parts/content', get_post_format());
                            endwhile;
                        else :
                            get_template_part( 'template-parts/content', 'none' );
                        endif;
                        ?>
                     </div>
            
                    <!-- Stat Pagination -->
                    <?php puva_pagination(); ?>
                    <!-- End Pagination -->
                </div>
                <!-- End Blog Content -->
                
                <?php if( $sidebar_hide == 'puva_with_sidebar' ): ?>
                    <?php get_sidebar(); ?>
                <?php endif; ?>
            </div>   
        </div>
    </div>
    <!-- End Blog Area -->
<?php
get_footer();