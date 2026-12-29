<?php
/**
 * Template Name: Contact & Clinic Location
 *
 * Clean, Simple Contact Form ("Send Us a Message") matching the approved screenshot,
 * keeping Clinic Booking cleanly separated on /book-your-clinic-slot/.
 *
 * @package MaxisClinic
 */

defined( 'ABSPATH' ) || exit;

get_header();

$s          = mc_get_settings();
$phone_href = preg_replace( '/\s+/', '', (string) $s['phone_primary'] );
$wa_num     = preg_replace( '/\D+/', '', (string) $s['whatsapp_number'] );
$wa_url     = 'https://wa.me/' . $wa_num . '?text=' . rawurlencode( (string) $s['whatsapp_message'] );

$faqs = array(
	array(
		'q' => 'How quickly will an admissions advisor respond to my enquiry?',
		'a' => 'Our admissions and student support team responds to email enquiries within 2–4 business hours, with WhatsApp and phone calls answered immediately during training hours.',
	),
	array(
		'q' => 'Can I get guidance on choosing between the £187 Medical and £227 Non-Medical course?',
		'a' => 'Yes! If you have prior healthcare experience (nurse, doctor, paramedic, lab or biomedical staff), choose the £187 Medical Background Fast Track. If you have zero prior medical experience, choose the £227 Non-Medical Beginners + Advance course.',
	),
	array(
		'q' => 'How do I book my clinic training date and time slot?',
		'a' => 'Visit our dedicated Book Your Clinic Slot page to pick your course, view live clinic dates & custom time slots, and complete secure PayPal checkout in 60 seconds.',
	),
	array(
		'q' => 'How do I arrange my Part Two Supervised Live Bloods hospital placement?',
		'a' => 'Part Two live bloods placement is scheduled at your convenience during Part One, or by calling Maxis Directorate directly on 0203 004 9772 or 07540 801 772.',
	),
);
?>

<!-- Contact Page Hero -->
<section class="mc-contact-hero">
	<div class="mc-container">
		<div style="font-size:13px;color:#64748B;margin-bottom:14px;">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" style="color:#64748B;">Home</a> / <strong style="color:#0F172A;">Contact Us</strong>
		</div>
		<span class="mc-section-kicker"><?php echo esc_html( mc_pf( 'kicker', 'We’re Here to Help' ) ); ?></span>
		<h1 style="font-size:clamp(30px,3.8vw,44px);margin-bottom:10px;"><?php echo esc_html( mc_pf( 'h1', 'Get in Touch With Our Team' ) ); ?></h1>
		<p style="color:#475569;max-width:600px;margin:0;">
			<?php echo esc_html( mc_pf( 'subtitle', 'Have questions about courses, accreditation, payments, or clinic training at Maxis Healthcare? Our dedicated advisors are ready to assist you.' ) ); ?>
		</p>

		<div class="mc-contact-pills">
			<a class="mc-contact-pill" href="tel:<?php echo esc_attr( $phone_href ); ?>">📞 <?php echo esc_html( $s['phone_primary'] ); ?></a>
			<a class="mc-contact-pill is-wa" href="<?php echo esc_url( $wa_url ); ?>" target="_blank" rel="noopener">💬 WhatsApp Chat</a>
			<a class="mc-contact-pill" href="mailto:<?php echo esc_attr( $s['email_clinic'] ); ?>">✉ <?php echo esc_html( $s['email_clinic'] ); ?></a>
		</div>
	</div>
</section>

<?php mc_render_classic_editor_content(); ?>

