<?php
/**
 * Theme options (WordPress Customizer).
 *
 * Gives a standard, no-code way to design a basic website — colours, typography,
 * buttons, layout, header, blog and footer — without the visual editor. All
 * styling options reuse the shared Ajs_Canvas_Styles token model, so the theme
 * and the (optional) AJS Builder plugin speak one design language.
 *
 * @package Ajs_Canvas
 */

defined( 'ABSPATH' ) || exit;

/* -------------------------------------------------------------------------
 * Option helpers
 * ---------------------------------------------------------------------- */

/**
 * Read a theme option (theme mod) namespaced under `ajs_canvas_`.
 *
 * @param string $key     Option key without the prefix (e.g. `header_sticky`).
 * @param mixed  $default Fallback when unset.
 * @return mixed
 */
function ajs_canvas_option( $key, $default = '' ) {
	return get_theme_mod( 'ajs_canvas_' . $key, $default );
}

/**
 * Is the sticky header enabled?
 *
 * @return bool
 */
function ajs_canvas_sticky_header() {
	return (bool) ajs_canvas_option( 'header_sticky', false );
}

/**
 * Should the header show a search form?
 *
 * @return bool
 */
function ajs_canvas_show_header_search() {
	return (bool) ajs_canvas_option( 'header_search', true );
}

/**
 * Should the header show a cart link?
 *
 * @return bool
 */
function ajs_canvas_show_header_cart() {
	return (bool) ajs_canvas_option( 'header_cart', true );
}

/**
 * Should the header show an account link?
 *
 * @return bool
 */
function ajs_canvas_show_header_account() {
	return (bool) ajs_canvas_option( 'header_account', true );
}

/**
 * Should the announcement bar be displayed?
 *
 * @return bool
 */
function ajs_canvas_show_header_promo() {
	return (bool) ajs_canvas_option( 'header_promo_show', true );
}

/**
 * Header call-to-action button label (empty hides the button).
 *
 * @return string
 */
function ajs_canvas_header_button_text() {
	return trim( (string) ajs_canvas_option( 'header_button_text', '' ) );
}

/**
 * Header call-to-action button URL.
 *
 * @return string
 */
function ajs_canvas_header_button_url() {
	return trim( (string) ajs_canvas_option( 'header_button_url', '' ) );
}

/**
 * Where the primary navigation sits in the header bar.
 *
 * @return string One of left, center, right.
 */
function ajs_canvas_header_menu_position() {
	$position = (string) ajs_canvas_option( 'header_menu_position', 'left' );

	return in_array( $position, array( 'left', 'center', 'right' ), true ) ? $position : 'left';
}

/**
 * Should product cards show a quick-view button?
 *
 * @return bool
 */
function ajs_canvas_show_quickview() {
	return (bool) ajs_canvas_option( 'home_show_quickview', true );
}

/**
 * Should the footer render its navigation menu?
 *
 * @return bool
 */
function ajs_canvas_show_footer_menu() {
	return (bool) ajs_canvas_option( 'footer_menu', true );
}

/**
 * Should entry meta (date, author, categories) be shown?
 *
 * @return bool
 */
function ajs_canvas_show_entry_meta() {
	return (bool) ajs_canvas_option( 'blog_meta', true );
}

/**
 * Should breadcrumbs be shown?
 *
 * @return bool
 */
function ajs_canvas_show_breadcrumbs() {
	return (bool) ajs_canvas_option( 'breadcrumbs', true );
}

/**
 * "Read more" label used on post cards.
 *
 * @return string
 */
function ajs_canvas_read_more_label() {
	return (string) ajs_canvas_option( 'read_more', __( 'Read more', 'ajs-canvas' ) );
}

/**
 * Sidebar position: right|left|none.
 *
 * @return string
 */
function ajs_canvas_sidebar_position() {
	$pos = (string) ajs_canvas_option( 'sidebar_position', 'right' );
	return in_array( $pos, array( 'right', 'left', 'none' ), true ) ? $pos : 'right';
}

/**
 * Does the current view render a sidebar?
 *
 * @return bool
 */
function ajs_canvas_has_sidebar() {
	if ( 'none' === ajs_canvas_sidebar_position() ) {
		return false;
	}
	return is_active_sidebar( 'sidebar-1' );
}

/**
 * Footer copyright line with %year% / %site% placeholders resolved.
 *
 * @return string
 */
function ajs_canvas_footer_text() {
	$text = (string) ajs_canvas_option( 'footer_text', __( '© {year} {site}. All rights reserved.', 'ajs-canvas' ) );
	return str_replace(
		array( '{year}', '{site}' ),
		array( gmdate( 'Y' ), get_bloginfo( 'name' ) ),
		$text
	);
}

/* -------------------------------------------------------------------------
 * WooCommerce helpers (theme mods)
 * ---------------------------------------------------------------------- */

/**
 * WooCommerce: products per page.
 *
 * @return int
 */
function ajs_canvas_wc_products_per_page() {
	return max( 1, (int) ajs_canvas_option( 'wc_products_per_page', 12 ) );
}

/**
 * WooCommerce: shop columns.
 *
 * @return int
 */
function ajs_canvas_wc_shop_columns() {
	$c = max( 1, (int) ajs_canvas_option( 'wc_shop_columns', 3 ) );
	return $c > 6 ? 6 : $c;
}

/**
 * WooCommerce: show result count.
 *
 * @return bool
 */
function ajs_canvas_wc_show_result_count() {
	return (bool) ajs_canvas_option( 'wc_show_result_count', true );
}

/**
 * WooCommerce: show ordering dropdown.
 *
 * @return bool
 */
function ajs_canvas_wc_show_ordering() {
	return (bool) ajs_canvas_option( 'wc_show_ordering', true );
}

/**
 * WooCommerce: show the category navigation strip above product archives.
 *
 * @return bool
 */
function ajs_canvas_wc_show_categories() {
	return (bool) ajs_canvas_option( 'wc_show_categories', true );
}

/**
 * WooCommerce: show sale badge.
 *
 * @return bool
 */
function ajs_canvas_wc_show_sale_badge() {
	return (bool) ajs_canvas_option( 'wc_show_sale_badge', true );
}

/**
 * WooCommerce: show product ratings on archives.
 *
 * @return bool
 */
function ajs_canvas_wc_show_product_rating() {
	return (bool) ajs_canvas_option( 'wc_show_product_rating', true );
}

/**
 * WooCommerce: product gallery thumbnail position.
 *
 * @return string left|right|bottom
 */
function ajs_canvas_wc_gallery_thumbs_position() {
	$position = (string) ajs_canvas_option( 'wc_gallery_thumbs_position', 'left' );
	return in_array( $position, array( 'left', 'right', 'bottom' ), true ) ? $position : 'left';
}

/**
 * WooCommerce: show the Customizer-defined product tab.
 *
 * @return bool
 */
function ajs_canvas_wc_custom_tab_enabled() {
	return (bool) ajs_canvas_option( 'wc_custom_tab_enable', false );
}

/**
 * WooCommerce colour controls: option key => settings.
 *
 * The defaults match the current skin, so existing sites look unchanged until
 * one of the colours is customized.
 *
 * @return array
 */
function ajs_canvas_wc_color_tokens() {
	return array(
		'wc_shop_button_color' => array(
			'default'     => '#184aa7',
			'var'         => '--ajs-canvas-wc-shop-btn',
			'label'       => __( 'Shop button color', 'ajs-canvas' ),
			'description' => __( 'Add-to-cart and enquiry buttons on product cards.', 'ajs-canvas' ),
		),
		'wc_shop_button_hover' => array(
			'default'     => '#12387f',
			'var'         => '--ajs-canvas-wc-shop-btn-hover',
			'label'       => __( 'Shop button hover color', 'ajs-canvas' ),
			'description' => __( 'Hover state for product card buttons.', 'ajs-canvas' ),
		),
		'wc_shop_link_color' => array(
			'default'     => '#0084d6',
			'var'         => '--ajs-canvas-wc-shop-link',
			'label'       => __( 'Shop link color', 'ajs-canvas' ),
			'description' => __( 'Category links, hovered product titles and pagination.', 'ajs-canvas' ),
		),
		'wc_product_button_color' => array(
			'default'     => '#184aa7',
			'var'         => '--ajs-canvas-wc-product-btn',
			'label'       => __( 'Product button color', 'ajs-canvas' ),
			'description' => __( 'Add-to-cart and enquiry buttons on the product page.', 'ajs-canvas' ),
		),
		'wc_product_button_hover' => array(
			'default'     => '#12387f',
			'var'         => '--ajs-canvas-wc-product-btn-hover',
			'label'       => __( 'Product button hover color', 'ajs-canvas' ),
			'description' => __( 'Hover state for product page buttons.', 'ajs-canvas' ),
		),
		'wc_product_link_color' => array(
			'default'     => '#0084d6',
			'var'         => '--ajs-canvas-wc-product-link',
			'label'       => __( 'Product link color', 'ajs-canvas' ),
			'description' => __( 'Category, meta and breadcrumb links on the product page.', 'ajs-canvas' ),
		),
	);
}

