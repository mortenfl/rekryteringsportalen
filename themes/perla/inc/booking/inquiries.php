<?php
/**
 * Request forms (event, course, contact, booking) – saved in admin and e-mailed.
 *
 * Protection: nonce, honeypot, minimum fill time and a per-IP rate limit. No external
 * captcha is loaded, so the forms work without cookie consent.
 *
 * @package Perla
 */

defined( 'ABSPATH' ) || exit;

/**
 * Registers the private inquiry post type.
 */
function perla_register_inquiries() {
	register_post_type(
		'perla_inquiry',
		array(
			'labels'          => perla_type_labels( __( 'Förfrågan', 'perla' ), __( 'Förfrågningar', 'perla' ) ),
			'public'          => false,
			'show_ui'         => true,
			'show_in_menu'    => 'perla',
			'show_in_rest'    => false,
			'supports'        => array( 'title' ),
			'capability_type' => 'post',
			'capabilities'    => array( 'create_posts' => 'do_not_allow' ),
			'map_meta_cap'    => true,
		)
	);
}
add_action( 'init', 'perla_register_inquiries' );

/**
 * Field definitions per form type.
 *
 * @param string $form    Form type.
 * @param int    $page_id Page the form is on (packages, fika and course times come from it).
 * @return array<string,array<string,mixed>>
 */
function perla_inquiry_fields( $form, $page_id = 0 ) {
	$name    = array(
		'label'        => __( 'Namn', 'perla' ),
		'type'         => 'text',
		'required'     => true,
		'autocomplete' => 'name',
	);
	$email   = array(
		'label'        => __( 'E-post', 'perla' ),
		'type'         => 'email',
		'required'     => true,
		'autocomplete' => 'email',
	);
	$phone   = array(
		'label'        => __( 'Mobil', 'perla' ),
		'type'         => 'tel',
		'required'     => false,
		'autocomplete' => 'tel',
	);
	$message = array(
		'label' => __( 'Meddelande', 'perla' ),
		'type'  => 'textarea',
		'wide'  => true,
	);
	$date    = array(
		'label'    => __( 'Önskat datum', 'perla' ),
		'type'     => 'date',
		'required' => true,
	);

	$exp = $page_id ? perla_experience( $page_id ) : array();

	switch ( $form ) {
		case 'event':
			$fields = array(
				'name'  => $name,
				'email' => $email,
				'phone' => array_merge( $phone, array( 'required' => true ) ),
				'date'  => $date,
				'guest' => array(
					'label'    => __( 'Antal personer', 'perla' ),
					'type'     => 'number',
					'required' => true,
					'min'      => (int) ( $exp['group_min'] ?? 1 ) > 0 ? (int) $exp['group_min'] : 1,
					'max'      => (int) ( $exp['group_max'] ?? 0 ) > 0 ? (int) $exp['group_max'] : 100,
				),
			);
			if ( ! empty( $exp['age'] ) && str_contains( mb_strtolower( (string) get_the_title( $page_id ) ), 'födelsedag' ) ) {
				$fields['age'] = array(
					/* translators: %s: age, e.g. "från 10 år" */
					'label' => sprintf( __( 'Ålder på den som fyller år (%s)', 'perla' ), mb_strtolower( (string) $exp['age'] ) ),
					'type'  => 'text',
				);
			}
			$packages = array();
			foreach ( (array) ( $exp['packages'] ?? array() ) as $pkg ) {
				$text       = $pkg['name'] . ( $pkg['items'] ? ' – ' . implode( ', ', array_map( static fn( $i ) => rtrim( $i, '.' ), array_slice( $pkg['items'], 0, 3 ) ) ) : '' ) . ( $pkg['price'] ? ' – ' . perla_format_price( $pkg['price'], '', $pkg['unit'] ) : '' );
				$packages[] = $text;
			}
			if ( $packages ) {
				$fields['package'] = array(
					'label'    => __( 'Paket', 'perla' ),
					'type'     => 'radio',
					'choices'  => $packages,
					'required' => true,
					'wide'     => true,
				);
			}
			$fika = (array) ( $exp['fika'] ?? array() );
			if ( ! $fika ) {
				$fika = perla_lines( (string) perla_mod( 'inquiry_fika' ) );
			}
			if ( array( '-' ) !== $fika && $fika ) {
				$fields['fika'] = array(
					'label'   => __( 'Förbeställ fika (valfritt)', 'perla' ),
					'type'    => 'checkboxes',
					'choices' => $fika,
					'wide'    => true,
				);
			}
			$fields['message'] = $message;
			break;

		case 'course':
			$fields = array(
				'participant' => array(
					'label'    => __( 'Deltagarens namn', 'perla' ),
					'type'     => 'text',
					'required' => true,
				),
				'age'         => array(
					'label'    => __( 'Ålder', 'perla' ),
					'type'     => 'number',
					'required' => true,
					'min'      => 5,
					'max'      => 99,
				),
				'name'        => array_merge( $name, array( 'label' => __( 'Vårdnadshavares namn', 'perla' ) ) ),
				'email'       => $email,
				'phone'       => array_merge( $phone, array( 'required' => true ) ),
			);
			$slots  = (array) ( $exp['slots'] ?? array() );
			if ( $slots ) {
				$fields['slot'] = array(
					'label'    => __( 'Välj tid', 'perla' ),
					'type'     => 'radio',
					'choices'  => $slots,
					'required' => true,
					'wide'     => true,
				);
			}
			$fields['message'] = $message;
			break;

		case 'booking':
			$fields = array(
				'name'    => $name,
				'email'   => $email,
				'phone'   => $phone,
				'date'    => $date,
				'time'    => array(
					'label' => __( 'Ungefärlig tid', 'perla' ),
					'type'  => 'time',
				),
				'guest'   => array(
					'label'    => __( 'Antal personer', 'perla' ),
					'type'     => 'number',
					'required' => true,
					'min'      => 1,
					'max'      => 30,
				),
				'message' => $message,
			);
			break;

		case 'contact':
		default:
			$fields = array(
				'name'    => $name,
				'email'   => $email,
				'phone'   => $phone,
				'message' => array_merge( $message, array( 'required' => true ) ),
			);
	}

	/**
	 * Filters the fields of a request form.
	 *
	 * @param array  $fields  Fields.
	 * @param string $form    Form type.
	 * @param int    $page_id Page ID.
	 */
	return apply_filters( 'perla_inquiry_fields', $fields, $form, $page_id );
}

