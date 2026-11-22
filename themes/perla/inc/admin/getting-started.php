<?php
/**
 * "Kom igång" admin page: checklist, content import and shortcuts.
 *
 * @package Perla
 */

defined( 'ABSPATH' ) || exit;

/**
 * Checklist items: label => [done, link].
 *
 * @return array<string,array{0:bool,1:string}>
 */
function perla_checklist() {
	$locations = get_nav_menu_locations();
	$counts    = static function ( $type ) {
		$c = wp_count_posts( $type );
		return $c ? (int) ( $c->publish ?? 0 ) : 0;
	};
	return array(
		__( 'Logotyp vald', 'perla' )                      => array( has_custom_logo(), admin_url( 'customize.php?autofocus[section]=perla_header' ) ),
		__( 'Öppettider och avvikande dagar', 'perla' )    => array( (bool) array_filter( array_map( static fn( $d ) => perla_mod( 'hours_' . $d ), array_keys( perla_weekdays() ) ) ), admin_url( 'customize.php?autofocus[section]=perla_hours' ) ),
		__( 'Bokning inställd (resOS)', 'perla' )          => array( (bool) Perla_Booking::url(), admin_url( 'customize.php?autofocus[section]=perla_booking' ) ),
		__( 'Adress, e-post och sociala medier', 'perla' ) => array( perla_mod( 'street' ) && perla_mod( 'email' ), admin_url( 'customize.php?autofocus[section]=perla_business' ) ),
		__( 'Prislista', 'perla' )                         => array( $counts( 'perla_price' ) > 0, admin_url( 'edit.php?post_type=perla_price' ) ),
		__( 'Cafémeny', 'perla' )                          => array( $counts( 'perla_menu_item' ) > 0, admin_url( 'edit.php?post_type=perla_menu_item' ) ),
		__( 'FAQ', 'perla' )                               => array( $counts( 'perla_faq' ) > 0, admin_url( 'edit.php?post_type=perla_faq' ) ),
		__( 'Huvudmeny och sidfotsmeny', 'perla' )         => array( ! empty( $locations['primary'] ) && ! empty( $locations['footer'] ), admin_url( 'nav-menus.php?action=locations' ) ),
		__( 'Statisk startsida vald', 'perla' )            => array( 'page' === get_option( 'show_on_front' ), admin_url( 'options-reading.php' ) ),
		__( 'Presentkort i webbshopen', 'perla' )          => array( perla_has_woo() && term_exists( 'presenkort', 'product_cat' ), perla_has_woo() ? admin_url( 'edit.php?post_type=product' ) : admin_url( 'plugin-install.php?s=woocommerce&tab=search' ) ),
		__( 'Bilder i galleriet (Gallerikategorier)', 'perla' ) => array( (bool) get_terms( array( 'taxonomy' => 'perla_gallery_cat', 'hide_empty' => true, 'fields' => 'ids' ) ), admin_url( 'upload.php' ) ), // phpcs:ignore WordPress.Arrays.ArrayDeclarationSpacing.AssociativeArrayFound
		__( 'Recensioner (valfritt)', 'perla' )            => array( $counts( 'perla_review' ) > 0, admin_url( 'edit.php?post_type=perla_review' ) ),
	);
}

/**
 * Renders the page.
 */
