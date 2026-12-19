<?php
/**
 * Base class of the "Post/Page Defaults" and "Widget Defaults" pages.
 *
 * @package youtube-video-player
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Renders a default settings page and saves it with AJAX.
 */
abstract class Wpdevart_Youtube_Settings_Page {

	/**
	 * Option name prefix ("youtube_embed_" or "youtube_embed_widget_").
	 *
	 * @return string
	 */
	abstract protected function prefix();

	/**
	 * AJAX action that saves the page.
	 *
	 * @return string
	 */
	abstract protected function ajax_action();

	/**
	 * Nonce action and field name.
	 *
	 * @return string
	 */
	abstract protected function nonce_name();

	/**
	 * Saved fields: key (without prefix) => array( type, default value ).
	 *
	 * @return array
	 */
	abstract protected function fields();

	/**
	 * Page heading.
	 *
	 * @return string
	 */
	abstract protected function heading();

	/**
	 * Prints the table rows of the form.
	 *
	 * @param array $settings Saved settings, keyed without prefix.
	 */
	abstract protected function render_rows( $settings );

	/**
	 * Constructor.
	 */
	public function __construct() {
		add_action( 'wp_ajax_' . $this->ajax_action(), array( $this, 'save_settings' ) );
	}

	/**
	 * Data passed to admin/scripts/settings-page.js.
	 *
	 * @return array
	 */
	public function script_data() {
		$keys = array();
		foreach ( array_keys( $this->fields() ) as $key ) {
			$keys[] = $this->prefix() . $key;
		}
		return array(
			'ajaxUrl'    => admin_url( 'admin-ajax.php' ),
			'action'     => $this->ajax_action(),
			'nonceField' => $this->nonce_name(),
			'prefix'     => $this->prefix(),
			'keys'       => $keys,
			'proMessage' => Wpdevart_Youtube_Admin_Menu::PRO_FEATURE_MESSAGE,
		);
	}

	/**
	 * Saves the settings (AJAX).
	 */
	public function save_settings() {
		if ( false === check_ajax_referer( $this->nonce_name(), $this->nonce_name(), false ) || ! current_user_can( 'manage_options' ) ) {
			wp_die( esc_html__( 'Authorization Problem', 'youtube-video-player' ) );
		}
		$missing = array();
		foreach ( $this->fields() as $key => $field ) {
			$option_name = $this->prefix() . $key;
			if ( ! isset( $_POST[ $option_name ] ) ) {
				$missing[] = $option_name;
				continue;
			}
			$value = sanitize_text_field( wp_unslash( $_POST[ $option_name ] ) );
			update_option( $option_name, Wpdevart_Youtube_Helper::sanitize_setting( $value, $field[0], $field[1] ) );
		}
		if ( $missing ) {
			wp_die( esc_html( 'error saving ' . implode( ', ', $missing ) ) );
		}
		wp_die( 'sax_normala' );
	}

	/**
	 * Saved settings, keyed without prefix.
	 *
	 * @return array
	 */
	protected function saved_settings() {
		$settings = array();
		foreach ( $this->fields() as $key => $field ) {
			$saved            = get_option( $this->prefix() . $key, null );
			$value            = ( null === $saved ) ? $field[1] : $saved;
			$settings[ $key ] = is_scalar( $value ) ? (string) $value : '';
		}
		return $settings;
	}

	/**
	 * Page output.
	 */
	public function controller_page() {
		$settings = $this->saved_settings();
		?>
		<div class="wpdevart_plugins_header div-for-clear">
			<div class="wpdevart_plugins_get_pro div-for-clear">
				<div class="wpdevart_plugins_get_pro_info">
					<h3>WpDevArt YouTube Premium</h3>
					<p>Powerful and Customizable YouTube</p>
				</div>
				<a target="_blank" href="<?php echo esc_url( Wpdevart_Youtube_Plugin::PRO_URL ); ?>" class="wpdevart_upgrade">Upgrade</a>
			</div>
			<a target="_blank" href="<?php echo esc_url( Wpdevart_Youtube_Plugin::SUPPORT_URL ); ?>" class="wpdevart_support">Have any Questions? Get a quick support!</a>
		</div>
		<h2 style="width:640px"><?php echo esc_html( $this->heading() ); ?></h2>
		<div class="main_yutube_plus_params">
			<table class="wp-list-table widefat fixed posts youtube_settings_table" style="width:75%; min-width:820px !important;table-layout: fixed;">
				<thead>
					<tr>
						<th colspan="2" width="50%"><span> <?php echo esc_html( $this->heading() ); ?> </span></th>
					</tr>
				</thead>
				<tbody>
					<?php $this->render_rows( $settings ); ?>
				</tbody>
				<tfoot>
					<tr>
						<th colspan="2" width="100%"><button type="button" id="save_button_design" class="save_button button button-primary"><span class="save_button_span">Save Settings</span> <span class="saving_in_progress"> </span><span class="sucsses_save"> </span><span class="error_in_saving"> </span></button></th>
					</tr>
				</tfoot>
			</table>
			<?php wp_nonce_field( $this->nonce_name(), $this->nonce_name() ); ?>
		</div><br /><br /><span class="error_massage"></span>
		<?php
	}

	/**
	 * Prints the label cell of a row.
	 *
	 * @param string $label       Label.
	 * @param string $tooltip     Help text.
	 * @param bool   $pro_feature Whether the field is a Pro feature.
	 */
	protected function label_cell( $label, $tooltip, $pro_feature = false ) {
		echo '<td>' . esc_html( $label ) . ' ';
		if ( $pro_feature ) {
			echo '<span class="pro_subtitle_span">' . esc_html__( 'Pro feature!', 'youtube-video-player' ) . '</span> ';
		}
		echo '<span title="' . esc_attr( $tooltip ) . '" class="desription_class">?</span></td>';
	}

