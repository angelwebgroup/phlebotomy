<?php
/**
 * Custom Database Layer — Schedule Slots, Holidays & Bookings/Leads
 *
 * Tables:
 *  - {prefix}mc_schedule_slots : Custom time slots per date (with capacity & course scope)
 *  - {prefix}mc_holidays       : Clinic holiday / closed dates (automatically block bookings)
 *  - {prefix}mc_bookings       : Student booking leads with date/time, course, PayPal link & full PPC/page attribution
 *
 * @package MaxisClinic
 */

defined( 'ABSPATH' ) || exit;

define( 'MC_DB_VERSION', '1.0.0' );

/**
 * Helper table names.
 */
function mc_table_slots() {
	global $wpdb;
	return $wpdb->prefix . 'mc_schedule_slots';
}

function mc_table_holidays() {
	global $wpdb;
	return $wpdb->prefix . 'mc_holidays';
}

function mc_table_bookings() {
	global $wpdb;
	return $wpdb->prefix . 'mc_bookings';
}

/**
 * Save a lead captured by Maxis Agent (Ask AI) directly into Clinic Bookings -> Leads & Bookings.
 */
function mc_save_ai_assistant_lead( $name, $email, $phone, $notes = '', $source_context = 'maxis_agent_ai', $course_title = '' ) {
	global $wpdb;
	$table = mc_table_bookings();

	$name         = sanitize_text_field( (string) $name );
	$email        = sanitize_email( (string) $email );
	$phone        = sanitize_text_field( (string) $phone );
	$course_title = sanitize_text_field( (string) $course_title );
	if ( '' === $email && '' === $phone ) {
		return false;
	}
	if ( '' === $name ) {
		$name = $email ? current( explode( '@', $email ) ) : 'Chat Visitor';
	}
	if ( '' === $course_title ) {
		$course_title = 'AI Assistant Lead (Ask AI)';
	}

	$ref = 'AI-' . strtoupper( wp_generate_password( 6, false, false ) );
	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';

	$wpdb->insert(
		$table,
		array(
			'booking_ref'       => $ref,
			'course_id'         => 0,
			'course_title'      => $course_title,
			'course_price'      => 0.00,
			'slot_id'           => 0,
			'booking_date'      => current_time( 'Y-m-d' ),
			'booking_time'      => 'Chat Inquiry',
			'student_name'      => $name,
			'student_email'     => $email,
			'student_phone'     => $phone,
			'background_type'   => 'AI Chat',
			'notes'             => sanitize_textarea_field( (string) $notes ),
			'payment_status'    => 'ai_inquiry',
			'lead_status'       => 'new',
			'source_page_title' => 'Maxis Agent (Ask AI)',
			'source_context'    => sanitize_key( $source_context ),
			'ip_address'        => $ip,
			'created_at'        => current_time( 'mysql' ),
			'updated_at'        => current_time( 'mysql' ),
		),
		array(
			'%s', '%d', '%s', '%f', '%d', '%s', '%s',
			'%s', '%s', '%s', '%s', '%s', '%s', '%s',
			'%s', '%s', '%s', '%s', '%s',
		)
	);

	return (int) $wpdb->insert_id;
}

/**
 * Create or upgrade custom booking tables safely using dbDelta.
 */
