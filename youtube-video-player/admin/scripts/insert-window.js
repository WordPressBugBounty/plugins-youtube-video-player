/**
 * "Add Youtube Video" window of the classic editor.
 *
 * The window content is loaded with AJAX into a ThickBox window, so the events are delegated
 * to the document. Data comes from wp_localize_script() as wpdevartYoutubeInsert.
 */
( function ( $, data ) {
	'use strict';

	data = data || {};

	/**
	 * Removes the characters that would break the shortcode.
	 *
	 * @param {string} value Value.
	 * @return {string} Cleaned value.
	 */
	function cleanShortcodeValue( value ) {
		return String( value || '' ).replace( /[\[\]"<>]/g, '' ).trim();
	}

	function initWindow() {
		var $slider = $( '.wpdevart-youtube-insert-window #youtube_embed_initial_volume_div' );
		if ( $.fn.slider && $slider.length && ! $slider.hasClass( 'ui-slider' ) ) {
			$slider.slider( {
				range: 'min',
				value: parseInt( $slider.attr( 'data-volume' ), 10 ) || 100,
				min: 0,
				max: 100,
				slide: function () {
					return false;
				}
			} );
		}
	}

	$( document ).ajaxComplete( function ( event, xhr, settings ) {
		if ( settings && settings.url && -1 !== settings.url.indexOf( 'action=youtube_embed_window_manager' ) ) {
			initWindow();
		}
	} );

	$( document ).on( 'mousedown', '.wpdevart-youtube-insert-window .wpdevart-youtube-pro-feature, .wpdevart-youtube-insert-window .ui-slider-handle', function () {
		window.alert( data.proMessage );
		return false;
	} );

	$( document ).on( 'click', '.wpdevart-youtube-insert-window #youtube_embed_insert_button', function () {
		var videoId = cleanShortcodeValue( $( '#youtube_embed_video' ).val() );
		var shortcode;

		if ( ! videoId ) {
			window.alert( data.enterIdAlert );
			return;
		}
		shortcode = '[wpdevart_youtube caption="' + cleanShortcodeValue( $( '#youtube_embed_caption' ).val() ) + '" align="' + cleanShortcodeValue( $( '#youtube_embed_align' ).val() ) + '"]' + videoId + '[/wpdevart_youtube]';
		window.send_to_editor( shortcode );
		window.tb_remove();
	} );

	$( document ).on( 'click', '.wpdevart-youtube-insert-window #youtube_embed_close_button', function () {
		window.tb_remove();
	} );
}( jQuery, window.wpdevartYoutubeInsert ) );
