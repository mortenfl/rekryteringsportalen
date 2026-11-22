<?php
/**
 * Header.
 *
 * @package Perla
 */

defined( 'ABSPATH' ) || exit;
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#main"><?php esc_html_e( 'Hoppa till innehållet', 'perla' ); ?></a>
<?php
if ( ! perla_elementor_location( 'header' ) ) {
	get_template_part( 'template-parts/header/site-header' );
}
