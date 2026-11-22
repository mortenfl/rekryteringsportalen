<?php
/**
 * Elementor widget: Perla Gallery – masonry, grid or carousel with lightbox and filter.
 *
 * @package Perla
 */

defined( 'ABSPATH' ) || exit;

use Elementor\Controls_Manager;

/**
 * Gallery widget.
 */
class Perla_Widget_Gallery extends Perla_Widget {

	/**
	 * Unique widget name.
	 */
	public function get_name() {
		return 'perla-gallery';
	}

	/**
	 * Title shown in the Elementor panel.
	 */
	public function get_title() {
		return __( 'Perla Gallery', 'perla' );
	}

	/**
	 * Icon shown in the Elementor panel.
	 */
	public function get_icon() {
		return 'eicon-gallery-masonry';
	}

	/**
	 * Scripts the widget needs.
	 */
	public function get_script_depends() {
		return array( 'perla-gallery' );
	}

	/**
	 * Registers the content controls.
	 */
	protected function content_controls() {
		$this->content_section( __( 'Galleri', 'perla' ) );
		$this->common_content_controls(
			array(
				'masonry'  => __( 'Masonry', 'perla' ),
				'grid'     => __( 'Rutnät', 'perla' ),
				'carousel' => __( 'Karusell', 'perla' ),
			),
			4
		);
		$this->add_control(
			'source',
			array(
				'label'   => __( 'Bilder', 'perla' ),
				'type'    => Controls_Manager::SELECT,
				'options' => array(
					'category' => __( 'Från gallerikategorier', 'perla' ),
					'manual'   => __( 'Välj bilder', 'perla' ),
				),
				'default' => 'category',
			)
		);
		$terms = get_terms(
			array(
				'taxonomy'   => 'perla_gallery_cat',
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
				'condition'   => array( 'source' => 'category' ),
				'label_block' => true,
			)
		);
		$this->add_control(
			'images',
			array(
				'label'     => __( 'Bilder', 'perla' ),
				'type'      => Controls_Manager::GALLERY,
				'condition' => array( 'source' => 'manual' ),
			)
		);
		$this->add_control(
			'limit',
			array(
				'label'   => __( 'Antal bilder', 'perla' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => 12,
			)
		);
		$this->switcher( 'lightbox', __( 'Öppna större bild (lightbox)', 'perla' ) );
		$this->switcher( 'filter', __( 'Filterknappar per kategori', 'perla' ), '' );
		$this->end_controls_section();
	}

	/**
	 * Builds the widget HTML.
	 *
	 * @param array $s Settings.
	 * @return string
	 */
	protected function component( $s ) {
		$ids = 'manual' === $s['source'] ? implode( ',', wp_list_pluck( array_filter( (array) $s['images'], 'is_array' ), 'id' ) ) : '';
		return perla_render_gallery(
			array(
				'cat'      => 'category' === $s['source'] ? implode( ',', (array) $s['cat'] ) : '',
				'ids'      => $ids,
				'limit'    => (int) $s['limit'],
				'layout'   => $s['layout'],
				'columns'  => (int) ( $s['columns'] ?? 4 ),
				'lightbox' => 'yes' === $s['lightbox'],
				'title'    => $s['title'],
				'filter'   => 'yes' === $s['filter'],
			)
		);
	}
}
