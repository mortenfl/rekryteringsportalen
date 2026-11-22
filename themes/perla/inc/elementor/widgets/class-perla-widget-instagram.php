<?php
/**
 * Elementor widget: Perla Instagram – static image grid linking to the profile.
 *
 * No Instagram API or tracking: images come from the media library.
 *
 * @package Perla
 */

defined( 'ABSPATH' ) || exit;

use Elementor\Controls_Manager;

/**
 * Instagram widget.
 */
class Perla_Widget_Instagram extends Perla_Widget {

	/**
	 * Unique widget name.
	 */
	public function get_name() {
		return 'perla-instagram';
	}

	/**
	 * Title shown in the Elementor panel.
	 */
	public function get_title() {
		return __( 'Perla Instagram', 'perla' );
	}

	/**
	 * Icon shown in the Elementor panel.
	 */
	public function get_icon() {
		return 'eicon-instagram-gallery';
	}

	/**
	 * Registers the content controls.
	 */
	protected function content_controls() {
		$this->content_section( __( 'Instagram', 'perla' ) );
		$this->common_content_controls( array(), 6 );
		$this->update_control( 'title', array( 'default' => __( 'Följ oss på Instagram', 'perla' ) ) );
		$this->add_control(
			'images',
			array(
				'label'       => __( 'Bilder', 'perla' ),
				'type'        => Controls_Manager::GALLERY,
				'description' => __( 'Tomt = bilder i gallerikategorin "instagram".', 'perla' ),
			)
		);
		$this->add_control(
			'limit',
			array(
				'label'   => __( 'Antal', 'perla' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => 6,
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
		return perla_render_instagram(
			array(
				'ids'   => implode( ',', wp_list_pluck( array_filter( (array) $s['images'], 'is_array' ), 'id' ) ),
				'limit' => (int) $s['limit'],
				'title' => $s['title'],
			)
		);
	}
}