/**
 * Inline `:root` CSS for the WooCommerce colour options.
 *
 * @return string
 */
function ajs_canvas_wc_colors_css() {
	$vars = array();
	foreach ( ajs_canvas_wc_color_tokens() as $key => $token ) {
		$value = sanitize_hex_color( ajs_canvas_option( $key, $token['default'] ) );
		if ( $value ) {
			$vars[ $token['var'] ] = $value;
		}
	}
	if ( ! $vars ) {
		return '';
	}

	$css = ':root{';
	foreach ( $vars as $name => $value ) {
		$css .= $name . ':' . $value . ';';
	}
	return $css . '}';
}

/**
 * WooCommerce: related products count.
 *
 * @return int
 */
function ajs_canvas_wc_related_count() {
	return max( 0, (int) ajs_canvas_option( 'wc_related_count', 3 ) );
}

/**
 * WooCommerce: upsells count.
 *
 * @return int
 */
function ajs_canvas_wc_upsells_count() {
	return max( 0, (int) ajs_canvas_option( 'wc_upsells_count', 3 ) );
}

/**
 * WooCommerce: cross-sells count.
 *
 * @return int
 */
function ajs_canvas_wc_cross_sells_count() {
	return max( 0, (int) ajs_canvas_option( 'wc_cross_sells_count', 3 ) );
}

/* -------------------------------------------------------------------------
 * Live-preview map (setting id => theme CSS variable)
 * ---------------------------------------------------------------------- */

/**
 * Single source of truth: styling token key => theme CSS variable.
 *
 * These `--ajs-canvas-*` variables are emitted to the front end and consumed by
 * `assets/css/theme.css`; the Customizer live preview writes the same variables.
 *
 * @return array
 */
function ajs_canvas_var_map() {
	$map = array(
		'container_width'           => '--ajs-canvas-container',
		'style_color_primary'       => '--ajs-canvas-primary',
		'style_color_primary_dark'  => '--ajs-canvas-primary-dark',
		'style_color_accent'        => '--ajs-canvas-accent',
		'style_color_ink'           => '--ajs-canvas-ink',
		'style_color_body'          => '--ajs-canvas-text',
		'style_color_muted'         => '--ajs-canvas-muted',
		'style_color_bg'            => '--ajs-canvas-bg',
		'style_color_surface'       => '--ajs-canvas-surface',
		'style_color_border'        => '--ajs-canvas-border',
		'style_color_dark'          => '--ajs-canvas-dark',
		'style_color_dark_soft'     => '--ajs-canvas-dark-soft',
		'style_font_body'           => '--ajs-canvas-font',
		'style_font_heading'        => '--ajs-canvas-heading-font',
		'style_font_size'           => '--ajs-canvas-fs',
		'style_font_weight_body'    => '--ajs-canvas-fw-body',
		'style_font_weight_heading' => '--ajs-canvas-fw-heading',
		'style_line_height_body'    => '--ajs-canvas-lh-body',
		'style_line_height_heading' => '--ajs-canvas-lh-heading',
		'style_link'                => '--ajs-canvas-link',
		'style_link_hover'          => '--ajs-canvas-link-hover',
		'style_button_bg'           => '--ajs-canvas-btn-bg',
		'style_button_text'         => '--ajs-canvas-btn-text',
		'style_button_hover_bg'     => '--ajs-canvas-btn-hover-bg',
		'style_button_radius'       => '--ajs-canvas-btn-radius',
		'style_radius'              => '--ajs-canvas-radius',
		'style_shadow'              => '--ajs-canvas-shadow',
		'style_space'               => '--ajs-canvas-space',
	);

	/**
	 * Filter the theme token → CSS variable map used by the Customizer.
	 *
	 * @param array $map Token key => CSS custom property.
	 */
	return apply_filters( 'ajs_canvas_var_map', $map );
}

/**
 * Map styling setting ids to their theme CSS variable for the live preview.
 *
 * @return array
 */
function ajs_canvas_preview_map() {
	if ( ! class_exists( 'Ajs_Canvas_Styles' ) ) {
		return array();
	}

	$map = array();
	foreach ( ajs_canvas_var_map() as $key => $var ) {
		$entry = array(
			'v' => $var,
			'u' => Ajs_Canvas_Styles::unit_for( $key ),
		);
		if ( 'enum' === Ajs_Canvas_Styles::type( $key ) ) {
			$entry['o'] = Ajs_Canvas_Styles::shadows();
		}
		// Heading font falls back to the body font when left blank.
		if ( 'style_font_heading' === $key ) {
			$entry['fallback'] = Ajs_Canvas_Styles::PREFIX . 'style_font_body';
		}
		$map[ Ajs_Canvas_Styles::PREFIX . $key ] = $entry;
	}

	// WooCommerce page colours live outside the global style-token schema.
	foreach ( ajs_canvas_wc_color_tokens() as $key => $token ) {
		$map[ 'ajs_canvas_' . $key ] = array( 'v' => $token['var'] );
	}

	return $map;
}

/* -------------------------------------------------------------------------
 * Register the Customizer
 * ---------------------------------------------------------------------- */

/**
 * Register the "AJS Canvas Options" panel, sections, settings and controls.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager.
 * @return void
 */
