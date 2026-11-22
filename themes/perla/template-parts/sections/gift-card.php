<?php
/**
 * Front page gift card banner.
 *
 * @package Perla
 */

defined( 'ABSPATH' ) || exit;
?>
<section class="perla-section perla-section--gift-card">
	<div class="perla-container">
		<?php echo perla_gift_card_banner(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</div>
</section>
