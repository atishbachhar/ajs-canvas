<?php
/**
 * AJS Canvas — theme bootstrap.
 *
 * A minimal, superfast, standalone shell with a built-in SEO toolkit. It works
 * completely on its own and becomes a visual-canvas theme automatically when
 * the optional Visual Page Builder (AJS Builder) plugin is active.
 *
 * @package Ajs_Canvas
 */

defined( 'ABSPATH' ) || exit;

define( 'AJS_CANVAS_VERSION', '1.8.0' );
define( 'AJS_CANVAS_DIR', trailingslashit( get_template_directory() ) );
define( 'AJS_CANVAS_URI', trailingslashit( get_template_directory_uri() ) );

require_once AJS_CANVAS_DIR . 'inc/builder.php';
require_once AJS_CANVAS_DIR . 'inc/blocks.php';
require_once AJS_CANVAS_DIR . 'inc/class-ajs-canvas-styles.php';
require_once AJS_CANVAS_DIR . 'inc/customizer.php';
require_once AJS_CANVAS_DIR . 'inc/performance.php';
require_once AJS_CANVAS_DIR . 'inc/template-tags.php';
require_once AJS_CANVAS_DIR . 'inc/header.php';
require_once AJS_CANVAS_DIR . 'inc/blog.php';
require_once AJS_CANVAS_DIR . 'inc/seo-analyzer.php';
require_once AJS_CANVAS_DIR . 'inc/seo.php';
require_once AJS_CANVAS_DIR . 'inc/seo-admin.php';
require_once AJS_CANVAS_DIR . 'inc/robots-sitemap.php';
require_once AJS_CANVAS_DIR . 'inc/starter-designs.php';
require_once AJS_CANVAS_DIR . 'inc/admin.php';
require_once AJS_CANVAS_DIR . 'inc/custom-code.php';
require_once AJS_CANVAS_DIR . 'inc/cf7-word-limit.php';
require_once AJS_CANVAS_DIR . 'inc/cf7-phone-country.php';
require_once AJS_CANVAS_DIR . 'inc/floating-buttons.php';
require_once AJS_CANVAS_DIR . 'inc/woocommerce.php';
require_once AJS_CANVAS_DIR . 'inc/woocommerce-builder.php';
require_once AJS_CANVAS_DIR . 'inc/wishlist.php';
require_once AJS_CANVAS_DIR . 'inc/myaccount.php';
require_once AJS_CANVAS_DIR . 'inc/woocommerce-enquiry.php';

/**
 * Theme setup.
 *
 * @return void
 */
function ajs_canvas_setup() {
	load_theme_textdomain( 'ajs-canvas', AJS_CANVAS_DIR . 'languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'customize-selective-refresh-widgets' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'editor-styles' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' )
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 48,
			'width'       => 180,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	add_theme_support(
		'custom-header',
		array(
			'default-image'          => '',
			'width'                  => 1600,
			'height'                 => 320,
			'flex-width'             => true,
			'flex-height'            => true,
			'random-default'         => false,
			'header-text'            => false,
			'uploads'                => true,
		)
	);
	add_theme_support(
		'custom-background',
		array(
			'default-color' => 'ffffff',
		)
	);

	// Minimal WooCommerce integration.
	add_theme_support( 'woocommerce' );
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );

	add_editor_style( 'assets/css/theme.css' );

	register_nav_menus(
		array(
			'primary' => __( 'Primary Menu', 'ajs-canvas' ),
			'footer'  => __( 'Footer Menu', 'ajs-canvas' ),
		)
	);

	$GLOBALS['content_width'] = 1200;
}
add_action( 'after_setup_theme', 'ajs_canvas_setup' );

/**
 * One-time migration that adopts the "Brand Store" design language.
 *
 * Earlier versions shipped a crimson/rounded look and stored those tokens as
 * theme mods. The first request after upgrading re-applies the new storefront
 * palette (Lato, blue accent, square black buttons) once, then records that the
 * skin has been applied so user edits are never overwritten again.
 *
 * @return void
 */
