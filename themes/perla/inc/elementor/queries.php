<?php
/**
 * Custom Query IDs for Elementor Pro's Posts and Loop Grid widgets.
 *
 * Enter the ID in the widget's Query → Query ID field:
 * - perla_upcoming_events      Workshops that have not ended, soonest first.
 * - perla_featured_experiences Pages with the experience template marked "utvald".
 * - perla_experiences          All experience pages.
 *
 * @package Perla
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'elementor/query/perla_upcoming_events',
	static function ( $query ) {
		$query->set( 'post_type', 'perla_event' );
		$query->set( 'meta_key', '_perla_start' );
		$query->set( 'orderby', 'meta_value' );
		$query->set( 'order', 'ASC' );
		$query->set(
			'meta_query',
			array(
				array(
					'key'     => '_perla_end',
					'value'   => ( new DateTimeImmutable( 'now', perla_timezone() ) )->format( 'Y-m-d H:i' ),
					'compare' => '>=',
				),
			)
		);
	}
);

/**
 * Limits a query to experience pages.
 *
 * @param WP_Query $query    Query.
 * @param bool     $featured Only featured.
 */
function perla_query_experiences( $query, $featured ) {
	$meta = array(
		array(
			'key'   => '_wp_page_template',
			'value' => 'templates/template-experience.php',
		),
	);
	if ( $featured ) {
		$meta[] = array(
			'key'   => '_perla_exp_featured',
			'value' => '1',
		);
	}
	$query->set( 'post_type', 'page' );
	$query->set( 'meta_query', $meta );
	$query->set(
		'orderby',
		array(
			'menu_order' => 'ASC',
			'title'      => 'ASC',
		)
	);
}

add_action(
	'elementor/query/perla_featured_experiences',
	static function ( $query ) {
		perla_query_experiences( $query, true );
	}
);
add_action(
	'elementor/query/perla_experiences',
	static function ( $query ) {
		perla_query_experiences( $query, false );
	}
);
