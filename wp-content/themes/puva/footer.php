<?php global $puva_opt;
/**
 * The template for displaying the footer
 * @package Puva
*/

	if ( isset( $puva_opt['footer_copyright_text'] ) ) :
		$enable_back_to_top 	= $puva_opt['enable_back_to_top'];
	else:
		$enable_back_to_top 	= true;
	endif;

	// Footer Widget
	if(!has_nav_menu('helpful-link') && !is_active_sidebar( 'footer-one' ) && !is_active_sidebar( 'footer-two' )) {
		$footer_widget = 'yes';
	} else { 
		$footer_widget = 'no';
	} 
	
	// Footer Class
	$footer_no_padding = 'footer-no-padding';
	$footer_no_margin = 'footer-no-margin';

	$useful_link_title 	 = !empty($puva_opt['useful_link_title']) ? $puva_opt['useful_link_title'] : '';
	$download_apps_title = !empty($puva_opt['download_apps_title']) ? $puva_opt['download_apps_title'] : '';
	$google_play 	     = !empty($puva_opt['google_play']['url']) ? $puva_opt['google_play']['url'] : '';
	$google_play_link 	 = !empty($puva_opt['google_play_link']) ? $puva_opt['google_play_link'] : '';
	$apple_store 	     = !empty($puva_opt['apple_store']['url']) ? $puva_opt['apple_store']['url'] : '';
	$apple_store_link 	 = !empty($puva_opt['apple_store_link']) ? $puva_opt['apple_store_link'] : '';

	$google_play_top_title 	 = !empty($puva_opt['google_play_top_title']) ? $puva_opt['google_play_top_title'] : '';
	$google_play_title 	     = !empty($puva_opt['google_play_title']) ? $puva_opt['google_play_title'] : '';
	$apple_store_top_title 	 = !empty($puva_opt['apple_store_top_title']) ? $puva_opt['apple_store_top_title'] : '';
	$apple_store_title 	     = !empty($puva_opt['apple_store_title']) ? $puva_opt['apple_store_title'] : '';

	$hide_footer_bottom 	     = !empty($puva_opt['hide_footer_bottom']) ? $puva_opt['hide_footer_bottom'] : false;
	$hide_footer_helplink 	     = !empty($puva_opt['hide_footer_helplink']) ? $puva_opt['hide_footer_helplink'] : false;
	$footer_col 	         = !empty($puva_opt['footer_col']) ? $puva_opt['footer_col'] : '3';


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

	if($footer_col  == '2'){
		$footer_column = "col-lg-6 col-md-6";
	}else {
		$footer_column = "col-lg-4 col-md-6";
	}
	?>
	<!-- Start Footer Area -->
	<?php if ( !is_404() ) : ?>
		<div class="footer-area pt-100 pb-70 <?php if( $footer_widget == 'yes' ){ echo esc_attr( $footer_no_padding ); } ?>">
		
			<?php if($footer_widget == 'no'){ ?>
				<div class="container">
					<div class="row">

						<?php if( $hide_footer_helplink == false ) : ?>
							<div class="<?php echo esc_attr($footer_column); ?>">
								<div class="single-footer-widget">
									<?php if( $useful_link_title != '' ): ?>
										<h3><?php echo esc_html( $useful_link_title ); ?></h3>
									<?php endif; ?>

									<?php if( has_nav_menu('helpful-link') ) :
										$args = array(
											'theme_location' 	=> 'helpful-link',
											'menu'            	=> 'helpful-link',
											'container'       	=> 'ul',
											'fallback_cb'  		=> false,
											'menu_class'      	=> 'helpful-links',
											'depth'           	=> 1,
										);
										wp_nav_menu( $args );
									endif; ?>

									<div class="download-app">
										<?php if( $download_apps_title != '' ): ?>
											<h3><?php echo esc_html( $download_apps_title ); ?></h3>
										<?php endif; ?>

										<div class="btn-box">
											<?php if( !empty($google_play || $google_play_title) ) { ?>
												<a href="<?php echo esc_url( $google_play_link ); ?>" class="play-store-btn">
													<?php if( !empty( $google_play ) ) { ?>
														<img class="<?php echo esc_attr($lazy_class); ?>" <?php echo esc_attr($lazy_attr); ?>src="<?php echo esc_url( $google_play ); ?> " alt="<?php esc_attr_e( 'Image', 'puva' ); ?>">
													<?php } ?>
													<?php echo esc_html( $google_play_top_title ); ?>
													<span><?php echo esc_html( $google_play_title ); ?></span>
												</a>
											<?php } ?>
											
											<?php if( !empty($apple_store || $apple_store_title ) ) { ?>
												<a href="<?php echo esc_url( $apple_store_link ); ?>" class="apple-store-btn">
													<?php if( !empty( $apple_store ) ) { ?>
														<img class="<?php echo esc_attr($lazy_class); ?>" <?php echo esc_attr($lazy_attr); ?>src="<?php echo esc_url( $apple_store ); ?> " alt="<?php esc_attr_e( 'Image', 'puva' ); ?>">
													<?php } ?>
													<?php echo esc_html( $apple_store_top_title ); ?>
													<span><?php echo esc_html( $apple_store_title ); ?></span>
												</a>
											<?php } ?>
										</div>
									</div>
								</div>
							</div>
						<?php endif; ?>

						<?php if ( is_active_sidebar( 'footer-one' ) ) { ?>
							<div class="<?php echo esc_attr($footer_column); ?>">
								<?php dynamic_sidebar('footer-one'); ?>
							</div> <?php 
						} ?>

						<?php if ( is_active_sidebar( 'footer-two' ) ) { ?>
							<div class="<?php echo esc_attr($footer_column); ?> <?php if($footer_col == '3'): ?> offset-lg-0 offset-md-3 <?php endif; ?>">
								<?php dynamic_sidebar('footer-two'); ?>
							</div> <?php 
						} ?>
					</div>
				</div>
			<?php } ?>

			<?php if( $hide_footer_bottom == false ) : ?>
				<div class="footer-bottom-area <?php if( $footer_widget == 'yes' ){ echo esc_attr( $footer_no_margin ); } ?>">
					<div class="container">
						<div class="row align-items-center">
							<div class="col-lg-4 col-md-4">
								<div class="footer-logo">
									<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="d-inline-block">
										<?php footer_logo(); ?>
									</a>
								</div>
							</div>

							<div class="col-lg-8 col-md-8">
								<?php if( isset( $puva_opt['is_footer_social_icon'] ) && $puva_opt['is_footer_social_icon'] == '1' ): ?>
									<ul class="socials-links">
										<?php if ( isset( $puva_opt['footer_follow_us_text'] ) ): ?>
											<li><span><?php echo esc_html( $puva_opt['footer_follow_us_text'] ); ?></span></li>
										<?php else: ?>
											<li><span><?php esc_html_e( 'Follow Us:', 'puva' ); ?></span></li>
										<?php endif ?>
										
										<?php puva_social_link(); ?>
									</ul>
								<?php endif; ?>
							</div>
						</div>
					</div>
				</div>
			<?php endif; ?>

		</div>
        <!-- End Footer Area -->

		<div class="copyright-area">
            <div class="container">
                <div class="row align-items-center">
                    <div class="col-lg-6 col-md-7">
						<?php if ( isset( $puva_opt['footer_copyright_text'] ) ): ?>
							<p><?php echo wp_kses_post( $puva_opt['footer_copyright_text'] ); ?></p>
						<?php else: ?>
							<p><?php esc_html_e( '2024 Puva is Proudly Powered by EnvyTheme', 'puva' ); ?></p>
						<?php endif ?>
                    </div>

                    <div class="col-lg-6 col-md-5">
						<?php if( has_nav_menu('footer-menu') ) :
							$args = array(
								'theme_location' 	=> 'footer-menu',
								'menu'            	=> 'footer-menu',
								'container'       	=> 'ul',
								'fallback_cb'  		=> false,
								'menu_class'      	=> 'menu',
								'depth'           	=> 1,
							);
							wp_nav_menu( $args );
						endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <!-- End Copy Right Area -->
	<?php endif; ?>

	<?php if( $enable_back_to_top == true ) : ?>
		<div class="go-top"><i class='bx bx-up-arrow-alt'></i></div>
	<?php endif; ?>


	<!-- 
	<div class="et-demo-options-toolbar">
		<?php
		//global $wp;
		//$current_url = home_url(add_query_arg(array(), $wp->request));
		?>
		<?php //if( puva_rtl() == true ): ?>
			<a href="<?php //echo esc_url( $current_url ); ?>" class="hint--bounce hint--left hint--black" id="toggle-quick-options" aria-label="LTR Demo">
				<i class="fa fa-align-left"></i>
			</a>
		<?php // else: ?>
			<a href="<?php //echo esc_url( $current_url ); ?>/?rtl=enable" class="hint--bounce hint--left hint--black" id="toggle-quick-options" aria-label="RTL Demo">
				<i class="fa fa-align-right"></i>
			</a>
		<?php //endif; ?>
		<a href="mailto:hello@envytheme.com" target="_blank" rel="nofollow" class="hint--bounce hint--left hint--black" aria-label="Reach Us">
			<i class="fa fa-life-ring"></i>
		</a>
		<a href="https://docs.envytheme.com/docs/puva-theme-documentation/" target="_blank" rel="nofollow" class="hint--bounce hint--left hint--black" aria-label="Documentation">
			<i class="fa fa-book"></i>
		</a>
		<a href="https://1.envato.market/kyg3z" target="_blank" rel="nofollow" class="hint--bounce hint--left hint--black" aria-label="Purchase Puva">
			<i class="fa fa-shopping-cart"></i>
        </a>
	</div>
	-->

	<?php wp_footer(); ?>

	</body>
</html>