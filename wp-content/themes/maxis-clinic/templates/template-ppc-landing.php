<?php
/**
 * Template Name: PPC Landing Page (Full 9-Section Google Ads Funnel)
 *
 * Slug: /phlebotomy-training-course/ (noindex, nofollow via mc_ppc_noindex_meta)
 * Implements every section of the PPC Landing Page Specification Document:
 *  - Minimalist distraction-free sticky header (no nav exit links)
 *  - Section 1: High-Contrast Hero + Quick Seat Availability & Brochure Lead Form
 *  - Section 2: Trust & Accreditation Strip
 *  - Section 3: Why Train With Phlebotomy.org.uk? (4-Column Icon Grid)
 *  - Section 4: Upcoming UK Course Dates & Venues (Filterable Live Booking Table)
 *  - Section 5: Complete Phlebotomy Course Curriculum (6-Module Accordion)
 *  - Section 6: Who Should Enrol & Where Can You Work (2-Column Split)
 *  - Section 7: What Our UK Graduates Say (3-Column Verified Reviews)
 *  - Section 8: 5 High-Intent Buyer Objection FAQs (Accordion)
 *  - Section 9: Final CTA Banner + Minimalist Compliance Footer
 *
 * @package MaxisClinic
 */

defined( 'ABSPATH' ) || exit;

get_header();

$s            = mc_get_settings();
$courses      = mc_get_courses_list();
$live_slots   = mc_get_upcoming_bookable_slots( 10 );
$testimonials = array_slice( mc_get_verified_testimonials( true ), 0, 3 );
$rev_summary  = mc_get_reviews_summary();
$med_course   = $courses[0] ?? null;
$nonmed       = $courses[1] ?? null;
$phone_href   = preg_replace( '/\s+/', '', (string) $s['phone_primary'] );
?>

<!-- SECTION 1: HERO (ABOVE THE FOLD — DARK HIGH-CONTRAST 2-COLUMN SPLIT) -->
<section class="mc-dark-hero mc-ppc-hero" id="ppc-top">
	<div class="mc-container mc-hero-grid" style="align-items:start;">
		<div>
			<span class="mc-pill-emerald">CPD &amp; Nationally Recognised UK Training | No Prior Medical Experience Required</span>
			<h1 style="font-size:clamp(32px,4.2vw,48px);margin:14px 0 16px;">
				Accredited Phlebotomy Training Course in the UK – <span>Get Certified in Just 1–2 Days</span>
			</h1>
			<p style="font-size:16.5px;color:#CBD5E1;margin:0 0 22px;max-width:580px;">
				Master practical venepuncture skills with hands-on clinical training led by experienced NHS &amp; healthcare professionals. Fast-track your career into NHS hospitals, GP surgeries, and private clinics.
			</p>

			<ul class="mc-dark-hero-checks">
				<li>Hands-on practical training with realistic anatomical training arms &amp; supervised live bloods</li>
				<li>Nationally recognised &amp; Skills for Health / CPD-aligned Phlebotomy Certificate</li>
				<li>Open to complete beginners (18+) &amp; healthcare staff — 99.6% pass rate</li>
				<li>West London clinic (W7 1LL) with flexible weekday &amp; weekend dates</li>
			</ul>

			<div style="display:flex;gap:12px;flex-wrap:wrap;align-items:center;margin-top:24px;">
				<a href="#ppc-schedule" class="mc-btn mc-btn-primary mc-btn-lg">View Dates &amp; Book Your Seat &rarr;</a>
				<a href="tel:<?php echo esc_attr( $phone_href ); ?>" class="mc-btn mc-btn-dark-outline mc-btn-lg" data-track-tel="1">📞 Call <?php echo esc_html( $s['phone_primary'] ); ?></a>
			</div>
		</div>

		<!-- Right-Side Quick Seat Availability & Brochure Lead Form -->
		<div class="mc-booking-card" id="ppc-quick-form-card" style="border-top-color:#10B981;">
			<div class="mc-booking-card-head">
				<div>
					<h3>Check Next Available Date &amp; Fees</h3>
					<p>Receive upcoming London dates, fees &amp; Part 2 placement guide.</p>
				</div>
				<span class="mc-live-pill">● 60s Reply</span>
			</div>

			<form id="mc-ppc-brochure-form" novalidate>
				<input type="text" name="mc_ppc_hp" value="" tabindex="-1" autocomplete="off" style="position:absolute;left:-9999px;opacity:0;" aria-hidden="true">
				<input type="hidden" name="source_page_url" value="">
				<input type="hidden" name="source_page_title" value="">
				<input type="hidden" name="utm_source" value="">
				<input type="hidden" name="utm_medium" value="">
				<input type="hidden" name="utm_campaign" value="">
				<input type="hidden" name="utm_term" value="">
				<input type="hidden" name="utm_content" value="">
				<input type="hidden" name="gclid" value="">
				<input type="hidden" name="fbclid" value="">

				<div class="mc-field">
					<label>Full Name *</label>
					<input type="text" name="ppc_name" required placeholder="e.g., Sarah Thompson" autocomplete="name">
				</div>
				<div class="mc-field">
					<label>Email Address *</label>
					<input type="email" name="ppc_email" required placeholder="you@example.com" autocomplete="email">
				</div>
				<div class="mc-field">
					<label>UK Phone / Mobile *</label>
					<input type="tel" name="ppc_phone" required placeholder="e.g., 07700 900123" autocomplete="tel">
				</div>
				<div class="mc-field">
					<label>Preferred Location *</label>
					<select name="ppc_location" required>
						<option value="London (West London W7 1LL)">London — West London Clinic (W7 1LL)</option>
						<option value="Birmingham / Midlands">Birmingham / Midlands (Enquire Dates)</option>
						<option value="Manchester / North West">Manchester / North West (Enquire Dates)</option>
						<option value="Leeds / Yorkshire">Leeds / Yorkshire (Enquire Dates)</option>
						<option value="Other UK Location">Other UK Location</option>
					</select>
				</div>

				<div class="mc-form-error" id="mc-ppc-error" role="alert"></div>
				<div class="mc-contact-success" id="mc-ppc-success" hidden></div>

				<button type="submit" class="mc-btn mc-btn-primary mc-btn-lg mc-btn-block" id="mc-ppc-submit">
					Get Course Dates &amp; Brochure &rarr;
				</button>
				<p style="text-align:center;font-size:12px;color:#64748B;margin:10px 0 0;">
					Instant details sent to your inbox. No spam. 100% Iron-Clad Satisfaction Guarantee.
				</p>
			</form>
		</div>
	</div>
