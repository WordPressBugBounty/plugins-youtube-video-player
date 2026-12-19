/**
 * YouTube Embed widget form (Widgets screen and Customizer): volume slider and Pro feature notices.
 *
 * Data comes from wp_localize_script() as wpdevartYoutubeWidget.
 */
( function ( $, data ) {
	'use strict';

	data = data || {};

	function initSliders( context ) {
		if ( ! $.fn.slider ) {
			return;
		}
		$( context ).find( '.wpdevart-youtube-widget-form .slider_parametrs' ).each( function () {
			var $slider = $( this );
			if ( $slider.hasClass( 'ui-slider' ) ) {
				return;
			}
			$slider.slider( {
				range: 'min',
				value: parseInt( $slider.attr( 'data-volume' ), 10 ) || 100,
				min: 0,
				max: 100,
				slide: function () {
					return false;
				}
			} );
		} );
	}

	$( document ).on( 'mousedown', '.wpdevart-youtube-widget-form .wpdevart-youtube-pro-feature, .wpdevart-youtube-widget-form .ui-slider-handle', function () {
		window.alert( data.proMessage );
		return false;
	} );

	$( document ).on( 'widget-added widget-updated', function ( event, $widget ) {
		initSliders( $widget || document );
	} );

	$( function () {
		initSliders( document );
	} );
}( jQuery, window.wpdevartYoutubeWidget ) );
