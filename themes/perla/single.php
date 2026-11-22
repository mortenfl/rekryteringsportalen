<?php
/**
 * Single post (Nyheter).
 *
 * @package Perla
 */

defined( 'ABSPATH' ) || exit;

get_header();

if ( ! perla_elementor_location( 'single' ) ) :
	while ( have_posts() ) :
		the_post();
		?>
		<main id="main" class="perla-main">
			<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
				<?php
				perla_page_header(
					array(
						'title' => esc_html( get_the_title() ),
						'class' => 'perla-page-header--post',
					)
				);
				?>
				<div class="perla-container perla-container--content perla-section perla-section--tight-top">
					<?php perla_post_meta(); ?>
					<?php if ( has_post_thumbnail() ) : ?>
						<figure class="perla-featured"><?php the_post_thumbnail( 'large', array( 'loading' => 'eager' ) ); ?></figure>
					<?php endif; ?>
					<div class="perla-content entry-content">
						<?php
						the_content();
						wp_link_pages();
						?>
					</div>
					<?php
					the_post_navigation(
						array(
							'prev_text' => '<span class="screen-reader-text">' . esc_html__( 'Föregående:', 'perla' ) . '</span> %title',
							'next_text' => '<span class="screen-reader-text">' . esc_html__( 'Nästa:', 'perla' ) . '</span> %title',
						)
					);
					if ( comments_open() || get_comments_number() ) {
						comments_template();
					}
					?>
				</div>
			</article>
		</main>
		<?php
	endwhile;
endif;

get_footer();
