<?php
/**
 * Front Page Template — 100% Dynamic Section-Toggled & Dashboard-Editable Homepage (v2.1.0)
 *
 * Every section can be toggled ON/OFF and all headings, copy, bullet lists,
 * curriculum modules, FAQs, and CTA links can be edited live under:
 *   WP Admin -> Clinic Bookings -> Homepage Builder
 *   (or via the shortcut box inside Pages -> Edit Home).
 *
 * @package MaxisClinic
 */

defined( 'ABSPATH' ) || exit;

get_header();

$s             = mc_get_settings();
$hc            = mc_get_home_config();
$courses       = mc_get_courses_list();
$upcoming      = mc_get_upcoming_bookable_slots( 5 );
$testimonials  = mc_get_verified_testimonials( true );
$rev_summary   = mc_get_reviews_summary();
$videos        = mc_get_clinic_videos( true );
$gallery_imgs  = mc_get_gallery_images();
$ukrlp_img     = file_exists( MC_DIR . '/assets/images/ukrlp-badge.png' ) ? MC_URI . '/assets/images/ukrlp-badge.png' : '';
$sfh_img       = file_exists( MC_DIR . '/assets/images/skills-for-health-badge.png' ) ? MC_URI . '/assets/images/skills-for-health-badge.png' : '';
$guar_cert_img = file_exists( MC_DIR . '/assets/images/guarantee-certificate.png' ) ? MC_URI . '/assets/images/guarantee-certificate.png' : '';
$courses_url   = get_post_type_archive_link( 'mc_course' ) ?: home_url( '/courses/' );
$book_url      = mc_get_page_url( 'book-your-clinic-slot' );

// Top hero dual videos: Primary Training Video + Second Video Review right at the start.
$hero_video_1  = $videos['featured'] ?? array( 'id' => '74Z9CN90LTM', 'title' => 'Maxis Healthcare — In-Clinic Phlebotomy Training' );
$all_vid_revs  = $videos['testimonials'] ?? array();
$hero_video_2  = ! empty( $all_vid_revs[0] ) ? $all_vid_revs[0] : array( 'id' => '_XHRNhtFCQk', 'title' => 'David — Nurse at Royal London Hospital', 'subtitle' => 'Verified Graduate Video Review' );
$more_vid_revs = count( $all_vid_revs ) > 1 ? array_slice( $all_vid_revs, 1 ) : $all_vid_revs;

$sec_on = static function ( $key ) use ( $hc ) {
	return '1' === (string) ( $hc[ $key ]['enabled'] ?? '1' );
};
?>

<?php if ( $sec_on( 'hero' ) ) : ?>
	<?php
	$h            = $hc['hero'];
	$hero_bullets = mc_split_lines( $h['bullets'] );
	?>
