<?php
/**
 * Admin menu, classic editor button and admin assets.
 *
 * @package youtube-video-player
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

require_once plugin_dir_path( __FILE__ ) . 'content_default.php';
require_once plugin_dir_path( __FILE__ ) . 'widget_default.php';
require_once plugin_dir_path( __FILE__ ) . 'featured_plugins.php';
require_once plugin_dir_path( __FILE__ ) . 'featured_themes.php';
require_once plugin_dir_path( __FILE__ ) . 'hire_expert.php';

/**
 * Creates the admin pages and the "Add Youtube Video" button of the classic editor.
 */
class Wpdevart_Youtube_Admin_Menu {

	const MENU_SLUG = 'YouTube-Embed';

	const PRO_FEATURE_MESSAGE = 'If you want to use this feature upgrade to Pro Version';

	/**
	 * Plugin URL with a trailing slash.
	 *
	 * @var string
	 */
	private $plugin_url;

	/**
	 * "Post/Page Defaults" page.
	 *
	 * @var Wpdevart_Youtube_Content_Default
	 */
	private $content_default;

	/**
	 * "Widget Defaults" page.
	 *
	 * @var Wpdevart_Youtube_Widget_Default
	 */
	private $widget_default;

	/**
	 * "Featured Plugins" page.
	 *
	 * @var Wpdevart_Youtube_Featured_Plugins
	 */
	private $featured_plugins;

	/**
	 * "Featured Themes" page.
	 *
	 * @var Wpdevart_Youtube_Featured_Themes
	 */
	private $featured_themes;

	/**
	 * "Hire an Expert" page.
	 *
	 * @var Wpdevart_Youtube_Hire_Expert
	 */
	private $hire_expert;

	/**
	 * Hook suffixes of the plugin admin pages.
	 *
	 * @var array
	 */
	private $page_hooks = array();

	/**
	 * Constructor.
	 *
	 * @param string $plugin_url  Plugin URL with a trailing slash.
	 * @param string $plugin_path Plugin path with a trailing slash.
	 */
	public function __construct( $plugin_url, $plugin_path ) {
		$this->plugin_url       = $plugin_url;
		$this->content_default  = new Wpdevart_Youtube_Content_Default();
		$this->widget_default   = new Wpdevart_Youtube_Widget_Default();
		$this->featured_plugins = new Wpdevart_Youtube_Featured_Plugins( $plugin_url );
		$this->featured_themes  = new Wpdevart_Youtube_Featured_Themes( $plugin_url );
		$this->hire_expert      = new Wpdevart_Youtube_Hire_Expert( $plugin_url );

		add_action( 'admin_menu', array( $this, 'create_menu' ) );
		add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_admin_assets' ) );
		add_action( 'customize_controls_enqueue_scripts', array( $this, 'enqueue_widget_form_assets' ) );
		add_action( 'media_buttons', array( $this, 'editor_button' ), 20 );
		add_action( 'wp_ajax_youtube_embed_window_manager', array( $this, 'insert_window' ) );
	}

	/**
	 * Creates the admin menu.
	 */
	public function create_menu() {
		$this->page_hooks['content']  = add_menu_page( 'YouTube Embed', 'YouTube Embed', 'manage_options', self::MENU_SLUG, array( $this->content_default, 'controller_page' ), $this->plugin_url . 'admin/images/icon-youtube.png' );
		add_submenu_page( self::MENU_SLUG, 'Post/Page Defaults', 'Post/Page Defaults', 'manage_options', self::MENU_SLUG, array( $this->content_default, 'controller_page' ) );
		$this->page_hooks['widget']   = add_submenu_page( self::MENU_SLUG, 'Widget Defaults', 'Widget Defaults', 'manage_options', 'youtube-plus-widget-default', array( $this->widget_default, 'controller_page' ) );
		$this->page_hooks['featured'] = add_submenu_page( self::MENU_SLUG, 'Featured Plugins', 'Featured Plugins', 'manage_options', 'youtube-plus-featured-plugins', array( $this->featured_plugins, 'controller_page' ) );
		$this->page_hooks['themes']   = add_submenu_page( self::MENU_SLUG, 'Featured Themes', 'Featured Themes', 'manage_options', 'youtube-plus-featured-themes', array( $this->featured_themes, 'controller_page' ) );
		$this->page_hooks['hire']     = add_submenu_page( self::MENU_SLUG, 'Hire an Expert', '<span style="color:#00ff66">Hire an Expert</span>', 'manage_options', 'youtube-plus-hire-expert', array( $this->hire_expert, 'controller_page' ) );
		// A menu slug that is a URL and has no callback is shown as a link to that URL.
		add_submenu_page( self::MENU_SLUG, 'Support or Any Ideas?', '<span style="color:#00ff66">Support or Any Ideas?</span>', 'manage_options', Wpdevart_Youtube_Plugin::SUPPORT_URL );
	}

