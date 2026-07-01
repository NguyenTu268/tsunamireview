<?php global $puva_opt;
/**
 * The single template file
 * @package Puva
*/

get_header();

$title = get_the_title();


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

// Blog breadcrumb
if( isset( $puva_opt['blog_title'] ) ) {
    $hide_breadcrumb    	= $puva_opt['hide_breadcrumb'];
    $hide_blog_banner       = $puva_opt['hide_blog_banner'];
} else {
    $hide_breadcrumb    	= false;
    $hide_blog_banner       = false;
}

// Author Info
if( isset($puva_opt['blog_title']) ) {
    $hide_author_info       = $puva_opt['hide_author_info'];
} else {
    $hide_author_info       = true;
}

// Blog page link
if ( get_option( 'page_for_posts' ) ) {
	$blog_link = get_permalink( get_option( 'page_for_posts' ));
}else{
	$blog_link = home_url( '/' );
}
// After Hiding Banner add spacing
if( $hide_blog_banner == true ) {
    $page_spac = 'mt-80';
} else {
    $page_spac = '';
}
if ( isset( $puva_opt['blog_title'] ) ) {
    $is_post_meta  = $puva_opt['is_post_meta'];
} else {
    $is_post_meta  = false;
}

// ACF field
$post_meta_type   = function_exists( 'get_field' ) ? get_field( 'post_meta_type' ) : '';

$post_pros_text    = !empty($puva_opt['post_pros_text']) ? $puva_opt['post_pros_text'] : '';
$post_cons_text    = !empty($puva_opt['post_cons_text']) ? $puva_opt['post_cons_text'] : '';

