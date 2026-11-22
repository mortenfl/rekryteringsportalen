<?php
/**
 * Search form.
 *
 * @package Perla
 */

defined( 'ABSPATH' ) || exit;

$perla_id = wp_unique_id( 'perla-search-' );
?>
<form role="search" method="get" class="perla-search" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label for="<?php echo esc_attr( $perla_id ); ?>" class="screen-reader-text"><?php esc_html_e( 'Sök', 'perla' ); ?></label>
	<input type="search" id="<?php echo esc_attr( $perla_id ); ?>" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Sök på sajten …', 'perla' ); ?>">
	<button type="submit" class="perla-button perla-button--small"><?php esc_html_e( 'Sök', 'perla' ); ?></button>
</form>
