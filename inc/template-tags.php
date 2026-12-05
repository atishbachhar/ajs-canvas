<?php
/**
 * Template tags and small view helpers.
 *
 * @package Ajs_Canvas
 */

defined( 'ABSPATH' ) || exit;

/**
 * Drop the "Category:", "Tag:", "Author:", "Archives:" prefixes from archive
 * titles for cleaner, more SEO-friendly headings.
 */
add_filter( 'get_the_archive_title_prefix', '__return_empty_string' );

/**
 * Site branding (custom logo or text).
 *
 * @return void
 */
function ajs_canvas_branding() {
	if ( has_custom_logo() ) {
		echo ajs_canvas_custom_logo(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core logo markup plus escaped <source> tags.
		return;
	}
	?>
	<div class="site-branding__text">
		<?php if ( is_front_page() && is_home() ) : ?>
			<h1 class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></h1>
		<?php else : ?>
			<p class="site-title"><a href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a></p>
		<?php endif; ?>
		<?php
		$description = get_bloginfo( 'description', 'display' );
		if ( $description ) {
			?>
			<p class="site-description"><?php echo esc_html( $description ); ?></p>
			<?php
		}
		?>
	</div>
	<?php
}

/**
 * Breadcrumb trail items.
 *
 * @return array[] Each item has label and url (url is empty for the current page).
 */
function ajs_canvas_breadcrumb_items() {
	$items = array(
		array(
			'label' => __( 'Home', 'ajs-canvas' ),
			'url'   => home_url( '/' ),
		),
	);

	if ( function_exists( 'is_woocommerce' ) && ( is_shop() || is_product_taxonomy() ) ) {
		$shop_id   = (int) wc_get_page_id( 'shop' );
		$shop_url  = $shop_id > 0 ? get_permalink( $shop_id ) : get_post_type_archive_link( 'product' );
		$shop_name = $shop_id > 0 ? get_the_title( $shop_id ) : __( 'Shop', 'ajs-canvas' );

		if ( is_shop() ) {
			$items[] = array(
				'label' => $shop_name,
				'url'   => '',
			);
		} else {
			$items[] = array(
				'label' => $shop_name,
				'url'   => $shop_url,
			);
			$items[] = array(
				'label' => single_term_title( '', false ),
				'url'   => '',
			);
		}

		return $items;
	}

	if ( is_singular() ) {
		$post_id = (int) get_queried_object_id();
		$type    = get_post_type( $post_id );

		if ( 'page' === $type ) {
			foreach ( array_reverse( get_post_ancestors( $post_id ) ) as $ancestor ) {
				$items[] = array(
					'label' => get_the_title( $ancestor ),
					'url'   => get_permalink( $ancestor ),
				);
			}
		} else {
			$object  = get_post_type_object( $type );
			$archive = get_post_type_archive_link( $type );
			if ( $archive && $object && ! empty( $object->has_archive ) ) {
				$items[] = array(
					'label' => $object->labels->name,
					'url'   => $archive,
				);
			}
			if ( 'post' === $type ) {
				$cats = get_the_category( $post_id );
				if ( $cats ) {
					$items[] = array(
						'label' => $cats[0]->name,
						'url'   => get_category_link( $cats[0]->term_id ),
					);
				}
			}
		}

		$items[] = array(
			'label' => get_the_title( $post_id ),
			'url'   => '',
		);
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$items[] = array(
			'label' => single_term_title( '', false ),
			'url'   => '',
		);
	} elseif ( is_search() ) {
		$items[] = array(
			'label' => sprintf(
				/* translators: %s: search query. */
				__( 'Search results for “%s”', 'ajs-canvas' ),
				get_search_query()
			),
			'url'   => '',
		);
	} elseif ( is_author() ) {
		$items[] = array(
			'label' => get_the_author(),
			'url'   => '',
		);
	} elseif ( is_home() ) {
		$page_for_posts = (int) get_option( 'page_for_posts' );
		$items[]        = array(
			'label' => $page_for_posts ? get_the_title( $page_for_posts ) : __( 'Blog', 'ajs-canvas' ),
			'url'   => '',
		);
	} elseif ( is_post_type_archive() ) {
		$object  = get_queried_object();
		$items[] = array(
			'label' => ( $object && isset( $object->labels ) ) ? $object->labels->name : post_type_archive_title( '', false ),
			'url'   => '',
		);
	} elseif ( is_404() ) {
		$items[] = array(
			'label' => __( 'Page not found', 'ajs-canvas' ),
			'url'   => '',
		);
	} elseif ( is_archive() ) {
		$items[] = array(
			'label' => wp_strip_all_tags( get_the_archive_title() ),
			'url'   => '',
		);
	}

	return $items;
}

/**
 * Render the breadcrumb trail.
 *
 * @return void
 */
function ajs_canvas_breadcrumbs() {
	if ( function_exists( 'ajs_canvas_show_breadcrumbs' ) && ! ajs_canvas_show_breadcrumbs() ) {
		return;
	}

	$items = ajs_canvas_breadcrumb_items();
	if ( count( $items ) < 2 ) {
		return;
	}
	?>
	<nav class="ajs-breadcrumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'ajs-canvas' ); ?>">
		<ol>
			<?php foreach ( $items as $index => $item ) : ?>
				<li>
					<?php if ( $item['url'] && $index < count( $items ) - 1 ) : ?>
						<a href="<?php echo esc_url( $item['url'] ); ?>"><?php echo esc_html( $item['label'] ); ?></a>
					<?php else : ?>
						<span aria-current="page"><?php echo esc_html( $item['label'] ); ?></span>
					<?php endif; ?>
				</li>
			<?php endforeach; ?>
		</ol>
	</nav>
	<?php
}

/**
 * Post meta line (date, author, categories).
 *
 * @return void
 */
function ajs_canvas_entry_meta() {
	if ( function_exists( 'ajs_canvas_show_entry_meta' ) && ! ajs_canvas_show_entry_meta() ) {
		return;
	}
	?>
	<div class="entry-meta">
		<span class="entry-meta__date">
			<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
		</span>
		<span class="entry-meta__author">
			<?php
			printf(
				/* translators: %s: author name. */
				esc_html__( 'by %s', 'ajs-canvas' ),
				'<a href="' . esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ) . '">' . esc_html( get_the_author() ) . '</a>'
			);
			?>
		</span>
		<?php
		$categories = get_the_category_list( ', ' );
		if ( $categories ) {
			?>
			<span class="entry-meta__cats"><?php echo wp_kses_post( $categories ); ?></span>
			<?php
		}
		?>
	</div>
	<?php
}

