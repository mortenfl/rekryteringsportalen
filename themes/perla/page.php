<?php
/**
 * Pages. Elementor-built pages render their own layout; others get the page header.
 *
 * @package Perla
 */

defined( 'ABSPATH' ) || exit;

get_header();

if ( ! perla_elementor_location( 'single' ) ) :
	while ( have_posts() ) :
		the_post();
		$perla_elementor = did_action( 'elementor/loaded' ) && 'builder' === get_post_meta( get_the_ID(), '_elementor_edit_mode', true );
		?>
		<main id="main" class="perla-main">
			<?php if ( $perla_elementor ) : ?>
				<?php the_content(); ?>
			<?php else : ?>
				<?php perla_page_header( array( 'title' => esc_html( get_the_title() ) ) ); ?>
				<div class="perla-container perla-container--content perla-section perla-section--tight-top">
					<div class="perla-content entry-content">
						<?php
						the_content();
						wp_link_pages();
						?>
					</div>
				</div>
			<?php endif; ?>
		</main>
		<?php
	endwhile;
endif;

get_footer();
