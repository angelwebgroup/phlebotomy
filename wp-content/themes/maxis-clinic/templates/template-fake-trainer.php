<?php
/**
 * Template Name: Fake Trainer Awareness
 *
 * Dedicated /fake-trainer/ consumer protection & clinical verification page
 * warning students against unaccredited phlebotomy providers and showing how
 * to verify Maxis Healthcare (UKRLP Reg. 10029319 · Est. 2005).
 *
 * @package MaxisClinic
 */

defined( 'ABSPATH' ) || exit;

get_header();

$s        = mc_get_settings();
$book_url = mc_get_page_url( 'book-your-clinic-slot' );
$ukrlp    = file_exists( MC_DIR . '/assets/images/ukrlp-badge.png' ) ? MC_URI . '/assets/images/ukrlp-badge.png' : '';
$sfh      = file_exists( MC_DIR . '/assets/images/skills-for-health-badge.png' ) ? MC_URI . '/assets/images/skills-for-health-badge.png' : '';
?>

<section class="mc-dark-hero">
	<div class="mc-container" style="max-width:860px;text-align:center;">
		<div class="mc-breadcrumb-dark">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> / <span>Fake Trainer Awareness</span>
		</div>
		<span class="mc-pill-alert"><?php echo esc_html( mc_pf( 'kicker', 'SECURITY NOTICE · STUDENT PROTECTION' ) ); ?></span>
		<h1><?php echo esc_html( mc_pf( 'h1', 'Beware of Fake & Unaccredited Phlebotomy Trainers' ) ); ?></h1>
		<p><?php echo esc_html( mc_pf( 'subtitle', 'Before paying any phlebotomy training provider in the UK, verify their UKRLP registration, real NHS-practising clinical faculty, and genuine live bloods placement with real patients.' ) ); ?></p>
		<div style="display:flex;gap:12px;justify-content:center;flex-wrap:wrap;margin-top:22px;">
			<a href="<?php echo esc_url( mc_pf( 'cta_url', $book_url ) ); ?>" class="mc-btn mc-btn-primary mc-btn-lg"><?php echo esc_html( mc_pf( 'cta_label', 'Train With Verified NHS Specialists →' ) ); ?></a>
			<a href="<?php echo esc_url( mc_get_page_url( 'hundred-percent-guarantee' ) ); ?>" class="mc-btn mc-btn-dark-outline mc-btn-lg">Read Our 100% Written Guarantee</a>
		</div>
	</div>
</section>

<?php mc_render_classic_editor_content(); ?>

<section class="mc-section mc-section-surface">
	<div class="mc-container">
		<div class="mc-part-grid">
			<div class="mc-info-box" style="margin:0;border-top:4px solid #DC2626;">
				<span class="mc-section-kicker" style="color:#DC2626;">Red Flags to Watch Out For</span>
				<h2 style="font-size:22px;margin-bottom:14px;">Warning Signs of a Fake Phlebotomy Course</h2>
				<ul class="mc-check-list-dark is-danger">
					<li><strong>Online-Only “Competence” Certificates:</strong> You cannot become clinically competent in drawing blood solely by watching slides online without supervised hands-on practice.</li>
					<li><strong>No Live Patient Bloods Pathway:</strong> Many cut-price courses never provide supervised real-patient live bloods sessions in a genuine medical environment.</li>
					<li><strong>Unverified / Non-Clinical Trainers:</strong> Trainers who do not actively practise venepuncture within the NHS or lack recognised clinical credentials.</li>
					<li><strong>No Written Satisfaction Guarantee:</strong> Providers who refuse refunds or hide behind vague terms once you pay.</li>
					<li><strong>No UKRLP Number or Verifiable Clinic Address:</strong> Always verify a real registered UK training centre and UKRLP Provider Number.</li>
				</ul>
			</div>

			<div class="mc-info-box" style="margin:0;border-top:4px solid #007F3B;">
				<span class="mc-section-kicker" style="color:#007F3B;">How to Verify Maxis Healthcare</span>
				<h2 style="font-size:22px;margin-bottom:14px;">Why 10,000+ Students Trust Maxis Since 2005</h2>
				<ul class="mc-check-list-dark">
					<li><strong>UKRLP Registered Provider:</strong> Officially listed under <strong><?php echo esc_html( $s['ukrlp_number'] ); ?></strong> (UK Register of Learning Providers).</li>
					<li><strong>Skills for Health NOS Aligned:</strong> Course standards mapped directly to NHS National Occupational Standards for venepuncture.</li>
					<li><strong>Daily NHS Practising Trainers:</strong> Taught face-to-face by active NHS phlebotomists and medical practitioners in West London.</li>
					<li><strong>Real Supervised Live Bloods (Part Two):</strong> Obtain real blood samples from real patients in a medical/hospital clinic to earn your Certificate of Competence.</li>
					<li><strong>Written 100% Iron-Clad Guarantee:</strong> Full refund before 12:00 PM noon Day 1 PLUS £25 documented travel expenses.</li>
				</ul>
				<div style="display:flex;gap:12px;align-items:center;margin-top:18px;">
					<?php if ( $ukrlp ) : ?><img src="<?php echo esc_url( $ukrlp ); ?>" alt="UKRLP 10029319" style="height:46px;border:1px solid #E2E8F0;border-radius:8px;padding:4px 8px;"><?php endif; ?>
					<?php if ( $sfh ) : ?><img src="<?php echo esc_url( $sfh ); ?>" alt="Skills for Health NOS" style="height:46px;border:1px solid #E2E8F0;border-radius:8px;padding:4px 8px;"><?php endif; ?>
				</div>
			</div>
		</div>

		<div class="mc-dark-cta-banner" style="margin-top:34px;">
			<div>
				<h3>Verify Directly With Our London Directorate</h3>
				<p>Speak directly with our West London training clinic at <strong><?php echo esc_html( $s['address_line'] ); ?></strong> or call <strong><?php echo esc_html( $s['phone_primary'] ); ?></strong>.</p>
			</div>
			<a href="<?php echo esc_url( $book_url ); ?>" class="mc-btn mc-btn-primary mc-btn-lg">Book Verified Training &rarr;</a>
		</div>
	</div>
</section>

<?php get_footer(); ?>
