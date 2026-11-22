<?php
/**
 * Content types: prices, café menu, workshops (dated), reviews, FAQ and inquiries,
 * plus a gallery category for media.
 *
 * Experiences (födelsedag, möhippa …) are ordinary pages using the "Upplevelse" template,
 * so their existing URLs on perlasthlm.se stay the same.
 *
 * @package Perla
 */

defined( 'ABSPATH' ) || exit;

/**
 * Shared labels helper.
 *
 * @param string $singular Singular.
 * @param string $plural   Plural.
 * @param string $menu     Menu name.
 * @return array
 */
function perla_type_labels( $singular, $plural, $menu = '' ) {
	return array(
		'name'               => $plural,
		'singular_name'      => $singular,
		'menu_name'          => $menu ? $menu : $plural,
		'add_new'            => __( 'Lägg till', 'perla' ),
		/* translators: %s: item name */
		'add_new_item'       => sprintf( __( 'Lägg till %s', 'perla' ), mb_strtolower( $singular ) ),
		/* translators: %s: item name */
		'edit_item'          => sprintf( __( 'Redigera %s', 'perla' ), mb_strtolower( $singular ) ),
		/* translators: %s: item name */
		'new_item'           => sprintf( __( 'Ny %s', 'perla' ), mb_strtolower( $singular ) ),
		/* translators: %s: items name */
		'search_items'       => sprintf( __( 'Sök %s', 'perla' ), mb_strtolower( $plural ) ),
		'not_found'          => __( 'Inget hittades', 'perla' ),
		'not_found_in_trash' => __( 'Inget hittades i papperskorgen', 'perla' ),
		'all_items'          => $plural,
	);
}

/**
 * Registers post types and taxonomies.
 */
function perla_register_types() {
	$private = array(
		'public'              => false,
		'show_ui'             => true,
		'show_in_rest'        => true,
		'exclude_from_search' => true,
		'publicly_queryable'  => false,
		'has_archive'         => false,
		'rewrite'             => false,
		'show_in_menu'        => 'perla',
	);

	register_post_type(
		'perla_price',
		array_merge(
			$private,
			array(
				'labels'   => perla_type_labels( __( 'Pris', 'perla' ), __( 'Prislista', 'perla' ) ),
				'supports' => array( 'title', 'page-attributes' ),
			)
		)
	);
	register_post_type(
		'perla_menu_item',
		array_merge(
			$private,
			array(
				'labels'   => perla_type_labels( __( 'Menyrad', 'perla' ), __( 'Cafémeny', 'perla' ) ),
				'supports' => array( 'title', 'page-attributes', 'thumbnail' ),
			)
		)
	);
	register_post_type(
		'perla_event',
		array_merge(
			$private,
			array(
				'labels'   => perla_type_labels( __( 'Workshop/datum', 'perla' ), __( 'Workshops & datum', 'perla' ) ),
				'supports' => array( 'title', 'excerpt', 'thumbnail' ),
			)
		)
	);
	register_post_type(
		'perla_review',
		array_merge(
			$private,
			array(
				'labels'   => perla_type_labels( __( 'Recension', 'perla' ), __( 'Recensioner', 'perla' ) ),
				'supports' => array( 'title', 'editor', 'page-attributes' ),
			)
		)
	);
	register_post_type(
		'perla_faq',
		array_merge(
			$private,
			array(
				'labels'   => perla_type_labels( __( 'Fråga', 'perla' ), __( 'FAQ', 'perla' ) ),
				'supports' => array( 'title', 'editor', 'page-attributes' ),
			)
		)
	);

	$tax = array(
		'public'            => false,
		'show_ui'           => true,
		'show_in_rest'      => true,
		'show_admin_column' => true,
		'hierarchical'      => true,
		'rewrite'           => false,
	);
	register_taxonomy( 'perla_price_cat', 'perla_price', $tax + array( 'labels' => perla_type_labels( __( 'Priskategori', 'perla' ), __( 'Priskategorier', 'perla' ) ) ) );
	register_taxonomy( 'perla_menu_cat', 'perla_menu_item', $tax + array( 'labels' => perla_type_labels( __( 'Menykategori', 'perla' ), __( 'Menykategorier', 'perla' ) ) ) );
	register_taxonomy( 'perla_faq_cat', 'perla_faq', $tax + array( 'labels' => perla_type_labels( __( 'FAQ-kategori', 'perla' ), __( 'FAQ-kategorier', 'perla' ) ) ) );
	register_taxonomy(
		'perla_gallery_cat',
		'attachment',
		array_merge(
			$tax,
			array(
				'labels'                => perla_type_labels( __( 'Galleri', 'perla' ), __( 'Gallerikategorier', 'perla' ) ),
				'update_count_callback' => '_update_generic_term_count',
			)
		)
	);
}
add_action( 'init', 'perla_register_types' );

/**
 * Top-level "Perla" admin menu that groups the content types.
 */
function perla_admin_menu() {
	add_menu_page(
		__( 'Perla', 'perla' ),
		__( 'Perla', 'perla' ),
		'edit_posts',
		'perla',
		'perla_getting_started_page',
		'dashicons-heart',
		25
	);
	add_submenu_page( 'perla', __( 'Kom igång', 'perla' ), __( 'Kom igång', 'perla' ), 'edit_posts', 'perla', 'perla_getting_started_page', 0 );
	add_submenu_page( 'perla', __( 'Gallerikategorier', 'perla' ), __( 'Gallerikategorier', 'perla' ), 'upload_files', 'edit-tags.php?taxonomy=perla_gallery_cat&post_type=attachment' );
}
add_action( 'admin_menu', 'perla_admin_menu', 9 );

/**
 * Upcoming (not yet ended) workshops.
 *
 * @param int    $limit Max number.
 * @param string $page  Optional page slug the workshop belongs to.
 * @return WP_Post[]
 */
function perla_upcoming_events( $limit = 6, $page = '' ) {
	$now  = ( new DateTimeImmutable( 'now', perla_timezone() ) )->format( 'Y-m-d H:i' );
	$args = array(
		'post_type'      => 'perla_event',
		'posts_per_page' => $limit,
		'meta_key'       => '_perla_start', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
		'orderby'        => 'meta_value',
		'order'          => 'ASC',
		// _perla_end is always saved (it defaults to the start time), so one comparison hides past dates.
		'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
			'relation' => 'AND',
			array(
				'key'     => '_perla_end',
				'value'   => $now,
				'compare' => '>=',
				'type'    => 'CHAR',
			),
		),
	);
	if ( $page ) {
		$args['meta_query'][] = array(
			'key'   => '_perla_page',
			'value' => sanitize_title( $page ),
		);
	}
	return get_posts( $args );
}
