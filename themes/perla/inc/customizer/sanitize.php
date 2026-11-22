<?php
/**
 * Sanitize callbacks for Theme Adjustments.
 *
 * @package Perla
 */

defined( 'ABSPATH' ) || exit;

/**
 * Checkbox.
 *
 * @param mixed $value Value.
 * @return bool
 */
function perla_sanitize_checkbox( $value ) {
	return (bool) $value && 'false' !== $value;
}

/**
 * Hex colour, falling back to the default when invalid.
 *
 * @param string               $value   Value.
 * @param WP_Customize_Setting $setting Setting (optional).
 * @return string
 */
function perla_sanitize_color( $value, $setting = null ) {
	$color = sanitize_hex_color( $value );
	if ( $color ) {
		return strtolower( $color );
	}
	return $setting instanceof WP_Customize_Setting ? (string) $setting->default : '';
}

/**
 * Number (int or float) clamped by the control's min/max (from the schema).
 *
 * @param mixed                $value   Value.
 * @param WP_Customize_Setting $setting Setting (optional).
 * @return int|float
 */
function perla_sanitize_number( $value, $setting = null ) {
	$value = is_numeric( $value ) ? $value + 0 : 0;
	if ( $setting instanceof WP_Customize_Setting ) {
		$schema = Perla_Customizer::schema();
		$attrs  = $schema[ $setting->id ]['attrs'] ?? array();
		if ( isset( $attrs['min'] ) ) {
			$value = max( $attrs['min'], $value );
		}
		if ( isset( $attrs['max'] ) ) {
			$value = min( $attrs['max'], $value );
		}
	}
	return $value;
}

/**
 * Select/radio: value must be one of the choices.
 *
 * @param string               $value   Value.
 * @param WP_Customize_Setting $setting Setting.
 * @return string
 */
function perla_sanitize_choice( $value, $setting = null ) {
	if ( ! $setting instanceof WP_Customize_Setting ) {
		return sanitize_key( $value );
	}
	$schema  = Perla_Customizer::schema();
	$choices = $schema[ $setting->id ]['choices'] ?? array();
	$value   = (string) $value;
	return array_key_exists( $value, $choices ) ? $value : (string) $setting->default;
}

/**
 * Image: attachment ID or URL.
 *
 * @param mixed $value Value.
 * @return int|string
 */
function perla_sanitize_image( $value ) {
	if ( is_numeric( $value ) ) {
		return absint( $value );
	}
	return esc_url_raw( (string) $value );
}

/**
 * URL or site-relative path ("/priser/").
 *
 * @param string $value Value.
 * @return string
 */
function perla_sanitize_link( $value ) {
	$value = trim( (string) $value );
	if ( '' === $value ) {
		return '';
	}
	if ( str_starts_with( $value, '/' ) || str_starts_with( $value, '#' ) ) {
		return sanitize_text_field( $value );
	}
	return esc_url_raw( $value );
}

/**
 * Short text that may contain basic inline formatting.
 *
 * @param string $value Value.
 * @return string
 */
function perla_sanitize_inline_html( $value ) {
	return wp_kses(
		(string) $value,
		array(
			'a'      => array( 'href' => true ),
			'strong' => array(),
			'em'     => array(),
			'br'     => array(),
		)
	);
}

/**
 * Comma separated list of front page section keys.
 *
 * @param string $value Value.
 * @return string
 */
function perla_sanitize_section_order( $value ) {
	$known = array_keys( perla_front_sections() );
	$keys  = array_filter( array_map( 'sanitize_key', explode( ',', (string) $value ) ) );
	$keys  = array_values( array_unique( array_intersect( $keys, $known ) ) );
	// Sections missing from the list are appended so nothing disappears by accident.
	foreach ( $known as $key ) {
		if ( ! in_array( $key, $keys, true ) ) {
			$keys[] = $key;
		}
	}
	return implode( ',', $keys );
}

/**
 * Raw booking embed code. Only users who may post unfiltered HTML can store scripts.
 *
 * @param string $value Value.
 * @return string
 */
function perla_sanitize_embed( $value ) {
	if ( current_user_can( 'unfiltered_html' ) ) {
		return (string) $value;
	}
	return wp_kses_post( (string) $value );
}

/**
 * Opening hours for one day: "15:00-19:00", "10-14, 15-19" or empty (closed).
 *
 * @param string $value Value.
 * @return string
 */
function perla_sanitize_hours( $value ) {
	$value = str_replace( array( '.', '–', '—' ), array( ':', '-', '-' ), trim( (string) $value ) );
	if ( '' === $value ) {
		return '';
	}
	$ranges = array();
	foreach ( explode( ',', $value ) as $range ) {
		if ( preg_match( '/^\s*(\d{1,2})(?::(\d{2}))?\s*-\s*(\d{1,2})(?::(\d{2}))?\s*$/', $range, $m ) ) {
			$ranges[] = sprintf( '%02d:%02d-%02d:%02d', $m[1], $m[2] ?? 0, $m[3], $m[4] ?? 0 );
		}
	}
	return implode( ', ', $ranges );
}
