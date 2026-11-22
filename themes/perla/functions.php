<?php
/**
 * Perla theme bootstrap.
 *
 * Loads the files in inc/. Each file is small and focused; see README.md for an overview.
 *
 * @package Perla
 */

defined( 'ABSPATH' ) || exit;

define( 'PERLA_VERSION', '1.0.0' );
define( 'PERLA_DIR', get_template_directory() );
define( 'PERLA_URI', get_template_directory_uri() );

$perla_includes = array(
	'inc/defaults.php',
	'inc/helpers.php',
	'inc/icons.php',
	'inc/setup.php',
	'inc/assets.php',
	'inc/customizer/presets.php',
	'inc/customizer/sanitize.php',
	'inc/customizer/class-perla-customizer.php',
	'inc/customizer/css-variables.php',
	'inc/customizer/export-import.php',
	'inc/post-types.php',
	'inc/meta-boxes.php',
	'inc/opening-hours.php',
	'inc/booking/class-perla-booking.php',
	'inc/booking/inquiries.php',
	'inc/components.php',
	'inc/shortcodes.php',
	'inc/template-tags.php',
	'inc/front-page.php',
	'inc/woocommerce.php',
	'inc/seo/schema.php',
	'inc/admin/dashboard.php',
	'inc/admin/getting-started.php',
	'inc/importer.php',
	'inc/redirects.php',
	'inc/elementor/loader.php',
);

foreach ( $perla_includes as $perla_file ) {
	require_once PERLA_DIR . '/' . $perla_file;
}
unset( $perla_includes, $perla_file );

if ( defined( 'WP_CLI' ) && WP_CLI ) {
	require_once PERLA_DIR . '/inc/cli.php';
}
