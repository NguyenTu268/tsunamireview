<?php
/**
 * The Template for displaying all single products
 *
 * This template can be overridden by copying it to puva/woocommerce/single-product.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see 	    https://docs.woocommerce.com/document/template-structure/
 * @package 	WooCommerce/Templates
 * @version     1.6.4
 */
global $puva_opt;

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly
}

get_header( 'shop' );

if ( isset( $puva_opt['blog_title'] ) ): 
    $hide_banner        = $puva_opt['enable_shop_pages_banner'];
    $hide_breadcrumb    = $puva_opt['hide_woo_breadcrumb'];
else:
    $hide_banner        = false;
    $hide_breadcrumb    = false;
endif;

if( $hide_banner == false ){
    $page_spac = 'mt-80';
} else {
    $page_spac = '';
}

remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );
?>

<?php if( $hide_banner == false ) { ?>
    <div class="page-title-area">
        <div class="container">
            <div class="page-title-content">
                <div class="row align-items-center">
                    <div class="col-lg-9 col-md-8">
                        <h2><?php the_title(); ?></h2>
                    </div>

                    <div class="col-lg-3 col-md-4">
                        <?php if( $hide_breadcrumb == false ) : ?>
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
<?php } ?>

    <div class="products-area products_details ptb-100 <?php echo esc_attr( $page_spac ); ?>">
        <div class="container">
            <div class="row">                
                <?php if ( is_active_sidebar( 'shop' ) ): ?>
                    <?php if ( isset( $_GET['shop'] ) ): ?>
                        <?php  $puva_shop_cat_sidebar = $_GET['shop']; ?>
                        <?php if ( $puva_shop_cat_sidebar == 'none' ): ?>
                            <div class="col-lg-12 col-md-12">
                        <?php elseif ( $puva_shop_cat_sidebar == 'left' ): ?>
                            <?php do_action( 'woocommerce_sidebar' ); ?>
                            <div class="col-lg-8 col-md-12">
                        <?php elseif ( $puva_shop_cat_sidebar == 'right' ): ?>
                            <div class="col-lg-8 col-md-12">
                        <?php endif; ?>
                    <?php else: ?>
                        <?php if( $puva_opt['product_sidebar'] == 'left-sidebar' ): ?>
                            <?php do_action( 'woocommerce_sidebar' ); ?>
                            <div class="col-lg-8 col-md-12">
                        <?php elseif ( $puva_opt['product_sidebar'] == 'right-sidebar' ): ?>
                            <div class="col-lg-8 col-md-12">
                        <?php else: ?>
                            <div class="col-lg-12 col-md-12">
                        <?php endif; ?>
                    <?php endif; ?>
                <?php else: ?>
                    <div class="col-lg-12 col-md-12">
                <?php endif; ?>

                    <?php
                    /**
                     * woocommerce_before_main_content hook.
                     *
                     * @hooked woocommerce_output_content_wrapper - 10 (outputs opening divs for the content)
                     * @hooked woocommerce_breadcrumb - 20
                     */

                    do_action( 'woocommerce_before_main_content' );
                    

                        while ( have_posts() ) : the_post();

                            wc_get_template_part( 'content', 'single-product' );

                        endwhile;

                        /**
                         * woocommerce_after_main_content hook.
                         *
                         * @hooked woocommerce_output_content_wrapper_end - 10 (outputs closing divs for the content)
                         */
                        do_action( 'woocommerce_after_main_content' );
                    ?>
                </div>
                <?php 
                if ( isset( $_GET['shop'] ) ):
                    if ( $puva_shop_cat_sidebar == 'right' ) :
                        do_action( 'woocommerce_sidebar' );
                    endif; 
                else:
                    if ( $puva_opt['product_sidebar'] == 'right-sidebar' ):
                        do_action( 'woocommerce_sidebar' );
                    endif; 
                endif; 
                ?>
            </div>
        </div>
    </div>
   
    <?php get_footer( 'shop' );
    /* Omit closing PHP tag at the end of PHP files to avoid "headers already sent" issues. */
    ?>
           
