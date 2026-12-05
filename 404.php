<?php
/**
 * 404 template.
 *
 * @package Ajs_Canvas
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main" class="site-main">
	<div class="ajs-canvas-container">
		<section class="error-404 not-found">
			<header class="page-header">
				<h1 class="page-title"><?php esc_html_e( 'Page not found', 'ajs-canvas' ); ?></h1>
			</header>
			<div class="page-content">
				<p><?php esc_html_e( 'The page you are looking for could not be found. Try searching instead.', 'ajs-canvas' ); ?></p>
				<?php get_search_form(); ?>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'primary',
						'container'      => false,
						'menu_class'     => 'error-404__menu',
						'fallback_cb'    => false,
						'depth'          => 1,
					)
				);
				?>
			</div>
		</section>
	</div>
</main>
<?php
get_footer();
