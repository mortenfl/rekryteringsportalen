<?php
/**
 * Reusable components.
 *
 * Shortcodes, Elementor widgets and the PHP front page all call these functions, so a
 * price list looks and behaves the same wherever it is placed. Each returns HTML.
 *
 * @package Perla
 */

defined( 'ABSPATH' ) || exit;

/**
 * Section heading helper.
 *
 * @param string $title Title.
 * @param string $tag   Heading tag.
 * @param string $intro Optional intro text.
 * @return string
 */
function perla_section_heading( $title, $tag = 'h2', $intro = '' ) {
	if ( '' === (string) $title && '' === (string) $intro ) {
		return '';
	}
	$tag = in_array( $tag, array( 'h1', 'h2', 'h3', 'h4' ), true ) ? $tag : 'h2';
	$out = '<header class="perla-section-heading">';
	if ( $title ) {
		$out .= '<' . $tag . ' class="perla-section-heading__title">' . esc_html( $title ) . '</' . $tag . '>';
	}
	if ( $intro ) {
		$out .= '<p class="perla-section-heading__intro">' . wp_kses_post( $intro ) . '</p>';
	}
	return $out . '</header>';
}

/**
 * Terms of a taxonomy in admin order, optionally limited to one slug.
 *
 * @param string $taxonomy Taxonomy.
 * @param string $slugs    Comma separated slugs (empty = all).
 * @return WP_Term[]
 */
function perla_terms( $taxonomy, $slugs = '' ) {
	$args = array(
		'taxonomy'   => $taxonomy,
		'hide_empty' => true,
		'orderby'    => 'term_order',
	);
	if ( $slugs ) {
		$args['slug'] = array_map( 'sanitize_title', explode( ',', $slugs ) );
	}
	$terms = get_terms( $args );
	if ( is_wp_error( $terms ) ) {
		return array();
	}
	usort(
		$terms,
		static function ( $a, $b ) {
			return (int) get_term_meta( $a->term_id, 'perla_order', true ) <=> (int) get_term_meta( $b->term_id, 'perla_order', true );
		}
	);
	return $terms;
}

/**
 * Posts of a type within a term, in menu order.
 *
 * @param string  $post_type Post type.
 * @param string  $taxonomy  Taxonomy.
 * @param WP_Term $term      Term.
 * @return WP_Post[]
 */
function perla_posts_in_term( $post_type, $taxonomy, $term ) {
	return get_posts(
		array(
			'post_type'      => $post_type,
			'posts_per_page' => 100,
			'orderby'        => array(
				'menu_order' => 'ASC',
				'title'      => 'ASC',
			),
			'tax_query'      => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
				array(
					'taxonomy' => $taxonomy,
					'terms'    => $term->term_id,
				),
			),
		)
	);
}

/**
 * Price list.
 *
 * @param array $a cat (slugs), layout (columns|table|cards), title, show_titles.
 * @return string
 */
function perla_render_price_list( $a = array() ) {
	$a     = wp_parse_args(
		$a,
		array(
			'cat'         => '',
			'layout'      => 'columns',
			'title'       => '',
			'show_titles' => true,
		)
	);
	$terms = perla_terms( 'perla_price_cat', $a['cat'] );
	if ( ! $terms ) {
		return current_user_can( 'edit_posts' ) ? '<p class="perla-empty">' . esc_html__( 'Lägg till priser under Perla → Prislista.', 'perla' ) . '</p>' : '';
	}
	$out = perla_section_heading( $a['title'] ) . '<div class="perla-prices perla-prices--' . esc_attr( $a['layout'] ) . '">';
	foreach ( $terms as $term ) {
		$out .= '<section class="perla-prices__group">';
		if ( perla_bool( $a['show_titles'] ) ) {
			$tag  = $a['title'] ? 'h3' : 'h2';
			$out .= '<' . $tag . ' class="perla-prices__title">' . esc_html( $term->name ) . '</' . $tag . '>';
		}
		$out .= '<dl class="perla-prices__list">';
		foreach ( perla_posts_in_term( 'perla_price', 'perla_price_cat', $term ) as $item ) {
			$price = perla_format_price( get_post_meta( $item->ID, '_perla_price', true ), (string) get_post_meta( $item->ID, '_perla_prefix', true ), (string) get_post_meta( $item->ID, '_perla_unit', true ) );
			$desc  = (string) get_post_meta( $item->ID, '_perla_description', true );
			$out  .= '<div class="perla-prices__row"><dt>' . esc_html( get_the_title( $item ) ) . ( $desc ? '<span class="perla-prices__desc">' . esc_html( $desc ) . '</span>' : '' ) . '</dt><dd>' . esc_html( $price ) . '</dd></div>';
		}
		$out .= '</dl></section>';
	}
	return $out . '</div>';
}

/**
 * Café menu.
 *
 * @param array $a cat, layout (columns|list), allergens (bool), title.
 * @return string
 */