function perla_getting_started_page() {
	$log = get_transient( 'perla_import_log_' . get_current_user_id() );
	if ( $log ) {
		delete_transient( 'perla_import_log_' . get_current_user_id() );
	}
	?>
	<div class="wrap perla-admin">
		<h1><?php esc_html_e( 'Kom igång med Perla', 'perla' ); ?></h1>
		<p class="about-description"><?php esc_html_e( 'Temat är byggt för Perla Stockholm. Bocka av listan nedan – det mesta ändras i Theme Adjustments utan att du behöver öppna Elementor.', 'perla' ); ?></p>

		<?php if ( $log ) : ?>
			<div class="notice notice-success"><p><strong><?php esc_html_e( 'Importen är klar:', 'perla' ); ?></strong></p><ul style="list-style:disc;margin-left:2em">
				<?php foreach ( (array) $log as $line ) : ?>
					<li><?php echo esc_html( $line ); ?></li>
				<?php endforeach; ?>
			</ul></div>
		<?php endif; ?>

		<h2><?php esc_html_e( 'Checklista', 'perla' ); ?></h2>
		<table class="widefat striped" style="max-width:760px">
			<tbody>
			<?php foreach ( perla_checklist() as $label => list( $done, $link ) ) : ?>
				<tr>
					<td style="width:2em"><?php echo $done ? '<span class="dashicons dashicons-yes-alt" style="color:#2e7d32" aria-hidden="true"></span><span class="screen-reader-text">' . esc_html__( 'Klart', 'perla' ) . '</span>' : '<span class="dashicons dashicons-marker" style="color:#b76e79" aria-hidden="true"></span><span class="screen-reader-text">' . esc_html__( 'Att göra', 'perla' ) . '</span>'; ?></td>
					<td><?php echo esc_html( $label ); ?></td>
					<td style="text-align:right"><a href="<?php echo esc_url( $link ); ?>"><?php echo $done ? esc_html__( 'Ändra', 'perla' ) : esc_html__( 'Ordna', 'perla' ); ?></a></td>
				</tr>
			<?php endforeach; ?>
			</tbody>
		</table>

		<h2><?php esc_html_e( 'Importera innehåll från perlasthlm.se', 'perla' ); ?></h2>
		<p><?php esc_html_e( 'Skapar prislista, cafémeny, FAQ, workshopdatum, menyer och de sidor som saknas. Befintliga sidor ändras inte om du inte väljer det.', 'perla' ); ?></p>
		<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
			<input type="hidden" name="action" value="perla_import_content">
			<?php wp_nonce_field( 'perla_import_content' ); ?>
			<fieldset>
				<legend class="screen-reader-text"><?php esc_html_e( 'Alternativ', 'perla' ); ?></legend>
				<label><input type="checkbox" name="structured" value="1" checked> <?php esc_html_e( 'Prislista, cafémeny, FAQ och workshops', 'perla' ); ?></label><br>
				<label><input type="checkbox" name="pages" value="1" checked> <?php esc_html_e( 'Sidor och nyheter som saknas', 'perla' ); ?></label><br>
				<label><input type="checkbox" name="update_pages" value="1"> <?php esc_html_e( 'Ersätt innehållet i befintliga sidor (Elementor-sidor byts till blockinnehåll)', 'perla' ); ?></label><br>
				<label><input type="checkbox" name="menus" value="1" checked> <?php esc_html_e( 'Menyer (om inga menyer är valda)', 'perla' ); ?></label><br>
				<label><input type="checkbox" name="front" value="1" checked> <?php esc_html_e( 'Ställ in startsida och nyhetssida', 'perla' ); ?></label><br>
				<label><input type="checkbox" name="images" value="1"> <?php esc_html_e( 'Ladda ned bilder från perlasthlm.se till mediebiblioteket (behövs på en ny installation)', 'perla' ); ?></label><br>
				<label><input type="checkbox" name="products" value="1" <?php disabled( ! perla_has_woo() ); ?>> <?php esc_html_e( 'Webbshopens produkter (kräver WooCommerce)', 'perla' ); ?></label><br>
				<label><input type="checkbox" name="settings" value="1"> <?php esc_html_e( 'Spara kontaktuppgifter och öppettider som egna inställningar', 'perla' ); ?></label>
			</fieldset>
			<?php submit_button( __( 'Importera', 'perla' ) ); ?>
		</form>

		<h2><?php esc_html_e( 'Genvägar', 'perla' ); ?></h2>
		<ul style="list-style:disc;margin-left:2em">
			<li><a href="<?php echo esc_url( admin_url( 'customize.php?autofocus[panel]=perla_adjustments' ) ); ?>"><?php esc_html_e( 'Theme Adjustments (färger, typsnitt, header, öppettider, bokning)', 'perla' ); ?></a></li>
			<li><a href="<?php echo esc_url( admin_url( 'edit.php?post_type=perla_inquiry' ) ); ?>"><?php esc_html_e( 'Förfrågningar', 'perla' ); ?></a></li>
			<li><a href="<?php echo esc_url( admin_url( 'themes.php?page=perla-adjustments' ) ); ?>"><?php esc_html_e( 'Exportera eller importera inställningar', 'perla' ); ?></a></li>
			<li><?php esc_html_e( 'Shortcodes: [perla_price_list], [perla_menu], [perla_faq], [perla_experiences], [perla_packages], [perla_events], [perla_opening_hours], [perla_visit], [perla_booking], [perla_inquiry form="event|course|contact|booking"], [perla_gift_cards], [perla_gallery], [perla_reviews], [perla_newsletter].', 'perla' ); ?></li>
		</ul>
	</div>
	<?php
}

/**
 * Handles the import form.
 */
function perla_handle_import_content() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		wp_die( esc_html__( 'Du har inte behörighet.', 'perla' ), 403 );
	}
	check_admin_referer( 'perla_import_content' );
	$opts = array();
	foreach ( array( 'structured', 'pages', 'update_pages', 'menus', 'front', 'images', 'products', 'settings' ) as $key ) {
		$opts[ $key ] = ! empty( $_POST[ $key ] );
	}
	$importer = new Perla_Importer( $opts );
	set_transient( 'perla_import_log_' . get_current_user_id(), $importer->run(), 5 * MINUTE_IN_SECONDS );
	wp_safe_redirect( admin_url( 'admin.php?page=perla' ) );
	exit;
}
add_action( 'admin_post_perla_import_content', 'perla_handle_import_content' );
