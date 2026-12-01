<?php
/**
 * SEO Redirects, Exact Legacy URL Routing & Blog Migration Handler
 *
 * Implements Section 2 of the Website Revamp Scope Document:
 *  - Exact legacy slugs (/courses-for-medical-students/, /courses-for-non-medical-students/,
 *    /fake-trainer/, /testimonials/, /hundred-percent-guarantee/, /useful-resources/,
 *    /about-us/, /maxis-privacy-policy/, /maxishealthcare-terms-conditions/, /phlebotomy-blog/,
 *    /phlebotomy-training-course/)
 *  - Gallery consolidation 301 redirects (/video-gallery/ & /images-gallery/ -> Homepage sections)
 *  - 403 technical route handling (/phlebotomy-blog/, /phlebotomy-certification/, /phlebotomy-courses/)
 *  - 6 informational SEO pages migrated to Blog posts with clean 301 redirects
 *  - noindex, nofollow meta tag on the PPC landing page
 *
 * @package MaxisClinic
 */

defined( 'ABSPATH' ) || exit;

/**
 * Output strict `noindex, nofollow` on the PPC landing page to avoid SEO cannibalization.
 */
function mc_ppc_noindex_meta() {
	if ( mc_is_ppc_landing() ) {
		echo "<meta name=\"robots\" content=\"noindex, nofollow\" />\n";
	}
}
add_action( 'wp_head', 'mc_ppc_noindex_meta', 1 );

/**
 * Seed the 6 migrated SEO Blog Posts (under Category: Phlebotomy Guides) non-destructively.
 */
