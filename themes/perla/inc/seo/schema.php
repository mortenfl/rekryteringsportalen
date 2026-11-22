<?php
/**
 * Schema.org JSON-LD for local SEO.
 *
 * - LocalBusiness (CafeOrCoffeeShop + Store) on every page: address, opening hours, contact.
 * - FAQPage when an FAQ is rendered, Event for upcoming workshops.
 * - WebSite and BreadcrumbList only when no SEO plugin is active (they output their own).
 *
 * @package Perla
 */

defined( 'ABSPATH' ) || exit;

/**
 * Collects FAQ entries rendered on the page.
 *
 * @param string|null $question Question (null to read).
 * @param string      $answer   Answer.
 * @return array
 */
function perla_collect_faq( $question = null, $answer = '' ) {
	static $items = array();
	if ( null !== $question ) {
		$items[ md5( $question ) ] = array( $question, $answer );
	}
	return $items;
}

/**
 * Collects workshops rendered on the page.
 *
 * @param WP_Post|null           $event Event (null to read).
 * @param DateTimeImmutable|null $start Start.
 * @param DateTimeImmutable|null $end   End.
 * @param string                 $url   Booking URL.
 * @return array
 */
function perla_collect_event( $event = null, $start = null, $end = null, $url = '' ) {
	static $items = array();
	if ( $event ) {
		$items[ $event->ID ] = compact( 'event', 'start', 'end', 'url' );
	}
	return $items;
}

/**
 * The LocalBusiness node.
 *
 * @return array
 */
function perla_schema_business() {
	$same_as = array_values( array_filter( array( perla_mod( 'instagram' ), perla_mod( 'tiktok' ), perla_mod( 'youtube' ), perla_mod( 'facebook' ) ) ) );
	$logo    = has_custom_logo() ? wp_get_attachment_image_url( (int) get_theme_mod( 'custom_logo' ), 'full' ) : '';
	$image   = perla_image_url( perla_mod( 'hero_image' ), 'large' );
	$node    = array(
		'@type'                     => array( 'CafeOrCoffeeShop', 'Store' ),
		'@id'                       => home_url( '/#business' ),
		'name'                      => (string) perla_mod( 'business_name' ),
		'description'               => get_bloginfo( 'description' ),
		'url'                       => home_url( '/' ),
		'email'                     => (string) perla_mod( 'email' ),
		'telephone'                 => (string) perla_mod( 'phone' ),
		'priceRange'                => (string) perla_mod( 'price_range' ),
		'currenciesAccepted'        => 'SEK',
		'address'                   => array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => (string) perla_mod( 'street' ),
			'postalCode'      => (string) perla_mod( 'postcode' ),
			'addressLocality' => (string) perla_mod( 'city' ),
			'addressCountry'  => 'SE',
		),
		'openingHoursSpecification' => perla_opening_hours_schema(),
		'sameAs'                    => $same_as,
		'hasMap'                    => (string) perla_mod( 'map_url' ),
	);
	if ( $logo ) {
		$node['logo'] = $logo;
	}
	if ( $image ) {
		$node['image'] = $image;
	}
	if ( perla_mod( 'latitude' ) && perla_mod( 'longitude' ) ) {
		$node['geo'] = array(
			'@type'     => 'GeoCoordinates',
			'latitude'  => (float) perla_mod( 'latitude' ),
			'longitude' => (float) perla_mod( 'longitude' ),
		);
	}
	if ( Perla_Booking::url() ) {
		$node['potentialAction'] = array(
			'@type'  => 'ReserveAction',
			'target' => Perla_Booking::url(),
			'name'   => (string) perla_mod( 'header_cta_label' ),
		);
	}
	return array_filter(
		$node,
		static function ( $value ) {
			return '' !== $value && array() !== $value;
		}
	);
}

/**
 * Prints the JSON-LD graph in the footer (after components have registered FAQ/events).
 */
