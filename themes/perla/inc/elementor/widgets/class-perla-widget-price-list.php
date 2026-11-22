<?php
/**
 * Elementor widget: Perla Price List.
 *
 * @package Perla
 */

defined( 'ABSPATH' ) || exit;

use Elementor\Controls_Manager;

/**
 * Price list widget.
 */
class Perla_Widget_Price_List extends Perla_Widget {

	/**
	 * Unique widget name.
	 */
	public function get_name() {
		return 'perla-price-list';
	}

	/**
	 * Title shown in the Elementor panel.
	 */
	public function get_title() {
		return __( 'Perla Price List', 'perla' );
	}

	/**
	 * Icon shown in the Elementor panel.
	 */
	public function get_icon() {
		return 'eicon-price-list';
	}

	/**
	 * Registers the content controls.
	 */
	protected function content_controls() {
		$this->content_section( __( 'Prislista', 'perla' ) );
		$this->common_content_controls(
			array(
				'columns' => __( 'Två kolumner', 'perla' ),
				'table'   => __( 'Tabell', 'perla' ),
				'cards'   => __( 'Kort', 'perla' ),
			),
			0
		);
		$terms = get_terms(
			array(
				'taxonomy'   => 'perla_price_cat',
				'hide_empty' => false,
			)
		);
		$this->add_control(
			'cat',
			array(
				'label'       => __( 'Kategorier (tomt = alla)', 'perla' ),
				'type'        => Controls_Manager::SELECT2,
				'multiple'    => true,
				'options'     => is_array( $terms ) ? wp_list_pluck( $terms, 'name', 'slug' ) : array(),
				'label_block' => true,
			)
		);
		$this->switcher( 'show_titles', __( 'Visa kategorirubriker', 'perla' ) );
		$this->end_controls_section();
	}

	/**
	 * Builds the widget HTML.
	 *
	 * @param array $s Settings.
	 * @return string
	 */
	protected function component( $s ) {
		return perla_render_price_list(
			array(
				'cat'         => implode( ',', (array) $s['cat'] ),
				'layout'      => $s['layout'],
				'title'       => $s['title'],
				'show_titles' => 'yes' === $s['show_titles'],
			)
		);
	}
}
