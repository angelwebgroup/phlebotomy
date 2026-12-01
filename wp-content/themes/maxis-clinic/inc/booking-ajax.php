<?php
/**
 * Frontend & Admin AJAX Endpoints, Email Notifications & CSV Lead Export
 *
 * @package MaxisClinic
 */

defined( 'ABSPATH' ) || exit;

/* =========================================================================
 * 1. FRONTEND AJAX: Fetch Month Availability & Per-Date Custom Time Slots
 * ========================================================================= */

function mc_ajax_get_calendar_month() {
	check_ajax_referer( 'mc_booking_nonce', 'nonce' );

	$ym        = isset( $_POST['month'] ) ? sanitize_text_field( wp_unslash( $_POST['month'] ) ) : current_time( 'Y-m' );
	$course_id = isset( $_POST['course_id'] ) ? absint( $_POST['course_id'] ) : 0;

	wp_send_json_success( mc_get_month_availability_payload( $ym, $course_id, false ) );
}
add_action( 'wp_ajax_mc_get_calendar_month', 'mc_ajax_get_calendar_month' );
add_action( 'wp_ajax_nopriv_mc_get_calendar_month', 'mc_ajax_get_calendar_month' );

/* =========================================================================
 * 2. FRONTEND AJAX: Submit Booking & Capture Lead + Source Page + PPC UTMs
 * ========================================================================= */