function perla_render_menu( $a = array() ) {
	$a     = wp_parse_args(
		$a,
		array(
			'cat'       => '',
			'layout'    => 'columns',
			'allergens' => true,
			'title'     => '',
		)
	);
	$terms = perla_terms( 'perla_menu_cat', $a['cat'] );
	if ( ! $terms ) {
		return current_user_can( 'edit_posts' ) ? '<p class="perla-empty">' . esc_html__( 'Lägg till menyrader under Perla → Cafémeny.', 'perla' ) . '</p>' : '';
	}
	$allergens = perla_allergens();
	$used      = array();
	$out       = perla_section_heading( $a['title'] ) . '<div class="perla-menu perla-menu--' . esc_attr( $a['layout'] ) . '">';
	foreach ( $terms as $term ) {
		$tag  = $a['title'] ? 'h3' : 'h2';
		$out .= '<section class="perla-menu__group"><' . $tag . ' class="perla-menu__title">' . esc_html( $term->name ) . '</' . $tag . '><ul class="perla-menu__list">';
		foreach ( perla_posts_in_term( 'perla_menu_item', 'perla_menu_cat', $term ) as $item ) {
			$price = (string) get_post_meta( $item->ID, '_perla_price', true );
			$desc  = (string) get_post_meta( $item->ID, '_perla_description', true );
			$tags  = '';
			if ( perla_bool( $a['allergens'] ) ) {
				foreach ( (array) get_post_meta( $item->ID, '_perla_allergens', true ) as $al ) {
					if ( isset( $allergens[ $al ] ) ) {
						$used[ $al ] = $allergens[ $al ];
						$tags       .= '<abbr class="perla-tag perla-tag--' . esc_attr( $al ) . '" title="' . esc_attr( $allergens[ $al ] ) . '">' . esc_html( mb_substr( $allergens[ $al ], 0, 1 ) ) . '</abbr>';
					}
				}
			}
			$out .= '<li class="perla-menu__item"><span class="perla-menu__name">' . esc_html( get_the_title( $item ) ) . $tags . '</span>'
				. ( $price ? '<span class="perla-menu__price">' . esc_html( perla_format_price( $price ) ) . '</span>' : '' )
				. ( $desc ? '<span class="perla-menu__desc">' . esc_html( $desc ) . '</span>' : '' ) . '</li>';
		}
		$out .= '</ul></section>';
	}
	$out .= '</div>';
	if ( $used ) {
		$legend = array();
		foreach ( $used as $key => $label ) {
			$legend[] = '<span class="perla-tag perla-tag--' . esc_attr( $key ) . '" aria-hidden="true">' . esc_html( mb_substr( $label, 0, 1 ) ) . '</span> ' . esc_html( $label );
		}
		$out .= '<p class="perla-menu__legend">' . implode( ' · ', $legend ) . '</p>';
	}
	return $out;
}

/**
 * FAQ accordion (native <details>, keyboard accessible without JS).
 *
 * @param array $a cat, limit, title, schema (bool), open_first (bool).
 * @return string
 */
function perla_render_faq( $a = array() ) {
	$a     = wp_parse_args(
		$a,
		array(
			'cat'        => '',
			'limit'      => 100,
			'title'      => '',
			'schema'     => true,
			'open_first' => false,
		)
	);
	$query = array(
		'post_type'      => 'perla_faq',
		'posts_per_page' => (int) $a['limit'],
		'orderby'        => array(
			'menu_order' => 'ASC',
			'date'       => 'ASC',
		),
	);
	if ( $a['cat'] ) {
		$query['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
			array(
				'taxonomy' => 'perla_faq_cat',
				'field'    => 'slug',
				'terms'    => array_map( 'sanitize_title', explode( ',', $a['cat'] ) ),
			),
		);
	}
	$items = get_posts( $query );
	if ( ! $items ) {
		return '';
	}
	$out = perla_section_heading( $a['title'] ) . '<div class="perla-faq">';
	foreach ( $items as $i => $item ) {
		$answer = apply_filters( 'the_content', $item->post_content ); // phpcs:ignore WordPress.NamingConventions.PrefixAllGlobals.NonPrefixedHooknameFound -- Core hook.
		$out   .= '<details class="perla-faq__item"' . ( 0 === $i && perla_bool( $a['open_first'] ) ? ' open' : '' ) . '>'
			. '<summary class="perla-faq__question"><span>' . esc_html( get_the_title( $item ) ) . '</span>' . perla_icon( 'chevron-down' ) . '</summary>'
			. '<div class="perla-faq__answer">' . $answer . '</div></details>';
		if ( perla_bool( $a['schema'] ) ) {
			perla_collect_faq( get_the_title( $item ), wp_strip_all_tags( $answer ) );
		}
	}
	return $out . '</div>';
}

/**
 * One experience card.
 *
 * @param WP_Post $post Page.
 * @param string  $tag  Heading tag.
 * @return string
 */
function perla_render_experience_card( $post, $tag = 'h3' ) {
	$exp   = perla_experience( $post->ID );
	$url   = get_permalink( $post );
	$price = $exp['price'] ? perla_format_price( $exp['price'], __( 'Från', 'perla' ), (string) $exp['unit'] ) : '';
	$img   = has_post_thumbnail( $post ) ? get_the_post_thumbnail(
		$post,
		'perla-card',
		array(
			'loading' => 'lazy',
			'alt'     => '',
		)
	) : '';
	$facts = array();
	if ( $exp['duration'] ) {
		$facts[] = perla_icon( 'clock' ) . esc_html( (string) $exp['duration'] );
	}
	if ( $exp['group_min'] ) {
		/* translators: %d: minimum group size */
		$facts[] = perla_icon( 'users' ) . esc_html( sprintf( __( 'Från %d personer', 'perla' ), (int) $exp['group_min'] ) );
	}
	if ( $exp['age'] ) {
		$facts[] = perla_icon( 'heart' ) . esc_html( (string) $exp['age'] );
	}

	$out  = '<article class="perla-card perla-card--experience">';
	$out .= $img ? '<div class="perla-card__media">' . $img . '</div>' : '';
	$out .= '<div class="perla-card__body">';
	$out .= '<' . $tag . ' class="perla-card__title"><a href="' . esc_url( $url ) . '" class="perla-card__link">' . esc_html( (string) $exp['label'] ) . '</a></' . $tag . '>';
	if ( $exp['summary'] ) {
		$out .= '<p class="perla-card__text">' . esc_html( wp_trim_words( (string) $exp['summary'], 28 ) ) . '</p>';
	}
	if ( $facts ) {
		$out .= '<ul class="perla-facts">' . implode( '', array_map( static fn( $f ) => '<li>' . $f . '</li>', $facts ) ) . '</ul>';
	}
	$out .= '<div class="perla-card__footer">' . ( $price ? '<span class="perla-card__price">' . esc_html( $price ) . '</span>' : '<span></span>' )
		. '<span class="perla-card__more" aria-hidden="true">' . esc_html__( 'Läs mer', 'perla' ) . perla_icon( 'arrow-right' ) . '</span></div>';
	return $out . '</div></article>';
}

/**
 * Experience cards.
 *
 * @param array $a featured, limit, columns, layout (grid|carousel), title, intro.
 * @return string
 */
