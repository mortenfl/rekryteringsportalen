<?php
/**
 * Booking adapter.
 *
 * Every "Boka"-button and the booking page ask this class for the URL and markup, so
 * the booking system can be swapped in one place (Theme Adjustments → Bokning).
 * Perla uses resOS today (perla-sthlm.resos.com).
 *
 * Providers:
 * - resos   resOS booking page – button, or iframe after consent.
 * - link    Any external booking page (Bokadirekt, SimplyBook.me, …).
 * - embed   Custom embed code from the provider (loaded after consent).
 * - plugin  A booking plugin's shortcode on the booking page (Amelia, Bookly …).
 * - form    The theme's own request form (no booking system).
 *
 * @package Perla
 */

defined( 'ABSPATH' ) || exit;

/**
 * Booking adapter.
 */
class Perla_Booking {

	/**
	 * Provider choices.
	 *
	 * @return array<string,string>
	 */
	public static function provider_choices() {
		/**
		 * Filters available booking providers.
		 *
		 * @param array $choices Provider key => label.
		 */
		return apply_filters(
			'perla_booking_providers',
			array(
				'resos'  => __( 'resOS (nuvarande)', 'perla' ),
				'link'   => __( 'Extern bokningslänk (Bokadirekt, SimplyBook.me …)', 'perla' ),
				'embed'  => __( 'Egen inbäddningskod', 'perla' ),
				'plugin' => __( 'Bokningsplugin på sidan Boka bord (Amelia, Bookly …)', 'perla' ),
				'form'   => __( 'Temats förfrågningsformulär', 'perla' ),
			)
		);
	}

	/**
	 * Current provider.
	 *
	 * @return string
	 */
	public static function provider() {
		return (string) perla_mod( 'booking_provider' );
	}

	/**
	 * Whether booking happens on another site.
	 *
	 * @return bool
	 */
	public static function is_external() {
		return in_array( self::provider(), array( 'resos', 'link' ), true ) && self::external_url();
	}

	/**
	 * External booking URL.
	 *
	 * @return string
	 */
	public static function external_url() {
		return esc_url_raw( (string) perla_mod( 'booking_url' ) );
	}

	/**
	 * The page with slug "boka-bord", if any.
	 *
	 * @return string
	 */
	public static function page_url() {
		$page = get_page_by_path( 'boka-bord' );
		return $page ? get_permalink( $page ) : '';
	}

	/**
	 * Where a "Boka bord" button should go.
	 *
	 * External systems are linked directly so visitors skip an extra page; the booking
	 * page is used for embeds, plugins and the request form.
	 *
	 * @return string
	 */
	public static function url() {
		if ( self::is_external() && 'direct' !== perla_mod( 'booking_embed_mode' ) ) {
			$url = self::external_url();
		} else {
			$url = self::page_url();
			if ( ! $url ) {
				$url = self::external_url();
			}
		}
		/**
		 * Filters the booking URL used by every booking button.
		 *
		 * @param string $url      URL.
		 * @param string $provider Provider key.
		 */
		return (string) apply_filters( 'perla_booking_url', $url, self::provider() );
	}

	/**
	 * Link attributes for booking buttons (new tab for external sites).
	 *
	 * @return string
	 */
	public static function link_attrs() {
		$url = self::url();
		if ( $url && self::is_external() && perla_mod( 'booking_new_tab' ) && ! str_starts_with( $url, home_url() ) ) {
			return ' target="_blank" rel="noopener"';
		}
		return '';
	}

	/**
	 * A booking button.
	 *
	 * @param array $args label, class, icon (bool).
	 * @return string
	 */
	public static function button( $args = array() ) {
		$args = wp_parse_args(
			$args,
			array(
				'label' => (string) perla_mod( 'header_cta_label' ),
				'class' => 'perla-button',
				'icon'  => false,
			)
		);
		$url  = self::url();
		if ( ! $url ) {
			return '';
		}
		$new_tab = self::link_attrs();
		$sr      = $new_tab ? '<span class="screen-reader-text"> ' . esc_html__( '(öppnas i ny flik)', 'perla' ) . '</span>' : '';
		return sprintf(
			'<a class="%1$s" href="%2$s"%3$s>%4$s<span>%5$s</span>%6$s</a>',
			esc_attr( $args['class'] ),
			esc_url( $url ),
			$new_tab, // Static attribute string.
			$args['icon'] ? perla_icon( 'calendar' ) : '',
			esc_html( $args['label'] ),
			$sr
		);
	}

