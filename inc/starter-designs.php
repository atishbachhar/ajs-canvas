<?php
/**
 * Starter designs: ready-made looks with demo photos.
 *
 * A starter design is a full look in one click: colours, fonts and buttons
 * (the same tokens as a design preset) plus the homepage layout and content —
 * hero slides, promo banners, special offer, call to action, announcement
 * bar and header button — with bundled demo photos.
 *
 * Applying one saves the current values first, so "Undo" restores the
 * previous look exactly. Nothing else on the site (pages, products, menus)
 * is touched.
 *
 * Demo photos are CC0 (public domain) from pxhere.com; see readme.txt.
 *
 * @package Ajs_Canvas
 */

defined( 'ABSPATH' ) || exit;

/**
 * Theme mod holding the values saved before the last starter design.
 */
const AJS_CANVAS_STARTER_BACKUP = 'ajs_canvas_starter_backup';

/**
 * Backup key for the AJS Builder settings (Global Styling) snapshot.
 */
const AJS_CANVAS_STARTER_BUILDER_KEY = '__ajs_builder_settings';

/**
 * Should the homepage show the theme's sections even though the front page
 * was designed with AJS Builder? ("Homepage layout" = theme sections.)
 *
 * @return bool
 */
function ajs_canvas_home_uses_theme_layout() {
	return 'theme' === ajs_canvas_option( 'home_layout', 'auto' );
}

/**
 * Let the theme's front-page.php render the homepage instead of the AJS
 * Builder page template when "Homepage layout" is set to theme sections.
 *
 * @param bool $render Whether AJS Builder supplies the template.
 * @return bool
 */
function ajs_canvas_home_layout_builder_template( $render ) {
	if ( $render && ajs_canvas_home_uses_theme_layout() && is_front_page() && ! is_home() ) {
		return false;
	}
	return $render;
}
add_filter( 'ajs_builder_render_frontend', 'ajs_canvas_home_layout_builder_template' );

/**
 * Is the static front page designed with AJS Builder?
 *
 * @return bool
 */
function ajs_canvas_front_page_is_builder() {
	$front = (int) get_option( 'page_on_front' );
	return 'page' === get_option( 'show_on_front' ) && $front && function_exists( 'ajs_canvas_has_builder_content' ) && ajs_canvas_has_builder_content( $front );
}

/**
 * Copy the design tokens into AJS Builder's Global Styling, which owns the
 * shared --ajs-* colours and fonts while the plugin is active.
 *
 * @param array $tokens Tokens.
 * @return void
 */
function ajs_canvas_starter_sync_builder_tokens( $tokens ) {
	if ( ! class_exists( 'Ajs_Builder_Settings' ) || ! class_exists( 'Ajs_Builder_Styles' ) ) {
		return;
	}
	$data = array();
	foreach ( array_keys( Ajs_Builder_Styles::schema() ) as $key ) {
		if ( array_key_exists( $key, $tokens ) ) {
			$data[ $key ] = $tokens[ $key ];
		}
	}
	if ( $data ) {
		Ajs_Builder_Settings::update( $data );
	}
}

/**
 * URL of a bundled starter image.
 *
 * @param string $slug Design slug (folder name).
 * @param string $file File name.
 * @return string
 */
function ajs_canvas_starter_image( $slug, $file ) {
	return AJS_CANVAS_URI . 'assets/images/starter/' . $slug . '/' . $file;
}

/**
 * Link for "quote" / "contact" buttons: the Contact page when one exists,
 * otherwise empty (the homepage then falls back to the shop link).
 *
 * @return string
 */
function ajs_canvas_starter_contact_url() {
	foreach ( array( 'contact', 'contact-us', 'get-a-quote', 'request-a-quote' ) as $path ) {
		$page = get_page_by_path( $path );
		if ( $page && 'publish' === $page->post_status ) {
			return (string) get_permalink( $page );
		}
	}
	return '';
}

/**
 * The starter designs.
 *
 * Each design: name, description, highlights (shown on the card), tokens
 * (style tokens, as in a design preset) and options (theme options without
 * the "ajs_canvas_" prefix).
 *
 * @return array
 */
