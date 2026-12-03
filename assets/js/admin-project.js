/**
 * Project edit screen: gallery picker (add, reorder, remove) and the
 * before/after photo pickers. Uses the WordPress media library.
 */
( function ( $ ) {
	var l10n = window.tm365Project || {};

	/* Gallery ------------------------------------------------------------ */

	var $box = $( '.tm365-photos' );
	if ( ! $box.length ) {
		return;
	}
	var $input = $box.find( '.tm365-gallery-input' );
	var $list = $box.find( '.tm365-gallery-list' );
	var galleryFrame;

	function syncGallery() {
		var ids = $list.children( 'li' ).map( function () {
			return $( this ).data( 'id' );
		} ).get();
		$input.val( ids.join( ',' ) );
	}

	function thumbUrl( attachment ) {
		var sizes = attachment.sizes || {};
		return ( sizes.thumbnail || sizes.medium || sizes.full || {} ).url || attachment.url;
	}

	$list.sortable( {
		items: '> li',
		tolerance: 'pointer',
		update: syncGallery,
	} );

	$list.on( 'click', '.tm365-gallery-remove', function () {
		$( this ).closest( 'li' ).remove();
		syncGallery();
	} );

	$box.on( 'click', '.tm365-gallery-add', function ( e ) {
		e.preventDefault();
		if ( ! galleryFrame ) {
			galleryFrame = wp.media( {
				title: l10n.galleryTitle,
				button: { text: l10n.galleryButton },
				library: { type: 'image' },
				multiple: 'add',
			} );
			galleryFrame.on( 'select', function () {
				var existing = $input.val() ? $input.val().split( ',' ) : [];
				galleryFrame.state().get( 'selection' ).each( function ( model ) {
					var a = model.toJSON();
					if ( existing.indexOf( String( a.id ) ) !== -1 ) {
						return;
					}
					var $li = $( '<li>' ).attr( 'data-id', a.id ).data( 'id', a.id );
					$( '<img>' ).attr( { src: thumbUrl( a ), alt: '' } ).appendTo( $li );
					$( '<button type="button" class="tm365-gallery-remove">' )
						.attr( 'aria-label', l10n.removeLabel )
						.html( '&times;' )
						.appendTo( $li );
					$list.append( $li );
					existing.push( String( a.id ) );
				} );
				syncGallery();
			} );
		}
		galleryFrame.open();
	} );

	/* Before / after ---------------------------------------------------- */

	$box.find( '.tm365-single-image' ).each( function () {
		var $slot = $( this );
		var $field = $slot.find( 'input[type="hidden"]' );
		var $preview = $slot.find( '.tm365-single-image__preview' );
		var $remove = $slot.find( '.tm365-single-image__remove' );
		var frame;

		$slot.on( 'click', '.tm365-single-image__choose', function ( e ) {
			e.preventDefault();
			if ( ! frame ) {
				frame = wp.media( {
					title: $slot.data( 'title' ),
					button: { text: l10n.chooseButton },
					library: { type: 'image' },
					multiple: false,
				} );
				frame.on( 'select', function () {
					var a = frame.state().get( 'selection' ).first().toJSON();
					$field.val( a.id );
					$preview.empty().append( $( '<img>' ).attr( { src: thumbUrl( a ), alt: '' } ) );
					$remove.prop( 'hidden', false );
				} );
			}
			frame.open();
		} );

		$remove.on( 'click', function ( e ) {
			e.preventDefault();
			$field.val( '' );
			$preview.empty();
			$remove.prop( 'hidden', true );
		} );
	} );
} )( jQuery );
