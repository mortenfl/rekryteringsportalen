<?php
/**
 * Dashboard widget: new inquiries, upcoming workshops and changed opening hours.
 *
 * @package Perla
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registers the widget.
 */
function perla_dashboard_setup() {
	if ( current_user_can( 'edit_posts' ) ) {
		wp_add_dashboard_widget( 'perla_overview', __( 'Perla – översikt', 'perla' ), 'perla_dashboard_widget' );
	}
}
add_action( 'wp_dashboard_setup', 'perla_dashboard_setup' );

/**
 * Renders the widget.
 */
function perla_dashboard_widget() {
	$status = perla_open_status();
	echo '<p><strong>' . esc_html( $status['text'] ) . '</strong></p>';

	// Inquiries.
	$new = get_posts(
		array(
			'post_type'      => 'perla_inquiry',
			'post_status'    => 'private',
			'posts_per_page' => 6,
			'meta_key'       => '_perla_status', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'meta_value'     => 'new', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
		)
	);
	echo '<h3>' . esc_html__( 'Nya förfrågningar', 'perla' ) . '</h3>';
	if ( $new ) {
		echo '<ul>';
		foreach ( $new as $post ) {
			printf(
				'<li><a href="%1$s">%2$s</a> <span class="description">%3$s</span></li>',
				esc_url( get_edit_post_link( $post->ID ) ),
				esc_html( get_the_title( $post ) ),
				esc_html( get_the_date( '', $post ) )
			);
		}
		echo '</ul><p><a href="' . esc_url( admin_url( 'edit.php?post_type=perla_inquiry' ) ) . '">' . esc_html__( 'Alla förfrågningar', 'perla' ) . '</a></p>';
	} else {
		echo '<p class="description">' . esc_html__( 'Inga obesvarade förfrågningar.', 'perla' ) . '</p>';
	}

	// Workshops.
	echo '<h3>' . esc_html__( 'Kommande workshops och kurser', 'perla' ) . '</h3>';
	$events = perla_upcoming_events( 5 );
	if ( $events ) {
		echo '<ul>';
		foreach ( $events as $event ) {
			$seats = (string) get_post_meta( $event->ID, '_perla_seats', true );
			printf(
				'<li><a href="%1$s">%2$s</a> – %3$s%4$s</li>',
				esc_url( get_edit_post_link( $event->ID ) ),
				esc_html( get_the_title( $event ) ),
				esc_html( (string) get_post_meta( $event->ID, '_perla_start', true ) ),
				'' !== $seats ? ' · ' . esc_html(
					/* translators: %d: seats left */
					sprintf( _n( '%d plats kvar', '%d platser kvar', (int) $seats, 'perla' ), (int) $seats )
				) : ''
			);
		}
		echo '</ul>';
	} else {
		echo '<p class="description">' . esc_html__( 'Inga inlagda datum.', 'perla' ) . ' <a href="' . esc_url( admin_url( 'post-new.php?post_type=perla_event' ) ) . '">' . esc_html__( 'Lägg till', 'perla' ) . '</a></p>';
	}

	// Exceptions.
	echo '<h3>' . esc_html__( 'Avvikande öppettider (14 dagar)', 'perla' ) . '</h3>';
	$exceptions = perla_upcoming_exceptions( 14 );
	if ( $exceptions ) {
		echo '<ul>';
		foreach ( $exceptions as $date => $exception ) {
			echo '<li>' . esc_html( $date . ': ' . perla_format_ranges( $exception['ranges'] ) . ( $exception['label'] ? ' (' . $exception['label'] . ')' : '' ) ) . '</li>';
		}
		echo '</ul>';
	} else {
		echo '<p class="description">' . esc_html__( 'Inga – ordinarie öppettider gäller.', 'perla' ) . '</p>';
	}
	echo '<p><a class="button" href="' . esc_url( admin_url( 'customize.php?autofocus[section]=perla_hours' ) ) . '">' . esc_html__( 'Ändra öppettider', 'perla' ) . '</a></p>';
}