function mc_install_booking_tables() {
	global $wpdb;

	require_once ABSPATH . 'wp-admin/includes/upgrade.php';

	$charset_collate = $wpdb->get_charset_collate();
	$t_slots         = mc_table_slots();
	$t_holidays      = mc_table_holidays();
	$t_bookings      = mc_table_bookings();

	$sql_slots = "CREATE TABLE {$t_slots} (
		id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
		slot_date DATE NOT NULL,
		course_id BIGINT(20) UNSIGNED NOT NULL DEFAULT 0,
		start_time VARCHAR(20) NOT NULL DEFAULT '09:30',
		end_time VARCHAR(20) NOT NULL DEFAULT '16:30',
		time_label VARCHAR(100) NOT NULL DEFAULT '',
		capacity INT(11) NOT NULL DEFAULT 10,
		booked_count INT(11) NOT NULL DEFAULT 0,
		status VARCHAR(20) NOT NULL DEFAULT 'active',
		created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
		PRIMARY KEY  (id),
		KEY idx_slot_date (slot_date),
		KEY idx_course_date (course_id, slot_date),
		KEY idx_status (status)
	) {$charset_collate};";

	$sql_holidays = "CREATE TABLE {$t_holidays} (
		id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
		holiday_date DATE NOT NULL,
		title VARCHAR(160) NOT NULL DEFAULT 'Clinic Closed / Holiday',
		created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
		PRIMARY KEY  (id),
		UNIQUE KEY uniq_holiday_date (holiday_date)
	) {$charset_collate};";

	$sql_bookings = "CREATE TABLE {$t_bookings} (
		id BIGINT(20) UNSIGNED NOT NULL AUTO_INCREMENT,
		booking_ref VARCHAR(32) NOT NULL,
		course_id BIGINT(20) UNSIGNED NOT NULL DEFAULT 0,
		course_title VARCHAR(255) NOT NULL DEFAULT '',
		course_price DECIMAL(10,2) NOT NULL DEFAULT 0.00,
		slot_id BIGINT(20) UNSIGNED NOT NULL DEFAULT 0,
		booking_date DATE NOT NULL,
		booking_time VARCHAR(100) NOT NULL DEFAULT '',
		student_name VARCHAR(160) NOT NULL,
		student_email VARCHAR(160) NOT NULL,
		student_phone VARCHAR(50) NOT NULL,
		background_type VARCHAR(60) NOT NULL DEFAULT '',
		notes TEXT NULL,
		paypal_link_id VARCHAR(80) NOT NULL DEFAULT '',
		paypal_link_label VARCHAR(190) NOT NULL DEFAULT '',
		paypal_link_url TEXT NULL,
		payment_status VARCHAR(30) NOT NULL DEFAULT 'pending_paypal',
		lead_status VARCHAR(30) NOT NULL DEFAULT 'new',
		source_page_url TEXT NULL,
		source_page_title VARCHAR(255) NOT NULL DEFAULT '',
		source_context VARCHAR(80) NOT NULL DEFAULT '',
		utm_source VARCHAR(120) NOT NULL DEFAULT '',
		utm_medium VARCHAR(120) NOT NULL DEFAULT '',
		utm_campaign VARCHAR(160) NOT NULL DEFAULT '',
		utm_term VARCHAR(160) NOT NULL DEFAULT '',
		utm_content VARCHAR(160) NOT NULL DEFAULT '',
		gclid VARCHAR(160) NOT NULL DEFAULT '',
		fbclid VARCHAR(160) NOT NULL DEFAULT '',
		landing_url TEXT NULL,
		referrer_url TEXT NULL,
		ip_address VARCHAR(64) NOT NULL DEFAULT '',
		created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
		updated_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
		PRIMARY KEY  (id),
		UNIQUE KEY uniq_booking_ref (booking_ref),
		KEY idx_booking_date (booking_date),
		KEY idx_course_id (course_id),
		KEY idx_lead_status (lead_status),
		KEY idx_payment_status (payment_status),
		KEY idx_created_at (created_at)
	) {$charset_collate};";

	dbDelta( $sql_slots );
	dbDelta( $sql_holidays );
	dbDelta( $sql_bookings );

	update_option( 'mc_db_version', MC_DB_VERSION, false );
}
add_action( 'after_switch_theme', 'mc_install_booking_tables', 10 );

/**
 * Ensure tables exist when WP Admin loads.
 */
function mc_maybe_install_tables() {
	if ( get_option( 'mc_db_version' ) !== MC_DB_VERSION ) {
		mc_install_booking_tables();
	}
}
add_action( 'admin_init', 'mc_maybe_install_tables', 5 );

/**
 * Format start/end 24h times into clean 12-hour label if custom label is blank.
 *
 * @param string $start 24h time e.g. '09:30'.
 * @param string $end   24h time e.g. '16:30'.
 * @param string $label Optional custom label.
 * @return string
 */
function mc_format_slot_label( $start, $end, $label = '' ) {
	$label = trim( (string) $label );
	if ( '' !== $label ) {
		return $label;
	}
	$s_ts = strtotime( '2026-01-01 ' . $start );
	$e_ts = strtotime( '2026-01-01 ' . $end );
	if ( $s_ts && $e_ts ) {
		return gmdate( 'g:i A', $s_ts ) . ' – ' . gmdate( 'g:i A', $e_ts );
	}
	return trim( $start . ' – ' . $end );
}

