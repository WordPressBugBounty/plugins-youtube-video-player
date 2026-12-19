<?php
/**
 * The [wpdevart_youtube] shortcode.
 *
 * @package youtube-video-player
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Renders the [wpdevart_youtube]VIDEO_ID[/wpdevart_youtube] shortcode.
 */
class Wpdevart_Youtube_Front_End {

	/**
	 * Constructor.
	 */
	public function __construct() {
		add_shortcode( 'wpdevart_youtube', array( $this, 'shortcode' ) );
	}

	/**
	 * Enqueues the script that sets the initial player volume.
	 */
	public static function enqueue_volume_script() {
		wp_enqueue_script( 'youtube_api_js' );
	}

	/**
	 * Shortcode output.
	 *
	 * @param array|string $atts    Shortcode attributes.
	 * @param string       $content Video ID.
	 * @return string
	 */
	public function shortcode( $atts, $content = '' ) {
		$video_id = Wpdevart_Youtube_Helper::sanitize_video_id( $content );
		if ( '' === $video_id ) {
			return '<span style="color:red; font-size:16px">' . esc_html__( 'Set Video Id', 'youtube-video-player' ) . '</span>';
		}

		$defaults = array(
			'width'                   => '640',
			'height'                  => '360',
			'align'                   => 'left',
			'caption'                 => '',
			'autoplay'                => '0',
			'theme'                   => 'dark',
			'loop_video'              => '0',
			'enable_fullscreen'       => '1',
			'show_title'              => '1',
			'show_youtube_icon'       => '1',
			'show_annotations'        => '0',
			'show_progress_bar_color' => 'red',
			'autohide_parameters'     => '1',
			'set_initial_volume'      => '',
			'initial_volume'          => '90',
			'disable_keyboard'        => '0',
		);
		$atts     = Wpdevart_Youtube_Helper::merge_shortcode_atts( $defaults, $atts, 'youtube_embed_' );

		$volume_attribute = '';
		if ( in_array( (string) $atts['set_initial_volume'], array( 'true', '1' ), true ) ) {
			$volume_attribute = ' data-volume="' . esc_attr( (string) intval( $atts['initial_volume'] ) ) . '"';
			self::enqueue_volume_script();
		}
		$fullscreen_attribute = ( '1' === (string) $atts['enable_fullscreen'] ) ? ' allowFullScreen="true"' : '';

		$parameters = array(
			'autoplay'       => intval( $atts['autoplay'] ),
			'theme'          => 'dark',
			'loop'           => intval( $atts['loop_video'] ),
			'fs'             => intval( $atts['enable_fullscreen'] ),
			'showinfo'       => intval( $atts['show_title'] ),
			'modestbranding' => $atts['show_youtube_icon'] ? '0' : '1',
			'iv_load_policy' => $atts['show_annotations'] ? '1' : '3',
			'color'          => ( 'white' === $atts['show_progress_bar_color'] ) ? 'white' : 'red',
			'autohide'       => intval( $atts['autohide_parameters'] ),
			'disablekb'      => intval( $atts['disable_keyboard'] ),
			'enablejsapi'    => '1',
			'version'        => '3',
		);
		$src        = add_query_arg( $parameters, 'https://www.youtube.com/embed/' . $video_id );

		// "text-algn" is kept as in previous versions so the layout of existing pages does not change.
		return '<div style="text-algn:' . esc_attr( Wpdevart_Youtube_Helper::sanitize_align( $atts['align'] ) ) . '">'
			. '<span style="display:inline-block;text-align:center;">'
			. '<iframe allow="autoplay" class="youtube_embed_iframe"' . $volume_attribute . $fullscreen_attribute
			. ' style="width:' . esc_attr( (string) intval( $atts['width'] ) ) . 'px; height:' . esc_attr( (string) intval( $atts['height'] ) ) . 'px"'
			. ' src="' . esc_url( $src ) . '"></iframe>'
			. '</span></div>';
	}
}
