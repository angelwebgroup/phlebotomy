<?php
/**
 * Template Name: 100% Iron-Clad Satisfaction Guarantee
 *
 * Dedicated full written guarantee page (/100-guarantee/) featuring the authentic
 * Maxis Healthcare promise, Guarantee Certificate image, and UKRLP / Skills for Health badges.
 *
 * @package MaxisClinic
 */

defined( 'ABSPATH' ) || exit;

get_header();

$s             = mc_get_settings();
$book_url      = mc_get_page_url( 'book-your-clinic-slot' );
$ukrlp_img     = file_exists( MC_DIR . '/assets/images/ukrlp-badge.png' ) ? MC_URI . '/assets/images/ukrlp-badge.png' : '';
$sfh_img       = file_exists( MC_DIR . '/assets/images/skills-for-health-badge.png' ) ? MC_URI . '/assets/images/skills-for-health-badge.png' : '';
$guar_cert_img = file_exists( MC_DIR . '/assets/images/guarantee-certificate.png' ) ? MC_URI . '/assets/images/guarantee-certificate.png' : '';
?>

<section class="mc-contact-hero" style="text-align:center;">
	<div class="mc-container" style="max-width:820px;">
		<div style="font-size:13px;color:#64748B;margin-bottom:12px;">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" style="color:#64748B;">Home</a> / <strong style="color:#0F172A;">100% Satisfaction Guarantee</strong>
		</div>
		<span class="mc-section-kicker">An Industry First · UK Phlebotomy Training</span>
		<h1 style="font-size:clamp(28px,3.8vw,44px);margin-bottom:12px;">100% Guarantee Phlebotomy Competency Certification</h1>
		<p style="color:#475569;font-size:16.5px;margin:0;">
			The First &amp; Only Phlebotomy Training Company in the UK to Offer Students a <strong>ROCK-SOLID, IRON-CLAD, WRITTEN 100% Satisfaction Guarantee</strong> You Can Bank On.
		</p>
	</div>
</section>

<section class="mc-section mc-section-surface">
	<div class="mc-container">
		<div class="mc-guarantee-box" style="background:#FFFFFF;">
			<div>
				<span class="mc-spotlight-pill">Our Written Promise to Every Student</span>
				<h2 style="font-size:28px;margin-bottom:16px;">All Risk Is on Us — You Have Nothing to Worry About</h2>

				<p style="font-size:15.5px;color:#334155;line-height:1.72;">
					Here is a promise that no one else in the phlebotomy training industry offers: we stand firmly behind our standard of clinical instruction because of our proven track record. We take over <strong>99.6% of our students</strong> all the way from zero knowledge to becoming confident, competent phlebotomists ready to apply for NHS and private roles.
				</p>

				<p style="font-size:15.5px;color:#334155;line-height:1.72;">
					If, for <strong>any reason</strong>, before <strong>12:00 PM noon on the first day of training</strong> — after you have met our NHS-practising trainers, seen our West London facilities, reviewed your NHS working materials, started learning the foundations, and spoken with our staff first-hand — you feel you made a mistake or are disappointed for any reason, simply let us know.
				</p>

				<p style="font-size:16px;color:#003087;font-weight:700;line-height:1.65;">
					We will refund your course fees in full — PLUS reimburse you £25 towards your documented travel expenses (against receipts/tickets). We are 100% committed to your satisfaction and put our money where our mouth is.
				</p>

				<p style="font-size:14px;color:#64748B;font-weight:600;margin-top:14px;">
					Signed: Kay Griffiths (Principal) &amp; Dr. Shahbaz A. Cheema (Course Director) · Maxis Healthcare, 59A Greenford Avenue, London W7 1LL
				</p>

				<div style="display:flex;gap:14px;flex-wrap:wrap;align-items:center;margin-top:24px;">
					<a href="<?php echo esc_url( $book_url ); ?>" class="mc-btn mc-btn-primary mc-btn-lg">Book Your Clinic Slot Risk-Free &rarr;</a>
					<div style="display:flex;gap:10px;">
						<?php if ( $ukrlp_img ) : ?><img src="<?php echo esc_url( $ukrlp_img ); ?>" alt="UKRLP 10029319" style="height:44px;border:1px solid #E2E8F0;border-radius:8px;padding:4px 8px;"><?php endif; ?>
						<?php if ( $sfh_img ) : ?><img src="<?php echo esc_url( $sfh_img ); ?>" alt="Skills for Health NOS" style="height:44px;border:1px solid #E2E8F0;border-radius:8px;padding:4px 8px;"><?php endif; ?>
					</div>
				</div>
			</div>

			<div class="mc-cert-wrap">
				<?php if ( $guar_cert_img ) : ?>
					<img src="<?php echo esc_url( $guar_cert_img ); ?>" alt="100% Iron-Clad Satisfaction Guarantee Certificate" class="mc-cert-img" style="max-width:340px;">
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>

<?php get_footer(); ?>