$review_heading   = function_exists( 'get_field' ) ? get_field( 'review_heading' ) : '';
$review_summary   = function_exists( 'get_field' ) ? get_field( 'review_summary' ) : '';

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
	<?php if( $hide_blog_banner == false ) : ?>
		<div class="page-title-area">
			<div class="container">
				<div class="page-title-content">
					<div class="row align-items-center">
						<div class="col-lg-6 col-md-6">
							<?php if( $title != '' ): ?>
								<<?php echo esc_attr( $tag ); ?>><?php the_title(); ?></<?php echo esc_attr( $tag ); ?>>
							<?php else: ?>
								<<?php echo esc_attr( $tag ); ?>><?php esc_html_e('No Title', 'puva'); ?></<?php echo esc_attr( $tag ); ?>>
							<?php endif; ?>
						</div>

						<div class="col-lg-6 col-md-6">
							<?php if( $hide_breadcrumb == false ) : ?>
								<?php if ( function_exists('yoast_breadcrumb') ) {
										yoast_breadcrumb( '<p class="puva-seo-breadcrumbs" id="breadcrumbs">','</p>' );
									} else { ?>
									<ul>
										<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'puva' ); ?></a></li>
										
										<?php if ( get_option( 'page_for_posts' ) ) { ?>
											<?php if ( isset( $puva_opt['blog_title'] ) && $puva_opt['blog_title'] != '' ){ ?>
												<li><a href="<?php echo esc_url( $blog_link ); ?>"><?php echo esc_html( $puva_opt['blog_title'] ); ?></a></li>
											<?php } else { ?>
												<li><a href="<?php echo esc_url( $blog_link ); ?>"><?php esc_html_e( 'Blog', 'puva' ); ?></a></li>
											<?php } ?>
										<?php }  ?>
										<?php if ( $title != '' ){ ?>
											<li><?php the_title(); ?></li>
										<?php } else { ?>
											<li><?php esc_html_e('No Title', 'puva'); ?></li>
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
	<div class="blog-details-area ptb-100 <?php echo esc_attr( $page_spac ); ?>">
		<div class="<?php echo esc_attr( $puva_con_class ); ?>">
			<div class="row">
				<?php while ( have_posts() ) : the_post(); 

				if ( function_exists( 'puva_set_post_views' ) ) :
					// Post Count
					puva_set_post_views(get_the_ID()); 
				endif;
				?>
					<div class="<?php echo esc_attr( $puva_sidebar_class ); ?>">
						<div class="blog-details article-details-desc">
							<?php if( has_post_thumbnail() ) { ?>
								<?php if( $post_meta_type == 'video' ){ ?>
									<div class="review-video-box">
										<img class="<?php echo esc_attr($lazy_class); ?>" <?php echo esc_attr($lazy_attr); ?>src="<?php the_post_thumbnail_url('full') ?>" alt="<?php the_title_attribute(); ?>">
										<?php $video_url   = function_exists( 'get_field' ) ? get_field( 'video_link' ) : '';

										if( !empty( $video_url ) ) { ?>
											<a href="<?php echo esc_url( $video_url ); ?>" class="video-btn popup-youtube"><i class='bx bx-play'></i></a>
										<?php } ?>
								
									</div> <?php
								} else { ?>
								<div class="article-img">
									<img class="<?php echo esc_attr($lazy_class); ?>" <?php echo esc_attr($lazy_attr); ?>src="<?php the_post_thumbnail_url('puva_post_thumb_790x700') ?>" alt="<?php the_title_attribute(); ?>">
								</div> <?php 
								}
							} ?>

							<div class="blog-details-content puva-article-content">
								<?php if( $is_post_meta  == false ) { ?>
									<ul class="entry-meta">
										<li> <i class="bx bx-group"></i>
											<a href="<?php echo esc_url( get_author_posts_url( get_the_author_meta( 'ID' ), get_the_author_meta( 'user_nicename' ) ) ) ?>">
												<?php the_author() ?>
											</a>
										</li>
										<li>
											<i class="bx bx-calendar"></i>
											<?php echo esc_html(get_the_date()) ?>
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

								<?php
									$lists        = function_exists( 'get_field' ) ? get_field( 'product_pros' ) : '';
									$lists_cons   = function_exists( 'get_field' ) ? get_field( 'product_cons' ) : '';

								if( !empty( $lists || $lists_cons ) ) { ?>
									<div class="pros-cons">
										<div class="row m-0">
											<?php if( !empty( $lists ) ) { ?>
											<?php if(  get_field( 'product_cons' ) == '' )  { ?>
												<div class="col-lg-12 col-md-12 p-0"> 
											<?php } else { ?>
												<div class="col-lg-6 col-md-6 p-0"> 
											<?php }

												if( !empty( $post_pros_text ) ) { ?>
													<h4><?php echo esc_html( $post_pros_text ); ?></h4>
												<?php } ?>
													<ul>
														<?php foreach(preg_split("/((\r?\n)|(\r\n?))/", $lists) as $list) { 
															if( $list != '') { ?>
																<li><i class="bx bxs-check-circle"></i> <?php echo esc_html( $list ); ?></li>
														<?php } 
														} ?>
													</ul>
												</div> 
											<?php } ?>


											<?php if( !empty( $lists_cons ) ) { ?>
											<?php if(  get_field( 'product_pros' ) == '' )  { ?>
												<div class="col-lg-12 col-md-12 p-0 cons-list"> 
											<?php } else { ?>
												<div class="col-lg-6 col-md-6 p-0 cons-list"> 
											<?php }
												if( !empty( $post_cons_text ) ) { ?>
													<h4><?php echo esc_html( $post_cons_text ); ?></h4>
												<?php } ?>
													<ul>
														<?php foreach(preg_split("/((\r?\n)|(\r\n?))/", $lists_cons) as $list) {
															if( $list != '') { ?>
																<li><i class="bx bx-block"></i> <?php echo esc_html( $list ); ?></li> 
														<?php } 
														} ?>
													</ul>
												</div>
											<?php } ?>
										</div>
									</div>
								<?php } ?>

								<?php if( $review_heading !='' || $review_summary !='' ) { ?>
									<div class="review-heading">
										<h3><?php echo esc_html( $review_heading ); ?></h3>
										<p><?php echo esc_html( $review_summary ); ?></p>
									</div>
								<?php } ?>
								
								<?php if ( get_the_tags() ) :  ?>
									<div class="post-tag-media">
										<div class="row">
											<div class="col-lg-6 col-md-6">
												<ul class="tag">
													<li><span><?php echo esc_html_e('Tags:', 'puva') ?></span></li>
													<?php $tags = get_the_tags();
													foreach ( $tags as $tag ) {  ?>
															<li><a href="<?php echo esc_url(get_tag_link( $tag->term_id )); ?>">
																<?php echo esc_html( $tag->name ) ?></a>
															</li>
														<?php
													} ?>
												</ul>
											</div>

											<?php 
											$is_social_share   = !empty( $puva_opt['enable_blog_share'] ) ? $puva_opt['enable_blog_share'] : '';
											if( $is_social_share == '1' ):
												$share_url      = get_the_permalink();
												$share_title    = get_the_title();
												$share_desc     = get_the_excerpt();

											?>

											<div class="col-lg-6 col-md-6">
												<ul class="social single-social">
													<?php if( $puva_opt['blog_share_title'] != '' ): ?>
														<li><span><?php echo esc_html( $puva_opt['blog_share_title'] ); ?></span></li>
													<?php endif; ?>

													<?php if( $puva_opt['enable_blog_fb'] == '1' ): ?>
														<li><a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo esc_url($share_url); ?>" onclick="window.open(this.href, 'facebook-share','width=580,height=296'); return false;" class="facebook" target="_blank"><i class="bx bxl-facebook"></i></a></li>
													<?php endif; ?>
													
													<?php if( $puva_opt['enable_blog_ld'] == '1' ): ?>
														<li><a href="https://www.linkedin.com/shareArticle?mini=true&amp;url=<?php echo esc_url($share_url); ?>&amp;title=<?php echo urlencode($share_title); ?>&amp;summary=&amp;source=<?php bloginfo('name'); ?>" onclick="window.open(this.href, 'linkedin','width=580,height=296'); return false;" class="linkedin" target="_blank"><i class="bx bxl-linkedin"></i></a></li>
													<?php endif; ?>
									
													<?php if( $puva_opt['enable_blog_wp'] == '1' ): ?>
														<?php if ( wp_is_mobile() != true ) : ?>
															<li><a href="https://api.whatsapp.com/send?phone=whatsappphonenumber&text=<?php echo esc_url($share_url); ?>" data-action="share/whatsapp/share" class="whatsapp" target="_blank"><i class='bx bxl-whatsapp'></i></a></li>
														<?php else : ?>
															<li><a href="whatsapp://send?text=<?php echo esc_url($share_url); ?>" class="whatsapp" target="_blank"><i class='bx bxl-whatsapp'></i></a></li>
														<?php endif; ?>
													<?php endif; ?>
												</ul>
											</div>
											<?php endif; ?>
										</div>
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
					</div> <?php 
				endwhile; // End of the loop.
				?>
				
				<?php if( $sidebar_hide == 'puva_with_sidebar' ): ?>
					<?php get_sidebar(); ?>
				<?php endif; ?>

			</div>
		</div>
	</div>
	<!-- End Blog Area -->

<?php
get_footer();