function ajs_canvas_starter_designs() {
	$contact = ajs_canvas_starter_contact_url();

	$designs = array(
		'industrial' => array(
			'name'        => __( 'Industrial Supply', 'ajs-canvas' ),
			'description' => __( 'Trust-focused B2B look for manufacturers, traders and industrial suppliers. Safety-orange accents on steel navy, quote-driven buttons.', 'ajs-canvas' ),
			'highlights'  => array(
				__( '3 hero slides: welding, warehouse, process plant', 'ajs-canvas' ),
				__( '4 category banners: fasteners, gauges, machinery, services', 'ajs-canvas' ),
				__( 'Bulk-order offer and "Request a quote" buttons', 'ajs-canvas' ),
			),
			'tokens'      => array(
				'style_color_primary'       => '#c2410c',
				'style_color_primary_dark'  => '#9a3412',
				'style_color_accent'        => '#f59e0b',
				'style_color_ink'           => '#0f172a',
				'style_color_body'          => '#334155',
				'style_color_muted'         => '#64748b',
				'style_color_bg'            => '#ffffff',
				'style_color_surface'       => '#f1f5f9',
				'style_color_border'        => '#e2e8f0',
				'style_color_dark'          => '#111827',
				'style_color_dark_soft'     => '#1f2937',
				'style_font_body'           => Ajs_Canvas_Styles::font_stack( 'body' ),
				'style_font_heading'        => '',
				'style_font_weight_heading' => 800,
				'style_line_height_heading' => 1.15,
				'style_link'                => '#c2410c',
				'style_link_hover'          => '#9a3412',
				'style_button_bg'           => '#c2410c',
				'style_button_text'         => '#ffffff',
				'style_button_hover_bg'     => '#9a3412',
				'style_button_radius'       => 4,
				'style_radius'              => 6,
				'style_shadow'              => 'sm',
				'style_space'               => 48,
				'style_webfonts_url'        => '',
			),
			'options'     => array(
				'header_promo_text'      => __( 'Bulk & project pricing available — request a quote today', 'ajs-canvas' ),
				'header_promo_url'       => $contact,
				'header_promo_text_2'    => __( 'Fast dispatch across India', 'ajs-canvas' ),
				'header_promo_url_2'     => '',
				'header_promo_show'      => true,
				'header_promo_bg'        => '#111827',
				'header_promo_color'     => '#fbbf24',
				'header_button_text'     => __( 'Request a Quote', 'ajs-canvas' ),
				'header_button_url'      => $contact,

				'home_hero_image'        => ajs_canvas_starter_image( 'industrial', 'hero-1.webp' ),
				'home_hero_image_mobile' => ajs_canvas_starter_image( 'industrial', 'hero-1-mobile.webp' ),
				'home_hero_overlay'      => 'dark',
				'home_hero_align'        => 'left',
				'home_hero_title'        => __( 'Industrial Supplies, Delivered On Time', 'ajs-canvas' ),
				'home_hero_text'         => __( 'Pipes, valves, fasteners and machine spares from trusted manufacturers — with bulk pricing and fast dispatch.', 'ajs-canvas' ),
				'home_hero_btn_text'     => __( 'Browse Catalogue', 'ajs-canvas' ),
				'home_hero_btn_url'      => '',
				'home_hero_btn2_text'    => __( 'Request a Quote', 'ajs-canvas' ),
				'home_hero_btn2_url'     => $contact,
				'home_hero_slide2_image'    => ajs_canvas_starter_image( 'industrial', 'hero-2.webp' ),
				'home_hero_slide2_title'    => __( 'Ready Stock. Fast Dispatch.', 'ajs-canvas' ),
				'home_hero_slide2_text'     => __( 'Thousands of items in stock at our warehouse, packed and shipped within 24 hours.', 'ajs-canvas' ),
				'home_hero_slide2_btn_text' => __( 'Shop In-Stock Items', 'ajs-canvas' ),
				'home_hero_slide2_btn_url'  => '',
				'home_hero_slide3_image'    => ajs_canvas_starter_image( 'industrial', 'hero-3.webp' ),
				'home_hero_slide3_title'    => __( 'Built for Heavy-Duty Projects', 'ajs-canvas' ),
				'home_hero_slide3_text'     => __( 'From plant maintenance to new installations, we supply certified materials for every job.', 'ajs-canvas' ),
				'home_hero_slide3_btn_text' => __( 'Talk to an Expert', 'ajs-canvas' ),
				'home_hero_slide3_btn_url'  => $contact,

				'home_promo_count'       => 4,
				'home_promo1_image'      => ajs_canvas_starter_image( 'industrial', 'promo-1.webp' ),
				'home_promo1_title'      => __( 'Fasteners & Fittings', 'ajs-canvas' ),
				'home_promo1_text'       => __( 'Bolts, nuts, washers and anchors in every grade.', 'ajs-canvas' ),
				'home_promo1_btn_text'   => __( 'View range', 'ajs-canvas' ),
				'home_promo1_url'        => '',
				'home_promo2_image'      => ajs_canvas_starter_image( 'industrial', 'promo-2.webp' ),
				'home_promo2_title'      => __( 'Gauges & Instruments', 'ajs-canvas' ),
				'home_promo2_text'       => __( 'Pressure gauges, meters and control instruments.', 'ajs-canvas' ),
				'home_promo2_btn_text'   => __( 'View range', 'ajs-canvas' ),
				'home_promo2_url'        => '',
				'home_promo3_image'      => ajs_canvas_starter_image( 'industrial', 'promo-3.webp' ),
				'home_promo3_title'      => __( 'Machinery & Spares', 'ajs-canvas' ),
				'home_promo3_text'       => __( 'Gears, bearings and drive components.', 'ajs-canvas' ),
				'home_promo3_btn_text'   => __( 'View range', 'ajs-canvas' ),
				'home_promo3_url'        => '',
				'home_promo4_image'      => ajs_canvas_starter_image( 'industrial', 'promo-4.webp' ),
				'home_promo4_title'      => __( 'Installation & Service', 'ajs-canvas' ),
				'home_promo4_text'       => __( 'On-site installation and maintenance support.', 'ajs-canvas' ),
				'home_promo4_btn_text'   => __( 'Book a visit', 'ajs-canvas' ),
				'home_promo4_url'        => $contact,

				'home_featured_title'    => __( 'Popular Industrial Products', 'ajs-canvas' ),
				'home_featured_subtitle' => __( 'Trusted by contractors, plants and maintenance teams.', 'ajs-canvas' ),
				'home_featured_source'   => 'featured',

				'home_offer_show'        => true,
				'home_offer_image'       => ajs_canvas_starter_image( 'industrial', 'offer.webp' ),
				'home_offer_title'       => __( 'Bulk Order Savings', 'ajs-canvas' ),
				'home_offer_text'        => __( 'Special pricing on project quantities of pipes, fittings and fasteners. Ask for a custom quote on large orders.', 'ajs-canvas' ),
				'home_offer_code'        => '',
				'home_offer_btn_text'    => __( 'Get a Bulk Quote', 'ajs-canvas' ),
				'home_offer_btn_url'     => $contact,
				'home_offer_deadline'    => '',

				'home_cta_title'         => __( 'Need a custom quote or technical advice?', 'ajs-canvas' ),
				'home_cta_text'          => __( 'Our team helps you pick the right material, grade and size for your application.', 'ajs-canvas' ),
				'home_cta_btn_text'      => __( 'Contact Our Team', 'ajs-canvas' ),
				'home_cta_btn_url'       => $contact,
			),
		),
		'tech'       => array(
			'name'        => __( 'Tech Store', 'ajs-canvas' ),
			'description' => __( 'Bold electronics storefront for gadgets, audio and devices. Electric blue with violet accents, pill buttons and soft shadows.', 'ajs-canvas' ),
			'highlights'  => array(
				__( '3 hero slides: audio, laptops, all devices', 'ajs-canvas' ),
				__( '4 category banners: phones, audio, cameras, accessories', 'ajs-canvas' ),
				__( 'Mega-sale offer and expert-help call to action', 'ajs-canvas' ),
			),
			'tokens'      => array(
				'style_color_primary'       => '#2563eb',
				'style_color_primary_dark'  => '#1d4ed8',
				'style_color_accent'        => '#7c3aed',
				'style_color_ink'           => '#0b1020',
				'style_color_body'          => '#374151',
				'style_color_muted'         => '#6b7280',
				'style_color_bg'            => '#ffffff',
				'style_color_surface'       => '#f3f4f6',
				'style_color_border'        => '#e5e7eb',
				'style_color_dark'          => '#0b1020',
				'style_color_dark_soft'     => '#111827',
				'style_font_body'           => Ajs_Canvas_Styles::font_stack( 'body' ),
				'style_font_heading'        => '',
				'style_font_weight_heading' => 800,
				'style_line_height_heading' => 1.15,
				'style_link'                => '#2563eb',
				'style_link_hover'          => '#1d4ed8',
				'style_button_bg'           => '#2563eb',
				'style_button_text'         => '#ffffff',
				'style_button_hover_bg'     => '#1d4ed8',
				'style_button_radius'       => 80,
				'style_radius'              => 14,
				'style_shadow'              => 'md',
				'style_space'               => 44,
				'style_webfonts_url'        => '',
			),
			'options'     => array(
				'header_promo_text'      => __( 'Free delivery on orders over ₹999 · 1-year warranty on every device', 'ajs-canvas' ),
				'header_promo_url'       => '',
				'header_promo_text_2'    => __( 'Easy returns within 7 days', 'ajs-canvas' ),
				'header_promo_url_2'     => '',
				'header_promo_show'      => true,
				'header_promo_bg'        => '#0b1020',
				'header_promo_color'     => '#93c5fd',
				'header_button_text'     => __( "Today's Deals", 'ajs-canvas' ),
				'header_button_url'      => function_exists( 'wc_get_page_permalink' ) ? (string) wc_get_page_permalink( 'shop' ) : '',

				'home_hero_image'        => ajs_canvas_starter_image( 'tech', 'hero-1.webp' ),
				'home_hero_image_mobile' => ajs_canvas_starter_image( 'tech', 'hero-1-mobile.webp' ),
				'home_hero_overlay'      => 'medium',
				'home_hero_align'        => 'left',
				'home_hero_title'        => __( 'Sound That Moves You', 'ajs-canvas' ),
				'home_hero_text'         => __( 'Headphones, speakers and DJ gear — engineered for deep bass and crystal-clear highs.', 'ajs-canvas' ),
				'home_hero_btn_text'     => __( 'Shop Audio', 'ajs-canvas' ),
				'home_hero_btn_url'      => '',
				'home_hero_btn2_text'    => __( 'View All Deals', 'ajs-canvas' ),
				'home_hero_btn2_url'     => '',
				'home_hero_slide2_image'    => ajs_canvas_starter_image( 'tech', 'hero-2.webp' ),
				'home_hero_slide2_title'    => __( 'Work Smarter, Anywhere', 'ajs-canvas' ),
				'home_hero_slide2_text'     => __( 'Thin, light laptops and accessories for work, study and play.', 'ajs-canvas' ),
				'home_hero_slide2_btn_text' => __( 'Shop Laptops', 'ajs-canvas' ),
				'home_hero_slide2_btn_url'  => '',
				'home_hero_slide3_image'    => ajs_canvas_starter_image( 'tech', 'hero-3.webp' ),
				'home_hero_slide3_title'    => __( 'One Store. Every Device.', 'ajs-canvas' ),
				'home_hero_slide3_text'     => __( 'Laptops, tablets and phones from top brands with easy EMI options.', 'ajs-canvas' ),
				'home_hero_slide3_btn_text' => __( 'Explore Devices', 'ajs-canvas' ),
				'home_hero_slide3_btn_url'  => '',

				'home_promo_count'       => 4,
				'home_promo1_image'      => ajs_canvas_starter_image( 'tech', 'promo-1.webp' ),
				'home_promo1_title'      => __( 'Smartphones', 'ajs-canvas' ),
				'home_promo1_text'       => __( 'The latest phones with genuine warranty.', 'ajs-canvas' ),
				'home_promo1_btn_text'   => __( 'Shop now', 'ajs-canvas' ),
				'home_promo1_url'        => '',
				'home_promo2_image'      => ajs_canvas_starter_image( 'tech', 'promo-2.webp' ),
				'home_promo2_title'      => __( 'Headphones & Audio', 'ajs-canvas' ),
				'home_promo2_text'       => __( 'Wireless, noise-cancelling and studio sound.', 'ajs-canvas' ),
				'home_promo2_btn_text'   => __( 'Shop now', 'ajs-canvas' ),
				'home_promo2_url'        => '',
				'home_promo3_image'      => ajs_canvas_starter_image( 'tech', 'promo-3.webp' ),
				'home_promo3_title'      => __( 'Cameras', 'ajs-canvas' ),
				'home_promo3_text'       => __( 'Capture every moment in stunning detail.', 'ajs-canvas' ),
				'home_promo3_btn_text'   => __( 'Shop now', 'ajs-canvas' ),
				'home_promo3_url'        => '',
				'home_promo4_image'      => ajs_canvas_starter_image( 'tech', 'promo-4.webp' ),
				'home_promo4_title'      => __( 'Parts & Accessories', 'ajs-canvas' ),
				'home_promo4_text'       => __( 'Chargers, cables, cases and spare parts.', 'ajs-canvas' ),
				'home_promo4_btn_text'   => __( 'Shop now', 'ajs-canvas' ),
				'home_promo4_url'        => '',

				'home_featured_title'    => __( 'Trending Gadgets', 'ajs-canvas' ),
				'home_featured_subtitle' => __( 'Hand-picked favourites our customers love this week.', 'ajs-canvas' ),
				'home_featured_source'   => 'featured',

				'home_offer_show'        => true,
				'home_offer_image'       => ajs_canvas_starter_image( 'tech', 'offer.webp' ),
				'home_offer_title'       => __( 'Mega Tech Sale', 'ajs-canvas' ),
				'home_offer_text'        => __( 'Limited-time prices on audio, wearables and accessories.', 'ajs-canvas' ),
				'home_offer_code'        => '',
				'home_offer_btn_text'    => __( 'Shop the Sale', 'ajs-canvas' ),
				'home_offer_btn_url'     => '',
				'home_offer_deadline'    => '',

				'home_cta_title'         => __( 'Not sure which device is right for you?', 'ajs-canvas' ),
				'home_cta_text'          => __( 'Ask our tech experts for honest, no-pressure advice.', 'ajs-canvas' ),
				'home_cta_btn_text'      => __( 'Get Expert Help', 'ajs-canvas' ),
				'home_cta_btn_url'       => $contact,
			),
		),
	);

	/**
	 * Filter the starter designs.
	 *
	 * Each design needs name, description, tokens and options; a preview
	 * image is read from assets/images/starter/<slug>/preview.webp unless
	 * a 'preview' URL is given.
	 *
	 * @param array $designs Designs keyed by slug.
	 */
	return apply_filters( 'ajs_canvas_starter_designs', $designs );
}

