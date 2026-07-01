<?php
/**
 * Theme functions and definitions
 *
 * @package HelloElementor
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

define( 'HELLO_ELEMENTOR_VERSION', '3.4.7' );
define( 'EHP_THEME_SLUG', 'hello-elementor' );

define( 'HELLO_THEME_PATH', get_template_directory() );
define( 'HELLO_THEME_URL', get_template_directory_uri() );
define( 'HELLO_THEME_ASSETS_PATH', HELLO_THEME_PATH . '/assets/' );
define( 'HELLO_THEME_ASSETS_URL', HELLO_THEME_URL . '/assets/' );
define( 'HELLO_THEME_SCRIPTS_PATH', HELLO_THEME_ASSETS_PATH . 'js/' );
define( 'HELLO_THEME_SCRIPTS_URL', HELLO_THEME_ASSETS_URL . 'js/' );
define( 'HELLO_THEME_STYLE_PATH', HELLO_THEME_ASSETS_PATH . 'css/' );
define( 'HELLO_THEME_STYLE_URL', HELLO_THEME_ASSETS_URL . 'css/' );
define( 'HELLO_THEME_IMAGES_PATH', HELLO_THEME_ASSETS_PATH . 'images/' );
define( 'HELLO_THEME_IMAGES_URL', HELLO_THEME_ASSETS_URL . 'images/' );

if ( ! isset( $content_width ) ) {
	$content_width = 800; // Pixels.
}

if ( ! function_exists( 'hello_elementor_setup' ) ) {
	/**
	 * Set up theme support.
	 *
	 * @return void
	 */
	function hello_elementor_setup() {
		if ( is_admin() ) {
			hello_maybe_update_theme_version_in_db();
		}

		if ( apply_filters( 'hello_elementor_register_menus', true ) ) {
			register_nav_menus( [ 'menu-1' => esc_html__( 'Header', 'hello-elementor' ) ] );
			register_nav_menus( [ 'menu-2' => esc_html__( 'Footer', 'hello-elementor' ) ] );
		}

		if ( apply_filters( 'hello_elementor_post_type_support', true ) ) {
			add_post_type_support( 'page', 'excerpt' );
		}

		if ( apply_filters( 'hello_elementor_add_theme_support', true ) ) {
			add_theme_support( 'post-thumbnails' );
			add_theme_support( 'automatic-feed-links' );
			add_theme_support( 'title-tag' );
			add_theme_support(
				'html5',
				[
					'search-form',
					'comment-form',
					'comment-list',
					'gallery',
					'caption',
					'script',
					'style',
					'navigation-widgets',
				]
			);
			add_theme_support(
				'custom-logo',
				[
					'height'      => 100,
					'width'       => 350,
					'flex-height' => true,
					'flex-width'  => true,
				]
			);
			add_theme_support( 'align-wide' );
			add_theme_support( 'responsive-embeds' );

			/*
			 * Editor Styles
			 */
			add_theme_support( 'editor-styles' );
			add_editor_style( 'assets/css/editor-styles.css' );

			/*
			 * WooCommerce.
			 */
			if ( apply_filters( 'hello_elementor_add_woocommerce_support', true ) ) {
				// WooCommerce in general.
				add_theme_support( 'woocommerce' );
				// Enabling WooCommerce product gallery features (are off by default since WC 3.0.0).
				// zoom.
				add_theme_support( 'wc-product-gallery-zoom' );
				// lightbox.
				add_theme_support( 'wc-product-gallery-lightbox' );
				// swipe.
				add_theme_support( 'wc-product-gallery-slider' );
			}
		}
	}
}
add_action( 'after_setup_theme', 'hello_elementor_setup' );

function hello_maybe_update_theme_version_in_db() {
	$theme_version_option_name = 'hello_theme_version';
	// The theme version saved in the database.
	$hello_theme_db_version = get_option( $theme_version_option_name );

	// If the 'hello_theme_version' option does not exist in the DB, or the version needs to be updated, do the update.
	if ( ! $hello_theme_db_version || version_compare( $hello_theme_db_version, HELLO_ELEMENTOR_VERSION, '<' ) ) {
		update_option( $theme_version_option_name, HELLO_ELEMENTOR_VERSION );
	}
}

if ( ! function_exists( 'hello_elementor_display_header_footer' ) ) {
	/**
	 * Check whether to display header footer.
	 *
	 * @return bool
	 */
	function hello_elementor_display_header_footer() {
		$hello_elementor_header_footer = true;

		return apply_filters( 'hello_elementor_header_footer', $hello_elementor_header_footer );
	}
}

