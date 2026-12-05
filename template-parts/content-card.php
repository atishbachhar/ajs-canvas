<?php
/**
 * Post card used in archives, the blog index and related posts.
 *
 * The first post on the first page of the blog index is shown as a wide
 * "featured" card.
 *
 * @package Ajs_Canvas
 */

defined( 'ABSPATH' ) || exit;

global $wp_query;
$ajs_canvas_featured = is_home() && ! is_paged() && in_the_loop() && 0 === $wp_query->current_post && $wp_query->post_count > 1;
$ajs_canvas_classes  = array( 'post-card' );
if ( $ajs_canvas_featured ) {
	$ajs_canvas_classes[] = 'post-card--featured';
}
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( $ajs_canvas_classes ); ?>>
	<div class="post-card__media">
		<a class="post-card__thumb" href="<?php the_permalink(); ?>" aria-hidden="true" tabindex="-1">
			<?php
			if ( has_post_thumbnail() && ! post_password_required() ) {
				the_post_thumbnail( $ajs_canvas_featured ? 'large' : 'medium_large', array( 'loading' => $ajs_canvas_featured ? 'eager' : 'lazy' ) );
			} else {
				ajs_canvas_post_placeholder();
			}
			?>
		</a>
		<?php ajs_canvas_post_badge( 'post-card__badge' ); ?>
	</div>

	<div class="post-card__body">
		<?php if ( ajs_canvas_show_entry_meta() ) : ?>
			<div class="post-card__meta">
				<?php $ajs_canvas_card_categories = get_the_category(); ?>
				<?php if ( ! empty( $ajs_canvas_card_categories ) ) : ?>
					<a class="post-card__category" href="<?php echo esc_url( get_category_link( $ajs_canvas_card_categories[0] ) ); ?>"><?php echo esc_html( $ajs_canvas_card_categories[0]->name ); ?></a>
				<?php endif; ?>
				<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date( 'M Y' ) ); ?></time>
			</div>
		<?php endif; ?>

		<?php
		the_title(
			sprintf( '<h2 class="post-card__title"><a href="%s" rel="bookmark">', esc_url( get_permalink() ) ),
			'</a></h2>'
		);
		?>
		<div class="post-card__excerpt"><?php the_excerpt(); ?></div>

		<a class="post-card__more" href="<?php the_permalink(); ?>">
			<?php echo esc_html( ajs_canvas_read_more_label() ); ?>
			<span class="screen-reader-text"> <?php the_title(); ?></span>
			<?php echo ajs_canvas_blog_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
		</a>
	</div>
</article>
