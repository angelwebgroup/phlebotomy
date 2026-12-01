<?php
/**
 * Front Page Template — Dark-Contrast High-Impact Clinical Revamp (v2.0.0)
 *
 * Implements all Website Revamp Scope Document updates:
 *  - Rich darker contrast hero blending naturally with Maxis green/navy logo + #0C8870 blue
 *  - BOTH Primary Training Video AND Second Video Review positioned right at the start (Hero)
 *  - Darker cinema-grade tone on all videos & images
 *  - Consolidated Video Gallery & Images Gallery (with Lightbox) integrated directly on Homepage
 *  - Streamlined Booking Form (unnecessary fields removed) + Clear high-converting CTAs throughout
 *
 * @package MaxisClinic
 */

defined( 'ABSPATH' ) || exit;

get_header();

$s             = mc_get_settings();
$courses       = mc_get_courses_list();
$upcoming      = mc_get_upcoming_bookable_slots( 5 );
$testimonials  = mc_get_verified_testimonials( true );
$rev_summary   = mc_get_reviews_summary();
$videos        = mc_get_clinic_videos( true );
$gallery_imgs  = mc_get_gallery_images();
$ukrlp_img     = file_exists( MC_DIR . '/assets/images/ukrlp-badge.png' ) ? MC_URI . '/assets/images/ukrlp-badge.png' : '';
$sfh_img       = file_exists( MC_DIR . '/assets/images/skills-for-health-badge.png' ) ? MC_URI . '/assets/images/skills-for-health-badge.png' : '';
$guar_cert_img = file_exists( MC_DIR . '/assets/images/guarantee-certificate.png' ) ? MC_URI . '/assets/images/guarantee-certificate.png' : '';
$courses_url   = get_post_type_archive_link( 'mc_course' ) ?: home_url( '/courses/' );
$book_url      = mc_get_page_url( 'book-your-clinic-slot' );

// Top hero dual videos: Primary Training Video + Second Video Review right at the start!
$hero_video_1  = $videos['featured'] ?? array( 'id' => '74Z9CN90LTM', 'title' => 'Maxis Healthcare — In-Clinic Phlebotomy Training' );
$all_vid_revs  = $videos['testimonials'] ?? array();
$hero_video_2  = ! empty( $all_vid_revs[0] ) ? $all_vid_revs[0] : array( 'id' => '_XHRNhtFCQk', 'title' => 'David — Nurse at Royal London Hospital', 'subtitle' => 'Verified Graduate Video Review' );
$more_vid_revs = count( $all_vid_revs ) > 1 ? array_slice( $all_vid_revs, 1 ) : $all_vid_revs;
?>