function ajs_canvas_maybe_apply_brandstore_skin() {
	if ( ! class_exists( 'Ajs_Canvas_Styles' ) ) {
		return;
	}

	if ( 'brandstore-02' === get_option( 'ajs_canvas_style_skin' ) ) {
		return;
	}

	$presets = Ajs_Canvas_Styles::presets();
	$tokens  = isset( $presets['Brand Store'] ) ? $presets['Brand Store'] : array();
	$tokens  = array_merge( Ajs_Canvas_Styles::defaults(), $tokens );

	foreach ( $tokens as $key => $value ) {
		set_theme_mod( 'ajs_canvas_' . $key, $value );
	}

	// Storefront header defaults that match the new look.
	set_theme_mod( 'ajs_canvas_header_search', true );
	set_theme_mod( 'ajs_canvas_header_cart', true );
	set_theme_mod( 'ajs_canvas_header_account', true );

	if ( '' === (string) get_theme_mod( 'ajs_canvas_header_promo_text', '' ) ) {
		set_theme_mod( 'ajs_canvas_header_promo_text', __( 'Free Shipping on Orders Over ₹999', 'ajs-canvas' ) );
	}

	update_option( 'ajs_canvas_style_skin', 'brandstore-02' );
}
add_action( 'after_setup_theme', 'ajs_canvas_maybe_apply_brandstore_skin', 20 );

/**
 * Front-end styles and scripts.
 *
 * @return void
 */
function ajs_canvas_scripts() {
	wp_enqueue_style( 'ajs-canvas', AJS_CANVAS_URI . 'assets/css/theme.css', array(), AJS_CANVAS_VERSION . '.' . filemtime( AJS_CANVAS_DIR . 'assets/css/theme.css' ) );

	$global_css = ajs_canvas_global_styles_css();
	if ( '' !== $global_css ) {
		wp_add_inline_style( 'ajs-canvas', $global_css );
	}

	$webfonts = ajs_canvas_webfonts_url();
	if ( '' !== $webfonts ) {
		wp_enqueue_style( 'ajs-canvas-webfonts', $webfonts, array( 'ajs-canvas' ), null );
	}

	// Google Fonts for the chosen body/heading font (Inter, Poppins, ...).
	$chosen_fonts = ajs_canvas_chosen_fonts_url();
	if ( '' !== $chosen_fonts ) {
		wp_enqueue_style( 'ajs-canvas-fonts', $chosen_fonts, array( 'ajs-canvas' ), null );
	}

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}

	if ( function_exists( 'is_woocommerce' ) && ( is_woocommerce() || is_cart() || is_checkout() || is_account_page() || is_front_page() ) ) {
		wp_enqueue_style( 'ajs-canvas-woocommerce', AJS_CANVAS_URI . 'assets/css/woocommerce.css', array( 'ajs-canvas' ), AJS_CANVAS_VERSION . '.' . filemtime( AJS_CANVAS_DIR . 'assets/css/woocommerce.css' ) );

		$inline_css = '';
		$cols       = ajs_canvas_wc_shop_columns();
		if ( $cols ) {
			// Desktop count from Customizer; smaller screens reduce it so the
			// grid stays readable on tablets and phones.
			$tablet     = max( 1, min( 3, $cols ) );
			$mobile     = max( 1, min( 2, $cols ) );
			$inline_css .= ':root{--ajs-canvas-shop-cols:' . (int) $cols
				. ';--ajs-canvas-shop-cols-tablet:' . (int) $tablet
				. ';--ajs-canvas-shop-cols-mobile:' . (int) $mobile . ';}';
		}

		// Shop / product button and link colours from the Customizer.
		if ( function_exists( 'ajs_canvas_wc_colors_css' ) ) {
			$inline_css .= ajs_canvas_wc_colors_css();
		}
		if ( '' !== $inline_css ) {
			wp_add_inline_style( 'ajs-canvas-woocommerce', $inline_css );
		}
	}

	if ( is_front_page() ) {
		wp_enqueue_style( 'ajs-canvas-home', AJS_CANVAS_URI . 'assets/css/home.css', array( 'ajs-canvas' ), AJS_CANVAS_VERSION );
	}

	wp_enqueue_script( 'ajs-canvas', AJS_CANVAS_URI . 'assets/js/theme.js', array(), AJS_CANVAS_VERSION, true );
}
add_action( 'wp_enqueue_scripts', 'ajs_canvas_scripts' );

/**
 * The theme's own global style CSS.
 *
 * Always emits the `--ajs-canvas-*` bridge derived from the Customizer options
 * so theme styling works standalone. When the AJS Builder plugin is absent the
 * theme additionally provides the shared `--ajs-*` design language; when the
 * plugin is active it owns those tokens and the theme stays out of the way.
 *
 * @return string
 */
