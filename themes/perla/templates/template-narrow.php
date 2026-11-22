<?php
/**
 * Template Name: Smal (text)
 *
 * @package Perla
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<main id="main" class="perla-main">
		<?php perla_page_header( array( 'title' => esc_html( get_the_title() ) ) ); ?>
		<div class="perla-container perla-container--narrow perla-section perla-section--tight-top">
			<div class="perla-content entry-content">
				<?php the_content(); ?>
			</div>
		</div>
	</main>
	<?php
endwhile;

get_footer();
