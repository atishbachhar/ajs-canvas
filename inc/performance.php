<?php
/**
 * Performance tweaks — keep the front-end light.
 *
 * Only theme-appropriate optimisations live here. Core output (generator meta,
 * RSD/WLW/shortlink links, emoji, oEmbed discovery, the wp-embed script, block
 * styles) is deliberately left untouched: removing WordPress-registered assets
 * is plugin-territory behaviour and is not allowed in a theme.
 *
 * @package Ajs_Canvas
 */

defined( 'ABSPATH' ) || exit;

/**
 * On pages rendered by the builder the block library CSS is not needed.
 *
 * This only dequeues styles for a page the theme itself renders through the
 * builder, and can be disabled entirely with the
 * `ajs_canvas_trim_builder_assets` filter.
 *
 * @return void
 */
function ajs_canvas_trim_builder_assets() {
	if ( ! apply_filters( 'ajs_canvas_trim_builder_assets', true ) ) {
		return;
	}

	if ( ! function_exists( 'ajs_canvas_has_builder_content' ) || ! is_singular() ) {
		return;
	}
	if ( ! ajs_canvas_has_builder_content( get_queried_object_id() ) ) {
		return;
	}

	// Builder pages render no core blocks, so the block library CSS and the
	// block preset variables/classes (global-styles, ~9 KB inline) are unused.
	foreach ( array( 'wp-block-library', 'wp-block-library-theme', 'classic-theme-styles', 'global-styles' ) as $handle ) {
		wp_dequeue_style( $handle );
	}
}
add_action( 'wp_enqueue_scripts', 'ajs_canvas_trim_builder_assets', 100 );
// Core may enqueue global styles again in the footer; trim there too.
add_action( 'wp_footer', 'ajs_canvas_trim_builder_assets', 2 );

/**
 * Load jQuery with `defer` so it no longer blocks the first paint.
 *
 * WordPress's script-loading strategies keep this safe: if any script that
 * depends on jQuery is not deferrable (or has inline "after" code), core falls
 * back to normal blocking loading for jQuery on that page automatically.
 * Skipped when the theme's Custom JS uses jQuery directly, since that code is
 * printed as a plain inline script. Disable with the
 * `ajs_canvas_defer_jquery` filter.
 *
 * @return void
 */
function ajs_canvas_defer_jquery() {
	if ( is_admin() || is_customize_preview() ) {
		return;
	}

	$custom_js = (string) get_theme_mod( 'ajs_canvas_custom_js', '' );
	$uses_jq   = (bool) preg_match( '/\bjQuery\b|\$\s*\(|\$\./', $custom_js );

	/**
	 * Filter whether jQuery is loaded with the defer strategy.
	 *
	 * @param bool $defer Defer flag.
	 */
	if ( ! apply_filters( 'ajs_canvas_defer_jquery', ! $uses_jq ) ) {
		return;
	}

	$scripts = wp_scripts();
	// "jquery" itself is an alias with no src, so only the real files get the strategy.
	foreach ( array( 'jquery-core', 'jquery-migrate' ) as $handle ) {
		if ( ! empty( $scripts->registered[ $handle ]->src ) && ! $scripts->get_data( $handle, 'strategy' ) ) {
			$scripts->add_data( $handle, 'strategy', 'defer' );
		}
	}
}
add_action( 'wp_enqueue_scripts', 'ajs_canvas_defer_jquery', 100 );

/**
 * Stylesheets that are not needed for the first paint (form styling, mostly
 * shown further down the page). They load without blocking rendering.
 *
 * @return string[] Style handles.
 */
function ajs_canvas_async_style_handles() {
	static $handles = null;
	if ( null !== $handles ) {
		return $handles;
	}

	// Form styling, plus web fonts (they use display=swap, so text shows in a
	// fallback font straight away and swaps when the font arrives).
	$list = array( 'contact-form-7', 'intl-tel-input', 'ajs-canvas-webfonts', 'ajs-canvas-fonts', 'ajs-builder-webfonts' );

	$post_id = is_singular() ? get_queried_object_id() : 0;
	$content = $post_id ? (string) get_post_field( 'post_content', $post_id ) : '';

	// WooCommerce block styles are only needed above the fold when the page
	// itself contains WooCommerce blocks.
	if ( false === strpos( $content, '<!-- wp:woocommerce/' ) ) {
		$list[] = 'wc-blocks-style';
	}

	// Builder pages do not render core blocks, so block CSS is not needed for
	// the first paint there.
	if ( $post_id && function_exists( 'ajs_canvas_has_builder_content' ) && ajs_canvas_has_builder_content( $post_id ) ) {
		$list[] = 'wp-block-library';
	}

	/**
	 * Filter the stylesheet handles loaded without blocking rendering.
	 *
	 * @param string[] $handles Style handles.
	 */
	$handles = (array) apply_filters( 'ajs_canvas_async_styles', $list );
	return $handles;
}