<!-- 1. DARK HIGH-CONTRAST HERO WITH PRIMARY TRAINING VIDEO + SECOND VIDEO REVIEW RIGHT AT TOP -->
<section class="mc-dark-hero mc-home-hero">
	<div class="mc-container">
		<div class="mc-hero-grid" style="align-items:center;">
			<!-- Left Value Proposition -->
			<div>
				<span class="mc-pill-emerald">NHS-ACCEPTED LONDON PHLEBOTOMY TRAINING · EST. 2005</span>
				<h1 style="font-size:clamp(36px,4.5vw,54px);margin:16px 0 18px;line-height:1.08;">
					Become a Certified <span>Phlebotomist</span>
				</h1>
				<p style="font-size:17px;color:#CBD5E1;max-width:560px;margin:0 0 22px;line-height:1.68;">
					“Even With ‘Zero’ Medical Experience, You Can Get Your Phlebotomy Certificate of Competence — We Have a <strong style="color:#FFFFFF;">99.6% Pass Rate</strong> and Our Courses Carry a <strong style="color:#FFFFFF;">100% Iron-Clad Satisfaction Guarantee</strong>.”
				</p>

				<ul class="mc-dark-hero-checks">
					<li>Part 1: 1-Day Intensive Theory + Hands-On Dry Lab (West London W7 1LL)</li>
					<li>Part 2: Supervised Live Bloods With Real Patients in NHS Settings</li>
					<li><?php echo esc_html( $s['ukrlp_number'] ); ?> &amp; Skills for Health NOS Accepted</li>
					<li>100% Written Satisfaction Guarantee (Full Refund + £25 Travel)</li>
				</ul>

				<div class="mc-hero-cta-row" style="margin-top:26px;">
					<a href="<?php echo esc_url( $book_url ); ?>" class="mc-btn mc-btn-primary mc-btn-lg">
						Reserve Your Seat &rarr;
					</a>
					<a href="#featured-courses" class="mc-btn mc-btn-dark-outline mc-btn-lg">
						View Courses (£187 / £227)
					</a>
				</div>

				<div style="display:flex;flex-wrap:wrap;gap:10px;align-items:center;margin-top:16px;">
					<a href="<?php echo esc_url( mc_get_page_url( 'fake-trainer' ) ); ?>" class="mc-hero-warn-link">⚠ Security Notice: Beware of Fake Trainers &rarr;</a>
				</div>
			</div>

			<!-- Right Column: Primary Training Video + Second Video Review Right at Top! -->
			<div class="mc-hero-video-stack">
				<!-- Video 1: Primary Phlebotomy Training Video -->
				<div class="mc-yt-facade mc-media-dark-grade mc-hero-vid-primary" data-yt-id="<?php echo esc_attr( $hero_video_1['id'] ); ?>" role="button" tabindex="0" aria-label="Play <?php echo esc_attr( $hero_video_1['title'] ); ?>">
					<img src="https://i.ytimg.com/vi/<?php echo esc_attr( $hero_video_1['id'] ); ?>/hqdefault.jpg" alt="<?php echo esc_attr( $hero_video_1['title'] ); ?>">
					<div class="mc-yt-overlay">
						<span class="mc-video-top-pill">▶ WATCH NHS TRAINING &amp; COURSE OVERVIEW</span>
						<span class="mc-play-btn">▶</span>
						<div class="mc-video-caption">
							<strong><?php echo esc_html( $hero_video_1['title'] ); ?></strong>
							<span>PLAY PRIMARY TRAINING VIDEO &rarr;</span>
						</div>
					</div>
				</div>

				<!-- Video 2: Second Video Review Positioned Right at Start/Top -->
				<div class="mc-hero-vid-second-card">
					<div class="mc-yt-facade mc-media-dark-grade mc-hero-vid-thumb" data-yt-id="<?php echo esc_attr( $hero_video_2['id'] ); ?>" role="button" tabindex="0" aria-label="Play <?php echo esc_attr( $hero_video_2['title'] ); ?>">
						<img src="https://i.ytimg.com/vi/<?php echo esc_attr( $hero_video_2['id'] ); ?>/hqdefault.jpg" alt="<?php echo esc_attr( $hero_video_2['title'] ); ?>">
						<div class="mc-yt-overlay mc-yt-overlay-sm">
							<span class="mc-play-btn mc-play-btn-xs">▶</span>
						</div>
					</div>
					<div class="mc-hero-vid-second-meta">
						<span class="mc-pill-emerald" style="font-size:10px;padding:3px 9px;margin-bottom:6px;">★ TOP GRADUATE VIDEO REVIEW</span>
						<strong><?php echo esc_html( $hero_video_2['title'] ); ?></strong>
						<span><?php echo esc_html( $hero_video_2['subtitle'] ?? 'Verified NHS Graduate Story · Click to Play' ); ?></span>
					</div>
				</div>
			</div>
		</div>

		<!-- High-Contrast 4-Stat Proof Bar -->
		<div class="mc-stats-bar mc-stats-bar-dark">
			<div class="mc-stat-cell">
				<strong>10,000+</strong>
				<span>Enrolled Students</span>
			</div>
			<div class="mc-stat-cell">
				<strong>99.6%</strong>
				<span>Verified Pass Rate</span>
			</div>
			<div class="mc-stat-cell">
				<strong>20+ Yrs</strong>
				<span>London Training Since 2005</span>
			</div>
			<div class="mc-stat-cell">
				<strong><?php echo esc_html( $rev_summary['rating'] ); ?> ★</strong>
				<span>Student Satisfaction Rating</span>
			</div>
		</div>
	</div>
