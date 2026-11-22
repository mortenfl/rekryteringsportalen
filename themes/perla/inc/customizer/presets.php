<?php
/**
 * Colour schemes and font stacks for Theme Adjustments.
 *
 * Every scheme keeps text/background contrast at WCAG AA: body text ≥ 4.5:1 on both
 * background and surface, and white button text on "primary_strong" ≥ 4.5:1.
 *
 * @package Perla
 */

defined( 'ABSPATH' ) || exit;

/**
 * Colour schemes.
 *
 * @return array<string,array{label:string,colors:array<string,string>}>
 */
function perla_color_schemes() {
	return array(
		'rose-gold'  => array(
			'label'  => __( 'Rosa guld & vit (standard)', 'perla' ),
			'colors' => array(
				'primary'        => '#b76e79',
				'primary_strong' => '#8e4b57',
				'accent'         => '#e8c4c0',
				'bg'             => '#ffffff',
				'surface'        => '#fbf7f4',
				'heading'        => '#5e3a3f',
				'text'           => '#3a2e2f',
				'muted'          => '#6f5d5f',
				'border'         => '#eaddd8',
				'sale'           => '#a2485a',
			),
		),
		'champagne'  => array(
			'label'  => __( 'Champagne', 'perla' ),
			'colors' => array(
				'primary'        => '#b8956a',
				'primary_strong' => '#7d5f3a',
				'accent'         => '#ecdcc4',
				'bg'             => '#ffffff',
				'surface'        => '#faf6ef',
				'heading'        => '#4d3b28',
				'text'           => '#3b3229',
				'muted'          => '#6c5f51',
				'border'         => '#ebe0d0',
				'sale'           => '#9a4a3a',
			),
		),
		'blush'      => array(
			'label'  => __( 'Blush', 'perla' ),
			'colors' => array(
				'primary'        => '#d4919a',
				'primary_strong' => '#9c4e5b',
				'accent'         => '#f6dcdf',
				'bg'             => '#fffdfd',
				'surface'        => '#fdf1f2',
				'heading'        => '#6b3440',
				'text'           => '#3d2a2e',
				'muted'          => '#735c60',
				'border'         => '#f1dde0',
				'sale'           => '#a83a52',
			),
		),
		'pearl-grey' => array(
			'label'  => __( 'Pärlgrå', 'perla' ),
			'colors' => array(
				'primary'        => '#a7838a',
				'primary_strong' => '#6e5359',
				'accent'         => '#e4dcdd',
				'bg'             => '#ffffff',
				'surface'        => '#f6f4f4',
				'heading'        => '#3f3537',
				'text'           => '#2f2a2b',
				'muted'          => '#625a5b',
				'border'         => '#e3dfdf',
				'sale'           => '#8e3d4d',
			),
		),
	);
}

/**
 * Available font families. Bundled fonts are self-hosted (no requests to Google).
 *
 * @return array<string,array{label:string,stack:string}>
 */
function perla_fonts() {
	return array(
		'cormorant' => array(
			'label' => 'Cormorant Garamond',
			'stack' => '"Cormorant Garamond", "Cormorant", Garamond, "Times New Roman", serif',
		),
		'jost'      => array(
			'label' => 'Jost',
			'stack' => 'Jost, "Futura", "Century Gothic", system-ui, sans-serif',
		),
		'serif'     => array(
			'label' => __( 'Systemets serif (Georgia)', 'perla' ),
			'stack' => 'Georgia, "Times New Roman", serif',
		),
		'system'    => array(
			'label' => __( 'Systemets sans-serif', 'perla' ),
			'stack' => 'system-ui, -apple-system, "Segoe UI", Roboto, sans-serif',
		),
	);
}

/**
 * Font stack for a font key.
 *
 * @param string $key Font key.
 * @return string
 */
function perla_font_stack( $key ) {
	$fonts = perla_fonts();
	return $fonts[ $key ]['stack'] ?? $fonts['jost']['stack'];
}
