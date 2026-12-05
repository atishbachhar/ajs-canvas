/*!
 * AJS Canvas — front-end script (dependency-free, deferred).
 */
( function () {
	'use strict';

	/**
	 * Close the CSS-only mobile menu when a link is followed.
	 */
	function initMenu() {
		var toggle = document.getElementById( 'ajs-nav-toggle' );
		var nav = document.getElementById( 'site-navigation' );
		if ( ! toggle || ! nav ) {
			return;
		}

		nav.addEventListener( 'click', function ( event ) {
			if ( 'A' === event.target.tagName ) {
				toggle.checked = false;
			}
		} );
	}

	/**
	 * Optional multi-slide hero banner (CSS cross-fade).
	 */
	function initHeroSlider() {
		var sliders = document.querySelectorAll( '.home-hero[data-ajs-slider="1"]' );
		if ( ! sliders.length ) {
			return;
		}

		Array.prototype.forEach.call( sliders, function ( slider ) {
			var slides = slider.querySelectorAll( '.home-hero__slide' );
			var dots = slider.querySelectorAll( '.home-hero__dot' );
			if ( slides.length < 2 ) {
				return;
			}

			var index = 0;
			var timer = null;
			var delay = 6000;

			function show( i ) {
				index = ( i + slides.length ) % slides.length;
				Array.prototype.forEach.call( slides, function ( s, k ) {
					s.classList.toggle( 'is-active', k === index );
				} );
				Array.prototype.forEach.call( dots, function ( d, k ) {
					d.classList.toggle( 'is-active', k === index );
				} );
			}

			function start() {
				stop();
				timer = window.setInterval( function () {
					show( index + 1 );
				}, delay );
			}

			function stop() {
				if ( timer ) {
					window.clearInterval( timer );
					timer = null;
				}
			}

			Array.prototype.forEach.call( dots, function ( d ) {
				d.addEventListener( 'click', function () {
					show( parseInt( d.getAttribute( 'data-ajs-slide' ), 10 ) || 0 );
					start();
				} );
			} );

			slider.addEventListener( 'mouseenter', stop );
			slider.addEventListener( 'mouseleave', start );
			start();
		} );
	}

	/**
	 * Special-offer countdown (only present when a real deadline is set).
	 */
	function initCountdown() {
		var nodes = document.querySelectorAll( '[data-ajs-countdown]' );
		if ( ! nodes.length ) {
			return;
		}

		function pad( n ) {
			return ( n < 10 ? '0' : '' ) + n;
		}

		function setUnit( node, unit, value ) {
			var el = node.querySelector( '[data-unit="' + unit + '"]' );
			if ( el ) {
				el.textContent = value;
			}
		}

		function tick() {
			var now = Date.now();
			Array.prototype.forEach.call( nodes, function ( node ) {
				var end = parseInt( node.getAttribute( 'data-ajs-countdown' ), 10 );
				var diff = end - now;
				if ( isNaN( end ) || diff <= 0 ) {
					node.setAttribute( 'hidden', 'hidden' );
					return;
				}
				var sec = Math.floor( diff / 1000 );
				setUnit( node, 'days', ( function ( n ) { return ( n < 10 ? '0' : '' ) + n; } )( Math.floor( sec / 86400 ) ) );
				setUnit( node, 'hours', ( function ( n ) { return ( n < 10 ? '0' : '' ) + n; } )( Math.floor( ( sec % 86400 ) / 3600 ) ) );
				setUnit( node, 'minutes', ( function ( n ) { return ( n < 10 ? '0' : '' ) + n; } )( Math.floor( ( sec % 3600 ) / 60 ) ) );
				setUnit( node, 'seconds', ( function ( n ) { return ( n < 10 ? '0' : '' ) + n; } )( sec % 60 ) );
			} );
		}

		tick();
		window.setInterval( tick, 1000 );
	}

	/**
	 * Lightweight product quick view.
	 */
	function initQuickView() {
		var toggles = document.querySelectorAll( '[data-ajs-quickview]' );
		if ( ! toggles.length ) {
			return;
		}

		var modal = document.createElement( 'div' );
		modal.className = 'ajs-quickview-modal';
		modal.innerHTML = '<div class="ajs-quickview-modal__backdrop"></div><div class="ajs-quickview-modal__panel"><button type="button" class="ajs-quickview-modal__close" aria-label="' + 'Close' + '">&times;</button><div class="ajs-quickview-modal__content"></div></div>';
		document.body.appendChild( modal );

		var content = modal.querySelector( '.ajs-quickview-modal__content' );

		function close() {
			modal.classList.remove( 'is-open' );
			content.innerHTML = '';
			document.body.style.overflow = '';
		}

		function open( source ) {
			content.innerHTML = '<div class="ajs-quickview">' + source.innerHTML + '</div>';
			var wrapper = content.firstChild;
			if ( wrapper ) {
				wrapper.style.display = 'block';
			}
			modal.classList.add( 'is-open' );
			document.body.style.overflow = 'hidden';
			var closeBtn = modal.querySelector( '.ajs-quickview-modal__close' );
			if ( closeBtn ) {
				closeBtn.focus();
			}
		}

		modal.querySelector( '.ajs-quickview-modal__backdrop' ).addEventListener( 'click', close );
		modal.querySelector( '.ajs-quickview-modal__close' ).addEventListener( 'click', close );
		document.addEventListener( 'keydown', function ( e ) {
			if ( 'Escape' === e.key && modal.classList.contains( 'is-open' ) ) {
				close();
			}
		} );

		Array.prototype.forEach.call( toggles, function ( btn ) {
			btn.addEventListener( 'click', function () {
				var card = btn.closest( '.ajs-card' );
				if ( ! card ) {
					return;
				}
				var source = card.querySelector( '.ajs-quickview' );
				if ( source ) {
					open( source );
				}
			} );
		} );
	}

	/**
	 * Header search: toggle the panel and focus the field when opened.
	 */
	function initHeaderSearch() {
		var wraps = document.querySelectorAll( '[data-ajs-search]' );
		if ( ! wraps.length ) {
			return;
		}

		Array.prototype.forEach.call( wraps, function ( wrap ) {
			var toggle = wrap.querySelector( '.header-search__toggle' );
			var panel = wrap.querySelector( '.header-search__panel' );
			if ( ! toggle || ! panel ) {
				return;
			}

			function setOpen( open ) {
				toggle.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
				if ( open ) {
					panel.removeAttribute( 'hidden' );
					var field = panel.querySelector( 'input' );
					if ( field ) {
						field.focus();
					}
				} else {
					panel.setAttribute( 'hidden', '' );
				}
			}

			toggle.addEventListener( 'click', function ( event ) {
				event.preventDefault();
				setOpen( 'false' === toggle.getAttribute( 'aria-expanded' ) );
			} );

			wrap.addEventListener( 'keydown', function ( event ) {
				if ( 'Escape' === event.key ) {
					setOpen( false );
					toggle.focus();
				}
			} );

			document.addEventListener( 'click', function ( event ) {
				if ( ! wrap.contains( event.target ) ) {
					setOpen( false );
				}
			} );
		} );
	}

	function boot() {
		initMenu();
		initHeaderSearch();
		initHeroSlider();
		initCountdown();
		initQuickView();
	}

	if ( 'loading' === document.readyState ) {
		document.addEventListener( 'DOMContentLoaded', boot );
	} else {
		boot();
	}
} )();
