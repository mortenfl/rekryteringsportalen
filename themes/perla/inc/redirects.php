<?php
/**
 * 301 redirects for old perlasthlm.se URLs (docs/redirects.csv).
 *
 * @package Perla
 */

defined( 'ABSPATH' ) || exit;

/**
 * Redirect rules from docs/redirects.csv (source path => target path).
 *
 * @return array<string,string>
 */
function perla_redirect_rules() {
	$rules = get_transient( 'perla_redirect_rules' );
	if ( is_array( $rules ) ) {
		return $rules;
	}
	$rules = array();
	$fh    = fopen( PERLA_DIR . '/docs/redirects.csv', 'r' ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fopen
	if ( $fh ) {
		fgetcsv( $fh, 0, ',', '"', '\\' );
		while ( ( $row = fgetcsv( $fh, 0, ',', '"', '\\' ) ) !== false ) { // phpcs:ignore Generic.CodeAnalysis.AssignmentInCondition.FoundInWhileCondition
			if ( ! empty( $row[0] ) && ! empty( $row[1] ) ) {
				$rules[ trailingslashit( $row[0] ) ] = $row[1];
			}
		}
		fclose( $fh ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fclose
	}
	set_transient( 'perla_redirect_rules', $rules, DAY_IN_SECONDS );
	return $rules;
}

/**
 * Theme-level 301 for old URLs, only when WordPress would show a 404 (existing pages win).
 */
function perla_maybe_redirect() {
	if ( ! is_404() ) {
		return;
	}
	$path  = trailingslashit( (string) wp_parse_url( isset( $_SERVER['REQUEST_URI'] ) ? esc_url_raw( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '', PHP_URL_PATH ) );
	$home  = trailingslashit( (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH ) );
	$path  = '/' . ltrim( substr( $path, strlen( $home ) - 1 ), '/' );
	$rules = perla_redirect_rules();
	if ( isset( $rules[ $path ] ) ) {
		wp_safe_redirect( home_url( $rules[ $path ] ), 301 );
		exit;
	}
}
add_action( 'template_redirect', 'perla_maybe_redirect', 1 );
