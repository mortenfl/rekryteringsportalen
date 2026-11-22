<?php
/**
 * Elementor dynamic tag: Perla_Text_Tag.
 *
 * @package Perla
 */

defined( 'ABSPATH' ) || exit;

use Elementor\Core\DynamicTags\Tag;
use Elementor\Modules\DynamicTags\Module as Tags;

/**
 * Base for simple text tags.
 */
abstract class Perla_Text_Tag extends Tag {

	/**
	 * Dynamic tag group.
	 */
	public function get_group() {
		return 'perla';
	}

	/**
	 * Dynamic tag categories.
	 */
	public function get_categories() {
		return array( Tags::TEXT_CATEGORY );
	}

	/**
	 * Value to print.
	 *
	 * @return string
	 */
	abstract protected function value();

	/**
	 * See parent class.
	 */
	public function render() {
		echo esc_html( $this->value() );
	}
}