</section>

<!-- SECTION 2: TRUST & ACCREDITATION STRIP -->
<section class="mc-ppc-trust-bar">
	<div class="mc-container mc-ppc-trust-grid">
		<div><strong>★ <?php echo esc_html( $rev_summary['rating'] ); ?>/5 Rating</strong><span>Based on <?php echo esc_html( $rev_summary['count'] ); ?>+ Verified Google Reviews</span></div>
		<div><strong>NHS &amp; Skills for Health</strong><span><?php echo esc_html( $s['ukrlp_number'] ); ?> Compliant</span></div>
		<div><strong>10,000+ Trained</strong><span>Students Certified Across the UK Since 2005</span></div>
		<div><strong>Fast-Track Certificate</strong><span>Certificate of Attendance + Competence Pathway</span></div>
	</div>
</section>

<!-- SECTION 3: WHY TRAIN WITH PHLEBOTOMY.ORG.UK? (4-COLUMN ICON GRID) -->
<section class="mc-section">
	<div class="mc-container">
		<div class="mc-section-head">
			<span class="mc-section-kicker">Hands-On UK Clinical Training</span>
			<h2>Why Train With Phlebotomy.org.uk?</h2>
			<p>Real face-to-face clinical skills taught by active NHS practitioners — not generic online-only slide courses.</p>
		</div>

		<div class="mc-ppc-why-grid">
			<div class="mc-benefit-card">
				<span class="mc-benefit-num">01</span>
				<h3>100% Practical Focus</h3>
				<p>Practice real venepuncture blood draw techniques on anatomical training arms under close supervision — plus supervised live bloods with real patients.</p>
			</div>
			<div class="mc-benefit-card">
				<span class="mc-benefit-num">02</span>
				<h3>Beginner Friendly</h3>
				<p>No prior healthcare background or medical degree required to enrol. Ideal for complete beginners (18+) and healthcare staff alike.</p>
			</div>
			<div class="mc-benefit-card">
				<span class="mc-benefit-num">03</span>
				<h3>Career-Ready Certification</h3>
				<p>Receive an NHS-accepted Certificate of Competence mapped to Skills for Health NOS standards, recognised by UK hospitals, GP surgeries &amp; labs.</p>
			</div>
			<div class="mc-benefit-card">
				<span class="mc-benefit-num">04</span>
				<h3>Small Class Sizes</h3>
				<p>Strictly capped at a maximum of 10 learners per session to guarantee personalised 1-to-1 guidance from your NHS trainer.</p>
			</div>
		</div>
	</div>
