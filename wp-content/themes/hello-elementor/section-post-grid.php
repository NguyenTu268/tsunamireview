<?php
/**
 * Section: Post Grid — 3-column asymmetric layout
 * Shortcode: [post_grid_section]
 * Tùy chọn:
 *   posts — số bài hiển thị (mặc định: 5)
 *   cat   — slug hoặc ID category (mặc định: tất cả)
 */

// ── Query ──────────────────────────────────────────────────────────────────
$_pgs = isset( $GLOBALS['pgs_shortcode_atts'] ) ? $GLOBALS['pgs_shortcode_atts'] : array();

$args = array(
    'post_type'           => 'product',
    'posts_per_page'      => ! empty( $_pgs['posts'] ) ? intval( $_pgs['posts'] ) : 5,
    'post_status'         => 'publish',
    'orderby'             => 'rand',
    'no_found_rows'       => true,
    'ignore_sticky_posts' => true,
);

if ( ! empty( $_pgs['cat'] ) ) {
    $args['tax_query'] = array(
        array(
            'taxonomy' => 'product_cat',
            'field'    => is_numeric( $_pgs['cat'] ) ? 'term_id' : 'slug',
            'terms'    => $_pgs['cat'],
        ),
    );
}

$query      = new WP_Query( $args );
$posts_data = array();

if ( $query->have_posts() ) {
    while ( $query->have_posts() ) {
        $query->the_post();
        $terms   = get_the_terms( get_the_ID(), 'product_cat' );
        $valid   = ! empty( $terms ) && ! is_wp_error( $terms ) ? $terms : array();
        $cat_obj = ! empty( $valid ) ? $valid[ array_rand( $valid ) ] : null;

        $posts_data[] = array(
            'title'     => get_the_title(),
            'permalink' => get_permalink(),
            'date'      => get_the_date( 'M j, Y' ),
            'cat_name'  => $cat_obj ? esc_html( $cat_obj->name ) : '',
            'cat_link'  => $cat_obj ? get_term_link( $cat_obj ) : '#',
            'thumb'     => get_the_post_thumbnail_url( get_the_ID(), 'large' ) ?: '',
            'thumb_alt' => get_the_title(),
            'excerpt'   => wp_trim_words( get_the_excerpt(), 22, '…' ),
            'author'    => get_the_author(),
            'avatar'    => get_avatar_url( get_the_author_meta( 'ID' ), array( 'size' => 40 ) ),
        );
    }
    wp_reset_postdata();
}

if ( empty( $posts_data ) ) return;

$featured = $posts_data[0];
$side     = array_slice( $posts_data, 1 );
$left     = array_slice( $side, 0, 2 );
$right    = array_slice( $side, 2, 2 );
?>



<section class="pgs-section" aria-label="Featured products">
    <div class="pgs-grid">

        <!-- Cột trái -->
        <div class="pgs-col pgs-col--left">
            <?php foreach ( $left as $p ) : ?>
            <a href="<?php echo esc_url( $p['permalink'] ); ?>" class="pgs-card">
                <?php if ( $p['thumb'] ) : ?>
                <div class="pgs-card__img-wrap">
                    <img src="<?php echo esc_url( $p['thumb'] ); ?>"
                         alt="<?php echo esc_attr( $p['thumb_alt'] ); ?>"
                         loading="lazy">
                </div>
                <?php endif; ?>
                <div class="pgs-card__body">
                    <?php if ( $p['cat_name'] ) : ?>
                    <span class="pgs-pill"><?php echo esc_html( $p['cat_name'] ); ?></span>
                    <?php endif; ?>
                    <h3 class="pgs-card__title"><span><?php echo esc_html( $p['title'] ); ?></span></h3>
                    <div class="pgs-card__meta">
                        <span style="display:flex;align-items:center;gap:4px">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            <?php echo esc_html( $p['date'] ); ?>
                        </span>
                    </div>
                </div>
            </a>
            <?php endforeach; ?>
        </div>

        <!-- Bài Featured giữa -->
        <a href="<?php echo esc_url( $featured['permalink'] ); ?>" class="pgs-featured" aria-label="<?php echo esc_attr( $featured['title'] ); ?>">
            <?php if ( $featured['thumb'] ) : ?>
            <img class="pgs-featured__img"
                 src="<?php echo esc_url( $featured['thumb'] ); ?>"
                 alt="<?php echo esc_attr( $featured['thumb_alt'] ); ?>"
                 loading="eager">
            <?php endif; ?>

            <div class="pgs-featured__overlay">
                <div class="pgs-featured__footer">
                    <div class="pgs-featured__author">
                        <img src="<?php echo esc_url( $featured['avatar'] ); ?>"
                             alt="<?php echo esc_attr( $featured['author'] ); ?>">
                        By: <?php echo esc_html( $featured['author'] ); ?>
                    </div>
                    <span class="pgs-featured__details">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
                        Details
                    </span>
                </div>
                <div class="pgs-featured__meta">
                    <span style="display:flex;align-items:center;gap:4px">
                        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                        <?php echo esc_html( $featured['date'] ); ?>
                    </span>
                </div>
                <?php if ( $featured['excerpt'] ) : ?>
                <p class="pgs-featured__excerpt"><?php echo esc_html( $featured['excerpt'] ); ?></p>
                <?php endif; ?>
                <h2 class="pgs-featured__title"><span><?php echo esc_html( $featured['title'] ); ?></span></h2>
                <?php if ( $featured['cat_name'] ) : ?>
                <span class="pgs-featured__pill"><?php echo esc_html( $featured['cat_name'] ); ?></span>
                <?php endif; ?>
            </div>
        </a>

        <!-- Cột phải -->
        <div class="pgs-col pgs-col--right">
            <?php foreach ( $right as $p ) : ?>
            <a href="<?php echo esc_url( $p['permalink'] ); ?>" class="pgs-card">
                <?php if ( $p['thumb'] ) : ?>
                <div class="pgs-card__img-wrap">
                    <img src="<?php echo esc_url( $p['thumb'] ); ?>"
                         alt="<?php echo esc_attr( $p['thumb_alt'] ); ?>"
                         loading="lazy">
                </div>
                <?php endif; ?>
                <div class="pgs-card__body">
                    <?php if ( $p['cat_name'] ) : ?>
                    <span class="pgs-pill"><?php echo esc_html( $p['cat_name'] ); ?></span>
                    <?php endif; ?>
                    <h3 class="pgs-card__title"><span><?php echo esc_html( $p['title'] ); ?></span></h3>
                    <div class="pgs-card__meta">
                        <span style="display:flex;align-items:center;gap:4px">
                            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            <?php echo esc_html( $p['date'] ); ?>
                        </span>
                    </div>
                </div>
            </a>
            <?php endforeach; ?>
        </div>

    </div>
</section>