/**
 * Country flag + dial-code dropdown for Contact Form 7 phone fields.
 *
 * Every CF7 [tel] field gets the dropdown. A field can start on another
 * country with a class in the form tag, e.g. [tel your-phone class:phone-country-us],
 * or skip the dropdown with class:phone-country-off.
 *
 * The visible field keeps what the visitor typed. The dial code and the full
 * number go in hidden fields, and the theme joins them on the server.
 */
( function () {
	'use strict';

	var settings = window.ajsCanvasPhoneCountry || {};

	function getCountry( input ) {
		var match = ( input.className || '' ).match( /(?:^|\s)phone-country-([a-z]{2,3})(?:\s|$)/ );
		return match ? match[ 1 ] : '';
	}

	function hiddenField( form, name ) {
		var field = document.createElement( 'input' );
		field.type = 'hidden';
		field.name = name;
		form.appendChild( field );
		return field;
	}

	function setup( input ) {
		var form = input.form;
		var country = getCountry( input );
		if ( ! form || ! input.name || 'off' === country || input.dataset.ajsPhoneCountry ) {
			return;
		}
		input.dataset.ajsPhoneCountry = '1';

		var options = {
			initialCountry: country || settings.initialCountry || 'in',
			countryOrder: settings.countryOrder || null,
			separateDialCode: true,
			formatAsYouType: false,
			formatOnDisplay: false,
			i18n: { searchPlaceholder: settings.search || 'Search country' }
		};
		if ( settings.utilsUrl ) {
			options.loadUtils = function () {
				return import( settings.utilsUrl );
			};
		}

		var iti = window.intlTelInput( input, options );
		var dial = hiddenField( form, '_ajs_phone_dial[' + input.name + ']' );
		var full = hiddenField( form, '_ajs_phone_full[' + input.name + ']' );

		function sync() {
			var data = iti.getSelectedCountryData() || {};
			dial.value = data.dialCode || '';
			full.value = '';

			var utils = window.intlTelInput.utils;
			if ( utils && input.value.trim() && iti.isValidNumber() ) {
				full.value = iti.getNumber( utils.numberFormat.INTERNATIONAL );
			}
		}

		input.addEventListener( 'input', sync );
		input.addEventListener( 'countrychange', sync );
		form.addEventListener( 'reset', function () {
			setTimeout( sync, 0 );
		} );
		iti.promise.then( sync, sync );
		sync();
	}

	function init() {
		if ( typeof window.intlTelInput !== 'function' ) {
			return;
		}
		document.querySelectorAll( '.wpcf7-form input[type="tel"]' ).forEach( setup );
	}

	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
} )();
