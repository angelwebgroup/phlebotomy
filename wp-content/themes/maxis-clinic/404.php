<?php
/**
 * 404 Not Found Template — Guides Visitors Straight to Live Booking
 *
 * @package MaxisClinic
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<section class="mc-section" style="text-align:center;min-height:55vh;">
	<div class="mc-container" style="max-width:580px;">
		<span class="mc-section-kicker">404 — Page Not Found</span>
		<h1 style="margin-bottom:12px;">Looking to Book Your Phlebotomy Course?</h1>
		<p style="color:#64748B;margin-bottom:24px;">The page you requested could not be found, but our London clinic dates are open for immediate booking.</p>
		<div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;">
			<button type="button" class="mc-btn mc-btn-primary" data-open-booking="1">Book Your Clinic Slot</button>
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="mc-btn mc-btn-outline">Return to Homepage</a>
		</div>
	</div>
</section>
<?php get_footer(); ?>