function ajs_canvas_customize_register( $wp_customize ) {
	if ( ! class_exists( 'Ajs_Canvas_Styles' ) ) {
		return;
	}

	$preview = ajs_canvas_preview_map();

	$wp_customize->add_panel(
		'ajs_canvas_options',
		array(
			'title'       => __( 'AJS Canvas Options', 'ajs-canvas' ),
			'description' => __( 'Design your site without code: colours, typography, buttons, layout, header, blog and footer. Site logo and menus live under Site Identity and Menus.', 'ajs-canvas' ),
			'priority'    => 30,
		)
	);

	$sections = array(
		'ajs_canvas_presets'    => __( 'Design Presets', 'ajs-canvas' ),
		'ajs_canvas_colors'     => __( 'Colors', 'ajs-canvas' ),
		'ajs_canvas_typography' => __( 'Typography', 'ajs-canvas' ),
		'ajs_canvas_buttons'    => __( 'Buttons & Links', 'ajs-canvas' ),
		'ajs_canvas_layout'     => __( 'Layout', 'ajs-canvas' ),
		'ajs_canvas_header'     => __( 'Header', 'ajs-canvas' ),
		'ajs_canvas_homepage'   => __( 'Homepage', 'ajs-canvas' ),
		'ajs_canvas_blog'       => __( 'Blog & Pages', 'ajs-canvas' ),
		'ajs_canvas_woocommerce' => __( 'WooCommerce', 'ajs-canvas' ),
		'ajs_canvas_footer'     => __( 'Footer', 'ajs-canvas' ),
	);
	foreach ( $sections as $id => $title ) {
		$wp_customize->add_section(
			$id,
			array(
				'title' => $title,
				'panel' => 'ajs_canvas_options',
			)
		);
	}

	/* ---- Presets -------------------------------------------------------- */
	$presets = Ajs_Canvas_Styles::presets();
	$choices = array( '' => __( '— Choose a preset —', 'ajs-canvas' ) );
	foreach ( array_keys( $presets ) as $name ) {
		$choices[ $name ] = $name;
	}
	$wp_customize->add_setting(
		'ajs_canvas_preset',
		array(
			'default'           => '',
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		'ajs_canvas_preset',
		array(
			'label'       => __( 'Design preset', 'ajs-canvas' ),
			'description' => __( 'Applies a ready-made colour & typography scheme to the options below. You can fine-tune everything afterwards.', 'ajs-canvas' ),
			'section'     => 'ajs_canvas_presets',
			'type'        => 'select',
			'choices'     => $choices,
		)
	);

	/* ---- Colour tokens -------------------------------------------------- */
	$colors = array(
		'style_color_primary'      => __( 'Primary', 'ajs-canvas' ),
		'style_color_primary_dark' => __( 'Primary (dark)', 'ajs-canvas' ),
		'style_color_accent'       => __( 'Accent', 'ajs-canvas' ),
		'style_color_ink'          => __( 'Headings', 'ajs-canvas' ),
		'style_color_body'         => __( 'Body text', 'ajs-canvas' ),
		'style_color_muted'        => __( 'Muted text', 'ajs-canvas' ),
		'style_color_bg'           => __( 'Background', 'ajs-canvas' ),
		'style_color_surface'      => __( 'Surface', 'ajs-canvas' ),
		'style_color_border'       => __( 'Borders', 'ajs-canvas' ),
		'style_color_dark'         => __( 'Dark', 'ajs-canvas' ),
		'style_color_dark_soft'    => __( 'Dark (soft)', 'ajs-canvas' ),
	);
	foreach ( $colors as $key => $label ) {
		ajs_canvas_token_control( $wp_customize, 'ajs_canvas_colors', $key, $label, $preview );
	}

	/* ---- Typography ----------------------------------------------------- */
	$font_body_choices = Ajs_Canvas_Styles::font_choices();
	// Keep a saved value that is no longer in the list selectable.
	foreach ( array( 'style_font_body', 'style_font_heading' ) as $font_key ) {
		$saved = (string) Ajs_Canvas_Styles::get( $font_key );
		if ( '' !== $saved && ! isset( $font_body_choices[ $saved ] ) ) {
			$font_body_choices[ $saved ] = __( 'Custom (kept)', 'ajs-canvas' );
		}
	}
	$font_heading_choices = array( '' => __( 'Same as body text', 'ajs-canvas' ) ) + $font_body_choices;

	ajs_canvas_token_control(
		$wp_customize,
		'ajs_canvas_typography',
		'style_font_body',
		__( 'Body font', 'ajs-canvas' ),
		$preview,
		array( 'choices' => $font_body_choices )
	);
	ajs_canvas_token_control(
		$wp_customize,
		'ajs_canvas_typography',
		'style_font_heading',
		__( 'Heading font', 'ajs-canvas' ),
		$preview,
		array( 'choices' => $font_heading_choices )
	);
	ajs_canvas_token_control(
		$wp_customize,
		'ajs_canvas_typography',
		'style_font_size',
		__( 'Base font size', 'ajs-canvas' ),
		$preview,
		array(
			'description' => __( 'Pixels.', 'ajs-canvas' ),
			'input_attrs' => array(
				'min'  => 8,
				'max'  => 72,
				'step' => 1,
			),
		)
	);
	$weight_choices = array();
	foreach ( range( 100, 900, 100 ) as $weight ) {
		$weight_choices[ $weight ] = (string) $weight;
	}
	ajs_canvas_token_control( $wp_customize, 'ajs_canvas_typography', 'style_font_weight_body', __( 'Body font weight', 'ajs-canvas' ), $preview, array( 'choices' => $weight_choices ) );
	ajs_canvas_token_control( $wp_customize, 'ajs_canvas_typography', 'style_font_weight_heading', __( 'Heading font weight', 'ajs-canvas' ), $preview, array( 'choices' => $weight_choices ) );
	ajs_canvas_token_control(
		$wp_customize,
		'ajs_canvas_typography',
		'style_line_height_body',
		__( 'Body line height', 'ajs-canvas' ),
		$preview,
		array(
			'input_attrs' => array(
				'min'  => 0.8,
				'max'  => 3,
				'step' => 0.05,
			),
		)
	);
	ajs_canvas_token_control(
		$wp_customize,
		'ajs_canvas_typography',
		'style_line_height_heading',
		__( 'Heading line height', 'ajs-canvas' ),
		$preview,
		array(
			'input_attrs' => array(
				'min'  => 0.8,
				'max'  => 3,
				'step' => 0.05,
			),
		)
	);

	/* ---- Buttons & links ------------------------------------------------ */
	ajs_canvas_token_control( $wp_customize, 'ajs_canvas_buttons', 'style_button_bg', __( 'Button background', 'ajs-canvas' ), $preview );
	ajs_canvas_token_control( $wp_customize, 'ajs_canvas_buttons', 'style_button_text', __( 'Button text', 'ajs-canvas' ), $preview );
	ajs_canvas_token_control( $wp_customize, 'ajs_canvas_buttons', 'style_button_hover_bg', __( 'Button background (hover)', 'ajs-canvas' ), $preview );
	ajs_canvas_token_control(
		$wp_customize,
		'ajs_canvas_buttons',
		'style_button_radius',
		__( 'Button radius', 'ajs-canvas' ),
		$preview,
		array(
			'input_attrs' => array(
				'min'  => 0,
				'max'  => 60,
				'step' => 1,
			),
		)
	);
	ajs_canvas_token_control( $wp_customize, 'ajs_canvas_buttons', 'style_link', __( 'Link color', 'ajs-canvas' ), $preview );
	ajs_canvas_token_control( $wp_customize, 'ajs_canvas_buttons', 'style_link_hover', __( 'Link color (hover)', 'ajs-canvas' ), $preview );

	/* ---- Layout --------------------------------------------------------- */
	ajs_canvas_token_control(
		$wp_customize,
		'ajs_canvas_layout',
		'container_width',
		__( 'Container width', 'ajs-canvas' ),
		$preview,
		array(
			'description' => __( 'Maximum content width in pixels.', 'ajs-canvas' ),
			'input_attrs' => array(
				'min'  => 480,
				'max'  => 2400,
				'step' => 10,
			),
		)
	);
	ajs_canvas_token_control(
		$wp_customize,
		'ajs_canvas_layout',
		'style_radius',
		__( 'Corner radius', 'ajs-canvas' ),
		$preview,
		array(
			'input_attrs' => array(
				'min'  => 0,
				'max'  => 60,
				'step' => 1,
			),
		)
	);
	ajs_canvas_token_control(
		$wp_customize,
		'ajs_canvas_layout',
		'style_shadow',
		__( 'Card shadow', 'ajs-canvas' ),
		$preview,
		array( 'choices' => Ajs_Canvas_Styles::shadows() )
	);
	ajs_canvas_token_control(
		$wp_customize,
		'ajs_canvas_layout',
		'style_space',
		__( 'Section spacing', 'ajs-canvas' ),
		$preview,
		array(
			'input_attrs' => array(
				'min'  => 0,
				'max'  => 200,
				'step' => 2,
			),
		)
	);
	ajs_canvas_token_control( $wp_customize, 'ajs_canvas_layout', 'style_webfonts_url', __( 'External font stylesheet URL', 'ajs-canvas' ), $preview );

	/* Sidebar position. */
	$wp_customize->add_setting(
		'ajs_canvas_sidebar_position',
		array(
			'default'           => 'right',
			'sanitize_callback' => 'ajs_canvas_sanitize_sidebar',
			'transport'         => 'refresh',
		)
	);
	$wp_customize->add_control(
		'ajs_canvas_sidebar_position',
		array(
			'label'       => __( 'Sidebar position', 'ajs-canvas' ),
			'description' => __( 'Only shown when the sidebar has widgets.', 'ajs-canvas' ),
			'section'     => 'ajs_canvas_layout',
			'type'        => 'select',
			'choices'     => array(
				'right' => __( 'Right', 'ajs-canvas' ),
				'left'  => __( 'Left', 'ajs-canvas' ),
				'none'  => __( 'No sidebar', 'ajs-canvas' ),
			),
		)
	);

	/* ---- Header --------------------------------------------------------- */
	ajs_canvas_checkbox_control( $wp_customize, 'ajs_canvas_header', 'header_sticky', __( 'Sticky header', 'ajs-canvas' ), __( 'Keep the header pinned to the top while scrolling.', 'ajs-canvas' ), 'postMessage' );
	ajs_canvas_checkbox_control( $wp_customize, 'ajs_canvas_header', 'header_search', __( 'Show search bar', 'ajs-canvas' ), __( 'Displays the site / product search field in the header.', 'ajs-canvas' ), 'refresh' );
	ajs_canvas_checkbox_control( $wp_customize, 'ajs_canvas_header', 'header_account', __( 'Show account link', 'ajs-canvas' ), __( 'Requires WooCommerce.', 'ajs-canvas' ), 'refresh' );
	ajs_canvas_checkbox_control( $wp_customize, 'ajs_canvas_header', 'header_cart', __( 'Show cart', 'ajs-canvas' ), __( 'Requires WooCommerce.', 'ajs-canvas' ), 'refresh' );
	ajs_canvas_setting_control(
		$wp_customize,
		'ajs_canvas_header',
		'header_promo_text',
		__( 'Announcement bar text (left grid)', 'ajs-canvas' ),
		array(
			'type'        => 'textarea',
			'default'     => __( 'Free Shipping on Orders Over ₹999', 'ajs-canvas' ),
			'sanitize'    => 'wp_kses_post',
			'description' => __( 'Left grid. HTML is allowed, e.g. &lt;strong&gt;Free shipping&lt;/strong&gt;. Leave empty to hide this grid.', 'ajs-canvas' ),
		)
	);
	ajs_canvas_setting_control(
		$wp_customize,
		'ajs_canvas_header',
		'header_promo_text_2',
		__( 'Announcement bar text (right grid)', 'ajs-canvas' ),
		array(
			'type'        => 'textarea',
			'default'     => __( 'Mon – Sat, 9 AM – 6 PM', 'ajs-canvas' ),
			'sanitize'    => 'wp_kses_post',
			'description' => __( 'Right grid. HTML is allowed, e.g. &lt;a href="/shop"&gt;Shop now&lt;/a&gt;. Leave empty to hide this grid.', 'ajs-canvas' ),
		)
	);
	ajs_canvas_setting_control(
		$wp_customize,
		'ajs_canvas_header',
		'header_promo_url',
		__( 'Announcement bar link (left grid)', 'ajs-canvas' ),
		array(
			'type'        => 'url',
			'description' => __( 'Optional. Makes the left grid text clickable (ignored if the text already contains a link).', 'ajs-canvas' ),
		)
	);
	ajs_canvas_setting_control(
		$wp_customize,
		'ajs_canvas_header',
		'header_promo_url_2',
		__( 'Announcement bar link (right grid)', 'ajs-canvas' ),
		array(
			'type'        => 'url',
			'description' => __( 'Optional. Makes the right grid text clickable (ignored if the text already contains a link).', 'ajs-canvas' ),
		)
	);
	ajs_canvas_checkbox_control( $wp_customize, 'ajs_canvas_header', 'header_promo_show', __( 'Show announcement bar', 'ajs-canvas' ), __( 'Uncheck to hide the announcement bar without deleting its text.', 'ajs-canvas' ), 'refresh' );
	ajs_canvas_setting_control(
		$wp_customize,
		'ajs_canvas_header',
		'header_button_text',
		__( 'Button label', 'ajs-canvas' ),
		array(
			'description' => __( 'Call-to-action button shown after the search icon. Leave empty to hide.', 'ajs-canvas' ),
		)
	);
	ajs_canvas_setting_control(
		$wp_customize,
		'ajs_canvas_header',
		'header_button_url',
		__( 'Button link', 'ajs-canvas' ),
		array(
			'type'        => 'url',
			'description' => __( 'Where the header button points (e.g. a contact or shop page).', 'ajs-canvas' ),
		)
	);
	ajs_canvas_setting_control(
		$wp_customize,
		'ajs_canvas_header',
		'header_menu_position',
		__( 'Menu position', 'ajs-canvas' ),
		array(
			'type'        => 'select',
			'default'     => 'left',
			'choices'     => array(
				'left'   => __( 'Left', 'ajs-canvas' ),
				'center' => __( 'Center', 'ajs-canvas' ),
				'right'  => __( 'Right', 'ajs-canvas' ),
			),
			'sanitize'    => 'ajs_canvas_sanitize_menu_position',
			'description' => __( 'Where the primary navigation sits in the header bar.', 'ajs-canvas' ),
		)
	);

	/* ---- Homepage ------------------------------------------------------- */

	/* Which layout the homepage uses when Home is an AJS Builder page. */
	ajs_canvas_setting_control(
		$wp_customize,
		'ajs_canvas_homepage',
		'home_layout',
		__( 'Homepage layout', 'ajs-canvas' ),
		array(
			'type'        => 'select',
			'default'     => 'auto',
			'description' => __( 'Only matters when your homepage was designed with AJS Builder. The builder page is never changed.', 'ajs-canvas' ),
			'choices'     => array(
				'auto'  => __( 'AJS Builder page (when designed with it)', 'ajs-canvas' ),
				'theme' => __( 'Theme homepage sections (below)', 'ajs-canvas' ),
			),
		)
	);

	/* Hero banner. */
	ajs_canvas_setting_control( $wp_customize, 'ajs_canvas_homepage', 'home_hero_image', __( 'Hero background image (desktop)', 'ajs-canvas' ), array( 'type' => 'image' ) );
	ajs_canvas_setting_control( $wp_customize, 'ajs_canvas_homepage', 'home_hero_image_mobile', __( 'Hero background image (mobile)', 'ajs-canvas' ), array( 'type' => 'image' ) );
	ajs_canvas_setting_control(
		$wp_customize,
		'ajs_canvas_homepage',
		'home_hero_overlay',
		__( 'Hero overlay', 'ajs-canvas' ),
		array(
			'type'    => 'select',
			'default' => 'medium',
			'choices' => array(
				'none'   => __( 'None', 'ajs-canvas' ),
				'light'  => __( 'Light', 'ajs-canvas' ),
				'medium' => __( 'Medium', 'ajs-canvas' ),
				'dark'   => __( 'Dark', 'ajs-canvas' ),
			),
		)
	);
	ajs_canvas_setting_control(
		$wp_customize,
		'ajs_canvas_homepage',
		'home_hero_align',
		__( 'Hero text alignment', 'ajs-canvas' ),
		array(
			'type'    => 'select',
			'default' => 'left',
			'choices' => array(
				'left'   => __( 'Left', 'ajs-canvas' ),
				'center' => __( 'Center', 'ajs-canvas' ),
				'right'  => __( 'Right', 'ajs-canvas' ),
			),
		)
	);
	ajs_canvas_setting_control( $wp_customize, 'ajs_canvas_homepage', 'home_hero_title', __( 'Hero heading', 'ajs-canvas' ), array( 'default' => __( 'Raining Offers for Hot Summer!', 'ajs-canvas' ) ) );
	ajs_canvas_setting_control( $wp_customize, 'ajs_canvas_homepage', 'home_hero_text', __( 'Hero description', 'ajs-canvas' ), array( 'type' => 'textarea', 'default' => __( 'Discover the latest styles at exceptional prices.', 'ajs-canvas' ) ) );
	ajs_canvas_setting_control( $wp_customize, 'ajs_canvas_homepage', 'home_hero_btn_text', __( 'Hero button label', 'ajs-canvas' ), array( 'default' => __( 'Shop now', 'ajs-canvas' ) ) );
	ajs_canvas_setting_control( $wp_customize, 'ajs_canvas_homepage', 'home_hero_btn_url', __( 'Hero button link', 'ajs-canvas' ), array( 'type' => 'url' ) );
	ajs_canvas_setting_control( $wp_customize, 'ajs_canvas_homepage', 'home_hero_btn2_text', __( 'Hero secondary button label', 'ajs-canvas' ), array( 'default' => __( 'Explore Collection', 'ajs-canvas' ) ) );
	ajs_canvas_setting_control( $wp_customize, 'ajs_canvas_homepage', 'home_hero_btn2_url', __( 'Hero secondary button link', 'ajs-canvas' ), array( 'type' => 'url' ) );

	/* Optional extra hero slides (leave empty for a single static hero). */
	foreach ( array( 2, 3 ) as $ajs_canvas_slide ) {
		/* translators: %d: hero slide number. */
		$ajs_canvas_slide_label = sprintf( __( 'Hero slide %d', 'ajs-canvas' ), (int) $ajs_canvas_slide );
		ajs_canvas_setting_control( $wp_customize, 'ajs_canvas_homepage', 'home_hero_slide' . $ajs_canvas_slide . '_image', $ajs_canvas_slide_label . ' ' . __( 'background', 'ajs-canvas' ), array( 'type' => 'image' ) );
		ajs_canvas_setting_control( $wp_customize, 'ajs_canvas_homepage', 'home_hero_slide' . $ajs_canvas_slide . '_title', $ajs_canvas_slide_label . ' ' . __( 'heading', 'ajs-canvas' ) );
		ajs_canvas_setting_control( $wp_customize, 'ajs_canvas_homepage', 'home_hero_slide' . $ajs_canvas_slide . '_text', $ajs_canvas_slide_label . ' ' . __( 'description', 'ajs-canvas' ), array( 'type' => 'textarea' ) );
		ajs_canvas_setting_control( $wp_customize, 'ajs_canvas_homepage', 'home_hero_slide' . $ajs_canvas_slide . '_btn_text', $ajs_canvas_slide_label . ' ' . __( 'button label', 'ajs-canvas' ) );
		ajs_canvas_setting_control( $wp_customize, 'ajs_canvas_homepage', 'home_hero_slide' . $ajs_canvas_slide . '_btn_url', $ajs_canvas_slide_label . ' ' . __( 'button link', 'ajs-canvas' ), array( 'type' => 'url' ) );
	}

	/* Promotional category banners. */
	ajs_canvas_setting_control(
		$wp_customize,
		'ajs_canvas_homepage',
		'home_promo_count',
		__( 'Number of promo banners', 'ajs-canvas' ),
		array(
			'type'        => 'number',
			'default'     => 2,
			'input_attrs' => array(
				'min'  => 1,
				'max'  => 4,
				'step' => 1,
			),
		)
	);
	$ajs_canvas_promos = array(
		1 => array(
			'title' => __( 'Clothing collections', 'ajs-canvas' ),
			'text'  => __( 'Everyday essentials and this season’s standouts.', 'ajs-canvas' ),
		),
		2 => array(
			'title' => __( 'Footwear', 'ajs-canvas' ),
			'text'  => __( 'Step into the season in style.', 'ajs-canvas' ),
		),
		3 => array(
			'title' => __( 'Accessories', 'ajs-canvas' ),
			'text'  => __( 'Finish every look with the right details.', 'ajs-canvas' ),
		),
		4 => array(
			'title' => __( 'Seasonal promotions', 'ajs-canvas' ),
			'text'  => __( 'Limited-time offers across the store.', 'ajs-canvas' ),
		),
	);
	foreach ( $ajs_canvas_promos as $ajs_canvas_i => $ajs_canvas_promo ) {
		/* translators: %d: promo banner number. */
		$ajs_canvas_promo_label = sprintf( __( 'Banner %d', 'ajs-canvas' ), (int) $ajs_canvas_i );
		ajs_canvas_setting_control( $wp_customize, 'ajs_canvas_homepage', 'home_promo' . $ajs_canvas_i . '_image', $ajs_canvas_promo_label . ' ' . __( 'image', 'ajs-canvas' ), array( 'type' => 'image' ) );
		ajs_canvas_setting_control( $wp_customize, 'ajs_canvas_homepage', 'home_promo' . $ajs_canvas_i . '_title', $ajs_canvas_promo_label . ' ' . __( 'heading', 'ajs-canvas' ), array( 'default' => $ajs_canvas_promo['title'] ) );
		ajs_canvas_setting_control( $wp_customize, 'ajs_canvas_homepage', 'home_promo' . $ajs_canvas_i . '_text', $ajs_canvas_promo_label . ' ' . __( 'description', 'ajs-canvas' ), array( 'type' => 'textarea', 'default' => $ajs_canvas_promo['text'] ) );
		ajs_canvas_setting_control( $wp_customize, 'ajs_canvas_homepage', 'home_promo' . $ajs_canvas_i . '_btn_text', $ajs_canvas_promo_label . ' ' . __( 'button label', 'ajs-canvas' ), array( 'default' => __( 'Shop now', 'ajs-canvas' ) ) );
		ajs_canvas_setting_control( $wp_customize, 'ajs_canvas_homepage', 'home_promo' . $ajs_canvas_i . '_url', $ajs_canvas_promo_label . ' ' . __( 'link', 'ajs-canvas' ), array( 'type' => 'url' ) );
	}

	/* Featured products. */
	ajs_canvas_setting_control( $wp_customize, 'ajs_canvas_homepage', 'home_featured_title', __( 'Featured products heading', 'ajs-canvas' ), array( 'default' => __( 'Featured products', 'ajs-canvas' ) ) );
	ajs_canvas_setting_control( $wp_customize, 'ajs_canvas_homepage', 'home_featured_subtitle', __( 'Featured products subtitle', 'ajs-canvas' ), array( 'type' => 'textarea' ) );
	ajs_canvas_setting_control(
		$wp_customize,
		'ajs_canvas_homepage',
		'home_featured_source',
		__( 'Products to display', 'ajs-canvas' ),
		array(
			'type'        => 'select',
			'default'     => 'featured',
			'description' => __( 'Choose which products fill the main "Featured products" section.', 'ajs-canvas' ),
			'choices'     => array(
				'featured'    => __( 'Featured products', 'ajs-canvas' ),
				'latest'      => __( 'Latest products', 'ajs-canvas' ),
				'bestsellers' => __( 'Best sellers', 'ajs-canvas' ),
				'sale'        => __( 'On-sale products', 'ajs-canvas' ),
			),
		)
	);
	ajs_canvas_setting_control(
		$wp_customize,
		'ajs_canvas_homepage',
		'home_products_count',
		__( 'Products per section', 'ajs-canvas' ),
		array(
			'type'        => 'number',
			'default'     => 4,
			'input_attrs' => array(
				'min'  => 2,
				'max'  => 12,
				'step' => 1,
			),
		)
	);
	ajs_canvas_checkbox_control( $wp_customize, 'ajs_canvas_homepage', 'home_show_quickview', __( 'Enable quick view', 'ajs-canvas' ), __( 'Adds a quick-view button to product cards.', 'ajs-canvas' ), 'refresh' );
	ajs_canvas_checkbox_control( $wp_customize, 'ajs_canvas_homepage', 'home_show_categories', __( 'Show featured categories', 'ajs-canvas' ), __( 'Requires WooCommerce.', 'ajs-canvas' ), 'refresh' );
	ajs_canvas_checkbox_control( $wp_customize, 'ajs_canvas_homepage', 'home_show_featured', __( 'Show featured products section', 'ajs-canvas' ), __( 'Requires WooCommerce.', 'ajs-canvas' ), 'refresh' );
	ajs_canvas_checkbox_control( $wp_customize, 'ajs_canvas_homepage', 'home_show_bestsellers', __( 'Show best sellers', 'ajs-canvas' ), __( 'Requires WooCommerce.', 'ajs-canvas' ), 'refresh' );
	ajs_canvas_checkbox_control( $wp_customize, 'ajs_canvas_homepage', 'home_show_sale', __( 'Show on-sale products', 'ajs-canvas' ), __( 'Hidden automatically when nothing is on sale.', 'ajs-canvas' ), 'refresh' );

	/* Special offer. */
	ajs_canvas_checkbox_control( $wp_customize, 'ajs_canvas_homepage', 'home_offer_show', __( 'Show special offer section', 'ajs-canvas' ), __( 'A prominent promotional block with an optional countdown.', 'ajs-canvas' ), 'refresh', false );
	ajs_canvas_setting_control( $wp_customize, 'ajs_canvas_homepage', 'home_offer_image', __( 'Special offer image', 'ajs-canvas' ), array( 'type' => 'image' ) );
	ajs_canvas_setting_control( $wp_customize, 'ajs_canvas_homepage', 'home_offer_title', __( 'Special offer heading', 'ajs-canvas' ), array( 'default' => __( 'Season Sale — Up to 50% Off', 'ajs-canvas' ) ) );
	ajs_canvas_setting_control( $wp_customize, 'ajs_canvas_homepage', 'home_offer_text', __( 'Special offer description', 'ajs-canvas' ), array( 'type' => 'textarea', 'default' => __( 'Grab your favourites before the sale ends.', 'ajs-canvas' ) ) );
	ajs_canvas_setting_control( $wp_customize, 'ajs_canvas_homepage', 'home_offer_code', __( 'Discount code', 'ajs-canvas' ), array( 'default' => '' ) );
	ajs_canvas_setting_control( $wp_customize, 'ajs_canvas_homepage', 'home_offer_btn_text', __( 'Special offer button label', 'ajs-canvas' ), array( 'default' => __( 'Shop the sale', 'ajs-canvas' ) ) );
	ajs_canvas_setting_control( $wp_customize, 'ajs_canvas_homepage', 'home_offer_btn_url', __( 'Special offer button link', 'ajs-canvas' ), array( 'type' => 'url' ) );
	ajs_canvas_setting_control(
		$wp_customize,
		'ajs_canvas_homepage',
		'home_offer_deadline',
		__( 'Offer end date', 'ajs-canvas' ),
		array(
			'type'        => 'text',
			'default'     => '',
			'description' => __( 'Format: YYYY-MM-DD HH:MM (site time). A countdown appears only when set and still in the future.', 'ajs-canvas' ),
		)
	);

	ajs_canvas_setting_control( $wp_customize, 'ajs_canvas_homepage', 'home_cta_title', __( 'Bottom call-to-action title', 'ajs-canvas' ), array( 'default' => __( 'Need help choosing the right tool?', 'ajs-canvas' ) ) );
	ajs_canvas_setting_control( $wp_customize, 'ajs_canvas_homepage', 'home_cta_text', __( 'Bottom call-to-action text', 'ajs-canvas' ), array( 'type' => 'textarea', 'default' => __( 'Browse the full range and find exactly what your job needs.', 'ajs-canvas' ) ) );
	ajs_canvas_setting_control( $wp_customize, 'ajs_canvas_homepage', 'home_cta_btn_text', __( 'Bottom button label', 'ajs-canvas' ), array( 'default' => __( 'Shop now', 'ajs-canvas' ) ) );
	ajs_canvas_setting_control( $wp_customize, 'ajs_canvas_homepage', 'home_cta_btn_url', __( 'Bottom button link', 'ajs-canvas' ), array( 'type' => 'url' ) );

	/* ---- Blog & pages --------------------------------------------------- */
	ajs_canvas_checkbox_control( $wp_customize, 'ajs_canvas_blog', 'blog_meta', __( 'Show entry meta', 'ajs-canvas' ), __( 'Date, author and categories.', 'ajs-canvas' ), 'refresh' );
	ajs_canvas_checkbox_control( $wp_customize, 'ajs_canvas_blog', 'breadcrumbs', __( 'Show breadcrumbs', 'ajs-canvas' ), '', 'refresh' );

	/* ---- WooCommerce ---------------------------------------------------- */
	$wp_customize->add_setting(
		'ajs_canvas_wc_products_per_page',
		array(
			'default'           => 12,
			'sanitize_callback' => 'ajs_canvas_sanitize_int',
			'transport'         => 'refresh',
		)
	);
	$wp_customize->add_control(
		'ajs_canvas_wc_products_per_page',
		array(
			'label'       => __( 'Products per page', 'ajs-canvas' ),
			'section'     => 'ajs_canvas_woocommerce',
			'type'        => 'number',
			'input_attrs' => array(
				'min'  => 1,
				'max'  => 100,
				'step' => 1,
			),
		)
	);

	$wp_customize->add_setting(
		'ajs_canvas_wc_shop_columns',
		array(
			'default'           => 3,
			'sanitize_callback' => 'ajs_canvas_sanitize_int',
			'transport'         => 'refresh',
		)
	);
	$wp_customize->add_control(
		'ajs_canvas_wc_shop_columns',
		array(
			'label'       => __( 'Shop columns', 'ajs-canvas' ),
			'description' => __( 'Desktop column count (responsive on mobile).', 'ajs-canvas' ),
			'section'     => 'ajs_canvas_woocommerce',
			'type'        => 'number',
			'input_attrs' => array(
				'min'  => 1,
				'max'  => 6,
				'step' => 1,
			),
		)
	);

	ajs_canvas_checkbox_control( $wp_customize, 'ajs_canvas_woocommerce', 'wc_show_result_count', __( 'Show result count', 'ajs-canvas' ), '', 'refresh' );
	ajs_canvas_checkbox_control( $wp_customize, 'ajs_canvas_woocommerce', 'wc_show_ordering', __( 'Show product ordering', 'ajs-canvas' ), '', 'refresh' );
	ajs_canvas_checkbox_control(
		$wp_customize,
		'ajs_canvas_woocommerce',
		'wc_show_categories',
		__( 'Show category navigation', 'ajs-canvas' ),
		__( 'Display categories above the products on shop and category pages. Parent categories show their child categories.', 'ajs-canvas' ),
		'refresh'
	);
	ajs_canvas_checkbox_control( $wp_customize, 'ajs_canvas_woocommerce', 'wc_show_sale_badge', __( 'Show sale badge', 'ajs-canvas' ), '', 'refresh' );
	ajs_canvas_checkbox_control( $wp_customize, 'ajs_canvas_woocommerce', 'wc_show_product_rating', __( 'Show product ratings', 'ajs-canvas' ), '', 'refresh' );

	ajs_canvas_setting_control(
		$wp_customize,
		'ajs_canvas_woocommerce',
		'wc_gallery_thumbs_position',
		__( 'Product gallery thumbnails', 'ajs-canvas' ),
		array(
			'type'        => 'select',
			'default'     => 'left',
			'sanitize'    => 'ajs_canvas_sanitize_gallery_position',
			'choices'     => array(
				'left'   => __( 'Left', 'ajs-canvas' ),
				'right'  => __( 'Right', 'ajs-canvas' ),
				'bottom' => __( 'Bottom', 'ajs-canvas' ),
			),
			'description' => __( 'Desktop position of the product thumbnails. They stack below the main image on small screens.', 'ajs-canvas' ),
		)
	);

	/* ---- Custom product tab -------------------------------------------- */
	ajs_canvas_checkbox_control(
		$wp_customize,
		'ajs_canvas_woocommerce',
		'wc_custom_tab_enable',
		__( 'Show custom product tab', 'ajs-canvas' ),
		__( 'Adds a tab directly after the Description tab on every product page.', 'ajs-canvas' ),
		'refresh',
		false
	);
	ajs_canvas_setting_control(
		$wp_customize,
		'ajs_canvas_woocommerce',
		'wc_custom_tab_title',
		__( 'Custom tab title', 'ajs-canvas' ),
		array(
			'type'        => 'text',
			'default'     => __( 'Custom Tab', 'ajs-canvas' ),
			'description' => __( 'Leave blank to hide the tab even when it is enabled.', 'ajs-canvas' ),
		)
	);
	ajs_canvas_setting_control(
		$wp_customize,
		'ajs_canvas_woocommerce',
		'wc_custom_tab_content',
		__( 'Custom tab content', 'ajs-canvas' ),
		array(
			'type'        => 'textarea',
			'sanitize'    => 'wp_kses_post',
			'description' => __( 'HTML is allowed, e.g. &lt;h3&gt;Details&lt;/h3&gt;&lt;p&gt;Text&lt;/p&gt;. Shortcodes work too.', 'ajs-canvas' ),
		)
	);

	/* ---- Shop / product colours ---------------------------------------- */
	foreach ( ajs_canvas_wc_color_tokens() as $key => $token ) {
		$id = 'ajs_canvas_' . $key;
		$wp_customize->add_setting(
			$id,
			array(
				'default'           => $token['default'],
				'type'              => 'theme_mod',
				'capability'        => 'edit_theme_options',
				'transport'         => 'postMessage',
				'sanitize_callback' => 'sanitize_hex_color',
			)
		);
		$wp_customize->add_control(
			new WP_Customize_Color_Control(
				$wp_customize,
				$id,
				array(
					'label'       => $token['label'],
					'description' => $token['description'],
					'section'     => 'ajs_canvas_woocommerce',
					'settings'    => $id,
				)
			)
		);
	}

	$wp_customize->add_setting(
		'ajs_canvas_wc_related_count',
		array(
			'default'           => 3,
			'sanitize_callback' => 'ajs_canvas_sanitize_int',
			'transport'         => 'refresh',
		)
	);
	$wp_customize->add_control(
		'ajs_canvas_wc_related_count',
		array(
			'label'       => __( 'Related products count', 'ajs-canvas' ),
			'section'     => 'ajs_canvas_woocommerce',
			'type'        => 'number',
			'input_attrs' => array(
				'min'  => 0,
				'max'  => 12,
				'step' => 1,
			),
		)
	);

	$wp_customize->add_setting(
		'ajs_canvas_wc_upsells_count',
		array(
			'default'           => 3,
			'sanitize_callback' => 'ajs_canvas_sanitize_int',
			'transport'         => 'refresh',
		)
	);
	$wp_customize->add_control(
		'ajs_canvas_wc_upsells_count',
		array(
			'label'       => __( 'Upsells count', 'ajs-canvas' ),
			'section'     => 'ajs_canvas_woocommerce',
			'type'        => 'number',
			'input_attrs' => array(
				'min'  => 0,
				'max'  => 12,
				'step' => 1,
			),
		)
	);

	$wp_customize->add_setting(
		'ajs_canvas_wc_cross_sells_count',
		array(
			'default'           => 3,
			'sanitize_callback' => 'ajs_canvas_sanitize_int',
			'transport'         => 'refresh',
		)
	);
	$wp_customize->add_control(
		'ajs_canvas_wc_cross_sells_count',
		array(
			'label'       => __( 'Cross-sells count', 'ajs-canvas' ),
			'section'     => 'ajs_canvas_woocommerce',
			'type'        => 'number',
			'input_attrs' => array(
				'min'  => 0,
				'max'  => 12,
				'step' => 1,
			),
		)
	);

	$wp_customize->add_setting(
		'ajs_canvas_excerpt_length',
		array(
			'default'           => 40,
			'sanitize_callback' => 'ajs_canvas_sanitize_int',
			'transport'         => 'refresh',
		)
	);
	$wp_customize->add_control(
		'ajs_canvas_excerpt_length',
		array(
			'label'       => __( 'Excerpt length', 'ajs-canvas' ),
			'description' => __( 'Words shown on post cards.', 'ajs-canvas' ),
			'section'     => 'ajs_canvas_blog',
			'type'        => 'number',
			'input_attrs' => array(
				'min'  => 5,
				'max'  => 120,
				'step' => 1,
			),
		)
	);

	$wp_customize->add_setting(
		'ajs_canvas_read_more',
		array(
			'default'           => __( 'Read more', 'ajs-canvas' ),
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'refresh',
		)
	);
	$wp_customize->add_control(
		'ajs_canvas_read_more',
		array(
			'label'   => __( '“Read more” label', 'ajs-canvas' ),
			'section' => 'ajs_canvas_blog',
			'type'    => 'text',
		)
	);

	/* ---- Footer --------------------------------------------------------- */
	$wp_customize->add_setting(
		'ajs_canvas_footer_text',
		array(
			'default'           => __( '© {year} {site}. All rights reserved.', 'ajs-canvas' ),
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'postMessage',
		)
	);
	$wp_customize->add_control(
		'ajs_canvas_footer_text',
		array(
			'label'       => __( 'Copyright text', 'ajs-canvas' ),
			'description' => __( 'Use {year} for the current year and {site} for the site name.', 'ajs-canvas' ),
			'section'     => 'ajs_canvas_footer',
			'type'        => 'text',
		)
	);
	ajs_canvas_checkbox_control( $wp_customize, 'ajs_canvas_footer', 'footer_menu', __( 'Show footer menu', 'ajs-canvas' ), __( 'Requires a menu assigned to the Footer menu location.', 'ajs-canvas' ), 'refresh' );
	ajs_canvas_setting_control(
		$wp_customize,
		'ajs_canvas_footer',
		'footer_about',
		__( 'About / brand text', 'ajs-canvas' ),
		array(
			'type'    => 'textarea',
			'default' => __( 'Quality products, honest prices and friendly support.', 'ajs-canvas' ),
		)
	);
	ajs_canvas_setting_control( $wp_customize, 'ajs_canvas_footer', 'footer_phone', __( 'Phone', 'ajs-canvas' ) );
	ajs_canvas_setting_control( $wp_customize, 'ajs_canvas_footer', 'footer_email', __( 'Email', 'ajs-canvas' ) );
	ajs_canvas_setting_control( $wp_customize, 'ajs_canvas_footer', 'footer_address', __( 'Address', 'ajs-canvas' ), array( 'type' => 'textarea' ) );
	ajs_canvas_setting_control( $wp_customize, 'ajs_canvas_footer', 'footer_facebook', __( 'Facebook URL', 'ajs-canvas' ), array( 'type' => 'url' ) );
	ajs_canvas_setting_control( $wp_customize, 'ajs_canvas_footer', 'footer_instagram', __( 'Instagram URL', 'ajs-canvas' ), array( 'type' => 'url' ) );
	ajs_canvas_setting_control( $wp_customize, 'ajs_canvas_footer', 'footer_youtube', __( 'YouTube URL', 'ajs-canvas' ), array( 'type' => 'url' ) );
}

add_action( 'customize_register', 'ajs_canvas_customize_register' );

/**
 * Add a styling-token control (colour, number, select, url) bound to a
 * `ajs_canvas_<key>` theme mod.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager.
 * @param string               $section      Section id.
 * @param string               $key          Token key from Ajs_Canvas_Styles::schema().
 * @param string               $label        Control label.
 * @param array                $preview      Preview map (setting id => config).
 * @param array                $overrides    Optional overrides (choices, input_attrs, description).
 * @return void
 */
function ajs_canvas_token_control( $wp_customize, $section, $key, $label, $preview, $overrides = array() ) {
	if ( ! class_exists( 'Ajs_Canvas_Styles' ) ) {
		return;
	}

	$type    = Ajs_Canvas_Styles::type( $key );
	$id      = Ajs_Canvas_Styles::PREFIX . $key;
	$default = Ajs_Canvas_Styles::default_for( $key );

	$wp_customize->add_setting(
		$id,
		array(
			'default'           => $default,
			'type'              => 'theme_mod',
			'capability'        => 'edit_theme_options',
			'transport'         => isset( $preview[ $id ] ) ? 'postMessage' : 'refresh',
			'sanitize_callback' => static function ( $value ) use ( $key ) {
				return Ajs_Canvas_Styles::sanitize_value( $key, $value );
			},
		)
	);

	$control = array(
		'label'    => $label,
		'section'  => $section,
		'settings' => $id,
	);
	if ( ! empty( $overrides['description'] ) ) {
		$control['description'] = $overrides['description'];
	}

	if ( 'color' === $type ) {
		$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, $id, $control ) );
		return;
	}

	if ( ! empty( $overrides['choices'] ) && in_array( $type, array( 'enum', 'text' ), true ) ) {
		$control['type']    = 'select';
		$control['choices'] = $overrides['choices'];
	} elseif ( in_array( $type, array( 'int', 'float' ), true ) ) {
		$control['type']        = 'number';
		$control['input_attrs'] = isset( $overrides['input_attrs'] ) ? $overrides['input_attrs'] : array();
	} elseif ( 'url' === $type ) {
		$control['type'] = 'url';
	} else {
		$control['type'] = 'text';
	}

	$wp_customize->add_control( $id, $control );
}

