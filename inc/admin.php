<?php
/**
 * Unified back-end: a single "AJS Canvas" admin page that combines the theme
 * options (the same tokens the Customizer edits) with the SEO Report and SEO
 * Settings, presented as tabs.
 *
 * Theme options are stored as theme mods, so this page and the Customizer stay
 * in sync — editing in either place is reflected everywhere.
 *
 * @package Ajs_Canvas
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the unified admin menu and its tabbed sub-pages.
 *
 * @return void
 */
function ajs_canvas_admin_menu() {
	add_menu_page(
		__( 'AJS Canvas', 'ajs-canvas' ),
		__( 'AJS Canvas', 'ajs-canvas' ),
		'edit_posts',
		'ajs-canvas',
		'ajs_canvas_admin_render',
		'dashicons-art',
		3
	);

	add_submenu_page(
		'ajs-canvas',
		__( 'Theme Options', 'ajs-canvas' ),
		__( 'Theme Options', 'ajs-canvas' ),
		'edit_theme_options',
		'ajs-canvas',
		'ajs_canvas_admin_render'
	);

	add_submenu_page(
		'ajs-canvas',
		__( 'SEO Report', 'ajs-canvas' ),
		__( 'SEO Report', 'ajs-canvas' ),
		'edit_posts',
		'ajs-canvas-seo',
		'ajs_canvas_admin_render'
	);

	add_submenu_page(
		'ajs-canvas',
		__( 'SEO Settings', 'ajs-canvas' ),
		__( 'SEO Settings', 'ajs-canvas' ),
		'manage_options',
		'ajs-canvas-seo-settings',
		'ajs_canvas_admin_render'
	);

	add_submenu_page(
		'ajs-canvas',
		__( 'Robots & Sitemap', 'ajs-canvas' ),
		__( 'Robots & Sitemap', 'ajs-canvas' ),
		'manage_options',
		'ajs-canvas-robots-sitemap',
		'ajs_canvas_admin_render'
	);

	add_submenu_page(
		'ajs-canvas',
		__( 'Custom CSS & JS', 'ajs-canvas' ),
		__( 'Custom CSS & JS', 'ajs-canvas' ),
		'edit_theme_options',
		'ajs-canvas-custom-code',
		'ajs_canvas_admin_render'
	);
}
add_action( 'admin_menu', 'ajs_canvas_admin_menu' );

/**
 * The tab definitions for the unified page.
 *
 * @return array
 */
function ajs_canvas_admin_tabs() {
	return array(
		'theme'    => array(
			'label' => __( 'Theme Options', 'ajs-canvas' ),
			'page'  => 'ajs-canvas',
			'cap'   => 'edit_theme_options',
		),
		'seo'      => array(
			'label' => __( 'SEO Report', 'ajs-canvas' ),
			'page'  => 'ajs-canvas-seo',
			'cap'   => 'edit_posts',
		),
		'settings' => array(
			'label' => __( 'SEO Settings', 'ajs-canvas' ),
			'page'  => 'ajs-canvas-seo-settings',
			'cap'   => 'manage_options',
		),
		'robots'   => array(
			'label' => __( 'Robots & Sitemap', 'ajs-canvas' ),
			'page'  => 'ajs-canvas-robots-sitemap',
			'cap'   => 'manage_options',
		),
		'code'     => array(
			'label' => __( 'Custom CSS & JS', 'ajs-canvas' ),
			'page'  => 'ajs-canvas-custom-code',
			'cap'   => 'edit_theme_options',
		),
	);
}

/**
 * Render the unified page (dispatches to the active tab).
 *
 * @return void
 */
