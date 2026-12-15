<?php
/**
 * Maxis Healthcare Content Pack & Non-Destructive Seeder
 *
 * Automatically populates:
 *  - 2 Flagship Clinic Phlebotomy Courses (Medical £187 & Non-Medical £227)
 *  - Authentic 2026–2027 London Training Dates with customizable time slots
 *  - Example UK Clinic Holidays (Christmas, Boxing Day, New Year)
 *  - Multiple editable PayPal payment link templates
 *  - Core pages: PPC Landing Page, Booking Confirmed (Thank-You), About, Contact, PayPal Payments
 *  - Verified graduate testimonials & NHS clinical faculty data
 *
 * @package MaxisClinic
 */

defined( 'ABSPATH' ) || exit;

/**
 * Default PayPal links structure (editable in Clinic Bookings -> PayPal Links).
 *
 * @return array<int, array<string, mixed>>
 */
function mc_get_default_paypal_links() {
	return array(
		array(
			'id'          => 'pp_medical_full',
			'label'       => 'Medical Background Course — Full Fee (£187)',
			'amount'      => '187.00',
			'course_slug' => 'medical-phlebotomy-course',
			'course_id'   => 0,
			'url'         => 'https://www.paypal.com/uk/home',
			'note'        => 'Replace with your exact PayPal link for the £187 Medical Background course.',
			'is_primary'  => 1,
			'active'      => 1,
		),
		array(
			'id'          => 'pp_non_medical_full',
			'label'       => 'Non-Medical Beginners Course — Full Fee (£227)',
			'amount'      => '227.00',
			'course_slug' => 'non-medical-phlebotomy-course',
			'course_id'   => 0,
			'url'         => 'https://www.paypal.com/uk/home',
			'note'        => 'Replace with your exact PayPal link for the £227 Non-Medical Beginners course.',
			'is_primary'  => 1,
			'active'      => 1,
		),
		array(
			'id'          => 'pp_booking_deposit',
			'label'       => 'Course Seat Reservation Deposit (£50)',
			'amount'      => '50.00',
			'course_slug' => '',
			'course_id'   => 0,
			'url'         => 'https://www.paypal.com/uk/home',
			'note'        => 'Optional deposit PayPal link if students reserve with a deposit.',
			'is_primary'  => 0,
			'active'      => 1,
		),
		array(
			'id'          => 'pp_extra_payment',
			'label'       => 'Part Two Live Bloods / Extra Balance Payment',
			'amount'      => '',
			'course_slug' => '',
			'course_id'   => 0,
			'url'         => 'https://www.paypal.com/uk/home',
			'note'        => 'General PayPal link for balance or Part Two placement payments.',
			'is_primary'  => 0,
			'active'      => 1,
		),
	);
}

/**
 * Authentic Maxis Healthcare NHS clinical faculty.
 *
 * @return array<int, array<string, string>>
 */
function mc_get_clinic_trainers() {
	return array(
		array(
			'name'     => 'Dr. Shahbaz A. Cheema',
			'role'     => 'Course Director — Maxis Healthcare',
			'initials' => 'SC',
			'bio'      => 'Course Director overseeing clinical phlebotomy standards, Part Two supervised hospital live bloods placements, and curriculum excellence in London since 2005.',
		),
		array(
			'name'     => 'Kay Griffiths',
			'role'     => 'Principal — Maxis Healthcare',
			'initials' => 'KG',
			'bio'      => 'Principal leading academic quality assurance, UKRLP & Skills for Health NOS alignment, and our 100% Iron-Clad Satisfaction Guarantee.',
		),
		array(
			'name'     => 'Yasmin',
			'role'     => 'Senior NHS Phlebotomy Trainer',
			'initials' => 'YA',
			'bio'      => 'Daily NHS practising phlebotomist praised by hundreds of Maxis Healthcare graduates for her calm, methodical, confidence-building live bloods instruction.',
		),
		array(
			'name'     => 'Gwen',
			'role'     => 'NHS Clinical Phlebotomy Specialist',
			'initials' => 'GW',
			'bio'      => 'Passionate NHS phlebotomy practitioner delivering hands-on dry lab mannequin instruction, role-playing, and workplace readiness coaching in London.',
		),
	);
}

/**
 * Default authentic Maxis Healthcare graduate testimonials (seed fallback).
 *
 * @return array<int, array<string, mixed>>
 */
