<?php
/**
 * Plugin Name:       Video Embed, Playlist & Popup for YouTube
 * Plugin URI:        https://wpdevart.com/wordpress-youtube-embed-plugin
 * Description:       A convenient tool for adding YouTube videos to your website. Add YouTube videos to posts, pages and widgets.
 * Version:           2.7.0
 * Requires at least: 4.7
 * Requires PHP:      5.6
 * Author:            wpdevart
 * Author URI:        https://wpdevart.com
 * License:           GPLv3
 * License URI:       https://www.gnu.org/licenses/gpl-3.0.html
 * Text Domain:       youtube-video-player
 *
 * @package youtube-video-player
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'WPDEVART_YOUTUBE_VERSION', '2.7.0' );
define( 'WPDEVART_YOUTUBE_FILE', __FILE__ );

/**
 * Whether the premium version (YouTube Embed Pro) is active.
 *
 * Users switch to the premium version by installing it in place of this plugin. Both versions share
 * the same shortcode, block, widget and settings, so only one of them may run at a time.
 *
 * @return bool
 */
function wpdevart_youtube_premium_is_active() {
	// Premium 11.0 and later.
	if ( defined( 'WPDEVART_YOUTUBE_PRO_VERSION' ) ) {
		return true;
	}
	// Premium 10.0 and older declare this class (this plugin no longer does).
	return class_exists( 'wpda_youtube_gutenberg', false );
}

/**
 * Starts the plugin once every active plugin is loaded, so the premium version can be detected
 * whatever the loading order is.
 */
function wpdevart_youtube_init() {
	if ( wpdevart_youtube_premium_is_active() ) {
		add_action( 'admin_notices', 'wpdevart_youtube_premium_notice' );
		return;
	}
	require_once plugin_dir_path( WPDEVART_YOUTUBE_FILE ) . 'includes/helper.php';
	require_once plugin_dir_path( WPDEVART_YOUTUBE_FILE ) . 'includes/plugin.php';
	new Wpdevart_Youtube_Plugin();
}
add_action( 'plugins_loaded', 'wpdevart_youtube_init' );

/**
 * Tells the site administrator that the free version is paused while the premium version is active.
 */
function wpdevart_youtube_premium_notice() {
	if ( ! current_user_can( 'activate_plugins' ) ) {
		return;
	}
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( ! $screen || 'plugins' !== $screen->id ) {
		return;
	}
	echo '<div class="notice notice-info"><p>';
	echo esc_html__( 'YouTube Embed Pro is active, so the free "Video Embed, Playlist & Popup for YouTube" plugin is paused. You can deactivate and delete the free plugin: your settings, shortcodes, blocks and widgets are kept.', 'youtube-video-player' );
	echo '</p></div>';
}
