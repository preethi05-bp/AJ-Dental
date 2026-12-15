<?php
/**
 * Secure Appointment & Enquiry REST / AJAX Submission Endpoint.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class AJ_Enquiries_API {

	public static function init() {
		add_action( 'rest_api_init', array( __CLASS__, 'register_routes' ) );
		add_action( 'wp_ajax_aj_submit_enquiry', array( __CLASS__, 'handle_ajax' ) );
		add_action( 'wp_ajax_nopriv_aj_submit_enquiry', array( __CLASS__, 'handle_ajax' ) );
	}

	public static function register_routes() {
		register_rest_route(
			'aj-dental/v1',
			'/enquiries',
			array(
				'methods'             => WP_REST_Server::CREATABLE,
				'callback'            => array( __CLASS__, 'handle_rest' ),
				'permission_callback' => '__return_true',
			)
		);
	}

	public static function handle_rest( WP_REST_Request $request ) {
		$nonce = $request->get_header( 'X-WP-Nonce' );
		if ( ! wp_verify_nonce( $nonce, 'wp_rest' ) ) {
			return new WP_Error( 'invalid_nonce', __( 'Security verification expired. Please refresh and try again.', 'aj-dental-core' ), array( 'status' => 403 ) );
		}
		$data   = $request->get_json_params();
		$result = self::process_submission( is_array( $data ) ? $data : array() );
		if ( is_wp_error( $result ) ) {
			return $result;
		}
		return rest_ensure_response( $result );
	}

	public static function handle_ajax() {
		check_ajax_referer( 'aj_enquiry_nonce', 'nonce' );
		$data   = wp_unslash( $_POST );
		$result = self::process_submission( is_array( $data ) ? $data : array() );
		if ( is_wp_error( $result ) ) {
			wp_send_json_error( array( 'message' => $result->get_error_message() ), 400 );
		}
		wp_send_json_success( $result );
	}

	private static function process_submission( array $raw ) {
		// Honeypot anti-spam trap
		if ( ! empty( $raw['website_hp'] ) ) {
			return new WP_Error( 'spam_detected', __( 'Automated spam check failed.', 'aj-dental-core' ), array( 'status' => 400 ) );
		}

		// Simple IP rate limit (max 6 submissions per 10 mins)
		$ip       = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
		$rate_key = 'aj_enq_rate_' . md5( $ip );
		$attempts = (int) get_transient( $rate_key );
		if ( $attempts >= 6 ) {
			return new WP_Error( 'rate_limited', __( 'Too many requests received briefly. Please wait a few minutes or call clinic reception.', 'aj-dental-core' ), array( 'status' => 429 ) );
		}
		set_transient( $rate_key, $attempts + 1, 10 * MINUTE_IN_SECONDS );

		$mode          = sanitize_key( $raw['mode'] ?? 'appointment' );
		$full_name     = sanitize_text_field( $raw['fullName'] ?? '' );
		$phone         = sanitize_text_field( $raw['phone'] ?? '' );
		$email         = sanitize_email( $raw['email'] ?? '' );
		$country       = sanitize_text_field( $raw['country'] ?? '' );
		$treatment     = sanitize_text_field( $raw['treatment'] ?? 'General Dental Checkup' );
		$pref_date     = sanitize_text_field( $raw['preferredDate'] ?? '' );
		$pref_time     = sanitize_text_field( $raw['preferredTime'] ?? '' );
		$travel_period = sanitize_text_field( $raw['travelPeriod'] ?? '' );
		$notes         = sanitize_textarea_field( $raw['notes'] ?? '' );
		$consent       = ! empty( $raw['consent'] );

		if ( mb_strlen( $full_name ) < 2 ) {
			return new WP_Error( 'invalid_name', __( 'Please enter your full name.', 'aj-dental-core' ), array( 'status' => 422 ) );
		}

		$digits = preg_replace( '/[^\d+]/', '', $phone );
		if ( strlen( $digits ) < 8 || strlen( $digits ) > 16 ) {
			return new WP_Error( 'invalid_phone', __( 'Please provide a valid phone or WhatsApp number.', 'aj-dental-core' ), array( 'status' => 422 ) );
		}

		if ( 'tourism' === $mode && mb_strlen( $country ) < 2 ) {
			return new WP_Error( 'invalid_country', __( 'Please provide your country of residence.', 'aj-dental-core' ), array( 'status' => 422 ) );
		}

		if ( ( 'tourism' === $mode || ! empty( $raw['email'] ) ) && ! is_email( $email ) ) {
			return new WP_Error( 'invalid_email', __( 'Please provide a valid email address.', 'aj-dental-core' ), array( 'status' => 422 ) );
		}

		if ( ! $consent ) {
			return new WP_Error( 'consent_required', __( 'Consent is required so clinic reception can contact you.', 'aj-dental-core' ), array( 'status' => 422 ) );
		}

		$ref_code = 'AJ-' . gmdate( 'Ym' ) . '-' . wp_rand( 100, 999 );
		$post_id  = wp_insert_post(
			array(
				'post_type'   => 'aj_enquiry',
				'post_status' => 'publish',
				'post_title'  => sprintf( '%s — %s (%s)', $ref_code, $full_name, $treatment ),
			),
			true
		);

		if ( is_wp_error( $post_id ) ) {
			return new WP_Error( 'save_failed', __( 'Could not record enquiry. Please call reception directly.', 'aj-dental-core' ), array( 'status' => 500 ) );
		}

		update_post_meta( $post_id, '_aj_enq_ref', $ref_code );
		update_post_meta( $post_id, '_aj_enq_mode', $mode );
		update_post_meta( $post_id, '_aj_enq_name', $full_name );
		update_post_meta( $post_id, '_aj_enq_phone', $phone );
		update_post_meta( $post_id, '_aj_enq_email', $email );
		update_post_meta( $post_id, '_aj_enq_country', $country );
		update_post_meta( $post_id, '_aj_enq_treatment', $treatment );
		update_post_meta( $post_id, '_aj_enq_date', $pref_date );
		update_post_meta( $post_id, '_aj_enq_time', $pref_time );
		update_post_meta( $post_id, '_aj_enq_travel', $travel_period );
		update_post_meta( $post_id, '_aj_enq_notes', $notes );
		update_post_meta( $post_id, '_aj_enq_status', 'pending' );
		update_post_meta( $post_id, '_aj_enq_consent_ts', current_time( 'mysql' ) );

		self::send_notifications(
			array(
				'ref'       => $ref_code,
				'mode'      => $mode,
				'name'      => $full_name,
				'phone'     => $phone,
				'email'     => $email,
				'country'   => $country,
				'treatment' => $treatment,
				'date'      => $pref_date,
				'time'      => $pref_time,
				'travel'    => $travel_period,
				'notes'     => $notes,
			)
		);

		do_action( 'aj_dental_enquiry_created', $post_id, $raw );

		return array(
			'success' => true,
			'refCode' => $ref_code,
			'status'  => 'Pending Reception Confirmation',
			'message' => __( 'Your appointment request has been received. Our West Tambaram reception team will review and confirm your slot shortly.', 'aj-dental-core' ),
		);
	}

	private static function send_notifications( array $data ) {
		$settings = aj_dental_get_core_settings();
		if ( '1' !== $settings['enable_email_alerts'] ) {
			return;
		}

		$raw_list   = explode( ',', $settings['notification_emails'] );
		$recipients = array_filter( array_map( 'sanitize_email', array_map( 'trim', $raw_list ) ), 'is_email' );
		if ( empty( $recipients ) ) {
			$recipients = array( get_option( 'admin_email' ) );
		}

		$subject = sprintf( '[%s] New %s Request (%s)', $settings['clinic_name'], ucfirst( $data['mode'] ), $data['ref'] );
		$body    = "Reference: {$data['ref']}\n"
			. "Patient Name: {$data['name']}\n"
			. "Phone/WhatsApp: {$data['phone']}\n"
			. "Email: {$data['email']}\n"
			. ( $data['country'] ? "Country: {$data['country']}\n" : '' )
			. "Treatment: {$data['treatment']}\n"
			. ( $data['date'] ? "Preferred Date: {$data['date']}\n" : '' )
			. ( $data['time'] ? "Preferred Time: {$data['time']}\n" : '' )
			. ( $data['travel'] ? "Planned Travel: {$data['travel']}\n" : '' )
			. "Notes:\n{$data['notes']}\n\n"
			. 'Manage in WordPress Admin -> Appointment Enquiries.';

		wp_mail( $recipients, $subject, $body );

		if ( '1' === $settings['enable_auto_reply'] && is_email( $data['email'] ) ) {
			$reply_subject = sprintf( '%s — Appointment Request Received (%s)', $settings['clinic_name'], $data['ref'] );
			$reply_body    = "Dear {$data['name']},\n\n"
				. "Thank you for reaching out to {$settings['clinic_name']} in West Tambaram, Chennai.\n"
				. "We have recorded your request (Reference: {$data['ref']}) for {$data['treatment']}.\n"
				. "Please note that online submissions remain tentative until our reception team confirms your consultation timing by phone or WhatsApp ({$settings['primary_phone']}).\n\n"
				. "Warm regards,\nAJ Multispeciality Dental Clinic";
			wp_mail( $data['email'], $reply_subject, $reply_body );
		}
	}
}