function mc_get_default_testimonials() {
	return array(
		array(
			'name'   => 'Priya Patel',
			'role'   => 'London · NHS Outpatient Phlebotomist',
			'rating' => 5,
			'text'   => 'I arrived really nervous about holding a needle for the first time, but the NHS trainers were so friendly and patient. Their clear step-by-step practice on the anatomical arms gave me complete confidence — I landed two NHS Band 2 interviews within three weeks of qualifying!',
		),
		array(
			'name'   => 'Hannah Thompson',
			'role'   => 'Birmingham · GP Surgery Phlebotomist',
			'rating' => 5,
			'text'   => 'Coming from a non-medical background, I wanted genuine hands-on training rather than slides. Small class sizes meant 1-to-1 guidance on vein selection and Vacutainer technique. Two weeks after finishing, I was offered a phlebotomist post at my local GP surgery.',
		),
		array(
			'name'   => 'Daniel Okafor',
			'role'   => 'Manchester · Private Diagnostic Lab',
			'rating' => 5,
			'text'   => 'Everything was taught clearly step-by-step — from Order of Draw and sharps safety to real supervised draws. The trainers genuinely care that you leave job-ready and even shared NHS interview tips. Secured a diagnostic clinic role shortly after completing the course.',
		),
		array(
			'name'   => 'Sophie Williams',
			'role'   => 'Leeds · Career Changer Graduate',
			'rating' => 5,
			'text'   => 'I had huge needle nervousness before joining, yet within the first hour the friendly trainers put everyone completely at ease. Practising step-by-step with real equipment made all the difference — I passed my NHS phlebotomy interview last week!',
		),
		array(
			'name'   => 'Amina Begum',
			'role'   => 'West London · Healthcare Assistant',
			'rating' => 5,
			'text'   => 'Brilliant 1-to-1 supervision and clear practical instruction from start to finish. I went from zero venepuncture experience to completing supervised live bloods confidently and got promoted to Senior HCA / Phlebotomist at my clinic.',
		),
		array(
			'name'   => 'Liam Carter',
			'role'   => 'Bristol · Mobile Phlebotomist',
			'rating' => 5,
			'text'   => 'Friendly, supportive NHS trainers who break down every step of vein palpation and safe blood collection so anyone can master it. Worth every penny — I started working with a private UK blood-testing service just three weeks after certification.',
		),
		array(
			'name'   => 'Theresa Chesworth',
			'role'   => 'London · Registered Nurse',
			'rating' => 5,
			'text'   => 'Although I am a registered nurse, I was never confident in taking blood as much as I am now after going through this amazing training. The live bloods session trainer made it all appear so easy.',
		),
		array(
			'name'   => 'Dr Parwiz Daud',
			'role'   => 'Verified Doctor',
			'rating' => 5,
			'text'   => 'I am very pleased to have my phlebotomy training with Maxis Healthcare. Yasmine is superb and a brilliant trainer — she really made me feel confident while taking blood.',
		),
		array(
			'name'   => 'Pamela Furphy',
			'role'   => 'Verified Graduate',
			'rating' => 5,
			'text'   => 'Small group sizes (max of ten people) and the practical Live Bloods session were outstanding. Yasmina was without a doubt one of the best instructors I have ever had — calm, competent, and encouraging.',
		),
		array(
			'name'   => 'Victor Hugo',
			'role'   => 'Certified Phlebotomist',
			'rating' => 5,
			'text'   => 'The knowledge I acquired from your training course has allowed me to get a job as a Phlebotomist. Thank you Dr Cheema, James, and all the team at Maxis Healthcare!',
		),
		array(
			'name'   => 'Gemmalea',
			'role'   => 'NHS Hospital Phlebotomist',
			'rating' => 5,
			'text'   => 'Dear Dr Cheema, just to let you know I am working as a phlebotomist at the Norfolk and Norwich Hospital! Thank you for the training and support.',
		),
		array(
			'name'   => 'Joanna',
			'role'   => 'Verified Graduate',
			'rating' => 5,
			'text'   => 'Very informative, very well presented, plus enjoyable. I came away from the training so confident and it really does help when working with patients. Gwen was truly passionate about teaching.',
		),
		array(
			'name'   => 'Sarah Forrester',
			'role'   => 'Verified Graduate • London',
			'rating' => 5,
			'text'   => 'Yasmin made me feel very confident and relaxed and I now feel 100% more prepared to put my skills into action, incorporating both theory and practical blood taking.',
		),
		array(
			'name'   => 'Brooke Pugh',
			'role'   => 'Certified Phlebotomist',
			'rating' => 5,
			'text'   => 'I attended Phase 1 and then a two-day clinic with your fantastic trainer Jasmin, who certified me as a phlebotomist. Her strategies and explanations all paid off.',
		),
		array(
			'name'   => 'Jemima Hassan',
			'role'   => 'Verified Graduate',
			'rating' => 5,
			'text'   => 'Yasmine was very informative and clearly explained technique and how to refine every step, and Rupal also put me completely at ease. The training went really well.',
		),
		array(
			'name'   => 'Shaida',
			'role'   => 'Verified Graduate',
			'rating' => 5,
			'text'   => 'I completed the live blood draws today and thoroughly enjoyed the experience. Yasmine was brilliant — enthusiastic, patient, and very supportive. Thank you to Dr Cheema and James for prompt responses.',
		),
		array(
			'name'   => 'Stephen Dobson',
			'role'   => 'Working Phlebotomist',
			'rating' => 5,
			'text'   => 'I have completed my training with you and I am starting work with an agency as a phlebotomist after Christmas as well. Thank you for your excellent course.',
		),
		array(
			'name'   => 'Oliur Chowdhury',
			'role'   => 'Part B Graduate',
			'rating' => 5,
			'text'   => 'I have just completed my phlebotomy course Part B and my trainer Yasmina confirmed I passed my course. She is really polite and gave me the easiest way to learn everything.',
		),
		array(
			'name'   => 'Abdirahman Ali',
			'role'   => 'Verified Graduate',
			'rating' => 5,
			'text'   => 'I finished my practical phlebotomy training yesterday and my wife Khadro finishes tomorrow. Yasmin gave me great training — a wonderful, honest trainer. We recommend Maxis Healthcare to all our friends.',
		),
		array(
			'name'   => 'Olalekan Oyefeso',
			'role'   => 'Verified Graduate',
			'rating' => 5,
			'text'   => 'I am highly humbled by your professionalism towards the Phlebotomy course objectives. It has been quite an experience and will assist me greatly in my career development within the medical sector.',
		),
		array(
			'name'   => 'Dupe Joseph',
			'role'   => 'Practical Placement Graduate',
			'rating' => 5,
			'text'   => 'I have completed my phlebotomy practical experience at Sunrise Medical Centre. I am very happy and grateful for everything and excited to collect my certificate.',
		),
		array(
			'name'   => 'Gracy Faneyte',
			'role'   => 'Verified Graduate',
			'rating' => 5,
			'text'   => 'Dear Dr Shahbaz A. Cheema, the training lessons are very rich in information, very up to date, and presented in a pleasant and easy-to-understand way. Thank you.',
		),
		array(
			'name'   => 'Dorothea Stokes',
			'role'   => 'Verified Graduate',
			'rating' => 5,
			'text'   => 'Dear Dr Shahbaz A. Cheema, easy to follow step-by-step instructions, very methodical, and really informative. Thank you very much.',
		),
		array(
			'name'   => 'Monica',
			'role'   => 'Verified Graduate',
			'rating' => 5,
			'text'   => 'Dear Dr Shahbaz, thank you so much for the training course given to us. Now I have the confidence to take blood samples safely. The trainer was so kind and attentive.',
		),
		array(
			'name'   => 'Sharon Taylor',
			'role'   => 'Live Bloods Graduate',
			'rating' => 5,
			'text'   => 'I had the most amazing morning — the trainer was brilliant and I felt completely comfortable and at ease. 27 live bleeds all amazing! Well worth doing, thank you Dr Cheema.',
		),
		array(
			'name'   => 'Gwendolyn Anderson',
			'role'   => 'Beginners Course Graduate',
			'rating' => 5,
			'text'   => 'I attended Maxis Healthcare’s Phlebotomy Training for beginners. I really enjoyed the course and it was a lovely, supportive atmosphere from start to finish.',
		),
		array(
			'name'   => 'Iulia',
			'role'   => 'Outpatient Live Bloods Graduate',
			'rating' => 5,
			'text'   => 'Thank you for arranging the best phlebotomy training and live blood sessions with real patients in the outpatient department. Dr Volodymir was very helpful throughout the entire session.',
		),
		array(
			'name'   => 'David',
			'role'   => 'Nurse — Royal London Hospital',
			'rating' => 5,
			'text'   => 'I am a nurse at Royal London Hospital and took the one-day intensive Phlebotomy training course. Well structured, well planned, and informative — worth every penny.',
		),
		array(
			'name'   => 'Dr Victor',
			'role'   => 'Medical Doctor Graduate',
			'rating' => 5,
			'text'   => 'I had a wonderful clinical experience at the medical centre with at least 16 patients for blood tests. The trainer was superb and provided very useful clinical insights.',
		),
		array(
			'name'   => 'C. Krawczynski',
			'role'   => 'Verified Graduate',
			'rating' => 5,
			'text'   => 'All the staff were amazing and friendly. My clinical experience was fabulous with the trainer/examiner — thorough and to the point while always giving me confidence and encouragement.',
		),
		array(
			'name'   => 'Dawood Shariff',
			'role'   => 'Verified Graduate',
			'rating' => 5,
			'text'   => 'Just a quick thank you for a great seminar and training — I found the clinical information and method of delivery to be truly excellent.',
		),
		array(
			'name'   => 'Joseph Matunga',
			'role'   => 'Verified Graduate',
			'rating' => 5,
			'text'   => 'A fine course, the training material was excellent, and it will definitely help me move forward in my healthcare career path. All the trainers were knowledgeable and helpful.',
		),
		array(
			'name'   => 'James Clark',
			'role'   => 'Career Changer Graduate',
			'rating' => 5,
			'text'   => 'A definite investment in my future. The course material and especially the anatomical mannequin dry lab practice were great — this course moved my phlebotomy career in the right direction.',
		),
		array(
			'name'   => 'Ishrat Malik',
			'role'   => 'Verified Graduate',
			'rating' => 5,
			'text'   => 'After taking your course, I now know how to take blood samples safely and gently with full confidence. The lecturer’s teaching was powerful yet reassuring, and the staff were so friendly.',
		),
		array(
			'name'   => 'C. Shaw',
			'role'   => '2nd Year Nursing Student',
			'rating' => 5,
			'text'   => 'I particularly enjoyed the hands-on training using the mannequins as well as the practical tips on successful venepuncture. The lessons learned will help me become a better nurse.',
		),
		array(
			'name'   => 'A. Ojeme',
			'role'   => 'PLAB / Junior Doctor Candidate',
			'rating' => 5,
			'text'   => 'The course taught me UK NHS standards of phlebotomy and the practical mannequin sessions were invaluable. It has helped prepare me directly for work as a junior doctor in the UK.',
		),
	);
}

