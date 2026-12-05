<?php
/**
 * Theme header options: logo size per device, header colours, search and
 * button visibility. Styles live in assets/css/header.css.
 *
 * Settings: Customize → AJS Canvas Options → Header.
 *
 * Desktop: logo, navigation (left / center / right), search icon, button.
 * Tablet & mobile (≤1024px): menu toggle on the left, logo in the middle,
 * button on the right; navigation and search open in a drop-down panel.
 *
 * @package Ajs_Canvas
 */

defined( 'ABSPATH' ) || exit;

/**
 * Header option defaults.
 *
 * @return array
 */
function ajs_canvas_header_defaults() {
	return array(
		'header_logo_width'        => 290,
		'header_logo_width_tablet' => 200,
		'header_logo_width_mobile' => 150,
		'header_height'            => 86,
		'header_bg'                => '#0d2757',
		'header_text'              => '#ffffff',
		'header_hover'             => '#7cc4ff',
		'header_btn_bg'            => '#184aa7',
		'header_btn_text'          => '#ffffff',
		'header_button_show'       => true,
		'header_button_new_tab'    => false,
		'header_button_mobile'     => true,
		'header_search_mobile'     => true,
	);
}

/**
 * Read a header option with its default.
 *
 * @param string $key Option key.
 * @return mixed
 */
function ajs_canvas_header_opt( $key ) {
	$defaults = ajs_canvas_header_defaults();
	return ajs_canvas_option( $key, isset( $defaults[ $key ] ) ? $defaults[ $key ] : '' );
}

/**
 * Print the header call-to-action button.
 *
 * @return void
 */
function ajs_canvas_header_cta() {
	if ( ! ajs_canvas_header_opt( 'header_button_show' ) ) {
		return;
	}
	$text = ajs_canvas_header_button_text();
	if ( '' === $text ) {
		return;
	}
	$url     = ajs_canvas_header_button_url();
	$url     = '' !== $url ? $url : home_url( '/' );
	$new_tab = (bool) ajs_canvas_header_opt( 'header_button_new_tab' );
	$class   = 'site-header__button';
	if ( ! ajs_canvas_header_opt( 'header_button_mobile' ) ) {
		$class .= ' site-header__button--desktop';
	}
	printf(
		'<a class="%1$s" href="%2$s"%3$s>%4$s</a>',
		esc_attr( $class ),
		esc_url( $url ),
		$new_tab ? ' target="_blank" rel="noopener"' : '',
		esc_html( $text )
	);
}

/**
 * Header settings as CSS variables on the header element.
 *
 * @return void
 */
function ajs_canvas_header_assets() {
	if ( ajs_canvas_mobile_bar_enabled() ) {
		wp_enqueue_style( 'ajs-canvas-mobile-bar', AJS_CANVAS_URI . 'assets/css/mobile-bar.css', array( 'ajs-canvas' ), AJS_CANVAS_VERSION . '.' . filemtime( AJS_CANVAS_DIR . 'assets/css/mobile-bar.css' ) );
	}

	// A builder header template replaces the theme header, so its CSS is unused.
	if ( ajs_canvas_builder_replaces_header() ) {
		return;
	}

	wp_enqueue_style( 'ajs-canvas-header', AJS_CANVAS_URI . 'assets/css/header.css', array( 'ajs-canvas' ), AJS_CANVAS_VERSION . '.' . filemtime( AJS_CANVAS_DIR . 'assets/css/header.css' ) );

	$vars = array(
		'--ajs-logo-w'          => absint( ajs_canvas_header_opt( 'header_logo_width' ) ) . 'px',
		'--ajs-logo-w-tablet'   => absint( ajs_canvas_header_opt( 'header_logo_width_tablet' ) ) . 'px',
		'--ajs-logo-w-mobile'   => absint( ajs_canvas_header_opt( 'header_logo_width_mobile' ) ) . 'px',
		'--ajs-header-h'        => absint( ajs_canvas_header_opt( 'header_height' ) ) . 'px',
		'--ajs-header-bg'       => sanitize_hex_color( ajs_canvas_header_opt( 'header_bg' ) ),
		'--ajs-header-text'     => sanitize_hex_color( ajs_canvas_header_opt( 'header_text' ) ),
		'--ajs-header-hover'    => sanitize_hex_color( ajs_canvas_header_opt( 'header_hover' ) ),
		'--ajs-header-btn-bg'   => sanitize_hex_color( ajs_canvas_header_opt( 'header_btn_bg' ) ),
		'--ajs-header-btn-text' => sanitize_hex_color( ajs_canvas_header_opt( 'header_btn_text' ) ),
	);
	$css = '';
	foreach ( $vars as $name => $value ) {
		if ( $value && '0px' !== $value ) {
			$css .= $name . ':' . $value . ';';
		}
	}
	if ( '' !== $css ) {
		wp_add_inline_style( 'ajs-canvas-header', '.site-header{' . $css . '}' );
	}
}
add_action( 'wp_enqueue_scripts', 'ajs_canvas_header_assets', 15 );

