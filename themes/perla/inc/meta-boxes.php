<?php
/**
 * Meta boxes for experiences (pages), prices, menu items, workshops and reviews.
 *
 * Fields are declared once in perla_meta_fields() and rendered/saved generically, so
 * staff can change prices and dates without opening Elementor.
 *
 * @package Perla
 */

defined( 'ABSPATH' ) || exit;

/**
 * Allergen choices for the café menu.
 *
 * @return array<string,string>
 */
function perla_allergens() {
	return array(
		'gluten' => __( 'Gluten', 'perla' ),
		'laktos' => __( 'Laktos', 'perla' ),
		'notter' => __( 'Nötter', 'perla' ),
		'agg'    => __( 'Ägg', 'perla' ),
		'vegan'  => __( 'Vegansk', 'perla' ),
	);
}

/**
 * Field definitions per post type.
 *
 * @return array<string,array{title:string,fields:array<string,array<string,mixed>>}>
 */
function perla_meta_fields() {
	return array(
		'page'            => array(
			'title'  => __( 'Upplevelse – uppgifter', 'perla' ),
			'note'   => __( 'Används när sidan har mallen "Upplevelse / event": i faktarutan, på korten under Event och i förfrågningsformuläret.', 'perla' ),
			'fields' => array(
				'_perla_exp_label'     => array(
					'type'  => 'text',
					'label' => __( 'Namn på kortet', 'perla' ),
				),
				'_perla_exp_summary'   => array(
					'type'  => 'textarea',
					'label' => __( 'Kort beskrivning (kort och sökresultat)', 'perla' ),
				),
				'_perla_exp_price'     => array(
					'type'  => 'text',
					'label' => __( 'Pris från (kr)', 'perla' ),
				),
				'_perla_exp_unit'      => array(
					'type'    => 'text',
					'label'   => __( 'Prisenhet', 'perla' ),
					'default' => 'kr. per person',
				),
				'_perla_exp_duration'  => array(
					'type'  => 'text',
					'label' => __( 'Längd', 'perla' ),
				),
				'_perla_exp_group_min' => array(
					'type'  => 'number',
					'label' => __( 'Minsta antal personer', 'perla' ),
				),
				'_perla_exp_group_max' => array(
					'type'  => 'number',
					'label' => __( 'Högsta antal personer', 'perla' ),
				),
				'_perla_exp_age'       => array(
					'type'  => 'text',
					'label' => __( 'Ålder', 'perla' ),
				),
				'_perla_exp_includes'  => array(
					'type'  => 'lines',
					'label' => __( 'Det här ingår (en per rad)', 'perla' ),
				),
				'_perla_exp_packages'  => array(
					'type'        => 'packages',
					'label'       => __( 'Paket (ett per rad)', 'perla' ),
					'description' => __( 'Format: Namn | pris | enhet | punkt; punkt; punkt | notis. Exempel: Möhippapaket #1 | 349 | kr. per person | Armband; 4 extra pärlor; En valfri dryck | Min 10 personer per sällskap.', 'perla' ),
				),
				'_perla_exp_fika'      => array(
					'type'        => 'lines',
					'label'       => __( 'Fika att förbeställa i formuläret (en per rad)', 'perla' ),
					'description' => __( 'Lämna tomt för standardlistan i Theme Adjustments → Bokning. Skriv "-" för att dölja.', 'perla' ),
				),
				'_perla_exp_slots'     => array(
					'type'  => 'lines',
					'label' => __( 'Tider att välja i anmälan (kurser, en per rad)', 'perla' ),
				),
				'_perla_exp_cta'       => array(
					'type'    => 'select',
					'label'   => __( 'Knapp på kortet och i faktarutan', 'perla' ),
					'choices' => array(
						'inquiry' => __( 'Skicka förfrågan (formulär på sidan)', 'perla' ),
						'booking' => __( 'Boka bord', 'perla' ),
						'page'    => __( 'Läs mer', 'perla' ),
					),
				),
				'_perla_exp_featured'  => array(
					'type'  => 'checkbox',
					'label' => __( 'Visa bland utvalda upplevelser', 'perla' ),
				),
				'_perla_exp_order'     => array(
					'type'  => 'number',
					'label' => __( 'Sortering (lägst först)', 'perla' ),
				),
			),
		),
		'perla_price'     => array(
			'title'  => __( 'Pris', 'perla' ),
			'fields' => array(
				'_perla_price'       => array(
					'type'  => 'text',
					'label' => __( 'Pris (kr)', 'perla' ),
				),
				'_perla_prefix'      => array(
					'type'        => 'text',
					'label'       => __( 'Prefix', 'perla' ),
					'description' => __( 'T.ex. "fr."', 'perla' ),
				),
				'_perla_unit'        => array(
					'type'        => 'text',
					'label'       => __( 'Enhet', 'perla' ),
					'description' => __( 'Tomt = kr. Exempel: "kr. per person"', 'perla' ),
				),
				'_perla_description' => array(
					'type'  => 'textarea',
					'label' => __( 'Beskrivning (valfri)', 'perla' ),
				),
			),
		),
		'perla_menu_item' => array(
			'title'  => __( 'Menyrad', 'perla' ),
			'fields' => array(
				'_perla_price'       => array(
					'type'  => 'text',
					'label' => __( 'Pris (kr, valfritt)', 'perla' ),
				),
				'_perla_description' => array(
					'type'  => 'textarea',
					'label' => __( 'Beskrivning (valfri)', 'perla' ),
				),
				'_perla_allergens'   => array(
					'type'    => 'checkboxes',
					'label'   => __( 'Allergener och kost', 'perla' ),
					'choices' => perla_allergens(),
				),
			),
		),
		'perla_event'     => array(
			'title'  => __( 'Datum och bokning', 'perla' ),
			'fields' => array(
				'_perla_start'    => array(
					'type'  => 'datetime',
					'label' => __( 'Start', 'perla' ),
				),
				'_perla_end'      => array(
					'type'        => 'datetime',
					'label'       => __( 'Slut', 'perla' ),
					'description' => __( 'Workshoppen döljs automatiskt när sluttiden har passerat.', 'perla' ),
				),
				'_perla_price'    => array(
					'type'  => 'text',
					'label' => __( 'Pris (kr per person)', 'perla' ),
				),
				'_perla_seats'    => array(
					'type'        => 'number',
					'label'       => __( 'Platser kvar', 'perla' ),
					'description' => __( 'Tomt = visas inte. 0 = fullbokat.', 'perla' ),
				),
				'_perla_page'     => array(
					'type'        => 'text',
					'label'       => __( 'Tillhör sidan (slug)', 'perla' ),
					'description' => __( 'T.ex. smyckesworkshop. Knappen leder till sidans formulär.', 'perla' ),
				),
				'_perla_book_url' => array(
					'type'  => 'url',
					'label' => __( 'Egen bokningslänk (valfri)', 'perla' ),
				),
			),
		),
		'perla_review'    => array(
			'title'  => __( 'Recension', 'perla' ),
			'note'   => __( 'Titeln är namnet eller initialerna som visas. Publicera bara recensioner du har lov att använda.', 'perla' ),
			'fields' => array(
				'_perla_rating' => array(
					'type'    => 'select',
					'label'   => __( 'Betyg', 'perla' ),
					'choices' => array(
						'5' => '5',
						'4' => '4',
						'3' => '3',
						'2' => '2',
						'1' => '1',
					),
				),
				'_perla_source' => array(
					'type'    => 'select',
					'label'   => __( 'Källa', 'perla' ),
					'choices' => array(
						'google'    => 'Google',
						'instagram' => 'Instagram',
						'facebook'  => 'Facebook',
						'other'     => __( 'Annan', 'perla' ),
					),
				),
			),
		),
	);
}