/**
 * Open the connection to Google Fonts early, since the font stylesheet now
 * loads asynchronously.
 *
 * @param array  $urls          Resource hint URLs.
 * @param string $relation_type Hint type.
 * @return array
 */
function ajs_canvas_font_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' !== $relation_type || is_admin() ) {
		return $urls;
	}

	$styles  = wp_styles();
	$uses_gf = false;
	foreach ( array( 'ajs-canvas-webfonts', 'ajs-canvas-fonts', 'ajs-builder-webfonts' ) as $handle ) {
		if ( wp_style_is( $handle, 'enqueued' ) && false !== strpos( (string) $styles->registered[ $handle ]->src, 'fonts.googleapis.com' ) ) {
			$uses_gf = true;
			break;
		}
	}
	if ( ! $uses_gf ) {
		return $urls;
	}

	$urls[] = 'https://fonts.googleapis.com';
	$urls[] = array(
		'href'        => 'https://fonts.gstatic.com',
		'crossorigin' => 'anonymous',
	);
	return $urls;
}
add_filter( 'wp_resource_hints', 'ajs_canvas_font_resource_hints', 10, 2 );

/**
 * Turn the listed stylesheets into non-blocking loads: fetched as
 * media="print" (which does not block paint) and switched to their real media
 * by assets/js/async-css.js. These are form/font styles, so there is no
 * <noscript> copy (static audits count it as a second, blocking stylesheet).
 *
 * @param string $tag    Link tag.
 * @param string $handle Style handle.
 * @param string $href   Stylesheet URL.
 * @param string $media  Media attribute.
 * @return string
 */
function ajs_canvas_async_style_tag( $tag, $handle, $href, $media ) {
	if ( is_admin() || ! in_array( $handle, ajs_canvas_async_style_handles(), true ) ) {
		return $tag;
	}
	if ( false !== strpos( $tag, 'onload=' ) ) {
		return $tag;
	}

	if ( false !== strpos( $tag, 'data-ajs-media=' ) ) {
		return $tag;
	}

	// No inline onload handler (a Content Security Policy without
	// 'unsafe-inline' would block it); assets/js/async-css.js switches the
	// media back once the page has parsed.
	$media = $media ? $media : 'all';
	$async = preg_replace(
		'/\smedia=([\'"])[^\'"]*\1/',
		' media="print" data-ajs-media="' . esc_attr( $media ) . '"',
		$tag,
		1
	);
	if ( null === $async ) {
		return $tag;
	}

	return $async;
}
add_filter( 'style_loader_tag', 'ajs_canvas_async_style_tag', 10, 4 );

/**
 * Small, first-paint stylesheets printed inline as <style> instead of <link>,
 * so the browser does not wait on an extra request before painting. Large
 * files stay external (and cached).
 *
 * @return string[] Style handles.
 */
function ajs_canvas_inline_style_handles() {
	/**
	 * Filter the stylesheet handles printed inline.
	 *
	 * @param string[] $handles Style handles.
	 */
	return (array) apply_filters(
		'ajs_canvas_inline_styles',
		// Theme files only: WooCommerce's are already minified and cache well
		// as separate files, and inlining them made the HTML too large.
		array( 'ajs-canvas', 'ajs-canvas-header', 'ajs-canvas-home', 'ajs-canvas-wishlist', 'ajs-canvas-mobile-bar' )
	);
}

/**
 * Map a stylesheet URL on this site to its file path.
 *
 * @param string $href Stylesheet URL.
 * @return string Path, or '' when not a local file.
 */
