<?php
/**
 * Theme Adjustments tools: export, import and reset (Utseende → Theme Adjustments).
 *
 * @package Perla
 */

defined( 'ABSPATH' ) || exit;

/**
 * Sanitizes one Theme Adjustments value outside the Customizer (import, CLI).
 *
 * @param string $key   Setting key.
 * @param mixed  $value Raw value.
 * @return mixed|null Sanitized value, or null for unknown keys.
 */
function perla_sanitize_mod( $key, $value ) {
	$schema = Perla_Customizer::schema();
	if ( ! isset( $schema[ $key ] ) ) {
		return null;
	}
	$field    = $schema[ $key ];
	$defaults = perla_defaults();
	$type     = $field['type'] ?? 'text';

	if ( ! empty( $field['sanitize'] ) ) {
		return call_user_func( $field['sanitize'], $value );
	}
	switch ( $type ) {
		case 'checkbox':
			return perla_sanitize_checkbox( $value );
		case 'color':
			$color = sanitize_hex_color( (string) $value );
			return $color ? strtolower( $color ) : ( $defaults[ $key ] ?? '' );
		case 'number':
			$number = is_numeric( $value ) ? $value + 0 : ( $defaults[ $key ] ?? 0 );
			if ( isset( $field['attrs']['min'] ) ) {
				$number = max( $field['attrs']['min'], $number );
			}
			if ( isset( $field['attrs']['max'] ) ) {
				$number = min( $field['attrs']['max'], $number );
			}
			return $number;
		case 'select':
			$value = (string) $value;
			return array_key_exists( $value, $field['choices'] ?? array() ) ? $value : ( $defaults[ $key ] ?? '' );
		default:
			return call_user_func( Perla_Customizer::sanitizer( $field ), $value );
	}
}

/**
 * All current Theme Adjustments values.
 *
 * @return array<string,mixed>
 */
function perla_export_mods() {
	$out = array();
	foreach ( array_keys( Perla_Customizer::schema() ) as $key ) {
		$out[ $key ] = perla_mod( $key );
	}
	return $out;
}

/**
 * Imports values (unknown keys are ignored; everything is sanitized).
 *
 * @param array $mods Values keyed by setting.
 * @return int Number of imported values.
 */
function perla_import_mods( $mods ) {
	$count = 0;
	foreach ( (array) $mods as $key => $value ) {
		$clean = perla_sanitize_mod( (string) $key, $value );
		if ( null === $clean ) {
			continue;
		}
		set_theme_mod( $key, $clean );
		++$count;
	}
	do_action( 'perla_mods_updated' );
	return $count;
}

/**
 * Removes every Theme Adjustments value so the defaults apply again.
 */
function perla_reset_mods() {
	foreach ( array_keys( Perla_Customizer::schema() ) as $key ) {
		remove_theme_mod( $key );
	}
	do_action( 'perla_mods_updated' );
}

/**
 * Adds the tools page.
 */
function perla_tools_menu() {
	add_theme_page(
		__( 'Theme Adjustments – export och import', 'perla' ),
		__( 'Theme Adjustments', 'perla' ),
		'edit_theme_options',
		'perla-adjustments',
		'perla_tools_page'
	);
}
add_action( 'admin_menu', 'perla_tools_menu' );

/**
 * Renders the tools page.
 */
