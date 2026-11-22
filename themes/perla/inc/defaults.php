<?php
/**
 * Default values for every Theme Adjustments setting.
 *
 * The defaults are Perla Stockholm's real content (from perlasthlm.se), so a fresh
 * install looks right before anything is changed. See docs/content-inventory.md.
 *
 * @package Perla
 */

defined( 'ABSPATH' ) || exit;

/**
 * Base URL of the images that already live in Perla's media library.
 */
const PERLA_UPLOADS = 'https://www.perlasthlm.se/wp-content/uploads/';

/**
 * Front page sections in their default order.
 *
 * @return array<string,string> Section key => label.
 */
function perla_front_sections() {
	return array(
		'hero'        => __( 'Hero', 'perla' ),
		'season'      => __( 'Aktuellt / säsong', 'perla' ),
		'highlights'  => __( 'Utvalt (kort)', 'perla' ),
		'steps'       => __( 'Så funkar det', 'perla' ),
		'experiences' => __( 'Upplevelser', 'perla' ),
		'prices'      => __( 'Priser i korthet', 'perla' ),
		'gift_card'   => __( 'Presentkort-banner', 'perla' ),
		'gallery'     => __( 'Galleri', 'perla' ),
		'reviews'     => __( 'Recensioner', 'perla' ),
		'visit'       => __( 'Öppettider & hitta hit', 'perla' ),
		'newsletter'  => __( 'Nyhetsbrev & sociala medier', 'perla' ),
	);
}

/**
 * Number of highlight card slots on the front page.
 */
const PERLA_CARD_SLOTS = 8;

/**
 * Default highlight cards – the cards on perlasthlm.se's start page, in order.
 *
 * @return array<int,array<string,string>>
 */
function perla_default_cards() {
	return array(
		array(
			'title' => 'Presentkort',
			'text'  => 'Letar du efter en gåva som verkligen sticker ut och erbjuder en minnesvärd upplevelse? Ett presentkort från Perla, där du kan designa och skapa egna smycken, är ett perfekt val!',
			'label' => 'Köp presentkort',
			'url'   => '/product-category/presenkort/',
			'image' => PERLA_UPLOADS . '2025/11/Perla-Presentkort-scaled.jpg',
		),
		array(
			'title' => 'Möhippa på Perla',
			'text'  => 'Ska ni fira en kommande brud? Vad kan då passa bättre än att fira hos oss på Perla där du och dina vänner får designa och skapa era egna smycken?',
			'label' => 'Läs mer',
			'url'   => '/mohippa/',
			'image' => PERLA_UPLOADS . '2026/07/mohippa-perla.jpg',
		),
		array(
			'title' => 'Födelsedag på Perla',
			'text'  => 'Fira din födelsedag på Perla. Vi ser till att ni får en oförglömlig upplevelse där ni skapar egna smycken i en härlig och avslappnad miljö.',
			'label' => 'Läs mer',
			'url'   => '/fodelsedag/',
			'image' => PERLA_UPLOADS . '2025/11/Perla-Fodelsedag-mobile-scaled.jpg',
		),
		array(
			'title' => 'Skapa smycken hemma',
			'text'  => 'Skapa ett elegant pärlarmband hemma med vårt smyckeskit, ett komplett kit som gör det enkelt och roligt att designa ditt eget armband. Perfekt för dig som älskar kreativitet, eller som vill ge bort en personlig present.',
			'label' => 'Köp smyckskit',
			'url'   => '/product/smyckeskit-armband/',
			'image' => PERLA_UPLOADS . '2026/02/Perla-smyckeskit-armband.png',
		),
		array(
			'title' => 'Företagsevent på Perla',
			'text'  => 'På Perla får teamet chansen att skapa egna smycken i en avslappnad och inspirerande miljö. Det är en unik teambuilding-aktivitet som stärker relationerna inom teamet och låter deltagarna upptäcka nya sidor av sig själva och varandra.',
			'label' => 'Läs mer',
			'url'   => '/foretagsevent/',
			'image' => PERLA_UPLOADS . '2026/06/perla-stockholm-bokning.png',
		),
		array(
			'title' => 'Nu har vi KKNEKKI på Perla',
			'text'  => 'Nu har vi KKNEKKI på Perla Stockholm! En ny favorit har flyttat in hos oss. Upptäck vårt urval av KKNEKKI på Perla Stockholm. Just nu kan du köpa 3 stk för 90 kr.',
			'label' => 'Upptäck KKNEKKI',
			'url'   => '/product-category/haraccessoarer/',
			'image' => PERLA_UPLOADS . '2026/08/kknekki_perlastockholm.jpg',
		),
		array(
			'title' => 'Smyckeskrin i vår webbutik',
			'text'  => 'Förvara dina favoritsmycken med stil i våra fina smyckeskrin. Perfekta för att hålla örhängen, halsband och armband organiserade, skyddade och nära till hands.',
			'label' => 'Upptäck våra smyckeskrin',
			'url'   => '/product-category/smyckeskrin/',
			'image' => PERLA_UPLOADS . '2026/08/smyckeskrin2.jpg',
		),
	);
}

