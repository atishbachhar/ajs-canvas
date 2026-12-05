<?php
/**
 * AJS Canvas — premium WooCommerce presentation.
 *
 * Adds the markup used by the premium shop and product styles:
 *   - a hero banner for the shop and product category / tag pages,
 *   - a category label and a "-xx%" sale badge on product cards,
 *   - a category eyebrow, trust badges and quantity +/- buttons on product pages.
 *
 * Styles live in assets/css/woocommerce.css, behaviour in assets/js/woocommerce.js.
 *
 * @package Ajs_Canvas
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'WooCommerce' ) ) {
	return;
}

/**
 * Small script for the quantity stepper and mobile filter toggle.
 *
 * @return void
 */
function ajs_canvas_wc_premium_scripts() {
	if ( ! is_woocommerce() && ! is_cart() ) {
		return;
	}
	wp_enqueue_script( 'ajs-canvas-woocommerce', AJS_CANVAS_URI . 'assets/js/woocommerce.js', array(), AJS_CANVAS_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'ajs_canvas_wc_premium_scripts', 20 );

/**
 * Swap WooCommerce's plain archive title for the hero banner.
 *
 * @return void
 */
function ajs_canvas_wc_premium_layout() {
	if ( is_shop() || is_product_taxonomy() ) {
		remove_action( 'woocommerce_shop_loop_header', 'woocommerce_product_taxonomy_archive_header', 10 );
		// Priority 12: after the theme wrapper (10), before the sidebar layout (15).
		add_action( 'woocommerce_before_main_content', 'ajs_canvas_wc_archive_hero', 12 );
	}
}
add_action( 'wp', 'ajs_canvas_wc_premium_layout' );

/**
 * Hero banner for the shop and product taxonomy archives.
 *
 * @return void
 */
function ajs_canvas_wc_archive_hero() {
	$image_url = '';
	if ( is_product_taxonomy() ) {
		$thumb_id = (int) get_term_meta( get_queried_object_id(), 'thumbnail_id', true );
		if ( $thumb_id ) {
			$image_url = (string) wp_get_attachment_image_url( $thumb_id, 'large' );
		}
	}

	$count = (int) $GLOBALS['wp_query']->found_posts;
	?>
	<header class="ajs-shop-hero<?php echo $image_url ? ' ajs-shop-hero--has-image' : ''; ?>">
		<div class="ajs-shop-hero__text">
			<span class="ajs-shop-hero__eyebrow">
				<?php echo is_shop() ? esc_html__( 'Our Store', 'ajs-canvas' ) : esc_html__( 'Category', 'ajs-canvas' ); ?>
			</span>
			<?php if ( apply_filters( 'woocommerce_show_page_title', true ) ) : ?>
				<h1 class="ajs-shop-hero__title woocommerce-products-header__title page-title"><?php woocommerce_page_title(); ?></h1>
			<?php endif; ?>
			<div class="ajs-shop-hero__desc">
				<?php do_action( 'woocommerce_archive_description' ); ?>
			</div>
			<?php if ( $count ) : ?>
				<span class="ajs-shop-hero__count">
					<?php
					/* translators: %s: number of products. */
					echo esc_html( sprintf( _n( '%s product', '%s products', $count, 'ajs-canvas' ), number_format_i18n( $count ) ) );
					?>
				</span>
			<?php endif; ?>
		</div>
		<?php if ( $image_url ) : ?>
			<div class="ajs-shop-hero__media">
				<img src="<?php echo esc_url( $image_url ); ?>" alt="" loading="eager" decoding="async" />
			</div>
		<?php endif; ?>
	</header>
	<?php
}

/**
 * Category navigation above the product grid.
 *
 * The shop page and leaf categories list every top-level category. A parent
 * category swaps that list for its own child categories. An "All" chip links
 * back to the shop and is active there.
 *
 * @return void
 */
function ajs_canvas_wc_category_navigation() {
	if ( ! function_exists( 'ajs_canvas_wc_show_categories' ) || ! ajs_canvas_wc_show_categories() ) {
		return;
	}

	if ( ! is_shop() && ! is_product_category() ) {
		return;
	}

	$current_id = is_product_category() ? (int) get_queried_object_id() : 0;
	$children   = array();

	if ( $current_id ) {
		$children = get_terms(
			array(
				'taxonomy'   => 'product_cat',
				'parent'     => $current_id,
				'hide_empty' => false,
				'orderby'    => 'name',
			)
		);
	}

	if ( ! is_wp_error( $children ) && ! empty( $children ) ) {
		// Parent category: show its direct children.
		$terms     = $children;
		$active_id = 0;
	} else {
		// Shop page or leaf category: show every top-level category.
		$terms = get_terms(
			array(
				'taxonomy'   => 'product_cat',
				'parent'     => 0,
				'hide_empty' => false,
				'orderby'    => 'name',
			)
		);
		if ( is_wp_error( $terms ) || empty( $terms ) ) {
			return;
		}
		$ancestors = $current_id ? get_ancestors( $current_id, 'product_cat' ) : array();
		$active_id = $ancestors ? (int) end( $ancestors ) : $current_id;
	}

	echo '<nav class="ajs-wc-categories" aria-label="' . esc_attr__( 'Product categories', 'ajs-canvas' ) . '">';
	echo '<ul class="ajs-wc-categories__list">';

	// "All" is present on every archive and is the active chip on the shop.
	$shop_url     = function_exists( 'wc_get_page_id' ) ? get_permalink( wc_get_page_id( 'shop' ) ) : home_url( '/' );
	$all_classes  = 'ajs-wc-categories__link' . ( is_shop() ? ' is-active' : '' );
	$all_current  = is_shop() ? ' aria-current="page"' : '';
	echo '<li><a class="' . esc_attr( $all_classes ) . '" href="' . esc_url( $shop_url ) . '"' . $all_current . '>' . esc_html__( 'All', 'ajs-canvas' ) . '</a></li>';

	foreach ( $terms as $term ) {
		$link = get_term_link( $term );
		if ( is_wp_error( $link ) ) {
			continue;
		}

		$classes = 'ajs-wc-categories__link';
		$current = '';
		if ( (int) $term->term_id === $active_id ) {
			$classes .= ' is-active';
			$current  = ' aria-current="page"';
		}

		echo '<li><a class="' . esc_attr( $classes ) . '" href="' . esc_url( $link ) . '"' . $current . '>' . esc_html( $term->name );
		if ( (int) $term->count > 0 ) {
			echo ' <span class="ajs-wc-categories__count">' . esc_html( number_format_i18n( $term->count ) ) . '</span>';
		}
		echo '</a></li>';
	}

	echo '</ul>';
	echo '</nav>';
}
// Priority 11: right after the breadcrumb and before the hero banner. This
// hook also runs on empty categories, unlike `woocommerce_before_shop_loop`.
add_action( 'woocommerce_before_main_content', 'ajs_canvas_wc_category_navigation', 11 );

/**
 * Highest discount of a product, as a whole percentage.
 *
 * @param WC_Product $product Product.
 * @return int
 */
function ajs_canvas_wc_discount_percent( $product ) {
	$best = 0;

	if ( $product->is_type( 'variable' ) ) {
		$prices = $product->get_variation_prices( true );
		foreach ( $prices['regular_price'] as $id => $regular ) {
			$sale = isset( $prices['sale_price'][ $id ] ) ? (float) $prices['sale_price'][ $id ] : 0;
			if ( (float) $regular > 0 && $sale > 0 && $sale < (float) $regular ) {
				$best = max( $best, ( (float) $regular - $sale ) / (float) $regular * 100 );
			}
		}
	} else {
		$regular = (float) $product->get_regular_price();
		$sale    = (float) $product->get_sale_price();
		if ( $regular > 0 && $sale > 0 && $sale < $regular ) {
			$best = ( $regular - $sale ) / $regular * 100;
		}
	}

	return (int) round( $best );
}

/**
 * Show "-xx%" instead of "Sale!" when the discount is known.
 *
 * Runs before the theme's own "hide sale badge" filter (priority 10), so that
 * option keeps working.
 *
 * @param string     $html    Badge HTML.
 * @param WP_Post    $post    Post.
 * @param WC_Product $product Product.
 * @return string
 */
function ajs_canvas_wc_sale_flash( $html, $post, $product ) {
	if ( ! $product instanceof WC_Product ) {
		return $html;
	}
	$percent = ajs_canvas_wc_discount_percent( $product );
	if ( $percent > 0 ) {
		/* translators: %d: discount percentage. */
		$html = '<span class="onsale">' . esc_html( sprintf( __( '-%d%%', 'ajs-canvas' ), $percent ) ) . '</span>';
	}
	return $html;
}
add_filter( 'woocommerce_sale_flash', 'ajs_canvas_wc_sale_flash', 5, 3 );

/**
 * Primary category name of a product.
 *
 * @param int $product_id Product ID.
 * @return WP_Term|null
 */
function ajs_canvas_wc_primary_cat( $product_id ) {
	$terms = get_the_terms( $product_id, 'product_cat' );
	if ( ! $terms || is_wp_error( $terms ) ) {
		return null;
	}
	return $terms[0];
}

/**
 * Category label above the product title on cards (plain text: the card is already a link).
 *
 * @return void
 */
function ajs_canvas_wc_loop_category() {
	$term = ajs_canvas_wc_primary_cat( get_the_ID() );
	if ( $term ) {
		echo '<span class="ajs-loop-cat">' . esc_html( $term->name ) . '</span>';
	}
}
add_action( 'woocommerce_shop_loop_item_title', 'ajs_canvas_wc_loop_category', 5 );

/**
 * Category eyebrow above the single product title.
 *
 * @return void
 */
function ajs_canvas_wc_single_category() {
	$term = ajs_canvas_wc_primary_cat( get_the_ID() );
	if ( $term ) {
		echo '<a class="ajs-product-eyebrow" href="' . esc_url( get_term_link( $term ) ) . '">' . esc_html( $term->name ) . '</a>';
	}
}
// Disabled: the category/brand label above the title is no longer shown
// (category and brand appear in the meta box after the price instead).
// add_action( 'woocommerce_single_product_summary', 'ajs_canvas_wc_single_category', 4 );

/**
 * Trust badges under the add to cart button.
 *
 * Change the list with the `ajs_canvas_wc_trust_badges` filter; return an empty
 * array to hide them.
 *
 * @return void
 */
function ajs_canvas_wc_trust_badges() {
	$icons = array(
		'shield' => '<path d="M12 3l7 3v6c0 4.5-3 8-7 9-4-1-7-4.5-7-9V6l7-3z"/><path d="M9 12l2 2 4-4"/>',
		'lock'   => '<rect x="5" y="11" width="14" height="10" rx="2"/><path d="M8 11V7a4 4 0 018 0v4"/>',
		'truck'  => '<path d="M3 6h11v10H3z"/><path d="M14 10h4l3 3v3h-7"/><circle cx="7" cy="18" r="1.8"/><circle cx="17" cy="18" r="1.8"/>',
		'chat'   => '<path d="M4 5h16v11H8l-4 4V5z"/><path d="M8 10h8M8 13h5"/>',
	);

	$badges = apply_filters(
		'ajs_canvas_wc_trust_badges',
		array(
			array( 'icon' => 'shield', 'title' => __( '100% Genuine', 'ajs-canvas' ), 'text' => __( 'Original products', 'ajs-canvas' ) ),
			array( 'icon' => 'lock', 'title' => __( 'Secure Payment', 'ajs-canvas' ), 'text' => __( 'Encrypted checkout', 'ajs-canvas' ) ),
			array( 'icon' => 'truck', 'title' => __( 'Fast Delivery', 'ajs-canvas' ), 'text' => __( 'Quick dispatch', 'ajs-canvas' ) ),
			array( 'icon' => 'chat', 'title' => __( 'Expert Support', 'ajs-canvas' ), 'text' => __( 'We are here to help', 'ajs-canvas' ) ),
		)
	);

	if ( empty( $badges ) ) {
		return;
	}

	echo '<ul class="ajs-trust">';
	foreach ( $badges as $badge ) {
		$icon = isset( $icons[ $badge['icon'] ] ) ? $icons[ $badge['icon'] ] : $icons['shield'];
		echo '<li class="ajs-trust__item">';
		echo '<svg viewBox="0 0 24 24" width="22" height="22" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">' . $icon . '</svg>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static SVG paths defined above.
		echo '<span><strong>' . esc_html( $badge['title'] ) . '</strong>' . esc_html( $badge['text'] ) . '</span>';
		echo '</li>';
	}
	echo '</ul>';
}
add_action( 'woocommerce_single_product_summary', 'ajs_canvas_wc_trust_badges', 35 );

/**
 * Add the Customizer-defined tab directly after the Description tab.
 *
 * Runs at priority 100, after WooCommerce sorts the tabs (99), so the new tab
 * is placed by position rather than by relying on a priority number.
 *
 * @param array $tabs Product tabs.
 * @return array
 */
function ajs_canvas_wc_custom_product_tab( $tabs ) {
	if ( ! is_array( $tabs ) || ! function_exists( 'ajs_canvas_wc_custom_tab_enabled' ) || ! ajs_canvas_wc_custom_tab_enabled() ) {
		return $tabs;
	}

	$title = trim( (string) ajs_canvas_option( 'wc_custom_tab_title', '' ) );
	if ( '' === $title ) {
		return $tabs;
	}

	$custom = array(
		'ajs_custom' => array(
			'title'    => $title,
			'priority' => 15,
			'callback' => 'ajs_canvas_wc_custom_product_tab_content',
		),
	);

	if ( ! isset( $tabs['description'] ) ) {
		return $custom + $tabs;
	}

	$ordered = array();
	foreach ( $tabs as $key => $tab ) {
		$ordered[ $key ] = $tab;
		if ( 'description' === $key ) {
			$ordered = array_merge( $ordered, $custom );
		}
	}
	return $ordered;
}
// Priority 100: after `woocommerce_sort_product_tabs` (99).
add_filter( 'woocommerce_product_tabs', 'ajs_canvas_wc_custom_product_tab', 100 );

/**
 * Render the Customizer-defined product tab content.
 *
 * @return void
 */
function ajs_canvas_wc_custom_product_tab_content() {
	$content = (string) ajs_canvas_option( 'wc_custom_tab_content', '' );
	if ( '' === trim( $content ) ) {
		return;
	}
	echo '<div class="ajs-custom-tab">' . wp_kses_post( do_shortcode( $content ) ) . '</div>';
}

/**
 * Larger, sharper gallery thumbnails.
 *
 * @return array
 */
add_filter(
	'woocommerce_gallery_thumbnail_size',
	function () {
		return 'woocommerce_thumbnail';
	}
);

/**
 * Clearer related products heading.
 *
 * @return string
 */
add_filter(
	'woocommerce_product_related_products_heading',
	function () {
		return __( 'You may also like', 'ajs-canvas' );
	}
);

/**
 * "+ 18% GST" note after the price on product category / shop / tag pages and
 * single product pages.
 *
 * Change the text with the `ajs_canvas_wc_gst_note` filter (return '' to hide).
 *
 * @param string     $html    Price HTML.
 * @param WC_Product $product Product.
 * @return string
 */
function ajs_canvas_wc_gst_note( $html, $product ) {
	if ( '' === trim( (string) $html ) || ( is_admin() && ! wp_doing_ajax() ) ) {
		return $html;
	}
	if ( ! ( is_product() || is_shop() || is_product_category() || is_product_tag() ) ) {
		return $html;
	}

	$note = (string) apply_filters( 'ajs_canvas_wc_gst_note', __( '+ 18% GST', 'ajs-canvas' ), $product );
	if ( '' === $note ) {
		return $html;
	}

	return $html . ' <small class="woocommerce-price-suffix ajs-gst-note">' . esc_html( $note ) . '</small>';
}
add_filter( 'woocommerce_get_price_html', 'ajs_canvas_wc_gst_note', 20, 2 );

/**
 * Product Search block (core Search block set to products): use the icon
 * button instead of the word "Search". The classic Product Search widget gets
 * the same icon from ajs_canvas_wc_product_search_form_icon() below.
 *
 * @param array $block Parsed block.
 * @return array
 */
function ajs_canvas_wc_product_search_block_icon( $block ) {
	if ( 'core/search' !== ( $block['blockName'] ?? '' ) ) {
		return $block;
	}
	$attrs = $block['attrs'] ?? array();
	if ( 'product' !== ( $attrs['query']['post_type'] ?? '' ) || 'no-button' === ( $attrs['buttonPosition'] ?? '' ) ) {
		return $block;
	}
	$block['attrs']['buttonUseIcon'] = true;
	return $block;
}
add_filter( 'render_block_data', 'ajs_canvas_wc_product_search_block_icon' );

/**
 * Classic Product Search widget / get_product_search_form(): swap the text
 * "Search" button for an icon button (the word stays for screen readers).
 * Filters WooCommerce's own form, so no template override is needed.
 *
 * @param string $form Form HTML.
 * @return string
 */
function ajs_canvas_wc_product_search_form_icon( $form ) {
	$label  = esc_html_x( 'Search', 'submit button', 'ajs-canvas' );
	$button = '<button type="submit" value="' . esc_attr( $label ) . '" class="ajs-product-search__btn ' . esc_attr( wc_wp_theme_get_element_class_name( 'button' ) ) . '" aria-label="' . esc_attr( $label ) . '">'
		. '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.5-3.5"/></svg>'
		. '<span class="screen-reader-text">' . $label . '</span></button>';

	$new = preg_replace( '#<button\b[^>]*type="submit"[^>]*>.*?</button>#s', $button, $form, 1, $count );
	if ( ! $count || null === $new ) {
		return $form;
	}
	return preg_replace( '#class="woocommerce-product-search"#', 'class="woocommerce-product-search ajs-product-search"', $new, 1 );
}
add_filter( 'get_product_search_form', 'ajs_canvas_wc_product_search_form_icon' );

/**
 * Styles for the icon button in the classic Product Search form.
 *
 * @return void
 */
function ajs_canvas_wc_product_search_css() {
	wp_add_inline_style(
		'ajs-canvas',
		'.ajs-product-search{display:flex;align-items:stretch;gap:0;max-width:100%}'
		. '.ajs-product-search .search-field{flex:1 1 auto;min-width:0}'
		. '.ajs-product-search__btn{display:inline-flex;align-items:center;justify-content:center;flex:0 0 auto;min-width:44px;padding:0 12px;line-height:1;cursor:pointer}'
		. '.ajs-product-search__btn svg{display:block;width:18px;height:18px}'
	);
}
add_action( 'wp_enqueue_scripts', 'ajs_canvas_wc_product_search_css', 20 );