function ajs_canvas_admin_render() {
	if ( ! current_user_can( 'edit_posts' ) ) {
		return;
	}

	$page = isset( $_GET['page'] ) ? sanitize_key( wp_unslash( $_GET['page'] ) ) : 'ajs-canvas';
	switch ( $page ) {
		case 'ajs-canvas-seo':
			$current = 'seo';
			break;
		case 'ajs-canvas-seo-settings':
			$current = 'settings';
			break;
		case 'ajs-canvas-robots-sitemap':
			$current = 'robots';
			break;
		case 'ajs-canvas-custom-code':
			$current = 'code';
			break;
		default:
			$current = 'theme';
	}

	$tabs = ajs_canvas_admin_tabs();
	?>
	<div class="wrap ajs-canvas-admin">
		<h1><?php esc_html_e( 'AJS Canvas', 'ajs-canvas' ); ?></h1>

		<?php if ( isset( $_GET['updated'] ) ) : ?>
			<div class="notice notice-success is-dismissible"><p><?php esc_html_e( 'Settings saved.', 'ajs-canvas' ); ?></p></div>
		<?php endif; ?>

		<h2 class="nav-tab-wrapper ajs-canvas-admin__tabs">
			<?php foreach ( $tabs as $key => $tab ) : ?>
				<?php if ( ! current_user_can( $tab['cap'] ) ) { continue; } ?>
				<a class="nav-tab<?php echo $current === $key ? ' nav-tab-active' : ''; ?>" href="<?php echo esc_url( admin_url( 'admin.php?page=' . $tab['page'] ) ); ?>">
					<?php echo esc_html( $tab['label'] ); ?>
				</a>
			<?php endforeach; ?>
		</h2>

		<?php
		switch ( $current ) {
			case 'seo':
				ajs_canvas_seo_report_content();
				break;

			case 'settings':
				ajs_canvas_seo_settings_content();
				break;

			case 'robots':
				ajs_canvas_robots_sitemap_content();
				break;

			case 'code':
				if ( current_user_can( 'edit_theme_options' ) ) {
					ajs_canvas_custom_code_content();
				}
				break;

			default:
				if ( current_user_can( 'edit_theme_options' ) ) {
					ajs_canvas_theme_options_content();
				} else {
					echo '<p class="ajs-seo-muted">' . esc_html__( 'You do not have permission to edit the theme options.', 'ajs-canvas' ) . '</p>';
				}
		}
		?>
	</div>
	<?php
}

/* -------------------------------------------------------------------------
 * Theme options form
 * ---------------------------------------------------------------------- */

/**
 * Token groups and their human labels for the Theme Options tab.
 *
 * @return array
 */
function ajs_canvas_admin_groups() {
	return array(
		__( 'Colors', 'ajs-canvas' )          => array(
			'style_color_primary'      => __( 'Primary', 'ajs-canvas' ),
			'style_color_primary_dark' => __( 'Primary (dark)', 'ajs-canvas' ),
			'style_color_accent'       => __( 'Accent', 'ajs-canvas' ),
			'style_color_ink'          => __( 'Headings', 'ajs-canvas' ),
			'style_color_body'         => __( 'Body text', 'ajs-canvas' ),
			'style_color_muted'        => __( 'Muted text', 'ajs-canvas' ),
			'style_color_bg'           => __( 'Background', 'ajs-canvas' ),
			'style_color_surface'      => __( 'Surface', 'ajs-canvas' ),
			'style_color_border'       => __( 'Borders', 'ajs-canvas' ),
			'style_color_dark'         => __( 'Dark', 'ajs-canvas' ),
			'style_color_dark_soft'    => __( 'Dark (soft)', 'ajs-canvas' ),
		),
		__( 'Typography', 'ajs-canvas' )      => array(
			'style_font_body'           => __( 'Body font', 'ajs-canvas' ),
			'style_font_heading'        => __( 'Heading font', 'ajs-canvas' ),
			'style_font_size'           => __( 'Base font size (px)', 'ajs-canvas' ),
			'style_font_weight_body'    => __( 'Body font weight', 'ajs-canvas' ),
			'style_font_weight_heading' => __( 'Heading font weight', 'ajs-canvas' ),
			'style_line_height_body'    => __( 'Body line height', 'ajs-canvas' ),
			'style_line_height_heading' => __( 'Heading line height', 'ajs-canvas' ),
		),
		__( 'Buttons & Links', 'ajs-canvas' ) => array(
			'style_button_bg'       => __( 'Button background', 'ajs-canvas' ),
			'style_button_text'     => __( 'Button text', 'ajs-canvas' ),
			'style_button_hover_bg' => __( 'Button background (hover)', 'ajs-canvas' ),
			'style_button_radius'   => __( 'Button radius (px)', 'ajs-canvas' ),
			'style_link'            => __( 'Link color', 'ajs-canvas' ),
			'style_link_hover'      => __( 'Link color (hover)', 'ajs-canvas' ),
		),
		__( 'Layout', 'ajs-canvas' )          => array(
			'container_width'    => __( 'Container width (px)', 'ajs-canvas' ),
			'style_radius'       => __( 'Corner radius (px)', 'ajs-canvas' ),
			'style_shadow'       => __( 'Card shadow', 'ajs-canvas' ),
			'style_space'        => __( 'Section spacing (px)', 'ajs-canvas' ),
			'style_webfonts_url' => __( 'External font stylesheet URL', 'ajs-canvas' ),
		),
	);
}