function mc_ajax_submit_booking() {
	global $wpdb;

	check_ajax_referer( 'mc_booking_nonce', 'nonce' );

	// Honeypot anti-spam check.
	$honeypot = isset( $_POST['mc_website_hp'] ) ? trim( (string) wp_unslash( $_POST['mc_website_hp'] ) ) : '';
	if ( '' !== $honeypot ) {
		wp_send_json_error( array( 'message' => 'Spam check failed.' ), 400 );
	}

	$course_id       = absint( $_POST['course_id'] ?? 0 );
	$slot_id         = absint( $_POST['slot_id'] ?? 0 );
	$booking_date    = sanitize_text_field( (string) wp_unslash( $_POST['booking_date'] ?? '' ) );
	$student_name    = sanitize_text_field( (string) wp_unslash( $_POST['student_name'] ?? '' ) );
	$student_email   = sanitize_email( (string) wp_unslash( $_POST['student_email'] ?? '' ) );
	$student_phone   = sanitize_text_field( (string) wp_unslash( $_POST['student_phone'] ?? '' ) );
	$background_type = sanitize_text_field( (string) wp_unslash( $_POST['background_type'] ?? '' ) );
	$notes           = sanitize_textarea_field( (string) wp_unslash( $_POST['notes'] ?? '' ) );
	$paypal_link_id  = sanitize_text_field( (string) wp_unslash( $_POST['paypal_link_id'] ?? '' ) );

	// Full source-page & PPC attribution fields.
	$source_page_url   = esc_url_raw( (string) wp_unslash( $_POST['source_page_url'] ?? '' ) );
	$source_page_title = sanitize_text_field( (string) wp_unslash( $_POST['source_page_title'] ?? '' ) );
	$source_context    = sanitize_key( (string) wp_unslash( $_POST['source_context'] ?? 'website' ) );
	$utm_source        = sanitize_text_field( (string) wp_unslash( $_POST['utm_source'] ?? '' ) );
	$utm_medium        = sanitize_text_field( (string) wp_unslash( $_POST['utm_medium'] ?? '' ) );
	$utm_campaign      = sanitize_text_field( (string) wp_unslash( $_POST['utm_campaign'] ?? '' ) );
	$utm_term          = sanitize_text_field( (string) wp_unslash( $_POST['utm_term'] ?? '' ) );
	$utm_content       = sanitize_text_field( (string) wp_unslash( $_POST['utm_content'] ?? '' ) );
	$gclid             = sanitize_text_field( (string) wp_unslash( $_POST['gclid'] ?? '' ) );
	$fbclid            = sanitize_text_field( (string) wp_unslash( $_POST['fbclid'] ?? '' ) );
	$landing_url       = esc_url_raw( (string) wp_unslash( $_POST['landing_url'] ?? '' ) );
	$referrer_url      = esc_url_raw( (string) wp_unslash( $_POST['referrer_url'] ?? '' ) );

	// Basic validation.
	if ( '' === $student_name || strlen( $student_name ) < 2 ) {
		wp_send_json_error( array( 'message' => 'Please enter your full name.' ), 422 );
	}
	if ( ! is_email( $student_email ) ) {
		wp_send_json_error( array( 'message' => 'Please enter a valid email address.' ), 422 );
	}
	if ( '' === $student_phone || strlen( preg_replace( '/\D+/', '', $student_phone ) ) < 7 ) {
		wp_send_json_error( array( 'message' => 'Please enter a valid UK/mobile phone number.' ), 422 );
	}
	if ( ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $booking_date ) ) {
		wp_send_json_error( array( 'message' => 'Please select an available clinic training date.' ), 422 );
	}
	if ( $slot_id <= 0 ) {
		wp_send_json_error( array( 'message' => 'Please select an available time slot for your chosen date.' ), 422 );
	}

	// Verify date is not blocked by a holiday.
	if ( mc_get_holiday_by_date( $booking_date ) ) {
		wp_send_json_error( array( 'message' => 'Sorry, the clinic is closed for a holiday on that date. Please choose another date.' ), 422 );
	}

	// Verify slot exists, is active, matches date, and has remaining seats.
	$t_slots = mc_table_slots();
	$slot    = $wpdb->get_row(
		$wpdb->prepare(
			"SELECT * FROM {$t_slots} WHERE id = %d AND slot_date = %s AND status = 'active' LIMIT 1",
			$slot_id,
			$booking_date
		)
	);

	if ( ! $slot ) {
		wp_send_json_error( array( 'message' => 'Selected time slot is no longer available. Please pick another slot.' ), 422 );
	}
	if ( (int) $slot->booked_count >= (int) $slot->capacity ) {
		wp_send_json_error( array( 'message' => 'This time slot is now fully booked. Please select another time or date.' ), 422 );
	}

	$booking_time = mc_format_slot_label( $slot->start_time, $slot->end_time, $slot->time_label );

	// Resolve course details.
	$course_title = 'Phlebotomy Clinic Training';
	$course_price = 0.00;
	if ( $course_id > 0 && 'mc_course' === get_post_type( $course_id ) ) {
		$course_title = get_post_meta( $course_id, '_mc_short_title', true ) ?: get_the_title( $course_id );
		$course_price = (float) get_post_meta( $course_id, '_mc_price', true );
	}

	// Resolve PayPal link.
	$paypal       = mc_resolve_paypal_link( $course_id, $paypal_link_id );
	$paypal_label = $paypal ? (string) ( $paypal['label'] ?? '' ) : '';
	$paypal_url   = $paypal ? (string) ( $paypal['url'] ?? '' ) : '';

	// Generate unique reference e.g. MX-261120-4829.
	$booking_ref = 'MX-' . gmdate( 'ymd' ) . '-' . wp_rand( 1000, 9999 );
	$ip_address  = sanitize_text_field( (string) ( $_SERVER['REMOTE_ADDR'] ?? '' ) );

	// Atomically increment slot booked_count if seat still free.
	$updated = $wpdb->query(
		$wpdb->prepare(
			"UPDATE {$t_slots} SET booked_count = booked_count + 1 WHERE id = %d AND booked_count < capacity",
			$slot_id
		)
	);

	if ( ! $updated ) {
		wp_send_json_error( array( 'message' => 'That final seat was just taken. Please pick another time slot.' ), 409 );
	}

	$t_bookings = mc_table_bookings();
	$inserted   = $wpdb->insert(
		$t_bookings,
		array(
			'booking_ref'       => $booking_ref,
			'course_id'         => $course_id,
			'course_title'      => $course_title,
			'course_price'      => $course_price,
			'slot_id'           => $slot_id,
			'booking_date'      => $booking_date,
			'booking_time'      => $booking_time,
			'student_name'      => $student_name,
			'student_email'     => $student_email,
			'student_phone'     => $student_phone,
			'background_type'   => $background_type,
			'notes'             => $notes,
			'paypal_link_id'    => $paypal_link_id,
			'paypal_link_label' => $paypal_label,
			'paypal_link_url'   => $paypal_url,
			'payment_status'    => '' !== $paypal_url ? 'pending_paypal' : 'pay_later',
			'lead_status'       => 'new',
			'source_page_url'   => $source_page_url,
			'source_page_title' => $source_page_title,
			'source_context'    => $source_context,
			'utm_source'        => $utm_source,
			'utm_medium'        => $utm_medium,
			'utm_campaign'      => $utm_campaign,
			'utm_term'          => $utm_term,
			'utm_content'       => $utm_content,
			'gclid'             => $gclid,
			'fbclid'            => $fbclid,
			'landing_url'       => $landing_url,
			'referrer_url'      => $referrer_url,
			'ip_address'        => $ip_address,
			'created_at'        => current_time( 'mysql' ),
			'updated_at'        => current_time( 'mysql' ),
		),
		array(
			'%s', '%d', '%s', '%f', '%d', '%s', '%s',
			'%s', '%s', '%s', '%s', '%s',
			'%s', '%s', '%s', '%s', '%s',
			'%s', '%s', '%s',
			'%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s', '%s',
			'%s', '%s', '%s',
		)
	);

	if ( false === $inserted ) {
		// Rollback seat increment.
		$wpdb->query( $wpdb->prepare( "UPDATE {$t_slots} SET booked_count = GREATEST(0, booked_count - 1) WHERE id = %d", $slot_id ) );
		wp_send_json_error( array( 'message' => 'Could not save your booking. Please call 0203 004 9772.' ), 500 );
	}

	$booking_row = mc_get_booking_by_ref( $booking_ref );
	if ( $booking_row ) {
		mc_send_booking_emails( $booking_row );
	}

	$thank_you_url = add_query_arg( 'ref', rawurlencode( $booking_ref ), mc_get_thank_you_url() );

	wp_send_json_success(
		array(
			'booking_ref'   => $booking_ref,
			'course_title'  => $course_title,
			'course_price'  => $course_price,
			'booking_date'  => gmdate( 'l, j F Y', strtotime( $booking_date ) ),
			'booking_time'  => $booking_time,
			'paypal_label'  => $paypal_label,
			'paypal_url'    => $paypal_url,
			'thank_you_url' => $thank_you_url,
		)
	);
}
add_action( 'wp_ajax_mc_submit_booking', 'mc_ajax_submit_booking' );
add_action( 'wp_ajax_nopriv_mc_submit_booking', 'mc_ajax_submit_booking' );

