<?php
/**
 * The template for displaying product content within loops
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/content-product.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce/Templates
 * @version 9.4.0
 */

defined( 'ABSPATH' ) || exit;

global $product;
global $puva_opt;

// Ensure visibility.
if ( empty( $product ) || ! $product->is_visible() ) {
	return;
} ?>
<div class="col-lg-4 col-sm-6 col-md-6">
    <div class="single-products-box">
        <div class="products-image">
            <a href="<?php the_permalink(); ?>" class="d-block">
                <?php the_post_thumbnail( 'puva_product_thumb_670x800' ); ?>
            </a>
        </div>

        <div class="products-content">
            <h3><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
            <div class="price">
                <span class="new-price"><?php woocommerce_template_loop_price(); ?></span>
            </div>
            <?php woocommerce_template_loop_add_to_cart(); ?>
        </div>

        <?php woocommerce_show_product_loop_sale_flash(); ?>
    </div>
</div>

