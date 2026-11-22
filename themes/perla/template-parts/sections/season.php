<?php
/**
 * Front page "Aktuellt" (seasonal message, e.g. Christmas).
 *
 * @package Perla
 */

defined( 'ABSPATH' ) || exit;

$perla_image = perla_mod( 'season_image' );
?>
<section class="perla-section perla-section--season">
	<div class="perla-container">
		<div class="perla-feature<?php echo $perla_image ? ' has-media' : ''; ?>">
			<?php if ( $perla_image ) : ?>
				<div class="perla-feature__media"><?php echo perla_image( $perla_image, 'perla-card', array( 'alt' => '' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
			<?php endif; ?>
			<div class="perla-feature__body">
				<h2 class="perla-feature__title" data-perla-live="season_title"><?php echo esc_html( (string) perla_mod( 'season_title' ) ); ?></h2>
				<p class="perla-feature__text"><?php echo wp_kses_post( (string) perla_mod( 'season_text' ) ); ?></p>
				<?php if ( perla_mod( 'season_label' ) ) : ?>
					<p><?php echo Perla_Booking::button( array( 'label' => (string) perla_mod( 'season_label' ) ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></p>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
