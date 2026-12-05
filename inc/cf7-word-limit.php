<?php
/**
 * Word limit for Contact Form 7 textareas, added from the theme so the plugin
 * itself stays untouched.
 *
 * - Front end: assets/js/cf7-word-limit.js stops typing past the limit and
 *   shows a live "12 / 100 words" counter.
 * - Server: the same limit is checked on submit, so it can't be bypassed.
 *
 * Default limit: 100 words (change with the `ajs_canvas_cf7_word_limit` filter).
 * Per field: add a class in the form tag, e.g.
 *   [textarea your-message class:word-limit-50]
 * Use class:word-limit-0 to turn the limit off for one field.
 *
 * @package Ajs_Canvas
 */

defined( 'ABSPATH' ) || exit;

/**
 * Default word limit for CF7 textareas.
 *
 * @return int
 */
function ajs_canvas_cf7_default_word_limit() {
	return (int) apply_filters( 'ajs_canvas_cf7_word_limit', 100 );
}

/**
 * Load the word-limit script when Contact Form 7 is active.
 *
 * @return void
 */
function ajs_canvas_cf7_word_limit_assets() {
	if ( ! defined( 'WPCF7_VERSION' ) ) {
		return;
	}

	wp_enqueue_script( 'ajs-canvas-cf7-word-limit', AJS_CANVAS_URI . 'assets/js/cf7-word-limit.js', array(), AJS_CANVAS_VERSION, true );
	wp_localize_script(
		'ajs-canvas-cf7-word-limit',
		'ajsCanvasWordLimit',
		array(
			'limit' => ajs_canvas_cf7_default_word_limit(),
			/* translators: 1: words used, 2: word limit. */
			'label' => __( '%1$s / %2$s words', 'ajs-canvas' ),
		)
	);

	wp_register_style( 'ajs-canvas-cf7-word-limit', false, array(), AJS_CANVAS_VERSION );
	wp_enqueue_style( 'ajs-canvas-cf7-word-limit' );
	wp_add_inline_style(
		'ajs-canvas-cf7-word-limit',
		'.ajs-word-count{display:block;margin-top:4px;font-size:.85em;opacity:.75;text-align:right}.ajs-word-count.is-at-limit{color:#d63638;opacity:1}'
	);
}
add_action( 'wp_enqueue_scripts', 'ajs_canvas_cf7_word_limit_assets' );

/**
 * Check the word limit on submit.
 *
 * @param WPCF7_Validation $result Validation result.
 * @param WPCF7_FormTag    $tag    The textarea tag.
 * @return WPCF7_Validation
 */
function ajs_canvas_cf7_validate_word_limit( $result, $tag ) {
	$limit = ajs_canvas_cf7_default_word_limit();

	$classes = method_exists( $tag, 'get_class_option' ) ? (string) $tag->get_class_option() : '';
	if ( preg_match( '/(?:^|\s)word-limit-(\d+)(?:\s|$)/', $classes, $m ) ) {
		$limit = (int) $m[1];
	}
	if ( $limit <= 0 ) {
		return $result;
	}

	// phpcs:ignore WordPress.Security.NonceVerification.Missing -- CF7 handles its own nonce.
	$value = isset( $_POST[ $tag->name ] ) ? (string) wp_unslash( $_POST[ $tag->name ] ) : '';
	$words = preg_match_all( '/\S+/u', $value );

	if ( $words > $limit ) {
		/* translators: %d: word limit. */
		$result->invalidate( $tag, sprintf( __( 'Please keep your message to %d words or fewer.', 'ajs-canvas' ), $limit ) );
	}

	return $result;
}
add_filter( 'wpcf7_validate_textarea', 'ajs_canvas_cf7_validate_word_limit', 20, 2 );
add_filter( 'wpcf7_validate_textarea*', 'ajs_canvas_cf7_validate_word_limit', 20, 2 );
