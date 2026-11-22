<?php
/**
 * Template Name: Upplevelse / event
 *
 * Experience pages (födelsedag, möhippa, workshops …): hero with facts and a booking
 * or inquiry button, then the page content (packages and form via shortcodes or Elementor).
 *
 * @package Perla
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	$perla_exp       = perla_experience( get_the_ID() );
	$perla_elementor = did_action( 'elementor/loaded' ) && 'builder' === get_post_meta( get_the_ID(), '_elementor_edit_mode', true );
	?>
	<main id="main" class="perla-main perla-experience">
		<header class="perla-experience__hero">
			<div class="perla-container perla-experience__grid">
				<div class="perla-experience__intro">
					<?php perla_breadcrumbs(); ?>
					<h1 class="perla-page-header__title"><?php the_title(); ?></h1>
					<?php
					// Skip the intro when the page text already starts with it.
					$perla_lead = mb_substr( (string) $perla_exp['summary'], 0, 40 );
					$perla_text = trim( wp_strip_all_tags( get_the_content() ) );
					if ( $perla_exp['summary'] && ! str_contains( mb_substr( $perla_text, 0, 400 ), $perla_lead ) ) :
						?>
						<p class="perla-page-header__intro"><?php echo esc_html( (string) $perla_exp['summary'] ); ?></p>
					<?php endif; ?>
					<?php if ( has_post_thumbnail() ) : ?>
						<figure class="perla-experience__media"><?php the_post_thumbnail( 'large', array( 'loading' => 'eager', 'fetchpriority' => 'high', 'alt' => '' ) ); // phpcs:ignore WordPress.Arrays.ArrayDeclarationSpacing.AssociativeArrayFound ?></figure>
					<?php endif; ?>
				</div>
				<?php echo perla_render_experience_facts( get_the_ID() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
		</header>

		<?php if ( $perla_elementor ) : ?>
			<?php the_content(); ?>
		<?php else : ?>
			<div class="perla-container perla-container--content perla-section perla-section--tight-top">
				<div class="perla-content entry-content">
					<?php the_content(); ?>
				</div>
			</div>
		<?php endif; ?>

		<?php
		$perla_more = perla_render_experiences(
			array(
				'featured' => true,
				'limit'    => 3,
				'title'    => __( 'Fler aktiviteter & event', 'perla' ),
			)
		);
		if ( $perla_more ) :
			?>
			<section class="perla-section perla-section--surface">
				<div class="perla-container"><?php echo $perla_more; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
			</section>
		<?php endif; ?>
	</main>
	<?php
endwhile;

get_footer();