/**
 * Check if a date is marked as a holiday.
 *
 * @param string $date YYYY-MM-DD.
 * @return object|null
 */
function mc_get_holiday_by_date( $date ) {
	global $wpdb;
	return $wpdb->get_row(
		$wpdb->prepare(
			'SELECT * FROM ' . mc_table_holidays() . ' WHERE holiday_date = %s LIMIT 1',
			$date
		)
	);
}

/**
 * Get all holidays within a YYYY-MM month.
 *
 * @param string $ym YYYY-MM.
 * @return array<string, object> Map keyed by YYYY-MM-DD.
 */
function mc_get_month_holidays( $ym ) {
	global $wpdb;
	$start = $ym . '-01';
	$end   = gmdate( 'Y-m-t', strtotime( $start ) );

	$rows = $wpdb->get_results(
		$wpdb->prepare(
			'SELECT * FROM ' . mc_table_holidays() . ' WHERE holiday_date BETWEEN %s AND %s ORDER BY holiday_date ASC',
			$start,
			$end
		)
	);

	$map = array();
	if ( is_array( $rows ) ) {
		foreach ( $rows as $row ) {
			$map[ $row->holiday_date ] = $row;
		}
	}
	return $map;
}

/**
 * Get all active slots for a specific date (excluding holidays unless $include_admin = true).
 *
 * @param string $date          YYYY-MM-DD.
 * @param int    $course_id     Optional course ID (0 returns slots for all courses or specific).
 * @param bool   $include_admin Whether to include closed/full slots for admin calendar.
 * @return array<int, array<string, mixed>>
 */
function mc_get_slots_for_date( $date, $course_id = 0, $include_admin = false ) {
	global $wpdb;

	if ( ! $include_admin && mc_get_holiday_by_date( $date ) ) {
		return array();
	}

	$t_slots = mc_table_slots();
	$where   = array( 'slot_date = %s' );
	$params  = array( $date );

	if ( ! $include_admin ) {
		$where[] = "status = 'active'";
		if ( $course_id > 0 ) {
			$where[]  = '(course_id = 0 OR course_id = %d)';
			$params[] = (int) $course_id;
		}
	}

	$sql  = 'SELECT * FROM ' . $t_slots . ' WHERE ' . implode( ' AND ', $where ) . ' ORDER BY start_time ASC, id ASC';
	$rows = $wpdb->get_results( $wpdb->prepare( $sql, $params ) );

	$result = array();
	if ( is_array( $rows ) ) {
		foreach ( $rows as $row ) {
			$remaining = max( 0, (int) $row->capacity - (int) $row->booked_count );
			$result[]  = array(
				'id'           => (int) $row->id,
				'slot_date'    => $row->slot_date,
				'course_id'    => (int) $row->course_id,
				'start_time'   => $row->start_time,
				'end_time'     => $row->end_time,
				'time_label'   => mc_format_slot_label( $row->start_time, $row->end_time, $row->time_label ),
				'capacity'     => (int) $row->capacity,
				'booked_count' => (int) $row->booked_count,
				'remaining'    => $remaining,
				'is_full'      => $remaining <= 0,
				'status'       => $row->status,
			);
		}
	}

	return $result;
}

/**
 * Determine the first YYYY-MM month containing an upcoming bookable slot (defaults to current month).
 *
 * @return string YYYY-MM.
 */
function mc_get_first_available_month() {
	global $wpdb;

	$today = current_time( 'Y-m-d' );
	$t_s   = mc_table_slots();
	$t_h   = mc_table_holidays();

	// Bail safely if table hasn't been created yet.
	if ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $t_s ) ) !== $t_s ) {
		return substr( $today, 0, 7 );
	}

	$next_date = $wpdb->get_var(
		$wpdb->prepare(
			"SELECT s.slot_date
			 FROM {$t_s} s
			 LEFT JOIN {$t_h} h ON h.holiday_date = s.slot_date
			 WHERE s.slot_date >= %s
			   AND s.status = 'active'
			   AND s.booked_count < s.capacity
			   AND h.id IS NULL
			 ORDER BY s.slot_date ASC
			 LIMIT 1",
			$today
		)
	);

	if ( $next_date ) {
		return substr( (string) $next_date, 0, 7 );
	}

	return substr( $today, 0, 7 );
}