</section>

<!-- 2. ACCREDITED & RECOGNISED STRIP -->
<section class="mc-accredited-section">
	<div class="mc-container">
		<h2>Accredited &amp; Recognised Across <span>NHS &amp; UK Healthcare</span><br>Standards Since 2005</h2>
		<div class="mc-accred-grid">
			<div class="mc-accred-card">
				<span class="mc-accred-dot" style="background:#0C8870;"></span>
				<div><strong>UKRLP</strong><span><?php echo esc_html( $s['ukrlp_number'] ); ?></span></div>
			</div>
			<div class="mc-accred-card">
				<span class="mc-accred-dot" style="background:#007F3B;"></span>
				<div><strong>Skills for Health</strong><span>National Standards</span></div>
			</div>
			<div class="mc-accred-card">
				<span class="mc-accred-dot" style="background:#064E40;"></span>
				<div><strong>The CPD</strong><span>Certification Service</span></div>
			</div>
			<div class="mc-accred-card">
				<span class="mc-accred-dot" style="background:#0C8870;"></span>
				<div><strong>Live Bloods</strong><span>NHS Real Patients</span></div>
			</div>
			<div class="mc-accred-card">
				<span class="mc-accred-dot" style="background:#007F3B;"></span>
				<div><strong>99.6% Pass Rate</strong><span>Verified Outcomes</span></div>
			</div>
			<div class="mc-accred-card">
				<span class="mc-accred-dot" style="background:#0F172A;"></span>
				<div><strong>Est. 2005</strong><span>West London W7 1LL</span></div>
			</div>
		</div>
	</div>
</section>