function perla_render_experiences( $a = array() ) {
	$a     = wp_parse_args(
		$a,
		array(
			'featured' => false,
			'limit'    => -1,
			'columns'  => 3,
			'layout'   => 'grid',
			'title'    => '',
			'intro'    => '',
			'exclude'  => is_page() ? get_queried_object_id() : 0,
		)
	);
	$posts = perla_experiences(
		array(
			'featured' => perla_bool( $a['featured'] ),
			'limit'    => (int) $a['limit'],
			'exclude'  => (int) $a['exclude'],
		)
	);
	if ( ! $posts ) {
		return '';
	}
	$cards = array_map( 'perla_render_experience_card', $posts );
	return perla_section_heading( $a['title'], 'h2', $a['intro'] ) . perla_collection( $cards, $a['layout'], (int) $a['columns'], __( 'Upplevelser', 'perla' ) );
}

/**
 * Wraps items in a grid or an accessible scroll-snap carousel.
 *
 * @param string[] $items   Item HTML.
 * @param string   $layout  grid|carousel|masonry.
 * @param int      $columns Columns on desktop.
 * @param string   $label   Accessible label (carousel).
 * @return string
 */
function perla_collection( $items, $layout = 'grid', $columns = 3, $label = '' ) {
	$columns = max( 1, min( 6, $columns ) );
	if ( 'carousel' === $layout ) {
		$id   = wp_unique_id( 'perla-carousel-' );
		$out  = '<div class="perla-carousel" style="--perla-columns:' . (int) $columns . '" role="region" aria-roledescription="' . esc_attr__( 'karusell', 'perla' ) . '" aria-label="' . esc_attr( $label ) . '">';
		$out .= '<div class="perla-carousel__track" id="' . esc_attr( $id ) . '" tabindex="0">';
		foreach ( $items as $item ) {
			$out .= '<div class="perla-carousel__slide">' . $item . '</div>';
		}
		$out .= '</div><div class="perla-carousel__nav">'
			. '<button type="button" class="perla-carousel__prev" aria-controls="' . esc_attr( $id ) . '" aria-label="' . esc_attr__( 'Föregående', 'perla' ) . '">' . perla_icon( 'arrow-right' ) . '</button>'
			. '<button type="button" class="perla-carousel__next" aria-controls="' . esc_attr( $id ) . '" aria-label="' . esc_attr__( 'Nästa', 'perla' ) . '">' . perla_icon( 'arrow-right' ) . '</button>'
			. '</div></div>';
		return $out;
	}
	return '<div class="perla-grid perla-grid--' . esc_attr( $layout ) . '" style="--perla-columns:' . (int) $columns . '">' . implode( '', $items ) . '</div>';
}

/**
 * Package cards for an experience page.
 *
 * @param array $a page (ID), columns.
 * @return string
 */
function perla_render_packages( $a = array() ) {
	$a        = wp_parse_args(
		$a,
		array(
			'page'    => get_queried_object_id(),
			'columns' => 2,
			'title'   => '',
		)
	);
	$exp      = perla_experience( (int) $a['page'] );
	$packages = (array) $exp['packages'];
	if ( ! $packages ) {
		return '';
	}
	$items = array();
	foreach ( $packages as $pkg ) {
		$html = '<article class="perla-package"><h3 class="perla-package__title">' . esc_html( $pkg['name'] ) . '</h3>';
		if ( $pkg['items'] ) {
			$html .= '<ul class="perla-package__items">';
			foreach ( $pkg['items'] as $line ) {
				$html .= '<li>' . perla_icon( 'check' ) . '<span>' . esc_html( $line ) . '</span></li>';
			}
			$html .= '</ul>';
		}
		if ( $pkg['price'] ) {
			$html .= '<p class="perla-package__price">' . esc_html( perla_format_price( $pkg['price'], '', '' ) ) . ( $pkg['unit'] && 'kr' !== trim( $pkg['unit'], ' .' ) ? ' <span>' . esc_html( preg_replace( '/^kr\.?\s*/', '', $pkg['unit'] ) ) . '</span>' : '' ) . '</p>';
		}
		if ( ! empty( $pkg['note'] ) ) {
			$html .= '<p class="perla-package__note">' . esc_html( $pkg['note'] ) . '</p>';
		}
		$items[] = $html . '</article>';
	}
	return perla_section_heading( $a['title'] ) . perla_collection( $items, 'grid', (int) $a['columns'] );
}

/**
 * Upcoming workshops.
 *
 * @param array $a limit, page (slug), title, empty (text when none).
 * @return string
 */
