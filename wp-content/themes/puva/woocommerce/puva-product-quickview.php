<?php
$args = array(
    'post_type'           => 'product',
    'post_status'         => 'publish',
    'posts_per_page'      => '-1',
);
// Hide hidden items
$args['meta_query'][] = WC()->query->visibility_meta_query();

$products = new WP_Query( $args );

if ( $products->have_posts() ) :
    while ( $products->have_posts() ) :
        $products->the_post(); ?>
        <div class="modal productsQuickView fade" id="productsQuickView<?php echo esc_attr(get_the_ID());?>" tabindex="-1" role="dialog" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered" role="document">
                <div class="modal-content">
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                    <div class="row">
                        <div class="col-lg-6">
                            <div class="products-image">
                            <?php the_post_thumbnail( 'full' ); ?>
                            </div>
                        </div>

                        <div class="col-lg-6">
                            <div class="products-content">
                                <h3><?php the_title(); ?></h3>
                                <?php woocommerce_template_loop_price(); ?>
                                <?php woocommerce_template_loop_rating(); ?>
                                <?php woocommerce_template_single_excerpt(); ?>

                                <?php  woocommerce_template_single_add_to_cart(); ?>

                                <div class="product-meta">
                                    <?php woocommerce_template_single_meta(); ?>
                                </div>
                                <a href="<?php the_permalink(); ?>" class="view-full-info"><?php esc_html_e( 'or View Full Info', 'puva' ); ?></a>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <?php
    endwhile; 
endif;
wp_reset_query();