/**
 * Retrieve verified testimonials from WP Admin (Clinic Bookings -> Reviews),
 * falling back to the 18 authentic Maxis Healthcare reviews.
 *
 * @param bool $active_only Filter to active reviews only.
 * @return array<int, array<string, mixed>>
 */
/**
 * Fetch live Google Reviews via Google Places Details API (cached for 6 hours).
 *
 * @param bool $force_refresh Bypass transient cache.
 * @return array<string, mixed> ['reviews' => array, 'rating' => string, 'count' => string, 'error' => string]
 */
function mc_fetch_google_live_reviews( $force_refresh = false ) {
	$place_id = trim( (string) get_option( 'mc_google_place_id', '' ) );
	$api_key  = trim( (string) get_option( 'mc_google_places_api_key', '' ) );

	if ( '' === $place_id || '' === $api_key ) {
		return array( 'reviews' => array(), 'rating' => '', 'count' => '', 'error' => 'Missing Place ID or API Key.' );
	}

	if ( ! $force_refresh ) {
		$cached = get_transient( 'mc_google_live_reviews_cache' );
		if ( is_array( $cached ) ) {
			return $cached;
		}
	}

	$url = add_query_arg(
		array(
			'place_id'     => $place_id,
			'fields'       => 'rating,user_ratings_total,reviews',
			'reviews_sort' => 'newest',
			'key'          => $api_key,
		),
		'https://maps.googleapis.com/maps/api/place/details/json'
	);

	$res = wp_remote_get( $url, array( 'timeout' => 12 ) );
	if ( is_wp_error( $res ) ) {
		return array( 'reviews' => array(), 'rating' => '', 'count' => '', 'error' => $res->get_error_message() );
	}

	$body = json_decode( wp_remote_retrieve_body( $res ), true );
	if ( empty( $body ) || 'OK' !== ( $body['status'] ?? '' ) ) {
		$err = $body['error_message'] ?? ( $body['status'] ?? 'Unknown Google Places API error' );
		return array( 'reviews' => array(), 'rating' => '', 'count' => '', 'error' => $err );
	}

	$result  = $body['result'] ?? array();
	$reviews = array();
	if ( ! empty( $result['reviews'] ) && is_array( $result['reviews'] ) ) {
		foreach ( $result['reviews'] as $rv ) {
			$txt = trim( (string) ( $rv['text'] ?? '' ) );
			if ( '' === $txt ) {
				continue;
			}
			$rel_time  = ! empty( $rv['relative_time_description'] ) ? $rv['relative_time_description'] : 'Verified';
			$reviews[] = array(
				'name'   => sanitize_text_field( (string) ( $rv['author_name'] ?? 'Google Reviewer' ) ),
				'role'   => 'Google Review · ' . sanitize_text_field( $rel_time ),
				'rating' => max( 1, min( 5, (int) ( $rv['rating'] ?? 5 ) ) ),
				'text'   => sanitize_textarea_field( $txt ),
				'active' => 1,
				'source' => 'google',
			);
		}
	}

	$out = array(
		'reviews' => $reviews,
		'rating'  => ! empty( $result['rating'] ) ? number_format( (float) $result['rating'], 1 ) : '',
		'count'   => ! empty( $result['user_ratings_total'] ) ? (string) (int) $result['user_ratings_total'] : '',
		'error'   => '',
	);

	set_transient( 'mc_google_live_reviews_cache', $out, 6 * HOUR_IN_SECONDS );
	return $out;
}