function perla_render_events( $a = array() ) {
	$a      = wp_parse_args(
		$a,
		array(
			'limit' => 6,
			'page'  => '',
			'title' => '',
			'empty' => '',
		)
	);
	$events = perla_upcoming_events( (int) $a['limit'], (string) $a['page'] );
	if ( ! $events ) {
		return $a['empty'] ? '<p class="perla-empty">' . esc_html( $a['empty'] ) . '</p>' : '';
	}
	$tz  = perla_timezone();
	$out = perla_section_heading( $a['title'] ) . '<ul class="perla-events">';
	foreach ( $events as $event ) {
		$start = DateTimeImmutable::createFromFormat( 'Y-m-d H:i', (string) get_post_meta( $event->ID, '_perla_start', true ), $tz );
		$end   = DateTimeImmutable::createFromFormat( 'Y-m-d H:i', (string) get_post_meta( $event->ID, '_perla_end', true ), $tz );
		if ( ! $start ) {
			continue;
		}
		$seats = (string) get_post_meta( $event->ID, '_perla_seats', true );
		$price = (string) get_post_meta( $event->ID, '_perla_price', true );
		$url   = (string) get_post_meta( $event->ID, '_perla_book_url', true );
		$page  = (string) get_post_meta( $event->ID, '_perla_page', true );
		if ( ! $url && $page ) {
			$p   = get_page_by_path( $page );
			$url = $p ? get_permalink( $p ) . '#perla-form-1' : '';
		}
		$full = '0' === $seats;
		$time = wp_date( 'H.i', $start->getTimestamp(), $tz ) . ( $end && $end > $start ? '–' . wp_date( 'H.i', $end->getTimestamp(), $tz ) : '' );

		$out .= '<li class="perla-event' . ( $full ? ' is-full' : '' ) . '">'
			. '<time class="perla-event__date" datetime="' . esc_attr( $start->format( 'c' ) ) . '"><span class="perla-event__day">' . esc_html( wp_date( 'j', $start->getTimestamp(), $tz ) ) . '</span><span class="perla-event__month">' . esc_html( wp_date( 'M', $start->getTimestamp(), $tz ) ) . '</span></time>'
			. '<div class="perla-event__body"><h3 class="perla-event__title">' . esc_html( get_the_title( $event ) ) . '</h3>'
			. '<p class="perla-event__meta">' . esc_html( ucfirst( wp_date( 'l j F', $start->getTimestamp(), $tz ) ) . ' · ' . $time ) . ( $price ? ' · ' . esc_html( perla_format_price( $price ) ) : '' ) . '</p>'
			. ( has_excerpt( $event ) ? '<p class="perla-event__text">' . esc_html( get_the_excerpt( $event ) ) . '</p>' : '' )
			. '</div><div class="perla-event__cta">';
		if ( '' !== $seats ) {
			/* translators: %d: seats left */
			$out .= '<span class="perla-badge' . ( $full ? ' perla-badge--full' : '' ) . '">' . esc_html( $full ? __( 'Fullbokat', 'perla' ) : sprintf( _n( '%d plats kvar', '%d platser kvar', (int) $seats, 'perla' ), (int) $seats ) ) . '</span>';
		}
		if ( $url && ! $full ) {
			$out .= '<a class="perla-button perla-button--small" href="' . esc_url( $url ) . '">' . esc_html__( 'Boka plats', 'perla' ) . '</a>';
		}
		$out .= '</div></li>';
		perla_collect_event( $event, $start, $end, $url );
	}
	return $out . '</ul>';
}

/**
 * Star rating markup.
 *
 * @param int $rating 1–5.
 * @return string
 */
function perla_stars( $rating ) {
	$rating = max( 0, min( 5, (int) $rating ) );
	/* translators: %d: rating */
	$out = '<span class="perla-stars" role="img" aria-label="' . esc_attr( sprintf( __( '%d av 5 stjärnor', 'perla' ), $rating ) ) . '">';
	for ( $i = 1; $i <= 5; $i++ ) {
		$out .= '<span class="perla-stars__star' . ( $i <= $rating ? ' is-on' : '' ) . '" aria-hidden="true">★</span>';
	}
	return $out . '</span>';
}

/**
 * Reviews.
 *
 * @param array $a limit, layout (grid|carousel), columns, title.
 * @return string
 */
function perla_render_reviews( $a = array() ) {
	$a       = wp_parse_args(
		$a,
		array(
			'limit'   => 6,
			'layout'  => 'carousel',
			'columns' => 3,
			'title'   => '',
		)
	);
	$reviews = get_posts(
		array(
			'post_type'      => 'perla_review',
			'posts_per_page' => (int) $a['limit'],
			'orderby'        => array(
				'menu_order' => 'ASC',
				'date'       => 'DESC',
			),
		)
	);
	if ( ! $reviews ) {
		return '';
	}
	$items = array();
	foreach ( $reviews as $review ) {
		$rating  = (int) get_post_meta( $review->ID, '_perla_rating', true );
		$items[] = '<figure class="perla-review">' . perla_stars( $rating ? $rating : 5 )
			. '<blockquote class="perla-review__quote">' . wp_kses_post( wpautop( $review->post_content ) ) . '</blockquote>'
			. '<figcaption class="perla-review__author">' . esc_html( get_the_title( $review ) ) . '</figcaption></figure>';
	}
	return perla_section_heading( $a['title'] ) . perla_collection( $items, $a['layout'], (int) $a['columns'], __( 'Recensioner', 'perla' ) );
}

/**
 * Gallery from the media library (Gallerikategorier) or given IDs.
 *
 * @param array $a cat, ids, limit, layout (masonry|grid|carousel), columns, lightbox, title.
 * @return string
 */
function perla_render_gallery( $a = array() ) {
	$a     = wp_parse_args(
		$a,
		array(
			'cat'      => '',
			'ids'      => '',
			'limit'    => 12,
			'layout'   => 'masonry',
			'columns'  => 4,
			'lightbox' => true,
			'title'    => '',
			'filter'   => false,
		)
	);
	$query = array(
		'post_type'      => 'attachment',
		'post_status'    => 'inherit',
		'post_mime_type' => 'image',
		'posts_per_page' => (int) $a['limit'],
	);
	if ( $a['ids'] ) {
		$query['post__in'] = array_map( 'absint', is_array( $a['ids'] ) ? $a['ids'] : explode( ',', (string) $a['ids'] ) );
		$query['orderby']  = 'post__in';
	} else {
		$query['tax_query'] = array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_tax_query
			$a['cat'] ? array(
				'taxonomy' => 'perla_gallery_cat',
				'field'    => 'slug',
				'terms'    => array_map( 'sanitize_title', explode( ',', $a['cat'] ) ),
			) : array(
				'taxonomy' => 'perla_gallery_cat',
				'operator' => 'EXISTS',
			),
		);
	}
	$images = get_posts( $query );
	if ( ! $images ) {
		return '';
	}
	if ( perla_bool( $a['lightbox'] ) ) {
		wp_enqueue_script( 'perla-gallery' );
	}

	$filter = '';
	if ( perla_bool( $a['filter'] ) && ! $a['ids'] ) {
		$terms = perla_terms( 'perla_gallery_cat', $a['cat'] );
		if ( count( $terms ) > 1 ) {
			$filter = '<div class="perla-chips" role="group" aria-label="' . esc_attr__( 'Filtrera galleriet', 'perla' ) . '"><button type="button" class="perla-chip is-active" aria-pressed="true" data-filter="*">' . esc_html__( 'Alla', 'perla' ) . '</button>';
			foreach ( $terms as $term ) {
				$filter .= '<button type="button" class="perla-chip" aria-pressed="false" data-filter="' . esc_attr( $term->slug ) . '">' . esc_html( $term->name ) . '</button>';
			}
			$filter .= '</div>';
		}
	}

	$items = array();
	foreach ( $images as $image ) {
		$cats    = wp_get_object_terms( $image->ID, 'perla_gallery_cat', array( 'fields' => 'slugs' ) );
		$alt     = (string) get_post_meta( $image->ID, '_wp_attachment_image_alt', true );
		$full    = wp_get_attachment_image_url( $image->ID, 'large' );
		$caption = wp_get_attachment_caption( $image->ID );
		$img     = wp_get_attachment_image(
			$image->ID,
			'masonry' === $a['layout'] ? 'medium_large' : 'perla-card',
			false,
			array(
				'loading' => 'lazy',
				'alt'     => $alt,
			)
		);
		$inner   = perla_bool( $a['lightbox'] ) ? '<a href="' . esc_url( (string) $full ) . '" class="perla-gallery__link" data-perla-lightbox' . ( $caption ? ' data-caption="' . esc_attr( $caption ) . '"' : '' ) . '>' . $img . '<span class="screen-reader-text">' . esc_html__( 'Visa större bild', 'perla' ) . '</span></a>' : $img;
		$items[] = '<figure class="perla-gallery__item" data-cats="' . esc_attr( implode( ' ', is_array( $cats ) ? $cats : array() ) ) . '">' . $inner . '</figure>';
	}
	return perla_section_heading( $a['title'] ) . $filter . '<div class="perla-gallery">' . perla_collection( $items, $a['layout'], (int) $a['columns'], __( 'Galleri', 'perla' ) ) . '</div>';
}

