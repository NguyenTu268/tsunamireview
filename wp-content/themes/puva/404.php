<?php global $puva_opt;
/**
 * The template for displaying 404 pages (not found)
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package puva
*/

get_header();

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

?>
	<section class="error-area ptb-100">
		<div class="container">
			<div class="error-content">
				<?php if ( isset( $puva_opt['img-404']['url'] ) && $puva_opt['img-404']['url'] !='' ) : ?>
					<img class="<?php echo esc_attr($lazy_class); ?>" <?php echo esc_attr($lazy_attr); ?>src="<?php echo esc_url( $puva_opt['img-404']['url'] ); ?> " alt="<?php esc_attr_e( '404 Image', 'puva' ); ?>">
				<?php else: ?>
					<img class="<?php echo esc_attr($lazy_class); ?>" <?php echo esc_attr($lazy_attr); ?>src="<?php echo esc_url(get_template_directory_uri() .'/assets/img/error.png' ); ?>" alt="<?php esc_attr_e( '404 Image', 'puva' ); ?>">
				<?php endif; ?>

				<?php if( isset( $puva_opt['content_not_found'] ) ): ?>
					<h3><?php echo esc_html( $puva_opt['content_not_found'] ); ?></h3>
				<?php else: ?>
					<h3><?php esc_html_e('Oops! Page not found', 'puva'); ?></h3>
				<?php endif; ?>

				<?php if( isset( $puva_opt['long_content_not_found'] ) ): ?>
					<p><?php echo esc_html( $puva_opt['long_content_not_found'] ); ?></p>
				<?php else: ?>
					<p><?php esc_html_e('The page you were looking for could not be found.', 'puva'); ?></p>
				<?php endif; ?>

				<?php if( isset( $puva_opt['button_not_found'] ) ): ?>
					<?php if( $puva_opt['button_not_found'] != '' ): ?>
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="default-btn"><?php echo esc_html( $puva_opt['button_not_found'] ); ?></a>
					<?php endif; ?>
				<?php else: ?>
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="default-btn"><?php esc_html_e( 'Return to home page', 'puva' ); ?><span></span></a>
				<?php endif; ?>
			</div>
		</div>
	</section>

<?php
get_footer();