/**
 * Add a boolean checkbox control bound to a `ajs_canvas_<key>` theme mod.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager.
 * @param string               $section      Section id.
 * @param string               $key          Option key.
 * @param string               $label        Control label.
 * @param string               $description  Optional description.
 * @param string               $transport    postMessage|refresh.
 * @param bool                 $default      Default boolean value.
 * @return void
 */
function ajs_canvas_checkbox_control( $wp_customize, $section, $key, $label, $description = '', $transport = 'refresh', $default = true ) {
	$id = 'ajs_canvas_' . $key;
	$wp_customize->add_setting(
		$id,
		array(
			'default'           => $default,
			'sanitize_callback' => 'wp_validate_boolean',
			'transport'         => $transport,
		)
	);
	$control = array(
		'label'   => $label,
		'section' => $section,
		'type'    => 'checkbox',
	);
	if ( '' !== $description ) {
		$control['description'] = $description;
	}
	$wp_customize->add_control( $id, $control );
}

/**
 * Add a simple text/textarea/url/number/image control bound to a
 * `ajs_canvas_<key>` theme mod.
 *
 * @param WP_Customize_Manager $wp_customize Customizer manager.
 * @param string               $section      Section id.
 * @param string               $key          Option key.
 * @param string               $label        Control label.
 * @param array                $args         Optional: type, default, description, input_attrs, sanitize.
 * @return void
 */
