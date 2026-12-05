<?php
/**
 * AJS Canvas — product enquiry ("Send Enquiry").
 *
 * On external / affiliate product pages a button under the "Buy product"
 * button opens a popup form (name, phone with country code, email, comment).
 * On the shop, category and tag pages every product card's "Buy product" /
 * "Add to cart" button is replaced by the same "Send Enquiry" button. Submissions are emailed, with the product
 * name, to the address set in
 * Appearance → Customize → WooCommerce → "Enquiry email address"
 * (falls back to the site admin email).
 *
 * Styles: assets/css/woocommerce.css · Script: assets/js/woocommerce.js
 *
 * @package Ajs_Canvas
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'WooCommerce' ) ) {
	return;
}

/**
 * Customizer settings for the enquiry form.
 *
 * @param WP_Customize_Manager $wp_customize Customizer.
 * @return void
 */
function ajs_canvas_wc_enquiry_customizer( $wp_customize ) {
	if ( ! $wp_customize->get_section( 'ajs_canvas_woocommerce' ) ) {
		return;
	}

	$wp_customize->add_setting(
		'ajs_canvas_wc_enquiry_email',
		array(
			'default'           => '',
			'sanitize_callback' => 'ajs_canvas_wc_sanitize_email_list',
			'transport'         => 'refresh',
		)
	);
	$wp_customize->add_control(
		'ajs_canvas_wc_enquiry_email',
		array(
			'label'       => __( 'Enquiry email address', 'ajs-canvas' ),
			'description' => __( 'Where "Send Enquiry" product enquiries are sent. Separate several addresses with commas. Leave empty to use the site admin email.', 'ajs-canvas' ),
			'section'     => 'ajs_canvas_woocommerce',
			'type'        => 'text',
		)
	);

	$wp_customize->add_setting(
		'ajs_canvas_wc_enquiry_label',
		array(
			'default'           => __( 'Send Enquiry', 'ajs-canvas' ),
			'sanitize_callback' => 'sanitize_text_field',
			'transport'         => 'refresh',
		)
	);
	$wp_customize->add_control(
		'ajs_canvas_wc_enquiry_label',
		array(
			'label'   => __( 'Enquiry button text', 'ajs-canvas' ),
			'section' => 'ajs_canvas_woocommerce',
			'type'    => 'text',
		)
	);
}
add_action( 'customize_register', 'ajs_canvas_wc_enquiry_customizer', 20 );

/**
 * Keep only valid addresses from a comma separated list.
 *
 * @param string $value Raw value.
 * @return string
 */
function ajs_canvas_wc_sanitize_email_list( $value ) {
	$emails = array_filter( array_map( 'sanitize_email', explode( ',', (string) $value ) ), 'is_email' );
	return implode( ', ', $emails );
}

/**
 * Recipients for enquiries.
 *
 * @return string
 */
function ajs_canvas_wc_enquiry_recipient() {
	$to = ajs_canvas_wc_sanitize_email_list( get_theme_mod( 'ajs_canvas_wc_enquiry_email', '' ) );
	return '' !== $to ? $to : (string) get_option( 'admin_email' );
}

/**
 * Is the current page an external product?
 *
 * @return bool
 */
function ajs_canvas_wc_is_external_product() {
	if ( ! is_product() ) {
		return false;
	}
	$product = wc_get_product( get_queried_object_id() );
	return $product && $product->is_type( 'external' );
}

/**
 * Is the current page a product archive (shop, category or tag)?
 *
 * On these pages every product card shows "Send Enquiry" instead of
 * "Buy product" / "Add to cart".
 *
 * @return bool
 */
function ajs_canvas_wc_is_enquiry_archive() {
	return is_shop() || is_product_category() || is_product_tag();
}

/**
 * The enquiry button text (Customizer setting, default "Send Enquiry").
 *
 * @return string
 */
