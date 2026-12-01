<?php
/**
 * Front Page Template — Maxis Healthcare (Clinical Blue #005EB8)
 *
 * Sections:
 *  1. Clean Editorial Hero (NO calendar in hero!) + 4-Stat Proof Bar (10,000+ | 99.6% | 20+ Yrs | 4.9 ★)
 *  2. Accredited & Recognised Across NHS & UK Healthcare Standards Since 2005
 *  3. Featured Career-Ready Phlebotomy Courses (Medical £187 & Non-Medical £227)
 *  4. Real Hospital & Clinic Outcomes + Main Client YouTube Video (74Z9CN90LTM)
 *  5. Phlebotomy Training London — Official Maxis Healthcare Overview (Signed by Kay Griffiths & Dr. S. A. Cheema)
 *  6. 100% Iron-Clad Satisfaction Guarantee (With Authentic Guarantee Certificate + UKRLP & Skills for Health Badges)
 *  7. Reserve Your Seat — Dedicated Live Booking Form (Click-to-Open Select Date & Time Picker)
 *  8. Watch Student Video Testimonials (All 6 Real Client YouTube Videos)
 *  9. Phlebotomy Clinic Images Gallery Preview (Dashboard-Managed + Full-Size Lightbox)
 * 10. What Our Phlebotomy Graduates Say — Google Reviews Carousel (Aligned Edge-to-Edge)
 *
 * @package MaxisClinic
 */

defined( 'ABSPATH' ) || exit;

get_header();

$s             = mc_get_settings();
$courses       = mc_get_courses_list();
$upcoming      = mc_get_upcoming_bookable_slots( 5 );
$testimonials  = mc_get_verified_testimonials();
$videos        = mc_get_clinic_videos();
$gallery_imgs  = mc_get_gallery_images();
$ukrlp_img     = file_exists( MC_DIR . '/assets/images/ukrlp-badge.png' ) ? MC_URI . '/assets/images/ukrlp-badge.png' : '';
$sfh_img       = file_exists( MC_DIR . '/assets/images/skills-for-health-badge.png' ) ? MC_URI . '/assets/images/skills-for-health-badge.png' : '';
$guar_cert_img = file_exists( MC_DIR . '/assets/images/guarantee-certificate.png' ) ? MC_URI . '/assets/images/guarantee-certificate.png' : '';
$courses_url   = get_post_type_archive_link( 'mc_course' ) ?: home_url( '/courses/' );
?>