<!-- 3. ELIGIBILITY CHECKER + FEATURED CAREER-READY PHLEBOTOMY COURSES -->
<section class="mc-section mc-section-surface" id="featured-courses">
	<div class="mc-container">
		<div class="mc-elig-card">
			<div class="mc-elig-head">
				<div>
					<span class="mc-section-kicker" style="margin-bottom:2px;">Instant Course Matcher</span>
					<h3 style="font-size:20px;margin:0;">Check Your Eligibility in 5 Seconds</h3>
				</div>
				<form class="mc-elig-form" data-med-id="<?php echo esc_attr( (string) ( $courses[0]['id'] ?? 0 ) ); ?>" data-nonmed-id="<?php echo esc_attr( (string) ( $courses[1]['id'] ?? 0 ) ); ?>">
					<label class="screen-reader-text" for="mc-elig-home">Select Your Background</label>
					<select id="mc-elig-home" class="mc-elig-select">
						<option value="">Select your current qualification / background...</option>
						<option value="medical">Doctor / Junior Doctor / Overseas Medical Graduate</option>
						<option value="medical">Registered Nurse / Midwife / Dental Nurse</option>
						<option value="medical">Paramedic / Ambulance Practitioner</option>
						<option value="medical">Healthcare Assistant (HCA) / GP Surgery Staff</option>
						<option value="medical">Pharmacist / Biomedical Scientist / Lab Technician</option>
						<option value="nonmedical">Complete Beginner (Zero Medical Experience)</option>
						<option value="nonmedical">Career Changer / Sports / Gym / Non-Medical</option>
					</select>
					<button type="submit" class="mc-btn mc-btn-primary mc-btn-sm">Check Eligibility &rarr;</button>
				</form>
			</div>
			<div class="mc-elig-result" hidden></div>
		</div>

		<div class="mc-section-head-split">
			<div>
				<span class="mc-section-kicker">In-Clinic London Training</span>
				<h2>Featured Career-Ready Phlebotomy Courses</h2>
				<p>Delivered face-to-face at 59A Greenford Avenue, London W7 1LL — choose your pathway and reserve your seat online.</p>
			</div>
			<a href="<?php echo esc_url( $courses_url ); ?>" class="mc-btn mc-btn-primary">View All Courses &rarr;</a>
		</div>

		<div class="mc-featured-courses-grid">
			<?php foreach ( $courses as $idx => $c ) : ?>
				<article class="mc-fc-card">
					<div class="mc-fc-cover<?php echo 1 === $idx ? ' is-teal' : ''; ?>">
						<div class="mc-fc-cover-top">
							<span class="mc-bestseller-badge">BESTSELLER</span>
							<span class="mc-london-pill">WEST LONDON W7 1LL</span>
						</div>
						<h3><?php echo esc_html( $c['title'] ); ?></h3>
						<div class="mc-fc-cover-foot">
							<span>NHS-Accepted Certificate of Competence</span>
							<strong>Maxis Healthcare</strong>
						</div>
					</div>

					<div class="mc-fc-body">
						<div class="mc-fc-meta-row">
							<span class="mc-fc-cat"><?php echo esc_html( $c['badge'] ?: 'PHLEBOTOMY TRAINING' ); ?></span>
							<span class="mc-fc-dur">🕒 1 Full Day + Live Bloods</span>
						</div>

						<h4><a href="<?php echo esc_url( $c['permalink'] ); ?>"><?php echo esc_html( $c['short_title'] ); ?></a></h4>
						<p class="mc-fc-excerpt"><?php echo esc_html( $c['excerpt'] ); ?></p>

						<div class="mc-fc-rating-row">
							<div><strong style="color:#0F172A;">5.0</strong> <span class="mc-stars">★★★★★</span> <span style="color:#64748B;">(Verified Graduates)</span></div>
							<span style="color:#007F3B;font-weight:700;">Max 10 / Session</span>
						</div>

						<div class="mc-fc-footer">
							<div class="mc-fc-price">
								£<?php echo esc_html( number_format( (float) $c['price'], 2 ) ); ?>
								<small>Part One Clinic Fee · Pay via PayPal</small>
							</div>
							<div style="display:flex;gap:8px;">
								<a href="<?php echo esc_url( $c['permalink'] ); ?>" class="mc-btn mc-btn-ghost mc-btn-sm">Details</a>
								<button type="button" class="mc-btn mc-btn-primary mc-btn-sm" data-open-booking="1" data-prefer-inline="1" data-course-id="<?php echo esc_attr( (string) $c['id'] ); ?>">
									Reserve Your Seat &rarr;
								</button>
							</div>
						</div>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- 4. CONSOLIDATED DARK-CONTRAST VIDEO GALLERY SECTION (Moved to Homepage) -->
<?php if ( ! empty( $more_vid_revs ) ) : ?>
<section class="mc-section mc-section-dark" id="video-testimonials">
	<div class="mc-container">
		<div class="mc-section-head-split">
			<div>
				<span class="mc-section-kicker mc-kicker-light">Consolidated Video Gallery · Real Graduate Proof</span>
				<h2 style="color:#FFFFFF;">Watch More Phlebotomy Graduate Stories</h2>
				<p style="color:#94A3B8;">Hear directly from nurses, doctors, and beginners who qualified at our West London clinic.</p>
			</div>
			<a href="<?php echo esc_url( mc_get_page_url( 'testimonials' ) ); ?>" class="mc-btn mc-btn-dark-outline">View All Testimonials &rarr;</a>
		</div>

		<div class="mc-video-grid">
			<?php foreach ( $more_vid_revs as $vid ) : ?>
				<div class="mc-yt-card mc-yt-card-dark">
					<div class="mc-yt-facade mc-media-dark-grade" data-yt-id="<?php echo esc_attr( $vid['id'] ); ?>" role="button" tabindex="0" aria-label="Play <?php echo esc_attr( $vid['title'] ); ?>">
						<img src="https://i.ytimg.com/vi/<?php echo esc_attr( $vid['id'] ); ?>/hqdefault.jpg" alt="<?php echo esc_attr( $vid['title'] ); ?>" loading="lazy">
						<div class="mc-yt-overlay mc-yt-overlay-sm">
							<span class="mc-play-btn mc-play-btn-sm">▶</span>
						</div>
					</div>
					<div class="mc-yt-card-body">
						<strong><?php echo esc_html( $vid['title'] ); ?></strong>
						<span><?php echo esc_html( $vid['subtitle'] ?? 'Maxis Healthcare · Verified Graduate Video' ); ?></span>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php endif; ?>

