<?php
/**
 * Elementor widget: Perla Gift Card – banner or purchase module (WooCommerce).
 *
 * @package Perla
 */

defined( 'ABSPATH' ) || exit;

use Elementor\Controls_Manager;

/**
 * Gift card widget.
 */
class Perla_Widget_Gift_Card extends Perla_Widget {

	/**
	 * Unique widget name.
	 */
	public function get_name() {
		return 'perla-gift-card';
	}

	/**
	 * Title shown in the Elementor panel.
	 */
	public function get_title() {
		return __( 'Perla Gift Card', 'perla' );
	}

	/**
	 * Icon shown in the Elementor panel.
	 */
	public function get_icon() {
		return 'eicon-gift';
	}

	/**
	 * Registers the content controls.
	 */
	protected function content_controls() {
		$this->content_section( __( 'Presentkort', 'perla' ) );
		$this->add_control(
			'display',
			array(
				'label'   => __( 'Visa', 'perla' ),
				'type'    => Controls_Manager::SELECT,
				'options' => array(
					'banner'   => __( 'Banner', 'perla' ),
					'products' => __( 'Köpmodul (belopp)', 'perla' ),
				),
				'default' => 'banner',
			)
		);
		$this->common_content_controls( array(), 5 );
		$this->update_control( 'title', array( 'default' => __( 'Presentkort', 'perla' ) ) );
		$this->add_control(
			'text',
			array(
				'label'     => __( 'Text', 'perla' ),
				'type'      => Controls_Manager::TEXTAREA,
				'default'   => 'Letar du efter en gåva som verkligen sticker ut och erbjuder en minnesvärd upplevelse? Ett presentkort från Perla, där du kan designa och skapa egna smycken, är ett perfekt val!',
				'condition' => array( 'display' => 'banner' ),
			)
		);
		$this->add_control(
			'image',
			array(
				'label'     => __( 'Bild', 'perla' ),
				'type'      => Controls_Manager::MEDIA,
				'condition' => array( 'display' => 'banner' ),
			)
		);
		$this->add_control(
			'button',
			array(
				'label'     => __( 'Knapptext', 'perla' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => __( 'Köp presentkort', 'perla' ),
				'condition' => array( 'display' => 'banner' ),
			)
		);
		$this->add_control(
			'link',
			array(
				'label'     => __( 'Länk', 'perla' ),
				'type'      => Controls_Manager::URL,
				'default'   => array( 'url' => home_url( '/presentkort/' ) ),
				'condition' => array( 'display' => 'banner' ),
			)
		);
		$this->add_control(
			'category',
			array(
				'label'     => __( 'Produktkategori (slug)', 'perla' ),
				'type'      => Controls_Manager::TEXT,
				'default'   => 'presenkort',
				'condition' => array( 'display' => 'products' ),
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
		if ( 'products' === $s['display'] ) {
			return perla_render_gift_cards(
				array(
					'category' => $s['category'],
					'columns'  => (int) ( $s['columns'] ?? 5 ),
					'title'    => $s['title'],
				)
			);
		}
		return perla_gift_card_banner(
			array(
				'title'  => $s['title'],
				'text'   => $s['text'],
				'image'  => $s['image']['id'] ?? ( $s['image']['url'] ?? '' ),
				'button' => $s['button'],
				'url'    => $s['link']['url'] ?? '',
			)
		);
	}
}
