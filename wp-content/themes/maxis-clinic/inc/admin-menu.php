<?php
/**
 * WordPress Admin Dashboard — Clinic Bookings, Monthly Schedule & Holidays,
 * Multiple PayPal Links Manager, and Clinic / PPC Tracking Settings.
 *
 * @package MaxisClinic
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register top-level `Clinic Bookings` admin menu and subpages.
 */
function mc_register_admin_menus() {
	add_menu_page(
		__( 'Clinic Bookings', 'maxis-clinic' ),
		__( 'Clinic Bookings', 'maxis-clinic' ),
		'manage_options',
		'mc-bookings',
		'mc_render_admin_bookings_page',
		'dashicons-calendar-alt',
		25
	);

	add_submenu_page(
		'mc-bookings',
		__( 'Leads & Bookings', 'maxis-clinic' ),
		__( 'Leads & Bookings', 'maxis-clinic' ),
		'manage_options',
		'mc-bookings',
		'mc_render_admin_bookings_page'
	);

	add_submenu_page(
		'mc-bookings',
		__( 'Monthly Schedule & Holidays', 'maxis-clinic' ),
		__( 'Schedule & Holidays', 'maxis-clinic' ),
		'manage_options',
		'mc-schedule',
		'mc_render_admin_schedule_page'
	);

	add_submenu_page(
		'mc-bookings',
		__( 'PayPal Payment Links', 'maxis-clinic' ),
		__( 'PayPal Links', 'maxis-clinic' ),
		'manage_options',
		'mc-paypal-links',
		'mc_render_admin_paypal_page'
	);

	add_menu_page(
		__( 'Gallery', 'maxis-clinic' ),
		__( 'Gallery', 'maxis-clinic' ),
		'manage_options',
		'mc-gallery',
		'mc_render_admin_gallery_page',
		'dashicons-format-gallery',
		27
	);

	add_menu_page(
		__( 'Testimonials', 'maxis-clinic' ),
		__( 'Testimonials', 'maxis-clinic' ),
		'manage_options',
		'mc-reviews',
		'mc_render_admin_reviews_page',
		'dashicons-format-quote',
		28
	);

	add_menu_page(
		__( 'Clinic Settings', 'maxis-clinic' ),
		__( 'Clinic Settings', 'maxis-clinic' ),
		'manage_options',
		'mc-settings',
		'mc_render_admin_settings_page',
		'dashicons-admin-generic',
		29
	);

	add_submenu_page(
		'mc-settings',
		__( 'Clinic Settings', 'maxis-clinic' ),
		__( 'Clinic Settings', 'maxis-clinic' ),
		'manage_options',
		'mc-settings',
		'mc_render_admin_settings_page'
	);

	add_submenu_page(
		'mc-settings',
		__( 'Home Dates Table', 'maxis-clinic' ),
		__( 'Home Dates Table', 'maxis-clinic' ),
		'manage_options',
		'mc-home-dates-table',
		'mc_render_admin_home_dates_page'
	);
}
add_action( 'admin_menu', 'mc_register_admin_menus' );

/* =========================================================================
 * PAGE 1: LEADS & BOOKINGS (Date/Time, Course, Source Page & PPC UTMs)
 * ========================================================================= */
function mc_render_admin_bookings_page() {
	global $wpdb;
	$t_bookings = mc_table_bookings();
	$courses    = mc_get_courses_list();

	$f_search   = sanitize_text_field( (string) wp_unslash( $_GET['s'] ?? '' ) );
	$f_date     = sanitize_text_field( (string) wp_unslash( $_GET['booking_date'] ?? '' ) );
	$f_course   = absint( $_GET['course_id'] ?? 0 );
	$f_status   = sanitize_key( (string) wp_unslash( $_GET['lead_status'] ?? '' ) );

	$where  = array( '1=1' );
	$params = array();

	if ( '' !== $f_search ) {
		$like     = '%' . $wpdb->esc_like( $f_search ) . '%';
		$where[]  = '(booking_ref LIKE %s OR student_name LIKE %s OR student_email LIKE %s OR student_phone LIKE %s OR utm_campaign LIKE %s OR source_page_title LIKE %s)';
		$params[] = $like;
		$params[] = $like;
		$params[] = $like;
		$params[] = $like;
		$params[] = $like;
		$params[] = $like;
	}
	if ( '' !== $f_date ) {
		$where[]  = 'booking_date = %s';
		$params[] = $f_date;
	}
	if ( $f_course > 0 ) {
		$where[]  = 'course_id = %d';
		$params[] = $f_course;
	}
	if ( '' !== $f_status ) {
		$where[]  = 'lead_status = %s';
		$params[] = $f_status;
	}

	$sql = "SELECT * FROM {$t_bookings} WHERE " . implode( ' AND ', $where ) . ' ORDER BY created_at DESC LIMIT 200';
	$rows = ! empty( $params ) ? $wpdb->get_results( $wpdb->prepare( $sql, $params ) ) : $wpdb->get_results( $sql );

	$today       = current_time( 'Y-m-d' );
	$total_leads = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$t_bookings}" );
	$today_leads = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$t_bookings} WHERE DATE(created_at) = %s", $today ) );
	$upcoming    = (int) $wpdb->get_var( $wpdb->prepare( "SELECT COUNT(*) FROM {$t_bookings} WHERE booking_date >= %s AND lead_status != 'cancelled'", $today ) );
	$ppc_leads   = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$t_bookings} WHERE gclid != '' OR fbclid != '' OR utm_source != ''" );

	$csv_url = wp_nonce_url( admin_url( 'admin.php?page=mc-bookings&mc_export_csv=1' ), 'mc_export_csv_nonce' );
	?>
	<div class="wrap mc-admin-wrap">
		<div class="mc-admin-header">
			<div>
				<h1>Clinic Bookings &amp; Leads</h1>
				<p>Every booking tracks course applied, selected clinic date &amp; time slot, exact source page, and Google Ads / PPC UTMs.</p>
			</div>
			<div class="mc-admin-actions">
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=mc-schedule' ) ); ?>" class="button button-secondary">Manage Monthly Schedule &amp; Holidays</a>
				<a href="<?php echo esc_url( $csv_url ); ?>" class="button button-primary">Export Leads CSV</a>
			</div>
		</div>

		<div class="mc-kpi-grid">
			<div class="mc-kpi-card"><span>Total Leads</span><strong><?php echo esc_html( (string) $total_leads ); ?></strong></div>
			<div class="mc-kpi-card"><span>Today’s Leads</span><strong><?php echo esc_html( (string) $today_leads ); ?></strong></div>
			<div class="mc-kpi-card"><span>Upcoming Clinic Slots</span><strong><?php echo esc_html( (string) $upcoming ); ?></strong></div>
			<div class="mc-kpi-card"><span>PPC / Ad Attributed</span><strong><?php echo esc_html( (string) $ppc_leads ); ?></strong></div>
		</div>

		<form method="get" class="mc-filter-bar">
			<input type="hidden" name="page" value="mc-bookings">
			<input type="search" name="s" value="<?php echo esc_attr( $f_search ); ?>" placeholder="Search name, phone, email, ref, campaign...">
			<input type="date" name="booking_date" value="<?php echo esc_attr( $f_date ); ?>">
			<select name="course_id">
				<option value="0">All Courses</option>
				<?php foreach ( $courses as $c ) : ?>
					<option value="<?php echo esc_attr( (string) $c['id'] ); ?>" <?php selected( $f_course, $c['id'] ); ?>><?php echo esc_html( $c['short_title'] ); ?></option>
				<?php endforeach; ?>
			</select>
			<select name="lead_status">
				<option value="">All Lead Statuses</option>
				<?php foreach ( array( 'new' => 'New Lead', 'contacted' => 'Contacted', 'confirmed' => 'Confirmed', 'completed' => 'Completed', 'cancelled' => 'Cancelled' ) as $k => $lbl ) : ?>
					<option value="<?php echo esc_attr( $k ); ?>" <?php selected( $f_status, $k ); ?>><?php echo esc_html( $lbl ); ?></option>
				<?php endforeach; ?>
			</select>
			<button type="submit" class="button button-primary">Filter</button>
			<a href="<?php echo esc_url( admin_url( 'admin.php?page=mc-bookings' ) ); ?>" class="button">Reset</a>
		</form>

		<div class="mc-table-card">
			<table class="wp-list-table widefat fixed striped mc-leads-table">
				<thead>
					<tr>
						<th style="width:120px;">Ref &amp; Date</th>
						<th>Student Contact</th>
						<th>Course Applied</th>
						<th>Clinic Date &amp; Time</th>
						<th>Source Page &amp; PPC Ads</th>
						<th style="width:140px;">Lead Status</th>
						<th style="width:145px;">PayPal Status</th>
					</tr>
				</thead>
				<tbody>
					<?php if ( empty( $rows ) ) : ?>
						<tr><td colspan="7" style="text-align:center;padding:36px;color:#64748b;">No bookings yet. Once a student submits the booking form on any page, their lead appears here instantly.</td></tr>
					<?php else : ?>
						<?php foreach ( $rows as $r ) : ?>
							<tr>
								<td>
									<strong><?php echo esc_html( $r->booking_ref ); ?></strong><br>
									<small class="mc-muted"><?php echo esc_html( gmdate( 'j M Y, H:i', strtotime( $r->created_at ) ) ); ?></small>
								</td>
								<td>
									<strong><?php echo esc_html( $r->student_name ); ?></strong><br>
									<a href="tel:<?php echo esc_attr( $r->student_phone ); ?>"><?php echo esc_html( $r->student_phone ); ?></a> ·
									<a href="mailto:<?php echo esc_attr( $r->student_email ); ?>"><?php echo esc_html( $r->student_email ); ?></a>
									<?php if ( ! empty( $r->notes ) ) : ?>
										<div class="mc-note-chip">Note: <?php echo esc_html( wp_trim_words( $r->notes, 14 ) ); ?></div>
									<?php endif; ?>
								</td>
								<td>
									<strong><?php echo esc_html( $r->course_title ); ?></strong><br>
									<span class="mc-price-pill">£<?php echo esc_html( number_format( (float) $r->course_price, 2 ) ); ?></span>
									<?php if ( ! empty( $r->paypal_link_label ) ) : ?>
										<div class="mc-muted"><small>PayPal: <?php echo esc_html( $r->paypal_link_label ); ?></small></div>
									<?php endif; ?>
								</td>
								<td>
									<strong style="color:#064E40;"><?php echo esc_html( gmdate( 'D, j M Y', strtotime( $r->booking_date ) ) ); ?></strong><br>
									<span class="mc-time-pill"><?php echo esc_html( $r->booking_time ); ?></span>
								</td>
								<td>
									<strong><?php echo esc_html( $r->source_page_title ?: 'Website' ); ?></strong>
									<span class="mc-ctx-badge"><?php echo esc_html( $r->source_context ?: 'form' ); ?></span><br>
									<?php if ( ! empty( $r->source_page_url ) ) : ?>
										<small class="mc-muted"><?php echo esc_html( wp_parse_url( $r->source_page_url, PHP_URL_PATH ) ?: '/' ); ?></small>
									<?php endif; ?>
									<?php if ( ! empty( $r->utm_source ) || ! empty( $r->gclid ) || ! empty( $r->fbclid ) ) : ?>
										<div class="mc-ppc-tags">
											<?php if ( ! empty( $r->gclid ) ) : ?><span class="mc-tag-ppc">Google Ads (GCLID)</span><?php endif; ?>
											<?php if ( ! empty( $r->fbclid ) ) : ?><span class="mc-tag-ppc">Meta Ads</span><?php endif; ?>
											<?php if ( ! empty( $r->utm_source ) ) : ?><span class="mc-tag-utm"><?php echo esc_html( $r->utm_source . ( $r->utm_campaign ? ' / ' . $r->utm_campaign : '' ) ); ?></span><?php endif; ?>
										</div>
									<?php endif; ?>
								</td>
								<td>
									<select class="mc-status-select" data-booking-id="<?php echo esc_attr( (string) $r->id ); ?>" data-field="lead_status">
										<?php foreach ( array( 'new' => 'New Lead', 'contacted' => 'Contacted', 'confirmed' => 'Confirmed', 'completed' => 'Completed', 'cancelled' => 'Cancelled' ) as $k => $lbl ) : ?>
											<option value="<?php echo esc_attr( $k ); ?>" <?php selected( $r->lead_status, $k ); ?>><?php echo esc_html( $lbl ); ?></option>
										<?php endforeach; ?>
									</select>
								</td>
								<td>
									<select class="mc-status-select" data-booking-id="<?php echo esc_attr( (string) $r->id ); ?>" data-field="payment_status">
										<?php foreach ( array( 'pending_paypal' => 'Pending PayPal', 'paid' => 'Paid (Confirmed)', 'pay_later' => 'Pay at Clinic / Phone', 'cancelled' => 'Cancelled' ) as $k => $lbl ) : ?>
											<option value="<?php echo esc_attr( $k ); ?>" <?php selected( $r->payment_status, $k ); ?>><?php echo esc_html( $lbl ); ?></option>
										<?php endforeach; ?>
									</select>
								</td>
							</tr>
						<?php endforeach; ?>
					<?php endif; ?>
				</tbody>
			</table>
		</div>
	</div>
	<?php
}