function ajs_canvas_global_styles_css() {
	$css = function_exists( 'ajs_canvas_theme_vars_css' ) ? ajs_canvas_theme_vars_css() : '';

	if ( ! class_exists( 'Ajs_Builder_Styles' ) && class_exists( 'Ajs_Canvas_Styles' ) ) {
		$css .= Ajs_Canvas_Styles::css();
	}

	/**
	 * Filter the theme's global style token CSS (front-end).
	 *
	 * @param string $css The `:root` custom-property block(s).
	 */
	return (string) apply_filters( 'ajs_canvas_global_styles_css', $css );
}

/**
 * Optional external font stylesheet requested by the theme tokens.
 *
 * @return string
 */
function ajs_canvas_webfonts_url() {
	if ( class_exists( 'Ajs_Builder_Styles' ) || ! class_exists( 'Ajs_Canvas_Styles' ) ) {
		return '';
	}
	return (string) Ajs_Canvas_Styles::webfonts_url();
}

/**
 * Google Fonts stylesheet for the body/heading font chosen in the theme
 * options. Families already loaded by a manual font URL are skipped.
 *
 * @return string
 */
function ajs_canvas_chosen_fonts_url() {
	if ( ! class_exists( 'Ajs_Canvas_Styles' ) || ! method_exists( 'Ajs_Canvas_Styles', 'chosen_fonts_url' ) ) {
		return '';
	}
	$loaded = ajs_canvas_webfonts_url();
	if ( class_exists( 'Ajs_Builder_Styles' ) ) {
		$loaded .= ' ' . Ajs_Builder_Styles::webfonts_url();
	}
	return Ajs_Canvas_Styles::chosen_fonts_url( $loaded );
}

/**
 * Show the chosen fonts in the block editor too.
 *
 * @return void
 */
function ajs_canvas_editor_fonts() {
	$url = ajs_canvas_chosen_fonts_url();
	if ( '' !== $url ) {
		add_editor_style( str_replace( ',', '%2C', $url ) );
	}
}
add_action( 'admin_init', 'ajs_canvas_editor_fonts' );

/**
 * Load the theme script with defer (dependency-free, no jQuery).
 *
 * @param string $tag    Script tag.
 * @param string $handle Script handle.
 * @param string $src    Script source.
 * @return string
 */
function ajs_canvas_defer_script( $tag, $handle, $src ) {
	if ( 'ajs-canvas' === $handle && false === strpos( $tag, ' defer' ) ) {
		$tag = str_replace( ' src=', ' defer src=', $tag );
	}
	return $tag;
}
add_filter( 'script_loader_tag', 'ajs_canvas_defer_script', 10, 3 );

/**
 * Body classes.
 *
 * @param array $classes Body classes.
 * @return array
 */
function ajs_canvas_body_class( $classes ) {
	$classes[] = 'ajs-canvas';

	if ( is_singular() ) {
		$classes[] = ajs_canvas_has_builder_content( get_queried_object_id() ) ? 'has-ajs-builder' : 'no-ajs-builder';
	}

	if ( ! is_active_sidebar( 'sidebar-1' ) ) {
		$classes[] = 'no-sidebar';
	}

	if ( function_exists( 'is_woocommerce' ) && is_woocommerce() ) {
		if ( is_shop() || is_product_category() || is_product_tag() ) {
			$classes[] = 'ajs-wc-archive';
		}
		if ( is_product() ) {
			$classes[] = 'ajs-wc-single';
		}
	}

	if ( function_exists( 'is_product' ) && is_product() && function_exists( 'ajs_canvas_wc_gallery_thumbs_position' ) ) {
		$classes[] = 'ajs-gallery-thumbs--' . ajs_canvas_wc_gallery_thumbs_position();
	}

	return $classes;
}
add_filter( 'body_class', 'ajs_canvas_body_class' );

/**
 * Register a single fallback sidebar.
 *
 * @return void
 */
function ajs_canvas_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'Sidebar', 'ajs-canvas' ),
			'id'            => 'sidebar-1',
			'description'   => __( 'Optional sidebar for blog archives and posts.', 'ajs-canvas' ),
			'before_widget' => '<section id="%1$s" class="widget %2$s">',
			'after_widget'  => '</section>',
			'before_title'  => '<h2 class="widget__title">',
			'after_title'   => '</h2>',
		)
	);
}
add_action( 'widgets_init', 'ajs_canvas_widgets_init' );

/**
 * WooCommerce hooks for theme customization.
 */