/* =========================================================================
 * 2B. FRONTEND AJAX: Simple Contact Form Submission (Logs Lead + Emails Clinic)
 * ========================================================================= */

function mc_ajax_submit_contact() {
	global $wpdb;

	check_ajax_referer( 'mc_booking_nonce', 'nonce' );

	$hp = isset( $_POST['mc_contact_hp'] ) ? trim( (string) wp_unslash( $_POST['mc_contact_hp'] ) ) : '';
	if ( '' !== $hp ) {
		wp_send_json_error( array( 'message' => 'Spam check failed.' ), 400 );
	}

	$name    = sanitize_text_field( (string) wp_unslash( $_POST['contact_name'] ?? '' ) );
	$email   = sanitize_email( (string) wp_unslash( $_POST['contact_email'] ?? '' ) );
	$phone   = sanitize_text_field( (string) wp_unslash( $_POST['contact_phone'] ?? '' ) );
	$topic   = sanitize_text_field( (string) wp_unslash( $_POST['contact_topic'] ?? 'General Enquiry' ) );
	$message = sanitize_textarea_field( (string) wp_unslash( $_POST['contact_message'] ?? '' ) );

	$source_page_url   = esc_url_raw( (string) wp_unslash( $_POST['source_page_url'] ?? '' ) );
	$source_page_title = sanitize_text_field( (string) wp_unslash( $_POST['source_page_title'] ?? 'Contact Us' ) );
	$utm_source        = sanitize_text_field( (string) wp_unslash( $_POST['utm_source'] ?? '' ) );
	$utm_medium        = sanitize_text_field( (string) wp_unslash( $_POST['utm_medium'] ?? '' ) );
	$utm_campaign      = sanitize_text_field( (string) wp_unslash( $_POST['utm_campaign'] ?? '' ) );
	$gclid             = sanitize_text_field( (string) wp_unslash( $_POST['gclid'] ?? '' ) );
	$fbclid            = sanitize_text_field( (string) wp_unslash( $_POST['fbclid'] ?? '' ) );

	if ( '' === $name || strlen( $name ) < 2 ) {
		wp_send_json_error( array( 'message' => 'Please enter your full name.' ), 422 );
	}
	if ( ! is_email( $email ) ) {
		wp_send_json_error( array( 'message' => 'Please enter a valid email address.' ), 422 );
	}
	if ( '' === $message || strlen( $message ) < 5 ) {
		wp_send_json_error( array( 'message' => 'Please enter your message so our team can help you.' ), 422 );
	}

	$ref = 'ENQ-' . gmdate( 'ymd' ) . '-' . wp_rand( 1000, 9999 );
	$wpdb->insert(
		mc_table_bookings(),
		array(
			'booking_ref'       => $ref,
			'course_id'         => 0,
			'course_title'      => 'Contact Enquiry: ' . $topic,
			'course_price'      => 0.00,
			'slot_id'           => 0,
			'booking_date'      => current_time( 'Y-m-d' ),
			'booking_time'      => 'General Enquiry',
			'student_name'      => $name,
			'student_email'     => $email,
			'student_phone'     => $phone ?: 'Not provided',
			'notes'             => $message,
			'payment_status'    => 'pay_later',
			'lead_status'       => 'new',
			'source_page_url'   => $source_page_url,
			'source_page_title' => $source_page_title,
			'source_context'    => 'contact_form',
			'utm_source'        => $utm_source,
			'utm_medium'        => $utm_medium,
			'utm_campaign'      => $utm_campaign,
			'gclid'             => $gclid,
			'fbclid'            => $fbclid,
			'ip_address'        => sanitize_text_field( (string) ( $_SERVER['REMOTE_ADDR'] ?? '' ) ),
			'created_at'        => current_time( 'mysql' ),
			'updated_at'        => current_time( 'mysql' ),
		)
	);

	$s           = mc_get_settings();
	$admin_email = ! empty( $s['admin_notify_email'] ) ? $s['admin_notify_email'] : get_option( 'admin_email' );
	$subject     = sprintf( '[Contact Enquiry %s] %s — %s', $ref, $name, $topic );
	$body        = '<div style="font-family:Arial,sans-serif;max-width:600px;color:#1e293b;border:1px solid #e2e8f0;border-radius:10px;overflow:hidden;">'
		. '<div style="background:#0C8870;color:#fff;padding:18px 22px;"><h2 style="margin:0;font-size:18px;">New Contact Page Enquiry</h2><p style="margin:4px 0 0;font-size:13px;">Ref: ' . esc_html( $ref ) . '</p></div>'
		. '<div style="padding:20px 22px;font-size:14px;line-height:1.6;">'
		. '<p><strong>Name:</strong> ' . esc_html( $name ) . '<br>'
		. '<strong>Email:</strong> ' . esc_html( $email ) . '<br>'
		. '<strong>Phone / WhatsApp:</strong> ' . esc_html( $phone ?: 'Not provided' ) . '<br>'
		. '<strong>Topic:</strong> ' . esc_html( $topic ) . '</p>'
		. '<p><strong>Message:</strong><br>' . nl2br( esc_html( $message ) ) . '</p>'
		. '<p style="font-size:12px;color:#64748b;">Source Page: ' . esc_html( $source_page_url ) . '</p>'
		. '</div></div>';

	wp_mail( $admin_email, $subject, $body, array( 'Content-Type: text/html; charset=UTF-8', 'Reply-To: ' . $name . ' <' . $email . '>' ) );

	wp_send_json_success(
		array(
			'ref'     => $ref,
			'message' => 'Thank you! Your message has been sent to our London admissions team. We will reply shortly.',
		)
	);
}
add_action( 'wp_ajax_mc_submit_contact', 'mc_ajax_submit_contact' );
add_action( 'wp_ajax_nopriv_mc_submit_contact', 'mc_ajax_submit_contact' );

