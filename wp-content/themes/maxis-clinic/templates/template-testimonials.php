<?php
/**
 * Template Name: Graduate Testimonials Hub
 *
 * Dedicated /testimonials/ page showcasing all Video Testimonials + all Verified
 * Written Graduate Reviews managed from WP Admin -> Clinic Bookings -> Testimonials.
 *
 * @package MaxisClinic
 */

defined( 'ABSPATH' ) || exit;

get_header();

$videos      = mc_get_clinic_videos( true );
$reviews     = mc_get_verified_testimonials( true );
$rev_summary = mc_get_reviews_summary();
$book_url    = mc_get_page_url( 'book-your-clinic-slot' );
?>

<section class="mc-dark-hero">
	<div class="mc-container" style="max-width:820px;text-align:center;">
		<div class="mc-breadcrumb-dark">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> / <span>Testimonials</span>
		</div>
		<span class="mc-pill-emerald"><?php echo esc_html( mc_pf( 'kicker', '★ ' . $rev_summary['rating'] . ' / 5.0 FROM ' . $rev_summary['count'] . '+ VERIFIED GRADUATES' ) ); ?></span>
		<h1><?php echo esc_html( mc_pf( 'h1', 'Maxis Healthcare Graduate Video & Written Testimonials' ) ); ?></h1>
		<p><?php echo esc_html( mc_pf( 'subtitle', 'Real, verified stories from nurses, doctors, career changers, and newly certified NHS phlebotomists trained at our West London clinic since 2005.' ) ); ?></p>
		<div style="margin-top:22px;">
			<a href="<?php echo esc_url( mc_pf( 'cta_url', $book_url ) ); ?>" class="mc-btn mc-btn-primary mc-btn-lg"><?php echo esc_html( mc_pf( 'cta_label', 'Book Your Clinic Slot →' ) ); ?></a>
		</div>
	</div>
</section>

<?php mc_render_classic_editor_content(); ?>

<?php if ( ! empty( $videos['testimonials'] ) ) : ?>
<section class="mc-section mc-section-dark">
	<div class="mc-container">
		<div class="mc-section-head">
			<span class="mc-section-kicker mc-kicker-light">Video Reviews</span>
			<h2 style="color:#FFFFFF;">Watch Real Graduate Video Testimonials</h2>
			<p style="color:#94A3B8;">Click any video below to play directly on this page.</p>
		</div>

		<div class="mc-video-grid">
			<?php foreach ( $videos['testimonials'] as $vid ) : ?>
				<div class="mc-yt-card mc-yt-card-dark">
					<div class="mc-yt-facade mc-media-dark-grade" data-yt-id="<?php echo esc_attr( $vid['id'] ); ?>" role="button" tabindex="0" aria-label="Play <?php echo esc_attr( $vid['title'] ); ?>">
						<img src="https://i.ytimg.com/vi/<?php echo esc_attr( $vid['id'] ); ?>/hqdefault.jpg" alt="<?php echo esc_attr( $vid['title'] ); ?>" loading="lazy">
						<div class="mc-yt-overlay mc-yt-overlay-sm">
							<span class="mc-play-btn mc-play-btn-sm">▶</span>
						</div>
					</div>
					<div class="mc-yt-card-body">
						<strong><?php echo esc_html( $vid['title'] ); ?></strong>
						<span><?php echo esc_html( $vid['subtitle'] ?? 'Verified Graduate Video' ); ?></span>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php endif; ?>

<section class="mc-section mc-section-surface">
	<div class="mc-container">
		<div class="mc-section-head">
			<span class="mc-section-kicker">Verified Written Feedback</span>
			<h2>All Verified Graduate Reviews (<?php echo esc_html( (string) count( $reviews ) ); ?>)</h2>
			<p>Authentic emails and reviews from Maxis Healthcare graduates working across NHS trusts, GP surgeries, and private clinics.</p>
		</div>

		<div class="mc-reviews-all-grid">
			<?php foreach ( $reviews as $rev ) : ?>
				<?php
				$words    = preg_split( '/\s+/', trim( (string) $rev['name'] ) );
				$initials = strtoupper( substr( (string) ( $words[0] ?? 'M' ), 0, 1 ) . substr( (string) ( $words[1] ?? '' ), 0, 1 ) );
				$stars    = str_repeat( '★', max( 1, min( 5, (int) ( $rev['rating'] ?? 5 ) ) ) );
				?>
				<article class="mc-greview-card">
					<div>
						<div class="mc-greview-top">
							<span class="mc-stars"><?php echo esc_html( $stars ); ?></span>
							<span class="mc-verified-pill">✓ VERIFIED</span>
						</div>
						<p class="mc-greview-text">“<?php echo esc_html( $rev['text'] ); ?>”</p>
					</div>
					<div class="mc-greview-foot">
						<div class="mc-greview-author">
							<span class="mc-avatar-circle"><?php echo esc_html( $initials ); ?></span>
							<div>
								<strong><?php echo esc_html( $rev['name'] ); ?></strong>
								<span><?php echo esc_html( $rev['role'] ); ?></span>
							</div>
						</div>
						<span class="mc-g-badge" aria-hidden="true">G</span>
					</div>
				</article>
			<?php endforeach; ?>
		</div>

		<div class="mc-dark-cta-banner" style="margin-top:42px;">
			<div>
				<h3>Ready to Write Your Own Success Story?</h3>
				<p>99.6% Pass Rate · Small groups (max 10) · 100% Iron-Clad Satisfaction Guarantee.</p>
			</div>
			<a href="<?php echo esc_url( $book_url ); ?>" class="mc-btn mc-btn-primary mc-btn-lg">Reserve Your Seat Today &rarr;</a>
		</div>
	</div>
</section>

<?php get_footer(); ?>
