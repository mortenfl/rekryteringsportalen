<?php
/**
 * Elementor widget: Perla Experiences – cards for pages using the experience template.
 *
 * @package Perla
 */

defined( 'ABSPATH' ) || exit;

use Elementor\Controls_Manager;

/**
 * Experiences widget.
 */
class Perla_Widget_Experiences extends Perla_Widget {

	/**
	 * Unique widget name.
	 */
	public function get_name() {
		return 'perla-experiences';
	}

	/**
	 * Title shown in the Elementor panel.
	 */
	public function get_title() {
		return __( 'Perla Experiences', 'perla' );
	}

	/**
	 * Icon shown in the Elementor panel.
	 */
	public function get_icon() {
		return 'eicon-posts-grid';
	}

	/**
	 * Registers the content controls.
	 */
	protected function content_controls() {
		$this->content_section( __( 'Upplevelser', 'perla' ) );
		$this->common_content_controls(
			array(
				'grid'     => __( 'Rutnät', 'perla' ),
				'carousel' => __( 'Karusell', 'perla' ),
			),
			3
		);
		$this->add_control(
			'intro',
			array(
				'label' => __( 'Ingress', 'perla' ),
				'type'  => Controls_Manager::TEXTAREA,
			)
		);
		$this->switcher( 'featured', __( 'Endast utvalda', 'perla' ), '' );
		$this->add_control(
			'limit',
			array(
				'label'   => __( 'Antal (-1 = alla)', 'perla' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => -1,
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
		return perla_render_experiences(
			array(
				'featured' => 'yes' === $s['featured'],
				'limit'    => (int) $s['limit'],
				'columns'  => (int) ( $s['columns'] ?? 3 ),
				'layout'   => $s['layout'],
				'title'    => $s['title'],
				'intro'    => $s['intro'],
			)
		);
	}
}