/* =========================================================================
 * 2C. FRONTEND AJAX: PPC Landing Quick Brochure & Dates Lead Capture
 * ========================================================================= */

function mc_ajax_submit_ppc_brochure() {
	global $wpdb;

	check_ajax_referer( 'mc_booking_nonce', 'nonce' );

	$hp = isset( $_POST['mc_ppc_hp'] ) ? trim( (string) wp_unslash( $_POST['mc_ppc_hp'] ) ) : '';
	if ( '' !== $hp ) {
		wp_send_json_error( array( 'message' => 'Spam check failed.' ), 400 );
	}

	$name     = sanitize_text_field( (string) wp_unslash( $_POST['ppc_name'] ?? '' ) );
	$email    = sanitize_email( (string) wp_unslash( $_POST['ppc_email'] ?? '' ) );
	$phone    = sanitize_text_field( (string) wp_unslash( $_POST['ppc_phone'] ?? '' ) );
	$location = sanitize_text_field( (string) wp_unslash( $_POST['ppc_location'] ?? 'London (W7 1LL)' ) );

	$source_page_url   = esc_url_raw( (string) wp_unslash( $_POST['source_page_url'] ?? '' ) );
	$source_page_title = sanitize_text_field( (string) wp_unslash( $_POST['source_page_title'] ?? 'PPC Landing Page' ) );
	$utm_source        = sanitize_text_field( (string) wp_unslash( $_POST['utm_source'] ?? '' ) );
	$utm_medium        = sanitize_text_field( (string) wp_unslash( $_POST['utm_medium'] ?? '' ) );
	$utm_campaign      = sanitize_text_field( (string) wp_unslash( $_POST['utm_campaign'] ?? '' ) );
	$utm_term          = sanitize_text_field( (string) wp_unslash( $_POST['utm_term'] ?? '' ) );
	$utm_content       = sanitize_text_field( (string) wp_unslash( $_POST['utm_content'] ?? '' ) );
	$gclid             = sanitize_text_field( (string) wp_unslash( $_POST['gclid'] ?? '' ) );
	$fbclid            = sanitize_text_field( (string) wp_unslash( $_POST['fbclid'] ?? '' ) );

	if ( '' === $name || strlen( $name ) < 2 ) {
		wp_send_json_error( array( 'message' => 'Please enter your full name.' ), 422 );
	}
	if ( ! is_email( $email ) ) {
		wp_send_json_error( array( 'message' => 'Please enter a valid email address.' ), 422 );
	}
	if ( '' === $phone || strlen( preg_replace( '/\D+/', '', $phone ) ) < 7 ) {
		wp_send_json_error( array( 'message' => 'Please enter a valid UK phone number.' ), 422 );
	}

	$ref = 'PPC-' . gmdate( 'ymd' ) . '-' . wp_rand( 1000, 9999 );
	$wpdb->insert(
		mc_table_bookings(),
		array(
			'booking_ref'       => $ref,
			'course_id'         => 0,
			'course_title'      => 'PPC Brochure & Dates Lead (' . $location . ')',
			'course_price'      => 0.00,
			'slot_id'           => 0,
			'booking_date'      => current_time( 'Y-m-d' ),
			'booking_time'      => 'Callback / Brochure Request',
			'student_name'      => $name,
			'student_email'     => $email,
			'student_phone'     => $phone,
			'notes'             => 'Preferred Location: ' . $location,
			'payment_status'    => 'pay_later',
			'lead_status'       => 'new',
			'source_page_url'   => $source_page_url,
			'source_page_title' => $source_page_title,
			'source_context'    => 'ppc_brochure_form',
			'utm_source'        => $utm_source,
			'utm_medium'        => $utm_medium,
			'utm_campaign'      => $utm_campaign,
			'utm_term'          => $utm_term,
			'utm_content'       => $utm_content,
			'gclid'             => $gclid,
			'fbclid'            => $fbclid,
			'ip_address'        => sanitize_text_field( (string) ( $_SERVER['REMOTE_ADDR'] ?? '' ) ),
			'created_at'        => current_time( 'mysql' ),
			'updated_at'        => current_time( 'mysql' ),
		)
	);

	$s           = mc_get_settings();
	$admin_email = ! empty( $s['admin_notify_email'] ) ? $s['admin_notify_email'] : get_option( 'admin_email' );
	$headers     = array( 'Content-Type: text/html; charset=UTF-8' );

	// Admin instant lead alert.
	$admin_body = '<div style="font-family:Arial,sans-serif;max-width:600px;border:1px solid #e2e8f0;border-radius:10px;overflow:hidden;">'
		. '<div style="background:#0C8870;color:#fff;padding:18px 22px;"><h2 style="margin:0;font-size:18px;">New PPC Landing Brochure / Callback Lead</h2><p style="margin:4px 0 0;font-size:13px;">Ref: ' . esc_html( $ref ) . '</p></div>'
		. '<div style="padding:20px 22px;font-size:14px;line-height:1.6;">'
		. '<p><strong>Name:</strong> ' . esc_html( $name ) . '<br>'
		. '<strong>Phone:</strong> <a href="tel:' . esc_attr( $phone ) . '">' . esc_html( $phone ) . '</a><br>'
		. '<strong>Email:</strong> ' . esc_html( $email ) . '<br>'
		. '<strong>Preferred Location:</strong> ' . esc_html( $location ) . '<br>'
		. '<strong>Campaign / GCLID:</strong> ' . esc_html( trim( $utm_campaign . ' ' . $gclid ) ?: 'Direct / PPC' ) . '</p>'
		. '</div></div>';
	wp_mail( $admin_email, '[PPC Lead ' . $ref . '] ' . $name . ' — ' . $location, $admin_body, $headers );

	// Student instant dates & brochure email.
	$student_body = '<div style="font-family:Arial,sans-serif;max-width:600px;border:1px solid #e2e8f0;border-radius:10px;overflow:hidden;">'
		. '<div style="background:#0C8870;color:#fff;padding:20px 22px;"><h2 style="margin:0;font-size:19px;">' . esc_html( $s['clinic_name'] ) . ' — Course Dates &amp; Fees</h2></div>'
		. '<div style="padding:22px;font-size:14px;line-height:1.65;">'
		. '<p>Hi ' . esc_html( $name ) . ',</p>'
		. '<p>Thank you for requesting our Phlebotomy Training dates and fees for <strong>' . esc_html( $location ) . '</strong>:</p>'
		. '<ul><li><strong>Medical Background Fast-Track:</strong> £187.00 (1-Day Theory + Dry Lab + Part 2 Live Bloods)</li>'
		. '<li><strong>Non-Medical Beginners + Advance:</strong> £227.00 (Zero medical experience required)</li></ul>'
		. '<p><strong>London Training Clinic:</strong> ' . esc_html( $s['address_line'] ) . ' (3–5 mins walk from Hanwell Station, Elizabeth Line).</p>'
		. '<p><a href="' . esc_url( mc_get_page_url( 'book-your-clinic-slot' ) ) . '" style="display:inline-block;background:#0C8870;color:#fff;padding:12px 22px;border-radius:8px;text-decoration:none;font-weight:700;">View Live Dates &amp; Book Online &rarr;</a></p>'
		. '<p style="font-size:13px;color:#64748B;">Questions? Call our London Directorate on <strong>' . esc_html( $s['phone_primary'] ) . '</strong>.</p>'
		. '</div></div>';
	wp_mail( $email, 'Your Phlebotomy Training Dates & Course Fees — Maxis Healthcare', $student_body, $headers );

	wp_send_json_success(
		array(
			'ref'     => $ref,
			'message' => 'Course dates & fees have been sent to your inbox! Scroll down to view live dates or book now.',
		)
	);
}
add_action( 'wp_ajax_mc_submit_ppc_brochure', 'mc_ajax_submit_ppc_brochure' );
add_action( 'wp_ajax_nopriv_mc_submit_ppc_brochure', 'mc_ajax_submit_ppc_brochure' );

