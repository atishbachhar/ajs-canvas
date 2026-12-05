<?php
/**
 * Page header band for the blog index, archives and search results.
 *
 * @package Ajs_Canvas
 */

defined( 'ABSPATH' ) || exit;

$ajs_canvas_eyebrow = '';
$ajs_canvas_desc    = '';

if ( is_search() ) {
	$ajs_canvas_eyebrow = __( 'Search results', 'ajs-canvas' );
	/* translators: %s: search query. */
	$ajs_canvas_title = sprintf( __( 'Results for “%s”', 'ajs-canvas' ), '<span>' . esc_html( get_search_query() ) . '</span>' );
} elseif ( is_home() ) {
	$ajs_canvas_eyebrow = __( 'Blog', 'ajs-canvas' );
	$ajs_canvas_page    = (int) get_option( 'page_for_posts' );
	$ajs_canvas_title   = esc_html( $ajs_canvas_page ? get_the_title( $ajs_canvas_page ) : __( 'Latest posts', 'ajs-canvas' ) );
	if ( $ajs_canvas_page && has_excerpt( $ajs_canvas_page ) ) {
		$ajs_canvas_desc = wpautop( esc_html( get_the_excerpt( $ajs_canvas_page ) ) );
	}
} else {
	if ( is_category() ) {
		$ajs_canvas_eyebrow = __( 'Category', 'ajs-canvas' );
	} elseif ( is_tag() ) {
		$ajs_canvas_eyebrow = __( 'Tag', 'ajs-canvas' );
	} elseif ( is_author() ) {
		$ajs_canvas_eyebrow = __( 'Author', 'ajs-canvas' );
	} elseif ( is_date() ) {
		$ajs_canvas_eyebrow = __( 'Archive', 'ajs-canvas' );
	}
	$ajs_canvas_title = wp_kses_post( ( is_category() || is_tag() || is_tax() ) ? single_term_title( '', false ) : get_the_archive_title() );
	if ( is_author() ) {
		$ajs_canvas_title = esc_html( get_the_author_meta( 'display_name', (int) get_query_var( 'author' ) ) );
	}
	$ajs_canvas_desc = get_the_archive_description();
}
?>
<header class="ajs-blog-hero">
	<div class="ajs-canvas-container">
		<?php ajs_canvas_breadcrumbs(); ?>
		<?php if ( $ajs_canvas_eyebrow ) : ?>
			<span class="ajs-blog-hero__eyebrow"><?php echo esc_html( $ajs_canvas_eyebrow ); ?></span>
		<?php endif; ?>
		<h1 class="page-title ajs-blog-hero__title"><?php echo $ajs_canvas_title; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped above. ?></h1>
		<?php if ( $ajs_canvas_desc ) : ?>
			<div class="archive-description ajs-blog-hero__desc"><?php echo wp_kses_post( $ajs_canvas_desc ); ?></div>
		<?php endif; ?>
		<?php if ( is_search() ) : ?>
			<div class="ajs-blog-hero__search"><?php get_search_form(); ?></div>
		<?php endif; ?>
	</div>
</header>
