<?php
/**
 * Template Name: About Us
 * Template Post Type: page
 *
 * Luxury Glassmorphism About Us Page:
 * - Luminous .edupro-page-hero--glass with breadcrumb, eyebrow pill, bold H1,
 *   dynamic site description, dual CTA buttons, and 4 frosted KPI stat cards
 * - Mission & Vision 2-column frosted glass section (.edupro-about-mv-grid)
 * - Core Pillars / Why Choose Us 4-card frosted grid (.edupro-about-pillars-grid)
 * - Trusted Brands Auto-Carousel (edupro_render_brands_carousel())
 * - Meet Our Expert Instructors grid (.edupro-about-instructors-grid)
 * - Student Google Reviews Split Carousel (edupro_render_google_reviews(6))
 * - Bottom Dark Crimson-Obsidian Gradient CTA Banner (.edupro-about-cta-banner)
 *
 * @package EduPro
 * @version 1.4.3
 */

defined( 'ABSPATH' ) || exit;

get_header();

$about_page_id = (int) get_queried_object_id();

$pb = function ( $key, $default = '' ) use ( $about_page_id ) {
	if ( $about_page_id && function_exists( 'edupro_get_page_field' ) ) {
		return edupro_get_page_field( $about_page_id, $key, $default );
	}
	return $default;
};

$pb_on = function ( $key, $default = true ) use ( $about_page_id ) {
	if ( $about_page_id && function_exists( 'edupro_is_page_section_enabled' ) ) {
		return edupro_is_page_section_enabled( $about_page_id, $key, $default );
	}
	return (bool) $default;
};

$get_setting = function ( $key, $default = '' ) {
	if ( function_exists( 'edupro_get_site_setting' ) ) {
		return (string) edupro_get_site_setting( $key, $default );
	}
	return (string) $default;
};

$site_name   = $get_setting( 'site_name', get_bloginfo( 'name' ) );
if ( '' === trim( $site_name ) ) {
	$site_name = get_bloginfo( 'name' );
}
$site_about  = $get_setting( 'footer_about', get_bloginfo( 'description' ) );
if ( '' === trim( $site_about ) ) {
	$site_about = sprintf(
		/* translators: %s: site name */
		__( '%s delivers flexible, career-ready online qualifications and CPD-accredited training trusted by ambitious learners and employers worldwide.', 'edupro' ),
		$site_name
	);
}

$courses_url  = get_post_type_archive_link( 'lms_course' ) ? get_post_type_archive_link( 'lms_course' ) : home_url( '/courses/' );
$contact_page = get_page_by_path( 'contact-us' );
if ( ! $contact_page ) {
	$contact_page = get_page_by_path( 'contact' );
}
$contact_url  = $contact_page ? get_permalink( $contact_page->ID ) : home_url( '/contact-us/' );

$kpis = array(
	array(
		'value' => $pb( 'kpi1_val', 'Est. 2005' ),
		'label' => $pb( 'kpi1_lbl', __( '20+ Years in London', 'edupro' ) ),
	),
	array(
		'value' => $pb( 'kpi2_val', '99.5%' ),
		'label' => $pb( 'kpi2_lbl', __( 'Phlebotomy Pass Rate', 'edupro' ) ),
	),
	array(
		'value' => $pb( 'kpi3_val', 'NHS' ),
		'label' => $pb( 'kpi3_lbl', __( 'Practising Trainers', 'edupro' ) ),
	),
	array(
		'value' => $pb( 'kpi4_val', '4.9/5' ),
		'label' => $pb( 'kpi4_lbl', __( 'Graduate Satisfaction', 'edupro' ) ),
	),
);