/**
 * Customizer controls (added to the existing Header section).
 *
 * @param WP_Customize_Manager $wp_customize Customizer.
 * @return void
 */
function ajs_canvas_header_customize( $wp_customize ) {
	if ( ! $wp_customize->get_section( 'ajs_canvas_header' ) ) {
		return;
	}
	$d       = ajs_canvas_header_defaults();
	$section = 'ajs_canvas_header';

	// Clearer labels for the existing controls.
	$menu = $wp_customize->get_control( 'ajs_canvas_header_menu_position' );
	if ( $menu ) {
		$menu->label       = __( 'Navigation alignment (desktop)', 'ajs-canvas' );
		$menu->description = __( 'Left: next to the logo. Center: middle of the header. Right: next to the search and button.', 'ajs-canvas' );
		$menu->priority    = 4;
	}
	$search = $wp_customize->get_control( 'ajs_canvas_header_search' );
	if ( $search ) {
		$search->label       = __( 'Show search', 'ajs-canvas' );
		$search->description = __( 'Search icon on desktop.', 'ajs-canvas' );
		$search->priority    = 20;
	}
	foreach ( array( 'ajs_canvas_header_button_text' => 31, 'ajs_canvas_header_button_url' => 32 ) as $id => $priority ) {
		$control = $wp_customize->get_control( $id );
		if ( $control ) {
			$control->priority = $priority;
		}
	}

	$numbers = array(
		'header_logo_width'        => array( __( 'Logo width — desktop (px)', 'ajs-canvas' ), 1, 40, 600 ),
		'header_logo_width_tablet' => array( __( 'Logo width — tablet (px)', 'ajs-canvas' ), 2, 40, 400 ),
		'header_logo_width_mobile' => array( __( 'Logo width — mobile (px)', 'ajs-canvas' ), 3, 40, 300 ),
		'header_height'            => array( __( 'Header height — desktop (px)', 'ajs-canvas' ), 5, 50, 200 ),
	);
	foreach ( $numbers as $key => $n ) {
		$wp_customize->add_setting(
			'ajs_canvas_' . $key,
			array(
				'default'           => $d[ $key ],
				'sanitize_callback' => 'absint',
			)
		);
		$wp_customize->add_control(
			'ajs_canvas_' . $key,
			array(
				'label'       => $n[0],
				'section'     => $section,
				'type'        => 'number',
				'priority'    => $n[1],
				'input_attrs' => array(
					'min'  => $n[2],
					'max'  => $n[3],
					'step' => 1,
				),
			)
		);
	}

	$colors = array(
		'header_bg'       => array( __( 'Header background', 'ajs-canvas' ), 10 ),
		'header_text'     => array( __( 'Header text & menu colour', 'ajs-canvas' ), 11 ),
		'header_hover'    => array( __( 'Menu hover / active colour', 'ajs-canvas' ), 12 ),
		'header_btn_bg'   => array( __( 'Header button background', 'ajs-canvas' ), 33 ),
		'header_btn_text' => array( __( 'Header button text', 'ajs-canvas' ), 34 ),
	);
	foreach ( $colors as $key => $c ) {
		$wp_customize->add_setting(
			'ajs_canvas_' . $key,
			array(
				'default'           => $d[ $key ],
				'sanitize_callback' => 'sanitize_hex_color',
			)
		);
		$wp_customize->add_control(
			new WP_Customize_Color_Control(
				$wp_customize,
				'ajs_canvas_' . $key,
				array(
					'label'    => $c[0],
					'section'  => $section,
					'priority' => $c[1],
				)
			)
		);
	}

	$checks = array(
		'header_search_mobile'  => array( __( 'Show search in the mobile menu', 'ajs-canvas' ), 21 ),
		'header_button_show'    => array( __( 'Show header button', 'ajs-canvas' ), 30 ),
		'header_button_new_tab' => array( __( 'Open button link in a new tab', 'ajs-canvas' ), 35 ),
		'header_button_mobile'  => array( __( 'Show button on tablet & mobile', 'ajs-canvas' ), 36 ),
	);
	foreach ( $checks as $key => $c ) {
		$wp_customize->add_setting(
			'ajs_canvas_' . $key,
			array(
				'default'           => $d[ $key ],
				'sanitize_callback' => 'wp_validate_boolean',
			)
		);
		$wp_customize->add_control(
			'ajs_canvas_' . $key,
			array(
				'label'    => $c[0],
				'section'  => $section,
				'type'     => 'checkbox',
				'priority' => $c[1],
			)
		);
	}
}
add_action( 'customize_register', 'ajs_canvas_header_customize', 20 );

