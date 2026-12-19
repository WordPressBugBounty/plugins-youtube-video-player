<?php
/**
 * The YouTube Embed widget.
 *
 * @package youtube-video-player
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * YouTube Embed widget. The id_base "youtube_embed_widget" is kept so existing widgets keep working.
 */
class Wpdevart_Youtube_Embed_Widget extends WP_Widget {

	/**
	 * Constructor.
	 */
	public function __construct() {
		parent::__construct(
			'youtube_embed_widget',
			'YouTube Embed',
			array(
				'classname'   => 'youtube_embed_widget',
				'description' => 'YouTube Embed',
			),
			array( 'id_base' => 'youtube_embed_widget' )
		);
	}

	/**
	 * Setting types, used to sanitize the saved values.
	 *
	 * @return array Field name => type.
	 */
	private function field_types() {
		return array(
			'youtube_embed_widget_video'                   => 'video',
			'youtube_embed_widget_playlist'                => 'playlist',
			'youtube_embed_widget_width'                   => 'dimension',
			'youtube_embed_widget_height'                  => 'dimension',
			'youtube_embed_widget_align'                   => array( 'left', 'center', 'right' ),
			'youtube_embed_widget_caption'                 => 'html',
			'youtube_embed_widget_autoplay'                => 'bool',
			'youtube_embed_widget_loop_video'              => 'bool',
			'youtube_embed_widget_enable_fullscreen'       => 'bool',
			'youtube_embed_widget_show_youtube_icon'       => 'bool',
			'youtube_embed_widget_show_annotations'        => 'bool',
			'youtube_embed_widget_show_progress_bar_color' => array( 'red', 'white' ),
			'youtube_embed_widget_autohide_parameters'     => 'bool',
			'youtube_embed_widget_set_initial_volume'      => 'bool',
			'youtube_embed_widget_initial_volume'          => 'volume',
			'youtube_embed_widget_disable_keyboard'        => 'bool',
		);
	}

	/**
	 * Default values of a new widget.
	 *
	 * @return array
	 */
	private function default_values() {
		return array(
			'title'                                        => '',
			'youtube_embed_widget_video'                   => '',
			'youtube_embed_widget_playlist'                => '',
			'youtube_embed_widget_width'                   => '320',
			'youtube_embed_widget_height'                  => '265',
			'youtube_embed_widget_align'                   => 'left',
			'youtube_embed_widget_caption'                 => '',
			'youtube_embed_widget_autoplay'                => '0',
			'youtube_embed_widget_loop_video'              => '0',
			'youtube_embed_widget_enable_fullscreen'       => '1',
			'youtube_embed_widget_show_youtube_icon'       => '1',
			'youtube_embed_widget_show_annotations'        => '0',
			'youtube_embed_widget_show_progress_bar_color' => 'red',
			'youtube_embed_widget_autohide_parameters'     => '1',
			'youtube_embed_widget_set_initial_volume'      => '',
			'youtube_embed_widget_initial_volume'          => '90',
			'youtube_embed_widget_disable_keyboard'        => '0',
		);
	}

	/**
	 * Returns an instance value as a string.
	 *
	 * @param array  $instance Widget instance.
	 * @param string $key      Field name.
	 * @return string
	 */
	private function value( $instance, $key ) {
		return ( isset( $instance[ $key ] ) && is_scalar( $instance[ $key ] ) ) ? (string) $instance[ $key ] : '';
	}

