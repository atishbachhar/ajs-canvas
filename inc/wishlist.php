<?php
/**
 * Simple WooCommerce wishlist.
 *
 * - Heart button on product cards and the single product page.
 * - Guests: saved in a cookie. Logged-in users: saved to their account
 *   (a guest list is merged into the account on login).
 * - Wishlist page: the list is added to the chosen page automatically. One is
 *   created automatically and can be changed in Customize → AJS Canvas
 *   Options → WooCommerce.
 *
 * @package Ajs_Canvas
 */

defined( 'ABSPATH' ) || exit;

const AJS_CANVAS_WISHLIST_META   = '_ajs_canvas_wishlist';
const AJS_CANVAS_WISHLIST_COOKIE = 'ajs_wishlist';
const AJS_CANVAS_WISHLIST_MAX    = 100;

/**
 * Is the wishlist enabled (and WooCommerce active)?
 *
 * @return bool
 */
function ajs_canvas_wishlist_enabled() {
	return function_exists( 'wc_get_product' ) && (bool) ajs_canvas_option( 'wishlist_enable', true );
}

/**
 * Clean a list of product IDs.
 *
 * @param mixed $ids Raw IDs.
 * @return int[]
 */
function ajs_canvas_wishlist_clean( $ids ) {
	if ( is_string( $ids ) ) {
		$ids = explode( ',', $ids );
	}
	$ids = array_values( array_unique( array_filter( array_map( 'absint', (array) $ids ) ) ) );
	return array_slice( $ids, 0, AJS_CANVAS_WISHLIST_MAX );
}

/**
 * Product IDs in the current visitor's wishlist.
 *
 * @return int[]
 */
function ajs_canvas_wishlist_ids() {
	if ( is_user_logged_in() ) {
		return ajs_canvas_wishlist_clean( get_user_meta( get_current_user_id(), AJS_CANVAS_WISHLIST_META, true ) );
	}
	$raw = isset( $_COOKIE[ AJS_CANVAS_WISHLIST_COOKIE ] ) ? sanitize_text_field( wp_unslash( $_COOKIE[ AJS_CANVAS_WISHLIST_COOKIE ] ) ) : '';
	return ajs_canvas_wishlist_clean( $raw );
}

/**
 * Save the current visitor's wishlist.
 *
 * @param int[] $ids Product IDs.
 * @return void
 */
function ajs_canvas_wishlist_save( $ids ) {
	$ids = ajs_canvas_wishlist_clean( $ids );
	if ( is_user_logged_in() ) {
		update_user_meta( get_current_user_id(), AJS_CANVAS_WISHLIST_META, $ids );
		return;
	}
	$value = implode( ',', $ids );
	if ( ! headers_sent() ) {
		setcookie( AJS_CANVAS_WISHLIST_COOKIE, $value, time() + ( $ids ? 30 * DAY_IN_SECONDS : -DAY_IN_SECONDS ), COOKIEPATH ? COOKIEPATH : '/', COOKIE_DOMAIN, is_ssl(), true );
	}
	$_COOKIE[ AJS_CANVAS_WISHLIST_COOKIE ] = $value;
}

/**
 * Number of products in the wishlist.
 *
 * @return int
 */
function ajs_canvas_wishlist_count() {
	return count( ajs_canvas_wishlist_ids() );
}

/**
 * Wishlist page ID (creates the page once if none is set).
 *
 * @return int
 */
function ajs_canvas_wishlist_page_id() {
	$id = (int) ajs_canvas_option( 'wishlist_page', 0 );
	if ( $id && 'publish' === get_post_status( $id ) ) {
		return $id;
	}
	$id = (int) get_option( 'ajs_canvas_wishlist_page_id', 0 );
	return ( $id && 'publish' === get_post_status( $id ) ) ? $id : 0;
}

/**
 * Wishlist page URL.
 *
 * @return string
 */
function ajs_canvas_wishlist_url() {
	$id = ajs_canvas_wishlist_page_id();
	return $id ? (string) get_permalink( $id ) : '';
}

/**
 * Create the Wishlist page once (admins only, when none exists).
 *
 * @return void
 */
