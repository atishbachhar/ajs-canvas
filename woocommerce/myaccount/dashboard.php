<?php
/**
 * My Account dashboard — AJS Canvas: welcome banner, summary tiles and
 * recent orders. Keeps WooCommerce's dashboard hooks.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 4.4.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$ajs_canvas_orders = wc_get_orders(
	array(
		'customer_id' => get_current_user_id(),
		'limit'       => 3,
		'orderby'     => 'date',
		'order'       => 'DESC',
		'status'      => array_keys( wc_get_order_statuses() ),
	)
);
$ajs_canvas_order_total = (int) wc_get_customer_order_count( get_current_user_id() );
$ajs_canvas_wishlist    = function_exists( 'ajs_canvas_wishlist_enabled' ) && ajs_canvas_wishlist_enabled() && ajs_canvas_wishlist_url();

$ajs_canvas_tiles = array(
	array(
		'icon'  => 'orders',
		'label' => __( 'Orders', 'ajs-canvas' ),
		'value' => (string) $ajs_canvas_order_total,
		'url'   => wc_get_endpoint_url( 'orders' ),
	),
);
if ( $ajs_canvas_wishlist ) {
	$ajs_canvas_tiles[] = array(
		'icon'  => 'wishlist',
		'label' => __( 'Wishlist', 'ajs-canvas' ),
		'value' => (string) ajs_canvas_wishlist_count(),
		'url'   => ajs_canvas_wishlist_url(),
	);
}
$ajs_canvas_tiles[] = array(
	'icon'  => 'edit-address',
	'label' => __( 'Addresses', 'ajs-canvas' ),
	'value' => __( 'Manage', 'ajs-canvas' ),
	'url'   => wc_get_endpoint_url( 'edit-address' ),
);
$ajs_canvas_tiles[] = array(
	'icon'  => 'edit-account',
	'label' => __( 'Account details', 'ajs-canvas' ),
	'value' => __( 'Edit', 'ajs-canvas' ),
	'url'   => wc_get_endpoint_url( 'edit-account' ),
);
?>

<section class="ajs-dash-welcome">
	<div>
		<p class="ajs-dash-welcome__eyebrow"><?php esc_html_e( 'My account', 'ajs-canvas' ); ?></p>
		<h2 class="ajs-dash-welcome__title">
			<?php
			/* translators: %s: customer first name or display name. */
			printf( esc_html__( 'Hello, %s', 'ajs-canvas' ), esc_html( $current_user->first_name ? $current_user->first_name : $current_user->display_name ) );
			?>
		</h2>
		<p class="ajs-dash-welcome__text"><?php esc_html_e( 'Track your orders, manage your addresses and keep your account details up to date.', 'ajs-canvas' ); ?></p>
	</div>
	<a class="ajs-dash-welcome__btn" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>">
		<?php echo ajs_canvas_account_icon( 'shop', 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
		<?php esc_html_e( 'Continue shopping', 'ajs-canvas' ); ?>
	</a>
</section>

<div class="ajs-dash-tiles">
	<?php foreach ( $ajs_canvas_tiles as $ajs_canvas_tile ) : ?>
		<a class="ajs-dash-tile" href="<?php echo esc_url( $ajs_canvas_tile['url'] ); ?>">
			<span class="ajs-dash-tile__icon"><?php echo ajs_canvas_account_icon( $ajs_canvas_tile['icon'], 22 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></span>
			<span class="ajs-dash-tile__value"><?php echo esc_html( $ajs_canvas_tile['value'] ); ?></span>
			<span class="ajs-dash-tile__label"><?php echo esc_html( $ajs_canvas_tile['label'] ); ?></span>
		</a>
	<?php endforeach; ?>
</div>

<section class="ajs-dash-orders">
	<div class="ajs-dash-orders__head">
		<h3><?php esc_html_e( 'Recent orders', 'ajs-canvas' ); ?></h3>
		<?php if ( $ajs_canvas_orders ) : ?>
			<a href="<?php echo esc_url( wc_get_endpoint_url( 'orders' ) ); ?>"><?php esc_html_e( 'View all', 'ajs-canvas' ); ?> <?php echo ajs_canvas_account_icon( 'arrow', 16 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></a>
		<?php endif; ?>
	</div>
	<?php if ( $ajs_canvas_orders ) : ?>
		<ul class="ajs-dash-orders__list">
			<?php foreach ( $ajs_canvas_orders as $ajs_canvas_order ) : ?>
				<li>
					<a href="<?php echo esc_url( $ajs_canvas_order->get_view_order_url() ); ?>">
						<span class="ajs-dash-orders__no">#<?php echo esc_html( $ajs_canvas_order->get_order_number() ); ?></span>
						<span class="ajs-dash-orders__date"><?php echo esc_html( wc_format_datetime( $ajs_canvas_order->get_date_created() ) ); ?></span>
						<span class="ajs-status ajs-status--<?php echo esc_attr( $ajs_canvas_order->get_status() ); ?>"><?php echo esc_html( wc_get_order_status_name( $ajs_canvas_order->get_status() ) ); ?></span>
						<span class="ajs-dash-orders__total"><?php echo wp_kses_post( $ajs_canvas_order->get_formatted_order_total() ); ?></span>
					</a>
				</li>
			<?php endforeach; ?>
		</ul>
	<?php else : ?>
		<div class="ajs-dash-orders__empty">
			<p><?php esc_html_e( 'You have not placed any orders yet.', 'ajs-canvas' ); ?></p>
			<a class="button" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><?php esc_html_e( 'Browse products', 'ajs-canvas' ); ?></a>
		</div>
	<?php endif; ?>
</section>

<?php
	/**
	 * My Account dashboard.
	 *
	 * @since 2.6.0
	 */
	do_action( 'woocommerce_account_dashboard' );

	/**
	 * Deprecated woocommerce_before_my_account action.
	 *
	 * @deprecated 2.6.0
	 */
	do_action( 'woocommerce_before_my_account' );

	/**
	 * Deprecated woocommerce_after_my_account action.
	 *
	 * @deprecated 2.6.0
	 */
	do_action( 'woocommerce_after_my_account' );
