/*!
 * AJS Canvas — Customizer live preview.
 *
 * Applies theme options to the preview instantly by updating the theme's
 * `--ajs-canvas-*` CSS custom properties (and a few DOM touches).
 */
( function ( api ) {
	'use strict';

	if ( ! api ) {
		return;
	}

	var map  = window.ajsCanvasPreview || {};
	var data = window.ajsCanvasPreviewData || {};
	var root = document.documentElement;

	function setVar( name, value ) {
		if ( value === undefined || value === null || value === '' ) {
			return;
		}
		root.style.setProperty( name, value );
	}

	// Run `fn( newValue )` whenever a setting changes. Note: `api( id, cb )`
	// hands `cb` the setting object (once, when ready), not its value.
	function onChange( settingId, fn ) {
		api( settingId, function ( setting ) {
			setting.bind( fn );
		} );
	}

	Object.keys( map ).forEach( function ( settingId ) {
		var cfg = map[ settingId ];

		onChange( settingId, function ( value ) {
			// Enum tokens map a slug to a CSS value (e.g. shadow => none).
			if ( cfg.o ) {
				setVar( cfg.v, Object.prototype.hasOwnProperty.call( cfg.o, value ) ? cfg.o[ value ] : 'none' );
				return;
			}

			// Values that can be empty fall back to another setting (heading font).
			if ( ! value && cfg.fallback && api( cfg.fallback ) ) {
				setVar( cfg.v, api( cfg.fallback ).get() );
				return;
			}

			setVar( cfg.v, value + ( cfg.u || '' ) );
		} );
	} );

	// Load a web font (Inter, Poppins, ...) as soon as it is picked.
	function loadFont( stack ) {
		var url = ( data.fontUrls || {} )[ stack ];
		if ( ! url || document.querySelector( 'link[data-ajs-font="' + url + '"]' ) ) {
			return;
		}
		var link = document.createElement( 'link' );
		link.rel = 'stylesheet';
		link.href = url;
		link.setAttribute( 'data-ajs-font', url );
		document.head.appendChild( link );
	}
	[ 'ajs_canvas_style_font_body', 'ajs_canvas_style_font_heading' ].forEach( function ( id ) {
		onChange( id, loadFont );
	} );

	// Keep the heading font in sync with the body font while it is left blank.
	if ( api( 'ajs_canvas_style_font_heading' ) && api( 'ajs_canvas_style_font_body' ) ) {
		api( 'ajs_canvas_style_font_body' ).bind( function ( value ) {
			if ( ! api( 'ajs_canvas_style_font_heading' ).get() ) {
				setVar( '--ajs-canvas-heading-font', value );
			}
		} );
	}

	// Footer copyright text.
	onChange( 'ajs_canvas_footer_text', function ( value ) {
		var el = document.querySelector( '.site-footer__copy' );
		if ( ! el ) {
			return;
		}
		el.textContent = String( value )
			.replace( /\{year\}/g, data.year )
			.replace( /\{site\}/g, data.siteName );
	} );

	// Sticky header (toggle the same body class the front-end uses).
	onChange( 'ajs_canvas_header_sticky', function ( value ) {
		document.body.classList.toggle( 'ajs-canvas-sticky-header', !! value );
	} );
} )( window.wp && window.wp.customize );