<!-- 1. DARK HIGH-CONTRAST HERO WITH PRIMARY TRAINING VIDEO + SECOND VIDEO REVIEW RIGHT AT TOP -->
<section class="mc-dark-hero mc-home-hero">
	<div class="mc-container">
		<div class="mc-hero-grid" style="align-items:center;">
			<!-- Left Value Proposition -->
			<div>
				<?php if ( ! empty( $h['eyebrow'] ) ) : ?>
					<span class="mc-pill-emerald"><?php echo esc_html( $h['eyebrow'] ); ?></span>
				<?php endif; ?>
				<h1 style="font-size:clamp(36px,4.5vw,54px);margin:16px 0 18px;line-height:1.08;">
					<?php echo esc_html( $h['title_prefix'] ); ?>
					<?php if ( ! empty( $h['title_highlight'] ) ) : ?>
						<span><?php echo esc_html( $h['title_highlight'] ); ?></span>
					<?php endif; ?>
				</h1>
				<?php if ( ! empty( $h['lead'] ) ) : ?>
					<p style="font-size:17px;color:#CBD5E1;max-width:560px;margin:0 0 22px;line-height:1.68;">
						<?php echo esc_html( $h['lead'] ); ?>
					</p>
				<?php endif; ?>

				<?php if ( ! empty( $hero_bullets ) ) : ?>
					<ul class="mc-dark-hero-checks">
						<?php foreach ( $hero_bullets as $bl ) : ?>
							<li><?php echo esc_html( $bl ); ?></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>

				<div class="mc-hero-cta-row" style="margin-top:26px;">
					<?php if ( ! empty( $h['cta1_label'] ) ) : ?>
						<a href="<?php echo esc_url( $h['cta1_url'] ?: $book_url ); ?>" class="mc-btn mc-btn-primary mc-btn-lg">
							<?php echo esc_html( $h['cta1_label'] ); ?>
						</a>
					<?php endif; ?>
					<?php if ( ! empty( $h['cta2_label'] ) ) : ?>
						<a href="<?php echo esc_url( $h['cta2_url'] ?: '#upcoming-dates' ); ?>" class="mc-btn mc-btn-dark-outline mc-btn-lg">
							<?php echo esc_html( $h['cta2_label'] ); ?>
						</a>
					<?php endif; ?>
				</div>

				<?php if ( ! empty( $h['warn_label'] ) ) : ?>
					<div style="display:flex;flex-wrap:wrap;gap:10px;align-items:center;margin-top:16px;">
						<a href="<?php echo esc_url( $h['warn_url'] ?: mc_get_page_url( 'fake-trainer' ) ); ?>" class="mc-hero-warn-link"><?php echo esc_html( $h['warn_label'] ); ?></a>
					</div>
				<?php endif; ?>
			</div>

			<!-- Right Column: 1:1 Auto-Rotating Image & Video Carousel Slider -->
			<?php
			$slides = ! empty( $h['slides'] ) && is_array( $h['slides'] ) ? $h['slides'] : array();
			if ( empty( $slides ) ) {
				$slides = array(
					array(
						'type'      => 'video',
						'media_url' => 'https://www.youtube.com/watch?v=' . $hero_video_1['id'],
						'title'     => $hero_video_1['title'],
						'badge'     => '▶ TRAINING VIDEO',
						'link_url'  => $book_url,
					),
					array(
						'type'      => 'video',
						'media_url' => 'https://www.youtube.com/watch?v=' . $hero_video_2['id'],
						'title'     => $hero_video_2['title'],
						'badge'     => '★ GRADUATE REVIEW',
						'link_url'  => mc_get_page_url( 'testimonials' ),
					),
				);
				foreach ( array_slice( $gallery_imgs, 0, 2 ) as $gi ) {
					$slides[] = array(
						'type'      => 'image',
						'media_url' => $gi['full'],
						'title'     => $gi['caption'] ?: 'In-Clinic Phlebotomy Training',
						'badge'     => '📷 CLINIC GALLERY',
						'link_url'  => $courses_url,
					);
				}
			}

			$extract_yt = static function ( $url ) {
				if ( preg_match( '~(?:youtube\.com/(?:watch\?v=|embed/|shorts/)|youtu\.be/)([A-Za-z0-9_-]{11})~', (string) $url, $m ) ) {
					return $m[1];
				}
				return '';
			};
			?>
			<div class="mc-hero-carousel" id="mc-hero-carousel" aria-roledescription="carousel" aria-label="Featured Training Media">
				<div class="mc-hc-viewport">
					<?php foreach ( $slides as $idx => $sl ) : ?>
						<?php
						$s_type  = ( isset( $sl['type'] ) && 'video' === $sl['type'] ) ? 'video' : 'image';
						$m_url   = $sl['media_url'] ?? '';
						$yt_id   = ( 'video' === $s_type ) ? $extract_yt( $m_url ) : '';
						$s_title = $sl['title'] ?? '';
						$s_badge = $sl['badge'] ?? '';
						$s_link  = $sl['link_url'] ?? '';
						?>
						<div class="mc-hc-slide <?php echo 0 === $idx ? 'is-active' : ''; ?>" data-slide-index="<?php echo esc_attr( (string) $idx ); ?>">
							<?php if ( 'video' === $s_type && $yt_id ) : ?>
								<div class="mc-yt-facade mc-hc-media" data-yt-id="<?php echo esc_attr( $yt_id ); ?>" role="button" tabindex="0" aria-label="Play <?php echo esc_attr( $s_title ?: 'Training Video' ); ?>">
									<img src="https://i.ytimg.com/vi/<?php echo esc_attr( $yt_id ); ?>/hqdefault.jpg" alt="<?php echo esc_attr( $s_title ); ?>">
									<div class="mc-yt-overlay">
										<?php if ( $s_badge ) : ?><span class="mc-video-top-pill"><?php echo esc_html( $s_badge ); ?></span><?php else : ?><span></span><?php endif; ?>
										<span class="mc-play-btn">▶</span>
										<div class="mc-hc-caption">
											<?php if ( $s_title ) : ?><strong><?php echo esc_html( $s_title ); ?></strong><?php endif; ?>
											<?php if ( $s_link ) : ?>
												<a href="<?php echo esc_url( $s_link ); ?>" class="mc-hc-link" onclick="event.stopPropagation();">Learn More &rarr;</a>
											<?php endif; ?>
										</div>
									</div>
								</div>
							<?php elseif ( 'video' === $s_type ) : ?>
								<div class="mc-hc-media mc-hc-video-native">
									<video src="<?php echo esc_url( $m_url ); ?>" controls playsinline preload="metadata"></video>
									<?php if ( $s_badge ) : ?><span class="mc-video-top-pill mc-hc-float-badge"><?php echo esc_html( $s_badge ); ?></span><?php endif; ?>
									<?php if ( $s_title || $s_link ) : ?>
										<div class="mc-hc-caption mc-hc-caption-bar">
											<?php if ( $s_title ) : ?><strong><?php echo esc_html( $s_title ); ?></strong><?php endif; ?>
											<?php if ( $s_link ) : ?><a href="<?php echo esc_url( $s_link ); ?>" class="mc-hc-link">Open &rarr;</a><?php endif; ?>
										</div>
									<?php endif; ?>
								</div>
							<?php else : ?>
								<div class="mc-hc-media">
									<?php if ( $s_link ) : ?><a href="<?php echo esc_url( $s_link ); ?>" class="mc-hc-img-link"><?php endif; ?>
										<img src="<?php echo esc_url( $m_url ); ?>" alt="<?php echo esc_attr( $s_title ); ?>">
									<?php if ( $s_link ) : ?></a><?php endif; ?>
									<div class="mc-hc-img-overlay">
										<?php if ( $s_badge ) : ?><span class="mc-video-top-pill"><?php echo esc_html( $s_badge ); ?></span><?php else : ?><span></span><?php endif; ?>
										<?php if ( $s_title || $s_link ) : ?>
											<div class="mc-hc-caption">
												<?php if ( $s_title ) : ?><strong><?php echo esc_html( $s_title ); ?></strong><?php endif; ?>
												<?php if ( $s_link ) : ?><a href="<?php echo esc_url( $s_link ); ?>" class="mc-hc-link">View Details &rarr;</a><?php endif; ?>
											</div>
										<?php endif; ?>
									</div>
								</div>
							<?php endif; ?>
						</div>
					<?php endforeach; ?>
				</div>

				<?php if ( count( $slides ) > 1 ) : ?>
					<button type="button" class="mc-hc-arrow mc-hc-prev" aria-label="Previous slide">&#8249;</button>
					<button type="button" class="mc-hc-arrow mc-hc-next" aria-label="Next slide">&#8250;</button>
					<div class="mc-hc-dots" role="tablist" aria-label="Slide controls">
						<?php foreach ( $slides as $idx => $sl ) : ?>
							<button type="button" class="mc-hc-dot <?php echo 0 === $idx ? 'is-active' : ''; ?>" data-goto="<?php echo esc_attr( (string) $idx ); ?>" aria-label="Go to slide <?php echo esc_attr( (string) ( $idx + 1 ) ); ?>"></button>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>
		</div>

		<?php
		$hero_notices = ! empty( $h['notices'] ) && is_array( $h['notices'] ) ? $h['notices'] : array();
		if ( empty( $hero_notices ) && ! empty( $h['notice_text'] ) ) {
			$hero_notices = array(
				array(
					'badge' => $h['notice_badge'] ?? 'LIMITED OFFER',
					'text'  => $h['notice_text'],
					'url'   => $h['notice_url'] ?? $book_url,
				),
			);
		}
		if ( ! empty( $hero_notices ) ) :
			?>
			<div class="mc-full-notice-bar" id="mc-full-notice-bar" aria-live="polite">
				<div class="mc-notice-track">
					<?php foreach ( $hero_notices as $n_idx => $nt ) : ?>
						<a href="<?php echo esc_url( ! empty( $nt['url'] ) ? $nt['url'] : $book_url ); ?>" class="mc-notice-item <?php echo 0 === $n_idx ? 'is-active' : ''; ?>">
							<?php if ( ! empty( $nt['badge'] ) ) : ?>
								<span class="mc-notice-badge"><span class="mc-notice-pulse" aria-hidden="true"></span><?php echo esc_html( $nt['badge'] ); ?></span>
							<?php endif; ?>
							<span class="mc-notice-copy"><?php echo esc_html( $nt['text'] ); ?></span>
							<span class="mc-notice-cta">View Offer &rarr;</span>
						</a>
					<?php endforeach; ?>
				</div>
				<?php if ( count( $hero_notices ) > 1 ) : ?>
					<div class="mc-notice-controls">
						<button type="button" class="mc-notice-nav mc-notice-prev" aria-label="Previous notice">&#8249;</button>
						<span class="mc-notice-count">1 / <?php echo esc_html( (string) count( $hero_notices ) ); ?></span>
						<button type="button" class="mc-notice-nav mc-notice-next" aria-label="Next notice">&#8250;</button>
					</div>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
	<script>
	(function(){
		var nbar = document.getElementById('mc-full-notice-bar');
		if (!nbar) return;
		var items = nbar.querySelectorAll('.mc-notice-item');
		if (items.length < 2) return;
		var countEl = nbar.querySelector('.mc-notice-count');
		var cur = 0, nTimer = null, nPaused = false;
		function showNotice(idx) {
			items[cur].classList.remove('is-active');
			cur = (idx + items.length) % items.length;
			items[cur].classList.add('is-active');
			if (countEl) countEl.textContent = (cur + 1) + ' / ' + items.length;
		}
		function startN() {
			if (nTimer) clearInterval(nTimer);
			if (!nPaused) nTimer = setInterval(function(){ showNotice(cur + 1); }, 4200);
		}
		var prevN = nbar.querySelector('.mc-notice-prev');
		var nextN = nbar.querySelector('.mc-notice-next');
		if (prevN) prevN.addEventListener('click', function(e){ e.preventDefault(); showNotice(cur - 1); startN(); });
		if (nextN) nextN.addEventListener('click', function(e){ e.preventDefault(); showNotice(cur + 1); startN(); });
		nbar.addEventListener('mouseenter', function(){ nPaused = true; if (nTimer) clearInterval(nTimer); });
		nbar.addEventListener('mouseleave', function(){ nPaused = false; startN(); });
		startN();
	})();
	</script>
	<script>
	(function(){
		var box = document.getElementById('mc-hero-carousel');
		if (!box) return;
		var slides = box.querySelectorAll('.mc-hc-slide');
		var dots = box.querySelectorAll('.mc-hc-dot');
		if (slides.length < 2) return;
		var cur = 0, timer = null, paused = false;

		function goTo(n) {
			slides[cur].classList.remove('is-active');
			if (dots[cur]) dots[cur].classList.remove('is-active');
			cur = (n + slides.length) % slides.length;
			slides[cur].classList.add('is-active');
			if (dots[cur]) dots[cur].classList.add('is-active');
		}
		function start() {
			stop();
			if (!paused) timer = setInterval(function(){ goTo(cur + 1); }, 4500);
		}
		function stop() {
			if (timer) { clearInterval(timer); timer = null; }
		}

		var prev = box.querySelector('.mc-hc-prev');
		var next = box.querySelector('.mc-hc-next');
		if (prev) prev.addEventListener('click', function(){ goTo(cur - 1); start(); });
		if (next) next.addEventListener('click', function(){ goTo(cur + 1); start(); });
		dots.forEach(function(d){
			d.addEventListener('click', function(){ goTo(parseInt(d.getAttribute('data-goto'), 10) || 0); start(); });
		});

		box.addEventListener('mouseenter', function(){ paused = true; stop(); });
		box.addEventListener('mouseleave', function(){
			if (!box.querySelector('iframe')) { paused = false; start(); }
		});
		box.addEventListener('click', function(e){
			if (e.target.closest('.mc-yt-facade')) { paused = true; stop(); }
		});
		box.querySelectorAll('video').forEach(function(v){
			v.addEventListener('play', function(){ paused = true; stop(); });
			v.addEventListener('pause', function(){ paused = false; start(); });
		});

		var sx = 0;
		box.addEventListener('touchstart', function(e){ sx = e.touches[0].clientX; }, { passive: true });
		box.addEventListener('touchend', function(e){
			var dx = e.changedTouches[0].clientX - sx;
			if (Math.abs(dx) > 40) { goTo(dx < 0 ? cur + 1 : cur - 1); start(); }
		}, { passive: true });

		start();
	})();
	</script>
