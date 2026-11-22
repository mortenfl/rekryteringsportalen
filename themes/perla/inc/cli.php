<?php
/**
 * WP-CLI commands: `wp perla import`, `wp perla status`, `wp perla settings`.
 *
 * @package Perla
 */

defined( 'ABSPATH' ) || exit;

/**
 * Perla theme commands.
 */
class Perla_CLI {

	/**
	 * Imports Perla's content (pages, prices, menu, FAQ, workshops, menus).
	 *
	 * ## OPTIONS
	 *
	 * [--update-pages]
	 * : Replace the content of existing pages.
	 *
	 * [--images]
	 * : Download images from perlasthlm.se into the media library.
	 *
	 * [--products]
	 * : Create the webshop products (requires WooCommerce).
	 *
	 * [--settings]
	 * : Store contact details and opening hours as theme settings.
	 *
	 * [--skip-pages]
	 * : Do not create pages or posts.
	 *
	 * [--skip-menus]
	 * : Do not create menus.
	 *
	 * ## EXAMPLES
	 *
	 *     wp perla import --images --products
	 *
	 * @param array $args       Positional args.
	 * @param array $assoc_args Flags.
	 */
	public function import( $args, $assoc_args ) {
		$importer = new Perla_Importer(
			array(
				'pages'        => empty( $assoc_args['skip-pages'] ),
				'update_pages' => ! empty( $assoc_args['update-pages'] ),
				'images'       => ! empty( $assoc_args['images'] ),
				'products'     => ! empty( $assoc_args['products'] ),
				'settings'     => ! empty( $assoc_args['settings'] ),
				'menus'        => empty( $assoc_args['skip-menus'] ),
			)
		);
		foreach ( $importer->run() as $line ) {
			WP_CLI::log( $line );
		}
		WP_CLI::success( 'Import klar.' );
	}

	/**
	 * Shows whether Perla is open right now, and the weekly hours.
	 *
	 * [--at=<datetime>]
	 * : Evaluate at another time, e.g. "2026-12-24 16:00".
	 *
	 * @param array $args       Positional args.
	 * @param array $assoc_args Flags.
	 */
	public function status( $args, $assoc_args ) {
		$at = isset( $assoc_args['at'] ) ? new DateTimeImmutable( $assoc_args['at'], perla_timezone() ) : null;
		WP_CLI::log( perla_open_status( $at )['text'] );
		foreach ( perla_weekly_rows() as $row ) {
			WP_CLI::log( sprintf( '%-10s %s', $row['days'], $row['hours'] ) );
		}
	}

	/**
	 * Exports or imports Theme Adjustments as JSON.
	 *
	 * <action>
	 * : export, import or reset.
	 *
	 * [<file>]
	 * : JSON file for import.
	 *
	 * @param array $args Positional args.
	 */
	public function settings( $args ) {
		list( $action ) = $args;
		if ( 'export' === $action ) {
			WP_CLI::line( (string) wp_json_encode( array( 'mods' => perla_export_mods() ), JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES ) );
		} elseif ( 'import' === $action && ! empty( $args[1] ) ) {
			$data = json_decode( (string) file_get_contents( $args[1] ), true ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_get_contents_file_get_contents
			WP_CLI::success( sprintf( '%d inställningar importerade.', perla_import_mods( $data['mods'] ?? array() ) ) );
		} elseif ( 'reset' === $action ) {
			perla_reset_mods();
			WP_CLI::success( 'Inställningarna är återställda.' );
		} else {
			WP_CLI::error( 'Använd: wp perla settings export|import <fil>|reset' );
		}
	}
}

WP_CLI::add_command( 'perla', 'Perla_CLI' );
