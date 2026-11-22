<?php
/**
 * PHP front page (used when the front page is not built with Elementor).
 *
 * Sections are rendered in the order chosen in Theme Adjustments → Startsida.
 *
 * @package Perla
 */

defined( 'ABSPATH' ) || exit;

/**
 * Whether the current front page is built with Elementor.
 *
 * @return bool
 */
function perla_front_is_elementor() {
	$id = (int) get_option( 'page_on_front' );
	if ( ! $id || ! did_action( 'elementor/loaded' ) ) {
		return false;
	}
	return 'builder' === get_post_meta( $id, '_elementor_edit_mode', true );
}

/**
 * Enabled sections in order.
 *
 * @return string[]
 */
function perla_front_section_order() {
	$order = explode( ',', perla_sanitize_section_order( (string) perla_mod( 'front_order' ) ) );
	return array_values(
		array_filter(
			$order,
			static function ( $key ) {
				return (bool) perla_mod( 'front_' . $key );
			}
		)
	);
}

/**
 * Renders one front page section.
 *
 * @param string $key Section key.
 * @return string
 */
function perla_front_section( $key ) {
	$inner = '';
	$class = 'perla-section perla-section--' . $key;
	switch ( $key ) {
		case 'hero':
			ob_start();
			get_template_part( 'template-parts/sections/hero' );
			return (string) ob_get_clean();

		case 'season':
			$title = (string) perla_mod( 'season_title' );
			if ( ! $title ) {
				return '';
			}
			ob_start();
			get_template_part( 'template-parts/sections/season' );
			return (string) ob_get_clean();

		case 'highlights':
			$inner = perla_render_highlights();
			break;

		case 'steps':
			$inner  = perla_render_steps();
			$class .= ' perla-section--surface';
			break;

		case 'experiences':
			$inner = perla_render_experiences(
				array(
					'featured' => true,
					'limit'    => (int) perla_mod( 'experiences_count' ),
					'title'    => __( 'Aktiviteter & Event', 'perla' ),
					'intro'    => __( 'Fira födelsedag, möhippa, babyshower eller ha ett event med företaget på Perla – En oförglömlig upplevelse fylld med kreativitet och gemenskap.', 'perla' ),
					'exclude'  => 0,
				)
			);
			if ( $inner ) {
				$events = get_page_by_path( 'events' );
				$inner .= $events ? '<p class="perla-section__more"><a class="perla-button perla-button--outline" href="' . esc_url( get_permalink( $events ) ) . '">' . esc_html__( 'Alla aktiviteter & event', 'perla' ) . '</a></p>' : '';
			}
			break;

		case 'prices':
			$list = perla_render_price_list( array( 'cat' => 'smycken' ) );
			if ( ! $list || str_contains( $list, 'perla-empty' ) ) {
				return '';
			}
			$prices = get_page_by_path( 'priser' );
			$inner  = '<div class="perla-split"><div>' . perla_section_heading( __( 'Priser', 'perla' ), 'h2', __( 'Till alla smycken kan du fritt välja mellan mer än 80 olika småpärlor, som ingår i priset. Det är gratis att boka bord på Perla, man betalar enbart för smycken man skapar.', 'perla' ) )
				. '<p class="perla-buttons">' . Perla_Booking::button() . ( $prices ? ' <a class="perla-button perla-button--outline" href="' . esc_url( get_permalink( $prices ) ) . '">' . esc_html__( 'Alla priser', 'perla' ) . '</a>' : '' ) . '</p></div>'
				. '<div class="perla-split__panel">' . $list . '</div></div>';
			$class .= ' perla-section--surface';
			break;

		case 'gift_card':
			ob_start();
			get_template_part( 'template-parts/sections/gift-card' );
			return (string) ob_get_clean();

		case 'gallery':
			$inner = perla_render_gallery(
				array(
					'limit'  => (int) perla_mod( 'gallery_count' ),
					'layout' => 'masonry',
					'title'  => __( 'Skapat hos Perla', 'perla' ),
				)
			);
			if ( $inner && perla_mod( 'instagram' ) ) {
				$inner .= '<p class="perla-section__more"><a class="perla-button perla-button--outline" href="' . esc_url( (string) perla_mod( 'instagram' ) ) . '" target="_blank" rel="noopener">' . perla_icon( 'instagram' ) . '<span>' . esc_html__( 'Mer inspiration på Instagram', 'perla' ) . '</span></a></p>';
			}
			break;

		case 'reviews':
			$inner = perla_render_reviews(
				array(
					'limit' => (int) perla_mod( 'reviews_count' ),
					'title' => __( 'Det här säger våra gäster', 'perla' ),
				)
			);
			break;

		case 'visit':
			$inner  = perla_section_heading( __( 'Välkommen till Perla', 'perla' ) ) . perla_render_visit( array( 'title' => '' ) );
			$class .= ' perla-section--surface';
			break;

		case 'newsletter':
			$inner = '<div class="perla-split perla-split--center"><div>' . perla_render_newsletter() . '</div><div class="perla-follow"><p class="perla-follow__title">' . esc_html__( 'Följ oss', 'perla' ) . '</p>' . perla_social_links() . '</div></div>';
			break;
	}

	if ( '' === trim( wp_strip_all_tags( $inner, true ) ) && ! str_contains( $inner, '<img' ) ) {
		return '';
	}
	return '<section class="' . esc_attr( $class ) . '"><div class="perla-container">' . $inner . '</div></section>';
}