<!-- Main 2-Column Simple Contact Form + Support Cards -->
<section class="mc-section mc-section-surface" style="padding:48px 0 60px;">
	<div class="mc-container mc-contact-grid">
		<!-- Left: Clean Simple "Send Us a Message" Contact Form -->
		<div class="mc-contact-card" style="padding:32px;">
			<h2 style="font-size:24px;margin-bottom:6px;">Send Us a Message</h2>
			<p style="font-size:14.5px;color:#64748B;margin:0 0 22px;">Fill in the form below and one of our course advisors will get back to you promptly.</p>

			<form id="mc-simple-contact-form" novalidate>
				<input type="text" name="mc_contact_hp" value="" tabindex="-1" autocomplete="off" style="position:absolute;left:-9999px;opacity:0;" aria-hidden="true">
				<input type="hidden" name="source_page_url" value="">
				<input type="hidden" name="source_page_title" value="">
				<input type="hidden" name="utm_source" value="">
				<input type="hidden" name="utm_medium" value="">
				<input type="hidden" name="utm_campaign" value="">
				<input type="hidden" name="gclid" value="">
				<input type="hidden" name="fbclid" value="">

				<div class="mc-input-grid" style="gap:14px;">
					<div class="mc-field">
						<label>Full Name *</label>
						<input type="text" name="contact_name" required placeholder="Your full name" autocomplete="name">
					</div>
					<div class="mc-field">
						<label>Email Address *</label>
						<input type="email" name="contact_email" required placeholder="you@example.com" autocomplete="email">
					</div>
					<div class="mc-field">
						<label>Phone / WhatsApp (Optional)</label>
						<input type="tel" name="contact_phone" placeholder="+44 7700 900123" autocomplete="tel">
					</div>
					<div class="mc-field">
						<label>Enquiry Topic</label>
						<select name="contact_topic">
							<option value="Course Enquiry">Course Enquiry</option>
							<option value="Medical Background Course (£187)">Medical Background Course (£187)</option>
							<option value="Non-Medical Beginners Course (£227)">Non-Medical Beginners Course (£227)</option>
							<option value="Part Two Live Bloods Placement">Part Two Live Bloods Placement</option>
							<option value="PayPal / Payment Support">PayPal / Payment Support</option>
							<option value="Group / Corporate Training">Group / Corporate Training</option>
						</select>
					</div>
					<div class="mc-field mc-field-full">
						<label>Your Message *</label>
						<textarea name="contact_message" rows="5" required placeholder="Tell us how we can help you today..."></textarea>
					</div>
				</div>

				<div class="mc-form-error" id="mc-contact-error" role="alert"></div>
				<div class="mc-contact-success" id="mc-contact-success" hidden></div>

				<button type="submit" class="mc-btn mc-btn-primary mc-btn-lg mc-btn-block" id="mc-contact-submit">
					Send Message &rarr;
				</button>
			</form>

			<div style="margin-top:20px;padding-top:16px;border-top:1px solid #E2E8F0;display:flex;align-items:center;justify-content:space-between;gap:12px;flex-wrap:wrap;">
				<span style="font-size:13.5px;color:#475569;">Ready to pick a clinic date &amp; time right away?</span>
				<a href="<?php echo esc_url( mc_get_page_url( 'book-your-clinic-slot' ) ); ?>" class="mc-btn mc-btn-outline mc-btn-sm">Book Your Clinic Slot &rarr;</a>
			</div>
		</div>

		<!-- Right: 4 Stacked Support Cards -->
		<div class="mc-contact-stack">
			<div class="mc-contact-card">
				<div style="display:flex;align-items:center;gap:12px;margin-bottom:12px;">
					<span style="width:40px;height:40px;border-radius:10px;background:#E8F6F3;color:#0C8870;display:inline-flex;align-items:center;justify-content:center;font-size:18px;">📞</span>
					<div>
						<strong style="display:block;font-size:16px;">Phone &amp; WhatsApp Support</strong>
						<span style="font-size:12.5px;color:#64748B;">Speak directly with an admissions advisor.</span>
					</div>
				</div>
				<div style="margin-bottom:14px;">
					<a href="tel:<?php echo esc_attr( $phone_href ); ?>" style="display:block;font-size:18px;font-weight:800;color:#0F172A;margin-bottom:4px;"><?php echo esc_html( $s['phone_primary'] ); ?></a>
					<span style="font-size:13.5px;color:#475569;"><?php echo esc_html( $s['phone_secondary'] ); ?> / Mobile: <strong><?php echo esc_html( $s['mobile_phone'] ); ?></strong></span>
				</div>
				<a href="<?php echo esc_url( $wa_url ); ?>" target="_blank" rel="noopener" class="mc-btn mc-btn-wa mc-btn-block">
					💬 Chat on WhatsApp
				</a>
			</div>

			<div class="mc-contact-card">
				<div style="display:flex;align-items:center;gap:12px;margin-bottom:10px;">
					<span style="width:40px;height:40px;border-radius:10px;background:#E8F6F3;color:#0C8870;display:inline-flex;align-items:center;justify-content:center;font-size:18px;">✉</span>
					<div>
						<strong style="display:block;font-size:16px;">Email &amp; Support Hours</strong>
						<span style="font-size:12.5px;color:#64748B;">Fast, friendly London team assistance.</span>
					</div>
				</div>
				<p style="margin:0 0 6px;font-weight:700;"><a href="mailto:<?php echo esc_attr( $s['email_clinic'] ); ?>"><?php echo esc_html( $s['email_clinic'] ); ?></a></p>
				<p style="margin:0;font-size:13.5px;color:#64748B;">🕒 Mon – Sun: Call Anytime · London W7 1LL</p>
			</div>

			<div class="mc-contact-card">
				<div style="display:flex;align-items:center;gap:12px;margin-bottom:12px;">
					<span style="width:40px;height:40px;border-radius:10px;background:#E6F6EC;color:#007F3B;display:inline-flex;align-items:center;justify-content:center;font-size:18px;">📍</span>
					<div>
						<strong style="display:block;font-size:16px;">Our London Training Clinic</strong>
						<span style="font-size:12.5px;color:#64748B;">Face-to-face theory &amp; dry lab centre.</span>
					</div>
				</div>
				<div style="background:#F4FAF8;border:1px solid #E2E8F0;border-radius:10px;padding:12px 14px;font-size:14px;margin-bottom:8px;">
					<strong><?php echo esc_html( $s['clinic_name'] ); ?>, <?php echo esc_html( $s['address_line'] ); ?></strong>
				</div>
				<div style="background:#F4FAF8;border:1px solid #E2E8F0;border-radius:10px;padding:10px 14px;font-size:13px;color:#475569;">
					Nearest Stations: <?php echo esc_html( $s['stations_note'] ); ?>
				</div>
			</div>

			<div class="mc-contact-card">
				<strong style="display:block;font-size:15px;margin-bottom:12px;">Connect With Us</strong>
				<div style="display:flex;gap:10px;flex-wrap:wrap;">
					<?php if ( ! empty( $s['facebook_url'] ) ) : ?>
						<a class="mc-btn mc-btn-ghost mc-btn-sm" href="<?php echo esc_url( $s['facebook_url'] ); ?>" target="_blank" rel="noopener">Facebook</a>
					<?php endif; ?>
					<?php if ( ! empty( $s['youtube_url'] ) ) : ?>
						<a class="mc-btn mc-btn-ghost mc-btn-sm" href="<?php echo esc_url( $s['youtube_url'] ); ?>" target="_blank" rel="noopener">YouTube</a>
					<?php endif; ?>
					<?php if ( ! empty( $s['twitter_url'] ) ) : ?>
						<a class="mc-btn mc-btn-ghost mc-btn-sm" href="<?php echo esc_url( $s['twitter_url'] ); ?>" target="_blank" rel="noopener">X / Twitter</a>
					<?php endif; ?>
				</div>
			</div>
		</div>
	</div>