<!-- 5. PHLEBOTOMY TRAINING LONDON — AUTHENTIC MAXIS OVERVIEW -->
<section class="mc-section mc-section-surface" id="phlebotomy-london">
	<div class="mc-container">
		<div class="mc-editorial-card">
			<div class="mc-editorial-head">
				<span class="mc-section-kicker">West London Specialist Clinic · Est. 2005</span>
				<h2>Phlebotomy Training London</h2>
				<p class="mc-editorial-lead">
					Aside from NHS in-house training, Maxis Healthcare is the only organisation delivering true, hands-on phlebotomy instruction with real patients during live blood-drawing sessions within NHS settings — supporting you from day one through NHS interview preparation.
				</p>
			</div>

			<div class="mc-pathway-boxes">
				<div class="mc-pathway-box">
					<span class="mc-fc-cat">Medical Background Pathway · £187</span>
					<h3>For Medical Background Students</h3>
					<p>
						Suitable for Nurses, Paramedics, Doctors, Overseas Medical Graduates, Pharmacists, Laboratory Staff, Biomedical Scientists, and Healthcare Professionals seeking fast-track UK venepuncture certification.
					</p>
					<?php if ( ! empty( $courses[0] ) ) : ?>
						<a href="<?php echo esc_url( $courses[0]['permalink'] ); ?>" class="mc-link-arrow">Explore Medical Background Course &rarr;</a>
					<?php endif; ?>
				</div>

				<div class="mc-pathway-box">
					<span class="mc-fc-cat">Zero Experience Pathway · £227</span>
					<h3>For Non-Medical Background Students</h3>
					<p>
						Specially designed for complete beginners with zero prior medical experience. Covers NHS theory, infection control, health &amp; safety, and extensive mannequin practice — followed by supervised Live Bloods with real patients.
					</p>
					<?php if ( ! empty( $courses[1] ) ) : ?>
						<a href="<?php echo esc_url( $courses[1]['permalink'] ); ?>" class="mc-link-arrow">Explore Non-Medical Beginners Course &rarr;</a>
					<?php endif; ?>
				</div>
			</div>

			<div class="mc-editorial-foot">
				<div>
					<strong>Ready to start a new career and get certified?</strong>
					<div style="font-size:13.5px;color:#64748B;">Kay Griffiths (Principal) &amp; Dr. S. A. Cheema (Course Director) · <a href="<?php echo esc_url( mc_get_page_url( 'phlebotomy-blog' ) ); ?>" style="font-weight:700;">Read Our Phlebotomy Career Guides &rarr;</a></div>
				</div>
				<a href="<?php echo esc_url( $book_url ); ?>" class="mc-btn mc-btn-primary mc-btn-lg">
					Book Your Clinic Slot &rarr;
				</a>
			</div>
		</div>
	</div>
</section>

