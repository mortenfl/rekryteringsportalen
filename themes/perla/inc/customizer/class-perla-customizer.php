<?php
/**
 * Theme Adjustments: a Customizer panel driven by one schema.
 *
 * The schema is also used by export/import (sanitizing imported values) and by the
 * live preview (CSS custom properties update without a reload).
 *
 * @package Perla
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registers the Theme Adjustments panel.
 */
class Perla_Customizer {

	/**
	 * Hooks.
	 */
	public static function init() {
		add_action( 'customize_register', array( __CLASS__, 'register' ) );
		add_action( 'customize_preview_init', array( __CLASS__, 'preview_assets' ) );
		add_action( 'customize_controls_enqueue_scripts', array( __CLASS__, 'control_assets' ) );
	}

	/**
	 * Sections in the panel.
	 *
	 * @return array<string,array{title:string,description?:string}>
	 */
	public static function sections() {
		return array(
			'perla_colors'      => array( 'title' => __( 'Färger', 'perla' ) ),
			'perla_typography'  => array( 'title' => __( 'Typografi', 'perla' ) ),
			'perla_shape'       => array( 'title' => __( 'Form, knappar & avstånd', 'perla' ) ),
			'perla_header'      => array( 'title' => __( 'Header', 'perla' ) ),
			'perla_footer'      => array( 'title' => __( 'Sidfot', 'perla' ) ),
			'perla_business'    => array(
				'title'       => __( 'Företag & kontakt', 'perla' ),
				'description' => __( 'Används i sidfot, kontaktsidor, karta och i schema.org för lokal SEO.', 'perla' ),
			),
			'perla_hours'       => array(
				'title'       => __( 'Öppettider', 'perla' ),
				'description' => __( 'Skriv tider som 15:00-19:00. Lämna tomt för stängt. Flera pass: 10:00-13:00, 14:00-18:00.', 'perla' ),
			),
			'perla_booking'     => array( 'title' => __( 'Bokning & förfrågningar', 'perla' ) ),
			'perla_front'       => array(
				'title'       => __( 'Startsida', 'perla' ),
				'description' => __( 'Gäller startsidan när den inte är byggd med Elementor.', 'perla' ),
			),
			'perla_front_cards' => array( 'title' => __( 'Startsida – utvalda kort', 'perla' ) ),
			'perla_front_steps' => array( 'title' => __( 'Startsida – så funkar det', 'perla' ) ),
			'perla_content'     => array( 'title' => __( 'Innehåll & webbshop', 'perla' ) ),
			'perla_performance' => array( 'title' => __( 'Prestanda', 'perla' ) ),
		);
	}

