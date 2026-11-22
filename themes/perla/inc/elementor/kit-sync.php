<?php
/**
 * Keeps Elementor's Site Settings (global colours and fonts) in sync with Theme Adjustments.
 *
 * Theme Adjustments is the single source of truth: when it is saved (Customizer,
 * import, reset) the active Elementor kit is updated and Elementor's CSS regenerated.
 * Theme CSS and widgets read the same --perla-* variables, so both stay identical.
 *
 * @package Perla
 */

defined( 'ABSPATH' ) || exit;

/**
 * Maps a theme font key to the family name Elementor uses.
 *
 * @param string $key Font key.
 * @return string
 */
function perla_elementor_family( $key ) {
	$map = array(
		'cormorant' => 'Cormorant Garamond',
		'jost'      => 'Jost',
		'serif'     => 'Georgia',
		'system'    => '',
	);
	return $map[ $key ] ?? '';
}

/**
 * Writes the theme's colours and fonts into the active Elementor kit.
 *
 * @return bool Whether the kit was updated.
 */
function perla_sync_elementor_kit() {
	if ( ! did_action( 'elementor/loaded' ) ) {
		return false;
	}
	$kit_id = (int) get_option( 'elementor_active_kit' );
	if ( ! $kit_id || ! get_post( $kit_id ) ) {
		return false;
	}
	$settings = get_post_meta( $kit_id, '_elementor_page_settings', true );
	$settings = is_array( $settings ) ? $settings : array();

	$settings['system_colors'] = array(
		array(
			'_id'   => 'primary',
			'title' => __( 'Primär (rosa guld)', 'perla' ),
			'color' => strtoupper( (string) perla_mod( 'color_primary' ) ),
		),
		array(
			'_id'   => 'secondary',
			'title' => __( 'Rubriker', 'perla' ),
			'color' => strtoupper( (string) perla_mod( 'color_heading' ) ),
		),
		array(
			'_id'   => 'text',
			'title' => __( 'Text', 'perla' ),
			'color' => strtoupper( (string) perla_mod( 'color_text' ) ),
		),
		array(
			'_id'   => 'accent',
			'title' => __( 'Knappar (mörk rosa guld)', 'perla' ),
			'color' => strtoupper( (string) perla_mod( 'color_primary_strong' ) ),
		),
	);

	$custom = array();
	foreach ( (array) ( $settings['custom_colors'] ?? array() ) as $color ) {
		if ( ! str_starts_with( (string) ( $color['_id'] ?? '' ), 'perla' ) ) {
			$custom[] = $color;
		}
	}
	foreach (
		array(
			'perlaaccent'  => array( __( 'Ljus rosa guld', 'perla' ), 'color_accent' ),
			'perlasurface' => array( __( 'Pärlvit yta', 'perla' ), 'color_surface' ),
			'perlabg'      => array( __( 'Bakgrund', 'perla' ), 'color_bg' ),
			'perlaborder'  => array( __( 'Kanter', 'perla' ), 'color_border' ),
			'perlamuted'   => array( __( 'Dämpad text', 'perla' ), 'color_muted' ),
		) as $id => list( $title, $key )
	) {
		$custom[] = array(
			'_id'   => $id,
			'title' => $title,
			'color' => strtoupper( (string) perla_mod( $key ) ),
		);
	}
	$settings['custom_colors'] = $custom;

	$heading = perla_elementor_family( (string) perla_mod( 'font_heading' ) );
	$body    = perla_elementor_family( (string) perla_mod( 'font_body' ) );
	$weight  = (string) perla_mod( 'heading_weight' );

	$settings['system_typography'] = array(
		array(
			'_id'                    => 'primary',
			'title'                  => __( 'Rubriker', 'perla' ),
			'typography_typography'  => 'custom',
			'typography_font_family' => $heading,
			'typography_font_weight' => $weight,
		),
		array(
			'_id'                    => 'secondary',
			'title'                  => __( 'Underrubriker', 'perla' ),
			'typography_typography'  => 'custom',
			'typography_font_family' => $heading,
			'typography_font_weight' => '400',
		),
		array(
			'_id'                    => 'text',
			'title'                  => __( 'Brödtext', 'perla' ),
			'typography_typography'  => 'custom',
			'typography_font_family' => $body,
			'typography_font_weight' => '400',
		),
		array(
			'_id'                    => 'accent',
			'title'                  => __( 'Knappar', 'perla' ),
			'typography_typography'  => 'custom',
			'typography_font_family' => $body,
			'typography_font_weight' => '500',
		),
	);
	$settings['container_width']   = array(
		'unit' => 'px',
		'size' => (int) perla_mod( 'container_width' ),
	);

	update_post_meta( $kit_id, '_elementor_page_settings', $settings );

	if ( class_exists( '\Elementor\Plugin' ) && isset( \Elementor\Plugin::$instance->files_manager ) ) {
		\Elementor\Plugin::$instance->files_manager->clear_cache();
	}
	return true;
}
add_action( 'customize_save_after', 'perla_sync_elementor_kit' );
add_action( 'perla_mods_updated', 'perla_sync_elementor_kit' );
add_action( 'after_switch_theme', 'perla_sync_elementor_kit' );
