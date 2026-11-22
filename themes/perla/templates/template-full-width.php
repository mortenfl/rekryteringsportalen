<?php
/**
 * Template Name: Full bredd (Elementor)
 *
 * Header and footer from the theme, everything in between from Elementor (no page title).
 *
 * @package Perla
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main" class="perla-main perla-main--full">
	<?php
	while ( have_posts() ) :
		the_post();
		the_content();
	endwhile;
	?>
</main>
<?php
get_footer();
