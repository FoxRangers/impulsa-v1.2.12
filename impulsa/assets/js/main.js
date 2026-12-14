/**
 * Impulsa: navegación, cabecera fija, testimonios y botón "volver arriba".
 */
( function () {
	'use strict';

	var l10n = window.impulsaL10n || { expand: 'Abrir submenú', collapse: 'Cerrar submenú' };
	var header = document.getElementById( 'masthead' );
	var nav = document.getElementById( 'site-navigation' );
	var toggle = document.querySelector( '.menu-toggle' );
	var mobile = window.matchMedia( '(max-width: 1024px)' );

	/* Menú móvil */
	function setNav( open ) {
		if ( ! nav || ! toggle ) {
			return;
		}
		nav.classList.toggle( 'is-open', open );
		document.body.classList.toggle( 'nav-open', open );
		toggle.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
		toggle.querySelector( '.menu-toggle__open' ).hidden = open;
		toggle.querySelector( '.menu-toggle__close' ).hidden = ! open;
	}

	if ( toggle ) {
		toggle.addEventListener( 'click', function () {
			setNav( ! nav.classList.contains( 'is-open' ) );
		} );
	}

	document.addEventListener( 'keydown', function ( e ) {
		if ( 'Escape' !== e.key ) {
			return;
		}
		if ( nav && nav.classList.contains( 'is-open' ) ) {
			setNav( false );
			toggle.focus();
		}
		closeSubmenus();
	} );

	mobile.addEventListener( 'change', function () {
		setNav( false );
	} );

	/* Submenús: un botón por elemento con hijos */
	function closeSubmenus( except ) {
		document.querySelectorAll( '.main-nav li.is-open' ).forEach( function ( li ) {
			if ( li !== except && ! li.contains( except ) ) {
				li.classList.remove( 'is-open' );
				var b = li.querySelector( ':scope > .submenu-toggle' );
				if ( b ) {
					b.setAttribute( 'aria-expanded', 'false' );
					b.setAttribute( 'aria-label', l10n.expand );
				}
			}
		} );
	}

	if ( nav ) {
		nav.querySelectorAll( '.menu-item-has-children' ).forEach( function ( li ) {
			var link = li.querySelector( ':scope > a' );
			var btn = document.createElement( 'button' );
			btn.type = 'button';
			btn.className = 'submenu-toggle';
			btn.setAttribute( 'aria-expanded', 'false' );
			btn.setAttribute( 'aria-label', l10n.expand );
			btn.innerHTML = '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M6 9l6 6 6-6" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"/></svg>';
			link.insertAdjacentElement( 'afterend', btn );

			btn.addEventListener( 'click', function ( e ) {
				e.stopPropagation();
				var open = ! li.classList.contains( 'is-open' );
				closeSubmenus( li );
				li.classList.toggle( 'is-open', open );
				btn.setAttribute( 'aria-expanded', open ? 'true' : 'false' );
				btn.setAttribute( 'aria-label', open ? l10n.collapse : l10n.expand );
			} );

			/* Enlaces "#" de primer nivel abren el submenú en vez de saltar */
			if ( '#' === link.getAttribute( 'href' ) ) {
				link.addEventListener( 'click', function ( e ) {
					e.preventDefault();
					btn.click();
				} );
			}
		} );

		document.addEventListener( 'click', function ( e ) {
			if ( ! nav.contains( e.target ) ) {
				closeSubmenus();
			}
		} );
	}

	/* Cabecera al hacer scroll + botón volver arriba */
	var toTop = document.querySelector( '.to-top' );
	var ticking = false;
	function onScroll() {
		var y = window.scrollY;
		if ( header ) {
			header.classList.toggle( 'is-scrolled', y > 10 );
		}
		if ( toTop ) {
			toTop.classList.toggle( 'is-visible', y > 900 );
		}
		ticking = false;
	}
	window.addEventListener( 'scroll', function () {
		if ( ! ticking ) {
			window.requestAnimationFrame( onScroll );
			ticking = true;
		}
	}, { passive: true } );
	onScroll();

	if ( toTop ) {
		toTop.addEventListener( 'click', function () {
			window.scrollTo( { top: 0 } );
			var skip = document.querySelector( '.site-brand a' );
			if ( skip ) {
				skip.focus( { preventScroll: true } );
			}
		} );
	}

	/* Testimonios: flechas que desplazan una tarjeta (puede haber varias secciones) */
	document.querySelectorAll( '[data-quotes]' ).forEach( function ( track ) {
		var section = track.closest( 'section' );
		var arrows = section ? section.querySelector( '[data-quotes-nav]' ) : null;
		if ( ! arrows ) {
			return;
		}
		var step = function () {
			var card = track.querySelector( '.quote' );
			var gap = parseFloat( getComputedStyle( track ).columnGap ) || 0;
			return card ? card.getBoundingClientRect().width + gap : track.clientWidth;
		};
		var update = function () {
			var max = track.scrollWidth - track.clientWidth - 2;
			arrows.querySelector( '.prev' ).disabled = track.scrollLeft <= 2;
			arrows.querySelector( '.next' ).disabled = track.scrollLeft >= max;
			arrows.hidden = max <= 0;
		};
		arrows.querySelector( '.prev' ).addEventListener( 'click', function () {
			track.scrollBy( { left: -step(), behavior: 'smooth' } );
		} );
		arrows.querySelector( '.next' ).addEventListener( 'click', function () {
			track.scrollBy( { left: step(), behavior: 'smooth' } );
		} );
		track.addEventListener( 'scroll', update, { passive: true } );
		window.addEventListener( 'resize', update );
		update();
	} );

	/* Enlaces en una pestaña nueva (Personalizar › Opciones de Impulsa › Enlaces). */
	( function () {
		var mode = l10n.newTab || 'all';
		if ( 'none' === mode ) {
			return;
		}
		var here = window.location.origin + window.location.pathname + window.location.search;
		var skip = '#wpadminbar, .skip-link, .comment-reply-link, #cancel-comment-reply-link, .no-new-tab, .screen-reader-shortcut';
		var areas = {
			cards: '.case, .cases, .impulsa-cluster, .project-others',
			chrome: '#masthead'
		};

		document.querySelectorAll( 'a[href]' ).forEach( function ( a ) {
			if ( a.hasAttribute( 'target' ) || a.hasAttribute( 'download' ) || a.closest( skip ) ) {
				return;
			}
			if ( 'cards' === mode && ! a.closest( areas.cards ) ) {
				return;
			}
			if ( 'content' === mode && a.closest( areas.chrome ) ) {
				return;
			}
			var url;
			try {
				url = new URL( a.getAttribute( 'href' ), window.location.href );
			} catch ( err ) {
				return;
			}
			if ( 'http:' !== url.protocol && 'https:' !== url.protocol ) {
				return; // mailto:, tel:, javascript:…
			}
			if ( url.origin + url.pathname + url.search === here && ( url.hash || '#' === a.getAttribute( 'href' ).charAt( 0 ) ) ) {
				return; // salto dentro de la misma página.
			}
			if ( /\/wp-(admin|login\.php)/.test( url.pathname ) ) {
				return;
			}
			a.setAttribute( 'target', '_blank' );
			var rel = ( a.getAttribute( 'rel' ) || '' ).split( /\s+/ ).filter( Boolean );
			if ( rel.indexOf( 'noopener' ) < 0 ) {
				rel.push( 'noopener' );
			}
			a.setAttribute( 'rel', rel.join( ' ' ) );
			var sr = document.createElement( 'span' );
			sr.className = 'screen-reader-text';
			sr.textContent = ' ' + ( l10n.newTabSr || '(se abre en una pestaña nueva)' );
			a.appendChild( sr );
		} );
	}() );
}() );