/**
 * Simple paginated navigation.
 *
 * @return void
 */
function ajs_canvas_pagination() {
	the_posts_pagination(
		array(
			'mid_size'  => 1,
			'prev_text' => esc_html__( 'Previous', 'ajs-canvas' ),
			'next_text' => esc_html__( 'Next', 'ajs-canvas' ),
		)
	);
}

/**
 * Page number for the document title.
 *
 * @return string
 */
function ajs_canvas_paged_title() {
	$paged = max( get_query_var( 'paged' ), get_query_var( 'page' ) );
	if ( $paged > 1 ) {
		return sprintf(
			/* translators: %d: page number. */
			__( 'Page %d', 'ajs-canvas' ),
			(int) $paged
		);
	}
	return '';
}

/* -------------------------------------------------------------------------
 * Storefront helpers (Brand Store look)
 * ---------------------------------------------------------------------- */

/**
 * Inline SVG icon set used by the header, footer and homepage.
 *
 * @param string $name Icon slug.
 * @return string SVG markup (empty string when unknown).
 */
function ajs_canvas_icon( $name ) {
	$icons = array(
		'search'    => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="11" cy="11" r="7"/><path d="M20 20l-3.6-3.6"/></svg>',
		'user'      => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><circle cx="12" cy="8" r="3.6"/><path d="M4.5 20a7.5 7.5 0 0 1 15 0"/></svg>',
		'cart'      => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M3 4h2.2l2 11.2a1.6 1.6 0 0 0 1.6 1.3h8.4a1.6 1.6 0 0 0 1.6-1.3L20.5 8H6"/><circle cx="9.5" cy="20" r="1.2"/><circle cx="17.5" cy="20" r="1.2"/></svg>',
		'phone'     => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M6 3.5h3l1.5 4-2 1.4a12 12 0 0 0 5.6 5.6l1.4-2 4 1.5v3a2 2 0 0 1-2.2 2A16.5 16.5 0 0 1 4 5.7 2 2 0 0 1 6 3.5z"/></svg>',
		'mail'      => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M4 6.5l8 6 8-6"/></svg>',
		'pin'       => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M12 21s7-5.3 7-11a7 7 0 1 0-14 0c0 5.7 7 11 7 11z"/><circle cx="12" cy="10" r="2.6"/></svg>',
		'arrow'     => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg>',
		'facebook'  => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><path d="M13.5 21v-7.6h2.6l.4-3h-3V8.6c0-.9.3-1.5 1.6-1.5h1.6V4.4c-.3 0-1.3-.1-2.4-.1-2.4 0-4.1 1.5-4.1 4.2v2H8v3h2.6V21z"/></svg>',
		'instagram' => '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" aria-hidden="true" focusable="false"><rect x="3.5" y="3.5" width="17" height="17" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.2" cy="6.8" r="1.1" fill="currentColor" stroke="none"/></svg>',
		'youtube'   => '<svg viewBox="0 0 24 24" fill="currentColor" aria-hidden="true" focusable="false"><path d="M22 8.2s-.2-1.4-.8-2c-.7-.8-1.6-.8-2-.9C16.9 5 12 5 12 5s-4.9 0-7.2.3c-.4.1-1.3.1-2 .9-.6.6-.8 2-.8 2S2 9.8 2 11.5v1.9c0 1.7.2 3.4.2 3.4s.2 1.4.8 2c.7.8 1.7.8 2.1.9 1.6.1 6.9.3 6.9.3s4.9 0 7.2-.3c.4-.1 1.3-.1 2-.9.6-.6.8-2 .8-2s.2-1.7.2-3.4v-1.9c0-1.7-.2-3.3-.2-3.3zM10 15.2V8.8l5.6 3.2z"/></svg>',
	);
	return isset( $icons[ $name ] ) ? $icons[ $name ] : '';
}

