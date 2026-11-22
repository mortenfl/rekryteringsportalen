<?php
/**
 * Elementor widget: Perla Highlights – image cards with text and link.
 *
 * @package Perla
 */

defined( 'ABSPATH' ) || exit;

use Elementor\Controls_Manager;
use Elementor\Repeater;

/**
 * Highlight cards widget.
 */
class Perla_Widget_Highlights extends Perla_Widget {

	/**
	 * Unique widget name.
	 */
	public function get_name() {
		return 'perla-highlights';
	}

	/**
	 * Title shown in the Elementor panel.
	 */
	public function get_title() {
		return __( 'Perla Highlights (kort)', 'perla' );
	}

	/**
	 * Icon shown in the Elementor panel.
	 */
	public function get_icon() {
		return 'eicon-call-to-action';
	}

	/**
	 * Registers the content controls.
	 */
	protected function content_controls() {
		$this->content_section( __( 'Kort', 'perla' ) );
		$this->common_content_controls(
			array(
				'grid'     => __( 'Rutnät', 'perla' ),
				'carousel' => __( 'Karusell', 'perla' ),
			),
			3
		);
		$this->switcher( 'from_theme', __( 'Använd korten från Theme Adjustments', 'perla' ) );

		$repeater = new Repeater();
		$repeater->add_control(
			'card_title',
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
		$repeater->add_control(
			'image',
			array(
				'label' => __( 'Bild', 'perla' ),
				'type'  => Controls_Manager::MEDIA,
			)
		);
		$repeater->add_control(
			'label',
			array(
				'label'   => __( 'Länktext', 'perla' ),
				'type'    => Controls_Manager::TEXT,
				'default' => __( 'Läs mer', 'perla' ),
			)
		);
		$repeater->add_control(
			'link',
			array(
				'label' => __( 'Länk', 'perla' ),
				'type'  => Controls_Manager::URL,
			)
		);
		$this->add_control(
			'cards',
			array(
				'label'       => __( 'Kort', 'perla' ),
				'type'        => Controls_Manager::REPEATER,
				'fields'      => $repeater->get_controls(),
				'title_field' => '{{{ card_title }}}',
				'condition'   => array( 'from_theme!' => 'yes' ),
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
		$cards = array();
		if ( 'yes' !== $s['from_theme'] ) {
			foreach ( (array) $s['cards'] as $card ) {
				$cards[] = array(
					'title' => $card['card_title'],
					'text'  => $card['text'],
					'label' => $card['label'],
					'url'   => $card['link']['url'] ?? '',
					'image' => ! empty( $card['image']['id'] ) ? $card['image']['id'] : ( $card['image']['url'] ?? '' ),
				);
			}
		}
		$html = perla_render_highlights(
			array(
				'columns' => (int) ( $s['columns'] ?? 3 ),
				'layout'  => $s['layout'],
				'cards'   => $cards,
			)
		);
		return perla_section_heading( $s['title'] ) . $html;
	}
}
