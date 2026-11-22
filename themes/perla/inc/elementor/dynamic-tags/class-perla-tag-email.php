<?php
/**
 * Elementor dynamic tag: Perla_Tag_Email.
 *
 * @package Perla
 */

defined( 'ABSPATH' ) || exit;


/**
 * E-mail.
 */
class Perla_Tag_Email extends Perla_Text_Tag {

	/**
	 * Unique widget name.
	 */
	public function get_name() {
		return 'perla-email';
	}

	/**
	 * Title shown in the Elementor panel.
	 */
	public function get_title() {
		return __( 'E-post', 'perla' );
	}

	/**
	 * The tag value.
	 */
	protected function value() {
		return (string) perla_mod( 'email' );
	}
}
