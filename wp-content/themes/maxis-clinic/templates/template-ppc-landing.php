<?php
/**
 * Template Name: PPC Landing Page (Distraction-Free Ads)
 *
 * Designed specifically for Google Ads / Meta Ads traffic:
 *  - Distraction-free header (nav hidden automatically)
 *  - High-trust clinical headline + 4-stat bar + Accredited badges
 *  - Direct live booking form capturing Course, Date, Time, Source Page & UTMs/GCLID
 *
 * @package MaxisClinic
 */

defined( 'ABSPATH' ) || exit;

get_header();

$s            = mc_get_settings();
$courses      = mc_get_courses_list();
$testimonials = array_slice( mc_get_verified_testimonials(), 0, 3 );
$ukrlp_img    = file_exists( MC_DIR . '/assets/images/ukrlp-badge.png' ) ? MC_URI . '/assets/images/ukrlp-badge.png' : '';
$sfh_img      = file_exists( MC_DIR . '/assets/images/skills-for-health-badge.png' ) ? MC_URI . '/assets/images/skills-for-health-badge.png' : '';
?>

<section class="mc-hero-editorial" id="book-now" style="padding:36px 0 48px;">
	<div class="mc-container">
		<div class="mc-hero-grid" style="align-items:start;">
			<div>
				<div class="mc-hero-eyebrow">London W7 1LL Clinic · Max 10 Students Per Session</div>
				<h1>Fast-Track Phlebotomy <span>Clinic Training</span></h1>
				<p class="mc-hero-lead">
					Earn your NHS-accepted <strong>Certificate of Competence</strong> in London with daily NHS practitioners — 1-Day Theory + Dry Lab + supervised Part Two hospital live bloods.
				</p>

				<ul class="mc-hero-card-list" style="margin-bottom:22px;">
					<li>Medical Background Fast Track — <strong>£187.00</strong></li>
					<li>Non-Medical Complete Beginners — <strong>£227.00</strong></li>
					<li>3–5 mins walk from Elizabeth Line (Hanwell Station)</li>
					<li>100% Iron-Clad Satisfaction Guarantee (+ £25 Travel)</li>
				</ul>

				<div class="mc-guarantee-badges" style="max-width:380px;">
					<div class="mc-badge-tile" style="padding:14px;">
						<?php if ( $ukrlp_img ) : ?><img src="<?php echo esc_url( $ukrlp_img ); ?>" alt="UKRLP 10029319" style="height:46px;"><?php endif; ?>
						<span>UKRLP Reg. 10029319</span>
					</div>
					<div class="mc-badge-tile" style="padding:14px;">
						<?php if ( $sfh_img ) : ?><img src="<?php echo esc_url( $sfh_img ); ?>" alt="Skills for Health NOS" style="height:46px;"><?php endif; ?>
						<span>Skills for Health NOS</span>
					</div>
				</div>
			</div>

			<div>
				<?php
				get_template_part(
					'template-parts/booking-form',
					null,
					array(
						'course_id' => 0,
						'context'   => 'ppc_landing_page',
						'title'     => 'Reserve Your Seat',
						'subtitle'  => 'Takes 60 seconds · Instant seat hold + secure PayPal checkout.',
					)
				);
				?>
			</div>
		</div>

		<div class="mc-stats-bar">
			<div class="mc-stat-cell"><strong>10,000+</strong><span>Enrolled Students</span></div>
			<div class="mc-stat-cell"><strong>99.6%</strong><span>Verified Pass Rate</span></div>
			<div class="mc-stat-cell"><strong>20+ Yrs</strong><span>London Training Since 2005</span></div>
			<div class="mc-stat-cell"><strong>4.9 ★</strong><span>Student Satisfaction Rating</span></div>
		</div>
	</div>
</section>

<section class="mc-section mc-section-surface" style="padding:52px 0;">
	<div class="mc-container">
		<div class="mc-section-head" style="margin-bottom:30px;">
			<span class="mc-section-kicker">Verified 4.9★ Google Reviews</span>
			<h2>Trusted by 10,000+ Healthcare Students Since 2005</h2>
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
						<p class="mc-greview-text"><?php echo esc_html( $rev['text'] ); ?></p>
					</div>
					<div class="mc-greview-foot">
						<div class="mc-greview-author">
							<span class="mc-avatar-circle"><?php echo esc_html( $initials ); ?></span>
							<div><strong><?php echo esc_html( $rev['name'] ); ?></strong><span><?php echo esc_html( $rev['role'] ); ?></span></div>
						</div>
						<span class="mc-g-badge">G</span>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php get_footer(); ?>
