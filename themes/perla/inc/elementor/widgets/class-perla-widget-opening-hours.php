<?php
/**
 * Elementor widget: Perla Opening Hours – weekly hours and "Öppet nu".
 *
 * @package Perla
 */

defined( 'ABSPATH' ) || exit;

use Elementor\Controls_Manager;

/**
 * Opening hours widget.
 */
class Perla_Widget_Opening_Hours extends Perla_Widget {

	/**
	 * Unique widget name.
	 */
	public function get_name() {
		return 'perla-opening-hours';
	}

	/**
	 * Title shown in the Elementor panel.
	 */
	public function get_title() {
		return __( 'Perla Opening Hours', 'perla' );
	}

	/**
	 * Icon shown in the Elementor panel.
	 */
	public function get_icon() {
		return 'eicon-clock-o';
	}

	/**
	 * Registers the content controls.
	 */
	protected function content_controls() {
		$this->content_section( __( 'Öppettider', 'perla' ) );
		$this->add_control(
			'notice',
			array(
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => esc_html__( 'Tiderna ändras i Theme Adjustments → Öppettider.', 'perla' ),
				'content_classes' => 'elementor-descriptor',
			)
		);
		$this->common_content_controls( array(), 0 );
		$this->add_control(
			'display',
			array(
				'label'   => __( 'Visa', 'perla' ),
				'type'    => Controls_Manager::SELECT,
				'options' => array(
					'table'  => __( 'Veckoschema', 'perla' ),
					'status' => __( 'Endast "Öppet nu"', 'perla' ),
				),
				'default' => 'table',
			)
		);
		$this->switcher( 'status', __( 'Visa "Öppet nu"', 'perla' ) );
		$this->switcher( 'exceptions', __( 'Visa avvikande dagar', 'perla' ) );
		$this->switcher( 'merge', __( 'Slå ihop dagar med samma tider', 'perla' ), '' );
		$this->switcher( 'note', __( 'Visa notis', 'perla' ) );
		$this->end_controls_section();
	}

	/**
	 * Builds the widget HTML.
	 *
	 * @param array $s Settings.
	 * @return string
	 */
	protected function component( $s ) {
		if ( 'status' === $s['display'] ) {
			return perla_render_open_status();
		}
		return perla_render_opening_hours(
			array(
				'status'     => 'yes' === $s['status'],
				'exceptions' => 'yes' === $s['exceptions'],
				'merge'      => 'yes' === $s['merge'],
				'note'       => 'yes' === $s['note'],
				'title'      => $s['title'],
			)
		);
	}
}