/**
 * Registers meta for the REST API (block editor, Elementor dynamic tags).
 */
function perla_register_meta() {
	foreach ( perla_meta_fields() as $post_type => $box ) {
		foreach ( $box['fields'] as $key => $field ) {
			$is_array = in_array( $field['type'], array( 'lines', 'checkboxes', 'packages' ), true );
			if ( 'packages' === $field['type'] ) {
				// Nested structure: edited in the meta box only.
				$rest = false;
			} elseif ( $is_array ) {
				$rest = array(
					'schema' => array(
						'type'  => 'array',
						'items' => array( 'type' => 'string' ),
					),
				);
			} else {
				$rest = true;
			}
			register_post_meta(
				$post_type,
				$key,
				array(
					'single'        => true,
					'type'          => $is_array ? 'array' : 'string',
					'show_in_rest'  => $rest,
					'auth_callback' => static function () {
						return current_user_can( 'edit_posts' );
					},
				)
			);
		}
	}
}
add_action( 'init', 'perla_register_meta', 20 );

/**
 * Adds the meta boxes.
 *
 * @param string  $post_type Post type.
 * @param WP_Post $post      Post.
 */
function perla_add_meta_boxes( $post_type, $post = null ) {
	$fields = perla_meta_fields();
	if ( ! isset( $fields[ $post_type ] ) ) {
		return;
	}
	add_meta_box(
		'perla-meta-' . $post_type,
		$fields[ $post_type ]['title'],
		'perla_render_meta_box',
		$post_type,
		'normal',
		'page' === $post_type ? 'low' : 'high',
		array( 'post_type' => $post_type )
	);
}
add_action( 'add_meta_boxes', 'perla_add_meta_boxes', 10, 2 );

