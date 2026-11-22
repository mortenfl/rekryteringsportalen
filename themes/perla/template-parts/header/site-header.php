<?php
/**
 * Site header: optional top bar, logo, navigation, cart and booking button.
 *
 * @package Perla
 */

defined( 'ABSPATH' ) || exit;

$perla_topbar = perla_mod( 'topbar_enable' ) ? (string) perla_mod( 'topbar_text' ) : '';
?>
<?php if ( $perla_topbar ) : ?>
	<div class="perla-topbar">
		<div class="perla-container">
			<p class="perla-topbar__text"><?php echo wp_kses_post( $perla_topbar ); ?></p>
			<?php echo perla_render_open_status(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		</div>
	</div>
<?php endif; ?>
<header class="perla-header" data-perla-header>
	<div class="perla-container perla-header__inner">
		<div class="perla-header__brand">
			<?php perla_logo(); ?>
		</div>

		<button type="button" class="perla-nav-toggle" aria-expanded="false" aria-controls="perla-nav" data-perla-nav-toggle>
			<?php echo perla_icon( 'menu', array( 'class' => 'perla-nav-toggle__open' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php echo perla_icon( 'close', array( 'class' => 'perla-nav-toggle__close' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<span class="screen-reader-text"><?php esc_html_e( 'Öppna menyn', 'perla' ); ?></span>
		</button>

		<nav class="perla-nav" id="perla-nav" aria-label="<?php esc_attr_e( 'Huvudmeny', 'perla' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'menu_class'     => 'perla-nav__menu',
					'container'      => false,
					'fallback_cb'    => 'perla_menu_fallback',
					'depth'          => 2,
				)
			);
			?>
		</nav>

		<div class="perla-header__actions">
			<?php
			if ( function_exists( 'perla_show_cart_icon' ) && perla_show_cart_icon() ) {
				echo perla_cart_link(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}
			if ( perla_mod( 'header_cta' ) ) {
				echo Perla_Booking::button( array( 'class' => 'perla-button perla-button--small perla-header__cta' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
			}
			?>
		</div>
	</div>
</header>
