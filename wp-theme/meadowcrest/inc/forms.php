<?php
/**
 * Handles the theme's request forms: validates, emails the practice, redirects to the thank-you page.
 * Nothing is stored in the database, so patient details never sit in WordPress.
 */

defined( 'ABSPATH' ) || exit;

add_action( 'admin_post_nopriv_mc_form', 'mc_handle_form' );
add_action( 'admin_post_mc_form', 'mc_handle_form' );

function mc_form_types() {
	return array(
		'appointment' => __( 'Appointment request', 'meadowcrest' ),
		'careers'     => __( 'Job application', 'meadowcrest' ),
		'insurance'   => __( 'Insurance question', 'meadowcrest' ),
		'contact'     => __( 'Website message', 'meadowcrest' ),
	);
}

function mc_handle_form() {
	$nonce = isset( $_POST['mc_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['mc_nonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'mc_form' ) ) {
		wp_die( esc_html__( 'This form has expired. Please go back, refresh the page and try again.', 'meadowcrest' ), '', array( 'response' => 403, 'back_link' => true ) );
	}

	$types = mc_form_types();
	$type  = isset( $_POST['form_type'] ) ? sanitize_key( wp_unslash( $_POST['form_type'] ) ) : 'contact';
	$type  = isset( $types[ $type ] ) ? $type : 'contact';

	$thanks_id = (int) mc_opt( 'thanks_page', 0 );
	$thanks    = $thanks_id ? get_permalink( $thanks_id ) : mc_page_link( 'thank-you' );

	// Honeypot: bots fill every field. Pretend it worked.
	if ( ! empty( $_POST['company'] ) ) {
		wp_safe_redirect( $thanks );
		exit;
	}

	$field = function ( $key, $callback = 'sanitize_text_field' ) {
		return isset( $_POST[ $key ] ) ? call_user_func( $callback, wp_unslash( $_POST[ $key ] ) ) : ''; // phpcs:ignore WordPress.Security.NonceVerification, WordPress.Security.ValidatedSanitizedInput
	};

	$data = array(
		'first'   => $field( 'first' ),
		'last'    => $field( 'last' ),
		'phone'   => $field( 'phone' ),
		'email'   => $field( 'email', 'sanitize_email' ),
		'topic'   => $field( 'topic' ),
		'message' => $field( 'message', 'sanitize_textarea_field' ),
	);
	$topic_label   = $field( 'topic_label' );
	$message_label = $field( 'message_label' );
	$source_id     = absint( $field( 'source' ) );

	if ( '' === $data['first'] || '' === $data['last'] || '' === $data['phone'] ) {
		$back = $source_id ? get_permalink( $source_id ) : wp_get_referer();
		wp_safe_redirect( add_query_arg( 'mc_error', $type, $back ? $back : home_url( '/' ) ) );
		exit;
	}

	$to = mc_opt( 'form_email', get_option( 'admin_email' ) );

	$name    = $data['first'] . ' ' . $data['last'];
	$subject = sprintf( '[%s] %s: %s', wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ), $types[ $type ], $name );

	$lines = array(
		__( 'Name', 'meadowcrest' )  => $name,
		__( 'Phone', 'meadowcrest' ) => $data['phone'],
		__( 'Email', 'meadowcrest' ) => $data['email'],
	);
	if ( $data['topic'] ) {
		$lines[ $topic_label ? $topic_label : __( 'Topic', 'meadowcrest' ) ] = $data['topic'];
	}
	if ( $data['message'] ) {
		$lines[ $message_label ? $message_label : __( 'Message', 'meadowcrest' ) ] = "\n" . $data['message'];
	}
	if ( $source_id ) {
		$lines[ __( 'Sent from', 'meadowcrest' ) ] = get_permalink( $source_id );
	}

	$body = '';
	foreach ( $lines as $label => $value ) {
		if ( '' !== $value ) {
			$body .= $label . ': ' . $value . "\n";
		}
	}

	$headers = array();
	if ( $data['email'] && is_email( $data['email'] ) ) {
		$headers[] = 'Reply-To: ' . $name . ' <' . $data['email'] . '>';
	}

	$sent = wp_mail( $to, $subject, $body, $headers );

	/**
	 * Fires after a form submission, e.g. to send it on to a CRM.
	 *
	 * @param string $type Form type.
	 * @param array  $data Sanitized values.
	 * @param bool   $sent Whether wp_mail() reported success.
	 */
	do_action( 'mc_form_submitted', $type, $data, $sent );

	wp_safe_redirect( $thanks );
	exit;
}