/**
 * Send clean HTML notification email to Clinic Admin (with full source page + PPC data)
 * and booking confirmation email to the Student (with PayPal link & London clinic address).
 *
 * @param object $b Booking database row.
 */
function mc_send_booking_emails( $b ) {
	$s           = mc_get_settings();
	$admin_email = ! empty( $s['admin_notify_email'] ) ? $s['admin_notify_email'] : get_option( 'admin_email' );
	$clinic_name = $s['clinic_name'] ?? 'Maxis Healthcare';
	$nice_date   = gmdate( 'l, j F Y', strtotime( $b->booking_date ) );
	$headers     = array( 'Content-Type: text/html; charset=UTF-8' );

	// 1. Clinic Admin Lead Alert Email.
	$ppc_summary = array_filter(
		array(
			$b->utm_source ? 'Source: ' . $b->utm_source : '',
			$b->utm_medium ? 'Medium: ' . $b->utm_medium : '',
			$b->utm_campaign ? 'Campaign: ' . $b->utm_campaign : '',
			$b->utm_term ? 'Keyword: ' . $b->utm_term : '',
			$b->gclid ? 'Google Ads GCLID: ' . $b->gclid : '',
			$b->fbclid ? 'Meta FBCLID: ' . $b->fbclid : '',
		)
	);

	$admin_subject = sprintf( '[New Clinic Booking %s] %s — %s (%s)', $b->booking_ref, $b->student_name, $nice_date, $b->booking_time );
	$admin_body    = '<div style="font-family:Arial,sans-serif;max-width:640px;margin:0 auto;color:#1e293b;border:1px solid #e2e8f0;border-radius:10px;overflow:hidden;">'
		. '<div style="background:#0C8870;color:#fff;padding:20px 24px;">'
		. '<h2 style="margin:0;font-size:20px;">New Phlebotomy Clinic Booking Lead</h2>'
		. '<p style="margin:4px 0 0;opacity:0.9;font-size:13px;">Reference: <strong>' . esc_html( $b->booking_ref ) . '</strong></p>'
		. '</div>'
		. '<div style="padding:24px;">'
		. '<table style="width:100%;border-collapse:collapse;font-size:14px;">'
		. '<tr><td style="padding:8px 0;color:#64748b;width:160px;">Student Name</td><td style="padding:8px 0;font-weight:700;">' . esc_html( $b->student_name ) . '</td></tr>'
		. '<tr><td style="padding:8px 0;color:#64748b;">Phone / Mobile</td><td style="padding:8px 0;font-weight:700;"><a href="tel:' . esc_attr( $b->student_phone ) . '" style="color:#0C8870;">' . esc_html( $b->student_phone ) . '</a></td></tr>'
		. '<tr><td style="padding:8px 0;color:#64748b;">Email</td><td style="padding:8px 0;"><a href="mailto:' . esc_attr( $b->student_email ) . '" style="color:#0C8870;">' . esc_html( $b->student_email ) . '</a></td></tr>'
		. '<tr><td style="padding:8px 0;color:#64748b;">Course Applied</td><td style="padding:8px 0;font-weight:700;">' . esc_html( $b->course_title ) . ' (£' . number_format( (float) $b->course_price, 2 ) . ')</td></tr>'
		. '<tr><td style="padding:8px 0;color:#64748b;">Clinic Date</td><td style="padding:8px 0;font-weight:700;color:#064E40;">' . esc_html( $nice_date ) . '</td></tr>'
		. '<tr><td style="padding:8px 0;color:#64748b;">Time Slot</td><td style="padding:8px 0;font-weight:700;color:#064E40;">' . esc_html( $b->booking_time ) . '</td></tr>'
		. '<tr><td style="padding:8px 0;color:#64748b;">PayPal Link Assigned</td><td style="padding:8px 0;">' . esc_html( $b->paypal_link_label ?: 'None' ) . '</td></tr>'
		. '<tr><td style="padding:8px 0;color:#64748b;">Source Page</td><td style="padding:8px 0;"><strong>' . esc_html( $b->source_page_title ?: 'Website' ) . '</strong><br><small style="color:#64748b;">' . esc_html( $b->source_page_url ) . ' (' . esc_html( $b->source_context ) . ')</small></td></tr>'
		. '<tr><td style="padding:8px 0;color:#64748b;">PPC / Ad Attribution</td><td style="padding:8px 0;">' . ( $ppc_summary ? esc_html( implode( ' | ', $ppc_summary ) ) : 'Direct / Organic' ) . '</td></tr>'
		. ( $b->notes ? '<tr><td style="padding:8px 0;color:#64748b;">Notes</td><td style="padding:8px 0;">' . nl2br( esc_html( $b->notes ) ) . '</td></tr>' : '' )
		. '</table>'
		. '<p style="margin:20px 0 0;"><a href="' . esc_url( admin_url( 'admin.php?page=mc-bookings' ) ) . '" style="display:inline-block;background:#0C8870;color:#fff;padding:10px 18px;border-radius:6px;text-decoration:none;font-weight:600;">View Lead in WP Admin</a></p>'
		. '</div></div>';

	wp_mail( $admin_email, $admin_subject, $admin_body, $headers );

	// 2. Student Confirmation Email (with direct PayPal button).
	$student_subject = sprintf( 'Your Phlebotomy Clinic Slot is Reserved — %s (%s)', $nice_date, $b->booking_ref );
	$paypal_btn_html = '';
	if ( ! empty( $b->paypal_link_url ) ) {
		$paypal_btn_html = '<div style="margin:22px 0;padding:18px;background:#E8F6F3;border:1px solid #BFE8DE;border-radius:8px;text-align:center;">'
			. '<p style="margin:0 0 12px;font-size:14px;color:#064E40;"><strong>Complete Your Course Payment via PayPal</strong></p>'
			. '<a href="' . esc_url( $b->paypal_link_url ) . '" style="display:inline-block;background:#0C8870;color:#fff;padding:12px 24px;border-radius:6px;text-decoration:none;font-weight:700;font-size:15px;">Pay Now via PayPal →</a>'
			. '</div>';
	}

	$student_body = '<div style="font-family:Arial,sans-serif;max-width:600px;margin:0 auto;color:#1e293b;border:1px solid #e2e8f0;border-radius:10px;overflow:hidden;">'
		. '<div style="background:#0C8870;color:#fff;padding:22px 24px;">'
		. '<h2 style="margin:0;font-size:20px;">' . esc_html( $clinic_name ) . '</h2>'
		. '<p style="margin:4px 0 0;opacity:0.9;font-size:13px;">Booking Reference: <strong>' . esc_html( $b->booking_ref ) . '</strong></p>'
		. '</div>'
		. '<div style="padding:24px;font-size:14px;line-height:1.6;">'
		. '<p>Dear ' . esc_html( $b->student_name ) . ',</p>'
		. '<p>Thank you for reserving your in-clinic Phlebotomy training date with <strong>' . esc_html( $clinic_name ) . '</strong>. Your provisional booking details are below:</p>'
		. '<ul style="background:#F8FAFC;border:1px solid #E2E8F0;border-radius:8px;padding:16px 20px;list-style:none;margin:16px 0;">'
		. '<li style="margin-bottom:6px;"><strong>Course:</strong> ' . esc_html( $b->course_title ) . '</li>'
		. '<li style="margin-bottom:6px;"><strong>Date:</strong> ' . esc_html( $nice_date ) . '</li>'
		. '<li style="margin-bottom:6px;"><strong>Time Slot:</strong> ' . esc_html( $b->booking_time ) . '</li>'
		. '<li><strong>Clinic Venue:</strong> ' . esc_html( $s['address_line'] ) . '</li>'
		. '</ul>'
		. $paypal_btn_html
		. '<p style="font-size:13px;color:#475569;">Questions or need to arrange Part Two Live Bloods placement? Call our London Directorate on <strong>' . esc_html( $s['phone_primary'] ) . '</strong> or mobile <strong>' . esc_html( $s['mobile_phone'] ) . '</strong>.</p>'
		. '</div></div>';

	wp_mail( $b->student_email, $student_subject, $student_body, $headers );
}

