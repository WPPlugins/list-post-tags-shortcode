( function () {
	'use strict';

	var tabs = document.querySelectorAll( '.wlpt-tabs .wlpt-tab' );
	var panels = document.querySelectorAll( '.wlpt-tab-content' );

	if ( ! tabs.length ) {
		return;
	}

	function activate( tab ) {
		var targetId = tab.getAttribute( 'data-target' );

		tabs.forEach( function ( item ) {
			var isActive = item === tab;
			item.classList.toggle( 'active', isActive );
			item.setAttribute( 'aria-selected', isActive ? 'true' : 'false' );
		} );

		panels.forEach( function ( panel ) {
			panel.classList.toggle( 'active', panel.id === targetId );
		} );
	}

	tabs.forEach( function ( tab ) {
		tab.addEventListener( 'click', function ( event ) {
			event.preventDefault();
			activate( tab );
		} );
	} );
}() );
