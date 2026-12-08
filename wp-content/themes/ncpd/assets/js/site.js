/* NCPD front end — behaviour ported from the approved wireframe. Vanilla, no dependencies.
   Settings persist in localStorage (ncpd-size, ncpd-contrast, ncpd-tools) and are re-applied
   before first paint by the inline script in functions.php. */
( function () {
	'use strict';
	const root = document.documentElement;
	const $ = ( id ) => document.getElementById( id );
	const store = {
		get: ( k ) => { try { return localStorage.getItem( k ); } catch ( e ) { return null; } },
		set: ( k, v ) => { try { localStorage.setItem( k, v ); } catch ( e ) {} },
	};

	/* Text size */
	const setSize = ( v ) => { v = Math.max( 0, Math.min( 3, v ) ); root.dataset.size = v; store.set( 'ncpd-size', v ); };
	document.querySelectorAll( '[data-size-step]' ).forEach( ( b ) => b.addEventListener( 'click', () => setSize( +root.dataset.size + +b.dataset.sizeStep ) ) );

	/* High contrast */
	const cb = $( 'contrastBtn' );
	if ( cb ) {
		cb.setAttribute( 'aria-pressed', String( root.dataset.contrast === 'high' ) );
		cb.addEventListener( 'click', () => {
			const on = root.dataset.contrast !== 'high';
			root.dataset.contrast = on ? 'high' : 'normal';
			cb.setAttribute( 'aria-pressed', on );
			store.set( 'ncpd-contrast', on ? 'high' : 'normal' );
		} );
	}

	/* Sign language toggle (wireframe: state only) */
	const sb = $( 'signBtn' );
	if ( sb ) sb.addEventListener( 'click', () => sb.setAttribute( 'aria-pressed', sb.getAttribute( 'aria-pressed' ) !== 'true' ) );

	/* Mobile menu */
	const mb = $( 'menuBtn' ), nav = $( 'mainnav' );
	if ( mb && nav ) mb.addEventListener( 'click', () => { const o = nav.classList.toggle( 'open' ); mb.setAttribute( 'aria-expanded', o ); } );

	/* Dropdown menus (disclosure pattern) */
	const tops = [ ...document.querySelectorAll( '.nav .top[aria-controls]' ) ];
	const closeMenus = ( except ) => tops.forEach( ( b ) => { if ( b !== except ) b.setAttribute( 'aria-expanded', 'false' ); } );
	tops.forEach( ( b ) => {
		b.addEventListener( 'click', () => { const o = b.getAttribute( 'aria-expanded' ) === 'true'; closeMenus( b ); b.setAttribute( 'aria-expanded', String( ! o ) ); } );
		b.parentElement.addEventListener( 'keydown', ( e ) => { if ( e.key === 'Escape' ) { b.setAttribute( 'aria-expanded', 'false' ); b.focus(); } } );
	} );
	document.addEventListener( 'click', ( e ) => { if ( ! e.target.closest( '.nav' ) ) closeMenus(); } );

	/* Accessibility tools drawer */
	const aBtn = $( 'a11yBtn' ), aPanel = $( 'a11yPanel' ), aClose = $( 'a11yClose' );
	if ( aBtn && aPanel ) {
		const openA = ( o ) => { aPanel.hidden = ! o; aBtn.setAttribute( 'aria-expanded', o ); if ( o ) aClose.focus(); };
		aBtn.addEventListener( 'click', () => openA( aPanel.hidden ) );
		aClose.addEventListener( 'click', () => { openA( false ); aBtn.focus(); } );
		aPanel.addEventListener( 'keydown', ( e ) => { if ( e.key === 'Escape' ) { openA( false ); aBtn.focus(); } } );
		document.addEventListener( 'click', ( e ) => { if ( ! aPanel.hidden && ! e.target.closest( '#a11yPanel,#a11yBtn' ) ) openA( false ); } );

		// Tools that change the page; the rest only show their on/off state (as in the wireframe).
		const FX = { cursor: 'a-cursor', lh: 'a-lh', ls: 'a-ls', font: 'a-font', links: 'a-links', heads: 'a-heads', motion: 'a-motion', noimg: 'a-noimg', bold: 'a-bold', align: 'a-align', sat: 'a-sat', mask: 'a-mask', dyslexia: 'a-font' };
		const cards = [ ...aPanel.querySelectorAll( '.a11y-card' ) ];
		const save = () => store.set( 'ncpd-tools', JSON.stringify( cards.filter( ( c ) => c.getAttribute( 'aria-pressed' ) === 'true' ).map( ( c ) => c.dataset.a11y ) ) );
		const setTool = ( c, on ) => {
			c.setAttribute( 'aria-pressed', on );
			const k = c.dataset.a11y;
			if ( k === 'size' ) { setSize( on ? 3 : 1 ); return; }
			if ( FX[ k ] ) {
				const stillOn = cards.some( ( x ) => x.getAttribute( 'aria-pressed' ) === 'true' && FX[ x.dataset.a11y ] === FX[ k ] );
				root.classList.toggle( FX[ k ], stillOn );
			}
		};
		let saved = [];
		try { saved = JSON.parse( store.get( 'ncpd-tools' ) || '[]' ); } catch ( e ) {}
		cards.forEach( ( c ) => { if ( saved.includes( c.dataset.a11y ) ) c.setAttribute( 'aria-pressed', 'true' ); } );
		cards.forEach( ( c ) => c.addEventListener( 'click', () => { setTool( c, c.getAttribute( 'aria-pressed' ) !== 'true' ); save(); } ) );
		document.addEventListener( 'mousemove', ( e ) => { if ( root.classList.contains( 'a-mask' ) ) root.style.setProperty( '--my', e.clientY + 'px' ); } );
		const PRE = { lowvision: [ 'size', 'cursor', 'links', 'bold' ], dyslexia: [ 'font', 'lh', 'ls' ], motion: [ 'motion', 'sat' ], focus: [ 'motion', 'mask', 'heads' ] };
		const resetAll = () => { cards.forEach( ( c ) => setTool( c, false ) ); setSize( 1 ); save(); };
		$( 'a11yReset' ).addEventListener( 'click', resetAll );
		aPanel.querySelectorAll( '[data-preset]' ).forEach( ( b ) => b.addEventListener( 'click', () => {
			resetAll();
			PRE[ b.dataset.preset ].forEach( ( k ) => setTool( aPanel.querySelector( '[data-a11y="' + k + '"]' ), true ) );
			save();
		} ) );
	}

	/* Chat assistant (canned replies until it is connected to a knowledge base) */
	const cBtn = $( 'chatBtn' ), cWin = $( 'chatWin' ), cLog = $( 'chatLog' ), cIn = $( 'chatInput' );
	if ( cBtn && cWin ) {
		let REPLY = {};
		try { REPLY = JSON.parse( $( 'chatReplies' ).textContent ); } catch ( e ) {}
		const openC = ( o ) => { cWin.hidden = ! o; cBtn.setAttribute( 'aria-expanded', o ); if ( o ) cIn.focus(); };
		cBtn.addEventListener( 'click', () => openC( cWin.hidden ) );
		$( 'chatClose' ).addEventListener( 'click', () => { openC( false ); cBtn.focus(); } );
		cWin.addEventListener( 'keydown', ( e ) => { if ( e.key === 'Escape' ) { openC( false ); cBtn.focus(); } } );
		const addMsg = ( html, who ) => {
			const d = document.createElement( 'div' );
			d.className = 'msg ' + who;
			if ( who === 'user' ) d.textContent = html; else d.innerHTML = html; // bot replies are server-rendered, escaped HTML
			cLog.appendChild( d );
			cLog.scrollTop = cLog.scrollHeight;
		};
		const ask = ( text, key ) => { $( 'chatSuggest' ).open = false; addMsg( text, 'user' ); setTimeout( () => addMsg( REPLY[ key ] || REPLY.other, 'bot' ), 400 ); };
		cWin.querySelectorAll( '.chat-q' ).forEach( ( b ) => b.addEventListener( 'click', () => ask( b.textContent, b.dataset.q ) ) );
		$( 'chatForm' ).addEventListener( 'submit', ( e ) => { e.preventDefault(); const t = cIn.value.trim(); if ( ! t ) return; cIn.value = ''; ask( t, 'other' ); } );
		cIn.addEventListener( 'keydown', ( e ) => { if ( e.key === 'Enter' && ! e.shiftKey ) { e.preventDefault(); $( 'chatForm' ).requestSubmit(); } } );
	}
} )();