/**
 * Build a complete availability payload for a YYYY-MM month for frontend or admin calendars.
 *
 * @param string $ym            YYYY-MM.
 * @param int    $course_id     Optional course filter (frontend).
 * @param bool   $include_admin Whether to include full admin details.
 * @return array<string, mixed>
 */
function mc_get_month_availability_payload( $ym, $course_id = 0, $include_admin = false ) {
	global $wpdb;

	if ( ! preg_match( '/^\d{4}-\d{2}$/', (string) $ym ) ) {
		$ym = current_time( 'Y-m' );
	}

	$start_date = $ym . '-01';
	$ts         = strtotime( $start_date );
	$days_count = (int) gmdate( 't', $ts );
	$end_date   = $ym . '-' . sprintf( '%02d', $days_count );
	$today      = current_time( 'Y-m-d' );
	$t_slots    = mc_table_slots();

	$holidays = array();
	$slots    = array();

	if ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $t_slots ) ) === $t_slots ) {
		$holidays = mc_get_month_holidays( $ym );

		$where  = array( 'slot_date BETWEEN %s AND %s' );
		$params = array( $start_date, $end_date );

		if ( ! $include_admin ) {
			$where[] = "status = 'active'";
			if ( $course_id > 0 ) {
				$where[]  = '(course_id = 0 OR course_id = %d)';
				$params[] = (int) $course_id;
			}
		}

		$sql  = 'SELECT * FROM ' . $t_slots . ' WHERE ' . implode( ' AND ', $where ) . ' ORDER BY slot_date ASC, start_time ASC, id ASC';
		$rows = $wpdb->get_results( $wpdb->prepare( $sql, $params ) );

		if ( is_array( $rows ) ) {
			foreach ( $rows as $row ) {
				$rem = max( 0, (int) $row->capacity - (int) $row->booked_count );
				$slots[ $row->slot_date ][] = array(
					'id'           => (int) $row->id,
					'slot_date'    => $row->slot_date,
					'course_id'    => (int) $row->course_id,
					'start_time'   => $row->start_time,
					'end_time'     => $row->end_time,
					'time_label'   => mc_format_slot_label( $row->start_time, $row->end_time, $row->time_label ),
					'capacity'     => (int) $row->capacity,
					'booked_count' => (int) $row->booked_count,
					'remaining'    => $rem,
					'is_full'      => $rem <= 0,
					'status'       => $row->status,
				);
			}
		}
	}

	$days = array();
	for ( $d = 1; $d <= $days_count; $d++ ) {
		$iso        = sprintf( '%s-%02d', $ym, $d );
		$is_past    = $iso < $today;
		$is_holiday = isset( $holidays[ $iso ] );
		$day_slots  = $slots[ $iso ] ?? array();

		$open_seats = 0;
		$open_slots = 0;
		foreach ( $day_slots as $sl ) {
			if ( 'active' === $sl['status'] && $sl['remaining'] > 0 ) {
				$open_seats += $sl['remaining'];
				$open_slots++;
			}
		}

		$bookable = ( ! $is_past && ! $is_holiday && $open_slots > 0 );

		$days[ $iso ] = array(
			'date'          => $iso,
			'day'           => $d,
			'is_past'       => $is_past,
			'is_today'      => ( $iso === $today ),
			'is_holiday'    => $is_holiday,
			'holiday_title' => $is_holiday ? $holidays[ $iso ]->title : '',
			'bookable'      => $bookable,
			'open_slots'    => $open_slots,
			'open_seats'    => $open_seats,
			'slots'         => ( $include_admin || ! $is_holiday ) ? $day_slots : array(),
		);
	}

	return array(
		'month'       => $ym,
		'label'       => gmdate( 'F Y', $ts ),
		'first_dow'   => (int) gmdate( 'N', $ts ), // 1 = Mon .. 7 = Sun.
		'days_count'  => $days_count,
		'prev_month'  => gmdate( 'Y-m', strtotime( '-1 month', $ts ) ),
		'next_month'  => gmdate( 'Y-m', strtotime( '+1 month', $ts ) ),
		'days'        => $days,
	);
}

