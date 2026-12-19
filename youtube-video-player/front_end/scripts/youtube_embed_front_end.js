/**
 * Sets the initial volume of the embedded YouTube players (iframes with a data-volume attribute).
 */
( function ( $ ) {
	'use strict';

	var EMBED_URL = /^https:\/\/www\.youtube(?:-nocookie)?\.com\/embed\/[^\s"'<>]+$/;

	function setInitialVolumes() {
		$( 'iframe.youtube_embed_iframe[data-volume]' ).each( function () {
			var iframe = this;
			var volume = parseInt( iframe.getAttribute( 'data-volume' ), 10 );

			if ( iframe.getAttribute( 'data-wpdevart-volume-set' ) || isNaN( volume ) || ! EMBED_URL.test( iframe.getAttribute( 'src' ) || '' ) ) {
				return;
			}
			iframe.setAttribute( 'data-wpdevart-volume-set', '1' );

			var player = new window.YT.Player( iframe, {
				events: {
					onReady: function () {
						player.setVolume( Math.max( 0, Math.min( 100, volume ) ) );
					}
				}
			} );
		} );
	}

	if ( window.YT && window.YT.Player ) {
		// The YouTube API was already loaded by another script.
		$( setInitialVolumes );
	} else {
		var previousCallback = window.onYouTubeIframeAPIReady;
		window.onYouTubeIframeAPIReady = function () {
			if ( 'function' === typeof previousCallback ) {
				previousCallback();
			}
			setInitialVolumes();
		};
	}
}( jQuery ) );
