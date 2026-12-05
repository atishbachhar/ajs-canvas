<?php
/**
 * AJS Builder content on the WooCommerce shop (catalog) page.
 *
 * Design the WooCommerce "Shop" page with AJS Builder, then choose where that
 * content shows in Customizer → WooCommerce → "Shop page builder content":
 *   - Off               the normal catalog only,
 *   - Above products    builder content at full width above the breadcrumbs (default),
 *   - Below products    builder content after the product grid,
 *   - Replace catalog   builder content only, like any builder page.
 *
 * "Replace catalog" falls back to the normal product list on page 2+, product
 * searches and filtered / sorted views, so pagination and filters keep working.
 *
 * Works only when the AJS Builder plugin is active; otherwise nothing changes.
 *
 * @package Ajs_Canvas
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'WooCommerce' ) ) {
	return;
}

/**
 * Allowed modes and their labels.
 *
 * @return array
 */
function ajs_canvas_wc_shop_builder_modes() {
	return array(
		'off'     => __( 'Off (products only)', 'ajs-canvas' ),
		'above'   => __( 'Above products', 'ajs-canvas' ),
		'below'   => __( 'Below products', 'ajs-canvas' ),
		'replace' => __( 'Replace catalog (builder content only)', 'ajs-canvas' ),
	);
}

/**
 * Sanitize the mode.
 *
 * @param string $value Raw value.
 * @return string
 */
function ajs_canvas_sanitize_wc_shop_builder( $value ) {
	return array_key_exists( $value, ajs_canvas_wc_shop_builder_modes() ) ? $value : 'off';
}

/**
 * The WooCommerce Shop page ID, when the builder can be used on it.
 *
 * @return int
 */
function ajs_canvas_wc_shop_page_id() {
	if ( ! function_exists( 'ajs_canvas_builder_active' ) || ! ajs_canvas_builder_active() ) {
		return 0;
	}
	$id = (int) wc_get_page_id( 'shop' );
	return ( $id > 0 && 'page' === get_post_type( $id ) ) ? $id : 0;
}

/**
 * Is this request the builder editor previewing the Shop page?
 *
 * @return bool
 */
function ajs_canvas_wc_shop_builder_is_preview() {
	$id = ajs_canvas_wc_shop_page_id();
	return $id
		&& class_exists( 'Ajs_Builder_Frontend' )
		&& Ajs_Builder_Frontend::is_preview()
		&& current_user_can( 'edit_post', $id );
}

/**
 * Is the shop showing a filtered, sorted, searched or paged product list?
 *
 * @return bool
 */
function ajs_canvas_wc_shop_is_filtered() {
	if ( is_paged() || is_search() ) {
		return true;
	}
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Read-only check of query args.
	foreach ( array_keys( $_GET ) as $key ) {
		$key = (string) $key;
		if (
			in_array( $key, array( 'orderby', 'min_price', 'max_price', 'rating_filter', 'product_cat', 'product_tag' ), true )
			|| str_starts_with( $key, 'filter_' )
			|| str_starts_with( $key, 'query_type_' )
		) {
			return true;
		}
	}
	return false;
}

/**
 * Where builder content shows on the current request: '', above, below or replace.
 *
 * @return string
 */
function ajs_canvas_wc_shop_builder_position() {
	static $position = null;
	if ( null !== $position ) {
		return $position;
	}
	$position = '';

	$id = ajs_canvas_wc_shop_page_id();
	if ( ! $id || ! is_shop() ) {
		return $position;
	}

	$mode = ajs_canvas_sanitize_wc_shop_builder( ajs_canvas_option( 'wc_shop_builder', 'above' ) );

	// The editor always needs the canvas, even before the option is turned on.
	if ( ajs_canvas_wc_shop_builder_is_preview() ) {
		$position = in_array( $mode, array( 'above', 'below' ), true ) ? $mode : 'replace';
		return $position;
	}

	if ( 'off' === $mode || ! ajs_canvas_has_builder_content( $id ) ) {
		return $position;
	}

	if ( 'replace' === $mode && ajs_canvas_wc_shop_is_filtered() ) {
		return $position;
	}

	$position = $mode;
	return $position;
}

