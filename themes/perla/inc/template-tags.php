<?php
/**
 * Template tags: logo, menus, breadcrumbs, page header, post meta and pagination.
 *
 * @package Perla
 */

defined( 'ABSPATH' ) || exit;

/**
 * Prints the logo (custom logo or text logo).
 */
function perla_logo() {
	if ( has_custom_logo() ) {
		the_custom_logo();
		return;
	}
	$text = (string) perla_mod( 'logo_text' );
	printf(
		'<a class="perla-logo-text" href="%1$s" rel="home">%2$s<span class="screen-reader-text"> %3$s</span></a>',
		esc_url( home_url( '/' ) ),
		esc_html( $text ? $text : get_bloginfo( 'name' ) ),
		esc_html( (string) perla_mod( 'business_name' ) )
	);
}

/**
 * Fallback for the primary menu when none is assigned: top-level pages.
 *
 * @param array $args Menu args.
 */
function perla_menu_fallback( $args ) {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		return;
	}
	printf(
		'<ul class="%1$s"><li class="menu-item"><a href="%2$s">%3$s</a></li></ul>',
		esc_attr( $args['menu_class'] ?? 'menu' ),
		esc_url( admin_url( 'nav-menus.php' ) ),
		esc_html__( 'Skapa en meny', 'perla' )
	);
}

/**
 * Adds a toggle button to menu items with children (accessible sub menus).
 *
 * @param string   $output Item output.
 * @param WP_Post  $item   Menu item.
 * @param int      $depth  Depth.
 * @param stdClass $args   Args.
 * @return string
 */
function perla_submenu_toggle( $output, $item, $depth, $args ) {
	if ( 'primary' === ( $args->theme_location ?? '' ) && in_array( 'menu-item-has-children', (array) $item->classes, true ) ) {
		/* translators: %s: menu item */
		$label   = sprintf( __( 'Visa undermeny för %s', 'perla' ), wp_strip_all_tags( $item->title ) );
		$output .= '<button type="button" class="perla-submenu-toggle" aria-expanded="false" aria-label="' . esc_attr( $label ) . '">' . perla_icon( 'chevron-down' ) . '</button>';
	}
	return $output;
}
add_filter( 'walker_nav_menu_start_el', 'perla_submenu_toggle', 10, 4 );

/**
 * Menu items linking to "#perla-booking" always follow the booking adapter (resOS today).
 *
 * @param array   $atts Link attributes.
 * @param WP_Post $item Menu item.
 * @return array
 */
function perla_booking_menu_link( $atts, $item ) {
	if ( isset( $atts['href'] ) && str_ends_with( (string) $atts['href'], '#perla-booking' ) ) {
		$atts['href'] = Perla_Booking::url();
		if ( Perla_Booking::link_attrs() ) {
			$atts['target'] = '_blank';
			$atts['rel']    = 'noopener';
		}
	}
	return $atts;
}
add_filter( 'nav_menu_link_attributes', 'perla_booking_menu_link', 10, 2 );

/**
 * Breadcrumb trail as [ [ label, url ], … ].
 *
 * @return array<int,array{0:string,1:string}>
 */
function perla_breadcrumb_trail() {
	$trail = array( array( __( 'Hem', 'perla' ), home_url( '/' ) ) );
	if ( is_front_page() ) {
		return array();
	}
	$shop = function_exists( 'wc_get_page_id' ) ? (int) wc_get_page_id( 'shop' ) : 0;
	if ( $shop > 0 && function_exists( 'is_woocommerce' ) && is_woocommerce() ) {
		if ( is_shop() ) {
			$trail[] = array( get_the_title( $shop ), '' );
			return $trail;
		}
		$trail[] = array( get_the_title( $shop ), get_permalink( $shop ) );
		if ( is_product() ) {
			$terms = get_the_terms( get_queried_object_id(), 'product_cat' );
			if ( $terms && ! is_wp_error( $terms ) ) {
				$trail[] = array( $terms[0]->name, get_term_link( $terms[0] ) );
			}
			$trail[] = array( single_post_title( '', false ), '' );
		} else {
			$trail[] = array( single_term_title( '', false ), '' );
		}
		return $trail;
	}
	if ( is_page() ) {
		foreach ( array_reverse( get_post_ancestors( get_queried_object_id() ) ) as $ancestor ) {
			$trail[] = array( get_the_title( $ancestor ), get_permalink( $ancestor ) );
		}
		$trail[] = array( single_post_title( '', false ), '' );
	} elseif ( is_singular( 'post' ) ) {
		$blog = (int) get_option( 'page_for_posts' );
		if ( $blog ) {
			$trail[] = array( get_the_title( $blog ), get_permalink( $blog ) );
		}
		$trail[] = array( single_post_title( '', false ), '' );
	} elseif ( is_home() ) {
		$trail[] = array( single_post_title( '', false ), '' );
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$trail[] = array( single_term_title( '', false ), '' );
	} elseif ( is_search() ) {
		/* translators: %s: search query */
		$trail[] = array( sprintf( __( 'Sökresultat för "%s"', 'perla' ), get_search_query() ), '' );
	} elseif ( is_404() ) {
		$trail[] = array( __( 'Sidan hittades inte', 'perla' ), '' );
	} elseif ( is_archive() ) {
		$trail[] = array( wp_strip_all_tags( get_the_archive_title() ), '' );
	} elseif ( is_singular() ) {
		$trail[] = array( single_post_title( '', false ), '' );
	}
	return $trail;
}