function ajs_canvas_setting_control( $wp_customize, $section, $key, $label, $args = array() ) {
	$id       = 'ajs_canvas_' . $key;
	$type     = isset( $args['type'] ) ? $args['type'] : 'text';
	$default  = isset( $args['default'] ) ? $args['default'] : '';
	$sanitize = isset( $args['sanitize'] ) ? $args['sanitize'] : '';

	if ( '' === $sanitize ) {
		switch ( $type ) {
			case 'url':
				$sanitize = 'esc_url_raw';
				break;
			case 'textarea':
				$sanitize = 'sanitize_textarea_field';
				break;
			case 'number':
				$sanitize = 'ajs_canvas_sanitize_int';
				break;
			default:
				$sanitize = 'sanitize_text_field';
		}
	}

	$wp_customize->add_setting(
		$id,
		array(
			'default'           => $default,
			'sanitize_callback' => $sanitize,
			'transport'         => 'refresh',
		)
	);

	$control = array(
		'label'   => $label,
		'section' => $section,
	);
	if ( ! empty( $args['description'] ) ) {
		$control['description'] = $args['description'];
	}

	if ( 'image' === $type ) {
		$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, $id, $control ) );
		return;
	}

	$control['type'] = $type;
	if ( ! empty( $args['choices'] ) ) {
		$control['choices'] = $args['choices'];
	}
	if ( ! empty( $args['input_attrs'] ) ) {
		$control['input_attrs'] = $args['input_attrs'];
	}
	$wp_customize->add_control( $id, $control );
}

