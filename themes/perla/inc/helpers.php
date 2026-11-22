<?php
/**
 * Small, generic helpers used throughout the theme.
 *
 * @package Perla
 */

defined( 'ABSPATH' ) || exit;

/**
 * Turns a site-relative path ("/priser/") into an absolute URL; leaves absolute URLs alone.
 *
 * @param string $url URL or path.
 * @return string
 */
function perla_url( $url ) {
	$url = trim( (string) $url );
	if ( '' === $url ) {
		return '';
	}
	if ( str_starts_with( $url, '/' ) && ! str_starts_with( $url, '//' ) ) {
		return home_url( $url );
	}
	return $url;
}

/**
 * Resolves an image setting (attachment ID or URL) to a URL.
 *
 * @param int|string $image Attachment ID or URL.
 * @param string     $size  Image size.
 * @return string
 */
function perla_image_url( $image, $size = 'large' ) {
	if ( ! is_numeric( $image ) ) {
		$id    = perla_attachment_for_url( (string) $image );
		$image = $id ? $id : $image;
	}
	if ( is_numeric( $image ) && (int) $image > 0 ) {
		$src = wp_get_attachment_image_url( (int) $image, $size );
		return $src ? $src : '';
	}
	return esc_url_raw( (string) $image );
}

/**
 * Finds the media library attachment for an image URL.
 *
 * Works for images already on this site and for images the importer downloaded from
 * perlasthlm.se (their original URL is stored as _perla_source_url).
 *
 * @param string $url Image URL.
 * @return int Attachment ID or 0.
 */
function perla_attachment_for_url( $url ) {
	static $cache = array();
	if ( '' === $url ) {
		return 0;
	}
	if ( isset( $cache[ $url ] ) ) {
		return $cache[ $url ];
	}
	$id = attachment_url_to_postid( $url );
	if ( ! $id && str_starts_with( $url, PERLA_UPLOADS ) ) {
		$id = attachment_url_to_postid( str_replace( PERLA_UPLOADS, trailingslashit( wp_get_upload_dir()['baseurl'] ), $url ) );
		if ( ! $id ) {
			$found = get_posts(
				array(
					'post_type'      => 'attachment',
					'post_status'    => 'inherit',
					'posts_per_page' => 1,
					'fields'         => 'ids',
					'meta_key'       => '_perla_source_url', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
					'meta_value'     => $url, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
				)
			);
			$id    = $found ? (int) $found[0] : 0;
		}
	}
	$cache[ $url ] = (int) $id;
	return $cache[ $url ];
}

/**
 * Prints an <img> for an attachment ID or URL, with width/height when known (no CLS).
 *
 * @param int|string $image Attachment ID or URL.
 * @param string     $size  Image size.
 * @param array      $attr  Extra attributes (alt, class, loading, sizes, fetchpriority).
 * @return string HTML.
 */
function perla_image( $image, $size = 'large', $attr = array() ) {
	if ( empty( $image ) ) {
		return '';
	}
	$attr = wp_parse_args(
		$attr,
		array(
			'alt'      => '',
			'loading'  => 'lazy',
			'decoding' => 'async',
		)
	);
	if ( is_numeric( $image ) ) {
		return wp_get_attachment_image( (int) $image, $size, false, $attr );
	}

	// A URL: use the attachment if it is in this site's media library (srcset, sizes).
	$id = perla_attachment_for_url( (string) $image );
	if ( $id ) {
		return wp_get_attachment_image( $id, $size, false, $attr );
	}

	$html = '<img src="' . esc_url( (string) $image ) . '"';
	foreach ( $attr as $name => $value ) {
		if ( '' === $value && 'alt' !== $name ) {
			continue;
		}
		$html .= ' ' . esc_attr( $name ) . '="' . esc_attr( (string) $value ) . '"';
	}
	return $html . '>';
}

/**
 * Formats a price in Swedish style: "1 000 kr".
 *
 * @param string|int|float $amount Amount.
 * @param string           $prefix Optional prefix, e.g. "fr.".
 * @param string           $unit   Unit, defaults to "kr".
 * @return string
 */
function perla_format_price( $amount, $prefix = '', $unit = '' ) {
	$amount = trim( (string) $amount );
	if ( '' === $amount ) {
		return '';
	}
	if ( is_numeric( str_replace( array( ' ', ',' ), array( '', '.' ), $amount ) ) ) {
		$number = (float) str_replace( array( ' ', ',' ), array( '', '.' ), $amount );
		$amount = number_format( $number, floor( $number ) === $number ? 0 : 2, ',', "\u{00a0}" );
		$unit   = '' === $unit ? __( 'kr', 'perla' ) : $unit;
	}
	return trim( ( $prefix ? $prefix . ' ' : '' ) . $amount . ( $unit ? "\u{00a0}" . $unit : '' ) );
}

/**
 * Splits a textarea value into trimmed, non-empty lines.
 *
 * @param string $text Text.
 * @return string[]
 */
function perla_lines( $text ) {
	return array_values( array_filter( array_map( 'trim', preg_split( '/\r\n|\r|\n/', (string) $text ) ) ) );
}

/**
 * Loads a template part from template-parts/components with arguments, returning the HTML.
 *
 * @param string $name Component name.
 * @param array  $args Arguments.
 * @return string
 */
function perla_component( $name, $args = array() ) {
	ob_start();
	get_template_part( 'template-parts/components/' . sanitize_key( $name ), null, $args );
	return (string) ob_get_clean();
}

/**
 * Converts an attribute value to bool ("yes", "1", "true" => true).
 *
 * @param mixed $value Value.
 * @return bool
 */
function perla_bool( $value ) {
	return filter_var( $value, FILTER_VALIDATE_BOOLEAN );
}

/**
 * Returns the site's timezone (falls back to Europe/Stockholm).
 *
 * @return DateTimeZone
 */
function perla_timezone() {
	$tz = wp_timezone();
	if ( 'UTC' === $tz->getName() || '+00:00' === $tz->getName() ) {
		return new DateTimeZone( 'Europe/Stockholm' );
	}
	return $tz;
}

/**
 * Whether a known SEO plugin is active (to avoid duplicate schema).
 *
 * @return bool
 */
function perla_seo_plugin_active() {
	return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) || class_exists( 'SEOPress\Core\Kernel' ) || defined( 'SEOPRESS_VERSION' );
}

/**
 * Whether WooCommerce is active.
 *
 * @return bool
 */
function perla_has_woo() {
	return class_exists( 'WooCommerce' );
}

/**
 * Whether visitors have consented to third-party content (maps, embeds, booking widgets).
 *
 * Integrates with Complianz and CookieYes/Cookiebot style plugins through the
 * "perla_has_consent" filter. Without a consent plugin the theme uses click-to-load.
 *
 * @param string $category Consent category, "marketing" or "functional".
 * @return bool
 */
function perla_has_consent( $category = 'marketing' ) {
	$consent = false;
	if ( function_exists( 'cmplz_has_consent' ) ) {
		$consent = cmplz_has_consent( $category );
	}
	/**
	 * Filters whether third-party content may load without a click.
	 *
	 * @param bool   $consent  Current decision.
	 * @param string $category Consent category.
	 */
	return (bool) apply_filters( 'perla_has_consent', $consent, $category );
}
