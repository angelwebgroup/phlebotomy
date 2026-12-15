<?php
/**
 * Dynamic Homepage Sections Manager & Content Editor
 *
 * Allows enabling/disabling every Homepage section with 1-click toggles
 * and editing all headings, copy, bullet lists, curriculum, FAQs, and CTA links
 * directly from WP Admin -> Clinic Bookings -> Homepage Builder
 * (with a direct 1-click shortcut from Pages -> Edit Home).
 *
 * @package MaxisClinic
 */

defined( 'ABSPATH' ) || exit;

/**
 * Default configuration for all 14 Homepage sections.
 *
 * @return array<string, array<string, mixed>>
 */
function mc_get_home_defaults() {
	$s           = mc_get_settings();
	$courses_url = get_post_type_archive_link( 'mc_course' ) ?: home_url( '/courses/' );
	$book_url    = mc_get_page_url( 'book-your-clinic-slot' );

	return array(
		'hero'             => array(
			'enabled'         => '1',
			'eyebrow'         => 'NHS-ACCEPTED LONDON PHLEBOTOMY TRAINING · EST. 2005',
			'title_prefix'    => 'Become a Certified',
			'title_highlight' => 'Phlebotomist',
			'lead'            => '“Even With ‘Zero’ Medical Experience, You Can Get Your Phlebotomy Certificate of Competence — We Have a 99.6% Pass Rate and Our Courses Carry a 100% Iron-Clad Satisfaction Guarantee.”',
			'bullets'         => implode(
				"\n",
				array(
					'Part 1: 1-Day Intensive Theory + Hands-On Dry Lab (West London W7 1LL)',
					'Part 2: Supervised Live Bloods With Real Patients in NHS Settings',
					$s['ukrlp_number'] . ' & Skills for Health NOS Accepted',
					'100% Written Satisfaction Guarantee (Full Refund + £25 Travel)',
				)
			),
			'cta1_label'      => 'Reserve Your Seat →',
			'cta1_url'        => $book_url,
			'cta2_label'      => 'View Courses (£187 / £227)',
			'cta2_url'        => '#upcoming-dates',
			'warn_label'      => '⚠ Security Notice: Beware of Fake Trainers →',
			'warn_url'        => mc_get_page_url( 'fake-trainer' ),
			'notice_badge'    => 'LIMITED OFFER',
			'notice_text'     => 'Save up to £72 on December & January West London Clinic Cohorts — 4 Instalment Plan Available!',
			'notice_url'      => $book_url,
			'notices'         => array(
				array(
					'badge' => 'LIMITED OFFER',
					'text'  => 'Save up to £72 on December & January West London Clinic Cohorts — 4 Instalment Plan Available!',
					'url'   => $book_url,
				),
				array(
					'badge' => 'NHS PATHWAY',
					'text'  => 'UKRLP Reg. 10029319 & Skills for Health NOS Accepted — Book Part 1 + Supervised Live Bloods Today!',
					'url'   => $courses_url,
				),
				array(
					'badge' => '100% GUARANTEE',
					'text'  => 'Risk-Free Training: Full Refund + Travel Reimbursement Before 12pm on Day 1 if Not Satisfied.',
					'url'   => mc_get_page_url( 'hundred-percent-guarantee' ),
				),
			),
			'slides'          => array(
				array(
					'type'      => 'video',
					'media_url' => 'https://www.youtube.com/watch?v=74Z9CN90LTM',
					'title'     => 'Maxis Healthcare — In-Clinic Phlebotomy Training & NHS Live Bloods',
					'badge'     => '▶ TRAINING VIDEO',
					'link_url'  => $book_url,
				),
				array(
					'type'      => 'video',
					'media_url' => 'https://www.youtube.com/watch?v=_XHRNhtFCQk',
					'title'     => 'David — Nurse at Royal London Hospital (Graduate Review)',
					'badge'     => '★ GRADUATE REVIEW',
					'link_url'  => mc_get_page_url( 'testimonials' ),
				),
			),
		),
		'trust_strip'      => array(
			'enabled' => '1',
			'item1_t' => '4.8/5 Rating',
			'item1_s' => 'Based on verified student reviews · Trustpilot & Google',
			'item2_t' => 'CPD Accredited',
			'item2_s' => 'Healthcare Standards Compliant · ' . $s['ukrlp_number'],
			'item3_t' => '10,000+ Students Trained',
			'item3_s' => 'Across the UK Since 2005 · 99.6% Pass Rate',
			'item4_t' => 'Same-Day / Fast-Track',
			'item4_s' => 'Certificate Issuance & NHS Competence Pathway',
		),
		'why_train'        => array(
			'enabled'         => '1',
			'kicker'          => 'Course Overview & Key Highlights',
			'title_prefix'    => 'Why Train With',
			'title_highlight' => 'Phlebotomy.org.uk?',
			'subtitle'        => 'Accredited, hands-on clinical venepuncture training taught by practising NHS professionals in West London.',
			'card1_t'         => '100% Practical Focus',
			'card1_d'         => 'Practice real blood draw techniques under close supervision—not just dry theory slides.',
			'card1_tag'       => 'Hands-On Clinical Lab',
			'card2_t'         => 'Beginner Friendly',
			'card2_d'         => 'No prior healthcare background or medical degree required to enrol.',
			'card2_tag'       => 'Open to Beginners (18+)',
			'card3_t'         => 'Career-Ready Certification',
			'card3_d'         => 'Receive an accredited certificate accepted by UK healthcare recruiters, private labs, and clinics.',
			'card3_tag'       => 'NHS & Private Sector',
			'card4_t'         => 'Small Class Sizes',
			'card4_d'         => 'Limited seats per batch to ensure 1-to-1 guidance from your trainer.',
			'card4_tag'       => 'Max 10 Learners / Batch',
		),
		'upcoming_dates'   => array(
			'enabled'         => '1',
			'kicker'          => 'Live UK Clinic Availability',
			'title_prefix'    => 'Upcoming Phlebotomy Training',
			'title_highlight' => 'Dates & Venues',
			'subtitle'        => 'Select your preferred city and date below to reserve your place online.',
			'btn_label'       => 'Book Now →',
		),
		'curriculum'       => array(
			'enabled'         => '1',
			'kicker'          => 'What You Will Learn',
			'title_prefix'    => 'Complete Phlebotomy',
			'title_highlight' => 'Course Curriculum',
			'subtitle'        => 'Structured, NHS-aligned training modules covering clinical compliance, anatomy, sharps safety, and supervised practical venepuncture.',
			'mod1_t'          => 'Module 1: Introduction to Phlebotomy, Role of a Phlebotomist & UK Healthcare Compliance',
			'mod1_d'          => 'Understand the vital clinical role of a UK phlebotomist across NHS hospitals, GP surgeries, and private diagnostic clinics. Covers informed patient consent, confidentiality (GDPR), duty of care, Skills for Health National Occupational Standards (NOS), and clinical governance.',
			'mod1_tags'       => 'NHS Governance, Patient Consent, Skills for Health NOS',
			'mod2_t'          => 'Module 2: Anatomy & Physiology of the Circulatory System (Vein Selection & Assessment)',
			'mod2_d'          => 'Master antecubital fossa anatomy including median cubital, cephalic, and basilic veins. Learn tactile palpation techniques to assess vein depth, bounce, and direction while strictly avoiding arteries, nerves, and contraindicated sites.',
			'mod2_tags'       => 'Vein Palpation, Antecubital Fossa, Site Assessment',
			'mod3_t'          => 'Module 3: Infection Control, PPE, Sharps Safety & Needlestick Prevention',
			'mod3_d'          => 'Hands-on clinical protocols for WHO 5 Moments of Hand Hygiene, Aseptic Non-Touch Technique (ANTT), correct PPE usage, skin antisepsis, safe single-handed sharps disposal, and UK NHS needlestick injury response procedures.',
			'mod3_tags'       => 'ANTT Protocol, Sharps Safety, Infection Control',
			'mod4_t'          => 'Module 4: Venepuncture Equipment (Vacutainer Systems, Butterfly Needles, Order of Draw)',
			'mod4_d'          => 'Gain complete confidence assembling and handling NHS Vacutainer holders, safety eclipse needles, winged butterfly infusion sets, tourniquets, and executing the exact CLSI / NHS colour-coded Order of Draw to prevent additive cross-contamination.',
			'mod4_tags'       => 'Vacutainer System, Butterfly Needles, CLSI Order of Draw',
			'mod5_t'          => 'Module 5: Hands-On Practical Simulation & Live Venepuncture Technique',
			'mod5_d'          => 'Intensive supervised practical blood draws using realistic anatomical training arms in our West London Dry Lab (Part One), followed by supervised live blood draws on real patients in clinical settings (Part Two) to earn your Certificate of Competence.',
			'mod5_tags'       => 'Anatomical Arms, 1-to-1 Supervision, Live Bloods Pathway',
			'mod6_t'          => 'Module 6: Managing Complications (Fainting, Haematoma, Difficult Veins) & Sample Labelling',
			'mod6_d'          => 'Learn calm, safe clinical management of vasovagal syncope (fainting), haematoma prevention, needle-phobic patients, fragile or rolling veins, haemolysis avoidance, and strict CLSI bedside specimen labelling & transport.',
			'mod6_tags'       => 'Complication Care, Difficult Veins, Bedside Labelling',
		),
		'career'           => array(
			'enabled'         => '1',
			'kicker'          => 'Eligibility & UK Healthcare Pathways',
			'title_prefix'    => 'Who Is This Course For &',
			'title_highlight' => 'Career Opportunities',
			'subtitle'        => 'Whether you are starting from scratch or upskilling in healthcare, practical phlebotomy opens immediate UK clinical doors.',
			'left_kicker'     => 'Who Can Join',
			'left_title'      => 'Who Should Enrol?',
			'left_bullets'    => implode(
				"\n",
				array(
					'Career changers looking to enter the UK healthcare sector quickly',
					'Healthcare Assistants (HCAs), Care Workers, and Support Workers upskilling',
					'Nursing, Medical, and Biomedical Science students needing practical clinical skills',
					'Beauty & Aesthetics practitioners offering PRP / blood-based treatments',
				)
			),
			'left_foot_t'     => 'No Medical Experience Needed',
			'left_foot_s'     => 'Open to all beginners aged 18+ · 99.6% Pass Rate',
			'right_kicker'    => 'Career Outcomes & UK Salary Insight',
			'right_title'     => 'Where Can You Work After Certification?',
			'right_bullets'   => implode(
				"\n",
				array(
					'NHS Hospitals & Outpatient Phlebotomy Clinics',
					'GP Surgeries & Health Centres',
					'Private Diagnostic Laboratories & Blood Testing Clinics',
					'Mobile Phlebotomy & Home Visit Services',
				)
			),
			'sal1_label'      => 'UK NHS Band 2–3 Typical Pay',
			'sal1_val'        => '£24,000 – £28,500+ / yr',
			'sal2_label'      => 'Private / Agency / Mobile',
			'sal2_val'        => '£15 – £25+ / hr',
		),
		'reviews'          => array(
			'enabled'         => '1',
			'kicker'          => 'Student Reviews & Success Stories',
			'title_prefix'    => 'What Our',
			'title_highlight' => 'UK Graduates Say',
			'subtitle'        => 'Real experiences from complete beginners and healthcare staff who overcame needle nerves, mastered practical blood draws, and secured UK clinical roles.',
			'cta_label'       => 'View All Verified UK Graduate Reviews →',
			'cta_url'         => mc_get_page_url( 'testimonials' ),
		),
		'featured_courses' => array(
			'enabled'          => '1',
			'show_eligibility' => '1',
			'kicker'           => 'In-Clinic London Training',
			'title'            => 'Featured Career-Ready Phlebotomy Courses',
			'subtitle'         => 'Delivered face-to-face at 59A Greenford Avenue, London W7 1LL — choose your pathway and reserve your seat online.',
			'cta_label'        => 'View All Courses →',
			'cta_url'          => $courses_url,
		),
		'video_gallery'    => array(
			'enabled'   => '1',
			'kicker'    => 'Consolidated Video Gallery · Real Graduate Proof',
			'title'     => 'Watch More Phlebotomy Graduate Stories',
			'subtitle'  => 'Hear directly from nurses, doctors, and beginners who qualified at our West London clinic.',
			'cta_label' => 'View All Testimonials →',
			'cta_url'   => mc_get_page_url( 'testimonials' ),
		),
		'direct_booking'   => array(
			'enabled'       => '1',
			'kicker'        => 'Direct London Clinic Booking',
			'title'         => 'Reserve Your Seat',
			'subtitle'      => 'Train face-to-face at 59A Greenford Avenue, London W7 1LL (3–5 mins walk from Hanwell Station, Elizabeth Line). Pick an open clinic session below or click Select Date & Time in the form.',
			'form_title'    => 'Reserve Your Seat',
			'form_subtitle' => 'Choose course, click Select Date & Time, and proceed via PayPal.',
		),
		'guarantee'        => array(
			'enabled'    => '1',
			'pill'       => 'AN INDUSTRY FIRST · 99.6% PASS RATE',
			'title'      => '100% Iron-Clad Satisfaction Guarantee',
			'quote'      => '“If, by 12PM noon on the 1st day of training, you believe you’ve made a mistake & that you don’t belong here or are otherwise disappointed, FOR ANY REASON we’ll refund your fees in full — PLUS £25 in documented travel expenses.”',
			'credit'     => 'Kay Griffiths (Principal) & Dr. Shahbaz A. Cheema (Course Director) · 59A Greenford Avenue, London W7 1LL',
			'cta1_label' => 'Reserve Risk-Free Today →',
			'cta1_url'   => '#upcoming-dates',
			'cta2_label' => 'Read Full Written Guarantee',
			'cta2_url'   => mc_get_page_url( 'hundred-percent-guarantee' ),
		),
		'images_gallery'   => array(
			'enabled'         => '1',
			'kicker'          => 'Inside Our West London Clinic',
			'title_prefix'    => 'Phlebotomy Training',
			'title_highlight' => 'Images Gallery',
			'subtitle'        => 'Real classroom & hands-on dry lab sessions — click any image to expand full size in Lightbox.',
		),
		'faqs'             => array(
			'enabled'         => '1',
			'kicker'          => 'Clear Answers Before You Book',
			'title_prefix'    => 'Frequently Asked',
			'title_highlight' => 'Questions',
			'subtitle'        => 'Everything you need to know about eligibility, certification, NHS & private roles, fees, and flexible rescheduling.',
			'faq1_q'          => 'Do I need any medical background or qualifications to take this course?',
			'faq1_a'          => 'No — our Non-Medical Beginners + Advance course is open to all complete beginners aged 18+ with zero prior medical background or qualifications. If you are already a nurse, doctor, HCA, paramedic, or biomedical student, you can join our Fast-Track Medical Background pathway.',
			'faq2_q'          => 'Will I get a certificate upon completion?',
			'faq2_a'          => 'Yes. You receive an accredited Certificate of Attendance upon completing Part One (Theory & Hands-On Dry Lab), and an NHS-accepted Certificate of Competence mapped to UK Skills for Health National Occupational Standards (NOS) upon successful completion of your supervised Part Two Live Bloods placement.',
			'faq3_q'          => 'Can I apply for NHS or private phlebotomist jobs with this certificate?',
			'faq3_a'          => 'Yes — your accredited certificate qualifies you to apply directly for entry-level NHS Band 2 / Band 3 phlebotomist vacancies, GP surgeries, private diagnostic laboratories, and mobile clinics. As is standard across UK healthcare, individual NHS Trusts complete a short local workplace induction / competency sign-off when you start, and our hands-on training + NHS interview guidance prepares you to pass smoothly.',
			'faq4_q'          => 'What is included in the course fee?',
			'faq4_a'          => 'Your course fee includes all face-to-face clinical instruction from NHS-practising trainers, realistic anatomical training arms, Vacutainer & butterfly venepuncture consumables, PPE, training workbook/materials, and certification — with strictly no hidden charges.',
			'faq5_q'          => 'What happens if I need to reschedule my training date?',
			'faq5_a'          => 'Plans change — simply contact our London Clinic Directorate on ' . $s['phone_primary'] . ' or email ' . $s['email_clinic'] . ' at least 48 hours before your scheduled clinic date and our team will smoothly transfer your booking to another convenient upcoming session at no extra stress.',
		),
		'final_cta'        => array(
			'enabled'         => '1',
			'pill'            => 'LIMITED TO 10 LEARNERS PER SESSION',
			'title_prefix'    => 'Ready to Start Your Career as a',
			'title_highlight' => 'Certified Phlebotomist?',
			'subtitle'        => 'Spaces are strictly limited per session to maintain 1-to-1 practical supervision.',
			'cta1_label'      => 'Book Your Seat Online →',
			'cta1_url'        => '#upcoming-dates',
			'cta2_label'      => 'Request a Call Back',
			'cta2_url'        => mc_get_page_url( 'contact' ),
		),
	);
}

