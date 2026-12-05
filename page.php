<?php
/**
 * Page template.
 *
 * Pages designed with the AJS Builder are rendered by the plugin's own
 * template; this handles standard pages.
 *
 * @package Ajs_Canvas
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main" class="site-main">
	<div class="ajs-canvas-container ajs-canvas-layout<?php echo ajs_canvas_has_sidebar() ? ' has-sidebar' : ''; ?>">
		<div class="site-content__primary">
			<?php
			while ( have_posts() ) :
				the_post();
				get_template_part( 'template-parts/content', 'page' );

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
</main>
<?php
get_footer();