/* -------------------------------------------------------------------------
 * Sanitizers
 * ---------------------------------------------------------------------- */

/**
 * Sanitize the sidebar position.
 *
 * @param string $value Raw value.
 * @return string
 */
function ajs_canvas_sanitize_sidebar( $value ) {
	return in_array( $value, array( 'right', 'left', 'none' ), true ) ? $value : 'right';
}

/**
 * Sanitize the header menu position.
 *
 * @param string $value Raw value.
 * @return string
 */
function ajs_canvas_sanitize_menu_position( $value ) {
	return in_array( $value, array( 'left', 'center', 'right' ), true ) ? $value : 'left';
}

/**
 * Sanitize the product gallery thumbnail position.
 *
 * @param string $value Raw value.
 * @return string
 */
function ajs_canvas_sanitize_gallery_position( $value ) {
	return in_array( $value, array( 'left', 'right', 'bottom' ), true ) ? $value : 'left';
}

/**
 * Sanitize a positive integer.
 *
 * @param mixed $value Raw value.
 * @return int
 */
function ajs_canvas_sanitize_int( $value ) {
	return max( 0, (int) $value );
}

/* -------------------------------------------------------------------------
 * Front-end integration
 * ---------------------------------------------------------------------- */

/**
 * Theme CSS custom properties derived from the styling tokens.
 *
 * Always emitted so the Customizer colours/typography drive the theme itself,
 * independent of the (optional) builder plugin.
 *
 * @return string
 */
