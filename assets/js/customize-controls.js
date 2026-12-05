/*!
 * AJS Canvas — Customizer controls.
 *
 * Applies a design preset by writing every styling token at once, and keeps the
 * preset selector in sync so it resets to "choose" after manual edits.
 */
( function ( api ) {
	'use strict';

	if ( ! api ) {
		return;
	}

	var data = window.ajsCanvasControls || {};
	var presets = data.presets || {};
	var tokenKeys = data.tokenKeys || [];
	var applying = false;

	api.control( 'ajs_canvas_preset', function ( control ) {
		var setting = control.setting;

		setting.bind( function ( name ) {
			if ( applying || ! name || ! presets[ name ] ) {
				return;
			}

			applying = true;
			var tokens = presets[ name ];
			Object.keys( tokens ).forEach( function ( key ) {
				var tokenSetting = api( 'ajs_canvas_' + key );
				if ( tokenSetting ) {
					tokenSetting.set( tokens[ key ] );
				}
			} );
			applying = false;
		} );

		// If any token changes by hand, mark the preset as unset.
		tokenKeys.forEach( function ( key ) {
			api( 'ajs_canvas_' + key, function ( tokenSetting ) {
				if ( ! tokenSetting ) {
					return;
				}
				tokenSetting.bind( function () {
					if ( ! applying && setting.get() ) {
						setting.set( '' );
					}
				} );
			} );
		} );
	} );
} )( window.wp && window.wp.customize );
