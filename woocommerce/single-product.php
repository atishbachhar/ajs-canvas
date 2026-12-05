<?php
/**
 * Single product page.
 *
 * AJS Canvas override of WooCommerce's `templates/single-product.php`. It
 * declares the same hooks as core but renders inside the theme wrapper
 * (see `woocommerce/global/wrapper-start.php`).
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package Ajs_Canvas
 * @version 1.6.4
 */

defined( 'ABSPATH' ) || exit;

get_header( 'shop' );

/**
 * Hook: woocommerce_before_main_content.
 *
 * @hooked woocommerce_output_content_wrapper - 10 (theme wrapper, opening)
 * @hooked WC_Structured_Data::generate_website_data() - 30
 */
do_action( 'woocommerce_before_main_content' );

while ( have_posts() ) :
	the_post();

	wc_get_template_part( 'content', 'single-product' );

endwhile; // End of the loop.

/**
 * Hook: woocommerce_after_main_content.
 *
 * @hooked woocommerce_output_content_wrapper_end - 10 (theme wrapper, closing)
 */
do_action( 'woocommerce_after_main_content' );

get_footer( 'shop' );