/**
 * Builder content markup for the Shop page.
 *
 * @return string
 */
function ajs_canvas_wc_shop_builder_markup() {
	$id = ajs_canvas_wc_shop_page_id();
	if ( ! $id ) {
		return '';
	}
	// On the shop archive the current post is a product; render as the Shop page
	// so widgets that read the current post (title, image...) use the page.
	global $post;
	$original = $post;
	$post     = get_post( $id ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- Restored below.
	setup_postdata( $post );

	$html = Ajs_Builder_Render::document( Ajs_Builder_Document::get( $id ) );

	$post = $original; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- Restoring.
	if ( $post ) {
		setup_postdata( $post );
	}

	return '<div class="ajs-builder-content ajs-shop-builder ajs-shop-builder--' . esc_attr( ajs_canvas_wc_shop_builder_position() ) . '" data-ajs-canvas>' . $html . '</div>';
}

/**
 * Print the builder content (used for the above / below positions).
 *
 * @return void
 */
function ajs_canvas_wc_shop_builder_output() {
	echo ajs_canvas_wc_shop_builder_markup(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Rendered and escaped by AJS Builder.
}

/**
 * Hook the content into the shop page.
 *
 * @return void
 */
function ajs_canvas_wc_shop_builder_hooks() {
	$position = ajs_canvas_wc_shop_builder_position();

	if ( 'above' === $position ) {
		// Before the theme wrapper (10), so it sits above the breadcrumbs at full width.
		add_action( 'woocommerce_before_main_content', 'ajs_canvas_wc_shop_builder_output', 5 );
	} elseif ( 'below' === $position ) {
		// After the sidebar + product layout closes (5), before the theme wrapper closes (10).
		add_action( 'woocommerce_after_main_content', 'ajs_canvas_wc_shop_builder_output', 6 );
	}
}
add_action( 'wp', 'ajs_canvas_wc_shop_builder_hooks', 20 );

/**
 * Keep the builder design out of the shop hero.
 *
 * AJS Builder copies the rendered design into the Shop page's post_content,
 * and WooCommerce prints that content as the shop description (inside the
 * hero). When the Shop page is built with the builder, skip that description;
 * the design itself shows only where the option above places it.
 *
 * @return void
 */
function ajs_canvas_wc_shop_builder_hide_description() {
	if ( ! is_shop() ) {
		return;
	}
	$id = (int) wc_get_page_id( 'shop' );
	if ( $id <= 0 ) {
		return;
	}

	// Builder page, or a page whose content is a builder copy (e.g. a duplicated page).
	$content = (string) get_post_field( 'post_content', $id );
	$is_copy = false !== strpos( $content, 'ajs-builder-content' ) || false !== strpos( $content, 'class="ajs-b-' );

	if ( $is_copy || ajs_canvas_has_builder_content( $id ) ) {
		remove_action( 'woocommerce_archive_description', 'woocommerce_product_archive_description', 10 );
	}
}
add_action( 'wp', 'ajs_canvas_wc_shop_builder_hide_description', 20 );

/**
 * Is the hero banner turned on for the shop page?
 *
 * @return bool
 */
function ajs_canvas_wc_show_shop_hero() {
	return (bool) ajs_canvas_option( 'wc_shop_hero', true );
}

/**
 * Is the hero banner turned on for product category / tag pages?
 *
 * @return bool
 */
function ajs_canvas_wc_show_taxonomy_hero() {
	return (bool) ajs_canvas_option( 'wc_taxonomy_hero', true );
}

/**
 * Hide the hero banner on the shop page and/or product category / tag pages.
 *
 * On category / tag pages WooCommerce's plain title and description come back
 * in its place, so the page keeps its heading.
 *
 * @return void
 */
function ajs_canvas_wc_shop_hero_toggle() {
	if ( is_shop() && ! ajs_canvas_wc_show_shop_hero() ) {
		// Added by ajs_canvas_wc_premium_layout() in inc/woocommerce.php.
		remove_action( 'woocommerce_before_main_content', 'ajs_canvas_wc_archive_hero', 12 );
	} elseif ( is_product_taxonomy() && ! ajs_canvas_wc_show_taxonomy_hero() ) {
		remove_action( 'woocommerce_before_main_content', 'ajs_canvas_wc_archive_hero', 12 );
		if ( function_exists( 'woocommerce_product_taxonomy_archive_header' ) ) {
			add_action( 'woocommerce_shop_loop_header', 'woocommerce_product_taxonomy_archive_header', 10 );
		}
	}
}
add_action( 'wp', 'ajs_canvas_wc_shop_hero_toggle', 20 );

/**
 * Use the builder-only template for "Replace catalog".
 *
 * @param string $template Template path.
 * @return string
 */
function ajs_canvas_wc_shop_builder_template( $template ) {
	if ( 'replace' !== ajs_canvas_wc_shop_builder_position() ) {
		return $template;
	}
	$custom = AJS_CANVAS_DIR . 'woocommerce/archive-product-builder.php';
	return file_exists( $custom ) ? $custom : $template;
}
add_filter( 'template_include', 'ajs_canvas_wc_shop_builder_template', 100 );

/**
 * Load the builder's front-end styles on the shop page when needed.
 *
 * The plugin only loads them on builder pages, so add them here (once).
 *
 * @return void
 */
function ajs_canvas_wc_shop_builder_assets() {
	if ( '' === ajs_canvas_wc_shop_builder_position() || ! defined( 'AJS_BUILDER_URL' ) ) {
		return;
	}
	if ( wp_style_is( 'ajs-builder', 'enqueued' ) ) {
		return;
	}

	$ver = defined( 'AJS_BUILDER_VERSION' ) ? AJS_BUILDER_VERSION : AJS_CANVAS_VERSION;
	wp_enqueue_style( 'ajs-builder', AJS_BUILDER_URL . 'assets/css/builder-frontend.css', array(), $ver );
	wp_enqueue_script( 'ajs-builder', AJS_BUILDER_URL . 'assets/js/builder-frontend.js', array(), $ver, true );

	if ( class_exists( 'Ajs_Builder_Styles' ) ) {
		$webfonts = Ajs_Builder_Styles::webfonts_url();
		if ( '' !== $webfonts ) {
			wp_enqueue_style( 'ajs-builder-webfonts', $webfonts, array(), $ver );
		}
		$css = Ajs_Builder_Styles::css();
		if ( '' !== $css ) {
			wp_add_inline_style( 'ajs-builder', $css );
		}
	}
}
add_action( 'wp_enqueue_scripts', 'ajs_canvas_wc_shop_builder_assets', 20 );

/**
 * Spacing between builder content and the product grid.
 *
 * @return void
 */
function ajs_canvas_wc_shop_builder_inline_css() {
	// "Above" sits outside the page container at full width, so it needs no gap;
	// "below" sits under the product grid.
	if ( 'below' !== ajs_canvas_wc_shop_builder_position() ) {
		return;
	}
	wp_add_inline_style(
		wp_style_is( 'ajs-canvas-woocommerce', 'enqueued' ) ? 'ajs-canvas-woocommerce' : 'ajs-canvas',
		'.ajs-shop-builder--below{margin-top:var(--ajs-canvas-space,40px)}'
	);
}
add_action( 'wp_enqueue_scripts', 'ajs_canvas_wc_shop_builder_inline_css', 30 );

/**
 * Body classes for styling hooks.
 *
 * @param array $classes Classes.
 * @return array
 */
function ajs_canvas_wc_shop_builder_body_class( $classes ) {
	$position = ajs_canvas_wc_shop_builder_position();
	if ( '' !== $position ) {
		$classes[] = 'ajs-shop-has-builder';
		$classes[] = 'ajs-shop-builder-' . $position;
		if ( 'replace' === $position ) {
			$classes[] = 'ajs-builder-page';
		}
	}
	return $classes;
}
add_filter( 'body_class', 'ajs_canvas_wc_shop_builder_body_class' );

/**
 * Customizer option under WooCommerce.
 *
 * @param WP_Customize_Manager $wp_customize Customizer.
 * @return void
 */
function ajs_canvas_wc_shop_builder_customize( $wp_customize ) {
	if ( ! $wp_customize->get_section( 'ajs_canvas_woocommerce' ) ) {
		return;
	}

	$description = __( 'Show content designed with AJS Builder on the shop page. Design it by opening the WooCommerce Shop page with "Edit with Builder".', 'ajs-canvas' );
	$shop_id     = ajs_canvas_wc_shop_page_id();
	if ( ! function_exists( 'ajs_canvas_builder_active' ) || ! ajs_canvas_builder_active() ) {
		$description = __( 'Needs the AJS Builder plugin to be active.', 'ajs-canvas' );
	} elseif ( ! $shop_id ) {
		$description = __( 'Set a Shop page first in WooCommerce → Settings → Products.', 'ajs-canvas' );
	} else {
		$edit_url     = admin_url( 'admin.php?page=ajs-builder&action=edit&post=' . $shop_id );
		$description .= ' <a href="' . esc_url( $edit_url ) . '" target="_blank" rel="noopener">' . esc_html__( 'Edit Shop page with Builder', 'ajs-canvas' ) . '</a>';
	}

	$wp_customize->add_setting(
		'ajs_canvas_wc_shop_builder',
		array(
			'default'           => 'above',
			'sanitize_callback' => 'ajs_canvas_sanitize_wc_shop_builder',
			'transport'         => 'refresh',
		)
	);
	$wp_customize->add_control(
		'ajs_canvas_wc_shop_builder',
		array(
			'label'       => __( 'Shop page builder content', 'ajs-canvas' ),
			'description' => $description,
			'section'     => 'ajs_canvas_woocommerce',
			'type'        => 'select',
			'choices'     => ajs_canvas_wc_shop_builder_modes(),
			'priority'    => 1,
		)
	);

	$wp_customize->add_setting(
		'ajs_canvas_wc_shop_hero',
		array(
			'default'           => true,
			'sanitize_callback' => 'wp_validate_boolean',
			'transport'         => 'refresh',
		)
	);
	$wp_customize->add_control(
		'ajs_canvas_wc_shop_hero',
		array(
			'label'       => __( 'Show hero banner on shop page', 'ajs-canvas' ),
			'description' => __( 'The "Our Store" banner with the page title.', 'ajs-canvas' ),
			'section'     => 'ajs_canvas_woocommerce',
			'type'        => 'checkbox',
			'priority'    => 2,
		)
	);

	$wp_customize->add_setting(
		'ajs_canvas_wc_taxonomy_hero',
		array(
			'default'           => true,
			'sanitize_callback' => 'wp_validate_boolean',
			'transport'         => 'refresh',
		)
	);
	$wp_customize->add_control(
		'ajs_canvas_wc_taxonomy_hero',
		array(
			'label'       => __( 'Show hero banner on category & tag pages', 'ajs-canvas' ),
			'description' => __( 'When off, a plain title and description show instead.', 'ajs-canvas' ),
			'section'     => 'ajs_canvas_woocommerce',
			'type'        => 'checkbox',
			'priority'    => 3,
		)
	);
}
add_action( 'customize_register', 'ajs_canvas_wc_shop_builder_customize', 20 );

/**
 * "Shop page display" box on the WooCommerce Shop page's edit screen.
 *
 * Same settings as the Customizer (stored as theme mods), so both places
 * always show the same values.
 *
 * @param string  $post_type Post type.
 * @param WP_Post $post      Post being edited.
 * @return void
 */
function ajs_canvas_wc_shop_display_meta_box( $post_type, $post = null ) {
	if ( 'page' !== $post_type || ! $post instanceof WP_Post || (int) wc_get_page_id( 'shop' ) !== (int) $post->ID ) {
		return;
	}
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}
	add_meta_box(
		'ajs-canvas-shop-display',
		__( 'Shop page display', 'ajs-canvas' ),
		'ajs_canvas_wc_shop_display_meta_box_html',
		'page',
		'side',
		'high'
	);
}
add_action( 'add_meta_boxes', 'ajs_canvas_wc_shop_display_meta_box', 10, 2 );

/**
 * Meta box markup.
 *
 * @param WP_Post $post Shop page.
 * @return void
 */
function ajs_canvas_wc_shop_display_meta_box_html( $post ) {
	wp_nonce_field( 'ajs_canvas_shop_display', 'ajs_canvas_shop_display_nonce' );
	$mode = ajs_canvas_sanitize_wc_shop_builder( ajs_canvas_option( 'wc_shop_builder', 'above' ) );
	?>
	<p>
		<label>
			<input type="checkbox" name="ajs_canvas_wc_shop_hero" value="1" <?php checked( ajs_canvas_wc_show_shop_hero() ); ?> />
			<?php esc_html_e( 'Show hero banner', 'ajs-canvas' ); ?>
		</label>
		<br /><span class="description"><?php esc_html_e( 'The "Our Store" banner with the page title.', 'ajs-canvas' ); ?></span>
	</p>
	<p>
		<label for="ajs-canvas-wc-shop-builder"><strong><?php esc_html_e( 'Builder content', 'ajs-canvas' ); ?></strong></label>
		<select id="ajs-canvas-wc-shop-builder" name="ajs_canvas_wc_shop_builder" style="width:100%">
			<?php foreach ( ajs_canvas_wc_shop_builder_modes() as $value => $label ) : ?>
				<option value="<?php echo esc_attr( $value ); ?>" <?php selected( $mode, $value ); ?>><?php echo esc_html( $label ); ?></option>
			<?php endforeach; ?>
		</select>
	</p>
	<?php if ( ajs_canvas_wc_shop_page_id() ) : ?>
		<p>
			<a class="button" href="<?php echo esc_url( admin_url( 'admin.php?page=ajs-builder&action=edit&post=' . $post->ID ) ); ?>"><?php esc_html_e( 'Edit with Builder', 'ajs-canvas' ); ?></a>
		</p>
	<?php endif; ?>
	<?php
}

/**
 * Save the meta box values (as theme mods).
 *
 * @param int $post_id Post ID.
 * @return void
 */
function ajs_canvas_wc_shop_display_save( $post_id ) {
	if (
		! isset( $_POST['ajs_canvas_shop_display_nonce'] )
		|| ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ajs_canvas_shop_display_nonce'] ) ), 'ajs_canvas_shop_display' )
		|| ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE )
		|| wp_is_post_revision( $post_id )
		|| (int) wc_get_page_id( 'shop' ) !== (int) $post_id
		|| ! current_user_can( 'edit_theme_options' )
	) {
		return;
	}

	set_theme_mod( 'ajs_canvas_wc_shop_hero', ! empty( $_POST['ajs_canvas_wc_shop_hero'] ) );

	if ( isset( $_POST['ajs_canvas_wc_shop_builder'] ) ) {
		set_theme_mod( 'ajs_canvas_wc_shop_builder', ajs_canvas_sanitize_wc_shop_builder( sanitize_key( wp_unslash( $_POST['ajs_canvas_wc_shop_builder'] ) ) ) );
	}
}
add_action( 'save_post_page', 'ajs_canvas_wc_shop_display_save' );