function ajs_canvas_wc_enquiry_label() {
	$label = trim( (string) get_theme_mod( 'ajs_canvas_wc_enquiry_label', '' ) );
	return '' !== $label ? $label : __( 'Send Enquiry', 'ajs-canvas' );
}

/**
 * Enquiry button markup.
 *
 * @param WC_Product|null $product Product to pre-fill in the popup (archive cards), or null.
 * @param string          $class   Extra classes.
 * @return string
 */
function ajs_canvas_wc_enquiry_button_html( $product = null, $class = '' ) {
	$data = '';
	if ( $product instanceof WC_Product ) {
		$img   = $product->get_image_id() ? wp_get_attachment_image_url( $product->get_image_id(), 'thumbnail' ) : '';
		$data  = ' data-product-id="' . absint( $product->get_id() ) . '"';
		$data .= ' data-product-name="' . esc_attr( $product->get_name() ) . '"';
		$data .= ' data-product-image="' . esc_url( (string) $img ) . '"';
	}

	return sprintf(
		'<button type="button" class="%1$s" aria-haspopup="dialog" aria-controls="ajs-enquiry"%2$s>%3$s%4$s</button>',
		esc_attr( trim( 'button ajs-enquiry-open ' . $class ) ),
		$data,
		'<svg viewBox="0 0 24 24" width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M4 5h16v11H8l-4 4V5z"/><path d="M8 10h8M8 13h5"/></svg>',
		esc_html( ajs_canvas_wc_enquiry_label() )
	);
}

/**
 * "Send Enquiry" button below the "Buy product" button (external products).
 *
 * @return void
 */
