<?php
/**
 * Site footer: about/contact, opening hours, menu, newsletter, social and legal links.
 *
 * @package Perla
 */

defined( 'ABSPATH' ) || exit;

$perla_columns = (int) perla_mod( 'footer_columns' );
?>
<footer class="perla-footer">
	<div class="perla-container">
		<div class="perla-footer__grid" style="--perla-columns:<?php echo esc_attr( (string) $perla_columns ); ?>">
			<section class="perla-footer__col perla-footer__about">
				<p class="perla-footer__brand"><?php echo esc_html( (string) perla_mod( 'business_name' ) ); ?></p>
				<?php echo perla_render_contact( array( 'social' => true ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</section>

			<?php if ( perla_mod( 'footer_show_hours' ) && $perla_columns >= 2 ) : ?>
				<section class="perla-footer__col">
					<h2 class="perla-footer__title"><?php esc_html_e( 'Våra öppettider', 'perla' ); ?></h2>
					<?php
					echo perla_render_opening_hours( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
						array(
							'status' => false,
							'note'   => false,
						)
					);
					?>
				</section>
			<?php endif; ?>

			<?php if ( $perla_columns >= 3 && has_nav_menu( 'footer' ) ) : ?>
				<nav class="perla-footer__col" aria-label="<?php esc_attr_e( 'Sidfot', 'perla' ); ?>">
					<h2 class="perla-footer__title"><?php echo esc_html( (string) perla_mod( 'business_name' ) ); ?></h2>
					<?php
					wp_nav_menu(
						array(
							'theme_location' => 'footer',
							'menu_class'     => 'perla-footer__menu',
							'container'      => false,
							'depth'          => 1,
						)
					);
					?>
				</nav>
			<?php endif; ?>

			<?php if ( $perla_columns >= 4 ) : ?>
				<section class="perla-footer__col">
					<?php
					if ( is_active_sidebar( 'footer-extra' ) ) {
						dynamic_sidebar( 'footer-extra' );
					} elseif ( perla_mod( 'footer_newsletter' ) ) {
						echo perla_render_newsletter(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					}
					?>
				</section>
			<?php endif; ?>
		</div>

		<div class="perla-footer__bottom">
			<p class="perla-footer__copyright"><?php echo wp_kses_post( perla_copyright() ); ?></p>
			<?php
			if ( has_nav_menu( 'legal' ) ) {
				wp_nav_menu(
					array(
						'theme_location'       => 'legal',
						'menu_class'           => 'perla-footer__legal',
						'container'            => 'nav',
						'container_aria_label' => __( 'Villkor', 'perla' ),
						'depth'                => 1,
					)
				);
			}
			?>
		</div>
	</div>
</footer>
