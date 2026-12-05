<?php
/**
 * Single post template.
 *
 * Pages designed with the AJS Builder are rendered by the plugin's own
 * template, so this file only handles standard posts.
 *
 * @package Ajs_Canvas
 */

defined( 'ABSPATH' ) || exit;

get_header();

if ( ajs_canvas_option( 'blog_progress', true ) ) :
	?>
	<div class="ajs-progress" aria-hidden="true"><span></span></div>
	<?php
endif;
?>
<main id="main" class="site-main ajs-blog-main ajs-single-main">
	<div class="ajs-canvas-container ajs-canvas-layout<?php echo ajs_canvas_has_sidebar() ? ' has-sidebar' : ''; ?>">
		<div class="site-content__primary">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/content', 'single' );

				if ( comments_open() || get_comments_number() ) {
					comments_template();
				}
			endwhile;
			?>
		</div>
		<?php
		if ( ajs_canvas_has_sidebar() ) {
			get_sidebar();
		}
		?>
	</div>
	<?php
	rewind_posts();
	while ( have_posts() ) :
		the_post();
		ajs_canvas_related_posts();
	endwhile;
	?>
</main>
<?php
get_footer();