</section>

<!-- Visit Our Location Map -->
<section class="mc-section">
	<div class="mc-container">
		<div class="mc-section-head" style="margin-bottom:28px;">
			<span class="mc-section-kicker">Find Us</span>
			<h2>Visit Our Location</h2>
		</div>

		<div class="mc-map-frame">
			<iframe src="<?php echo esc_url( $s['map_embed_src'] ); ?>" loading="lazy" referrerpolicy="strict-origin-when-cross-origin" allowfullscreen title="Maxis Healthcare London W7 1LL Map"></iframe>
		</div>
		<div style="margin-top:14px;">
			<a class="mc-btn mc-btn-ghost mc-btn-sm" href="<?php echo esc_url( $s['tfl_url'] ); ?>" target="_blank" rel="noopener">📍 Plan Journey via TfL / Google Maps &rarr;</a>
		</div>
	</div>
</section>

<!-- Admissions & Support FAQs -->
<section class="mc-section mc-section-surface">
	<div class="mc-container">
		<div class="mc-section-head">
			<span class="mc-section-kicker">Quick Answers</span>
			<h2>Admissions &amp; Support FAQs</h2>
			<p>Find immediate answers to our most commonly asked questions.</p>
		</div>

		<div class="mc-faq-list">
			<?php foreach ( $faqs as $idx => $faq ) : ?>
				<div class="mc-faq-item<?php echo 0 === $idx ? ' is-open' : ''; ?>">
					<button type="button" class="mc-faq-q">
						<span><?php echo esc_html( $faq['q'] ); ?></span>
						<span>+</span>
					</button>
					<div class="mc-faq-a"><?php echo esc_html( $faq['a'] ); ?></div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php get_footer(); ?>