/**
 * Get the next N upcoming bookable slots for the homepage quick-book dates strip.
 *
 * @param int $limit Max slots to return.
 * @return array<int, array<string, mixed>>
 */
function mc_get_upcoming_bookable_slots( $limit = 6 ) {
	global $wpdb;

	$t_s   = mc_table_slots();
	$t_h   = mc_table_holidays();
	$today = current_time( 'Y-m-d' );

	if ( $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $t_s ) ) !== $t_s ) {
		return array();
	}

	$rows = $wpdb->get_results(
		$wpdb->prepare(
			"SELECT s.*
			 FROM {$t_s} s
			 LEFT JOIN {$t_h} h ON h.holiday_date = s.slot_date
			 WHERE s.slot_date >= %s
			   AND s.status = 'active'
			   AND s.booked_count < s.capacity
			   AND h.id IS NULL
			 ORDER BY s.slot_date ASC, s.start_time ASC
			 LIMIT %d",
			$today,
			absint( $limit )
		)
	);

	$items = array();
	if ( is_array( $rows ) ) {
		foreach ( $rows as $row ) {
			$ts      = strtotime( $row->slot_date );
			$rem     = max( 0, (int) $row->capacity - (int) $row->booked_count );
			$items[] = array(
				'id'         => (int) $row->id,
				'date'       => $row->slot_date,
				'day_name'   => gmdate( 'D', $ts ),
				'day_num'    => gmdate( 'j', $ts ),
				'month_name' => gmdate( 'M Y', $ts ),
				'nice_date'  => gmdate( 'D, j M Y', $ts ),
				'time_label' => mc_format_slot_label( $row->start_time, $row->end_time, $row->time_label ),
				'remaining'  => $rem,
				'capacity'   => (int) $row->capacity,
				'course_id'  => (int) $row->course_id,
			);
		}
	}

	return $items;
}

/**
 * Fetch a single booking by unique booking reference (e.g., MX-20261120-4821).
 *
 * @param string $ref Booking reference.
 * @return object|null
 */
function mc_get_booking_by_ref( $ref ) {
	global $wpdb;
	$ref = sanitize_text_field( (string) $ref );
	if ( '' === $ref ) {
		return null;
	}
	return $wpdb->get_row(
		$wpdb->prepare(
			'SELECT * FROM ' . mc_table_bookings() . ' WHERE booking_ref = %s LIMIT 1',
			$ref
		)
	);
}

/**
 * Add a custom time slot for a specific date (avoids exact duplicate start/end/course on same day).
 *
 * @param array<string, mixed> $args Slot fields.
 * @return int|WP_Error Inserted slot ID.
 */
function mc_add_schedule_slot( $args ) {
	global $wpdb;

	$date       = sanitize_text_field( (string) ( $args['slot_date'] ?? '' ) );
	$course_id  = absint( $args['course_id'] ?? 0 );
	$start_time = sanitize_text_field( (string) ( $args['start_time'] ?? '09:30' ) );
	$end_time   = sanitize_text_field( (string) ( $args['end_time'] ?? '16:30' ) );
	$time_label = sanitize_text_field( (string) ( $args['time_label'] ?? '' ) );
	$capacity   = max( 1, absint( $args['capacity'] ?? 10 ) );

	if ( ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', $date ) ) {
		return new WP_Error( 'invalid_date', 'Invalid date format (expected YYYY-MM-DD).' );
	}

	$t_slots = mc_table_slots();

	// Avoid duplicating the exact same date + course + start/end time.
	$exists = $wpdb->get_var(
		$wpdb->prepare(
			"SELECT id FROM {$t_slots} WHERE slot_date = %s AND course_id = %d AND start_time = %s AND end_time = %s LIMIT 1",
			$date,
			$course_id,
			$start_time,
			$end_time
		)
	);

	if ( $exists ) {
		$wpdb->update(
			$t_slots,
			array(
				'time_label' => mc_format_slot_label( $start_time, $end_time, $time_label ),
				'capacity'   => $capacity,
				'status'     => 'active',
			),
			array( 'id' => (int) $exists ),
			array( '%s', '%d', '%s' ),
			array( '%d' )
		);
		return (int) $exists;
	}

	$inserted = $wpdb->insert(
		$t_slots,
		array(
			'slot_date'    => $date,
			'course_id'    => $course_id,
			'start_time'   => $start_time,
			'end_time'     => $end_time,
			'time_label'   => mc_format_slot_label( $start_time, $end_time, $time_label ),
			'capacity'     => $capacity,
			'booked_count' => 0,
			'status'       => 'active',
			'created_at'   => current_time( 'mysql' ),
		),
		array( '%s', '%d', '%s', '%s', '%s', '%d', '%d', '%s', '%s' )
	);

	if ( false === $inserted ) {
		return new WP_Error( 'db_error', 'Could not save time slot.' );
	}

	return (int) $wpdb->insert_id;
}

