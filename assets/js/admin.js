/**
 * Elephanta Review Slider – settings page.
 *
 * @package Elephanta\ReviewSlider
 */
( function ( $ ) {
	'use strict';

	$( function () {
		$( '.elrs-color-picker' ).wpColorPicker();

		$( '.elrs-toggle-key' ).on( 'click', function () {
			var $button = $( this );
			var $input = $( '#elrs_api_key' );
			var show = $input.attr( 'type' ) === 'password';

			$input.attr( 'type', show ? 'text' : 'password' );
			$button.attr( 'aria-pressed', show ? 'true' : 'false' ).text( show ? $button.data( 'hide' ) : $button.data( 'show' ) );
		} );

		$( '.elrs-copy' ).on( 'click', function () {
			var $button = $( this );
			var text = String( $button.data( 'copy' ) );
			var label = $button.text();

			function done() {
				$button.text( $button.data( 'copied' ) );
				window.setTimeout( function () {
					$button.text( label );
				}, 1500 );
			}

			if ( navigator.clipboard && window.isSecureContext ) {
				navigator.clipboard.writeText( text ).then( done );
				return;
			}

			var $temp = $( '<textarea>' ).val( text ).appendTo( 'body' );
			$temp[ 0 ].select();
			document.execCommand( 'copy' );
			$temp.remove();
			done();
		} );
	} );
}( jQuery ) );