/**
 * Converts stored packages to editable lines.
 *
 * @param array $packages Packages.
 * @return string
 */
function perla_packages_to_text( $packages ) {
	$lines = array();
	foreach ( (array) $packages as $pkg ) {
		$lines[] = implode(
			' | ',
			array(
				$pkg['name'] ?? '',
				$pkg['price'] ?? '',
				$pkg['unit'] ?? '',
				implode( '; ', (array) ( $pkg['items'] ?? array() ) ),
				$pkg['note'] ?? '',
			)
		);
	}
	return implode( "\n", $lines );
}

/**
 * Parses package lines.
 *
 * @param string $text Text.
 * @return array
 */
function perla_text_to_packages( $text ) {
	$packages = array();
	foreach ( perla_lines( $text ) as $line ) {
		$parts      = array_map( 'trim', explode( '|', $line ) );
		$packages[] = array(
			'name'  => sanitize_text_field( $parts[0] ?? '' ),
			'price' => sanitize_text_field( $parts[1] ?? '' ),
			'unit'  => sanitize_text_field( $parts[2] ?? '' ),
			'items' => array_values( array_filter( array_map( 'sanitize_text_field', array_map( 'trim', explode( ';', $parts[3] ?? '' ) ) ) ) ),
			'note'  => sanitize_text_field( $parts[4] ?? '' ),
		);
	}
	return $packages;
}

/**
 * Renders a meta box.
 *
 * @param WP_Post $post Post.
 * @param array   $box  Box args.
 */
