<?php
/**
 * Elementor dynamic tags (Elementor Pro): price, opening hours, open now, address,
 * phone, e-mail, booking URL and the current page's experience price.
 *
 * @package Perla
 */

defined( 'ABSPATH' ) || exit;

require_once __DIR__ . '/class-perla-text-tag.php';
require_once __DIR__ . '/class-perla-tag-price.php';
require_once __DIR__ . '/class-perla-tag-experience-price.php';
require_once __DIR__ . '/class-perla-tag-hours-today.php';
require_once __DIR__ . '/class-perla-tag-open-status.php';
require_once __DIR__ . '/class-perla-tag-address.php';
require_once __DIR__ . '/class-perla-tag-phone.php';
require_once __DIR__ . '/class-perla-tag-email.php';
require_once __DIR__ . '/class-perla-tag-booking-url.php';

/**
 * Tag classes to register.
 *
 * @return string[]
 */
function perla_dynamic_tag_classes() {
	return array(
		'Perla_Tag_Price',
		'Perla_Tag_Experience_Price',
		'Perla_Tag_Hours_Today',
		'Perla_Tag_Open_Status',
		'Perla_Tag_Address',
		'Perla_Tag_Phone',
		'Perla_Tag_Email',
		'Perla_Tag_Booking_Url',
	);
}
