<?php
/**
 * Contact request form.
 *
 * @package Berggranit
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Current request notice, if any.
 *
 * @return array{type:string,message:string}|null
 */
function berggranit_contact_notice() {
	if ( ! isset( $_GET['bg_status'] ) ) { // phpcs:ignore WordPress.Security.NonceVerification.Recommended
		return null;
	}

	$status = sanitize_key( wp_unslash( $_GET['bg_status'] ) ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
	$code   = isset( $_GET['bg_code'] ) ? sanitize_key( wp_unslash( $_GET['bg_code'] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

	if ( 'sent' === $status ) {
		return array(
			'type'    => 'success',
			'message' => __( 'Paldies. Ziņa ir nosūtīta — sazināsimies tuvākajā laikā.', 'berggranit' ),
		);
	}

	$messages = array(
		'fields' => __( 'Lūdzu, aizpildiet vārdu, e-pastu un ziņu.', 'berggranit' ),
		'email'  => __( 'Lūdzu, pārbaudiet e-pasta adresi.', 'berggranit' ),
		'consent'=> __( 'Lūdzu, apstipriniet datu izmantošanu.', 'berggranit' ),
		'spam'   => __( 'Ziņu nevarēja nosūtīt. Lūdzu, mēģiniet vēlreiz.', 'berggranit' ),
		'mail'   => __( 'Ziņu neizdevās nosūtīt. Lūdzu, zvaniet vai rakstiet uz berggranit@gmail.com.', 'berggranit' ),
		'slow'   => __( 'Lūdzu, uzgaidiet brīdi un mēģiniet vēlreiz.', 'berggranit' ),
	);

	return array(
		'type'    => 'error',
		'message' => isset( $messages[ $code ] ) ? $messages[ $code ] : $messages['fields'],
	);
}

/**
 * Render the form.
 */
function berggranit_contact_form() {
	$notice = berggranit_contact_notice();
	$email  = berggranit_contact_details()['email'];
	?>
	<form class="contact-form" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" novalidate>
		<input type="hidden" name="action" value="berggranit_contact">
		<input type="hidden" name="bg_time" value="<?php echo esc_attr( time() ); ?>">
		<?php wp_nonce_field( 'berggranit_contact', 'bg_nonce' ); ?>

		<p class="contact-form__hp" aria-hidden="true">
			<label for="bg-website">Website</label>
			<input type="text" id="bg-website" name="bg_website" tabindex="-1" autocomplete="off">
		</p>

		<?php if ( $notice ) : ?>
			<p class="form-notice form-notice--<?php echo esc_attr( $notice['type'] ); ?>" role="status"><?php echo esc_html( $notice['message'] ); ?></p>
		<?php endif; ?>

		<div class="field">
			<label for="bg-name"><?php esc_html_e( 'Vārds', 'berggranit' ); ?> <span aria-hidden="true">*</span></label>
			<input type="text" id="bg-name" name="bg_name" autocomplete="name" required>
		</div>

		<div class="field-row">
			<div class="field">
				<label for="bg-phone"><?php esc_html_e( 'Tālrunis', 'berggranit' ); ?></label>
				<input type="tel" id="bg-phone" name="bg_phone" autocomplete="tel">
			</div>
			<div class="field">
				<label for="bg-email"><?php esc_html_e( 'E-pasts', 'berggranit' ); ?> <span aria-hidden="true">*</span></label>
				<input type="email" id="bg-email" name="bg_email" autocomplete="email" required>
			</div>
		</div>

		<div class="field">
			<label for="bg-message"><?php esc_html_e( 'Par projektu', 'berggranit' ); ?> <span aria-hidden="true">*</span></label>
			<textarea id="bg-message" name="bg_message" rows="4" required placeholder="<?php esc_attr_e( 'Vieta, ideja, laiks — daži teikumi ir pietiekami.', 'berggranit' ); ?>"></textarea>
		</div>

		<div class="field field--check">
			<input type="checkbox" id="bg-consent" name="bg_consent" value="1" required>
			<label for="bg-consent"><?php echo esc_html( berggranit_opt( 'contact_note' ) ); ?></label>
		</div>

		<div class="contact-form__actions">
			<button class="button button--primary" type="submit">
				<span><?php esc_html_e( 'Nosūtīt pieprasījumu', 'berggranit' ); ?></span>
				<?php berggranit_the_icon( 'arrow' ); ?>
			</button>
			<a class="contact-form__mail" href="mailto:<?php echo esc_attr( antispambot( $email ) ); ?>"><?php echo esc_html( antispambot( $email ) ); ?></a>
		</div>
	</form>
	<?php
}

/**
 * Handle the posted form.
 */
function berggranit_handle_contact() {
	$redirect = wp_get_referer() ? wp_get_referer() : home_url( '/' );

	$fail = static function ( $code ) use ( $redirect ) {
		wp_safe_redirect( add_query_arg( array( 'bg_status' => 'error', 'bg_code' => $code ), $redirect ) . '#kontakti' );
		exit;
	};

	if ( ! isset( $_POST['bg_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['bg_nonce'] ) ), 'berggranit_contact' ) ) {
		$fail( 'spam' );
	}

	if ( ! empty( $_POST['bg_website'] ) ) {
		$fail( 'spam' );
	}

	$started = isset( $_POST['bg_time'] ) ? absint( wp_unslash( $_POST['bg_time'] ) ) : 0;

	if ( ! $started || ( time() - $started ) < 2 ) {
		$fail( 'spam' );
	}

	$name    = isset( $_POST['bg_name'] ) ? sanitize_text_field( wp_unslash( $_POST['bg_name'] ) ) : '';
	$phone   = isset( $_POST['bg_phone'] ) ? sanitize_text_field( wp_unslash( $_POST['bg_phone'] ) ) : '';
	$email   = isset( $_POST['bg_email'] ) ? sanitize_email( wp_unslash( $_POST['bg_email'] ) ) : '';
	$message = isset( $_POST['bg_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['bg_message'] ) ) : '';
	$consent = isset( $_POST['bg_consent'] );

	if ( '' === $name || '' === $message || '' === $email ) {
		$fail( 'fields' );
	}

	if ( ! is_email( $email ) ) {
		$fail( 'email' );
	}

	if ( ! $consent ) {
		$fail( 'consent' );
	}

	$ip_key = 'bg_form_' . md5( isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown' );

	if ( get_transient( $ip_key ) ) {
		$fail( 'slow' );
	}

	$to      = berggranit_opt( 'contact_email' );
	$subject = sprintf( 'Pieprasījums no berggranit.lv — %s', $name );
	$body    = implode( "\n", array(
		'Vārds: ' . $name,
		'Tālrunis: ' . ( $phone ? $phone : '—' ),
		'E-pasts: ' . $email,
		'',
		'Ziņa:',
		$message,
		'',
		'—',
		'Sūtīts no ' . home_url( '/' ),
	) );

	$headers = array(
		'Content-Type: text/plain; charset=UTF-8',
		'Reply-To: ' . $name . ' <' . $email . '>',
	);

	$sent = wp_mail( $to, $subject, $body, $headers );

	if ( ! $sent ) {
		$fail( 'mail' );
	}

	set_transient( $ip_key, 1, MINUTE_IN_SECONDS );

	wp_safe_redirect( add_query_arg( 'bg_status', 'sent', $redirect ) . '#kontakti' );
	exit;
}
add_action( 'admin_post_berggranit_contact', 'berggranit_handle_contact' );
add_action( 'admin_post_nopriv_berggranit_contact', 'berggranit_handle_contact' );