/**
 * Prints breadcrumbs (uses the SEO plugin's breadcrumbs when available).
 */
function perla_breadcrumbs() {
	if ( ! perla_mod( 'breadcrumbs' ) || is_front_page() ) {
		return;
	}
	if ( function_exists( 'yoast_breadcrumb' ) && class_exists( 'WPSEO_Options' ) && WPSEO_Options::get( 'breadcrumbs-enable' ) ) {
		yoast_breadcrumb( '<nav class="perla-breadcrumbs" aria-label="' . esc_attr__( 'Brödsmulor', 'perla' ) . '">', '</nav>' );
		return;
	}
	if ( function_exists( 'rank_math_the_breadcrumbs' ) ) {
		echo '<nav class="perla-breadcrumbs" aria-label="' . esc_attr__( 'Brödsmulor', 'perla' ) . '">';
		rank_math_the_breadcrumbs();
		echo '</nav>';
		return;
	}
	$trail = perla_breadcrumb_trail();
	if ( count( $trail ) < 2 ) {
		return;
	}
	echo '<nav class="perla-breadcrumbs" aria-label="' . esc_attr__( 'Brödsmulor', 'perla' ) . '"><ol>';
	foreach ( $trail as $i => list( $label, $url ) ) {
		$last = count( $trail ) - 1 === $i;
		echo '<li>' . ( $url && ! $last ? '<a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a>' : '<span aria-current="page">' . esc_html( $label ) . '</span>' ) . '</li>';
	}
	echo '</ol></nav>';
}

/**
 * Page header with title, optional intro and breadcrumbs.
 *
 * @param array $args title, intro, image (attachment ID or URL), class.
 */
function perla_page_header( $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'title' => '',
			'intro' => '',
			'image' => 0,
			'class' => '',
		)
	);
	?>
	<header class="perla-page-header <?php echo esc_attr( $args['class'] . ( $args['image'] ? ' has-image' : '' ) ); ?>">
		<div class="perla-container">
			<?php perla_breadcrumbs(); ?>
			<h1 class="perla-page-header__title"><?php echo wp_kses_post( $args['title'] ); ?></h1>
			<?php if ( $args['intro'] ) : ?>
				<p class="perla-page-header__intro"><?php echo wp_kses_post( $args['intro'] ); ?></p>
			<?php endif; ?>
		</div>
		<?php if ( $args['image'] ) : ?>
			<div class="perla-page-header__media">
				<?php
				echo perla_image( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					$args['image'],
					'perla-hero',
					array(
						'loading'       => 'eager',
						'fetchpriority' => 'high',
						'alt'           => '',
					)
				);
				?>
			</div>
		<?php endif; ?>
	</header>
	<?php
}

/**
 * Post date and category.
 */
function perla_post_meta() {
	$cats = get_the_category_list( ', ' );
	printf(
		'<p class="perla-post-meta"><time datetime="%1$s">%2$s</time>%3$s</p>',
		esc_attr( get_the_date( 'c' ) ),
		esc_html( get_the_date() ),
		$cats ? ' · ' . wp_kses_post( $cats ) : ''
	);
}

/**
 * Archive pagination.
 */
function perla_pagination() {
	the_posts_pagination(
		array(
			'mid_size'           => 1,
			'prev_text'          => '<span aria-hidden="true">←</span> ' . esc_html__( 'Föregående', 'perla' ),
			'next_text'          => esc_html__( 'Nästa', 'perla' ) . ' <span aria-hidden="true">→</span>',
			'before_page_number' => '<span class="screen-reader-text">' . esc_html__( 'Sida', 'perla' ) . ' </span>',
		)
	);
}

/**
 * Copyright line with {year} replaced.
 *
 * @return string
 */
function perla_copyright() {
	return str_replace( '{year}', wp_date( 'Y' ), (string) perla_mod( 'footer_copyright' ) );
}
