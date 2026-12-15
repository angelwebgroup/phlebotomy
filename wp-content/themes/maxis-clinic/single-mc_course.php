<?php
/**
 * Single Clinic Course Template — Matching Approved Screenshots 10 & 11 in #0C8870 Clinical Blue
 *
 * Features:
 *  - Dark Navy Clinical Hero Banner
 *  - 6 Key-Fact Tiles
 *  - Live Clickable Available Training Dates in London (W7 1LL) synced with Admin Monthly Schedule & Holidays
 *  - What You'll Learn, Course Description, Part Two Live Bloods & Venue Details Cards
 *  - Sticky Right Pre-Selected Single Global Booking Form + "Speak With Maxis Directorate" Card
 *  - Accreditation Strip & Google Reviews Carousel
 *
 * @package MaxisClinic
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	$cid          = get_the_ID();
	$s            = mc_get_settings();
	$short_title  = get_post_meta( $cid, '_mc_short_title', true ) ?: get_the_title();
	$badge        = get_post_meta( $cid, '_mc_badge', true ) ?: 'PHLEBOTOMY TRAINING • LONDON';
	$price        = (float) get_post_meta( $cid, '_mc_price', true );
	$duration     = get_post_meta( $cid, '_mc_duration', true ) ?: '1 Full Day + Live Bloods';
	$location     = get_post_meta( $cid, '_mc_location', true ) ?: 'London (W7 1LL)';
	$audience     = get_post_meta( $cid, '_mc_audience', true );
	$cert         = get_post_meta( $cid, '_mc_certificate', true ) ?: 'UKRLP Reg. 10029319 • Skills for Health NOS';
	$part_two     = get_post_meta( $cid, '_mc_part_two', true );
	$highlights   = array_filter( array_map( 'trim', explode( "\n", (string) get_post_meta( $cid, '_mc_highlights', true ) ) ) );
	$faqs_lines   = array_filter( array_map( 'trim', explode( "\n", (string) get_post_meta( $cid, '_mc_faqs_raw', true ) ) ) );
	$live_slots   = mc_get_upcoming_bookable_slots( 16 );
	$testimonials = mc_get_verified_testimonials();
	$phone_href   = preg_replace( '/\s+/', '', (string) $s['phone_primary'] );
	$wa_num       = preg_replace( '/\D+/', '', (string) $s['whatsapp_number'] );
	$wa_url       = 'https://wa.me/' . $wa_num . '?text=' . rawurlencode( 'Hi Maxis Healthcare, I have a question about ' . $short_title );
	?>

	<!-- Dark Clinical Navy Course Banner -->
	<section class="mc-course-hero-dark">
		<div class="mc-container">
			<div style="font-size:13px;opacity:0.85;margin-bottom:14px;">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> /
				<a href="<?php echo esc_url( get_post_type_archive_link( 'mc_course' ) ?: home_url( '/courses/' ) ); ?>">Courses</a> /
				<span><?php echo esc_html( $short_title ); ?></span>
			</div>

			<div style="display:flex;gap:8px;flex-wrap:wrap;align-items:center;">
				<span class="mc-bestseller-badge">BESTSELLER</span>
				<span class="mc-london-pill"><?php echo esc_html( $badge ); ?></span>
				<span class="mc-london-pill">NHS-ACCEPTED</span>
			</div>

			<h1><?php the_title(); ?></h1>
			<p><?php echo esc_html( has_excerpt() ? get_the_excerpt() : '' ); ?></p>

			<div style="display:flex;flex-wrap:wrap;gap:20px;font-size:14px;color:rgba(255,255,255,0.9);margin-top:14px;">
				<span>📍 <?php echo esc_html( $location ); ?></span>
				<span>👨‍⚕️ Daily NHS Practising Trainers</span>
				<span>💷 <strong>£<?php echo esc_html( number_format( $price, 2 ) ); ?></strong></span>
			</div>

			<div class="mc-google-review-pill" aria-label="Rated 4.9 out of 5 on Google Customer Reviews">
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

	<div class="mc-value-strip">
		<div class="mc-container mc-value-strip-grid">
			<div class="mc-value-item">
				<span class="mc-value-icon" aria-hidden="true">
					<svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="#0C8870" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><rect x="2" y="3" width="20" height="14" rx="2"/><path d="M8 21h8"/><path d="M12 17v4"/><circle cx="12" cy="9" r="2"/><path d="M9 14c.8-1.2 2-1.8 3-1.8s2.2.6 3 1.8"/></svg>
				</span>
				<div>
					<strong>Face-to-Face Training Session</strong>
					<p>Live training ensures the maximum effectiveness of your learning.</p>
				</div>
			</div>
			<div class="mc-value-item">
				<span class="mc-value-icon" aria-hidden="true">
					<svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="#0C8870" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M22 10v6M2 10l10-5 10 5-10 5z"/><path d="M6 12v5c3 3 9 3 12 0v-5"/></svg>
				</span>
				<div>
					<strong>4 Instalment Plan on checkout</strong>
					<p>You have the option to choose from four easy instalment plans.</p>
				</div>
			</div>
			<div class="mc-value-item">
				<span class="mc-value-icon" aria-hidden="true">
					<svg width="34" height="34" viewBox="0 0 24 24" fill="none" stroke="#0C8870" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><path d="m9 12 2 2 4-4"/></svg>
				</span>
				<div>
					<strong>14 Days Money Back Guarantee</strong>
					<p>Hassle-free guarantee on purchase, ensuring quality &amp; your peace of mind.</p>
				</div>
			</div>
		</div>
	</div>

	<!-- Main 2-Column Content + Sticky Booking Form -->
	<section class="mc-section mc-section-surface" style="padding-top:40px;">
		<div class="mc-container mc-course-detail-grid">
			<!-- Left Column -->
			<div>
				<!-- 6 Key-Fact Tiles -->
				<div class="mc-facts-grid">
					<div class="mc-fact-card"><small>Duration</small><strong><?php echo esc_html( $duration ); ?></strong></div>
					<div class="mc-fact-card"><small>Study Method</small><strong>1-Day London Clinic + Dry Lab</strong></div>
					<div class="mc-fact-card"><small>Awarding Standards</small><strong>UKRLP 10029319 · Skills for Health</strong></div>
					<div class="mc-fact-card"><small>Assessment</small><strong>Dry Lab + Hospital Live Bloods</strong></div>
					<div class="mc-fact-card"><small>Tutor Support</small><strong>Daily NHS Phlebotomy Trainers</strong></div>
					<div class="mc-fact-card"><small>Clinic Location</small><strong>59A Greenford Ave, W7 1LL</strong></div>
				</div>

				<!-- Live Available Training Dates Pills (Connected directly to Admin Schedule & Holidays DB!) -->
				<?php if ( ! empty( $live_slots ) ) : ?>
					<div class="mc-dates-pills-card">
						<div style="display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;">
							<div>
								<span class="mc-section-kicker" style="margin-bottom:2px;">Live London Clinic Schedule</span>
								<h2 style="font-size:21px;margin:0;">Available Training Dates in London (W7 1LL)</h2>
							</div>
							<span class="mc-live-pill">● Max 10 / Session</span>
						</div>
						<p style="font-size:13.5px;color:#64748B;margin:8px 0 0;">Click any date below to select it directly in the booking form and view its custom time slots:</p>

						<div class="mc-dates-pills-grid">
							<?php foreach ( $live_slots as $idx => $sl ) : ?>
								<button type="button" class="mc-date-pill-btn<?php echo 0 === $idx ? ' is-active' : ''; ?>" data-open-booking="1" data-prefer-inline="1" data-course-id="<?php echo esc_attr( (string) $cid ); ?>" data-date="<?php echo esc_attr( $sl['date'] ); ?>" data-slot-id="<?php echo esc_attr( (string) $sl['id'] ); ?>">
									<strong><?php echo esc_html( $sl['nice_date'] ); ?></strong>
									<span><?php echo esc_html( $sl['remaining'] . ' seats open' ); ?></span>
								</button>
							<?php endforeach; ?>
						</div>
					</div>
				<?php endif; ?>

				<!-- What You'll Learn -->
				<?php if ( ! empty( $highlights ) ) : ?>
					<div class="mc-info-box">
						<h2 style="font-size:22px;margin-bottom:14px;">What You’ll Learn</h2>
						<ul class="mc-guarantee-checks" style="margin:0;">
							<?php foreach ( $highlights as $hl ) : ?>
								<li><span class="mc-check-circle">✓</span><span><?php echo esc_html( $hl ); ?></span></li>
							<?php endforeach; ?>
						</ul>
					</div>
				<?php endif; ?>

				<!-- Course Description -->
				<div class="mc-info-box">
					<h2 style="font-size:22px;margin-bottom:12px;">Course Overview</h2>
					<div style="color:#334155;font-size:15.5px;line-height:1.72;">
						<?php the_content(); ?>
					</div>
				</div>

				<!-- Side-by-Side Part Two Live Bloods & Venue Details -->
				<div style="display:grid;grid-template-columns:repeat(auto-fit,minmax(260px,1fr));gap:18px;margin-bottom:22px;">
					<?php if ( $part_two ) : ?>
						<div class="mc-info-box" style="margin-bottom:0;background:#E8F6F3;border-color:#BFE8DE;">
							<span class="mc-section-kicker">Clinical Placement</span>
							<h3 style="font-size:18px;margin-bottom:8px;color:#064E40;">Part Two: Live Bloods Session &amp; Certificate of Competence</h3>
							<p style="font-size:14px;color:#1E293B;margin:0;"><?php echo nl2br( esc_html( $part_two ) ); ?></p>
						</div>
					<?php endif; ?>

					<div class="mc-info-box" style="margin-bottom:0;">
						<span class="mc-section-kicker">Training Centre</span>
						<h3 style="font-size:18px;margin-bottom:8px;color:#064E40;">Venue Details</h3>
						<p style="font-size:14px;color:#334155;margin:0 0 12px;">
							<strong><?php echo esc_html( $s['clinic_name'] ); ?></strong><br>
							<?php echo esc_html( $s['address_line'] ); ?><br>
							<span style="color:#64748B;"><?php echo esc_html( $s['stations_note'] ); ?></span>
						</p>
						<a href="<?php echo esc_url( $s['tfl_url'] ); ?>" target="_blank" rel="noopener" class="mc-btn mc-btn-outline mc-btn-sm">Plan Journey on TfL &rarr;</a>
					</div>
				</div>

				<!-- Course FAQs -->
				<?php
				$custom_photos = get_post_meta( $cid, '_mc_session_photos', true );
				$session_imgs  = array();
				if ( ! empty( $custom_photos ) && is_array( $custom_photos ) ) {
					foreach ( $custom_photos as $cp ) {
						if ( ! empty( $cp['url'] ) ) {
							$session_imgs[] = array(
								'full'    => $cp['url'],
								'thumb'   => $cp['url'],
								'caption' => $cp['caption'] ?? '',
							);
						}
					}
				}
				if ( empty( $session_imgs ) && function_exists( 'mc_get_gallery_images' ) ) {
					$session_imgs = mc_get_gallery_images();
				}
				if ( ! empty( $session_imgs ) ) :
					?>
					<div class="mc-info-box mc-session-overview-card" id="mc-session-overview">
						<div class="mc-so-head">
							<span class="mc-so-icon" aria-hidden="true">
								<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="#0C8870" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"/><circle cx="8.5" cy="8.5" r="1.5"/><polyline points="21 15 16 10 5 21"/></svg>
							</span>
							<div>
								<h2 style="font-size:21px;margin:0 0 3px;">Previous Practical Session Overview</h2>
								<p style="margin:0;font-size:13.5px;color:#64748B;">Photos from our recent classroom sessions</p>
							</div>
						</div>

						<div class="mc-so-viewport">
							<div class="mc-so-track">
								<?php foreach ( $session_imgs as $s_idx => $img ) : ?>
									<button
										type="button"
										class="mc-so-item"
										data-so-index="<?php echo esc_attr( (string) $s_idx ); ?>"
										data-so-full="<?php echo esc_url( $img['full'] ); ?>"
										data-so-thumb="<?php echo esc_url( $img['thumb'] ?? $img['full'] ); ?>"
										data-so-cap="<?php echo esc_attr( $img['caption'] ?: 'Practical Phlebotomy Training Session' ); ?>"
										aria-label="View <?php echo esc_attr( $img['caption'] ?: 'Session Photo ' . ( $s_idx + 1 ) ); ?>"
									>
										<img src="<?php echo esc_url( $img['thumb'] ?? $img['full'] ); ?>" alt="<?php echo esc_attr( $img['caption'] ?: 'Practical Session' ); ?>">
										<span class="mc-so-zoom" aria-hidden="true">🔍</span>
									</button>
								<?php endforeach; ?>
							</div>
						</div>

						<?php if ( count( $session_imgs ) > 3 ) : ?>
							<div class="mc-so-controls">
								<button type="button" class="mc-so-nav mc-so-prev" aria-label="Previous photos">&#8249;</button>
								<div class="mc-so-dots"></div>
								<button type="button" class="mc-so-nav mc-so-next" aria-label="Next photos">&#8250;</button>
							</div>
						<?php endif; ?>
					</div>

					<!-- Full-Screen Image Lightbox Popup -->
					<div class="mc-so-lightbox" id="mc-so-lightbox" hidden role="dialog" aria-modal="true" aria-label="Session Photos Gallery">
						<div class="mc-sol-topbar">
							<span class="mc-sol-counter" id="mc-sol-counter">1 of <?php echo esc_html( (string) count( $session_imgs ) ); ?></span>
							<button type="button" class="mc-sol-close" id="mc-sol-close" aria-label="Close gallery">&times;</button>
						</div>
						<button type="button" class="mc-sol-arrow mc-sol-prev" id="mc-sol-prev" aria-label="Previous image">&#8249;</button>
						<div class="mc-sol-stage">
							<img id="mc-sol-img" src="" alt="">
							<div class="mc-sol-caption" id="mc-sol-caption"></div>
						</div>
						<button type="button" class="mc-sol-arrow mc-sol-next" id="mc-sol-next" aria-label="Next image">&#8250;</button>
						<div class="mc-sol-thumbs" id="mc-sol-thumbs"></div>
					</div>
					<script>
					(function(){
						var card = document.getElementById('mc-session-overview');
						var lb = document.getElementById('mc-so-lightbox');
						if (!card || !lb) return;
						var track = card.querySelector('.mc-so-track');
						var items = Array.prototype.slice.call(card.querySelectorAll('.mc-so-item'));
						var dotsWrap = card.querySelector('.mc-so-dots');
						var prevBtn = card.querySelector('.mc-so-prev');
						var nextBtn = card.querySelector('.mc-so-next');
						var perView = window.innerWidth <= 768 ? 1 : 3;
						var page = 0;

						function pagesCount() {
							perView = window.innerWidth <= 768 ? 1 : 3;
							return Math.max(1, Math.ceil(items.length / perView));
						}
						function renderCarousel() {
							var totalP = pagesCount();
							if (page >= totalP) page = totalP - 1;
							var shift = (page * 100);
							track.style.transform = 'translateX(-' + shift + '%)';
							if (dotsWrap) {
								dotsWrap.innerHTML = '';
								for (var i = 0; i < totalP; i++) {
									(function(idx){
										var d = document.createElement('button');
										d.type = 'button';
										d.className = 'mc-so-dot' + (idx === page ? ' is-active' : '');
										d.setAttribute('aria-label', 'Page ' + (idx + 1));
										d.addEventListener('click', function(){ page = idx; renderCarousel(); });
										dotsWrap.appendChild(d);
									})(i);
								}
							}
						}
						if (prevBtn) prevBtn.addEventListener('click', function(){ page = (page - 1 + pagesCount()) % pagesCount(); renderCarousel(); });
						if (nextBtn) nextBtn.addEventListener('click', function(){ page = (page + 1) % pagesCount(); renderCarousel(); });
						window.addEventListener('resize', renderCarousel);
						renderCarousel();

						// Lightbox Popup
						var lbImg = document.getElementById('mc-sol-img');
						var lbCap = document.getElementById('mc-sol-caption');
						var lbCount = document.getElementById('mc-sol-counter');
						var lbThumbs = document.getElementById('mc-sol-thumbs');
						var lbCur = 0;

						items.forEach(function(it, idx){
							var tb = document.createElement('button');
							tb.type = 'button';
							tb.className = 'mc-sol-thumb';
							tb.innerHTML = '<img src="' + it.getAttribute('data-so-thumb') + '" alt="">';
							tb.addEventListener('click', function(){ openAt(idx); });
							lbThumbs.appendChild(tb);
							it.addEventListener('click', function(){ openAt(idx); });
						});

						function openAt(idx) {
							lbCur = (idx + items.length) % items.length;
							var target = items[lbCur];
							lbImg.src = target.getAttribute('data-so-full');
							lbCap.textContent = target.getAttribute('data-so-cap');
							lbCount.textContent = (lbCur + 1) + ' of ' + items.length;
							lbThumbs.querySelectorAll('.mc-sol-thumb').forEach(function(t, i){
								t.classList.toggle('is-active', i === lbCur);
							});
							lb.hidden = false;
							document.body.style.overflow = 'hidden';
						}
						function closeLb() {
							lb.hidden = true;
							document.body.style.overflow = '';
						}
						document.getElementById('mc-sol-close').addEventListener('click', closeLb);
						document.getElementById('mc-sol-prev').addEventListener('click', function(){ openAt(lbCur - 1); });
						document.getElementById('mc-sol-next').addEventListener('click', function(){ openAt(lbCur + 1); });
						lb.addEventListener('click', function(e){ if (e.target === lb) closeLb(); });
						document.addEventListener('keydown', function(e){
							if (lb.hidden) return;
							if (e.key === 'Escape') closeLb();
							if (e.key === 'ArrowLeft') openAt(lbCur - 1);
							if (e.key === 'ArrowRight') openAt(lbCur + 1);
						});
					})();
					</script>
				<?php endif; ?>

				<?php if ( ! empty( $faqs_lines ) ) : ?>
					<div class="mc-info-box">
						<h2 style="font-size:22px;margin-bottom:14px;">Course Frequently Asked Questions</h2>
						<div class="mc-faq-list" style="max-width:none;">
							<?php foreach ( $faqs_lines as $idx => $line ) : ?>
								<?php
								$parts = explode( '|', $line, 2 );
								if ( count( $parts ) < 2 ) {
									continue;
								}
								?>
								<div class="mc-faq-item<?php echo 0 === $idx ? ' is-open' : ''; ?>">
									<button type="button" class="mc-faq-q">
										<span><?php echo esc_html( trim( $parts[0] ) ); ?></span>
										<span>+</span>
									</button>
									<div class="mc-faq-a"><?php echo esc_html( trim( $parts[1] ) ); ?></div>
								</div>
							<?php endforeach; ?>
						</div>
					</div>
				<?php endif; ?>
			</div>

			<!-- Right Sticky Column: Pre-Selected Single Global Booking Form + Speak With Directorate Card -->
			<div class="mc-sticky-col" id="book-now">
				<?php
				get_template_part(
					'template-parts/booking-form',
					null,
					array(
						'course_id' => $cid,
						'context'   => 'course_page_' . get_post_field( 'post_name', $cid ),
						'title'     => 'Reserve Your Seat — £' . number_format( $price, 2 ),
						'subtitle'  => $short_title . ' · Click Select Date & Time.',
					)
				);
				?>

				<div class="mc-help-card">
					<h3 style="font-size:17px;margin-bottom:6px;">Speak With Maxis Directorate</h3>
					<p style="font-size:13.5px;color:#64748B;margin:0 0 14px;">Questions about Part 1 dates, Part 2 Live Bloods placement, or eligibility? Call <?php echo esc_html( $s['phone_primary'] ); ?> or WhatsApp us.</p>
					<div style="display:grid;gap:8px;">
						<a href="<?php echo esc_url( $wa_url ); ?>" target="_blank" rel="noopener" class="mc-btn mc-btn-wa mc-btn-block">💬 WhatsApp Clinic</a>
						<a href="tel:<?php echo esc_attr( $phone_href ); ?>" class="mc-btn mc-btn-dark mc-btn-block">📞 Call <?php echo esc_html( $s['phone_primary'] ); ?></a>
					</div>
				</div>
			</div>
		</div>
	</section>

	<!-- Google Reviews Carousel on Course Page -->
	<section class="mc-section">
		<div class="mc-container">
			<div class="mc-section-head">
				<span class="mc-section-kicker">Verified Graduate Feedback</span>
				<h2>What Our Learners Say on Google</h2>
			</div>
			<div class="mc-greviews-slider-wrap">
				<div class="mc-greviews-layout">
					<div class="mc-greviews-summary">
						<span class="mc-greviews-thumb" aria-hidden="true">👍</span>
						<div style="padding-top:16px;">
							<strong style="display:block;font-size:17px;margin-bottom:6px;">Google Reviews</strong>
							<div style="color:#007F3B;font-size:18px;letter-spacing:2px;">★★★★★</div>
						</div>
						<?php $rev_summary = mc_get_reviews_summary(); ?>
						<div class="mc-greviews-metrics">
							<div><strong><?php echo esc_html( $rev_summary['rating'] ); ?></strong><span>Rating</span></div>
							<div><strong><?php echo esc_html( $rev_summary['count'] ); ?></strong><span>Reviews</span></div>
						</div>
						<div style="font-size:13px;font-weight:700;color:#334155;">
							<span style="color:#4285F4;font-weight:800;">G</span> Customer Reviews <span style="color:#007F3B;">✓</span>
						</div>
					</div>

					<div class="mc-greviews-track">
						<?php foreach ( array_slice( $testimonials, 0, 9 ) as $rev ) : ?>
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
									<span class="mc-g-badge" aria-hidden="true">G</span>
								</div>
							</article>
						<?php endforeach; ?>
					</div>
				</div>
				<div class="mc-carousel-controls">
					<button type="button" class="mc-carousel-btn mc-rev-prev" aria-label="Previous reviews">&lsaquo;</button>
					<div class="mc-carousel-dots"></div>
					<button type="button" class="mc-carousel-btn mc-rev-next" aria-label="Next reviews">&rsaquo;</button>
				</div>
			</div>
		</div>
	</section>

	<?php
endwhile;

get_footer();