/* =========================================================================
 * PAGE 2: MONTHLY SCHEDULE, CUSTOM PER-DATE TIME SLOTS & HOLIDAY MANAGER
 * ========================================================================= */
function mc_render_admin_schedule_page() {
	$courses      = mc_get_courses_list();
	$initial_ym   = mc_get_first_available_month();
	$initial_data = mc_get_month_availability_payload( $initial_ym, 0, true );
	?>
	<div class="wrap mc-admin-wrap" id="mc-schedule-app" data-initial-month="<?php echo esc_attr( $initial_ym ); ?>">
		<script>window.MCInitialAdminMonth = <?php echo wp_json_encode( $initial_data ); ?>;</script>

		<div class="mc-admin-header">
			<div>
				<h1>Monthly Schedule, Custom Time Slots &amp; Holidays</h1>
				<p>Click any date on the calendar to add/edit custom time slots or mark a Holiday (closed). Use the Bulk Generator below to schedule whole months at once while automatically skipping holidays.</p>
			</div>
		</div>

		<div class="mc-schedule-layout">
			<!-- Left: Interactive Monthly Calendar -->
			<div class="mc-cal-card">
				<div class="mc-cal-toolbar">
					<button type="button" class="button" id="mc-cal-prev">&larr; Prev Month</button>
					<h2 id="mc-cal-month-title"><?php echo esc_html( $initial_data['label'] ); ?></h2>
					<button type="button" class="button" id="mc-cal-next">Next Month &rarr;</button>
				</div>
				<div class="mc-cal-legend">
					<span><i class="dot dot-open"></i> Open Time Slots</span>
					<span><i class="dot dot-holiday"></i> Holiday / Clinic Closed</span>
					<span><i class="dot dot-empty"></i> No Slots Scheduled</span>
				</div>
				<div class="mc-cal-weekdays">
					<div>Mon</div><div>Tue</div><div>Wed</div><div>Thu</div><div>Fri</div><div>Sat</div><div>Sun</div>
				</div>
				<div class="mc-cal-grid" id="mc-admin-cal-grid"></div>
			</div>

			<!-- Right: Selected Day Inspector (Add Custom Time Slot / Toggle Holiday) -->
			<div class="mc-day-inspector" id="mc-day-inspector">
				<div class="mc-inspector-head">
					<span class="mc-eyebrow">Selected Clinic Date</span>
					<h2 id="mc-selected-date-label">Select a date on the calendar</h2>
				</div>

				<div id="mc-inspector-body" style="display:none;">
					<!-- Holiday Toggle Card -->
					<div class="mc-holiday-box" id="mc-holiday-box">
						<div class="mc-holiday-row">
							<label for="mc-holiday-toggle"><strong>Mark Date as Holiday / Clinic Closed</strong></label>
							<input type="checkbox" id="mc-holiday-toggle">
						</div>
						<div class="mc-holiday-reason-wrap" id="mc-holiday-reason-wrap">
							<input type="text" id="mc-holiday-title" class="widefat" placeholder="e.g., Christmas Day, UK Bank Holiday, Clinic Closed">
							<button type="button" class="button button-secondary" id="mc-save-holiday-btn">Save Holiday Status</button>
						</div>
					</div>

					<!-- Existing Time Slots on Selected Date -->
					<div class="mc-slots-section">
						<h3>Time Slots on This Date</h3>
						<div id="mc-day-slots-list" class="mc-day-slots-list"></div>
					</div>

					<!-- Add Custom Time Slot Form -->
					<form id="mc-add-slot-form" class="mc-add-slot-form">
						<h3>+ Add Custom Time Slot</h3>
						<div class="mc-form-row-2">
							<div>
								<label>Start Time</label>
								<input type="time" name="start_time" value="09:30" required>
							</div>
							<div>
								<label>End Time</label>
								<input type="time" name="end_time" value="16:30" required>
							</div>
						</div>
						<div class="mc-form-row">
							<label>Custom Label (optional — auto-formatted if blank)</label>
							<input type="text" name="time_label" placeholder="e.g., 09:30 AM – 04:30 PM (Full Day Clinic)">
						</div>
						<div class="mc-form-row-2">
							<div>
								<label>Max Seats</label>
								<input type="number" name="capacity" value="10" min="1" max="100" required>
							</div>
							<div>
								<label>Course Scope</label>
								<select name="course_id">
									<option value="0">All Courses</option>
									<?php foreach ( $courses as $c ) : ?>
										<option value="<?php echo esc_attr( (string) $c['id'] ); ?>"><?php echo esc_html( $c['short_title'] ); ?></option>
									<?php endforeach; ?>
								</select>
							</div>
						</div>
						<button type="submit" class="button button-primary widefat">Add Time Slot to Date</button>
					</form>
				</div>
			</div>
		</div>

		<!-- Bulk Monthly Schedule Generator -->
		<div class="mc-bulk-card">
			<div class="mc-bulk-head">
				<div>
					<h2>Bulk Monthly Schedule Generator</h2>
					<p>Set up recurring clinic dates and custom time slots across an entire month or multi-month range in one click. Any date marked as a Holiday is automatically skipped.</p>
				</div>
			</div>

			<form id="mc-bulk-schedule-form" class="mc-bulk-grid">
				<div>
					<label><strong>1. Date Range (e.g., Full Month or Quarter)</strong></label>
					<div class="mc-form-row-2" style="margin-top:6px;">
						<div>
							<small>From Date</small>
							<input type="date" name="start_date" value="<?php echo esc_attr( $initial_ym . '-01' ); ?>" required>
						</div>
						<div>
							<small>To Date</small>
							<input type="date" name="end_date" value="<?php echo esc_attr( gmdate( 'Y-m-t', strtotime( $initial_ym . '-01' ) ) ); ?>" required>
						</div>
					</div>
				</div>

				<div>
					<label><strong>2. Select Clinic Operating Days</strong></label>
					<div class="mc-weekdays-picker">
						<?php
						$dows = array( 1 => 'Mon', 2 => 'Tue', 3 => 'Wed', 4 => 'Thu', 5 => 'Fri', 6 => 'Sat', 7 => 'Sun' );
						foreach ( $dows as $num => $lbl ) :
							$checked = in_array( $num, array( 2, 4, 6 ), true ) ? 'checked' : '';
							?>
							<label class="mc-dow-pill">
								<input type="checkbox" name="weekdays[]" value="<?php echo esc_attr( (string) $num ); ?>" <?php echo esc_attr( $checked ); ?>>
								<span><?php echo esc_html( $lbl ); ?></span>
							</label>
						<?php endforeach; ?>
					</div>
				</div>

				<div class="mc-col-full">
					<label><strong>3. Custom Time Slots to Create on Each Matching Date</strong></label>
					<div id="mc-bulk-slots-rows" class="mc-bulk-slots-rows">
						<div class="mc-bulk-slot-row">
							<input type="time" class="bs-start" value="09:30" required>
							<input type="time" class="bs-end" value="16:30" required>
							<input type="text" class="bs-label" value="09:30 AM – 04:30 PM (Full Day Clinic)" placeholder="Custom label">
							<input type="number" class="bs-cap" value="10" min="1" max="100" title="Max seats">
							<select class="bs-course">
								<option value="0">All Courses</option>
								<?php foreach ( $courses as $c ) : ?>
									<option value="<?php echo esc_attr( (string) $c['id'] ); ?>"><?php echo esc_html( $c['short_title'] ); ?></option>
								<?php endforeach; ?>
							</select>
							<button type="button" class="button mc-remove-bulk-row">&times;</button>
						</div>
					</div>
					<div style="margin-top:10px;display:flex;gap:10px;align-items:center;">
						<button type="button" class="button" id="mc-add-bulk-slot-row">+ Add Another Time Slot (e.g. Afternoon / Evening)</button>
						<button type="submit" class="button button-primary">Generate Monthly Schedule</button>
						<span id="mc-bulk-feedback" class="mc-bulk-feedback"></span>
					</div>
				</div>
			</form>
		</div>

		<!-- Quick Holiday Date Range Blocker -->
		<div class="mc-bulk-card">
			<div class="mc-bulk-head">
				<div>
					<h2>Block Holiday Dates / Clinic Closure Range</h2>
					<p>Going away for Christmas, Easter, or a UK Bank Holiday? Block a single day or full date range so students cannot book those dates.</p>
				</div>
			</div>
			<form id="mc-holiday-range-form" class="mc-bulk-slot-row" style="grid-template-columns:160px 160px 1fr auto;margin-top:12px;">
				<input type="date" name="h_start" required>
				<input type="date" name="h_end" required>
				<input type="text" name="h_title" placeholder="e.g., Christmas Clinic Break / UK Bank Holiday" required>
				<button type="submit" class="button button-secondary">Block Holiday Range</button>
			</form>
			<div id="mc-holiday-range-feedback" class="mc-bulk-feedback" style="margin-top:8px;"></div>
		</div>
	</div>
	<?php
}

