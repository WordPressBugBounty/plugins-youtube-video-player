<?php
/**
 * "Widget Defaults" page.
 *
 * @package youtube-video-player
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once plugin_dir_path( __FILE__ ) . 'settings_page.php';

/**
 * Default player settings for new YouTube Embed widgets.
 */
class Wpdevart_Youtube_Widget_Default extends Wpdevart_Youtube_Settings_Page {

	/**
	 * Option name prefix.
	 *
	 * @return string
	 */
	protected function prefix() {
		return 'youtube_embed_widget_';
	}

	/**
	 * AJAX action.
	 *
	 * @return string
	 */
	protected function ajax_action() {
		return 'youtube_embed_widget_save_in_db';
	}

	/**
	 * Nonce action and field name.
	 *
	 * @return string
	 */
	protected function nonce_name() {
		return 'youtube_embed_widget_content_default_save_nonce';
	}

	/**
	 * Page heading.
	 *
	 * @return string
	 */
	protected function heading() {
		return 'YouTube Embed widget default settings';
	}

	/**
	 * Saved fields.
	 *
	 * @return array
	 */
	protected function fields() {
		return array(
			'width'                   => array( 'dimension', '640' ),
			'height'                  => array( 'dimension', '360' ),
			'align'                   => array( array( 'left', 'center', 'right' ), 'left' ),
			'caption'                 => array( 'text', '' ),
			'autoplay'                => array( 'bool', '0' ),
			'loop_video'              => array( 'bool', '0' ),
			'enable_fullscreen'       => array( 'bool', '1' ),
			'show_realted'            => array( 'bool', '1' ),
			'show_popup'              => array( 'bool', '0' ),
			'show_youtube_icon'       => array( 'bool', '1' ),
			'show_annotations'        => array( 'bool', '1' ),
			'show_progress_bar_color' => array( array( 'red', 'white' ), 'red' ),
			'autohide_parameters'     => array( 'bool', '1' ),
			'set_initial_volume'      => array( 'bool', '' ),
			'initial_volume'          => array( 'volume', '70' ),
			'disable_keyboard'        => array( 'bool', '0' ),
		);
	}

	/**
	 * Prints the form rows.
	 *
	 * @param array $s Saved settings.
	 */
	protected function render_rows( $s ) {
		$yes_no = array(
			'1' => 'Yes',
			'0' => 'No',
		);
		$this->text_row( 'width', 'Width', 'Type the YouTube Player width', $s['width'], '(px)' );
		$this->text_row( 'height', 'Height', 'Type the YouTube Player height', $s['height'], '(px)' );
		$this->align_row( 'Position:', 'Select the YouTube Player position', $s['align'] );
		$this->text_row( 'caption', 'Caption:', 'Type the YouTube Player caption', $s['caption'] );
		$this->radio_row( 'autoplay', 'Autoplay', 'Enable this option if you want the YouTube videos to start playing automatically', $s['autoplay'], $yes_no );
		$this->locked_theme_row( 'YouTube Player Theme', 'Select the YouTube Player Theme' );
		$this->radio_row( 'loop_video', 'Loop video', 'Enable this option to repeat YouTube videos', $s['loop_video'], $yes_no );
		$this->radio_row( 'enable_fullscreen', 'Show Full screen button', 'Enable this option if you need to display the full-screen button on the YouTube video player', $s['enable_fullscreen'], array( '1' => 'Show', '0' => 'Hide' ) );
		$this->radio_row( 'show_realted', 'Show related videos', 'Set this option if you want to display Related Videos after the YouTube video ends.', $s['show_realted'], array( '1' => 'Show', '0' => 'Hide' ), true, 'youtube_embed_show_popup_radio', 'youtube_embed_widget_show_realted_radios' );
		$this->radio_row( 'show_popup', 'Show video in a popup', 'Set this option if you want to display YouTube videos in a popup', $s['show_popup'], $yes_no, true, null, 'youtube_embed_widget_show_in_popup_radios' );
		$this->radio_row( 'show_youtube_icon', 'Show YouTube icon', 'Set this option if you need to display the YouTube icon', $s['show_youtube_icon'], $yes_no );
		$this->radio_row( 'show_annotations', 'Show annotations', 'Set this option if you need to display the annotations in YouTube videos', $s['show_annotations'], $yes_no );
		$this->radio_row( 'show_progress_bar_color', 'Progress bar color', 'Set the color of the YouTube player progress bar', $s['show_progress_bar_color'], array( 'red' => 'Red', 'white' => 'White' ) );
		$this->radio_row( 'autohide_parameters', 'Auto-hide parameters', 'Set this option if you need to automatically hide the parameters', $s['autohide_parameters'], $yes_no );
		$this->volume_row( 'Player Initial Volume', 'Set the initial volume level for the YouTube player', $s['set_initial_volume'], $s['initial_volume'] );
		$this->radio_row( 'disable_keyboard', 'Disable player keyboard', 'Set this option if you need to enable/disable keyboard for the YouTube player', $s['disable_keyboard'], array( '1' => 'Disable', '0' => 'Enable' ) );
	}
}
