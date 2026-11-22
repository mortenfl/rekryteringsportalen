<?php
/**
 * Shortcodes – the same components as the Elementor widgets, for the block editor and
 * for pages imported from perlasthlm.se.
 *
 * @package Perla
 */

defined( 'ABSPATH' ) || exit;

/**
 * Shortcode tag => [component callback, default attributes].
 *
 * @return array<string,array{0:callable,1:array}>
 */
function perla_shortcodes() {
	return array(
		'perla_booking'          => array(
			static fn( $a ) => Perla_Booking::render( $a ),
			array(
				'mode'   => (string) perla_mod( 'booking_embed_mode' ),
				'height' => 720,
			),
		),
		'perla_booking_button'   => array(
			static fn( $a ) => Perla_Booking::button(
				array(
					'label' => $a['label'],
					'class' => 'perla-button' . ( $a['style'] ? ' perla-button--' . sanitize_html_class( $a['style'] ) : '' ),
				)
			),
			array(
				'label' => (string) perla_mod( 'header_cta_label' ),
				'style' => '',
			),
		),
		'perla_inquiry'          => array(
			'perla_inquiry_form',
			array(
				'form'    => 'contact',
				'page'    => 0,
				'subject' => '',
				'button'  => __( 'Skicka', 'perla' ),
			),
		),
		'perla_price_list'       => array(
			'perla_render_price_list',
			array(
				'cat'         => '',
				'layout'      => 'columns',
				'title'       => '',
				'show_titles' => 'yes',
			),
		),
		'perla_menu'             => array(
			'perla_render_menu',
			array(
				'cat'       => '',
				'layout'    => 'columns',
				'allergens' => 'yes',
				'title'     => '',
			),
		),
		'perla_faq'              => array(
			'perla_render_faq',
			array(
				'cat'        => '',
				'limit'      => 100,
				'title'      => '',
				'schema'     => 'yes',
				'open_first' => 'no',
			),
		),
		'perla_experiences'      => array(
			'perla_render_experiences',
			array(
				'featured' => 'no',
				'limit'    => -1,
				'columns'  => 3,
				'layout'   => 'grid',
				'title'    => '',
				'intro'    => '',
			),
		),
		'perla_packages'         => array(
			'perla_render_packages',
			array(
				'page'    => 0,
				'columns' => 4,
				'title'   => '',
			),
		),
		'perla_events'           => array(
			'perla_render_events',
			array(
				'limit' => 6,
				'page'  => '',
				'title' => '',
				'empty' => '',
			),
		),
		'perla_reviews'          => array(
			'perla_render_reviews',
			array(
				'limit'   => 6,
				'layout'  => 'carousel',
				'columns' => 3,
				'title'   => '',
			),
		),
		'perla_gallery'          => array(
			'perla_render_gallery',
			array(
				'cat'      => '',
				'ids'      => '',
				'limit'    => 12,
				'layout'   => 'masonry',
				'columns'  => 4,
				'lightbox' => 'yes',
				'title'    => '',
				'filter'   => 'no',
			),
		),
		'perla_steps'            => array(
			'perla_render_steps',
			array(
				'title'   => (string) perla_mod( 'steps_title' ),
				'columns' => 4,
			),
		),
		'perla_opening_hours'    => array(
			'perla_render_opening_hours',
			array(
				'status'     => 'yes',
				'exceptions' => 'yes',
				'merge'      => 'no',
				'title'      => '',
				'note'       => 'yes',
			),
		),
		'perla_open_status'      => array( 'perla_render_open_status', array() ),
		'perla_visit'            => array(
			'perla_render_visit',
			array(
				'title' => (string) perla_mod( 'business_name' ),
				'map'   => 'yes',
			),
		),
		'perla_contact'          => array(
			'perla_render_contact',
			array(
				'address' => 'yes',
				'email'   => 'yes',
				'phone'   => 'yes',
				'social'  => 'yes',
				'title'   => '',
			),
		),
		'perla_gift_cards'       => array(
			'perla_render_gift_cards',
			array(
				'category' => 'presenkort',
				'columns'  => 5,
				'title'    => '',
				'limit'    => 12,
			),
		),
		'perla_newsletter'       => array(
			'perla_render_newsletter',
			array(
				'title'   => __( 'Prenumerera på vårt nyhetsbrev', 'perla' ),
				'text'    => __( 'Få nyheter om workshops, kurser och event först.', 'perla' ),
				'form_id' => 0,
			),
		),
		'perla_instagram'        => array(
			'perla_render_instagram',
			array(
				'ids'   => '',
				'cat'   => 'instagram',
				'limit' => 6,
				'title' => __( 'Följ oss på Instagram', 'perla' ),
			),
		),
		'perla_highlights'       => array(
			'perla_render_highlights',
			array(
				'columns' => 3,
				'layout'  => 'grid',
			),
		),
		'perla_social'           => array( static fn() => perla_social_links(), array() ),
		'perla_experience_facts' => array( static fn( $a ) => perla_render_experience_facts( (int) $a['page'] ), array( 'page' => 0 ) ),
	);
}

/**
 * Registers all shortcodes.
 */
function perla_register_shortcodes() {
	foreach ( perla_shortcodes() as $tag => list( $callback, $defaults ) ) {
		add_shortcode(
			$tag,
			static function ( $atts ) use ( $tag, $callback, $defaults ) {
				$atts = shortcode_atts( $defaults, (array) $atts, $tag );
				// "page" is a page ID for these shortcodes (for perla_events it is a slug).
				if ( in_array( $tag, array( 'perla_inquiry', 'perla_packages', 'perla_experience_facts' ), true ) && ! $atts['page'] ) {
					$atts['page'] = get_the_ID() ? get_the_ID() : get_queried_object_id();
				}
				return call_user_func( $callback, $atts );
			}
		);
	}
}
add_action( 'init', 'perla_register_shortcodes' );
