<?php
/**
 * Turns Theme Adjustments into CSS custom properties (--perla-*).
 *
 * Every style in the theme and in the Elementor widgets reads these variables, so one
 * change updates the whole site. Elementor's global colours are synced from the same
 * values (see inc/elementor/kit-sync.php).
 *
 * @package Perla
 */

defined( 'ABSPATH' ) || exit;

/**
 * Setting => CSS variable map (also used by the live preview).
 *
 * @return array<string,array{0:string,1:string}> Setting => [variable, unit|type].
 */
function perla_css_var_map() {
	return array(
		'perla_color_primary'          => array( '--perla-color-primary', 'color' ),
		'perla_color_primary_strong'   => array( '--perla-color-primary-strong', 'color' ),
		'perla_color_accent'           => array( '--perla-color-accent', 'color' ),
		'perla_color_bg'               => array( '--perla-color-bg', 'color' ),
		'perla_color_surface'          => array( '--perla-color-surface', 'color' ),
		'perla_color_heading'          => array( '--perla-color-heading', 'color' ),
		'perla_color_text'             => array( '--perla-color-text', 'color' ),
		'perla_color_muted'            => array( '--perla-color-muted', 'color' ),
		'perla_color_border'           => array( '--perla-color-border', 'color' ),
		'perla_color_sale'             => array( '--perla-color-sale', 'color' ),
		'perla_font_heading'           => array( '--perla-font-heading', 'font' ),
		'perla_font_body'              => array( '--perla-font-body', 'font' ),
		'perla_font_size_base'         => array( '--perla-font-size', 'px' ),
		'perla_type_scale'             => array( '--perla-scale', '' ),
		'perla_line_height'            => array( '--perla-line-height', '' ),
		'perla_heading_weight'         => array( '--perla-heading-weight', '' ),
		'perla_heading_letter_spacing' => array( '--perla-heading-tracking', 'em' ),
		'perla_radius_button'          => array( '--perla-radius-button', 'px' ),
		'perla_radius_card'            => array( '--perla-radius-card', 'px' ),
		'perla_radius_input'           => array( '--perla-radius-input', 'px' ),
		'perla_spacing_scale'          => array( '--perla-space-scale', '' ),
		'perla_container_width'        => array( '--perla-container', 'px' ),
		'perla_shadow'                 => array( '--perla-shadow', 'shadow' ),
		'perla_hero_overlay'           => array( '--perla-hero-overlay', 'percent' ),
	);
}

/**
 * Shadow presets.
 *
 * @param string $key Preset.
 * @return string
 */
function perla_shadow_value( $key ) {
	$shadows = array(
		'none'   => 'none',
		'soft'   => '0 10px 30px -12px rgba(94, 58, 63, 0.18)',
		'medium' => '0 16px 40px -14px rgba(94, 58, 63, 0.32)',
	);
	return $shadows[ $key ] ?? $shadows['soft'];
}

/**
 * Formats one value for CSS.
 *
 * @param mixed  $value Value.
 * @param string $type  Unit or type.
 * @return string
 */
function perla_css_value( $value, $type ) {
	switch ( $type ) {
		case 'color':
			$color = sanitize_hex_color( (string) $value );
			return $color ? $color : '';
		case 'font':
			return perla_font_stack( (string) $value );
		case 'shadow':
			return perla_shadow_value( (string) $value );
		case 'percent':
			return (string) ( (float) $value / 100 );
		case '':
			return (string) (float) $value;
		default:
			return (float) $value . $type;
	}
}

/**
 * Builds the :root block, font faces and derived values.
 *
 * @return string CSS.
 */
function perla_css_variables() {
	$css = '';
	foreach ( perla_css_var_map() as $key => list( $var, $type ) ) {
		$value = perla_css_value( perla_mod( $key ), $type );
		if ( '' !== $value ) {
			$css .= $var . ':' . $value . ';';
		}
	}
	if ( ! perla_mod( 'gradient_enable' ) ) {
		$css .= '--perla-gradient:var(--perla-color-primary);';
	}

	$font_url = esc_url( PERLA_URI . '/assets/fonts/' );
	$faces    = '';
	$used     = array( perla_mod( 'font_heading' ), perla_mod( 'font_body' ) );
	if ( in_array( 'cormorant', $used, true ) ) {
		foreach ( array( '400' => 'normal', '500' => 'normal', '600' => 'normal' ) as $weight => $style ) {
			$faces .= "@font-face{font-family:\"Cormorant Garamond\";font-style:{$style};font-weight:{$weight};font-display:swap;src:url({$font_url}cormorant-garamond-latin-{$weight}-normal.woff2) format(\"woff2\")}";
		}
		$faces .= "@font-face{font-family:\"Cormorant Garamond\";font-style:italic;font-weight:400;font-display:swap;src:url({$font_url}cormorant-garamond-latin-400-italic.woff2) format(\"woff2\")}";
	}
	if ( in_array( 'jost', $used, true ) ) {
		foreach ( array( '300', '400', '500', '600' ) as $weight ) {
			$faces .= "@font-face{font-family:Jost;font-style:normal;font-weight:{$weight};font-display:swap;src:url({$font_url}jost-latin-{$weight}-normal.woff2) format(\"woff2\")}";
		}
	}

	return $faces . ':root{' . $css . '}';
}
