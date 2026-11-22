<?php
/**
 * Elementor widget: Perla Inquiry – event, course, contact or booking request form.
 *
 * @package Perla
 */

defined( 'ABSPATH' ) || exit;

use Elementor\Controls_Manager;

/**
 * Inquiry form widget.
 */
class Perla_Widget_Inquiry extends Perla_Widget {

	/**
	 * Unique widget name.
	 */
	public function get_name() {
		return 'perla-inquiry';
	}

	/**
	 * Title shown in the Elementor panel.
	 */
	public function get_title() {
		return __( 'Perla Förfrågan', 'perla' );
	}

	/**
	 * Icon shown in the Elementor panel.
	 */
	public function get_icon() {
		return 'eicon-form-horizontal';
	}

	/**
	 * Registers the content controls.
	 */
	protected function content_controls() {
		$this->content_section( __( 'Formulär', 'perla' ) );
		$this->add_control(
			'form',
			array(
				'label'       => __( 'Typ', 'perla' ),
				'type'        => Controls_Manager::SELECT,
				'options'     => array(
					'event'   => __( 'Event (paket och fika från sidans upplevelsedata)', 'perla' ),
					'course'  => __( 'Kursanmälan (tider från sidan)', 'perla' ),
					'booking' => __( 'Bordsförfrågan', 'perla' ),
					'contact' => __( 'Kontakt', 'perla' ),
				),
				'default'     => 'event',
				'label_block' => true,
			)
		);
		$this->add_control(
			'subject',
			array(
				'label'       => __( 'Ämne i e-post och admin (valfritt)', 'perla' ),
				'type'        => Controls_Manager::TEXT,
				'description' => __( 'Tomt = sidans titel.', 'perla' ),
			)
		);
		$this->add_control(
			'button',
			array(
				'label'   => __( 'Knapptext', 'perla' ),
				'type'    => Controls_Manager::TEXT,
				'default' => __( 'Skicka', 'perla' ),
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
		return perla_inquiry_form(
			array(
				'form'    => $s['form'],
				'subject' => $s['subject'],
				'button'  => $s['button'],
				'page'    => get_the_ID(),
			)
		);
	}
}