function ajs_canvas_theme_vars_css() {
	if ( ! class_exists( 'Ajs_Canvas_Styles' ) ) {
		return '';
	}

	$vars = array();
	foreach ( ajs_canvas_var_map() as $key => $var ) {
		if ( 'style_font_heading' === $key && '' === (string) Ajs_Canvas_Styles::get( $key ) ) {
			$value = Ajs_Canvas_Styles::css_value( 'style_font_body', Ajs_Canvas_Styles::get( 'style_font_body' ) );
		} else {
			$value = Ajs_Canvas_Styles::css_value( $key, Ajs_Canvas_Styles::get( $key ) );
		}
		if ( '' !== $value ) {
			$vars[ $var ] = $value;
		}
	}

	if ( ! $vars ) {
		return '';
	}

	$css = ':root{';
	foreach ( $vars as $name => $value ) {
		$css .= $name . ':' . $value . ';';
	}
	return $css . '}';
}

/**
 * Body classes for the active theme options.
 *
 * @param array $classes Body classes.
 * @return array
 */
function ajs_canvas_options_body_class( $classes ) {
	if ( ajs_canvas_sticky_header() ) {
		$classes[] = 'ajs-canvas-sticky-header';
	}
	if ( ajs_canvas_show_header_search() ) {
		$classes[] = 'ajs-canvas-has-header-search';
	}

	$position = ajs_canvas_sidebar_position();
	if ( 'none' === $position ) {
		$classes[] = 'ajs-canvas-no-sidebar';
	} elseif ( 'left' === $position && is_active_sidebar( 'sidebar-1' ) ) {
		$classes[] = 'ajs-canvas-sidebar-left';
	}

	return $classes;
}
add_filter( 'body_class', 'ajs_canvas_options_body_class' );

