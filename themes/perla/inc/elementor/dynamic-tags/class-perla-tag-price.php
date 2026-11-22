<?php
/**
 * Elementor dynamic tag: Perla_Tag_Price.
 *
 * @package Perla
 */

defined( 'ABSPATH' ) || exit;

use Elementor\Controls_Manager;

/**
 * A price from the price list.
 */
class Perla_Tag_Price extends Perla_Text_Tag {

	/**
	 * Unique widget name.
	 */
	public function get_name() {
		return 'perla-price';
	}

	/**
	 * Title shown in the Elementor panel.
	 */
	public function get_title() {
		return __( 'Pris från prislistan', 'perla' );
	}

	/**
	 * Registers the tag controls.
	 */
	protected function register_controls() {
		$options = array();
		foreach ( get_posts(
			array(
				'post_type'      => 'perla_price',
				'posts_per_page' => 100,
			)
		) as $price ) {
			$options[ $price->ID ] = get_the_title( $price );
		}
		$this->add_control(
			'price_id',
			array(
				'label'   => __( 'Pris', 'perla' ),
				'type'    => Controls_Manager::SELECT,
				'options' => $options,
			)
		);
	}

	/**
	 * The tag value.
	 */
	protected function value() {
		$id = (int) $this->get_settings( 'price_id' );
		return $id ? perla_format_price( get_post_meta( $id, '_perla_price', true ), (string) get_post_meta( $id, '_perla_prefix', true ), (string) get_post_meta( $id, '_perla_unit', true ) ) : '';
	}
}