	/**
	 * The full settings schema.
	 *
	 * @return array<string,array<string,mixed>>
	 */
	public static function schema() {
		static $schema = null;
		if ( null !== $schema ) {
			return $schema;
		}

		$schemes = array();
		foreach ( perla_color_schemes() as $key => $scheme ) {
			$schemes[ $key ] = $scheme['label'];
		}
		$schemes['custom'] = __( 'Egna färger', 'perla' );
		$fonts             = wp_list_pluck( perla_fonts(), 'label' );
		$yes_no            = array( 'type' => 'checkbox' );

		$s = array(
			// Colours.
			'perla_color_scheme'           => array(
				'section'     => 'perla_colors',
				'type'        => 'select',
				'label'       => __( 'Färgschema', 'perla' ),
				'description' => __( 'Väljer du ett schema fylls färgerna nedan i. Ändrar du en färg blir schemat "Egna färger".', 'perla' ),
				'choices'     => $schemes,
			),
			'perla_color_primary'          => array( 'section' => 'perla_colors', 'type' => 'color', 'label' => __( 'Primär (rosa guld) – ikoner, länkar, detaljer', 'perla' ) ),
			'perla_color_primary_strong'   => array( 'section' => 'perla_colors', 'type' => 'color', 'label' => __( 'Primär, mörk – knappar med vit text (kontrast AA)', 'perla' ) ),
			'perla_color_accent'           => array( 'section' => 'perla_colors', 'type' => 'color', 'label' => __( 'Accent (ljus rosa guld)', 'perla' ) ),
			'perla_color_bg'               => array( 'section' => 'perla_colors', 'type' => 'color', 'label' => __( 'Bakgrund', 'perla' ) ),
			'perla_color_surface'          => array( 'section' => 'perla_colors', 'type' => 'color', 'label' => __( 'Ytor (pärlvit)', 'perla' ) ),
			'perla_color_heading'          => array( 'section' => 'perla_colors', 'type' => 'color', 'label' => __( 'Rubriker', 'perla' ) ),
			'perla_color_text'             => array( 'section' => 'perla_colors', 'type' => 'color', 'label' => __( 'Brödtext', 'perla' ) ),
			'perla_color_muted'            => array( 'section' => 'perla_colors', 'type' => 'color', 'label' => __( 'Dämpad text', 'perla' ) ),
			'perla_color_border'           => array( 'section' => 'perla_colors', 'type' => 'color', 'label' => __( 'Kanter och linjer', 'perla' ) ),
			'perla_color_sale'             => array( 'section' => 'perla_colors', 'type' => 'color', 'label' => __( 'Rea / kampanj', 'perla' ) ),
			'perla_gradient_enable'        => array( 'section' => 'perla_colors', 'label' => __( 'Metallisk rosa guld-toning på detaljer (avdelare, ikoner)', 'perla' ) ) + $yes_no,

			// Typography.
			'perla_font_heading'           => array( 'section' => 'perla_typography', 'type' => 'select', 'label' => __( 'Typsnitt för rubriker', 'perla' ), 'choices' => $fonts ),
			'perla_font_body'              => array( 'section' => 'perla_typography', 'type' => 'select', 'label' => __( 'Typsnitt för brödtext', 'perla' ), 'choices' => $fonts ),
			'perla_font_size_base'         => array( 'section' => 'perla_typography', 'type' => 'number', 'label' => __( 'Basstorlek (px)', 'perla' ), 'attrs' => array( 'min' => 14, 'max' => 22, 'step' => 1 ) ),
			'perla_type_scale'             => array(
				'section' => 'perla_typography',
				'type'    => 'select',
				'label'   => __( 'Typografisk skala', 'perla' ),
				'choices' => array(
					'1.2'   => __( 'Liten (1,2)', 'perla' ),
					'1.25'  => __( 'Mellan (1,25)', 'perla' ),
					'1.333' => __( 'Stor (1,333)', 'perla' ),
				),
			),
			'perla_line_height'            => array( 'section' => 'perla_typography', 'type' => 'number', 'label' => __( 'Radavstånd', 'perla' ), 'attrs' => array( 'min' => 1.2, 'max' => 2, 'step' => 0.05 ) ),
			'perla_heading_weight'         => array(
				'section' => 'perla_typography',
				'type'    => 'select',
				'label'   => __( 'Vikt för rubriker', 'perla' ),
				'choices' => array(
					'400' => __( 'Normal', 'perla' ),
					'500' => __( 'Medium', 'perla' ),
					'600' => __( 'Halvfet', 'perla' ),
				),
			),
			'perla_heading_uppercase'      => array( 'section' => 'perla_typography', 'label' => __( 'Versaler i rubriker', 'perla' ) ) + $yes_no,
			'perla_heading_letter_spacing' => array( 'section' => 'perla_typography', 'type' => 'number', 'label' => __( 'Teckenavstånd i rubriker (em)', 'perla' ), 'attrs' => array( 'min' => -0.05, 'max' => 0.3, 'step' => 0.01 ) ),

			// Shape.
			'perla_radius_button'          => array( 'section' => 'perla_shape', 'type' => 'number', 'label' => __( 'Hörnradie knappar (px, 999 = pill)', 'perla' ), 'attrs' => array( 'min' => 0, 'max' => 999 ) ),
			'perla_radius_card'            => array( 'section' => 'perla_shape', 'type' => 'number', 'label' => __( 'Hörnradie kort och bilder (px)', 'perla' ), 'attrs' => array( 'min' => 0, 'max' => 48 ) ),
			'perla_radius_input'           => array( 'section' => 'perla_shape', 'type' => 'number', 'label' => __( 'Hörnradie formulärfält (px)', 'perla' ), 'attrs' => array( 'min' => 0, 'max' => 30 ) ),
			'perla_shadow'                 => array(
				'section' => 'perla_shape',
				'type'    => 'select',
				'label'   => __( 'Skuggor', 'perla' ),
				'choices' => array(
					'none'   => __( 'Inga', 'perla' ),
					'soft'   => __( 'Mjuka', 'perla' ),
					'medium' => __( 'Tydliga', 'perla' ),
				),
			),
			'perla_card_style'             => array(
				'section' => 'perla_shape',
				'type'    => 'select',
				'label'   => __( 'Kortstil', 'perla' ),
				'choices' => array(
					'shadow'  => __( 'Skugga', 'perla' ),
					'border'  => __( 'Tunn ram', 'perla' ),
					'minimal' => __( 'Minimal', 'perla' ),
					'overlay' => __( 'Text på bild', 'perla' ),
				),
			),
			'perla_button_style'           => array(
				'section' => 'perla_shape',
				'type'    => 'select',
				'label'   => __( 'Knappstil', 'perla' ),
				'choices' => array(
					'filled'  => __( 'Fylld', 'perla' ),
					'outline' => __( 'Kontur', 'perla' ),
				),
			),
			'perla_button_hover'           => array(
				'section' => 'perla_shape',
				'type'    => 'select',
				'label'   => __( 'Hover-effekt på knappar', 'perla' ),
				'choices' => array(
					'darken' => __( 'Mörkare', 'perla' ),
					'lift'   => __( 'Lyft', 'perla' ),
					'none'   => __( 'Ingen', 'perla' ),
				),
			),
			'perla_spacing_scale'          => array( 'section' => 'perla_shape', 'type' => 'number', 'label' => __( 'Luft mellan sektioner (faktor)', 'perla' ), 'attrs' => array( 'min' => 0.5, 'max' => 2, 'step' => 0.05 ) ),
			'perla_container_width'        => array( 'section' => 'perla_shape', 'type' => 'number', 'label' => __( 'Max bredd på innehåll (px)', 'perla' ), 'attrs' => array( 'min' => 960, 'max' => 1600, 'step' => 10 ) ),

			// Header.
			'perla_header_layout'          => array(
				'section' => 'perla_header',
				'type'    => 'select',
				'label'   => __( 'Layout', 'perla' ),
				'choices' => array(
					'logo-left'   => __( 'Logotyp vänster, meny höger', 'perla' ),
					'logo-center' => __( 'Centrerad logotyp, meny under', 'perla' ),
				),
			),
			'perla_logo_text'              => array( 'section' => 'perla_header', 'type' => 'text', 'label' => __( 'Logotyp som text (om ingen bild är vald)', 'perla' ) ),
			'perla_header_sticky'          => array( 'section' => 'perla_header', 'label' => __( 'Fast header när man scrollar', 'perla' ) ) + $yes_no,
			'perla_header_shrink'          => array( 'section' => 'perla_header', 'label' => __( 'Krymp headern vid scroll', 'perla' ) ) + $yes_no,
			'perla_header_transparent'     => array( 'section' => 'perla_header', 'label' => __( 'Transparent header över hero på startsidan', 'perla' ) ) + $yes_no,
			'perla_topbar_enable'          => array( 'section' => 'perla_header', 'label' => __( 'Visa toppfält', 'perla' ) ) + $yes_no,
			'perla_topbar_text'            => array( 'section' => 'perla_header', 'type' => 'text', 'label' => __( 'Text i toppfältet', 'perla' ), 'transport' => 'postMessage', 'sanitize' => 'perla_sanitize_inline_html' ),
			'perla_header_cta'             => array( 'section' => 'perla_header', 'label' => __( 'Visa bokningsknapp i headern', 'perla' ) ) + $yes_no,
			'perla_header_cta_label'       => array( 'section' => 'perla_header', 'type' => 'text', 'label' => __( 'Text på bokningsknappen', 'perla' ), 'transport' => 'postMessage' ),
			'perla_mobile_cta'             => array( 'section' => 'perla_header', 'label' => __( 'Fast bokningsknapp längst ned på mobil', 'perla' ) ) + $yes_no,

			// Footer.
			'perla_footer_columns'         => array(
				'section' => 'perla_footer',
				'type'    => 'select',
				'label'   => __( 'Antal kolumner', 'perla' ),
				'choices' => array(
					'1' => '1',
					'2' => '2',
					'3' => '3',
					'4' => '4',
				),
			),
			'perla_footer_show_hours'      => array( 'section' => 'perla_footer', 'label' => __( 'Visa öppettider', 'perla' ) ) + $yes_no,
			'perla_footer_newsletter'      => array( 'section' => 'perla_footer', 'label' => __( 'Visa nyhetsbrev', 'perla' ) ) + $yes_no,
			'perla_footer_copyright'       => array( 'section' => 'perla_footer', 'type' => 'text', 'label' => __( 'Copyright ({year} = årtal)', 'perla' ), 'transport' => 'postMessage', 'sanitize' => 'perla_sanitize_inline_html' ),

			// Business.
			'perla_business_name'          => array( 'section' => 'perla_business', 'type' => 'text', 'label' => __( 'Namn', 'perla' ) ),
			'perla_company'                => array( 'section' => 'perla_business', 'type' => 'text', 'label' => __( 'Bolag', 'perla' ) ),
			'perla_org_nr'                 => array( 'section' => 'perla_business', 'type' => 'text', 'label' => __( 'Organisationsnummer', 'perla' ) ),
			'perla_street'                 => array( 'section' => 'perla_business', 'type' => 'text', 'label' => __( 'Gatuadress', 'perla' ) ),
			'perla_postcode'               => array( 'section' => 'perla_business', 'type' => 'text', 'label' => __( 'Postnummer', 'perla' ) ),
			'perla_city'                   => array( 'section' => 'perla_business', 'type' => 'text', 'label' => __( 'Ort', 'perla' ) ),
			'perla_area'                   => array( 'section' => 'perla_business', 'type' => 'text', 'label' => __( 'Stadsdel', 'perla' ) ),
			'perla_latitude'               => array( 'section' => 'perla_business', 'type' => 'text', 'label' => __( 'Latitud (för karta/SEO, valfritt)', 'perla' ) ),
			'perla_longitude'              => array( 'section' => 'perla_business', 'type' => 'text', 'label' => __( 'Longitud (valfritt)', 'perla' ) ),
			'perla_directions'             => array( 'section' => 'perla_business', 'type' => 'textarea', 'label' => __( 'Hitta hit / kollektivtrafik', 'perla' ) ),
			'perla_map_url'                => array( 'section' => 'perla_business', 'type' => 'url', 'label' => __( 'Länk till karta', 'perla' ) ),
			'perla_map_embed'              => array( 'section' => 'perla_business', 'label' => __( 'Visa inbäddad karta (laddas först efter klick/samtycke)', 'perla' ) ) + $yes_no,
			'perla_email'                  => array( 'section' => 'perla_business', 'type' => 'email', 'label' => __( 'E-post', 'perla' ) ),
			'perla_booking_email'          => array( 'section' => 'perla_business', 'type' => 'email', 'label' => __( 'E-post för gruppbokning', 'perla' ) ),
			'perla_phone'                  => array( 'section' => 'perla_business', 'type' => 'text', 'label' => __( 'Telefon (lämna tomt för att dölja)', 'perla' ) ),
			'perla_price_range'            => array( 'section' => 'perla_business', 'type' => 'text', 'label' => __( 'Prisnivå (för Google)', 'perla' ) ),
			'perla_instagram'              => array( 'section' => 'perla_business', 'type' => 'url', 'label' => 'Instagram' ),
			'perla_tiktok'                 => array( 'section' => 'perla_business', 'type' => 'url', 'label' => 'TikTok' ),
			'perla_youtube'                => array( 'section' => 'perla_business', 'type' => 'url', 'label' => 'YouTube' ),
			'perla_facebook'               => array( 'section' => 'perla_business', 'type' => 'url', 'label' => 'Facebook' ),

			// Booking.
			'perla_booking_provider'       => array(
				'section'     => 'perla_booking',
				'type'        => 'select',
				'label'       => __( 'Bokningssystem', 'perla' ),
				'description' => __( 'Bokningsknappar och sidan Boka bord använder valet här.', 'perla' ),
				'choices'     => Perla_Booking::provider_choices(),
			),
			'perla_booking_url'            => array( 'section' => 'perla_booking', 'type' => 'url', 'label' => __( 'Boknings-URL', 'perla' ) ),
			'perla_booking_new_tab'        => array( 'section' => 'perla_booking', 'label' => __( 'Öppna extern bokning i ny flik', 'perla' ) ) + $yes_no,
			'perla_booking_embed'          => array(
				'section'     => 'perla_booking',
				'type'        => 'textarea',
				'label'       => __( 'Inbäddningskod (valfri)', 'perla' ),
				'description' => __( 'För system som kräver en egen widget, t.ex. SimplyBook.me eller Bokadirekt. Används med valet "Egen inbäddningskod".', 'perla' ),
				'sanitize'    => 'perla_sanitize_embed',
			),
			'perla_booking_embed_mode'     => array(
				'section' => 'perla_booking',
				'type'    => 'select',
				'label'   => __( 'När ska bokningen laddas?', 'perla' ),
				'choices' => array(
					'click'  => __( 'Efter klick eller samtycke (GDPR)', 'perla' ),
					'direct' => __( 'Direkt', 'perla' ),
					'none'   => __( 'Visa bara en knapp', 'perla' ),
				),
			),
			'perla_inquiry_recipient'      => array( 'section' => 'perla_booking', 'type' => 'email', 'label' => __( 'Förfrågningar skickas till', 'perla' ) ),
			'perla_inquiry_fika'           => array( 'section' => 'perla_booking', 'type' => 'textarea', 'label' => __( 'Fika att förbeställa (en per rad)', 'perla' ) ),
			'perla_inquiry_success'        => array( 'section' => 'perla_booking', 'type' => 'textarea', 'label' => __( 'Tackmeddelande', 'perla' ) ),
			'perla_privacy_url'            => array( 'section' => 'perla_booking', 'type' => 'text', 'label' => __( 'Länk till integritetspolicy', 'perla' ), 'sanitize' => 'perla_sanitize_link' ),

			// Front page.
			'perla_front_order'            => array(
				'section'  => 'perla_front',
				'type'     => 'sortable',
				'label'    => __( 'Sektioner – ordning och synlighet', 'perla' ),
				'sanitize' => 'perla_sanitize_section_order',
			),
		);

		foreach ( perla_front_sections() as $key => $label ) {
			/* translators: %s: section name */
			$s[ 'perla_front_' . $key ] = array( 'section' => 'perla_front', 'label' => sprintf( __( 'Visa: %s', 'perla' ), $label ) ) + $yes_no;
		}

		$s += array(
			'perla_hero_eyebrow'         => array( 'section' => 'perla_front', 'type' => 'text', 'label' => __( 'Hero – liten rubrik ovanför', 'perla' ), 'transport' => 'postMessage' ),
			'perla_hero_title'           => array( 'section' => 'perla_front', 'type' => 'text', 'label' => __( 'Hero – rubrik', 'perla' ), 'transport' => 'postMessage' ),
			'perla_hero_subtitle'        => array( 'section' => 'perla_front', 'type' => 'text', 'label' => __( 'Hero – underrubrik', 'perla' ), 'transport' => 'postMessage' ),
			'perla_hero_image'           => array( 'section' => 'perla_front', 'type' => 'image', 'label' => __( 'Hero – bild', 'perla' ) ),
			'perla_hero_video'           => array( 'section' => 'perla_front', 'type' => 'url', 'label' => __( 'Hero – video (MP4, valfritt)', 'perla' ) ),
			'perla_hero_overlay'         => array( 'section' => 'perla_front', 'type' => 'number', 'label' => __( 'Hero – mörkläggning av bilden (%)', 'perla' ), 'attrs' => array( 'min' => 0, 'max' => 80, 'step' => 5 ) ),
			'perla_hero_secondary_label' => array( 'section' => 'perla_front', 'type' => 'text', 'label' => __( 'Hero – andra knappen, text', 'perla' ) ),
			'perla_hero_secondary_url'   => array( 'section' => 'perla_front', 'type' => 'text', 'label' => __( 'Hero – andra knappen, länk', 'perla' ), 'sanitize' => 'perla_sanitize_link' ),
			'perla_season_title'         => array( 'section' => 'perla_front', 'type' => 'text', 'label' => __( 'Aktuellt – rubrik', 'perla' ), 'transport' => 'postMessage' ),
			'perla_season_text'          => array( 'section' => 'perla_front', 'type' => 'textarea', 'label' => __( 'Aktuellt – text', 'perla' ), 'sanitize' => 'perla_sanitize_inline_html' ),
			'perla_season_label'         => array( 'section' => 'perla_front', 'type' => 'text', 'label' => __( 'Aktuellt – knapptext (öppnar bokningen)', 'perla' ) ),
			'perla_season_image'         => array( 'section' => 'perla_front', 'type' => 'image', 'label' => __( 'Aktuellt – bild', 'perla' ) ),
			'perla_steps_title'          => array( 'section' => 'perla_front_steps', 'type' => 'text', 'label' => __( 'Rubrik', 'perla' ), 'transport' => 'postMessage' ),
			'perla_experiences_count'    => array( 'section' => 'perla_front', 'type' => 'number', 'label' => __( 'Antal upplevelser', 'perla' ), 'attrs' => array( 'min' => 1, 'max' => 12 ) ),
			'perla_gallery_count'        => array( 'section' => 'perla_front', 'type' => 'number', 'label' => __( 'Antal bilder i galleriet', 'perla' ), 'attrs' => array( 'min' => 3, 'max' => 24 ) ),
			'perla_reviews_count'        => array( 'section' => 'perla_front', 'type' => 'number', 'label' => __( 'Antal recensioner', 'perla' ), 'attrs' => array( 'min' => 1, 'max' => 12 ) ),
		);

		for ( $i = 0; $i < PERLA_CARD_SLOTS; $i++ ) {
			$n = $i + 1;
			/* translators: %d: card number */
			$prefix = sprintf( __( 'Kort %d', 'perla' ), $n );
			$s     += array(
				"perla_card_{$i}_title" => array( 'section' => 'perla_front_cards', 'type' => 'text', 'label' => $prefix . ' – ' . __( 'rubrik (tom = dolt)', 'perla' ) ),
				"perla_card_{$i}_text"  => array( 'section' => 'perla_front_cards', 'type' => 'textarea', 'label' => $prefix . ' – ' . __( 'text', 'perla' ) ),
				"perla_card_{$i}_label" => array( 'section' => 'perla_front_cards', 'type' => 'text', 'label' => $prefix . ' – ' . __( 'knapptext', 'perla' ) ),
				"perla_card_{$i}_url"   => array( 'section' => 'perla_front_cards', 'type' => 'text', 'label' => $prefix . ' – ' . __( 'länk', 'perla' ), 'sanitize' => 'perla_sanitize_link' ),
				"perla_card_{$i}_image" => array( 'section' => 'perla_front_cards', 'type' => 'image', 'label' => $prefix . ' – ' . __( 'bild', 'perla' ) ),
			);
		}
		$icons = array_combine( array_keys( perla_icon_paths() ), array_keys( perla_icon_paths() ) );
		for ( $i = 0; $i < 4; $i++ ) {
			/* translators: %d: step number */
			$prefix = sprintf( __( 'Steg %d', 'perla' ), $i + 1 );
			$s     += array(
				"perla_step_{$i}_icon"  => array( 'section' => 'perla_front_steps', 'type' => 'select', 'label' => $prefix . ' – ' . __( 'ikon', 'perla' ), 'choices' => $icons ),
				"perla_step_{$i}_title" => array( 'section' => 'perla_front_steps', 'type' => 'text', 'label' => $prefix . ' – ' . __( 'rubrik', 'perla' ) ),
				"perla_step_{$i}_text"  => array( 'section' => 'perla_front_steps', 'type' => 'textarea', 'label' => $prefix . ' – ' . __( 'text', 'perla' ) ),
			);
		}

		$days = perla_weekdays();
		foreach ( $days as $key => $label ) {
			$s[ 'perla_hours_' . $key ] = array( 'section' => 'perla_hours', 'type' => 'text', 'label' => $label, 'sanitize' => 'perla_sanitize_hours', 'attrs' => array( 'placeholder' => __( 'Stängt', 'perla' ) ) );
		}
		$s += array(
			'perla_hours_exceptions' => array(
				'section'     => 'perla_hours',
				'type'        => 'textarea',
				'label'       => __( 'Avvikande dagar', 'perla' ),
				'description' => __( 'En dag per rad: datum | tider eller "stängt" | anledning. Exempel: 2026-12-24 | stängt | Julafton eller 2026-12-31 | 12:00-15:00 | Nyårsafton.', 'perla' ),
				'attrs'       => array( 'rows' => 8 ),
			),
			'perla_hours_note'       => array( 'section' => 'perla_hours', 'type' => 'text', 'label' => __( 'Kort notis under öppettiderna', 'perla' ) ),

			// Content.
			'perla_breadcrumbs'      => array( 'section' => 'perla_content', 'label' => __( 'Visa brödsmulor på undersidor', 'perla' ) ) + $yes_no,
			'perla_blog_layout'      => array(
				'section' => 'perla_content',
				'type'    => 'select',
				'label'   => __( 'Layout för nyheter', 'perla' ),
				'choices' => array(
					'grid' => __( 'Rutnät', 'perla' ),
					'list' => __( 'Lista', 'perla' ),
				),
			),
			'perla_shop_columns'     => array(
				'section' => 'perla_content',
				'type'    => 'select',
				'label'   => __( 'Produkter per rad i webbshopen', 'perla' ),
				'choices' => array(
					'2' => '2',
					'3' => '3',
					'4' => '4',
				),
			),

			// Performance.
			'perla_disable_emojis'   => array( 'section' => 'perla_performance', 'label' => __( 'Stäng av WordPress emoji-skript', 'perla' ) ) + $yes_no,
			'perla_disable_embeds'   => array( 'section' => 'perla_performance', 'label' => __( 'Stäng av oEmbed-skript', 'perla' ) ) + $yes_no,
			'perla_preload_fonts'    => array( 'section' => 'perla_performance', 'label' => __( 'Förladda typsnitt', 'perla' ) ) + $yes_no,
			'perla_preload_hero'     => array( 'section' => 'perla_performance', 'label' => __( 'Förladda hero-bilden på startsidan', 'perla' ) ) + $yes_no,
			'perla_webp'             => array( 'section' => 'perla_performance', 'label' => __( 'Spara nya bildstorlekar som WebP (mindre filer)', 'perla' ) ) + $yes_no,
		);

		// CSS-driven settings update live.
		foreach ( array_keys( perla_css_var_map() ) as $key ) {
			if ( isset( $s[ $key ] ) ) {
				$s[ $key ]['transport'] = 'postMessage';
			}
		}

		$schema = $s;
		return $schema;
	}