/**
 * Render a single styling token field.
 *
 * @param string $key Token key from Ajs_Canvas_Styles::schema().
 * @return void
 */
function ajs_canvas_admin_token_field( $key ) {
	if ( ! class_exists( 'Ajs_Canvas_Styles' ) ) {
		return;
	}

	$type  = Ajs_Canvas_Styles::type( $key );
	$name  = 'ajs_canvas_' . $key;
	$value = Ajs_Canvas_Styles::get( $key );

	switch ( $type ) {
		case 'color':
			printf(
				'<input type="color" id="%1$s" name="%1$s" value="%2$s" />',
				esc_attr( $name ),
				esc_attr( $value )
			);
			break;

		case 'enum':
			$map = Ajs_Canvas_Styles::shadows();
			printf( '<select id="%s" name="%s">', esc_attr( $name ), esc_attr( $name ) );
			foreach ( $map as $slug => $css ) {
				printf(
					'<option value="%1$s" %2$s>%3$s</option>',
					esc_attr( $slug ),
					selected( $value, $slug, false ),
					esc_html( $slug )
				);
			}
			echo '</select>';
			break;

		case 'url':
			printf(
				'<input type="url" class="regular-text" id="%1$s" name="%1$s" value="%2$s" placeholder="https://…" />',
				esc_attr( $name ),
				esc_attr( $value )
			);
			break;

		case 'int':
			printf(
				'<input type="number" step="1" id="%1$s" name="%1$s" value="%2$s" />',
				esc_attr( $name ),
				esc_attr( $value )
			);
			break;

		case 'float':
			printf(
				'<input type="number" step="0.05" min="0.8" max="3" id="%1$s" name="%1$s" value="%2$s" />',
				esc_attr( $name ),
				esc_attr( $value )
			);
			break;

		case 'text':
		default:
			if ( 'style_font_body' === $key || 'style_font_heading' === $key ) {
				ajs_canvas_admin_font_select( $name, $value, 'style_font_heading' === $key );
			} else {
				printf(
					'<input type="text" class="regular-text" id="%1$s" name="%1$s" value="%2$s" />',
					esc_attr( $name ),
					esc_attr( $value )
				);
			}
			break;
	}
}

/**
 * Render a font-family select backed by the theme's safe font stacks.
 *
 * @param string $name       Field name/id.
 * @param string $value      Current value.
 * @param bool   $allow_empty Whether to offer an "inherit" option (heading font).
 * @return void
 */
function ajs_canvas_admin_font_select( $name, $value, $allow_empty = false ) {
	$stacks = Ajs_Canvas_Styles::font_choices();

	printf( '<select id="%s" name="%s">', esc_attr( $name ), esc_attr( $name ) );
	if ( $allow_empty ) {
		printf(
			'<option value="" %s>%s</option>',
			selected( $value, '', false ),
			esc_html__( 'Same as body text', 'ajs-canvas' )
		);
	}
	foreach ( $stacks as $stack => $label ) {
		printf(
			'<option value="%1$s" %2$s>%3$s</option>',
			esc_attr( $stack ),
			selected( $value, $stack, false ),
			esc_html( $label )
		);
	}
	// Preserve a value that is not one of the presets (e.g. set in the Customizer).
	if ( '' !== $value && ! isset( $stacks[ $value ] ) ) {
		printf(
			'<option value="%1$s" selected="selected">%2$s</option>',
			esc_attr( $value ),
			esc_html__( 'Custom (kept)', 'ajs-canvas' )
		);
	}
	echo '</select>';
}

