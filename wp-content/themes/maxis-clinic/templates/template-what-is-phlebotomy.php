<?php
/**
 * Template Name: What is Phlebotomy? (Clinical & Career Guide)
 *
 * Presents all authentic Maxis Healthcare educational content in an ultra-clean,
 * scannable clinical layout:
 *  - What is Phlebotomy?
 *  - Why Become a Phlebotomist? (6 Key Career Benefits)
 *  - Why Consider a Phlebotomy Career in the UK & London?
 *  - About Phlebotomy Training & CLSI / NHS Patient Identification Standards
 *
 * @package MaxisClinic
 */

defined( 'ABSPATH' ) || exit;

get_header();

$s        = mc_get_settings();
$book_url = mc_get_page_url( 'book-your-clinic-slot' );
$courses  = mc_get_courses_list();
?>

<section class="mc-contact-hero">
	<div class="mc-container" style="max-width:860px;text-align:center;">
		<div style="font-size:13px;color:#64748B;margin-bottom:12px;">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" style="color:#64748B;">Home</a> / <strong style="color:#0F172A;">What is Phlebotomy?</strong>
		</div>
		<span class="mc-section-kicker"><?php echo esc_html( mc_pf( 'kicker', 'Complete UK Clinical Career Guide' ) ); ?></span>
		<h1 style="font-size:clamp(30px,3.8vw,44px);margin-bottom:12px;"><?php echo esc_html( mc_pf( 'h1', 'What is Phlebotomy & Why Become a Phlebotomist?' ) ); ?></h1>
		<p style="color:#475569;font-size:16.5px;margin:0 auto 22px;max-width:680px;">
			<?php echo esc_html( mc_pf( 'subtitle', 'Everything you need to know about venepuncture, NHS & CLSI patient identification standards, and why phlebotomy is one of the fastest, most rewarding pathways into UK healthcare.' ) ); ?>
		</p>
		<div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;">
			<a href="<?php echo esc_url( mc_pf( 'cta_url', $book_url ) ); ?>" class="mc-btn mc-btn-primary mc-btn-lg"><?php echo esc_html( mc_pf( 'cta_label', 'Book Your Clinic Slot →' ) ); ?></a>
			<a href="<?php echo esc_url( get_post_type_archive_link( 'mc_course' ) ?: home_url( '/courses/' ) ); ?>" class="mc-btn mc-btn-outline mc-btn-lg">View Training Courses</a>
		</div>
	</div>
</section>

<?php mc_render_classic_editor_content(); ?>

<!-- 1. What is Phlebotomy? -->
<section class="mc-section">
	<div class="mc-container">
		<div class="mc-editorial-card">
			<div class="mc-editorial-head">
				<span class="mc-section-kicker">Clinical Definition</span>
				<h2>What is Phlebotomy?</h2>
				<p class="mc-editorial-lead">
					Phlebotomy (venepuncture) is the clinical practice of collecting blood samples from patients referred by a doctor or medical practitioner and preparing those specimens safely for hospital laboratory analysis and diagnosis.
				</p>
			</div>

			<div class="mc-editorial-cols">
				<p>
					The health and state of a patient’s blood provides doctors with vital diagnostic insight into what a patient may be experiencing. Unlike blood donation — where blood is given to help another person — a phlebotomist collects diagnostic blood samples so laboratories can accurately monitor and assess the patient’s own health.
				</p>
				<p>
					Phlebotomy is carried out in NHS hospitals, outpatient clinics, GP surgeries, and occasionally via doctor-requested home visits for housebound patients. An experienced phlebotomist typically collects <strong>30 to 50 samples in a full day</strong>, conducting every procedure with a gentle touch, clinical hygiene, and a calm, reassuring manner.
				</p>
			</div>
		</div>
	</div>
</section>