function mc_seed_blog_articles() {
	if ( ! term_exists( 'phlebotomy-guides', 'category' ) ) {
		wp_insert_term(
			'Phlebotomy Guides',
			'category',
			array(
				'slug'        => 'phlebotomy-guides',
				'description' => 'NHS-aligned phlebotomy training guides, career pathways, and clinical venepuncture standards.',
			)
		);
	}
	$cat_term = get_term_by( 'slug', 'phlebotomy-guides', 'category' );
	$cat_ids  = $cat_term ? array( (int) $cat_term->term_id ) : array();

	$articles = array(
		array(
			'slug'    => 'phlebotomy-guide',
			'old'     => 'phlebotomy',
			'title'   => 'Phlebotomy in the UK: Complete Clinical Overview',
			'excerpt' => 'Understand what phlebotomy involves in NHS hospitals, GP surgeries, and private clinics — and how certified venepuncture opens a rewarding UK healthcare career.',
			'content' => '<p>Phlebotomy (venepuncture) is the vital clinical procedure of collecting diagnostic blood samples from patients and preparing specimens accurately for hospital laboratory testing. Every day across the NHS and private medical sector, doctors rely on skilled phlebotomists to deliver safe, reliable samples that guide patient diagnosis and treatment.</p>'
				. '<h2>The Role of a Certified UK Phlebotomist</h2>'
				. '<p>An experienced phlebotomist typically collects <strong>30 to 50 samples in a full clinic day</strong> across NHS outpatient departments, GP surgeries, diagnostic centres, and specialist home-visit clinics. Beyond technical needle precision, exceptional phlebotomy requires empathy, calm reassurance, infection control, and strict adherence to NHS patient identification protocols.</p>'
				. '<h2>Start Your Hands-On Training in West London</h2>'
				. '<p>At Maxis Healthcare (59A Greenford Avenue, London W7 1LL), our daily NHS-practising trainers guide both medical professionals and complete beginners from Part One Theory &amp; Dry Lab through Part Two Supervised Hospital Live Bloods to earn your NHS-accepted <strong>Certificate of Competence</strong>.</p>',
		),
		array(
			'slug'    => 'phlebotomy-training-standards',
			'old'     => 'phlebotomy-training',
			'title'   => 'Phlebotomy Training: NHS & CLSI Patient Identification Standards',
			'excerpt' => 'Why manual clinical judgement, pre-analytical accuracy, and strict CLSI/NHS patient identification protocols define outstanding phlebotomy training.',
			'content' => '<p>Even in an era of advanced laboratory automation, phlebotomy remains a hands-on human clinical discipline requiring judgement, precision, and rigorous pre-analytical safety. Quality laboratory results begin at the point of specimen collection.</p>'
				. '<h2>CLSI &amp; NHS Patient Identification Protocols</h2>'
				. '<p>Improper patient identification is the single most critical pre-analytical error in healthcare. Following <strong>Clinical and Laboratory Standards Institute (CLSI)</strong> and <strong>NHS</strong> guidelines, an inpatient must be asked to state their full name, date of birth, address, and/or NHS number — verified directly against their attached identification wristband and test request form.</p>'
				. '<p>For outpatients, always use open-ended questions (<em>“Please state your full name and date of birth”</em>) rather than closed questions such as <em>“Are you Jane Doe?”</em>, as patients with hearing difficulties may politely answer “yes” in error.</p>'
				. '<h3>Never Acceptable as Identification Substitutes</h3>'
				. '<ul><li>Wall charts or ward room boards</li><li>Water jugs or bedside trays</li><li>Labels placed on bedside cabinets</li><li>Identification wristbands not physically attached to the patient</li></ul>'
				. '<p>Where a patient cannot identify themselves due to consciousness or language barriers, NHS standards require a verified caregiver or family member to confirm identity prior to collection, with the verifier’s name documented.</p>',
		),
		array(
			'slug'    => 'phlebotomy-training-courses-london-guide',
			'old'     => 'phlebotomy-training-courses-london',
			'title'   => 'Phlebotomy Training Courses in London: Complete Pathway Guide',
			'excerpt' => 'Established since 2005 in West London (W7 1LL), Maxis Healthcare delivers 1-day intensive dry lab training plus real-patient NHS live bloods sessions.',
			'content' => '<p>Maxis Healthcare has delivered specialist Phlebotomy Training Courses in West London since 2005. Conveniently located at <strong>59A Greenford Avenue, London W7 1LL</strong> (3–5 minutes walk from Hanwell Station on the Elizabeth Line), we are renowned for hands-on small-group clinical instruction capped at 10 learners per session.</p>'
				. '<h2>Two Tailored London Pathways</h2>'
				. '<ul><li><strong>Medical Background Fast-Track (£187):</strong> Designed for nurses, doctors, paramedics, pharmacists, HCAs, lab staff, biomedical scientists, and overseas medical graduates.</li>'
				. '<li><strong>Non-Medical Beginners + Advance (£227):</strong> Designed specifically for complete beginners and career changers with zero prior medical experience.</li></ul>'
				. '<p>Both pathways combine Part One Theory + Hands-On Mannequin Dry Lab with supervised Part Two Live Bloods sessions on real patients — backed by our <strong>99.6% Pass Rate</strong> and <strong>100% Iron-Clad Satisfaction Guarantee</strong>.</p>',
		),
		array(
			'slug'    => 'what-is-phlebotomy-guide',
			'old'     => 'what-is-phlebotomy',
			'title'   => 'What is Phlebotomy? Role, Daily Work & Diagnostic Importance',
			'excerpt' => 'In plain terms, learn what a phlebotomist does every day, how diagnostic blood collection differs from blood donation, and why phlebotomists are essential to healthcare.',
			'content' => '<p>Phlebotomy is the clinical practice of drawing blood from patients at the request of a doctor or medical practitioner so the specimen can be safely labelled and analysed in a hospital laboratory for accurate diagnosis and health monitoring.</p>'
				. '<h2>Diagnostic Blood Collection vs. Blood Donation</h2>'
				. '<p>Unlike blood donation — where blood is donated to help another person — diagnostic phlebotomy collects targeted blood samples in specialised Vacutainer tubes following the strict CLSI Order of Draw so doctors can assess the patient’s own health markers.</p>'
				. '<h2>Where Phlebotomists Work</h2>'
				. '<p>Phlebotomists work across NHS hospital wards, outpatient blood clinics, GP surgeries, private diagnostic labs, and community home-visit services — serving as a vital, reassuring point of contact for every patient.</p>',
		),
		array(
			'slug'    => 'why-become-a-phlebotomist-guide',
			'old'     => 'why-become-a-phlebotomist',
			'title'   => 'Why Become a Phlebotomist? 6 Reasons to Start Your UK Healthcare Career',
			'excerpt' => 'Discover why phlebotomy offers one of the fastest, most recession-proof entries into NHS and private UK healthcare — even with zero prior experience.',
			'content' => '<p>Across the United Kingdom, there is a sustained shortage of properly trained, certified phlebotomists across both NHS hospitals and private clinics. Whether you are starting fresh or upskilling within healthcare, phlebotomy opens immediate clinical doors.</p>'
				. '<ol>'
				. '<li><strong>Zero Medical Experience Needed:</strong> A proven stepping stone into the medical arena for complete beginners and career changers.</li>'
				. '<li><strong>Fast-Track Qualification:</strong> Complete Part One in 1 full clinic day plus supervised Part Two Live Bloods — far faster than multi-year healthcare degrees.</li>'
				. '<li><strong>High UK Demand &amp; Job Security:</strong> Healthcare is one of the most resilient, recession-proof sectors in the UK economy.</li>'
				. '<li><strong>Boost Existing Healthcare Value:</strong> Nurses, HCAs, dental nurses, and practitioners become significantly more valuable with certified venepuncture skills.</li>'
				. '<li><strong>People-Focused Clinical Work:</strong> Meet and support patients from all walks of life alongside doctors, nurses, and laboratory specialists.</li>'
				. '<li><strong>Career Progression:</strong> Use phlebotomy as a clinical foundation toward nursing, biomedical science, or specialist practitioner roles.</li>'
				. '</ol>',
		),
		array(
			'slug'    => 'how-to-become-a-phlebotomist-uk',
			'old'     => 'how-to-become-a-phlebotomist',
			'title'   => 'How to Become a Certified Phlebotomist in the UK (Step-by-Step)',
			'excerpt' => 'Step-by-step roadmap from zero experience to NHS-accepted Phlebotomy Certificate of Competence, clinical placement, and NHS interview preparation.',
			'content' => '<p>Becoming a certified phlebotomist in the UK is straightforward when you train with an accredited, clinically supervised provider:</p>'
				. '<ol>'
				. '<li><strong>Step 1 — Choose Your Pathway:</strong> Enrol in the <em>Medical Background (£187)</em> or <em>Non-Medical Beginners (£227)</em> course based on your current experience.</li>'
				. '<li><strong>Step 2 — Complete Part One (1-Day Theory + Dry Lab):</strong> Master NHS venepuncture standards, vein selection, order of draw, sharps safety, and hands-on mannequin draws in West London (W7 1LL) to earn your Certificate of Attendance.</li>'
				. '<li><strong>Step 3 — Complete Part Two (Supervised Live Bloods):</strong> Perform supervised live blood draws on real patients in a clinical setting to earn your NHS-accepted <strong>Certificate of Competence</strong> (Skills for Health NOS).</li>'
				. '<li><strong>Step 4 — Apply for NHS &amp; Private Roles:</strong> Use your Certificate of Competence and Maxis Healthcare’s interview guidance to apply for NHS Band 2/3 phlebotomist roles, GP surgeries, and private diagnostic clinics.</li>'
				. '</ol>',
		),
	);

	foreach ( $articles as $art ) {
		$existing = get_page_by_path( $art['slug'], OBJECT, 'post' );
		if ( ! $existing || 'trash' === $existing->post_status ) {
			$pid = wp_insert_post(
				array(
					'post_title'    => $art['title'],
					'post_name'     => $art['slug'],
					'post_excerpt'  => $art['excerpt'],
					'post_content'  => $art['content'],
					'post_status'   => 'publish',
					'post_type'     => 'post',
					'post_category' => $cat_ids,
				)
			);
			if ( $pid && ! is_wp_error( $pid ) ) {
				update_post_meta( $pid, '_mc_migrated_from_slug', $art['old'] );
			}
		}
	}
}

