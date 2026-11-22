<?php
/**
 * 404.
 *
 * @package Perla
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="main" class="perla-main">
	<?php perla_page_header( array( 'title' => esc_html__( 'Sidan hittades inte', 'perla' ) ) ); ?>
	<div class="perla-container perla-container--content perla-section perla-section--tight-top perla-404">
		<p><?php esc_html_e( 'Sidan du letar efter finns inte längre eller har flyttat. Kanske hittar du det du söker här:', 'perla' ); ?></p>
		<p class="perla-buttons">
			<?php echo Perla_Booking::button(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<a class="perla-button perla-button--outline" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Till startsidan', 'perla' ); ?></a>
		</p>
		<?php get_search_form(); ?>
	</div>
</main>
<?php
get_footer();