	/**
	 * Widget output.
	 *
	 * @param array $args     Sidebar arguments.
	 * @param array $instance Widget settings.
	 */
	public function widget( $args, $instance ) {
		echo wp_kses_post( $args['before_widget'] );

		$title = apply_filters( 'widget_title', $this->value( $instance, 'title' ), $instance, $this->id_base );
		if ( $title ) {
			echo wp_kses_post( $args['before_title'] ) . esc_html( $title ) . wp_kses_post( $args['after_title'] );
		}

		$video_id = Wpdevart_Youtube_Helper::sanitize_video_id( $this->value( $instance, 'youtube_embed_widget_video' ) );
		if ( '' === $video_id ) {
			echo '<span style="color:red; font-size:16px">' . esc_html__( 'Set Video Id', 'youtube-video-player' ) . '</span>';
			echo wp_kses_post( $args['after_widget'] );
			return;
		}

		$volume = '';
		if ( in_array( $this->value( $instance, 'youtube_embed_widget_set_initial_volume' ), array( 'true', '1' ), true ) ) {
			$volume = (string) intval( $this->value( $instance, 'youtube_embed_widget_initial_volume' ) );
			Wpdevart_Youtube_Front_End::enqueue_volume_script();
		}
		$fullscreen = ( '1' === $this->value( $instance, 'youtube_embed_widget_enable_fullscreen' ) );

		$parameters = array(
			'autoplay'       => intval( $this->value( $instance, 'youtube_embed_widget_autoplay' ) ),
			'theme'          => 'dark',
			'loop'           => intval( $this->value( $instance, 'youtube_embed_widget_loop_video' ) ),
			'fs'             => intval( $this->value( $instance, 'youtube_embed_widget_enable_fullscreen' ) ),
			'modestbranding' => $this->value( $instance, 'youtube_embed_widget_show_youtube_icon' ) ? '0' : '1',
			'iv_load_policy' => $this->value( $instance, 'youtube_embed_widget_show_annotations' ) ? '1' : '3',
			'color'          => ( 'white' === $this->value( $instance, 'youtube_embed_widget_show_progress_bar_color' ) ) ? 'white' : 'red',
			'autohide'       => intval( $this->value( $instance, 'youtube_embed_widget_autohide_parameters' ) ),
			'disablekb'      => intval( $this->value( $instance, 'youtube_embed_widget_disable_keyboard' ) ),
			'enablejsapi'    => '1',
			'version'        => '3',
		);
		$playlist   = Wpdevart_Youtube_Helper::sanitize_playlist_id( $this->value( $instance, 'youtube_embed_widget_playlist' ) );
		if ( '' !== $playlist ) {
			$parameters['list'] = $playlist;
		} elseif ( $this->value( $instance, 'youtube_embed_widget_loop_video' ) ) {
			$parameters['playlist'] = $video_id;
		}
		$src = add_query_arg( $parameters, 'https://www.youtube.com/embed/' . $video_id );

		echo '<div style="text-align:' . esc_attr( Wpdevart_Youtube_Helper::sanitize_align( $this->value( $instance, 'youtube_embed_widget_align' ) ) ) . '">'
			. '<span style="display:inline-block;text-align:center;">'
			. '<iframe class="youtube_embed_iframe"'
			. ( '' !== $volume ? ' data-volume="' . esc_attr( $volume ) . '"' : '' )
			. ( $fullscreen ? ' allowFullScreen="true"' : '' )
			. ' style="width:' . esc_attr( (string) intval( $this->value( $instance, 'youtube_embed_widget_width' ) ) ) . 'px; height:' . esc_attr( (string) intval( $this->value( $instance, 'youtube_embed_widget_height' ) ) ) . 'px"'
			. ' src="' . esc_url( $src ) . '"></iframe>'
			. '<div>' . wp_kses_post( $this->value( $instance, 'youtube_embed_widget_caption' ) ) . '</div>'
			. '</span></div>';

		echo wp_kses_post( $args['after_widget'] );
	}

