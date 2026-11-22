<?php
/**
 * Theme setup: supports, menus, image sizes, widget areas and Elementor locations.
 *
 * @package Perla
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registers theme supports, menus and image sizes.
 */
function perla_setup() {
	load_theme_textdomain( 'perla', PERLA_DIR . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 120,
			'width'       => 360,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' )
	);
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_editor_style( array( 'assets/dist/css/editor.css' ) );

	register_nav_menus(
		array(
			'primary' => __( 'Huvudmeny', 'perla' ),
			'footer'  => __( 'Sidfot', 'perla' ),
			'legal'   => __( 'Sidfot – villkor', 'perla' ),
		)
	);

	add_image_size( 'perla-card', 720, 580, true );
	add_image_size( 'perla-portrait', 720, 900, true );
	add_image_size( 'perla-hero', 2000, 1200, false );
}
add_action( 'after_setup_theme', 'perla_setup' );

/**
 * WooCommerce support is declared only when WooCommerce is active.
 */
function perla_woocommerce_support() {
	if ( ! perla_has_woo() ) {
		return;
	}
	add_theme_support(
		'woocommerce',
		array(
			'thumbnail_image_width' => 600,
			'single_image_width'    => 900,
			'product_grid'          => array(
				'default_columns' => (int) perla_mod( 'shop_columns' ),
				'min_columns'     => 1,
				'max_columns'     => 4,
			),
		)
	);
	add_theme_support( 'wc-product-gallery-zoom' );
	add_theme_support( 'wc-product-gallery-lightbox' );
	add_theme_support( 'wc-product-gallery-slider' );
}
add_action( 'after_setup_theme', 'perla_woocommerce_support', 20 );

/**
 * Content width for embeds.
 */
function perla_content_width() {
	$GLOBALS['content_width'] = (int) apply_filters( 'perla_content_width', 760 );
}
add_action( 'after_setup_theme', 'perla_content_width', 0 );

/**
 * Footer widget areas (used in addition to the built-in footer columns).
 */
function perla_widgets_init() {
	$shared = array(
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h2 class="widget-title">',
		'after_title'   => '</h2>',
	);
	// The blog sidebar is registered first: WordPress puts its default widgets in the first area.
	register_sidebar(
		array_merge(
			$shared,
			array(
				'name'        => __( 'Blogg – sidopanel', 'perla' ),
				'id'          => 'sidebar-blog',
				'description' => __( 'Visas bredvid nyheter och inlägg om den innehåller widgetar.', 'perla' ),
			)
		)
	);
	register_sidebar(
		array_merge(
			$shared,
			array(
				'name'        => __( 'Sidfot – extra kolumn', 'perla' ),
				'id'          => 'footer-extra',
				'description' => __( 'Visas som en extra kolumn i sidfoten, till exempel för ett Instagram- eller recensionswidget.', 'perla' ),
			)
		)
	);
}
add_action( 'widgets_init', 'perla_widgets_init' );

/**
 * Lets Elementor Pro's Theme Builder replace header, footer, single and archive.
 *
 * @param \ElementorPro\Modules\ThemeBuilder\Classes\Locations_Manager $manager Locations manager.
 */
function perla_elementor_locations( $manager ) {
	$manager->register_core_location( 'header' );
	$manager->register_core_location( 'footer' );
	$manager->register_core_location( 'single' );
	$manager->register_core_location( 'archive' );
}
add_action( 'elementor/theme/register_locations', 'perla_elementor_locations' );

/**
 * Whether Elementor Pro renders a theme location (header, footer, single, archive).
 *
 * @param string $location Location name.
 * @return bool True when Elementor printed the location.
 */
function perla_elementor_location( $location ) {
	return function_exists( 'elementor_theme_do_location' ) && elementor_theme_do_location( $location );
}

/**
 * Body classes for header behaviour and page context.
 *
 * @param string[] $classes Classes.
 * @return string[]
 */
function perla_body_classes( $classes ) {
	$classes[] = 'perla';
	if ( perla_mod( 'header_sticky' ) ) {
		$classes[] = 'has-sticky-header';
	}
	if ( perla_mod( 'header_transparent' ) && is_front_page() && perla_mod( 'front_hero' ) ) {
		$classes[] = 'has-transparent-header';
	}
	if ( perla_mod( 'mobile_cta' ) ) {
		$classes[] = 'has-mobile-cta';
	}
	if ( perla_mod( 'header_cta' ) ) {
		$classes[] = 'has-header-cta';
	}
	$classes[] = 'header-' . sanitize_html_class( (string) perla_mod( 'header_layout' ) );
	$classes[] = 'perla-btn-hover-' . sanitize_html_class( (string) perla_mod( 'button_hover' ) );
	$classes[] = 'buttons-' . sanitize_html_class( (string) perla_mod( 'button_style' ) );
	$classes[] = 'cards-' . sanitize_html_class( (string) perla_mod( 'card_style' ) );
	if ( perla_mod( 'heading_uppercase' ) ) {
		$classes[] = 'headings-uppercase';
	}
	return $classes;
}
add_filter( 'body_class', 'perla_body_classes' );

/**
 * Adds a "Läs mer" link to excerpts instead of "[…]".
 *
 * @return string
 */
function perla_excerpt_more() {
	return '…';
}
add_filter( 'excerpt_more', 'perla_excerpt_more' );

/**
 * Excerpt length.
 *
 * @return int
 */
function perla_excerpt_length() {
	return 26;
}
add_filter( 'excerpt_length', 'perla_excerpt_length' );

/**
 * Page templates live in templates/; this keeps them listed even when the folder is used
 * by Elementor's "Elementor Full Width"/"Canvas" templates alongside ours.
 *
 * @param string[] $templates Templates.
 * @return string[]
 */
function perla_page_templates( $templates ) {
	$templates['templates/template-experience.php'] = __( 'Upplevelse / event', 'perla' );
	$templates['templates/template-wide.php']       = __( 'Bred', 'perla' );
	$templates['templates/template-narrow.php']     = __( 'Smal (text)', 'perla' );
	$templates['templates/template-full-width.php'] = __( 'Full bredd (Elementor)', 'perla' );
	return $templates;
}
add_filter( 'theme_page_templates', 'perla_page_templates' );