/**
 * Trim post-card excerpts to the configured length.
 *
 * @param int $length Default length.
 * @return int
 */
function ajs_canvas_excerpt_length( $length ) {
	$custom = (int) ajs_canvas_option( 'excerpt_length', 40 );
	return $custom > 0 ? $custom : $length;
}
add_filter( 'excerpt_length', 'ajs_canvas_excerpt_length', 20 );

/* -------------------------------------------------------------------------
 * Customizer assets
 * ---------------------------------------------------------------------- */

/**
 * Enqueue the live-preview script.
 *
 * @return void
 */
function ajs_canvas_customize_preview_assets() {
	wp_enqueue_script(
		'ajs-canvas-customize-preview',
		AJS_CANVAS_URI . 'assets/js/customize-preview.js',
		array( 'customize-preview' ),
		AJS_CANVAS_VERSION . '.' . filemtime( AJS_CANVAS_DIR . 'assets/js/customize-preview.js' ),
		true
	);

	wp_localize_script( 'ajs-canvas-customize-preview', 'ajsCanvasPreview', ajs_canvas_preview_map() );
	wp_localize_script(
		'ajs-canvas-customize-preview',
		'ajsCanvasPreviewData',
		array(
			'year'     => gmdate( 'Y' ),
			'siteName' => get_bloginfo( 'name' ),
			'fontUrls' => Ajs_Canvas_Styles::font_urls(),
		)
	);
}
add_action( 'customize_preview_init', 'ajs_canvas_customize_preview_assets' );

/**
 * Enqueue the customizer control script (preset application).
 *
 * @return void
 */
function ajs_canvas_customize_controls_assets() {
	wp_enqueue_script(
		'ajs-canvas-customize-controls',
		AJS_CANVAS_URI . 'assets/js/customize-controls.js',
		array( 'customize-controls' ),
		AJS_CANVAS_VERSION,
		true
	);

	$presets    = Ajs_Canvas_Styles::presets();
	$defaults   = Ajs_Canvas_Styles::defaults();
	$for_script = array();
	foreach ( $presets as $name => $tokens ) {
		$for_script[ $name ] = array_merge( $defaults, $tokens );
	}

	wp_localize_script(
		'ajs-canvas-customize-controls',
		'ajsCanvasControls',
		array(
			'presets'   => $for_script,
			'tokenKeys' => array_keys( Ajs_Canvas_Styles::schema() ),
		)
	);
}
add_action( 'customize_controls_enqueue_scripts', 'ajs_canvas_customize_controls_assets' );
