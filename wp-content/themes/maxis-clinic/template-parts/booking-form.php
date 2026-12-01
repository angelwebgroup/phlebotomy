<?php
/**
 * Single Global Booking Form Component — Reused Across Entire Website
 *
 * Upgraded UX:
 *  - Title defaults to "Reserve Your Seat"
 *  - Step 2 displays a clean clickable "Select Date & Time" field that expands
 *    the interactive monthly calendar & per-date custom time slots on click!
 *  - Captures Course, Date, Time Slot, PayPal link, Source Page & PPC UTMs/GCLID.
 *
 * @package MaxisClinic
 */

defined( 'ABSPATH' ) || exit;

$args          = isset( $args ) && is_array( $args ) ? $args : array();
$default_cid   = absint( $args['course_id'] ?? 0 );
$context       = sanitize_key( (string) ( $args['context'] ?? 'website_form' ) );
$form_title    = (string) ( $args['title'] ?? 'Reserve Your Seat' );
$form_subtitle = (string) ( $args['subtitle'] ?? 'Select your course, pick an available date & time, and complete via PayPal.' );
$courses       = mc_get_courses_list();
$uid           = 'mc_bf_' . wp_rand( 1000, 99999 );
?>
<div class="mc-booking-card mc-booking-widget" id="<?php echo esc_attr( $uid ); ?>">
	<div class="mc-booking-card-head">
		<div>
			<h3><?php echo esc_html( $form_title ); ?></h3>
			<p><?php echo esc_html( $form_subtitle ); ?></p>
		</div>
		<span class="mc-live-pill">● Live Slots</span>
	</div>

	<form class="mc-booking-form" data-default-course="<?php echo esc_attr( (string) $default_cid ); ?>" novalidate>
		<!-- Anti-spam honeypot -->
		<input type="text" name="mc_website_hp" value="" tabindex="-1" autocomplete="off" style="position:absolute;left:-9999px;opacity:0;" aria-hidden="true">

		<!-- Selected date/slot + Automatic Source-Page & PPC Attribution -->
		<input type="hidden" name="booking_date" value="">
		<input type="hidden" name="slot_id" value="">
		<input type="hidden" name="source_context" value="<?php echo esc_attr( $context ); ?>">
		<input type="hidden" name="source_page_url" value="">
		<input type="hidden" name="source_page_title" value="">
		<input type="hidden" name="utm_source" value="">
		<input type="hidden" name="utm_medium" value="">
		<input type="hidden" name="utm_campaign" value="">
		<input type="hidden" name="utm_term" value="">
		<input type="hidden" name="utm_content" value="">
		<input type="hidden" name="gclid" value="">
		<input type="hidden" name="fbclid" value="">
		<input type="hidden" name="landing_url" value="">
		<input type="hidden" name="referrer_url" value="">

		<!-- Step 1: Choose Course -->
		<div class="mc-step-block">
			<div class="mc-step-label">
				<span class="mc-step-num">1</span>
				<span>Choose Your Phlebotomy Course</span>
			</div>
			<div class="mc-course-pills">
				<?php foreach ( $courses as $idx => $c ) : ?>
					<?php $is_sel = ( $default_cid > 0 ) ? ( $default_cid === $c['id'] ) : ( 0 === $idx ); ?>
					<label class="mc-course-pill<?php echo $is_sel ? ' is-selected' : ''; ?>">
						<input type="radio" name="course_id" value="<?php echo esc_attr( (string) $c['id'] ); ?>" <?php checked( $is_sel ); ?>>
						<span class="mc-course-pill-name"><?php echo esc_html( $c['short_title'] ); ?></span>
						<span class="mc-course-pill-meta"><?php echo esc_html( $c['price_fmt'] ); ?> · 1-Day Clinic + Live Bloods</span>
					</label>
				<?php endforeach; ?>
			</div>
		</div>

		<!-- Step 2: Clickable "Select Date & Time" Picker (Expands Calendar on Click) -->
		<div class="mc-step-block">
			<div class="mc-step-label">
				<span class="mc-step-num">2</span>
				<span>Select Clinic Date &amp; Time</span>
			</div>

			<button type="button" class="mc-dt-trigger" aria-expanded="false">
				<span class="mc-dt-trigger-left">
					<span class="mc-dt-icon" aria-hidden="true">📅</span>
					<span class="mc-dt-text">
						<strong class="mc-dt-value">Select Date &amp; Time</strong>
						<small class="mc-dt-sub">Click to open live clinic calendar &amp; custom time slots</small>
					</span>
				</span>
				<span class="mc-dt-chevron" aria-hidden="true">▾</span>
			</button>

			<div class="mc-dt-panel" hidden>
				<div class="mc-bcal-wrap">
					<div class="mc-bcal-head">
						<button type="button" class="mc-bcal-nav mc-bcal-prev" aria-label="Previous Month">&lsaquo;</button>
						<span class="mc-bcal-month">Loading dates...</span>
						<button type="button" class="mc-bcal-nav mc-bcal-next" aria-label="Next Month">&rsaquo;</button>
					</div>
					<div class="mc-bcal-dow">
						<span>Mon</span><span>Tue</span><span>Wed</span><span>Thu</span><span>Fri</span><span>Sat</span><span>Sun</span>
					</div>
					<div class="mc-bcal-grid"></div>
					<div class="mc-bcal-legend">
						<span><i style="background:#007F3B;"></i>Available Date</span>
						<span><i style="background:#005EB8;"></i>Selected</span>
						<span><i style="background:#DC2626;"></i>Holiday / Closed</span>
					</div>
				</div>
				<div class="mc-slots-box">
					<div class="mc-slots-placeholder">Select an available date above to choose a time slot.</div>
				</div>
				<div class="mc-dt-panel-foot">
					<button type="button" class="mc-btn mc-btn-primary mc-btn-sm mc-dt-done">Confirm Date &amp; Time ✓</button>
				</div>
			</div>
		</div>

		<!-- Step 3: Student Contact Details -->
		<div class="mc-step-block" style="margin-bottom:14px;">
			<div class="mc-step-label">
				<span class="mc-step-num">3</span>
				<span>Your Contact Details</span>
			</div>
			<div class="mc-input-grid">
				<div class="mc-field mc-field-full">
					<label>Full Name *</label>
					<input type="text" name="student_name" required placeholder="e.g., Sarah Thompson" autocomplete="name">
				</div>
				<div class="mc-field">
					<label>Mobile / Phone *</label>
					<input type="tel" name="student_phone" required placeholder="e.g., 07700 900123" autocomplete="tel">
				</div>
				<div class="mc-field">
					<label>Email Address *</label>
					<input type="email" name="student_email" required placeholder="you@example.com" autocomplete="email">
				</div>
				<div class="mc-field mc-field-full">
					<label>PayPal Payment Option</label>
					<select name="paypal_link_id"></select>
				</div>
				<div class="mc-field mc-field-full" style="margin-bottom:0;">
					<label>Notes or Background (Optional)</label>
					<input type="text" name="notes" placeholder="e.g., Medical / Non-Medical background or Part 2 questions">
				</div>
			</div>
		</div>

		<div class="mc-form-error" role="alert"></div>

		<button type="submit" class="mc-btn mc-btn-primary mc-btn-lg mc-btn-block mc-submit-btn">
			Reserve Your Seat &amp; Proceed to PayPal &rarr;
		</button>

		<div class="mc-form-reassure">
			<span>✓ Instant Seat Hold</span>
			<span>✓ 100% Iron-Clad Guarantee</span>
			<span>✓ Secure PayPal Checkout</span>
		</div>
	</form>

	<!-- Inline Fallback Confirmation Panel -->
	<div class="mc-inline-success">
		<div class="mc-success-icon">✓</div>
		<h3 style="margin-bottom:6px;color:#003087;">Your Seat Is Reserved!</h3>
		<p style="font-size:14px;color:#475569;margin:0 0 14px;">Reference: <strong class="mc-res-ref"></strong><br><span class="mc-res-course"></span><br><strong class="mc-res-datetime" style="color:#005EB8;"></strong></p>
		<a href="#" target="_blank" rel="noopener" class="mc-btn mc-btn-paypal mc-btn-block mc-res-paypal-btn">Complete Payment via PayPal &rarr;</a>
		<p style="font-size:12.5px;color:#64748B;margin-top:12px;">We have also emailed your confirmation &amp; clinic directions to your inbox.</p>
	</div>
</div>
