/*!
 * AJS Canvas — SEO admin script.
 */
( function () {
	'use strict';

	var cfg = window.ajsSeo || {};
	var i18n = cfg.i18n || {};

	function qs( selector, root ) {
		return ( root || document ).querySelector( selector );
	}

	function qsa( selector, root ) {
		return Array.prototype.slice.call( ( root || document ).querySelectorAll( selector ) );
	}

	function request( action, data ) {
		var body = new FormData();
		body.append( 'action', action );
		body.append( 'nonce', cfg.nonce );
		Object.keys( data || {} ).forEach( function ( key ) {
			body.append( key, data[ key ] );
		} );
		return fetch( cfg.ajaxUrl, {
			method: 'POST',
			credentials: 'same-origin',
			body: body,
		} ).then( function ( response ) {
			return response.json();
		} );
	}

	var iconFor = { good: '✓', ok: '!', bad: '✕', info: 'i' };

	function renderChecks( list, checks ) {
		list.innerHTML = '';
		( checks || [] ).forEach( function ( check ) {
			var status = check.applicable ? check.status : 'info';
			var li = document.createElement( 'li' );
			li.className = 'ajs-seo-check is-' + status;

			var icon = document.createElement( 'span' );
			icon.className = 'ajs-seo-check__icon';
			icon.setAttribute( 'aria-hidden', 'true' );
			icon.textContent = iconFor[ status ] || 'i';

			var label = document.createElement( 'span' );
			label.className = 'ajs-seo-check__label';
			label.textContent = check.label || '';

			li.appendChild( icon );
			li.appendChild( label );

			if ( check.note ) {
				var note = document.createElement( 'span' );
				note.className = 'ajs-seo-check__note';
				note.textContent = check.note;
				li.appendChild( note );
			}

			list.appendChild( li );
		} );
	}

	function renderAnalysis( panel, data ) {
		var gauge = qs( '.ajs-seo-gauge', panel );
		if ( gauge ) {
			gauge.className = 'ajs-seo-gauge ' + ( data.class || '' );
			var num = qs( '.ajs-seo-gauge__num', gauge );
			if ( num ) {
				num.textContent = data.score;
			}
		}

		var label = qs( '.ajs-seo-gauge__label', panel );
		if ( label ) {
			label.textContent = data.label;
		}

		var words = qs( '.ajs-seo-words', panel );
		if ( words ) {
			words.textContent = data.wordsLabel;
		}

		var list = qs( '.ajs-seo-checks', panel );
		if ( list ) {
			renderChecks( list, data.checks );
		}

		panel.removeAttribute( 'data-empty' );
		panel.classList.remove( 'is-loading' );
	}

	/* ---------------------------------------------------------- Meta box */
	var panel = qs( '#ajs-seo-analysis' );
	if ( panel ) {
		var postId = panel.getAttribute( 'data-post' );
		var keyword = qs( '#ajs-seo-keyword' );
		var titleInput = qs( '#ajs-seo-title' );
		var descInput = qs( '#ajs-seo-desc' );

		function updateSnippet() {
			var st = qs( '#ajs-seo-snippet-title' );
			var sd = qs( '#ajs-seo-snippet-desc' );
			if ( st ) {
				st.textContent = ( titleInput && titleInput.value ) || ( keyword && keyword.value ) || document.title;
			}
			if ( sd ) {
				sd.textContent = ( descInput && descInput.value ) || 'Your meta description will appear here.';
			}
		}

		function run() {
			panel.classList.add( 'is-loading' );
			request( 'ajs_canvas_seo_analyze', {
				post_id: postId,
				keyword: keyword ? keyword.value : '',
				title: titleInput ? titleInput.value : '',
				description: descInput ? descInput.value : '',
			} ).then( function ( response ) {
				if ( response && response.success ) {
					renderAnalysis( panel, response.data );
				} else {
					panel.classList.remove( 'is-loading' );
				}
			} ).catch( function () {
				panel.classList.remove( 'is-loading' );
			} );
		}

		var recheck = qs( '#ajs-seo-recheck' );
		if ( recheck ) {
			recheck.addEventListener( 'click', function ( event ) {
				event.preventDefault();
				run();
			} );
		}

		var timer = null;
		qsa( 'input, textarea', qs( '#ajs-seo-fields' ) ).forEach( function ( field ) {
			field.addEventListener( 'input', function () {
				updateSnippet();
				window.clearTimeout( timer );
				timer = window.setTimeout( run, 1000 );
			} );
		} );
	}

	/* ------------------------------------------------------- Report page */
	var table = qs( '#ajs-seo-report' );
	if ( table ) {
		function paintRow( row, data ) {
			var cell = qs( '.ajs-seo-table__score', row );
			if ( cell ) {
				cell.innerHTML = '<span class="ajs-seo-pill ' + data.class + '">' + data.score + '</span>';
			}
			var words = qs( '.ajs-seo-table__words', row );
			if ( words ) {
				words.textContent = data.words ? data.words : '—';
			}
			row.classList.add( 'is-scanned' );
		}

		function scanRow( row ) {
			var id = row.getAttribute( 'data-id' );
			var button = qs( '.ajs-seo-row-scan', row );
			if ( button ) {
				button.disabled = true;
				button.textContent = i18n.analysing;
			}
			return request( 'ajs_canvas_seo_analyze', { post_id: id, persist: 1 } ).then( function ( response ) {
				if ( response && response.success ) {
					paintRow( row, response.data );
				}
				if ( button ) {
					button.disabled = false;
					button.textContent = i18n.done;
				}
			} ).catch( function () {
				if ( button ) {
					button.disabled = false;
					button.textContent = i18n.recheck;
				}
			} );
		}

		qsa( '.ajs-seo-row-scan', table ).forEach( function ( button ) {
			button.addEventListener( 'click', function () {
				scanRow( button.closest( 'tr' ) );
			} );
		} );

		var scanAll = qs( '#ajs-seo-scan-all' );
		var progress = qs( '#ajs-seo-progress' );
		if ( scanAll && progress ) {
			var bar = qs( '.ajs-seo-progress__bar', progress );
			var text = qs( '.ajs-seo-progress__text', progress );

			scanAll.addEventListener( 'click', function () {
				scanAll.disabled = true;
				progress.hidden = false;
				text.textContent = i18n.analysing;

				request( 'ajs_canvas_seo_ids', {} ).then( function ( response ) {
					if ( ! response || ! response.success ) {
						throw new Error( 'ids' );
					}
					var ids = response.data.ids || [];
					var index = 0;

					function next() {
						if ( index >= ids.length ) {
							text.textContent = i18n.done;
							scanAll.disabled = false;
							window.setTimeout( function () {
								window.location.reload();
							}, 600 );
							return;
						}
						var id = ids[ index ];
						index++;
						var percent = Math.round( ( index / ids.length ) * 100 );
						if ( bar ) {
							bar.style.setProperty( '--ajs-seo-pct', percent + '%' );
						}
						text.textContent = i18n.scanning + ' ' + index + '/' + ids.length;

						request( 'ajs_canvas_seo_analyze', { post_id: id, persist: 1 } ).then( next ).catch( next );
					}

					next();
				} ).catch( function () {
					text.textContent = i18n.scanError;
					scanAll.disabled = false;
				} );
			} );
		}
	}
} )();