</section>

<!-- SECTION 4: UPCOMING UK COURSE DATES & VENUES (HIGH-CONVERTING FILTERABLE BOOKING TABLE) -->
<section class="mc-section mc-section-surface" id="ppc-schedule">
	<div class="mc-container">
		<div class="mc-section-head">
			<span class="mc-section-kicker">Live Clinic Availability</span>
			<h2>Upcoming Phlebotomy Training Dates &amp; Venues</h2>
			<p>Select your preferred pathway and upcoming clinic date below to reserve your place online via PayPal / Card.</p>
		</div>

		<!-- Pathway Filter Pills -->
		<div class="mc-ppc-filters" role="group" aria-label="Filter courses">
			<button type="button" class="mc-ppc-filter is-active" data-filter="all">All Pathways</button>
			<button type="button" class="mc-ppc-filter" data-filter="medical">Medical Background (£187)</button>
			<button type="button" class="mc-ppc-filter" data-filter="nonmedical">Non-Medical Beginners (£227)</button>
		</div>

		<div class="mc-ppc-table-wrap">
			<table class="mc-ppc-table">
				<thead>
					<tr>
						<th>Location / Venue</th>
						<th>Course Pathway</th>
						<th>Course Date &amp; Time</th>
						<th>Course Fee</th>
						<th>Availability</th>
						<th>Action</th>
					</tr>
				</thead>
				<tbody>
					<?php
					$table_rows = array();
					foreach ( array_slice( $live_slots, 0, 6 ) as $idx => $sl ) {
						// Show alternating / paired Medical & Non-Medical options on live clinic dates.
						if ( $med_course ) {
							$table_rows[] = array(
								'filter'    => 'medical',
								'course_id' => $med_course['id'],
								'pathway'   => 'Medical Background Fast-Track',
								'orig'      => '£249',
								'price'     => '£' . number_format( (float) $med_course['price'], 0 ),
								'slot'      => $sl,
							);
						}
						if ( $nonmed && $idx < 4 ) {
							$table_rows[] = array(
								'filter'    => 'nonmedical',
								'course_id' => $nonmed['id'],
								'pathway'   => 'Non-Medical Beginners + Advance',
								'orig'      => '£299',
								'price'     => '£' . number_format( (float) $nonmed['price'], 0 ),
								'slot'      => $sl,
							);
						}
					}
					foreach ( $table_rows as $row ) :
						$rem = (int) $row['slot']['remaining'];
						$low = $rem <= 5;
						?>
						<tr data-row-type="<?php echo esc_attr( $row['filter'] ); ?>">
							<td>
								<strong>London (W7 1LL)</strong>
								<div class="mc-td-sub">59A Greenford Ave · Elizabeth Line</div>
							</td>
							<td>
								<strong><?php echo esc_html( $row['pathway'] ); ?></strong>
								<div class="mc-td-sub">1-Day Theory + Dry Lab + Live Bloods</div>
							</td>
							<td>
								<strong><?php echo esc_html( $row['slot']['nice_date'] ); ?></strong>
								<div class="mc-td-sub"><?php echo esc_html( $row['slot']['time_label'] ); ?></div>
							</td>
							<td>
								<span class="mc-price-strike"><?php echo esc_html( $row['orig'] ); ?></span>
								<strong class="mc-price-offer"><?php echo esc_html( $row['price'] ); ?></strong>
							</td>
							<td>
								<span class="mc-avail-pill <?php echo $low ? 'is-low' : ''; ?>">
									<?php echo esc_html( $rem . ' Seats Left' ); ?>
								</span>
							</td>
							<td>
								<button type="button" class="mc-btn mc-btn-primary mc-btn-sm" data-open-booking="1" data-course-id="<?php echo esc_attr( (string) $row['course_id'] ); ?>" data-date="<?php echo esc_attr( $row['slot']['date'] ); ?>" data-slot-id="<?php echo esc_attr( (string) $row['slot']['id'] ); ?>">
									Book Now &rarr;
								</button>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</div>
