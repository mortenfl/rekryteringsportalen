<?php
/**
 * Elementor widget: Perla Menu – the café menu with allergen markings.
 *
 * @package Perla
 */

defined( 'ABSPATH' ) || exit;

use Elementor\Controls_Manager;

/**
 * Café menu widget.
 */
class Perla_Widget_Menu extends Perla_Widget {

	/**
	 * Unique widget name.
	 */
	public function get_name() {
		return 'perla-menu';
	}

	/**
	 * Title shown in the Elementor panel.
	 */
	public function get_title() {
		return __( 'Perla Menu (café)', 'perla' );
	}

	/**
	 * Icon shown in the Elementor panel.
	 */
	public function get_icon() {
		return 'eicon-menu-card';
	}

	/**
	 * Registers the content controls.
	 */
	protected function content_controls() {
		$this->content_section( __( 'Cafémeny', 'perla' ) );
		$this->common_content_controls(
			array(
				'columns' => __( 'Kolumner', 'perla' ),
				'list'    => __( 'Lista', 'perla' ),
			),
			0
		);
		$terms = get_terms(
			array(
				'taxonomy'   => 'perla_menu_cat',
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
		$this->switcher( 'allergens', __( 'Visa allergener', 'perla' ) );
		$this->end_controls_section();
	}

	/**
	 * Builds the widget HTML.
	 *
	 * @param array $s Settings.
	 * @return string
	 */
	protected function component( $s ) {
		return perla_render_menu(
			array(
				'cat'       => implode( ',', (array) $s['cat'] ),
				'layout'    => $s['layout'],
				'title'     => $s['title'],
				'allergens' => 'yes' === $s['allergens'],
			)
		);
	}
}
