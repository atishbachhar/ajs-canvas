<?php
/**
 * Main template — blog / fallback archive.
 *
 * @package Ajs_Canvas
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main" class="site-main ajs-blog-main">
	<?php
	$ajs_canvas_blog_page = (int) get_option( 'page_for_posts' );
	$ajs_canvas_blog_has_builder = $ajs_canvas_blog_page && function_exists( 'ajs_canvas_has_builder_content' ) && ajs_canvas_has_builder_content( $ajs_canvas_blog_page );
	if ( $ajs_canvas_blog_has_builder ) :
		global $post;
		$ajs_canvas_original_post = $post;
		$post                    = get_post( $ajs_canvas_blog_page ); // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- Use the Posts page as builder context.
		setup_postdata( $post );
		?>
		<section class="ajs-blog-builder" data-ajs-canvas>
			<?php echo ajs_canvas_render_builder( $ajs_canvas_blog_page ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Rendered and escaped by AJS Builder. ?>
		</section>
		<?php
		$post = $ajs_canvas_original_post; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited -- Restore main query context.
		if ( $post ) {
			setup_postdata( $post );
		}
	endif;
	?>
	<?php if ( $ajs_canvas_blog_page && ! $ajs_canvas_blog_has_builder && current_user_can( 'edit_post', $ajs_canvas_blog_page ) ) : ?>
		<div class="ajs-blog-builder-prompt" role="status">
			<p><?php esc_html_e( 'No saved AJS Builder sections are attached to this Posts page yet.', 'ajs-canvas' ); ?></p>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=ajs-builder&action=edit&post=' . $ajs_canvas_blog_page ) ); ?>"><?php esc_html_e( 'Open the Blogs page in AJS Builder', 'ajs-canvas' ); ?></a>
		</div>
	<?php endif; ?>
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