if ( ! function_exists( 'hello_elementor_scripts_styles' ) ) {
	/**
	 * Theme Scripts & Styles.
	 *
	 * @return void
	 */
	function hello_elementor_scripts_styles() {
		if ( apply_filters( 'hello_elementor_enqueue_style', true ) ) {
			wp_enqueue_style(
				'hello-elementor',
				HELLO_THEME_STYLE_URL . 'reset.css',
				[],
				HELLO_ELEMENTOR_VERSION
			);
		}

		if ( apply_filters( 'hello_elementor_enqueue_theme_style', true ) ) {
			wp_enqueue_style(
				'hello-elementor-theme-style',
				HELLO_THEME_STYLE_URL . 'theme.css',
				[],
				HELLO_ELEMENTOR_VERSION
			);
		}

		if ( hello_elementor_display_header_footer() ) {
			wp_enqueue_style(
				'hello-elementor-header-footer',
				HELLO_THEME_STYLE_URL . 'header-footer.css',
				[],
				HELLO_ELEMENTOR_VERSION
			);
		}
	}
}
add_action( 'wp_enqueue_scripts', 'hello_elementor_scripts_styles' );

if ( ! function_exists( 'hello_elementor_register_elementor_locations' ) ) {
	/**
	 * Register Elementor Locations.
	 *
	 * @param ElementorPro\Modules\ThemeBuilder\Classes\Locations_Manager $elementor_theme_manager theme manager.
	 *
	 * @return void
	 */
	function hello_elementor_register_elementor_locations( $elementor_theme_manager ) {
		if ( apply_filters( 'hello_elementor_register_elementor_locations', true ) ) {
			$elementor_theme_manager->register_all_core_location();
		}
	}
}
add_action( 'elementor/theme/register_locations', 'hello_elementor_register_elementor_locations' );

if ( ! function_exists( 'hello_elementor_content_width' ) ) {
	/**
	 * Set default content width.
	 *
	 * @return void
	 */
	function hello_elementor_content_width() {
		$GLOBALS['content_width'] = apply_filters( 'hello_elementor_content_width', 800 );
	}
}
add_action( 'after_setup_theme', 'hello_elementor_content_width', 0 );

if ( ! function_exists( 'hello_elementor_add_description_meta_tag' ) ) {
	/**
	 * Add description meta tag with excerpt text.
	 *
	 * @return void
	 */
	function hello_elementor_add_description_meta_tag() {
		if ( ! apply_filters( 'hello_elementor_description_meta_tag', true ) ) {
			return;
		}

		if ( ! is_singular() ) {
			return;
		}

		$post = get_queried_object();
		if ( empty( $post->post_excerpt ) ) {
			return;
		}

		echo '<meta name="description" content="' . esc_attr( wp_strip_all_tags( $post->post_excerpt ) ) . '">' . "\n";
	}
}
add_action( 'wp_head', 'hello_elementor_add_description_meta_tag' );

// Settings page
require get_template_directory() . '/includes/settings-functions.php';

// Header & footer styling option, inside Elementor
require get_template_directory() . '/includes/elementor-functions.php';

if ( ! function_exists( 'hello_elementor_customizer' ) ) {
	// Customizer controls
	function hello_elementor_customizer() {
		if ( ! is_customize_preview() ) {
			return;
		}

		if ( ! hello_elementor_display_header_footer() ) {
			return;
		}

		require get_template_directory() . '/includes/customizer-functions.php';
	}
}
add_action( 'init', 'hello_elementor_customizer' );

if ( ! function_exists( 'hello_elementor_check_hide_title' ) ) {
	/**
	 * Check whether to display the page title.
	 *
	 * @param bool $val default value.
	 *
	 * @return bool
	 */
	function hello_elementor_check_hide_title( $val ) {
		if ( defined( 'ELEMENTOR_VERSION' ) ) {
			$current_doc = Elementor\Plugin::instance()->documents->get( get_the_ID() );
			if ( $current_doc && 'yes' === $current_doc->get_settings( 'hide_title' ) ) {
				$val = false;
			}
		}
		return $val;
	}
}

// Enqueue font Pathway Extreme từ Google Fonts
add_action('wp_enqueue_scripts', function() {
    wp_enqueue_style(
        'pathway-extreme',
        'https://fonts.googleapis.com/css2?family=Pathway+Extreme:wght@400;600&display=swap',
        [],
        null
    );
});