/**
 * Render the Theme Options tab content.
 *
 * @return void
 */
function ajs_canvas_theme_options_content() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}

	$action  = admin_url( 'admin.php?page=ajs-canvas' );
	$presets = class_exists( 'Ajs_Canvas_Styles' ) ? Ajs_Canvas_Styles::presets() : array();
	$active  = (string) ajs_canvas_option( 'preset', '' );
	?>
	<div class="ajs-canvas-options">
		<?php
		if ( function_exists( 'ajs_canvas_starter_designs_section' ) ) {
			ajs_canvas_starter_designs_section( $action );
		}
		?>

		<?php if ( $presets ) : ?>
			<div class="ajs-canvas-presets">
				<h2 class="ajs-canvas-options__title"><?php esc_html_e( 'Design presets', 'ajs-canvas' ); ?></h2>
				<p class="description"><?php esc_html_e( 'Style only: apply a colour, font and button scheme to every option below. Homepage content stays as it is. You can fine-tune everything afterwards.', 'ajs-canvas' ); ?></p>
				<form method="post" action="<?php echo esc_url( $action ); ?>">
					<?php wp_nonce_field( 'ajs_canvas_theme_options', 'ajs_canvas_theme_options_nonce' ); ?>
					<div class="ajs-design-grid">
						<?php
						foreach ( $presets as $name => $preset_tokens ) :
							$tokens = array_merge( Ajs_Canvas_Styles::defaults(), (array) $preset_tokens );
							?>
							<button type="submit" name="ajs_canvas_apply_preset" value="<?php echo esc_attr( $name ); ?>" class="ajs-design-card ajs-design-card--preset<?php echo $active === $name ? ' is-active' : ''; ?>" style="<?php echo esc_attr( function_exists( 'ajs_canvas_preset_card_style' ) ? ajs_canvas_preset_card_style( $tokens ) : '' ); ?>">
								<span class="ajs-preset-mock" aria-hidden="true">
									<span class="ajs-preset-mock__header"><i></i><i></i><i></i></span>
									<span class="ajs-preset-mock__hero">
										<span class="ajs-preset-mock__title"><?php esc_html_e( 'Heading', 'ajs-canvas' ); ?></span>
										<span class="ajs-preset-mock__line"></span>
										<span class="ajs-preset-mock__btn"><?php esc_html_e( 'Button', 'ajs-canvas' ); ?></span>
									</span>
									<span class="ajs-preset-mock__cards"><i></i><i></i><i></i></span>
								</span>
								<span class="ajs-design-card__label">
									<?php echo esc_html( $name ); ?>
									<?php
									if ( function_exists( 'ajs_canvas_preset_swatches' ) ) {
										ajs_canvas_preset_swatches( $tokens );
									}
									?>
								</span>
							</button>
						<?php endforeach; ?>
					</div>
				</form>
			</div>
		<?php endif; ?>

		<form method="post" action="<?php echo esc_url( $action ); ?>">
			<?php wp_nonce_field( 'ajs_canvas_theme_options', 'ajs_canvas_theme_options_nonce' ); ?>

			<?php foreach ( ajs_canvas_admin_groups() as $group_label => $tokens ) : ?>
				<h2 class="ajs-canvas-options__title"><?php echo esc_html( $group_label ); ?></h2>
				<table class="form-table" role="presentation">
					<?php foreach ( $tokens as $key => $label ) : ?>
						<tr>
							<th scope="row"><label for="ajs_canvas_<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?></label></th>
							<td><?php ajs_canvas_admin_token_field( $key ); ?></td>
						</tr>
					<?php endforeach; ?>
				</table>
			<?php endforeach; ?>

			<h2 class="ajs-canvas-options__title"><?php esc_html_e( 'Header, Blog & Footer', 'ajs-canvas' ); ?></h2>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><?php esc_html_e( 'Header', 'ajs-canvas' ); ?></th>
					<td>
						<label><input type="checkbox" name="ajs_canvas_header_sticky" value="1" <?php checked( ajs_canvas_sticky_header() ); ?> /> <?php esc_html_e( 'Sticky header', 'ajs-canvas' ); ?></label><br />
						<label><input type="checkbox" name="ajs_canvas_header_search" value="1" <?php checked( ajs_canvas_show_header_search() ); ?> /> <?php esc_html_e( 'Show search in header', 'ajs-canvas' ); ?></label>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="ajs_canvas_header_button_text"><?php esc_html_e( 'Header button label', 'ajs-canvas' ); ?></label></th>
					<td>
						<input type="text" class="regular-text" id="ajs_canvas_header_button_text" name="ajs_canvas_header_button_text" value="<?php echo esc_attr( ajs_canvas_header_button_text() ); ?>" />
						<p class="description"><?php esc_html_e( 'Call-to-action button shown after the search icon. Leave empty to hide.', 'ajs-canvas' ); ?></p>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="ajs_canvas_header_button_url"><?php esc_html_e( 'Header button link', 'ajs-canvas' ); ?></label></th>
					<td><input type="url" class="regular-text" id="ajs_canvas_header_button_url" name="ajs_canvas_header_button_url" value="<?php echo esc_attr( ajs_canvas_header_button_url() ); ?>" /></td>
				</tr>
				<tr>
					<th scope="row"><label for="ajs_canvas_header_menu_position"><?php esc_html_e( 'Menu position', 'ajs-canvas' ); ?></label></th>
					<td>
						<select id="ajs_canvas_header_menu_position" name="ajs_canvas_header_menu_position">
							<?php
							$menu_positions = array(
								'left'   => __( 'Left', 'ajs-canvas' ),
								'center' => __( 'Center', 'ajs-canvas' ),
								'right'  => __( 'Right', 'ajs-canvas' ),
							);
							$menu_current   = ajs_canvas_header_menu_position();
							foreach ( $menu_positions as $menu_slug => $menu_label ) {
								printf(
									'<option value="%1$s"%2$s>%3$s</option>',
									esc_attr( $menu_slug ),
									selected( $menu_current, $menu_slug, false ),
									esc_html( $menu_label )
								);
							}
							?>
						</select>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Blog & pages', 'ajs-canvas' ); ?></th>
					<td>
						<label><input type="checkbox" name="ajs_canvas_blog_meta" value="1" <?php checked( ajs_canvas_show_entry_meta() ); ?> /> <?php esc_html_e( 'Show entry meta', 'ajs-canvas' ); ?></label><br />
						<label><input type="checkbox" name="ajs_canvas_breadcrumbs" value="1" <?php checked( ajs_canvas_show_breadcrumbs() ); ?> /> <?php esc_html_e( 'Show breadcrumbs', 'ajs-canvas' ); ?></label>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="ajs_canvas_excerpt_length"><?php esc_html_e( 'Excerpt length (words)', 'ajs-canvas' ); ?></label></th>
					<td><input type="number" step="1" min="5" max="120" id="ajs_canvas_excerpt_length" name="ajs_canvas_excerpt_length" value="<?php echo esc_attr( ajs_canvas_option( 'excerpt_length', 40 ) ); ?>" /></td>
				</tr>
				<tr>
					<th scope="row"><label for="ajs_canvas_read_more"><?php esc_html_e( '“Read more” label', 'ajs-canvas' ); ?></label></th>
					<td><input type="text" class="regular-text" id="ajs_canvas_read_more" name="ajs_canvas_read_more" value="<?php echo esc_attr( ajs_canvas_read_more_label() ); ?>" /></td>
				</tr>
				<tr>
					<th scope="row"><label for="ajs_canvas_sidebar_position"><?php esc_html_e( 'Sidebar position', 'ajs-canvas' ); ?></label></th>
					<td>
						<select id="ajs_canvas_sidebar_position" name="ajs_canvas_sidebar_position">
							<?php
							$positions = array(
								'right' => __( 'Right', 'ajs-canvas' ),
								'left'  => __( 'Left', 'ajs-canvas' ),
								'none'  => __( 'No sidebar', 'ajs-canvas' ),
							);
							$current   = ajs_canvas_sidebar_position();
							foreach ( $positions as $slug => $label ) {
								printf(
									'<option value="%1$s" %2$s>%3$s</option>',
									esc_attr( $slug ),
									selected( $current, $slug, false ),
									esc_html( $label )
								);
							}
							?>
						</select>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="ajs_canvas_footer_text"><?php esc_html_e( 'Footer copyright', 'ajs-canvas' ); ?></label></th>
					<td>
						<input type="text" class="large-text" id="ajs_canvas_footer_text" name="ajs_canvas_footer_text" value="<?php echo esc_attr( ajs_canvas_option( 'footer_text', __( '© {year} {site}. All rights reserved.', 'ajs-canvas' ) ) ); ?>" />
						<p class="description"><?php esc_html_e( 'Use {year} for the current year and {site} for the site name.', 'ajs-canvas' ); ?></p>
					</td>
				</tr>
				<tr>
					<th scope="row"><?php esc_html_e( 'Footer menu', 'ajs-canvas' ); ?></th>
					<td><label><input type="checkbox" name="ajs_canvas_footer_menu" value="1" <?php checked( ajs_canvas_show_footer_menu() ); ?> /> <?php esc_html_e( 'Show footer menu', 'ajs-canvas' ); ?></label></td>
				</tr>
			</table>

			<p class="submit">
				<button type="submit" class="button button-primary"><?php esc_html_e( 'Save theme options', 'ajs-canvas' ); ?></button>
				<a class="button" href="<?php echo esc_url( admin_url( 'customize.php' ) ); ?>"><?php esc_html_e( 'Open in Customizer', 'ajs-canvas' ); ?></a>
			</p>
		</form>
	</div>
	<?php
}

