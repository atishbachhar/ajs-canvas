/*!
 * AJS Canvas — WooCommerce helpers (dependency-free).
 *   - +/- buttons around quantity inputs
 *   - "Filters" toggle for the shop sidebar on small screens
 */
( function () {
	'use strict';

	function addSteppers( root ) {
		var boxes = ( root || document ).querySelectorAll( '.quantity' );
		Array.prototype.forEach.call( boxes, function ( box ) {
			var input = box.querySelector( 'input.qty' );
			if ( ! input || 'hidden' === input.type || box.classList.contains( 'ajs-qty' ) ) {
				return;
			}
			box.classList.add( 'ajs-qty' );

			var minus = document.createElement( 'button' );
			minus.type = 'button';
			minus.className = 'ajs-qty__btn ajs-qty__btn--minus';
			minus.setAttribute( 'aria-label', 'Decrease quantity' );
			minus.textContent = '−';

			var plus = document.createElement( 'button' );
			plus.type = 'button';
			plus.className = 'ajs-qty__btn ajs-qty__btn--plus';
			plus.setAttribute( 'aria-label', 'Increase quantity' );
			plus.textContent = '+';

			input.parentNode.insertBefore( minus, input );
			input.parentNode.insertBefore( plus, input.nextSibling );
		} );
	}

	function step( button ) {
		var input = button.parentNode.querySelector( 'input.qty' );
		if ( ! input ) {
			return;
		}
		var value = parseFloat( input.value ) || 0;
		var stepBy = parseFloat( input.step ) || 1;
		var min = '' !== input.min ? parseFloat( input.min ) : 0;
		var max = '' !== input.max ? parseFloat( input.max ) : Infinity;

		value += button.classList.contains( 'ajs-qty__btn--plus' ) ? stepBy : -stepBy;
		value = Math.min( Math.max( value, min ), max );
		input.value = value;

		// WooCommerce (cart page "Update cart" button etc.) listens for these.
		input.dispatchEvent( new Event( 'input', { bubbles: true } ) );
		input.dispatchEvent( new Event( 'change', { bubbles: true } ) );
		if ( window.jQuery ) {
			window.jQuery( input ).trigger( 'change' );
		}
	}

	document.addEventListener( 'click', function ( event ) {
		var btn = event.target.closest( '.ajs-qty__btn' );
		if ( btn ) {
			event.preventDefault();
			step( btn );
			return;
		}

		var dialog = document.getElementById( 'ajs-enquiry' );
		var opener = event.target.closest( '.ajs-enquiry-open' );
		if ( dialog && opener ) {
			event.preventDefault();
			setEnquiryProduct( dialog, opener );
			openEnquiry( dialog );
			return;
		}
		if ( dialog && ( event.target.closest( '.ajs-enquiry__close' ) || event.target === dialog ) ) {
			closeEnquiry( dialog );
			return;
		}

		var toggle = event.target.closest( '.shop-filter-toggle' );
		if ( toggle ) {
			var layout = toggle.closest( '.shop-layout' );
			var open = layout.classList.toggle( 'is-filters-open' );
			toggle.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
		}
	} );

	/* ------------------------------------------------ Enquiry popup */

	// Product cards (shop / category pages) carry their product on the button.
	function setEnquiryProduct( dialog, opener ) {
		var id = opener.getAttribute( 'data-product-id' );
		if ( ! id ) {
			return;
		}
		var field = dialog.querySelector( 'input[name="product_id"]' );
		var name = dialog.querySelector( '.ajs-enquiry__product-name' );
		var img = dialog.querySelector( '.ajs-enquiry__product img' );
		var src = opener.getAttribute( 'data-product-image' ) || '';
		var msg = dialog.querySelector( '.ajs-enquiry__msg' );

		if ( field && field.value !== id && msg ) {
			msg.textContent = '';
			msg.className = 'ajs-enquiry__msg';
		}
		if ( field ) {
			field.value = id;
		}
		if ( name ) {
			name.textContent = opener.getAttribute( 'data-product-name' ) || '';
		}
		if ( img ) {
			if ( src ) {
				img.src = src;
				img.hidden = false;
			} else {
				img.removeAttribute( 'src' );
				img.hidden = true;
			}
		}
	}

	function openEnquiry( dialog ) {
		if ( 'function' === typeof dialog.showModal ) {
			dialog.showModal();
		} else {
			dialog.setAttribute( 'open', '' );
		}
		document.documentElement.classList.add( 'ajs-modal-open' );
		var first = dialog.querySelector( 'input[name="name"]' );
		if ( first ) {
			first.focus();
		}
	}

	function closeEnquiry( dialog ) {
		if ( 'function' === typeof dialog.close ) {
			dialog.close();
		} else {
			dialog.removeAttribute( 'open' );
		}
	}

	function showMsg( box, text, type ) {
		box.textContent = text;
		box.className = 'ajs-enquiry__msg' + ( type ? ' is-' + type : '' );
	}

	function initEnquiry() {
		var dialog = document.getElementById( 'ajs-enquiry' );
		if ( ! dialog ) {
			return;
		}
		var form = dialog.querySelector( 'form' );
		var msg = dialog.querySelector( '.ajs-enquiry__msg' );
		var submit = dialog.querySelector( '.ajs-enquiry__submit' );
		var conf = window.ajsEnquiry || {};
		var fName = form.querySelector( '[name="name"]' );
		var fPhone = form.querySelector( '[name="phone"]' );
		var fEmail = form.querySelector( '[name="email"]' );

		var closeTimer = null;

		dialog.addEventListener( 'close', function () {
			document.documentElement.classList.remove( 'ajs-modal-open' );
			clearTimeout( closeTimer );
		} );

		form.addEventListener( 'submit', function ( event ) {
			event.preventDefault();

			var phoneDigits = ( fPhone.value.match( /\d/g ) || [] ).length;
			Array.prototype.forEach.call( form.querySelectorAll( '.is-invalid' ), function ( el ) {
				el.classList.remove( 'is-invalid' );
			} );
			var bad = [];
			if ( ! fName.value.trim() ) {
				bad.push( fName );
			}
			if ( phoneDigits < 5 || phoneDigits > 15 ) {
				bad.push( fPhone );
			}
			if ( ! fEmail.checkValidity() || ! fEmail.value.trim() ) {
				bad.push( fEmail );
			}
			if ( bad.length ) {
				bad.forEach( function ( el ) {
					el.classList.add( 'is-invalid' );
				} );
				bad[ 0 ].focus();
				showMsg( msg, conf.required || 'Please check the form.', 'error' );
				return;
			}

			var label = submit.textContent;
			submit.disabled = true;
			submit.textContent = conf.sending || 'Sending...';
			showMsg( msg, '', '' );

			fetch( conf.url, { method: 'POST', body: new FormData( form ), credentials: 'same-origin' } )
				.then( function ( res ) {
					return res.json();
				} )
				.then( function ( json ) {
					var text = json && json.data && json.data.message ? json.data.message : conf.error;
					if ( json && json.success ) {
						form.reset();
						showMsg( msg, text, 'success' );
						// Close the popup after the visitor has seen the thank-you message.
						closeTimer = setTimeout( function () {
							closeEnquiry( dialog );
							showMsg( msg, '', '' );
						}, 3000 );
					} else {
						showMsg( msg, text, 'error' );
					}
				} )
				.catch( function () {
					showMsg( msg, conf.error || 'Error', 'error' );
				} )
				.then( function () {
					submit.disabled = false;
					submit.textContent = label;
				} );
		} );
	}

	function init() {
		addSteppers();
		initEnquiry();
	}

	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', init );
	} else {
		init();
	}

	// Cart totals are re-rendered by AJAX; add the buttons again.
	if ( window.jQuery ) {
		window.jQuery( document.body ).on( 'updated_cart_totals updated_wc_div', function () {
			addSteppers();
		} );
	}
}() );