function ajs_canvas_wc_enquiry_button() {
	global $product;
	if ( ! $product instanceof WC_Product || ! $product->is_type( 'external' ) ) {
		return;
	}
	echo ajs_canvas_wc_enquiry_button_html(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped while built.
}
add_action( 'woocommerce_after_add_to_cart_form', 'ajs_canvas_wc_enquiry_button' );

/**
 * Product archives: replace the card's "Buy product" / "Add to cart" button
 * with "Send Enquiry" for that product.
 *
 * @param string     $html    Original button.
 * @param WC_Product $product Product.
 * @return string
 */
function ajs_canvas_wc_loop_enquiry_button( $html, $product ) {
	if ( ! ajs_canvas_wc_is_enquiry_archive() || ! $product instanceof WC_Product ) {
		return $html;
	}
	return ajs_canvas_wc_enquiry_button_html( $product, 'ajs-enquiry-open--loop' );
}
add_filter( 'woocommerce_loop_add_to_cart_link', 'ajs_canvas_wc_loop_enquiry_button', 20, 2 );

/**
 * Country calling code <option> list (every country WooCommerce knows).
 *
 * @return string
 */
function ajs_canvas_wc_calling_code_options() {
	$countries = WC()->countries->get_countries();
	$default   = WC()->countries->get_base_country();
	$html      = '';

	foreach ( $countries as $cc => $name ) {
		$code = (string) WC()->countries->get_country_calling_code( $cc );
		if ( '' === $code ) {
			continue;
		}
		$name  = html_entity_decode( wp_strip_all_tags( $name ), ENT_QUOTES, 'UTF-8' );
		$html .= sprintf(
			'<option value="%1$s" %2$s>%3$s</option>',
			esc_attr( $cc ),
			selected( $cc, $default, false ),
			esc_html( $code . '  ' . $name )
		);
	}

	return $html;
}

/**
 * Popup form markup, printed once in the footer of external product pages and
 * product archives. On archives the product is filled in by the script from
 * the clicked button.
 *
 * @return void
 */
function ajs_canvas_wc_enquiry_modal() {
	if ( ajs_canvas_wc_is_external_product() ) {
		$product = wc_get_product( get_queried_object_id() );
		$img     = $product->get_image_id() ? wp_get_attachment_image_url( $product->get_image_id(), 'thumbnail' ) : '';
		$pid     = $product->get_id();
		$pname   = $product->get_name();
	} elseif ( ajs_canvas_wc_is_enquiry_archive() ) {
		$img   = '';
		$pid   = 0;
		$pname = '';
	} else {
		return;
	}
	?>
	<dialog id="ajs-enquiry" class="ajs-enquiry" aria-labelledby="ajs-enquiry-title">
		<div class="ajs-enquiry__box">
			<button type="button" class="ajs-enquiry__close" aria-label="<?php esc_attr_e( 'Close', 'ajs-canvas' ); ?>">&times;</button>

			<div class="ajs-enquiry__head">
				<h2 id="ajs-enquiry-title"><?php esc_html_e( 'Send us an enquiry', 'ajs-canvas' ); ?></h2>
				<p><?php esc_html_e( 'Fill in your details and our team will get back to you shortly.', 'ajs-canvas' ); ?></p>
			</div>

			<div class="ajs-enquiry__product">
				<img src="<?php echo esc_url( $img ); ?>" alt="" width="56" height="56" loading="lazy"<?php echo $img ? '' : ' hidden'; ?> />
				<span>
					<small><?php esc_html_e( 'Product', 'ajs-canvas' ); ?></small>
					<strong class="ajs-enquiry__product-name"><?php echo esc_html( $pname ); ?></strong>
				</span>
			</div>

			<form class="ajs-enquiry__form" novalidate>
				<input type="hidden" name="action" value="ajs_product_enquiry" />
				<input type="hidden" name="product_id" value="<?php echo absint( $pid ); ?>" />
				<?php wp_nonce_field( 'ajs_product_enquiry', 'ajs_enquiry_nonce', false ); ?>

				<p class="ajs-enquiry__hp" aria-hidden="true">
					<label>Website <input type="text" name="website" tabindex="-1" autocomplete="off" /></label>
				</p>

				<p class="ajs-field">
					<label for="ajs-enq-name"><?php esc_html_e( 'Full name', 'ajs-canvas' ); ?> <span>*</span></label>
					<input id="ajs-enq-name" type="text" name="name" required maxlength="100" autocomplete="name" />
				</p>

				<div class="ajs-field">
					<label for="ajs-enq-phone"><?php esc_html_e( 'Phone number', 'ajs-canvas' ); ?> <span>*</span></label>
					<span class="ajs-phone">
						<select name="country" aria-label="<?php esc_attr_e( 'Country code', 'ajs-canvas' ); ?>">
							<?php echo ajs_canvas_wc_calling_code_options(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped while built. ?>
						</select>
						<input id="ajs-enq-phone" type="tel" name="phone" required maxlength="20" inputmode="tel" autocomplete="tel-national" />
					</span>
				</div>

				<p class="ajs-field">
					<label for="ajs-enq-email"><?php esc_html_e( 'Email address', 'ajs-canvas' ); ?> <span>*</span></label>
					<input id="ajs-enq-email" type="email" name="email" required maxlength="150" autocomplete="email" />
				</p>

				<p class="ajs-field">
					<label for="ajs-enq-comment"><?php esc_html_e( 'Enquiry', 'ajs-canvas' ); ?></label>
					<textarea id="ajs-enq-comment" name="comment" rows="4" maxlength="2000"></textarea>
				</p>

				<div class="ajs-enquiry__msg" role="status" aria-live="polite"></div>

				<button type="submit" class="button alt ajs-enquiry__submit"><?php esc_html_e( 'Send Enquiry', 'ajs-canvas' ); ?></button>
			</form>
		</div>
	</dialog>
	<?php
}
add_action( 'wp_footer', 'ajs_canvas_wc_enquiry_modal' );

/**
 * Pass the AJAX URL and messages to the script.
 *
 * @return void
 */
function ajs_canvas_wc_enquiry_script_data() {
	if ( ! ajs_canvas_wc_is_external_product() && ! ajs_canvas_wc_is_enquiry_archive() ) {
		return;
	}
	wp_add_inline_script(
		'ajs-canvas-woocommerce',
		'window.ajsEnquiry = ' . wp_json_encode(
			array(
				'url'      => admin_url( 'admin-ajax.php' ),
				'sending'  => __( 'Sending…', 'ajs-canvas' ),
				'error'    => __( 'Something went wrong. Please try again.', 'ajs-canvas' ),
				'required' => __( 'Please fill in your name, a valid phone number and a valid email.', 'ajs-canvas' ),
			)
		) . ';',
		'before'
	);
}
add_action( 'wp_enqueue_scripts', 'ajs_canvas_wc_enquiry_script_data', 30 );

/**
 * Handle a submitted enquiry and email it.
 *
 * @return void
 */
function ajs_canvas_wc_handle_enquiry() {
	if ( ! check_ajax_referer( 'ajs_product_enquiry', 'ajs_enquiry_nonce', false ) ) {
		wp_send_json_error( array( 'message' => __( 'Your session expired. Please reload the page and try again.', 'ajs-canvas' ) ), 403 );
	}

	$thanks = __( 'Thank you! Your enquiry has been sent. We will contact you soon.', 'ajs-canvas' );

	// Spam bots fill the hidden field: pretend success, send nothing.
	if ( ! empty( $_POST['website'] ) ) {
		wp_send_json_success( array( 'message' => $thanks ) );
	}

	// Basic flood protection: 5 enquiries per hour per IP.
	$ip       = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$rate_key = 'ajs_enq_' . md5( $ip );
	$sent     = (int) get_transient( $rate_key );
	if ( $sent >= 5 ) {
		wp_send_json_error( array( 'message' => __( 'Too many enquiries. Please try again later.', 'ajs-canvas' ) ), 429 );
	}

	$product = wc_get_product( isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0 );
	$name    = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
	$email   = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$phone   = isset( $_POST['phone'] ) ? preg_replace( '/[^0-9 ()\-]/', '', sanitize_text_field( wp_unslash( $_POST['phone'] ) ) ) : '';
	$country = isset( $_POST['country'] ) ? strtoupper( sanitize_key( wp_unslash( $_POST['country'] ) ) ) : '';
	$comment = isset( $_POST['comment'] ) ? sanitize_textarea_field( wp_unslash( $_POST['comment'] ) ) : '';

	$countries = WC()->countries->get_countries();
	$code      = isset( $countries[ $country ] ) ? (string) WC()->countries->get_country_calling_code( $country ) : '';
	$digits    = strlen( preg_replace( '/\D/', '', $phone ) );

	if ( ! $product || '' === $name || ! is_email( $email ) || '' === $code || $digits < 5 || $digits > 15 ) {
		wp_send_json_error( array( 'message' => __( 'Please fill in your name, a valid phone number and a valid email.', 'ajs-canvas' ) ), 400 );
	}

	$country_name = html_entity_decode( wp_strip_all_tags( $countries[ $country ] ), ENT_QUOTES, 'UTF-8' );
	$site         = wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES );

	/* translators: 1: product name, 2: site name. */
	$subject = sprintf( __( 'Product enquiry: %1$s - %2$s', 'ajs-canvas' ), $product->get_name(), $site );

	$rows = array(
		__( 'Product', 'ajs-canvas' )      => $product->get_name(),
		__( 'Product link', 'ajs-canvas' ) => $product->get_permalink(),
		__( 'SKU', 'ajs-canvas' )          => $product->get_sku() ? $product->get_sku() : '-',
		__( 'Name', 'ajs-canvas' )         => $name,
		__( 'Phone', 'ajs-canvas' )        => $code . ' ' . trim( $phone ) . ' (' . $country_name . ')',
		__( 'Email', 'ajs-canvas' )        => $email,
		__( 'Comment', 'ajs-canvas' )      => '' !== $comment ? $comment : '-',
	);

	$body  = '<div style="font-family:Arial,sans-serif;font-size:14px;color:#1f2430;max-width:600px">';
	$body .= '<h2 style="margin:0 0 16px;color:#184aa7">' . esc_html__( 'New product enquiry', 'ajs-canvas' ) . '</h2>';
	$body .= '<table cellpadding="10" cellspacing="0" style="width:100%;border-collapse:collapse;border:1px solid #e5e9f0">';
	foreach ( $rows as $label => $value ) {
		$body .= '<tr><th align="left" style="width:32%;background:#f6f8fb;border-bottom:1px solid #e5e9f0;vertical-align:top">' . esc_html( $label ) . '</th>';
		$body .= '<td style="border-bottom:1px solid #e5e9f0">' . nl2br( esc_html( $value ) ) . '</td></tr>';
	}
	$body .= '</table></div>';

	/**
	 * Fires once a product enquiry passed validation, before the email is sent.
	 * Used by Form Submissions to keep a copy even if the email fails.
	 *
	 * @param array      $data    Validated values.
	 * @param WC_Product $product Product.
	 */
	do_action(
		'ajs_canvas_wc_enquiry_validated',
		array(
			'name'    => $name,
			'email'   => $email,
			'phone'   => $code . ' ' . trim( $phone ) . ' (' . $country_name . ')',
			'comment' => $comment,
		),
		$product
	);

	$headers = array(
		'Content-Type: text/html; charset=UTF-8',
		'Reply-To: ' . str_replace( array( "\r", "\n", '"', '<', '>', ',' ), '', $name ) . ' <' . $email . '>',
	);

	// The mail server can take several seconds. When PHP-FPM / LiteSpeed lets
	// us, answer the visitor first and send the email after the response.
	if ( function_exists( 'fastcgi_finish_request' ) || function_exists( 'litespeed_finish_request' ) ) {
		set_transient( $rate_key, $sent + 1, HOUR_IN_SECONDS );

		ignore_user_abort( true );
		if ( ! headers_sent() ) {
			status_header( 200 );
			header( 'Content-Type: application/json; charset=' . get_option( 'blog_charset' ) );
		}
		echo wp_json_encode( array( 'success' => true, 'data' => array( 'message' => $thanks ) ) );
		while ( ob_get_level() > 0 ) {
			ob_end_flush();
		}
		flush();
		if ( function_exists( 'fastcgi_finish_request' ) ) {
			fastcgi_finish_request();
		} else {
			litespeed_finish_request();
		}

		if ( wp_mail( ajs_canvas_wc_enquiry_recipient(), $subject, $body, $headers ) ) {
			/** This action is documented below. */
			do_action( 'ajs_canvas_wc_enquiry_sent', $rows, $product );
		} else {
			// phpcs:ignore WordPress.PHP.DevelopmentFunctions.error_log_error_log -- No personal data logged.
			error_log( sprintf( '[AJS Canvas] Product enquiry email failed (product #%d).', $product->get_id() ) );
		}
		exit;
	}

	if ( ! wp_mail( ajs_canvas_wc_enquiry_recipient(), $subject, $body, $headers ) ) {
		wp_send_json_error( array( 'message' => __( 'Sorry, your enquiry could not be sent. Please try again later.', 'ajs-canvas' ) ), 500 );
	}

	set_transient( $rate_key, $sent + 1, HOUR_IN_SECONDS );

	/**
	 * Fires after a product enquiry email was sent.
	 *
	 * @param array      $rows    Submitted values.
	 * @param WC_Product $product Product.
	 */
	do_action( 'ajs_canvas_wc_enquiry_sent', $rows, $product );

	wp_send_json_success( array( 'message' => $thanks ) );
}
add_action( 'wp_ajax_ajs_product_enquiry', 'ajs_canvas_wc_handle_enquiry' );
add_action( 'wp_ajax_nopriv_ajs_product_enquiry', 'ajs_canvas_wc_handle_enquiry' );