/**
 * Save the Theme Options tab (or apply a design preset).
 *
 * Handles both the preset buttons form and the main options form.
 *
 * @return void
 */
function ajs_canvas_save_theme_options() {
	if ( empty( $_POST['ajs_canvas_theme_options_nonce'] ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}
	$nonce = sanitize_text_field( wp_unslash( $_POST['ajs_canvas_theme_options_nonce'] ) );
	if ( ! wp_verify_nonce( $nonce, 'ajs_canvas_theme_options' ) ) {
		return;
	}

	$prefix = class_exists( 'Ajs_Canvas_Styles' ) ? Ajs_Canvas_Styles::PREFIX : 'ajs_canvas_';

	// Apply or undo a starter design.
	if ( ! empty( $_POST['ajs_canvas_apply_starter'] ) && function_exists( 'ajs_canvas_apply_starter_design' ) ) {
		$slug = sanitize_key( wp_unslash( $_POST['ajs_canvas_apply_starter'] ) );
		$done = ajs_canvas_apply_starter_design( $slug );
		wp_safe_redirect( add_query_arg( 'starter', $done ? 'applied' : 'failed', admin_url( 'admin.php?page=ajs-canvas' ) ) );
		exit;
	}
	if ( ! empty( $_POST['ajs_canvas_undo_starter'] ) && function_exists( 'ajs_canvas_undo_starter_design' ) ) {
		$done = ajs_canvas_undo_starter_design();
		wp_safe_redirect( add_query_arg( 'starter', $done ? 'undone' : 'failed', admin_url( 'admin.php?page=ajs-canvas' ) ) );
		exit;
	}

	// Apply a design preset.
	if ( ! empty( $_POST['ajs_canvas_apply_preset'] ) ) {
		$name    = sanitize_text_field( wp_unslash( $_POST['ajs_canvas_apply_preset'] ) );
		$presets = class_exists( 'Ajs_Canvas_Styles' ) ? Ajs_Canvas_Styles::presets() : array();

		if ( isset( $presets[ $name ] ) ) {
			$tokens = array_merge( Ajs_Canvas_Styles::defaults(), $presets[ $name ] );
			foreach ( $tokens as $key => $raw ) {
				set_theme_mod( $prefix . $key, Ajs_Canvas_Styles::sanitize_value( $key, $raw ) );
			}
			set_theme_mod( 'ajs_canvas_preset', $name );
			// The style no longer matches the starter design's look.
			set_theme_mod( 'ajs_canvas_starter', '' );
		}

		wp_safe_redirect( add_query_arg( 'updated', '1', admin_url( 'admin.php?page=ajs-canvas' ) ) );
		exit;
	}

	// Save styling tokens.
	if ( class_exists( 'Ajs_Canvas_Styles' ) ) {
		foreach ( array_keys( Ajs_Canvas_Styles::schema() ) as $key ) {
			$field = $prefix . $key;
			if ( isset( $_POST[ $field ] ) ) {
				set_theme_mod( $field, Ajs_Canvas_Styles::sanitize_value( $key, wp_unslash( $_POST[ $field ] ) ) ); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized
			}
		}
	}

	// Save the simple options.
	set_theme_mod( 'ajs_canvas_header_sticky', ! empty( $_POST['ajs_canvas_header_sticky'] ) );
	set_theme_mod( 'ajs_canvas_header_search', ! empty( $_POST['ajs_canvas_header_search'] ) );
	set_theme_mod( 'ajs_canvas_blog_meta', ! empty( $_POST['ajs_canvas_blog_meta'] ) );
	set_theme_mod( 'ajs_canvas_breadcrumbs', ! empty( $_POST['ajs_canvas_breadcrumbs'] ) );
	set_theme_mod( 'ajs_canvas_footer_menu', ! empty( $_POST['ajs_canvas_footer_menu'] ) );

	$sidebar = isset( $_POST['ajs_canvas_sidebar_position'] ) ? sanitize_key( wp_unslash( $_POST['ajs_canvas_sidebar_position'] ) ) : 'right';
	set_theme_mod( 'ajs_canvas_sidebar_position', ajs_canvas_sanitize_sidebar( $sidebar ) );

	$button_text = isset( $_POST['ajs_canvas_header_button_text'] ) ? sanitize_text_field( wp_unslash( $_POST['ajs_canvas_header_button_text'] ) ) : '';
	set_theme_mod( 'ajs_canvas_header_button_text', $button_text );

	$button_url = isset( $_POST['ajs_canvas_header_button_url'] ) ? esc_url_raw( wp_unslash( $_POST['ajs_canvas_header_button_url'] ) ) : '';
	set_theme_mod( 'ajs_canvas_header_button_url', $button_url );

	$menu_position = isset( $_POST['ajs_canvas_header_menu_position'] ) ? sanitize_key( wp_unslash( $_POST['ajs_canvas_header_menu_position'] ) ) : 'left';
	set_theme_mod( 'ajs_canvas_header_menu_position', ajs_canvas_sanitize_menu_position( $menu_position ) );

	$excerpt = isset( $_POST['ajs_canvas_excerpt_length'] ) ? absint( wp_unslash( $_POST['ajs_canvas_excerpt_length'] ) ) : 40;
	set_theme_mod( 'ajs_canvas_excerpt_length', $excerpt );

	$read_more = isset( $_POST['ajs_canvas_read_more'] ) ? sanitize_text_field( wp_unslash( $_POST['ajs_canvas_read_more'] ) ) : '';
	set_theme_mod( 'ajs_canvas_read_more', $read_more );

	$footer_text = isset( $_POST['ajs_canvas_footer_text'] ) ? sanitize_text_field( wp_unslash( $_POST['ajs_canvas_footer_text'] ) ) : '';
	set_theme_mod( 'ajs_canvas_footer_text', $footer_text );

	// A manual save means the applied preset no longer matches.
	set_theme_mod( 'ajs_canvas_preset', '' );

	wp_safe_redirect( add_query_arg( 'updated', '1', admin_url( 'admin.php?page=ajs-canvas' ) ) );
	exit;
}
add_action( 'admin_init', 'ajs_canvas_save_theme_options' );
