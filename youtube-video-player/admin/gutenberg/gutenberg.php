<?php
/**
 * Block editor integration.
 *
 * @package youtube-video-player
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Registers the "WpDevArt YouTube" block. The block saves a [wpdevart_youtube] shortcode.
 */
class Wpdevart_Youtube_Gutenberg {

	/**
	 * Plugin URL with a trailing slash.
	 *
	 * @var string
	 */
	private $plugin_url;

	/**
	 * Constructor.
	 *
	 * @param string $plugin_url Plugin URL with a trailing slash.
	 */
	public function __construct( $plugin_url ) {
		$this->plugin_url = $plugin_url;
		add_action( 'init', array( $this, 'register_block' ) );
	}

	/**
	 * Registers the block, its script and its style.
	 */
	public function register_block() {
		if ( ! function_exists( 'register_block_type' ) ) {
			return;
		}
		$editor_package = wp_script_is( 'wp-block-editor', 'registered' ) ? 'wp-block-editor' : 'wp-editor';
		wp_register_script( 'wpda_youtube_gutenberg_js', $this->plugin_url . 'admin/gutenberg/block.js', array( 'wp-element', 'wp-blocks', 'wp-i18n', $editor_package, 'wp-components', 'underscore' ), WPDEVART_YOUTUBE_VERSION, false );
		wp_register_style( 'wpda_youtube_gutenberg_css', $this->plugin_url . 'admin/gutenberg/style.css', array(), WPDEVART_YOUTUBE_VERSION );

		register_block_type(
			'wpdevart-youtube/youtube',
			array(
				'style'         => 'wpda_youtube_gutenberg_css',
				'editor_script' => 'wpda_youtube_gutenberg_js',
			)
		);

		$data = array(
			'default_parametrs' => $this->default_parameters(),
			'other_data'        => array(
				'icon_src'     => $this->plugin_url . 'admin/images/icon.svg',
				'content_icon' => $this->plugin_url . 'admin/images/icon-youtsube.png',
			),
		);
		wp_add_inline_script( 'wpda_youtube_gutenberg_js', 'var wpda_youtube_gutenberg = ' . wp_json_encode( $data, JSON_HEX_TAG | JSON_HEX_AMP ) . ';', 'before' );
	}

	/**
	 * Default values of a new block (the saved "Post/Page Defaults").
	 *
	 * @return array
	 */
	private function default_parameters() {
		$settings = Wpdevart_Youtube_Helper::get_saved_settings(
			array(
				'youtube_embed_width'                   => '640',
				'youtube_embed_height'                  => '385',
				'youtube_embed_align'                   => 'left',
				'youtube_embed_caption'                 => '',
				'youtube_embed_autoplay'                => '0',
				'youtube_embed_theme'                   => 'dark',
				'youtube_embed_loop_video'              => '0',
				'youtube_embed_enable_fullscreen'       => '1',
				'youtube_embed_show_related'            => '1',
				'youtube_embed_show_popup'              => '0',
				'youtube_embed_thumb_popup_width'       => '213',
				'youtube_embed_thumb_popup_height'      => '128',
				'youtube_embed_show_youtube_icon'       => '1',
				'youtube_embed_show_annotations'        => '1',
				'youtube_embed_show_progress_bar_color' => 'red',
				'youtube_embed_autohide_parameters'     => '1',
				'youtube_embed_set_initial_volume'      => '',
				'youtube_embed_initial_volume'          => '100',
				'youtube_embed_disable_keyboard'        => '0',
			)
		);
		foreach ( $settings as $key => $value ) {
			$settings[ $key ] = is_scalar( $value ) ? esc_html( (string) $value ) : '';
		}
		return $settings;
	}
}