	/**
	 * Default sanitize callback for a control type.
	 *
	 * @param array $field Schema field.
	 * @return callable
	 */
	public static function sanitizer( $field ) {
		if ( ! empty( $field['sanitize'] ) ) {
			return $field['sanitize'];
		}
		switch ( $field['type'] ?? 'text' ) {
			case 'checkbox':
				return 'perla_sanitize_checkbox';
			case 'color':
				return 'perla_sanitize_color';
			case 'number':
				return 'perla_sanitize_number';
			case 'select':
				return 'perla_sanitize_choice';
			case 'image':
				return 'perla_sanitize_image';
			case 'url':
				return 'esc_url_raw';
			case 'email':
				return 'sanitize_email';
			case 'textarea':
				return 'sanitize_textarea_field';
			default:
				return 'sanitize_text_field';
		}
	}

	/**
	 * Registers panel, sections, settings and controls.
	 *
	 * @param WP_Customize_Manager $wp_customize Manager.
	 */
	public static function register( $wp_customize ) {
		require_once __DIR__ . '/class-perla-sortable-control.php';

		$wp_customize->add_panel(
			'perla_adjustments',
			array(
				'title'       => __( 'Theme Adjustments', 'perla' ),
				'description' => __( 'Färger, typsnitt, layout, öppettider och bokning för Perla. Ändringarna syns direkt i förhandsvisningen och i Elementor-widgetarna.', 'perla' ),
				'priority'    => 20,
			)
		);

		$priority = 10;
		foreach ( self::sections() as $id => $section ) {
			$wp_customize->add_section(
				$id,
				array(
					'title'       => $section['title'],
					'description' => $section['description'] ?? '',
					'panel'       => 'perla_adjustments',
					'priority'    => $priority,
				)
			);
			$priority += 10;
		}

		$defaults = perla_defaults();
		foreach ( self::schema() as $id => $field ) {
			$type = $field['type'] ?? 'text';
			$wp_customize->add_setting(
				$id,
				array(
					'default'           => $defaults[ $id ] ?? '',
					'transport'         => $field['transport'] ?? 'refresh',
					'sanitize_callback' => self::sanitizer( $field ),
					'capability'        => 'edit_theme_options',
				)
			);

			$args = array(
				'label'       => $field['label'] ?? '',
				'description' => $field['description'] ?? '',
				'section'     => $field['section'],
				'settings'    => $id,
			);

			if ( 'color' === $type ) {
				$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, $id, $args ) );
			} elseif ( 'image' === $type ) {
				$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize, $id, $args ) );
			} elseif ( 'sortable' === $type ) {
				$args['choices'] = perla_front_sections();
				$wp_customize->add_control( new Perla_Sortable_Control( $wp_customize, $id, $args ) );
			} else {
				$args['type'] = $type;
				if ( isset( $field['choices'] ) ) {
					$args['choices'] = $field['choices'];
				}
				if ( isset( $field['attrs'] ) ) {
					$args['input_attrs'] = $field['attrs'];
				}
				$wp_customize->add_control( $id, $args );
			}
		}

		// The logo lives in the Header section as well.
		$logo = $wp_customize->get_control( 'custom_logo' );
		if ( $logo ) {
			$logo->section  = 'perla_header';
			$logo->priority = 1;
		}
	}

	/**
	 * Live preview script.
	 */
	public static function preview_assets() {
		wp_enqueue_script( 'perla-customizer-preview', PERLA_URI . '/assets/dist/js/customizer-preview.js', array( 'customize-preview' ), perla_asset_version( 'assets/dist/js/customizer-preview.js' ), true );
		wp_localize_script(
			'perla-customizer-preview',
			'perlaPreview',
			array(
				'vars'  => perla_css_var_map(),
				'fonts' => wp_list_pluck( perla_fonts(), 'stack' ),
				'year'  => wp_date( 'Y' ),
			)
		);
	}

	/**
	 * Control-side script: colour schemes and the sortable section list.
	 */
	public static function control_assets() {
		wp_enqueue_script( 'perla-customizer-controls', PERLA_URI . '/assets/dist/js/customizer-controls.js', array( 'customize-controls' ), perla_asset_version( 'assets/dist/js/customizer-controls.js' ), true );
		wp_localize_script( 'perla-customizer-controls', 'perlaSchemes', wp_list_pluck( perla_color_schemes(), 'colors' ) );
		wp_add_inline_style(
			'customize-controls',
			'.perla-sortable{margin:0;padding:0;list-style:none}.perla-sortable li{display:flex;align-items:center;gap:6px;padding:6px 8px;margin:0 0 4px;background:#fff;border:1px solid #dcdcde;border-radius:4px}.perla-sortable li span{flex:1}.perla-sortable button{min-width:28px}'
		);
	}
}

Perla_Customizer::init();
