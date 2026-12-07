/* NCPD front-end: mega menu, mobile nav, accessibility panel. Vanilla, no dependencies. */
( function () {
	'use strict';

	/* ── Mega menu ── */
	var nav = document.querySelector( '.ncpd-nav' );
	if ( nav ) {
		var tabs = Array.prototype.slice.call( nav.querySelectorAll( '.ncpd-nav__tab' ) );
		var toggle = nav.querySelector( '.ncpd-nav__toggle' );

		var closeAll = function ( except ) {
			tabs.forEach( function ( t ) {
				if ( t === except ) return;
				t.setAttribute( 'aria-expanded', 'false' );
				document.getElementById( t.getAttribute( 'aria-controls' ) ).hidden = true;
			} );
		};

		tabs.forEach( function ( tab ) {
			var panel = document.getElementById( tab.getAttribute( 'aria-controls' ) );
			tab.addEventListener( 'click', function () {
				var open = tab.getAttribute( 'aria-expanded' ) === 'true';
				closeAll( tab );
				tab.setAttribute( 'aria-expanded', String( ! open ) );
				panel.hidden = open;
			} );
			panel.querySelector( '[data-mega-close]' ).addEventListener( 'click', function () {
				tab.setAttribute( 'aria-expanded', 'false' );
				panel.hidden = true;
				tab.focus();
			} );
		} );

		toggle.addEventListener( 'click', function () {
			var open = nav.classList.toggle( 'is-open' );
			toggle.setAttribute( 'aria-expanded', String( open ) );
			if ( ! open ) closeAll();
		} );

		document.addEventListener( 'click', function ( e ) {
			if ( ! nav.contains( e.target ) ) closeAll();
		} );

		document.addEventListener( 'keydown', function ( e ) {
			if ( e.key !== 'Escape' ) return;
			var openTab = tabs.filter( function ( t ) { return t.getAttribute( 'aria-expanded' ) === 'true'; } )[ 0 ];
			if ( openTab ) {
				closeAll();
				openTab.focus();
			}
		} );
	}

	/* ── Accessibility panel ── */
	var KEY = 'ncpd_a11y';
	var panel = document.getElementById( 'ncpd-a11y' );
	if ( ! panel ) return;

	var root = document.documentElement;
	var state;
	try { state = JSON.parse( localStorage.getItem( KEY ) ) || {}; } catch ( e ) { state = {}; }
	var openers = Array.prototype.slice.call( document.querySelectorAll( '[data-a11y-open]' ) );
	var lastOpener = null;

	var apply = function () {
		root.classList.remove( 'a11y-fs-1', 'a11y-fs-2' );
		if ( state.fs ) root.classList.add( 'a11y-fs-' + state.fs );
		panel.querySelectorAll( '[data-a11y-fs]' ).forEach( function ( b ) {
			b.setAttribute( 'aria-pressed', String( String( state.fs || 0 ) === b.getAttribute( 'data-a11y-fs' ) ) );
		} );
		panel.querySelectorAll( '[data-a11y-toggle]' ).forEach( function ( b ) {
			var k = b.getAttribute( 'data-a11y-toggle' );
			var on = !! state[ k ];
			root.classList.toggle( 'a11y-' + k, on );
			b.setAttribute( 'aria-pressed', String( on ) );
			var s = b.querySelector( '.ncpd-a11y__state' );
			s.textContent = s.getAttribute( on ? 'data-on' : 'data-off' );
		} );
		try { localStorage.setItem( KEY, JSON.stringify( state ) ); } catch ( e ) {}
	};

	var setOpen = function ( open ) {
		panel.hidden = ! open;
		openers.forEach( function ( b ) { b.setAttribute( 'aria-expanded', String( open ) ); } );
		if ( open ) {
			panel.querySelector( '[data-a11y-close]' ).focus();
		} else if ( lastOpener ) {
			lastOpener.focus();
		}
	};

	openers.forEach( function ( b ) {
		b.addEventListener( 'click', function () {
			lastOpener = b;
			setOpen( panel.hidden );
		} );
	} );
	panel.querySelector( '[data-a11y-close]' ).addEventListener( 'click', function () { setOpen( false ); } );
	document.addEventListener( 'keydown', function ( e ) {
		if ( e.key === 'Escape' && ! panel.hidden ) setOpen( false );
	} );

	panel.addEventListener( 'click', function ( e ) {
		var b = e.target.closest( 'button' );
		if ( ! b ) return;
		if ( b.hasAttribute( 'data-a11y-fs' ) ) {
			state.fs = parseInt( b.getAttribute( 'data-a11y-fs' ), 10 );
		} else if ( b.hasAttribute( 'data-a11y-toggle' ) ) {
			var k = b.getAttribute( 'data-a11y-toggle' );
			state[ k ] = ! state[ k ];
		} else if ( b.hasAttribute( 'data-a11y-reset' ) ) {
			state = {};
		} else {
			return;
		}
		apply();
	} );

	var ruler = document.querySelector( '.ncpd-ruler' );
	document.addEventListener( 'mousemove', function ( e ) {
		if ( state.ruler && ruler ) ruler.style.top = ( e.clientY - 22 ) + 'px';
	} );

	apply();
} )();