function perla_tools_page() {
	$notice = isset( $_GET['perla_notice'] ) ? sanitize_key( wp_unslash( $_GET['perla_notice'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$count  = isset( $_GET['count'] ) ? absint( $_GET['count'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Theme Adjustments', 'perla' ); ?></h1>
		<?php if ( 'imported' === $notice ) : ?>
			<?php /* translators: %d: number of settings */ ?>
			<div class="notice notice-success"><p><?php echo esc_html( sprintf( _n( '%d inställning importerades.', '%d inställningar importerades.', $count, 'perla' ), $count ) ); ?></p></div>
		<?php elseif ( 'reset' === $notice ) : ?>
			<div class="notice notice-success"><p><?php esc_html_e( 'Alla inställningar är återställda till standard.', 'perla' ); ?></p></div>
		<?php elseif ( 'error' === $notice ) : ?>
			<div class="notice notice-error"><p><?php esc_html_e( 'Filen kunde inte läsas. Välj en JSON-fil som exporterats från Theme Adjustments.', 'perla' ); ?></p></div>
		<?php endif; ?>

		<p><?php esc_html_e( 'Ändra färger, typsnitt, öppettider och mer i Customizern. Här kan du spara och återställa inställningarna.', 'perla' ); ?></p>
		<p><a class="button button-primary" href="<?php echo esc_url( admin_url( 'customize.php?autofocus[panel]=perla_adjustments' ) ); ?>"><?php esc_html_e( 'Öppna Theme Adjustments', 'perla' ); ?></a></p>

		<h2><?php esc_html_e( 'Exportera', 'perla' ); ?></h2>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="perla_export">
			<?php wp_nonce_field( 'perla_export' ); ?>
			<?php submit_button( __( 'Ladda ned JSON', 'perla' ), 'secondary', 'submit', false ); ?>
		</form>

		<h2><?php esc_html_e( 'Importera', 'perla' ); ?></h2>
		<form method="post" enctype="multipart/form-data" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="perla_import">
			<?php wp_nonce_field( 'perla_import' ); ?>
			<label for="perla-import-file" class="screen-reader-text"><?php esc_html_e( 'JSON-fil', 'perla' ); ?></label>
			<input type="file" id="perla-import-file" name="perla_file" accept="application/json,.json" required>
			<?php submit_button( __( 'Importera', 'perla' ), 'secondary', 'submit', false ); ?>
		</form>

		<h2><?php esc_html_e( 'Återställ', 'perla' ); ?></h2>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" onsubmit="return confirm('<?php echo esc_js( __( 'Återställa alla Theme Adjustments till standard?', 'perla' ) ); ?>');">
			<input type="hidden" name="action" value="perla_reset">
			<?php wp_nonce_field( 'perla_reset' ); ?>
			<?php submit_button( __( 'Återställ till standard', 'perla' ), 'delete', 'submit', false ); ?>
		</form>
	</div>
	<?php
}

/**
 * Sends the export file.
 */
function perla_handle_export() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		wp_die( esc_html__( 'Du har inte behörighet.', 'perla' ), 403 );
	}
	check_admin_referer( 'perla_export' );
	$payload = array(
		'theme'    => 'perla',
		'version'  => PERLA_VERSION,
		'exported' => gmdate( 'c' ),
		'mods'     => perla_export_mods(),
	);
	nocache_headers();
	header( 'Content-Type: application/json; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename=perla-theme-adjustments-' . gmdate( 'Y-m-d' ) . '.json' );
	echo wp_json_encode( $payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES );
	exit;
}
add_action( 'admin_post_perla_export', 'perla_handle_export' );

/**
 * Handles an import upload.
 */
function perla_handle_import() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		wp_die( esc_html__( 'Du har inte behörighet.', 'perla' ), 403 );
	}
	check_admin_referer( 'perla_import' );

	$back = admin_url( 'themes.php?page=perla-adjustments' );
	$file = isset( $_FILES['perla_file']['tmp_name'] ) ? sanitize_text_field( wp_unslash( $_FILES['perla_file']['tmp_name'] ) ) : '';
	if ( ! $file || ! is_uploaded_file( $file ) ) {
		wp_safe_redirect( add_query_arg( 'perla_notice', 'error', $back ) );
		exit;
	}
	$data = json_decode( (string) file_get_contents( $file ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
	if ( ! is_array( $data ) || empty( $data['mods'] ) || ! is_array( $data['mods'] ) ) {
		wp_safe_redirect( add_query_arg( 'perla_notice', 'error', $back ) );
		exit;
	}
	$count = perla_import_mods( $data['mods'] );
	wp_safe_redirect(
		add_query_arg(
			array(
				'perla_notice' => 'imported',
				'count'        => $count,
			),
			$back
		)
	);
	exit;
}
add_action( 'admin_post_perla_import', 'perla_handle_import' );

/**
 * Handles reset.
 */
function perla_handle_reset() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		wp_die( esc_html__( 'Du har inte behörighet.', 'perla' ), 403 );
	}
	check_admin_referer( 'perla_reset' );
	perla_reset_mods();
	wp_safe_redirect( add_query_arg( 'perla_notice', 'reset', admin_url( 'themes.php?page=perla-adjustments' ) ) );
	exit;
}
add_action( 'admin_post_perla_reset', 'perla_handle_reset' );
