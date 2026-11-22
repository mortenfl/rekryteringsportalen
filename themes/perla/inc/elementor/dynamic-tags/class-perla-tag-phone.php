<?php
/**
 * Elementor dynamic tag: Perla_Tag_Phone.
 *
 * @package Perla
 */

defined( 'ABSPATH' ) || exit;


/**
 * Phone.
 */
class Perla_Tag_Phone extends Perla_Text_Tag {

	/**
	 * Unique widget name.
	 */
	public function get_name() {
		return 'perla-phone';
	}

	/**
	 * Title shown in the Elementor panel.
	 */
	public function get_title() {
		return __( 'Telefon', 'perla' );
	}

	/**
	 * The tag value.
	 */
	protected function value() {
		return (string) perla_mod( 'phone' );
	}
}