/**
 * Card preview image URL for a design.
 *
 * @param string $slug   Design slug.
 * @param array  $design Design data.
 * @return string
 */
function ajs_canvas_starter_preview( $slug, $design ) {
	if ( ! empty( $design['preview'] ) ) {
		return (string) $design['preview'];
	}
	return ajs_canvas_starter_image( $slug, 'preview.webp' );
}

/**
 * Sanitize one starter option value by its type.
 *
 * @param mixed $value Value.
 * @return mixed
 */
function ajs_canvas_starter_clean( $value ) {
	if ( is_bool( $value ) || is_int( $value ) ) {
		return $value;
	}
	$value = (string) $value;
	if ( preg_match( '#^https?://#i', $value ) ) {
		return esc_url_raw( $value );
	}
	if ( preg_match( '/^#[0-9a-f]{3,6}$/i', $value ) ) {
		return (string) sanitize_hex_color( $value );
	}
	return sanitize_textarea_field( $value );
}

/**
 * Apply a starter design (saves the current values first for undo).
 *
 * @param string $slug Design slug.
 * @return bool
 */
function ajs_canvas_apply_starter_design( $slug ) {
	$designs = ajs_canvas_starter_designs();
	if ( ! isset( $designs[ $slug ] ) ) {
		return false;
	}
	$design = $designs[ $slug ];
	$prefix = Ajs_Canvas_Styles::PREFIX;
	$tokens = array_merge( Ajs_Canvas_Styles::defaults(), (array) $design['tokens'] );
	// Show the theme homepage sections even when Home is an AJS Builder page.
	$opts   = array_merge( (array) $design['options'], array( 'home_layout' => 'theme' ) );

	// Snapshot everything we are about to change (null = was not set).
	$keys   = array_merge( array_keys( $tokens ), array_keys( $opts ), array( 'preset', 'starter' ) );
	$backup = array();
	foreach ( $keys as $key ) {
		$backup[ $key ] = get_theme_mod( $prefix . $key, null );
	}
	if ( class_exists( 'Ajs_Builder_Settings' ) ) {
		$backup[ AJS_CANVAS_STARTER_BUILDER_KEY ] = get_option( Ajs_Builder_Settings::OPTION, null );
	}
	// Applying again (or another design) keeps the values from before the
	// first starter design, so Undo always returns to the original look.
	$previous = get_theme_mod( AJS_CANVAS_STARTER_BACKUP, array() );
	if ( is_array( $previous ) && $previous ) {
		$backup = array_merge( $backup, $previous );
	}
	set_theme_mod( AJS_CANVAS_STARTER_BACKUP, $backup );
	ajs_canvas_starter_sync_builder_tokens( $tokens );

	foreach ( $tokens as $key => $raw ) {
		set_theme_mod( $prefix . $key, Ajs_Canvas_Styles::sanitize_value( $key, $raw ) );
	}
	foreach ( $opts as $key => $raw ) {
		set_theme_mod( $prefix . sanitize_key( $key ), ajs_canvas_starter_clean( $raw ) );
	}
	set_theme_mod( $prefix . 'preset', (string) $design['name'] );
	set_theme_mod( $prefix . 'starter', $slug );

	/**
	 * Fires after a starter design is applied.
	 *
	 * @param string $slug   Design slug.
	 * @param array  $design Design data.
	 */
	do_action( 'ajs_canvas_starter_design_applied', $slug, $design );
	return true;
}