</section>
</section>
<?php endif; ?>

<?php if ( $sec_on( 'trust_strip' ) ) : ?>
	<?php $ts = $hc['trust_strip']; ?>
<!-- 2. TRUST & ACCREDITATION STRIP (FULL-WIDTH LIGHT BANNER DIRECTLY UNDER HERO) -->
<section class="mc-home-trust-strip" aria-label="Trust and Accreditation">
	<div class="mc-container">
		<div class="mc-home-trust-grid">
			<div class="mc-trust-item">
				<span class="mc-trust-icon mc-trust-icon--gold" aria-hidden="true">
					<svg width="20" height="20" viewBox="0 0 24 24" fill="currentColor"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
				</span>
				<div class="mc-trust-body">
					<strong><?php echo esc_html( $ts['item1_t'] ); ?></strong>
					<span><?php echo esc_html( $ts['item1_s'] ); ?></span>
				</div>
			</div>

			<div class="mc-trust-item">
				<span class="mc-trust-icon" aria-hidden="true">
					<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="M9 12l2 2 4-4"/></svg>
				</span>
				<div class="mc-trust-body">
					<strong><?php echo esc_html( $ts['item2_t'] ); ?></strong>
					<span><?php echo esc_html( $ts['item2_s'] ); ?></span>
				</div>
			</div>

			<div class="mc-trust-item">
				<span class="mc-trust-icon" aria-hidden="true">
					<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
				</span>
				<div class="mc-trust-body">
					<strong><?php echo esc_html( $ts['item3_t'] ); ?></strong>
					<span><?php echo esc_html( $ts['item3_s'] ); ?></span>
				</div>
			</div>

			<div class="mc-trust-item">
				<span class="mc-trust-icon" aria-hidden="true">
					<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="7"/><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"/></svg>
				</span>
				<div class="mc-trust-body">
					<strong><?php echo esc_html( $ts['item4_t'] ); ?></strong>
					<span><?php echo esc_html( $ts['item4_s'] ); ?></span>
				</div>
			</div>
		</div>
	</div>
</section>
<?php endif; ?>

<?php if ( $sec_on( 'why_train' ) ) : ?>
	<?php
	$wt        = $hc['why_train'];
	$why_icons = array(
		1 => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>',
		2 => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/></svg>',
		3 => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="4" width="18" height="14" rx="2"/><path d="M8 21h8"/><path d="M12 18v3"/><path d="M9 11l2 2 4-4"/></svg>',
		4 => '<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><line x1="19" y1="8" x2="19" y2="14"/><line x1="22" y1="11" x2="16" y2="11"/></svg>',
	);
	?>
<!-- 3. COURSE OVERVIEW & KEY HIGHLIGHTS (4-COLUMN ICON GRID) -->
<section class="mc-section mc-home-why-section">
	<div class="mc-container">
		<div class="mc-section-head">
			<?php if ( ! empty( $wt['kicker'] ) ) : ?>
				<span class="mc-section-kicker"><?php echo esc_html( $wt['kicker'] ); ?></span>
			<?php endif; ?>
			<h2><?php echo esc_html( $wt['title_prefix'] ); ?> <span><?php echo esc_html( $wt['title_highlight'] ); ?></span></h2>
			<?php if ( ! empty( $wt['subtitle'] ) ) : ?>
				<p><?php echo esc_html( $wt['subtitle'] ); ?></p>
			<?php endif; ?>
		</div>

		<div class="mc-home-why-grid">
			<?php for ( $i = 1; $i <= 4; $i++ ) : ?>
				<article class="mc-why-card">
					<div class="mc-why-card-top">
						<span class="mc-why-icon" aria-hidden="true"><?php echo $why_icons[ $i ]; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
						<span class="mc-why-num" aria-hidden="true">0<?php echo (int) $i; ?></span>
					</div>
					<h3><?php echo esc_html( $wt[ 'card' . $i . '_t' ] ); ?></h3>
					<p><?php echo esc_html( $wt[ 'card' . $i . '_d' ] ); ?></p>
					<?php if ( ! empty( $wt[ 'card' . $i . '_tag' ] ) ) : ?>
						<span class="mc-why-tag"><?php echo esc_html( $wt[ 'card' . $i . '_tag' ] ); ?></span>
					<?php endif; ?>
				</article>
			<?php endfor; ?>
		</div>
	</div>
