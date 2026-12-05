<?php
/**
 * Custom CSS & JS: a tab on the AJS Canvas admin page where site owners can
 * add their own CSS (printed in <head>) and JavaScript (printed before </body>).
 *
 * Values are stored as theme mods. Saving requires the `unfiltered_html`
 * capability, since raw scripts run on every page.
 *
 * @package Ajs_Canvas
 */

defined( 'ABSPATH' ) || exit;

/**
 * Strip wrapping <style>/<script> tags and any closing tag that could break out
 * of the element we print the code into.
 *
 * @param string $code Raw code.
 * @param string $tag  Either 'style' or 'script'.
 * @return string
 */
function ajs_canvas_clean_custom_code( $code, $tag ) {
	$code = trim( (string) $code );
	$code = preg_replace( '#^<' . $tag . '\b[^>]*>#i', '', $code );
	$code = preg_replace( '#</' . $tag . '\s*>$#i', '', $code );
	$code = preg_replace( '#</' . $tag . '#i', '<\/' . $tag, $code );
	return trim( $code );
}

/**
 * Render the Custom CSS & JS tab content.
 *
 * @return void
 */
function ajs_canvas_custom_code_content() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}

	$can_save = current_user_can( 'unfiltered_html' );
	$css      = (string) get_theme_mod( 'ajs_canvas_custom_css', '' );
	$js       = (string) get_theme_mod( 'ajs_canvas_custom_js', '' );
	?>
	<div class="ajs-canvas-options">
		<?php if ( ! $can_save ) : ?>
			<div class="notice notice-warning inline"><p><?php esc_html_e( 'Your account is not allowed to add unfiltered code, so these fields are read-only.', 'ajs-canvas' ); ?></p></div>
		<?php endif; ?>

		<form method="post" action="<?php echo esc_url( admin_url( 'admin.php?page=ajs-canvas-custom-code' ) ); ?>">
			<?php wp_nonce_field( 'ajs_canvas_custom_code', 'ajs_canvas_custom_code_nonce' ); ?>

			<h2 class="ajs-canvas-options__title"><?php esc_html_e( 'Custom CSS', 'ajs-canvas' ); ?></h2>
			<p class="description"><?php esc_html_e( 'Added to the <head> of every front-end page, after the theme styles. Do not include <style> tags.', 'ajs-canvas' ); ?></p>
			<textarea id="ajs_canvas_custom_css" name="ajs_canvas_custom_css" class="large-text code" rows="16" <?php disabled( ! $can_save ); ?>><?php echo esc_textarea( $css ); ?></textarea>

			<h2 class="ajs-canvas-options__title"><?php esc_html_e( 'Custom JavaScript', 'ajs-canvas' ); ?></h2>
			<p class="description"><?php esc_html_e( 'Added before </body> on every front-end page. Do not include <script> tags.', 'ajs-canvas' ); ?></p>
			<textarea id="ajs_canvas_custom_js" name="ajs_canvas_custom_js" class="large-text code" rows="16" <?php disabled( ! $can_save ); ?>><?php echo esc_textarea( $js ); ?></textarea>

			<?php if ( $can_save ) : ?>
				<p class="submit">
					<button type="submit" class="button button-primary"><?php esc_html_e( 'Save custom code', 'ajs-canvas' ); ?></button>
				</p>
			<?php endif; ?>
		</form>
	</div>
	<?php
}

/**
 * Save the Custom CSS & JS tab.
 *
 * @return void
 */
function ajs_canvas_save_custom_code() {
	if ( empty( $_POST['ajs_canvas_custom_code_nonce'] ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_theme_options' ) || ! current_user_can( 'unfiltered_html' ) ) {
		return;
	}
	$nonce = sanitize_text_field( wp_unslash( $_POST['ajs_canvas_custom_code_nonce'] ) );
	if ( ! wp_verify_nonce( $nonce, 'ajs_canvas_custom_code' ) ) {
		return;
	}

	// phpcs:disable WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- raw code, gated by unfiltered_html.
	$css = isset( $_POST['ajs_canvas_custom_css'] ) ? wp_unslash( $_POST['ajs_canvas_custom_css'] ) : '';
	$js  = isset( $_POST['ajs_canvas_custom_js'] ) ? wp_unslash( $_POST['ajs_canvas_custom_js'] ) : '';
	// phpcs:enable

	set_theme_mod( 'ajs_canvas_custom_css', ajs_canvas_clean_custom_code( $css, 'style' ) );
	set_theme_mod( 'ajs_canvas_custom_js', ajs_canvas_clean_custom_code( $js, 'script' ) );

	wp_safe_redirect( add_query_arg( 'updated', '1', admin_url( 'admin.php?page=ajs-canvas-custom-code' ) ) );
	exit;
}
add_action( 'admin_init', 'ajs_canvas_save_custom_code' );

/**
 * Turn the textareas into syntax-highlighted code editors.
 *
 * @return void
 */
function ajs_canvas_custom_code_assets() {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( ! isset( $_GET['page'] ) || 'ajs-canvas-custom-code' !== $_GET['page'] ) {
		return;
	}

	$editors = array(
		'ajs_canvas_custom_css' => 'text/css',
		'ajs_canvas_custom_js'  => 'text/javascript',
	);

	foreach ( $editors as $id => $type ) {
		$settings = wp_enqueue_code_editor( array( 'type' => $type ) );
		if ( false === $settings ) {
			continue; // Syntax highlighting is turned off in the user's profile.
		}
		wp_add_inline_script(
			'code-editor',
			sprintf(
				'jQuery(function(){var el=document.getElementById(%1$s);if(el&&!el.disabled){wp.codeEditor.initialize(el,%2$s);}});',
				wp_json_encode( $id ),
				wp_json_encode( $settings )
			)
		);
	}
}
add_action( 'admin_enqueue_scripts', 'ajs_canvas_custom_code_assets' );

/**
 * Print the custom CSS in the front-end <head>.
 *
 * @return void
 */
function ajs_canvas_print_custom_css() {
	$css = (string) get_theme_mod( 'ajs_canvas_custom_css', '' );
	if ( '' === trim( $css ) ) {
		return;
	}
	echo "<style id=\"ajs-canvas-custom-css\">\n" . $css . "\n</style>\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}
add_action( 'wp_head', 'ajs_canvas_print_custom_css', 999 );

/**
 * Print the custom JavaScript before </body>.
 *
 * @return void
 */
function ajs_canvas_print_custom_js() {
	$js = (string) get_theme_mod( 'ajs_canvas_custom_js', '' );
	if ( '' === trim( $js ) ) {
		return;
	}
	echo "<script id=\"ajs-canvas-custom-js\">\n" . $js . "\n</script>\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}
add_action( 'wp_footer', 'ajs_canvas_print_custom_js', 999 );
