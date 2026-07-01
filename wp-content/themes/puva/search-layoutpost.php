<?php
/**
 * The template for displaying search results pages
 * @package puva
 */
get_header();

// Blog Sidebar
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
    $sidebar_hide                = $puva_opt['puva_pagelayout_sidebar'];
    $hide_pagelayout_banner      = $puva_opt['hide_pagelayout_banner'];
} else {
    if( is_active_sidebar( 'postlayout-sidebar' ) ):
        $puva_sidebar_class = 'col-lg-8 col-md-12';
        $sidebar_hide        = 'puva_with_sidebar';
    else:
        $puva_sidebar_class = 'col-lg-8 col-md-12 offset-lg-2';
        $sidebar_hide        = 'puva_without_sidebar';
    endif;
    $hide_pagelayout_banner = false;
    $puva_con_class = 'container';
}

// After Hiding Banner add spacing
if( $hide_pagelayout_banner == true ) {
    $page_spac = 'mt-80';
} else {
    $page_spac = '';
} 

$tag    = !empty($puva_opt['page_title_tag']) ? $puva_opt['page_title_tag'] : 'h2';?>

<!-- Start Page Title Area -->
<?php if( $hide_pagelayout_banner == false ) : ?>
    <div class="page-title-area">
        <div class="container">
            <div class="page-title-content">
                <<?php echo esc_attr( $tag ); ?>><?php printf( esc_html__( 'Search Results for: %s', 'puva' ), '<span>' . get_search_query() . '</span>' ); ?></<?php echo esc_attr( $tag ); ?>>
            </div>
        </div>
    </div>
<?php endif; ?>
<!-- End Page Title Area -->

<!-- Start Blog Area -->
<div class="blog-area ptb-100 <?php echo esc_attr( $page_spac ); ?>">
    <div class="<?php echo esc_attr( $puva_con_class ); ?>">
        <div class="row">
            <!-- Start Blog Content -->
            <div class="<?php echo esc_attr( $puva_sidebar_class ); ?>">
                <?php
                if ( have_posts() ) :
                    while ( have_posts() ) : the_post();
                        if(isset($_GET['post_type'])) {
                            $type = $_GET['post_type'];
                            if($type == 'layoutpost') {
                                get_template_part( 'template-parts/content', get_post_format());
                            } else {
                                get_template_part( 'template-parts/content', get_post_format());
                            }
                            
                        } else {
                            get_template_part( 'template-parts/content', get_post_format());
                        }
                    endwhile;

                else :
                    get_template_part( 'template-parts/content', 'none' );
                endif;

                ?>
        
                <!-- Stat Pagination -->
                <?php puva_pagination(); ?>
                <!-- End Pagination -->
            </div>
            <!-- End Blog Content -->
            
            <?php if( $sidebar_hide == 'puva_with_sidebar' ) : ?>
                <?php get_sidebar('layoutpost');  ?>
            <?php endif; ?>
        </div>   
    </div>
</div>
<!-- End Blog Area -->
<?php
get_footer();