/**
 * "Så funkar det" steps.
 *
 * @param array $a steps (array of icon/title/text), title, columns.
 * @return string
 */
function perla_render_steps( $a = array() ) {
	$a = wp_parse_args(
		$a,
		array(
			'steps'   => array(),
			'title'   => (string) perla_mod( 'steps_title' ),
			'columns' => 4,
		)
	);
	if ( ! $a['steps'] ) {
		for ( $i = 0; $i < 4; $i++ ) {
			$title = (string) perla_mod( "step_{$i}_title" );
			if ( '' !== $title ) {
				$a['steps'][] = array(
					'icon'  => (string) perla_mod( "step_{$i}_icon" ),
					'title' => $title,
					'text'  => (string) perla_mod( "step_{$i}_text" ),
				);
			}
		}
	}
	if ( ! $a['steps'] ) {
		return '';
	}
	$out = perla_section_heading( $a['title'] ) . '<ol class="perla-steps" style="--perla-columns:' . (int) $a['columns'] . '">';
	foreach ( $a['steps'] as $step ) {
		$out .= '<li class="perla-step"><span class="perla-step__icon">' . perla_icon( $step['icon'] ? $step['icon'] : 'sparkle', array( 'size' => 32 ) ) . '</span>'
			. '<h3 class="perla-step__title">' . esc_html( $step['title'] ) . '</h3>'
			. ( $step['text'] ? '<p class="perla-step__text">' . esc_html( $step['text'] ) . '</p>' : '' ) . '</li>';
	}
	return $out . '</ol>';
}

/**
 * Hours data for client-side "open now" (correct even behind a page cache).
 *
 * @return string JSON.
 */
function perla_hours_json() {
	$week = array();
	foreach ( array_keys( perla_weekdays() ) as $i => $key ) {
		$week[ ( $i + 1 ) % 7 ] = perla_parse_ranges( (string) perla_mod( 'hours_' . $key ) );
	}
	ksort( $week );
	$exceptions = array();
	foreach ( perla_upcoming_exceptions( 30 ) as $date => $exception ) {
		$exceptions[ $date ] = $exception['ranges'];
	}
	return (string) wp_json_encode(
		array(
			'tz'   => perla_timezone()->getName(),
			'week' => array_values( $week ),
			'exc'  => (object) $exceptions,
		)
	);
}

/**
 * "Öppet nu" badge.
 *
 * @return string
 */
function perla_render_open_status() {
	$status = perla_open_status();
	return '<p class="perla-status ' . ( $status['open'] ? 'is-open' : 'is-closed' ) . '" data-perla-status=\'' . esc_attr( perla_hours_json() ) . '\' aria-live="polite">'
		. '<span class="perla-status__dot" aria-hidden="true"></span><span class="perla-status__text">' . esc_html( $status['text'] ) . '</span></p>';
}

/**
 * Opening hours table.
 *
 * @param array $a status (bool), exceptions (bool), merge (bool), title, note (bool).
 * @return string
 */
function perla_render_opening_hours( $a = array() ) {
	$a   = wp_parse_args(
		$a,
		array(
			'status'     => true,
			'exceptions' => true,
			'merge'      => false,
			'title'      => '',
			'note'       => true,
		)
	);
	$out = perla_section_heading( $a['title'], 'h3' ) . '<div class="perla-hours">';
	if ( perla_bool( $a['status'] ) ) {
		$out .= perla_render_open_status();
	}
	$out .= '<table class="perla-hours__table"><caption class="screen-reader-text">' . esc_html__( 'Öppettider', 'perla' ) . '</caption><tbody>';
	foreach ( perla_weekly_rows( perla_bool( $a['merge'] ) ) as $row ) {
		$out .= '<tr class="' . ( $row['today'] ? 'is-today' : '' ) . ( $row['closed'] ? ' is-closed' : '' ) . '"><th scope="row">' . esc_html( $row['days'] ) . ( $row['today'] ? ' <span class="screen-reader-text">' . esc_html__( '(idag)', 'perla' ) . '</span>' : '' ) . '</th><td>' . esc_html( $row['hours'] ) . '</td></tr>';
	}
	$out .= '</tbody></table>';
	if ( perla_bool( $a['exceptions'] ) ) {
		$upcoming = perla_upcoming_exceptions( 21 );
		if ( $upcoming ) {
			$out .= '<div class="perla-hours__exceptions"><p class="perla-hours__exceptions-title">' . esc_html__( 'Avvikande öppettider', 'perla' ) . '</p><ul>';
			foreach ( $upcoming as $date => $exception ) {
				$ts   = ( new DateTimeImmutable( $date, perla_timezone() ) )->getTimestamp();
				$out .= '<li><span>' . esc_html( ucfirst( wp_date( 'l j F', $ts, perla_timezone() ) ) . ( $exception['label'] ? ' (' . $exception['label'] . ')' : '' ) ) . '</span> <span>' . esc_html( perla_format_ranges( $exception['ranges'] ) ) . '</span></li>';
			}
			$out .= '</ul></div>';
		}
	}
	$note = (string) perla_mod( 'hours_note' );
	if ( perla_bool( $a['note'] ) && $note ) {
		$out .= '<p class="perla-hours__note">' . esc_html( $note ) . '</p>';
	}
	return $out . '</div>';
}