<!-- 2. Why Become a Phlebotomist? (6 Clean Benefit Cards) -->
<section class="mc-section mc-section-surface" id="why-phlebotomy">
	<div class="mc-container">
		<div class="mc-section-head">
			<span class="mc-section-kicker">6 Compelling Career Reasons</span>
			<h2>Why Become a Phlebotomist in the UK?</h2>
			<p>There is an ongoing UK-wide shortage of qualified, competent phlebotomists across both NHS hospitals and private healthcare clinics.</p>
		</div>

		<div class="mc-benefit-grid">
			<div class="mc-benefit-card">
				<span class="mc-benefit-num">01</span>
				<h3>Zero Experience Entry Into Healthcare</h3>
				<p>Phlebotomy is one of the strongest stepping stones into the medical arena — even with zero prior medical background, you can enter clinical healthcare with confidence.</p>
			</div>
			<div class="mc-benefit-card">
				<span class="mc-benefit-num">02</span>
				<h3>High Demand &amp; UK Skill Shortage</h3>
				<p>Qualified, certified phlebotomists are consistently required across NHS trusts, GP surgeries, outpatient departments, and private medical centres throughout the UK.</p>
			</div>
			<div class="mc-benefit-card">
				<span class="mc-benefit-num">03</span>
				<h3>Fast-Track Qualification Pathway</h3>
				<p>Unlike multi-year degrees, you complete your 1-Day Theory &amp; Dry Lab plus supervised Part Two Live Bloods sessions — one of the quickest routes into an NHS role.</p>
			</div>
			<div class="mc-benefit-card">
				<span class="mc-benefit-num">04</span>
				<h3>Boost Your Existing Clinical Value</h3>
				<p>Already a nurse, doctor, HCA, dental nurse, pharmacist, or lab technician? Adding certified venepuncture lets you deliver in-house phlebotomy and advance your career.</p>
			</div>
			<div class="mc-benefit-card">
				<span class="mc-benefit-num">05</span>
				<h3>Recession-Proof Healthcare Security</h3>
				<p>Healthcare remains one of the most resilient, recession-proof sectors in the UK economy, with consistent demand for skilled blood-collection practitioners year-round.</p>
			</div>
			<div class="mc-benefit-card">
				<span class="mc-benefit-num">06</span>
				<h3>Rewarding Patient-Focused Work</h3>
				<p>Meet people from all walks of life every day, play a vital role alongside doctors, nurses, and laboratory specialists, and make a genuine positive impact on patient care.</p>
			</div>
		</div>
	</div>
</section>

<!-- 3. About Phlebotomy Training & CLSI / NHS Patient Identification Standards -->
<section class="mc-section" id="patient-identification">
	<div class="mc-container">
		<div class="mc-editorial-card">
			<div class="mc-editorial-head">
				<span class="mc-section-kicker">Core Clinical Competence</span>
				<h2>About Phlebotomy Training &amp; NHS Patient Identification</h2>
				<p class="mc-editorial-lead">
					Even in an era of advanced medical technology, phlebotomy remains a hands-on human clinical skill requiring sound judgement, precision, and strict pre-analytical safety — because accurate laboratory results start with quality specimen collection.
				</p>
			</div>

			<div class="mc-editorial-cols">
				<div>
					<h3 style="font-size:19px;color:#064E40;margin-bottom:8px;">Inpatient Identification (CLSI &amp; NHS Standards)</h3>
					<p style="margin-bottom:12px;">
						Improper patient identification is the single most critical pre-analytical error in healthcare. Following <strong>Clinical and Laboratory Standards Institute (CLSI)</strong> and <strong>NHS</strong> protocols, an inpatient must be asked to state their full name, date of birth, address, and/or NHS number — matched directly against their attached identification wristband and test request form.
					</p>
					<p>
						Where a patient cannot identify themselves due to consciousness or language barriers, NHS standards require a verified caregiver or family member to confirm their identity prior to blood collection, documenting the verifier’s name.
					</p>
				</div>

				<div>
					<h3 style="font-size:19px;color:#064E40;margin-bottom:8px;">Outpatient Open-Ended Verification</h3>
					<p style="margin-bottom:14px;">
						For outpatients, always ask open-ended questions (<em>“Please state your full name and date of birth”</em>) rather than closed questions like <em>“Are you Jane Doe?”</em> — patients with hearing difficulties may politely answer “yes” by mistake.
					</p>
					<div style="background:#FEF2F2;border:1px solid #FECACA;border-radius:12px;padding:16px 18px;">
						<strong style="display:block;color:#B91C1C;margin-bottom:6px;font-size:14px;">Never Acceptable as Patient Identification Substitutes:</strong>
						<ul style="margin:0;padding-left:18px;font-size:13.5px;color:#7F1D1D;line-height:1.65;">
							<li>Wall charts or room boards</li>
							<li>Water jugs or bedside trays</li>
							<li>Labels stuck on the bedside cabinet</li>
							<li>Identification wristbands not attached directly to the patient</li>
						</ul>
					</div>
				</div>
			</div>

			<div class="mc-editorial-foot">
				<div>
					<strong>Ready to master NHS-standard phlebotomy in London?</strong>
					<div style="font-size:13.5px;color:#64748B;">Small groups (max 10) · 59A Greenford Avenue, London W7 1LL · 99.6% Pass Rate</div>
				</div>
				<a href="<?php echo esc_url( $book_url ); ?>" class="mc-btn mc-btn-primary mc-btn-lg">Book Your Clinic Slot &rarr;</a>
			</div>
		</div>
	</div>
</section>

<?php get_footer(); ?>
