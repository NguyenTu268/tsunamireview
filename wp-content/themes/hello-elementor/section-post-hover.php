<?php
/**
 * Section: Post Hover Image — self-contained (CSS + JS inline)
 * Dùng shortcode: [post_hover_section]
 * Hoặc gọi trực tiếp: get_template_part('section-post-hover');
 */

$_phs = isset( $GLOBALS['phs_shortcode_atts'] ) ? $GLOBALS['phs_shortcode_atts'] : array();

$args = array(
    'post_type'           => 'product',
    'posts_per_page'      => ! empty( $_phs['posts'] ) ? intval( $_phs['posts'] ) : 4,
    'post_status'         => 'publish',
    'orderby'             => 'rand',
    'no_found_rows'       => true,
    'ignore_sticky_posts' => true,
);

$query      = new WP_Query( $args );
$posts_data = array();

if ( $query->have_posts() ) {
    while ( $query->have_posts() ) {
        $query->the_post();
        $terms   = get_the_terms( get_the_ID(), 'product_cat' );
        $valid   = ! empty( $terms ) && ! is_wp_error( $terms ) ? $terms : array();
        $cat_obj = ! empty( $valid ) ? $valid[ array_rand( $valid ) ] : null;

        $posts_data[] = array(
            'id'        => get_the_ID(),
            'title'     => get_the_title(),
            'permalink' => get_permalink(),
            'date'      => get_the_date( 'F j, Y' ),
            'cat_name'  => $cat_obj ? esc_html( $cat_obj->name ) : '',
            'cat_link'  => $cat_obj ? get_term_link( $cat_obj ) : '#',
            'thumb'     => get_the_post_thumbnail_url( get_the_ID(), 'large' ) ?: '',
            'thumb_alt' => get_the_title(),
        );
    }
    wp_reset_postdata();
}

if ( empty( $posts_data ) ) return;
?>

<style>
@import url('https://fonts.googleapis.com/css2?family=Pathway+Extreme:wght@400;600;700&display=swap');

.phs-section { padding: 3rem 2rem; background: transparent; }
.phs-wrapper { display: block; width: 100%; max-width: 1440px; margin: 0 auto; font-family: 'Pathway Extreme', sans-serif; }

/* ── Image column ─────────────────────────────────────────────────────────── */
.phs-image-col {
    position: relative;
    width: 100%;
    height: 320px;          /* cố định — không giật khi switch ảnh */
    margin-bottom: 1.5rem;
    border-radius: 16px;
    overflow: hidden;
    cursor: default;
}

.phs-slide {
    position: absolute;
    inset: 0;
    opacity: 0;
    transition: opacity .4s ease;
    background: #f5f5f5;  /* nền khi ảnh contain không fill hết */
    border-radius: 16px;
}

.phs-slide.is-visible {
    opacity: 1;
}

.phs-slide img {
    display: block;
    width: 100%;
    height: 100%;
    object-fit: contain;
    object-position: center;
    border-radius: 16px;
    background: #f5f5f5;  /* fill khoảng trống 2 bên khi ảnh không đủ rộng */
}

.phs-slide__placeholder {
    width: 100%;
    height: 100%;
    background: #d0cbc2;
}

/* ── Posts grid ───────────────────────────────────────────────────────────── */
.phs-posts { display: grid; grid-template-columns: 1fr 1fr; gap: 1rem; }
.phs-col   { display: flex; flex-direction: column; gap: 1rem; }

