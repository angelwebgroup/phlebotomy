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
			'title'   => 'What is Phlebotomy?',
			'excerpt' => 'Phlebotomy is the act or practice of bloodletting as a therapeutic measure — and today, collecting diagnostic blood samples safely for hospital laboratories.',
			'content' => '<p>Phlebotomy is the act or practice of bloodletting as a therapeutic measure.</p>'
				. '<p>In layman’s terms, for you and me, that means collecting blood from patients that have been sent to you by their doctor or medical practitioner.</p>'
				. '<p>A phlebotomist is the person qualified and given the responsibility of taking that blood from the patient and sending it onto the hospital laboratory for diagnosis.</p>'
				. '<p>The health and state of someone’s blood will tell the doctor the health of their body and usually highlight what they may be suffering from.</p>'
				. '<p>Phlebotomy is usually carried out in a hospital or clinic environment or even at your doctor’s surgery. Occasionally, by doctor’s request, you, as the phlebotomist can even visit the patient in their home to collect the blood, especially if they are too ill or weak to attend at the hospital, but this is very rare.</p>'
				. '<p>Most doctors surgeries these days run phlebotomy clinics once or twice a week where patients will visit the surgery just to give their blood. This is different from blood donation where the giver is giving away blood to be used by someone else in need of it. A phlebotomist collects blood so it can be examined in a laboratory to check how healthy the patient is.</p>'
				. '<p>There are many different tests done on your blood these days to really find out the health of your blood. A phlebotomist usually doesn’t get involved in the diagnosis or analysis. Instead, the phlebotomist’s job is to take the blood in as healthy and comfortable a way as possible from the patient.</p>'
				. '<p>A phlebotomist usually takes up to 30 to 50 samples in a full-day so you can rest assured they have lots and lots of experience.</p>'
				. '<p>These days blood collection has changed from being therapeutic to being diagnostic and there are many different types of diagnostic tests available. Phlebotomists have become key players on the health care team and also play an important role in the health center.</p>'
				. '<p>The job of the phlebotomist is to provide specimens for accurate and reliable test results as quickly as possible. The blood sample is labelled and sent to the lab usually the same day where it will be examined.</p>'
				. '<p>Phlebotomists are professionals and must conduct themselves accordingly. They must maintain a clean and neat appearance and must treat the patient with a gentle touch in a calm and unhurried manner. Customer satisfaction plays a big role in being a successful phlebotomist.</p>',
		),
		array(
			'slug'    => 'why-become-a-phlebotomist-guide',
			'old'     => 'why-become-a-phlebotomist',
			'title'   => 'Why become a Phlebotomist?',
			'excerpt' => 'Hey phlebotomy is fun — discover the best reasons why you should become a phlebotomist today and step into a secure healthcare career.',
			'content' => '<p><strong>Hey phlebotomy is fun …</strong></p>'
				. '<p>Here are some of the best reasons why you should become a phlebotomist today:</p>'
				. '<ul>'
				. '<li>Phlebotomy is an excellent way to get into the medical arena. Many people who have zero medical experience learn phlebotomy as a step ladder into a new career in healthcare.</li>'
				. '<li>Phlebotomy is a sector in healthcare that is under skilled. There are not enough good quality phlebotomists out there and to date, there is a shortage of phlebotomists in the industry.</li>'
				. '<li>You could be qualified in phlebotomy in less than one month! It takes ONE TRAINING COURSE plus, maybe at least one month’s experience to get a starting job in the sector. There are very few healthcare sectors you can get into so quickly and easily.</li>'
				. '<li>If you’re already in healthcare, then by learning phlebotomy you will become more valuable to your employer. Your employer will be able to use your phlebotomy skills to provide an in-house phlebotomy service to his patients.</li>'
				. '<li>If you like interacting with a wide variety of people from all walks of life then guess what. As a phlebotomist you get to do this every day.</li>'
				. '<li>Job security. If you’re looking for job security in a time when companies are going bust every day, well, I have to tell you, the Healthcare Sectors have never bounced a pay cheque.</li>'
				. '<li>Did I mention that it’s fun!</li>'
				. '</ul>'
				. '<p>You can learn phlebotomy easily and quickly. Learn more about how Maxis can help you become a competent phlebotomist quickly and easily…</p>',
		),
		array(
			'slug'    => 'how-to-become-a-phlebotomist-uk',
			'old'     => 'how-to-become-a-phlebotomist',
			'title'   => 'How to become a Phlebotomist? Become a Phlebotomist … As Rapidly As Possible',
			'excerpt' => 'Phlebotomy is very rewarding, always in demand, and a great way to begin a long, exciting, and lucrative career in healthcare.',
			'content' => '<p>If you are considering a career as a Phlebotomist – congratulations! Phlebotomy is very rewarding, it is always in demand, and it’s a great way to begin a long, exciting, and lucrative career in healthcare.</p>'
				. '<p>There are two ways that you can become a phlebotomist:</p>'
				. '<ul>'
				. '<li>Learning “on the job” if you are already in the healthcare field.</li>'
				. '<li>If you are not already in the healthcare field, get training to become qualified to land a phlebotomy position.</li>'
				. '</ul>'
				. '<p>Unless you are already in healthcare, on-the-job-training (OJT) isn’t really an option for you, and even if you are in healthcare already, this is not ideal. The drawback with OJT is that you will not have a Certificate of Competency, which is valuable because it is proof to any employer that you are well-qualified and dedicated.</p>'
				. '<p><strong>Candidates with a Certificate of Competency are almost always hired before those without one!</strong></p>'
				. '<p>For non-medical practitioners, as well as healthcare workers who want to become phlebotomists as soon as possible, top-notch phlebotomy training is your best option.</p>'
				. '<h2>Qualified Training Has Major Advantages</h2>'
				. '<ol>'
				. '<li>You get documented proof of competency, which is very important to employers.</li>'
				. '<li>You can be trained and “mentored” by practicing phlebotomists.</li>'
				. '<li>Your confidence level will soar.</li>'
				. '<li>You will get to practice on extremely realistic mannequins.</li>'
				. '<li>You will practice on real patients in a real hospital or clinic environment, so you will not only become highly skilled and confident, but you will know what “a day in the life” of a phlebotomist looks and feels like.</li>'
				. '<li>With your Certificate of Competency in hand, you are in a much stronger position to negotiate a higher salary, which over the typical phlebotomy career can add up to tens or hundreds of thousands of pounds of income.</li>'
				. '<li>The benefits of getting properly trained are extremely compelling, and training is an investment in your future that will start to pay off almost immediately, but you should be aware that all phlebotomy training courses are NOT the same.</li>'
				. '<li>Maxis Healthcare offers a certification in phlebotomy made up of practical theory and live practice in a real hospital or medical clinical environment, which will give you the core-competency skills to go out there and start looking for a job in phlebotomy – the same day you complete our course.</li>'
				. '</ol>'
				. '<h2>Two-Part Phlebotomist Training Course</h2>'
				. '<p><strong>Part I</strong> is one to two days of classroom theory and “dry” lab practice. This involves learning the basics of the course material, followed by role-playing and using mannequins to get used to the methodology to take bloods. Most students love this part because they get used to handling the equipment and understanding how to deal with the patients. Once you complete the theory and dry lab you will be awarded a Certificate of Attendance.</p>'
				. '<p><strong>Part II</strong> of the course, which is an optional part (but taken up by nearly everyone new to the phlebotomy profession), involves spending time inside a real phlebotomy department within The Hospitals / Medical Clinics, where you’ll be supervised by experienced phlebotomists who will help you to take blood from genuine patients. You’ll become an experienced, confident professional which is invaluable, and of course it will make you extremely attractive to prospective employers!</p>'
				. '<p>Our training courses are very affordable, and many times the investment can be recouped right as you accept your very first job offer because of the higher pay that you may be able to command.</p>'
				. '<p>Remember, your services will be in demand and most people have multiple employment options when they have their Certificate of Competency in hand.</p>'
				. '<p>Maxis Healthcare is the UK’s most respected Phlebotomy Training Centre, having graduated 100’s of students to date, yet it is also one of the most affordable! Just think, your phlebotomy career can begin within a few short weeks if you enroll today!</p>'
				. '<p>Don’t take our word for it! Listen to what some of our recent graduates have to say in our <a href="' . esc_url( mc_get_page_url( 'testimonials' ) ) . '">video testimonials</a>!</p>',
		),
	);

	$sync_ver = '2.2.3';
	$needs_sync = ( get_option( 'mc_guides_content_ver' ) !== $sync_ver );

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
		} elseif ( $needs_sync && in_array( $art['slug'], array( 'what-is-phlebotomy-guide', 'why-become-a-phlebotomist-guide', 'how-to-become-a-phlebotomist-uk' ), true ) ) {
			wp_update_post(
				array(
					'ID'           => $existing->ID,
					'post_title'   => $art['title'],
					'post_excerpt' => $art['excerpt'],
					'post_content' => $art['content'],
				)
			);
		}
	}

	if ( $needs_sync ) {
		update_option( 'mc_guides_content_ver', $sync_ver );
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