/**
 * Restore the values saved before the last starter design.
 *
 * @return bool
 */
function ajs_canvas_undo_starter_design() {
	$backup = get_theme_mod( AJS_CANVAS_STARTER_BACKUP, array() );
	if ( ! is_array( $backup ) || ! $backup ) {
		return false;
	}
	$prefix = Ajs_Canvas_Styles::PREFIX;
	if ( array_key_exists( AJS_CANVAS_STARTER_BUILDER_KEY, $backup ) ) {
		$saved = $backup[ AJS_CANVAS_STARTER_BUILDER_KEY ];
		unset( $backup[ AJS_CANVAS_STARTER_BUILDER_KEY ] );
		if ( class_exists( 'Ajs_Builder_Settings' ) ) {
			if ( is_array( $saved ) ) {
				Ajs_Builder_Settings::update( $saved );
			} else {
				delete_option( Ajs_Builder_Settings::OPTION );
			}
		}
	}
	foreach ( $backup as $key => $value ) {
		if ( null === $value ) {
			remove_theme_mod( $prefix . $key );
		} else {
			set_theme_mod( $prefix . $key, $value );
		}
	}
	remove_theme_mod( AJS_CANVAS_STARTER_BACKUP );
	return true;
}

/**
 * Can the last starter design be undone?
 *
 * @return bool
 */
