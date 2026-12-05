<?php
/**
 * Shop page made with AJS Builder ("Replace catalog" mode).
 *
 * Used instead of archive-product.php when Customizer → WooCommerce →
 * "Shop page builder content" is set to "Replace catalog". The product list
 * still shows on page 2+, searches and filtered views (see
 * inc/woocommerce-builder.php).
 *
 * @package Ajs_Canvas
 */

defined( 'ABSPATH' ) || exit;

get_header( 'shop' );
?>
<main id="main" class="site-main ajs-main ajs-builder-main site-main--shop-builder">
	<?php echo ajs_canvas_wc_shop_builder_markup(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Rendered and escaped by AJS Builder. ?>
</main>
<?php
get_footer( 'shop' );
