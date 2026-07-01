<?php global $puva_opt;
/**
 * @package Puva
 */

if( isset( $puva_opt['puva_blog_sidebar'] ) ) {
    if( $puva_opt['puva_blog_sidebar'] == 'puva_without_sidebar' ) :
        $thumb_size = 'full';
    else:
        $thumb_size = 'puva_post_thumb_790x700';
    endif;
} else {
    $thumb_size = 'puva_post_thumb_790x700';
}

if ( isset( $puva_opt['blog_title'] ) ) {
    $is_post_meta       = $puva_opt['is_post_meta'];
} else {
    $is_post_meta       = false;
}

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

$tag    = !empty($puva_opt['post_title_tag']) ? $puva_opt['post_title_tag'] : 'h3';

// Blog Column
$puva_blog_grid = !empty($puva_opt['puva_blog_grid']) ? $puva_opt['puva_blog_grid'] : 'col-lg-12 col-md-12';
if ( !empty($_GET['puva_blog_grid']) ) {
    $puva_blog_grid = $_GET['puva_blog_grid'];
}

?>

<div <?php post_class($puva_blog_grid); ?>>
    <div class="single-blog-post">
        <?php if( has_post_thumbnail() ) { ?>
            <div class="entry-thumbnail">
                <a href="<?php the_permalink() ?>" class="d-block">
                    <img class="<?php echo esc_attr($lazy_class); ?>" <?php echo esc_attr($lazy_attr); ?>src="<?php the_post_thumbnail_url( $thumb_size ) ?>" alt="<?php the_title_attribute(); ?>">
                </a>
            </div>
        <?php } ?>

        <div class="post-content">
            <?php if( $is_post_meta  == false ) { ?>
                <ul class="entry-meta">
                    <li>
                        <a href="<?php echo esc_url( get_author_posts_url( get_the_author_meta( 'ID' ), get_the_author_meta( 'user_nicename' ) ) ) ?>">
                            <?php the_author() ?>
                        </a>
                    </li>
                    <li>
                        <?php echo esc_html(get_the_date()); ?>
                    </li>
                    <li>
                        <?php comments_number(); ?>
                    </li>
                </ul>
            <?php } ?>
            <?php if( get_the_title() != '' ) : ?>
                <<?php echo esc_attr( $tag ); ?> class="title"><a href="<?php the_permalink() ?>"><?php the_title() ?></a></<?php echo esc_attr( $tag ); ?>>
            <?php endif; ?>

            <?php the_excerpt() ?>

            <?php if( isset( $puva_opt['post_read_more'] ) && $puva_opt['post_read_more'] != '') : ?>
                <div class="blog-btn">
                    <a href="<?php the_permalink() ?>" class="default-btn">
                        <?php echo esc_html( $puva_opt['post_read_more'] ); ?>
                        <span></span>
                    </a>
                </div>
            <?php else: ?>
                <div class="blog-btn">
                    <a href="<?php the_permalink() ?>" class="default-btn">
                        <?php esc_html_e('Read more', 'puva'); ?>
                        <span></span>
                    </a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>
 