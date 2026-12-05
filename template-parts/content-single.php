<?php
/**
 * Single post content.
 *
 * @package Ajs_Canvas
 */

defined( 'ABSPATH' ) || exit;

$ajs_canvas_author_id = (int) get_the_author_meta( 'ID' );
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'entry ajs-single' ); ?>>
	<header class="entry-header ajs-single__header">
		<?php ajs_canvas_breadcrumbs(); ?>

		<?php
		$ajs_canvas_cats = get_the_category();
		if ( $ajs_canvas_cats ) :
			?>
			<div class="ajs-single__cats">
				<?php foreach ( $ajs_canvas_cats as $ajs_canvas_cat ) : ?>
					<a class="ajs-badge" href="<?php echo esc_url( get_category_link( $ajs_canvas_cat ) ); ?>"><?php echo esc_html( $ajs_canvas_cat->name ); ?></a>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<?php the_title( '<h1 class="entry-title">', '</h1>' ); ?>

		<?php if ( has_excerpt() ) : ?>
			<p class="ajs-single__lead"><?php echo esc_html( get_the_excerpt() ); ?></p>
		<?php endif; ?>

		<?php if ( ajs_canvas_show_entry_meta() ) : ?>
			<div class="ajs-single__meta">
				<a class="ajs-single__author" href="<?php echo esc_url( get_author_posts_url( $ajs_canvas_author_id ) ); ?>">
					<?php echo get_avatar( $ajs_canvas_author_id, 44 ); ?>
					<span>
						<span class="ajs-single__author-label"><?php esc_html_e( 'Written by', 'ajs-canvas' ); ?></span>
						<span class="ajs-single__author-name"><?php echo esc_html( get_the_author() ); ?></span>
					</span>
				</a>
				<span class="ajs-single__meta-item">
					<?php echo ajs_canvas_blog_icon( 'calendar' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
					<time datetime="<?php echo esc_attr( get_the_date( DATE_W3C ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
				</span>
				<span class="ajs-single__meta-item">
					<?php echo ajs_canvas_blog_icon( 'clock' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- static SVG. ?>
					<?php echo esc_html( ajs_canvas_reading_time_label() ); ?>
				</span>
			</div>
		<?php endif; ?>
	</header>

	<?php if ( has_post_thumbnail() && ! post_password_required() ) : ?>
		<?php
		// Square/portrait images (e.g. product shots) are shown whole, not cropped to a banner.
		$ajs_canvas_thumb_meta = wp_get_attachment_metadata( get_post_thumbnail_id() );
		$ajs_canvas_thumb_fit  = ( ! empty( $ajs_canvas_thumb_meta['width'] ) && ! empty( $ajs_canvas_thumb_meta['height'] ) && $ajs_canvas_thumb_meta['width'] / $ajs_canvas_thumb_meta['height'] < 1.2 ) ? ' ajs-single__thumb--contain' : '';
		?>
		<figure class="entry-thumbnail ajs-single__thumb<?php echo esc_attr( $ajs_canvas_thumb_fit ); ?>">
			<?php the_post_thumbnail( 'large', array( 'loading' => 'eager', 'fetchpriority' => 'high' ) ); ?>
			<?php if ( get_the_post_thumbnail_caption() ) : ?>
				<figcaption><?php the_post_thumbnail_caption(); ?></figcaption>
			<?php endif; ?>
		</figure>
	<?php endif; ?>

	<div class="entry-content">
		<?php
		the_content(
			sprintf(
				/* translators: %s: post title. */
				esc_html__( 'Continue reading %s', 'ajs-canvas' ),
				'<span class="screen-reader-text">' . get_the_title() . '</span>'
			)
		);
		wp_link_pages(
			array(
				'before' => '<nav class="page-links">' . esc_html__( 'Pages:', 'ajs-canvas' ),
				'after'  => '</nav>',
			)
		);
		?>
	</div>

	<footer class="entry-footer ajs-single__footer">
		<?php
		$ajs_canvas_tags = get_the_tags();
		if ( $ajs_canvas_tags ) :
			?>
			<div class="ajs-single__tags">
				<?php foreach ( $ajs_canvas_tags as $ajs_canvas_tag ) : ?>
					<a class="ajs-tag" href="<?php echo esc_url( get_tag_link( $ajs_canvas_tag ) ); ?>">#<?php echo esc_html( $ajs_canvas_tag->name ); ?></a>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
		<?php ajs_canvas_share_links(); ?>
	</footer>

	<?php ajs_canvas_author_box(); ?>

	<?php
	the_post_navigation(
		array(
			'prev_text' => '<span class="nav-label">' . esc_html__( '← Previous post', 'ajs-canvas' ) . '</span><span class="nav-title">%title</span>',
			'next_text' => '<span class="nav-label">' . esc_html__( 'Next post →', 'ajs-canvas' ) . '</span><span class="nav-title">%title</span>',
		)
	);
	?>
</article>