/* =========================================================================
 * PAGE 3: MULTIPLE PAYPAL PAYMENT LINKS MANAGER
 * ========================================================================= */
function mc_render_admin_paypal_page() {
	$courses = mc_get_courses_list();
	$notice  = '';

	if ( isset( $_POST['mc_save_paypal_links'] ) && check_admin_referer( 'mc_paypal_links_nonce' ) ) {
		$ids        = isset( $_POST['pp_id'] ) ? (array) wp_unslash( $_POST['pp_id'] ) : array();
		$labels     = isset( $_POST['pp_label'] ) ? (array) wp_unslash( $_POST['pp_label'] ) : array();
		$amounts    = isset( $_POST['pp_amount'] ) ? (array) wp_unslash( $_POST['pp_amount'] ) : array();
		$course_ids = isset( $_POST['pp_course_id'] ) ? (array) wp_unslash( $_POST['pp_course_id'] ) : array();
		$urls       = isset( $_POST['pp_url'] ) ? (array) wp_unslash( $_POST['pp_url'] ) : array();
		$notes      = isset( $_POST['pp_note'] ) ? (array) wp_unslash( $_POST['pp_note'] ) : array();
		$primaries  = isset( $_POST['pp_primary'] ) ? (array) wp_unslash( $_POST['pp_primary'] ) : array();
		$actives    = isset( $_POST['pp_active'] ) ? (array) wp_unslash( $_POST['pp_active'] ) : array();

		$saved = array();
		foreach ( $labels as $i => $lbl ) {
			$lbl = trim( sanitize_text_field( (string) $lbl ) );
			$url = esc_url_raw( trim( (string) ( $urls[ $i ] ?? '' ) ) );
			if ( '' === $lbl && '' === $url ) {
				continue;
			}
			$id      = sanitize_key( (string) ( $ids[ $i ] ?? '' ) ) ?: 'pp_' . substr( md5( $lbl . $i . time() ), 0, 8 );
			$saved[] = array(
				'id'         => $id,
				'label'      => $lbl ?: 'PayPal Payment',
				'amount'     => sanitize_text_field( (string) ( $amounts[ $i ] ?? '' ) ),
				'course_id'  => absint( $course_ids[ $i ] ?? 0 ),
				'url'        => $url,
				'note'       => sanitize_text_field( (string) ( $notes[ $i ] ?? '' ) ),
				'is_primary' => in_array( (string) $i, $primaries, true ) ? 1 : 0,
				'active'     => in_array( (string) $i, $actives, true ) ? 1 : 0,
			);
		}

		update_option( 'mc_paypal_links', $saved, false );
		$notice = 'All PayPal payment links saved successfully.';
	}

	$links = mc_get_paypal_links( false );
	?>
	<div class="wrap mc-admin-wrap">
		<div class="mc-admin-header">
			<div>
				<h1>Multiple PayPal Payment Links</h1>
				<p>Add all the PayPal links from your previous website here. Assign each link to a specific course (or All Courses). After a student reserves their date &amp; time slot, their lead is saved first and then routed straight to the matching PayPal link.</p>
			</div>
			<div>
				<a href="<?php echo esc_url( mc_get_page_url( 'paypal-payments' ) ); ?>" target="_blank" class="button">View Public PayPal Hub Page &rarr;</a>
			</div>
		</div>

		<?php if ( $notice ) : ?>
			<div class="notice notice-success is-dismissible"><p><?php echo esc_html( $notice ); ?></p></div>
		<?php endif; ?>

		<form method="post">
			<?php wp_nonce_field( 'mc_paypal_links_nonce' ); ?>
			<div class="mc-table-card">
				<table class="wp-list-table widefat fixed striped" id="mc-paypal-table">
					<thead>
						<tr>
							<th style="width:22%;">Payment Label</th>
							<th style="width:90px;">Fee (£)</th>
							<th style="width:18%;">Assigned Course</th>
							<th>PayPal Link URL</th>
							<th style="width:16%;">Short Note</th>
							<th style="width:70px;text-align:center;">Default</th>
							<th style="width:65px;text-align:center;">Active</th>
							<th style="width:45px;"></th>
						</tr>
					</thead>
					<tbody id="mc-paypal-tbody">
						<?php foreach ( $links as $idx => $lk ) : ?>
							<tr>
								<td>
									<input type="hidden" name="pp_id[<?php echo esc_attr( (string) $idx ); ?>]" value="<?php echo esc_attr( $lk['id'] ?? '' ); ?>">
									<input type="text" class="widefat" name="pp_label[<?php echo esc_attr( (string) $idx ); ?>]" value="<?php echo esc_attr( $lk['label'] ?? '' ); ?>" placeholder="e.g., Medical Course (£187)">
								</td>
								<td><input type="text" class="widefat" name="pp_amount[<?php echo esc_attr( (string) $idx ); ?>]" value="<?php echo esc_attr( $lk['amount'] ?? '' ); ?>" placeholder="187.00"></td>
								<td>
									<select class="widefat" name="pp_course_id[<?php echo esc_attr( (string) $idx ); ?>]">
										<option value="0">All Courses / General</option>
										<?php foreach ( $courses as $c ) : ?>
											<option value="<?php echo esc_attr( (string) $c['id'] ); ?>" <?php selected( (int) ( $lk['course_id'] ?? 0 ), $c['id'] ); ?>><?php echo esc_html( $c['short_title'] ); ?></option>
										<?php endforeach; ?>
									</select>
								</td>
								<td><input type="url" class="widefat" name="pp_url[<?php echo esc_attr( (string) $idx ); ?>]" value="<?php echo esc_url( $lk['url'] ?? '' ); ?>" placeholder="https://www.paypal.com/..."></td>
								<td><input type="text" class="widefat" name="pp_note[<?php echo esc_attr( (string) $idx ); ?>]" value="<?php echo esc_attr( $lk['note'] ?? '' ); ?>" placeholder="Optional helper note"></td>
								<td style="text-align:center;"><input type="checkbox" name="pp_primary[]" value="<?php echo esc_attr( (string) $idx ); ?>" <?php checked( ! empty( $lk['is_primary'] ) ); ?>></td>
								<td style="text-align:center;"><input type="checkbox" name="pp_active[]" value="<?php echo esc_attr( (string) $idx ); ?>" <?php checked( ! empty( $lk['active'] ) ); ?>></td>
								<td><button type="button" class="button mc-del-pp-row">&times;</button></td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
			<p style="display:flex;gap:12px;align-items:center;margin-top:14px;">
				<button type="button" class="button" id="mc-add-pp-row">+ Add Another PayPal Link</button>
				<button type="submit" name="mc_save_paypal_links" value="1" class="button button-primary button-large">Save All PayPal Links</button>
			</p>
		</form>
	</div>
	<?php
}

/* =========================================================================
 * PAGE 4: DASHBOARD-MANAGED PHLEBOTOMY IMAGES GALLERY (With Lightbox Frontend)
 * ========================================================================= */
