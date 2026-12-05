<?php
/**
 * Country flag + dial-code dropdown for Contact Form 7 phone fields, added from
 * the theme so the plugin itself stays untouched.
 *
 * - Front end: every CF7 [tel] field gets a searchable country dropdown (flag +
 *   dial code) using the bundled intl-tel-input library
 *   (assets/vendor/intl-tel-input, MIT). No CDN is used.
 * - Server: the chosen dial code is added to the number before CF7 builds the
 *   email, so [your-phone] arrives as e.g. "+91 98765 43210". Saved submissions
 *   get the same full number.
 *
 * Default country: India (change with the `ajs_canvas_cf7_phone_country` filter).
 * Per field, add a class in the form tag:
 *   [tel* your-phone class:phone-country-us]   start on another country
 *   [tel your-phone class:phone-country-off]   plain field, no dropdown
 *
 * @package Ajs_Canvas
 */

defined( 'ABSPATH' ) || exit;

/**
 * Load the dropdown assets wherever Contact Form 7 loads its own.
 *
 * @return void
 */
function ajs_canvas_cf7_phone_country_assets() {
	$base = AJS_CANVAS_URI . 'assets/vendor/intl-tel-input/';
	$ver  = '25.3.1';

	wp_enqueue_style( 'intl-tel-input', $base . 'css/intlTelInput.min.css', array(), $ver );
	wp_add_inline_style(
		'intl-tel-input',
		'.wpcf7-form .iti{display:block;width:100%}'
		. '.wpcf7-form .iti__dropdown-content{z-index:30;color:#1f2430}'
		. '.wpcf7-form .iti__search-input{margin:0}'
	);

	wp_enqueue_script( 'intl-tel-input', $base . 'js/intlTelInput.min.js', array(), $ver, true );
	wp_enqueue_script( 'ajs-canvas-cf7-phone-country', AJS_CANVAS_URI . 'assets/js/cf7-phone-country.js', array( 'intl-tel-input' ), AJS_CANVAS_VERSION, true );
	wp_localize_script(
		'ajs-canvas-cf7-phone-country',
		'ajsCanvasPhoneCountry',
		array(
			'utilsUrl'       => $base . 'js/utils.js?ver=' . $ver,
			'initialCountry' => (string) apply_filters( 'ajs_canvas_cf7_phone_country', 'in' ),
			'countryOrder'   => (array) apply_filters( 'ajs_canvas_cf7_phone_country_order', array( 'in', 'us', 'gb', 'ae', 'sa', 'au', 'ca', 'sg' ) ),
			'search'         => __( 'Search country', 'ajs-canvas' ),
		)
	);
}
add_action( 'wpcf7_enqueue_scripts', 'ajs_canvas_cf7_phone_country_assets' );

/**
 * Add the selected dial code to a submitted phone number.
 *
 * Only changes the data used for the email and saved submissions. CF7 still
 * validates exactly what the visitor typed, so rules like maxlength keep
 * working.
 *
 * @param mixed         $value      Submitted value.
 * @param mixed         $value_orig Original value.
 * @param WPCF7_FormTag $tag        The tel tag.
 * @return mixed
 */
function ajs_canvas_cf7_phone_add_dial_code( $value, $value_orig, $tag ) {
	if ( ! is_string( $value ) ) {
		return $value;
	}

	$local = trim( $value );
	// Empty, or the visitor already typed an international number.
	if ( '' === $local || str_starts_with( $local, '+' ) ) {
		return $value;
	}

	// phpcs:disable WordPress.Security.NonceVerification.Missing -- CF7 handles its own nonce.
	$dial = isset( $_POST['_ajs_phone_dial'][ $tag->name ] ) ? preg_replace( '/\D/', '', (string) wp_unslash( $_POST['_ajs_phone_dial'][ $tag->name ] ) ) : '';
	$full = isset( $_POST['_ajs_phone_full'][ $tag->name ] ) ? preg_replace( '/[^0-9+()\s-]/', '', (string) wp_unslash( $_POST['_ajs_phone_full'][ $tag->name ] ) ) : '';
	// phpcs:enable

	// No dropdown on this field (JS off, or class:phone-country-off).
	if ( '' === $dial || strlen( $dial ) > 4 ) {
		return $value;
	}

	// Prefer the browser's formatted number when it matches what was typed.
	$full_digits  = preg_replace( '/\D/', '', $full );
	$local_digits = ltrim( preg_replace( '/\D/', '', $local ), '0' );
	if (
		'' !== $local_digits
		&& str_starts_with( trim( $full ), '+' . $dial )
		&& str_ends_with( $full_digits, $local_digits )
		&& strlen( $full_digits ) <= 15
	) {
		return trim( preg_replace( '/\s+/', ' ', $full ) );
	}

	return '+' . $dial . ' ' . $local;
}
add_filter( 'wpcf7_posted_data_tel', 'ajs_canvas_cf7_phone_add_dial_code', 10, 3 );
add_filter( 'wpcf7_posted_data_tel*', 'ajs_canvas_cf7_phone_add_dial_code', 10, 3 );