/**
 * Street address lines.
 *
 * @return string
 */
function perla_address_html() {
	$street = (string) perla_mod( 'street' );
	$city   = trim( perla_mod( 'postcode' ) . ' ' . perla_mod( 'city' ) );
	if ( ! $street ) {
		return '';
	}
	$map = (string) perla_mod( 'map_url' );
	$adr = '<span>' . esc_html( $street ) . '</span><br><span>' . esc_html( $city ) . '</span>';
	return '<address class="perla-address">' . ( $map ? '<a href="' . esc_url( $map ) . '" target="_blank" rel="noopener">' . $adr . '<span class="screen-reader-text"> ' . esc_html__( '(öppnar karta i ny flik)', 'perla' ) . '</span></a>' : $adr ) . '</address>';
}

/**
 * Contact details list.
 *
 * @param array $a address, email, phone, social (bools).
 * @return string
 */
function perla_render_contact( $a = array() ) {
	$a     = wp_parse_args(
		$a,
		array(
			'address' => true,
			'email'   => true,
			'phone'   => true,
			'social'  => true,
			'title'   => '',
		)
	);
	$items = array();
	if ( perla_bool( $a['address'] ) && perla_address_html() ) {
		$items[] = '<li>' . perla_icon( 'map-pin' ) . perla_address_html() . '</li>';
	}
	$email = (string) perla_mod( 'email' );
	if ( perla_bool( $a['email'] ) && $email ) {
		$items[] = '<li>' . perla_icon( 'mail' ) . '<a href="mailto:' . esc_attr( antispambot( $email ) ) . '">' . esc_html( antispambot( $email ) ) . '</a></li>';
	}
	$phone = (string) perla_mod( 'phone' );
	if ( perla_bool( $a['phone'] ) && $phone ) {
		$items[] = '<li>' . perla_icon( 'phone' ) . '<a href="tel:' . esc_attr( preg_replace( '/[^\d+]/', '', $phone ) ) . '">' . esc_html( $phone ) . '</a></li>';
	}
	$out = perla_section_heading( $a['title'], 'h3' ) . '<ul class="perla-contact">' . implode( '', $items ) . '</ul>';
	if ( perla_bool( $a['social'] ) ) {
		$out .= perla_social_links();
	}
	return $out;
}

/**
 * Social media icon links.
 *
 * @return string
 */
function perla_social_links() {
	$networks = array(
		'instagram' => 'Instagram',
		'tiktok'    => 'TikTok',
		'youtube'   => 'YouTube',
		'facebook'  => 'Facebook',
	);
	$out      = '';
	foreach ( $networks as $key => $label ) {
		$url = (string) perla_mod( $key );
		if ( $url ) {
			/* translators: %s: social network */
			$out .= '<li><a href="' . esc_url( $url ) . '" target="_blank" rel="noopener" aria-label="' . esc_attr( sprintf( __( 'Perla på %s (öppnas i ny flik)', 'perla' ), $label ) ) . '">' . perla_icon( $key ) . '</a></li>';
		}
	}
	return $out ? '<ul class="perla-social">' . $out . '</ul>' : '';
}

/**
 * Map that loads only after a click or consent (no request to Google before that).
 *
 * @return string
 */
function perla_render_map() {
	if ( ! perla_mod( 'map_embed' ) || ! perla_mod( 'street' ) ) {
		return '';
	}
	$q      = rawurlencode( perla_mod( 'street' ) . ', ' . perla_mod( 'postcode' ) . ' ' . perla_mod( 'city' ) );
	$iframe = '<iframe src="https://www.google.com/maps?q=' . esc_attr( $q ) . '&amp;output=embed" title="' . esc_attr__( 'Karta som visar var Perla ligger', 'perla' ) . '" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>';
	if ( perla_has_consent( 'marketing' ) ) {
		return '<div class="perla-map">' . $iframe . '</div>';
	}
	wp_enqueue_script( 'perla-consent' );
	return '<div class="perla-map perla-embed--consent" data-perla-consent><template>' . $iframe . '</template>'
		. '<div class="perla-embed__placeholder">' . perla_icon( 'map-pin', array( 'size' => 32 ) )
		. '<p>' . esc_html__( 'Kartan visas från Google Maps, som kan sätta cookies.', 'perla' ) . '</p>'
		. '<button type="button" class="perla-button perla-button--outline perla-button--small" data-perla-consent-load>' . esc_html__( 'Visa karta', 'perla' ) . '</button>'
		. ( perla_mod( 'map_url' ) ? ' <a href="' . esc_url( (string) perla_mod( 'map_url' ) ) . '" target="_blank" rel="noopener">' . esc_html__( 'Öppna i Google Maps', 'perla' ) . '</a>' : '' )
		. '</div></div>';
}

/**
 * "Hitta hit": address, directions, hours and map.
 *
 * @param array $a title, map (bool).
 * @return string
 */
