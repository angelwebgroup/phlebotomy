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
		<span class="mc-pill-emerald"><?php echo esc_html( mc_pf( 'kicker', 'STUDENT & CAREER TOOLKIT' ) ); ?></span>
		<h1><?php echo esc_html( mc_pf( 'h1', 'Useful Resources — Phlebotomy Competency Certification with 100% Guarantee' ) ); ?></h1>
		<p><?php echo esc_html( mc_pf( 'subtitle', 'If you’re interested in learning more about Phlebotomy you may find the following links and organisations useful.' ) ); ?></p>
	</div>
</section>

<?php mc_render_classic_editor_content(); ?>

<section class="mc-section mc-section-surface">
	<div class="mc-container">
		<div class="mc-benefit-grid">
			<div class="mc-benefit-card">
				<span class="mc-benefit-num">01</span>
				<h3>Institute of Biomedical Science</h3>
				<p>
					12 Coldbath Square, London EC1R 5HL<br>
					<strong>Tel:</strong> 020 7713 0214 &nbsp;|&nbsp; <strong>Fax:</strong> 020 7436 4946<br>
					<strong>Email:</strong> <a href="mailto:mail@ibms.org">mail@ibms.org</a>
				</p>
				<p style="margin-top:14px;"><a href="https://www.ibms.org/" target="_blank" rel="noopener" class="mc-link-arrow">www.ibms.org &rarr;</a></p>
			</div>

			<div class="mc-benefit-card">
				<span class="mc-benefit-num">02</span>
				<h3>Jobs available at the NHS</h3>
				<p>Join the Team and Make a Difference! Explore live NHS Phlebotomist vacancies across London and the UK.</p>
				<p style="margin-top:14px;"><a href="https://www.jobs.nhs.uk/" target="_blank" rel="noopener" class="mc-link-arrow">www.jobs.nhs.uk &rarr;</a></p>
			</div>

			<div class="mc-benefit-card">
				<span class="mc-benefit-num">03</span>
				<h3>Skills Training UK Limited</h3>
				<p>
					5th Floor, Wembley Point, 1 Harrow Road, Stonebridge Park, HA9 6DE<br>
					<strong>Tel:</strong> 0844 824 2800 &nbsp;|&nbsp; <strong>Fax:</strong> 02087953034<br>
					<strong>Email:</strong> <a href="mailto:info@skillstrainingukltd.co.uk">info@skillstrainingukltd.co.uk</a>
				</p>
				<p style="margin-top:14px;"><a href="https://www.skillstrainingukltd.co.uk/" target="_blank" rel="noopener" class="mc-link-arrow">www.skillstrainingukltd.co.uk &rarr;</a></p>
			</div>

			<div class="mc-benefit-card">
				<span class="mc-benefit-num">04</span>
				<h3>UKRLP Provider Verification</h3>
				<p>Verify Maxis Healthcare directly on the official UK Register of Learning Providers using registration number <strong>10029319</strong>.</p>
				<p style="margin-top:14px;"><a href="https://www.ukrlp.co.uk/" target="_blank" rel="noopener" class="mc-link-arrow">Visit UKRLP Register &rarr;</a></p>
			</div>

			<div class="mc-benefit-card">
				<span class="mc-benefit-num">05</span>
				<h3>Phlebotomy Blog &amp; Clinical Guides</h3>
				<p>Read our in-depth guides covering What is Phlebotomy, Why become a Phlebotomist, and How to become a Phlebotomist.</p>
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
