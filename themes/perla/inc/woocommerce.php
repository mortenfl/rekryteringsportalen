<?php
/**
 * WooCommerce integration (webshop: presentkort, smyckeskit, smyckeskrin, KKNEKKI).
 *
 * Only layout and styling are changed; the purchase flow is WooCommerce's own.
 *
 * @package Perla
 */

defined( 'ABSPATH' ) || exit;

if ( ! class_exists( 'WooCommerce' ) ) {
	return;
}

// Layout wrappers that match the theme.
remove_action( 'woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10 );
remove_action( 'woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10 );
remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );

/**
 * Opens the shop wrapper.
 */
function perla_woo_wrapper_start() {
	echo '<main id="main" class="perla-main perla-shop"><div class="perla-container">';
	perla_breadcrumbs();
}
add_action( 'woocommerce_before_main_content', 'perla_woo_wrapper_start', 10 );

/**
 * Closes the shop wrapper.
 */
function perla_woo_wrapper_end() {
	echo '</div></main>';
}
add_action( 'woocommerce_after_main_content', 'perla_woo_wrapper_end', 10 );

/**
 * Products per row.
 *
 * @return int
 */
function perla_woo_columns() {
	return (int) perla_mod( 'shop_columns' );
}
add_filter( 'loop_shop_columns', 'perla_woo_columns' );

/**
 * Related products: one row.
 *
 * @param array $args Args.
 * @return array
 */
function perla_woo_related( $args ) {
	$args['posts_per_page'] = (int) perla_mod( 'shop_columns' );
	$args['columns']        = (int) perla_mod( 'shop_columns' );
	return $args;
}
add_filter( 'woocommerce_output_related_products_args', 'perla_woo_related' );

/**
 * WooCommerce's own stylesheet stays (layout), but its colours come from our variables.
 * The general "woocommerce-smallscreen" sheet is replaced by our responsive CSS.
 *
 * @param array $styles Styles.
 * @return array
 */
function perla_woo_styles( $styles ) {
	unset( $styles['woocommerce-smallscreen'] );
	return $styles;
}
add_filter( 'woocommerce_enqueue_styles', 'perla_woo_styles' );

/**
 * Cart link with count for the header.
 *
 * @return string
 */
function perla_cart_link() {
	if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
		return '';
	}
	$count = WC()->cart->get_cart_contents_count();
	/* translators: %d: number of items */
	$label = sprintf( _n( 'Varukorg, %d vara', 'Varukorg, %d varor', $count, 'perla' ), $count );
	return '<a class="perla-cart-link" href="' . esc_url( wc_get_cart_url() ) . '" aria-label="' . esc_attr( $label ) . '">' . perla_icon( 'cart' ) . '<span class="perla-cart-link__count' . ( $count ? '' : ' is-empty' ) . '" aria-hidden="true">' . esc_html( (string) $count ) . '</span></a>';
}

/**
 * Keeps the header cart count updated after AJAX add-to-cart.
 *
 * @param array $fragments Fragments.
 * @return array
 */
function perla_cart_fragment( $fragments ) {
	$fragments['a.perla-cart-link'] = perla_cart_link();
	return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'perla_cart_fragment' );

/**
 * Whether the cart icon should be shown (only when the shop has products in the cart
 * or the visitor is on a shop page – keeps the café header calm).
 *
 * @return bool
 */
function perla_show_cart_icon() {
	if ( ! function_exists( 'WC' ) || ! WC()->cart ) {
		return false;
	}
	return WC()->cart->get_cart_contents_count() > 0 || is_woocommerce() || is_cart() || is_checkout();
}

/**
 * Gift card note on gift card products: validity from the terms (1 year).
 */
function perla_gift_card_note() {
	global $product;
	if ( $product && has_term( 'presenkort', 'product_cat', $product->get_id() ) ) {
		echo '<p class="perla-note">' . esc_html__( 'Presentkort är giltiga i 1 år från köpsdatumet.', 'perla' ) . '</p>';
	}
}
add_action( 'woocommerce_single_product_summary', 'perla_gift_card_note', 25 );