/**
 * Resolve exact legacy URLs, 301 SEO redirects, and gallery consolidation redirects.
 * Runs cleanly on `template_redirect` so SEO equity is preserved with HTTP 301.
 */
function mc_handle_seo_redirects_and_routes() {
	if ( is_admin() || wp_doing_ajax() ) {
		return;
	}

	$req_path = trim( (string) wp_parse_url( (string) ( $_SERVER['REQUEST_URI'] ?? '' ), PHP_URL_PATH ), '/' );
	$home_rel = trim( (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH ), '/' );
	if ( '' !== $home_rel && 0 === strpos( $req_path, $home_rel ) ) {
		$req_path = trim( substr( $req_path, strlen( $home_rel ) ), '/' );
	}

	// 1. Gallery consolidation -> Homepage gallery sections (301 SEO-safe).
	if ( 'video-gallery' === $req_path ) {
		wp_safe_redirect( home_url( '/#video-testimonials' ), 301 );
		exit;
	}
	if ( 'images-gallery' === $req_path || 'gallery' === $req_path ) {
		wp_safe_redirect( home_url( '/#clinic-gallery' ), 301 );
		exit;
	}

	// 2. Technical 403 / legacy course slug normalization (301).
	if ( 'phlebotomy-courses' === $req_path || 'phlebotomy-certification' === $req_path ) {
		wp_safe_redirect( get_post_type_archive_link( 'mc_course' ) ?: home_url( '/courses/' ), 301 );
		exit;
	}
	if ( '100-guarantee' === $req_path ) {
		wp_safe_redirect( mc_get_page_url( 'hundred-percent-guarantee' ), 301 );
		exit;
	}
	if ( 'about-clinic' === $req_path || 'about' === $req_path ) {
		wp_safe_redirect( mc_get_page_url( 'about-us' ), 301 );
		exit;
	}

	// 3. Legacy 6 informational pages -> Migrated Blog Posts (301 SEO preservation).
	$blog_migrations = array(
		'phlebotomy'                        => 'phlebotomy-guide',
		'phlebotomy-training'               => 'phlebotomy-training-standards',
		'phlebotomy-training-courses-london' => 'phlebotomy-training-courses-london-guide',
		'what-is-phlebotomy'                => 'what-is-phlebotomy-guide',
		'why-become-a-phlebotomist'         => 'why-become-a-phlebotomist-guide',
		'how-to-become-a-phlebotomist'      => 'how-to-become-a-phlebotomist-uk',
	);
	if ( isset( $blog_migrations[ $req_path ] ) ) {
		$post_obj = get_page_by_path( $blog_migrations[ $req_path ], OBJECT, 'post' );
		$target   = $post_obj ? get_permalink( $post_obj->ID ) : mc_get_page_url( 'phlebotomy-blog' );
		wp_safe_redirect( $target, 301 );
		exit;
	}

	// 4. Exact top-level legacy course URLs -> Load matching mc_course cleanly!
	$course_aliases = array(
		'courses-for-medical-students'     => 'medical-phlebotomy-course',
		'courses-for-non-medical-students' => 'non-medical-phlebotomy-course',
	);
	if ( isset( $course_aliases[ $req_path ] ) && is_404() ) {
		$course_post = get_page_by_path( $req_path, OBJECT, 'mc_course' )
			?: get_page_by_path( $course_aliases[ $req_path ], OBJECT, 'mc_course' );
		if ( $course_post ) {
			wp_safe_redirect( get_permalink( $course_post->ID ), 301 );
			exit;
		}
	}
}
add_action( 'template_redirect', 'mc_handle_seo_redirects_and_routes', 5 );

