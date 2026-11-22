<?php
/**
 * Elementor dynamic tag: Perla_Tag_Hours_Today.
 *
 * @package Perla
 */

defined( 'ABSPATH' ) || exit;


/**
 * Today's opening hours.
 */
class Perla_Tag_Hours_Today extends Perla_Text_Tag {

	/**
	 * Unique widget name.
	 */
	public function get_name() {
		return 'perla-hours-today';
	}

	/**
	 * Title shown in the Elementor panel.
	 */
	public function get_title() {
		return __( 'Öppettider idag', 'perla' );
	}

	/**
	 * The tag value.
	 */
	protected function value() {
		$today = perla_hours_for_date( new DateTimeImmutable( 'now', perla_timezone() ) );
		return perla_format_ranges( $today['ranges'] );
	}
}
