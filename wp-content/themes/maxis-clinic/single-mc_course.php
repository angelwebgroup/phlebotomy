<?php
/**
 * Single Clinic Course Template — Matching Approved Screenshots 10 & 11 in #005EB8 Clinical Blue
 *
 * Features:
 *  - Dark Navy Clinical Hero Banner
 *  - 6 Key-Fact Tiles
 *  - Live Clickable Available Training Dates in London (W7 1LL) synced with Admin Monthly Schedule & Holidays
 *  - What You'll Learn, Course Description, Part Two Live Bloods & Venue Details Cards
 *  - Sticky Right Pre-Selected Single Global Booking Form + "Speak With Maxis Directorate" Card
 *  - Accreditation Strip & Google Reviews Carousel
 *
 * @package MaxisClinic
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	$cid          = get_the_ID();
	$s            = mc_get_settings();
	$short_title  = get_post_meta( $cid, '_mc_short_title', true ) ?: get_the_title();
	$badge        = get_post_meta( $cid, '_mc_badge', true ) ?: 'PHLEBOTOMY TRAINING • LONDON';
	$price        = (float) get_post_meta( $cid, '_mc_price', true );
	$duration     = get_post_meta( $cid, '_mc_duration', true ) ?: '1 Full Day + Live Bloods';
	$location     = get_post_meta( $cid, '_mc_location', true ) ?: 'London (W7 1LL)';
	$audience     = get_post_meta( $cid, '_mc_audience', true );
	$cert         = get_post_meta( $cid, '_mc_certificate', true ) ?: 'UKRLP Reg. 10029319 • Skills for Health NOS';
	$part_two     = get_post_meta( $cid, '_mc_part_two', true );
	$highlights   = array_filter( array_map( 'trim', explode( "\n", (string) get_post_meta( $cid, '_mc_highlights', true ) ) ) );
	$faqs_lines   = array_filter( array_map( 'trim', explode( "\n", (string) get_post_meta( $cid, '_mc_faqs_raw', true ) ) ) );
	$live_slots   = mc_get_upcoming_bookable_slots( 16 );
	$testimonials = mc_get_verified_testimonials();
	$phone_href   = preg_replace( '/\s+/', '', (string) $s['phone_primary'] );
	$wa_num       = preg_replace( '/\D+/', '', (string) $s['whatsapp_number'] );
	$wa_url       = 'https://wa.me/' . $wa_num . '?text=' . rawurlencode( 'Hi Maxis Healthcare, I have a question about ' . $short_title );
	?>

	<!-- Dark Clinical Navy Course Banner -->
	<section class="mc-course-hero-dark">
		<div class="mc-container">
			<div style="font-size:13px;opacity:0.85;margin-bottom:14px;">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> /
				<a href="<?php echo esc_url( get_post_type_archive_link( 'mc_course' ) ?: home_url( '/courses/' ) ); ?>">Courses</a> /
				<span><?php echo esc_html( $short_title ); ?></span>
			</div>

			<div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;">
				<span class="mc-bestseller-badge">BESTSELLER</span>
				<span class="mc-london-pill"><?php echo esc_html( $badge ); ?></span>
				<span class="mc-london-pill">NHS-ACCEPTED</span>
			</div>

			<h1><?php the_title(); ?></h1>
			<p><?php echo esc_html( has_excerpt() ? get_the_excerpt() : '' ); ?></p>

			<div style="display:flex;flex-wrap:wrap;gap:20px;font-size:14px;color:rgba(255,255,255,0.9);margin-top:14px;">
				<span><strong style="color:#FDE047;">5.0 ★★★★★</strong> (320+ Verified Graduates)</span>
				<span>📍 <?php echo esc_html( $location ); ?></span>
				<span>👨‍⚕️ Daily NHS Practising Trainers</span>
				<span>💷 <strong>£<?php echo esc_html( number_format( $price, 2 ) ); ?></strong></span>
			</div>
		</div>
	</section>

	<!-- Main 2-Column Content + Sticky Booking Form -->
	<section class="mc-section mc-section-surface" style="padding-top:40px;">
		<div class="mc-container mc-course-detail-grid">
			<!-- Left Column -->
			<div>
				<!-- 6 Key-Fact Tiles -->
				<div class="mc-facts-grid">
					<div class="mc-fact-card"><small>Duration</small><strong><?php echo esc_html( $duration ); ?></strong></div>
					<div class="mc-fact-card"><small>Study Method</small><strong>1-Day London Clinic + Dry Lab</strong></div>
					<div class="mc-fact-card"><small>Awarding Standards</small><strong>UKRLP 10029319 · Skills for Health</strong></div>
					<div class="mc-fact-card"><small>Assessment</small><strong>Dry Lab + Hospital Live Bloods</strong></div>
					<div class="mc-fact-card"><small>Tutor Support</small><strong>Daily NHS Phlebotomy Trainers</strong></div>
					<div class="mc-fact-card"><small>Clinic Location</small><strong>59A Greenford Ave, W7 1LL</strong></div>
				</div>

				<!-- Live Available Training Dates Pills (Connected directly to Admin Schedule & Holidays DB!) -->
				<?php if ( ! empty( $live_slots ) ) : ?>
					<div class="mc-dates-pills-card">
						<div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;">
							<div>
								<span class="mc-section-kicker" style="margin-bottom:2px;">Live London Clinic Schedule</span>
								<h2 style="font-size:21px;margin:0;">Available Training Dates in London (W7 1LL)</h2>
							</div>
							<span class="mc-live-pill">● Max 10 / Session</span>
						</div>
						<p style="font-size:13.5px;color:#64748B;margin:8px 0 0;">Click any date below to select it directly in the booking form and view its custom time slots:</p>

						<div class="mc-dates-pills-grid">
							<?php foreach ( $live_slots as $idx => $sl ) : ?>
								<button type="button" class="mc-date-pill-btn<?php echo 0 === $idx ? ' is-active' : ''; ?>" data-open-booking="1" data-prefer-inline="1" data-course-id="<?php echo esc_attr( (string) $cid ); ?>" data-date="<?php echo esc_attr( $sl['date'] ); ?>" data-slot-id="<?php echo esc_attr( (string) $sl['id'] ); ?>">
									<strong><?php echo esc_html( $sl['nice_date'] ); ?></strong>
									<span><?php echo esc_html( $sl['remaining'] . ' seats open' ); ?></span>
								</button>
							<?php endforeach; ?>
						</div>
					</div>
				<?php endif; ?>

				<!-- What You'll Learn -->
				<?php if ( ! empty( $highlights ) ) : ?>
					<div class="mc-info-box">
						<h2 style="font-size:22px;margin-bottom:14px;">What You’ll Learn</h2>
						<ul class="mc-guarantee-checks" style="margin:0;">
							<?php foreach ( $highlights as $hl ) : ?>
								<li><span class="mc-check-circle">✓</span><span><?php echo esc_html( $hl ); ?></span></li>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php endif; ?>

				<!-- Course Description -->
				<div class="mc-info-box">
					<h2 style="font-size:22px;margin-bottom:12px;">Course Overview</h2>
					<div style="color:#334155;font-size:15.5px;line-height:1.72;">
						<?php the_content(); ?>
					</div>
				</div>

				<!-- Side-by-Side Part Two Live Bloods & Venue Details -->
				<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:18px;margin-bottom:22px;">
					<?php if ( $part_two ) : ?>
						<div class="mc-info-box" style="margin-bottom:0;background:#EBF4FC;border-color:#D3E6F8;">
							<span class="mc-section-kicker">Clinical Placement</span>
							<h3 style="font-size:18px;margin-bottom:8px;color:#003087;">Part Two: Live Bloods Session &amp; Certificate of Competence</h3>
							<p style="font-size:14px;color:#1E293B;margin:0;"><?php echo nl2br( esc_html( $part_two ) ); ?></p>
						</div>
					<?php endif; ?>

					<div class="mc-info-box" style="margin-bottom:0;">
						<span class="mc-section-kicker">Training Centre</span>
						<h3 style="font-size:18px;margin-bottom:8px;color:#003087;">Venue Details</h3>
						<p style="font-size:14px;color:#334155;margin:0 0 12px;">
							<strong><?php echo esc_html( $s['clinic_name'] ); ?></strong><br>
							<?php echo esc_html( $s['address_line'] ); ?><br>
							<span style="color:#64748B;"><?php echo esc_html( $s['stations_note'] ); ?></span>
						</p>
						<a href="<?php echo esc_url( $s['tfl_url'] ); ?>" target="_blank" rel="noopener" class="mc-btn mc-btn-outline mc-btn-sm">Plan Journey on TfL &rarr;</a>
					</div>
				</div>

				<!-- Course FAQs -->
				<?php if ( ! empty( $faqs_lines ) ) : ?>
					<div class="mc-info-box">
						<h2 style="font-size:22px;margin-bottom:14px;">Course Frequently Asked Questions</h2>
						<div class="mc-faq-list" style="max-width:none;">
							<?php foreach ( $faqs_lines as $idx => $line ) : ?>
								<?php
								$parts = explode( '|', $line, 2 );
								if ( count( $parts ) < 2 ) {
									continue;
								}
								?>
								<div class="mc-faq-item<?php echo 0 === $idx ? ' is-open' : ''; ?>">
									<button type="button" class="mc-faq-q">
										<span><?php echo esc_html( trim( $parts[0] ) ); ?></span>
										<span>+</span>
									</button>
									<div class="mc-faq-a"><?php echo esc_html( trim( $parts[1] ) ); ?></div>
								</div>
							<?php endforeach; ?>
						</div>
					</div>
				<?php endif; ?>
			</div>

			<!-- Right Sticky Column: Pre-Selected Single Global Booking Form + Speak With Directorate Card -->
			<div class="mc-sticky-col" id="book-now">
				<?php
				get_template_part(
					'template-parts/booking-form',
					null,
					array(
						'course_id' => $cid,
						'context'   => 'course_page_' . get_post_field( 'post_name', $cid ),
						'title'     => 'Reserve Your Seat — £' . number_format( $price, 2 ),
						'subtitle'  => $short_title . ' · Click Select Date & Time.',
					)
				);
				?>

				<div class="mc-help-card">
					<h3 style="font-size:17px;margin-bottom:6px;">Speak With Maxis Directorate</h3>
					<p style="font-size:13.5px;color:#64748B;margin:0 0 14px;">Questions about Part 1 dates, Part 2 Live Bloods placement, or eligibility? Call <?php echo esc_html( $s['phone_primary'] ); ?> or WhatsApp us.</p>
					<div style="display:grid;gap:8px;">
						<a href="<?php echo esc_url( $wa_url ); ?>" target="_blank" rel="noopener" class="mc-btn mc-btn-wa mc-btn-block">💬 WhatsApp Clinic</a>
						<a href="tel:<?php echo esc_attr( $phone_href ); ?>" class="mc-btn mc-btn-dark mc-btn-block">📞 Call <?php echo esc_html( $s['phone_primary'] ); ?></a>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- Google Reviews Carousel on Course Page -->
	<section class="mc-section">
		<div class="mc-container">
			<div class="mc-section-head">
				<span class="mc-section-kicker">Verified Graduate Feedback</span>
				<h2>What Our Learners Say on Google</h2>
			</div>
			<div class="mc-greviews-slider-wrap">
				<div class="mc-greviews-layout">
					<div class="mc-greviews-summary">
						<span class="mc-greviews-thumb" aria-hidden="true">👍</span>
						<div style="padding-top:16px;">
							<strong style="display:block;font-size:17px;margin-bottom:6px;">Google Reviews</strong>
							<div style="color:#007F3B;font-size:18px;letter-spacing:2px;">★★★★★</div>
						</div>
						<?php $rev_summary = mc_get_reviews_summary(); ?>
						<div class="mc-greviews-metrics">
							<div><strong><?php echo esc_html( $rev_summary['rating'] ); ?></strong><span>Rating</span></div>
							<div><strong><?php echo esc_html( $rev_summary['count'] ); ?></strong><span>Reviews</span></div>
						</div>
						<div style="font-size:13px;font-weight:700;color:#334155;">
							<span style="color:#4285F4;font-weight:800;">G</span> Customer Reviews <span style="color:#007F3B;">✓</span>
						</div>
					</div>

					<div class="mc-greviews-track">
						<?php foreach ( array_slice( $testimonials, 0, 9 ) as $rev ) : ?>
							<?php
							$words    = preg_split( '/\s+/', trim( (string) $rev['name'] ) );
							$initials = strtoupper( substr( (string) ( $words[0] ?? 'M' ), 0, 1 ) . substr( (string) ( $words[1] ?? '' ), 0, 1 ) );
							?>
							<article class="mc-greview-card">
								<div>
									<div class="mc-greview-top">
										<span class="mc-stars">★★★★★</span>
										<span class="mc-verified-pill">✓ VERIFIED</span>
									</div>
									<p class="mc-greview-text"><?php echo esc_html( $rev['text'] ); ?></p>
								</div>
								<div class="mc-greview-foot">
									<div class="mc-greview-author">
										<span class="mc-avatar-circle"><?php echo esc_html( $initials ); ?></span>
										<div><strong><?php echo esc_html( $rev['name'] ); ?></strong><span><?php echo esc_html( $rev['role'] ); ?></span></div>
									</div>
									<span class="mc-g-badge" aria-hidden="true">G</span>
								</div>
							</article>
						<?php endforeach; ?>
					</div>
				</div>
				<div class="mc-carousel-controls">
					<button type="button" class="mc-carousel-btn mc-rev-prev" aria-label="Previous reviews">&lsaquo;</button>
					<div class="mc-carousel-dots"></div>
					<button type="button" class="mc-carousel-btn mc-rev-next" aria-label="Next reviews">&rsaquo;</button>
				</div>
			</div>
		</div>
	</section>

	<?php
endwhile;

get_footer();
