<?php
/**
 * Theme header.
 *
 * Desktop: logo · navigation (left / center / right) · search · button.
 * Tablet & mobile: menu toggle · logo (centred) · button, with navigation and
 * search in the drop-down panel. Options: Customize → AJS Canvas Options → Header.
 *
 * @package Ajs_Canvas
 */

defined( 'ABSPATH' ) || exit;

$ajs_canvas_search        = ajs_canvas_show_header_search();
$ajs_canvas_search_mobile = (bool) ajs_canvas_header_opt( 'header_search_mobile' );
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
<meta charset="<?php bloginfo( 'charset' ); ?>">
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="profile" href="https://gmpg.org/xfn/11">
<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#main"><?php echo esc_html( ajs_canvas_skip_link_text() ); ?></a>
<header id="masthead" class="site-header">
	<?php ajs_canvas_header_announcement(); ?>
	<?php if ( get_header_image() ) : ?>
		<div class="site-header__banner">
			<img src="<?php echo esc_url( get_header_image() ); ?>" alt="<?php echo esc_attr( get_bloginfo( 'name' ) ); ?>">
		</div>
	<?php endif; ?>
	<div class="ajs-canvas-container site-header__inner site-header__inner--nav-<?php echo esc_attr( ajs_canvas_header_menu_position() ); ?>">
		<input type="checkbox" id="ajs-nav-toggle" class="nav-toggle__checkbox" aria-controls="site-header-panel">
		<label for="ajs-nav-toggle" class="nav-toggle">
			<svg class="nav-toggle__icon nav-toggle__icon--open" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true" focusable="false">
				<line x1="3" y1="6" x2="21" y2="6"></line>
				<line x1="3" y1="12" x2="21" y2="12"></line>
				<line x1="3" y1="18" x2="21" y2="18"></line>
			</svg>
			<svg class="nav-toggle__icon nav-toggle__icon--close" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true" focusable="false">
				<line x1="5" y1="5" x2="19" y2="19"></line>
				<line x1="19" y1="5" x2="5" y2="19"></line>
			</svg>
			<span class="screen-reader-text"><?php esc_html_e( 'Toggle navigation', 'ajs-canvas' ); ?></span>
		</label>
		<label for="ajs-nav-toggle" class="nav-backdrop" aria-hidden="true"></label>

		<div class="site-branding"><?php ajs_canvas_branding(); ?></div>

		<div class="site-header__menu-wrap" id="site-header-panel">
			<div class="site-header__panel-head">
				<span class="site-header__panel-title"><?php esc_html_e( 'Menu', 'ajs-canvas' ); ?></span>
				<label for="ajs-nav-toggle" class="nav-close">
					<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true" focusable="false"><line x1="5" y1="5" x2="19" y2="19"></line><line x1="19" y1="5" x2="5" y2="19"></line></svg>
					<span class="screen-reader-text"><?php esc_html_e( 'Close menu', 'ajs-canvas' ); ?></span>
				</label>
			</div>
			<?php if ( $ajs_canvas_search && $ajs_canvas_search_mobile ) : ?>
				<div class="site-header__panel-search"><?php echo ajs_canvas_search_form(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- core/WooCommerce form HTML. ?></div>
			<?php endif; ?>
			<nav id="site-navigation" class="site-nav" aria-label="<?php esc_attr_e( 'Primary navigation', 'ajs-canvas' ); ?>">
				<?php ajs_canvas_primary_menu(); ?>
			</nav>
			<?php ajs_canvas_header_panel_account(); ?>
		</div>

		<div class="site-header__actions">
			<?php
			if ( $ajs_canvas_search ) {
				ajs_canvas_header_search();
			}
			ajs_canvas_header_account_link();
			ajs_canvas_header_cart_link();
			ajs_canvas_header_cta();
			?>
		</div>
	</div>
</header>
<div id="content" class="site-content">
