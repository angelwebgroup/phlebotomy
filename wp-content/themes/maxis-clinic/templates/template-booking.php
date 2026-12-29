<?php
/**
 * Template Name: Book Your Clinic Slot (Dedicated Booking Page)
 *
 * Clean, high-converting standalone booking page (/book-your-clinic-slot/) designed
 * specifically for reserving an in-clinic Phlebotomy seat with live dates, custom
 * time slots, multi-PayPal routing, and full source/PPC tracking.
 *
 * @package MaxisClinic
 */

defined( 'ABSPATH' ) || exit;

get_header();

$s        = mc_get_settings();
$courses  = mc_get_courses_list();
$upcoming = mc_get_upcoming_bookable_slots( 6 );
$ukrlp    = file_exists( MC_DIR . '/assets/images/ukrlp-badge.png' ) ? MC_URI . '/assets/images/ukrlp-badge.png' : '';
$sfh      = file_exists( MC_DIR . '/assets/images/skills-for-health-badge.png' ) ? MC_URI . '/assets/images/skills-for-health-badge.png' : '';
?>

<section class="mc-contact-hero" style="padding:38px 0 34px;">
	<div class="mc-container" style="text-align:center;max-width:780px;">
		<div style="font-size:13px;color:#64748B;margin-bottom:10px;">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" style="color:#64748B;">Home</a> / <strong style="color:#0F172A;">Book Your Clinic Slot</strong>
		</div>
		<span class="mc-section-kicker"><?php echo esc_html( mc_pf( 'kicker', 'West London Clinic · 59A Greenford Ave, W7 1LL' ) ); ?></span>
		<h1 style="font-size:clamp(30px,3.8vw,44px);margin-bottom:10px;"><?php echo esc_html( mc_pf( 'h1', 'Book Your Clinic Slot' ) ); ?></h1>
		<p style="color:#475569;margin:0 0 22px;">
			<?php echo esc_html( mc_pf( 'subtitle', 'Reserve your in-clinic Phlebotomy training date in under 60 seconds. Small groups (max 10 learners), taught by daily NHS practitioners, backed by our 100% Iron-Clad Satisfaction Guarantee.' ) ); ?>
		</p>

		<div class="mc-booking-steps-strip">
			<span><strong>1</strong> Choose Course</span>
			<span><strong>2</strong> Select Date &amp; Time</span>
			<span><strong>3</strong> Instant Seat Hold &amp; PayPal</span>
		</div>
	</div>
</section>

<?php mc_render_classic_editor_content(); ?>

<section class="mc-section mc-section-surface" id="book-now" style="padding:48px 0 68px;">
	<div class="mc-container mc-booking-section-grid">
		<!-- Left Column: Live Upcoming Dates + Clinic Info & Guarantee -->
		<div>
			<div class="mc-contact-card" style="margin-bottom:20px;">
				<span class="mc-section-kicker">Live Clinic Availability</span>
				<h2 style="font-size:21px;margin:4px 0 6px;">Next Open Clinic Dates</h2>
				<p style="font-size:13.5px;color:#64748B;margin:0 0 14px;">Click any open session below to load it directly into the reservation form:</p>

				<?php if ( ! empty( $upcoming ) ) : ?>
					<div class="mc-upcoming-list" style="margin-top:0;">
						<?php foreach ( $upcoming as $slot ) : ?>
							<div class="mc-upcoming-item">
								<div class="mc-date-badge">
									<span><?php echo esc_html( $slot['day_name'] ); ?></span>
									<strong><?php echo esc_html( $slot['day_num'] ); ?></strong>
									<span><?php echo esc_html( $slot['month_name'] ); ?></span>
								</div>
								<div style="flex:1;min-width:0;">
									<strong style="display:block;font-size:14px;"><?php echo esc_html( $slot['nice_date'] ); ?></strong>
									<span style="display:block;font-size:12.5px;color:#64748B;"><?php echo esc_html( $slot['time_label'] ); ?></span>
									<span class="mc-seats-chip"><?php echo esc_html( (string) $slot['remaining'] ); ?> seats left</span>
								</div>
								<button type="button" class="mc-btn mc-btn-outline mc-btn-sm" data-open-booking="1" data-prefer-inline="1" data-date="<?php echo esc_attr( $slot['date'] ); ?>" data-slot-id="<?php echo esc_attr( (string) $slot['id'] ); ?>">
									Select
								</button>
							</div>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>

			<div class="mc-contact-card" style="margin-bottom:20px;">
				<h3 style="font-size:17px;color:#064E40;margin-bottom:10px;">Clinic Courses &amp; Fees</h3>
				<?php foreach ( $courses as $c ) : ?>
					<div style="display:flex;justify-content:space-between;align-items:center;padding:10px 0;border-bottom:1px solid #F1F5F9;gap:10px;">
						<div>
							<strong style="font-size:14px;display:block;"><?php echo esc_html( $c['short_title'] ); ?></strong>
							<small style="color:#64748B;"><?php echo esc_html( $c['duration'] ); ?></small>
						</div>
						<strong style="font-size:18px;color:#0C8870;"><?php echo esc_html( $c['price_fmt'] ); ?></strong>
					</div>
				<?php endforeach; ?>
				<div style="display:flex;gap:10px;align-items:center;margin-top:14px;">
					<?php if ( $ukrlp ) : ?><img src="<?php echo esc_url( $ukrlp ); ?>" alt="UKRLP 10029319" style="height:40px;"><?php endif; ?>
					<?php if ( $sfh ) : ?><img src="<?php echo esc_url( $sfh ); ?>" alt="Skills for Health NOS" style="height:40px;"><?php endif; ?>
				</div>
			</div>

			<div class="mc-contact-card" style="background:#E8F6F3;border-color:#BFE8DE;">
				<strong style="display:block;color:#064E40;margin-bottom:4px;">100% Iron-Clad Satisfaction Guarantee</strong>
				<p style="font-size:13.5px;color:#1E293B;margin:0 0 10px;"><?php echo esc_html( $s['guarantee_text'] ); ?></p>
				<p style="font-size:13px;color:#334155;margin:0;">Need help booking? Call <a href="tel:<?php echo esc_attr( preg_replace( '/\s+/', '', (string) $s['phone_primary'] ) ); ?>"><strong><?php echo esc_html( $s['phone_primary'] ); ?></strong></a></p>
			</div>
		</div>

		<!-- Right Column: Single Global Booking Form -->
		<div class="mc-sticky-col">
			<?php
			get_template_part(
				'template-parts/booking-form',
				null,
				array(
					'course_id' => 0,
					'context'   => 'dedicated_booking_page',
					'title'     => 'Reserve Your Seat',
					'subtitle'  => 'Pick your course, click Select Date & Time, and proceed securely via PayPal.',
				)
			);
			?>
		</div>
	</div>
</section>

<?php get_footer(); ?>
