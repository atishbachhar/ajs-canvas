<?php
/**
 * Archive template.
 *
 * @package Ajs_Canvas
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main" class="site-main ajs-blog-main">
	<div class="ajs-canvas-container">
	<?php get_template_part( 'template-parts/blog', 'filters' ); ?>
		<?php if ( have_posts() ) : ?>
			<div class="post-list">
				<?php
				while ( have_posts() ) :
					the_post();
					get_template_part( 'template-parts/content', 'card' );
				endwhile;
				?>
			</div>

			<?php ajs_canvas_pagination(); ?>

		<?php else : ?>
			<?php get_template_part( 'template-parts/content', 'none' ); ?>
		<?php endif; ?>
	</div>
</main>
<?php
get_footer();
