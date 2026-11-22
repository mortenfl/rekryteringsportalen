<?php
/**
 * Elementor widget: Perla Booking – booking embed/button via the booking adapter.
 *
 * @package Perla
 */

defined( 'ABSPATH' ) || exit;

use Elementor\Controls_Manager;

/**
 * Booking widget.
 */
class Perla_Widget_Booking extends Perla_Widget {

	/**
	 * Unique widget name.
	 */
	public function get_name() {
		return 'perla-booking';
	}

	/**
	 * Title shown in the Elementor panel.
	 */
	public function get_title() {
		return __( 'Perla Booking', 'perla' );
	}

	/**
	 * Icon shown in the Elementor panel.
	 */
	public function get_icon() {
		return 'eicon-calendar';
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
		$this->content_section( __( 'Bokning', 'perla' ) );
		$this->add_control(
			'notice',
			array(
				'type'            => Controls_Manager::RAW_HTML,
				'raw'             => esc_html__( 'Bokningssystemet väljs i Theme Adjustments → Bokning & förfrågningar (resOS är förvalt).', 'perla' ),
				'content_classes' => 'elementor-descriptor',
			)
		);
		$this->add_control(
			'display',
			array(
				'label'   => __( 'Visa', 'perla' ),
				'type'    => Controls_Manager::SELECT,
				'options' => array(
					'module' => __( 'Bokning (knapp + inbäddning)', 'perla' ),
					'button' => __( 'Endast knapp', 'perla' ),
				),
				'default' => 'module',
			)
		);
		$this->add_control(
			'mode',
			array(
				'label'     => __( 'Inbäddning laddas', 'perla' ),
				'type'      => Controls_Manager::SELECT,
				'options'   => array(
					''       => __( 'Enligt Theme Adjustments', 'perla' ),
					'click'  => __( 'Efter klick/samtycke', 'perla' ),
					'direct' => __( 'Direkt', 'perla' ),
					'none'   => __( 'Ingen inbäddning', 'perla' ),
				),
				'default'   => '',
				'condition' => array( 'display' => 'module' ),
			)
		);
		$this->add_control(
			'height',
			array(
				'label'     => __( 'Höjd på inbäddning (px)', 'perla' ),
				'type'      => Controls_Manager::NUMBER,
				'default'   => 720,
				'condition' => array( 'display' => 'module' ),
			)
		);
		$this->add_control(
			'label',
			array(
				'label'   => __( 'Knapptext', 'perla' ),
				'type'    => Controls_Manager::TEXT,
				'default' => (string) perla_mod( 'header_cta_label' ),
			)
		);
		$this->add_control(
			'size',
			array(
				'label'   => __( 'Knappstorlek', 'perla' ),
				'type'    => Controls_Manager::SELECT,
				'options' => array(
					''        => __( 'Normal', 'perla' ),
					'large'   => __( 'Stor', 'perla' ),
					'small'   => __( 'Liten', 'perla' ),
					'outline' => __( 'Kontur', 'perla' ),
				),
				'default' => '',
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
		if ( 'button' === $s['display'] ) {
			return Perla_Booking::button(
				array(
					'label' => $s['label'],
					'class' => 'perla-button' . ( $s['size'] ? ' perla-button--' . sanitize_html_class( $s['size'] ) : '' ),
				)
			);
		}
		$args = array( 'height' => (int) $s['height'] );
		if ( $s['mode'] ) {
			$args['mode'] = $s['mode'];
		}
		return Perla_Booking::render( $args );
	}
}