	/**
	 * Enqueues the admin styles and scripts on the screens that need them.
	 *
	 * @param string $hook_suffix Current admin screen.
	 */
	public function enqueue_admin_assets( $hook_suffix ) {
		$version = WPDEVART_YOUTUBE_VERSION;

		wp_register_style( 'wpdevart-youtube-jquery-ui', $this->plugin_url . 'admin/styles/jquery-ui.css', array(), $version );
		wp_register_style( 'wpdevart-youtube-admin', $this->plugin_url . 'admin/styles/admin_themplate.css', array(), $version );

		if ( isset( $this->page_hooks['content'] ) && $hook_suffix === $this->page_hooks['content'] ) {
			$this->enqueue_settings_page_assets( 'content' );
		} elseif ( isset( $this->page_hooks['widget'] ) && $hook_suffix === $this->page_hooks['widget'] ) {
			$this->enqueue_settings_page_assets( 'widget' );
		} elseif ( isset( $this->page_hooks['featured'] ) && $hook_suffix === $this->page_hooks['featured'] ) {
			wp_enqueue_style( 'wpdevart-youtube-admin' );
			wp_enqueue_style( 'wpdevart-youtube-featured-plugins', $this->plugin_url . 'admin/styles/featured_plugins.css', array(), $version );
		} elseif ( isset( $this->page_hooks['themes'] ) && $hook_suffix === $this->page_hooks['themes'] ) {
			wp_enqueue_style( 'wpdevart-youtube-featured-themes', $this->plugin_url . 'admin/styles/featured_themes.css', array(), $version );
		} elseif ( isset( $this->page_hooks['hire'] ) && $hook_suffix === $this->page_hooks['hire'] ) {
			wp_enqueue_style( 'wpdevart-youtube-hire-expert', $this->plugin_url . 'admin/styles/hire_expert.css', array(), $version );
		} elseif ( in_array( $hook_suffix, array( 'post.php', 'post-new.php' ), true ) && current_user_can( 'edit_posts' ) ) {
			// The "Add Youtube Video" window of the classic editor.
			wp_enqueue_style( 'wpdevart-youtube-jquery-ui' );
			wp_enqueue_style( 'wpdevart-youtube-insert-window', $this->plugin_url . 'admin/styles/insert_window.css', array(), $version );
			wp_enqueue_script( 'wpdevart-youtube-insert-window', $this->plugin_url . 'admin/scripts/insert-window.js', array( 'jquery', 'jquery-ui-slider' ), $version, true );
			wp_localize_script(
				'wpdevart-youtube-insert-window',
				'wpdevartYoutubeInsert',
				array(
					'proMessage'   => self::PRO_FEATURE_MESSAGE,
					'enterIdAlert' => 'enter url please',
				)
			);
		} elseif ( 'widgets.php' === $hook_suffix ) {
			$this->enqueue_widget_form_assets();
		}
	}

	/**
	 * Assets of the "Post/Page Defaults" and "Widget Defaults" pages.
	 *
	 * @param string $page 'content' or 'widget'.
	 */
	private function enqueue_settings_page_assets( $page ) {
		$settings_page = ( 'widget' === $page ) ? $this->widget_default : $this->content_default;

		wp_enqueue_style( 'wpdevart-youtube-jquery-ui' );
		wp_enqueue_style( 'wpdevart-youtube-admin' );
		wp_enqueue_script( 'wpdevart-youtube-settings-page', $this->plugin_url . 'admin/scripts/settings-page.js', array( 'jquery', 'jquery-ui-slider' ), WPDEVART_YOUTUBE_VERSION, true );
		wp_localize_script( 'wpdevart-youtube-settings-page', 'wpdevartYoutubeSettings', $settings_page->script_data() );
	}

