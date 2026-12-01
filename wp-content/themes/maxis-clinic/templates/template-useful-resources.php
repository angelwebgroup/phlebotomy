<?php
/**
 * Template Name: Useful Resources
 *
 * Dedicated /useful-resources/ page with official UK accreditation lookups,
 * London clinic travel planning, NHS career preparation & PayPal payment links.
 *
 * @package MaxisClinic
 */

defined( 'ABSPATH' ) || exit;

get_header();

$s        = mc_get_settings();
$book_url = mc_get_page_url( 'book-your-clinic-slot' );
?>

<section class="mc-dark-hero">
	<div class="mc-container" style="max-width:820px;text-align:center;">
		<div class="mc-breadcrumb-dark">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> / <span>Useful Resources</span>
		</div>
		<span class="mc-pill-emerald">STUDENT &amp; CAREER TOOLKIT</span>
		<h1>Useful Phlebotomy &amp; NHS Career Resources</h1>
		<p>Official UK accreditation registries, West London travel planning, NHS interview guidance, and clinical phlebotomy reading guides.</p>
	</div>
</section>

<section class="mc-section mc-section-surface">
	<div class="mc-container">
		<div class="mc-benefit-grid">
			<div class="mc-benefit-card">
				<span class="mc-benefit-num">01</span>
				<h3>UKRLP Provider Verification</h3>
				<p>Verify Maxis Healthcare directly on the official UK Register of Learning Providers using registration number <strong>10029319</strong>.</p>
				<p style="margin-top:14px;"><a href="https://www.ukrlp.co.uk/" target="_blank" rel="noopener" class="mc-link-arrow">Visit UKRLP Register &rarr;</a></p>
			</div>

			<div class="mc-benefit-card">
				<span class="mc-benefit-num">02</span>
				<h3>Skills for Health NOS Standards</h3>
				<p>Review the UK National Occupational Standards (CHS132) governing safe clinical venepuncture and blood specimen collection across the NHS.</p>
				<p style="margin-top:14px;"><a href="https://www.skillsforhealth.org.uk/" target="_blank" rel="noopener" class="mc-link-arrow">Skills for Health UK &rarr;</a></p>
			</div>

			<div class="mc-benefit-card">
				<span class="mc-benefit-num">03</span>
				<h3>TfL Journey Planner (London W7 1LL)</h3>
				<p>Our clinic at <strong>59A Greenford Avenue, W7 1LL</strong> is a 3–5 minute walk from Hanwell Station on the Elizabeth Line &amp; West Ealing.</p>
				<p style="margin-top:14px;"><a href="<?php echo esc_url( $s['tfl_url'] ); ?>" target="_blank" rel="noopener" class="mc-link-arrow">Plan Journey on TfL &rarr;</a></p>
			</div>

			<div class="mc-benefit-card">
				<span class="mc-benefit-num">04</span>
				<h3>NHS Jobs Portal (Band 2 / Band 3)</h3>
				<p>Explore live NHS hospital &amp; outpatient Phlebotomist vacancies across London and the UK once you obtain your Certificate of Competence.</p>
				<p style="margin-top:14px;"><a href="https://www.jobs.nhs.uk/" target="_blank" rel="noopener" class="mc-link-arrow">Search NHS Jobs &rarr;</a></p>
			</div>

			<div class="mc-benefit-card">
				<span class="mc-benefit-num">05</span>
				<h3>Phlebotomy Blog &amp; Clinical Guides</h3>
				<p>Read our in-depth guides covering What is Phlebotomy, CLSI Patient Identification protocols, and how to become a phlebotomist in the UK.</p>
				<p style="margin-top:14px;"><a href="<?php echo esc_url( mc_get_page_url( 'phlebotomy-blog' ) ); ?>" class="mc-link-arrow">Browse Phlebotomy Guides &rarr;</a></p>
			</div>

			<div class="mc-benefit-card">
				<span class="mc-benefit-num">06</span>
				<h3>Verified PayPal Payment Links</h3>
				<p>Need to pay a course fee, deposit, or Part Two live bloods placement balance? Access all official Maxis Healthcare PayPal links in one place.</p>
				<p style="margin-top:14px;"><a href="<?php echo esc_url( mc_get_page_url( 'paypal-payments' ) ); ?>" class="mc-link-arrow">Open PayPal Payment Hub &rarr;</a></p>
			</div>
		</div>

		<div class="mc-dark-cta-banner" style="margin-top:38px;">
			<div>
				<h3>Ready to Book Your London Clinic Date?</h3>
				<p>Speak with our admissions team on <strong><?php echo esc_html( $s['phone_primary'] ); ?></strong> or reserve your seat online in 60 seconds.</p>
			</div>
			<a href="<?php echo esc_url( $book_url ); ?>" class="mc-btn mc-btn-primary mc-btn-lg">Book Your Clinic Slot &rarr;</a>
		</div>
	</div>
</section>

<?php get_footer(); ?>