add_shortcode('all_product_categories', function() {
    $terms = get_terms([
        'taxonomy'   => 'product_cat',
        'hide_empty' => false,
        'orderby'    => 'name',
        'order'      => 'ASC',
        'exclude'    => [get_option('default_product_cat')],
    ]);

    if (is_wp_error($terms) || empty($terms)) return '';

    $html = '
    <style>
        .custom-cat-list {
            list-style: none;
            padding: 0;
            margin: 0;
            font-family: "Pathway Extreme", sans-serif;
        }
        .custom-cat-list li {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 4px 0;
        }
        .custom-cat-list .cat-icon {
            display: inline-block;
            width: 8px;
            height: 8px;
            background-color: #4dade1; /* màu xanh như Elementor mặc định */
            flex-shrink: 0;
        }
        .custom-cat-list a {
            font-family: "Pathway Extreme", sans-serif;
            text-decoration: none;
            color: inherit;
        }
        .custom-cat-list a {
    font-family: "Pathway Extreme", sans-serif;
	font-weight: 500;
    text-decoration: none;
    color: inherit;
    transition: color 0.4s ease;
}
.custom-cat-list a:hover {
    color: #4dade1;
    text-decoration: none;
}
    </style>';

    $html .= '<ul class="custom-cat-list">';
    foreach ($terms as $term) {
        $link = get_term_link($term);
        $html .= '
        <li>
            <span class="cat-icon"></span>
            <a href="' . esc_url($link) . '">' . esc_html($term->name) . '</a>
        </li>';
    }
    $html .= '</ul>';

    return $html;
});