</section>
<?php endif; ?>

<?php if ( $sec_on( 'upcoming_dates' ) ) : ?>
	<?php $ud = $hc['upcoming_dates']; ?>
<!-- 4. UPCOMING UK COURSE DATES & LOCATIONS (HIGH-CONVERTING FILTERABLE BOOKING TABLE) -->
<section class="mc-section mc-section-surface" id="upcoming-dates">
	<div class="mc-container">
		<div class="mc-section-head">
			<?php if ( ! empty( $ud['kicker'] ) ) : ?>
				<span class="mc-section-kicker"><?php echo esc_html( $ud['kicker'] ); ?></span>
			<?php endif; ?>
			<h2><?php echo esc_html( $ud['title_prefix'] ); ?> <span><?php echo esc_html( $ud['title_highlight'] ); ?></span></h2>
			<?php if ( ! empty( $ud['subtitle'] ) ) : ?>
				<p><?php echo esc_html( $ud['subtitle'] ); ?></p>
			<?php endif; ?>
		</div>

		<?php
		$hd_cfg     = function_exists( 'mc_get_home_dates_table_config' ) ? mc_get_home_dates_table_config() : array( 'use_custom' => '0' );
		$use_custom = ( '1' === ( $hd_cfg['use_custom'] ?? '0' ) && ! empty( $hd_cfg['rows'] ) );
		?>

		<div class="mc-ppc-filters" role="group" aria-label="Filter upcoming dates by city">
			<button type="button" class="mc-ppc-filter is-active" data-filter="london"><?php echo esc_html( ! empty( $hd_cfg['filter_label'] ) ? $hd_cfg['filter_label'] : 'London (West London W7)' ); ?></button>
			<?php if ( ! empty( $hd_cfg['filter_note'] ) ) : ?>
				<span class="mc-london-soon-note"><?php echo esc_html( $hd_cfg['filter_note'] ); ?></span>
			<?php endif; ?>
		</div>

		<?php
		$schedule_rows = array();
		if ( $use_custom ) {
			foreach ( $hd_cfg['rows'] as $cr ) {
				$avail_txt = trim( (string) ( $cr['avail'] ?? '10 Seats Left' ) );
				if ( is_numeric( $avail_txt ) ) {
					$avail_txt .= ' Seats Left';
				}
				preg_match( '/\d+/', $avail_txt, $m_num );
				$rem_num = isset( $m_num[0] ) ? (int) $m_num[0] : 10;

				$schedule_rows[] = array(
					'city_key'  => 'london',
					'location'  => $cr['location'] ?? '',
					'pathway'   => $cr['pathway'] ?? '',
					'date'      => $cr['date'] ?? '',
					'time'      => $cr['time'] ?? '',
					'orig'      => $cr['orig'] ?? '',
					'offer'     => $cr['offer'] ?? '',
					'avail_txt' => $avail_txt,
					'remaining' => $rem_num,
					'course_id' => absint( $cr['course_id'] ?? 0 ),
					'raw_date'  => '',
					'slot_id'   => 0,
					'btn_label' => ! empty( $cr['btn_label'] ) ? $cr['btn_label'] : ( $ud['btn_label'] ?: 'Book Now →' ),
					'btn_url'   => $cr['btn_url'] ?? '',
				);
			}
		} else {
			$home_slots = mc_get_upcoming_bookable_slots( 8 );
			$med_c      = $courses[0] ?? null;
			$nonmed_c   = $courses[1] ?? null;
			$med_id     = $med_c ? (int) $med_c['id'] : 0;
			$nonmed_id  = $nonmed_c ? (int) $nonmed_c['id'] : $med_id;
			$med_price  = $med_c ? '£' . number_format( (float) $med_c['price'], 0 ) : '£187';
			$non_price  = $nonmed_c ? '£' . number_format( (float) $nonmed_c['price'], 0 ) : '£227';

			foreach ( array_slice( $home_slots, 0, 4 ) as $idx => $sl ) {
				$is_nonmed       = ( 1 === $idx % 2 );
				$rem             = (int) $sl['remaining'];
				$schedule_rows[] = array(
					'city_key'  => 'london',
					'location'  => 'London — West London Clinic',
					'pathway'   => $is_nonmed ? 'Non-Medical Beginners + Advance' : 'Medical Background Fast-Track',
					'date'      => $sl['nice_date'],
					'time'      => $sl['time_label'],
					'orig'      => $is_nonmed ? '£299' : '£249',
					'offer'     => $is_nonmed ? $non_price : $med_price,
					'avail_txt' => $rem . ' Seats Left',
					'remaining' => $rem,
					'course_id' => $is_nonmed ? $nonmed_id : $med_id,
					'raw_date'  => $sl['date'],
					'slot_id'   => (int) $sl['id'],
					'btn_label' => $ud['btn_label'] ?: 'Book Now →',
					'btn_url'   => '',
				);
			}
		}
		?>

		<div class="mc-ppc-table-wrap mc-home-schedule-wrap">
			<table class="mc-ppc-table mc-home-schedule-table">
				<thead>
					<tr>
						<th>Location / Venue</th>
						<th>Course Date</th>
						<th>Course Fee</th>
						<th>Availability</th>
						<th>Action</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $schedule_rows as $row ) : ?>
						<?php
						$rem      = (int) $row['remaining'];
						$is_crit  = $rem <= 3;
						$is_amber = $rem > 3 && $rem <= 5;
						$pill_cls = $is_crit ? 'is-crit' : ( $is_amber ? 'is-low' : 'is-open-seats' );
						?>
						<tr data-row-type="<?php echo esc_attr( $row['city_key'] ); ?>">
							<td data-label="Location / Venue">
								<strong><?php echo esc_html( $row['location'] ); ?></strong>
								<div class="mc-td-sub"><?php echo esc_html( $row['pathway'] ); ?></div>
							</td>
							<td data-label="Course Date">
								<div class="mc-td-val">
									<strong><?php echo esc_html( $row['date'] ); ?></strong>
									<div class="mc-td-sub"><?php echo esc_html( $row['time'] ); ?></div>
								</div>
							</td>
							<td data-label="Course Fee">
								<div class="mc-td-val mc-td-val-price">
									<?php if ( ! empty( $row['orig'] ) ) : ?>
										<span class="mc-price-strike"><?php echo esc_html( $row['orig'] ); ?></span>
									<?php endif; ?>
									<strong class="mc-price-offer"><?php echo esc_html( $row['offer'] ); ?></strong>
								</div>
							</td>
							<td data-label="Availability">
								<span class="mc-avail-pill <?php echo esc_attr( $pill_cls ); ?>">
									<?php echo esc_html( $row['avail_txt'] ); ?>
								</span>
							</td>
							<td data-label="Action">
								<?php if ( ! empty( $row['btn_url'] ) ) : ?>
									<a href="<?php echo esc_url( $row['btn_url'] ); ?>" class="mc-btn mc-btn-primary mc-btn-sm">
										<?php echo esc_html( $row['btn_label'] ); ?>
									</a>
								<?php else : ?>
									<button type="button" class="mc-btn mc-btn-primary mc-btn-sm" data-open-booking="1" data-course-id="<?php echo esc_attr( (string) $row['course_id'] ); ?>" data-date="<?php echo esc_attr( $row['raw_date'] ); ?>" data-slot-id="<?php echo esc_attr( (string) $row['slot_id'] ); ?>">
										<?php echo esc_html( $row['btn_label'] ); ?>
									</button>
								<?php endif; ?>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</div>