$pillars = array(
	array(
		'tone'  => 'rose',
		'title' => $pb( 'pillar1_title', __( 'Daily NHS Practising Trainers', 'edupro' ) ),
		'desc'  => $pb( 'pillar1_desc', __( 'Our premier "1 Day Fast Track Intensive Phlebotomy" course is taught by practitioners practising phlebotomy within the NHS on a daily basis, developed directly with their clinical input.', 'edupro' ) ),
		'icon'  => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M22 12h-4l-3 9L9 3l-3 9H2"/></svg>',
	),
	array(
		'tone'  => 'indigo',
		'title' => $pb( 'pillar2_title', __( 'Part 1 Dry Lab + Part 2 Live Bloods', 'edupro' ) ),
		'desc'  => $pb( 'pillar2_desc', __( 'Combine classroom theory and mannequin dry lab practice at our London W7 1LL centre with supervised Part Two live bloods clinical placements at a real hospital or medical facility.', 'edupro' ) ),
		'icon'  => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>',
	),
	array(
		'tone'  => 'emerald',
		'title' => $pb( 'pillar3_title', __( 'UKRLP & Skills for Health Aligned', 'edupro' ) ),
		'desc'  => $pb( 'pillar3_desc', __( 'UK Register of Learning Providers Reg. No. 10029319. Earn your Certificate of Attendance (Part 1) and NHS-accepted Certificate of Competence (Part 2) mapped to National Occupational Standards.', 'edupro' ) ),
		'icon'  => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="8" r="7"/><polyline points="8.21 13.89 7 23 12 20 17 23 15.79 13.88"/></svg>',
	),
	array(
		'tone'  => 'amber',
		'title' => $pb( 'pillar4_title', __( '100% Iron-Clad Satisfaction Guarantee', 'edupro' ) ),
		'desc'  => $pb( 'pillar4_desc', __( 'If by 12PM noon on Day 1 you are disappointed for any reason, we refund your fees in full — PLUS £25 in documented travel expenses. Zero risk, total confidence.', 'edupro' ) ),
		'icon'  => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 10"/></svg>',
	),
);

$about_hero_image = (string) $pb( 'hero_image', '' );
$about_badge1_img = (string) $pb( 'badge1_image', file_exists( EDUPRO_DIR . '/assets/images/ukrlp-badge.png' ) ? EDUPRO_URI . '/assets/images/ukrlp-badge.png' : '' );
$about_badge1_lbl = (string) $pb( 'badge1_label', __( 'UKRLP Reg. No. 10029319', 'edupro' ) );
$about_badge2_img = (string) $pb( 'badge2_image', file_exists( EDUPRO_DIR . '/assets/images/skills-for-health-badge.png' ) ? EDUPRO_URI . '/assets/images/skills-for-health-badge.png' : '' );
$about_badge2_lbl = (string) $pb( 'badge2_label', __( 'Skills for Health NOS', 'edupro' ) );

$instructors_query = new WP_Query(
	array(
		'post_type'      => 'lms_instructor',
		'post_status'    => 'publish',
		'posts_per_page' => 4,
		'orderby'        => 'menu_order date',
		'order'          => 'ASC',
	)
);
?>

