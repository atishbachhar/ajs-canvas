/*!
 * AJS Canvas — switch non-blocking stylesheets (media="print") to their real
 * media. Replaces inline onload handlers so it works under a strict CSP.
 */
( function () {
	'use strict';

	function enable( link ) {
		var media = link.getAttribute( 'data-ajs-media' ) || 'all';
		link.removeAttribute( 'data-ajs-media' );
		link.media = media;
	}

	function run() {
		var links = document.querySelectorAll( 'link[data-ajs-media]' );
		for ( var i = 0; i < links.length; i++ ) {
			enable( links[ i ] );
		}
	}

	run();

	// Stylesheets printed late (in the footer) appear after this script runs.
	if ( 'complete' !== document.readyState ) {
		window.addEventListener( 'load', run );
	}
} )();