function mc_render_admin_gallery_page() {
	$notice = '';

	if ( isset( $_POST['mc_save_gallery'] ) && check_admin_referer( 'mc_gallery_nonce' ) ) {
		$ids      = isset( $_POST['gal_id'] ) ? (array) wp_unslash( $_POST['gal_id'] ) : array();
		$urls     = isset( $_POST['gal_url'] ) ? (array) wp_unslash( $_POST['gal_url'] ) : array();
		$captions = isset( $_POST['gal_caption'] ) ? (array) wp_unslash( $_POST['gal_caption'] ) : array();

		$saved = array();
		foreach ( $ids as $i => $id_val ) {
			$att_id = absint( $id_val );
			$url    = esc_url_raw( trim( (string) ( $urls[ $i ] ?? '' ) ) );
			if ( $att_id <= 0 && '' === $url ) {
				continue;
			}
			$saved[] = array(
				'id'      => $att_id,
				'url'     => $url,
				'caption' => sanitize_text_field( (string) ( $captions[ $i ] ?? '' ) ),
			);
		}

		update_option( 'mc_gallery_images', $saved, false );
		$notice = sprintf( 'Saved %d gallery image(s). All images open in full-size Lightbox on the website.', count( $saved ) );
	}

	$images = mc_get_gallery_images();
	?>
	<div class="wrap mc-admin-wrap">
		<div class="mc-admin-header">
			<div>
				<h1>Phlebotomy Images Gallery Manager</h1>
				<p>Upload or select clinic &amp; student training photos from your WordPress Media Library. Every photo automatically displays in a crisp responsive grid with full-size Lightbox zoom on your <strong>Images Gallery</strong> page and Homepage.</p>
			</div>
			<div class="mc-admin-actions">
				<button type="button" class="button button-primary" id="mc-gallery-add-btn">+ Add Images From Media Library</button>
				<a href="<?php echo esc_url( mc_get_page_url( 'images-gallery' ) ); ?>" target="_blank" class="button">View Live Gallery Page &rarr;</a>
			</div>
		</div>

		<?php if ( $notice ) : ?>
			<div class="notice notice-success is-dismissible"><p><?php echo esc_html( $notice ); ?></p></div>
		<?php endif; ?>

		<form method="post">
			<?php wp_nonce_field( 'mc_gallery_nonce' ); ?>
			<div id="mc-admin-gallery-grid" class="mc-admin-gallery-grid">
				<?php foreach ( $images as $img ) : ?>
					<div class="mc-admin-gal-card">
						<img src="<?php echo esc_url( $img['thumb'] ); ?>" alt="">
						<input type="hidden" name="gal_id[]" value="<?php echo esc_attr( (string) $img['id'] ); ?>">
						<input type="hidden" name="gal_url[]" value="<?php echo esc_url( $img['full'] ); ?>">
						<input type="text" name="gal_caption[]" class="widefat" value="<?php echo esc_attr( $img['caption'] ); ?>" placeholder="Photo caption (shown in lightbox)">
						<div class="mc-admin-gal-actions">
							<button type="button" class="button mc-gal-left" title="Move Left">&larr;</button>
							<button type="button" class="button mc-gal-right" title="Move Right">&rarr;</button>
							<button type="button" class="button mc-gal-remove" style="color:#b91c1c;">Remove</button>
						</div>
					</div>
				<?php endforeach; ?>
			</div>

			<?php if ( empty( $images ) ) : ?>
				<div id="mc-gallery-empty-note" style="background:#FFFFFF;border:2px dashed #CBD5E1;border-radius:12px;padding:42px;text-align:center;color:#64748B;margin-bottom:16px;">
					<p style="font-size:15px;margin:0 0 12px;">No clinic gallery photos added yet.</p>
					<button type="button" class="button button-primary button-large" id="mc-gallery-add-btn-2">+ Select Photos From Media Library</button>
				</div>
			<?php endif; ?>

			<p style="margin-top:16px;">
				<button type="submit" name="mc_save_gallery" value="1" class="button button-primary button-large">Save Gallery Images</button>
			</p>
		</form>
	</div>
	<?php
}

/* =========================================================================
 * PAGE 5: TOP BAR NOTIFICATIONS MANAGER
 * ========================================================================= */
function mc_render_admin_topbar_page() {
	$notice = '';

	if ( isset( $_POST['mc_save_topbar'] ) && check_admin_referer( 'mc_topbar_nonce' ) ) {
		$enabled = isset( $_POST['mc_topbar_enabled'] ) ? '1' : '0';
		update_option( 'mc_topbar_enabled', $enabled, false );

		$badges     = isset( $_POST['tb_badge'] ) ? (array) wp_unslash( $_POST['tb_badge'] ) : array();
		$colors     = isset( $_POST['tb_color'] ) ? (array) wp_unslash( $_POST['tb_color'] ) : array();
		$prefixes   = isset( $_POST['tb_prefix'] ) ? (array) wp_unslash( $_POST['tb_prefix'] ) : array();
		$hl_texts   = isset( $_POST['tb_hl_text'] ) ? (array) wp_unslash( $_POST['tb_hl_text'] ) : array();
		$hl_urls    = isset( $_POST['tb_hl_url'] ) ? (array) wp_unslash( $_POST['tb_hl_url'] ) : array();
		$suffixes   = isset( $_POST['tb_suffix'] ) ? (array) wp_unslash( $_POST['tb_suffix'] ) : array();
		$countdowns = isset( $_POST['tb_countdown'] ) ? (array) wp_unslash( $_POST['tb_countdown'] ) : array();
		$actives    = isset( $_POST['tb_active'] ) ? (array) wp_unslash( $_POST['tb_active'] ) : array();

		$saved = array();
		foreach ( $prefixes as $i => $pref ) {
			$badge   = trim( sanitize_text_field( (string) ( $badges[ $i ] ?? '' ) ) );
			$pref    = trim( sanitize_text_field( (string) $pref ) );
			$hl_text = trim( sanitize_text_field( (string) ( $hl_texts[ $i ] ?? '' ) ) );
			$suffix  = trim( sanitize_text_field( (string) ( $suffixes[ $i ] ?? '' ) ) );
			if ( '' === $badge && '' === $pref && '' === $hl_text && '' === $suffix ) {
				continue;
			}
			$saved[] = array(
				'badge'          => $badge,
				'badge_color'    => ( 'green' === ( $colors[ $i ] ?? 'blue' ) ) ? 'green' : 'blue',
				'prefix'         => $pref,
				'highlight_text' => $hl_text,
				'highlight_url'  => esc_url_raw( trim( (string) ( $hl_urls[ $i ] ?? '' ) ) ),
				'suffix'         => $suffix,
				'show_countdown' => in_array( (string) $i, $countdowns, true ) ? 1 : 0,
				'active'         => in_array( (string) $i, $actives, true ) ? 1 : 0,
			);
		}

		update_option( 'mc_top_notifications', $saved, false );
		$notice = 'Top Bar Notifications saved successfully.';
	}

	$topbar_enabled = get_option( 'mc_topbar_enabled', '1' );
	$slides         = mc_get_top_notifications( false );
	?>
	<div class="wrap mc-admin-wrap">
		<div class="mc-admin-header">
			<div>
				<h1>Top Bar Notifications</h1>
				<p>Manage the dark rotating announcement strip at the very top of your website. Edit badges, message text, clickable highlight links, or toggle the live rolling countdown timer.</p>
			</div>
		</div>

		<?php if ( $notice ) : ?>
			<div class="notice notice-success is-dismissible"><p><?php echo esc_html( $notice ); ?></p></div>
		<?php endif; ?>

		<form method="post">
			<?php wp_nonce_field( 'mc_topbar_nonce' ); ?>
			<div class="mc-settings-card" style="margin-bottom:16px;">
				<label style="display:inline-flex;align-items:center;gap:8px;font-size:14px;">
					<input type="checkbox" name="mc_topbar_enabled" value="1" <?php checked( '1', $topbar_enabled ); ?>>
					<strong>Show Top Notification Bar Across Website</strong>
				</label>
			</div>

			<div class="mc-table-card">
				<table class="wp-list-table widefat fixed striped">
					<thead>
						<tr>
							<th style="width:14%;">Badge Label</th>
							<th style="width:85px;">Colour</th>
							<th style="width:20%;">Message Before Link</th>
							<th style="width:18%;">Highlighted Link Text</th>
							<th style="width:16%;">Link URL</th>
							<th style="width:18%;">Trailing Text</th>
							<th style="width:60px;text-align:center;">Timer</th>
							<th style="width:55px;text-align:center;">Active</th>
							<th style="width:40px;"></th>
						</tr>
					</thead>
					<tbody id="mc-topbar-tbody">
						<?php foreach ( $slides as $idx => $sl ) : ?>
							<tr>
								<td><input type="text" class="widefat" name="tb_badge[<?php echo esc_attr( (string) $idx ); ?>]" value="<?php echo esc_attr( $sl['badge'] ?? '' ); ?>" placeholder="LONDON DATES OPEN"></td>
								<td>
									<select class="widefat" name="tb_color[<?php echo esc_attr( (string) $idx ); ?>]">
										<option value="blue" <?php selected( $sl['badge_color'] ?? 'blue', 'blue' ); ?>>Blue</option>
										<option value="green" <?php selected( $sl['badge_color'] ?? 'blue', 'green' ); ?>>Green</option>
									</select>
								</td>
								<td><input type="text" class="widefat" name="tb_prefix[<?php echo esc_attr( (string) $idx ); ?>]" value="<?php echo esc_attr( $sl['prefix'] ?? '' ); ?>"></td>
								<td><input type="text" class="widefat" name="tb_hl_text[<?php echo esc_attr( (string) $idx ); ?>]" value="<?php echo esc_attr( $sl['highlight_text'] ?? '' ); ?>"></td>
								<td><input type="url" class="widefat" name="tb_hl_url[<?php echo esc_attr( (string) $idx ); ?>]" value="<?php echo esc_url( $sl['highlight_url'] ?? '' ); ?>" placeholder="https://..."></td>
								<td><input type="text" class="widefat" name="tb_suffix[<?php echo esc_attr( (string) $idx ); ?>]" value="<?php echo esc_attr( $sl['suffix'] ?? '' ); ?>"></td>
								<td style="text-align:center;"><input type="checkbox" name="tb_countdown[]" value="<?php echo esc_attr( (string) $idx ); ?>" <?php checked( ! empty( $sl['show_countdown'] ) ); ?>></td>
								<td style="text-align:center;"><input type="checkbox" name="tb_active[]" value="<?php echo esc_attr( (string) $idx ); ?>" <?php checked( ! empty( $sl['active'] ) ); ?>></td>
								<td><button type="button" class="button mc-del-tb-row">&times;</button></td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>

			<p style="display:flex;gap:12px;align-items:center;margin-top:14px;">
				<button type="button" class="button" id="mc-add-tb-row">+ Add Notification Slide</button>
				<button type="submit" name="mc_save_topbar" value="1" class="button button-primary button-large">Save Top Bar Notifications</button>
			</p>
		</form>
	</div>
	<?php
}