<main id="primary" class="edupro-about-page">

	<!-- =================================================================== -->
	<!-- 1. LUMINOUS GLASSMORPHISM HERO + 4 KPI CARDS                        -->
	<!-- =================================================================== -->
	<?php if ( $pb_on( 'show_hero', true ) ) : ?>
	<section class="edupro-page-hero edupro-page-hero--glass">
		<div class="edupro-container">
			<?php if ( function_exists( 'edupro_get_breadcrumb' ) ) : ?>
				<?php echo edupro_get_breadcrumb(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			<?php endif; ?>

			<div class="edupro-page-hero__content">
				<span class="edupro-section-eyebrow">
					<?php echo esc_html( $pb( 'hero_eyebrow', sprintf( __( 'About %s', 'edupro' ), $site_name ) ) ); ?>
				</span>
				<h1 class="edupro-page-hero__title">
					<?php echo esc_html( $pb( 'hero_title', __( 'Passionate About Core-Competency', 'edupro' ) ) ); ?>
					<span class="edupro-text-gradient"><?php echo esc_html( $pb( 'hero_highlight', __( 'Phlebotomy & Healthcare Training', 'edupro' ) ) ); ?></span>
				</h1>
				<p class="edupro-page-hero__subtitle"><?php echo esc_html( $pb( 'hero_subtitle', $site_about ) ); ?></p>

				<div class="edupro-page-hero__actions">
					<a href="<?php echo esc_url( $pb( 'hero_cta1_url', $courses_url ) ); ?>" class="edupro-btn edupro-btn-primary edupro-btn-pill edupro-btn-lg">
						<?php echo esc_html( $pb( 'hero_cta1_text', __( 'Explore All Courses', 'edupro' ) ) ); ?> &rarr;
					</a>
					<a href="<?php echo esc_url( $pb( 'hero_cta2_url', $contact_url ) ); ?>" class="edupro-btn edupro-btn-outline edupro-btn-pill edupro-btn-lg">
						<?php echo esc_html( $pb( 'hero_cta2_text', __( 'Contact Admissions', 'edupro' ) ) ); ?>
					</a>
				</div>
				<?php if ( '' !== $about_hero_image ) : ?>
					<div style="margin-top:24px;">
						<img src="<?php echo esc_url( $about_hero_image ); ?>" alt="<?php echo esc_attr( $site_name ); ?>" style="max-width:100%;max-height:360px;border-radius:18px;object-fit:cover;box-shadow:0 16px 36px rgba(15,23,42,.12);" loading="lazy">
					</div>
				<?php endif; ?>
			</div>

			<div class="edupro-about-kpis">
				<?php foreach ( $kpis as $kpi ) : ?>
					<div class="edupro-about-kpi-card edupro-glass-panel">
						<strong class="edupro-about-kpi-card__val"><?php echo esc_html( $kpi['value'] ); ?></strong>
						<span class="edupro-about-kpi-card__label"><?php echo esc_html( $kpi['label'] ); ?></span>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<!-- =================================================================== -->
	<!-- 2. ABOUT STORY, MISSION & ACCREDITATIONS                            -->
	<!-- =================================================================== -->
	<?php if ( $pb_on( 'show_story_mv', true ) ) : ?>
	<section class="edupro-section edupro-about-mv-section">
		<div class="edupro-container">
			<?php
			$page_editor_content = '';
			if ( have_posts() ) {
				while ( have_posts() ) {
					the_post();
					$raw_content = trim( (string) get_the_content() );
					if ( '' !== $raw_content ) {
						$page_editor_content = apply_filters( 'the_content', $raw_content );
					}
				}
				rewind_posts();
			}
			?>
			<div class="edupro-about-story-card edupro-glass-panel" style="margin-bottom:28px;">
				<div class="edupro-about-story__body">
					<span class="edupro-section-eyebrow"><?php echo esc_html( $pb( 'story_eyebrow', __( 'Established Since 2005 • London W7 1LL', 'edupro' ) ) ); ?></span>
					<h2><?php echo esc_html( $pb( 'story_heading', sprintf( __( 'About %s', 'edupro' ), $site_name ) ) ); ?></h2>
					<?php if ( '' !== $page_editor_content ) : ?>
						<div class="edupro-prose"><?php echo $page_editor_content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
					<?php else : ?>
						<p><?php esc_html_e( 'Maxis Healthcare is passionate about training. We specialise in core-competency skill training for medical practitioners, healthcare workers, and those wishing to enter the medical arena with the necessary basic skills to gain new employment opportunities.', 'edupro' ); ?></p>
						<p><?php esc_html_e( 'Established since 2005, we at Maxis are passionate about giving people the essential practical and theoretical experience and knowledge so they can develop new careers or advance their existing career paths. This philosophy is reflected in our training modules which combine real-life work experience with classroom education.', 'edupro' ); ?></p>
						<p><?php esc_html_e( 'We achieve this by hiring the right teachers and trainers specialised and experienced in the skills they are training, and then working together with these trainers to develop course modules wrapped around the most essential skills needed to become outstanding in that job. Our premier course — "1 Day Fast Track Intensive Phlebotomy" — is taught by practitioners who are practising phlebotomy within the NHS on a daily basis, and the entire course was developed with their input.', 'edupro' ); ?></p>
					<?php endif; ?>
				</div>
				<div class="edupro-about-story__badges">
					<?php if ( '' !== $about_badge1_img ) : ?>
						<div class="edupro-acc-card">
							<img src="<?php echo esc_url( $about_badge1_img ); ?>" alt="<?php echo esc_attr( $about_badge1_lbl ); ?>" width="150" height="96" loading="lazy" decoding="async">
							<span><?php echo esc_html( $about_badge1_lbl ); ?></span>
						</div>
					<?php endif; ?>
					<?php if ( '' !== $about_badge2_img ) : ?>
						<div class="edupro-acc-card">
							<img src="<?php echo esc_url( $about_badge2_img ); ?>" alt="<?php echo esc_attr( $about_badge2_lbl ); ?>" width="60" height="96" loading="lazy" decoding="async">
							<span><?php echo esc_html( $about_badge2_lbl ); ?></span>
						</div>
					<?php endif; ?>
				</div>
			</div>

			<div class="edupro-about-mv-grid">
				<article class="edupro-about-mv-card edupro-glass-panel">
					<span class="edupro-about-mv-icon edupro-about-mv-icon--rose" aria-hidden="true">
						<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg>
					</span>
					<h2><?php echo esc_html( $pb( 'mission_title', __( 'Our Training Philosophy', 'edupro' ) ) ); ?></h2>
					<p>
						<?php echo esc_html( $pb( 'mission_text', __( 'Combine focused face-to-face classroom theory and hands-on dry lab mannequin sessions with real supervised hospital and clinic live bloods placements — empowering both beginners and medical professionals to work confidently with patients.', 'edupro' ) ) ); ?>
					</p>
				</article>

				<article class="edupro-about-mv-card edupro-glass-panel">
					<span class="edupro-about-mv-icon edupro-about-mv-icon--violet" aria-hidden="true">
						<svg width="26" height="26" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 12 11 14 15 10"/></svg>
					</span>
					<h2><?php echo esc_html( $pb( 'vision_title', __( '100% Iron-Clad Guarantee', 'edupro' ) ) ); ?></h2>
					<p>
						<?php echo esc_html( $pb( 'vision_text', __( 'If, by 12PM noon on the 1st day of training, you believe you have made a mistake or are disappointed for any reason, we will refund your course fees in full — PLUS £25 in documented travel expenses.', 'edupro' ) ) ); ?>
					</p>
				</article>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<!-- =================================================================== -->
	<!-- 3. CORE PILLARS / WHY CHOOSE US                                     -->
	<!-- =================================================================== -->
	<?php if ( $pb_on( 'show_pillars', true ) ) : ?>
	<section class="edupro-section edupro-about-pillars-section">
		<div class="edupro-container">
			<div class="edupro-section-header edupro-section-header--center">
				<span class="edupro-section-eyebrow"><?php echo esc_html( $pb( 'pillars_eyebrow', __( 'Why Learners Choose Us', 'edupro' ) ) ); ?></span>
				<h2><?php echo esc_html( $pb( 'pillars_heading', __( 'Built Around Real Career Outcomes', 'edupro' ) ) ); ?></h2>
				<p><?php echo esc_html( $pb( 'pillars_subtitle', __( 'Four core pillars guide every course we produce and every learner we mentor.', 'edupro' ) ) ); ?></p>
			</div>

			<div class="edupro-about-pillars-grid">
				<?php foreach ( $pillars as $pillar ) : ?>
					<article class="edupro-about-pillar-card edupro-glass-panel">
						<span class="edupro-about-pillar-icon edupro-about-pillar-icon--<?php echo esc_attr( $pillar['tone'] ); ?>" aria-hidden="true">
							<?php echo $pillar['icon']; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</span>
						<h3><?php echo esc_html( $pillar['title'] ); ?></h3>
						<p><?php echo esc_html( $pillar['desc'] ); ?></p>
					</article>
				<?php endforeach; ?>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<!-- =================================================================== -->
	<!-- 4. TRUSTED BRANDS CAROUSEL                                          -->
	<!-- =================================================================== -->
	<?php
	if ( $pb_on( 'show_brands', true ) && function_exists( 'edupro_render_brands_carousel' ) ) {
		echo edupro_render_brands_carousel(); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
	}
	?>

	<!-- =================================================================== -->
	<!-- 5. MEET OUR EXPERT INSTRUCTORS                                      -->
	<!-- =================================================================== -->
	<?php if ( $pb_on( 'show_instructors', true ) ) : ?>
	<section class="edupro-section edupro-about-instructors-section">
		<div class="edupro-container">
			<div class="edupro-section-header edupro-section-header--center">
				<span class="edupro-section-eyebrow"><?php echo esc_html( $pb( 'inst_eyebrow', __( 'Learn From Practitioners', 'edupro' ) ) ); ?></span>
				<h2><?php echo esc_html( $pb( 'inst_heading', __( 'Meet Our Expert Instructors', 'edupro' ) ) ); ?></h2>
				<p><?php echo esc_html( $pb( 'inst_subtitle', __( 'Our faculty combines years of hands-on industry leadership with proven teaching excellence.', 'edupro' ) ) ); ?></p>
			</div>

			<div class="edupro-about-instructors-grid">
				<?php if ( $instructors_query->have_posts() ) : ?>
					<?php while ( $instructors_query->have_posts() ) : $instructors_query->the_post(); ?>
						<?php
						$iid         = get_the_ID();
						$designation = get_post_meta( $iid, '_edupro_instructor_title', true );
						$thumb       = has_post_thumbnail( $iid )
							? get_the_post_thumbnail( $iid, 'instructor-avatar', array( 'class' => 'edupro-about-instructor__img', 'loading' => 'lazy' ) )
							: '<span class="edupro-about-instructor__initials" aria-hidden="true">' . esc_html( mb_strtoupper( mb_substr( get_the_title(), 0, 2 ) ) ) . '</span>';
						$bio_excerpt = get_the_excerpt() ? wp_trim_words( get_the_excerpt(), 20, '…' ) : wp_trim_words( wp_strip_all_tags( get_the_content() ), 20, '…' );
						?>
						<article class="edupro-about-instructor-card edupro-glass-panel">
							<div class="edupro-about-instructor__avatar">
								<a href="<?php the_permalink(); ?>"><?php echo $thumb; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
							</div>
							<h3 class="edupro-about-instructor__name">
								<a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
							</h3>
							<?php if ( $designation ) : ?>
								<p class="edupro-about-instructor__role"><?php echo esc_html( $designation ); ?></p>
							<?php endif; ?>
							<?php if ( $bio_excerpt ) : ?>
								<p class="edupro-about-instructor__bio"><?php echo esc_html( $bio_excerpt ); ?></p>
							<?php endif; ?>
						</article>
					<?php endwhile; ?>
					<?php wp_reset_postdata(); ?>
				<?php else : ?>
					<?php
					$authors = get_users(
						array(
							'number'   => 4,
							'orderby'  => 'post_count',
							'order'    => 'DESC',
							'role__in' => array( 'administrator', 'editor', 'author' ),
						)
					);
					foreach ( $authors as $author ) :
						?>
						<article class="edupro-about-instructor-card edupro-glass-panel">
							<div class="edupro-about-instructor__avatar">
								<img src="<?php echo esc_url( get_avatar_url( $author->ID, array( 'size' => 140 ) ) ); ?>" alt="<?php echo esc_attr( $author->display_name ); ?>" class="edupro-about-instructor__img" loading="lazy" width="120" height="120">
							</div>
							<h3 class="edupro-about-instructor__name"><?php echo esc_html( $author->display_name ); ?></h3>
							<p class="edupro-about-instructor__role"><?php esc_html_e( 'Senior Course Instructor', 'edupro' ); ?></p>
							<p class="edupro-about-instructor__bio">
								<?php
								echo esc_html(
									$author->description
										? wp_trim_words( $author->description, 20, '…' )
										: __( 'Dedicated educator and industry specialist helping learners build job-ready skills.', 'edupro' )
								);
								?>
							</p>
						</article>
					<?php endforeach; ?>
				<?php endif; ?>
			</div>
		</div>
	</section>
	<?php endif; ?>

	<!-- =================================================================== -->
	<!-- 6. STUDENT GOOGLE REVIEWS CAROUSEL                                  -->
	<!-- =================================================================== -->
	<?php if ( $pb_on( 'show_reviews', true ) && function_exists( 'edupro_render_google_reviews' ) ) : ?>
		<section class="edupro-section edupro-about-reviews-section">
			<div class="edupro-container">
				<div class="edupro-section-header edupro-section-header--center">
					<span class="edupro-section-eyebrow"><?php echo esc_html( $pb( 'reviews_eyebrow', __( 'Verified Student Feedback', 'edupro' ) ) ); ?></span>
					<h2><?php echo esc_html( $pb( 'reviews_heading', __( 'Trusted by Thousands of Graduates', 'edupro' ) ) ); ?></h2>
				</div>
				<?php echo edupro_render_google_reviews( 18 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
		</section>
	<?php endif; ?>

	<!-- =================================================================== -->
	<!-- 7. BOTTOM GRADIENT CTA BANNER                                       -->
	<!-- =================================================================== -->
	<?php if ( $pb_on( 'show_cta', true ) ) : ?>
	<section class="edupro-section edupro-about-cta-section">
		<div class="edupro-container">
			<div class="edupro-about-cta-banner">
				<div class="edupro-about-cta-banner__content">
					<h2><?php echo esc_html( $pb( 'cta_heading', __( 'Ready to Take the Next Step in Your Career?', 'edupro' ) ) ); ?></h2>
					<p>
						<?php echo esc_html( $pb( 'cta_desc', sprintf( __( 'Join learners worldwide advancing their careers with %s accredited courses and dedicated tutor support.', 'edupro' ), $site_name ) ) ); ?>
					</p>
				</div>
				<div class="edupro-about-cta-banner__actions">
					<a href="<?php echo esc_url( $pb( 'cta_btn1_url', $courses_url ) ); ?>" class="edupro-btn edupro-btn-white edupro-btn-pill edupro-btn-lg">
						<?php echo esc_html( $pb( 'cta_btn1_text', __( 'Browse Courses', 'edupro' ) ) ); ?> &rarr;
					</a>
					<a href="<?php echo esc_url( $pb( 'cta_btn2_url', $contact_url ) ); ?>" class="edupro-btn edupro-btn-glass edupro-btn-pill edupro-btn-lg">
						<?php echo esc_html( $pb( 'cta_btn2_text', __( 'Talk to an Advisor', 'edupro' ) ) ); ?>
					</a>
				</div>
			</div>
		</div>
	</section>
	<?php endif; ?>

</main>

<?php
get_footer();
