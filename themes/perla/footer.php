<?php
/**
 * Footer.
 *
 * @package Perla
 */

defined( 'ABSPATH' ) || exit;

if ( ! perla_elementor_location( 'footer' ) ) {
	get_template_part( 'template-parts/footer/site-footer' );
}
if ( perla_mod( 'mobile_cta' ) ) {
	get_template_part( 'template-parts/footer/mobile-cta' );
}
wp_footer();
?>
</body>
</html>
