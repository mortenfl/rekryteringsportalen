<?php
/**
 * Elementor widget: Perla Packages – package cards from the page's experience data.
 *
 * @package Perla
 */

defined( 'ABSPATH' ) || exit;

use Elementor\Controls_Manager;

/**
 * Packages widget.
 */
class Perla_Widget_Packages extends Perla_Widget {

	/**
	 * Unique widget name.
	 */
	public function get_name() {
		return 'perla-packages';
	}

	/**
	 * Title shown in the Elementor panel.
	 */
	public function get_title() {
		return __( 'Perla Paket', 'perla' );
	}

	/**
	 * Icon shown in the Elementor panel.
	 */
	public function get_icon() {
		return 'eicon-price-table';
	}

	/**
	 * Registers the content controls.
	 */
	protected function content_controls() {
		$this->content_section( __( 'Paket', 'perla' ) );
		$this->add_control(
			'notice',
			array(
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => esc_html__( 'Paketen redigeras i rutan "Upplevelse – uppgifter" när du redigerar sidan i WordPress.', 'perla' ),
				'content_classes' => 'elementor-descriptor',
			)
		);
		$this->common_content_controls( array(), 4 );
		$this->end_controls_section();
	}

	/**
	 * Builds the widget HTML.
	 *
	 * @param array $s Settings.
	 * @return string
	 */
	protected function component( $s ) {
		return perla_render_packages(
			array(
				'page'    => get_the_ID(),
				'columns' => (int) ( $s['columns'] ?? 4 ),
				'title'   => $s['title'],
			)
		);
	}
}