/**
 * Renders a request form.
 *
 * @param array $args form (event|course|contact|booking), page (ID), subject, button.
 * @return string
 */
function perla_inquiry_form( $args = array() ) {
	static $instance = 0;
	++$instance;

	$args    = wp_parse_args(
		$args,
		array(
			'form'    => 'contact',
			'page'    => get_queried_object_id(),
			'subject' => '',
			'button'  => __( 'Skicka', 'perla' ),
		)
	);
	$form    = sanitize_key( $args['form'] );
	$page_id = (int) $args['page'];
	$fields  = perla_inquiry_fields( $form, $page_id );
	$uid     = 'perla-form-' . $instance;

	// Result of a previous submit (PRG pattern).
	$state  = array();
	$result = isset( $_GET['perla_inquiry'] ) ? sanitize_key( wp_unslash( $_GET['perla_inquiry'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$token  = isset( $_GET['perla_token'] ) ? sanitize_key( wp_unslash( $_GET['perla_token'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$mine   = isset( $_GET['perla_form'] ) && (int) $_GET['perla_form'] === $instance; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	if ( $mine && $token ) {
		$state = (array) get_transient( 'perla_inq_' . $token );
	}

	ob_start();
	?>
	<?php if ( 1 === $instance ) : ?>
		<span id="perla-inquiry" class="perla-anchor"></span>
	<?php endif; ?>
	<div class="perla-form-wrap" id="<?php echo esc_attr( $uid ); ?>">
		<?php if ( $mine && 'sent' === $result ) : ?>
			<div class="perla-notice perla-notice--success" role="status" tabindex="-1">
				<?php echo perla_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<p><?php echo esc_html( (string) perla_mod( 'inquiry_success' ) ); ?></p>
			</div>
		<?php else : ?>
			<?php if ( $mine && ! empty( $state['errors'] ) ) : ?>
				<div class="perla-notice perla-notice--error" role="alert" tabindex="-1">
					<p><strong><?php esc_html_e( 'Formuläret kunde inte skickas:', 'perla' ); ?></strong></p>
					<ul>
						<?php foreach ( $state['errors'] as $field_key => $error ) : ?>
							<li><?php echo isset( $fields[ $field_key ] ) ? '<a href="#' . esc_attr( $uid . '-' . $field_key ) . '">' . esc_html( $error ) . '</a>' : esc_html( $error ); ?></li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endif; ?>
			<form class="perla-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" novalidate>
				<input type="hidden" name="action" value="perla_inquiry">
				<input type="hidden" name="perla_form_type" value="<?php echo esc_attr( $form ); ?>">
				<input type="hidden" name="perla_page" value="<?php echo esc_attr( (string) $page_id ); ?>">
				<input type="hidden" name="perla_instance" value="<?php echo esc_attr( (string) $instance ); ?>">
				<input type="hidden" name="perla_subject" value="<?php echo esc_attr( $args['subject'] ); ?>">
				<input type="hidden" name="perla_ts" value="<?php echo esc_attr( (string) time() ); ?>">
				<?php wp_nonce_field( 'perla_inquiry', 'perla_nonce' ); ?>
				<div class="perla-form__hp" aria-hidden="true">
					<label for="<?php echo esc_attr( $uid ); ?>-website"><?php esc_html_e( 'Lämna tomt', 'perla' ); ?></label>
					<input type="text" id="<?php echo esc_attr( $uid ); ?>-website" name="perla_website" tabindex="-1" autocomplete="off">
				</div>
				<div class="perla-form__grid">
					<?php
					foreach ( $fields as $key => $field ) {
						echo perla_render_form_field( $uid, $key, $field, $state['values'][ $key ] ?? null, $state['errors'][ $key ] ?? '' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped in the renderer.
					}
					?>
				</div>
				<div class="perla-form__consent">
					<input type="checkbox" id="<?php echo esc_attr( $uid ); ?>-consent" name="perla_consent" value="1" required <?php checked( ! empty( $state['values']['consent'] ) ); ?>>
					<label for="<?php echo esc_attr( $uid ); ?>-consent">
						<?php
						printf(
							/* translators: %s: link to the privacy policy */
							esc_html__( 'Jag godkänner att Perla sparar mina uppgifter för att kunna svara på förfrågan enligt %s.', 'perla' ),
							'<a href="' . esc_url( perla_url( (string) perla_mod( 'privacy_url' ) ) ) . '">' . esc_html__( 'integritetspolicyn', 'perla' ) . '</a>'
						);
						?>
						<span class="perla-required" aria-hidden="true">*</span>
					</label>
				</div>
				<p class="perla-form__actions">
					<button type="submit" class="perla-button"><?php echo esc_html( $args['button'] ); ?></button>
					<span class="perla-form__note"><?php esc_html_e( '* obligatoriskt', 'perla' ); ?></span>
				</p>
			</form>
		<?php endif; ?>
	</div>
	<?php
	return (string) ob_get_clean();
}

/**
 * Renders one field.
 *
 * @param string $uid   Form ID prefix.
 * @param string $key   Field key.
 * @param array  $field Field.
 * @param mixed  $value Previous value.
 * @param string $error Error message.
 * @return string
 */
function perla_render_form_field( $uid, $key, $field, $value, $error ) {
	$id       = $uid . '-' . $key;
	$required = ! empty( $field['required'] );
	$req_html = $required ? ' <span class="perla-required" aria-hidden="true">*</span>' : '';
	$aria     = $error ? ' aria-invalid="true" aria-describedby="' . esc_attr( $id ) . '-error"' : '';
	$req_attr = $required ? ' required' : '';
	$classes  = 'perla-field perla-field--' . $field['type'] . ( empty( $field['wide'] ) ? '' : ' perla-field--wide' ) . ( $error ? ' has-error' : '' );
	$name     = 'perla_fields[' . $key . ']';
	$out      = '<div class="' . esc_attr( $classes ) . '">';

	if ( in_array( $field['type'], array( 'radio', 'checkboxes' ), true ) ) {
		$out .= '<fieldset' . $aria . '><legend>' . esc_html( $field['label'] ) . $req_html . '</legend>';
		foreach ( $field['choices'] as $i => $choice ) {
			$cid     = $id . '-' . $i;
			$type    = 'radio' === $field['type'] ? 'radio' : 'checkbox';
			$checked = 'radio' === $type ? ( (string) $value === (string) $choice ) : in_array( $choice, (array) $value, true );
			$out    .= '<label class="perla-choice" for="' . esc_attr( $cid ) . '"><input type="' . $type . '" id="' . esc_attr( $cid ) . '" name="' . esc_attr( $name . ( 'checkbox' === $type ? '[]' : '' ) ) . '" value="' . esc_attr( $choice ) . '"' . checked( $checked, true, false ) . ( 'radio' === $type ? $req_attr : '' ) . '> <span>' . esc_html( $choice ) . '</span></label>';
		}
		$out .= '</fieldset>';
	} else {
		$out .= '<label for="' . esc_attr( $id ) . '">' . esc_html( $field['label'] ) . $req_html . '</label>';
		$auto = empty( $field['autocomplete'] ) ? '' : ' autocomplete="' . esc_attr( $field['autocomplete'] ) . '"';
		if ( 'textarea' === $field['type'] ) {
			$out .= '<textarea id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" rows="5"' . $req_attr . $aria . '>' . esc_textarea( (string) $value ) . '</textarea>';
		} else {
			$extra = '';
			if ( 'date' === $field['type'] ) {
				$extra = ' min="' . esc_attr( wp_date( 'Y-m-d' ) ) . '"';
			}
			foreach ( array( 'min', 'max' ) as $attr ) {
				if ( isset( $field[ $attr ] ) ) {
					$extra .= ' ' . $attr . '="' . esc_attr( (string) $field[ $attr ] ) . '"';
				}
			}
			$out .= '<input type="' . esc_attr( $field['type'] ) . '" id="' . esc_attr( $id ) . '" name="' . esc_attr( $name ) . '" value="' . esc_attr( (string) $value ) . '"' . $req_attr . $auto . $extra . $aria . '>';
		}
	}
	if ( $error ) {
		$out .= '<p class="perla-field__error" id="' . esc_attr( $id ) . '-error">' . esc_html( $error ) . '</p>';
	}
	return $out . '</div>';
}

/**
 * Handles a submitted form (logged in or not).
 */
function perla_handle_inquiry() {
	// phpcs:disable WordPress.Security.NonceVerification.Missing -- Verified below; the result is shown to the visitor either way.
	$page_id  = isset( $_POST['perla_page'] ) ? absint( $_POST['perla_page'] ) : 0;
	$instance = isset( $_POST['perla_instance'] ) ? absint( $_POST['perla_instance'] ) : 1;
	$form     = isset( $_POST['perla_form_type'] ) ? sanitize_key( wp_unslash( $_POST['perla_form_type'] ) ) : 'contact';
	$subject  = isset( $_POST['perla_subject'] ) ? sanitize_text_field( wp_unslash( $_POST['perla_subject'] ) ) : '';
	$raw      = isset( $_POST['perla_fields'] ) && is_array( $_POST['perla_fields'] ) ? wp_unslash( $_POST['perla_fields'] ) : array(); // phpcs:ignore WordPress.Security.ValidatedSanitizedInput.InputNotSanitized -- Sanitized per field below.
	$back     = $page_id ? get_permalink( $page_id ) : wp_get_referer();
	$back     = $back ? $back : home_url( '/' );
	// phpcs:enable

	$fields = perla_inquiry_fields( $form, $page_id );
	$values = array();
	$errors = array();

	foreach ( $fields as $key => $field ) {
		$value = $raw[ $key ] ?? '';
		switch ( $field['type'] ) {
			case 'email':
				$value = sanitize_email( (string) $value );
				if ( $value && ! is_email( $value ) ) {
					$errors[ $key ] = __( 'Ange en giltig e-postadress.', 'perla' );
				}
				break;
			case 'textarea':
				$value = sanitize_textarea_field( (string) $value );
				break;
			case 'checkboxes':
				$value = array_values( array_intersect( array_map( 'sanitize_text_field', (array) $value ), $field['choices'] ) );
				break;
			case 'radio':
				$value = sanitize_text_field( (string) $value );
				$value = in_array( $value, $field['choices'], true ) ? $value : '';
				break;
			case 'number':
				$value = '' === trim( (string) $value ) ? '' : (string) absint( $value );
				if ( '' !== $value && ( ( isset( $field['min'] ) && (int) $value < $field['min'] ) || ( isset( $field['max'] ) && (int) $value > $field['max'] ) ) ) {
					/* translators: 1: min, 2: max */
					$errors[ $key ] = sprintf( __( 'Ange ett antal mellan %1$d och %2$d.', 'perla' ), $field['min'], $field['max'] );
				}
				break;
			case 'date':
				$value = sanitize_text_field( (string) $value );
				if ( $value && ( ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $value ) || $value < wp_date( 'Y-m-d' ) ) ) {
					$errors[ $key ] = __( 'Välj ett datum från och med idag.', 'perla' );
				}
				break;
			default:
				$value = sanitize_text_field( (string) $value );
		}
		if ( ! empty( $field['required'] ) && ( '' === $value || array() === $value ) && empty( $errors[ $key ] ) ) {
			/* translators: %s: field label */
			$errors[ $key ] = sprintf( __( 'Fyll i %s.', 'perla' ), mb_strtolower( $field['label'] ) );
		}
		$values[ $key ] = $value;
	}
	$values['consent'] = ! empty( $_POST['perla_consent'] ); // phpcs:ignore WordPress.Security.NonceVerification.Missing
	if ( ! $values['consent'] ) {
		$errors['consent'] = __( 'Du behöver godkänna att vi sparar dina uppgifter.', 'perla' );
	}

	$nonce_ok = isset( $_POST['perla_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['perla_nonce'] ) ), 'perla_inquiry' );
	if ( ! $nonce_ok ) {
		$errors['nonce'] = __( 'Sidan har varit öppen för länge. Ladda om sidan och skicka igen.', 'perla' );
	}

	// Spam traps: honeypot and a minimum of three seconds to fill in the form.
	$started = isset( $_POST['perla_ts'] ) ? absint( $_POST['perla_ts'] ) : 0; // phpcs:ignore WordPress.Security.NonceVerification.Missing
	$is_spam = ! empty( $_POST['perla_website'] ) || ( time() - $started ) < 3; // phpcs:ignore WordPress.Security.NonceVerification.Missing

	if ( ! $errors && ! $is_spam && ! perla_rate_limit_ok() ) {
		$errors['rate'] = __( 'Du har skickat många förfrågningar på kort tid. Vänta en stund eller mejla oss direkt.', 'perla' );
	}

	$query = array(
		'perla_form' => $instance,
	);
	if ( $errors ) {
		$token = wp_generate_password( 20, false );
		set_transient(
			'perla_inq_' . strtolower( $token ),
			array(
				'values' => $values,
				'errors' => $errors,
			),
			10 * MINUTE_IN_SECONDS
		);
		$query['perla_inquiry'] = 'error';
		$query['perla_token']   = strtolower( $token );
	} else {
		if ( ! $is_spam ) {
			perla_store_inquiry( $form, $page_id, $subject, $fields, $values );
		}
		$query['perla_inquiry'] = 'sent';
	}

	wp_safe_redirect( add_query_arg( $query, $back ) . '#perla-form-' . $instance );
	exit;
}
add_action( 'admin_post_perla_inquiry', 'perla_handle_inquiry' );
add_action( 'admin_post_nopriv_perla_inquiry', 'perla_handle_inquiry' );

/**
 * Allows five submissions per IP per 10 minutes (only a hash of the IP is stored).
 *
 * @return bool
 */
function perla_rate_limit_ok() {
	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
	$key = 'perla_rl_' . substr( wp_hash( $ip ), 0, 20 );
	$hit = (int) get_transient( $key );
	if ( $hit >= 5 ) {
		return false;
	}
	set_transient( $key, $hit + 1, 10 * MINUTE_IN_SECONDS );
	return true;
}

/**
 * Saves the inquiry and sends the notification e-mail.
 *
 * @param string $form    Form type.
 * @param int    $page_id Page ID.
 * @param string $subject Subject from the form.
 * @param array  $fields  Field definitions.
 * @param array  $values  Clean values.
 * @return int Post ID.
 */
function perla_store_inquiry( $form, $page_id, $subject, $fields, $values ) {
	$topic = $subject ? $subject : ( $page_id ? get_the_title( $page_id ) : __( 'Kontakt', 'perla' ) );
	$name  = $values['name'] ?? '';
	$title = $topic . ' – ' . $name . ( ! empty( $values['date'] ) ? ' – ' . $values['date'] : '' );

	$labelled = array();
	foreach ( $fields as $key => $field ) {
		$value = $values[ $key ] ?? '';
		if ( '' === $value || array() === $value ) {
			continue;
		}
		$labelled[ $field['label'] ] = is_array( $value ) ? implode( ', ', $value ) : $value;
	}

	$post_id = wp_insert_post(
		array(
			'post_type'   => 'perla_inquiry',
			'post_status' => 'private',
			'post_title'  => wp_strip_all_tags( $title ),
		)
	);
	if ( $post_id && ! is_wp_error( $post_id ) ) {
		update_post_meta( $post_id, '_perla_type', $form );
		update_post_meta( $post_id, '_perla_topic', $topic );
		update_post_meta( $post_id, '_perla_page', $page_id );
		update_post_meta( $post_id, '_perla_fields', $labelled );
		update_post_meta( $post_id, '_perla_email', $values['email'] ?? '' );
		update_post_meta( $post_id, '_perla_date', $values['date'] ?? '' );
		update_post_meta( $post_id, '_perla_status', 'new' );
	}

	$to = (string) perla_mod( 'inquiry_recipient' );
	$to = is_email( $to ) ? $to : get_option( 'admin_email' );
	/* translators: %s: topic */
	$mail_subject = sprintf( __( 'Ny förfrågan: %s', 'perla' ), $topic );
	$body         = '';
	foreach ( $labelled as $label => $value ) {
		$body .= $label . ":\n" . $value . "\n\n";
	}
	if ( $post_id && ! is_wp_error( $post_id ) ) {
		$body .= __( 'Visa i admin:', 'perla' ) . ' ' . admin_url( 'post.php?post=' . $post_id . '&action=edit' ) . "\n";
	}
	$headers = array( 'Content-Type: text/plain; charset=UTF-8' );
	if ( ! empty( $values['email'] ) && is_email( $values['email'] ) ) {
		$headers[] = 'Reply-To: ' . str_replace( array( "\r", "\n", '<', '>' ), '', $name ) . ' <' . $values['email'] . '>';
	}
	wp_mail( $to, $mail_subject, $body, $headers );

	/**
	 * Fires after an inquiry is stored (e.g. to push it to a CRM).
	 *
	 * @param int    $post_id Inquiry ID.
	 * @param string $form    Form type.
	 * @param array  $values  Values.
	 */
	do_action( 'perla_inquiry_stored', $post_id, $form, $values );
	return (int) $post_id;
}

/**
 * Admin: show the submitted fields on the inquiry screen.
 */
function perla_inquiry_meta_box() {
	add_meta_box(
		'perla-inquiry',
		__( 'Uppgifter', 'perla' ),
		static function ( $post ) {
			$fields = (array) get_post_meta( $post->ID, '_perla_fields', true );
			$status = get_post_meta( $post->ID, '_perla_status', true );
			echo '<table class="widefat striped"><tbody>';
			foreach ( $fields as $label => $value ) {
				echo '<tr><th style="width:28%">' . esc_html( $label ) . '</th><td>' . nl2br( esc_html( $value ) ) . '</td></tr>';
			}
			echo '</tbody></table>';
			wp_nonce_field( 'perla_inquiry_status_' . $post->ID, 'perla_inquiry_status_nonce' );
			echo '<p><label><input type="checkbox" name="perla_inquiry_handled" value="1" ' . checked( 'handled', $status, false ) . '> ' . esc_html__( 'Hanterad', 'perla' ) . '</label></p>';
			$email = get_post_meta( $post->ID, '_perla_email', true );
			if ( $email ) {
				echo '<p><a class="button" href="mailto:' . esc_attr( $email ) . '">' . esc_html__( 'Svara via e-post', 'perla' ) . '</a></p>';
			}
		},
		'perla_inquiry',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes_perla_inquiry', 'perla_inquiry_meta_box' );

/**
 * Saves the "handled" flag.
 *
 * @param int $post_id Post ID.
 */
function perla_inquiry_save_status( $post_id ) {
	if ( ! isset( $_POST['perla_inquiry_status_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['perla_inquiry_status_nonce'] ) ), 'perla_inquiry_status_' . $post_id ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}
	update_post_meta( $post_id, '_perla_status', empty( $_POST['perla_inquiry_handled'] ) ? 'new' : 'handled' );
}
add_action( 'save_post_perla_inquiry', 'perla_inquiry_save_status' );

/**
 * Admin list columns.
 *
 * @param array $columns Columns.
 * @return array
 */
function perla_inquiry_columns( $columns ) {
	return array(
		'cb'           => $columns['cb'],
		'title'        => __( 'Förfrågan', 'perla' ),
		'perla_date'   => __( 'Önskat datum', 'perla' ),
		'perla_email'  => __( 'E-post', 'perla' ),
		'perla_status' => __( 'Status', 'perla' ),
		'date'         => __( 'Inkom', 'perla' ),
	);
}
add_filter( 'manage_perla_inquiry_posts_columns', 'perla_inquiry_columns' );

/**
 * Admin list column values.
 *
 * @param string $column  Column.
 * @param int    $post_id Post ID.
 */
function perla_inquiry_column( $column, $post_id ) {
	if ( 'perla_date' === $column ) {
		echo esc_html( (string) get_post_meta( $post_id, '_perla_date', true ) );
	} elseif ( 'perla_email' === $column ) {
		$email = (string) get_post_meta( $post_id, '_perla_email', true );
		echo $email ? '<a href="mailto:' . esc_attr( $email ) . '">' . esc_html( $email ) . '</a>' : '';
	} elseif ( 'perla_status' === $column ) {
		echo 'handled' === get_post_meta( $post_id, '_perla_status', true ) ? esc_html__( 'Hanterad', 'perla' ) : '<strong>' . esc_html__( 'Ny', 'perla' ) . '</strong>';
	}
}
add_action( 'manage_perla_inquiry_posts_custom_column', 'perla_inquiry_column', 10, 2 );

/**
 * Inquiry data is personal data: register an exporter and eraser (GDPR tools).
 *
 * @param array $exporters Exporters.
 * @return array
 */
function perla_register_privacy_exporter( $exporters ) {
	$exporters['perla-inquiries'] = array(
		'exporter_friendly_name' => __( 'Perla – förfrågningar', 'perla' ),
		'callback'               => static function ( $email ) {
			$data = array();
			foreach ( perla_inquiries_by_email( $email ) as $post ) {
				$items = array();
				foreach ( (array) get_post_meta( $post->ID, '_perla_fields', true ) as $label => $value ) {
					$items[] = array(
						'name'  => $label,
						'value' => $value,
					);
				}
				$data[] = array(
					'group_id'    => 'perla-inquiries',
					'group_label' => __( 'Förfrågningar', 'perla' ),
					'item_id'     => 'perla-inquiry-' . $post->ID,
					'data'        => $items,
				);
			}
			return array(
				'data' => $data,
				'done' => true,
			);
		},
	);
	return $exporters;
}
add_filter( 'wp_privacy_personal_data_exporters', 'perla_register_privacy_exporter' );

/**
 * GDPR eraser.
 *
 * @param array $erasers Erasers.
 * @return array
 */
function perla_register_privacy_eraser( $erasers ) {
	$erasers['perla-inquiries'] = array(
		'eraser_friendly_name' => __( 'Perla – förfrågningar', 'perla' ),
		'callback'             => static function ( $email ) {
			$removed = false;
			foreach ( perla_inquiries_by_email( $email ) as $post ) {
				$removed = (bool) wp_delete_post( $post->ID, true ) || $removed;
			}
			return array(
				'items_removed'  => $removed,
				'items_retained' => false,
				'messages'       => array(),
				'done'           => true,
			);
		},
	);
	return $erasers;
}
add_filter( 'wp_privacy_personal_data_erasers', 'perla_register_privacy_eraser' );

/**
 * Inquiries sent from an e-mail address.
 *
 * @param string $email E-mail.
 * @return WP_Post[]
 */
function perla_inquiries_by_email( $email ) {
	return get_posts(
		array(
			'post_type'      => 'perla_inquiry',
			'post_status'    => 'any',
			'posts_per_page' => 100,
			'meta_key'       => '_perla_email', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
			'meta_value'     => $email, // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
		)
	);
}
