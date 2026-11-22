<?php
/**
 * Elementor dynamic tag: Perla_Tag_Booking_Url.
 *
 * @package Perla
 */

defined( 'ABSPATH' ) || exit;

use Elementor\Core\DynamicTags\Data_Tag;
use Elementor\Modules\DynamicTags\Module as Tags;

/**
 * Booking URL (for any button's link field).
 */
class Perla_Tag_Booking_Url extends Data_Tag {

	/**
	 * Unique widget name.
	 */
	public function get_name() {
		return 'perla-booking-url';
	}

	/**
	 * Title shown in the Elementor panel.
	 */
	public function get_title() {
		return __( 'Bokningslänk', 'perla' );
	}

	/**
	 * Dynamic tag group.
	 */
	public function get_group() {
		return 'perla';
	}

	/**
	 * Dynamic tag categories.
	 */
	public function get_categories() {
		return array( Tags::URL_CATEGORY );
	}

	/**
	 * Value.
	 *
	 * @param array $options Options.
	 * @return string
	 */
	public function get_value( array $options = array() ) {
		return Perla_Booking::url();
	}
}
