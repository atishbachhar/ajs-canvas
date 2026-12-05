/**
 * Word limit for Contact Form 7 textareas.
 *
 * Every CF7 textarea gets the default limit. A field can set its own limit with
 * a class in the CF7 form tag, e.g. [textarea your-message class:word-limit-50].
 * Use class:word-limit-0 to turn the limit off for one field.
 */
( function () {
	'use strict';

	var settings = window.ajsCanvasWordLimit || {};
	var defaultLimit = parseInt( settings.limit, 10 ) || 0;
	var label = settings.label || '%1$s / %2$s words';

	function getLimit( textarea ) {
		var match = ( textarea.className || '' ).match( /(?:^|\s)word-limit-(\d+)(?:\s|$)/ );
		return match ? parseInt( match[ 1 ], 10 ) : defaultLimit;
	}

	function countWords( text ) {
		var words = text.trim().match( /\S+/g );
		return words ? words.length : 0;
	}

	// Keep the first `limit` words, preserving the original spacing.
	function trimToLimit( text, limit ) {
		var re = /\S+/g;
		var match;
		var n = 0;
		while ( ( match = re.exec( text ) ) ) {
			n++;
			if ( n === limit ) {
				var end = match.index + match[ 0 ].length;
				// Allow trailing whitespace so the user can still type a space.
				var rest = text.slice( end );
				return re.exec( text ) ? text.slice( 0, end ) + rest.match( /^\s*/ )[ 0 ] : text;
			}
		}
		return text;
	}

	function setup( textarea ) {
		var limit = getLimit( textarea );
		if ( ! limit || textarea.dataset.ajsWordLimit ) {
			return;
		}
		textarea.dataset.ajsWordLimit = String( limit );

		var counter = document.createElement( 'span' );
		counter.className = 'ajs-word-count';
		counter.setAttribute( 'aria-live', 'polite' );

		var wrap = textarea.closest( '.wpcf7-form-control-wrap' ) || textarea;
		wrap.insertAdjacentElement( 'afterend', counter );

		function update() {
			var trimmed = trimToLimit( textarea.value, limit );
			if ( trimmed !== textarea.value ) {
				textarea.value = trimmed;
			}
			var count = countWords( textarea.value );
			counter.textContent = label.replace( '%1$s', count ).replace( '%2$s', limit );
			counter.classList.toggle( 'is-at-limit', count >= limit );
		}

		textarea.addEventListener( 'input', update );

		var form = textarea.form;
		if ( form ) {
			form.addEventListener( 'reset', function () {
				setTimeout( update, 0 );
			} );
		}
		document.addEventListener( 'wpcf7mailsent', function () {
			setTimeout( update, 0 );
		} );

		update();
	}

	function init() {
		document.querySelectorAll( '.wpcf7-form textarea' ).forEach( setup );
	}

	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}
} )();
