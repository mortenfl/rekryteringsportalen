<?php
/**
 * Elementor widget: Perla Contact – address, hours and a map loaded after consent.
 *
 * @package Perla
 */

defined( 'ABSPATH' ) || exit;

use Elementor\Controls_Manager;

/**
 * Contact widget.
 */
class Perla_Widget_Contact extends Perla_Widget {

	/**
	 * Unique widget name.
	 */
	public function get_name() {
		return 'perla-contact';
	}

	/**
	 * Title shown in the Elementor panel.
	 */
	public function get_title() {
		return __( 'Perla Contact', 'perla' );
	}

	/**
	 * Icon shown in the Elementor panel.
	 */
	public function get_icon() {
		return 'eicon-map-pin';
	}

	/**
	 * Scripts the widget needs.
	 */
	public function get_script_depends() {
		return array( 'perla-consent' );
	}

	/**
	 * Registers the content controls.
	 */
	protected function content_controls() {
		$this->content_section( __( 'Kontakt', 'perla' ) );
		$this->add_control(
			'display',
			array(
				'label'   => __( 'Visa', 'perla' ),
				'type'    => Controls_Manager::SELECT,
				'options' => array(
					'visit'   => __( 'Hitta hit: adress, öppettider och karta', 'perla' ),
					'details' => __( 'Endast kontaktuppgifter', 'perla' ),
					'map'     => __( 'Endast karta', 'perla' ),
				),
				'default' => 'visit',
			)
		);
		$this->common_content_controls( array(), 0 );
		$this->switcher( 'map', __( 'Visa karta', 'perla' ) );
		$this->switcher( 'social', __( 'Visa sociala medier', 'perla' ) );
		$this->end_controls_section();
	}

	/**
	 * Builds the widget HTML.
	 *
	 * @param array $s Settings.
	 * @return string
	 */
	protected function component( $s ) {
		if ( 'map' === $s['display'] ) {
			return perla_render_map();
		}
		if ( 'details' === $s['display'] ) {
			return perla_render_contact(
				array(
					'title'  => $s['title'],
					'social' => 'yes' === $s['social'],
				)
			);
		}
		return perla_render_visit(
			array(
				'title' => $s['title'] ? $s['title'] : (string) perla_mod( 'business_name' ),
				'map'   => 'yes' === $s['map'],
			)
		);
	}
}
