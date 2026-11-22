<?php
/**
 * Sticky booking bar on small screens.
 *
 * @package Perla
 */

defined( 'ABSPATH' ) || exit;

$perla_button = Perla_Booking::button(
	array(
		'class' => 'perla-button',
		'icon'  => true,
	)
);
if ( ! $perla_button ) {
	return;
}
?>
<div class="perla-mobile-cta">
	<?php echo $perla_button; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
</div>
