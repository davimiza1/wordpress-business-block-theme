( function () {
	'use strict';

	const button = document.querySelector( '.menu-toggle' );
	const menu = document.querySelector( '.primary-navigation' );

	if ( ! button || ! menu ) {
		return;
	}

	button.addEventListener( 'click', function () {
		const open = button.getAttribute( 'aria-expanded' ) === 'true';
		button.setAttribute( 'aria-expanded', String( ! open ) );
		menu.classList.toggle( 'is-open', ! open );
	} );

	document.addEventListener( 'keyup', function ( event ) {
		if ( event.key === 'Escape' ) {
			button.setAttribute( 'aria-expanded', 'false' );
			menu.classList.remove( 'is-open' );
			button.focus();
		}
	} );
}() );