<!-- 1. CLEAN EDITORIAL HERO (NO CALENDAR IN HERO) + 4-STAT BAR -->
<section class="mc-hero-editorial">
	<div class="mc-container">
		<div class="mc-hero-grid">
			<div>
				<div class="mc-hero-eyebrow">NHS Maxis Healthcare Training Phlebotomy — London (Est. 2005)</div>
				<h1>Become a Certified <span>Phlebotomist</span></h1>
				<p class="mc-hero-lead">
					“Even With ‘Zero’ Medical Experience, You Can Get Your Phlebotomy Certificate of Competence — We Have a <strong>99.6% Pass Rate</strong> and Our Courses Carry a <strong>100% Iron-Clad Satisfaction Guarantee</strong>.”
				</p>

				<div class="mc-hero-cta-row">
					<a href="#book-now" class="mc-btn mc-btn-primary mc-btn-lg" data-open-booking="1" data-prefer-inline="1">
						Reserve Your Seat &rarr;
					</a>
					<a href="#featured-courses" class="mc-btn mc-btn-outline mc-btn-lg">
						View Courses (£187 / £227)
					</a>
				</div>

				<div class="mc-hero-tags">
					<span>Quick Links:</span>
					<?php foreach ( $courses as $c ) : ?>
						<a href="<?php echo esc_url( $c['permalink'] ); ?>" class="mc-hero-tag-pill">
							<?php echo esc_html( $c['short_title'] ); ?> (<?php echo esc_html( $c['price_fmt'] ); ?>)
						</a>
					<?php endforeach; ?>
					<a href="<?php echo esc_url( mc_get_page_url( 'images-gallery' ) ); ?>" class="mc-hero-tag-pill">Images Gallery</a>
				</div>
			</div>

			<!-- Right Floating Certification Card -->
			<div class="mc-hero-card">
				<span class="mc-hero-card-kicker">NHS Practising Trainers · Est. 2005</span>
				<h2>Fast-Track Phlebotomy Certification</h2>
				<ul class="mc-hero-card-list">
					<li>Part 1: 1-Day Theory + Hands-On Dry Lab (London W7 1LL)</li>
					<li>Part 2: Supervised Live Bloods With Real Patients in NHS Settings</li>
					<li><?php echo esc_html( $s['ukrlp_number'] ); ?> &amp; Skills for Health NOS Accepted</li>
					<li>100% Iron-Clad Satisfaction Guarantee (+ £25 Travel)</li>
				</ul>
				<div class="mc-hero-card-stats">
					<div>
						<strong>99.6%</strong>
						<span>Verified Pass Rate</span>
					</div>
					<div>
						<strong>20+ Yrs</strong>
						<span>London Since 2005</span>
					</div>
				</div>
				<a href="#book-now" class="mc-btn mc-btn-primary mc-btn-block" data-open-booking="1" data-prefer-inline="1">
					Reserve Your Seat &rarr;
				</a>
			</div>
		</div>

		<!-- Client-Requested 4-Stat Proof Bar -->
		<div class="mc-stats-bar">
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
				<strong>4.9 ★</strong>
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
				<span class="mc-accred-dot" style="background:#005EB8;"></span>
				<div><strong>UKRLP</strong><span><?php echo esc_html( $s['ukrlp_number'] ); ?></span></div>
			</div>
			<div class="mc-accred-card">
				<span class="mc-accred-dot" style="background:#003087;"></span>
				<div><strong>Skills for Health</strong><span>National Standards</span></div>
			</div>
			<div class="mc-accred-card">
				<span class="mc-accred-dot" style="background:#007F3B;"></span>
				<div><strong>The CPD</strong><span>Certification Service</span></div>
			</div>
			<div class="mc-accred-card">
				<span class="mc-accred-dot" style="background:#005EB8;"></span>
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

<!-- 3. CHECK YOUR ELIGIBILITY + FEATURED CAREER-READY PHLEBOTOMY COURSES -->
<section class="mc-section mc-section-surface" id="featured-courses">
	<div class="mc-container">
		<!-- Instant Interactive Eligibility Checker (Upgraded From Classic Maxis Tool) -->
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
				<p>Delivered face-to-face at 59A Greenford Avenue, London W7 1LL — pick your pathway and reserve your seat online.</p>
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
							<span style="color:#005EB8;font-weight:600;">Max 10 / Session</span>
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

<!-- 4. REAL HOSPITAL & CLINIC OUTCOMES + MAIN FEATURED CLIENT YOUTUBE VIDEO -->
<section class="mc-section">
	<div class="mc-container">
		<div class="mc-spotlight-card">
			<div>
				<span class="mc-spotlight-pill">NHS Practitioner Faculty</span>
				<h2>Real Hospital &amp; Clinic Outcomes</h2>
				<p>
					Aside from NHS in-house training, Maxis Healthcare is the only organisation delivering true, hands-on phlebotomy instruction with real patients during live blood-drawing sessions within NHS settings.
				</p>
				<p>
					Our experienced NHS trainers support you from your very first day of mannequin dry lab training all the way to securing a role as a competent phlebotomist — including interview guidance for NHS roles.
				</p>
				<div class="mc-spotlight-stats">
					<div>
						<strong>99.6%</strong>
						<span>Verified Graduate Pass Rate</span>
					</div>
					<div>
						<strong>20+ Yrs</strong>
						<span>Training in London Since 2005</span>
					</div>
				</div>
			</div>

			<!-- Main Featured Client YouTube Video (Click-to-Play Facade) -->
			<div class="mc-yt-facade mc-yt-featured" data-yt-id="<?php echo esc_attr( $videos['featured']['id'] ); ?>" role="button" tabindex="0" aria-label="Play <?php echo esc_attr( $videos['featured']['title'] ); ?>">
				<img src="https://i.ytimg.com/vi/<?php echo esc_attr( $videos['featured']['id'] ); ?>/hqdefault.jpg" alt="<?php echo esc_attr( $videos['featured']['title'] ); ?>" loading="lazy">
				<div class="mc-yt-overlay">
					<span class="mc-video-top-pill">NHS TEACHERS &amp; COURSE OVERVIEW</span>
					<span class="mc-play-btn">▶</span>
					<div class="mc-video-caption">
						<strong>WATCH MAXIS TRAINING VIDEO</strong>
						<span>CLICK TO PLAY IN PAGE &rarr;</span>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- 5. PHLEBOTOMY TRAINING LONDON — AUTHENTIC MAXIS HEALTHCARE OVERVIEW -->