</section>

<!-- SECTION 5: COMPLETE PHLEBOTOMY COURSE CURRICULUM (6-MODULE ACCORDION) -->
<section class="mc-section">
	<div class="mc-container">
		<div class="mc-section-head">
			<span class="mc-section-kicker">What You Will Learn</span>
			<h2>Complete Phlebotomy Course Curriculum</h2>
			<p>Mapped to UK Skills for Health NOS &amp; CLSI venepuncture safety standards.</p>
		</div>

		<?php
		$modules = array(
			array( 'Module 1: Introduction to Phlebotomy, Role of a Phlebotomist & UK Healthcare Compliance', 'Understand UK NHS clinical governance, consent, legal responsibilities, patient confidentiality, and the day-to-day role of a certified phlebotomist.' ),
			array( 'Module 2: Anatomy & Physiology of the Circulatory System (Vein Selection & Assessment)', 'Master palpation and selection of median cubital, cephalic, and basilic veins while avoiding nerves, arteries, and unsuitable sites.' ),
			array( 'Module 3: Infection Control, PPE, Sharps Safety & Needlestick Prevention', 'Hands-on training in WHO 5 Moments for Hand Hygiene, aseptic non-touch technique (ANTT), skin antisepsis, and immediate safe sharps disposal.' ),
			array( 'Module 4: Venepuncture Equipment (Vacutainer Systems, Butterfly Needles, Order of Draw)', 'Work directly with NHS Vacutainer holders, safety needles, winged butterfly sets, tourniquets, and the exact UK/CLSI Order of Draw to prevent cross-contamination.' ),
			array( 'Module 5: Hands-On Practical Simulation & Live Venepuncture Technique', 'Supervised practical blood draws on realistic anatomical mannequins during Part One, followed by supervised Part Two live bloods with real patients in a clinical setting.' ),
			array( 'Module 6: Managing Complications (Fainting, Haematoma, Difficult Veins) & Sample Labelling', 'Learn how to reassure anxious patients, prevent haemolysis or haematoma, manage syncope safely, and complete CLSI bedside specimen labelling.' ),
		);
		?>
		<div class="mc-faq-list">
			<?php foreach ( $modules as $idx => $mod ) : ?>
				<div class="mc-faq-item<?php echo 0 === $idx ? ' is-open' : ''; ?>">
					<button type="button" class="mc-faq-q">
						<span><?php echo esc_html( $mod[0] ); ?></span>
						<span>+</span>
					</button>
					<div class="mc-faq-a"><?php echo esc_html( $mod[1] ); ?></div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- SECTION 6: WHO SHOULD ENROL & CAREER OPPORTUNITIES (2-COLUMN SPLIT) -->
<section class="mc-section mc-section-dark">
	<div class="mc-container">
		<div class="mc-part-grid">
			<div class="mc-dark-panel">
				<span class="mc-section-kicker mc-kicker-light">Eligibility</span>
				<h3 style="color:#FFFFFF;font-size:24px;margin-bottom:14px;">Who Should Enrol?</h3>
				<ul class="mc-dark-hero-checks" style="margin:0;">
					<li>Career changers looking to enter the UK healthcare sector quickly</li>
					<li>Healthcare Assistants (HCAs), Care Workers, and Support Workers upskilling</li>
					<li>Nursing, Medical, and Biomedical Science students needing practical clinical skills</li>
					<li>Beauty &amp; Aesthetics practitioners offering PRP / blood-based treatments</li>
				</ul>
			</div>

			<div class="mc-dark-panel">
				<span class="mc-section-kicker mc-kicker-light">UK Career Outcomes</span>
				<h3 style="color:#FFFFFF;font-size:24px;margin-bottom:14px;">Where Can You Work After Certification?</h3>
				<ul class="mc-dark-hero-checks" style="margin:0;">
					<li>NHS Hospitals &amp; Outpatient Phlebotomy Clinics (Band 2 / Band 3 roles)</li>
					<li>GP Surgeries &amp; Primary Care Health Centres across London &amp; UK</li>
					<li>Private Diagnostic Laboratories &amp; Blood Testing Clinics</li>
					<li>Mobile Phlebotomy, Agency &amp; Community Home Visit Services</li>
				</ul>
			</div>
		</div>
	</div>
