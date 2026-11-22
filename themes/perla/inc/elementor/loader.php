<?php
/**
 * Elementor integration: widget category, widgets, dynamic tags, query IDs, fonts and
 * the sync of Theme Adjustments to Elementor's global colours and fonts.
 *
 * Nothing here runs unless Elementor is active.
 *
 * @package Perla
 */

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/kit-sync.php';
require_once __DIR__ . '/queries.php';

/**
 * Widget class files (file => class).
 *
 * @return array<string,string>
 */
function perla_elementor_widgets() {
	return array(
		'booking'       => 'Perla_Widget_Booking',
		'inquiry'       => 'Perla_Widget_Inquiry',
		'experiences'   => 'Perla_Widget_Experiences',
		'packages'      => 'Perla_Widget_Packages',
		'price-list'    => 'Perla_Widget_Price_List',
		'menu'          => 'Perla_Widget_Menu',
		'steps'         => 'Perla_Widget_Steps',
		'gallery'       => 'Perla_Widget_Gallery',
		'reviews'       => 'Perla_Widget_Reviews',
		'opening-hours' => 'Perla_Widget_Opening_Hours',
		'events'        => 'Perla_Widget_Events',
		'faq'           => 'Perla_Widget_Faq',
		'gift-card'     => 'Perla_Widget_Gift_Card',
		'contact'       => 'Perla_Widget_Contact',
		'instagram'     => 'Perla_Widget_Instagram',
		'highlights'    => 'Perla_Widget_Highlights',
	);
}

/**
 * Adds the "Perla" widget category.
 *
 * @param \Elementor\Elements_Manager $manager Manager.
 */
function perla_elementor_category( $manager ) {
	$manager->add_category(
		'perla',
		array(
			'title' => __( 'Perla', 'perla' ),
			'icon'  => 'eicon-heart',
		)
	);
}
add_action( 'elementor/elements/categories_registered', 'perla_elementor_category' );

/**
 * Registers the widgets.
 *
 * @param \Elementor\Widgets_Manager $manager Manager.
 */
function perla_elementor_register_widgets( $manager ) {
	require_once __DIR__ . '/class-perla-widget.php';
	foreach ( perla_elementor_widgets() as $file => $class ) {
		require_once __DIR__ . '/widgets/class-perla-widget-' . $file . '.php';
		$manager->register( new $class() );
	}
}
add_action( 'elementor/widgets/register', 'perla_elementor_register_widgets' );

/**
 * Registers dynamic tags (shown in Elementor Pro).
 *
 * @param \Elementor\Core\DynamicTags\Manager $manager Manager.
 */
function perla_elementor_register_tags( $manager ) {
	require_once __DIR__ . '/dynamic-tags/tags.php';
	$manager->register_group( 'perla', array( 'title' => __( 'Perla', 'perla' ) ) );
	foreach ( perla_dynamic_tag_classes() as $class ) {
		$manager->register( new $class() );
	}
}
add_action( 'elementor/dynamic_tags/register', 'perla_elementor_register_tags' );

/**
 * The bundled fonts are served locally. Registering them in their own group stops
 * Elementor from loading them from Google Fonts (GDPR).
 *
 * @param array $groups Font groups.
 * @return array
 */
function perla_elementor_font_groups( $groups ) {
	return array( 'perla' => __( 'Perla (lokala typsnitt)', 'perla' ) ) + $groups;
}
add_filter( 'elementor/fonts/groups', 'perla_elementor_font_groups' );

/**
 * Bundled fonts.
 *
 * @param array $fonts Fonts.
 * @return array
 */
function perla_elementor_fonts( $fonts ) {
	$fonts['Cormorant Garamond'] = 'perla';
	$fonts['Jost']               = 'perla';
	return $fonts;
}
add_filter( 'elementor/fonts/additional_fonts', 'perla_elementor_fonts' );

/**
 * The theme's CSS also loads in the Elementor editor preview.
 */
function perla_elementor_preview_styles() {
	wp_enqueue_style( 'perla-main' );
}
add_action( 'elementor/preview/enqueue_styles', 'perla_elementor_preview_styles' );