.phs-item {
    padding: 1.4rem 1.2rem;
    border-radius: 10px;
    cursor: pointer;
    transition: background .2s;
    background: transparent;
}
.phs-item:hover,
.phs-item.is-active { background: #fff; }

.phs-cat {
    display: inline-block;
    font-size: 13px;
    font-weight: 400;
    padding: 6px 18px;
    border-radius: 20px;
    text-decoration: none !important;
    margin-bottom: 10px;
    letter-spacing: .02em;
    background: #b1e1ff;
    color: #1a1a1a;
}

.phs-title {
    font-size: 18px;
    font-weight: 700;
    line-height: 1.4;
    margin-bottom: 12px;
    font-family: 'Pathway Extreme', sans-serif;
}
.phs-title a {
    color: #1a1a1a;
    text-decoration: none;
    background-image: linear-gradient(#4dade1, #4dade1);
    background-size: 0% 2px;
    background-repeat: no-repeat;
    background-position: left bottom;
    transition: color .25s ease, background-size .5s ease;
}
.phs-title a:hover {
    color: #4dade1 !important;
    text-decoration: none !important;
    background-size: 100% 2px;
}

.phs-meta         { display: flex; align-items: center; gap: 16px; font-size: 13px; color: #888; }
.phs-meta__date   { display: flex; align-items: center; gap: 5px; }

.phs-footer {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    margin-top: 14px;
    padding-top: 12px;
    border-top: .5px solid rgba(0,0,0,.08);
}
.phs-details {
    display: flex;
    align-items: center;
    gap: 4px;
    font-size: 13px;
    color: #888;
    text-decoration: none;
}
.phs-details:hover { color: #333; }

/* ── Responsive ───────────────────────────────────────────────────────────── */
@media (max-width: 768px) {
    .phs-posts { grid-template-columns: 1fr; }
    .phs-image-col { height: 220px; }
}
</style>

<section class="phs-section" aria-label="Recent products">
    <div class="phs-wrapper">

        <!-- Ảnh ngang trên cùng -->
        <div class="phs-image-col" aria-live="polite" aria-label="Featured image">
            <?php foreach ( $posts_data as $i => $p ) : ?>
            <div
                class="phs-slide<?php echo $i === 0 ? ' is-visible' : ''; ?>"
                data-index="<?php echo esc_attr( $i ); ?>"
                aria-hidden="<?php echo $i === 0 ? 'false' : 'true'; ?>"
            >
                <?php if ( $p['thumb'] ) : ?>
                <img
                    src="<?php echo esc_url( $p['thumb'] ); ?>"
                    alt="<?php echo esc_attr( $p['thumb_alt'] ); ?>"
                    loading="<?php echo $i === 0 ? 'eager' : 'lazy'; ?>"
                >
                <?php else : ?>
                <div class="phs-slide__placeholder"></div>
                <?php endif; ?>
            </div>
            <?php endforeach; ?>
        </div>

        <!-- 2 cột bài viết bên dưới -->
        <div class="phs-posts">
            <div class="phs-col" role="list">
                <?php foreach ( $posts_data as $i => $p ) : if ( $i >= 2 ) break; ?>
                <article
                    class="phs-item<?php echo $i === 0 ? ' is-active' : ''; ?>"
                    data-index="<?php echo esc_attr( $i ); ?>"
                    role="listitem"
                    tabindex="0"
                    aria-current="<?php echo $i === 0 ? 'true' : 'false'; ?>"
                >
                    <?php if ( $p['cat_name'] ) : ?>
                    <a href="<?php echo esc_url( $p['cat_link'] ); ?>" class="phs-cat" tabindex="-1">
                        <?php echo esc_html( $p['cat_name'] ); ?>
                    </a>
                    <?php endif; ?>
                    <h3 class="phs-title">
                        <a href="<?php echo esc_url( $p['permalink'] ); ?>"><?php echo esc_html( $p['title'] ); ?></a>
                    </h3>
                    <div class="phs-meta">
                        <span class="phs-meta__date">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            <?php echo esc_html( $p['date'] ); ?>
                        </span>
                    </div>
                    <div class="phs-footer">
                        <a href="<?php echo esc_url( $p['permalink'] ); ?>" class="phs-details" tabindex="-1">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
                            Details
                        </a>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>

            <div class="phs-col" role="list">
                <?php foreach ( $posts_data as $i => $p ) : if ( $i < 2 ) continue; ?>
                <article
                    class="phs-item"
                    data-index="<?php echo esc_attr( $i ); ?>"
                    role="listitem"
                    tabindex="0"
                    aria-current="false"
                >
                    <?php if ( $p['cat_name'] ) : ?>
                    <a href="<?php echo esc_url( $p['cat_link'] ); ?>" class="phs-cat" tabindex="-1">
                        <?php echo esc_html( $p['cat_name'] ); ?>
                    </a>
                    <?php endif; ?>
                    <h3 class="phs-title">
                        <a href="<?php echo esc_url( $p['permalink'] ); ?>"><?php echo esc_html( $p['title'] ); ?></a>
                    </h3>
                    <div class="phs-meta">
                        <span class="phs-meta__date">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                            <?php echo esc_html( $p['date'] ); ?>
                        </span>
                    </div>
                    <div class="phs-footer">
                        <a href="<?php echo esc_url( $p['permalink'] ); ?>" class="phs-details" tabindex="-1">
                            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
                            Details
                        </a>
                    </div>
                </article>
                <?php endforeach; ?>
            </div>
        </div>

    </div>
</section>

<script>
(function(){
    var items  = document.querySelectorAll('.phs-item');
    var slides = document.querySelectorAll('.phs-slide');
    if (!items.length || !slides.length) return;

    function activate(index) {
        items.forEach(function(el) {
            el.classList.remove('is-active');
            el.setAttribute('aria-current', 'false');
        });
        slides.forEach(function(el) {
            el.classList.remove('is-visible');
            el.setAttribute('aria-hidden', 'true');
        });
        var ai  = document.querySelector('.phs-item[data-index="'  + index + '"]');
        var as_ = document.querySelector('.phs-slide[data-index="' + index + '"]');
        if (ai)  { ai.classList.add('is-active');  ai.setAttribute('aria-current', 'true'); }
        if (as_) { as_.classList.add('is-visible'); as_.setAttribute('aria-hidden', 'false'); }
    }

    items.forEach(function(item) {
        item.addEventListener('mouseenter', function() { activate(this.dataset.index); });
        item.addEventListener('focus',      function() { activate(this.dataset.index); });
        item.addEventListener('keydown',    function(e) {
            if (e.key === 'Enter' || e.key === ' ') {
                var link = this.querySelector('.phs-title a');
                if (link) link.click();
            }
        });
    });
})();
</script>