/* =========================================================================
 * 3. ADMIN AJAX: Monthly Calendar, Custom Per-Date Time Slots, Holidays & Leads
 * ========================================================================= */

function mc_verify_admin_ajax() {
	check_ajax_referer( 'mc_admin_nonce', 'nonce' );
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_send_json_error( array( 'message' => 'Permission denied.' ), 403 );
	}
}

add_action(
	'wp_ajax_mc_admin_get_month',
	function () {
		mc_verify_admin_ajax();
		$ym = isset( $_POST['month'] ) ? sanitize_text_field( wp_unslash( $_POST['month'] ) ) : current_time( 'Y-m' );
		wp_send_json_success( mc_get_month_availability_payload( $ym, 0, true ) );
	}
);

add_action(
	'wp_ajax_mc_admin_add_slot',
	function () {
		mc_verify_admin_ajax();
		$res = mc_add_schedule_slot(
			array(
				'slot_date'  => sanitize_text_field( (string) wp_unslash( $_POST['slot_date'] ?? '' ) ),
				'course_id'  => absint( $_POST['course_id'] ?? 0 ),
				'start_time' => sanitize_text_field( (string) wp_unslash( $_POST['start_time'] ?? '09:30' ) ),
				'end_time'   => sanitize_text_field( (string) wp_unslash( $_POST['end_time'] ?? '16:30' ) ),
				'time_label' => sanitize_text_field( (string) wp_unslash( $_POST['time_label'] ?? '' ) ),
				'capacity'   => absint( $_POST['capacity'] ?? 10 ),
			)
		);
		if ( is_wp_error( $res ) ) {
			wp_send_json_error( array( 'message' => $res->get_error_message() ), 422 );
		}
		$date = sanitize_text_field( (string) wp_unslash( $_POST['slot_date'] ?? '' ) );
		wp_send_json_success(
			array(
				'slot_id' => $res,
				'month'   => mc_get_month_availability_payload( substr( $date, 0, 7 ), 0, true ),
			)
		);
	}
);

