<?php
/**
 * Thin line icons as inline SVG (stroke = currentColor, so they inherit the rose gold).
 *
 * @package Perla
 */

defined( 'ABSPATH' ) || exit;

/**
 * Returns the SVG path data for every icon.
 *
 * @return array<string,string>
 */
function perla_icon_paths() {
	return array(
		'gem'          => '<path d="M6 3h12l3 6-9 12L3 9z"/><path d="M3 9h18M9 3l3 6 3-6M12 21 9 9m3 12 3-12"/>',
		'beads'        => '<circle cx="5" cy="12" r="2.5"/><circle cx="12" cy="12" r="2.5"/><circle cx="19" cy="12" r="2.5"/><path d="M2.5 12H2m5 0h2m5.5 0h2M21.5 12h.5"/>',
		'sparkle'      => '<path d="M12 3v4m0 10v4M3 12h4m10 0h4M6 6l2.5 2.5m7 7L18 18M6 18l2.5-2.5m7-7L18 6"/>',
		'cup'          => '<path d="M4 8h13v6a5 5 0 0 1-5 5H9a5 5 0 0 1-5-5z"/><path d="M17 10h1.5a2.5 2.5 0 0 1 0 5H17M8 2v3m4-3v3"/>',
		'clock'        => '<circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/>',
		'map-pin'      => '<path d="M12 21s-7-6.2-7-11.5a7 7 0 0 1 14 0C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/>',
		'mail'         => '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
		'phone'        => '<path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2z"/>',
		'instagram'    => '<rect x="3" y="3" width="18" height="18" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r=".6" fill="currentColor"/>',
		'tiktok'       => '<path d="M14 3v11.5a3.5 3.5 0 1 1-3.5-3.5"/><path d="M14 3c.5 3 2.5 5 5.5 5"/>',
		'youtube'      => '<rect x="2.5" y="5.5" width="19" height="13" rx="4"/><path d="m10 9 5 3-5 3z"/>',
		'facebook'     => '<path d="M14 8h3V4h-3a4 4 0 0 0-4 4v3H7v4h3v6h4v-6h3l1-4h-4z"/>',
		'menu'         => '<path d="M3 7h18M3 12h18M3 17h18"/>',
		'close'        => '<path d="M6 6l12 12M18 6 6 18"/>',
		'arrow-right'  => '<path d="M4 12h16m-6-6 6 6-6 6"/>',
		'check'        => '<path d="m4 12 5 5L20 6"/>',
		'gift'         => '<rect x="3" y="8" width="18" height="4" rx="1"/><path d="M5 12v9h14v-9M12 8v13M12 8C10 4 7 4 7 6s3 2 5 2c2 0 5 0 5-2s-3-2-5 2z"/>',
		'calendar'     => '<rect x="3" y="5" width="18" height="16" rx="2"/><path d="M3 10h18M8 3v4m8-4v4"/>',
		'users'        => '<circle cx="9" cy="8" r="3.5"/><path d="M2.5 20a6.5 6.5 0 0 1 13 0M16 4.5a3.5 3.5 0 0 1 0 7M18 14a6 6 0 0 1 3.5 6"/>',
		'star'         => '<path d="m12 3 2.7 5.6 6.1.9-4.4 4.3 1 6.1L12 17l-5.4 2.9 1-6.1-4.4-4.3 6.1-.9z"/>',
		'chevron-down' => '<path d="m6 9 6 6 6-6"/>',
		'cart'         => '<path d="M3 4h2l2.5 11h11L21 7H6.2"/><circle cx="9" cy="19.5" r="1.3"/><circle cx="17" cy="19.5" r="1.3"/>',
		'user'         => '<circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/>',
		'heart'        => '<path d="M12 20s-8-4.7-8-10.5A4.5 4.5 0 0 1 12 7a4.5 4.5 0 0 1 8 2.5C20 15.3 12 20 12 20z"/>',
		'leaf'         => '<path d="M5 19C5 9 11 5 20 4c-1 9-5 15-15 15z"/><path d="M5 19 13 11"/>',
		'info'         => '<circle cx="12" cy="12" r="9"/><path d="M12 11v6m0-9.5v.5"/>',
		'hourglass'    => '<path d="M6 3h12M6 21h12M7 3c0 5 10 5 10 9s-10 4-10 9M17 3c0 5-10 5-10 9s10 4 10 9"/>',
		'tram'         => '<rect x="5" y="3" width="14" height="14" rx="3"/><path d="M5 11h14M9 21l1-4m5 4-1-4"/><circle cx="9" cy="14" r=".6" fill="currentColor"/><circle cx="15" cy="14" r=".6" fill="currentColor"/>',
	);
}

/**
 * Returns an inline SVG icon.
 *
 * @param string $name  Icon name.
 * @param array  $attr  Optional: class, label (accessible name; otherwise aria-hidden), size.
 * @return string
 */
function perla_icon( $name, $attr = array() ) {
	$paths = perla_icon_paths();
	if ( ! isset( $paths[ $name ] ) ) {
		return '';
	}
	$size  = isset( $attr['size'] ) ? (int) $attr['size'] : 24;
	$class = 'perla-icon perla-icon--' . $name . ( empty( $attr['class'] ) ? '' : ' ' . $attr['class'] );
	$a11y  = empty( $attr['label'] )
		? ' aria-hidden="true" focusable="false"'
		: ' role="img" aria-label="' . esc_attr( $attr['label'] ) . '"';

	return sprintf(
		'<svg class="%1$s" width="%2$d" height="%2$d" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round"%3$s>%4$s</svg>',
		esc_attr( $class ),
		$size,
		$a11y,
		$paths[ $name ] // Static, trusted markup defined above.
	);
}

/**
 * Allowed SVG tags for wp_kses when icons are passed through filters.
 *
 * @return array
 */
function perla_kses_svg() {
	$common = array(
		'fill'         => true,
		'stroke'       => true,
		'stroke-width' => true,
		'd'            => true,
		'cx'           => true,
		'cy'           => true,
		'r'            => true,
		'x'            => true,
		'y'            => true,
		'width'        => true,
		'height'       => true,
		'rx'           => true,
	);
	return array(
		'svg'    => array(
			'class'           => true,
			'width'           => true,
			'height'          => true,
			'viewbox'         => true,
			'fill'            => true,
			'stroke'          => true,
			'stroke-width'    => true,
			'stroke-linecap'  => true,
			'stroke-linejoin' => true,
			'aria-hidden'     => true,
			'aria-label'      => true,
			'role'            => true,
			'focusable'       => true,
		),
		'path'   => $common,
		'circle' => $common,
		'rect'   => $common,
	);
}
