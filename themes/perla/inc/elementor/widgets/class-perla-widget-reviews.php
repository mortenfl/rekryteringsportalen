<?php
/**
 * Elementor widget: Perla Reviews.
 *
 * @package Perla
 */

defined( 'ABSPATH' ) || exit;

use Elementor\Controls_Manager;

/**
 * Reviews widget.
 */
class Perla_Widget_Reviews extends Perla_Widget {

	/**
	 * Unique widget name.
	 */
	public function get_name() {
		return 'perla-reviews';
	}

	/**
	 * Title shown in the Elementor panel.
	 */
	public function get_title() {
		return __( 'Perla Reviews', 'perla' );
	}

	/**
	 * Icon shown in the Elementor panel.
	 */
	public function get_icon() {
		return 'eicon-testimonial-carousel';
	}

	/**
	 * Registers the content controls.
	 */
	protected function content_controls() {
		$this->content_section( __( 'Recensioner', 'perla' ) );
		$this->common_content_controls(
			array(
				'carousel' => __( 'Karusell', 'perla' ),
				'grid'     => __( 'Rutnät', 'perla' ),
			),
			3
		);
		$this->add_control(
			'limit',
			array(
				'label'   => __( 'Antal', 'perla' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => 6,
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
		return perla_render_reviews(
			array(
				'limit'   => (int) $s['limit'],
				'layout'  => $s['layout'],
				'columns' => (int) ( $s['columns'] ?? 3 ),
				'title'   => $s['title'],
			)
		);
	}
}