	/**
	 * Assets of the widget settings form (Widgets screen and Customizer).
	 */
	public function enqueue_widget_form_assets() {
		wp_enqueue_style( 'wpdevart-youtube-jquery-ui', $this->plugin_url . 'admin/styles/jquery-ui.css', array(), WPDEVART_YOUTUBE_VERSION );
		wp_enqueue_script( 'wpdevart-youtube-widget-form', $this->plugin_url . 'admin/scripts/widget-form.js', array( 'jquery', 'jquery-ui-slider' ), WPDEVART_YOUTUBE_VERSION, true );
		wp_localize_script( 'wpdevart-youtube-widget-form', 'wpdevartYoutubeWidget', array( 'proMessage' => self::PRO_FEATURE_MESSAGE ) );
	}

	/**
	 * Prints the "Add Youtube Video" button above the classic editor.
	 */
	public function editor_button() {
		if ( ! current_user_can( 'edit_posts' ) ) {
			return;
		}
		$window_url = add_query_arg(
			array(
				'action'   => 'youtube_embed_window_manager',
				'_wpnonce' => wp_create_nonce( 'youtube_embed_window_manager' ),
				'width'    => 640,
				'height'   => 750,
			),
			admin_url( 'admin-ajax.php' )
		);
		echo '<a class="button thickbox" title="' . esc_attr__( 'Insert YouTube videos in posts/pages', 'youtube-video-player' ) . '" href="' . esc_url( $window_url ) . '">'
			. '<span class="wp-media-buttons-icon" style="background: url(' . esc_url( $this->plugin_url . 'admin/images/icon-youtube_post.png' ) . '); background-repeat: no-repeat; background-position: left bottom;"></span>'
			. esc_html__( 'Add Youtube Video', 'youtube-video-player' ) . '</a>';
	}

	/**
	 * Prints a "Pro feature" radio group of the insert window.
	 *
	 * @param string $name    Field name.
	 * @param string $current Current value.
	 * @param array  $options Value => label.
	 */
	private function pro_radio_group( $name, $current, $options ) {
		foreach ( $options as $option_value => $label ) {
			echo '<label class="wpdevart-youtube-pro-feature"><input class="wpdevart-youtube-pro-feature" type="radio" name="' . esc_attr( $name . '_radio' ) . '" ' . checked( (string) $current, (string) $option_value, false ) . ' value="' . esc_attr( $option_value ) . '">' . esc_html( $label ) . '</label>';
		}
		echo '<input type="hidden" name="' . esc_attr( $name ) . '" id="' . esc_attr( $name ) . '" value="' . esc_attr( $current ) . '">';
	}

	/**
	 * Prints the first cell of a row of the insert window.
	 *
	 * @param string $title       Title.
	 * @param bool   $pro_feature Whether the field is a Pro feature.
	 */
	private function title_cell( $title, $pro_feature = true ) {
		echo '<td>' . esc_html( $title );
		if ( $pro_feature ) {
			echo '<span class="pro_subtitle_span">' . esc_html__( 'Pro feature!', 'youtube-video-player' ) . '</span>';
		}
		echo '</td>';
	}