function ajs_canvas_starter_can_undo() {
	$backup = get_theme_mod( AJS_CANVAS_STARTER_BACKUP, array() );
	return is_array( $backup ) && ! empty( $backup );
}

/**
 * Make each starter design's colours and fonts available as a regular
 * design preset too (style only, e.g. in the Customizer).
 *
 * @param array $presets Presets keyed by name.
 * @return array
 */
function ajs_canvas_starter_style_presets( $presets ) {
	foreach ( ajs_canvas_starter_designs() as $design ) {
		if ( ! isset( $presets[ $design['name'] ] ) ) {
			$presets[ $design['name'] ] = (array) $design['tokens'];
		}
	}
	return $presets;
}
add_filter( 'ajs_canvas_style_presets', 'ajs_canvas_starter_style_presets' );

/**
 * Inline CSS custom properties that let a card draw a mini mock-up in a
 * preset's colours.
 *
 * @param array $tokens Preset tokens (merged over defaults).
 * @return string
 */
function ajs_canvas_preset_card_style( $tokens ) {
	$map = array(
		'--p-primary' => 'style_color_primary',
		'--p-accent'  => 'style_color_accent',
		'--p-ink'     => 'style_color_ink',
		'--p-body'    => 'style_color_body',
		'--p-bg'      => 'style_color_bg',
		'--p-surface' => 'style_color_surface',
		'--p-border'  => 'style_color_border',
		'--p-dark'    => 'style_color_dark',
		'--p-btn'     => 'style_button_bg',
		'--p-btn-txt' => 'style_button_text',
	);
	$css = '';
	foreach ( $map as $var => $key ) {
		$hex = isset( $tokens[ $key ] ) ? sanitize_hex_color( (string) $tokens[ $key ] ) : '';
		if ( $hex ) {
			$css .= $var . ':' . $hex . ';';
		}
	}
	$radius  = isset( $tokens['style_button_radius'] ) ? min( 40, (int) $tokens['style_button_radius'] ) : 0;
	$cradius = isset( $tokens['style_radius'] ) ? min( 16, (int) $tokens['style_radius'] ) : 0;
	$font    = isset( $tokens['style_font_body'] ) ? Ajs_Canvas_Styles::css_value( 'style_font_body', $tokens['style_font_body'] ) : '';
	$css    .= '--p-btn-radius:' . $radius . 'px;--p-radius:' . $cradius . 'px;';
	if ( '' !== $font ) {
		$css .= '--p-font:' . $font . ';';
	}
	return $css;
}