function perla_render_visit( $a = array() ) {
	$a          = wp_parse_args(
		$a,
		array(
			'title' => (string) perla_mod( 'business_name' ),
			'map'   => true,
		)
	);
	$directions = (string) perla_mod( 'directions' );
	$map        = perla_bool( $a['map'] ) ? perla_render_map() : '';
	$out        = '<div class="perla-visit' . ( $map ? ' has-map' : '' ) . '"><div class="perla-visit__info">';
	$out       .= $a['title'] ? '<h3 class="perla-visit__title">' . esc_html( $a['title'] ) . '</h3>' : '';
	if ( perla_mod( 'street' ) ) {
		/* translators: %s: street address */
		$out .= '<p class="perla-visit__lead">' . sprintf( esc_html__( 'Du hittar vårt smyckescafé på %s', 'perla' ), '<a href="' . esc_url( (string) perla_mod( 'map_url' ) ) . '" target="_blank" rel="noopener">' . esc_html( (string) perla_mod( 'street' ) ) . '</a>' ) . '</p>';
	}
	if ( $directions ) {
		$out .= '<p class="perla-visit__directions">' . perla_icon( 'tram' ) . '<span>' . esc_html( $directions ) . '</span></p>';
	}
	$out .= perla_render_contact( array( 'address' => false ) );
	$out .= '</div><div class="perla-visit__hours"><h3 class="perla-visit__title">' . esc_html__( 'Öppettider', 'perla' ) . '</h3>' . perla_render_opening_hours() . '</div>';
	$out .= $map ? '<div class="perla-visit__map">' . $map . '</div>' : '';
	return $out . '</div>';
}

/**
 * Gift cards from WooCommerce (category "presenkort"), with a link fallback.
 *
 * @param array $a category, columns, title.
 * @return string
 */
function perla_render_gift_cards( $a = array() ) {
	$a = wp_parse_args(
		$a,
		array(
			'category' => 'presenkort',
			'columns'  => 5,
			'title'    => '',
			'limit'    => 12,
		)
	);
	if ( ! perla_has_woo() ) {
		return '<p>' . esc_html__( 'Presentkort köper du i vår butik på Grevgatan 27.', 'perla' ) . '</p>';
	}
	$products = wc_get_products(
		array(
			'status'   => 'publish',
			'limit'    => (int) $a['limit'],
			'category' => array( sanitize_title( $a['category'] ) ),
			'orderby'  => 'price',
			'order'    => 'ASC',
		)
	);
	if ( ! $products ) {
		return '';
	}
	$items = array();
	foreach ( $products as $product ) {
		$items[] = '<article class="perla-giftcard">'
			. '<p class="perla-giftcard__amount">' . wp_kses_post( $product->get_price_html() ) . '</p>'
			. '<p class="perla-giftcard__name">' . esc_html( $product->get_name() ) . '</p>'
			. '<a class="perla-button perla-button--small" href="' . esc_url( $product->add_to_cart_url() ) . '" data-product_id="' . esc_attr( (string) $product->get_id() ) . '" rel="nofollow">' . esc_html__( 'Köp', 'perla' ) . '<span class="screen-reader-text"> ' . esc_html( wp_strip_all_tags( $product->get_name() . ' ' . wc_price( (float) $product->get_price() ) ) ) . '</span></a>'
			. '</article>';
	}
	return perla_section_heading( $a['title'] ) . perla_collection( $items, 'grid', (int) $a['columns'] );
}

/**
 * Newsletter: Mailchimp for WP form if active, otherwise a link to the newsletter page.
 *
 * @param array $a title, text, form_id.
 * @return string
 */
function perla_render_newsletter( $a = array() ) {
	$a   = wp_parse_args(
		$a,
		array(
			'title'   => __( 'Prenumerera på vårt nyhetsbrev', 'perla' ),
			'text'    => __( 'Få nyheter om workshops, kurser och event först.', 'perla' ),
			'form_id' => 0,
		)
	);
	$out = '<div class="perla-newsletter">' . perla_section_heading( $a['title'], 'h3', $a['text'] );
	if ( function_exists( 'mc4wp_show_form' ) ) {
		ob_start();
		mc4wp_show_form( (int) $a['form_id'] );
		$out .= (string) ob_get_clean();
	} else {
		$page = get_page_by_path( 'nyhetsbrev' );
		if ( $page && ! is_page( $page->ID ) ) {
			$out .= '<p><a class="perla-button perla-button--outline" href="' . esc_url( get_permalink( $page ) ) . '">' . esc_html__( 'Prenumerera', 'perla' ) . '</a></p>';
		}
	}
	return $out . '</div>';
}

/**
 * Instagram: a static grid of chosen images linking to the profile (no API, no tracking).
 *
 * @param array $a ids, cat, limit, title.
 * @return string
 */
function perla_render_instagram( $a = array() ) {
	$a       = wp_parse_args(
		$a,
		array(
			'ids'   => '',
			'cat'   => 'instagram',
			'limit' => 6,
			'title' => __( 'Följ oss på Instagram', 'perla' ),
		)
	);
	$profile = (string) perla_mod( 'instagram' );
	$gallery = perla_render_gallery(
		array(
			'ids'      => $a['ids'],
			'cat'      => $a['ids'] ? '' : $a['cat'],
			'limit'    => (int) $a['limit'],
			'layout'   => 'grid',
			'columns'  => 6,
			'lightbox' => false,
		)
	);
	$handle  = $profile ? '@' . trim( (string) wp_parse_url( $profile, PHP_URL_PATH ), '/' ) : '';
	$out     = '<div class="perla-instagram">' . perla_section_heading( $a['title'] );
	$out    .= $gallery;
	if ( $profile ) {
		$out .= '<p class="perla-instagram__cta"><a class="perla-button perla-button--outline" href="' . esc_url( $profile ) . '" target="_blank" rel="noopener">' . perla_icon( 'instagram' ) . '<span>' . esc_html( $handle ) . '</span></a></p>';
	}
	return $out . '</div>';
}

/**
 * Front page highlight cards (from Theme Adjustments).
 *
 * @param array $a columns, layout, cards (optional array to override).
 * @return string
 */