	/**
	 * Content of the "Add Youtube Video" window (loaded with AJAX into a ThickBox window of the classic editor).
	 */
	public function insert_window() {
		check_ajax_referer( 'youtube_embed_window_manager' );
		if ( ! current_user_can( 'edit_posts' ) ) {
			wp_die( esc_html__( 'Sorry, you are not allowed to do that.', 'youtube-video-player' ), 403 );
		}

		$settings = Wpdevart_Youtube_Helper::get_saved_settings(
			array(
				'youtube_embed_width'                   => '640',
				'youtube_embed_height'                  => '360',
				'youtube_embed_align'                   => 'left',
				'youtube_embed_caption'                 => '',
				'youtube_embed_autoplay'                => '0',
				'youtube_embed_loop_video'              => '0',
				'youtube_embed_enable_fullscreen'       => '1',
				'youtube_embed_show_popup'              => '0',
				'youtube_embed_show_youtube_icon'       => '1',
				'youtube_embed_show_annotations'        => '0',
				'youtube_embed_show_progress_bar_color' => 'red',
				'youtube_embed_autohide_parameters'     => '1',
				'youtube_embed_set_initial_volume'      => '',
				'youtube_embed_initial_volume'          => '70',
				'youtube_embed_disable_keyboard'        => '0',
			)
		);
		$settings = array_map( array( $this, 'to_string' ), $settings );
		$volume   = ( '' !== $settings['youtube_embed_initial_volume'] && '0' !== $settings['youtube_embed_initial_volume'] ) ? $settings['youtube_embed_initial_volume'] : '100';
		?>
		<div class="wpdevart-youtube-insert-window">
		<a href="<?php echo esc_url( Wpdevart_Youtube_Plugin::PRO_URL ); ?>" target="_blank" style="color: #7052fb; font-weight: bold; font-size: 18px; text-decoration: none;">Upgrade to Pro Version</a>
		<table class="wp-list-table widefat fixed posts youtube_settings_table" style="width: 100%; min-width:320px !important;table-layout: fixed;">
			<tbody>
				<tr>
					<td width="40%">Video Id:</td>
					<td><input type="text" style="width:95%;" name="youtube_embed_video" id="youtube_embed_video" placeholder="9bZkp7q19f0"></td>
				</tr>
				<tr>
					<?php $this->title_cell( 'Playlist Id:' ); ?>
					<td><input class="wpdevart-youtube-pro-feature" type="text" style="width:95%;" name="youtube_embed_playlist" id="youtube_embed_playlist" placeholder="RDQvRhanJ4wlw#t=124"></td>
				</tr>
				<tr>
					<?php $this->title_cell( 'Width:' ); ?>
					<td><input class="wpdevart-youtube-pro-feature" type="text" name="youtube_embed_width" id="youtube_embed_width" value="<?php echo esc_attr( $settings['youtube_embed_width'] ); ?>"><span class="befor_input_small_desc">(px)</span></td>
				</tr>
				<tr>
					<?php $this->title_cell( 'Height:' ); ?>
					<td><input class="wpdevart-youtube-pro-feature" type="text" name="youtube_embed_height" id="youtube_embed_height" value="<?php echo esc_attr( $settings['youtube_embed_height'] ); ?>"><span class="befor_input_small_desc">(px)</span></td>
				</tr>
				<tr>
					<?php $this->title_cell( 'Position:', false ); ?>
					<td>
						<select id="youtube_embed_align">
							<option value="left" <?php selected( $settings['youtube_embed_align'], 'left' ); ?>>Left</option>
							<option value="center" <?php selected( $settings['youtube_embed_align'], 'center' ); ?>>Center</option>
							<option value="right" <?php selected( $settings['youtube_embed_align'], 'right' ); ?>>Right</option>
						</select>
					</td>
				</tr>
				<tr>
					<?php $this->title_cell( 'Caption:', false ); ?>
					<td><input type="text" name="youtube_embed_caption" id="youtube_embed_caption" value="<?php echo esc_attr( $settings['youtube_embed_caption'] ); ?>"></td>
				</tr>
				<tr>
					<?php $this->title_cell( 'Autoplay:' ); ?>
					<td class="radio_input"><?php $this->pro_radio_group( 'youtube_embed_autoplay', $settings['youtube_embed_autoplay'], array( '1' => 'Yes', '0' => 'No' ) ); ?></td>
				</tr>
				<tr>
					<?php $this->title_cell( 'Player Theme:' ); ?>
					<td>
						<select id="youtube_embed_theme" class="wpdevart-youtube-pro-feature">
							<option value="light">Light</option>
							<option value="dark" selected="selected">Dark</option>
						</select>
					</td>
				</tr>
				<tr>
					<?php $this->title_cell( 'Loop video:' ); ?>
					<td class="radio_input"><?php $this->pro_radio_group( 'youtube_embed_loop_video', $settings['youtube_embed_loop_video'], array( '1' => 'Yes', '0' => 'No' ) ); ?></td>
				</tr>
				<tr>
					<?php $this->title_cell( 'Show Full screen button:' ); ?>
					<td class="radio_input"><?php $this->pro_radio_group( 'youtube_embed_enable_fullscreen', $settings['youtube_embed_enable_fullscreen'], array( '1' => 'Show', '0' => 'Hide' ) ); ?></td>
				</tr>
				<tr>
					<?php $this->title_cell( 'Show related videos:' ); ?>
					<td class="radio_input"><?php $this->pro_radio_group( 'youtube_embed_show_realted', '1', array( '1' => 'Show', '0' => 'Hide' ) ); ?></td>
				</tr>
				<tr>
					<?php $this->title_cell( 'Show video in a popup:' ); ?>
					<td class="radio_input">
						<label class="wpdevart-youtube-pro-feature"><input type="radio" class="youtube_embed_show_in_popup_radios wpdevart-youtube-pro-feature" name="youtube_embed_show_popup_radio" value="1">Yes</label>
						<label class="wpdevart-youtube-pro-feature"><input type="radio" class="youtube_embed_show_in_popup_radios wpdevart-youtube-pro-feature" name="youtube_embed_show_popup_radio" checked="checked" value="0">No</label>
					</td>
				</tr>
				<tr class="popup_settings"<?php echo $settings['youtube_embed_show_popup'] ? '' : ' style="display:none;"'; ?>>
					<?php $this->title_cell( 'Thumbnail width:' ); ?>
					<td><input class="wpdevart-youtube-pro-feature" type="text" name="youtube_embed_thumb_popup_width" id="youtube_embed_thumb_popup_width" value="600"><span class="befor_input_small_desc">(px)</span></td>
				</tr>
				<tr>
					<?php $this->title_cell( 'Show YouTube icon:' ); ?>
					<td class="radio_input"><?php $this->pro_radio_group( 'youtube_embed_show_youtube_icon', $settings['youtube_embed_show_youtube_icon'], array( '1' => 'Yes', '0' => 'No' ) ); ?></td>
				</tr>
				<tr>
					<?php $this->title_cell( 'Show annotations:' ); ?>
					<td class="radio_input"><?php $this->pro_radio_group( 'youtube_embed_show_annotations', $settings['youtube_embed_show_annotations'], array( '1' => 'Yes', '0' => 'No' ) ); ?></td>
				</tr>
				<tr>
					<?php $this->title_cell( 'Progress bar color:' ); ?>
					<td class="radio_input"><?php $this->pro_radio_group( 'youtube_embed_show_progress_bar_color', $settings['youtube_embed_show_progress_bar_color'], array( 'red' => 'Red', 'white' => 'White' ) ); ?></td>
				</tr>
				<tr>
					<?php $this->title_cell( 'Auto hide Parameters:' ); ?>
					<td class="radio_input"><?php $this->pro_radio_group( 'youtube_embed_autohide_parameters', $settings['youtube_embed_autohide_parameters'], array( '1' => 'Yes', '0' => 'No' ) ); ?></td>
				</tr>
				<tr>
					<?php $this->title_cell( 'Initial Volume:' ); ?>
					<td>
						<label class="wpdevart-youtube-pro-feature"><input class="wpdevart-youtube-pro-feature" type="checkbox" name="youtube_embed_set_initial_volume_checkbox" id="youtube_embed_set_initial_volume_checkbox" <?php checked( $settings['youtube_embed_set_initial_volume'], '1' ); ?> value="1">Set initial value</label>
						<div class="div_included_slider youtube_embed_set_initial_volume"<?php echo ( '1' === $settings['youtube_embed_set_initial_volume'] ) ? '' : ' style="display:none;"'; ?>>
							<input type="hidden" name="youtube_embed_initial_volume" id="youtube_embed_initial_volume" class="slider_input" value="<?php echo esc_attr( $settings['youtube_embed_initial_volume'] ); ?>">
							<div class="slider_parametrs wpdevart-youtube-pro-feature" id="youtube_embed_initial_volume_div" data-volume="<?php echo esc_attr( $volume ); ?>"></div>
							<span id="youtube_embed_initial_volume_span" class="slider_span"><?php echo esc_html( $volume . '%' ); ?></span>
						</div>
						<input type="hidden" name="youtube_embed_set_initial_volume" id="youtube_embed_set_initial_volume" value="<?php echo esc_attr( $settings['youtube_embed_set_initial_volume'] ); ?>">
					</td>
				</tr>
				<tr>
					<?php $this->title_cell( 'Disable player keyboard:' ); ?>
					<td class="radio_input"><?php $this->pro_radio_group( 'youtube_embed_disable_keyboard', $settings['youtube_embed_disable_keyboard'], array( '1' => 'Enable', '0' => 'Disable' ) ); ?></td>
				</tr>
			</tbody>
			<tfoot>
				<tr>
					<th colspan="2" width="100%"><button type="button" id="youtube_embed_insert_button" class="save_button button button-primary"><span class="save_button_span">Insert Video</span></button></th>
					<th width="100%"><button type="button" id="youtube_embed_close_button" class="save_button button button-primary" style="float:right">Close</button></th>
				</tr>
			</tfoot>
		</table>
		<br /><br /><span class="error_massage"></span>
		</div>
		<?php
		wp_die();
	}

	/**
	 * Casts a saved option value to a string.
	 *
	 * @param mixed $value Value.
	 * @return string
	 */
	public function to_string( $value ) {
		return is_scalar( $value ) ? (string) $value : '';
	}
}
