<?php
/**
 * Post card in archives.
 *
 * @package Perla
 */

defined( 'ABSPATH' ) || exit;
?>
<article id="post-<?php the_ID(); ?>" <?php post_class( 'perla-card perla-card--post' ); ?>>
	<?php if ( has_post_thumbnail() ) : ?>
		<div class="perla-card__media"><?php the_post_thumbnail( 'perla-card', array( 'alt' => '' ) ); ?></div>
	<?php endif; ?>
	<div class="perla-card__body">
		<?php perla_post_meta(); ?>
		<h2 class="perla-card__title"><a class="perla-card__link" href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
		<p class="perla-card__text"><?php echo esc_html( get_the_excerpt() ); ?></p>
		<div class="perla-card__footer"><span class="perla-card__more" aria-hidden="true"><?php esc_html_e( 'Läs mer', 'perla' ); ?><?php echo perla_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span></div>
	</div>
</article>
