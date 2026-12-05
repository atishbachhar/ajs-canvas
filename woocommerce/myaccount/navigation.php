<?php
/**
 * My Account navigation — AJS Canvas: profile card and icon menu.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 9.3.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$ajs_canvas_user = wp_get_current_user();

do_action( 'woocommerce_before_account_navigation' );
?>

<nav class="woocommerce-MyAccount-navigation ajs-account-nav" aria-label="<?php esc_attr_e( 'Account pages', 'ajs-canvas' ); ?>">
	<div class="ajs-account-nav__profile">
		<?php echo get_avatar( $ajs_canvas_user->ID, 64, '', '', array( 'class' => 'ajs-account-nav__avatar' ) ); ?>
		<div class="ajs-account-nav__who">
			<span class="ajs-account-nav__name"><?php echo esc_html( $ajs_canvas_user->display_name ); ?></span>
			<span class="ajs-account-nav__email"><?php echo esc_html( $ajs_canvas_user->user_email ); ?></span>
		</div>
	</div>
	<ul>
		<?php foreach ( wc_get_account_menu_items() as $endpoint => $label ) : ?>
			<li class="<?php echo wc_get_account_menu_item_classes( $endpoint ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped by WooCommerce. ?>">
				<a href="<?php echo esc_url( wc_get_account_endpoint_url( $endpoint ) ); ?>" <?php echo wc_is_current_account_menu_item( $endpoint ) ? 'aria-current="page"' : ''; ?>>
					<?php echo ajs_canvas_account_icon( $endpoint ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
					<span><?php echo esc_html( $label ); ?></span>
				</a>
			</li>
		<?php endforeach; ?>
	</ul>
</nav>

<?php do_action( 'woocommerce_after_account_navigation' ); ?>
