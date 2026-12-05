<?php
/**
 * Theme footer.
 *
 * @package Ajs_Canvas
 */

defined( 'ABSPATH' ) || exit;
?>
</div><!-- #content -->

<footer id="colophon" class="site-footer">
	<div class="ajs-canvas-container">
		<div class="site-footer__columns">
			<div class="site-footer__col site-footer__col--about">
				<div class="site-footer__brand"><?php ajs_canvas_branding(); ?></div>
				<?php
				$ajs_canvas_about = trim( (string) ajs_canvas_option( 'footer_about', '' ) );
				if ( '' !== $ajs_canvas_about ) :
					?>
					<p class="site-footer__about-text"><?php echo esc_html( $ajs_canvas_about ); ?></p>
				<?php endif; ?>

				<?php $ajs_canvas_social = ajs_canvas_social_links(); ?>
				<?php if ( $ajs_canvas_social ) : ?>
					<ul class="site-footer__social">
						<?php foreach ( $ajs_canvas_social as $ajs_canvas_network => $ajs_canvas_url ) : ?>
							<li>
								<a href="<?php echo esc_url( $ajs_canvas_url ); ?>" target="_blank" rel="noopener noreferrer">
									<?php echo ajs_canvas_icon( $ajs_canvas_network ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
									<span class="screen-reader-text"><?php echo esc_html( ucfirst( $ajs_canvas_network ) ); ?></span>
								</a>
							</li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>

			<?php if ( ajs_canvas_show_footer_menu() && has_nav_menu( 'footer' ) ) : ?>
				<div class="site-footer__col">
					<h2 class="site-footer__title"><?php esc_html_e( 'Quick links', 'ajs-canvas' ); ?></h2>
					<nav class="footer-navigation" aria-label="<?php esc_attr_e( 'Footer menu', 'ajs-canvas' ); ?>">
						<?php
						wp_nav_menu(
							array(
								'theme_location' => 'footer',
								'menu_class'     => 'footer-menu',
								'container'      => false,
								'fallback_cb'    => false,
								'depth'          => 1,
							)
						);
						?>
					</nav>
				</div>
			<?php endif; ?>

			<?php $ajs_canvas_cats = ajs_canvas_product_categories( 5 ); ?>
			<?php if ( $ajs_canvas_cats ) : ?>
				<div class="site-footer__col">
					<h2 class="site-footer__title"><?php esc_html_e( 'Shop', 'ajs-canvas' ); ?></h2>
					<ul class="site-footer__list">
						<?php foreach ( $ajs_canvas_cats as $ajs_canvas_cat ) : ?>
							<?php $ajs_canvas_cat_link = get_term_link( $ajs_canvas_cat ); ?>
							<?php if ( is_wp_error( $ajs_canvas_cat_link ) ) : ?>
								<?php continue; ?>
							<?php endif; ?>
							<li>
								<a href="<?php echo esc_url( $ajs_canvas_cat_link ); ?>"><?php echo esc_html( $ajs_canvas_cat->name ); ?></a>
							</li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endif; ?>

			<?php
			$ajs_canvas_phone   = trim( (string) ajs_canvas_option( 'footer_phone', '' ) );
			$ajs_canvas_email   = trim( (string) ajs_canvas_option( 'footer_email', '' ) );
			$ajs_canvas_address = trim( (string) ajs_canvas_option( 'footer_address', '' ) );
			?>
			<?php if ( $ajs_canvas_phone || $ajs_canvas_email || $ajs_canvas_address ) : ?>
				<div class="site-footer__col">
					<h2 class="site-footer__title"><?php esc_html_e( 'Contact', 'ajs-canvas' ); ?></h2>
					<ul class="site-footer__list site-footer__contact">
						<?php if ( $ajs_canvas_phone ) : ?>
							<li>
								<?php echo ajs_canvas_icon( 'phone' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								<a href="<?php echo esc_url( 'tel:' . preg_replace( '/[^0-9+]/', '', $ajs_canvas_phone ) ); ?>"><?php echo esc_html( $ajs_canvas_phone ); ?></a>
							</li>
						<?php endif; ?>
						<?php if ( $ajs_canvas_email ) : ?>
							<li>
								<?php echo ajs_canvas_icon( 'mail' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								<a href="<?php echo esc_url( 'mailto:' . $ajs_canvas_email ); ?>"><?php echo esc_html( $ajs_canvas_email ); ?></a>
							</li>
						<?php endif; ?>
						<?php if ( $ajs_canvas_address ) : ?>
							<li>
								<?php echo ajs_canvas_icon( 'pin' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
								<span><?php echo esc_html( $ajs_canvas_address ); ?></span>
							</li>
						<?php endif; ?>
					</ul>
				</div>
			<?php endif; ?>
		</div>
	</div>

	<?php $ajs_canvas_footer_text = ajs_canvas_footer_text(); ?>
	<?php if ( '' !== trim( $ajs_canvas_footer_text ) ) : ?>
		<div class="site-footer__bottom">
			<div class="ajs-canvas-container">
				<p class="site-footer__copy"><?php echo esc_html( $ajs_canvas_footer_text ); ?></p>
			</div>
		</div>
	<?php endif; ?>
</footer>

<?php wp_footer(); ?>
</body>
</html>