/**
 * Retrieve saved Homepage sections config merged cleanly with defaults.
 *
 * @return array<string, array<string, mixed>>
 */
function mc_get_home_config() {
	$defaults = mc_get_home_defaults();
	$saved    = get_option( 'mc_home_sections_config', array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}

	$merged = array();
	foreach ( $defaults as $sec_key => $sec_def ) {
		$sec_saved          = isset( $saved[ $sec_key ] ) && is_array( $saved[ $sec_key ] ) ? $saved[ $sec_key ] : array();
		$merged[ $sec_key ] = wp_parse_args( $sec_saved, $sec_def );
	}

	return $merged;
}

/**
 * Register "Homepage Builder" submenu under Clinic Bookings.
 */
function mc_register_homepage_editor_menu() {
	add_submenu_page(
		'mc-settings',
		__( 'Homepage Sections & Content', 'maxis-clinic' ),
		__( 'Homepage Builder', 'maxis-clinic' ),
		'manage_options',
		'mc-homepage-editor',
		'mc_render_homepage_editor_page'
	);
}
add_action( 'admin_menu', 'mc_register_homepage_editor_menu', 20 );

/**
 * Add a direct 1-click "Edit & Toggle Homepage Sections" meta box on Pages -> Edit Home.
 */
function mc_add_home_page_shortcut_metabox() {
	$front_id = (int) get_option( 'page_on_front' );
	global $post;
	if ( ! $post || 'page' !== $post->post_type ) {
		return;
	}
	if ( $front_id > 0 && (int) $post->ID !== $front_id ) {
		return;
	}
	if ( 0 === $front_id && ! in_array( $post->post_name, array( 'home', 'homepage', 'front-page' ), true ) ) {
		return;
	}

	add_meta_box(
		'mc_homepage_builder_shortcut',
		__( 'Maxis Clinic — Dynamic Homepage Sections Manager', 'maxis-clinic' ),
		'mc_render_home_page_shortcut_metabox',
		'page',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'mc_add_home_page_shortcut_metabox' );

/**
 * Render the meta box shortcut on the WordPress Front Page editor.
 */
function mc_render_home_page_shortcut_metabox() {
	$hc      = mc_get_home_config();
	$enabled = 0;
	$total   = count( $hc );
	foreach ( $hc as $sec ) {
		if ( '1' === (string) ( $sec['enabled'] ?? '1' ) ) {
			$enabled++;
		}
	}
	$editor_url = admin_url( 'admin.php?page=mc-homepage-editor' );
	?>
	<div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:14px;padding:8px 4px;">
		<div>
			<strong style="font-size:15px;color:#064E40;display:block;margin-bottom:4px;">Show/Hide Any Section &amp; Edit Headings, Content, FAQs &amp; CTA Links</strong>
			<span style="color:#475569;font-size:13px;">Currently <strong><?php echo esc_html( (string) $enabled ); ?> of <?php echo esc_html( (string) $total ); ?></strong> homepage sections are active. Manage toggles, copy, curriculum, FAQs, and button URLs without any page builder.</span>
		</div>
		<a href="<?php echo esc_url( $editor_url ); ?>" class="button button-primary button-hero" style="background:#0C8870;border-color:#096D59;">
			Open Homepage Builder &rarr;
		</a>
	</div>
	<?php
}

/**
 * Helper to split newline-separated text into clean array of non-empty lines.
 *
 * @param string $text Raw newline string.
 * @return array<int, string>
 */
function mc_split_lines( $text ) {
	$lines = preg_split( '/\r\n|\r|\n/', (string) $text );
	$out   = array();
	foreach ( (array) $lines as $ln ) {
		$ln = trim( (string) $ln );
		if ( '' !== $ln ) {
			$out[] = $ln;
		}
	}
	return $out;
}

/**
 * Render the full Homepage Builder admin page (Show/Hide toggles + inline content & CTA editor).
 */
function mc_render_homepage_editor_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( 'Access denied.' );
	}

	wp_enqueue_media();
	$defaults = mc_get_home_defaults();
	$notice   = '';

	// Handle Reset to Defaults.
	if ( isset( $_POST['mc_reset_home_sections'] ) && check_admin_referer( 'mc_home_sections_nonce' ) ) {
		delete_option( 'mc_home_sections_config' );
		$notice = 'All homepage sections and copy have been restored to theme defaults.';
	}

	// Handle Save.
	if ( isset( $_POST['mc_save_home_sections'] ) && check_admin_referer( 'mc_home_sections_nonce' ) ) {
		$posted = isset( $_POST['mc_sec'] ) && is_array( $_POST['mc_sec'] ) ? wp_unslash( $_POST['mc_sec'] ) : array();
		$clean  = array();

		foreach ( $defaults as $sec_key => $sec_def ) {
			$in                = isset( $posted[ $sec_key ] ) && is_array( $posted[ $sec_key ] ) ? $posted[ $sec_key ] : array();
			$clean[ $sec_key ] = array();

			foreach ( $sec_def as $field_key => $def_val ) {
				if ( 'slides' === $field_key ) {
					$raw_slides = isset( $in['slides'] ) && is_array( $in['slides'] ) ? $in['slides'] : array();
					$clean_sl   = array();
					foreach ( $raw_slides as $sl ) {
						$m_url = isset( $sl['media_url'] ) ? trim( (string) $sl['media_url'] ) : '';
						if ( '' === $m_url ) {
							continue;
						}
						$l_url = isset( $sl['link_url'] ) ? trim( (string) $sl['link_url'] ) : '';
						$clean_sl[] = array(
							'type'      => ( isset( $sl['type'] ) && 'video' === $sl['type'] ) ? 'video' : 'image',
							'media_url' => esc_url_raw( $m_url ),
							'title'     => sanitize_text_field( (string) ( $sl['title'] ?? '' ) ),
							'badge'     => sanitize_text_field( (string) ( $sl['badge'] ?? '' ) ),
							'link_url'  => ( 0 === strpos( $l_url, '#' ) || 0 === strpos( $l_url, '/' ) ) ? sanitize_text_field( $l_url ) : esc_url_raw( $l_url ),
						);
					}
					$clean[ $sec_key ][ $field_key ] = $clean_sl;
				} elseif ( 'notices' === $field_key ) {
					$raw_n   = isset( $in['notices'] ) && is_array( $in['notices'] ) ? $in['notices'] : array();
					$clean_n = array();
					foreach ( $raw_n as $nt ) {
						$txt = isset( $nt['text'] ) ? trim( (string) $nt['text'] ) : '';
						if ( '' === $txt ) {
							continue;
						}
						$n_url     = isset( $nt['url'] ) ? trim( (string) $nt['url'] ) : '';
						$clean_n[] = array(
							'badge' => sanitize_text_field( (string) ( $nt['badge'] ?? '' ) ),
							'text'  => sanitize_text_field( $txt ),
							'url'   => ( 0 === strpos( $n_url, '#' ) || 0 === strpos( $n_url, '/' ) ) ? sanitize_text_field( $n_url ) : esc_url_raw( $n_url ),
						);
					}
					$clean[ $sec_key ][ $field_key ] = $clean_n;
				} elseif ( 'enabled' === $field_key || 'show_eligibility' === $field_key ) {
					$clean[ $sec_key ][ $field_key ] = ! empty( $in[ $field_key ] ) ? '1' : '0';
				} elseif ( false !== strpos( $field_key, '_url' ) ) {
					$raw_url                         = trim( (string) ( $in[ $field_key ] ?? '' ) );
					$clean[ $sec_key ][ $field_key ] = ( 0 === strpos( $raw_url, '#' ) || 0 === strpos( $raw_url, '/' ) )
						? sanitize_text_field( $raw_url )
						: esc_url_raw( $raw_url );
				} elseif ( false !== strpos( $field_key, 'bullets' ) || false !== strpos( $field_key, '_d' ) || false !== strpos( $field_key, '_a' ) || in_array( $field_key, array( 'lead', 'subtitle', 'quote' ), true ) ) {
					$clean[ $sec_key ][ $field_key ] = sanitize_textarea_field( (string) ( $in[ $field_key ] ?? $def_val ) );
				} else {
					$clean[ $sec_key ][ $field_key ] = sanitize_text_field( (string) ( $in[ $field_key ] ?? $def_val ) );
				}
			}
		}

		update_option( 'mc_home_sections_config', $clean, false );
		$notice = 'Homepage sections, visibility toggles, copy, and CTA links saved successfully!';
	}

	$hc = mc_get_home_config();

	$sections_meta = array(
		'hero'             => array(
			'label' => 'Section 1 — Hero Banner & Dual Top Videos',
			'desc'  => 'Main dark obsidian-teal headline, bullets, CTA links & security notice.',
		),
		'trust_strip'      => array(
			'label' => 'Section 2 — Trust & Accreditation Strip',
			'desc'  => 'Full-width 4-card trust bar directly beneath the Hero.',
		),
		'why_train'        => array(
			'label' => 'Section 3 — Why Train With Phlebotomy.org.uk?',
			'desc'  => '4-column Course Overview & Key Highlights icon grid.',
		),
		'upcoming_dates'   => array(
			'label' => 'Section 4 — Upcoming Phlebotomy Training Dates & Venues',
			'desc'  => 'Filterable city booking table connected to live schedule & PayPal drawer.',
		),
		'curriculum'       => array(
			'label' => 'Section 5 — Complete Phlebotomy Course Curriculum',
			'desc'  => '6-module expandable clinical syllabus accordion.',
		),
		'career'           => array(
			'label' => 'Section 6 — Who Should Enrol & Career Opportunities',
			'desc'  => 'Dark 2-column split with eligibility list, work destinations & UK salary insight.',
		),
		'reviews'          => array(
			'label' => 'Section 7 — What Our UK Graduates Say (Auto-Slide Carousel)',
			'desc'  => 'Drag/swipe carousel pulling live reviews from Clinic Bookings → Testimonials.',
		),
		'featured_courses' => array(
			'label' => 'Optional — Featured Courses & 5-Second Eligibility Checker',
			'desc'  => 'Course cards (£187 / £227) + interactive background matcher.',
		),
		'video_gallery'    => array(
			'label' => 'Consolidated — Watch More Graduate Video Stories',
			'desc'  => 'Dark video gallery moved from /video-gallery/ onto Homepage (manage videos in Testimonials).',
		),
		'direct_booking'   => array(
			'label' => 'Optional — Direct London Clinic Booking Form (Reserve Your Seat)',
			'desc'  => 'Inline booking calendar & form section (toggle OFF if you prefer booking via Section 4 table only).',
		),
		'guarantee'        => array(
			'label' => 'Trust Asset — 100% Iron-Clad Satisfaction Guarantee',
			'desc'  => 'Dark guarantee statement + refund certificate showcase.',
		),
		'images_gallery'   => array(
			'label' => 'Consolidated — Phlebotomy Training Images Gallery',
			'desc'  => 'Lightbox photo gallery moved from /images-gallery/ (manage photos in Images Gallery).',
		),
		'faqs'             => array(
			'label' => 'Section 8 — Frequently Asked Questions (5 FAQs)',
			'desc'  => 'Expandable buyer-objection FAQ accordion.',
		),
		'final_cta'        => array(
			'label' => 'Section 9 — Final Call-to-Action Banner',
			'desc'  => 'Closing conversion banner above the minimalist compliance footer.',
		),
	);
	?>
	<div class="wrap mc-admin-wrap">
		<div style="display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:14px;margin-bottom:16px;">
			<div>
				<h1 style="margin:0 0 4px;">Homepage Sections Manager &amp; Content Editor</h1>
				<p style="margin:0;color:#475569;">Toggle any Homepage section <strong>ON / OFF</strong> instantly, and edit headings, text, bullets, FAQs, and CTA button links below.</p>
			</div>
			<div style="display:flex;gap:10px;align-items:center;">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" target="_blank" rel="noopener" class="button">View Live Homepage &rarr;</a>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=mc-reviews' ) ); ?>" class="button">Manage Reviews &amp; Videos</a>
				<a href="<?php echo esc_url( admin_url( 'admin.php?page=mc-gallery' ) ); ?>" class="button">Manage Images Gallery</a>
			</div>
		</div>

		<?php if ( $notice ) : ?>
			<div class="notice notice-success is-dismissible"><p><?php echo esc_html( $notice ); ?></p></div>
		<?php endif; ?>

		<style>
			.mc-hb-list { display: flex; flex-direction: column; gap: 12px; max-width: 1080px; }
			.mc-hb-card { background: #fff; border: 1px solid #d7e5e1; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(6,78,64,0.05); }
			.mc-hb-card.is-disabled { opacity: 0.72; background: #f8fafc; }
			.mc-hb-head { display: flex; align-items: center; justify-content: space-between; gap: 14px; padding: 14px 18px; cursor: pointer; user-select: none; background: #fff; }
			.mc-hb-card.is-disabled .mc-hb-head { background: #f8fafc; }
			.mc-hb-head:hover { background: #f4faf8; }
			.mc-hb-title-wrap { flex: 1; min-width: 0; }
			.mc-hb-title { font-size: 15px; font-weight: 700; color: #064E40; display: block; }
			.mc-hb-desc { font-size: 12.5px; color: #64748b; display: block; margin-top: 2px; }
			.mc-hb-actions { display: flex; align-items: center; gap: 12px; flex-shrink: 0; }
			.mc-hb-switch { position: relative; display: inline-flex; align-items: center; gap: 8px; font-size: 12px; font-weight: 700; cursor: pointer; }
			.mc-hb-switch input { position: absolute; opacity: 0; width: 0; height: 0; }
			.mc-hb-slider { width: 44px; height: 24px; border-radius: 999px; background: #cbd5e1; position: relative; transition: background 0.2s; display: inline-block; }
			.mc-hb-slider::after { content: ''; position: absolute; left: 3px; top: 3px; width: 18px; height: 18px; border-radius: 50%; background: #fff; box-shadow: 0 1px 3px rgba(0,0,0,0.2); transition: transform 0.2s; }
			.mc-hb-switch input:checked + .mc-hb-slider { background: #0C8870; }
			.mc-hb-switch input:checked + .mc-hb-slider::after { transform: translateX(20px); }
			.mc-hb-state-txt { min-width: 44px; text-align: left; color: #0C8870; }
			.mc-hb-card.is-disabled .mc-hb-state-txt { color: #94a3b8; }
			.mc-hb-expand { border: 1px solid #cbd5e1; background: #fff; border-radius: 8px; padding: 5px 11px; font-size: 12px; font-weight: 600; color: #334155; cursor: pointer; }
			.mc-hb-body { display: none; padding: 18px; border-top: 1px solid #e2e8f0; background: #fbfefd; }
			.mc-hb-card.is-open .mc-hb-body { display: block; }
			.mc-hb-grid-2 { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 14px; margin-bottom: 12px; }
			.mc-hb-grid-3 { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px; margin-bottom: 12px; }
			.mc-hb-field { margin-bottom: 12px; }
			.mc-hb-field label { display: block; font-weight: 600; font-size: 12.5px; color: #1e293b; margin-bottom: 4px; }
			.mc-hb-subbox { background: #fff; border: 1px solid #e2e8f0; border-radius: 10px; padding: 12px 14px; margin-bottom: 10px; }
			.mc-hb-subbox h4 { margin: 0 0 10px; font-size: 13px; color: #0C8870; }
			.mc-hb-savebar { position: sticky; bottom: 0; z-index: 20; background: rgba(255,255,255,0.96); backdrop-filter: blur(8px); border-top: 1px solid #d7e5e1; padding: 14px 18px; margin-top: 18px; max-width: 1080px; display: flex; align-items: center; justify-content: space-between; gap: 12px; border-radius: 12px; box-shadow: 0 -4px 18px rgba(6,78,64,0.08); }
			@media (max-width: 782px) { .mc-hb-grid-2, .mc-hb-grid-3 { grid-template-columns: 1fr; } }
		</style>

		<form method="post">
			<?php wp_nonce_field( 'mc_home_sections_nonce' ); ?>

			<div class="mc-hb-list">
				<?php foreach ( $sections_meta as $key => $meta ) : ?>
					<?php
					$d          = $hc[ $key ] ?? array();
					$is_enabled = '1' === (string) ( $d['enabled'] ?? '1' );
					?>
					<div class="mc-hb-card <?php echo $is_enabled ? '' : 'is-disabled'; ?>" data-hb-card>
						<div class="mc-hb-head" data-hb-toggle>
							<div class="mc-hb-title-wrap">
								<span class="mc-hb-title"><?php echo esc_html( $meta['label'] ); ?></span>
								<span class="mc-hb-desc"><?php echo esc_html( $meta['desc'] ); ?></span>
							</div>
							<div class="mc-hb-actions">
								<label class="mc-hb-switch" onclick="event.stopPropagation();">
									<input type="checkbox" name="mc_sec[<?php echo esc_attr( $key ); ?>][enabled]" value="1" <?php checked( $is_enabled ); ?> data-hb-enable>
									<span class="mc-hb-slider"></span>
									<span class="mc-hb-state-txt"><?php echo $is_enabled ? 'Visible' : 'Hidden'; ?></span>
								</label>
								<button type="button" class="mc-hb-expand">Edit Content</button>
							</div>
						</div>

						<div class="mc-hb-body">
							<?php if ( 'hero' === $key ) : ?>
								<div class="mc-hb-field"><label>Eyebrow Tag</label><input type="text" class="widefat" name="mc_sec[hero][eyebrow]" value="<?php echo esc_attr( $d['eyebrow'] ); ?>"></div>
								<div class="mc-hb-grid-2">
									<div><label>Headline (White Part)</label><input type="text" class="widefat" name="mc_sec[hero][title_prefix]" value="<?php echo esc_attr( $d['title_prefix'] ); ?>"></div>
									<div><label>Headline Highlight (Teal Accent)</label><input type="text" class="widefat" name="mc_sec[hero][title_highlight]" value="<?php echo esc_attr( $d['title_highlight'] ); ?>"></div>
								</div>
								<div class="mc-hb-field"><label>Hero Sub-Headline / Quote</label><textarea class="widefat" rows="3" name="mc_sec[hero][lead]"><?php echo esc_textarea( $d['lead'] ); ?></textarea></div>
								<div class="mc-hb-field"><label>Checkmark Bullets (1 bullet per line)</label><textarea class="widefat" rows="4" name="mc_sec[hero][bullets]"><?php echo esc_textarea( $d['bullets'] ); ?></textarea></div>
								<div class="mc-hb-grid-2">
									<div><label>Primary CTA Button Text</label><input type="text" class="widefat" name="mc_sec[hero][cta1_label]" value="<?php echo esc_attr( $d['cta1_label'] ); ?>"></div>
									<div><label>Primary CTA Button Link (URL or #anchor)</label><input type="text" class="widefat" name="mc_sec[hero][cta1_url]" value="<?php echo esc_attr( $d['cta1_url'] ); ?>"></div>
								</div>
								<div class="mc-hb-grid-2">
									<div><label>Secondary CTA Button Text</label><input type="text" class="widefat" name="mc_sec[hero][cta2_label]" value="<?php echo esc_attr( $d['cta2_label'] ); ?>"></div>
									<div><label>Secondary CTA Button Link (URL or #anchor)</label><input type="text" class="widefat" name="mc_sec[hero][cta2_url]" value="<?php echo esc_attr( $d['cta2_url'] ); ?>"></div>
								</div>
								<div class="mc-hb-grid-2">
									<div><label>Security Notice Link Text (leave blank to hide)</label><input type="text" class="widefat" name="mc_sec[hero][warn_label]" value="<?php echo esc_attr( $d['warn_label'] ); ?>"></div>
									<div><label>Security Notice Link URL</label><input type="text" class="widefat" name="mc_sec[hero][warn_url]" value="<?php echo esc_attr( $d['warn_url'] ); ?>"></div>
								</div>
								<div class="mc-hb-grid-2">
									<div><label>Dynamic Offer/Notice Badge</label><input type="text" class="widefat" name="mc_sec[hero][notice_badge]" value="<?php echo esc_attr( $d['notice_badge'] ?? 'LIMITED OFFER' ); ?>"></div>
									<div><label>Dynamic Offer/Notice Text (leave blank to hide)</label><input type="text" class="widefat" name="mc_sec[hero][notice_text]" value="<?php echo esc_attr( $d['notice_text'] ?? '' ); ?>"></div>
								</div>
								<div><label>Dynamic Offer/Notice Link URL</label><input type="text" class="widefat" name="mc_sec[hero][notice_url]" value="<?php echo esc_attr( $d['notice_url'] ?? '' ); ?>"></div>

								<hr style="margin:18px 0;">
								<h4 style="margin:0 0 8px;">Full-Width Animated Offer &amp; Notice Bar (Multiple Notices)</h4>
								<p class="description" style="margin-bottom:10px;">Displays full-width at the bottom of the Hero and rotates smoothly between multiple offers/notices.</p>
								<div id="mc-hero-notices-list" style="display:flex;flex-direction:column;gap:8px;">
									<?php
									$hero_notices = ! empty( $d['notices'] ) && is_array( $d['notices'] ) ? $d['notices'] : array();
									if ( empty( $hero_notices ) && ! empty( $d['notice_text'] ) ) {
										$hero_notices = array(
											array(
												'badge' => $d['notice_badge'] ?? 'LIMITED OFFER',
												'text'  => $d['notice_text'],
												'url'   => $d['notice_url'] ?? '',
											),
										);
									}
									foreach ( $hero_notices as $n_idx => $nt ) :
										?>
										<div class="mc-hero-notice-row" style="background:#f8fafc;border:1px solid #cbd5e1;border-radius:8px;padding:10px;">
											<div style="display:grid;grid-template-columns:1fr 2fr 1.2fr auto;gap:8px;align-items:end;">
												<div>
													<label>Badge</label>
													<input type="text" class="widefat" name="mc_sec[hero][notices][<?php echo esc_attr( $n_idx ); ?>][badge]" value="<?php echo esc_attr( $nt['badge'] ?? '' ); ?>" placeholder="LIMITED OFFER">
												</div>
												<div>
													<label>Notice Text *</label>
													<input type="text" class="widefat" name="mc_sec[hero][notices][<?php echo esc_attr( $n_idx ); ?>][text]" value="<?php echo esc_attr( $nt['text'] ?? '' ); ?>" placeholder="Offer or notice message...">
												</div>
												<div>
													<label>Link URL</label>
													<input type="text" class="widefat" name="mc_sec[hero][notices][<?php echo esc_attr( $n_idx ); ?>][url]" value="<?php echo esc_attr( $nt['url'] ?? '' ); ?>" placeholder="/book-your-clinic-slot/">
												</div>
												<button type="button" class="button button-small mc-notice-rm" style="color:#b91c1c;">Remove</button>
											</div>
										</div>
									<?php endforeach; ?>
								</div>
								<p style="margin-top:8px;">
									<button type="button" class="button button-secondary" id="mc-add-hero-notice">+ Add Notification</button>
								</p>
								<template id="mc-hero-notice-tpl">
									<div class="mc-hero-notice-row" style="background:#f8fafc;border:1px solid #cbd5e1;border-radius:8px;padding:10px;">
										<div style="display:grid;grid-template-columns:1fr 2fr 1.2fr auto;gap:8px;align-items:end;">
											<div><label>Badge</label><input type="text" class="widefat" name="mc_sec[hero][notices][__NIDX__][badge]" value="NEW NOTICE"></div>
											<div><label>Notice Text *</label><input type="text" class="widefat" name="mc_sec[hero][notices][__NIDX__][text]" value="" placeholder="Offer or notice message..."></div>
											<div><label>Link URL</label><input type="text" class="widefat" name="mc_sec[hero][notices][__NIDX__][url]" value="" placeholder="/book-your-clinic-slot/"></div>
											<button type="button" class="button button-small mc-notice-rm" style="color:#b91c1c;">Remove</button>
										</div>
									</div>
								</template>
								<script>
								jQuery(function($){
									var nList = $('#mc-hero-notices-list');
									var nIdx = nList.children('.mc-hero-notice-row').length;
									nList.on('click', '.mc-notice-rm', function(){ $(this).closest('.mc-hero-notice-row').remove(); });
									$('#mc-add-hero-notice').on('click', function(){
										var tpl = $('#mc-hero-notice-tpl').html().replace(/__NIDX__/g, nIdx++);
										nList.append($(tpl));
									});
								});
								</script>

								<hr style="margin:18px 0;">
								<h4 style="margin:0 0 8px;">Hero Right 1:1 Carousel Slides (Images, Videos &amp; Links)</h4>
								<p class="description" style="margin-bottom:10px;">Auto-rotating 1:1 square carousel on the right side of the Hero. Add Images, YouTube/MP4 Videos, and optional click links.</p>
								<div id="mc-hero-slides-list" style="display:flex;flex-direction:column;gap:10px;">
									<?php
									$hero_slides = ! empty( $d['slides'] ) && is_array( $d['slides'] ) ? $d['slides'] : array();
									foreach ( $hero_slides as $s_idx => $sl ) :
										?>
										<div class="mc-hero-slide-row" style="background:#f8fafc;border:1px solid #cbd5e1;border-radius:8px;padding:12px;">
											<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
												<strong>Slide</strong>
												<div style="display:flex;gap:6px;">
													<button type="button" class="button button-small mc-slide-up">↑</button>
													<button type="button" class="button button-small mc-slide-down">↓</button>
													<button type="button" class="button button-small mc-slide-rm" style="color:#b91c1c;">Remove</button>
												</div>
											</div>
											<div class="mc-hb-grid-2" style="margin-bottom:8px;">
												<div>
													<label>Slide Type</label>
													<select name="mc_sec[hero][slides][<?php echo esc_attr( $s_idx ); ?>][type]" class="widefat">
														<option value="image" <?php selected( 'image', $sl['type'] ?? 'image' ); ?>>Image</option>
														<option value="video" <?php selected( 'video', $sl['type'] ?? 'image' ); ?>>Video (YouTube / MP4)</option>
													</select>
												</div>
												<div>
													<label>Top Badge (Optional)</label>
													<input type="text" class="widefat" name="mc_sec[hero][slides][<?php echo esc_attr( $s_idx ); ?>][badge]" value="<?php echo esc_attr( $sl['badge'] ?? '' ); ?>" placeholder="e.g. ▶ TRAINING VIDEO">
												</div>
											</div>
											<div style="margin-bottom:8px;">
												<label>Image or Video URL *</label>
												<div style="display:flex;gap:8px;">
													<input type="text" class="widefat mc-slide-media-input" name="mc_sec[hero][slides][<?php echo esc_attr( $s_idx ); ?>][media_url]" value="<?php echo esc_attr( $sl['media_url'] ?? '' ); ?>" placeholder="https://... (Image, YouTube, or MP4)">
													<button type="button" class="button button-secondary mc-slide-upload">Upload / Select</button>
												</div>
											</div>
											<div class="mc-hb-grid-2">
												<div>
													<label>Caption / Title (Optional)</label>
													<input type="text" class="widefat" name="mc_sec[hero][slides][<?php echo esc_attr( $s_idx ); ?>][title]" value="<?php echo esc_attr( $sl['title'] ?? '' ); ?>" placeholder="Slide caption...">
												</div>
												<div>
													<label>Click Link URL (Optional)</label>
													<input type="text" class="widefat" name="mc_sec[hero][slides][<?php echo esc_attr( $s_idx ); ?>][link_url]" value="<?php echo esc_attr( $sl['link_url'] ?? '' ); ?>" placeholder="/courses/ or https://...">
												</div>
											</div>
										</div>
									<?php endforeach; ?>
								</div>
								<p style="margin-top:10px;">
									<button type="button" class="button button-primary" id="mc-add-hero-slide">+ Add Carousel Slide</button>
								</p>
								<template id="mc-hero-slide-tpl">
									<div class="mc-hero-slide-row" style="background:#f8fafc;border:1px solid #cbd5e1;border-radius:8px;padding:12px;">
										<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:8px;">
											<strong>Slide</strong>
											<div style="display:flex;gap:6px;">
												<button type="button" class="button button-small mc-slide-up">↑</button>
												<button type="button" class="button button-small mc-slide-down">↓</button>
												<button type="button" class="button button-small mc-slide-rm" style="color:#b91c1c;">Remove</button>
											</div>
										</div>
										<div class="mc-hb-grid-2" style="margin-bottom:8px;">
											<div>
												<label>Slide Type</label>
												<select name="mc_sec[hero][slides][__IDX__][type]" class="widefat">
													<option value="image">Image</option>
													<option value="video">Video (YouTube / MP4)</option>
												</select>
											</div>
											<div>
												<label>Top Badge (Optional)</label>
												<input type="text" class="widefat" name="mc_sec[hero][slides][__IDX__][badge]" value="" placeholder="e.g. ▶ TRAINING VIDEO">
											</div>
										</div>
										<div style="margin-bottom:8px;">
											<label>Image or Video URL *</label>
											<div style="display:flex;gap:8px;">
												<input type="text" class="widefat mc-slide-media-input" name="mc_sec[hero][slides][__IDX__][media_url]" value="" placeholder="https://... (Image, YouTube, or MP4)">
												<button type="button" class="button button-secondary mc-slide-upload">Upload / Select</button>
											</div>
										</div>
										<div class="mc-hb-grid-2">
											<div>
												<label>Caption / Title (Optional)</label>
												<input type="text" class="widefat" name="mc_sec[hero][slides][__IDX__][title]" value="" placeholder="Slide caption...">
											</div>
											<div>
												<label>Click Link URL (Optional)</label>
												<input type="text" class="widefat" name="mc_sec[hero][slides][__IDX__][link_url]" value="" placeholder="/courses/ or https://...">
											</div>
										</div>
									</div>
								</template>
								<script>
								jQuery(function($){
									var list = $('#mc-hero-slides-list');
									var nextIdx = list.children('.mc-hero-slide-row').length;
									function bindSlide(row) {
										row.find('.mc-slide-rm').on('click', function(){ row.remove(); });
										row.find('.mc-slide-up').on('click', function(){ var p = row.prev('.mc-hero-slide-row'); if (p.length) row.insertBefore(p); });
										row.find('.mc-slide-down').on('click', function(){ var n = row.next('.mc-hero-slide-row'); if (n.length) row.insertAfter(n); });
										row.find('.mc-slide-upload').on('click', function(e){
											e.preventDefault();
											var inp = row.find('.mc-slide-media-input');
											var frame = wp.media({ title: 'Select Image or Video', button: { text: 'Use Media' }, multiple: false });
											frame.on('select', function(){
												var att = frame.state().get('selection').first().toJSON();
												inp.val(att.url);
												if (att.type === 'video') row.find('select').val('video');
												else if (att.type === 'image') row.find('select').val('image');
											});
											frame.open();
										});
									}
									list.children('.mc-hero-slide-row').each(function(){ bindSlide($(this)); });
									$('#mc-add-hero-slide').on('click', function(){
										var tpl = $('#mc-hero-slide-tpl').html().replace(/__IDX__/g, nextIdx++);
										var row = $(tpl);
										list.append(row);
										bindSlide(row);
									});
								});
								</script>

							<?php elseif ( 'trust_strip' === $key ) : ?>
								<?php for ( $i = 1; $i <= 4; $i++ ) : ?>
									<div class="mc-hb-grid-2">
										<div><label>Trust Card <?php echo (int) $i; ?> Title</label><input type="text" class="widefat" name="mc_sec[trust_strip][item<?php echo (int) $i; ?>_t]" value="<?php echo esc_attr( $d[ 'item' . $i . '_t' ] ); ?>"></div>
										<div><label>Trust Card <?php echo (int) $i; ?> Subtitle</label><input type="text" class="widefat" name="mc_sec[trust_strip][item<?php echo (int) $i; ?>_s]" value="<?php echo esc_attr( $d[ 'item' . $i . '_s' ] ); ?>"></div>
									</div>
								<?php endfor; ?>

							<?php elseif ( 'why_train' === $key ) : ?>
								<div class="mc-hb-grid-3">
									<div><label>Kicker</label><input type="text" class="widefat" name="mc_sec[why_train][kicker]" value="<?php echo esc_attr( $d['kicker'] ); ?>"></div>
									<div><label>Heading Prefix</label><input type="text" class="widefat" name="mc_sec[why_train][title_prefix]" value="<?php echo esc_attr( $d['title_prefix'] ); ?>"></div>
									<div><label>Heading Highlight</label><input type="text" class="widefat" name="mc_sec[why_train][title_highlight]" value="<?php echo esc_attr( $d['title_highlight'] ); ?>"></div>
								</div>
								<div class="mc-hb-field"><label>Section Subtitle</label><input type="text" class="widefat" name="mc_sec[why_train][subtitle]" value="<?php echo esc_attr( $d['subtitle'] ); ?>"></div>
								<?php for ( $i = 1; $i <= 4; $i++ ) : ?>
									<div class="mc-hb-subbox">
										<h4>Highlight Card 0<?php echo (int) $i; ?></h4>
										<div class="mc-hb-grid-2">
											<div><label>Card Title</label><input type="text" class="widefat" name="mc_sec[why_train][card<?php echo (int) $i; ?>_t]" value="<?php echo esc_attr( $d[ 'card' . $i . '_t' ] ); ?>"></div>
											<div><label>Bottom Tag Pill</label><input type="text" class="widefat" name="mc_sec[why_train][card<?php echo (int) $i; ?>_tag]" value="<?php echo esc_attr( $d[ 'card' . $i . '_tag' ] ); ?>"></div>
										</div>
										<div><label>Description</label><textarea class="widefat" rows="2" name="mc_sec[why_train][card<?php echo (int) $i; ?>_d]"><?php echo esc_textarea( $d[ 'card' . $i . '_d' ] ); ?></textarea></div>
									</div>
								<?php endfor; ?>

							<?php elseif ( 'upcoming_dates' === $key ) : ?>
								<div class="mc-hb-grid-3">
									<div><label>Kicker</label><input type="text" class="widefat" name="mc_sec[upcoming_dates][kicker]" value="<?php echo esc_attr( $d['kicker'] ); ?>"></div>
									<div><label>Heading Prefix</label><input type="text" class="widefat" name="mc_sec[upcoming_dates][title_prefix]" value="<?php echo esc_attr( $d['title_prefix'] ); ?>"></div>
									<div><label>Heading Highlight</label><input type="text" class="widefat" name="mc_sec[upcoming_dates][title_highlight]" value="<?php echo esc_attr( $d['title_highlight'] ); ?>"></div>
								</div>
								<div class="mc-hb-grid-2">
									<div><label>Subtitle</label><input type="text" class="widefat" name="mc_sec[upcoming_dates][subtitle]" value="<?php echo esc_attr( $d['subtitle'] ); ?>"></div>
									<div><label>Row Action Button Label</label><input type="text" class="widefat" name="mc_sec[upcoming_dates][btn_label]" value="<?php echo esc_attr( $d['btn_label'] ); ?>"></div>
								</div>
								<p class="description">Live London clinic dates &amp; seat counts are managed under <a href="<?php echo esc_url( admin_url( 'admin.php?page=mc-schedule' ) ); ?>">Clinic Bookings &rarr; Schedule &amp; Holidays</a>.</p>

							<?php elseif ( 'curriculum' === $key ) : ?>
								<div class="mc-hb-grid-3">
									<div><label>Kicker</label><input type="text" class="widefat" name="mc_sec[curriculum][kicker]" value="<?php echo esc_attr( $d['kicker'] ); ?>"></div>
									<div><label>Heading Prefix</label><input type="text" class="widefat" name="mc_sec[curriculum][title_prefix]" value="<?php echo esc_attr( $d['title_prefix'] ); ?>"></div>
									<div><label>Heading Highlight</label><input type="text" class="widefat" name="mc_sec[curriculum][title_highlight]" value="<?php echo esc_attr( $d['title_highlight'] ); ?>"></div>
								</div>
								<div class="mc-hb-field"><label>Subtitle</label><input type="text" class="widefat" name="mc_sec[curriculum][subtitle]" value="<?php echo esc_attr( $d['subtitle'] ); ?>"></div>
								<?php for ( $i = 1; $i <= 6; $i++ ) : ?>
									<div class="mc-hb-subbox">
										<h4>Module 0<?php echo (int) $i; ?></h4>
										<div class="mc-hb-field"><label>Module Title</label><input type="text" class="widefat" name="mc_sec[curriculum][mod<?php echo (int) $i; ?>_t]" value="<?php echo esc_attr( $d[ 'mod' . $i . '_t' ] ); ?>"></div>
										<div class="mc-hb-field"><label>Module Details</label><textarea class="widefat" rows="2" name="mc_sec[curriculum][mod<?php echo (int) $i; ?>_d]"><?php echo esc_textarea( $d[ 'mod' . $i . '_d' ] ); ?></textarea></div>
										<div><label>Takeaway Tags (comma-separated)</label><input type="text" class="widefat" name="mc_sec[curriculum][mod<?php echo (int) $i; ?>_tags]" value="<?php echo esc_attr( $d[ 'mod' . $i . '_tags' ] ); ?>"></div>
									</div>
								<?php endfor; ?>

							<?php elseif ( 'career' === $key ) : ?>
								<div class="mc-hb-grid-3">
									<div><label>Kicker</label><input type="text" class="widefat" name="mc_sec[career][kicker]" value="<?php echo esc_attr( $d['kicker'] ); ?>"></div>
									<div><label>Heading Prefix</label><input type="text" class="widefat" name="mc_sec[career][title_prefix]" value="<?php echo esc_attr( $d['title_prefix'] ); ?>"></div>
									<div><label>Heading Highlight</label><input type="text" class="widefat" name="mc_sec[career][title_highlight]" value="<?php echo esc_attr( $d['title_highlight'] ); ?>"></div>
								</div>
								<div class="mc-hb-field"><label>Subtitle</label><input type="text" class="widefat" name="mc_sec[career][subtitle]" value="<?php echo esc_attr( $d['subtitle'] ); ?>"></div>
								<div class="mc-hb-grid-2">
									<div class="mc-hb-subbox">
										<h4>Left Column (Who Should Enrol)</h4>
										<div class="mc-hb-field"><label>Kicker</label><input type="text" class="widefat" name="mc_sec[career][left_kicker]" value="<?php echo esc_attr( $d['left_kicker'] ); ?>"></div>
										<div class="mc-hb-field"><label>Column Heading</label><input type="text" class="widefat" name="mc_sec[career][left_title]" value="<?php echo esc_attr( $d['left_title'] ); ?>"></div>
										<div class="mc-hb-field"><label>Bullets (1 per line)</label><textarea class="widefat" rows="4" name="mc_sec[career][left_bullets]"><?php echo esc_textarea( $d['left_bullets'] ); ?></textarea></div>
										<div class="mc-hb-field"><label>Bottom Note Title</label><input type="text" class="widefat" name="mc_sec[career][left_foot_t]" value="<?php echo esc_attr( $d['left_foot_t'] ); ?>"></div>
										<div><label>Bottom Note Subtitle</label><input type="text" class="widefat" name="mc_sec[career][left_foot_s]" value="<?php echo esc_attr( $d['left_foot_s'] ); ?>"></div>
									</div>
									<div class="mc-hb-subbox">
										<h4>Right Column (Careers &amp; Salary Insight)</h4>
										<div class="mc-hb-field"><label>Kicker</label><input type="text" class="widefat" name="mc_sec[career][right_kicker]" value="<?php echo esc_attr( $d['right_kicker'] ); ?>"></div>
										<div class="mc-hb-field"><label>Column Heading</label><input type="text" class="widefat" name="mc_sec[career][right_title]" value="<?php echo esc_attr( $d['right_title'] ); ?>"></div>
										<div class="mc-hb-field"><label>Workplaces (1 per line)</label><textarea class="widefat" rows="4" name="mc_sec[career][right_bullets]"><?php echo esc_textarea( $d['right_bullets'] ); ?></textarea></div>
										<div class="mc-hb-grid-2">
											<div><label>Salary 1 Label</label><input type="text" class="widefat" name="mc_sec[career][sal1_label]" value="<?php echo esc_attr( $d['sal1_label'] ); ?>"></div>
											<div><label>Salary 1 Value</label><input type="text" class="widefat" name="mc_sec[career][sal1_val]" value="<?php echo esc_attr( $d['sal1_val'] ); ?>"></div>
										</div>
										<div class="mc-hb-grid-2">
											<div><label>Salary 2 Label</label><input type="text" class="widefat" name="mc_sec[career][sal2_label]" value="<?php echo esc_attr( $d['sal2_label'] ); ?>"></div>
											<div><label>Salary 2 Value</label><input type="text" class="widefat" name="mc_sec[career][sal2_val]" value="<?php echo esc_attr( $d['sal2_val'] ); ?>"></div>
										</div>
									</div>
								</div>

							<?php elseif ( 'reviews' === $key ) : ?>
								<div class="mc-hb-grid-3">
									<div><label>Kicker</label><input type="text" class="widefat" name="mc_sec[reviews][kicker]" value="<?php echo esc_attr( $d['kicker'] ); ?>"></div>
									<div><label>Heading Prefix</label><input type="text" class="widefat" name="mc_sec[reviews][title_prefix]" value="<?php echo esc_attr( $d['title_prefix'] ); ?>"></div>
									<div><label>Heading Highlight</label><input type="text" class="widefat" name="mc_sec[reviews][title_highlight]" value="<?php echo esc_attr( $d['title_highlight'] ); ?>"></div>
								</div>
								<div class="mc-hb-field"><label>Subtitle</label><textarea class="widefat" rows="2" name="mc_sec[reviews][subtitle]"><?php echo esc_textarea( $d['subtitle'] ); ?></textarea></div>
								<div class="mc-hb-grid-2">
									<div><label>Bottom CTA Button Text</label><input type="text" class="widefat" name="mc_sec[reviews][cta_label]" value="<?php echo esc_attr( $d['cta_label'] ); ?>"></div>
									<div><label>Bottom CTA Button URL</label><input type="text" class="widefat" name="mc_sec[reviews][cta_url]" value="<?php echo esc_attr( $d['cta_url'] ); ?>"></div>
								</div>
								<p class="description">Edit individual student reviews &amp; Google score under <a href="<?php echo esc_url( admin_url( 'admin.php?page=mc-reviews&tab=text' ) ); ?>">Clinic Bookings &rarr; Testimonials</a>.</p>

							<?php elseif ( 'featured_courses' === $key ) : ?>
								<p><label style="font-weight:600;"><input type="checkbox" name="mc_sec[featured_courses][show_eligibility]" value="1" <?php checked( '1', (string) ( $d['show_eligibility'] ?? '1' ) ); ?>> Show "Check Your Eligibility in 5 Seconds" Card</label></p>
								<div class="mc-hb-grid-2">
									<div><label>Kicker</label><input type="text" class="widefat" name="mc_sec[featured_courses][kicker]" value="<?php echo esc_attr( $d['kicker'] ); ?>"></div>
									<div><label>Section Heading</label><input type="text" class="widefat" name="mc_sec[featured_courses][title]" value="<?php echo esc_attr( $d['title'] ); ?>"></div>
								</div>
								<div class="mc-hb-field"><label>Subtitle</label><input type="text" class="widefat" name="mc_sec[featured_courses][subtitle]" value="<?php echo esc_attr( $d['subtitle'] ); ?>"></div>
								<div class="mc-hb-grid-2">
									<div><label>CTA Button Text</label><input type="text" class="widefat" name="mc_sec[featured_courses][cta_label]" value="<?php echo esc_attr( $d['cta_label'] ); ?>"></div>
									<div><label>CTA Button URL</label><input type="text" class="widefat" name="mc_sec[featured_courses][cta_url]" value="<?php echo esc_attr( $d['cta_url'] ); ?>"></div>
								</div>

							<?php elseif ( 'video_gallery' === $key ) : ?>
								<div class="mc-hb-grid-2">
									<div><label>Kicker</label><input type="text" class="widefat" name="mc_sec[video_gallery][kicker]" value="<?php echo esc_attr( $d['kicker'] ); ?>"></div>
									<div><label>Section Heading</label><input type="text" class="widefat" name="mc_sec[video_gallery][title]" value="<?php echo esc_attr( $d['title'] ); ?>"></div>
								</div>
								<div class="mc-hb-field"><label>Subtitle</label><input type="text" class="widefat" name="mc_sec[video_gallery][subtitle]" value="<?php echo esc_attr( $d['subtitle'] ); ?>"></div>
								<div class="mc-hb-grid-2">
									<div><label>CTA Button Text</label><input type="text" class="widefat" name="mc_sec[video_gallery][cta_label]" value="<?php echo esc_attr( $d['cta_label'] ); ?>"></div>
									<div><label>CTA Button URL</label><input type="text" class="widefat" name="mc_sec[video_gallery][cta_url]" value="<?php echo esc_attr( $d['cta_url'] ); ?>"></div>
								</div>

							<?php elseif ( 'direct_booking' === $key ) : ?>
								<div class="mc-hb-grid-2">
									<div><label>Kicker</label><input type="text" class="widefat" name="mc_sec[direct_booking][kicker]" value="<?php echo esc_attr( $d['kicker'] ); ?>"></div>
									<div><label>Section Heading</label><input type="text" class="widefat" name="mc_sec[direct_booking][title]" value="<?php echo esc_attr( $d['title'] ); ?>"></div>
								</div>
								<div class="mc-hb-field"><label>Description</label><textarea class="widefat" rows="2" name="mc_sec[direct_booking][subtitle]"><?php echo esc_textarea( $d['subtitle'] ); ?></textarea></div>
								<div class="mc-hb-grid-2">
									<div><label>Booking Card Title</label><input type="text" class="widefat" name="mc_sec[direct_booking][form_title]" value="<?php echo esc_attr( $d['form_title'] ); ?>"></div>
									<div><label>Booking Card Subtitle</label><input type="text" class="widefat" name="mc_sec[direct_booking][form_subtitle]" value="<?php echo esc_attr( $d['form_subtitle'] ); ?>"></div>
								</div>

							<?php elseif ( 'guarantee' === $key ) : ?>
								<div class="mc-hb-grid-2">
									<div><label>Eyebrow Badge Pill</label><input type="text" class="widefat" name="mc_sec[guarantee][pill]" value="<?php echo esc_attr( $d['pill'] ); ?>"></div>
									<div><label>Heading</label><input type="text" class="widefat" name="mc_sec[guarantee][title]" value="<?php echo esc_attr( $d['title'] ); ?>"></div>
								</div>
								<div class="mc-hb-field"><label>Guarantee Statement Quote</label><textarea class="widefat" rows="3" name="mc_sec[guarantee][quote]"><?php echo esc_textarea( $d['quote'] ); ?></textarea></div>
								<div class="mc-hb-field"><label>Principal / Clinic Credit Line</label><input type="text" class="widefat" name="mc_sec[guarantee][credit]" value="<?php echo esc_attr( $d['credit'] ); ?>"></div>
								<div class="mc-hb-grid-2">
									<div><label>Primary CTA Text</label><input type="text" class="widefat" name="mc_sec[guarantee][cta1_label]" value="<?php echo esc_attr( $d['cta1_label'] ); ?>"></div>
									<div><label>Primary CTA Link</label><input type="text" class="widefat" name="mc_sec[guarantee][cta1_url]" value="<?php echo esc_attr( $d['cta1_url'] ); ?>"></div>
								</div>
								<div class="mc-hb-grid-2">
									<div><label>Secondary CTA Text</label><input type="text" class="widefat" name="mc_sec[guarantee][cta2_label]" value="<?php echo esc_attr( $d['cta2_label'] ); ?>"></div>
									<div><label>Secondary CTA Link</label><input type="text" class="widefat" name="mc_sec[guarantee][cta2_url]" value="<?php echo esc_attr( $d['cta2_url'] ); ?>"></div>
								</div>

							<?php elseif ( 'images_gallery' === $key ) : ?>
								<div class="mc-hb-grid-3">
									<div><label>Kicker</label><input type="text" class="widefat" name="mc_sec[images_gallery][kicker]" value="<?php echo esc_attr( $d['kicker'] ); ?>"></div>
									<div><label>Heading Prefix</label><input type="text" class="widefat" name="mc_sec[images_gallery][title_prefix]" value="<?php echo esc_attr( $d['title_prefix'] ); ?>"></div>
									<div><label>Heading Highlight</label><input type="text" class="widefat" name="mc_sec[images_gallery][title_highlight]" value="<?php echo esc_attr( $d['title_highlight'] ); ?>"></div>
								</div>
								<div class="mc-hb-field"><label>Subtitle</label><input type="text" class="widefat" name="mc_sec[images_gallery][subtitle]" value="<?php echo esc_attr( $d['subtitle'] ); ?>"></div>

							<?php elseif ( 'faqs' === $key ) : ?>
								<div class="mc-hb-grid-3">
									<div><label>Kicker</label><input type="text" class="widefat" name="mc_sec[faqs][kicker]" value="<?php echo esc_attr( $d['kicker'] ); ?>"></div>
									<div><label>Heading Prefix</label><input type="text" class="widefat" name="mc_sec[faqs][title_prefix]" value="<?php echo esc_attr( $d['title_prefix'] ); ?>"></div>
									<div><label>Heading Highlight</label><input type="text" class="widefat" name="mc_sec[faqs][title_highlight]" value="<?php echo esc_attr( $d['title_highlight'] ); ?>"></div>
								</div>
								<div class="mc-hb-field"><label>Subtitle</label><input type="text" class="widefat" name="mc_sec[faqs][subtitle]" value="<?php echo esc_attr( $d['subtitle'] ); ?>"></div>
								<?php for ( $i = 1; $i <= 5; $i++ ) : ?>
									<div class="mc-hb-subbox">
										<h4>FAQ 0<?php echo (int) $i; ?></h4>
										<div class="mc-hb-field"><label>Question</label><input type="text" class="widefat" name="mc_sec[faqs][faq<?php echo (int) $i; ?>_q]" value="<?php echo esc_attr( $d[ 'faq' . $i . '_q' ] ); ?>"></div>
										<div><label>Answer</label><textarea class="widefat" rows="2" name="mc_sec[faqs][faq<?php echo (int) $i; ?>_a]"><?php echo esc_textarea( $d[ 'faq' . $i . '_a' ] ); ?></textarea></div>
									</div>
								<?php endfor; ?>

							<?php elseif ( 'final_cta' === $key ) : ?>
								<div class="mc-hb-field"><label>Top Pill Badge</label><input type="text" class="widefat" name="mc_sec[final_cta][pill]" value="<?php echo esc_attr( $d['pill'] ); ?>"></div>
								<div class="mc-hb-grid-2">
									<div><label>Headline (White Part)</label><input type="text" class="widefat" name="mc_sec[final_cta][title_prefix]" value="<?php echo esc_attr( $d['title_prefix'] ); ?>"></div>
									<div><label>Headline Highlight (Teal Accent)</label><input type="text" class="widefat" name="mc_sec[final_cta][title_highlight]" value="<?php echo esc_attr( $d['title_highlight'] ); ?>"></div>
								</div>
								<div class="mc-hb-field"><label>Sub-Text</label><input type="text" class="widefat" name="mc_sec[final_cta][subtitle]" value="<?php echo esc_attr( $d['subtitle'] ); ?>"></div>
								<div class="mc-hb-grid-2">
									<div><label>Primary Button Text</label><input type="text" class="widefat" name="mc_sec[final_cta][cta1_label]" value="<?php echo esc_attr( $d['cta1_label'] ); ?>"></div>
									<div><label>Primary Button URL (or #anchor)</label><input type="text" class="widefat" name="mc_sec[final_cta][cta1_url]" value="<?php echo esc_attr( $d['cta1_url'] ); ?>"></div>
								</div>
								<div class="mc-hb-grid-2">
									<div><label>Secondary Button Text</label><input type="text" class="widefat" name="mc_sec[final_cta][cta2_label]" value="<?php echo esc_attr( $d['cta2_label'] ); ?>"></div>
									<div><label>Secondary Button URL</label><input type="text" class="widefat" name="mc_sec[final_cta][cta2_url]" value="<?php echo esc_attr( $d['cta2_url'] ); ?>"></div>
								</div>
							<?php endif; ?>
						</div>
					</div>
				<?php endforeach; ?>
			</div>

			<div class="mc-hb-savebar">
				<button type="submit" name="mc_reset_home_sections" value="1" class="button" onclick="return confirm('Restore all Homepage sections and copy to theme defaults?');">
					Reset All to Defaults
				</button>
				<button type="submit" name="mc_save_home_sections" value="1" class="button button-primary button-hero" style="background:#0C8870;border-color:#096D59;">
					Save Homepage Sections &amp; Changes
				</button>
			</div>
		</form>

		<script>
		(function(){
			document.querySelectorAll('[data-hb-toggle]').forEach(function(head){
				head.addEventListener('click', function(){
					var card = head.closest('[data-hb-card]');
					if (!card) return;
					var open = card.classList.toggle('is-open');
					var btn = head.querySelector('.mc-hb-expand');
					if (btn) btn.textContent = open ? 'Collapse' : 'Edit Content';
				});
			});
			document.querySelectorAll('[data-hb-enable]').forEach(function(cb){
				cb.addEventListener('change', function(){
					var card = cb.closest('[data-hb-card]');
					var txt = cb.closest('.mc-hb-switch').querySelector('.mc-hb-state-txt');
					if (card) card.classList.toggle('is-disabled', !cb.checked);
					if (txt) txt.textContent = cb.checked ? 'Visible' : 'Hidden';
				});
			});
		})();
		</script>
	</div>
	<?php
}
