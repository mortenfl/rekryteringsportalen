<?php
/**
 * Comments.
 *
 * @package Perla
 */

defined( 'ABSPATH' ) || exit;

if ( post_password_required() ) {
	return;
}
?>
<section id="comments" class="perla-comments">
	<?php if ( have_comments() ) : ?>
		<h2 class="perla-comments__title">
			<?php
			/* translators: %d: number of comments */
			echo esc_html( sprintf( _n( '%d kommentar', '%d kommentarer', get_comments_number(), 'perla' ), get_comments_number() ) );
			?>
		</h2>
		<ol class="perla-comments__list">
			<?php
			wp_list_comments(
				array(
					'style'      => 'ol',
					'short_ping' => true,
				)
			);
			?>
		</ol>
		<?php the_comments_navigation(); ?>
	<?php endif; ?>
	<?php comment_form(); ?>
</section>
