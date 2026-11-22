<?php
/**
 * Elementor widget: Perla FAQ – accordion with FAQPage schema.
 *
 * @package Perla
 */

defined( 'ABSPATH' ) || exit;

use Elementor\Controls_Manager;

/**
 * FAQ widget.
 */
class Perla_Widget_Faq extends Perla_Widget {

	/**
	 * Unique widget name.
	 */
	public function get_name() {
		return 'perla-faq';
	}

	/**
	 * Title shown in the Elementor panel.
	 */
	public function get_title() {
		return __( 'Perla FAQ', 'perla' );
	}

	/**
	 * Icon shown in the Elementor panel.
	 */
	public function get_icon() {
		return 'eicon-accordion';
	}

	/**
	 * Registers the content controls.
	 */
	protected function content_controls() {
		$this->content_section( __( 'FAQ', 'perla' ) );
		$this->common_content_controls( array(), 0 );
		$terms = get_terms(
			array(
				'taxonomy'   => 'perla_faq_cat',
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
		$this->add_control(
			'limit',
			array(
				'label'   => __( 'Antal', 'perla' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => 50,
			)
		);
		$this->switcher( 'open_first', __( 'Öppna första frågan', 'perla' ), '' );
		$this->switcher( 'schema', __( 'FAQ-schema för Google', 'perla' ) );
		$this->end_controls_section();
	}

	/**
	 * Builds the widget HTML.
	 *
	 * @param array $s Settings.
	 * @return string
	 */
	protected function component( $s ) {
		return perla_render_faq(
			array(
				'cat'        => implode( ',', (array) $s['cat'] ),
				'limit'      => (int) $s['limit'],
				'title'      => $s['title'],
				'schema'     => 'yes' === $s['schema'],
				'open_first' => 'yes' === $s['open_first'],
			)
		);
	}
}
