<?php
/**
 * Search form.
 *
 * @package Ajs_Canvas
 */

defined( 'ABSPATH' ) || exit;

$ajs_canvas_unique_id = wp_unique_id( 'search-form-' );
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label for="<?php echo esc_attr( $ajs_canvas_unique_id ); ?>" class="screen-reader-text">
		<?php esc_html_e( 'Search for:', 'ajs-canvas' ); ?>
	</label>
	<input
		type="search"
		id="<?php echo esc_attr( $ajs_canvas_unique_id ); ?>"
		class="search-field"
		placeholder="<?php esc_attr_e( 'Search…', 'ajs-canvas' ); ?>"
		value="<?php echo esc_attr( get_search_query() ); ?>"
		name="s"
	/>
	<button type="submit" class="search-submit"><?php esc_html_e( 'Search', 'ajs-canvas' ); ?></button>
</form>