add_shortcode('related_by_category', function() {
    global $product;
    if (!$product) $product = wc_get_product(get_the_ID());
    if (!$product) return '';

    $cat_ids = wc_get_product_term_ids($product->get_id(), 'product_cat');
    if (empty($cat_ids)) return '';

    $args = [
        'post_type'      => 'product',
        'posts_per_page' => 4,
        'post__not_in'   => [$product->get_id()],
        'tax_query'      => [[
            'taxonomy' => 'product_cat',
            'field'    => 'term_id',
            'terms'    => $cat_ids,
        ]],
    ];

    $query = new WP_Query($args);
    if (!$query->have_posts()) return '<p>Không có sản phẩm liên quan.</p>';

    $html = '
    <style>
        .related-list { list-style: none; padding: 0; margin: 0; }
        .related-list li {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 0;
            border-bottom: none;
        }
        .related-list li:last-child { border-bottom: none; }
        .related-list img {
            width: 80px;
            height: 80px;
            object-fit: cover;
            border-radius: 4px;
            flex-shrink: 0;
        }
        .related-list .info { flex: 1; }
        .related-list .info a {
            font-family: "Pathway Extreme", sans-serif;
            font-weight: 500;
            font-size: 15px;
            text-decoration: none;
            color: inherit;
            transition: color 0.4s ease;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }
        .related-list .info a:hover { color: #4dade1; }
        .related-list .price {
            display: block;
            margin-top: 4px;
            font-size: 13px;
            color: #888;
        }
		.related-list .meta {
    display: flex;
    align-items: center;
    gap: 4px;
    font-size: 12px;
    color: #888;
    margin-bottom: 4px;
}
.related-list .meta svg {
    flex-shrink: 0;
}
    </style>
    <ul class="related-list">';

    while ($query->have_posts()) {
        $query->the_post();
        $p = wc_get_product(get_the_ID());
        $html .= '
        <li>
            <a href="' . get_permalink() . '">
                ' . get_the_post_thumbnail(get_the_ID(), 'thumbnail') . '
            </a>
            <div class="info">
    <span class="meta">
        <svg xmlns="http://www.w3.org/2000/svg" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
            <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
        </svg>
        ' . get_the_date('M j, Y', get_the_ID()) . '
    </span>
    <a href="' . get_permalink() . '">' . get_the_title() . '</a>
    <span class="price">' . $p->get_price_html() . '</span>
</div>
        </li>';
    }
    wp_reset_postdata();

    $html .= '</ul>';
    return $html;
});

add_shortcode('custom_breadcrumb', function() {
    $term = get_queried_object();

    if (empty($term) || !isset($term->name)) {
        $term = get_term_by('slug', get_query_var('product_cat'), 'product_cat');
    }

    if (!$term || is_wp_error($term)) return '';

    return '
    <style>
        .custom-breadcrumb {
            font-family: "Pathway Extreme", sans-serif;
            font-size: 15px;
			font-weight: 500;
            color: #000;
        }
        .custom-breadcrumb a {
            text-decoration: none;
            color: #000;
            transition: color 0.4s ease;
        }
        .custom-breadcrumb a:hover { color: #4dade1; }
        .custom-breadcrumb .separator { margin: 0 8px; }
        .custom-breadcrumb .current { color: #4dade1; }
		.custom-breadcrumb .separator {
    margin: 0 8px;
    color: #4dade1;
}
    </style>
    <nav class="custom-breadcrumb">
        <a href="' . esc_url(home_url("/")) . '">Home</a>
        <span class="separator">|</span>
        <span class="current">' . esc_html($term->name) . '</span>
    </nav>';
});

// Tạo shortcode tự động đếm số lượng SẢN PHẨM (Product) theo chuyên mục WooCommerce
add_shortcode('tsunami_product_cat_count', function($atts) {
    $a = shortcode_atts( array(
        'slug' => '',
    ), $atts );
    
    // Tìm danh mục dựa trên slug truyền vào của danh mục sản phẩm WooCommerce (product_cat)
    $term = get_term_by('slug', $a['slug'], 'product_cat');
    
    // Nếu tồn tại danh mục thì trả về số lượng sản phẩm kèm chữ Reviews, không thì trả về 0 Reviews
    if ($term) {
        return $term->count . ' Reviews';
    }
    
    return '0 Reviews';
});

// Shortcode lấy chính xác đường dẫn ảnh đại diện gốc (kích thước full)
add_shortcode('tsunami_hover_url', function() {
    $img_url = get_the_post_thumbnail_url(get_the_ID(), 'full');
    // Nếu bài viết không có ảnh, trả về một ảnh mặc định rỗng
    return $img_url ? $img_url : '';
});

add_filter( 'hello_elementor_page_title', 'hello_elementor_check_hide_title' );

// ── Enqueue pgs-style.css vào <head> trước Elementor (priority 5) ─────────
add_action( 'wp_enqueue_scripts', function() {
    wp_enqueue_style(
        'pgs-style',
        get_template_directory_uri() . '/pgs-style.css',
        array(),
        '1.0.0'
    );
}, 5 );

// ── Shortcode: [post_hover_section] ──────────────────────────────────────
// CSS + JS đã inline trong section-post-hover.php, không cần enqueue file rời
function phs_shortcode( $atts ) {
    $atts = shortcode_atts(
        array( 'posts' => 4, 'cat' => '' ),
        $atts,
        'post_hover_section'
    );
    ob_start();
    $GLOBALS['phs_shortcode_atts'] = $atts;
    get_template_part( 'section-post-hover' );
    unset( $GLOBALS['phs_shortcode_atts'] );
    return ob_get_clean();
}
add_shortcode( 'post_hover_section', 'phs_shortcode' );

// ── Shortcode: [post_grid_section] ───────────────────────────────────────
// CSS load từ pgs-style.css ở trên, PHP template không có <style> nữa
add_shortcode( 'post_grid_section', function( $atts ) {
    $atts = shortcode_atts(
        array( 'posts' => 5, 'cat' => '' ),
        $atts,
        'post_grid_section'
    );
    ob_start();
    $GLOBALS['pgs_shortcode_atts'] = $atts;
    get_template_part( 'section-post-grid' );
    unset( $GLOBALS['pgs_shortcode_atts'] );
    return ob_get_clean();
} );

// Defer tất cả JS (trừ jQuery)
function defer_scripts( $tag, $handle ) {
    if ( is_admin() ) return $tag;
    if ( strpos( $tag, 'jquery' ) !== false ) return $tag;
    return str_replace( ' src', ' defer src', $tag );
}
add_filter( 'script_loader_tag', 'defer_scripts', 10, 2 );

function preload_critical_css() {
    echo '<link rel="preload" href="' . get_stylesheet_uri() . '" as="style">';
}
add_action( 'wp_head', 'preload_critical_css', 1 );

function preload_google_fonts() {
    echo '<link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>';
}
add_action( 'wp_head', 'preload_google_fonts', 1 );

function search_only_products( $query ) {
    if ( ! is_admin() && $query->is_main_query() && $query->is_search() ) {
        $query->set( 'post_type', array( 'product' ) );
        $query->set( 's', get_search_query() );
    }
}
add_action( 'pre_get_posts', 'search_only_products' );

// Cho phép SVG upload
function allow_svg_upload($mimes) {
    $mimes['svg'] = 'image/svg+xml';
    $mimes['svgz'] = 'image/svg+xml';
    return $mimes;
}
add_filter('upload_mimes', 'allow_svg_upload');

// Bỏ qua kiểm tra file type thực
function fix_svg_mime_type($data, $file, $filename, $mimes) {
    $ext = pathinfo($filename, PATHINFO_EXTENSION);
    if ($ext === 'svg' || $ext === 'svgz') {
        $data['type'] = 'image/svg+xml';
        $data['ext']  = $ext;
    }
    return $data;
}
add_filter('wp_check_filetype_and_ext', 'fix_svg_mime_type', 10, 4);

/**
 * BC:
 * In v2.7.0 the theme removed the `hello_elementor_body_open()` from `header.php` replacing it with `wp_body_open()`.
 * The following code prevents fatal errors in child themes that still use this function.
 */
if ( ! function_exists( 'hello_elementor_body_open' ) ) {
	function hello_elementor_body_open() {
		wp_body_open();
	}
}

require HELLO_THEME_PATH . '/theme.php';

HelloTheme\Theme::instance();
