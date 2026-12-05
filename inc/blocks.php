<?php
/**
 * Block editor integration — custom block styles and patterns.
 *
 * Registers a small set of theme-flavoured block styles and one starter pattern
 * so the theme plays nicely with the block editor and Shopify-style curation.
 *
 * @package Ajs_Canvas
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register custom block styles.
 *
 * @return void
 */
function ajs_canvas_register_block_styles() {
	if ( ! function_exists( 'register_block_style' ) ) {
		return;
	}

	register_block_style(
		'core/button',
		array(
			'name'         => 'ajs-outline',
			'label'        => __( 'Outline', 'ajs-canvas' ),
			'inline_style' => '.wp-block-button.is-style-ajs-outline .wp-block-button__link{background:transparent;border:2px solid currentColor;}',
		)
	);

	register_block_style(
		'core/quote',
		array(
			'name'         => 'ajs-accent',
			'label'        => __( 'Accent border', 'ajs-canvas' ),
			'inline_style' => '.wp-block-quote.is-style-ajs-accent{border-left:4px solid var(--ajs-canvas-accent,#2563eb);padding-left:1.25rem;}',
		)
	);

	register_block_style(
		'core/image',
		array(
			'name'         => 'ajs-rounded',
			'label'        => __( 'Rounded', 'ajs-canvas' ),
			'inline_style' => '.wp-block-image.is-style-ajs-rounded img{border-radius:12px;}',
		)
	);
}
add_action( 'init', 'ajs_canvas_register_block_styles' );

/**
 * Register the theme's block patterns.
 *
 * @return void
 */
function ajs_canvas_register_block_patterns() {
	if ( ! function_exists( 'register_block_pattern' ) ) {
		return;
	}

	register_block_pattern(
		'ajs-canvas/hero',
		array(
			'title'      => __( 'Hero banner', 'ajs-canvas' ),
			'categories' => array( 'featured' ),
			'content'    => '<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"4rem","bottom":"4rem"}}},"backgroundColor":"base","layout":{"type":"constrained"}} -->'
				. '<div class="wp-block-group alignfull has-base-background-color has-background" style="padding-top:4rem;padding-bottom:4rem">'
				. '<!-- wp:heading {"textAlign":"center","level":1} --><h1 class="wp-block-heading has-text-align-center">' . esc_html__( 'Build something beautiful', 'ajs-canvas' ) . '</h1><!-- /wp:heading -->'
				. '<!-- wp:paragraph {"align":"center"} --><p class="has-text-align-center">' . esc_html__( 'A clean starting point for your next page.', 'ajs-canvas' ) . '</p><!-- /wp:paragraph -->'
				. '<!-- wp:buttons {"layout":{"type":"flex","justifyContent":"center"}} --><div class="wp-block-buttons">'
				. '<!-- wp:button --><div class="wp-block-button"><a class="wp-block-button__link wp-element-button">' . esc_html__( 'Get started', 'ajs-canvas' ) . '</a></div><!-- /wp:button -->'
				. '</div><!-- /wp:buttons -->'
				. '</div><!-- /wp:group -->',
		)
	);

	if ( function_exists( 'register_block_pattern_category' ) ) {
		register_block_pattern_category(
			'ajs-canvas',
			array( 'label' => __( 'AJS Canvas', 'ajs-canvas' ) )
		);
	}
}
add_action( 'init', 'ajs_canvas_register_block_patterns' );