/**
 * Is WooCommerce available for storefront features?
 *
 * @return bool
 */
function ajs_canvas_has_woocommerce() {
	return function_exists( 'wc_get_page_id' ) && function_exists( 'WC' );
}

/**
 * URL of the shop (falls back to the home page).
 *
 * @return string
 */
function ajs_canvas_shop_url() {
	if ( ajs_canvas_has_woocommerce() ) {
		$id = (int) wc_get_page_id( 'shop' );
		if ( $id > 0 ) {
			return (string) get_permalink( $id );
		}
	}
	return home_url( '/' );
}

/**
 * Header announcement bar text (left grid).
 *
 * @return string
 */
function ajs_canvas_header_promo() {
	return trim( (string) ajs_canvas_option( 'header_promo_text', __( 'Free Shipping on Orders Over ₹999', 'ajs-canvas' ) ) );
}

/**
 * Header announcement bar text (right grid).
 *
 * @return string
 */
function ajs_canvas_header_promo_second() {
	return trim( (string) ajs_canvas_option( 'header_promo_text_2', __( 'Mon – Sat, 9 AM – 6 PM', 'ajs-canvas' ) ) );
}

/**
 * Build the markup for one announcement grid cell.
 *
 * The text may contain HTML (saved with `wp_kses_post` in the Customizer), so
 * it is escaped the same way before output. An optional link wraps the text
 * unless the text already contains one.
 *
 * @param string $text Announcement text, possibly containing HTML.
 * @param string $url  Optional link target.
 * @return string
 */
function ajs_canvas_announcement_cell( $text, $url = '' ) {
	if ( '' === $text ) {
		return '';
	}

	$html = wp_kses_post( $text );
	$url  = trim( (string) $url );

	if ( '' !== $url && ! preg_match( '/<a\s/i', $html ) ) {
		$html = '<a class="site-header__promo-link" href="' . esc_url( $url ) . '">' . $html . '</a>';
	}

	return $html;
}

/**
 * Render the header account link.
 *
 * @return void
 */