function ajs_canvas_wc_hooks() {
	if ( ! function_exists( 'is_woocommerce' ) ) {
		return;
	}

	$products_per_page = ajs_canvas_wc_products_per_page();
	if ( $products_per_page ) {
		add_filter( 'loop_shop_per_page', function () use ( $products_per_page ) {
			return $products_per_page;
		} );
	}

	// Only take over the column count when the theme's own "Shop columns"
	// control has actually been customized. Otherwise WooCommerce's
	// "Products per row" option stays available and in control.
	$theme_columns = get_theme_mod( 'ajs_canvas_wc_shop_columns', false );
	if ( false !== $theme_columns && '' !== $theme_columns ) {
		$columns = ajs_canvas_wc_shop_columns();
		add_filter( 'loop_shop_columns', function () use ( $columns ) {
			return $columns;
		} );
	}

	$related = ajs_canvas_wc_related_count();
	add_filter( 'woocommerce_output_related_products_args', function ( $args ) use ( $related ) {
		if ( $related < 0 ) {
			$related = 0;
		}
		$args['posts_per_page'] = $related;
		$args['columns']        = min( $related ? $related : 3, ajs_canvas_wc_shop_columns() );
		return $args;
	} );

	$upsells = ajs_canvas_wc_upsells_count();
	add_filter( 'woocommerce_upsell_display_args', function ( $args ) use ( $upsells ) {
		if ( $upsells < 0 ) {
			$upsells = 0;
		}
		$args['posts_per_page'] = $upsells;
		$args['columns']        = min( $upsells ? $upsells : 3, ajs_canvas_wc_shop_columns() );
		return $args;
	} );

	$cross = ajs_canvas_wc_cross_sells_count();
	add_filter( 'woocommerce_cross_sell_display_args', function ( $args ) use ( $cross ) {
		if ( $cross < 0 ) {
			$cross = 0;
		}
		$args['posts_per_page'] = $cross;
		$args['columns']        = min( $cross ? $cross : 3, ajs_canvas_wc_shop_columns() );
		return $args;
	} );

	if ( ! ajs_canvas_wc_show_result_count() ) {
		remove_action( 'woocommerce_before_shop_loop', 'woocommerce_result_count', 20 );
	}

	if ( ! ajs_canvas_wc_show_ordering() ) {
		remove_action( 'woocommerce_before_shop_loop', 'woocommerce_catalog_ordering', 30 );
	}

	if ( ! ajs_canvas_wc_show_sale_badge() ) {
		add_filter( 'woocommerce_sale_flash', function () {
			return '';
		}, 10, 3 );
	}

	if ( ! ajs_canvas_wc_show_product_rating() ) {
		remove_action( 'woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_rating', 5 );
	}

	// The theme prints its own breadcrumb trail inside the content wrapper.
	remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );
}
add_action( 'wp_loaded', 'ajs_canvas_wc_hooks', 20 );

/**
 * Show a welcome notice right after the theme is activated.
 *
 * @return void
 */
function ajs_canvas_activated_notice() {
	if ( ! get_transient( 'ajs_canvas_activated' ) ) {
		return;
	}
	delete_transient( 'ajs_canvas_activated' );

	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}
	?>
	<div class="notice notice-success is-dismissible">
		<p>
			<?php
			if ( ajs_canvas_builder_active() ) {
				printf(
					/* translators: %s: SEO report URL. */
					esc_html__( 'Thanks for choosing AJS Canvas. Design pages with the Visual Page Builder, then check the %s.', 'ajs-canvas' ),
					'<a href="' . esc_url( admin_url( 'admin.php?page=ajs-canvas-seo' ) ) . '">' . esc_html__( 'SEO Report', 'ajs-canvas' ) . '</a>'
				);
			} else {
				printf(
					/* translators: %s: SEO report URL. */
					esc_html__( 'Thanks for choosing AJS Canvas. Write as usual or add the optional Visual Page Builder, then check the %s.', 'ajs-canvas' ),
					'<a href="' . esc_url( admin_url( 'admin.php?page=ajs-canvas-seo' ) ) . '">' . esc_html__( 'SEO Report', 'ajs-canvas' ) . '</a>'
				);
			}
			?>
		</p>
	</div>
	<?php
}
add_action( 'admin_notices', 'ajs_canvas_activated_notice' );

/**
 * On activation: remember to show a notice, and — only when the builder plugin
 * is present and integration is allowed — enable the builder for pages and
 * posts. Flush rewrite rules.
 *
 * @return void
 */
function ajs_canvas_after_switch_theme() {
	set_transient( 'ajs_canvas_activated', 1, 60 );

	if ( ajs_canvas_integrate_builder() && class_exists( 'Ajs_Builder_Settings' ) ) {
		$types = (array) Ajs_Builder_Settings::get( 'post_types', array() );
		foreach ( array( 'page', 'post' ) as $type ) {
			if ( ! in_array( $type, $types, true ) ) {
				$types[] = $type;
			}
		}
		Ajs_Builder_Settings::update( array( 'post_types' => $types ) );
	}

	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'ajs_canvas_after_switch_theme' );