function ajs_canvas_wishlist_create_page() {
	if ( ! ajs_canvas_wishlist_enabled() || ! current_user_can( 'publish_pages' ) || get_option( 'ajs_canvas_wishlist_page_id' ) ) {
		return;
	}
	$existing = get_posts(
		array(
			'post_type'   => 'page',
			'post_status' => 'publish',
			's'           => '[ajs_wishlist]',
			'numberposts' => 1,
			'fields'      => 'ids',
		)
	);
	$id = $existing ? (int) $existing[0] : (int) wp_insert_post(
		array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => __( 'Wishlist', 'ajs-canvas' ),
			'post_name'    => 'wishlist',
			'post_content' => '',
		)
	);
	update_option( 'ajs_canvas_wishlist_page_id', $id ? $id : -1, false );
}
add_action( 'admin_init', 'ajs_canvas_wishlist_create_page' );

/**
 * Merge a guest wishlist into the account on login.
 *
 * @param string  $login User login.
 * @param WP_User $user  User.
 * @return void
 */
function ajs_canvas_wishlist_merge_on_login( $login, $user ) {
	if ( empty( $_COOKIE[ AJS_CANVAS_WISHLIST_COOKIE ] ) ) {
		return;
	}
	$guest = ajs_canvas_wishlist_clean( sanitize_text_field( wp_unslash( $_COOKIE[ AJS_CANVAS_WISHLIST_COOKIE ] ) ) );
	$saved = ajs_canvas_wishlist_clean( get_user_meta( $user->ID, AJS_CANVAS_WISHLIST_META, true ) );
	update_user_meta( $user->ID, AJS_CANVAS_WISHLIST_META, ajs_canvas_wishlist_clean( array_merge( $saved, $guest ) ) );
	if ( ! headers_sent() ) {
		setcookie( AJS_CANVAS_WISHLIST_COOKIE, '', time() - DAY_IN_SECONDS, COOKIEPATH ? COOKIEPATH : '/', COOKIE_DOMAIN, is_ssl(), true );
	}
}
add_action( 'wp_login', 'ajs_canvas_wishlist_merge_on_login', 10, 2 );

/**
 * Heart button markup.
 *
 * @param int    $product_id Product ID.
 * @param string $context    'card' (icon only) or 'single' (icon + text).
 * @return string
 */
function ajs_canvas_wishlist_button( $product_id, $context = 'card' ) {
	$in    = in_array( (int) $product_id, ajs_canvas_wishlist_ids(), true );
	$add   = __( 'Add to wishlist', 'ajs-canvas' );
	$added = __( 'In your wishlist', 'ajs-canvas' );
	return sprintf(
		'<button type="button" class="ajs-wishlist-btn ajs-wishlist-btn--%1$s%2$s" data-product="%3$d" data-label-add="%4$s" data-label-added="%5$s" aria-pressed="%6$s" aria-label="%7$s" title="%7$s">'
		. '<svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true" focusable="false"><path d="M12 20.5s-7.5-4.6-9.3-9.2C1.4 8 3.4 4.5 6.9 4.5c2 0 3.6 1.1 5.1 3 1.5-1.9 3.1-3 5.1-3 3.5 0 5.5 3.5 4.2 6.8-1.8 4.6-9.3 9.2-9.3 9.2z"/></svg>'
		. '%8$s</button>',
		esc_attr( $context ),
		$in ? ' is-active' : '',
		(int) $product_id,
		esc_attr( $add ),
		esc_attr( $added ),
		$in ? 'true' : 'false',
		esc_attr( $in ? $added : $add ),
		'single' === $context ? '<span class="ajs-wishlist-btn__text">' . esc_html( $in ? $added : $add ) . '</span>' : ''
	);
}

/**
 * Heart on product cards (top-right corner of the card).
 *
 * @return void
 */