function perla_render_meta_box( $post, $box ) {
	$def = perla_meta_fields()[ $box['args']['post_type'] ];
	wp_nonce_field( 'perla_meta_' . $post->ID, 'perla_meta_nonce' );
	if ( ! empty( $def['note'] ) ) {
		echo '<p class="description">' . esc_html( $def['note'] ) . '</p>';
	}
	echo '<table class="form-table perla-meta" role="presentation"><tbody>';
	foreach ( $def['fields'] as $key => $field ) {
		$value = get_post_meta( $post->ID, $key, true );
		if ( '' === $value && isset( $field['default'] ) ) {
			$value = $field['default'];
		}
		$id = 'perla-' . sanitize_html_class( ltrim( $key, '_' ) );
		echo '<tr><th scope="row"><label for="' . esc_attr( $id ) . '">' . esc_html( $field['label'] ) . '</label></th><td>';
		switch ( $field['type'] ) {
			case 'textarea':
				printf( '<textarea id="%1$s" name="%2$s" rows="3" class="large-text">%3$s</textarea>', esc_attr( $id ), esc_attr( $key ), esc_textarea( (string) $value ) );
				break;
			case 'lines':
				printf( '<textarea id="%1$s" name="%2$s" rows="4" class="large-text">%3$s</textarea>', esc_attr( $id ), esc_attr( $key ), esc_textarea( implode( "\n", (array) $value ) ) );
				break;
			case 'packages':
				printf( '<textarea id="%1$s" name="%2$s" rows="5" class="large-text code">%3$s</textarea>', esc_attr( $id ), esc_attr( $key ), esc_textarea( perla_packages_to_text( $value ) ) );
				break;
			case 'number':
				printf( '<input type="number" id="%1$s" name="%2$s" value="%3$s" class="small-text" min="0">', esc_attr( $id ), esc_attr( $key ), esc_attr( (string) $value ) );
				break;
			case 'url':
				printf( '<input type="url" id="%1$s" name="%2$s" value="%3$s" class="regular-text">', esc_attr( $id ), esc_attr( $key ), esc_attr( (string) $value ) );
				break;
			case 'datetime':
				$value = $value ? str_replace( ' ', 'T', (string) $value ) : '';
				printf( '<input type="datetime-local" id="%1$s" name="%2$s" value="%3$s">', esc_attr( $id ), esc_attr( $key ), esc_attr( $value ) );
				break;
			case 'checkbox':
				printf( '<input type="checkbox" id="%1$s" name="%2$s" value="1" %3$s>', esc_attr( $id ), esc_attr( $key ), checked( (bool) $value, true, false ) );
				break;
			case 'select':
				printf( '<select id="%1$s" name="%2$s">', esc_attr( $id ), esc_attr( $key ) );
				foreach ( $field['choices'] as $choice => $label ) {
					printf( '<option value="%1$s" %2$s>%3$s</option>', esc_attr( $choice ), selected( (string) $value, (string) $choice, false ), esc_html( $label ) );
				}
				echo '</select>';
				break;
			case 'checkboxes':
				echo '<fieldset id="' . esc_attr( $id ) . '">';
				foreach ( $field['choices'] as $choice => $label ) {
					printf( '<label style="margin-right:1em"><input type="checkbox" name="%1$s[]" value="%2$s" %3$s> %4$s</label>', esc_attr( $key ), esc_attr( $choice ), checked( in_array( $choice, (array) $value, true ), true, false ), esc_html( $label ) );
				}
				echo '</fieldset>';
				break;
			default:
				printf( '<input type="text" id="%1$s" name="%2$s" value="%3$s" class="regular-text">', esc_attr( $id ), esc_attr( $key ), esc_attr( (string) $value ) );
		}
		if ( ! empty( $field['description'] ) ) {
			echo '<p class="description">' . esc_html( $field['description'] ) . '</p>';
		}
		echo '</td></tr>';
	}
	echo '</tbody></table>';
}

/**
 * Saves meta box values.
 *
 * @param int     $post_id Post ID.
 * @param WP_Post $post    Post.
 */