</section>
<?php endif; ?>

<?php if ( $sec_on( 'curriculum' ) ) : ?>
	<?php $cu = $hc['curriculum']; ?>
<!-- 5. WHAT YOU WILL LEARN (COMPLETE PHLEBOTOMY COURSE CURRICULUM — 6-MODULE ACCORDION) -->
<section class="mc-section mc-home-curriculum-section" id="course-curriculum">
	<div class="mc-container">
		<div class="mc-section-head">
			<?php if ( ! empty( $cu['kicker'] ) ) : ?>
				<span class="mc-section-kicker"><?php echo esc_html( $cu['kicker'] ); ?></span>
			<?php endif; ?>
			<h2><?php echo esc_html( $cu['title_prefix'] ); ?> <span><?php echo esc_html( $cu['title_highlight'] ); ?></span></h2>
			<?php if ( ! empty( $cu['subtitle'] ) ) : ?>
				<p><?php echo esc_html( $cu['subtitle'] ); ?></p>
			<?php endif; ?>
		</div>

		<div class="mc-faq-list mc-curriculum-list">
			<?php for ( $i = 1; $i <= 6; $i++ ) : ?>
				<?php
				$m_title = $cu[ 'mod' . $i . '_t' ] ?? '';
				$m_desc  = $cu[ 'mod' . $i . '_d' ] ?? '';
				$m_tags  = array_filter( array_map( 'trim', explode( ',', (string) ( $cu[ 'mod' . $i . '_tags' ] ?? '' ) ) ) );
				if ( '' === trim( (string) $m_title ) ) {
					continue;
				}
				?>
				<div class="mc-faq-item mc-curr-item<?php echo 1 === $i ? ' is-open' : ''; ?>">
					<button type="button" class="mc-faq-q mc-curr-q" aria-expanded="<?php echo 1 === $i ? 'true' : 'false'; ?>">
						<span class="mc-curr-head">
							<span class="mc-curr-badge">0<?php echo (int) $i; ?></span>
							<span class="mc-curr-title"><?php echo esc_html( $m_title ); ?></span>
						</span>
						<span class="mc-curr-toggle" aria-hidden="true">+</span>
					</button>
					<div class="mc-faq-a mc-curr-a">
						<p><?php echo esc_html( $m_desc ); ?></p>
						<?php if ( ! empty( $m_tags ) ) : ?>
							<div class="mc-curr-tags">
								<?php foreach ( $m_tags as $tg ) : ?>
									<span><?php echo esc_html( $tg ); ?></span>
								<?php endforeach; ?>
							</div>
						<?php endif; ?>
					</div>
				</div>
			<?php endfor; ?>
		</div>
	</div>
</section>
<?php endif; ?>

<?php if ( $sec_on( 'career' ) ) : ?>
	<?php
	$ca            = $hc['career'];
	$left_bullets  = mc_split_lines( $ca['left_bullets'] );
	$right_bullets = mc_split_lines( $ca['right_bullets'] );
	?>
<!-- 6. WHO IS THIS COURSE FOR & CAREER OPPORTUNITIES (DARK HIGH-CONTRAST 2-COLUMN SPLIT) -->
<section class="mc-section mc-section-dark mc-home-career-section" id="who-should-enrol">
	<div class="mc-container">
		<div class="mc-section-head">
			<?php if ( ! empty( $ca['kicker'] ) ) : ?>
				<span class="mc-section-kicker mc-kicker-light"><?php echo esc_html( $ca['kicker'] ); ?></span>
			<?php endif; ?>
			<h2 style="color:#FFFFFF;"><?php echo esc_html( $ca['title_prefix'] ); ?> <span><?php echo esc_html( $ca['title_highlight'] ); ?></span></h2>
			<?php if ( ! empty( $ca['subtitle'] ) ) : ?>
				<p style="color:#94A3B8;"><?php echo esc_html( $ca['subtitle'] ); ?></p>
			<?php endif; ?>
		</div>

		<div class="mc-career-split-grid">
			<div class="mc-career-panel">
				<div class="mc-career-panel-head">
					<span class="mc-career-icon" aria-hidden="true">
						<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
					</span>
					<div>
						<span class="mc-career-kicker"><?php echo esc_html( $ca['left_kicker'] ); ?></span>
						<h3><?php echo esc_html( $ca['left_title'] ); ?></h3>
					</div>
				</div>

				<ul class="mc-career-list">
					<?php foreach ( $left_bullets as $lb ) : ?>
						<li><?php echo esc_html( $lb ); ?></li>
					<?php endforeach; ?>
				</ul>

				<div class="mc-career-foot-strip">
					<strong><?php echo esc_html( $ca['left_foot_t'] ); ?></strong>
					<span><?php echo esc_html( $ca['left_foot_s'] ); ?></span>
				</div>
			</div>

			<div class="mc-career-panel mc-career-panel--accent">
				<div class="mc-career-panel-head">
					<span class="mc-career-icon" aria-hidden="true">
						<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="7" width="20" height="14" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>
					</span>
					<div>
						<span class="mc-career-kicker"><?php echo esc_html( $ca['right_kicker'] ); ?></span>
						<h3><?php echo esc_html( $ca['right_title'] ); ?></h3>
					</div>
				</div>

				<ul class="mc-career-list">
					<?php foreach ( $right_bullets as $rb ) : ?>
						<li><?php echo esc_html( $rb ); ?></li>
					<?php endforeach; ?>
				</ul>

				<div class="mc-salary-strip">
					<div>
						<small><?php echo esc_html( $ca['sal1_label'] ); ?></small>
						<strong><?php echo esc_html( $ca['sal1_val'] ); ?></strong>
					</div>
					<div>
						<small><?php echo esc_html( $ca['sal2_label'] ); ?></small>
						<strong><?php echo esc_html( $ca['sal2_val'] ); ?></strong>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<?php endif; ?>

<?php if ( $sec_on( 'reviews' ) ) : ?>
	<?php $rv = $hc['reviews']; ?>