/**
 * Primary menu: add a sub-menu toggle button after parent items. It is only
 * shown on tablet & mobile, where sub-menus start collapsed.
 *
 * @param string   $output Item HTML.
 * @param WP_Post  $item   Menu item.
 * @param int      $depth  Depth.
 * @param stdClass $args   wp_nav_menu() arguments.
 * @return string
 */
function ajs_canvas_header_submenu_toggle( $output, $item, $depth, $args ) {
	if ( empty( $args->theme_location ) || 'primary' !== $args->theme_location ) {
		return $output;
	}
	if ( ! in_array( 'menu-item-has-children', (array) $item->classes, true ) ) {
		return $output;
	}
	// Children deeper than the menu's depth limit are not printed.
	if ( ! empty( $args->depth ) && $depth + 1 >= (int) $args->depth ) {
		return $output;
	}
	/* translators: %s: menu item title. */
	$label = sprintf( __( 'Show submenu for %s', 'ajs-canvas' ), wp_strip_all_tags( $item->title ) );
	return $output;
}
add_filter( 'walker_nav_menu_start_el', 'ajs_canvas_header_submenu_toggle', 10, 4 );

/**
 * Mobile menu behaviour: open/close sub-menus, close the panel with Escape.
 *
 * @return void
 */
function ajs_canvas_header_menu_script() {
	$js = '(function(){function init(){'
		. 'var nav=document.getElementById("site-navigation");if(!nav)return;'
		. 'nav.addEventListener("click",function(e){var b=e.target.closest(".submenu-toggle");if(!b)return;e.preventDefault();e.stopPropagation();'
		. 'var li=b.parentNode,open=!li.classList.contains("is-open");'
		. 'Array.prototype.forEach.call(li.parentNode.children,function(s){if(s!==li&&s.classList.contains("is-open")){s.classList.remove("is-open");var t=s.querySelector(":scope > .submenu-toggle");if(t)t.setAttribute("aria-expanded","false");}});'
		. 'li.classList.toggle("is-open",open);b.setAttribute("aria-expanded",open?"true":"false");});'
		. 'var cb=document.getElementById("ajs-nav-toggle");'
		. 'document.addEventListener("keydown",function(e){if(e.key==="Escape"&&cb&&cb.checked){cb.checked=false;cb.focus();}});'
		. '}if(document.readyState==="loading"){document.addEventListener("DOMContentLoaded",init);}else{init();}})();';
	wp_add_inline_script( 'ajs-canvas', $js );
}
add_action( 'wp_enqueue_scripts', 'ajs_canvas_header_menu_script', 30 );

/**
 * Announcement bar above the header (Customize → Header → Announcement bar).
 *
 * @return void
 */