/**
 * Zero-404 virtual template fallback for every core scoped URL.
 *
 * @param string $template Resolved WP template path.
 * @return string
 */
function mc_core_pages_virtual_fallback( $template ) {
	if ( ! is_404() ) {
		return $template;
	}

	$req_path = trim( (string) wp_parse_url( (string) ( $_SERVER['REQUEST_URI'] ?? '' ), PHP_URL_PATH ), '/' );
	$home_rel = trim( (string) wp_parse_url( home_url( '/' ), PHP_URL_PATH ), '/' );
	if ( '' !== $home_rel && 0 === strpos( $req_path, $home_rel ) ) {
		$req_path = trim( substr( $req_path, strlen( $home_rel ) ), '/' );
	}

	$routes = array(
		'book-your-clinic-slot'            => '/templates/template-booking.php',
		'phlebotomy-training-course'       => '/templates/template-ppc-landing.php',
		'phlebotomy-course-uk'             => '/templates/template-ppc-landing.php',
		'book-phlebotomy-london'           => '/templates/template-ppc-landing.php',
		'fake-trainer'                     => '/templates/template-fake-trainer.php',
		'testimonials'                     => '/templates/template-testimonials.php',
		'hundred-percent-guarantee'        => '/templates/template-guarantee.php',
		'useful-resources'                 => '/templates/template-useful-resources.php',
		'about-us'                         => '/templates/template-about.php',
		'maxis-privacy-policy'             => '/templates/template-legal.php',
		'maxishealthcare-terms-conditions' => '/templates/template-legal.php',
		'phlebotomy-blog'                  => '/templates/template-blog.php',
		'paypal-payments'                  => '/templates/template-paypal-links.php',
		'booking-confirmed'                => '/templates/template-thank-you.php',
	);

	if ( isset( $routes[ $req_path ] ) ) {
		$target = MC_DIR . $routes[ $req_path ];
		if ( file_exists( $target ) ) {
			global $wp_query;
			$wp_query->is_404 = false;
			status_header( 200 );
			return $target;
		}
	}

	return $template;
}
add_filter( 'template_include', 'mc_core_pages_virtual_fallback', 99 );
