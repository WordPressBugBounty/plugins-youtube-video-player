<?php
/**
 * Shared helpers: reading saved settings and sanitizing values.
 *
 * @package youtube-video-player
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Static helper methods used by the admin pages, the shortcode and the widget.
 */
class Wpdevart_Youtube_Helper {

	/**
	 * Returns the saved value of every option in $defaults, or the default when the option was never saved.
	 *
	 * @param array $defaults Option name => default value.
	 * @return array Option name => value.
	 */
	public static function get_saved_settings( $defaults ) {
		$settings = array();
		foreach ( $defaults as $option_name => $default_value ) {
			$saved                    = get_option( $option_name, null );
			$settings[ $option_name ] = ( null === $saved ) ? $default_value : $saved;
		}
		return $settings;
	}

	/**
	 * Fills empty shortcode attributes with the saved defaults (option name = $prefix . attribute name).
	 *
	 * @param array        $defaults Attribute name => default value.
	 * @param array|string $atts     Attributes from the shortcode.
	 * @param string       $prefix   Option name prefix.
	 * @return array
	 */
	public static function merge_shortcode_atts( $defaults, $atts, $prefix ) {
		if ( ! is_array( $atts ) ) {
			$atts = array();
		}
		foreach ( $defaults as $key => $default_value ) {
			$saved = get_option( $prefix . $key, null );
			$value = ( null === $saved ) ? $default_value : $saved;
			if ( ! isset( $atts[ $key ] ) || '' === (string) $atts[ $key ] ) {
				$atts[ $key ] = $value;
			}
		}
		return $atts;
	}

	/**
	 * Cleans a YouTube video ID.
	 *
	 * A full YouTube link is reduced to its video ID. Anything else keeps only the characters
	 * that can appear in an ID and in an optional query string after it (for example "ID?start=30").
	 *
	 * @param string $value Raw value.
	 * @return string
	 */
	public static function sanitize_video_id( $value ) {
		if ( ! is_scalar( $value ) ) {
			return '';
		}
		$value = trim( wp_strip_all_tags( html_entity_decode( (string) $value, ENT_QUOTES, 'UTF-8' ) ) );
		if ( '' === $value ) {
			return '';
		}
		if ( preg_match( '~(?:youtu\.be/|youtube(?:-nocookie)?\.com/(?:embed/|shorts/|live/|v/|watch\?(?:[^#]*&)?v=))([A-Za-z0-9_-]{6,})~i', $value, $matches ) ) {
			return $matches[1];
		}
		return preg_replace( '~[^A-Za-z0-9_\-?=&.%,#+\~]~', '', $value );
	}

	/**
	 * Cleans a YouTube playlist ID (for example "RDQvRhanJ4wlw#t=124").
	 *
	 * @param string $value Raw value.
	 * @return string
	 */
	public static function sanitize_playlist_id( $value ) {
		if ( ! is_scalar( $value ) ) {
			return '';
		}
		$value = trim( wp_strip_all_tags( html_entity_decode( (string) $value, ENT_QUOTES, 'UTF-8' ) ) );
		if ( preg_match( '~[?&]list=([A-Za-z0-9_-]+)~', $value, $matches ) ) {
			return $matches[1];
		}
		return preg_replace( '~[^A-Za-z0-9_\-#=&.%]~', '', $value );
	}

	/**
	 * Cleans a width or height value. Only digits, dots, letters and "%" are kept, so the value
	 * can't break out of the CSS property it is printed in.
	 *
	 * @param string $value Raw value.
	 * @return string
	 */
	public static function sanitize_dimension( $value ) {
		if ( ! is_scalar( $value ) ) {
			return '';
		}
		return preg_replace( '/[^0-9.%a-z]/i', '', (string) $value );
	}

	/**
	 * Returns a volume between 0 and 100, or an empty string.
	 *
	 * @param string $value Raw value.
	 * @return string
	 */
	public static function sanitize_volume( $value ) {
		if ( ! is_scalar( $value ) || '' === trim( (string) $value ) ) {
			return '';
		}
		return (string) min( 100, absint( $value ) );
	}

	/**
	 * Whether a stored or shortcode value means "on".
	 *
	 * @param mixed $value Value.
	 * @return bool
	 */
	public static function is_on( $value ) {
		return is_scalar( $value ) && in_array( strtolower( trim( (string) $value ) ), array( '1', 'true', 'yes', 'on' ), true );
	}

	/**
	 * Returns $value when it is one of $choices, otherwise $default_value.
	 *
	 * @param mixed  $value         Value.
	 * @param array  $choices       Allowed values.
	 * @param string $default_value Fallback.
	 * @return string
	 */
	public static function sanitize_choice( $value, $choices, $default_value ) {
		$value = is_scalar( $value ) ? (string) $value : '';
		return in_array( $value, $choices, true ) ? $value : $default_value;
	}

	/**
	 * Returns a valid alignment.
	 *
	 * @param string $align Value.
	 * @return string
	 */
	public static function sanitize_align( $align ) {
		return self::sanitize_choice( $align, array( 'left', 'center', 'right' ), 'left' );
	}

	/**
	 * Sanitizes one setting value by its type.
	 *
	 * @param string       $value         Value, already passed through sanitize_text_field().
	 * @param string|array $type          'bool', 'dimension', 'volume', 'text', or a list of allowed values.
	 * @param string       $default_value Default value of the setting.
	 * @return string
	 */
	public static function sanitize_setting( $value, $type, $default_value ) {
		if ( is_array( $type ) ) {
			return self::sanitize_choice( $value, $type, $default_value );
		}
		switch ( $type ) {
			case 'bool':
				if ( '' === $value && '' === $default_value ) {
					return '';
				}
				return self::is_on( $value ) ? '1' : '0';
			case 'dimension':
				return self::sanitize_dimension( $value );
			case 'volume':
				return self::sanitize_volume( $value );
			default:
				return sanitize_text_field( $value );
		}
	}
}
