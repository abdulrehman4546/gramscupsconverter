/**
 * Persistent light/dark mode toggle.
 * The *initial* flash-prevention happens inline in header.php (runs before
 * paint); this file only wires the click handler once the DOM is ready.
 */
(function () {
	'use strict';

	document.addEventListener( 'DOMContentLoaded', function () {
		var toggle = document.getElementById( 'theme-toggle' );
		if ( ! toggle ) return;

		function syncIcon() {
			var isDark = document.documentElement.getAttribute( 'data-theme' ) === 'dark';
			toggle.textContent = isDark ? '☀️' : '🌙';
		}
		syncIcon();

		toggle.addEventListener( 'click', function () {
			var isDark = document.documentElement.getAttribute( 'data-theme' ) === 'dark';
			var next = isDark ? 'light' : 'dark';

			if ( next === 'light' ) {
				document.documentElement.removeAttribute( 'data-theme' );
			} else {
				document.documentElement.setAttribute( 'data-theme', 'dark' );
			}

			try {
				localStorage.setItem( 'cc-theme', next );
			} catch ( e ) {}

			syncIcon();
		} );
	} );
})();