	/**
	 * Sanitizes the widget settings before they are saved.
	 *
	 * @param array $new_instance New settings.
	 * @param array $old_instance Previous settings.
	 * @return array
	 */
	public function update( $new_instance, $old_instance ) {
		$defaults = $this->default_values();
		$instance = array(
			'title' => sanitize_text_field( $this->value( $new_instance, 'title' ) ),
		);
		foreach ( $this->field_types() as $key => $type ) {
			$value = $this->value( $new_instance, $key );
			switch ( $type ) {
				case 'video':
					$instance[ $key ] = Wpdevart_Youtube_Helper::sanitize_video_id( $value );
					break;
				case 'playlist':
					$instance[ $key ] = Wpdevart_Youtube_Helper::sanitize_playlist_id( $value );
					break;
				case 'html':
					$instance[ $key ] = wp_kses_post( $value );
					break;
				default:
					$instance[ $key ] = Wpdevart_Youtube_Helper::sanitize_setting( sanitize_text_field( $value ), $type, $defaults[ $key ] );
			}
		}
		return $instance;
	}

	/**
	 * Prints a "Pro feature" radio group.
	 *
	 * @param array  $instance Widget settings.
	 * @param string $key      Field name.
	 * @param array  $options  Value => label.
	 */
	private function pro_radio_group( $instance, $key, $options ) {
		foreach ( $options as $option_value => $label ) {
			echo '<label class="wpdevart-youtube-pro-feature"><input class="wpdevart-youtube-pro-feature" type="radio" name="' . esc_attr( $this->get_field_name( $key ) ) . '" ' . checked( $this->value( $instance, $key ), (string) $option_value, false ) . ' value="' . esc_attr( $option_value ) . '">' . esc_html( $label ) . '</label> ';
		}
	}

	/**
	 * Prints a table row with a field title.
	 *
	 * @param string $title       Title.
	 * @param bool   $pro_feature Whether the field is a Pro feature.
	 */
	private function title_row( $title, $pro_feature = true ) {
		echo '<tr><td>' . esc_html( $title );
		if ( $pro_feature ) {
			echo '<span class="pro_subtitle_span">' . esc_html__( 'Pro feature!', 'youtube-video-player' ) . '</span>';
		}
		echo '</td></tr>';
	}

