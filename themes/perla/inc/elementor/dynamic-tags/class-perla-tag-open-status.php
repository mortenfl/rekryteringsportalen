<?php
/**
 * Elementor dynamic tag: Perla_Tag_Open_Status.
 *
 * @package Perla
 */

defined( 'ABSPATH' ) || exit;


/**
 * "Öppet nu – stänger kl. 19.00".
 */
class Perla_Tag_Open_Status extends Perla_Text_Tag {

	/**
	 * Unique widget name.
	 */
	public function get_name() {
		return 'perla-open-status';
	}

	/**
	 * Title shown in the Elementor panel.
	 */
	public function get_title() {
		return __( 'Öppet nu-status', 'perla' );
	}

	/**
	 * The tag value.
	 */
	protected function value() {
		return perla_open_status()['text'];
	}
}
