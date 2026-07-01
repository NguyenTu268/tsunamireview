<?php global $puva_opt;
/**
 * The template for displaying all pages
 */

get_header();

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

$tag    = !empty($puva_opt['page_title_tag']) ? $puva_opt['page_title_tag'] : 'h2';
?>
	<?php if( $hide_banner == false ) { ?><!-- Start Page Title Area -->
		<div class="page-title-area">
            <div class="container">
                <div class="page-title-content">
                    <div class="row align-items-center">
                        <div class="col-lg-9 col-md-8">
							<<?php echo esc_attr( $tag ); ?>><?php the_title(); ?></<?php echo esc_attr( $tag ); ?>>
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
	<?php } ?><!-- End Page Title Area -->

	<?php if( !puva_is_elementor()): ?><div class="page-main-content"><?php endif; ?>
		<div class="page-area <?php echo esc_attr( $page_spac ); ?>">
			<?php if( !puva_is_elementor()): ?><div class="container"><?php endif; ?>
				<?php while ( have_posts() ) : the_post(); ?>
					<?php $thecontent = get_the_content(); // If no content ?>
					<?php if(empty( $thecontent )) { ?> <div class="puva-single-blank-page"></div><?php } ?>
					<?php get_template_part( 'template-parts/content', 'page' ); ?>
					<?php if ( comments_open() || get_comments_number() ) : comments_template(); endif; // If comments are open or we have at least one comment, load up the comment template. ?>
				<?php endwhile; // End of the loop. ?>
		<?php if( !puva_is_elementor()): ?></div><?php endif; ?>
		</div>
	<?php if( !puva_is_elementor()): ?></div><?php endif; ?>

<?php get_footer();