function ajs_canvas_header_account_link() {
	if ( ! ajs_canvas_has_woocommerce() || ! ajs_canvas_option( 'header_account', true ) ) {
		return;
	}
	$id  = (int) wc_get_page_id( 'myaccount' );
	$url = $id > 0 ? get_permalink( $id ) : home_url( '/' );
	?>
	<a class="site-header__action site-header__action--account" href="<?php echo esc_url( $url ); ?>">
		<?php echo ajs_canvas_icon( 'user' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<span><?php esc_html_e( 'Account', 'ajs-canvas' ); ?></span>
	</a>
	<?php
}

/**
 * Render the header cart link (icon + total + count).
 *
 * @return void
 */
function ajs_canvas_header_cart_link() {
	if ( ! ajs_canvas_has_woocommerce() || ! ajs_canvas_option( 'header_cart', true ) ) {
		return;
	}

	$count = ( function_exists( 'WC' ) && WC()->cart ) ? (int) WC()->cart->get_cart_contents_count() : 0;
	$total = ( function_exists( 'WC' ) && WC()->cart ) ? wp_strip_all_tags( WC()->cart->get_cart_subtotal() ) : '';
	$url   = function_exists( 'wc_get_cart_url' ) ? wc_get_cart_url() : home_url( '/' );
	?>
	<a class="site-header__action site-header__action--cart" href="<?php echo esc_url( $url ); ?>">
		<span class="site-header__cart-icon">
			<?php echo ajs_canvas_icon( 'cart' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<span class="site-header__cart-count"><?php echo esc_html( (string) $count ); ?></span>
		</span>
		<span class="site-header__cart-total"><?php echo esc_html( $total ); ?></span>
	</a>
	<?php
}

/**
 * Footer contact / social helpers.
 *
 * @return array
 */
function ajs_canvas_social_links() {
	$networks = array(
		'facebook'  => ajs_canvas_option( 'footer_facebook', '' ),
		'instagram' => ajs_canvas_option( 'footer_instagram', '' ),
		'youtube'   => ajs_canvas_option( 'footer_youtube', '' ),
	);
	$out = array();
	foreach ( $networks as $network => $url ) {
		$url = trim( (string) $url );
		if ( '' !== $url ) {
			$out[ $network ] = $url;
		}
	}
	return $out;
}

/**
 * Product categories for menus / homepage, most-populated first.
 *
 * @param int $limit Maximum number of terms.
 * @return WP_Term[]
 */
function ajs_canvas_product_categories( $limit = 6 ) {
	if ( ! ajs_canvas_has_woocommerce() ) {
		return array();
	}

	$exclude = array();
	$default = (int) get_option( 'default_product_cat' );
	if ( $default > 0 ) {
		$exclude[] = $default;
	}

	$terms = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'hide_empty' => true,
			'number'     => max( 1, (int) $limit ),
			'orderby'    => 'count',
			'order'      => 'DESC',
			'exclude'    => $exclude,
		)
	);

	return is_wp_error( $terms ) ? array() : $terms;
}

/**
 * Thumbnail URL for a product category term.
 *
 * @param int    $term_id Term id.
 * @param string $size    Image size.
 * @return string
 */
function ajs_canvas_term_image_url( $term_id, $size = 'medium_large' ) {
	$thumbnail_id = (int) get_term_meta( $term_id, 'thumbnail_id', true );
	if ( $thumbnail_id <= 0 ) {
		return '';
	}
	$url = wp_get_attachment_image_url( $thumbnail_id, $size );
	return $url ? $url : '';
}

/**
 * Header search form — uses WooCommerce product search when available.
 *
 * @return string Search form markup.
 */
function ajs_canvas_search_form() {
	if ( ajs_canvas_has_woocommerce() && function_exists( 'get_product_search_form' ) ) {
		$form = get_product_search_form( false );
		if ( ! empty( $form ) ) {
			return $form;
		}
	}
	return get_search_form( false );
}

/**
 * Skip-link label shown as the first focusable element.
 *
 * @return string
 */
function ajs_canvas_skip_link_text() {
	$text = (string) ajs_canvas_option( 'skip_link_text', __( 'Skip to content', 'ajs-canvas' ) );

	return ( '' !== trim( $text ) ) ? $text : __( 'Skip to content', 'ajs-canvas' );
}

/**
 * Print the primary menu, falling back to a page list when no menu is set.
 *
 * @return void
 */