function perla_print_schema() {
	if ( ! apply_filters( 'perla_schema_enabled', true ) ) {
		return;
	}
	$graph   = array( perla_schema_business() );
	$has_seo = perla_seo_plugin_active();

	if ( ! $has_seo ) {
		$graph[] = array(
			'@type'           => 'WebSite',
			'@id'             => home_url( '/#website' ),
			'url'             => home_url( '/' ),
			'name'            => get_bloginfo( 'name' ),
			'inLanguage'      => get_bloginfo( 'language' ),
			'publisher'       => array( '@id' => home_url( '/#business' ) ),
			'potentialAction' => array(
				'@type'       => 'SearchAction',
				'target'      => home_url( '/?s={search_term_string}' ),
				'query-input' => 'required name=search_term_string',
			),
		);
		$trail   = perla_breadcrumb_trail();
		if ( count( $trail ) > 1 ) {
			$list = array();
			foreach ( $trail as $i => list( $label, $url ) ) {
				$item = array(
					'@type'    => 'ListItem',
					'position' => $i + 1,
					'name'     => $label,
				);
				if ( $url ) {
					$item['item'] = $url;
				}
				$list[] = $item;
			}
			$graph[] = array(
				'@type'           => 'BreadcrumbList',
				'itemListElement' => $list,
			);
		}
	}

	$faq = perla_collect_faq();
	if ( $faq ) {
		$graph[] = array(
			'@type'      => 'FAQPage',
			'mainEntity' => array_values(
				array_map(
					static function ( $item ) {
						return array(
							'@type'          => 'Question',
							'name'           => $item[0],
							'acceptedAnswer' => array(
								'@type' => 'Answer',
								'text'  => $item[1],
							),
						);
					},
					$faq
				)
			),
		);
	}

	foreach ( perla_collect_event() as $data ) {
		$price = (string) get_post_meta( $data['event']->ID, '_perla_price', true );
		$seats = (string) get_post_meta( $data['event']->ID, '_perla_seats', true );
		$event = array(
			'@type'               => 'Event',
			'name'                => get_the_title( $data['event'] ),
			'startDate'           => $data['start']->format( 'c' ),
			'endDate'             => $data['end'] ? $data['end']->format( 'c' ) : $data['start']->format( 'c' ),
			'eventAttendanceMode' => 'https://schema.org/OfflineEventAttendanceMode',
			'eventStatus'         => 'https://schema.org/EventScheduled',
			'location'            => array( '@id' => home_url( '/#business' ) ),
			'organizer'           => array( '@id' => home_url( '/#business' ) ),
			'description'         => get_the_excerpt( $data['event'] ),
		);
		if ( $price ) {
			$event['offers'] = array(
				'@type'         => 'Offer',
				'price'         => (float) str_replace( array( ' ', ',' ), array( '', '.' ), $price ),
				'priceCurrency' => 'SEK',
				'url'           => $data['url'] ? $data['url'] : get_permalink(),
				'availability'  => '0' === $seats ? 'https://schema.org/SoldOut' : 'https://schema.org/InStock',
			);
		}
		$graph[] = $event;
	}

	// Gift cards on the gift card page as an offer catalogue.
	if ( is_page( 'presentkort' ) && perla_has_woo() ) {
		$offers = array();
		foreach ( wc_get_products(
			array(
				'status'   => 'publish',
				'limit'    => 20,
				'category' => array( 'presenkort' ),
			)
		) as $product ) {
			$offers[] = array(
				'@type'         => 'Offer',
				'name'          => $product->get_name(),
				'price'         => (float) $product->get_price(),
				'priceCurrency' => 'SEK',
				'url'           => get_permalink( $product->get_id() ),
			);
		}
		if ( $offers ) {
			$graph[] = array(
				'@type'           => 'OfferCatalog',
				'name'            => __( 'Presentkort', 'perla' ),
				'itemListElement' => $offers,
			);
		}
	}

	echo "\n" . '<script type="application/ld+json">' . wp_json_encode(
		array(
			'@context' => 'https://schema.org',
			'@graph'   => $graph,
		),
		JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG
	) . '</script>' . "\n";
}
add_action( 'wp_footer', 'perla_print_schema', 20 );

/**
 * Meta description when no SEO plugin provides one: page excerpt, or the tagline.
 */
function perla_meta_description() {
	if ( perla_seo_plugin_active() ) {
		return;
	}
	$text = '';
	if ( is_front_page() ) {
		$text = get_bloginfo( 'description' );
	} elseif ( is_singular() ) {
		$text = has_excerpt() ? get_the_excerpt() : wp_trim_words( wp_strip_all_tags( strip_shortcodes( (string) get_post_field( 'post_content', get_queried_object_id() ) ) ), 28, '…' );
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$text = term_description();
	}
	$text = trim( wp_strip_all_tags( (string) $text ) );
	if ( '' === $text ) {
		$text = get_bloginfo( 'description' );
	}
	if ( $text ) {
		printf( '<meta name="description" content="%s">' . "\n", esc_attr( wp_html_excerpt( $text, 160, '…' ) ) );
	}
}
add_action( 'wp_head', 'perla_meta_description', 1 );