<!-- 6. DARK-CONTRAST 100% IRON-CLAD SATISFACTION GUARANTEE -->
<section class="mc-section mc-section-dark" id="guarantee">
	<div class="mc-container">
		<div class="mc-guarantee-box mc-guarantee-box-dark">
			<div>
				<span class="mc-pill-emerald" style="margin-bottom:14px;">AN INDUSTRY FIRST · 99.6% PASS RATE</span>
				<h2 style="font-size:clamp(26px,3vw,36px);margin-bottom:14px;color:#FFFFFF;">100% Iron-Clad Satisfaction Guarantee</h2>
				<p class="mc-guarantee-quote" style="color:#E2E8F0;">
					“If, by 12PM noon on the 1st day of training, you believe you’ve made a mistake &amp; that you don’t belong here or are otherwise disappointed, FOR ANY REASON we’ll refund your fees in full — <strong style="color:#FFFFFF;">PLUS £25 in documented travel expenses.</strong>”
				</p>
				<p style="font-size:13.5px;color:#94A3B8;font-weight:600;margin:0 0 18px;">
					Kay Griffiths (Principal) &amp; Dr. Shahbaz A. Cheema (Course Director) · 59A Greenford Avenue, London W7 1LL
				</p>

				<div style="display:flex;flex-wrap:wrap;gap:12px;align-items:center;">
					<a href="<?php echo esc_url( $book_url ); ?>" class="mc-btn mc-btn-primary mc-btn-lg">
						Reserve Risk-Free Today &rarr;
					</a>
					<a href="<?php echo esc_url( mc_get_page_url( 'hundred-percent-guarantee' ) ); ?>" class="mc-btn mc-btn-dark-outline mc-btn-sm">
						Read Full Written Guarantee
					</a>
					<div style="display:flex;gap:8px;align-items:center;">
						<?php if ( $ukrlp_img ) : ?>
							<img src="<?php echo esc_url( $ukrlp_img ); ?>" alt="UKRLP 10029319" style="height:42px;background:#fff;padding:4px 8px;border-radius:8px;">
						<?php endif; ?>
						<?php if ( $sfh_img ) : ?>
							<img src="<?php echo esc_url( $sfh_img ); ?>" alt="Skills for Health NOS" style="height:42px;background:#fff;padding:4px 8px;border-radius:8px;">
						<?php endif; ?>
					</div>
				</div>
			</div>

			<div class="mc-cert-wrap">
				<?php if ( $guar_cert_img ) : ?>
					<img src="<?php echo esc_url( $guar_cert_img ); ?>" alt="100% Iron-Clad Satisfaction Guarantee Certificate" class="mc-cert-img">
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>

<!-- 7. RESERVE YOUR SEAT — STREAMLINED LIVE CLINIC BOOKING SECTION -->
<section class="mc-section mc-section-surface" id="book-now">
	<div class="mc-container">
		<div class="mc-booking-section-grid">
			<div>
				<span class="mc-section-kicker">Direct London Clinic Booking</span>
				<h2 style="font-size:clamp(26px,3vw,34px);margin-bottom:12px;">Reserve Your Seat</h2>
				<p style="color:#475569;margin-bottom:14px;">
					Train face-to-face at <strong>59A Greenford Avenue, London W7 1LL</strong> (3–5 mins walk from Hanwell Station, Elizabeth Line). Pick an open clinic session below or click <strong>Select Date &amp; Time</strong> in the form.
				</p>

				<h3 style="font-size:16px;color:#064E40;margin:22px 0 8px;">Next Open Clinic Sessions</h3>
				<?php if ( ! empty( $upcoming ) ) : ?>
					<div class="mc-upcoming-list">
						<?php foreach ( $upcoming as $slot ) : ?>
							<div class="mc-upcoming-item">
								<div class="mc-date-badge">
									<span><?php echo esc_html( $slot['day_name'] ); ?></span>
									<strong><?php echo esc_html( $slot['day_num'] ); ?></strong>
									<span><?php echo esc_html( $slot['month_name'] ); ?></span>
								</div>
								<div style="flex:1;min-width:0;">
									<strong style="display:block;font-size:14.5px;"><?php echo esc_html( $slot['nice_date'] ); ?></strong>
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

			<div>
				<?php
				get_template_part(
					'template-parts/booking-form',
					null,
					array(
						'course_id' => 0,
						'context'   => 'home_booking_section',
						'title'     => 'Reserve Your Seat',
						'subtitle'  => 'Choose course, click Select Date & Time, and proceed via PayPal.',
					)
				);
				?>
			</div>
		</div>
	</div>
</section>

