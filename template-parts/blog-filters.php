<?php
/** Blog category filters and search controls. */

defined( 'ABSPATH' ) || exit;

$ajs_canvas_categories = get_categories(
	array(
		'hide_empty' => true,
		'orderby'    => 'name',
		'order'      => 'ASC',
	)
);
$ajs_canvas_current_category = is_category() ? (int) get_queried_object_id() : 0;
?>
<nav class="ajs-blog-tools" aria-label="<?php esc_attr_e( 'Browse articles', 'ajs-canvas' ); ?>">
	<div class="ajs-blog-tools__categories">
	<a class="ajs-blog-filter<?php echo ! $ajs_canvas_current_category ? ' is-active' : ''; ?>" href="<?php echo esc_url( get_permalink( (int) get_option( 'page_for_posts' ) ) ?: home_url( '/' ) ); ?>"><?php esc_html_e( 'All', 'ajs-canvas' ); ?></a>
		<?php foreach ( $ajs_canvas_categories as $ajs_canvas_category ) : ?>
			<a class="ajs-blog-filter<?php echo $ajs_canvas_current_category === (int) $ajs_canvas_category->term_id ? ' is-active' : ''; ?>" href="<?php echo esc_url( get_category_link( $ajs_canvas_category ) ); ?>"><?php echo esc_html( $ajs_canvas_category->name ); ?></a>
		<?php endforeach; ?>
	</div>
	<div class="ajs-blog-tools__search"><?php get_search_form(); ?></div>
</nav>
