<?php
/**
 * Courses Archive Template — Eligibility Checker, Clean Course Cards,
 * Part 1 + Part 2 Clinical Pathway & Quick PayPal Extra Payment Box.
 *
 * @package MaxisClinic
 */

defined( 'ABSPATH' ) || exit;

get_header();
$courses  = mc_get_courses_list();
$book_url = mc_get_page_url( 'book-your-clinic-slot' );
?>
<section class="mc-contact-hero" style="text-align:center;">
	<div class="mc-container" style="max-width:780px;">
		<span class="mc-section-kicker">In-Clinic London Training · 59A Greenford Ave, W7 1LL</span>
		<h1 style="margin-bottom:10px;">Our Phlebotomy Training Courses</h1>
		<p style="color:#475569;margin:0;">Select the pathway suited to your credentials and reserve your clinic date &amp; custom time slot online.</p>
		<div class="mc-google-review-pill mc-gr-light" style="justify-content:center;margin-top:16px;" aria-label="Rated 4.9 out of 5 on Google Customer Reviews">
			<span class="mc-gr-stars" aria-hidden="true">
				<span>★</span><span>★</span><span>★</span><span>★</span><span>★</span>
			</span>
			<span class="mc-gr-rated">Rated 4.9/5</span>
			<span class="mc-gr-sep" aria-hidden="true">|</span>
			<span class="mc-gr-brand">
				<svg width="16" height="16" viewBox="0 0 24 24" aria-hidden="true"><path fill="#4285F4" d="M23.745 12.27c0-.7-.06-1.4-.19-2.07H12v4.51h6.6c-.29 1.52-1.14 2.82-2.4 3.68v3.05h3.88c2.27-2.09 3.665-5.17 3.665-9.17Z"/><path fill="#34A853" d="M12 24c3.24 0 5.95-1.08 7.93-2.91l-3.88-3.05c-1.08.72-2.45 1.16-4.05 1.16-3.12 0-5.77-2.11-6.72-4.96H1.29v3.14C3.26 21.3 7.31 24 12 24Z"/><path fill="#FBBC05" d="M5.28 14.24c-.24-.72-.38-1.49-.38-2.24s.14-1.52.38-2.24V6.62H1.29C.47 8.24 0 10.06 0 12s.47 3.76 1.29 5.38l3.99-3.14Z"/><path fill="#EA4335" d="M12 4.75c1.77 0 3.35.61 4.6 1.8l3.42-3.42C17.95 1.19 15.24 0 12 0 7.31 0 3.26 2.7 1.29 6.62l3.99 3.14c.95-2.85 3.6-4.96 6.72-4.96Z"/></svg>
				<strong>Customer Reviews</strong>
			</span>
		</div>
	</div>
</section>

<?php get_template_part( 'template-parts/value-strip' ); ?>

