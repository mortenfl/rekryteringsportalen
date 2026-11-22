<?php
/**
 * Fallback template: blog and archives.
 *
 * @package Perla
 */

defined( 'ABSPATH' ) || exit;

get_header();

if ( ! perla_elementor_location( 'archive' ) ) :
	$perla_title = is_home() ? single_post_title( '', false ) : wp_strip_all_tags( get_the_archive_title() );
	if ( is_search() ) {
		/* translators: %s: search query */
		$perla_title = sprintf( __( 'Sökresultat för "%s"', 'perla' ), get_search_query() );
	}
	?>
	<main id="main" class="perla-main">
		<?php
		perla_page_header(
			array(
				'title' => $perla_title ? esc_html( $perla_title ) : esc_html__( 'Nyheter', 'perla' ),
				'intro' => is_archive() ? get_the_archive_description() : '',
			)
		);
		?>
		<div class="perla-container perla-section">
			<?php if ( have_posts() ) : ?>
				<div class="perla-posts perla-posts--<?php echo esc_attr( (string) perla_mod( 'blog_layout' ) ); ?>">
					<?php
					while ( have_posts() ) :
						the_post();
						get_template_part( 'template-parts/content/card' );
					endwhile;
					?>
				</div>
				<?php perla_pagination(); ?>
			<?php else : ?>
				<p><?php esc_html_e( 'Inget hittades.', 'perla' ); ?></p>
				<?php get_search_form(); ?>
			<?php endif; ?>
		</div>
	</main>
	<?php
endif;

get_footer();
