<?php
/**
 * Styles, scripts, fonts and performance tweaks.
 *
 * Components enqueue their own scripts (gallery, consent loader) only when they are
 * rendered, so pages without them load nothing extra.
 *
 * @package Perla
 */

defined( 'ABSPATH' ) || exit;

/**
 * Asset version: file modification time in development, theme version otherwise.
 *
 * @param string $relative Path relative to the theme.
 * @return string
 */
function perla_asset_version( $relative ) {
	$file = PERLA_DIR . '/' . $relative;
	if ( defined( 'WP_DEBUG' ) && WP_DEBUG && file_exists( $file ) ) {
		return (string) filemtime( $file );
	}
	return PERLA_VERSION;
}

/**
 * Registers and enqueues front-end assets.
 */
function perla_enqueue_assets() {
	wp_enqueue_style( 'perla-main', PERLA_URI . '/assets/dist/css/main.css', array(), perla_asset_version( 'assets/dist/css/main.css' ) );
	wp_add_inline_style( 'perla-main', perla_css_variables() );

	if ( perla_has_woo() && ( is_woocommerce() || is_cart() || is_checkout() || is_account_page() ) ) {
		wp_enqueue_style( 'perla-woocommerce', PERLA_URI . '/assets/dist/css/woocommerce.css', array( 'perla-main' ), perla_asset_version( 'assets/dist/css/woocommerce.css' ) );
	}

	wp_enqueue_script(
		'perla-main',
		PERLA_URI . '/assets/dist/js/main.js',
		array(),
		perla_asset_version( 'assets/dist/js/main.js' ),
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
	wp_localize_script(
		'perla-main',
		'perlaI18n',
		array(
			'menuOpen'  => __( 'Öppna menyn', 'perla' ),
			'menuClose' => __( 'Stäng menyn', 'perla' ),
			'copied'    => __( 'Kopierat!', 'perla' ),
		)
	);

	// Loaded on demand by components.
	wp_register_script( 'perla-gallery', PERLA_URI . '/assets/dist/js/gallery.js', array(), perla_asset_version( 'assets/dist/js/gallery.js' ), array( 'in_footer' => true, 'strategy' => 'defer' ) );
	wp_register_script( 'perla-consent', PERLA_URI . '/assets/dist/js/consent.js', array(), perla_asset_version( 'assets/dist/js/consent.js' ), array( 'in_footer' => true, 'strategy' => 'defer' ) );

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'perla_enqueue_assets' );

/**
 * Editor styles also receive the CSS variables, so blocks look like the front end.
 */
function perla_block_editor_assets() {
	wp_add_inline_style( 'wp-block-library', perla_css_variables() );
}
add_action( 'enqueue_block_editor_assets', 'perla_block_editor_assets' );

/**
 * Preloads the fonts actually used above the fold and the hero image on the front page.
 */
function perla_preload() {
	if ( perla_mod( 'preload_fonts' ) ) {
		$fonts = array();
		if ( 'cormorant' === perla_mod( 'font_heading' ) ) {
			$fonts[] = 'cormorant-garamond-latin-500-normal.woff2';
		}
		if ( 'jost' === perla_mod( 'font_body' ) || 'jost' === perla_mod( 'font_heading' ) ) {
			$fonts[] = 'jost-latin-400-normal.woff2';
		}
		foreach ( $fonts as $font ) {
			printf( '<link rel="preload" href="%s" as="font" type="font/woff2" crossorigin>' . "\n", esc_url( PERLA_URI . '/assets/fonts/' . $font ) );
		}
	}

	if ( perla_mod( 'preload_hero' ) && is_front_page() && perla_mod( 'front_hero' ) && ! perla_mod( 'hero_video' ) ) {
		$image = perla_mod( 'hero_image' );
		$id    = is_numeric( $image ) ? (int) $image : perla_attachment_for_url( (string) $image );
		if ( $id ) {
			// Same srcset/sizes as the <img>, so the browser preloads the file it will use.
			printf(
				'<link rel="preload" as="image" href="%1$s" imagesrcset="%2$s" imagesizes="100vw" fetchpriority="high">' . "\n",
				esc_url( (string) wp_get_attachment_image_url( $id, 'perla-hero' ) ),
				esc_attr( (string) wp_get_attachment_image_srcset( $id, 'perla-hero' ) )
			);
		} elseif ( $image ) {
			printf( '<link rel="preload" href="%s" as="image" fetchpriority="high">' . "\n", esc_url( (string) $image ) );
		}
	}
}
add_action( 'wp_head', 'perla_preload', 2 );

/**
 * Optional performance clean-up: emojis and oEmbed discovery.
 */
function perla_performance_tweaks() {
	if ( perla_mod( 'disable_emojis' ) ) {
		remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
		remove_action( 'admin_print_scripts', 'print_emoji_detection_script' );
		remove_action( 'wp_print_styles', 'print_emoji_styles' );
		remove_action( 'admin_print_styles', 'print_emoji_styles' );
		remove_filter( 'the_content_feed', 'wp_staticize_emoji' );
		remove_filter( 'comment_text_rss', 'wp_staticize_emoji' );
		remove_filter( 'wp_mail', 'wp_staticize_emoji_for_email' );
		add_filter( 'emoji_svg_url', '__return_false' );
	}
	if ( perla_mod( 'disable_embeds' ) ) {
		remove_action( 'wp_head', 'wp_oembed_add_discovery_links' );
		remove_action( 'wp_head', 'wp_oembed_add_host_js' );
		add_action(
			'wp_footer',
			static function () {
				wp_dequeue_script( 'wp-embed' );
			}
		);
	}
}
add_action( 'init', 'perla_performance_tweaks' );

/**
 * Saves resized copies of uploaded JPEG/PNG photos as WebP (much smaller), when the
 * server's image library supports it. Originals are kept.
 *
 * @param array $formats Mime type map.
 * @return array
 */
function perla_webp_output( $formats ) {
	if ( ! perla_mod( 'webp' ) || ! wp_image_editor_supports( array( 'mime_type' => 'image/webp' ) ) ) {
		return $formats;
	}
	$formats['image/jpeg'] = 'image/webp';
	$formats['image/png']  = 'image/webp';
	return $formats;
}
add_filter( 'image_editor_output_format', 'perla_webp_output' );
