<?php
/**
 * Elementor dynamic tag: Perla_Tag_Experience_Price.
 *
 * @package Perla
 */

defined( 'ABSPATH' ) || exit;


/**
 * "Från 349 kr. per person" for the current experience page.
 */
class Perla_Tag_Experience_Price extends Perla_Text_Tag {

	/**
	 * Unique widget name.
	 */
	public function get_name() {
		return 'perla-experience-price';
	}

	/**
	 * Title shown in the Elementor panel.
	 */
	public function get_title() {
		return __( 'Upplevelsens pris från', 'perla' );
	}

	/**
	 * The tag value.
	 */
	protected function value() {
		$exp = perla_experience( (int) get_the_ID() );
		return $exp['price'] ? perla_format_price( $exp['price'], __( 'Från', 'perla' ), (string) $exp['unit'] ) : '';
	}
}