/**
 * Default "Så funkar det" steps (from /smycken/).
 *
 * @return array<int,array<string,string>>
 */
function perla_default_steps() {
	return array(
		array(
			'icon'  => 'gem',
			'title' => 'Välj vilket smycke du vill skapa',
			'text'  => 'Du kan välja mellan armband, fotlänk, halsband eller örhängen.',
		),
		array(
			'icon'  => 'beads',
			'title' => 'Designa och skapa ditt smycke',
			'text'  => 'Du får fri tillgång till över 80 olika små pärlor i olika färger, så att du kan experimentera med mönster, färgkombinationer och stilar.',
		),
		array(
			'icon'  => 'sparkle',
			'title' => 'Färdigställ ditt smycke',
			'text'  => 'Vi hjälper dig att se till att storleken blir rätt och att fästa låset, så att ditt smycke är redo att användas direkt.',
		),
		array(
			'icon'  => 'cup',
			'title' => 'Fika medan du skapar',
			'text'  => 'Njut av caffè latte, varm choklad eller något svalkande från vårt smyckescafé.',
		),
	);
}

/**
 * All Theme Adjustments defaults (theme_mod key => value).
 *
 * @return array<string,mixed>
 */
function perla_defaults() {
	static $defaults = null;
	if ( null !== $defaults ) {
		return $defaults;
	}

	$defaults = array(
		// Global style – colours ("Rosa guld & vit").
		'perla_color_scheme'           => 'rose-gold',
		'perla_color_primary'          => '#b76e79',
		'perla_color_primary_strong'   => '#8e4b57',
		'perla_color_accent'           => '#e8c4c0',
		'perla_color_bg'               => '#ffffff',
		'perla_color_surface'          => '#fbf7f4',
		'perla_color_heading'          => '#5e3a3f',
		'perla_color_text'             => '#3a2e2f',
		'perla_color_muted'            => '#6f5d5f',
		'perla_color_border'           => '#eaddd8',
		'perla_color_sale'             => '#a2485a',
		'perla_gradient_enable'        => true,

		// Typography.
		'perla_font_heading'           => 'cormorant',
		'perla_font_body'              => 'jost',
		'perla_font_size_base'         => 17,
		'perla_type_scale'             => 1.25,
		'perla_line_height'            => 1.65,
		'perla_heading_weight'         => 500,
		'perla_heading_uppercase'      => false,
		'perla_heading_letter_spacing' => 0,

		// Shape & spacing.
		'perla_radius_button'          => 999,
		'perla_radius_card'            => 18,
		'perla_radius_input'           => 10,
		'perla_shadow'                 => 'soft',
		'perla_spacing_scale'          => 1,
		'perla_container_width'        => 1200,
		'perla_button_style'           => 'filled',
		'perla_button_hover'           => 'darken',
		'perla_card_style'             => 'shadow',

		// Header.
		'perla_header_layout'          => 'logo-left',
		'perla_header_sticky'          => true,
		'perla_header_shrink'          => true,
		'perla_header_transparent'     => false,
		'perla_topbar_enable'          => true,
		'perla_topbar_text'            => 'Kom förbi eller boka bord – det är gratis att boka',
		'perla_header_cta'             => true,
		'perla_header_cta_label'       => 'Boka bord',
		'perla_mobile_cta'             => true,
		'perla_logo_text'              => 'Perla',

		// Footer.
		'perla_footer_columns'         => 4,
		'perla_footer_show_hours'      => true,
		'perla_footer_newsletter'      => true,
		'perla_footer_copyright'       => '© {year} Perla Stockholm, Grevgatan 27 i Stockholm',

		// Business details.
		'perla_business_name'          => 'Perla Stockholm',
		'perla_company'                => 'Megis AB',
		'perla_org_nr'                 => '559306-8777',
		'perla_street'                 => 'Grevgatan 27',
		'perla_postcode'               => '114 53',
		'perla_city'                   => 'Stockholm',
		'perla_area'                   => 'Östermalm',
		'perla_latitude'               => '',
		'perla_longitude'              => '',
		'perla_directions'             => 'Det är nära Östermalmstorg´s Tunnelbana station, där man enkelt tar sig till med röda linjen.',
		'perla_map_url'                => 'https://www.google.com/maps/place/Grevgatan+27,+114+53+Stockholm',
		'perla_map_embed'              => true,
		'perla_email'                  => 'info@perlasthlm.se',
		'perla_booking_email'          => 'bokning@perlasthlm.se',
		'perla_phone'                  => '',
		'perla_price_range'            => '279–419 kr',
		'perla_instagram'              => 'https://www.instagram.com/perlasthlm',
		'perla_tiktok'                 => 'https://www.tiktok.com/@perlasthlm',
		'perla_youtube'                => 'https://www.youtube.com/@PerlaStockholm',
		'perla_facebook'               => '',

		// Opening hours. Empty = closed.
		'perla_hours_mon'              => '',
		'perla_hours_tue'              => '',
		'perla_hours_wed'              => '15:00-19:00',
		'perla_hours_thu'              => '15:00-19:00',
		'perla_hours_fri'              => '15:00-19:00',
		'perla_hours_sat'              => '12:00-18:00',
		'perla_hours_sun'              => '12:00-18:00',
		'perla_hours_exceptions'       => "2026-12-24 | stängt | Julafton\n2026-12-25 | stängt | Juldagen\n2026-12-31 | stängt | Nyårsafton\n2027-01-01 | stängt | Nyårsdagen",
		'perla_hours_note'             => 'Drop-in välkommet – boka gärna bord, speciellt om ni är en grupp.',

		// Booking.
		'perla_booking_provider'       => 'resos',
		'perla_booking_url'            => 'https://perla-sthlm.resos.com/booking',
		'perla_booking_embed'          => '',
		'perla_booking_embed_mode'     => 'click',
		'perla_booking_new_tab'        => true,
		'perla_inquiry_recipient'      => 'bokning@perlasthlm.se',
		'perla_inquiry_fika'           => "Choklad Chip Cookies – 30 kr. per st.\nChokladboll – 30 kr. per st.\nKanelbullar – 45 kr. per st.\nChokladmuffin – 45 kr. per st.\nBlåbärsmuffin – 45 kr. per st.",
		'perla_inquiry_success'        => 'Tack för din förfrågan! Vi återkommer så snart vi kan, oftast inom ett par dagar. 💕',
		'perla_privacy_url'            => '/integritetspolicy/',

		// Front page.
		'perla_front_order'            => implode( ',', array_keys( perla_front_sections() ) ),
		'perla_front_hero'             => true,
		'perla_front_season'           => true,
		'perla_front_highlights'       => true,
		'perla_front_steps'            => true,
		'perla_front_experiences'      => false,
		'perla_front_prices'           => true,
		'perla_front_gift_card'        => false,
		'perla_front_gallery'          => true,
		'perla_front_reviews'          => true,
		'perla_front_visit'            => true,
		'perla_front_newsletter'       => true,
		'perla_hero_eyebrow'           => 'Smyckescafé på Östermalm',
		'perla_hero_title'             => 'Skapa dina egna smycken',
		'perla_hero_subtitle'          => 'Kom förbi eller boka bord',
		'perla_hero_image'             => PERLA_UPLOADS . '2026/05/Perla-skapa-dina-egna-smycken.png',
		'perla_hero_video'             => '',
		'perla_hero_overlay'           => 35,
		'perla_hero_secondary_label'   => 'Presentkort',
		'perla_hero_secondary_url'     => '/presentkort/',
		'perla_season_title'           => '🎄 Starta julmyset redan nu 🎄',
		'perla_season_text'            => 'Ta med en vän, familjen eller någon du håller kär och njut av en kreativ och mysig stund tillsammans. Kanske blir det årets finaste julklapp – eller ett nytt favoritsmycke till dig själv? 💕',
		'perla_season_label'           => 'Boka bord här',
		'perla_season_image'           => PERLA_UPLOADS . '2026/05/Perla-skapa-dina-egna-smycken-5.png',
		'perla_steps_title'            => 'Så här fungerar det',
		'perla_experiences_count'      => 6,
		'perla_gallery_count'          => 8,
		'perla_reviews_count'          => 6,

		// Content / archives.
		'perla_blog_layout'            => 'grid',
		'perla_shop_columns'           => 3,
		'perla_breadcrumbs'            => true,

		// Performance.
		'perla_disable_emojis'         => true,
		'perla_disable_embeds'         => true,
		'perla_preload_fonts'          => true,
		'perla_preload_hero'           => true,
		'perla_webp'                   => true,
	);

	foreach ( perla_default_cards() as $i => $card ) {
		foreach ( $card as $field => $value ) {
			$defaults[ "perla_card_{$i}_{$field}" ] = $value;
		}
	}
	foreach ( perla_default_steps() as $i => $step ) {
		foreach ( $step as $field => $value ) {
			$defaults[ "perla_step_{$i}_{$field}" ] = $value;
		}
	}

	/**
	 * Filters the Theme Adjustments defaults.
	 *
	 * @param array $defaults Defaults keyed by theme_mod name.
	 */
	$defaults = apply_filters( 'perla_defaults', $defaults );
	return $defaults;
}

/**
 * Reads a Theme Adjustments value with its default.
 *
 * @param string $key Setting key, with or without the "perla_" prefix.
 * @return mixed
 */
function perla_mod( $key ) {
	if ( 0 !== strpos( $key, 'perla_' ) ) {
		$key = 'perla_' . $key;
	}
	$defaults = perla_defaults();
	return get_theme_mod( $key, $defaults[ $key ] ?? null );
}
