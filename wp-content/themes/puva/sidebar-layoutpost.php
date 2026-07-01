<?php
/**
 * The sidebar containing the main widget area
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package Puva
 */

if ( ! is_active_sidebar( 'postlayout-sidebar' ) ) {
	return;
}
?>
<div class="col-lg-4 col-md-12">
    <aside class="blog-sidebar widget-area">
        <?php dynamic_sidebar( 'postlayout-sidebar' ); ?>
    </aside>
</div>