function ajs_canvas_wishlist_loop_button() {
	global $product;
	if ( ajs_canvas_wishlist_enabled() && $product instanceof WC_Product ) {
		echo ajs_canvas_wishlist_button( $product->get_id(), 'card' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the builder.
	}
}
add_action( 'woocommerce_before_shop_loop_item', 'ajs_canvas_wishlist_loop_button', 5 );

/**
 * Button on the single product page, below Add to cart.
 *
 * @return void
 */
function ajs_canvas_wishlist_single_button() {
	global $product;
	if ( ajs_canvas_wishlist_enabled() && $product instanceof WC_Product ) {
		echo '<div class="ajs-wishlist-single">' . ajs_canvas_wishlist_button( $product->get_id(), 'single' ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in the builder.
	}
}
add_action( 'woocommerce_single_product_summary', 'ajs_canvas_wishlist_single_button', 31 );

/**
 * AJAX: add / remove a product.
 *
 * @return void
 */
function ajs_canvas_wishlist_ajax_toggle() {
	check_ajax_referer( 'ajs_wishlist', 'nonce' );
	$product_id = isset( $_POST['product'] ) ? absint( $_POST['product'] ) : 0;
	$product    = $product_id ? wc_get_product( $product_id ) : null;
	if ( ! $product || ! ajs_canvas_wishlist_enabled() ) {
		wp_send_json_error( array( 'message' => __( 'Product not found.', 'ajs-canvas' ) ), 400 );
	}
	$ids = ajs_canvas_wishlist_ids();
	$in  = in_array( $product_id, $ids, true );
	if ( $in ) {
		$ids = array_diff( $ids, array( $product_id ) );
	} else {
		array_unshift( $ids, $product_id );
	}
	ajs_canvas_wishlist_save( $ids );
	wp_send_json_success(
		array(
			'in'    => ! $in,
			'count' => count( ajs_canvas_wishlist_clean( $ids ) ),
		)
	);
}
add_action( 'wp_ajax_ajs_wishlist_toggle', 'ajs_canvas_wishlist_ajax_toggle' );
add_action( 'wp_ajax_nopriv_ajs_wishlist_toggle', 'ajs_canvas_wishlist_ajax_toggle' );

/**
 * Wishlist markup (product grid, or an empty-state message).
 *
 * Shown on the wishlist page by ajs_canvas_wishlist_content(). Plugins can
 * print it anywhere; AJS Builder uses it for its [ajs_wishlist] shortcode.
 *
 * @return string
 */
function ajs_canvas_wishlist_markup() {
	if ( ! ajs_canvas_wishlist_enabled() ) {
		return '';
	}
	$ids = array_values(
		array_filter(
			ajs_canvas_wishlist_ids(),
			static function ( $id ) {
				$p = wc_get_product( $id );
				return $p && $p->is_visible();
			}
		)
	);
	$shop = wc_get_page_permalink( 'shop' );
	if ( ! $ids ) {
		return '<div class="ajs-wishlist ajs-wishlist--empty">'
			. '<svg viewBox="0 0 24 24" width="48" height="48" aria-hidden="true"><path d="M12 20.5s-7.5-4.6-9.3-9.2C1.4 8 3.4 4.5 6.9 4.5c2 0 3.6 1.1 5.1 3 1.5-1.9 3.1-3 5.1-3 3.5 0 5.5 3.5 4.2 6.8-1.8 4.6-9.3 9.2-9.3 9.2z"/></svg>'
			. '<h2>' . esc_html__( 'Your wishlist is empty', 'ajs-canvas' ) . '</h2>'
			. '<p>' . esc_html__( 'Tap the heart on any product to save it here.', 'ajs-canvas' ) . '</p>'
			. '<a class="button" href="' . esc_url( $shop ) . '">' . esc_html__( 'Browse products', 'ajs-canvas' ) . '</a>'
			. '</div>';
	}
	$columns = function_exists( 'ajs_canvas_wc_shop_columns' ) ? ajs_canvas_wc_shop_columns() : 4;
	return '<div class="ajs-wishlist" data-ajs-wishlist-page>'
		. do_shortcode( '[products ids="' . esc_attr( implode( ',', $ids ) ) . '" orderby="post__in" limit="-1" columns="' . (int) $columns . '" cache="false"]' )
		. '</div>';
}

/**
 * Show the wishlist on the wishlist page.
 *
 * The list goes where the page has the [ajs_wishlist] marker (kept from older
 * versions, and still used by AJS Builder), or after the page text when there
 * is no marker. Skipped when a plugin's [ajs_wishlist] shortcode already
 * printed it.
 *
 * @param string $content Page content.
 * @return string
 */
function ajs_canvas_wishlist_content( $content ) {
	$id = ajs_canvas_wishlist_page_id();
	if ( ! $id || ! is_page( $id ) || ! in_the_loop() || ! is_main_query() || ! ajs_canvas_wishlist_enabled() ) {
		return $content;
	}
	if ( false !== strpos( $content, 'data-ajs-wishlist-page' ) || false !== strpos( $content, 'ajs-wishlist--empty' ) ) {
		return $content;
	}
	$list    = ajs_canvas_wishlist_markup();
	$markers = array( '<p>[ajs_wishlist]</p>', '[ajs_wishlist]' );
	foreach ( $markers as $marker ) {
		if ( false !== strpos( $content, $marker ) ) {
			return str_replace( $marker, $list, $content );
		}
	}
	return $content . $list;
}
add_filter( 'the_content', 'ajs_canvas_wishlist_content', 20 );

/**
 * Never cache the wishlist page (its content is per visitor).
 *
 * @return void
 */
function ajs_canvas_wishlist_nocache() {
	$id = ajs_canvas_wishlist_page_id();
	if ( $id && is_page( $id ) ) {
		nocache_headers();
		if ( ! defined( 'DONOTCACHEPAGE' ) ) {
			define( 'DONOTCACHEPAGE', true );
		}
	}
}
add_action( 'template_redirect', 'ajs_canvas_wishlist_nocache' );

/**
 * Wishlist script and styles.
 *
 * @return void
 */
function ajs_canvas_wishlist_assets() {
	if ( ! ajs_canvas_wishlist_enabled() ) {
		return;
	}
	$css = AJS_CANVAS_DIR . 'assets/css/wishlist.css';
	$js  = AJS_CANVAS_DIR . 'assets/js/wishlist.js';
	wp_enqueue_style( 'ajs-canvas-wishlist', AJS_CANVAS_URI . 'assets/css/wishlist.css', array( 'ajs-canvas' ), AJS_CANVAS_VERSION . '.' . filemtime( $css ) );
	wp_enqueue_script( 'ajs-canvas-wishlist', AJS_CANVAS_URI . 'assets/js/wishlist.js', array(), AJS_CANVAS_VERSION . '.' . filemtime( $js ), true );
	wp_localize_script(
		'ajs-canvas-wishlist',
		'ajsWishlist',
		array(
			'ajaxUrl' => admin_url( 'admin-ajax.php' ),
			'nonce'   => wp_create_nonce( 'ajs_wishlist' ),
			'error'   => __( 'Could not update your wishlist. Please try again.', 'ajs-canvas' ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'ajs_canvas_wishlist_assets', 25 );

/**
 * Customizer: WooCommerce → Wishlist options.
 *
 * @param WP_Customize_Manager $wp_customize Customizer.
 * @return void
 */
function ajs_canvas_wishlist_customize( $wp_customize ) {
	if ( ! $wp_customize->get_section( 'ajs_canvas_woocommerce' ) ) {
		return;
	}
	$wp_customize->add_setting(
		'ajs_canvas_wishlist_enable',
		array(
			'default'           => true,
			'sanitize_callback' => 'wp_validate_boolean',
		)
	);
	$wp_customize->add_control(
		'ajs_canvas_wishlist_enable',
		array(
			'label'       => __( 'Enable wishlist', 'ajs-canvas' ),
			'description' => __( 'Heart button on products, a Wishlist page and the wishlist icon in the mobile bottom bar.', 'ajs-canvas' ),
			'section'     => 'ajs_canvas_woocommerce',
			'type'        => 'checkbox',
			'priority'    => 50,
		)
	);
	$wp_customize->add_setting(
		'ajs_canvas_wishlist_page',
		array(
			'default'           => (int) get_option( 'ajs_canvas_wishlist_page_id', 0 ),
			'sanitize_callback' => 'absint',
		)
	);
	$wp_customize->add_control(
		'ajs_canvas_wishlist_page',
		array(
			'label'       => __( 'Wishlist page', 'ajs-canvas' ),
			'description' => __( 'The wishlist is added to this page automatically, after its text.', 'ajs-canvas' ),
			'section'     => 'ajs_canvas_woocommerce',
			'type'        => 'dropdown-pages',
			'priority'    => 51,
		)
	);
}
add_action( 'customize_register', 'ajs_canvas_wishlist_customize', 20 );