function ajs_canvas_primary_menu() {
	if ( has_nav_menu( 'primary' ) ) {
		wp_nav_menu(
			array(
				'theme_location' => 'primary',
				'container'      => false,
				'menu_class'     => 'menu menu--primary',
				'depth'          => 2,
				'fallback_cb'    => 'ajs_canvas_nav_fallback',
			)
		);
		return;
	}

	// No menu assigned yet: list pages so the site is never without navigation.
	echo '<ul class="menu menu--primary">';
	printf(
		'<li class="menu-item"><a href="%1$s" rel="home">%2$s</a></li>',
		esc_url( home_url( '/' ) ),
		esc_html__( 'Home', 'ajs-canvas' )
	);
	wp_list_pages(
		array(
			'title_li' => '',
			'depth'    => 1,
		)
	);
	echo '</ul>';
}

/**
 * Print the header search toggle and panel.
 *
 * The panel is opened and closed by the theme script (assets/js/theme.js) so
 * the behaviour is consistent across browsers; `aria-expanded` tracks state and
 * the panel is hidden when the script is unavailable thanks to the `hidden`
 * attribute fallback.
 *
 * @return void
 */
function ajs_canvas_header_search() {
	?>
	<div class="header-search" data-ajs-search>
		<button type="button" class="header-search__toggle" aria-expanded="false" aria-controls="ajs-header-search-panel">
			<svg class="header-search__icon" width="20" height="20" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
				<circle cx="11" cy="11" r="7" fill="none" stroke="currentColor" stroke-width="2"></circle>
				<line x1="16.5" y1="16.5" x2="21" y2="21" stroke="currentColor" stroke-width="2" stroke-linecap="round"></line>
			</svg>
			<span class="screen-reader-text"><?php esc_html_e( 'Search', 'ajs-canvas' ); ?></span>
		</button>
		<div class="header-search__panel" id="ajs-header-search-panel" hidden><?php echo ajs_canvas_search_form(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
	</div>
	<?php
}

/**
 * Print the header call-to-action button (hidden when no label is set).
 *
 * @return void
 */
function ajs_canvas_header_button() {
	$text = function_exists( 'ajs_canvas_header_button_text' ) ? ajs_canvas_header_button_text() : '';
	if ( '' === $text ) {
		return;
	}

	$url = function_exists( 'ajs_canvas_header_button_url' ) ? ajs_canvas_header_button_url() : '';
	$url = '' !== $url ? $url : home_url( '/' );
	?>
	<a class="site-header__button" href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $text ); ?></a>
	<?php
}

/**
 * Fallback primary menu: a dropdown of top-level product categories.
 *
 * @param array $args wp_nav_menu() arguments.
 * @return void
 */
function ajs_canvas_nav_fallback( $args ) {
	if ( ! ajs_canvas_has_woocommerce() ) {
		return;
	}

	$exclude = array();
	$default = (int) get_option( 'default_product_cat' );
	if ( $default > 0 ) {
		$exclude[] = $default;
	}

	$terms = get_terms(
		array(
			'taxonomy'   => 'product_cat',
			'hide_empty' => true,
			'parent'     => 0,
			'number'     => 8,
			'orderby'    => 'count',
			'order'      => 'DESC',
			'exclude'    => $exclude,
		)
	);
	if ( is_wp_error( $terms ) || empty( $terms ) ) {
		return;
	}

	$menu_id    = isset( $args['menu_id'] ) ? $args['menu_id'] : 'primary-menu';
	$menu_class = isset( $args['menu_class'] ) ? $args['menu_class'] : 'primary-menu';

	echo '<ul id="' . esc_attr( $menu_id ) . '" class="' . esc_attr( $menu_class ) . '">';
	foreach ( $terms as $term ) {
		$link = get_term_link( $term );
		if ( is_wp_error( $link ) ) {
			continue;
		}
		$children     = get_terms(
			array(
				'taxonomy'   => 'product_cat',
				'hide_empty' => true,
				'parent'     => $term->term_id,
				'number'     => 8,
			)
		);
		$has_children = ! is_wp_error( $children ) && ! empty( $children );
		$classes      = 'menu-item menu-item-type-taxonomy' . ( $has_children ? ' menu-item-has-children' : '' );
		echo '<li class="' . esc_attr( $classes ) . '"><a href="' . esc_url( $link ) . '">' . esc_html( $term->name ) . '</a>';
		if ( $has_children ) {
			echo '<ul class="sub-menu">';
			foreach ( $children as $child ) {
				$child_link = get_term_link( $child );
				if ( is_wp_error( $child_link ) ) {
					continue;
				}
				echo '<li class="menu-item"><a href="' . esc_url( $child_link ) . '">' . esc_html( $child->name ) . '</a></li>';
			}
			echo '</ul>';
		}
		echo '</li>';
	}
	echo '</ul>';
}