function perla_save_meta( $post_id, $post ) {
	$defs = perla_meta_fields();
	if ( ! isset( $defs[ $post->post_type ] ) ) {
		return;
	}
	if ( ! isset( $_POST['perla_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['perla_meta_nonce'] ) ), 'perla_meta_' . $post_id ) ) {
		return;
	}
	if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	foreach ( $defs[ $post->post_type ]['fields'] as $key => $field ) {
		$raw = isset( $_POST[ $key ] ) ? wp_unslash( $_POST[ $key ] ) : null; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Sanitized per type below.
		switch ( $field['type'] ) {
			case 'checkbox':
				$value = $raw ? '1' : '';
				break;
			case 'checkboxes':
				$value = array_values( array_intersect( array_map( 'sanitize_key', (array) $raw ), array_keys( $field['choices'] ) ) );
				break;
			case 'lines':
				$value = array_map( 'sanitize_text_field', perla_lines( (string) $raw ) );
				break;
			case 'packages':
				$value = perla_text_to_packages( (string) $raw );
				break;
			case 'textarea':
				$value = sanitize_textarea_field( (string) $raw );
				break;
			case 'number':
				$value = '' === trim( (string) $raw ) ? '' : (string) absint( $raw );
				break;
			case 'url':
				$value = esc_url_raw( (string) $raw );
				break;
			case 'datetime':
				$value = perla_sanitize_datetime( (string) $raw );
				break;
			case 'select':
				$value = array_key_exists( (string) $raw, $field['choices'] ) ? (string) $raw : '';
				break;
			default:
				$value = sanitize_text_field( (string) $raw );
		}
		update_post_meta( $post_id, $key, $value );
	}

	// Workshops: the end defaults to the start, so expired dates can be hidden with one query.
	if ( 'perla_event' === $post->post_type && ! get_post_meta( $post_id, '_perla_end', true ) ) {
		update_post_meta( $post_id, '_perla_end', get_post_meta( $post_id, '_perla_start', true ) );
	}
}
add_action( 'save_post', 'perla_save_meta', 10, 2 );

/**
 * Normalises "2026-01-20T16:30" to "2026-01-20 16:30" (site time).
 *
 * @param string $value Value.
 * @return string
 */
function perla_sanitize_datetime( $value ) {
	$value = str_replace( 'T', ' ', trim( $value ) );
	$date  = DateTimeImmutable::createFromFormat( 'Y-m-d H:i', substr( $value, 0, 16 ), perla_timezone() );
	return $date ? $date->format( 'Y-m-d H:i' ) : '';
}

/**
 * Experience meta for a page, with defaults.
 *
 * @param int $post_id Page ID.
 * @return array<string,mixed>
 */
function perla_experience( $post_id ) {
	$out = array();
	foreach ( perla_meta_fields()['page']['fields'] as $key => $field ) {
		$value = get_post_meta( $post_id, $key, true );
		if ( ( '' === $value || array() === $value ) && isset( $field['default'] ) ) {
			$value = $field['default'];
		}
		$out[ str_replace( '_perla_exp_', '', $key ) ] = $value;
	}
	if ( ! $out['label'] ) {
		$out['label'] = get_the_title( $post_id );
	}
	if ( ! $out['summary'] ) {
		$out['summary'] = get_the_excerpt( $post_id );
	}
	if ( ! $out['cta'] ) {
		$out['cta'] = 'page';
	}
	return $out;
}

/**
 * Pages that use the experience template.
 *
 * @param array $args Optional: featured (bool), limit (int), exclude (int).
 * @return WP_Post[]
 */
function perla_experiences( $args = array() ) {
	$args  = wp_parse_args(
		$args,
		array(
			'featured' => false,
			'limit'    => -1,
			'exclude'  => 0,
		)
	);
	$query = array(
		'post_type'      => 'page',
		'posts_per_page' => -1,
		'post__not_in'   => $args['exclude'] ? array( (int) $args['exclude'] ) : array(),
		'meta_query'     => array( // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_query
			array(
				'key'   => '_wp_page_template',
				'value' => 'templates/template-experience.php',
			),
		),
		'orderby'        => array( 'menu_order' => 'ASC' ),
	);
	if ( $args['featured'] ) {
		$query['meta_query'][] = array(
			'key'   => '_perla_exp_featured',
			'value' => '1',
		);
	}
	$posts = get_posts( $query );
	usort(
		$posts,
		static function ( $a, $b ) {
			$oa = get_post_meta( $a->ID, '_perla_exp_order', true );
			$ob = get_post_meta( $b->ID, '_perla_exp_order', true );
			return ( '' === $oa ? 999 : (int) $oa ) <=> ( '' === $ob ? 999 : (int) $ob );
		}
	);
	return (int) $args['limit'] > 0 ? array_slice( $posts, 0, (int) $args['limit'] ) : $posts;
}