<!-- 7. STUDENT REVIEWS & SUCCESS STORIES (DASHBOARD-MANAGED AUTO-SLIDE DRAG CAROUSEL) -->
<section class="mc-section mc-section-surface mc-home-stories-section" id="uk-graduate-reviews">
	<div class="mc-container">
		<div class="mc-section-head">
			<?php if ( ! empty( $rv['kicker'] ) ) : ?>
				<span class="mc-section-kicker"><?php echo esc_html( $rv['kicker'] ); ?></span>
			<?php endif; ?>
			<h2><?php echo esc_html( $rv['title_prefix'] ); ?> <span><?php echo esc_html( $rv['title_highlight'] ); ?></span></h2>
			<?php if ( ! empty( $rv['subtitle'] ) ) : ?>
				<p><?php echo esc_html( $rv['subtitle'] ); ?></p>
			<?php endif; ?>

			<div class="mc-stories-summary-pill" aria-label="Verified Google Reviews Summary">
				<span class="mc-g-badge" aria-hidden="true">G</span>
				<span class="mc-story-stars" aria-hidden="true">★★★★★</span>
				<strong><?php echo esc_html( $rev_summary['rating'] ); ?> / 5.0</strong>
				<span>Based on <?php echo esc_html( $rev_summary['count'] ); ?> Verified Student Reviews</span>
			</div>
		</div>

		<div class="mc-greviews-slider-wrap mc-drag-carousel" data-autoplay="5000">
			<div class="mc-stories-viewport">
				<div class="mc-stories-carousel-track">
					<?php foreach ( $testimonials as $rev ) : ?>
						<?php
						$words    = preg_split( '/\s+/', trim( (string) $rev['name'] ) );
						$initials = strtoupper( substr( (string) ( $words[0] ?? 'M' ), 0, 1 ) . substr( (string) ( $words[1] ?? '' ), 0, 1 ) );
						$stars    = str_repeat( '★', max( 1, min( 5, (int) ( $rev['rating'] ?? 5 ) ) ) );
						?>
						<article class="mc-story-card mc-greview-card">
							<div class="mc-story-top">
								<span class="mc-story-stars" aria-label="<?php echo esc_attr( (string) ( $rev['rating'] ?? 5 ) ); ?> out of 5 stars"><?php echo esc_html( $stars ); ?></span>
								<span class="mc-verified-pill">✓ Verified Graduate</span>
							</div>
							<p class="mc-story-quote">“<?php echo esc_html( $rev['text'] ); ?>”</p>
							<div class="mc-story-foot">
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
			</div>

			<div class="mc-carousel-controls">
				<button type="button" class="mc-carousel-btn mc-rev-prev" aria-label="Previous student reviews">&lsaquo;</button>
				<div class="mc-carousel-dots" aria-label="Review slides"></div>
				<button type="button" class="mc-carousel-btn mc-rev-next" aria-label="Next student reviews">&rsaquo;</button>
			</div>
		</div>

		<?php if ( ! empty( $rv['cta_label'] ) ) : ?>
			<div style="text-align:center;margin-top:26px;">
				<a href="<?php echo esc_url( $rv['cta_url'] ?: mc_get_page_url( 'testimonials' ) ); ?>" class="mc-btn mc-btn-outline">
					<?php echo esc_html( $rv['cta_label'] ); ?>
				</a>
			</div>
		<?php endif; ?>
	</div>
</section>
<?php endif; ?>

<?php if ( $sec_on( 'featured_courses' ) ) : ?>
	<?php $fc = $hc['featured_courses']; ?>
<!-- FEATURED CAREER-READY PHLEBOTOMY COURSES + ELIGIBILITY CHECKER -->
<section class="mc-section" id="featured-courses">
	<div class="mc-container">
		<?php if ( '1' === (string) ( $fc['show_eligibility'] ?? '1' ) ) : ?>
			<div class="mc-elig-card">
				<div class="mc-elig-head">
					<div>
						<span class="mc-section-kicker" style="margin-bottom:2px;">Instant Course Matcher</span>
						<h3 style="font-size:20px;margin:0;">Check Your Eligibility in 5 Seconds</h3>
					</div>
					<form class="mc-elig-form" data-med-id="<?php echo esc_attr( (string) ( $courses[0]['id'] ?? 0 ) ); ?>" data-nonmed-id="<?php echo esc_attr( (string) ( $courses[1]['id'] ?? 0 ) ); ?>">
						<label class="screen-reader-text" for="mc-elig-home">Select Your Background</label>
						<select id="mc-elig-home" class="mc-elig-select">
							<option value="">Select your current qualification / background...</option>
							<option value="medical">Doctor / Junior Doctor / Overseas Medical Graduate</option>
							<option value="medical">Registered Nurse / Midwife / Dental Nurse</option>
							<option value="medical">Paramedic / Ambulance Practitioner</option>
							<option value="medical">Healthcare Assistant (HCA) / GP Surgery Staff</option>
							<option value="medical">Pharmacist / Biomedical Scientist / Lab Technician</option>
							<option value="nonmedical">Complete Beginner (Zero Medical Experience)</option>
							<option value="nonmedical">Career Changer / Sports / Gym / Non-Medical</option>
						</select>
						<button type="submit" class="mc-btn mc-btn-primary mc-btn-sm">Check Eligibility &rarr;</button>
					</form>
				</div>
				<div class="mc-elig-result" hidden></div>
			</div>
		<?php endif; ?>

		<div class="mc-section-head-split">
			<div>
				<?php if ( ! empty( $fc['kicker'] ) ) : ?>
					<span class="mc-section-kicker"><?php echo esc_html( $fc['kicker'] ); ?></span>
				<?php endif; ?>
				<h2><?php echo esc_html( $fc['title'] ); ?></h2>
				<?php if ( ! empty( $fc['subtitle'] ) ) : ?>
					<p><?php echo esc_html( $fc['subtitle'] ); ?></p>
				<?php endif; ?>
			</div>
			<?php if ( ! empty( $fc['cta_label'] ) ) : ?>
				<a href="<?php echo esc_url( $fc['cta_url'] ?: $courses_url ); ?>" class="mc-btn mc-btn-primary"><?php echo esc_html( $fc['cta_label'] ); ?></a>
			<?php endif; ?>
		</div>

		<div class="mc-featured-courses-grid">
			<?php foreach ( $courses as $idx => $c ) : ?>
				<article class="mc-fc-card">
					<div class="mc-fc-cover<?php echo 1 === $idx ? ' is-teal' : ''; ?>">
						<div class="mc-fc-cover-top">
							<span class="mc-bestseller-badge">BESTSELLER</span>
							<span class="mc-london-pill">WEST LONDON W7 1LL</span>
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
							<div><strong style="color:#0F172A;">5.0</strong> <span class="mc-stars">★★★★★</span> <span style="color:#64748B;">(Verified Graduates)</span></div>
							<span style="color:#007F3B;font-weight:700;">Max 10 / Session</span>
						</div>

						<div class="mc-fc-footer">
							<div class="mc-fc-price">
								£<?php echo esc_html( number_format( (float) $c['price'], 2 ) ); ?>
								<small>Part One Clinic Fee · Pay via PayPal</small>
							</div>
							<div style="display:flex;gap:8px;">
								<a href="<?php echo esc_url( $c['permalink'] ); ?>" class="mc-btn mc-btn-ghost mc-btn-sm">Details</a>
								<button type="button" class="mc-btn mc-btn-primary mc-btn-sm" data-open-booking="1" data-prefer-inline="1" data-course-id="<?php echo esc_attr( (string) $c['id'] ); ?>">
									Reserve Your Seat &rarr;
								</button>
							</div>
						</div>
					</div>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php endif; ?>