	/**
	 * Prints a text field row.
	 *
	 * @param string $key     Field key without prefix.
	 * @param string $label   Label.
	 * @param string $tooltip Help text.
	 * @param string $value   Current value.
	 * @param string $suffix  Text after the field.
	 */
	protected function text_row( $key, $label, $tooltip, $value, $suffix = '' ) {
		$id = $this->prefix() . $key;
		echo '<tr>';
		$this->label_cell( $label, $tooltip );
		echo '<td><input type="text" name="' . esc_attr( $id ) . '" id="' . esc_attr( $id ) . '" value="' . esc_attr( $value ) . '">';
		if ( '' !== $suffix ) {
			echo '<span class="befor_input_small_desc">' . esc_html( $suffix ) . '</span>';
		}
		echo '</td></tr>';
	}

	/**
	 * Prints the "Position" row.
	 *
	 * @param string $label   Label.
	 * @param string $tooltip Help text.
	 * @param string $value   Current value.
	 */
	protected function align_row( $label, $tooltip, $value ) {
		echo '<tr>';
		$this->label_cell( $label, $tooltip );
		echo '<td><select id="' . esc_attr( $this->prefix() . 'align' ) . '">';
		foreach ( array( 'left' => 'Left', 'center' => 'Center', 'right' => 'Right' ) as $option_value => $option_label ) {
			echo '<option value="' . esc_attr( $option_value ) . '" ' . selected( $value, $option_value, false ) . '>' . esc_html( $option_label ) . '</option>';
		}
		echo '</select></td></tr>';
	}

	/**
	 * Prints a row with radio buttons. The checked value is copied to a hidden field when the page is saved.
	 *
	 * @param string      $key         Field key without prefix, or '' for a row without a saved value.
	 * @param string      $label       Label.
	 * @param string      $tooltip     Help text.
	 * @param string      $value       Current value.
	 * @param array       $options     Value => label.
	 * @param bool        $pro_feature Whether the field is a Pro feature.
	 * @param string|null $radio_name  Name of the radio buttons (defaults to the field ID + "_radio").
	 * @param string      $radio_class Extra CSS class of the radio buttons.
	 */
	protected function radio_row( $key, $label, $tooltip, $value, $options, $pro_feature = false, $radio_name = null, $radio_class = '' ) {
		$id         = $this->prefix() . $key;
		$radio_name = ( null === $radio_name ) ? $id . '_radio' : $radio_name;
		$pro_class  = $pro_feature ? 'wpdevart-youtube-pro-feature' : '';
		echo '<tr>';
		$this->label_cell( $label, $tooltip, $pro_feature );
		echo '<td class="radio_input">';
		foreach ( $options as $option_value => $option_label ) {
			echo '<label class="' . esc_attr( $pro_class ) . '"><input type="radio" class="' . esc_attr( trim( $radio_class . ' ' . $pro_class ) ) . '" name="' . esc_attr( $radio_name ) . '" ' . checked( $value, (string) $option_value, false ) . ' value="' . esc_attr( $option_value ) . '">' . esc_html( $option_label ) . '</label> ';
		}
		if ( '' !== $key ) {
			echo '<input type="hidden" name="' . esc_attr( $id ) . '" id="' . esc_attr( $id ) . '" value="' . esc_attr( $value ) . '">';
		}
		echo '</td></tr>';
	}

	/**
	 * Prints the locked "Player Theme" row (Pro feature).
	 *
	 * @param string $label   Label.
	 * @param string $tooltip Help text.
	 */
	protected function locked_theme_row( $label, $tooltip ) {
		echo '<tr>';
		$this->label_cell( $label, $tooltip, true );
		echo '<td><select class="wpdevart-youtube-pro-feature"><option value="light">Light</option><option value="dark" selected="selected">Dark</option></select></td></tr>';
	}

	/**
	 * Prints the "Initial Volume" row.
	 *
	 * @param string $label     Label.
	 * @param string $tooltip   Help text.
	 * @param string $set_value Whether a custom volume is set ("1").
	 * @param string $volume    Volume.
	 */
	protected function volume_row( $label, $tooltip, $set_value, $volume ) {
		$prefix = $this->prefix();
		echo '<tr>';
		$this->label_cell( $label, $tooltip );
		echo '<td>';
		echo '<label><input type="checkbox" name="' . esc_attr( $prefix . 'set_initial_volume_checkbox' ) . '" id="' . esc_attr( $prefix . 'set_initial_volume_checkbox' ) . '" ' . checked( $set_value, '1', false ) . ' value="1">Set initial value</label>';
		echo '<div class="div_included_slider ' . esc_attr( $prefix . 'set_initial_volume' ) . '"' . ( '1' === $set_value ? '' : ' style="display:none;"' ) . '>';
		echo '<input type="text" name="' . esc_attr( $prefix . 'initial_volume' ) . '" id="' . esc_attr( $prefix . 'initial_volume' ) . '" class="slider_input" value="' . esc_attr( $volume ) . '">';
		echo '<div class="slider_parametrs" id="' . esc_attr( $prefix . 'initial_volume_div' ) . '" data-volume="' . esc_attr( ( '' !== $volume && '0' !== $volume ) ? $volume : '100' ) . '"></div>';
		echo '<span id="' . esc_attr( $prefix . 'initial_volume_span' ) . '" class="slider_span"></span>';
		echo '</div>';
		echo '<input type="hidden" name="' . esc_attr( $prefix . 'set_initial_volume' ) . '" id="' . esc_attr( $prefix . 'set_initial_volume' ) . '" value="' . esc_attr( $set_value ) . '">';
		echo '</td></tr>';
	}
}
