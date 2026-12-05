<?php
/**
 * "Nothing found" content.
 *
 * @package Ajs_Canvas
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="no-results not-found">
	<header class="page-header">
		<h2 class="page-title"><?php esc_html_e( 'Nothing found', 'ajs-canvas' ); ?></h2>
	</header>

	<div class="page-content">
		<?php if ( is_search() ) : ?>
			<p><?php esc_html_e( 'Sorry, nothing matched your search. Please try again with different keywords.', 'ajs-canvas' ); ?></p>
		<?php else : ?>
			<p><?php esc_html_e( 'It looks like there is nothing here yet.', 'ajs-canvas' ); ?></p>
		<?php endif; ?>
		<?php get_search_form(); ?>
	</div>
</section>