/**
 * Colour swatches for a card.
 *
 * @param array $tokens Tokens.
 * @return void
 */
function ajs_canvas_preset_swatches( $tokens ) {
	echo '<span class="ajs-design-card__swatches" aria-hidden="true">';
	foreach ( array( 'style_color_primary', 'style_color_accent', 'style_color_dark', 'style_color_surface', 'style_color_ink' ) as $key ) {
		$hex = isset( $tokens[ $key ] ) ? sanitize_hex_color( (string) $tokens[ $key ] ) : '';
		if ( $hex ) {
			printf( '<span style="background:%s"></span>', esc_attr( $hex ) );
		}
	}
	echo '</span>';
}

/**
 * Render the Starter designs gallery (Theme Options tab).
 *
 * @param string $action Form action URL.
 * @return void
 */
function ajs_canvas_starter_designs_section( $action ) {
	$designs = ajs_canvas_starter_designs();
	if ( ! $designs ) {
		return;
	}
	$active  = (string) ajs_canvas_option( 'starter', '' );
	$notice  = isset( $_GET['starter'] ) ? sanitize_key( wp_unslash( $_GET['starter'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$confirm = __( 'Apply this starter design? It replaces your colours, fonts, homepage sections, announcement bar and header button. You can undo it afterwards.', 'ajs-canvas' );
	?>
	<div class="ajs-canvas-presets ajs-starter-designs">
		<h2 class="ajs-canvas-options__title"><?php esc_html_e( 'Starter designs', 'ajs-canvas' ); ?></h2>
		<p class="description"><?php esc_html_e( 'A complete look in one click: colours, fonts and buttons plus a ready-made homepage with demo photos and text. Your pages, products and menus are not changed.', 'ajs-canvas' ); ?></p>

		<?php if ( 'applied' === $notice ) : ?>
			<div class="notice notice-success inline"><p>
				<?php esc_html_e( 'Starter design applied.', 'ajs-canvas' ); ?>
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" rel="noopener"><?php esc_html_e( 'View homepage', 'ajs-canvas' ); ?></a>
			</p></div>
		<?php elseif ( 'undone' === $notice ) : ?>
			<div class="notice notice-success inline"><p><?php esc_html_e( 'Your previous design was restored.', 'ajs-canvas' ); ?></p></div>
		<?php endif; ?>

		<?php if ( ajs_canvas_front_page_is_builder() ) : ?>
			<div class="notice notice-info inline"><p>
				<?php if ( ajs_canvas_home_uses_theme_layout() ) : ?>
					<?php esc_html_e( 'Your homepage shows the theme sections below. Your AJS Builder "Home" page is kept unchanged; to show it again, set Customize → AJS Canvas Options → Homepage → Homepage layout to "AJS Builder page", or use Undo.', 'ajs-canvas' ); ?>
				<?php else : ?>
					<?php esc_html_e( 'Your homepage is an AJS Builder page. Applying a starter design switches the homepage to the theme sections and copies the colours and fonts into AJS Builder Global Styling. The builder page itself is kept, and Undo switches everything back.', 'ajs-canvas' ); ?>
				<?php endif; ?>
			</p></div>
		<?php endif; ?>

		<?php if ( ! get_option( 'page_on_front' ) ) : ?>
			<div class="notice notice-info inline"><p>
				<?php esc_html_e( 'The homepage sections appear when a static page is set as your homepage.', 'ajs-canvas' ); ?>
				<a href="<?php echo esc_url( admin_url( 'options-reading.php' ) ); ?>"><?php esc_html_e( 'Reading settings', 'ajs-canvas' ); ?></a>
			</p></div>
		<?php endif; ?>

		<form method="post" action="<?php echo esc_url( $action ); ?>">
			<?php wp_nonce_field( 'ajs_canvas_theme_options', 'ajs_canvas_theme_options_nonce' ); ?>
			<div class="ajs-design-grid ajs-design-grid--starter">
				<?php
				foreach ( $designs as $slug => $design ) :
					$tokens  = array_merge( Ajs_Canvas_Styles::defaults(), (array) $design['tokens'] );
					$opts    = (array) $design['options'];
					$current = $active === $slug;
					?>
					<article class="ajs-design-card ajs-design-card--starter<?php echo $current ? ' is-active' : ''; ?>" style="<?php echo esc_attr( ajs_canvas_preset_card_style( $tokens ) ); ?>">
						<div class="ajs-design-card__shot">
							<img src="<?php echo esc_url( ajs_canvas_starter_preview( $slug, $design ) ); ?>" alt="" loading="lazy" width="640" height="400" />
							<div class="ajs-design-card__mock" aria-hidden="true">
								<span class="ajs-design-card__bar"></span>
								<span class="ajs-design-card__nav"><i></i><i></i><i></i><b></b></span>
								<span class="ajs-design-card__headline"><?php echo esc_html( isset( $opts['home_hero_title'] ) ? $opts['home_hero_title'] : $design['name'] ); ?></span>
								<span class="ajs-design-card__btns"><b></b><i></i></span>
							</div>
							<?php if ( $current ) : ?>
								<span class="ajs-design-card__badge"><?php esc_html_e( 'Active', 'ajs-canvas' ); ?></span>
							<?php endif; ?>
						</div>
						<div class="ajs-design-card__tiles" aria-hidden="true">
							<?php for ( $i = 1; $i <= 4; $i++ ) : ?>
								<?php if ( ! empty( $opts[ 'home_promo' . $i . '_image' ] ) ) : ?>
									<img src="<?php echo esc_url( $opts[ 'home_promo' . $i . '_image' ] ); ?>" alt="" loading="lazy" width="90" height="60" />
								<?php endif; ?>
							<?php endfor; ?>
						</div>
						<div class="ajs-design-card__body">
							<h3><?php echo esc_html( $design['name'] ); ?> <?php ajs_canvas_preset_swatches( $tokens ); ?></h3>
							<p><?php echo esc_html( $design['description'] ); ?></p>
							<?php if ( ! empty( $design['highlights'] ) ) : ?>
								<ul>
									<?php foreach ( (array) $design['highlights'] as $item ) : ?>
										<li><?php echo esc_html( $item ); ?></li>
									<?php endforeach; ?>
								</ul>
							<?php endif; ?>
							<button type="submit" name="ajs_canvas_apply_starter" value="<?php echo esc_attr( $slug ); ?>" class="button button-primary" onclick="return confirm('<?php echo esc_js( $confirm ); ?>');">
								<?php echo $current ? esc_html__( 'Re-apply design', 'ajs-canvas' ) : esc_html__( 'Apply design', 'ajs-canvas' ); ?>
							</button>
						</div>
					</article>
				<?php endforeach; ?>
			</div>
			<?php if ( ajs_canvas_starter_can_undo() ) : ?>
				<p class="ajs-starter-designs__undo">
					<button type="submit" name="ajs_canvas_undo_starter" value="1" class="button"><?php esc_html_e( 'Undo last starter design', 'ajs-canvas' ); ?></button>
					<span class="description"><?php esc_html_e( 'Restores the colours, fonts and homepage settings you had before your first starter design.', 'ajs-canvas' ); ?></span>
				</p>
			<?php endif; ?>
		</form>
		<p class="description ajs-starter-designs__credit"><?php esc_html_e( 'Demo photos are public domain (CC0) and can be replaced any time in Customize → AJS Canvas Options → Homepage.', 'ajs-canvas' ); ?></p>
	</div>
	<?php
}
