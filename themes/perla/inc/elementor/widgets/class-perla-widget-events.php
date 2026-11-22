<?php
/**
 * Elementor widget: Perla Events – upcoming workshops (expired dates hide automatically).
 *
 * @package Perla
 */

defined( 'ABSPATH' ) || exit;

use Elementor\Controls_Manager;

/**
 * Events widget.
 */
class Perla_Widget_Events extends Perla_Widget {

	/**
	 * Unique widget name.
	 */
	public function get_name() {
		return 'perla-events';
	}

	/**
	 * Title shown in the Elementor panel.
	 */
	public function get_title() {
		return __( 'Perla Events (workshops)', 'perla' );
	}

	/**
	 * Icon shown in the Elementor panel.
	 */
	public function get_icon() {
		return 'eicon-calendar';
	}

	/**
	 * Registers the content controls.
	 */
	protected function content_controls() {
		$this->content_section( __( 'Workshops', 'perla' ) );
		$this->common_content_controls( array(), 0 );
		$this->add_control(
			'limit',
			array(
				'label'   => __( 'Antal', 'perla' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => 6,
			)
		);
		$this->add_control(
			'page',
			array(
				'label'       => __( 'Endast för sidan (slug, valfritt)', 'perla' ),
				'type'        => Controls_Manager::TEXT,
				'placeholder' => 'smyckesworkshop',
			)
		);
		$this->add_control(
			'empty',
			array(
				'label'   => __( 'Text när inga datum finns', 'perla' ),
				'type'    => Controls_Manager::TEXT,
				'default' => __( 'Nya datum kommer snart – följ oss på Instagram.', 'perla' ),
			)
		);
		$this->end_controls_section();
	}

	/**
	 * Builds the widget HTML.
	 *
	 * @param array $s Settings.
	 * @return string
	 */
	protected function component( $s ) {
		return perla_render_events(
			array(
				'limit' => (int) $s['limit'],
				'page'  => $s['page'],
				'title' => $s['title'],
				'empty' => $s['empty'],
			)
		);
	}
}
