<?php
/**
 * Template Name: Booking Confirmed (Thank You + PayPal Redirect)
 *
 * Dedicated URL (/booking-confirmed/) for rock-solid Google Ads / GA4 URL conversion
 * tracking, displaying the booking reference, clinic date/time, and direct PayPal checkout button.
 *
 * @package MaxisClinic
 */

defined( 'ABSPATH' ) || exit;

get_header();

$s            = mc_get_settings();
$ref          = sanitize_text_field( (string) wp_unslash( $_GET['ref'] ?? '' ) );
$booking      = $ref ? mc_get_booking_by_ref( $ref ) : null;
$delay_sec    = absint( $s['auto_paypal_delay'] ?? 0 );
$paypal_links = mc_get_paypal_links( true );
?>

<section class="mc-section mc-section-surface" style="min-height:65vh;">
	<div class="mc-container">
		<div class="mc-thankyou-card">
			<div style="text-align:center;">
				<div class="mc-success-icon">✓</div>
				<h1 style="font-size:28px;color:#064E40;margin-bottom:8px;">Your Clinic Slot Has Been Reserved</h1>
				<p style="color:#475569;margin:0 0 18px;">
					We have logged your booking and emailed your confirmation &amp; clinic directions. Complete your secure PayPal payment below to finalise your seat.
				</p>
			</div>

			<?php if ( $booking ) : ?>
				<table class="mc-summary-table">
					<tr><th>Booking Reference</th><td><strong style="color:#0C8870;"><?php echo esc_html( $booking->booking_ref ); ?></strong></td></tr>
					<tr><th>Student Name</th><td><?php echo esc_html( $booking->student_name ); ?></td></tr>
					<tr><th>Course Applied</th><td><strong><?php echo esc_html( $booking->course_title ); ?></strong> (£<?php echo esc_html( number_format( (float) $booking->course_price, 2 ) ); ?>)</td></tr>
					<tr><th>Clinic Date</th><td><strong><?php echo esc_html( gmdate( 'l, j F Y', strtotime( $booking->booking_date ) ) ); ?></strong></td></tr>
					<tr><th>Time Slot</th><td><strong><?php echo esc_html( $booking->booking_time ); ?></strong></td></tr>
					<tr><th>London Clinic Venue</th><td><?php echo esc_html( $s['address_line'] ); ?></td></tr>
				</table>

				<?php if ( ! empty( $booking->paypal_link_url ) ) : ?>
					<div style="background:#E8F6F3;border:1px solid #BFE8DE;border-radius:12px;padding:22px;text-align:center;">
						<p style="margin:0 0 12px;font-size:14.5px;color:#064E40;">
							<strong>Selected PayPal Link:</strong> <?php echo esc_html( $booking->paypal_link_label ?: 'Course Payment' ); ?>
						</p>
						<a id="mc-paypal-proceed" href="<?php echo esc_url( $booking->paypal_link_url ); ?>" target="_blank" rel="noopener" class="mc-btn mc-btn-paypal mc-btn-block">
							Proceed to Secure PayPal Payment &rarr;
						</a>
						<?php if ( $delay_sec > 0 ) : ?>
							<p id="mc-pp-countdown" style="font-size:12.5px;color:#475569;margin:10px 0 0;">Redirecting to PayPal in <strong><?php echo esc_html( (string) $delay_sec ); ?></strong> seconds...</p>
							<script>
							(function(){
								var sec = <?php echo (int) $delay_sec; ?>;
								var url = <?php echo wp_json_encode( esc_url_raw( $booking->paypal_link_url ) ); ?>;
								var el = document.querySelector('#mc-pp-countdown strong');
								var t = setInterval(function(){
									sec--;
									if (el) el.textContent = sec;
									if (sec <= 0) { clearInterval(t); window.location.href = url; }
								}, 1000);
							})();
							</script>
						<?php endif; ?>
					</div>
				<?php endif; ?>

				<!-- Fire Thank-You Page GA4 purchase + GTM dataLayer events -->
				<script>
					window.dataLayer = window.dataLayer || [];
					window.dataLayer.push({
						event: 'purchase',
						transaction_id: <?php echo wp_json_encode( $booking->booking_ref ); ?>,
						booking_ref: <?php echo wp_json_encode( $booking->booking_ref ); ?>,
						course_name: <?php echo wp_json_encode( $booking->course_title ); ?>,
						value: <?php echo (float) $booking->course_price; ?>,
						currency: 'GBP',
						items: [{
							item_id: <?php echo wp_json_encode( (string) $booking->course_id ); ?>,
							item_name: <?php echo wp_json_encode( $booking->course_title ); ?>,
							price: <?php echo (float) $booking->course_price; ?>,
							quantity: 1
						}]
					});
					window.dataLayer.push({
						event: 'booking_thank_you_view',
						booking_ref: <?php echo wp_json_encode( $booking->booking_ref ); ?>,
						course_name: <?php echo wp_json_encode( $booking->course_title ); ?>,
						value: <?php echo (float) $booking->course_price; ?>,
						currency: 'GBP'
					});
					if (typeof window.gtag === 'function') {
						window.gtag('event', 'purchase', {
							transaction_id: <?php echo wp_json_encode( $booking->booking_ref ); ?>,
							value: <?php echo (float) $booking->course_price; ?>,
							currency: 'GBP'
						});
					}
				</script>
			<?php else : ?>
				<div class="mc-info-box" style="text-align:center;">
					<p style="margin:0 0 14px;">Thank you for booking with Maxis Healthcare! If you need to make a course payment via PayPal, choose your payment link below or call us on <strong><?php echo esc_html( $s['phone_primary'] ); ?></strong>.</p>
					<a href="<?php echo esc_url( mc_get_page_url( 'paypal-payments' ) ); ?>" class="mc-btn mc-btn-primary">View PayPal Payment Links</a>
				</div>
			<?php endif; ?>

			<?php if ( ! empty( $paypal_links ) ) : ?>
				<div style="margin-top:24px;padding-top:18px;border-top:1px solid #E2E8F0;text-align:center;">
					<p style="font-size:13px;color:#64748B;margin:0 0 8px;">Need a different PayPal option (deposit, balance, or Part Two)?</p>
					<a href="<?php echo esc_url( mc_get_page_url( 'paypal-payments' ) ); ?>" style="font-size:13.5px;font-weight:700;">View All Verified PayPal Payment Links &rarr;</a>
				</div>
			<?php endif; ?>
		</div>
	</div>
</section>

<?php get_footer(); ?>
