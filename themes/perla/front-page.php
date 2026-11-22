<?php
/**
 * Front page.
 *
 * Built with Elementor: the Elementor content is shown as is.
 * Otherwise the sections from Theme Adjustments → Startsida are rendered in order.
 *
 * @package Perla
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main" class="perla-main perla-front">
	<?php
	if ( perla_front_is_elementor() ) {
		while ( have_posts() ) {
			the_post();
			the_content();
		}
	} else {
		foreach ( perla_front_section_order() as $perla_section ) {
			echo perla_front_section( $perla_section ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Sections escape their output.
		}
	}
	?>
</main>
<?php
get_footer();