<section class="mc-section mc-section-surface" id="phlebotomy-london">
	<div class="mc-container">
		<div class="mc-editorial-card">
			<div class="mc-editorial-head">
				<span class="mc-section-kicker">West London Specialist Clinic</span>
				<h2>Phlebotomy Training London</h2>
				<p class="mc-editorial-lead">
					Maxis Healthcare has been providing Phlebotomy Training Courses in London for over seventeen years. Based in West London, we offer some of the highest-quality phlebotomy training available — supporting you from the beginning of your training all the way to securing a role as a competent phlebotomist, including guidance for future NHS interviews.
				</p>
			</div>

			<div class="mc-editorial-cols">
				<p>
					With Maxis Healthcare, you don’t need any previous medical qualifications or experience to become a skilled phlebotomist. Once you obtain the required documentation, you will gain hands-on experience in the workplace. Phlebotomy remains a highly sought-after role within the clinical field, and Maxis Healthcare is committed to helping you enter it with confidence.
				</p>
				<p>
					Our comprehensive Phlebotomy training courses cover the full range of competency skills set by the NHS. Our highly skilled and experienced tutors use interactive training methods to keep students engaged and involved — supporting every trainee with patience and dedication to confidently develop this valuable clinical skill.
				</p>
			</div>

			<div class="mc-pathway-boxes">
				<div class="mc-pathway-box">
					<span class="mc-fc-cat">Medical Background Pathway · £187</span>
					<h3>For Medical Background Students</h3>
					<p>
						Suitable for those with prior healthcare experience and knowledge — including Nurses, Paramedics, Doctors, Overseas Medical Graduates, Pharmacists, Laboratory Staff, Biomedical Scientists, and Medical Professionals from abroad outside the UK.
					</p>
					<?php if ( ! empty( $courses[0] ) ) : ?>
						<a href="<?php echo esc_url( $courses[0]['permalink'] ); ?>" class="mc-link-arrow">View Medical Background Course &rarr;</a>
					<?php endif; ?>
				</div>

				<div class="mc-pathway-box">
					<span class="mc-fc-cat">Zero Experience Pathway · £227</span>
					<h3>For Non-Medical Background Students</h3>
					<p>
						Specially designed for candidates with no prior medical experience. Runs over one full day covering theory, legal standards, infection control, health &amp; safety, and extensive hands-on mannequin practice — followed by Live Blood Sessions with real patients to earn your Certificate of Competence.
					</p>
					<?php if ( ! empty( $courses[1] ) ) : ?>
						<a href="<?php echo esc_url( $courses[1]['permalink'] ); ?>" class="mc-link-arrow">View Non-Medical Beginners Course &rarr;</a>
					<?php endif; ?>
				</div>
			</div>

			<div class="mc-editorial-foot">
				<div>
					<strong>Ready to start a new career and get certified?</strong>
					<div style="font-size:13.5px;color:#64748B;">Kay Griffiths (Principal) &amp; Dr. S. A. Cheema (Course Director) · <a href="<?php echo esc_url( mc_get_page_url( 'what-is-phlebotomy' ) ); ?>" style="font-weight:700;">Read: What is Phlebotomy &amp; Career Guide &rarr;</a></div>
				</div>
				<a href="<?php echo esc_url( mc_get_page_url( 'book-your-clinic-slot' ) ); ?>" class="mc-btn mc-btn-primary mc-btn-lg">
					Click Here To Book The Course &rarr;
				</a>
			</div>
		</div>
	</div>