<!-- 8. CONSOLIDATED DARK-GRADED IMAGES GALLERY (Moved to Homepage + Full-Size Lightbox) -->
<?php if ( ! empty( $gallery_imgs ) ) : ?>
<section class="mc-section mc-section-dark" id="clinic-gallery">
	<div class="mc-container">
		<div class="mc-section-head">
			<span class="mc-section-kicker mc-kicker-light">Inside Our West London Clinic</span>
			<h2 style="color:#FFFFFF;">Phlebotomy Training Images Gallery</h2>
			<p style="color:#94A3B8;">Real classroom &amp; hands-on dry lab sessions — click any image to expand full size in Lightbox.</p>
		</div>

		<div class="mc-gallery-grid">
			<?php foreach ( $gallery_imgs as $idx => $img ) : ?>
				<button type="button" class="mc-gallery-item mc-media-dark-grade" data-lightbox-index="<?php echo esc_attr( (string) $idx ); ?>" data-lightbox-src="<?php echo esc_url( $img['full'] ); ?>" data-lightbox-caption="<?php echo esc_attr( $img['caption'] ); ?>">
					<img src="<?php echo esc_url( $img['thumb'] ); ?>" alt="<?php echo esc_attr( $img['caption'] ?: 'Maxis Healthcare Phlebotomy Training' ); ?>" loading="lazy">
					<span class="mc-gallery-zoom" aria-hidden="true">⤢</span>
					<?php if ( ! empty( $img['caption'] ) ) : ?>
						<span class="mc-gallery-cap"><?php echo esc_html( $img['caption'] ); ?></span>
					<?php endif; ?>
				</button>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php endif; ?>

<!-- 9. VERIFIED GRADUATE TESTIMONIALS — GOOGLE REVIEWS CAROUSEL -->
<section class="mc-section" id="reviews">
	<div class="mc-container">
		<div class="mc-section-head">
			<span class="mc-section-kicker">Verified Graduate Testimonials</span>
			<h2>What Our Phlebotomy Graduates Say</h2>
			<p>Real feedback from nurses, doctors, career changers, and newly certified NHS phlebotomists trained in London.</p>
		</div>

		<div class="mc-greviews-slider-wrap">
			<div class="mc-greviews-layout">
				<div class="mc-greviews-summary">
					<span class="mc-greviews-thumb" aria-hidden="true">👍</span>
					<div style="padding-top:16px;">
						<strong style="display:block;font-size:17px;margin-bottom:6px;">Google Reviews</strong>
						<div style="color:#007F3B;font-size:18px;letter-spacing:2px;">★★★★★</div>
					</div>
					<div class="mc-greviews-metrics">
						<div><strong><?php echo esc_html( $rev_summary['rating'] ); ?></strong><span>Rating</span></div>
						<div><strong><?php echo esc_html( $rev_summary['count'] ); ?></strong><span>Reviews</span></div>
					</div>
					<div style="font-size:13px;font-weight:700;color:#334155;">
						<span style="color:#4285F4;font-weight:800;font-size:16px;">G</span> Customer Reviews <span style="color:#007F3B;">✓</span>
					</div>
				</div>

				<div class="mc-greviews-track">
					<?php foreach ( $testimonials as $rev ) : ?>
						<?php
						$words    = preg_split( '/\s+/', trim( (string) $rev['name'] ) );
						$initials = strtoupper( substr( (string) ( $words[0] ?? 'M' ), 0, 1 ) . substr( (string) ( $words[1] ?? '' ), 0, 1 ) );
						$stars    = str_repeat( '★', max( 1, min( 5, (int) ( $rev['rating'] ?? 5 ) ) ) );
						?>
						<article class="mc-greview-card">
							<div>
								<div class="mc-greview-top">
									<span class="mc-stars"><?php echo esc_html( $stars ); ?></span>
									<span class="mc-verified-pill">✓ VERIFIED</span>
								</div>
								<p class="mc-greview-text"><?php echo esc_html( $rev['text'] ); ?></p>
							</div>
							<div class="mc-greview-foot">
								<div class="mc-greview-author">
									<span class="mc-avatar-circle"><?php echo esc_html( $initials ); ?></span>
									<div>
										<strong><?php echo esc_html( $rev['name'] ); ?></strong>
										<span><?php echo esc_html( $rev['role'] ); ?></span>
									</div>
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

<?php get_footer(); ?>
