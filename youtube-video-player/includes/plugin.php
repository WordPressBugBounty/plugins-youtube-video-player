<?php
/**
 * Main plugin class.
 *
 * @package youtube-video-player
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Loads the front-end, the widget and the admin part of the plugin.
 */
class Wpdevart_Youtube_Plugin {

	const SUPPORT_URL = 'https://wordpress.org/support/plugin/youtube-video-player';

	const PRO_URL = 'https://wpdevart.com/wordpress-youtube-embed-plugin/';

	/**
	 * Plugin URL with a trailing slash.
	 *
	 * @var string
	 */
	private $plugin_url;

	/**
	 * Plugin path with a trailing slash.
	 *
	 * @var string
	 */
	private $plugin_path;

	/**
	 * Constructor.
	 */
	public function __construct() {
		$this->plugin_url  = plugin_dir_url( WPDEVART_YOUTUBE_FILE );
		$this->plugin_path = plugin_dir_path( WPDEVART_YOUTUBE_FILE );

		add_action( 'init', array( $this, 'register_front_end_assets' ) );
		add_filter( 'plugin_action_links_' . plugin_basename( WPDEVART_YOUTUBE_FILE ), array( $this, 'plugin_action_links' ) );

		require_once $this->plugin_path . 'front_end/front_end.php';
		require_once $this->plugin_path . 'front_end/front_end_widget.php';
		new Wpdevart_Youtube_Front_End();
		add_action( 'widgets_init', array( $this, 'register_widget' ) );

		require_once $this->plugin_path . 'admin/gutenberg/gutenberg.php';
		new Wpdevart_Youtube_Gutenberg( $this->plugin_url );

		if ( is_admin() ) {
			require_once $this->plugin_path . 'admin/admin_menu.php';
			new Wpdevart_Youtube_Admin_Menu( $this->plugin_url, $this->plugin_path );
		}
	}

	/**
	 * Registers the front-end script. It is enqueued only on pages that show a video with a custom volume.
	 */
	public function register_front_end_assets() {
		wp_register_script( 'youtube_front_end_api_js', $this->plugin_url . 'front_end/scripts/youtube_embed_front_end.js', array( 'jquery' ), WPDEVART_YOUTUBE_VERSION, true );
		// YouTube IFrame Player API, used to set the initial player volume.
		wp_register_script( 'youtube_api_js', 'https://www.youtube.com/iframe_api', array( 'youtube_front_end_api_js' ), WPDEVART_YOUTUBE_VERSION, true );
	}

	/**
	 * Registers the widget.
	 */
	public function register_widget() {
		register_widget( 'Wpdevart_Youtube_Embed_Widget' );
	}

	/**
	 * Adds the "Upgrade to Pro" link on the Plugins screen.
	 *
	 * @param array $links Action links.
	 * @return array
	 */
	public function plugin_action_links( $links ) {
		$upgrade_link = '<a target="_blank" style="color: #7052fb; font-weight: bold; font-size: 13px;" href="' . esc_url( self::PRO_URL ) . '">' . esc_html__( 'Upgrade to Pro', 'youtube-video-player' ) . '</a>';
		array_unshift( $links, $upgrade_link );
		return $links;
	}
}