function ajs_canvas_header_announcement() {
	if ( ! ajs_canvas_show_header_promo() ) {
		return;
	}
	$text  = ajs_canvas_header_promo();
	$text2 = ajs_canvas_header_promo_second();
	if ( '' === $text && '' === $text2 ) {
		return;
	}
	$url  = trim( (string) ajs_canvas_option( 'header_promo_url', '' ) );
	$url2 = trim( (string) ajs_canvas_option( 'header_promo_url_2', '' ) );
	?>
	<div class="site-header__promo">
		<div class="ajs-canvas-container">
			<div class="site-header__promo-grid">
				<div class="site-header__promo-cell site-header__promo-cell--first">
					<?php echo ajs_canvas_announcement_cell( $text, $url ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?>
				</div>
				<div class="site-header__promo-cell site-header__promo-cell--second">
					<?php echo ajs_canvas_announcement_cell( $text2, $url2 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped in helper. ?>
				</div>
			</div>
		</div>
	</div>
	<?php
}

/**
 * "My account" link at the bottom of the tablet / mobile menu panel (the
 * header icon is hidden on small phones to save space).
 *
 * @return void
 */
function ajs_canvas_header_panel_account() {
	if ( ! ajs_canvas_has_woocommerce() || ! ajs_canvas_show_header_account() ) {
		return;
	}
	$id = (int) wc_get_page_id( 'myaccount' );
	if ( $id <= 0 ) {
		return;
	}
	$label = is_user_logged_in() ? __( 'My account', 'ajs-canvas' ) : __( 'Login / Register', 'ajs-canvas' );
	?>
	<div class="site-header__panel-account">
		<a href="<?php echo esc_url( get_permalink( $id ) ); ?>">
			<?php echo ajs_canvas_icon( 'user' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
			<span><?php echo esc_html( $label ); ?></span>
		</a>
	</div>
	<?php
}

/**
 * Keep the header cart count / total up to date after AJAX add-to-cart.
 *
 * @param array $fragments Fragments.
 * @return array
 */
function ajs_canvas_header_cart_fragment( $fragments ) {
	if ( ajs_canvas_show_header_cart() ) {
		ob_start();
		ajs_canvas_header_cart_link();
		$fragments['a.site-header__action--cart'] = ob_get_clean();
	}
	if ( ajs_canvas_mobile_bar_item( 'cart' ) ) {
		$fragments['span.ajs-mbar__cart-count'] = ajs_canvas_mobile_bar_cart_count();
	}
	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'ajs_canvas_header_cart_fragment' );

/**
 * Cart fragments script (WooCommerce no longer loads it everywhere) and the
 * announcement bar colours.
 *
 * @return void
 */
function ajs_canvas_header_extra_assets() {
	if ( ajs_canvas_has_woocommerce() && ( ajs_canvas_show_header_cart() || ajs_canvas_mobile_bar_item( 'cart' ) ) && wp_script_is( 'wc-cart-fragments', 'registered' ) ) {
		wp_enqueue_script( 'wc-cart-fragments' );
	}
	$bg   = sanitize_hex_color( (string) ajs_canvas_option( 'header_promo_bg', '' ) );
	$text = sanitize_hex_color( (string) ajs_canvas_option( 'header_promo_color', '' ) );
	$css  = ( $bg ? 'background:' . $bg . ';' : '' ) . ( $text ? 'color:' . $text . ';' : '' );
	if ( '' !== $css ) {
		wp_add_inline_style( 'ajs-canvas-header', '.site-header__promo{' . $css . '}' );
	}
}
add_action( 'wp_enqueue_scripts', 'ajs_canvas_header_extra_assets', 20 );

/**
 * Customizer: group the account / cart / announcement options and add the
 * announcement bar colours.
 *
 * @param WP_Customize_Manager $wp_customize Customizer.
 * @return void
 */
function ajs_canvas_header_customize_extras( $wp_customize ) {
	if ( ! $wp_customize->get_section( 'ajs_canvas_header' ) ) {
		return;
	}
	$order = array(
		'ajs_canvas_header_account'     => array( 22, __( 'Show account link', 'ajs-canvas' ) ),
		'ajs_canvas_header_cart'        => array( 23, __( 'Show cart', 'ajs-canvas' ) ),
		'ajs_canvas_header_promo_show'  => array( 40, __( 'Show announcement bar', 'ajs-canvas' ) ),
		'ajs_canvas_header_promo_text'  => array( 41, '' ),
		'ajs_canvas_header_promo_url'   => array( 42, '' ),
		'ajs_canvas_header_sticky'      => array( 50, '' ),
	);
	foreach ( $order as $id => $o ) {
		$control = $wp_customize->get_control( $id );
		if ( $control ) {
			$control->priority = $o[0];
			if ( '' !== $o[1] ) {
				$control->label = $o[1];
			}
		}
	}
	foreach ( array(
		'header_promo_bg'    => array( __( 'Announcement bar background', 'ajs-canvas' ), 43 ),
		'header_promo_color' => array( __( 'Announcement bar text colour', 'ajs-canvas' ), 44 ),
	) as $key => $c ) {
		$wp_customize->add_setting(
			'ajs_canvas_' . $key,
			array(
				'default'           => '',
				'sanitize_callback' => 'sanitize_hex_color',
			)
		);
		$wp_customize->add_control(
			new WP_Customize_Color_Control(
				$wp_customize,
				'ajs_canvas_' . $key,
				array(
					'label'    => $c[0],
					'section'  => 'ajs_canvas_header',
					'priority' => $c[1],
				)
			)
		);
	}
}
add_action( 'customize_register', 'ajs_canvas_header_customize_extras', 21 );

/* -------------------------------------------------------------------------
 * Tablet & mobile bottom bar: Menu · Cart · Wishlist · My account.
 * ---------------------------------------------------------------------- */

/**
 * Is the bottom bar enabled?
 *
 * @return bool
 */
function ajs_canvas_mobile_bar_enabled() {
	return (bool) ajs_canvas_option( 'mobile_bar', true );
}

/**
 * Did this page print the theme header (and so its #site-header-panel menu)?
 *
 * False on builder "canvas" pages (no header) and when a builder header
 * template replaces the theme header.
 *
 * @return bool
 */
function ajs_canvas_has_theme_header_panel() {
	return did_action( 'get_header' ) && ! ajs_canvas_builder_replaces_header();
}

/**
 * Does a builder header template replace the theme header on this page?
 *
 * @return bool
 */
function ajs_canvas_builder_replaces_header() {
	return class_exists( 'Ajs_Builder_Templates' ) && method_exists( 'Ajs_Builder_Templates', 'find' ) && (bool) Ajs_Builder_Templates::find( 'header' );
}

/**
 * Should a bottom bar item show?
 *
 * @param string $item menu|cart|wishlist|account.
 * @return bool
 */
function ajs_canvas_mobile_bar_item( $item ) {
	if ( ! ajs_canvas_mobile_bar_enabled() || ! ajs_canvas_option( 'mobile_bar_' . $item, true ) ) {
		return false;
	}
	switch ( $item ) {
		case 'menu':
			// The Menu button opens the theme header's panel; skip it when there is none.
			return ajs_canvas_has_theme_header_panel();
		case 'cart':
		case 'account':
			return ajs_canvas_has_woocommerce();
		case 'wishlist':
			return function_exists( 'ajs_canvas_wishlist_enabled' ) && ajs_canvas_wishlist_enabled() && '' !== ajs_canvas_wishlist_url();
	}
	return true;
}

/**
 * Cart count badge (also used as the AJAX fragment).
 *
 * @return string
 */
function ajs_canvas_mobile_bar_cart_count() {
	$count = ( function_exists( 'WC' ) && WC()->cart ) ? (int) WC()->cart->get_cart_contents_count() : 0;
	return '<span class="ajs-mbar__count ajs-mbar__cart-count' . ( $count ? '' : ' is-empty' ) . '">' . esc_html( (string) $count ) . '</span>';
}

/**
 * Body class so the header can drop its cart / account icons on small screens.
 *
 * @param string[] $classes Classes.
 * @return string[]
 */
function ajs_canvas_mobile_bar_body_class( $classes ) {
	if ( ajs_canvas_mobile_bar_enabled() ) {
		$classes[] = 'ajs-has-mbar';
	}
	return $classes;
}
add_filter( 'body_class', 'ajs_canvas_mobile_bar_body_class' );

/**
 * Line icon for the bottom bar.
 *
 * @param string $paths SVG paths.
 * @return string
 */
function ajs_canvas_mobile_bar_svg( $paths ) {
	return '<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false">' . $paths . '</svg>';
}

/**
 * Print the bottom bar.
 *
 * @return void
 */
function ajs_canvas_mobile_bar() {
	if ( ! ajs_canvas_mobile_bar_enabled() || is_admin() || isset( $_GET['ajs_builder'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return;
	}
	$items = array_filter( array( 'menu', 'cart', 'wishlist', 'account' ), 'ajs_canvas_mobile_bar_item' );
	if ( ! $items ) {
		return;
	}
	// phpcs:disable WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG icons and escaped badges.
	?>
	<nav class="ajs-mbar" aria-label="<?php esc_attr_e( 'Quick links', 'ajs-canvas' ); ?>" style="--ajs-mbar-cols:<?php echo (int) count( $items ); ?>">
		<?php foreach ( $items as $item ) : ?>
			<?php if ( 'menu' === $item ) : ?>
				<label for="ajs-nav-toggle" class="ajs-mbar__item ajs-mbar__menu" role="button" tabindex="0" aria-controls="site-header-panel">
					<span class="ajs-mbar__icon"><?php echo ajs_canvas_mobile_bar_svg( '<path d="M4 7h16M4 12h16M4 17h16"/>' ); ?></span>
					<span class="ajs-mbar__label"><?php esc_html_e( 'Menu', 'ajs-canvas' ); ?></span>
				</label>
			<?php elseif ( 'cart' === $item ) : ?>
				<a class="ajs-mbar__item<?php echo ( function_exists( 'is_cart' ) && is_cart() ) ? ' is-current' : ''; ?>" href="<?php echo esc_url( wc_get_cart_url() ); ?>">
					<span class="ajs-mbar__icon"><?php echo ajs_canvas_mobile_bar_svg( '<path d="M3 4h2l2.2 10.2a1.5 1.5 0 0 0 1.5 1.2h8.6a1.5 1.5 0 0 0 1.5-1.1L21 8H6.2"/><circle cx="9.5" cy="19.5" r="1.3"/><circle cx="17" cy="19.5" r="1.3"/>' ); ?><?php echo ajs_canvas_mobile_bar_cart_count(); ?></span>
					<span class="ajs-mbar__label"><?php esc_html_e( 'Cart', 'ajs-canvas' ); ?></span>
				</a>
			<?php elseif ( 'wishlist' === $item ) : ?>
				<?php $ajs_canvas_wl = ajs_canvas_wishlist_count(); ?>
				<a class="ajs-mbar__item<?php echo is_page( ajs_canvas_wishlist_page_id() ) ? ' is-current' : ''; ?>" href="<?php echo esc_url( ajs_canvas_wishlist_url() ); ?>">
					<span class="ajs-mbar__icon"><?php echo ajs_canvas_mobile_bar_svg( '<path d="M12 20.5s-7.5-4.6-9.3-9.2C1.4 8 3.4 4.5 6.9 4.5c2 0 3.6 1.1 5.1 3 1.5-1.9 3.1-3 5.1-3 3.5 0 5.5 3.5 4.2 6.8-1.8 4.6-9.3 9.2-9.3 9.2z"/>' ); ?><span class="ajs-mbar__count<?php echo $ajs_canvas_wl ? '' : ' is-empty'; ?>" data-ajs-wishlist-count><?php echo (int) $ajs_canvas_wl; ?></span></span>
					<span class="ajs-mbar__label"><?php esc_html_e( 'Wishlist', 'ajs-canvas' ); ?></span>
				</a>
			<?php else : ?>
				<?php $ajs_canvas_acc = (int) wc_get_page_id( 'myaccount' ); ?>
				<a class="ajs-mbar__item<?php echo ( function_exists( 'is_account_page' ) && is_account_page() ) ? ' is-current' : ''; ?>" href="<?php echo esc_url( $ajs_canvas_acc > 0 ? get_permalink( $ajs_canvas_acc ) : wp_login_url() ); ?>">
					<span class="ajs-mbar__icon"><?php echo ajs_canvas_mobile_bar_svg( '<circle cx="12" cy="8" r="4"/><path d="M4 20c1.5-3.6 4.5-5.5 8-5.5s6.5 1.9 8 5.5"/>' ); ?></span>
					<span class="ajs-mbar__label"><?php echo is_user_logged_in() ? esc_html__( 'Account', 'ajs-canvas' ) : esc_html__( 'Login', 'ajs-canvas' ); ?></span>
				</a>
			<?php endif; ?>
		<?php endforeach; ?>
	</nav>
	<script>
	( function () {
		var m = document.querySelector( '.ajs-mbar__menu' ), cb = document.getElementById( 'ajs-nav-toggle' );
		if ( ! m ) { return; }
		if ( ! cb ) { m.parentNode.style.setProperty( '--ajs-mbar-cols', m.parentNode.children.length - 1 ); m.remove(); return; }
		m.addEventListener( 'keydown', function ( e ) {
			if ( e.key === 'Enter' || e.key === ' ' ) { e.preventDefault(); cb.checked = ! cb.checked; }
		} );
	} )();
	</script>
	<?php
	// phpcs:enable
}
add_action( 'wp_footer', 'ajs_canvas_mobile_bar', 4 );

/**
 * Customizer: Header → Tablet & mobile bottom bar.
 *
 * @param WP_Customize_Manager $wp_customize Customizer.
 * @return void
 */
function ajs_canvas_mobile_bar_customize( $wp_customize ) {
	if ( ! $wp_customize->get_section( 'ajs_canvas_header' ) ) {
		return;
	}
	$fields = array(
		'mobile_bar'          => array( __( 'Tablet & mobile bottom bar', 'ajs-canvas' ), __( 'A bar fixed to the bottom of the screen on tablets and phones. Cart and account move there from the header.', 'ajs-canvas' ) ),
		'mobile_bar_menu'     => array( __( 'Bottom bar: Menu', 'ajs-canvas' ), '' ),
		'mobile_bar_cart'     => array( __( 'Bottom bar: Cart', 'ajs-canvas' ), '' ),
		'mobile_bar_wishlist' => array( __( 'Bottom bar: Wishlist', 'ajs-canvas' ), __( 'Needs the wishlist enabled (WooCommerce section).', 'ajs-canvas' ) ),
		'mobile_bar_account'  => array( __( 'Bottom bar: My account', 'ajs-canvas' ), '' ),
	);
	$priority = 60;
	foreach ( $fields as $key => $f ) {
		$wp_customize->add_setting(
			'ajs_canvas_' . $key,
			array(
				'default'           => true,
				'sanitize_callback' => 'wp_validate_boolean',
			)
		);
		$control = array(
			'label'    => $f[0],
			'section'  => 'ajs_canvas_header',
			'type'     => 'checkbox',
			'priority' => $priority++,
		);
		if ( $f[1] ) {
			$control['description'] = $f[1];
		}
		if ( 'mobile_bar' !== $key ) {
			$control['active_callback'] = 'ajs_canvas_mobile_bar_enabled';
		}
		$wp_customize->add_control( 'ajs_canvas_' . $key, $control );
	}
}
add_action( 'customize_register', 'ajs_canvas_mobile_bar_customize', 21 );

/* ---------------------------------------------------------------------------
 * Logo per device: optional tablet (≤1024px) and mobile (≤600px) logos.
 * Output as <picture>, so each device downloads only its own logo. An empty
 * device logo falls back to the next larger one (mobile → tablet → desktop).
 * ------------------------------------------------------------------------ */

/**
 * Attachment ID of the logo for a device, or 0.
 *
 * @param string $device `tablet` or `mobile`.
 * @return int
 */
function ajs_canvas_header_device_logo_id( $device ) {
	$id = absint( get_theme_mod( 'ajs_canvas_header_logo_' . $device, 0 ) );
	return ( $id && wp_attachment_is_image( $id ) ) ? $id : 0;
}

/**
 * A <source> tag for one device logo.
 *
 * @param int    $id    Attachment ID.
 * @param string $media Media query.
 * @param int    $width Display width in px (for `sizes`).
 * @return string
 */
function ajs_canvas_header_logo_source( $id, $media, $width ) {
	$full = wp_get_attachment_image_src( $id, 'full' );
	if ( ! $full ) {
		return '';
	}
	$srcset = wp_get_attachment_image_srcset( $id, 'full' );
	if ( ! $srcset ) {
		$srcset = $full[0];
	}
	$attrs = ' media="' . esc_attr( $media ) . '" srcset="' . esc_attr( $srcset ) . '"';
	if ( false !== strpos( $srcset, ' ' ) ) {
		$attrs .= ' sizes="' . absint( $width ) . 'px"';
	}
	if ( ! empty( $full[1] ) && ! empty( $full[2] ) ) {
		$attrs .= ' width="' . absint( $full[1] ) . '" height="' . absint( $full[2] ) . '"';
	}
	if ( 'image/svg+xml' !== get_post_mime_type( $id ) ) {
		$attrs .= ' type="' . esc_attr( get_post_mime_type( $id ) ) . '"';
	}
	return '<source' . $attrs . '>';
}

/**
 * Header logo HTML: the Site Logo, plus tablet/mobile logos when set.
 *
 * @return string
 */
function ajs_canvas_custom_logo() {
	$html = get_custom_logo();
	if ( ! $html ) {
		return '';
	}

	// Smallest screen first: the browser uses the first <source> that matches.
	$sources = '';
	$mobile  = ajs_canvas_header_device_logo_id( 'mobile' );
	$tablet  = ajs_canvas_header_device_logo_id( 'tablet' );
	if ( $mobile ) {
		$sources .= ajs_canvas_header_logo_source( $mobile, '(max-width: 600px)', ajs_canvas_header_opt( 'header_logo_width_mobile' ) );
	}
	if ( $tablet ) {
		$sources .= ajs_canvas_header_logo_source( $tablet, '(max-width: 1024px)', ajs_canvas_header_opt( 'header_logo_width_tablet' ) );
	}
	if ( '' === $sources ) {
		return $html;
	}

	return (string) preg_replace_callback(
		'/<img\b[^>]*>/i',
		static function ( $m ) use ( $sources ) {
			return '<picture class="custom-logo-picture">' . $sources . $m[0] . '</picture>';
		},
		$html,
		1
	);
}

/**
 * Customizer: tablet and mobile logo pickers (Header section).
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager.
 * @return void
 */
function ajs_canvas_header_logo_customize( $wp_customize ) {
	$logos = array(
		'tablet' => array( __( 'Tablet logo', 'ajs-canvas' ), __( 'Shown on screens up to 1024px wide. Leave empty to use the Site Logo.', 'ajs-canvas' ) ),
		'mobile' => array( __( 'Mobile logo', 'ajs-canvas' ), __( 'Shown on screens up to 600px wide. Leave empty to use the tablet logo (or the Site Logo).', 'ajs-canvas' ) ),
	);
	foreach ( $logos as $device => $l ) {
		$wp_customize->add_setting(
			'ajs_canvas_header_logo_' . $device,
			array(
				'default'           => 0,
				'sanitize_callback' => 'absint',
			)
		);
		$wp_customize->add_control(
			new WP_Customize_Media_Control(
				$wp_customize,
				'ajs_canvas_header_logo_' . $device,
				array(
					'label'       => $l[0],
					'description' => $l[1],
					'section'     => 'ajs_canvas_header',
					'mime_type'   => 'image',
					'priority'    => 0,
				)
			)
		);
	}
	// The desktop logo is core's Site Logo; say so next to the width setting.
	$width = $wp_customize->get_control( 'ajs_canvas_header_logo_width' );
	if ( $width ) {
		$width->description = __( 'The desktop logo is the Site Logo (Site Identity). Tablet and mobile logos are optional.', 'ajs-canvas' );
	}
}
add_action( 'customize_register', 'ajs_canvas_header_logo_customize', 22 );