<section class="mc-section mc-section-surface">
	<div class="mc-container">
		<!-- Check Your Eligibility Tool -->
		<div class="mc-elig-card">
			<div class="mc-elig-head">
				<div>
					<span class="mc-section-kicker" style="margin-bottom:2px;">Check Your Eligibility</span>
					<h2 style="font-size:20px;margin:0;">Which Phlebotomy Course Matches Your Background?</h2>
				</div>
				<form class="mc-elig-form" data-med-id="<?php echo esc_attr( (string) ( $courses[0]['id'] ?? 0 ) ); ?>" data-nonmed-id="<?php echo esc_attr( (string) ( $courses[1]['id'] ?? 0 ) ); ?>">
					<select class="mc-elig-select" aria-label="Select Qualification">
						<option value="">Select your qualification / background...</option>
						<option value="medical">Doctor / Junior Doctor / Overseas Medical Graduate</option>
						<option value="medical">Registered Nurse / Midwife / Dental Nurse</option>
						<option value="medical">Paramedic / HCA / GP Surgery Staff</option>
						<option value="medical">Pharmacist / Biomedical / Lab Technician</option>
						<option value="nonmedical">Complete Beginner (Zero Medical Experience)</option>
						<option value="nonmedical">Career Changer / Non-Medical Background</option>
					</select>
					<button type="submit" class="mc-btn mc-btn-primary mc-btn-sm">Check &rarr;</button>
				</form>
			</div>
			<div class="mc-elig-result" hidden></div>
		</div>

		<!-- Course Cards -->
		<div class="mc-featured-courses-grid">
			<?php foreach ( $courses as $idx => $c ) : ?>
				<article class="mc-fc-card">
					<div class="mc-fc-cover<?php echo 1 === $idx ? ' is-teal' : ''; ?>">
						<div class="mc-fc-cover-top">
							<span class="mc-bestseller-badge">BESTSELLER</span>
							<span class="mc-london-pill">LONDON W7 1LL</span>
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
							<div><strong>5.0</strong> <span class="mc-stars">★★★★★</span></div>
							<span style="color:#0C8870;font-weight:600;">Max 10 / Session</span>
						</div>
						<div class="mc-fc-footer">
							<div class="mc-fc-price">
								£<?php echo esc_html( number_format( (float) $c['price'], 2 ) ); ?>
								<small>Part One Clinic Fee</small>
							</div>
							<div style="display:flex;gap:8px;">
								<a href="<?php echo esc_url( $c['permalink'] ); ?>" class="mc-btn mc-btn-ghost mc-btn-sm">Details</a>
								<button type="button" class="mc-btn mc-btn-primary mc-btn-sm" data-open-booking="1" data-course-id="<?php echo esc_attr( (string) $c['id'] ); ?>">Reserve Your Seat &rarr;</button>
							</div>
						</div>
					</div>
				</article>
			<?php endforeach; ?>
		</div>

		<!-- Clean Part 1 + Part 2 Clinical Structure -->
		<div class="mc-part-grid" style="margin-top:34px;">
			<div class="mc-info-box" style="margin:0;">
				<span class="mc-section-kicker">Part 1 · London W7 1LL Clinic</span>
				<h2 style="font-size:22px;margin-bottom:8px;">1-Day Intensive Theory + Dry Lab Practice</h2>
				<p style="font-size:14.5px;color:#334155;margin:0;">
					Under the instruction of daily NHS phlebotomists, master NHS venepuncture standards, patient identification, vein selection, order of draw, infection control, and hands-on blood collection on clinical mannequins. You receive a <strong>Certificate of Attendance</strong> at the end of Day 1.
				</p>
			</div>
			<div class="mc-info-box" style="margin:0;background:#E8F6F3;border-color:#BFE8DE;">
				<span class="mc-section-kicker">Part 2 · NHS Hospital / Clinic Placement</span>
				<h2 style="font-size:22px;margin-bottom:8px;color:#064E40;">Supervised Live Bloods With Real Patients (1–2 Sessions)</h2>
				<p style="font-size:14.5px;color:#1E293B;margin:0;">
					Progress to supervised practical live blood draws on real patients in a genuine medical facility or outpatient clinic. Upon demonstrating safe competence, you are awarded your NHS-accepted <strong>Certificate of Competence</strong> (Skills for Health NOS).
				</p>
			</div>
		</div>

		<!-- Extra / Balance PayPal Payment Note -->
		<div class="mc-info-box" style="margin-top:24px;margin-bottom:0;display:flex;justify-content:space-between;align-items:center;gap:16px;flex-wrap:wrap;">
			<div>
				<strong style="display:block;font-size:16px;color:#064E40;">Need to Make an Extra or Balance Payment via PayPal?</strong>
				<span style="font-size:14px;color:#64748B;">Use our verified PayPal payment links for deposits, Part Two placements, or remaining course fees.</span>
			</div>
			<div style="display:flex;gap:10px;flex-wrap:wrap;">
				<a href="<?php echo esc_url( mc_get_page_url( 'paypal-payments' ) ); ?>" class="mc-btn mc-btn-paypal mc-btn-sm">PayPal Payment Links &rarr;</a>
				<a href="<?php echo esc_url( $book_url ); ?>" class="mc-btn mc-btn-primary mc-btn-sm">Book Your Clinic Slot</a>
			</div>
		</div>
	</div>
</section>
<?php get_footer(); ?>
