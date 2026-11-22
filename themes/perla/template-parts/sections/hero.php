<?php
/**
 * Front page hero: image or video, title, subtitle and two buttons.
 *
 * @package Perla
 */

defined( 'ABSPATH' ) || exit;

$perla_video   = (string) perla_mod( 'hero_video' );
$perla_image   = perla_mod( 'hero_image' );
$perla_eyebrow = (string) perla_mod( 'hero_eyebrow' );
$perla_second  = (string) perla_mod( 'hero_secondary_label' );
$perla_url     = perla_url( (string) perla_mod( 'hero_secondary_url' ) );
?>
<section class="perla-hero" aria-labelledby="perla-hero-title">
	<div class="perla-hero__media" aria-hidden="true">
		<?php if ( $perla_video ) : ?>
			<video class="perla-hero__video" autoplay muted loop playsinline preload="metadata" poster="<?php echo esc_url( perla_image_url( $perla_image, 'perla-hero' ) ); ?>">
				<source src="<?php echo esc_url( $perla_video ); ?>" type="video/mp4">
			</video>
		<?php elseif ( $perla_image ) : ?>
			<?php
			echo perla_image( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				$perla_image,
				'perla-hero',
				array(
					'alt'           => '',
					'loading'       => 'eager',
					'fetchpriority' => 'high',
					'sizes'         => '100vw',
				)
			);
			?>
		<?php endif; ?>
	</div>
	<div class="perla-container perla-hero__content">
		<?php if ( $perla_eyebrow ) : ?>
			<p class="perla-hero__eyebrow" data-perla-live="hero_eyebrow"><?php echo esc_html( $perla_eyebrow ); ?></p>
		<?php endif; ?>
		<h1 class="perla-hero__title" id="perla-hero-title" data-perla-live="hero_title"><?php echo esc_html( (string) perla_mod( 'hero_title' ) ); ?></h1>
		<p class="perla-hero__subtitle" data-perla-live="hero_subtitle"><?php echo esc_html( (string) perla_mod( 'hero_subtitle' ) ); ?></p>
		<p class="perla-buttons">
			<?php
			echo Perla_Booking::button( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
				array(
					'class' => 'perla-button perla-button--large',
					'icon'  => true,
				)
			);
			?>
			<?php if ( $perla_second && $perla_url ) : ?>
				<a class="perla-button perla-button--large perla-button--light" href="<?php echo esc_url( $perla_url ); ?>"><?php echo esc_html( $perla_second ); ?></a>
			<?php endif; ?>
		</p>
		<?php echo perla_render_open_status(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</div>
</section>