/**
 * Product IDs for a homepage section, with graceful fallbacks.
 *
 * @param string $type  featured|latest|bestsellers|sale.
 * @param int    $limit Number of products.
 * @return int[]
 */
function ajs_canvas_home_product_ids( $type, $limit = 4 ) {
	if ( ! ajs_canvas_has_woocommerce() || ! function_exists( 'wc_get_products' ) ) {
		return array();
	}

	$limit = max( 1, (int) $limit );
	$base  = array(
		'status'  => 'publish',
		'limit'   => $limit,
		'orderby' => 'date',
		'order'   => 'DESC',
		'return'  => 'ids',
	);

	$args = $base;

	switch ( $type ) {
		case 'featured':
			$args['featured'] = true;
			break;
		case 'bestsellers':
			$args['orderby'] = 'popularity';
			break;
		case 'sale':
			$on_sale = function_exists( 'wc_get_product_ids_on_sale' ) ? wc_get_product_ids_on_sale() : array();
			if ( empty( $on_sale ) ) {
				return array();
			}
			$args['include'] = array_slice( array_map( 'intval', $on_sale ), 0, max( $limit * 3, 20 ) );
			break;
		case 'latest':
		default:
			break;
	}

	$ids = wc_get_products( $args );
	$ids = is_array( $ids ) ? array_map( 'intval', $ids ) : array();

	// Featured / best sellers gracefully fall back to the latest products.
	if ( empty( $ids ) && in_array( $type, array( 'featured', 'bestsellers' ), true ) ) {
		$ids = wc_get_products( $base );
		$ids = is_array( $ids ) ? array_map( 'intval', $ids ) : array();
	}

	return array_slice( $ids, 0, $limit );
}

/**
 * Render a single WooCommerce product card (with optional quick view).
 *
 * @param WC_Product $product Product object.
 * @return void
 */
