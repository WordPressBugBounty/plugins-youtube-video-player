/**
 * "Post/Page Defaults" and "Widget Defaults" pages: volume slider, Pro feature notices and AJAX saving.
 *
 * Data comes from wp_localize_script() as wpdevartYoutubeSettings.
 */
( function ( $, data ) {
	'use strict';

	if ( ! data ) {
		return;
	}

	function byId( id ) {
		return $( document.getElementById( id ) );
	}

	$( function () {
		var prefix = data.prefix;
		var $volumeCheckbox = byId( prefix + 'set_initial_volume_checkbox' );
		var $volumeBox = $( '.' + prefix + 'set_initial_volume' );
		var $volumeInput = byId( prefix + 'initial_volume' );
		var $volumeSlider = byId( prefix + 'initial_volume_div' );
		var $volumeLabel = byId( prefix + 'initial_volume_span' );
		var $saveButton = $( '#save_button_design' );

		$( document ).on( 'mousedown', '.wpdevart-youtube-pro-feature', function () {
			window.alert( data.proMessage );
			return false;
		} );

		$volumeCheckbox.on( 'click', function () {
			if ( $( this ).prop( 'checked' ) ) {
				$volumeBox.show( 'normal' );
			} else {
				$volumeBox.hide( 'normal' );
			}
		} );

		if ( $.fn.slider && $volumeSlider.length ) {
			$volumeSlider.slider( {
				range: 'min',
				value: parseInt( $volumeSlider.attr( 'data-volume' ), 10 ) || 100,
				min: 0,
				max: 100,
				slide: function ( event, ui ) {
					$volumeInput.val( ui.value );
					$volumeLabel.text( ui.value + '%' );
				}
			} );
			$volumeInput.val( $volumeSlider.slider( 'value' ) );
			$volumeLabel.text( $volumeSlider.slider( 'value' ) + '%' );
		}

		function showError( message ) {
			$( '.saving_in_progress' ).css( 'display', 'none' );
			$( '.error_in_saving' ).css( 'display', 'inline-block' );
			$( '.error_massage' ).css( 'display', 'inline-block' ).text( message );
			setTimeout( function () {
				$saveButton.removeClass( 'padding_loading' ).prop( 'disabled', false );
			}, 5000 );
		}

		$saveButton.on( 'click', function () {
			var postData = {
				action: data.action
			};

			$saveButton.addClass( 'padding_loading' ).prop( 'disabled', true );
			$( '.error_in_saving, .error_massage' ).css( 'display', 'none' );
			$( '.saving_in_progress' ).css( 'display', 'inline-block' );

			// Copy the checked radio button of every row to the hidden field of the row.
			$( '.radio_input' ).each( function () {
				$( this ).find( 'input[type=hidden]' ).val( $( this ).find( 'input[type=radio]:checked' ).val() );
			} );
			byId( prefix + 'set_initial_volume' ).val( $volumeCheckbox.prop( 'checked' ) ? '1' : '0' );

			postData[ data.nonceField ] = byId( data.nonceField ).val();
			$.each( data.keys, function ( index, key ) {
				postData[ key ] = byId( key ).val();
			} );

			$.post( data.ajaxUrl, postData ).done( function ( response ) {
				if ( 'sax_normala' === response ) {
					$( '.saving_in_progress' ).css( 'display', 'none' );
					$( '.sucsses_save' ).css( 'display', 'inline-block' );
					setTimeout( function () {
						$( '.sucsses_save' ).css( 'display', 'none' );
						$saveButton.removeClass( 'padding_loading' ).prop( 'disabled', false );
					}, 2500 );
				} else {
					showError( String( response ) );
				}
			} ).fail( function ( xhr ) {
				showError( xhr && xhr.responseText ? String( xhr.responseText ) : 'Error' );
			} );
		} );
	} );
}( jQuery, window.wpdevartYoutubeSettings ) );