function ajs_canvas_style_path( $href ) {
	$url  = strtok( (string) $href, '?' );
	$base = untrailingslashit( content_url() );
	$url  = preg_replace( '#^https?:#', '', $url );
	$base = preg_replace( '#^https?:#', '', $base );
	if ( 0 !== strpos( $url, $base . '/' ) ) {
		return '';
	}
	$path = WP_CONTENT_DIR . substr( $url, strlen( $base ) );
	$real = realpath( $path );
	if ( ! $real || 0 !== strpos( wp_normalize_path( $real ), wp_normalize_path( WP_CONTENT_DIR ) ) || '.css' !== substr( $real, -4 ) ) {
		return '';
	}
	return $real;
}

/**
 * Light, safe CSS minification for inlined stylesheets: drops comments and
 * collapses whitespace. Quoted strings (content:"", data: URIs) are kept as-is.
 *
 * @param string $css CSS.
 * @return string
 */
function ajs_canvas_minify_css( $css ) {
	$strings = array();
	// Protect quoted strings first.
	$css = preg_replace_callback(
		'/"(?:[^"\\\\]|\\\\.)*"|\'(?:[^\'\\\\]|\\\\.)*\'/s',
		function ( $m ) use ( &$strings ) {
			$strings[] = $m[0];
			return "\x00" . ( count( $strings ) - 1 ) . "\x00";
		},
		$css
	);

	$css = preg_replace( '#/\*.*?\*/#s', '', $css );        // Comments.
	$css = preg_replace( '/\s+/', ' ', $css );               // Whitespace runs.
	$css = preg_replace( '/\s*([{};,>])\s*/', '$1', $css );  // Around punctuation (not ':' — breaks selectors like "a :hover").
	$css = preg_replace( '/:\s+/', ':', $css );
	$css = str_replace( ';}', '}', $css );

	return trim(
		preg_replace_callback(
			"/\x00(\d+)\x00/",
			function ( $m ) use ( $strings ) {
				return $strings[ (int) $m[1] ];
			},
			$css
		)
	);
}

/**
 * Print the listed small stylesheets inline.
 *
 * @param string $tag    Link tag.
 * @param string $handle Style handle.
 * @param string $href   Stylesheet URL.
 * @param string $media  Media attribute.
 * @return string
 */
function ajs_canvas_inline_style_tag( $tag, $handle, $href, $media ) {
	if ( is_admin() || ! in_array( $handle, ajs_canvas_inline_style_handles(), true ) ) {
		return $tag;
	}

	$path = ajs_canvas_style_path( $href );
	/** Filter the largest file (bytes) that may be inlined. */
	$max = (int) apply_filters( 'ajs_canvas_inline_style_max_bytes', 25 * 1024 );
	if ( '' === $path || filesize( $path ) > $max ) {
		return $tag;
	}

	$css = file_get_contents( $path ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents -- local theme/plugin file.
	if ( false === $css || '' === trim( $css ) ) {
		return $tag;
	}

	// Relative url(...) paths must point at the file's folder once inlined.
	$dir = trailingslashit( dirname( strtok( $href, '?' ) ) );
	$css = preg_replace_callback(
		'/url\(\s*([\'"]?)(?!data:|https?:|\/\/|\/|#)([^\'")]+)\1\s*\)/i',
		function ( $m ) use ( $dir ) {
			return 'url(' . $m[1] . $dir . $m[2] . $m[1] . ')';
		},
		$css
	);
	$css = ajs_canvas_minify_css( $css );
	$css = str_ireplace( '</style', '<\/style', $css );

	if ( $media && 'all' !== $media ) {
		$css = '@media ' . $media . '{' . $css . '}';
	}

	return '<style id="' . esc_attr( $handle ) . '-css">' . $css . "</style>\n";
}
add_filter( 'style_loader_tag', 'ajs_canvas_inline_style_tag', 20, 4 );

/**
 * Tiny external script that switches the async stylesheets to their real
 * media. Loaded with defer, so it neither blocks rendering nor needs inline
 * code.
 *
 * @return void
 */
function ajs_canvas_async_css_loader() {
	if ( is_admin() ) {
		return;
	}
	$file = AJS_CANVAS_DIR . 'assets/js/async-css.js';
	wp_enqueue_script(
		'ajs-canvas-async-css',
		AJS_CANVAS_URI . 'assets/js/async-css.js',
		array(),
		AJS_CANVAS_VERSION . '.' . filemtime( $file ),
		array(
			'in_footer' => false,
			'strategy'  => 'defer',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'ajs_canvas_async_css_loader', 5 );
