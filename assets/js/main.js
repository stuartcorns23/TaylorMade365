/**
 * Mobile navigation toggle.
 */
( function () {
	var toggle = document.querySelector( '.tm-nav-toggle' );
	if ( ! toggle ) {
		return;
	}
	var header = toggle.closest( '.tm-header' );

	toggle.addEventListener( 'click', function () {
		var open = toggle.getAttribute( 'aria-expanded' ) === 'true';
		toggle.setAttribute( 'aria-expanded', String( ! open ) );
		header.classList.toggle( 'is-nav-open', ! open );
	} );

	document.addEventListener( 'keydown', function ( e ) {
		if ( e.key === 'Escape' && header.classList.contains( 'is-nav-open' ) ) {
			toggle.setAttribute( 'aria-expanded', 'false' );
			header.classList.remove( 'is-nav-open' );
			toggle.focus();
		}
	} );
} )();