function perla_render_highlights( $a = array() ) {
	$a     = wp_parse_args(
		$a,
		array(
			'columns' => 3,
			'layout'  => 'grid',
			'cards'   => array(),
		)
	);
	$cards = $a['cards'];
	if ( ! $cards ) {
		for ( $i = 0; $i < PERLA_CARD_SLOTS; $i++ ) {
			$title = (string) perla_mod( "card_{$i}_title" );
			if ( '' === $title ) {
				continue;
			}
			$cards[] = array(
				'title' => $title,
				'text'  => (string) perla_mod( "card_{$i}_text" ),
				'label' => (string) perla_mod( "card_{$i}_label" ),
				'url'   => (string) perla_mod( "card_{$i}_url" ),
				'image' => perla_mod( "card_{$i}_image" ),
			);
		}
	}
	$items = array();
	foreach ( $cards as $card ) {
		$url     = perla_url( $card['url'] );
		$items[] = '<article class="perla-card perla-card--highlight">'
			. ( $card['image'] ? '<div class="perla-card__media">' . perla_image( $card['image'], 'perla-card', array( 'alt' => '' ) ) . '</div>' : '' )
			. '<div class="perla-card__body"><h3 class="perla-card__title">' . ( $url ? '<a class="perla-card__link" href="' . esc_url( $url ) . '">' . esc_html( $card['title'] ) . '</a>' : esc_html( $card['title'] ) ) . '</h3>'
			. ( $card['text'] ? '<p class="perla-card__text">' . esc_html( $card['text'] ) . '</p>' : '' )
			. ( $url && $card['label'] ? '<div class="perla-card__footer"><span class="perla-card__more" aria-hidden="true">' . esc_html( $card['label'] ) . perla_icon( 'arrow-right' ) . '</span></div>' : '' )
			. '</div></article>';
	}
	return perla_collection( $items, $a['layout'], (int) $a['columns'], __( 'Utvalt', 'perla' ) );
}

/**
 * Experience fact box (on experience pages).
 *
 * @param int $page_id Page ID.
 * @return string
 */
function perla_render_experience_facts( $page_id ) {
	$exp   = perla_experience( $page_id );
	$facts = array();
	if ( $exp['price'] ) {
		$facts[] = array( 'gem', __( 'Pris', 'perla' ), perla_format_price( $exp['price'], __( 'från', 'perla' ), (string) $exp['unit'] ) );
	}
	if ( $exp['duration'] ) {
		$facts[] = array( 'clock', __( 'Tid', 'perla' ), $exp['duration'] );
	}
	if ( $exp['group_min'] || $exp['group_max'] ) {
		$group = $exp['group_min'] && $exp['group_max']
			/* translators: 1: min, 2: max */
			? sprintf( __( '%1$d–%2$d personer', 'perla' ), (int) $exp['group_min'], (int) $exp['group_max'] )
			: ( $exp['group_min']
				/* translators: %d: min */
				? sprintf( __( 'Minst %d personer', 'perla' ), (int) $exp['group_min'] )
				/* translators: %d: max */
				: sprintf( __( 'Upp till %d personer', 'perla' ), (int) $exp['group_max'] ) );
		$facts[] = array( 'users', __( 'Grupp', 'perla' ), $group );
	}
	if ( $exp['age'] ) {
		$facts[] = array( 'heart', __( 'Ålder', 'perla' ), $exp['age'] );
	}
	$facts[] = array( 'map-pin', __( 'Plats', 'perla' ), trim( perla_mod( 'street' ) . ', ' . perla_mod( 'area' ), ', ' ) );

	$out = '<aside class="perla-facts-box" aria-label="' . esc_attr__( 'Fakta', 'perla' ) . '"><dl>';
	foreach ( $facts as list( $icon, $label, $value ) ) {
		$out .= '<div>' . perla_icon( $icon ) . '<dt>' . esc_html( $label ) . '</dt><dd>' . esc_html( (string) $value ) . '</dd></div>';
	}
	$out .= '</dl>';
	if ( $exp['includes'] ) {
		$out .= '<p class="perla-facts-box__subtitle">' . esc_html__( 'Det här ingår', 'perla' ) . '</p><ul class="perla-checklist">';
		foreach ( (array) $exp['includes'] as $line ) {
			$out .= '<li>' . perla_icon( 'check' ) . '<span>' . esc_html( $line ) . '</span></li>';
		}
		$out .= '</ul>';
	}
	$out .= '<div class="perla-facts-box__cta">';
	if ( 'inquiry' === $exp['cta'] ) {
		$out .= '<a class="perla-button" href="#perla-inquiry">' . esc_html__( 'Skicka förfrågan', 'perla' ) . '</a>';
	} else {
		$out .= Perla_Booking::button( array( 'label' => __( 'Boka bord', 'perla' ) ) );
	}
	return $out . '</div></aside>';
}

/**
 * Gift card banner (front page section and Elementor widget).
 *
 * @param array $a title, text, image, button, url.
 * @return string
 */
function perla_gift_card_banner( $a = array() ) {
	$page = get_page_by_path( 'presentkort' );
	$a    = wp_parse_args(
		$a,
		array(
			'title'  => __( 'Presentkort', 'perla' ),
			'text'   => 'Letar du efter en gåva som verkligen sticker ut och erbjuder en minnesvärd upplevelse? Ett presentkort från Perla, där du kan designa och skapa egna smycken, är ett perfekt val!',
			'image'  => PERLA_UPLOADS . '2025/11/Perla-Presentkort-scaled.jpg',
			'button' => __( 'Köp presentkort', 'perla' ),
			'url'    => $page ? get_permalink( $page ) : '',
		)
	);
	return '<div class="perla-banner">'
		. ( $a['image'] ? '<div class="perla-banner__media">' . perla_image( $a['image'], 'large', array( 'alt' => '' ) ) . '</div>' : '' )
		. '<div class="perla-banner__body">' . perla_icon( 'gift', array( 'size' => 36, 'class' => 'perla-banner__icon' ) ) // phpcs:ignore WordPress.Arrays.ArrayDeclarationSpacing.AssociativeArrayFound
		. ( $a['title'] ? '<h2 class="perla-banner__title">' . esc_html( $a['title'] ) . '</h2>' : '' )
		. ( $a['text'] ? '<p class="perla-banner__text">' . esc_html( $a['text'] ) . '</p>' : '' )
		. ( $a['url'] && $a['button'] ? '<p><a class="perla-button" href="' . esc_url( perla_url( $a['url'] ) ) . '">' . esc_html( $a['button'] ) . '</a></p>' : '' )
		. '</div></div>';
}
