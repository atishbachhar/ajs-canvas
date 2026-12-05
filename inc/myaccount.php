<?php
/**
 * WooCommerce My Account page design.
 *
 * Styles: assets/css/myaccount.css. Templates: woocommerce/myaccount/
 * navigation.php (profile card + icon menu) and dashboard.php (welcome,
 * summary tiles, recent orders).
 *
 * @package Ajs_Canvas
 */

defined( 'ABSPATH' ) || exit;

/**
 * Line icons for the account menu and dashboard.
 *
 * @param string $name Icon name (usually the endpoint key).
 * @param int    $size Size in px.
 * @return string
 */
function ajs_canvas_account_icon( $name, $size = 20 ) {
	$paths = array(
		'dashboard'       => '<rect x="3" y="3" width="7" height="9" rx="1.5"/><rect x="14" y="3" width="7" height="5" rx="1.5"/><rect x="14" y="12" width="7" height="9" rx="1.5"/><rect x="3" y="16" width="7" height="5" rx="1.5"/>',
		'orders'          => '<path d="M6 2h9l5 5v13a2 2 0 0 1-2 2H6a2 2 0 0 1-2-2V4a2 2 0 0 1 2-2z"/><path d="M14 2v6h6M8 13h8M8 17h5"/>',
		'downloads'       => '<path d="M12 3v12M7 10l5 5 5-5"/><path d="M4 17v2a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2v-2"/>',
		'edit-address'    => '<path d="M12 21s-7-6.2-7-11.5A7 7 0 0 1 19 9.5C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/>',
		'payment-methods' => '<rect x="2.5" y="5" width="19" height="14" rx="2"/><path d="M2.5 10h19M6.5 15h4"/>',
		'edit-account'    => '<circle cx="12" cy="8" r="4"/><path d="M4 20c1.5-3.6 4.5-5.5 8-5.5s6.5 1.9 8 5.5"/>',
		'wishlist'        => '<path d="M12 20.5s-7.5-4.6-9.3-9.2C1.4 8 3.4 4.5 6.9 4.5c2 0 3.6 1.1 5.1 3 1.5-1.9 3.1-3 5.1-3 3.5 0 5.5 3.5 4.2 6.8-1.8 4.6-9.3 9.2-9.3 9.2z"/>',
		'customer-logout' => '<path d="M15 4h3a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2h-3M10 17l5-5-5-5M15 12H3"/>',
		'shop'            => '<path d="M4 7h16l-1.5 12.5a2 2 0 0 1-2 1.5h-9a2 2 0 0 1-2-1.5z"/><path d="M9 7V5a3 3 0 0 1 6 0v2"/>',
		'arrow'           => '<path d="M5 12h14M13 6l6 6-6 6"/>',
		'lock'            => '<rect x="4" y="10" width="16" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/>',
	);
	$p = isset( $paths[ $name ] ) ? $paths[ $name ] : '<circle cx="12" cy="12" r="8"/>';
	return '<svg viewBox="0 0 24 24" width="' . (int) $size . '" height="' . (int) $size . '" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $p . '</svg>';
}

/**
 * Add "Wishlist" to the account menu (links to the wishlist page).
 *
 * @param array $items Menu items.
 * @return array
 */
function ajs_canvas_account_menu_items( $items ) {
	if ( ! function_exists( 'ajs_canvas_wishlist_enabled' ) || ! ajs_canvas_wishlist_enabled() || '' === ajs_canvas_wishlist_url() ) {
		return $items;
	}
	$out = array();
	foreach ( $items as $key => $label ) {
		if ( 'customer-logout' === $key ) {
			$out['wishlist'] = __( 'Wishlist', 'ajs-canvas' );
		}
		$out[ $key ] = $label;
	}
	if ( ! isset( $out['wishlist'] ) ) {
		$out['wishlist'] = __( 'Wishlist', 'ajs-canvas' );
	}
	return $out;
}
add_filter( 'woocommerce_account_menu_items', 'ajs_canvas_account_menu_items', 20 );

/**
 * Point the "Wishlist" menu item at the wishlist page.
 *
 * @param string $url      URL.
 * @param string $endpoint Endpoint.
 * @return string
 */
function ajs_canvas_account_wishlist_url( $url, $endpoint ) {
	if ( 'wishlist' === $endpoint && function_exists( 'ajs_canvas_wishlist_url' ) && ajs_canvas_wishlist_url() ) {
		return ajs_canvas_wishlist_url();
	}
	return $url;
}
add_filter( 'woocommerce_get_endpoint_url', 'ajs_canvas_account_wishlist_url', 10, 2 );

/**
 * Account page assets and body classes.
 *
 * @return void
 */
function ajs_canvas_account_assets() {
	if ( ! function_exists( 'is_account_page' ) || ! is_account_page() ) {
		return;
	}
	$file = AJS_CANVAS_DIR . 'assets/css/myaccount.css';
	wp_enqueue_style( 'ajs-canvas-myaccount', AJS_CANVAS_URI . 'assets/css/myaccount.css', array( 'ajs-canvas' ), AJS_CANVAS_VERSION . '.' . filemtime( $file ) );
}
add_action( 'wp_enqueue_scripts', 'ajs_canvas_account_assets', 30 );

/**
 * Body class: logged in / logged out account page.
 *
 * @param string[] $classes Classes.
 * @return string[]
 */
function ajs_canvas_account_body_class( $classes ) {
	if ( function_exists( 'is_account_page' ) && is_account_page() ) {
		$classes[] = is_user_logged_in() ? 'ajs-account--in' : 'ajs-account--out';
	}
	return $classes;
}
add_filter( 'body_class', 'ajs_canvas_account_body_class' );

/**
 * Intro above the login / register forms.
 *
 * @return void
 */
function ajs_canvas_account_login_intro() {
	if ( is_user_logged_in() ) {
		return;
	}
	?>
	<div class="ajs-account-intro">
		<span class="ajs-account-intro__icon"><?php echo ajs_canvas_account_icon( 'lock', 26 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?></span>
		<h2 class="ajs-account-intro__title"><?php esc_html_e( 'Welcome back', 'ajs-canvas' ); ?></h2>
		<p class="ajs-account-intro__text"><?php esc_html_e( 'Sign in to track orders, save addresses and manage your wishlist.', 'ajs-canvas' ); ?></p>
	</div>
	<?php
}
add_action( 'woocommerce_before_customer_login_form', 'ajs_canvas_account_login_intro', 5 );
