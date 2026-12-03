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

/**
 * Before and after slider: the range input drives the split position.
 */
( function () {
	document.querySelectorAll( '[data-tm-ba]' ).forEach( function ( figure ) {
		var range = figure.querySelector( '.tm-ba__range' );
		if ( ! range ) {
			return;
		}
		var update = function () {
			figure.style.setProperty( '--tm-ba-pos', range.value + '%' );
		};
		range.addEventListener( 'input', update );
		update();
	} );
} )();

/**
 * Project gallery lightbox. Links open the full image without JavaScript.
 */
( function () {
	var links = Array.prototype.slice.call( document.querySelectorAll( '[data-tm-gallery] [data-tm-lightbox]' ) );
	if ( ! links.length || typeof HTMLDialogElement !== 'function' ) {
		return;
	}

	var arrow = '<svg class="tm-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true" focusable="false"><path d="M4 12h16"/><path d="m14 6 6 6-6 6"/></svg>';
	var cross = '<svg class="tm-icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true" focusable="false"><path d="M5 5l14 14M19 5 5 19"/></svg>';

	var dialog = document.createElement( 'dialog' );
	dialog.className = 'tm-lightbox';
	dialog.setAttribute( 'aria-label', 'Photo viewer' );
	dialog.innerHTML =
		'<div class="tm-lightbox__stage">' +
		'<img class="tm-lightbox__img" alt="">' +
		'<p class="tm-lightbox__caption"></p>' +
		'</div>' +
		'<p class="tm-lightbox__count" aria-live="polite"></p>' +
		'<button type="button" class="tm-lightbox__btn tm-lightbox__btn--prev" aria-label="Previous photo">' + arrow + '</button>' +
		'<button type="button" class="tm-lightbox__btn tm-lightbox__btn--next" aria-label="Next photo">' + arrow + '</button>' +
		'<button type="button" class="tm-lightbox__btn tm-lightbox__btn--close" aria-label="Close">' + cross + '</button>';
	document.body.appendChild( dialog );

	var img = dialog.querySelector( '.tm-lightbox__img' );
	var caption = dialog.querySelector( '.tm-lightbox__caption' );
	var count = dialog.querySelector( '.tm-lightbox__count' );
	var prev = dialog.querySelector( '.tm-lightbox__btn--prev' );
	var next = dialog.querySelector( '.tm-lightbox__btn--next' );
	var index = 0;
	var opener = null;

	prev.hidden = next.hidden = links.length < 2;

	function show( i ) {
		index = ( i + links.length ) % links.length;
		var link = links[ index ];
		var thumb = link.querySelector( 'img' );
		img.src = link.getAttribute( 'data-src' ) || link.href;
		img.alt = thumb ? thumb.alt : '';
		caption.textContent = link.getAttribute( 'data-caption' ) || '';
		count.textContent = links.length > 1 ? ( index + 1 ) + ' / ' + links.length : '';
		// Warm the cache for the next photo.
		if ( links.length > 1 ) {
			var after = links[ ( index + 1 ) % links.length ];
			new Image().src = after.getAttribute( 'data-src' ) || after.href;
		}
	}

	links.forEach( function ( link, i ) {
		link.addEventListener( 'click', function ( e ) {
			e.preventDefault();
			opener = link;
			show( i );
			dialog.showModal();
			document.documentElement.style.overflow = 'hidden';
		} );
	} );

	prev.addEventListener( 'click', function () {
		show( index - 1 );
	} );
	next.addEventListener( 'click', function () {
		show( index + 1 );
	} );
	dialog.querySelector( '.tm-lightbox__btn--close' ).addEventListener( 'click', function () {
		dialog.close();
	} );

	// Click outside the photo closes.
	dialog.addEventListener( 'click', function ( e ) {
		if ( e.target === dialog || e.target.classList.contains( 'tm-lightbox__stage' ) ) {
			dialog.close();
		}
	} );

	dialog.addEventListener( 'keydown', function ( e ) {
		if ( e.key === 'ArrowLeft' ) {
			show( index - 1 );
		} else if ( e.key === 'ArrowRight' ) {
			show( index + 1 );
		}
	} );

	// Swipe on touch screens.
	var startX = null;
	dialog.addEventListener( 'touchstart', function ( e ) {
		startX = e.touches[ 0 ].clientX;
	}, { passive: true } );
	dialog.addEventListener( 'touchend', function ( e ) {
		if ( startX === null ) {
			return;
		}
		var dx = e.changedTouches[ 0 ].clientX - startX;
		startX = null;
		if ( Math.abs( dx ) > 50 && links.length > 1 ) {
			show( index + ( dx < 0 ? 1 : -1 ) );
		}
	}, { passive: true } );

	dialog.addEventListener( 'close', function () {
		document.documentElement.style.overflow = '';
		img.removeAttribute( 'src' );
		if ( opener ) {
			opener.focus();
		}
	} );
} )();

/**
 * Contact form: move focus to the thank-you or error message after a submit,
 * so screen readers announce it.
 */
( function () {
	var notice = document.querySelector( '[data-tm-focus]' );
	if ( ! notice ) {
		return;
	}
	// Wait for load: the browser's own jump to #enquiry would otherwise reset
	// focus. Scroll there ourselves too, as not every browser does after a POST.
	window.addEventListener( 'load', function () {
		var box = notice.closest( '#enquiry' ) || notice;
		box.scrollIntoView( { block: 'start' } );
		notice.focus( { preventScroll: true } );
	} );
} )();

/**
 * Blog posts: "Copy link" share button.
 */
( function () {
	document.querySelectorAll( '[data-tm-copy]' ).forEach( function ( button ) {
		var status = button.parentNode.querySelector( '.tm-share__status' );
		var timer;
		button.addEventListener( 'click', function () {
			var url = button.getAttribute( 'data-tm-copy' );
			var done = function () {
				if ( status ) {
					status.textContent = button.getAttribute( 'data-copied' );
					clearTimeout( timer );
					timer = setTimeout( function () {
						status.textContent = '';
					}, 2000 );
				}
			};
			if ( navigator.clipboard && window.isSecureContext ) {
				navigator.clipboard.writeText( url ).then( done );
			} else {
				window.prompt( '', url );
			}
		} );
	} );
} )();
