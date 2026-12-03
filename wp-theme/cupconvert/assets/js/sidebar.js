/**
 * Mobile sidebar drawer: opens/closes the app-like left sidebar on small
 * screens. On desktop the sidebar is always visible (CSS handles that;
 * this script only matters below the layout breakpoint).
 */
(function () {
	'use strict';

	document.addEventListener( 'DOMContentLoaded', function () {
		var sidebar = document.getElementById( 'cc-sidebar' );
		var openBtn = document.getElementById( 'cc-sidebar-open' );
		var closeBtn = document.getElementById( 'cc-sidebar-close' );
		var overlay = document.getElementById( 'cc-sidebar-overlay' );

		if ( ! sidebar || ! openBtn ) return;

		function openDrawer() {
			sidebar.classList.add( 'is-open' );
			document.body.classList.add( 'cc-drawer-open' );
			openBtn.setAttribute( 'aria-expanded', 'true' );
		}
		function closeDrawer() {
			sidebar.classList.remove( 'is-open' );
			document.body.classList.remove( 'cc-drawer-open' );
			openBtn.setAttribute( 'aria-expanded', 'false' );
		}

		openBtn.addEventListener( 'click', openDrawer );
		if ( closeBtn ) closeBtn.addEventListener( 'click', closeDrawer );
		if ( overlay ) overlay.addEventListener( 'click', closeDrawer );

		// Close the drawer after navigating to a sidebar link (mobile only;
		// harmless no-op on desktop since the drawer classes aren't active there).
		sidebar.querySelectorAll( 'a, button[data-ingredient]' ).forEach( function ( el ) {
			el.addEventListener( 'click', closeDrawer );
		} );

		document.addEventListener( 'keydown', function ( e ) {
			if ( e.key === 'Escape' ) closeDrawer();
		} );
	} );
})();
