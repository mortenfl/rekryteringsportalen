<?php
/**
 * Elementor dynamic tag: Perla_Tag_Address.
 *
 * @package Perla
 */

defined( 'ABSPATH' ) || exit;


/**
 * Street address.
 */
class Perla_Tag_Address extends Perla_Text_Tag {

	/**
	 * Unique widget name.
	 */
	public function get_name() {
		return 'perla-address';
	}

	/**
	 * Title shown in the Elementor panel.
	 */
	public function get_title() {
		return __( 'Adress', 'perla' );
	}

	/**
	 * The tag value.
	 */
	protected function value() {
		return trim( perla_mod( 'street' ) . ', ' . perla_mod( 'postcode' ) . ' ' . perla_mod( 'city' ), ', ' );
	}
}