<?php if ( $sec_on( 'video_gallery' ) && ! empty( $more_vid_revs ) ) : ?>
	<?php $vg = $hc['video_gallery']; ?>
<!-- CONSOLIDATED DARK-CONTRAST VIDEO GALLERY SECTION (Moved to Homepage) -->
<section class="mc-section mc-section-dark" id="video-testimonials">
	<div class="mc-container">
		<div class="mc-section-head-split">
			<div>
				<?php if ( ! empty( $vg['kicker'] ) ) : ?>
					<span class="mc-section-kicker mc-kicker-light"><?php echo esc_html( $vg['kicker'] ); ?></span>
				<?php endif; ?>
				<h2 style="color:#FFFFFF;"><?php echo esc_html( $vg['title'] ); ?></h2>
				<?php if ( ! empty( $vg['subtitle'] ) ) : ?>
					<p style="color:#94A3B8;"><?php echo esc_html( $vg['subtitle'] ); ?></p>
				<?php endif; ?>
			</div>
			<?php if ( ! empty( $vg['cta_label'] ) ) : ?>
				<a href="<?php echo esc_url( $vg['cta_url'] ?: mc_get_page_url( 'testimonials' ) ); ?>" class="mc-btn mc-btn-dark-outline"><?php echo esc_html( $vg['cta_label'] ); ?></a>
			<?php endif; ?>
		</div>

		<div class="mc-video-grid">
			<?php foreach ( $more_vid_revs as $vid ) : ?>
				<div class="mc-yt-card mc-yt-card-dark">
					<div class="mc-yt-facade" data-yt-id="<?php echo esc_attr( $vid['id'] ); ?>" role="button" tabindex="0" aria-label="Play <?php echo esc_attr( $vid['title'] ); ?>">
						<img src="https://i.ytimg.com/vi/<?php echo esc_attr( $vid['id'] ); ?>/hqdefault.jpg" alt="<?php echo esc_attr( $vid['title'] ); ?>" loading="lazy">
						<div class="mc-yt-overlay mc-yt-overlay-sm">
							<span class="mc-play-btn mc-play-btn-sm">▶</span>
						</div>
					</div>
					<div class="mc-yt-card-body">
						<strong><?php echo esc_html( $vid['title'] ); ?></strong>
						<span><?php echo esc_html( $vid['subtitle'] ?? 'Maxis Healthcare · Verified Graduate Video' ); ?></span>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php endif; ?>

<?php if ( $sec_on( 'direct_booking' ) ) : ?>
	<?php $db = $hc['direct_booking']; ?>
<!-- DIRECT CLINIC BOOKING SECTION -->
<section class="mc-section mc-section-surface" id="book-now">
	<div class="mc-container">
		<div class="mc-booking-section-grid">
			<div>
				<?php if ( ! empty( $db['kicker'] ) ) : ?>
					<span class="mc-section-kicker"><?php echo esc_html( $db['kicker'] ); ?></span>
				<?php endif; ?>
				<h2 style="font-size:clamp(26px,3vw,34px);margin-bottom:12px;"><?php echo esc_html( $db['title'] ); ?></h2>
				<?php if ( ! empty( $db['subtitle'] ) ) : ?>
					<p style="color:#475569;margin-bottom:14px;"><?php echo esc_html( $db['subtitle'] ); ?></p>
				<?php endif; ?>

				<h3 style="font-size:16px;color:#064E40;margin:22px 0 8px;">Next Open Clinic Sessions</h3>
				<?php if ( ! empty( $upcoming ) ) : ?>
					<div class="mc-upcoming-list">
						<?php foreach ( $upcoming as $slot ) : ?>
							<div class="mc-upcoming-item">
								<div class="mc-date-badge">
									<span><?php echo esc_html( $slot['day_name'] ); ?></span>
									<strong><?php echo esc_html( $slot['day_num'] ); ?></strong>
									<span><?php echo esc_html( $slot['month_name'] ); ?></span>
								</div>
								<div style="flex:1;min-width:0;">
									<strong style="display:block;font-size:14.5px;"><?php echo esc_html( $slot['nice_date'] ); ?></strong>
									<span style="display:block;font-size:12.5px;color:#64748B;"><?php echo esc_html( $slot['time_label'] ); ?></span>
									<span class="mc-seats-chip"><?php echo esc_html( (string) $slot['remaining'] ); ?> seats left</span>
								</div>
								<button type="button" class="mc-btn mc-btn-outline mc-btn-sm" data-open-booking="1" data-prefer-inline="1" data-date="<?php echo esc_attr( $slot['date'] ); ?>" data-slot-id="<?php echo esc_attr( (string) $slot['id'] ); ?>">
									Select
								</button>
							</div>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>

			<div>
				<?php
				get_template_part(
					'template-parts/booking-form',
					null,
					array(
						'course_id' => 0,
						'context'   => 'home_booking_section',
						'title'     => $db['form_title'] ?: 'Reserve Your Seat',
						'subtitle'  => $db['form_subtitle'] ?: 'Choose course, click Select Date & Time, and proceed via PayPal.',
					)
				);
				?>
			</div>
		</div>
	</div>
</section>
<?php endif; ?>

<?php if ( $sec_on( 'guarantee' ) ) : ?>
	<?php $gu = $hc['guarantee']; ?>
<!-- DARK-CONTRAST 100% IRON-CLAD SATISFACTION GUARANTEE -->
<section class="mc-section mc-section-dark" id="guarantee">
	<div class="mc-container">
		<div class="mc-guarantee-box mc-guarantee-box-dark">
			<div>
				<?php if ( ! empty( $gu['pill'] ) ) : ?>
					<span class="mc-pill-emerald" style="margin-bottom:14px;"><?php echo esc_html( $gu['pill'] ); ?></span>
				<?php endif; ?>
				<h2 style="font-size:clamp(26px,3vw,36px);margin-bottom:14px;color:#FFFFFF;"><?php echo esc_html( $gu['title'] ); ?></h2>
				<?php if ( ! empty( $gu['quote'] ) ) : ?>
					<p class="mc-guarantee-quote" style="color:#E2E8F0;"><?php echo esc_html( $gu['quote'] ); ?></p>
				<?php endif; ?>
				<?php if ( ! empty( $gu['credit'] ) ) : ?>
					<p style="font-size:13.5px;color:#94A3B8;font-weight:600;margin:0 0 18px;"><?php echo esc_html( $gu['credit'] ); ?></p>
				<?php endif; ?>

				<div style="display:flex;flex-wrap:wrap;gap:12px;align-items:center;">
					<?php if ( ! empty( $gu['cta1_label'] ) ) : ?>
						<a href="<?php echo esc_url( $gu['cta1_url'] ?: '#upcoming-dates' ); ?>" class="mc-btn mc-btn-primary mc-btn-lg">
							<?php echo esc_html( $gu['cta1_label'] ); ?>
						</a>
					<?php endif; ?>
					<?php if ( ! empty( $gu['cta2_label'] ) ) : ?>
						<a href="<?php echo esc_url( $gu['cta2_url'] ?: mc_get_page_url( 'hundred-percent-guarantee' ) ); ?>" class="mc-btn mc-btn-dark-outline mc-btn-sm">
							<?php echo esc_html( $gu['cta2_label'] ); ?>
						</a>
					<?php endif; ?>
					<div style="display:flex;gap:8px;align-items:center;">
						<?php if ( $ukrlp_img ) : ?>
							<img src="<?php echo esc_url( $ukrlp_img ); ?>" alt="UKRLP 10029319" style="height:42px;background:#fff;padding:4px 8px;border-radius:8px;">
						<?php endif; ?>
						<?php if ( $sfh_img ) : ?>
							<img src="<?php echo esc_url( $sfh_img ); ?>" alt="Skills for Health NOS" style="height:42px;background:#fff;padding:4px 8px;border-radius:8px;">
						<?php endif; ?>
					</div>
				</div>
			</div>

			<div class="mc-cert-wrap">
				<?php if ( $guar_cert_img ) : ?>
					<img src="<?php echo esc_url( $guar_cert_img ); ?>" alt="100% Iron-Clad Satisfaction Guarantee Certificate" class="mc-cert-img">
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
<?php endif; ?>