	/**
	 * The booking module (booking page, shortcode and Elementor widget).
	 *
	 * @param array $args mode (click|direct|none), height.
	 * @return string
	 */
	public static function render( $args = array() ) {
		$args     = wp_parse_args(
			$args,
			array(
				'mode'   => (string) perla_mod( 'booking_embed_mode' ),
				'height' => 720,
			)
		);
		$provider = self::provider();
		$out      = '<div class="perla-booking perla-booking--' . esc_attr( $provider ) . '">';

		switch ( $provider ) {
			case 'form':
				$out .= perla_inquiry_form( array( 'form' => 'booking' ) );
				break;

			case 'plugin':
				// The booking plugin's own shortcode is placed in the page content.
				$out .= '<p>' . esc_html__( 'Välj tid i bokningen nedan.', 'perla' ) . '</p>';
				break;

			case 'embed':
				$code = (string) perla_mod( 'booking_embed' );
				$out .= $code ? self::consent_wrap( $code, $args['mode'] ) : self::fallback();
				break;

			case 'resos':
			case 'link':
			default:
				$url = self::external_url();
				if ( ! $url ) {
					$out .= self::fallback();
					break;
				}
				$out .= '<p class="perla-booking__cta">' . self::button(
					array(
						'class' => 'perla-button perla-button--large',
						'icon'  => true,
					)
				) . '</p>';
				if ( 'resos' === $provider && 'none' !== $args['mode'] ) {
					$iframe = sprintf(
						'<iframe src="%1$s" title="%2$s" loading="lazy" style="width:100%%;height:%3$dpx;border:0" allow="payment"></iframe>',
						esc_url( $url ),
						esc_attr__( 'Boka bord på Perla', 'perla' ),
						(int) $args['height']
					);
					$out   .= self::consent_wrap( $iframe, $args['mode'] );
				}
		}

		return $out . '</div>';
	}

	/**
	 * Text and contact details when nothing is configured.
	 *
	 * @return string
	 */
	private static function fallback() {
		$email = (string) perla_mod( 'booking_email' );
		return '<p>' . esc_html__( 'Kontakta oss så hjälper vi dig att boka.', 'perla' ) . ( $email ? ' <a href="mailto:' . esc_attr( antispambot( $email ) ) . '">' . esc_html( antispambot( $email ) ) . '</a>' : '' ) . '</p>';
	}

	/**
	 * Wraps third-party markup so it loads only after a click or consent (GDPR).
	 *
	 * The markup is stored in a <template>, so no request is made until the visitor
	 * clicks "Visa bokningen" or a consent plugin reports consent.
	 *
	 * @param string $html Third-party HTML (trusted: entered by an administrator).
	 * @param string $mode click|direct.
	 * @return string
	 */
	public static function consent_wrap( $html, $mode = 'click' ) {
		if ( 'direct' === $mode || perla_has_consent( 'marketing' ) ) {
			return '<div class="perla-embed">' . $html . '</div>';
		}
		wp_enqueue_script( 'perla-consent' );
		return '<div class="perla-embed perla-embed--consent" data-perla-consent>'
			. '<template>' . $html . '</template>'
			. '<div class="perla-embed__placeholder">'
			. '<p>' . esc_html__( 'Bokningen visas från en extern tjänst. När du visar den kan tjänsten sätta cookies.', 'perla' ) . '</p>'
			. '<button type="button" class="perla-button perla-button--outline" data-perla-consent-load>' . esc_html__( 'Visa bokningen här', 'perla' ) . '</button>'
			. '</div></div>';
	}
}
