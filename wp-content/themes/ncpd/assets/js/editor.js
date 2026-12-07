/* Editor previews for the server-rendered ncpd/* blocks. No build step. */
( function ( wp ) {
	var el = wp.element.createElement;
	var SSR = wp.serverSideRender;
	var useBlockProps = wp.blockEditor.useBlockProps;
	var names = window.ncpdBlocks || {};

	Object.keys( names ).forEach( function ( name ) {
		var full = 'ncpd/' + name;
		if ( wp.blocks.getBlockType( full ) ) {
			return;
		}
		wp.blocks.registerBlockType( full, {
			apiVersion: 3,
			title: 'NCPD: ' + names[ name ],
			category: 'theme',
			icon: 'layout',
			supports: { html: false },
			edit: function () {
				return el( 'div', useBlockProps(), el( SSR, { block: full } ) );
			},
			save: function () {
				return null;
			},
		} );
	} );
} )( window.wp );