</section>

<!-- 6. 100% IRON-CLAD SATISFACTION GUARANTEE (WITH AUTHENTIC CERTIFICATE IMAGE) -->
<section class="mc-section" id="guarantee">
	<div class="mc-container">
		<div class="mc-guarantee-box">
			<div>
				<span class="mc-spotlight-pill">An Industry First · 99.6% Pass Rate</span>
				<h2 style="font-size:clamp(26px,3vw,36px);margin-bottom:14px;">100% Iron-Clad Satisfaction Guarantee</h2>
				<p class="mc-guarantee-quote">
					“If, by 12PM noon on the 1st day of training, you believe you’ve made a mistake &amp; that you don’t belong here or are otherwise disappointed, FOR ANY REASON we’ll refund your fees in full — <strong>PLUS £25 in documented travel expenses.</strong>”
				</p>
				<p style="font-size:13.5px;color:#475569;font-weight:600;margin:0;">
					Kay Griffiths (Principal) &amp; Dr. Shahbaz A. Cheema (Course Director) · 59A Greenford Avenue, London W7 1LL
				</p>

				<ul class="mc-guarantee-checks">
					<li><span class="mc-check-circle">✓</span>Zero Financial Risk — Complete Peace of Mind</li>
					<li><span class="mc-check-circle">✓</span>Authentic Skills for Health NOS Certificate</li>
					<li><span class="mc-check-circle">✓</span>Direct Supervision by NHS Phlebotomy Trainers</li>
					<li><span class="mc-check-circle">✓</span>Flexible Clinic Date Rescheduling</li>
				</ul>

				<div style="display:flex;flex-wrap:wrap;gap:12px;align-items:center;">
					<a href="<?php echo esc_url( mc_get_page_url( 'book-your-clinic-slot' ) ); ?>" class="mc-btn mc-btn-primary mc-btn-lg">
						Reserve Your Seat Risk-Free &rarr;
					</a>
					<a href="<?php echo esc_url( mc_get_page_url( '100-guarantee' ) ); ?>" class="mc-btn mc-btn-outline mc-btn-sm">
						Read Full Written Guarantee
					</a>
					<div style="display:flex;gap:10px;align-items:center;">
						<?php if ( $ukrlp_img ) : ?>
							<img src="<?php echo esc_url( $ukrlp_img ); ?>" alt="UKRLP Reg. 10029319" style="height:44px;background:#fff;padding:4px 8px;border:1px solid #E2E8F0;border-radius:8px;">
						<?php endif; ?>
						<?php if ( $sfh_img ) : ?>
							<img src="<?php echo esc_url( $sfh_img ); ?>" alt="Skills for Health NOS" style="height:44px;background:#fff;padding:4px 8px;border:1px solid #E2E8F0;border-radius:8px;">
						<?php endif; ?>
					</div>
				</div>
			</div>

			<div class="mc-cert-wrap">
				<?php if ( $guar_cert_img ) : ?>
					<img src="<?php echo esc_url( $guar_cert_img ); ?>" alt="100% Iron-Clad Satisfaction Guarantee Certificate — Maxis Healthcare" class="mc-cert-img">
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>

<!-- 7. RESERVE YOUR SEAT — DEDICATED LIVE CLINIC BOOKING SECTION -->
<section class="mc-section mc-section-surface" id="book-now">
	<div class="mc-container">
		<div class="mc-booking-section-grid">
			<div>
				<span class="mc-section-kicker">Direct London Clinic Booking</span>
				<h2 style="font-size:clamp(26px,3vw,34px);margin-bottom:12px;">Reserve Your Seat</h2>
				<p style="color:#475569;margin-bottom:14px;">
					All training is taught face-to-face at our London clinic (59A Greenford Avenue, W7 1LL — 3–5 mins from Elizabeth Line Hanwell Station). Click <strong>Select Date &amp; Time</strong> in the form to choose an open slot and proceed securely via PayPal.
				</p>

				<h3 style="font-size:16px;color:#003087;margin:22px 0 8px;">Next Open Clinic Sessions</h3>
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
						'subtitle'  => 'Choose your course, click Select Date & Time, and hold your clinic seat.',
					)
				);
				?>
			</div>
		</div>
	</div>
