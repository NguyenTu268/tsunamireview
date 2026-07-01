<?php
/**
 * Register custom style.
 */

if ( ! function_exists( 'puva_custom_style' ) ) {
    function puva_custom_style(){
        
        $custom_style ='';
        global $puva_opt;

        if( isset( $puva_opt['primary_color'] ) ):
            $primary_color              = $puva_opt['primary_color'];
            $nav_active_color           = $puva_opt['nav_active_color'];
            $nav_hover_color            = $puva_opt['nav_hover_color'];
            $nav_item_color             = $puva_opt['nav_item_color'];
            $header_bg                  = $puva_opt['header_bg'];
            $footer_bg                  = $puva_opt['footer_bg'];
            $footer_bottom_bg           = $puva_opt['footer_bottom_bg'];
            $footer_title_color         = $puva_opt['footer_title_color'];
            $footer_meta_color          = $puva_opt['footer_meta_color'];
            
            $preloader_bg               = $puva_opt['preloader_bgcolor'];
            $preloader_imgbg            = $puva_opt['preloader_imgbgcolor'];
            $preloader_circle1          = $puva_opt['preloader_circle1'];
            $preloader_circle2          = $puva_opt['preloader_circle2'];
            $preloader_circle3          = $puva_opt['preloader_circle3'];
            $preloader_color            = $puva_opt['preloader_color'];
        else:   
            $primary_color              = '#473bf0';
            $nav_active_color           = '#473bf0';
            $nav_hover_color            = '#473bf0';
            $nav_item_color             = '#161c2d';
            $header_bg                  = '#ffffff';
            $footer_bg                  = '#161c2d';
            $footer_bottom_bg           = '#121625';
            $footer_title_color         = '#ffffff';
            $footer_meta_color          = '#a0aec0';
            
            $preloader_bg               = '#ffffff';
            $preloader_imgbg            = '#ffffff';
            $preloader_circle1          = '#16a085';
            $preloader_circle2          = '#e74c3c';
            $preloader_circle3          = '#f9c922';
            $preloader_color            = '#000000';
        endif;

        $custom_style .='
        .wp-block-button .wp-block-button__link,.has-cyan-bluish-gray-background-color.has-cyan-bluish-gray-background-color, .page-links .current, .page-links .post-page-numbers:hover, .post-password-form input[type="submit"], .comment-navigation .nav-links .nav-previous a:hover, .comment-navigation .nav-links .nav-next a:hover, .blog-sidebar .widget ul li::before, #comments .comment-list .comment-body .reply a:hover, .comment-respond .form-submit input, .blog-sidebar .tagcloud a:hover, .blog-sidebar .tagcloud a:focus, .pages-links .post-page-numbers.current, .pages-links .post-page-numbers:hover, .pages-links .post-page-numbers:focus, .pagination-area .page-numbers.current, .pagination-area .page-numbers:hover, .pagination-area .page-numbers:focus, .single-footer-widget h3::before, .blog-sidebar .widget_search form button, .blog-sidebar .widget .widget-title::before, .comments-title::before, .comment-respond .comment-reply-title::before, .search-form .search-submit, .post-tag-media ul li a:hover, .single-footer-widget ul li::before { background-color: '.esc_attr($primary_color).';}

        .wp-block-file .wp-block-file__button, .wp-block-tag-cloud a:hover, .wp-block-tag-cloud a:focus, .wp-block-search button { background-color: '.esc_attr($primary_color).' !important; }

        .sticky .post-content .title::before, .blog-details .blog-details-content code, .blog-details .blog-details-content ul a, .blog-details .blog-details-content .category li a:hover, .entry-meta li a:hover, .blog-details .blog-details-content ul.entry-meta li a:hover, #comments .comment-list .comment-body a, .wp-block-image figcaption a, .blog-details .blog-details-content p a, .blog-details .blog-details-content ol a, .wp-block-file a, table th a, .blog-details .blog-details-content kbd, .wp-caption .wp-caption-text a, .comments-area .comment-content code, .comments-area .comment-content kbd, table td a, table td a:hover, .blog-sidebar .widget ul li a:hover, .page-main-content .entry-content a, .page-main-content kbd, .page-main-content code, .learn-more-btn i, .learn-more-btn:hover, .single-blog-post .post-content .entry-meta li a:hover, .entry-meta li a:hover, .entry-meta li i, .wpcf7-list-item-label a, .sticky .learn-more-btn, a:hover, .post-tag-media ul li a { color: '.esc_attr($primary_color).'; }

        .sticky .post-content .entry-meta li a:hover, .is-style-outline .wp-block-button__link, .blog-details .blog-meta ul li a:hover, .blog-details .blog-meta ul li a:hover, table th a:hover { color: '.esc_attr($primary_color).' !important; }

        a:hover, .puva-nav .navbar .navbar-search-box label, .puva-nav .navbar .others-option .option-item span i, .puva-nav .navbar .others-option .option-item span:hover, .puva-nav .navbar .others-option .option-item .cart-btn, .puva-nav .navbar .others-option .option-item .search-box, .puva-nav .navbar .others-option .option-item .side-menu-btn, .navbar-top-area .top-logo .navbar-search-box label, .navbar-top-area .top-others-option .others-option .option-item span i, .navbar-top-area .top-others-option .others-option .option-item span:hover, .navbar-top-area .top-others-option .others-option .option-item .default-btn, .others-option-for-responsive .option-inner .others-option .option-item span i, .others-option-for-responsive .option-inner .others-option .option-item span:hover, .others-option-for-responsive .option-inner .others-option .option-item .default-btn, .others-option-for-responsive .option-inner .others-option .option-item .navbar-search-box label, .others-option-for-responsive .option-inner .others-option .option-item .cart-btn, .others-option-for-responsive .option-inner .others-option .option-item .search-box, .others-option-for-responsive .option-inner .others-option .option-item .side-menu-btn,   .puva-responsive-nav .puva-responsive-menu.mean-container .mean-nav ul li a.active, .puva-responsive-nav .others-option .option-item span i, .puva-responsive-nav .others-option .option-item span:hover, .puva-responsive-nav .others-option .option-item .default-btn, .puva-responsive-nav .others-option .option-item .cart-btn, .puva-responsive-nav .others-option .option-item .search-box, .puva-responsive-nav .others-option .option-item .side-menu-btn, .puva-responsive-nav .navbar-search-box label, .single-banner-box .content .category, .single-banner-box .content .meta li a:hover, .banner-item-list .banner-item .content .category, .banner-item-list .banner-item .content .meta li a:hover, .banner-wrapper-item-list .widget-review-box .content .category, .banner-wrapper-item-list .widget-review-box .content .meta li a:hover, .about-content p a, .review-thumbnail-box .content .category, .review-thumbnail-box .content .meta li a:hover, .single-products-review-box .content .category, .single-products-review-box .content .meta li a:hover, .single-products-review-item .content .category, .single-products-review-item .content .meta li a:hover, .products-review-box .content .category, .products-review-box .content .meta li a:hover, .products-review-item .content .category, .products-review-item .content .meta li a:hover, .single-latest-reviews-box .content .category, .single-latest-reviews-box .content .meta li a:hover, .products-reviews-list .widget-review-box .content .category, .products-reviews-list .widget-review-box .content .meta li a:hover, .article-details-desc .article-content .entry-meta ul li a:hover, .article-details-desc .article-content h3 a, .article-details-desc .article-content p a, .article-details-desc .article-content .features-list li i, .video-review-area .section-title .link-btn:hover, .review-video-box .video-btn, .review-video-box .content .meta li a:hover, .single-video-review-box .image .video-btn, .single-video-review-box .content .category, .single-video-review-box .content h3 a:hover, .single-video-review-box .content .meta li a:hover, .page-widget-area .widget_search form button, .page-widget-area .widget_puva_posts_thumb .item .info .meta li a:hover, .page-widget-area .widget_latest_review .item .info .meta li a:hover, .page-widget-area .widget_latest_review .thumbnail-item .content .meta li a:hover, .puva-grid-sorting .ordering .nice-select .list .option::before, .subscribe-inner-area .content .newsletter-form button:hover, .single-team-member .member-content span, .submit-review-form .info-box a, .submit-review-form form .form-group .nice-select, .submit-review-form form .form-group .nice-select .list .option::before, .submit-review-form form .form-group .dropzone button::before, .page-title-content ul li, .page-title-content ul li a:hover, .author-desc .user-profile .title .sub-title, .user-contact-info .user-contact li a i, .user-contact-info .user-contact li a:hover, .user-contact-info .social-profiles li a i, .coming-soon-content form .form-group .label-title, .contact-info-box .icon, .single-footer-widget .widget-review-box .content .category, .single-footer-widget .widget-review-box .content h3 a:hover, .single-footer-widget .widget-review-box .content .meta li a:hover, .single-footer-widget .helpful-links li a:hover, .loginRegisterModal .modal-dialog .modal-content .tab-content .puva-login .dont-account a, .loginRegisterModal .modal-dialog .modal-content .tab-content .puva-register .already-account a, .sidebarModal.modal .modal-body .social-list li span, .all-single-video-box .image .video-btn, .all-single-video-box .content .category, .all-single-video-box .content .meta li a:hover, .fullwidth-article-image .content .category { color: '.esc_attr($primary_color).'; }

        .section-title .link-btn::before, .default-btn::before, .puva-nav .navbar .others-option .option-item span::before, .puva-nav .navbar .others-option .option-item .default-btn, .navbar-top-area .top-others-option .others-option .option-item span::before, .navbar-top-area .top-others-option .others-option .option-item .default-btn:hover, .others-option-for-responsive .dot-menu:hover .inner .circle, .others-option-for-responsive .option-inner .others-option .option-item span::before, .others-option-for-responsive .option-inner .others-option .option-item .default-btn:hover,   .puva-responsive-nav .others-option .option-item span::before, .puva-responsive-nav .others-option .option-item .default-btn:hover, .search-overlay .search-overlay-close:hover .search-overlay-close-line, .search-overlay .search-overlay-form form button, .banner-area, .banner-wrapper-inner, .products-review-area.bg-main-color, .article-details-desc .article-image-slides.owl-theme .owl-nav [class*=owl-]:hover, .review-video-box .video-btn:hover, .single-video-review-box .image .video-btn:hover, .page-widget-area .widget .widget-title::before, .page-widget-area .widget_search form button:hover, .page-widget-area .widget_socials_link ul li a i, .page-widget-area .widget_buy_now .content .buy-now-btn:hover, .page-widget-area .tagcloud a:hover, .single-categories-item, .categories-slides.owl-theme .owl-nav [class*=owl-]:hover, .single-members-box .socials-links li a:hover, .single-team-member .member-image .social li a i, .membership-levels-table .table thead th, .membership-levels-table .table tbody tr td .select-btn:hover, .pagination-area .page-numbers:hover, .pagination-area .page-numbers.current, .page-title-area.bg-main-color, .coming-soon-content form .form-group .label-title::before, .contact-info-box:hover .icon, .single-footer-widget .download-app .btn-box .play-store-btn:hover, .single-footer-widget .download-app .btn-box .apple-store-btn:hover, .footer-bottom-area .socials-links li a:hover, .go-top, .loginRegisterModal .modal-dialog .modal-content .nav-tabs .nav-item .nav-link::before, .loginRegisterModal .modal-dialog .modal-content .tab-content .puva-login form button, .login-form-widget .puva-login form button, .loginRegisterModal .modal-dialog .modal-content .tab-content .puva-register form button, .sidebarModal.modal .modal-body .instagram-list .box::before, .all-single-video-box .image .video-btn:hover, .review-read-more::before, .user-posts-table .table thead th, .user-posts-table .table tbody tr td .select-btn:hover, .submit-review-form .btn-primary, .sidebar-buttons li.active a { background-color: '.esc_attr($primary_color).';}

        .puva-grid-sorting .ordering .nice-select .list .option:hover, .puva-grid-sorting .ordering .nice-select .list .option.selected:hover, .submit-review-form form .form-group .nice-select .list .option:hover, .submit-review-form form .form-group .nice-select .list .option.selected:hover { background-color: '.esc_attr($primary_color).' !important; }

        .puva-nav .navbar .others-option .option-item .default-btn, .navbar-top-area .top-others-option .others-option .option-item .default-btn, .others-option-for-responsive .option-inner .others-option .option-item .default-btn, .puva-responsive-nav .others-option .option-item .default-btn, .banner-item-list .banner-item:hover, .review-thumbnail-box:hover, .single-products-review-box:hover, .single-products-review-item:hover, .products-review-box .image:hover, .single-latest-reviews-box:hover .image, .article-details-desc .article-image-slides.owl-theme .owl-nav [class*=owl-]:hover, .review-video-box:hover, .page-widget-area .widget_socials_link ul li a:hover, .page-widget-area .widget_latest_review .thumbnail-item:hover, .single-categories-box:hover, .puva-grid-sorting .ordering .nice-select:hover, .submit-review-form form .form-group .nice-select:after, .submit-review-form form .form-group .dropzone:hover, .all-single-video-box:hover .image { border-color: '.esc_attr($primary_color).'; }

        .single-banner-box, .products-review-item, .single-blog-post {
            border-bottom: 3px solid '.esc_attr($primary_color).';
        }

        .puva-nav .navbar .navbar-nav .nav-item .dropdown-menu {
            border-top: 3px solid '.esc_attr($primary_color).';
        }

        .section-title, .page-title-content h2, .page-title-content h1, .page-title-content h3, .page-title-content h4, .page-title-content h5, .page-title-content h6 {
            border-left: 3px solid '.esc_attr($primary_color).';
        }
        
        .puva-nav .navbar .navbar-nav .nav-item.active a, .puva-nav .navbar .navbar-nav .nav-item .dropdown-menu li.active a, .puva-nav .navbar .navbar-nav .nav-item .dropdown-menu li .dropdown-menu li.active a { color: '.esc_attr($nav_active_color).'; }

        .puva-nav .navbar .navbar-nav .nav-item .dropdown-menu li a:hover, .puva-nav .navbar .navbar-nav .nav-item .dropdown-menu li .dropdown-menu li a:hover, .puva-nav .navbar .navbar-nav .nav-item .dropdown-menu li a:hover, .puva-nav .navbar .navbar-nav .nav-item .dropdown-menu li .dropdown-menu li a:hover, .puva-nav .navbar .navbar-nav .nav-item a:focus, .puva-nav .navbar .navbar-nav .nav-item .dropdown-menu li a:focus, .puva-nav .navbar .navbar-nav .nav-item .dropdown-menu li .dropdown-menu li a:focus, .puva-nav .navbar .navbar-nav .nav-item .dropdown-menu li .dropdown-menu li .dropdown-menu li a:focus, .puva-nav .navbar .navbar-nav .nav-item .dropdown-menu li .dropdown-menu li .dropdown-menu li .dropdown-menu li a:focus, .main-navbar .navbar .navbar-nav .nav-item .dropdown-menu li .dropdown-menu li .dropdown-menu li .dropdown-menu li .dropdown-menu li a:focus, .puva-nav .navbar .navbar-nav .nav-item .dropdown-menu li .dropdown-menu li .dropdown-menu li .dropdown-menu li .dropdown-menu li .dropdown-menu li a:focus, .puva-nav .navbar .navbar-nav .nav-item .dropdown-menu li .dropdown-menu li .dropdown-menu li .dropdown-menu li .dropdown-menu li .dropdown-menu li .dropdown-menu li a:focus, .puva-nav .navbar .navbar-nav .nav-item:hover a { color: '.esc_attr($nav_hover_color).'; }

        .puva-nav .navbar .navbar-nav .nav-item a { color: '.esc_attr( $nav_item_color  ).'; }

        .navbar-area { background-color: '.esc_attr($header_bg).'; }

        .footer-area { background-color: '.esc_attr($footer_bg).'; }
        .copyright-area { background-color: '.esc_attr($footer_bottom_bg).'; }

        .single-footer-widget h3, .single-footer-widget.widget_puva_posts_thumbs .item .info .title a, .single-footer-widget .helpful-links li a, .footer-logo .main-title, .footer-bottom-area .socials-links li span { color: '.esc_attr($footer_title_color).'; }

        .single-footer-widget.widget_puva_posts_thumbs .item .info time { color: '.esc_attr($footer_meta_color).'; }

        .loader {
            border: 3px solid transparent;
            border-top-color: '.esc_attr($preloader_circle1).';
            -webkit-animation: spin 1.7s linear infinite;
            animation: spin 1.7s linear infinite;
        }
        .loader:before {
            border: 3px solid transparent;
            border-top-color: '.esc_attr($preloader_circle2).';
            -webkit-animation: spin-reverse .6s linear infinite;
            animation: spin-reverse .6s linear infinite;
        }
        .loader:after {
            border: 3px solid transparent;
            border-top-color: '.esc_attr($preloader_circle3).';
            -webkit-animation: spin 1s linear infinite;
            animation: spin 1s linear infinite;
        }
        .loader-wrapper { background-color: '.esc_attr($preloader_bg).'; }

        .loader-wrapper p { color: '.esc_attr($preloader_color).'; }


        .single-products .sale-btn, .single-products .products-image ul li a:hover, .productsQuickView .modal-dialog .modal-content .products-content form button, .productsQuickView .modal-dialog .modal-content button.close:hover, .productsQuickView .modal-dialog .modal-content button.close:hover, .woocommerce ul.products li.product:hover .add-to-cart-btn, .shop-sidebar .widget_product_search form button, .shop-sidebar a.button, .shop-sidebar .woocommerce-widget-layered-nav-dropdown__submit, .shop-sidebar .woocommerce button.button, .woocommerce .widget_price_filter .ui-slider .ui-slider-range, .woocommerce .widget_price_filter .ui-slider .ui-slider-handle, .woocommerce #respond input#submit.alt, .woocommerce a.button.alt, .woocommerce button.button.alt, .woocommerce input.button.alt, .products_details div.product .woocommerce-tabs .panel #respond input#submit, .products_details div.product .product_title::before, .woocommerce #respond input#submit.alt.disabled, .woocommerce #respond input#submit.alt.disabled:hover, .woocommerce #respond input#submit.alt:disabled, .woocommerce #respond input#submit.alt:disabled:hover, .woocommerce #respond input#submit.alt:disabled[disabled], .woocommerce #respond input#submit.alt:disabled[disabled]:hover, .woocommerce a.button.alt.disabled, .woocommerce a.button.alt.disabled:hover, .woocommerce a.button.alt:disabled, .woocommerce a.button.alt:disabled:hover, .woocommerce a.button.alt:disabled[disabled], .woocommerce a.button.alt:disabled[disabled]:hover, .woocommerce button.button.alt.disabled, .woocommerce button.button.alt.disabled:hover, .woocommerce button.button.alt:disabled, .woocommerce button.button.alt:disabled:hover, .woocommerce button.button.alt:disabled[disabled], .woocommerce button.button.alt:disabled[disabled]:hover, .woocommerce input.button.alt.disabled, .woocommerce input.button.alt.disabled:hover, .woocommerce input.button.alt:disabled, .woocommerce input.button.alt:disabled:hover, .woocommerce input.button.alt:disabled[disabled], .woocommerce input.button.alt:disabled[disabled]:hover, .btn-primary:hover, .woocommerce #respond input#submit, .woocommerce a.button, .woocommerce button.button, .woocommerce input.button, .woocommerce .woocommerce-MyAccount-navigation ul .is-active a, .woocommerce .woocommerce-MyAccount-navigation ul li a:hover, .products_details div.product span.sale-btn, .shop-sidebar .tagcloud a:focus, .shop-sidebar .widget_search form button, .shop-sidebar .widget .widget-title::before, .shop-sidebar .widget ul li::before, .shop-sidebar .tagcloud a:hover, .shop-sidebar .tagcloud a:focus, .billing-details .title::before, .order-details .title::before { background-color: '.esc_attr($primary_color).'; }

        .btn-primary, .btn-primary.disabled, .btn-primary:disabled { background-color: '.esc_attr($primary_color).'; }

        .productsQuickView .modal-dialog .modal-content .products-content .product-meta span a:hover, .woocommerce ul.products li.product h3 a:hover, .woocommerce ul.products li.product .add-to-cart-btn, .woocommerce div.product .woocommerce-tabs ul.tabs li.active a, .products_details div.product .woocommerce-tabs ul.tabs li a:hover, .products_details div.product .woocommerce-tabs ul.tabs li.active, .products_details div.product .woocommerce-tabs ul.tabs li.active a:hover, .products_details div.product .product_meta span.posted_in a:hover, .products_details div.product .product_meta span.tagged_as a:hover, .products_details div.product span.price, .cart-table table tbody tr td.product-name a, .woocommerce-message::before, .woocommerce-info::before, .shop-sidebar .widget ul li a:hover, .shop-sidebar .widget_rss .widget-title .rsswidget, .products_details div.product p.price, .products_details div.product span.price { color: '.esc_attr ($primary_color).'; }

        .woocommerce-info, .woocommerce-message { border-top-color: '.esc_attr ($primary_color).'; }
        .shop-sidebar .widget_shopping_cart .cart_list li a:hover, .shop-sidebar ul li a:hover { color: '.esc_attr ($primary_color).' !important; }
        .woocommerce ul.products li.product:hover .add-to-cart-btn, .form-control:focus, .woocommerce .form-control:focus, .shop-sidebar .tagcloud a:hover, .shop-sidebar .tagcloud a:focus { border-color: '.esc_attr ($primary_color).'; }

       ';

       if( puva_rtl() == true ):
            $custom_style .='
            .section-title, .page-title-content h2, .page-title-content h1, .page-title-content h3, .page-title-content h4, .page-title-content h5, .page-title-content h6 {
                border-left: none;
                border-right: 3px solid '.esc_attr($primary_color).';
            }
            ';
        endif;

        // Disable Sticky Header
        if( isset ($puva_opt['disable_sticky_header']) ):
            if( $puva_opt['disable_sticky_header'] == true ):
                $custom_style .='
                .navbar-area.is-sticky {
                    display: none;
                }
                ';
            endif;
        endif;

        // Custom Css
        if( isset($puva_opt['css_code'] ) && !empty($puva_opt['css_code']) ):
            $custom_style .= $puva_opt['css_code'];
        endif;

        if( !is_user_logged_in() ){ 
            $custom_style .=' #wpadminbar {
                display: none;
            }';
        }

        // Pre-loader image
        $is_preloader       = !empty($puva_opt['enable_preloader']) ? $puva_opt['enable_preloader'] : '';
        $preloader_image = isset( $puva_opt['preloader_image']['url'] ) ? $puva_opt['preloader_image']['url'] : get_template_directory_uri() . '/assets/img' .'/status.gif';
        $preloader_style = !empty( $puva_opt['preloader_style'] ) ? $puva_opt['preloader_style'] : 'text';
        if ( $preloader_style == 'image' && $is_preloader == '1' ) {
            $custom_style .= "
            .preloader-img { background-color: ".esc_attr($preloader_imgbg)."; }
            .preloader-img {
                background-image: url(" . esc_url( $preloader_image ) . ");
                background-repeat: no-repeat;
                background-position: center;
            }";
        }


        $actual_link = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http") . "://$_SERVER[HTTP_HOST]$_SERVER[REQUEST_URI]";
        if ( strpos($actual_link, 'themes.envytheme.com/puva') !== false ):
            $custom_style .='
            .puva-responsive-nav .puva-responsive-menu.mean-container .mean-nav ul li li.menu-item-new a::after{
                content: "New";
                position: absolute;
                font-size: 9px;
                line-height: 1;
                color: red;
                background-color: #ff00001f;
                z-index: 1;
                pointer-events: none;
                border-radius: 2px;
                padding: 5px 6px 4.2px;
                margin: 3px 0 0 5px;
                top: 7px;
            }

            .navbar .navbar-nav .nav-item.menu-item-new a::before {
                content: "New";
                position: absolute;
                font-size: 8px;
                line-height: 1;
                color: red;
                background-color: #ff000017;
                z-index: 1;
                pointer-events: none;
                border-radius: 2px;
                padding: 5px 6px 4.2px;
                margin: 3px 0 0 5px;
                right: 11px;
            }';
        endif;


        wp_add_inline_style('puva-main-style', $custom_style);

        // Custom Js
        $custom_script ='';
        if( isset($puva_opt['js_code'] )){
            $custom_script .= $puva_opt['js_code'];
        }
        
        wp_add_inline_script( 'puva-main', $custom_script );
    }
}
add_action( 'wp_enqueue_scripts', 'puva_custom_style' );