add_action( 'wp', 'myshop_adjust_product_layout' );

/**
 * Single product: show Category / Brand / SKU right after the price.
 *
 * @return void
 */
function myshop_adjust_product_layout() {
    // WooCommerce may be inactive: is_product() only exists when it is loaded.
    if ( ! function_exists( 'is_product' ) || ! is_product() ) {
        return;
    }

    remove_action(
        'woocommerce_single_product_summary',
        'woocommerce_template_single_meta',
        40
    );

    // Category / Brand / SKU right after the price (price is at priority 10).
    add_action(
        'woocommerce_single_product_summary',
        'woocommerce_template_single_meta',
        11
    );
}
// Register WooCommerce sidebar
add_action( 'widgets_init', 'industrofy_register_shop_sidebar' );

function industrofy_register_shop_sidebar() {
    register_sidebar( array(
        'name'          => 'WooCommerce Shop Sidebar',
        'id'            => 'woocommerce-shop-sidebar',
        'description'   => 'Sidebar for shop and product category pages.',
        'before_widget' => '<div class="shop-sidebar-widget">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="shop-sidebar-title">',
        'after_title'   => '</h3>',
    ) );
}
// Display sidebar on shop and product category pages
add_action( 'woocommerce_before_main_content', 'industrofy_show_shop_sidebar', 15 );

function industrofy_show_shop_sidebar() {
    if ( is_shop() || is_product_category() || is_product_tag() ) {
        if ( ! is_active_sidebar( 'woocommerce-shop-sidebar' ) ) {
            echo '<div class="shop-layout shop-layout--no-sidebar">';
            echo '<div class="shop-products">';
            return;
        }

        echo '<div class="shop-layout">';
        echo '<button type="button" class="shop-filter-toggle" aria-expanded="false" aria-controls="shop-sidebar">';
        echo '<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true"><path d="M4 6h16M7 12h10M10 18h4"/></svg>';
        echo esc_html__( 'Filters', 'ajs-canvas' );
        echo '</button>';
        echo '<aside class="shop-sidebar" id="shop-sidebar">';
        dynamic_sidebar( 'woocommerce-shop-sidebar' );
        echo '</aside>';
        echo '<div class="shop-products">';
    }
}

add_action( 'woocommerce_after_main_content', 'industrofy_close_shop_layout', 5 );

function industrofy_close_shop_layout() {
    if ( is_shop() || is_product_category() || is_product_tag() ) {
        echo '</div></div>';
    }
}
add_action( 'wp', function () {
    if ( ! function_exists( 'is_product' ) || ! is_product() ) {
        return;
    }

    global $wp_filter;

    $hook = 'woocommerce_single_product_summary';

    if ( empty( $wp_filter[ $hook ]->callbacks ) ) {
        return;
    }

    foreach ( $wp_filter[ $hook ]->callbacks as $priority => $callbacks ) {
        foreach ( $callbacks as $callback ) {
            $function = $callback['function'];

            if ( is_string( $function ) ) {
                $name = $function;
            } elseif ( is_array( $function ) ) {
                $name = ( is_object( $function[0] )
                    ? get_class( $function[0] )
                    : $function[0] ) . '::' . $function[1];
            } else {
                $name = 'Closure or anonymous function';
            }

            error_log(
                'Product summary hook | Priority: ' .
                $priority . ' | Callback: ' . $name
            );
        }
    }
}, 999 );




add_action('wp_footer', function () {
    ?>
    <script>
    document.addEventListener('input', function (event) {
        if (!event.target.matches('#word-limit-100')) return;

        let words = event.target.value.match(/\S+/g) || [];

        if (words.length > 100) {
            event.target.value = words.slice(0, 100).join(' ');
        }
    });
    </script>
    <?php
});

/**
 * Email sender: replaces the default "WordPress <wordpress@...>" From.
 * Change these to a real mailbox on your domain.
 */
add_filter( 'wp_mail_from', function () {
	return 'info@indotechsol.com';
} );

add_filter( 'wp_mail_from_name', function () {
	return 'Indotech Solutions';
} );

// Make the bounce (envelope) address match the From address so SPF lines up with DMARC.
add_action( 'phpmailer_init', function ( $phpmailer ) {
	$phpmailer->Sender = $phpmailer->From;
} );