<?php if ( $sec_on( 'images_gallery' ) && ! empty( $gallery_imgs ) ) : ?>
	<?php $ig = $hc['images_gallery']; ?>
<!-- CONSOLIDATED DARK-GRADED IMAGES GALLERY (Moved to Homepage + Full-Size Lightbox) -->
<section class="mc-section mc-section-surface" id="clinic-gallery">
	<div class="mc-container">
		<div class="mc-section-head">
			<?php if ( ! empty( $ig['kicker'] ) ) : ?>
				<span class="mc-section-kicker"><?php echo esc_html( $ig['kicker'] ); ?></span>
			<?php endif; ?>
			<h2><?php echo esc_html( $ig['title_prefix'] ); ?> <span><?php echo esc_html( $ig['title_highlight'] ); ?></span></h2>
			<?php if ( ! empty( $ig['subtitle'] ) ) : ?>
				<p><?php echo esc_html( $ig['subtitle'] ); ?></p>
			<?php endif; ?>
		</div>

		<div class="mc-gallery-grid">
			<?php foreach ( $gallery_imgs as $idx => $img ) : ?>
				<button type="button" class="mc-gallery-item" data-lightbox-index="<?php echo esc_attr( (string) $idx ); ?>" data-lightbox-src="<?php echo esc_url( $img['full'] ); ?>" data-lightbox-caption="<?php echo esc_attr( $img['caption'] ); ?>">
					<img src="<?php echo esc_url( $img['thumb'] ); ?>" alt="<?php echo esc_attr( $img['caption'] ?: 'Maxis Healthcare Phlebotomy Training' ); ?>" loading="lazy">
					<span class="mc-gallery-zoom" aria-hidden="true">⤢</span>
					<?php if ( ! empty( $img['caption'] ) ) : ?>
						<span class="mc-gallery-cap"><?php echo esc_html( $img['caption'] ); ?></span>
					<?php endif; ?>
				</button>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php endif; ?>

<?php if ( $sec_on( 'faqs' ) ) : ?>
	<?php $fq_sec = $hc['faqs']; ?>
<!-- 8. FREQUENTLY ASKED QUESTIONS (HIGH-INTENT BUYER OBJECTION ACCORDION) -->
<section class="mc-section mc-home-faq-section" id="home-faqs">
	<div class="mc-container">
		<div class="mc-section-head">
			<?php if ( ! empty( $fq_sec['kicker'] ) ) : ?>
				<span class="mc-section-kicker"><?php echo esc_html( $fq_sec['kicker'] ); ?></span>
			<?php endif; ?>
			<h2><?php echo esc_html( $fq_sec['title_prefix'] ); ?> <span><?php echo esc_html( $fq_sec['title_highlight'] ); ?></span></h2>
			<?php if ( ! empty( $fq_sec['subtitle'] ) ) : ?>
				<p><?php echo esc_html( $fq_sec['subtitle'] ); ?></p>
			<?php endif; ?>
		</div>

		<div class="mc-faq-list mc-curriculum-list">
			<?php for ( $i = 1; $i <= 5; $i++ ) : ?>
				<?php
				$q = $fq_sec[ 'faq' . $i . '_q' ] ?? '';
				$a = $fq_sec[ 'faq' . $i . '_a' ] ?? '';
				if ( '' === trim( (string) $q ) ) {
					continue;
				}
				?>
				<div class="mc-faq-item mc-curr-item<?php echo 1 === $i ? ' is-open' : ''; ?>">
					<button type="button" class="mc-faq-q mc-curr-q" aria-expanded="<?php echo 1 === $i ? 'true' : 'false'; ?>">
						<span class="mc-curr-head">
							<span class="mc-curr-badge">0<?php echo (int) $i; ?></span>
							<span class="mc-curr-title"><?php echo esc_html( $q ); ?></span>
						</span>
						<span class="mc-curr-toggle" aria-hidden="true">+</span>
					</button>
					<div class="mc-faq-a mc-curr-a">
						<p style="margin-bottom:0;"><?php echo esc_html( $a ); ?></p>
					</div>
				</div>
			<?php endfor; ?>
		</div>
	</div>
</section>
<?php endif; ?>

<?php if ( $sec_on( 'final_cta' ) ) : ?>
	<?php $fcta = $hc['final_cta']; ?>
<!-- 9. FINAL CALL-TO-ACTION BANNER -->
<section class="mc-section mc-home-final-cta-section" id="final-cta">
	<div class="mc-container">
		<div class="mc-dark-cta-banner mc-final-cta-card">
			<div>
				<?php if ( ! empty( $fcta['pill'] ) ) : ?>
					<span class="mc-pill-emerald" style="margin-bottom:12px;"><?php echo esc_html( $fcta['pill'] ); ?></span>
				<?php endif; ?>
				<h2><?php echo esc_html( $fcta['title_prefix'] ); ?> <span><?php echo esc_html( $fcta['title_highlight'] ); ?></span></h2>
				<?php if ( ! empty( $fcta['subtitle'] ) ) : ?>
					<p><?php echo esc_html( $fcta['subtitle'] ); ?></p>
				<?php endif; ?>
			</div>
			<div class="mc-final-cta-actions">
				<?php if ( ! empty( $fcta['cta1_label'] ) ) : ?>
					<a href="<?php echo esc_url( $fcta['cta1_url'] ?: '#upcoming-dates' ); ?>" class="mc-btn mc-btn-primary mc-btn-lg">
						<?php echo esc_html( $fcta['cta1_label'] ); ?>
					</a>
				<?php endif; ?>
				<?php if ( ! empty( $fcta['cta2_label'] ) ) : ?>
					<a href="<?php echo esc_url( $fcta['cta2_url'] ?: mc_get_page_url( 'contact' ) ); ?>" class="mc-btn mc-btn-dark-outline mc-btn-lg">
						<?php echo esc_html( $fcta['cta2_label'] ); ?>
					</a>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
<?php endif; ?>

<?php get_footer(); ?>