add_action(
	'wp_ajax_mc_admin_delete_slot',
	function () {
		global $wpdb;
		mc_verify_admin_ajax();
		$slot_id = absint( $_POST['slot_id'] ?? 0 );
		$ym      = sanitize_text_field( (string) wp_unslash( $_POST['month'] ?? current_time( 'Y-m' ) ) );
		if ( $slot_id > 0 ) {
			$wpdb->delete( mc_table_slots(), array( 'id' => $slot_id ), array( '%d' ) );
		}
		wp_send_json_success(
			array(
				'month' => mc_get_month_availability_payload( $ym, 0, true ),
			)
		);
	}
);

add_action(
	'wp_ajax_mc_admin_toggle_holiday',
	function () {
		mc_verify_admin_ajax();
		$date       = sanitize_text_field( (string) wp_unslash( $_POST['date'] ?? '' ) );
		$is_holiday = '1' === (string) ( $_POST['is_holiday'] ?? '0' );
		$title      = sanitize_text_field( (string) wp_unslash( $_POST['title'] ?? 'Clinic Closed / Holiday' ) );

		mc_set_holiday( $date, $is_holiday, $title );
		wp_send_json_success(
			array(
				'month' => mc_get_month_availability_payload( substr( $date, 0, 7 ), 0, true ),
			)
		);
	}
);

add_action(
	'wp_ajax_mc_admin_add_holiday_range',
	function () {
		mc_verify_admin_ajax();
		$start_date = sanitize_text_field( (string) wp_unslash( $_POST['start_date'] ?? '' ) );
		$end_date   = sanitize_text_field( (string) wp_unslash( $_POST['end_date'] ?? $start_date ) );
		$title      = sanitize_text_field( (string) wp_unslash( $_POST['title'] ?? 'Clinic Closed / Holiday' ) );

		$start_ts = strtotime( $start_date );
		$end_ts   = strtotime( $end_date );
		if ( ! $start_ts || ! $end_ts || $end_ts < $start_ts ) {
			wp_send_json_error( array( 'message' => 'Please enter a valid holiday date range.' ), 422 );
		}

		$count = 0;
		for ( $ts = $start_ts; $ts <= $end_ts && $count < 90; $ts += DAY_IN_SECONDS ) {
			mc_set_holiday( gmdate( 'Y-m-d', $ts ), true, $title );
			$count++;
		}

		wp_send_json_success(
			array(
				'count' => $count,
				'month' => mc_get_month_availability_payload( substr( $start_date, 0, 7 ), 0, true ),
			)
		);
	}
);

