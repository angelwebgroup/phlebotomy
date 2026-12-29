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
$guar_cert_img = mc_pf( 'image_url', file_exists( MC_DIR . '/assets/images/guarantee-certificate.png' ) ? MC_URI . '/assets/images/guarantee-certificate.png' : '' );
?>

<section class="mc-contact-hero" style="text-align:center;">
	<div class="mc-container" style="max-width:820px;">
		<div style="font-size:13px;color:#64748B;margin-bottom:12px;">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" style="color:#64748B;">Home</a> / <strong style="color:#0F172A;">100% Satisfaction Guarantee</strong>
		</div>
		<span class="mc-section-kicker"><?php echo esc_html( mc_pf( 'kicker', 'An Industry First · UK Phlebotomy Training' ) ); ?></span>
		<h1 style="font-size:clamp(28px,3.8vw,44px);margin-bottom:12px;"><?php echo esc_html( mc_pf( 'h1', '100% Guarantee Phlebotomy Competency Certification' ) ); ?></h1>
		<p style="color:#475569;font-size:16.5px;margin:0;">
			<?php echo wp_kses_post( mc_pf( 'subtitle', 'The First &amp; Only Phlebotomy Training Company in the UK to Offer Students a <strong>ROCK-SOLID, IRON-CLAD, WRITTEN 100% Satisfaction Guarantee</strong> You Can Bank On.' ) ); ?>
		</p>
	</div>
</section>

<?php mc_render_classic_editor_content(); ?>

<section class="mc-section mc-section-surface">
	<div class="mc-container">
		<div class="mc-guarantee-box" style="background:#FFFFFF;">
			<div>
				<span class="mc-spotlight-pill">Our Written Promise to Every Student</span>
				<h2 style="font-size:28px;margin-bottom:16px;">All Risk Is on Us — You Have Nothing to Worry About</h2>

				<p style="font-size:15.5px;color:#334155;line-height:1.72;">
					Here’s a promise that No-One else in the whole Phlebotomy Training business offers… We want you to know that all risk is on us and you have nothing to worry about. We stand firm behind our standard of training because we have had so many success stories. We take over 99% of students all the way from having Zero Knowledge to becoming Competent in Phlebotomy, even enough to go and get a phlebotomist job.
				</p>

				<p style="font-size:15.5px;color:#334155;line-height:1.72;">
					If, for any reason, before <strong>12pm on the first day of the training</strong> — so that means you’ve had a chance to meet with the trainers, see the facilities, browse through your NHS working materials, start learning some of the basics and foundation. You’ve also had a chance to speak to our staff, get to know us. You’ve really had a chance to experience everything first hand… And after all of this, we still allow you to say to us, for any reason, that you’d like your money back.
				</p>

				<p style="font-size:16px;color:#064E40;font-weight:700;line-height:1.65;">
					And to top it all off we will even reimburse you some travel costs (against your receipts/tickets). We are 100% interested in your satisfaction and positive experience so we put our money where our mouth is!
				</p>

				<p style="font-size:14px;color:#64748B;font-weight:600;margin-top:14px;">
					Signed: Kay Griffiths (Principal) &amp; Dr. Shahbaz A. Cheema (Course Director) · Maxis Healthcare, 59A Greenford Avenue, London W7 1LL
				</p>

				<div style="display:flex;gap:14px;flex-wrap:wrap;align-items:center;margin-top:24px;">
					<a href="<?php echo esc_url( mc_pf( 'cta_url', $book_url ) ); ?>" class="mc-btn mc-btn-primary mc-btn-lg"><?php echo esc_html( mc_pf( 'cta_label', 'Book Your Clinic Slot Risk-Free →' ) ); ?></a>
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
