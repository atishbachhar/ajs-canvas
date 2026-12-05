/*!
 * AJS Canvas — wishlist heart buttons.
 */
( function () {
	'use strict';

	var cfg = window.ajsWishlist || {};

	function setCount( count ) {
		document.querySelectorAll( '[data-ajs-wishlist-count]' ).forEach( function ( el ) {
			el.textContent = String( count );
			el.classList.toggle( 'is-empty', ! count );
		} );
	}

	function setState( productId, active ) {
		document.querySelectorAll( '.ajs-wishlist-btn[data-product="' + productId + '"]' ).forEach( function ( btn ) {
			var label = btn.getAttribute( active ? 'data-label-added' : 'data-label-add' );
			btn.classList.toggle( 'is-active', active );
			btn.setAttribute( 'aria-pressed', active ? 'true' : 'false' );
			btn.setAttribute( 'aria-label', label );
			btn.setAttribute( 'title', label );
			var text = btn.querySelector( '.ajs-wishlist-btn__text' );
			if ( text ) {
				text.textContent = label;
			}
		} );
	}

	function removeFromPage( btn ) {
		var page = btn.closest( '[data-ajs-wishlist-page]' );
		if ( ! page ) {
			return;
		}
		var card = btn.closest( 'li.product' );
		if ( card ) {
			card.style.transition = 'opacity .25s ease, transform .25s ease';
			card.style.opacity = '0';
			card.style.transform = 'scale(.96)';
			setTimeout( function () {
				card.remove();
				if ( ! page.querySelector( 'li.product' ) ) {
					window.location.reload();
				}
			}, 260 );
		}
	}

	document.addEventListener( 'click', function ( event ) {
		var btn = event.target.closest && event.target.closest( '.ajs-wishlist-btn' );
		if ( ! btn || btn.classList.contains( 'is-busy' ) ) {
			return;
		}
		event.preventDefault();
		event.stopPropagation();

		var productId = btn.getAttribute( 'data-product' );
		var wasActive = btn.classList.contains( 'is-active' );
		btn.classList.add( 'is-busy' );
		setState( productId, ! wasActive ); // Optimistic update.

		var body = new FormData();
		body.append( 'action', 'ajs_wishlist_toggle' );
		body.append( 'nonce', cfg.nonce || '' );
		body.append( 'product', productId );

		fetch( cfg.ajaxUrl, { method: 'POST', body: body, credentials: 'same-origin' } )
			.then( function ( res ) {
				return res.json();
			} )
			.then( function ( json ) {
				if ( ! json || ! json.success ) {
					throw new Error( 'failed' );
				}
				setState( productId, json.data.in );
				setCount( json.data.count );
				if ( ! json.data.in ) {
					removeFromPage( btn );
				}
			} )
			.catch( function () {
				setState( productId, wasActive );
				if ( cfg.error ) {
					window.alert( cfg.error );
				}
			} )
			.finally( function () {
				btn.classList.remove( 'is-busy' );
			} );
	}, true );
} )();