add_action(
	'wp_ajax_mc_admin_bulk_generate',
	function () {
		mc_verify_admin_ajax();

		$start_date = sanitize_text_field( (string) wp_unslash( $_POST['start_date'] ?? '' ) );
		$end_date   = sanitize_text_field( (string) wp_unslash( $_POST['end_date'] ?? '' ) );
		$weekdays   = isset( $_POST['weekdays'] ) ? array_map( 'intval', (array) wp_unslash( $_POST['weekdays'] ) ) : array();
		$slots_json = isset( $_POST['slots'] ) ? wp_unslash( $_POST['slots'] ) : '[]';
		$slots      = json_decode( (string) $slots_json, true );

		if ( empty( $weekdays ) ) {
			wp_send_json_error( array( 'message' => 'Please tick at least one day of the week.' ), 422 );
		}
		if ( ! is_array( $slots ) || empty( $slots ) ) {
			wp_send_json_error( array( 'message' => 'Please define at least one time slot.' ), 422 );
		}

		$result = mc_bulk_generate_schedule( $start_date, $end_date, $weekdays, $slots );
		$ym     = substr( $start_date, 0, 7 );

		wp_send_json_success(
			array(
				'created'          => $result['created'],
				'skipped_holidays' => $result['skipped_holidays'],
				'month'            => mc_get_month_availability_payload( $ym, 0, true ),
			)
		);
	}
);

add_action(
	'wp_ajax_mc_admin_update_booking_status',
	function () {
		global $wpdb;
		mc_verify_admin_ajax();

		$booking_id     = absint( $_POST['booking_id'] ?? 0 );
		$lead_status    = sanitize_key( (string) wp_unslash( $_POST['lead_status'] ?? '' ) );
		$payment_status = sanitize_key( (string) wp_unslash( $_POST['payment_status'] ?? '' ) );

		if ( $booking_id <= 0 ) {
			wp_send_json_error( array( 'message' => 'Invalid booking ID.' ), 422 );
		}

		$data = array( 'updated_at' => current_time( 'mysql' ) );
		$fmt  = array( '%s' );

		$valid_leads = array( 'new', 'contacted', 'confirmed', 'completed', 'cancelled' );
		$valid_pay   = array( 'pending_paypal', 'paid', 'pay_later', 'cancelled' );

		if ( in_array( $lead_status, $valid_leads, true ) ) {
			$data['lead_status'] = $lead_status;
			$fmt[]               = '%s';
		}
		if ( in_array( $payment_status, $valid_pay, true ) ) {
			$data['payment_status'] = $payment_status;
			$fmt[]                  = '%s';
		}

		$wpdb->update( mc_table_bookings(), $data, array( 'id' => $booking_id ), $fmt, array( '%d' ) );
		wp_send_json_success( array( 'updated' => true ) );
	}
);

/* =========================================================================
 * 4. ADMIN CSV EXPORT: Download Filtered Bookings & PPC Leads
 * ========================================================================= */

function mc_handle_csv_export() {
	if ( ! is_admin() || empty( $_GET['mc_export_csv'] ) ) {
		return;
	}
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'Unauthorized' );
	}
	check_admin_referer( 'mc_export_csv_nonce' );

	global $wpdb;
	$t_bookings = mc_table_bookings();
	$rows       = $wpdb->get_results( "SELECT * FROM {$t_bookings} ORDER BY created_at DESC", ARRAY_A );

	header( 'Content-Type: text/csv; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename=maxis-clinic-bookings-' . gmdate( 'Y-m-d' ) . '.csv' );

	$out = fopen( 'php://output', 'w' );
	fputcsv(
		$out,
		array(
			'Booking Ref', 'Submitted At', 'Clinic Date', 'Time Slot', 'Course Applied', 'Fee (£)',
			'Student Name', 'Email', 'Phone', 'Background', 'Lead Status', 'Payment Status',
			'PayPal Link Assigned', 'Source Page Title', 'Source Page URL', 'Form Location',
			'UTM Source', 'UTM Medium', 'UTM Campaign', 'UTM Term', 'GCLID', 'FBCLID', 'Notes',
		)
	);

	if ( is_array( $rows ) ) {
		foreach ( $rows as $r ) {
			fputcsv(
				$out,
				array(
					$r['booking_ref'], $r['created_at'], $r['booking_date'], $r['booking_time'],
					$r['course_title'], $r['course_price'], $r['student_name'], $r['student_email'],
					$r['student_phone'], $r['background_type'], $r['lead_status'], $r['payment_status'],
					$r['paypal_link_label'], $r['source_page_title'], $r['source_page_url'], $r['source_context'],
					$r['utm_source'], $r['utm_medium'], $r['utm_campaign'], $r['utm_term'],
					$r['gclid'], $r['fbclid'], $r['notes'],
				)
			);
		}
	}

	fclose( $out );
	exit;
}
add_action( 'admin_init', 'mc_handle_csv_export' );
