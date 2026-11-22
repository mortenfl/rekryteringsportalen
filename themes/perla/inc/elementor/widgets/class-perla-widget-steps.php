<?php
/**
 * Elementor widget: Perla Steps – "Så funkar det".
 *
 * @package Perla
 */

defined( 'ABSPATH' ) || exit;

use Elementor\Controls_Manager;
use Elementor\Repeater;

/**
 * Steps widget.
 */
class Perla_Widget_Steps extends Perla_Widget {

	/**
	 * Unique widget name.
	 */
	public function get_name() {
		return 'perla-steps';
	}

	/**
	 * Title shown in the Elementor panel.
	 */
	public function get_title() {
		return __( 'Perla Steps', 'perla' );
	}

	/**
	 * Icon shown in the Elementor panel.
	 */
	public function get_icon() {
		return 'eicon-number-field';
	}

	/**
	 * Registers the content controls.
	 */
	protected function content_controls() {
		$this->content_section( __( 'Steg', 'perla' ) );
		$this->common_content_controls( array(), 4 );
		$this->update_control( 'title', array( 'default' => (string) perla_mod( 'steps_title' ) ) );

		$repeater = new Repeater();
		$icons    = array_keys( perla_icon_paths() );
		$repeater->add_control(
			'icon',
			array(
				'label'   => __( 'Ikon', 'perla' ),
				'type'    => Controls_Manager::SELECT,
				'options' => array_combine( $icons, $icons ),
				'default' => 'sparkle',
			)
		);
		$repeater->add_control(
			'step_title',
			array(
				'label'       => __( 'Rubrik', 'perla' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
			)
		);
		$repeater->add_control(
			'text',
			array(
				'label' => __( 'Text', 'perla' ),
				'type'  => Controls_Manager::TEXTAREA,
			)
		);
		$defaults = array();
		foreach ( perla_default_steps() as $step ) {
			$defaults[] = array(
				'icon'       => $step['icon'],
				'step_title' => $step['title'],
				'text'       => $step['text'],
			);
		}
		$this->add_control(
			'steps',
			array(
				'label'       => __( 'Steg', 'perla' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'default'     => $defaults,
				'title_field' => '{{{ step_title }}}',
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
		$steps = array();
		foreach ( (array) $s['steps'] as $step ) {
			$steps[] = array(
				'icon'  => $step['icon'],
				'title' => $step['step_title'],
				'text'  => $step['text'],
			);
		}
		return perla_render_steps(
			array(
				'steps'   => $steps,
				'title'   => $s['title'],
				'columns' => (int) ( $s['columns'] ?? 4 ),
			)
		);
	}
}