/**
 * Mark or unmark a date as a clinic holiday.
 *
 * @param string $date  YYYY-MM-DD.
 * @param bool   $is_holiday True to block as holiday, false to reopen.
 * @param string $title Holiday label.
 * @return bool
 */
function mc_set_holiday( $date, $is_holiday = true, $title = 'Clinic Closed / Holiday' ) {
	global $wpdb;

	if ( ! preg_match( '/^\d{4}-\d{2}-\d{2}$/', (string) $date ) ) {
		return false;
	}

	$t_holidays = mc_table_holidays();

	if ( ! $is_holiday ) {
		$wpdb->delete( $t_holidays, array( 'holiday_date' => $date ), array( '%s' ) );
		return true;
	}

	$title  = trim( sanitize_text_field( $title ) ) ?: 'Clinic Closed / Holiday';
	$exists = mc_get_holiday_by_date( $date );

	if ( $exists ) {
		$wpdb->update(
			$t_holidays,
			array( 'title' => $title ),
			array( 'holiday_date' => $date ),
			array( '%s' ),
			array( '%s' )
		);
	} else {
		$wpdb->insert(
			$t_holidays,
			array(
				'holiday_date' => $date,
				'title'        => $title,
				'created_at'   => current_time( 'mysql' ),
			),
			array( '%s', '%s', '%s' )
		);
	}

	return true;
}

/**
 * Bulk generate schedule slots across a date range or whole month for selected weekdays,
 * automatically skipping any dates marked as holidays.
 *
 * @param string                $start_date YYYY-MM-DD.
 * @param string                $end_date   YYYY-MM-DD.
 * @param array<int, int>       $weekdays   ISO weekdays 1 (Mon) .. 7 (Sun).
 * @param array<int, array>     $time_slots List of [start_time, end_time, time_label, capacity, course_id].
 * @return array<string, int>   Counts of created slots and skipped holidays.
 */
function mc_bulk_generate_schedule( $start_date, $end_date, $weekdays, $time_slots ) {
	$created          = 0;
	$skipped_holidays = 0;

	$start_ts = strtotime( $start_date );
	$end_ts   = strtotime( $end_date );

	if ( ! $start_ts || ! $end_ts || $end_ts < $start_ts ) {
		return array(
			'created'          => 0,
			'skipped_holidays' => 0,
		);
	}

	$weekdays = array_map( 'intval', (array) $weekdays );

	for ( $ts = $start_ts; $ts <= $end_ts; $ts += DAY_IN_SECONDS ) {
		$dow = (int) gmdate( 'N', $ts );
		if ( ! in_array( $dow, $weekdays, true ) ) {
			continue;
		}
		$iso = gmdate( 'Y-m-d', $ts );
		if ( mc_get_holiday_by_date( $iso ) ) {
			$skipped_holidays++;
			continue;
		}

		foreach ( $time_slots as $slot ) {
			$res = mc_add_schedule_slot(
				array(
					'slot_date'  => $iso,
					'course_id'  => absint( $slot['course_id'] ?? 0 ),
					'start_time' => $slot['start_time'] ?? '09:30',
					'end_time'   => $slot['end_time'] ?? '16:30',
					'time_label' => $slot['time_label'] ?? '',
					'capacity'   => absint( $slot['capacity'] ?? 10 ),
				)
			);
			if ( ! is_wp_error( $res ) ) {
				$created++;
			}
		}
	}

	return array(
		'created'          => $created,
		'skipped_holidays' => $skipped_holidays,
	);
}