	/**
	 * Widget settings form.
	 *
	 * @param array $instance Widget settings.
	 * @return string
	 */
	public function form( $instance ) {
		// New widgets start with the values saved on the "Widget Defaults" page.
		$defaults = $this->default_values();
		unset( $defaults['title'] );
		$defaults = array_merge( array( 'title' => '' ), Wpdevart_Youtube_Helper::get_saved_settings( $defaults ) );
		$instance = wp_parse_args( (array) $instance, $defaults );
		$volume   = $this->value( $instance, 'youtube_embed_widget_initial_volume' );
		?>
		<p>
			<label for="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>">Title:</label>
			<input class="widefat" id="<?php echo esc_attr( $this->get_field_id( 'title' ) ); ?>" name="<?php echo esc_attr( $this->get_field_name( 'title' ) ); ?>" type="text" value="<?php echo esc_attr( $this->value( $instance, 'title' ) ); ?>" />
		</p>
		<table class="wp-list-table widefat fixed posts youtube_settings_table wpdevart-youtube-widget-form" style="width: 100%; table-layout: fixed;">
			<tbody>
				<?php $this->title_row( 'Video Id:', false ); ?>
				<tr>
					<td>
						<input type="text" style="width:95%;" name="<?php echo esc_attr( $this->get_field_name( 'youtube_embed_widget_video' ) ); ?>" id="<?php echo esc_attr( $this->get_field_id( 'youtube_embed_widget_video' ) ); ?>" placeholder="9bZkp7q19f0" value="<?php echo esc_attr( $this->value( $instance, 'youtube_embed_widget_video' ) ); ?>">
					</td>
				</tr>
				<?php $this->title_row( 'Playlist Id:' ); ?>
				<tr>
					<td>
						<input class="wpdevart-youtube-pro-feature" type="text" style="width:95%;" name="<?php echo esc_attr( $this->get_field_name( 'youtube_embed_widget_playlist' ) ); ?>" id="<?php echo esc_attr( $this->get_field_id( 'youtube_embed_widget_playlist' ) ); ?>" placeholder="RDQvRhanJ4wlw#t=124" value="<?php echo esc_attr( $this->value( $instance, 'youtube_embed_widget_playlist' ) ); ?>">
					</td>
				</tr>
				<?php $this->title_row( 'Width:' ); ?>
				<tr>
					<td>
						<input class="wpdevart-youtube-pro-feature" type="text" name="<?php echo esc_attr( $this->get_field_name( 'youtube_embed_widget_width' ) ); ?>" id="<?php echo esc_attr( $this->get_field_id( 'youtube_embed_widget_width' ) ); ?>" value="<?php echo esc_attr( $this->value( $instance, 'youtube_embed_widget_width' ) ); ?>"><span class="befor_input_small_desc">(px)</span>
					</td>
				</tr>
				<?php $this->title_row( 'Height:' ); ?>
				<tr>
					<td>
						<input class="wpdevart-youtube-pro-feature" type="text" name="<?php echo esc_attr( $this->get_field_name( 'youtube_embed_widget_height' ) ); ?>" id="<?php echo esc_attr( $this->get_field_id( 'youtube_embed_widget_height' ) ); ?>" value="<?php echo esc_attr( $this->value( $instance, 'youtube_embed_widget_height' ) ); ?>"><span class="befor_input_small_desc">(px)</span>
					</td>
				</tr>
				<?php $this->title_row( 'Position:', false ); ?>
				<tr>
					<td>
						<select name="<?php echo esc_attr( $this->get_field_name( 'youtube_embed_widget_align' ) ); ?>" id="<?php echo esc_attr( $this->get_field_id( 'youtube_embed_widget_align' ) ); ?>">
							<option value="left" <?php selected( $this->value( $instance, 'youtube_embed_widget_align' ), 'left' ); ?>>Left</option>
							<option value="center" <?php selected( $this->value( $instance, 'youtube_embed_widget_align' ), 'center' ); ?>>Center</option>
							<option value="right" <?php selected( $this->value( $instance, 'youtube_embed_widget_align' ), 'right' ); ?>>Right</option>
						</select>
					</td>
				</tr>
				<?php $this->title_row( 'Caption:' ); ?>
				<tr>
					<td>
						<input class="wpdevart-youtube-pro-feature" type="text" name="<?php echo esc_attr( $this->get_field_name( 'youtube_embed_widget_caption' ) ); ?>" id="<?php echo esc_attr( $this->get_field_id( 'youtube_embed_widget_caption' ) ); ?>" value="<?php echo esc_attr( $this->value( $instance, 'youtube_embed_widget_caption' ) ); ?>">
					</td>
				</tr>
				<?php $this->title_row( 'Autoplay:' ); ?>
				<tr><td class="radio_input"><?php $this->pro_radio_group( $instance, 'youtube_embed_widget_autoplay', array( '1' => 'Yes', '0' => 'No' ) ); ?></td></tr>
				<?php $this->title_row( 'Player Theme:' ); ?>
				<tr>
					<td>
						<select class="wpdevart-youtube-pro-feature">
							<option value="light">Light</option>
							<option value="dark" selected="selected">Dark</option>
						</select>
					</td>
				</tr>
				<?php $this->title_row( 'Loop video:' ); ?>
				<tr><td class="radio_input"><?php $this->pro_radio_group( $instance, 'youtube_embed_widget_loop_video', array( '1' => 'Yes', '0' => 'No' ) ); ?></td></tr>
				<?php $this->title_row( 'Show Full screen button:' ); ?>
				<tr><td class="radio_input"><?php $this->pro_radio_group( $instance, 'youtube_embed_widget_enable_fullscreen', array( '1' => 'Show', '0' => 'Hide' ) ); ?></td></tr>
				<?php $this->title_row( 'Show related videos:' ); ?>
				<tr>
					<td class="radio_input">
						<label class="wpdevart-youtube-pro-feature"><input class="wpdevart-youtube-pro-feature" type="radio" checked="checked" value="1">Show</label>
						<label class="wpdevart-youtube-pro-feature"><input class="wpdevart-youtube-pro-feature" type="radio" value="0">Hide</label>
					</td>
				</tr>
				<?php $this->title_row( 'Show video in a popup:' ); ?>
				<tr>
					<td class="radio_input">
						<label class="wpdevart-youtube-pro-feature"><input class="wpdevart-youtube-pro-feature" type="radio" value="1">Yes</label>
						<label class="wpdevart-youtube-pro-feature"><input class="wpdevart-youtube-pro-feature" type="radio" checked="checked" value="0">No</label>
					</td>
				</tr>
				<?php $this->title_row( 'Show YouTube icon:' ); ?>
				<tr><td class="radio_input"><?php $this->pro_radio_group( $instance, 'youtube_embed_widget_show_youtube_icon', array( '1' => 'Yes', '0' => 'No' ) ); ?></td></tr>
				<?php $this->title_row( 'Show annotations:' ); ?>
				<tr><td class="radio_input"><?php $this->pro_radio_group( $instance, 'youtube_embed_widget_show_annotations', array( '1' => 'Yes', '0' => 'No' ) ); ?></td></tr>
				<?php $this->title_row( 'Progress bar color:' ); ?>
				<tr><td class="radio_input"><?php $this->pro_radio_group( $instance, 'youtube_embed_widget_show_progress_bar_color', array( 'red' => 'Red', 'white' => 'White' ) ); ?></td></tr>
				<?php $this->title_row( 'Auto hide parameters:' ); ?>
				<tr><td class="radio_input"><?php $this->pro_radio_group( $instance, 'youtube_embed_widget_autohide_parameters', array( '1' => 'Yes', '0' => 'No' ) ); ?></td></tr>
				<?php $this->title_row( 'Player Initial Volume:' ); ?>
				<tr>
					<td class="pro_feature_td">
						<label class="wpdevart-youtube-pro-feature"><input class="wpdevart-youtube-pro-feature" type="checkbox" name="<?php echo esc_attr( $this->get_field_name( 'youtube_embed_widget_set_initial_volume' ) ); ?>" id="<?php echo esc_attr( $this->get_field_id( 'youtube_embed_widget_set_initial_volume' ) ); ?>" <?php checked( $this->value( $instance, 'youtube_embed_widget_set_initial_volume' ), '1' ); ?> value="1">Set initial value</label>
						<div class="div_included_slider youtube_embed_widget_set_initial_volume" <?php echo ( '1' === $this->value( $instance, 'youtube_embed_widget_set_initial_volume' ) ) ? '' : 'style="display:none;"'; ?>>
							<input type="hidden" name="<?php echo esc_attr( $this->get_field_name( 'youtube_embed_widget_initial_volume' ) ); ?>" id="<?php echo esc_attr( $this->get_field_id( 'youtube_embed_widget_initial_volume' ) ); ?>" class="slider_input" value="<?php echo esc_attr( $volume ); ?>">
							<div class="slider_parametrs wpdevart-youtube-pro-feature" data-volume="<?php echo esc_attr( '' !== $volume ? $volume : '100' ); ?>"></div>
							<span class="slider_span"><?php echo esc_html( ( '' !== $volume ? $volume : '100' ) . '%' ); ?></span>
						</div>
					</td>
				</tr>
				<?php $this->title_row( 'Disable player keyboard:' ); ?>
				<tr><td class="radio_input"><?php $this->pro_radio_group( $instance, 'youtube_embed_widget_disable_keyboard', array( '1' => 'Enable', '0' => 'Disable' ) ); ?></td></tr>
			</tbody>
		</table>
		<br>
		<a href="<?php echo esc_url( Wpdevart_Youtube_Plugin::PRO_URL ); ?>" target="_blank" style="color:#7052fb; font-weight: bold; font-size: 18px; text-decoration: none;">Upgrade to Pro Version</a>
		<br> <br>
		<?php
		return '';
	}
}