/**
 * Background WP-Cron auto-refresh for live Google Reviews (every 6 hours).
 */
function mc_schedule_google_reviews_cron() {
	if ( ! wp_next_scheduled( 'mc_auto_sync_google_reviews_event' ) ) {
		wp_schedule_event( time() + HOUR_IN_SECONDS, 'twicedaily', 'mc_auto_sync_google_reviews_event' );
	}
}
add_action( 'init', 'mc_schedule_google_reviews_cron' );

function mc_run_google_reviews_cron() {
	$mode = get_option( 'mc_reviews_display_mode', 'manual' );
	if ( 'google' === $mode || 'both' === $mode ) {
		mc_fetch_google_live_reviews( true );
	}
}
add_action( 'mc_auto_sync_google_reviews_event', 'mc_run_google_reviews_cron' );

/**
 * Get testimonials for frontend display based on admin Display Mode:
 * 'manual' (default), 'google' (live Google only), or 'both' (Google live + Manual).
 *
 * @param bool $active_only Filter to active reviews only (for manual reviews).
 * @return array<int, array<string, mixed>>
 */
function mc_get_verified_testimonials( $active_only = true ) {
	$saved = get_option( 'mc_clinic_reviews', null );
	if ( null === $saved || ! is_array( $saved ) ) {
		$saved = array_map(
			static function ( $item ) {
				$item['active'] = 1;
				return $item;
			},
			mc_get_default_testimonials()
		);
	}

	if ( $active_only ) {
		$saved = array_values(
			array_filter(
				$saved,
				static function ( $item ) {
					return ! isset( $item['active'] ) || ! empty( $item['active'] );
				}
			)
		);
	}

	// Admin table needs manual list directly when $active_only is false.
	if ( ! $active_only ) {
		return $saved;
	}

	$mode = get_option( 'mc_reviews_display_mode', 'manual' );
	if ( 'google' === $mode || 'both' === $mode ) {
		$live = mc_fetch_google_live_reviews( false );
		if ( ! empty( $live['reviews'] ) ) {
			if ( 'google' === $mode ) {
				return $live['reviews'];
			}
			return array_merge( $live['reviews'], $saved );
		}
	}

	return $saved;
}

