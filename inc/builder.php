<?php
/**
 * Optional AJS Builder integration.
 *
 * AJS Canvas is a standalone theme and does not require the Visual Page Builder
 * (AJS Builder) plugin. When the plugin is present these helpers hook the two
 * together automatically; when it is absent the theme simply carries on with
 * classic content. Every plugin call below is runtime-guarded, and integration
 * can be turned off entirely with the `ajs_canvas_integrate_builder` filter.
 *
 * @package Ajs_Canvas
 */

defined( 'ABSPATH' ) || exit;

/**
 * Should the theme hook into the AJS Builder plugin when it is present?
 *
 * Themes or child themes can return false to keep AJS Canvas completely
 * independent even though the plugin is installed.
 *
 * @return bool
 */
function ajs_canvas_integrate_builder() {
	/**
	 * Filter whether AJS Canvas should integrate with AJS Builder.
	 *
	 * @param bool $integrate Default true (integrate when the plugin is present).
	 */
	return (bool) apply_filters( 'ajs_canvas_integrate_builder', true );
}

/**
 * Is the AJS Builder plugin active and integration allowed?
 *
 * @return bool
 */
function ajs_canvas_builder_active() {
	if ( ! ajs_canvas_integrate_builder() ) {
		return false;
	}
	return class_exists( 'Ajs_Builder_Render' ) && class_exists( 'Ajs_Builder_Document' );
}

/**
 * Keep the theme's post loop on the blog index while AJS Builder supplies its
 * assets and preview context for the assigned Posts page.
 *
 * @param bool $render Whether the builder plugin should replace the template.
 * @return bool
 */
function ajs_canvas_builder_keep_blog_archive( $render ) {
	if ( is_home() && ! is_front_page() && (int) get_option( 'page_for_posts' ) > 0 ) {
		return false;
	}
	return $render;
}
add_filter( 'ajs_builder_render_frontend', 'ajs_canvas_builder_keep_blog_archive', 10, 1 );

/**
 * Post types the builder is enabled for (falls back to pages and posts).
 *
 * @return string[]
 */
function ajs_canvas_builder_post_types() {
	if ( class_exists( 'Ajs_Builder_Plugin' ) ) {
		$types = (array) Ajs_Builder_Plugin::post_types();
		if ( $types ) {
			return $types;
		}
	}
	return array( 'page', 'post' );
}

/**
 * Does a post have an active builder document?
 *
 * @param int $post_id Post ID.
 * @return bool
 */
function ajs_canvas_has_builder_content( $post_id ) {
	if ( ! $post_id || ! ajs_canvas_builder_active() ) {
		return false;
	}
	return (bool) Ajs_Builder_Document::is_enabled( $post_id );
}

/**
 * Render a builder document to HTML.
 *
 * @param int $post_id Post ID.
 * @return string
 */
function ajs_canvas_render_builder( $post_id ) {
	if ( ! ajs_canvas_has_builder_content( $post_id ) ) {
		return '';
	}
	return Ajs_Builder_Render::document( Ajs_Builder_Document::get( $post_id ) );
}

/**
 * Optional admin notice suggesting the builder plugin.
 *
 * AJS Canvas works on its own, so this notice is hidden unless a site opts in
 * via the `ajs_canvas_show_builder_notice` filter. It never nags by default.
 *
 * @return void
 */
function ajs_canvas_requirements_notice() {
	if ( ! ajs_canvas_integrate_builder() || ajs_canvas_builder_active() || ! current_user_can( 'activate_plugins' ) ) {
		return;
	}

	/**
	 * Filter whether to show the optional "get the builder" suggestion.
	 *
	 * @param bool $show Default false — the theme no longer nags.
	 */
	if ( ! apply_filters( 'ajs_canvas_show_builder_notice', false ) ) {
		return;
	}

	$slug      = 'ajs-builder/ajs-builder.php';
	$installed = array_key_exists( $slug, get_plugins() );
	$screen    = get_current_screen();

	if ( $screen && 'appearance' === $screen->id ) {
		return;
	}

	if ( $installed ) {
		$url = wp_nonce_url( self_admin_url( 'plugins.php?action=activate&plugin=' . $slug ), 'activate-plugin_' . $slug );
		$cta = __( 'Activate AJS Builder', 'ajs-canvas' );
	} else {
		$url = self_admin_url( 'plugin-install.php?tab=search&s=ajs+builder' );
		$cta = __( 'Find AJS Builder', 'ajs-canvas' );
	}
	?>
	<div class="notice notice-info is-dismissible">
		<p>
			<strong><?php esc_html_e( 'Design pages visually with AJS Builder.', 'ajs-canvas' ); ?></strong>
			<?php esc_html_e( 'AJS Canvas works on its own, and pairs perfectly with the optional Visual Page Builder plugin.', 'ajs-canvas' ); ?>
		</p>
		<p>
			<a class="button" href="<?php echo esc_url( $url ); ?>"><?php echo esc_html( $cta ); ?></a>
		</p>
	</div>
	<?php
}
add_action( 'admin_notices', 'ajs_canvas_requirements_notice' );

/**
 * Add a "Edit with Builder" row action on builder-enabled posts.
 *
 * @param array   $actions Row actions.
 * @param WP_Post $post    Post object.
 * @return array
 */
function ajs_canvas_row_action( $actions, $post ) {
	if ( ! ajs_canvas_builder_active() || ! in_array( $post->post_type, ajs_canvas_builder_post_types(), true ) ) {
		return $actions;
	}
	$url = admin_url( 'admin.php?page=ajs-builder&action=edit&post=' . $post->ID );
	$actions['ajs_builder'] = '<a href="' . esc_url( $url ) . '">' . esc_html__( 'Edit with Builder', 'ajs-canvas' ) . '</a>';
	return $actions;
}
add_filter( 'page_row_actions', 'ajs_canvas_row_action', 10, 2 );
add_filter( 'post_row_actions', 'ajs_canvas_row_action', 10, 2 );

/**
 * Open every email (mailto:) link in builder content in a new tab.
 *
 * Covers builder pages, the builder header/footer and the shop builder
 * section. The target is set when the link is clicked, so it also works for
 * links added later (menus, popups). Turn off with the
 * `ajs_canvas_builder_mailto_new_tab` filter.
 *
 * @return void
 */
function ajs_canvas_builder_mailto_new_tab() {
	if ( ! ajs_canvas_builder_active() || ! wp_script_is( 'ajs-builder', 'enqueued' ) ) {
		return;
	}
	if ( ! apply_filters( 'ajs_canvas_builder_mailto_new_tab', true ) ) {
		return;
	}

	wp_add_inline_script(
		'ajs-builder',
		'document.addEventListener("click",function(e){var a=e.target.closest&&e.target.closest("a[href^=\'mailto:\' i]");if(!a||!a.closest(".ajs-builder-content,.ajs-custom-template"))return;a.target="_blank";if(!/\bnoopener\b/.test(a.rel)){a.rel=(a.rel+" noopener").trim();}},true);'
	);
}
add_action( 'wp_enqueue_scripts', 'ajs_canvas_builder_mailto_new_tab', 30 );