function ajs_canvas_product_card( $product ) {
	if ( ! is_object( $product ) || ! method_exists( $product, 'get_id' ) ) {
		return;
	}

	$id       = (int) $product->get_id();
	$link     = get_permalink( $id );
	$title    = $product->get_name();
	$on_sale  = $product->is_on_sale();
	$image_id = (int) $product->get_image_id();

	$gallery  = method_exists( $product, 'get_gallery_image_ids' ) ? $product->get_gallery_image_ids() : array();
	$hover_id = ! empty( $gallery ) ? (int) $gallery[0] : 0;
	?>
	<li class="product ajs-card">
		<div class="ajs-card__media">
			<a class="ajs-card__link" href="<?php echo esc_url( $link ); ?>" aria-label="<?php echo esc_attr( $title ); ?>">
				<?php if ( $on_sale ) : ?>
					<span class="onsale"><?php esc_html_e( 'Sale', 'ajs-canvas' ); ?></span>
				<?php endif; ?>
				<?php if ( $image_id ) : ?>
					<?php echo wp_get_attachment_image( $image_id, 'woocommerce_thumbnail', false, array( 'class' => 'ajs-card__img' ) ); ?>
					<?php if ( $hover_id ) : ?>
						<span class="ajs-card__img-hover" aria-hidden="true"><?php echo wp_get_attachment_image( $hover_id, 'woocommerce_thumbnail', false ); ?></span>
					<?php endif; ?>
				<?php else : ?>
					<img class="ajs-card__img" src="<?php echo esc_url( wc_placeholder_img_src() ); ?>" alt="<?php echo esc_attr( $title ); ?>" />
				<?php endif; ?>
			</a>
			<?php if ( ajs_canvas_show_quickview() ) : ?>
				<button type="button" class="ajs-quickview-toggle" data-ajs-quickview><?php esc_html_e( 'Quick view', 'ajs-canvas' ); ?></button>
			<?php endif; ?>
		</div>
		<div class="ajs-card__body">
			<a class="ajs-card__title" href="<?php echo esc_url( $link ); ?>"><?php echo esc_html( $title ); ?></a>
			<?php
			$rating  = (float) $product->get_average_rating();
			$reviews = (int) $product->get_review_count();
			if ( function_exists( 'wc_get_rating_html' ) && ( $rating > 0 || $reviews > 0 ) ) {
				echo '<div class="ajs-card__rating">' . wc_get_rating_html( $rating, $reviews ) . '</div>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}
			?>
			<div class="ajs-card__price"><?php echo wp_kses_post( $product->get_price_html() ); ?></div>
			<div class="ajs-card__actions">
				<?php
				$GLOBALS['product'] = $product; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
				woocommerce_template_loop_add_to_cart( array( 'class' => 'button ajs-button' ) );
				?>
			</div>
		</div>

		<?php if ( ajs_canvas_show_quickview() ) : ?>
			<div class="ajs-quickview" hidden>
				<div class="ajs-quickview__media">
					<?php
					if ( $image_id ) {
						echo wp_get_attachment_image( $image_id, 'large', false, array( 'class' => 'ajs-quickview__img' ) );
					}
					?>
				</div>
				<div class="ajs-quickview__body">
					<h2 class="ajs-quickview__title"><?php echo esc_html( $title ); ?></h2>
					<?php
					if ( function_exists( 'wc_get_rating_html' ) && ( $rating > 0 || $reviews > 0 ) ) {
						echo '<div class="ajs-card__rating">' . wc_get_rating_html( $rating, $reviews ) . '</div>';
					}
					echo '<div class="ajs-quickview__price">' . wp_kses_post( $product->get_price_html() ) . '</div>';
					$short = $product->get_short_description();
					if ( '' !== $short ) {
						echo '<div class="ajs-quickview__excerpt">' . wp_kses_post( wpautop( $short ) ) . '</div>';
					}
					?>
					<a class="ajs-button" href="<?php echo esc_url( $link ); ?>"><?php esc_html_e( 'View product', 'ajs-canvas' ); ?></a>
				</div>
			</div>
		<?php endif; ?>
	</li>
	<?php
}

/**
 * Render a homepage product row using custom product cards.
 *
 * @param string $type     featured|latest|bestsellers|sale.
 * @param string $title    Section heading.
 * @param int    $limit    Number of products.
 * @param int    $cols     Columns.
 * @param string $subtitle Optional section subtitle.
 * @return bool Whether anything was rendered.
 */
function ajs_canvas_home_product_section( $type, $title, $limit = 4, $cols = 4, $subtitle = '' ) {
	$ids = ajs_canvas_home_product_ids( $type, $limit );
	if ( empty( $ids ) || ! function_exists( 'wc_get_product' ) ) {
		return false;
	}
	$cols = max( 1, min( 4, (int) $cols ) );
	?>
	<section class="home-products ajs-section">
		<div class="ajs-canvas-container">
			<header class="ajs-section__head">
				<div class="ajs-section__heading">
					<h2 class="ajs-section__title"><?php echo esc_html( $title ); ?></h2>
					<?php if ( '' !== $subtitle ) : ?>
						<p class="ajs-section__subtitle"><?php echo esc_html( $subtitle ); ?></p>
					<?php endif; ?>
				</div>
				<a class="ajs-section__link" href="<?php echo esc_url( ajs_canvas_shop_url() ); ?>">
					<?php esc_html_e( 'View all', 'ajs-canvas' ); ?>
					<?php echo ajs_canvas_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				</a>
			</header>
			<div class="woocommerce">
				<ul class="products ajs-product-grid columns-<?php echo (int) $cols; ?>" style="--ajs-canvas-shop-cols: <?php echo (int) $cols; ?>;">
					<?php
					foreach ( $ids as $ajs_canvas_pid ) {
						$ajs_canvas_product = wc_get_product( $ajs_canvas_pid );
						if ( $ajs_canvas_product ) {
							ajs_canvas_product_card( $ajs_canvas_product );
						}
					}
					?>
				</ul>
			</div>
		</div>
	</section>
	<?php
	return true;
}