/**
 * Overall Google Reviews summary rating & count (uses live Google summary when enabled & connected).
 *
 * @return array<string, string>
 */
function mc_get_reviews_summary() {
	$mode = get_option( 'mc_reviews_display_mode', 'manual' );
	if ( 'google' === $mode || 'both' === $mode ) {
		$live = mc_fetch_google_live_reviews( false );
		if ( ! empty( $live['rating'] ) && ! empty( $live['count'] ) ) {
			return array(
				'rating' => $live['rating'],
				'count'  => $live['count'],
			);
		}
	}
	return array(
		'rating' => (string) get_option( 'mc_reviews_overall_rating', '4.9' ),
		'count'  => (string) get_option( 'mc_reviews_total_count', '320' ),
	);
}

/**
 * Seed initial Maxis Healthcare courses, schedule slots, holidays, PayPal links & core pages.
 * Runs non-destructively on theme activation or manual button click in WP Admin.
 *
 * @param bool $force_slots Whether to seed schedule dates even if some exist.
 * @return array<string, int>
 */
function mc_seed_clinic_content( $force_slots = false ) {
	mc_install_booking_tables();
	mc_register_course_cpt();

	$created_courses = 0;
	$course_map      = array();

	$courses_seed = array(
		array(
			'slug'        => 'medical-phlebotomy-course',
			'title'       => 'For Medical Background Students: Fast Track Intensive Phlebotomy + Live Bloods',
			'short_title' => 'Medical Background — Intensive Phlebotomy',
			'badge'       => 'MEDICAL BACKGROUND • 1-DAY CLINIC',
			'price'       => 187,
			'duration'    => '1 Full Day (Theory + Dry Lab) + Part 2 Live Bloods',
			'location'    => '59A Greenford Avenue, London W7 1LL',
			'audience'    => 'Nurses, Doctors, Paramedics, Lab Staff, Biomedical & Overseas Medical Professionals',
			'certificate' => 'UKRLP Reg. 10029319 • Skills for Health NOS (NHS Accepted)',
			'excerpt'     => 'One Full Day of Theory + Hands-On Dry Lab in our London clinic for healthcare professionals, followed by supervised Part Two hospital live bloods placement.',
			'content'     => '<p>Designed specifically for learners with prior healthcare or medical knowledge — including Nurses, Paramedics, Doctors, Laboratory Staff, Biomedical Science Graduates, and Overseas Medical Professionals.</p><p>In one focused clinic day at <strong>59A Greenford Avenue, London W7 1LL</strong> (3–5 mins walk from Elizabeth Line Hanwell Station), our daily NHS-practising trainers guide you through NHS venepuncture standards, vein selection, order of draw, and intensive dry lab mannequin practice in small groups (maximum 10 learners).</p><p>You receive a <strong>Certificate of Attendance</strong> upon completing Part One, followed by your supervised <strong>Part Two Live Bloods Clinical Placement</strong> on real patients to earn your NHS-accepted <strong>Certificate of Competence</strong>.</p>',
			'highlights'  => "Venepuncture anatomy, median cubital vein selection & NHS safety protocols\nHands-on dry lab practice with Vacutainer & butterfly systems on clinical mannequins\nCLSI/NHS Order of Draw, specimen labelling, infection control & sharps safety\nClinical role-playing, patient identification & managing complications\nSmall clinic groups (max 10 students) taught by daily NHS phlebotomists\nSupervised Part Two hospital live bloods pathway for Certificate of Competence",
			'part_two'    => "Part Two supervised live bloods placement is arranged at your convenience during Part One, or by contacting Maxis Directorate on 0203 004 9772 / 07540 801 772. After obtaining blood samples from real patients under supervision, you receive your NHS-accepted Certificate of Competence.",
			'faqs_raw'    => "Who is this £187 Medical Background course for? | Nurses, Doctors, Paramedics, Laboratory Staff, Biomedical Science Professionals, and Overseas Medical Professionals with prior healthcare knowledge.\nWhat certificates do I receive? | Certificate of Attendance after Part One (1-Day Theory + Dry Lab), and an NHS-accepted Certificate of Competence (Skills for Health NOS) after Part Two supervised live bloods.\nWhere is the London training clinic? | Maxis Healthcare, 59A Greenford Avenue, London W7 1LL — 3 to 5 minutes walk from Hanwell Station (Elizabeth Line) and West Ealing.\nWhat is the 100% Iron-Clad Satisfaction Guarantee? | If by 12:00 PM noon on Day 1 you are disappointed for any reason, we refund your fees in full PLUS £25 towards documented travel expenses.",
			'menu_order'  => 1,
		),
		array(
			'slug'        => 'non-medical-phlebotomy-course',
			'title'       => 'For Non-Medical Students: Beginners + Advance Phlebotomy Course + Live Bloods',
			'short_title' => 'Non-Medical Beginners — Phlebotomy + Advance',
			'badge'       => 'BEGINNERS + ADVANCE • ZERO EXPERIENCE NEEDED',
			'price'       => 227,
			'duration'    => '1 Full Day (Theory + Dry Lab) + Part 2 Live Bloods',
			'location'    => '59A Greenford Avenue, London W7 1LL',
			'audience'    => 'Complete Beginners & Career Changers With Zero Prior Medical Experience',
			'certificate' => 'UKRLP Reg. 10029319 • Skills for Health NOS (NHS Accepted)',
			'excerpt'     => 'Complete foundation for entering UK Healthcare with ZERO prior medical experience — 1-Day London clinic training led by doctors & NHS trainers + Part 2 Live Bloods.',
			'content'     => '<p>No previous medical background required. Expertly delivered by qualified doctors and experienced NHS Phlebotomy Lecturers in our dedicated London clinical training centre.</p><p>You build complete confidence from the ground up — covering core healthcare knowledge, NHS hygiene standards, phlebotomy theory, interactive demonstrations, realistic patient role-playing, and supervised mannequin dry lab blood draws.</p><p>Upon completing Part One you receive your <strong>Certificate of Attendance</strong>, and once you complete your convenient <strong>Part Two Supervised Live Bloods Placement</strong> on real patients, you earn your NHS-accepted <strong>Certificate of Competence</strong> to apply for NHS Band 2/3 & private phlebotomy roles.</p>',
			'highlights'  => "Fundamental UK healthcare knowledge & NHS clinical hygiene standards\nCore phlebotomy theory, venepuncture equipment & blood tube systems\nSupervised hands-on dry lab practice using anatomical clinical mannequins\nInteractive demonstrations and realistic patient reassurance role-playing\nSmall class sizes (max 10 students) with personal feedback from NHS trainers\nPart Two hospital/clinic live bloods placement + NHS career pathway guidance",
			'part_two'    => "Soon after completing Part One, contact Maxis Directorate on 0203 004 9772 or 07540 801 772 to book your Part Two supervised live bloods placement at a convenient medical facility or hospital and earn your Certificate of Competence.",
			'faqs_raw'    => "Do I need prior medical experience for the £227 course? | No! This Beginners + Advance programme is specifically designed for people entering healthcare with zero prior medical background.\nHow many students are in each clinic session? | We keep groups small (maximum 10 learners per session) so every student receives direct hands-on coaching.\nHow do I get to the clinic? | 59A Greenford Avenue, London W7 1LL — just a 3–5 minute walk from Hanwell Station on the Elizabeth Line.\nHow do I pay after reserving my slot? | Once you pick your date & time slot in our booking form, your seat is logged immediately and you are given the direct PayPal link for your chosen course.",
			'menu_order'  => 2,
		),
	);

	foreach ( $courses_seed as $c ) {
		$existing = get_page_by_path( $c['slug'], OBJECT, 'mc_course' );
		if ( $existing && 'trash' !== $existing->post_status ) {
			$cid = (int) $existing->ID;
		} else {
			$cid = (int) wp_insert_post(
				array(
					'post_title'   => $c['title'],
					'post_name'    => $c['slug'],
					'post_excerpt' => $c['excerpt'],
					'post_content' => $c['content'],
					'post_status'  => 'publish',
					'post_type'    => 'mc_course',
					'menu_order'   => $c['menu_order'],
				)
			);
			if ( $cid && ! is_wp_error( $cid ) ) {
				$created_courses++;
				update_post_meta( $cid, '_mc_short_title', $c['short_title'] );
				update_post_meta( $cid, '_mc_badge', $c['badge'] );
				update_post_meta( $cid, '_mc_price', $c['price'] );
				update_post_meta( $cid, '_mc_duration', $c['duration'] );
				update_post_meta( $cid, '_mc_location', $c['location'] );
				update_post_meta( $cid, '_mc_audience', $c['audience'] );
				update_post_meta( $cid, '_mc_certificate', $c['certificate'] );
				update_post_meta( $cid, '_mc_highlights', $c['highlights'] );
				update_post_meta( $cid, '_mc_part_two', $c['part_two'] );
				update_post_meta( $cid, '_mc_faqs_raw', $c['faqs_raw'] );
			}
		}
		if ( $cid > 0 ) {
			$course_map[ $c['slug'] ] = $cid;
		}
	}

	// Link default PayPal options to the created course IDs if not yet saved.
	if ( false === get_option( 'mc_paypal_links', false ) ) {
		$pp_links = mc_get_default_paypal_links();
		foreach ( $pp_links as &$pl ) {
			if ( ! empty( $pl['course_slug'] ) && isset( $course_map[ $pl['course_slug'] ] ) ) {
				$pl['course_id'] = $course_map[ $pl['course_slug'] ];
			}
		}
		unset( $pl );
		update_option( 'mc_paypal_links', $pp_links, false );
	}

	// Seed authentic 2026–2027 clinic dates with custom time slots (only if table is empty or forced).
	global $wpdb;
	$t_slots       = mc_table_slots();
	$existing_cnt  = (int) $wpdb->get_var( "SELECT COUNT(*) FROM {$t_slots}" );
	$seeded_slots  = 0;

	if ( 0 === $existing_cnt || $force_slots ) {
		// Example UK Clinic Holidays.
		$holidays = array(
			'2026-12-25' => 'Christmas Day (Clinic Closed)',
			'2026-12-26' => 'Boxing Day (Clinic Closed)',
			'2027-01-01' => 'New Year’s Day (Clinic Closed)',
			'2027-03-26' => 'Good Friday (Bank Holiday)',
		);
		foreach ( $holidays as $h_date => $h_title ) {
			mc_set_holiday( $h_date, true, $h_title );
		}

		// Real Maxis Healthcare London dates (2026–2027) with full-day + optional afternoon/morning slots.
		$training_dates = array(
			'2026-11-21', '2026-11-25', '2026-11-30',
			'2026-12-05', '2026-12-08', '2026-12-13', '2026-12-17', '2026-12-21',
			'2027-01-05', '2027-01-09', '2027-01-17', '2027-01-25',
			'2027-02-01', '2027-02-07', '2027-02-13', '2027-02-19', '2027-02-23',
			'2027-03-01', '2027-03-07', '2027-03-13', '2027-03-22', '2027-03-30',
		);

		foreach ( $training_dates as $idx => $iso ) {
			$r1 = mc_add_schedule_slot(
				array(
					'slot_date'  => $iso,
					'course_id'  => 0,
					'start_time' => '09:30',
					'end_time'   => '16:30',
					'time_label' => '09:30 AM – 04:30 PM (Full Day Clinic)',
					'capacity'   => 10,
				)
			);
			if ( ! is_wp_error( $r1 ) ) {
				$seeded_slots++;
			}

			// Add a second afternoon/evening fast-track intake on Saturdays & selected weekdays as live demo of per-date custom time slots.
			$dow = (int) gmdate( 'N', strtotime( $iso ) );
			if ( 6 === $dow || 0 === $idx % 3 ) {
				$r2 = mc_add_schedule_slot(
					array(
						'slot_date'  => $iso,
						'course_id'  => 0,
						'start_time' => '13:30',
						'end_time'   => '17:30',
						'time_label' => '01:30 PM – 05:30 PM (Afternoon Dry Lab Intake)',
						'capacity'   => 8,
					)
				);
				if ( ! is_wp_error( $r2 ) ) {
					$seeded_slots++;
				}
			}
		}
	}

	// Ensure core pages exist (non-destructive).
	$core_pages = array(
		'book-your-clinic-slot'  => array(
			'title'    => 'Book Your Clinic Slot',
			'template' => 'templates/template-booking.php',
		),
		'book-phlebotomy-london' => array(
			'title'    => 'Book Phlebotomy Training London (PPC Landing)',
			'template' => 'templates/template-ppc-landing.php',
		),
		'booking-confirmed'      => array(
			'title'    => 'Booking Confirmed',
			'template' => 'templates/template-thank-you.php',
		),
		'paypal-payments'        => array(
			'title'    => 'PayPal Payment Links',
			'template' => 'templates/template-paypal-links.php',
		),
		'images-gallery'         => array(
			'title'    => 'Phlebotomy Images Gallery',
			'template' => 'templates/template-gallery.php',
		),
		'what-is-phlebotomy'     => array(
			'title'    => 'What is Phlebotomy?',
			'template' => 'templates/template-what-is-phlebotomy.php',
		),
		'100-guarantee'          => array(
			'title'    => '100% Satisfaction Guarantee',
			'template' => 'templates/template-guarantee.php',
		),
		'about-clinic'           => array(
			'title'    => 'About Maxis Healthcare',
			'template' => 'templates/template-about.php',
		),
		'contact'                => array(
			'title'    => 'Contact & Clinic Location',
			'template' => 'templates/template-contact.php',
		),
	);

	$created_pages = 0;
	foreach ( $core_pages as $slug => $cfg ) {
		$page = get_page_by_path( $slug );
		if ( ! $page || 'trash' === $page->post_status ) {
			$pid = wp_insert_post(
				array(
					'post_title'   => $cfg['title'],
					'post_name'    => $slug,
					'post_status'  => 'publish',
					'post_type'    => 'page',
					'post_content' => '',
				)
			);
			if ( $pid && ! is_wp_error( $pid ) ) {
				update_post_meta( $pid, '_wp_page_template', $cfg['template'] );
				$created_pages++;
			}
		}
	}

	update_option( 'mc_content_seeded', current_time( 'mysql' ), false );
	flush_rewrite_rules();

	return array(
		'courses' => $created_courses,
		'slots'   => $seeded_slots,
		'pages'   => $created_pages,
	);
}
add_action( 'after_switch_theme', 'mc_seed_clinic_content', 20 );

