<?php
/**
 * Front page template — the Brand Store style homepage.
 *
 * Every section is driven by the Customizer (Appearance → Customize → AJS
 * Canvas Options → Homepage) and degrades gracefully when WooCommerce is
 * inactive. Pages designed with the optional AJS Builder keep rendering with
 * the builder instead.
 *
 * @package Ajs_Canvas
 */

defined( 'ABSPATH' ) || exit;

$ajs_canvas_front_id = (int) get_option( 'page_on_front' );

/*
 * Blog-style front page (no static page set): keep the classic post list.
 */
if ( ! $ajs_canvas_front_id ) {
	get_template_part( 'index' );
	return;
}

get_header();

/*
 * If the front page was designed with the optional AJS Builder, let the
 * builder render it and skip the built-in storefront layout — unless the
 * "Homepage layout" option asks for the theme sections (starter designs set
 * this). The builder page itself is kept either way.
 */
if ( 'theme' !== ajs_canvas_option( 'home_layout', 'auto' ) && function_exists( 'ajs_canvas_has_builder_content' ) && ajs_canvas_has_builder_content( $ajs_canvas_front_id ) ) {
	?>
	<main id="main" class="site-main">
		<div class="ajs-canvas-container">
			<?php
			while ( have_posts() ) :
				the_post();
				echo ajs_canvas_render_builder( get_the_ID() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			endwhile;
			?>
		</div>
	</main>
	<?php
	get_footer();
	return;
}

$ajs_canvas_shop  = ajs_canvas_shop_url();
$ajs_canvas_count = max( 2, (int) ajs_canvas_option( 'home_products_count', 4 ) );
$ajs_canvas_cols  = min( 4, $ajs_canvas_count );

/*
 * Hero banner (section C). Slide 1 uses the primary settings; slides 2–3 are
 * optional and turn the hero into a lightweight JavaScript slider.
 */
$ajs_canvas_hero_image   = (string) ajs_canvas_option( 'home_hero_image', '' );
$ajs_canvas_hero_mobile  = (string) ajs_canvas_option( 'home_hero_image_mobile', '' );
$ajs_canvas_hero_overlay = (string) ajs_canvas_option( 'home_hero_overlay', 'medium' );
$ajs_canvas_hero_align   = (string) ajs_canvas_option( 'home_hero_align', 'left' );

$ajs_canvas_hero_link = trim( (string) ajs_canvas_option( 'home_hero_btn_url', '' ) );
if ( '' === $ajs_canvas_hero_link ) {
	$ajs_canvas_hero_link = $ajs_canvas_shop;
}

$ajs_canvas_hero_title = trim( (string) ajs_canvas_option( 'home_hero_title', __( 'Raining Offers for Hot Summer!', 'ajs-canvas' ) ) );
if ( '' === $ajs_canvas_hero_title ) {
	$ajs_canvas_hero_title = get_bloginfo( 'name' );
}
$ajs_canvas_hero_text = trim( (string) ajs_canvas_option( 'home_hero_text', __( 'Discover the latest styles at exceptional prices.', 'ajs-canvas' ) ) );

$ajs_canvas_slides = array(
	array(
		'image'    => $ajs_canvas_hero_image,
		'title'    => $ajs_canvas_hero_title,
		'text'     => $ajs_canvas_hero_text,
		'btn'      => trim( (string) ajs_canvas_option( 'home_hero_btn_text', __( 'Shop now', 'ajs-canvas' ) ) ),
		'btn_url'  => $ajs_canvas_hero_link,
		'btn2'     => trim( (string) ajs_canvas_option( 'home_hero_btn2_text', '' ) ),
		'btn2_url' => trim( (string) ajs_canvas_option( 'home_hero_btn2_url', '' ) ),
	),
);
foreach ( array( 2, 3 ) as $ajs_canvas_si ) {
	$ajs_canvas_slide_image = (string) ajs_canvas_option( 'home_hero_slide' . $ajs_canvas_si . '_image', '' );
	$ajs_canvas_slide_title = trim( (string) ajs_canvas_option( 'home_hero_slide' . $ajs_canvas_si . '_title', '' ) );
	if ( '' === $ajs_canvas_slide_image && '' === $ajs_canvas_slide_title ) {
		continue;
	}
	$ajs_canvas_slide_url   = trim( (string) ajs_canvas_option( 'home_hero_slide' . $ajs_canvas_si . '_btn_url', '' ) );
	$ajs_canvas_slides[] = array(
		'image'    => $ajs_canvas_slide_image,
		'title'    => $ajs_canvas_slide_title,
		'text'     => trim( (string) ajs_canvas_option( 'home_hero_slide' . $ajs_canvas_si . '_text', '' ) ),
		'btn'      => trim( (string) ajs_canvas_option( 'home_hero_slide' . $ajs_canvas_si . '_btn_text', '' ) ),
		'btn_url'  => '' !== $ajs_canvas_slide_url ? $ajs_canvas_slide_url : $ajs_canvas_shop,
		'btn2'     => '',
		'btn2_url' => '',
	);
}
$ajs_canvas_is_slider = count( $ajs_canvas_slides ) > 1;
?>
<main id="main" class="site-main site-main--front">

	<section class="home-hero home-hero--align-<?php echo esc_attr( $ajs_canvas_hero_align ); ?> home-hero--overlay-<?php echo esc_attr( $ajs_canvas_hero_overlay ); ?><?php echo $ajs_canvas_hero_mobile ? ' home-hero--has-mobile' : ''; ?><?php echo $ajs_canvas_is_slider ? ' home-hero--slider' : ''; ?>"<?php echo $ajs_canvas_hero_mobile ? ' style="--ajs-hero-mobile:url(' . esc_url_raw( $ajs_canvas_hero_mobile ) . ')"' : ''; ?> data-ajs-slider="<?php echo $ajs_canvas_is_slider ? '1' : '0'; ?>">
		<?php foreach ( $ajs_canvas_slides as $ajs_canvas_index => $ajs_canvas_slide ) : ?>
			<div class="home-hero__slide<?php echo 0 === $ajs_canvas_index ? ' is-active' : ''; ?>"<?php echo $ajs_canvas_slide['image'] ? ' style="background-image:url(' . esc_url_raw( $ajs_canvas_slide['image'] ) . ')"' : ''; ?>>
				<span class="home-hero__overlay" aria-hidden="true"></span>
				<div class="ajs-canvas-container home-hero__inner">
					<?php if ( '' !== $ajs_canvas_slide['title'] ) : ?>
						<h1 class="home-hero__title"><?php echo esc_html( $ajs_canvas_slide['title'] ); ?></h1>
					<?php endif; ?>
					<?php if ( '' !== $ajs_canvas_slide['text'] ) : ?>
						<p class="home-hero__text"><?php echo esc_html( $ajs_canvas_slide['text'] ); ?></p>
					<?php endif; ?>
					<?php if ( '' !== $ajs_canvas_slide['btn'] || '' !== $ajs_canvas_slide['btn2'] ) : ?>
						<div class="home-hero__actions">
							<?php if ( '' !== $ajs_canvas_slide['btn'] ) : ?>
								<a class="ajs-button home-hero__btn" href="<?php echo esc_url( '' !== $ajs_canvas_slide['btn_url'] ? $ajs_canvas_slide['btn_url'] : $ajs_canvas_shop ); ?>"><?php echo esc_html( $ajs_canvas_slide['btn'] ); ?></a>
							<?php endif; ?>
							<?php if ( '' !== $ajs_canvas_slide['btn2'] ) : ?>
								<a class="ajs-button ajs-button--outline home-hero__btn" href="<?php echo esc_url( '' !== $ajs_canvas_slide['btn2_url'] ? $ajs_canvas_slide['btn2_url'] : $ajs_canvas_shop ); ?>"><?php echo esc_html( $ajs_canvas_slide['btn2'] ); ?></a>
							<?php endif; ?>
						</div>
					<?php endif; ?>
				</div>
			</div>
		<?php endforeach; ?>
		<?php if ( $ajs_canvas_is_slider ) : ?>
			<div class="home-hero__dots" role="tablist" aria-label="<?php esc_attr_e( 'Hero slides', 'ajs-canvas' ); ?>">
				<?php foreach ( $ajs_canvas_slides as $ajs_canvas_index => $ajs_canvas_slide ) : ?>
					<button type="button" class="home-hero__dot<?php echo 0 === $ajs_canvas_index ? ' is-active' : ''; ?>" data-ajs-slide="<?php echo (int) $ajs_canvas_index; ?>" aria-label="<?php printf( esc_attr__( 'Go to slide %d', 'ajs-canvas' ), (int) $ajs_canvas_index + 1 ); ?>"></button>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>
	</section>

	<?php
	$ajs_canvas_promos      = array();
	$ajs_canvas_promo_total = max( 1, min( 4, (int) ajs_canvas_option( 'home_promo_count', 2 ) ) );
	$ajs_canvas_promo_defs  = array(
		1 => array(
			'title' => __( 'Clothing collections', 'ajs-canvas' ),
			'text'  => __( 'Everyday essentials and this season’s standouts.', 'ajs-canvas' ),
		),
		2 => array(
			'title' => __( 'Footwear', 'ajs-canvas' ),
			'text'  => __( 'Step into the season in style.', 'ajs-canvas' ),
		),
		3 => array(
			'title' => __( 'Accessories', 'ajs-canvas' ),
			'text'  => __( 'Finish every look with the right details.', 'ajs-canvas' ),
		),
		4 => array(
			'title' => __( 'Seasonal promotions', 'ajs-canvas' ),
			'text'  => __( 'Limited-time offers across the store.', 'ajs-canvas' ),
		),
	);
	for ( $ajs_canvas_i = 1; $ajs_canvas_i <= $ajs_canvas_promo_total; $ajs_canvas_i++ ) {
		$ajs_canvas_promo = array(
			'image' => (string) ajs_canvas_option( 'home_promo' . $ajs_canvas_i . '_image', '' ),
			'title' => trim( (string) ajs_canvas_option( 'home_promo' . $ajs_canvas_i . '_title', $ajs_canvas_promo_defs[ $ajs_canvas_i ]['title'] ) ),
			'text'  => trim( (string) ajs_canvas_option( 'home_promo' . $ajs_canvas_i . '_text', $ajs_canvas_promo_defs[ $ajs_canvas_i ]['text'] ) ),
			'btn'   => trim( (string) ajs_canvas_option( 'home_promo' . $ajs_canvas_i . '_btn_text', __( 'Shop now', 'ajs-canvas' ) ) ),
			'url'   => trim( (string) ajs_canvas_option( 'home_promo' . $ajs_canvas_i . '_url', '' ) ),
		);
		if ( '' === $ajs_canvas_promo['url'] ) {
			$ajs_canvas_promo['url'] = $ajs_canvas_shop;
		}
		if ( '' === $ajs_canvas_promo['title'] && '' === $ajs_canvas_promo['text'] && '' === $ajs_canvas_promo['btn'] ) {
			continue;
		}
		$ajs_canvas_promos[] = $ajs_canvas_promo;
	}
	?>
	<?php if ( $ajs_canvas_promos ) : ?>
		<section class="home-promos ajs-section">
			<div class="ajs-canvas-container">
				<div class="home-promos__grid home-promos__grid--<?php echo (int) count( $ajs_canvas_promos ); ?>">
					<?php foreach ( $ajs_canvas_promos as $ajs_canvas_promo ) : ?>
						<article class="home-promo"<?php echo $ajs_canvas_promo['image'] ? ' style="' . esc_attr( 'background-image:url(' . esc_url_raw( $ajs_canvas_promo['image'] ) . ')' ) . '"' : ''; ?>>
							<span class="home-promo__overlay" aria-hidden="true"></span>
							<div class="home-promo__body">
								<?php if ( '' !== $ajs_canvas_promo['title'] ) : ?>
									<h2 class="home-promo__title"><?php echo esc_html( $ajs_canvas_promo['title'] ); ?></h2>
								<?php endif; ?>
								<?php if ( '' !== $ajs_canvas_promo['text'] ) : ?>
									<p class="home-promo__text"><?php echo esc_html( $ajs_canvas_promo['text'] ); ?></p>
								<?php endif; ?>
								<?php if ( '' !== $ajs_canvas_promo['btn'] ) : ?>
									<a class="ajs-button ajs-button--light" href="<?php echo esc_url( $ajs_canvas_promo['url'] ); ?>"><?php echo esc_html( $ajs_canvas_promo['btn'] ); ?></a>
								<?php endif; ?>
							</div>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( ajs_canvas_option( 'home_show_categories', true ) ) : ?>
		<?php $ajs_canvas_cats = ajs_canvas_product_categories( 6 ); ?>
		<?php if ( $ajs_canvas_cats ) : ?>
			<section class="home-categories ajs-section">
				<div class="ajs-canvas-container">
					<header class="ajs-section__head">
						<h2 class="ajs-section__title"><?php esc_html_e( 'Shop by category', 'ajs-canvas' ); ?></h2>
						<a class="ajs-section__link" href="<?php echo esc_url( $ajs_canvas_shop ); ?>">
							<?php esc_html_e( 'View all', 'ajs-canvas' ); ?>
							<?php echo ajs_canvas_icon( 'arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</a>
					</header>
					<div class="home-categories__grid">
						<?php foreach ( $ajs_canvas_cats as $ajs_canvas_cat ) : ?>
							<?php
							$ajs_canvas_cat_link = get_term_link( $ajs_canvas_cat );
							if ( is_wp_error( $ajs_canvas_cat_link ) ) {
								continue;
							}
							$ajs_canvas_cat_image   = ajs_canvas_term_image_url( $ajs_canvas_cat->term_id, 'medium_large' );
							$ajs_canvas_cat_initial = function_exists( 'mb_substr' ) ? mb_substr( $ajs_canvas_cat->name, 0, 1 ) : substr( $ajs_canvas_cat->name, 0, 1 );
							?>
							<a class="home-category" href="<?php echo esc_url( $ajs_canvas_cat_link ); ?>">
								<span class="home-category__media">
									<?php if ( $ajs_canvas_cat_image ) : ?>
										<img src="<?php echo esc_url( $ajs_canvas_cat_image ); ?>" alt="<?php echo esc_attr( $ajs_canvas_cat->name ); ?>" loading="lazy" />
									<?php else : ?>
										<span class="home-category__placeholder" aria-hidden="true"><?php echo esc_html( $ajs_canvas_cat_initial ); ?></span>
									<?php endif; ?>
								</span>
								<span class="home-category__name"><?php echo esc_html( $ajs_canvas_cat->name ); ?></span>
								<span class="home-category__count">
									<?php
									printf(
										/* translators: %s: number of products. */
										esc_html( _n( '%s product', '%s products', $ajs_canvas_cat->count, 'ajs-canvas' ) ),
										esc_html( number_format_i18n( $ajs_canvas_cat->count ) )
									);
									?>
								</span>
							</a>
						<?php endforeach; ?>
					</div>
				</div>
			</section>
		<?php endif; ?>
	<?php endif; ?>

	<?php
	$ajs_canvas_feat_title = trim( (string) ajs_canvas_option( 'home_featured_title', __( 'Featured products', 'ajs-canvas' ) ) );
	if ( '' === $ajs_canvas_feat_title ) {
		$ajs_canvas_feat_title = __( 'Featured products', 'ajs-canvas' );
	}
	$ajs_canvas_feat_sub = trim( (string) ajs_canvas_option( 'home_featured_subtitle', '' ) );
	$ajs_canvas_feat_src = (string) ajs_canvas_option( 'home_featured_source', 'featured' );
	if ( ajs_canvas_option( 'home_show_featured', true ) ) {
		ajs_canvas_home_product_section( $ajs_canvas_feat_src, $ajs_canvas_feat_title, $ajs_canvas_count, $ajs_canvas_cols, $ajs_canvas_feat_sub );
	}
	if ( ajs_canvas_option( 'home_show_bestsellers', true ) ) {
		ajs_canvas_home_product_section( 'bestsellers', __( 'Best sellers', 'ajs-canvas' ), $ajs_canvas_count, $ajs_canvas_cols );
	}
	if ( ajs_canvas_option( 'home_show_sale', true ) ) {
		ajs_canvas_home_product_section( 'sale', __( 'On sale', 'ajs-canvas' ), $ajs_canvas_count, $ajs_canvas_cols );
	}
	?>

	<?php
	/* Special offer (section F) — hidden unless enabled. */
	if ( ajs_canvas_option( 'home_offer_show', false ) ) :
		$ajs_canvas_offer_image = (string) ajs_canvas_option( 'home_offer_image', '' );
		$ajs_canvas_offer_title = trim( (string) ajs_canvas_option( 'home_offer_title', __( 'Season Sale — Up to 50% Off', 'ajs-canvas' ) ) );
		$ajs_canvas_offer_text  = trim( (string) ajs_canvas_option( 'home_offer_text', __( 'Grab your favourites before the sale ends.', 'ajs-canvas' ) ) );
		$ajs_canvas_offer_code  = trim( (string) ajs_canvas_option( 'home_offer_code', '' ) );
		$ajs_canvas_offer_btn   = trim( (string) ajs_canvas_option( 'home_offer_btn_text', __( 'Shop the sale', 'ajs-canvas' ) ) );
		$ajs_canvas_offer_url   = trim( (string) ajs_canvas_option( 'home_offer_btn_url', '' ) );
		if ( '' === $ajs_canvas_offer_url ) {
			$ajs_canvas_offer_url = $ajs_canvas_shop;
		}

		$ajs_canvas_offer_deadline = trim( (string) ajs_canvas_option( 'home_offer_deadline', '' ) );
		$ajs_canvas_offer_ts       = 0;
		if ( '' !== $ajs_canvas_offer_deadline ) {
			$ajs_canvas_offer_parsed = strtotime( $ajs_canvas_offer_deadline );
			if ( $ajs_canvas_offer_parsed && $ajs_canvas_offer_parsed > time() ) {
				$ajs_canvas_offer_ts = $ajs_canvas_offer_parsed;
			}
		}
		?>
		<section class="home-offer ajs-section<?php echo $ajs_canvas_offer_image ? ' home-offer--image' : ''; ?>"<?php echo $ajs_canvas_offer_image ? ' style="background-image:url(' . esc_url_raw( $ajs_canvas_offer_image ) . ')"' : ''; ?>>
			<span class="home-offer__overlay" aria-hidden="true"></span>
			<div class="ajs-canvas-container home-offer__inner">
				<?php if ( '' !== $ajs_canvas_offer_title ) : ?>
					<h2 class="home-offer__title"><?php echo esc_html( $ajs_canvas_offer_title ); ?></h2>
				<?php endif; ?>
				<?php if ( '' !== $ajs_canvas_offer_text ) : ?>
					<p class="home-offer__text"><?php echo esc_html( $ajs_canvas_offer_text ); ?></p>
				<?php endif; ?>
				<?php if ( '' !== $ajs_canvas_offer_code ) : ?>
					<p class="home-offer__code"><?php esc_html_e( 'Use code', 'ajs-canvas' ); ?> <span><?php echo esc_html( $ajs_canvas_offer_code ); ?></span></p>
				<?php endif; ?>
				<?php if ( $ajs_canvas_offer_ts ) : ?>
					<div class="home-offer__countdown" data-ajs-countdown="<?php echo esc_attr( (string) ( $ajs_canvas_offer_ts * 1000 ) ); ?>" role="timer" aria-live="off">
						<span class="home-offer__unit"><span class="home-offer__num" data-unit="days">00</span><?php esc_html_e( 'Days', 'ajs-canvas' ); ?></span>
						<span class="home-offer__unit"><span class="home-offer__num" data-unit="hours">00</span><?php esc_html_e( 'Hours', 'ajs-canvas' ); ?></span>
						<span class="home-offer__unit"><span class="home-offer__num" data-unit="minutes">00</span><?php esc_html_e( 'Minutes', 'ajs-canvas' ); ?></span>
						<span class="home-offer__unit"><span class="home-offer__num" data-unit="seconds">00</span><?php esc_html_e( 'Seconds', 'ajs-canvas' ); ?></span>
					</div>
				<?php endif; ?>
				<?php if ( '' !== $ajs_canvas_offer_btn ) : ?>
					<a class="ajs-button home-offer__btn" href="<?php echo esc_url( $ajs_canvas_offer_url ); ?>"><?php echo esc_html( $ajs_canvas_offer_btn ); ?></a>
				<?php endif; ?>
			</div>
		</section>
		<?php
	endif;
	?>

	<?php
	$ajs_canvas_cta_title = trim( (string) ajs_canvas_option( 'home_cta_title', '' ) );
	$ajs_canvas_cta_text  = trim( (string) ajs_canvas_option( 'home_cta_text', '' ) );
	$ajs_canvas_cta_btn   = trim( (string) ajs_canvas_option( 'home_cta_btn_text', '' ) );
	$ajs_canvas_cta_url   = trim( (string) ajs_canvas_option( 'home_cta_btn_url', '' ) );
	if ( '' === $ajs_canvas_cta_url ) {
		$ajs_canvas_cta_url = $ajs_canvas_shop;
	}
	?>
	<?php if ( '' !== $ajs_canvas_cta_title || '' !== $ajs_canvas_cta_text ) : ?>
		<section class="home-cta">
			<div class="ajs-canvas-container home-cta__inner">
				<?php if ( '' !== $ajs_canvas_cta_title ) : ?>
					<h2 class="home-cta__title"><?php echo esc_html( $ajs_canvas_cta_title ); ?></h2>
				<?php endif; ?>
				<?php if ( '' !== $ajs_canvas_cta_text ) : ?>
					<p class="home-cta__text"><?php echo esc_html( $ajs_canvas_cta_text ); ?></p>
				<?php endif; ?>
				<?php if ( '' !== $ajs_canvas_cta_btn ) : ?>
					<a class="ajs-button ajs-button--light" href="<?php echo esc_url( $ajs_canvas_cta_url ); ?>"><?php echo esc_html( $ajs_canvas_cta_btn ); ?></a>
				<?php endif; ?>
			</div>
		</section>
	<?php endif; ?>
</main>
<?php
get_footer();
