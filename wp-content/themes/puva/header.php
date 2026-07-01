<?php global $puva_opt;
/**
 * The header for our theme
 * @package Puva
 */

?>
<!doctype html>
<?php if( puva_rtl() == true ): ?><html dir="rtl" <?php language_attributes(); ?>>
<?php else: ?><html <?php language_attributes(); ?>><?php endif; ?>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">

	<?php wp_head(); ?>
</head>

<body <?php body_class(); ?>>

	<?php
		if ( function_exists( 'wp_body_open' ) ) {
			wp_body_open();
		}
	?>

	<?php puva_preloader(); ?> <!-- Preloader -->

	<!-- Header -->
	<?php if ( class_exists('ACF') && get_field('choose_navigation_style') == 2 ) {
		get_template_part('template-parts/header/style','2'); 
	} elseif ( class_exists('ACF') && get_field('choose_navigation_style') == 3 ) {
		get_template_part('template-parts/header/style','3'); 
	} elseif ( class_exists('ACF') && get_field('choose_navigation_style') == 4 ) {
		get_template_part('template-parts/header/style','4'); 
	} elseif ( class_exists('ACF') && get_field('choose_navigation_style') == 7 ) {
		get_template_part('template-parts/header/style','5'); 
	} elseif ( class_exists('ACF') && get_field('choose_navigation_style') == 8 ) {
		get_template_part('template-parts/header/style','6'); 
	} elseif ( class_exists('ACF') && get_field('choose_navigation_style') == 9 ) {
		get_template_part('template-parts/header/style','7'); 
	}else {
		get_template_part('template-parts/header/style','1'); 
	} ?>

	<?php puva_modal(); ?><!-- Sidebar Modal -->
	<?php puva_search(); ?><!-- Sidebar Search -->