/* =========================================================================
 * PAGE 6: TESTIMONIALS MANAGER (VIDEO TESTIMONIALS + TEXT TESTIMONIALS)
 * ========================================================================= */
function mc_render_admin_reviews_page() {
	$notice     = '';
	$active_tab = sanitize_key( (string) wp_unslash( $_GET['tab'] ?? 'video' ) );
	if ( ! in_array( $active_tab, array( 'video', 'text' ), true ) ) {
		$active_tab = 'video';
	}

	// Save Video Testimonials + Featured Training Video.
	if ( isset( $_POST['mc_save_videos'] ) && check_admin_referer( 'mc_videos_nonce' ) ) {
		$active_tab = 'video';
		$feat_url   = trim( sanitize_text_field( (string) wp_unslash( $_POST['feat_video_url'] ?? '' ) ) );
		$feat_id    = mc_extract_youtube_id( $feat_url );
		$feat_title = trim( sanitize_text_field( (string) wp_unslash( $_POST['feat_video_title'] ?? '' ) ) );

		if ( '' !== $feat_id ) {
			update_option(
				'mc_featured_video',
				array(
					'id'    => $feat_id,
					'url'   => 'https://www.youtube.com/watch?v=' . $feat_id,
					'title' => $feat_title ?: 'Maxis Healthcare — In-Clinic Phlebotomy Training',
				),
				false
			);
		}

		$v_urls    = isset( $_POST['vid_url'] ) ? (array) wp_unslash( $_POST['vid_url'] ) : array();
		$v_titles  = isset( $_POST['vid_title'] ) ? (array) wp_unslash( $_POST['vid_title'] ) : array();
		$v_subs    = isset( $_POST['vid_subtitle'] ) ? (array) wp_unslash( $_POST['vid_subtitle'] ) : array();
		$v_actives = isset( $_POST['vid_active'] ) ? (array) wp_unslash( $_POST['vid_active'] ) : array();

		$saved_vids = array();
		foreach ( $v_urls as $i => $raw_url ) {
			$yt_id = mc_extract_youtube_id( (string) $raw_url );
			if ( '' === $yt_id ) {
				continue;
			}
			$saved_vids[] = array(
				'id'       => $yt_id,
				'url'      => 'https://www.youtube.com/watch?v=' . $yt_id,
				'title'    => trim( sanitize_text_field( (string) ( $v_titles[ $i ] ?? '' ) ) ) ?: 'Graduate Video Testimonial',
				'subtitle' => trim( sanitize_text_field( (string) ( $v_subs[ $i ] ?? '' ) ) ) ?: 'Maxis Healthcare · Verified Graduate Video',
				'active'   => in_array( (string) $i, $v_actives, true ) ? 1 : 0,
			);
		}

		update_option( 'mc_video_testimonials', $saved_vids, false );
		$notice = sprintf( 'Saved Featured Video & %d Video Testimonial(s).', count( $saved_vids ) );
	}

	// Save Text Testimonials + Google Reviews Display Mode & Live Sync.
	if ( ( isset( $_POST['mc_save_reviews'] ) || isset( $_POST['mc_refresh_google_reviews'] ) ) && check_admin_referer( 'mc_reviews_nonce' ) ) {
		$active_tab = 'text';
		$mode       = sanitize_key( (string) wp_unslash( $_POST['mc_reviews_display_mode'] ?? 'manual' ) );
		if ( ! in_array( $mode, array( 'manual', 'google', 'both' ), true ) ) {
			$mode = 'manual';
		}
		update_option( 'mc_reviews_display_mode', $mode, false );
		update_option( 'mc_google_place_id', sanitize_text_field( (string) wp_unslash( $_POST['mc_google_place_id'] ?? '' ) ), false );
		update_option( 'mc_google_places_api_key', sanitize_text_field( (string) wp_unslash( $_POST['mc_google_places_api_key'] ?? '' ) ), false );

		$overall_rating = sanitize_text_field( (string) wp_unslash( $_POST['mc_reviews_overall_rating'] ?? '4.9' ) );
		$total_count    = sanitize_text_field( (string) wp_unslash( $_POST['mc_reviews_total_count'] ?? '320' ) );
		update_option( 'mc_reviews_overall_rating', $overall_rating ?: '4.9', false );
		update_option( 'mc_reviews_total_count', $total_count ?: '320', false );

		$names   = isset( $_POST['rev_name'] ) ? (array) wp_unslash( $_POST['rev_name'] ) : array();
		$roles   = isset( $_POST['rev_role'] ) ? (array) wp_unslash( $_POST['rev_role'] ) : array();
		$ratings = isset( $_POST['rev_rating'] ) ? (array) wp_unslash( $_POST['rev_rating'] ) : array();
		$texts   = isset( $_POST['rev_text'] ) ? (array) wp_unslash( $_POST['rev_text'] ) : array();
		$actives = isset( $_POST['rev_active'] ) ? (array) wp_unslash( $_POST['rev_active'] ) : array();

		$saved = array();
		foreach ( $names as $i => $nm ) {
			$nm  = trim( sanitize_text_field( (string) $nm ) );
			$txt = trim( sanitize_textarea_field( (string) ( $texts[ $i ] ?? '' ) ) );
			if ( '' === $nm && '' === $txt ) {
				continue;
			}
			$saved[] = array(
				'name'   => $nm ?: 'Verified Graduate',
				'role'   => trim( sanitize_text_field( (string) ( $roles[ $i ] ?? 'Verified Graduate' ) ) ),
				'rating' => max( 1, min( 5, absint( $ratings[ $i ] ?? 5 ) ) ),
				'text'   => $txt,
				'active' => in_array( (string) $i, $actives, true ) ? 1 : 0,
			);
		}

		update_option( 'mc_clinic_reviews', $saved, false );
		delete_transient( 'mc_google_live_reviews_cache' );
		if ( isset( $_POST['mc_refresh_google_reviews'] ) ) {
			$live   = mc_fetch_google_live_reviews( true );
			$notice = ! empty( $live['error'] )
				? 'Settings saved. Google Live Sync Error: ' . $live['error']
				: sprintf( 'Synced %d live Google review(s) (Rating: %s, Total: %s).', count( $live['reviews'] ), $live['rating'] ?: '—', $live['count'] ?: '—' );
		} else {
			$notice = sprintf( 'Saved display settings & %d manual review(s).', count( $saved ) );
		}
	}

	$videos  = mc_get_clinic_videos( false );
	$summary = mc_get_reviews_summary();
	$reviews = mc_get_verified_testimonials( false );
	$base    = admin_url( 'admin.php?page=mc-reviews' );
	?>
	<div class="wrap mc-admin-wrap">
		<div class="mc-admin-header">
			<div>
				<h1>Testimonials Manager (Video &amp; Text)</h1>
				<p>Manage both your <strong>YouTube Video Testimonials</strong> (including the main training spotlight video) and your <strong>Text / Google Reviews</strong> from one place.</p>
			</div>
		</div>

		<?php if ( $notice ) : ?>
			<div class="notice notice-success is-dismissible"><p><?php echo esc_html( $notice ); ?></p></div>
		<?php endif; ?>

		<h2 class="nav-tab-wrapper" style="margin-bottom:20px;">
			<a href="<?php echo esc_url( add_query_arg( 'tab', 'video', $base ) ); ?>" class="nav-tab <?php echo 'video' === $active_tab ? 'nav-tab-active' : ''; ?>">
				🎬 Video Testimonials (<?php echo esc_html( (string) count( $videos['testimonials'] ) ); ?>)
			</a>
			<a href="<?php echo esc_url( add_query_arg( 'tab', 'text', $base ) ); ?>" class="nav-tab <?php echo 'text' === $active_tab ? 'nav-tab-active' : ''; ?>">
				★ Text Testimonials &amp; Google Reviews (<?php echo esc_html( (string) count( $reviews ) ); ?>)
			</a>
		</h2>

		<?php if ( 'video' === $active_tab ) : ?>
			<form method="post">
				<?php wp_nonce_field( 'mc_videos_nonce' ); ?>

				<div class="mc-settings-card" style="margin-bottom:18px;">
					<h2 style="margin-top:0;">Main Featured Training Video (Spotlight Section)</h2>
					<p class="description" style="margin-bottom:12px;">Paste any YouTube link (e.g., <code>https://youtu.be/...</code> or <code>https://www.youtube.com/watch?v=...</code>) or 11-character Video ID.</p>
					<div class="mc-form-row-2">
						<div>
							<label>Featured YouTube URL or Video ID</label>
							<input type="text" name="feat_video_url" class="widefat" value="<?php echo esc_attr( $videos['featured']['url'] ?? ( 'https://www.youtube.com/watch?v=' . ( $videos['featured']['id'] ?? '' ) ) ); ?>" placeholder="https://youtu.be/74Z9CN90LTM">
						</div>
						<div>
							<label>Video Title</label>
							<input type="text" name="feat_video_title" class="widefat" value="<?php echo esc_attr( $videos['featured']['title'] ?? '' ); ?>">
						</div>
					</div>
				</div>

				<div class="mc-table-card">
					<table class="wp-list-table widefat fixed striped">
						<thead>
							<tr>
								<th style="width:110px;">Preview</th>
								<th style="width:30%;">YouTube URL or Video ID</th>
								<th style="width:26%;">Video Title</th>
								<th style="width:22%;">Subtitle / Graduate Label</th>
								<th style="width:60px;text-align:center;">Active</th>
								<th style="width:45px;"></th>
							</tr>
						</thead>
						<tbody id="mc-videos-tbody">
							<?php foreach ( $videos['testimonials'] as $idx => $vid ) : ?>
								<tr>
									<td>
										<?php if ( ! empty( $vid['id'] ) ) : ?>
											<img src="https://i.ytimg.com/vi/<?php echo esc_attr( $vid['id'] ); ?>/mqdefault.jpg" alt="" style="width:96px;height:54px;object-fit:cover;border-radius:6px;display:block;">
										<?php endif; ?>
									</td>
									<td><input type="text" class="widefat" name="vid_url[<?php echo esc_attr( (string) $idx ); ?>]" value="<?php echo esc_attr( $vid['url'] ?? ( 'https://www.youtube.com/watch?v=' . ( $vid['id'] ?? '' ) ) ); ?>" placeholder="https://www.youtube.com/watch?v=..."></td>
									<td><input type="text" class="widefat" name="vid_title[<?php echo esc_attr( (string) $idx ); ?>]" value="<?php echo esc_attr( $vid['title'] ?? '' ); ?>" placeholder="Graduate Testimonial Title"></td>
									<td><input type="text" class="widefat" name="vid_subtitle[<?php echo esc_attr( (string) $idx ); ?>]" value="<?php echo esc_attr( $vid['subtitle'] ?? 'Maxis Healthcare · Verified Graduate Video' ); ?>"></td>
									<td style="text-align:center;"><input type="checkbox" name="vid_active[]" value="<?php echo esc_attr( (string) $idx ); ?>" <?php checked( ! isset( $vid['active'] ) || ! empty( $vid['active'] ) ); ?>></td>
									<td><button type="button" class="button mc-del-vid-row">&times;</button></td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				</div>

				<p style="display:flex;gap:12px;align-items:center;margin-top:14px;">
					<button type="button" class="button" id="mc-add-vid-row">+ Add Video Testimonial</button>
					<button type="submit" name="mc_save_videos" value="1" class="button button-primary button-large">Save Video Testimonials</button>
				</p>
			</form>

		<?php else : ?>
			<?php
			$rev_mode   = get_option( 'mc_reviews_display_mode', 'manual' );
			$g_place_id = get_option( 'mc_google_place_id', '' );
			$g_api_key  = get_option( 'mc_google_places_api_key', '' );
			?>
			<form method="post">
				<?php wp_nonce_field( 'mc_reviews_nonce' ); ?>

				<div class="mc-settings-card" style="margin-bottom:16px;">
					<h2 style="margin-top:0;">Reviews Display Mode &amp; Google Live Sync</h2>
					<p class="description" style="margin-bottom:12px;">Choose whether the website displays <strong>Live Google Reviews</strong>, <strong>Manually Added Reviews</strong>, or <strong>Both</strong> at the same time. (Video testimonials remain active separately.)</p>

					<div style="margin-bottom:14px;">
						<label style="display:block;font-weight:600;margin-bottom:6px;">Active Display Mode</label>
						<select name="mc_reviews_display_mode" class="regular-text">
							<option value="manual" <?php selected( 'manual', $rev_mode ); ?>>Manual Reviews Only</option>
							<option value="google" <?php selected( 'google', $rev_mode ); ?>>Google Live Reviews Only</option>
							<option value="both" <?php selected( 'both', $rev_mode ); ?>>Both (Google Live + Manual Reviews)</option>
						</select>
					</div>

					<div class="mc-form-row-2" style="max-width:780px;margin-bottom:12px;">
						<div>
							<label>Google Place ID</label>
							<input type="text" name="mc_google_place_id" class="widefat" value="<?php echo esc_attr( $g_place_id ); ?>" placeholder="ChIJ...">
						</div>
						<div>
							<label>Google Places API Key</label>
							<input type="text" name="mc_google_places_api_key" class="widefat" value="<?php echo esc_attr( $g_api_key ); ?>" placeholder="AIza...">
						</div>
					</div>
					<p style="margin:0;display:flex;gap:10px;align-items:center;flex-wrap:wrap;">
						<button type="submit" name="mc_refresh_google_reviews" value="1" class="button button-secondary">Save &amp; Sync Live Google Reviews Now</button>
						<button type="button" class="button" id="mc-toggle-google-guide">How to Get Place ID &amp; API Key?</button>
						<span style="color:#065F46;font-size:12.5px;font-weight:600;">&#10003; Auto-Sync Enabled (refreshes automatically)</span>
					</p>
					<div id="mc-google-guide-box" style="display:none;margin-top:14px;padding:14px 16px;background:#F8FAFC;border:1px solid #CBD5E1;border-radius:8px;max-width:780px;">
						<h4 style="margin:0 0 8px;">Step-by-Step: Get Your Google Place ID &amp; Places API Key</h4>
						<ol style="margin:0 0 8px 18px;line-height:1.7;">
							<li><strong>Get Google Place ID:</strong> Open <a href="https://developers.google.com/maps/documentation/places/web-service/place-id#find-id" target="_blank" rel="noopener">Google Place ID Finder &rarr;</a>, search your business name (e.g. <em>Maxis Healthcare London</em>), and copy the <code>ChIJ...</code> Place ID.</li>
							<li><strong>Enable Places API:</strong> Open <a href="https://console.cloud.google.com/apis/library/places-backend.googleapis.com" target="_blank" rel="noopener">Google Cloud Places API &rarr;</a> and click <strong>Enable</strong>.</li>
							<li><strong>Create API Key:</strong> Go to <a href="https://console.cloud.google.com/apis/credentials" target="_blank" rel="noopener">Google Cloud Credentials &rarr;</a>, click <strong>+ Create Credentials &rarr; API Key</strong>, copy the <code>AIza...</code> key, and paste both fields above.</li>
						</ol>
						<p class="description" style="margin:0;">Once saved, reviews sync automatically in the background — or click <strong>Save &amp; Sync Live Google Reviews Now</strong> to test immediately.</p>
					</div>
					<script>
					(function(){
						var btn = document.getElementById('mc-toggle-google-guide');
						var box = document.getElementById('mc-google-guide-box');
						if (btn && box) {
							btn.addEventListener('click', function(){
								box.style.display = (box.style.display === 'none') ? 'block' : 'none';
							});
						}
					})();
					</script>
				</div>

				<div class="mc-settings-card" style="margin-bottom:16px;">
					<h2 style="margin-top:0;">Manual Summary Fallback (used when Manual mode is active)</h2>
					<div class="mc-form-row-2" style="max-width:440px;">
						<div>
							<label>Overall Rating (e.g., 4.9)</label>
							<input type="text" name="mc_reviews_overall_rating" class="widefat" value="<?php echo esc_attr( $summary['rating'] ); ?>">
						</div>
						<div>
							<label>Total Reviews Count (e.g., 320)</label>
							<input type="text" name="mc_reviews_total_count" class="widefat" value="<?php echo esc_attr( $summary['count'] ); ?>">
						</div>
					</div>
				</div>

				<div class="mc-table-card">
					<table class="wp-list-table widefat fixed striped">
						<thead>
							<tr>
								<th style="width:18%;">Graduate Name</th>
								<th style="width:20%;">City / Role</th>
								<th style="width:75px;">Stars</th>
								<th>Review Text</th>
								<th style="width:60px;text-align:center;">Active</th>
								<th style="width:45px;"></th>
							</tr>
						</thead>
						<tbody id="mc-reviews-tbody">
							<?php foreach ( $reviews as $idx => $rev ) : ?>
								<tr>
									<td><input type="text" class="widefat" name="rev_name[<?php echo esc_attr( (string) $idx ); ?>]" value="<?php echo esc_attr( $rev['name'] ?? '' ); ?>" placeholder="Graduate Name"></td>
									<td><input type="text" class="widefat" name="rev_role[<?php echo esc_attr( (string) $idx ); ?>]" value="<?php echo esc_attr( $rev['role'] ?? '' ); ?>" placeholder="e.g., London · NHS Phlebotomist"></td>
									<td>
										<select class="widefat" name="rev_rating[<?php echo esc_attr( (string) $idx ); ?>]">
											<?php for ( $st = 5; $st >= 1; $st-- ) : ?>
												<option value="<?php echo esc_attr( (string) $st ); ?>" <?php selected( (int) ( $rev['rating'] ?? 5 ), $st ); ?>><?php echo esc_html( $st . ' ★' ); ?></option>
											<?php endfor; ?>
										</select>
									</td>
									<td><textarea class="widefat" rows="2" name="rev_text[<?php echo esc_attr( (string) $idx ); ?>]"><?php echo esc_textarea( $rev['text'] ?? '' ); ?></textarea></td>
									<td style="text-align:center;"><input type="checkbox" name="rev_active[]" value="<?php echo esc_attr( (string) $idx ); ?>" <?php checked( ! isset( $rev['active'] ) || ! empty( $rev['active'] ) ); ?>></td>
									<td><button type="button" class="button mc-del-rev-row">&times;</button></td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				</div>

				<p style="display:flex;gap:12px;align-items:center;margin-top:14px;">
					<button type="button" class="button" id="mc-add-rev-row">+ Add Text Testimonial</button>
					<button type="submit" name="mc_save_reviews" value="1" class="button button-primary button-large">Save Text Testimonials</button>
				</p>
			</form>
		<?php endif; ?>
	</div>
	<?php
}

/* =========================================================================
 * PAGE 7: CLINIC DETAILS & PPC TRACKING SETTINGS
 * ========================================================================= */
function mc_render_admin_settings_page() {
	$notice = '';

	if ( isset( $_POST['mc_reseed_content'] ) && check_admin_referer( 'mc_settings_nonce' ) ) {
		$res    = mc_seed_clinic_content( true );
		$notice = sprintf( 'Synced Maxis Healthcare pack: %d courses created, %d schedule slots ensured, %d core pages created.', $res['courses'], $res['slots'], $res['pages'] );
	}

	if ( isset( $_POST['mc_save_settings'] ) && check_admin_referer( 'mc_settings_nonce' ) ) {
		$current = mc_get_settings();
		$keys    = array(
			'clinic_name', 'clinic_tagline', 'logo_url', 'phone_primary', 'phone_secondary',
			'mobile_phone', 'whatsapp_number', 'whatsapp_message', 'email_clinic',
			'admin_notify_email', 'address_line', 'stations_note', 'tfl_url', 'map_embed_src',
			'announcement_text', 'ukrlp_number', 'footer_accred_note', 'pass_rate', 'guarantee_title', 'guarantee_text',
			'facebook_url', 'twitter_url', 'youtube_url',
			'post_submit_action', 'auto_paypal_delay',
		);

		foreach ( $keys as $k ) {
			if ( isset( $_POST[ $k ] ) ) {
				$val = wp_unslash( $_POST[ $k ] );
				if ( in_array( $k, array( 'logo_url', 'tfl_url', 'map_embed_src', 'facebook_url', 'twitter_url', 'youtube_url' ), true ) ) {
					$current[ $k ] = esc_url_raw( trim( (string) $val ) );
				} elseif ( in_array( $k, array( 'email_clinic', 'admin_notify_email' ), true ) ) {
					$current[ $k ] = sanitize_email( (string) $val );
				} elseif ( 'guarantee_text' === $k ) {
					$current[ $k ] = sanitize_textarea_field( (string) $val );
				} else {
					$current[ $k ] = sanitize_text_field( (string) $val );
				}
			}
		}

		// Floating Phone & WhatsApp toggles.
		$current['float_phone_enabled']    = isset( $_POST['float_phone_enabled'] ) ? '1' : '0';
		$current['float_whatsapp_enabled'] = isset( $_POST['float_whatsapp_enabled'] ) ? '1' : '0';

		update_option( 'mc_clinic_settings', $current, false );
		$notice = 'Clinic settings saved.';
	}

	$s = mc_get_settings();
	?>
	<div class="wrap mc-admin-wrap">
		<div class="mc-admin-header">
			<div>
				<h1>Clinic Settings</h1>
				<p>Configure clinic contact details, instant lead notification email, and booking confirmation behaviour.</p>
			</div>
		</div>

		<?php if ( $notice ) : ?>
			<div class="notice notice-success is-dismissible"><p><?php echo esc_html( $notice ); ?></p></div>
		<?php endif; ?>

		<form method="post" class="mc-settings-form">
			<?php wp_nonce_field( 'mc_settings_nonce' ); ?>

			<div class="mc-settings-grid">
				<div class="mc-settings-card">
					<h2>Clinic Identity &amp; Lead Alerts</h2>
					<p><label>Clinic Name</label><input type="text" name="clinic_name" class="widefat" value="<?php echo esc_attr( $s['clinic_name'] ); ?>"></p>
					<p><label>Tagline</label><input type="text" name="clinic_tagline" class="widefat" value="<?php echo esc_attr( $s['clinic_tagline'] ); ?>"></p>
					<p><label>Logo Image URL</label><input type="url" name="logo_url" class="widefat" value="<?php echo esc_url( $s['logo_url'] ); ?>"></p>
					<p><label>Lead Notification Email (receives every booking instantly)</label><input type="email" name="admin_notify_email" class="widefat" value="<?php echo esc_attr( $s['admin_notify_email'] ); ?>"></p>
					<p><label>Public Clinic Email</label><input type="email" name="email_clinic" class="widefat" value="<?php echo esc_attr( $s['email_clinic'] ); ?>"></p>
					<div class="mc-form-row-2">
						<p><label>Primary Phone</label><input type="text" name="phone_primary" class="widefat" value="<?php echo esc_attr( $s['phone_primary'] ); ?>"></p>
						<p><label>Mobile Phone</label><input type="text" name="mobile_phone" class="widefat" value="<?php echo esc_attr( $s['mobile_phone'] ); ?>"></p>
					</div>
					<p><label>WhatsApp Number (international digits e.g. 447540801772)</label><input type="text" name="whatsapp_number" class="widefat" value="<?php echo esc_attr( $s['whatsapp_number'] ); ?>"></p>
					<p><label>Clinic Address</label><input type="text" name="address_line" class="widefat" value="<?php echo esc_attr( $s['address_line'] ); ?>"></p>
					<p><label>Nearest Stations Note</label><input type="text" name="stations_note" class="widefat" value="<?php echo esc_attr( $s['stations_note'] ); ?>"></p>

					<hr>
					<h3>Accreditation &amp; Footer Trust Details</h3>
					<div class="mc-form-row-2">
						<p><label>UKRLP Registration Text</label><input type="text" name="ukrlp_number" class="widefat" value="<?php echo esc_attr( $s['ukrlp_number'] ); ?>" placeholder="UKRLP Reg. 10029319"></p>
						<p><label>Verified Pass Rate</label><input type="text" name="pass_rate" class="widefat" value="<?php echo esc_attr( $s['pass_rate'] ); ?>" placeholder="99.6%"></p>
					</div>
					<p><label>Footer Bottom Accreditation Note (leave blank to hide)</label><input type="text" name="footer_accred_note" class="widefat" value="<?php echo esc_attr( $s['footer_accred_note'] ); ?>" placeholder="UKRLP Reg. 10029319 · Skills for Health NOS Aligned"></p>

					<hr>
					<h3>Floating Quick-Contact Button</h3>
					<p>
						<label style="display:inline-flex;align-items:center;gap:8px;font-weight:600;">
							<input type="checkbox" name="float_whatsapp_enabled" value="1" <?php checked( '1', (string) ( $s['float_whatsapp_enabled'] ?? '1' ) ); ?>>
							Enable Floating WhatsApp Button
						</label>
					</p>
					<p><a href="<?php echo esc_url( admin_url( 'edit.php?post_type=mc_notification' ) ); ?>" class="button button-secondary">Manage Top Bar Notifications &rarr;</a></p>
				</div>

				<div class="mc-settings-card">
					<h2>Booking Confirmation Behaviour</h2>
					<p>
						<label>Confirmation Experience</label>
						<select name="post_submit_action" class="widefat">
							<option value="thank_you" <?php selected( $s['post_submit_action'], 'thank_you' ); ?>>Redirect to Dedicated /booking-confirmed/ Page</option>
							<option value="inline" <?php selected( $s['post_submit_action'], 'inline' ); ?>>Show Instant Confirmation + PayPal Button Inline</option>
						</select>
					</p>
					<p>
						<label>PayPal Auto-Redirect Countdown (Seconds, 0 = Manual Click)</label>
						<input type="number" name="auto_paypal_delay" min="0" max="30" class="widefat" value="<?php echo esc_attr( $s['auto_paypal_delay'] ); ?>">
					</p>

					<hr>
					<h3>Dedicated Landing Page URL</h3>
					<p><code><?php echo esc_html( mc_get_page_url( 'phlebotomy-training-course' ) ); ?></code></p>
				</div>
			</div>

			<p style="display:flex;gap:12px;align-items:center;margin-top:16px;">
				<button type="submit" name="mc_save_settings" value="1" class="button button-primary button-large">Save Settings</button>
				<button type="submit" name="mc_reseed_content" value="1" class="button button-secondary" onclick="return confirm('Re-sync default Maxis Healthcare courses, 2026–2027 dates, and core pages? Existing bookings will not be affected.');">Sync / Restore Maxis Default Dates &amp; Pages</button>
			</p>
		</form>
	</div>
	<?php
}

function mc_get_home_dates_table_config() {
	$saved = get_option( 'mc_home_dates_table', array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}
	$defaults = array(
		'use_custom'   => '0',
		'filter_label' => 'London (West London W7)',
		'filter_note'  => 'More Locations will be added soon',
		'rows'         => array(
			array(
				'location'  => 'London — West London Clinic',
				'pathway'   => 'Medical Background Fast-Track',
				'date'      => 'Tue, 5 Jan 2027',
				'time'      => '09:30 AM – 04:30 PM (Full Day Clinic)',
				'orig'      => '£249',
				'offer'     => '£187',
				'avail'     => '10 Seats Left',
				'btn_label' => 'Book Now →',
				'btn_url'   => '',
				'course_id' => 0,
			),
			array(
				'location'  => 'London — West London Clinic',
				'pathway'   => 'Non-Medical Beginners + Advance',
				'date'      => 'Sat, 9 Jan 2027',
				'time'      => '09:30 AM – 04:30 PM (Full Day Clinic)',
				'orig'      => '£299',
				'offer'     => '£227',
				'avail'     => '10 Seats Left',
				'btn_label' => 'Book Now →',
				'btn_url'   => '',
				'course_id' => 0,
			),
			array(
				'location'  => 'London — West London Clinic',
				'pathway'   => 'Medical Background Fast-Track',
				'date'      => 'Sat, 9 Jan 2027',
				'time'      => '01:30 PM – 05:30 PM (Afternoon Dry Lab Intake)',
				'orig'      => '£249',
				'offer'     => '£187',
				'avail'     => '8 Seats Left',
				'btn_label' => 'Book Now →',
				'btn_url'   => '',
				'course_id' => 0,
			),
			array(
				'location'  => 'London — West London Clinic',
				'pathway'   => 'Non-Medical Beginners + Advance',
				'date'      => 'Sun, 17 Jan 2027',
				'time'      => '09:30 AM – 04:30 PM (Full Day Clinic)',
				'orig'      => '£299',
				'offer'     => '£227',
				'avail'     => '10 Seats Left',
				'btn_label' => 'Book Now →',
				'btn_url'   => '',
				'course_id' => 0,
			),
		),
	);

	$merged = wp_parse_args( $saved, $defaults );
	if ( empty( $merged['rows'] ) || ! is_array( $merged['rows'] ) ) {
		$merged['rows'] = $defaults['rows'];
	}
	return $merged;
}

function mc_render_admin_home_dates_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	if ( isset( $_POST['mc_save_home_dates'] ) && check_admin_referer( 'mc_save_home_dates_nonce' ) ) {
		$rows_in    = isset( $_POST['rows'] ) && is_array( $_POST['rows'] ) ? wp_unslash( $_POST['rows'] ) : array();
		$clean_rows = array();
		foreach ( $rows_in as $r ) {
			if ( ! is_array( $r ) ) {
				continue;
			}
			$loc  = sanitize_text_field( (string) ( $r['location'] ?? '' ) );
			$date = sanitize_text_field( (string) ( $r['date'] ?? '' ) );
			if ( '' === $loc && '' === $date ) {
				continue;
			}
			$clean_rows[] = array(
				'location'  => $loc,
				'pathway'   => sanitize_text_field( (string) ( $r['pathway'] ?? '' ) ),
				'date'      => $date,
				'time'      => sanitize_text_field( (string) ( $r['time'] ?? '' ) ),
				'orig'      => sanitize_text_field( (string) ( $r['orig'] ?? '' ) ),
				'offer'     => sanitize_text_field( (string) ( $r['offer'] ?? '' ) ),
				'avail'     => sanitize_text_field( (string) ( $r['avail'] ?? '' ) ),
				'btn_label' => sanitize_text_field( (string) ( $r['btn_label'] ?? 'Book Now →' ) ) ?: 'Book Now →',
				'btn_url'   => esc_url_raw( (string) ( $r['btn_url'] ?? '' ) ),
				'course_id' => absint( $r['course_id'] ?? 0 ),
			);
		}

		$data = array(
			'use_custom'   => ! empty( $_POST['use_custom'] ) ? '1' : '0',
			'filter_label' => sanitize_text_field( (string) wp_unslash( $_POST['filter_label'] ?? 'London (West London W7)' ) ),
			'filter_note'  => sanitize_text_field( (string) wp_unslash( $_POST['filter_note'] ?? 'More Locations will be added soon' ) ),
			'rows'         => $clean_rows,
		);
		update_option( 'mc_home_dates_table', $data );
		echo '<div class="notice notice-success is-dismissible"><p>Home Dates &amp; Venues table saved! Changes are live on the homepage.</p></div>';
	}

	$cfg     = mc_get_home_dates_table_config();
	$courses = function_exists( 'mc_get_courses_list' ) ? mc_get_courses_list() : array();
	?>
	<div class="wrap">
		<h1>Home Page — Upcoming Dates &amp; Venues Table</h1>
		<p class="description">Edit the homepage <strong>Upcoming Phlebotomy Training Dates &amp; Venues</strong> table directly from here — no calendar setup required.</p>

		<form method="post">
			<?php wp_nonce_field( 'mc_save_home_dates_nonce' ); ?>
			<input type="hidden" name="mc_save_home_dates" value="1" />

			<table class="form-table" style="max-width:900px;background:#fff;padding:12px 18px;border:1px solid #dcdcde;border-radius:6px;margin-top:14px;">
				<tr>
					<th>Enable Direct Table Editor</th>
					<td>
						<label>
							<input type="checkbox" name="use_custom" value="1" <?php checked( '1', $cfg['use_custom'] ); ?> />
							<strong>Show these custom rows on the Home Page</strong> (uncheck to auto-load from Booking Calendar slots)
						</label>
					</td>
				</tr>
				<tr>
					<th><label for="mc_hd_filter_label">Active City Pill Text</label></th>
					<td><input type="text" id="mc_hd_filter_label" name="filter_label" value="<?php echo esc_attr( $cfg['filter_label'] ); ?>" class="regular-text" /></td>
				</tr>
				<tr>
					<th><label for="mc_hd_filter_note">Right Side Note Pill</label></th>
					<td><input type="text" id="mc_hd_filter_note" name="filter_note" value="<?php echo esc_attr( $cfg['filter_note'] ); ?>" class="regular-text" /></td>
				</tr>
			</table>

			<h2 style="margin-top:24px;">Table Rows</h2>
			<div id="mc-hd-rows-wrap">
				<?php foreach ( $cfg['rows'] as $i => $row ) : ?>
					<div class="mc-hd-row-card" style="background:#fff;border:1px solid #dcdcde;border-radius:8px;padding:14px 16px;margin-bottom:12px;max-width:1100px;">
						<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
							<strong>Row #<?php echo esc_html( (string) ( $i + 1 ) ); ?></strong>
							<button type="button" class="button button-link-delete mc-hd-remove-row">Remove Row</button>
						</div>
						<div style="display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:10px;">
							<label>
								<span style="display:block;font-size:12px;font-weight:600;margin-bottom:3px;">Location / Venue</span>
								<input type="text" name="rows[<?php echo (int) $i; ?>][location]" value="<?php echo esc_attr( $row['location'] ); ?>" class="widefat" placeholder="London — West London Clinic" />
							</label>
							<label>
								<span style="display:block;font-size:12px;font-weight:600;margin-bottom:3px;">Course / Pathway Subtitle</span>
								<input type="text" name="rows[<?php echo (int) $i; ?>][pathway]" value="<?php echo esc_attr( $row['pathway'] ); ?>" class="widefat" placeholder="Medical Background Fast-Track" />
							</label>
							<label>
								<span style="display:block;font-size:12px;font-weight:600;margin-bottom:3px;">Course Date</span>
								<input type="text" name="rows[<?php echo (int) $i; ?>][date]" value="<?php echo esc_attr( $row['date'] ); ?>" class="widefat" placeholder="Tue, 5 Jan 2027" />
							</label>
							<label>
								<span style="display:block;font-size:12px;font-weight:600;margin-bottom:3px;">Time / Session Note</span>
								<input type="text" name="rows[<?php echo (int) $i; ?>][time]" value="<?php echo esc_attr( $row['time'] ); ?>" class="widefat" placeholder="09:30 AM – 04:30 PM (Full Day Clinic)" />
							</label>
							<label>
								<span style="display:block;font-size:12px;font-weight:600;margin-bottom:3px;">Original Price (Strike)</span>
								<input type="text" name="rows[<?php echo (int) $i; ?>][orig]" value="<?php echo esc_attr( $row['orig'] ?? '' ); ?>" class="widefat" placeholder="£249" />
							</label>
							<label>
								<span style="display:block;font-size:12px;font-weight:600;margin-bottom:3px;">Offer Fee</span>
								<input type="text" name="rows[<?php echo (int) $i; ?>][offer]" value="<?php echo esc_attr( $row['offer'] ?? '' ); ?>" class="widefat" placeholder="£187" />
							</label>
							<label>
								<span style="display:block;font-size:12px;font-weight:600;margin-bottom:3px;">Availability Text</span>
								<input type="text" name="rows[<?php echo (int) $i; ?>][avail]" value="<?php echo esc_attr( $row['avail'] ?? '10 Seats Left' ); ?>" class="widefat" placeholder="10 Seats Left" />
							</label>
							<label>
								<span style="display:block;font-size:12px;font-weight:600;margin-bottom:3px;">Button Text</span>
								<input type="text" name="rows[<?php echo (int) $i; ?>][btn_label]" value="<?php echo esc_attr( $row['btn_label'] ?? 'Book Now →' ); ?>" class="widefat" placeholder="Book Now →" />
							</label>
							<label style="grid-column:span 2;">
								<span style="display:block;font-size:12px;font-weight:600;margin-bottom:3px;">Book Popup Course (optional)</span>
								<select name="rows[<?php echo (int) $i; ?>][course_id]" class="widefat">
									<option value="0">— Default Booking Popup —</option>
									<?php foreach ( $courses as $c ) : ?>
										<option value="<?php echo esc_attr( (string) $c['id'] ); ?>" <?php selected( (int) ( $row['course_id'] ?? 0 ), (int) $c['id'] ); ?>>
											<?php echo esc_html( $c['short_title'] ?: $c['title'] ); ?>
										</option>
									<?php endforeach; ?>
								</select>
							</label>
							<label style="grid-column:span 2;">
								<span style="display:block;font-size:12px;font-weight:600;margin-bottom:3px;">Or Custom Button Link (optional — overrides popup)</span>
								<input type="url" name="rows[<?php echo (int) $i; ?>][btn_url]" value="<?php echo esc_attr( $row['btn_url'] ?? '' ); ?>" class="widefat" placeholder="https://..." />
							</label>
						</div>
					</div>
				<?php endforeach; ?>
			</div>

			<p>
				<button type="button" id="mc-hd-add-row" class="button button-secondary">+ Add New Row</button>
			</p>
			<?php submit_button( 'Save Home Dates Table' ); ?>
		</form>
	</div>
	<script>
	jQuery(function($){
		var idx = $('#mc-hd-rows-wrap .mc-hd-row-card').length;
		$('#mc-hd-add-row').on('click', function(){
			var $first = $('#mc-hd-rows-wrap .mc-hd-row-card').first().clone();
			$first.find('strong').first().text('Row #' + (idx + 1));
			$first.find('input, select').each(function(){
				var name = $(this).attr('name');
				if (name) {
					$(this).attr('name', name.replace(/rows\[\d+\]/, 'rows[' + idx + ']'));
				}
				if ($(this).is('select')) {
					$(this).val('0');
				} else if (name && name.indexOf('[btn_label]') !== -1) {
					$(this).val('Book Now →');
				} else {
					$(this).val('');
				}
			});
			$('#mc-hd-rows-wrap').append($first);
			idx++;
		});
		$(document).on('click', '.mc-hd-remove-row', function(){
			if ($('#mc-hd-rows-wrap .mc-hd-row-card').length > 1) {
				$(this).closest('.mc-hd-row-card').remove();
			} else {
				$(this).closest('.mc-hd-row-card').find('input').val('');
			}
		});
	});
	</script>
	<?php
}
