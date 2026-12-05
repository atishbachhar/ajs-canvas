<?php
/**
 * WooCommerce content wrapper — opening.
 *
 * Printed on the `woocommerce_before_main_content` hook so product archives and
 * single product pages render inside the AJS Canvas container and breadcrumb
 * trail, while every WooCommerce hook stays in place.
 *
 * @package Ajs_Canvas
 */

defined( 'ABSPATH' ) || exit;
?>
<main id="main" class="site-main site-main--woocommerce">
	<div class="ajs-canvas-container">
		<?php
		if ( function_exists( 'ajs_canvas_breadcrumbs' ) ) {
			ajs_canvas_breadcrumbs();
		}
		?>