</section>

<!-- SECTION 7: STUDENT REVIEWS & SUCCESS STORIES (3-COLUMN VERIFIED CARDS) -->
<section class="mc-section mc-section-surface">
	<div class="mc-container">
		<div class="mc-section-head">
			<span class="mc-section-kicker">★ <?php echo esc_html( $rev_summary['rating'] ); ?> / 5.0 Verified UK Feedback</span>
			<h2>What Our UK Graduates Say</h2>
		</div>

		<div class="mc-greviews-track">
			<?php foreach ( $testimonials as $rev ) : ?>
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
						<p class="mc-greview-text">“<?php echo esc_html( $rev['text'] ); ?>”</p>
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
</section>

<!-- SECTION 8: FREQUENTLY ASKED QUESTIONS (5 HIGH-INTENT BUYER FAQS) -->
<section class="mc-section">
	<div class="mc-container">
		<div class="mc-section-head">
			<span class="mc-section-kicker">Quick Answers</span>
			<h2>Frequently Asked Questions</h2>
		</div>

		<?php
		$ppc_faqs = array(
			array( 'Do I need any medical background or qualifications to take this course?', 'No — our Non-Medical Beginners + Advance course (£227) is open to all beginners aged 18+ with zero prior medical experience. Healthcare staff with prior experience qualify for our Fast-Track £187 pathway.' ),
			array( 'Will I get a certificate upon completion?', 'Yes. You receive a Certificate of Attendance upon completing Part One (1-Day Theory + Dry Lab), and an NHS-accepted Certificate of Competence (Skills for Health NOS) upon completing your supervised Part Two Live Bloods placement.' ),
			array( 'Can I apply for NHS or private phlebotomist jobs with this certificate?', 'Yes! Our Certificate of Competence is mapped directly to UK Skills for Health National Occupational Standards and qualifies you to apply for entry-level NHS Band 2/3 phlebotomist posts, GP surgeries, agencies, and private diagnostic clinics. We also include NHS interview guidance.' ),
			array( 'What is included in the course fee?', 'Your Part One fee covers all face-to-face clinical instruction by NHS trainers, anatomical training arms, Vacutainer & butterfly consumables, clinical training materials, and your Certificate of Attendance — with zero hidden charges.' ),
			array( 'What happens if I need to reschedule my training date?', 'Simply notify Maxis Directorate on ' . $s['phone_primary'] . ' at least 48 hours before your booked session and we will happily move your seat to another convenient available clinic date.' ),
		);
		?>
		<div class="mc-faq-list">
			<?php foreach ( $ppc_faqs as $idx => $f ) : ?>
				<div class="mc-faq-item<?php echo 0 === $idx ? ' is-open' : ''; ?>">
					<button type="button" class="mc-faq-q">
						<span><?php echo esc_html( $f[0] ); ?></span>
						<span>+</span>
					</button>
					<div class="mc-faq-a"><?php echo esc_html( $f[1] ); ?></div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<!-- SECTION 9: FINAL HIGH-CONVERTING CTA BANNER -->
<section class="mc-section" style="padding-top:0;">
	<div class="mc-container">
		<div class="mc-dark-cta-banner">
			<div>
				<span class="mc-pill-emerald" style="margin-bottom:10px;">LIMITED TO 10 SEATS PER SESSION</span>
				<h2 style="color:#FFFFFF;font-size:clamp(24px,3vw,32px);margin-bottom:8px;">Ready to Start Your Career as a Certified Phlebotomist?</h2>
				<p>Spaces are strictly limited per session to maintain 1-to-1 practical supervision. Backed by our 100% Iron-Clad Satisfaction Guarantee.</p>
			</div>
			<div style="display:flex;gap:12px;flex-wrap:wrap;">
				<a href="#ppc-schedule" class="mc-btn mc-btn-primary mc-btn-lg">Book Your Seat Online &rarr;</a>
				<a href="#ppc-quick-form-card" class="mc-btn mc-btn-dark-outline mc-btn-lg">Request a Call Back</a>
			</div>
		</div>
	</div>
</section>

<?php get_footer(); ?>