</section>

<!-- 8. REAL VIDEO TESTIMONIALS (MANAGED IN WP ADMIN -> CLINIC BOOKINGS -> TESTIMONIALS) -->
<?php if ( ! empty( $videos['testimonials'] ) ) : ?>
<section class="mc-section" id="video-testimonials">
	<div class="mc-container">
		<div class="mc-section-head">
			<span class="mc-section-kicker">Real Student Stories on Video</span>
			<h2>Watch Our Phlebotomy Graduate Video Testimonials</h2>
			<p>Hear directly from Maxis Healthcare graduates about our London classroom training, NHS trainers, and live bloods sessions.</p>
		</div>

		<div class="mc-video-grid">
			<?php foreach ( $videos['testimonials'] as $vid ) : ?>
				<div class="mc-yt-card">
					<div class="mc-yt-facade" data-yt-id="<?php echo esc_attr( $vid['id'] ); ?>" role="button" tabindex="0" aria-label="Play <?php echo esc_attr( $vid['title'] ); ?>">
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

<!-- 9. PHLEBOTOMY IMAGES GALLERY PREVIEW (DASHBOARD-MANAGED + LIGHTBOX) -->
<?php if ( ! empty( $gallery_imgs ) ) : ?>
<section class="mc-section mc-section-surface" id="clinic-gallery">
	<div class="mc-container">
		<div class="mc-section-head-split">
			<div>
				<span class="mc-section-kicker">Inside Our West London Clinic</span>
				<h2>Phlebotomy Images Gallery</h2>
				<p>Click any photo to view full size in Lightbox.</p>
			</div>
			<a href="<?php echo esc_url( mc_get_page_url( 'images-gallery' ) ); ?>" class="mc-btn mc-btn-outline">View Full Gallery &rarr;</a>
		</div>

		<div class="mc-gallery-grid">
			<?php foreach ( array_slice( $gallery_imgs, 0, 8 ) as $idx => $img ) : ?>
				<button type="button" class="mc-gallery-item" data-lightbox-index="<?php echo esc_attr( (string) $idx ); ?>" data-lightbox-src="<?php echo esc_url( $img['full'] ); ?>" data-lightbox-caption="<?php echo esc_attr( $img['caption'] ); ?>">
					<img src="<?php echo esc_url( $img['thumb'] ); ?>" alt="<?php echo esc_attr( $img['caption'] ); ?>" loading="lazy">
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

<!-- 10. VERIFIED GRADUATE TESTIMONIALS — GOOGLE REVIEWS CAROUSEL (FIXED ALIGNMENT) -->
<section class="mc-section" id="reviews">
	<div class="mc-container">
		<div class="mc-section-head">
			<span class="mc-section-kicker">Verified Graduate Testimonials</span>
			<h2>What Our Phlebotomy Graduates Say</h2>
			<p>Real feedback from nurses, doctors, career changers, and newly certified NHS phlebotomists trained in London.</p>
		</div>

		<?php $rev_summary = mc_get_reviews_summary(); ?>
		<div class="mc-greviews-slider-wrap">
			<div class="mc-greviews-layout">
				<!-- Left Google Reviews Summary Card (Matched Height) -->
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

				<!-- Right 3-Card Reviews Track -->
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

			<!-- Centered Controls Below Full Aligned Row -->
			<div class="mc-carousel-controls">
				<button type="button" class="mc-carousel-btn mc-rev-prev" aria-label="Previous reviews">&lsaquo;</button>
				<div class="mc-carousel-dots"></div>
				<button type="button" class="mc-carousel-btn mc-rev-next" aria-label="Next reviews">&rsaquo;</button>
			</div>
		</div>
	</div>
</section>

<?php get_footer(); ?>