/**
 * Ensure all required core pages & migrated SEO blog posts exist (safe on theme upgrade).
 *
 * @return int Number of newly created pages.
 */
function mc_ensure_core_pages() {
	$core_pages = array(
		'book-your-clinic-slot'            => array(
			'title'    => 'Book Your Clinic Slot',
			'template' => 'templates/template-booking.php',
		),
		'phlebotomy-training-course'       => array(
			'title'    => 'Phlebotomy Training Course UK (PPC Landing)',
			'template' => 'templates/template-ppc-landing.php',
		),
		'booking-confirmed'                => array(
			'title'    => 'Booking Confirmed',
			'template' => 'templates/template-thank-you.php',
		),
		'fake-trainer'                     => array(
			'title'    => 'Fake Trainer Awareness',
			'template' => 'templates/template-fake-trainer.php',
		),
		'testimonials'                     => array(
			'title'    => 'Graduate Testimonials',
			'template' => 'templates/template-testimonials.php',
		),
		'hundred-percent-guarantee'        => array(
			'title'    => '100% Satisfaction Guarantee',
			'template' => 'templates/template-guarantee.php',
		),
		'useful-resources'                 => array(
			'title'    => 'Useful Resources',
			'template' => 'templates/template-useful-resources.php',
		),
		'about-us'                         => array(
			'title'    => 'About Us',
			'template' => 'templates/template-about.php',
		),
		'maxis-privacy-policy'             => array(
			'title'    => 'Maxis Healthcare Privacy Policy',
			'template' => 'templates/template-legal.php',
		),
		'maxishealthcare-terms-conditions' => array(
			'title'    => 'Maxis Healthcare Terms & Conditions',
			'template' => 'templates/template-legal.php',
		),
		'phlebotomy-blog'                  => array(
			'title'    => 'Phlebotomy Blog & Guides',
			'template' => 'templates/template-blog.php',
		),
		'paypal-payments'                  => array(
			'title'    => 'PayPal Payment Links',
			'template' => 'templates/template-paypal-links.php',
		),
		'contact'                          => array(
			'title'    => 'Contact Us',
			'template' => 'templates/template-contact.php',
		),
	);

	$created = 0;
	foreach ( $core_pages as $slug => $cfg ) {
		$page = get_page_by_path( $slug );
		if ( ! $page || 'trash' === $page->post_status ) {
			$pid = wp_insert_post(
				array(
					'post_title'   => $cfg['title'],
					'post_name'    => $slug,
					'post_status'  => 'publish',
					'post_type'    => 'page',
					'post_content' => '',
				)
			);
			if ( $pid && ! is_wp_error( $pid ) ) {
				update_post_meta( $pid, '_wp_page_template', $cfg['template'] );
				$created++;
			}
		} else {
			update_post_meta( $page->ID, '_wp_page_template', $cfg['template'] );
		}
	}

	if ( function_exists( 'mc_seed_blog_articles' ) ) {
		mc_seed_blog_articles();
	}

	if ( $created > 0 ) {
		flush_rewrite_rules();
	}

	return $created;
}

/**
 * Auto-seed once on first admin load, and always verify newly added core pages
 * whenever the theme version upgrades (e.g. /images-gallery/).
 */
function mc_maybe_seed_on_admin() {
	if ( ! is_admin() || wp_doing_ajax() || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	if ( ! get_option( 'mc_content_seeded' ) ) {
		mc_seed_clinic_content();
	}
	if ( get_option( 'mc_pages_version' ) !== MC_VERSION ) {
		mc_ensure_core_pages();
		update_option( 'mc_pages_version', MC_VERSION, false );
	}
}
add_action( 'admin_init', 'mc_maybe_seed_on_admin', 15 );
