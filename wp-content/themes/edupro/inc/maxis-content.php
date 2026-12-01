<?php
/**
 * Maxis Healthcare — Client Content Pack & Non-Destructive Sync (v1.6.0)
 *
 * Populates Maxis Healthcare (Phlebotomy Training Specialists, London W7 1LL):
 * - Brand settings, logo, London address, phone/mobile/WhatsApp, email, socials, Google Maps
 * - 2 flagship NHS-accepted Phlebotomy courses (Medical £187 & Non-Medical £227) with all
 *   22/23 real 2026–2027 London training dates, Part 1 & Part 2 clinical placement, venue & TfL link
 * - 4 Maxis Healthcare leadership & NHS practitioner trainer profiles
 * - All 18 real verified graduate testimonials
 * - Authentic "About Maxis Healthcare (Est. 2005)" page content & notifications
 *
 * Strictly non-destructive: preserves all existing orders, payment gateway API keys,
 * enrolled students, and custom user accounts.
 *
 * @package EduPro
 * @since   1.6.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Return all 18 real Maxis Healthcare graduate testimonials.
 *
 * @return array<int, array<string, mixed>>
 */
function edupro_get_maxis_healthcare_testimonials() {
	return array(
		array(
			'name'   => 'Joanna',
			'rating' => 5,
			'date'   => 'Verified Graduate',
			'photo'  => '',
			'text'   => 'I would like to say a big thank you for a fantastic training. It was very informative, very well presented, plus enjoyable. I have learned so much from your training that will assist me in my workplace. I came away from the training so confident and it really does help when working with patients. I have taken many things (professionally and personally) away from the training. I could clearly see that Gwen was passionate about the subject and it reflected in the quality of teaching.',
		),
		array(
			'name'   => 'Theresa Chesworth',
			'rating' => 5,
			'date'   => '10 Nov 2016 • London',
			'photo'  => '',
			'text'   => 'I wanted to thank you for yesterday\'s live bloods session day. The phlebotomist who you arranged for me was absolutely amazing — I think her name was Rani. It was a great day and she made it all appear so easy. Although I am a registered nurse, I was never confident in taking blood as much as I am now after going through this amazing training. Thank you for all your help and support.',
		),
		array(
			'name'   => 'Sarah Forrester',
			'rating' => 5,
			'date'   => '4 Dec 2014 • London',
			'photo'  => '',
			'text'   => 'I had my first live session today with Yasmin at the Somerset Road Family Health Care Practice. Today was an absolutely fantastic experience — in fact at the end of the session I didn\'t want to leave. Yasmin made me feel very confident and relaxed and I now feel 100% more prepared to put my skills into action. She explained everything really clearly incorporating both the theory and practical aspects of blood taking, and was so friendly and supportive.',
		),
		array(
			'name'   => 'Dr Parwiz Daud',
			'rating' => 5,
			'date'   => 'Verified Doctor',
			'photo'  => '',
			'text'   => 'I am very pleased to have my phlebotomy training with Maxis Healthcare. It was really great! On Friday 21st December, I had my first live blood session with Yasmine. She is superb and a brilliant trainer! I learnt so many things from her and she really made me feel confident while taking blood.',
		),
		array(
			'name'   => 'Pamela Furphy',
			'rating' => 5,
			'date'   => 'Verified Graduate',
			'photo'  => '',
			'text'   => 'Thank you so much for organizing the live blood sessions for me to attend at hospital. The practical element of the Live Bloods session was excellent and Yasmina was without a doubt one of the best instructors I have ever had — calm, competent, and encouraging. Small group sizes (max of ten people) and Michaela\'s live blood session were great too. With my hand on my heart I would recommend the course to anyone interested in phlebotomy.',
		),
		array(
			'name'   => 'Victor Hugo',
			'rating' => 5,
			'date'   => 'Certified Phlebotomist',
			'photo'  => '',
			'text'   => 'Thank you so much for your help and training in the Phlebotomy Course. The knowledge I acquired from your training course has allowed me to get a job, and now I feel happy because I can be a useful person for society. Thank you Dr Cheema, James, and all the team in Maxis Healthcare — keep on being so professional, humble and nice persons all at the same time!',
		),
		array(
			'name'   => 'Shaida',
			'rating' => 5,
			'date'   => 'Verified Graduate',
			'photo'  => '',
			'text'   => 'I completed the live blood draws today and thoroughly enjoyed the experience. I was pleasantly surprised as Yasmine was brilliant — enthusiastic, patient, and very supportive. She has a real passion for what she does and it really shows through her teaching. Thank you to Dr Cheema and James for all the information and prompt responses to every query.',
		),
		array(
			'name'   => 'Stephen Dobson',
			'rating' => 5,
			'date'   => 'Working Phlebotomist',
			'photo'  => '',
			'text'   => 'I have completed my training with you and I am starting work with an agency as a phlebotomist after Christmas as well. Thank you for your excellent course and wish you a Merry Christmas and a Happy New Year.',
		),
		array(
			'name'   => 'Gemmalea',
			'rating' => 5,
			'date'   => 'NHS Hospital Phlebotomist',
			'photo'  => '',
			'text'   => 'Dear Dr Cheema, just to let you know I am working as a phlebotomist at the Norfolk and Norwich Hospital! Thank you for the training and support.',
		),
		array(
			'name'   => 'Oliur Chowdhury',
			'rating' => 5,
			'date'   => 'Part B Graduate',
			'photo'  => '',
			'text'   => 'I have just completed my phlebotomy course Part B and my trainer Yasmina confirmed I passed my course. She is really polite and a very good trainer. I am really happy to have worked with her as she gave me the easiest way to learn everything.',
		),
		array(
			'name'   => 'Brooke Pugh',
			'rating' => 5,
			'date'   => 'Certified Phlebotomist',
			'photo'  => '',
			'text'   => 'I attended Phase 1 and then a two-day clinic with your fantastic trainer Jasmin, who certified me as a phlebotomist. Her suggestions, strategies, and explanations all paid off when I received my certificate. Many heartfelt thanks to Dr Cheema and Jasmin.',
		),
		array(
			'name'   => 'Abdirahman Ali',
			'rating' => 5,
			'date'   => 'Verified Graduate',
			'photo'  => '',
			'text'   => 'I finished my practical phlebotomy training yesterday and my wife Khadro finishes tomorrow. Yasmin gave me great training — she is a wonderful, honest trainer. Many thanks to Dr Cheema as well for the support and E-Lessons. We will recommend Maxis Healthcare to all our friends.',
		),
		array(
			'name'   => 'Olalekan Oyefeso',
			'rating' => 5,
			'date'   => 'Verified Graduate',
			'photo'  => '',
			'text'   => 'I am highly humbled by your professionalism towards the Phlebotomy course objectives. It has been quite an experience and will assist me greatly in my career development within the medical sector. I look forward to longevity within this profession.',
		),
		array(
			'name'   => 'Jemima Hassan',
			'rating' => 5,
			'date'   => 'Verified Graduate',
			'photo'  => '',
			'text'   => 'I thoroughly enjoyed my learning experience on the 3rd and 4th of January and am very grateful overall. Yasmine was very informative and clearly explained technique and how to refine every step, and Rupal also put me completely at ease. The training went really well and I have learnt a lot.',
		),
		array(
			'name'   => 'Dupe Joseph',
			'rating' => 5,
			'date'   => 'Practical Placement Graduate',
			'photo'  => '',
			'text'   => 'I have completed my phlebotomy practical experience at Sunrise Medical Centre. I am very happy and grateful for everything and excited to collect my certificate and begin my healthcare career.',
		),
		array(
			'name'   => 'Gracy Faneyte',
			'rating' => 5,
			'date'   => 'E-Lessons Learner',
			'photo'  => '',
			'text'   => 'Dear Dr Shahbaz A. Cheema, the lessons are very rich in information, very up to date, and presented in a pleasant and easy-to-understand way. Thank you.',
		),
		array(
			'name'   => 'Dorothea Stokes',
			'rating' => 5,
			'date'   => 'E-Lessons Learner',
			'photo'  => '',
			'text'   => 'Dear Dr Shahbaz A. Cheema, I am thoroughly enjoying my E-Lessons. Easy to follow step-by-step instructions, very methodical, and really informative. Thank you very much.',
		),
		array(
			'name'   => 'Monica',
			'rating' => 5,
			'date'   => 'Verified Graduate',
			'photo'  => '',
			'text'   => 'Dear Dr Shahbaz, thank you so much for the training course given to us. Now I have the confidence to take blood samples safely. The trainer was so kind and taught me very attentively.',
		),
	);
}

/**
 * Return structured definitions for the 2 flagship Maxis Healthcare Phlebotomy courses.
 *
 * @return array<int, array<string, mixed>>
 */
function edupro_get_maxis_courses_data() {
	$medical_dates = implode(
		"\n",
		array(
			'Tue 17th Nov 2026',
			'Sat 21st Nov 2026',
			'Wed 25th Nov 2026',
			'Mon 30th Nov 2026',
			'Sat 5th Dec 2026',
			'Tue 8th Dec 2026',
			'Sun 13th Dec 2026',
			'Thu 17th Dec 2026',
			'Mon 21st Dec 2026',
			'Tue 5th Jan 2027',
			'Sat 9th Jan 2027',
			'Sun 17th Jan 2027',
			'Mon 25th Jan 2027',
			'Sun 7th Feb 2027',
			'Sat 13th Feb 2027',
			'Fri 19th Feb 2027',
			'Tue 23rd Feb 2027',
			'Mon 1st Mar 2027',
			'Sun 7th Mar 2027',
			'Sat 13th Mar 2027',
			'Mon 22nd Mar 2027',
			'Tue 30th Mar 2027',
		)
	);

	$non_medical_dates = implode(
		"\n",
		array(
			'Tue 17th Nov 2026',
			'Sat 21st Nov 2026',
			'Wed 25th Nov 2026',
			'Mon 30th Nov 2026',
			'Sat 5th Dec 2026',
			'Tue 8th Dec 2026',
			'Sun 13th Dec 2026',
			'Thu 17th Dec 2026',
			'Mon 21st Dec 2026',
			'Tue 5th Jan 2027',
			'Sat 9th Jan 2027',
			'Sun 17th Jan 2027',
			'Mon 25th Jan 2027',
			'Mon 1st Feb 2027',
			'Sun 7th Feb 2027',
			'Sat 13th Feb 2027',
			'Fri 19th Feb 2027',
			'Tue 23rd Feb 2027',
			'Mon 1st Mar 2027',
			'Sun 7th Mar 2027',
			'Sat 13th Mar 2027',
			'Mon 22nd Mar 2027',
			'Tue 30th Mar 2027',
		)
	);

	return array(
		array(
			'slug'              => 'courses-for-medical-students',
			'title'             => 'For Medical Background Students: Fast Track Advanced Intensive Phlebotomy Training Course + Live Bloods Session',
			'excerpt'           => 'One Full Day of Theory + Dry Lab in London (W7 1LL) for nurses, doctors, paramedics, lab & biomedical professionals — followed by supervised Part Two live bloods hospital placement.',
			'content'           => '<p><strong>Course Duration:</strong> One Day (Theory + Dry Lab Experience)<br><strong>Course Price Part One:</strong> £187.00 (Only Theory + Dry Lab Experience) — <em>Your stepping stone course into Healthcare.</em></p>'
				. '<p>One Full Day of Theory + Dry Lab — this course is suitable for those with prior healthcare experience and knowledge and will suit people who are already working or have experience in healthcare, including Nurses, Paramedics, Doctors, Laboratory Staff, Biomedical Science Professionals, and Overseas Medical Professionals.</p>'
				. '<p>Learn healthcare and phlebotomy basics combining theory and dry lab experience (hands-on practice on anatomical mannequins) with plenty of face-to-face in-class interaction and role playing. You will receive a <strong>Certificate of Attendance</strong> on successful completion of Part One, giving you all the essentials to begin practising phlebotomy with confidence.</p>'
				. '<h3>Part Two — Supervised Live Bloods Placement</h3>'
				. '<p>To secure your clinical placement, kindly contact Maxis Directorate on <strong>0203 004 9772</strong> or <strong>07540 801 772</strong>. Part Two will be scheduled at a convenient time for you during Part One of the course.</p>'
				. '<p>After successfully completing your supervised live bloods practice at a medical facility or hospital — during which you will obtain blood samples from real patients — you will be issued an NHS-accepted <strong>Certificate of Competence</strong>.</p>'
				. '<p><strong>APPLY FAST — SPACES FILL UP QUICKLY.</strong> Need to make an extra payment? Book directly via PayPal, Card, or Bank Transfer at checkout, or call our London office on 0203 004 9772.</p>',
			'regular_price'     => 187.00,
			'sale_price'        => 0,
			'regular_price_gbp' => 187.00,
			'sale_price_gbp'    => 0,
			'regular_price_inr' => 20196.00,
			'sale_price_inr'    => 0,
			'duration'          => 480,
			'level'             => 'Intermediate',
			'level_slug'        => 'intermediate',
			'language_label'    => 'English',
			'categories'        => array( 'phlebotomy-training', 'health-social-care' ),
			'tags'              => array( 'phlebotomy', 'nhs-accepted', 'london', 'medical-students', 'live-bloods' ),
			'cat_badge'         => 'MEDICAL BACKGROUND • LONDON',
			'colors'            => array( '#0f172a', '#be123c', '#38bdf8' ),
			'location'          => 'London (W7 1LL)',
			'dates'             => $medical_dates,
			'venue'             => "Maxis Healthcare\n59A Greenford Avenue, London W7 1LL\nNearest Stations: West Ealing & Hanwell Railway Station (Elizabeth Line, 3–5 mins walk)",
			'tfl_url'           => 'https://tfl.gov.uk/plan-a-journey/',
			'part_two'          => "To secure your clinical placement, kindly contact Maxis Directorate on 0203 004 9772 or 07540 801 772.\n\nPart Two will be scheduled at a convenient time for you during Part One of the course.\n\nAfter successfully completing your supervised live bloods practice at a medical facility or hospital, during which you will obtain blood samples from patients, you will be issued a Certificate of Competence.",
			'guarantee_text'    => '100% Iron-Clad Satisfaction Guarantee (+ £25 Travel Expenses)',
			'awarding_body'     => 'UKRLP Reg. 10029319 • Skills for Health NOS (NHS Accepted)',
			'study_method'      => '1-Day London Classroom + Dry Lab + Live Bloods',
			'assessment_method' => 'Dry Lab Practical + Supervised Hospital Live Bloods',
			'tutor_support'     => 'Daily NHS Practising Phlebotomy Trainers',
			'requirements'      => "Prior healthcare or medical background (Nurses, Doctors, Paramedics, Lab Staff, Biomedical Science, or Overseas Medical Professionals)\nNo prior blood-taking experience required\nPhoto ID for London classroom registration",
			'what_you_learn'    => "Venepuncture anatomy, vein selection, and NHS safety protocols\nHands-on dry lab blood collection practice on clinical mannequins\nOrder of draw, Vacutainer & butterfly needle systems, and sample labelling\nInfection control, sharps disposal, and managing patient complications\nFace-to-face clinical role-playing and patient identification standards\nPreparation for Part Two supervised hospital live bloods placement",
			'faqs'              => array(
				array(
					'q' => 'Who is this £187 Medical Background Phlebotomy course designed for?',
					'a' => 'This Fast Track Advanced Intensive course is tailored for learners with prior medical or healthcare knowledge, including Nurses, Paramedics, Doctors, Laboratory Staff, Biomedical Science Professionals, and Overseas Medical Professionals.',
				),
				array(
					'q' => 'What certificates will I receive after Part One and Part Two?',
					'a' => 'You receive a Certificate of Attendance upon completing your One-Day Theory + Dry Lab session (Part One), and an NHS-accepted Certificate of Competence mapped to Skills for Health NOS after completing your Part Two supervised live bloods clinical placement.',
				),
				array(
					'q' => 'How do I book my Part Two Live Bloods clinical placement?',
					'a' => 'Part Two is scheduled at your convenience during Part One, or by contacting Maxis Directorate directly on 0203 004 9772 or 07540 801 772.',
				),
				array(
					'q' => 'What is the 100% Iron-Clad Satisfaction Guarantee?',
					'a' => 'If by 12PM noon on the 1st day of training you believe you have made a mistake or are disappointed for any reason, we refund your fees in full PLUS £25 in documented travel expenses.',
				),
			),
			'curriculum'        => array(
				array(
					'title'       => 'Part 1A: NHS Phlebotomy Theory & Patient Safety',
					'description' => 'Core clinical venepuncture theory, patient identification protocols, and Skills for Health competencies.',
					'lessons'     => array(
						array(
							'title'      => 'Introduction to NHS Venepuncture & Patient Identification',
							'type'       => 'text',
							'content'    => 'Patient identification standards (CLSI / NHS), consent, infection prevention, and legal responsibilities.',
							'duration'   => 45,
							'is_preview' => true,
						),
						array(
							'title'      => 'Venous Anatomy, Order of Draw & Tube Selection',
							'type'       => 'text',
							'content'    => 'Selecting median cubital, cephalic, and basilic veins; CLSI order of draw and anticoagulant additives.',
							'duration'   => 60,
							'is_preview' => false,
						),
					),
				),
				array(
					'title'       => 'Part 1B: Dry Lab Mannequin Practice & Role Playing',
					'description' => 'Intensive face-to-face practical training at 59A Greenford Avenue, London W7 1LL.',
					'lessons'     => array(
						array(
							'title'      => 'Hands-On Vacutainer & Butterfly Technique on Mannequins',
							'type'       => 'text',
							'content'    => 'Tourniquet application, needle angle control, blood transfer, and post-procedure care.',
							'duration'   => 120,
							'is_preview' => false,
						),
						array(
							'title'      => 'Part Two Clinical Placement & Certificate of Competence Briefing',
							'type'       => 'text',
							'content'    => 'Scheduling your supervised live bloods hospital sessions via Maxis Directorate (0203 004 9772 / 07540 801 772).',
							'duration'   => 45,
							'is_preview' => false,
						),
					),
				),
			),
			'lessons'           => array(
				array(
					'title'      => 'Free E-Lesson 1: Patient Identification & NHS Phlebotomy Standards',
					'type'       => 'text',
					'duration'   => 20,
					'is_preview' => '1',
					'content'    => '<h2>Patient Identification in Phlebotomy</h2><p>Accurate patient identification is the single most critical safety step before every venepuncture procedure. Following Clinical and Laboratory Standards Institute (CLSI) and NHS guidelines, always confirm at least two unique identifiers — full name, date of birth, and NHS or hospital number — directly with the patient and match them against the request form and wristband.</p><ul><li>Always ask open-ended questions: <em>"Please state your full name and date of birth."</em></li><li>Never rely solely on bed charts, wall signs, or labels on sideboards.</li><li>Label every blood specimen tube immediately at the patient\'s side immediately after collection.</li></ul>',
				),
				array(
					'title'      => 'E-Lesson 2: Venous Anatomy & CLSI Order of Draw',
					'type'       => 'text',
					'duration'   => 30,
					'is_preview' => '0',
					'content'    => '<h2>Choosing the Optimal Vein & Order of Draw</h2><p>Learn how to palpate and anchor the median cubital vein safely, prevent haemolysis, and follow the exact UK/NHS Order of Draw (Blood Culture → Blue Citrate → Yellow/Red SST → Green Heparin → Purple EDTA → Grey Fluoride Oxalate) to eliminate additive cross-contamination.</p>',
				),
				array(
					'title'      => 'E-Lesson 3: Dry Lab Practical Checklist & Complications Management',
					'type'       => 'text',
					'duration'   => 25,
					'is_preview' => '0',
					'content'    => '<h2>Dry Lab Competency Checklist</h2><p>Step-by-step protocol for hand hygiene, PPE, tourniquet timing (under 60 seconds), 15°–30° needle entry, needle safety activation, sharps bin disposal, and managing syncope or haematoma professionally.</p>',
				),
				array(
					'title'      => 'E-Lesson 4: Preparing for Your Part Two Supervised Live Bloods Session',
					'type'       => 'text',
					'duration'   => 15,
					'is_preview' => '0',
					'content'    => '<h2>Securing Your Part Two Clinical Placement</h2><p>During Part One in London (59A Greenford Avenue, W7 1LL), our team will schedule your Part Two live bloods session at a convenient medical facility or hospital. You can also contact Maxis Directorate directly on <strong>0203 004 9772</strong> or <strong>07540 801 772</strong>. Upon supervised completion on real patients, you are awarded your <strong>Certificate of Competence</strong>.</p>',
				),
			),
			'reviews'           => array(
				array(
					'user_name' => 'Theresa Chesworth',
					'rating'    => 5,
					'comment'   => 'Although I am a registered nurse, I was never confident in taking blood as much as I am now after going through this amazing training. The live bloods session trainer made it all appear so easy.',
					'date'      => '2026-10-18',
				),
				array(
					'user_name' => 'Dr Parwiz Daud',
					'rating'    => 5,
					'comment'   => 'Very pleased to have my phlebotomy training with Maxis Healthcare. Yasmine is superb and a brilliant trainer — she really made me feel confident while taking blood.',
					'date'      => '2026-10-05',
				),
			),
		),
		array(
			'slug'              => 'courses-for-non-medical-students',
			'title'             => 'For Non-Medical Students: Phlebotomy Beginners + Advance Course With Live Bloods Session',
			'excerpt'           => 'Essential foundation for entering Healthcare with ZERO prior medical experience — 1-Day Theory + Dry Lab in London (W7 1LL) led by doctors & NHS phlebotomy lecturers + Part 2 Live Bloods placement.',
			'content'           => '<p><strong>Course Duration:</strong> One Day Theory + Dry Lab Experience<br><strong>Course Price:</strong> £227.00 — <em>Provides the essential foundation for entering Healthcare.</em></p>'
				. '<p>This course is expertly delivered by highly qualified doctors and experienced Phlebotomy Lecturers &amp; Trainers. Training takes place in a real hospital/medical environment and is specifically designed for individuals with <strong>no previous medical experience</strong> who are entering healthcare for the first time.</p>'
				. '<h3>You Will Learn</h3>'
				. '<ul>'
				. '<li>Fundamental healthcare knowledge.</li>'
				. '<li>Phlebotomy basics and core theory.</li>'
				. '<li>Practical skills in a phlebotomy dry lab using mannequins.</li>'
				. '<li>Hands-on techniques through interactive classes, demonstrations, and role-playing scenarios.</li>'
				. '</ul>'
				. '<p>Upon successful completion of Part One, you will receive a <strong>Certificate of Attendance</strong>. This course provides all the essential knowledge and foundational skills you need to confidently begin your phlebotomy and healthcare journey.</p>'
				. '<h3>Part Two — Supervised Live Bloods Placement</h3>'
				. '<p>To secure your clinical placement, kindly contact Maxis Directorate on <strong>0203 004 9772</strong> or <strong>07540 801 772</strong>. Placement can be secured at your own convenience / availability soon after completing Part One.</p>'
				. '<p>After successfully completing your supervised live bloods practice at a medical facility or hospital, during which you will obtain blood samples from real patients, you will be issued a <strong>Certificate of Competence</strong>.</p>'
				. '<p><strong>‘APPLY FAST’ — SPACES FILL UP QUICKLY.</strong></p>',
			'regular_price'     => 227.00,
			'sale_price'        => 0,
			'regular_price_gbp' => 227.00,
			'sale_price_gbp'    => 0,
			'regular_price_inr' => 24516.00,
			'sale_price_inr'    => 0,
			'duration'          => 480,
			'level'             => 'Beginner',
			'level_slug'        => 'beginner',
			'language_label'    => 'English',
			'categories'        => array( 'phlebotomy-training', 'health-social-care' ),
			'tags'              => array( 'phlebotomy', 'beginners', 'non-medical', 'nhs-accepted', 'london' ),
			'cat_badge'         => 'BEGINNERS + ADVANCE • LONDON',
			'colors'            => array( '#1e1b4b', '#047857', '#fbbf24' ),
			'location'          => 'London (W7 1LL)',
			'dates'             => $non_medical_dates,
			'venue'             => "Maxis Healthcare\n59A Greenford Avenue, London W7 1LL\n(Stations: Elizabeth Line Hanwell Station 3–5 minutes walk)",
			'tfl_url'           => 'https://tfl.gov.uk/plan-a-journey/',
			'part_two'          => "To secure your clinical placement, kindly contact Maxis Directorate on 0203 004 9772 or 07540 801 772.\n\nPlacement can be secured at your own convenience and availability soon after you have completed Part One.\n\nAfter successfully completing your supervised live bloods practice at a medical facility or hospital, during which you will obtain blood samples from patients, you will be issued a Certificate of Competence.",
			'guarantee_text'    => '100% Iron-Clad Satisfaction Guarantee (+ £25 Travel Expenses)',
			'awarding_body'     => 'UKRLP Reg. 10029319 • Skills for Health NOS (NHS Accepted)',
			'study_method'      => '1-Day London Classroom + Dry Lab + Live Bloods',
			'assessment_method' => 'Interactive Dry Lab + Supervised Hospital Placement',
			'tutor_support'     => 'Doctors & NHS Phlebotomy Lecturers',
			'requirements'      => "Zero prior medical experience required — ideal for complete beginners & career changers\nGood spoken English and enthusiasm to enter healthcare\nPhoto ID for London W7 1LL attendance",
			'what_you_learn'    => "Fundamental healthcare knowledge and clinical hygiene standards\nPhlebotomy basics, core venepuncture theory, and legal safety\nHands-on practical skills in a phlebotomy dry lab using mannequins\nInteractive demonstrations and realistic patient role-playing scenarios\nHow to complete Part Two supervised live bloods in a medical facility\nCareer pathway guidance for NHS & private phlebotomy roles",
			'faqs'              => array(
				array(
					'q' => 'Do I need any medical background to enrol in this £227 course?',
					'a' => 'No! Even with zero prior medical experience, this Beginners + Advance course gives you the complete healthcare foundation, core phlebotomy theory, mannequin dry lab practice, and Part Two live bloods placement pathway.',
				),
				array(
					'q' => 'Where is the training centre located and how do I reach it?',
					'a' => 'Training is held at Maxis Healthcare, 59A Greenford Avenue, London W7 1LL — just a 3 to 5 minute walk from Hanwell Station on the Elizabeth Line (also near West Ealing Station).',
				),
				array(
					'q' => 'When can I attend Part Two supervised live bloods training?',
					'a' => 'Placement can be secured at your own convenience and availability soon after completing Part One. Contact Maxis Directorate on 0203 004 9772 or 07540 801 772 to book your hospital/clinic slot.',
				),
				array(
					'q' => 'Is this course backed by a satisfaction guarantee?',
					'a' => 'Yes — our industry-first 100% Iron-Clad Satisfaction Guarantee means if by 12PM noon on Day 1 you are disappointed for any reason, we refund your fees in full plus £25 in documented travel expenses.',
				),
			),
			'curriculum'        => array(
				array(
					'title'       => 'Module 1: Entering Healthcare & Phlebotomy Foundations',
					'description' => 'Designed from the ground up for beginners with zero prior medical background.',
					'lessons'     => array(
						array(
							'title'      => 'Healthcare Foundations, Infection Control & Communication',
							'type'       => 'text',
							'content'    => 'Core NHS workplace etiquette, aseptic non-touch technique (ANTT), PPE, and putting nervous patients at ease.',
							'duration'   => 60,
							'is_preview' => true,
						),
						array(
							'title'      => 'Core Phlebotomy Theory, Equipment & Blood Tubes',
							'type'       => 'text',
							'content'    => 'Understanding blood components, needle gauges, Vacutainer holders, safety devices, and Order of Draw.',
							'duration'   => 60,
							'is_preview' => false,
						),
					),
				),
				array(
					'title'       => 'Module 2: Dry Lab Mannequin Training & Live Bloods Pathway',
					'description' => 'Supervised hands-on demonstrations, role play, and Part Two clinical placement preparation.',
					'lessons'     => array(
						array(
							'title'      => 'Interactive Dry Lab Practice & Patient Role-Playing',
							'type'       => 'text',
							'content'    => 'Step-by-step supervised mannequin blood draws with personalised technique feedback from NHS trainers.',
							'duration'   => 120,
							'is_preview' => false,
						),
						array(
							'title'      => 'Securing Your Part Two Hospital Live Bloods & NHS Career Tips',
							'type'       => 'text',
							'content'    => 'Booking your supervised live bloods session (0203 004 9772 / 07540 801 772), earning your Certificate of Competence, and applying for NHS Band 2/3 phlebotomist roles.',
							'duration'   => 45,
							'is_preview' => false,
						),
					),
				),
			),
			'lessons'           => array(
				array(
					'title'      => 'Free E-Lesson 1: Getting Started in Phlebotomy With Zero Medical Background',
					'type'       => 'text',
					'duration'   => 20,
					'is_preview' => '1',
					'content'    => '<h2>Your Pathway Into Healthcare & Phlebotomy</h2><p>Phlebotomy is one of the fastest, most rewarding entry points into the NHS and private healthcare sector. You do not need previous medical qualifications to begin — during Part One our doctors and daily NHS phlebotomy trainers guide you step-by-step from healthcare fundamentals through hands-on mannequin venepuncture practice.</p>',
				),
				array(
					'title'      => 'E-Lesson 2: Infection Prevention, Hand Hygiene & Sharps Safety',
					'type'       => 'text',
					'duration'   => 25,
					'is_preview' => '0',
					'content'    => '<h2>Clinical Hygiene & Sharps Safety</h2><p>Master the WHO 5 Moments for Hand Hygiene, glove selection, skin antisepsis (2% chlorhexidine in 70% alcohol), and immediate single-handed sharps disposal.</p>',
				),
				array(
					'title'      => 'E-Lesson 3: Mannequin Dry Lab & Role-Playing Preparation',
					'type'       => 'text',
					'duration'   => 30,
					'is_preview' => '0',
					'content'    => '<h2>What Happens in Your London Dry Lab Session</h2><p>At our training centre at 59A Greenford Avenue, London W7 1LL (3–5 mins from Elizabeth Line Hanwell Station), small groups practice palpation, vein anchoring, needle insertion, and patient reassurance under direct supervision.</p>',
				),
				array(
					'title'      => 'E-Lesson 4: Part Two Live Bloods Clinical Placement & Certificate of Competence',
					'type'       => 'text',
					'duration'   => 20,
					'is_preview' => '0',
					'content'    => '<h2>From Certificate of Attendance to Certificate of Competence</h2><p>Once you complete Part One, call Maxis Directorate on <strong>0203 004 9772</strong> or <strong>07540 801 772</strong> to arrange your supervised Part Two live bloods placement at a hospital or medical facility and earn your NHS-accepted Certificate of Competence.</p>',
				),
			),
			'reviews'           => array(
				array(
					'user_name' => 'Pamela Furphy',
					'rating'    => 5,
					'comment'   => 'The practical element of the Live Bloods session was excellent and Yasmina was without a doubt one of the best instructors I have ever had. With my hand on my heart I would recommend the course to anyone interested in phlebotomy.',
					'date'      => '2026-10-22',
				),
				array(
					'user_name' => 'Victor Hugo',
					'rating'    => 5,
					'comment'   => 'The knowledge I acquired from your training course has allowed me to get a job as a Phlebotomist, and now I feel happy because I can be a useful person for society.',
					'date'      => '2026-10-10',
				),
			),
		),
	);
}

/**
 * Sync all Maxis Healthcare brand details, courses, instructors, testimonials,
 * pages, and notifications cleanly and non-destructively.
 *
 * @return array<string, mixed> Summary of synced entities.
 */
function edupro_sync_maxis_healthcare_content() {
	if ( function_exists( 'edupro_register_post_types' ) ) {
		edupro_register_post_types();
	}
	if ( function_exists( 'edupro_register_taxonomies' ) ) {
		edupro_register_taxonomies();
	}
	if ( function_exists( 'edupro_register_notification_cpt' ) ) {
		edupro_register_notification_cpt();
	}

	// 1. WordPress Site Identity & Default UK Currency (GBP £).
	update_option( 'blogname', 'Maxis Healthcare' );
	update_option( 'blogdescription', 'Phlebotomy Training Specialists — London (Est. 2005)' );
	update_option( 'edupro_default_currency', 'GBP' );

	// 2. Ensure Phlebotomy Training category exists.
	if ( ! term_exists( 'phlebotomy-training', 'course_category' ) ) {
		wp_insert_term(
			'Phlebotomy Training',
			'course_category',
			array(
				'slug'        => 'phlebotomy-training',
				'description' => 'NHS-accepted Fast Track Phlebotomy Training Courses with Dry Lab & Live Bloods Clinical Placement in London.',
			)
		);
	}
	if ( ! term_exists( 'health-social-care', 'course_category' ) ) {
		wp_insert_term(
			'Health & Social Care',
			'course_category',
			array(
				'slug'        => 'health-social-care',
				'description' => 'Core-competency healthcare training courses for practitioners and career entrants.',
			)
		);
	}

	// 3. Website Settings (`edupro_site_settings`) — Real Maxis Healthcare Contact, Map, Socials & Branding.
	$existing_settings = get_option( 'edupro_site_settings', array() );
	if ( ! is_array( $existing_settings ) ) {
		$existing_settings = array();
	}

	$courses_url  = get_post_type_archive_link( 'lms_course' ) ?: home_url( '/courses/' );
	$logo_url     = file_exists( EDUPRO_DIR . '/assets/images/maxis-logo.png' ) ? ( EDUPRO_URI . '/assets/images/maxis-logo.png' ) : '';
	$maxis_map    = '<iframe src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d2482.943693342194!2d-0.25609400000000004!3d51.514249!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x48760d890c531bd9%3A0xe3820eabc830d958!2sNHS%20Accepted%20Phlebotomy%20Courses%20%26%20Phlebotomy%20Training%20-%20Maxis%20Healthcare!5e0!3m2!1sen!2sus!4v1795183557388!5m2!1sen!2sus" width="600" height="450" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="strict-origin-when-cross-origin"></iframe>';

	$maxis_settings = array(
		'site_name'                 => 'Maxis Healthcare',
		'site_tagline'              => 'Phlebotomy Training Specialists (Est. 2005)',
		'header_logo_url'           => $logo_url,
		'footer_logo_url'           => $logo_url,
		'announcement_enabled'      => '1',
		'announcement_text'         => 'NHS-Accepted Phlebotomy Training in London (W7 1LL) • 2026–2027 Dates Open • 99.5% Pass Rate & 100% Iron-Clad Guarantee',
		'announcement_cta_text'     => 'View Dates →',
		'announcement_cta_url'      => $courses_url,

		// Real Contact, Phones & WhatsApp
		'phone_primary'             => '0203 004 9772',
		'phone_secondary'           => '0208 426 4506 / Mobile: 07540 801772',
		'whatsapp_number'           => '447540801772',
		'whatsapp_message'          => 'Hi, I have a question about your phlebotomy courses.',
		'whatsapp_floating_enabled' => '1',
		'email_support'             => 'info@phlebotomy.org.uk',
		'email_sales'               => 'info@phlebotomy.org.uk',
		'business_hours'            => 'Mon – Sun: Call Anytime • London W7 1LL',
		'address_primary'           => 'Maxis Healthcare, 59A Greenford Avenue, London W7 1LL',
		'address_secondary'         => 'Nearest Stations: Elizabeth Line Hanwell Station (3–5 mins walk) & West Ealing',

		// Real Google Map Embed
		'map_embed'                 => $maxis_map,
		'map_directions_url'        => 'https://tfl.gov.uk/plan-a-journey/',
		'map_height'                => 420,

		// Real Social Links
		'social_facebook'           => 'https://www.facebook.com/maxishealthcaree/',
		'social_twitter'            => 'https://x.com/maxishealthcare',
		'social_youtube'            => 'https://www.youtube.com/channel/UCpBO6aCf7hSxM5E3vt84HQA/videos',
		'social_instagram'          => '',
		'social_linkedin'           => '',
		'social_tiktok'             => '',
		'social_telegram'           => '',

		// Footer & Hero Editorial Identity
		'footer_about'              => 'Established since 2005 in London, Maxis Healthcare specialises in core-competency Phlebotomy training taught by daily NHS practitioners — combining classroom theory, dry lab mannequins, and supervised hospital live bloods placements.',
		'footer_trust_badge'        => 'UKRLP Reg. 10029319 • Skills for Health NOS • 99.5% Pass Rate',
		'footer_copyright'          => '© {year} Maxis Healthcare — Phlebotomy Training Specialists. All rights reserved.',

		'hero_style'                => 'glass_light',
		'hero_badge'                => 'London’s Specialist NHS-Accepted Phlebotomy Training Provider — Est. 2005',
		'hero_heading'              => 'Become a Certified',
		'hero_highlight_word'       => 'Phlebotomist',
		'hero_subtitle'             => 'Even with zero prior medical experience, earn your Phlebotomy Certificate of Competence in London (W7 1LL) with daily NHS practising trainers, supervised hospital live bloods, a 99.5% pass rate, and our 100% Iron-Clad Satisfaction Guarantee.',
		'hero_card_1_title'         => '1-Day Theory + Dry Lab',
		'hero_card_1_desc'          => 'Hands-on mannequin practice at 59A Greenford Avenue, London W7 1LL.',
		'hero_card_2_title'         => 'Live Bloods Placement',
		'hero_card_2_desc'          => 'Supervised Part Two clinical practice on real patients at a medical facility.',
		'hero_card_3_title'         => 'NHS-Accepted Certificate',
		'hero_card_3_desc'          => 'UKRLP Reg. 10029319 & Skills for Health NOS Certificate of Competence.',

		'brands_enabled'            => '1',
		'brands_heading_prefix'     => 'Accredited & Recognised Across',
		'brands_heading_highlight'  => 'NHS & UK Healthcare',
		'brands_heading_suffix'     => 'Standards Since 2005',
		'trusted_brands'            => function_exists( 'edupro_get_default_trusted_brands' ) ? edupro_get_default_trusted_brands() : array(),

		'spotlight_enabled'         => '1',
		'spotlight_badge'           => 'NHS Practitioner Faculty',
		'spotlight_heading'         => 'Real Hospital & Clinic Outcomes',
		'spotlight_text'            => 'Our premier "1 Day Fast Track Intensive Phlebotomy" course is taught by experienced practitioners practising phlebotomy within the NHS daily — guiding both complete beginners and medical professionals into rewarding clinical roles.',
		'spotlight_text_2'          => 'With small class sizes (max 10 learners), step-by-step E-Lessons, and supervised hospital live bloods sessions, our graduates go on to work across NHS trusts, GP surgeries, and healthcare agencies across the UK.',
		'spotlight_stat_1_val'      => '99.5%',
		'spotlight_stat_1_label'    => 'Verified Graduate Pass Rate',
		'spotlight_stat_2_val'      => '20+ Yrs',
		'spotlight_stat_2_label'    => 'Training in London Since 2005',
		'spotlight_video_url'       => 'https://www.youtube.com/channel/UCpBO6aCf7hSxM5E3vt84HQA/videos',
		'spotlight_video_name'      => 'MAXIS GRADUATES',
		'spotlight_video_label'     => 'WATCH STUDENT TESTIMONIALS',

		'course_default_awarding_body' => 'UKRLP Reg. 10029319 • Skills for Health NOS',
		'course_help_card_title'       => 'Speak With Maxis Directorate',
		'course_help_card_desc'        => 'Questions about Part 1 dates, Part 2 Live Bloods placement, or eligibility? Call 0203 004 9772 or WhatsApp us.',
	);

	update_option( 'edupro_site_settings', array_merge( $existing_settings, $maxis_settings ) );

	// 4. All 18 Real Verified Student Testimonials (`edupro_manual_reviews`).
	$testimonials = edupro_get_maxis_healthcare_testimonials();
	update_option( 'edupro_manual_reviews', $testimonials );
	update_option( 'edupro_google_reviews_mode', 'manual' );
	update_option( 'edupro_manual_overall_rating', 4.9 );
	update_option( 'edupro_manual_total_reviews', 320 );
	update_option( 'edupro_google_business_name', 'Maxis Healthcare' );

	// 5. Create / Update Maxis Healthcare Leadership & NHS Trainers (`lms_instructor`).
	$maxis_instructors = array(
		array(
			'slug'     => 'dr-shahbaz-a-cheema',
			'name'     => 'Dr. Shahbaz A. Cheema',
			'title'    => 'Course Director — Maxis Healthcare',
			'bio'      => 'Course Director overseeing clinical phlebotomy standards, Part Two hospital live bloods placements, and student E-Lessons at Maxis Healthcare London since 2005.',
			'initials' => 'SC',
			'colors'   => array( '#0f172a', '#be123c' ),
		),
		array(
			'slug'     => 'kay-griffiths',
			'name'     => 'Kay Griffiths',
			'title'    => 'Principal — Maxis Healthcare',
			'bio'      => 'Principal of Maxis Healthcare leading academic quality assurance, UKRLP & Skills for Health compliance, and student satisfaction standards.',
			'initials' => 'KG',
			'colors'   => array( '#1e3a8a', '#047857' ),
		),
		array(
			'slug'     => 'yasmin-nhs-trainer',
			'name'     => 'Yasmin',
			'title'    => 'Senior NHS Phlebotomy Trainer',
			'bio'      => 'Daily NHS practising phlebotomist praised by hundreds of Maxis Healthcare graduates for her calm, encouraging, and comprehensive live bloods instruction.',
			'initials' => 'YA',
			'colors'   => array( '#312e81', '#0f766e' ),
		),
		array(
			'slug'     => 'gwen-nhs-trainer',
			'name'     => 'Gwen',
			'title'    => 'NHS Clinical Phlebotomy Specialist',
			'bio'      => 'Passionate NHS phlebotomy practitioner delivering hands-on dry lab mannequin instruction, role play, and workplace confidence coaching in London.',
			'initials' => 'GW',
			'colors'   => array( '#1f2937', '#b45309' ),
		),
	);

	foreach ( $maxis_instructors as $i_idx => $inst ) {
		$existing_inst = get_page_by_path( $inst['slug'], OBJECT, 'lms_instructor' );
		$inst_args     = array(
			'post_title'   => $inst['name'],
			'post_name'    => $inst['slug'],
			'post_content' => '<p>' . esc_html( $inst['bio'] ) . '</p>',
			'post_excerpt' => $inst['bio'],
			'post_status'  => 'publish',
			'post_type'    => 'lms_instructor',
			'menu_order'   => $i_idx + 1,
		);
		if ( $existing_inst && 'trash' !== $existing_inst->post_status ) {
			$inst_args['ID'] = $existing_inst->ID;
			$inst_id         = wp_update_post( $inst_args );
		} else {
			$inst_id = wp_insert_post( $inst_args );
		}
		if ( $inst_id && ! is_wp_error( $inst_id ) ) {
			update_post_meta( $inst_id, '_edupro_instructor_title', $inst['title'] );
			if ( ! has_post_thumbnail( $inst_id ) && function_exists( 'edupro_demo_build_instructor_svg' ) && function_exists( 'edupro_demo_create_svg_attachment' ) ) {
				$svg    = edupro_demo_build_instructor_svg( $inst['name'], $inst['initials'], $inst['colors'][0], $inst['colors'][1] );
				$att_id = edupro_demo_create_svg_attachment( 'instructor-' . $inst['slug'], $inst['name'], $svg, 400, 400 );
				if ( $att_id ) {
					set_post_thumbnail( $inst_id, $att_id );
				}
			}
		}
	}

	// 6. Create / Update the 2 Flagship Maxis Healthcare Phlebotomy Courses (with newest dates so they lead!).
	$author_id     = get_current_user_id() ?: 1;
	$courses_data  = edupro_get_maxis_courses_data();
	$synced_courses = 0;

	foreach ( $courses_data as $c_idx => $course ) {
		$existing  = get_page_by_path( $course['slug'], OBJECT, 'lms_course' );
		$post_date = gmdate( 'Y-m-d H:i:s', time() + ( 10 - $c_idx ) * 60 );
		$post_args = array(
			'post_title'   => $course['title'],
			'post_name'    => $course['slug'],
			'post_content' => $course['content'],
			'post_excerpt' => $course['excerpt'],
			'post_status'  => 'publish',
			'post_type'    => 'lms_course',
			'post_author'  => $author_id,
			'post_date'    => $post_date,
			'menu_order'   => $c_idx + 1,
		);

		if ( $existing && 'trash' !== $existing->post_status ) {
			$post_args['ID'] = (int) $existing->ID;
			$course_id       = (int) wp_update_post( $post_args );
		} else {
			$course_id = (int) wp_insert_post( $post_args );
		}

		if ( ! $course_id || is_wp_error( $course_id ) ) {
			continue;
		}
		$synced_courses++;

		wp_set_object_terms( $course_id, $course['categories'], 'course_category', false );
		wp_set_object_terms( $course_id, array( $course['level_slug'] ), 'course_level', false );
		wp_set_object_terms( $course_id, array( 'english' ), 'course_language', false );
		wp_set_object_terms( $course_id, $course['tags'], 'course_tag', false );

		// Pricing meta (GBP primary: £187.00 / £227.00)
		update_post_meta( $course_id, '_edupro_regular_price', (float) $course['regular_price'] );
		update_post_meta( $course_id, '_edupro_sale_price', '' );
		update_post_meta( $course_id, '_edupro_sale_end_date', '' );
		update_post_meta( $course_id, '_edupro_is_free', '0' );
		update_post_meta( $course_id, '_edupro_course_price', (float) $course['regular_price'] );
		update_post_meta( $course_id, '_edupro_course_free', '0' );
		update_post_meta( $course_id, '_edupro_regular_price_gbp', (float) $course['regular_price_gbp'] );
		update_post_meta( $course_id, '_edupro_sale_price_gbp', '' );
		update_post_meta( $course_id, '_edupro_regular_price_inr', (float) $course['regular_price_inr'] );
		update_post_meta( $course_id, '_edupro_sale_price_inr', '' );
		update_post_meta( $course_id, '_edupro_enrollment_limit', 10 );

		// Course details & curriculum
		update_post_meta( $course_id, '_edupro_duration', absint( $course['duration'] ) );
		update_post_meta( $course_id, '_edupro_course_level', $course['level'] );
		update_post_meta( $course_id, '_edupro_language', $course['language_label'] );
		update_post_meta( $course_id, '_edupro_requirements', $course['requirements'] );
		update_post_meta( $course_id, '_edupro_what_you_learn', $course['what_you_learn'] );
		update_post_meta( $course_id, '_edupro_certificate', '1' );
		update_post_meta( $course_id, '_edupro_curriculum', wp_json_encode( $course['curriculum'] ) );
		update_post_meta( $course_id, '_edupro_is_bestseller', '1' );
		update_post_meta( $course_id, '_edupro_meta_title', $course['title'] . ' | Maxis Healthcare' );
		update_post_meta( $course_id, '_edupro_meta_description', wp_trim_words( $course['excerpt'], 24, '…' ) );

		// Key facts, Dates, Venue, Part Two, Guarantee & Custom FAQs
		update_post_meta( $course_id, '_edupro_awarding_body', $course['awarding_body'] );
		update_post_meta( $course_id, '_edupro_study_method', $course['study_method'] );
		update_post_meta( $course_id, '_edupro_assessment_method', $course['assessment_method'] );
		update_post_meta( $course_id, '_edupro_tutor_support', $course['tutor_support'] );
		update_post_meta( $course_id, '_edupro_course_location', $course['location'] );
		update_post_meta( $course_id, '_edupro_course_dates', $course['dates'] );
		update_post_meta( $course_id, '_edupro_course_venue', $course['venue'] );
		update_post_meta( $course_id, '_edupro_course_tfl_url', $course['tfl_url'] );
		update_post_meta( $course_id, '_edupro_course_part_two', $course['part_two'] );
		update_post_meta( $course_id, '_edupro_guarantee_text', $course['guarantee_text'] );
		update_post_meta( $course_id, '_edupro_course_faqs', wp_json_encode( $course['faqs'] ) );
		update_post_meta( $course_id, 'course_reviews', $course['reviews'] );

		// Crisp featured SVG cover image
		if ( ! has_post_thumbnail( $course_id ) && function_exists( 'edupro_demo_build_course_svg' ) && function_exists( 'edupro_demo_create_svg_attachment' ) ) {
			$svg    = edupro_demo_build_course_svg(
				$course['title'],
				$course['cat_badge'],
				$course['level'],
				$course['colors'][0],
				$course['colors'][1],
				$course['colors'][2]
			);
			$att_id = edupro_demo_create_svg_attachment( 'course-' . $course['slug'], $course['title'], $svg, 800, 500 );
			if ( $att_id ) {
				set_post_thumbnail( $course_id, $att_id );
			}
		}

		// Linked e-lessons
		foreach ( $course['lessons'] as $l_idx => $lesson ) {
			$order       = $l_idx + 1;
			$lesson_slug = sanitize_title( $course['slug'] . '-elesson-' . $order );
			$existing_l  = get_page_by_path( $lesson_slug, OBJECT, 'lms_lesson' );
			$l_args      = array(
				'post_title'   => $lesson['title'],
				'post_name'    => $lesson_slug,
				'post_content' => $lesson['content'],
				'post_status'  => 'publish',
				'post_type'    => 'lms_lesson',
				'post_author'  => $author_id,
				'menu_order'   => $order,
			);
			if ( $existing_l && 'trash' !== $existing_l->post_status ) {
				$l_args['ID'] = (int) $existing_l->ID;
				$lesson_id    = (int) wp_update_post( $l_args );
			} else {
				$lesson_id = (int) wp_insert_post( $l_args );
			}
			if ( $lesson_id && ! is_wp_error( $lesson_id ) ) {
				update_post_meta( $lesson_id, '_edupro_course_id', $course_id );
				update_post_meta( $lesson_id, '_edupro_lesson_type', $lesson['type'] );
				update_post_meta( $lesson_id, '_edupro_video_url', '' );
				update_post_meta( $lesson_id, '_edupro_video_duration', (float) $lesson['duration'] );
				update_post_meta( $lesson_id, '_edupro_is_preview', $lesson['is_preview'] );
				update_post_meta( $lesson_id, '_edupro_lesson_order', $order );
			}
		}
	}

	// 7. Update About Us page content with authentic Maxis Healthcare Est. 2005 copy (preserving template!).
	$about_page = get_page_by_path( 'about-us' ) ?: get_page_by_path( 'about' );
	if ( $about_page ) {
		wp_update_post(
			array(
				'ID'           => $about_page->ID,
				'post_content' => '<p>Maxis Healthcare is passionate about training. We specialise in core-competency skill training for medical practitioners, healthcare workers and those wishing to enter the medical arena with the necessary basic skills to gain new employment opportunities.</p>'
					. '<p>Established since 2005, we at Maxis are passionate about giving people the essential practical and theoretical experience and knowledge so they can develop new careers or develop their existing career paths. This philosophy is reflected in our training modules which combine real life work experience with classroom education.</p>'
					. '<p>We achieve this by hiring the right teachers and trainers specialised and experienced in the skills they are training, and then working together with these trainers to develop course modules that are wrapped around the most essential skills needed to become ‘outstanding’ in that job. Our premier course — <strong>“1 Day Fast Track Intensive Phlebotomy”</strong> — is taught by practitioners who are practising phlebotomy within the NHS on a daily basis and the entire course was developed with their input.</p>',
			)
		);
		update_post_meta( $about_page->ID, '_wp_page_template', 'templates/template-about.php' );
	}

	// 8. Seed Maxis Healthcare Announcement Notifications (`lms_notification` — aligned with inc/notifications.php).
	if ( post_type_exists( 'lms_notification' ) ) {
		// Deactivate legacy generic demo notifications so Maxis Healthcare announcements take priority.
		$legacy_notifs = get_posts(
			array(
				'post_type'      => 'lms_notification',
				'post_status'    => 'publish',
				'posts_per_page' => -1,
				'fields'         => 'ids',
			)
		);
		if ( is_array( $legacy_notifs ) ) {
			foreach ( $legacy_notifs as $legacy_id ) {
				$legacy_slug = get_post_field( 'post_name', $legacy_id );
				if ( ! in_array( $legacy_slug, array( 'maxis-london-dates-2026-2027', 'maxis-iron-clad-guarantee' ), true ) ) {
					update_post_meta( $legacy_id, '_edupro_notif_active', '0' );
				}
			}
		}

		$maxis_notifs = array(
			array(
				'slug'          => 'maxis-london-dates-2026-2027',
				'title'         => 'London Phlebotomy Dates 2026–2027',
				'badge'         => 'LONDON DATES OPEN',
				'badge_style'   => 'crimson',
				'prefix'        => 'NHS-Accepted Phlebotomy Training + Live Bloods —',
				'highlight'     => 'Medical £187 • Non-Medical £227',
				'suffix'        => '• 59A Greenford Ave, W7 1LL',
				'link'          => $courses_url,
				'rolling_hours' => 14,
				'priority'      => 1,
			),
			array(
				'slug'          => 'maxis-iron-clad-guarantee',
				'title'         => '100% Iron-Clad Satisfaction Guarantee',
				'badge'         => '99.5% PASS RATE',
				'badge_style'   => 'emerald',
				'prefix'        => 'UKRLP Reg. 10029319 •',
				'highlight'     => '100% Iron-Clad Satisfaction Guarantee',
				'suffix'        => 'Full Refund + £25 Travel • Call 0203 004 9772',
				'link'          => 'tel:02030049772',
				'rolling_hours' => '',
				'priority'      => 2,
			),
		);

		foreach ( $maxis_notifs as $nf ) {
			$existing_n = get_page_by_path( $nf['slug'], OBJECT, 'lms_notification' );
			$n_args     = array(
				'post_title'  => $nf['title'],
				'post_name'   => $nf['slug'],
				'post_status' => 'publish',
				'post_type'   => 'lms_notification',
				'menu_order'  => $nf['priority'],
			);
			if ( $existing_n && 'trash' !== $existing_n->post_status ) {
				$n_args['ID'] = $existing_n->ID;
				$nid          = wp_update_post( $n_args );
			} else {
				$nid = wp_insert_post( $n_args );
			}
			if ( $nid && ! is_wp_error( $nid ) ) {
				update_post_meta( $nid, '_edupro_notif_active', '1' );
				update_post_meta( $nid, '_edupro_notif_badge', $nf['badge'] );
				update_post_meta( $nid, '_edupro_notif_badge_style', $nf['badge_style'] );
				update_post_meta( $nid, '_edupro_notif_prefix', $nf['prefix'] );
				update_post_meta( $nid, '_edupro_notif_highlight', $nf['highlight'] );
				update_post_meta( $nid, '_edupro_notif_suffix', $nf['suffix'] );
				update_post_meta( $nid, '_edupro_notif_link', $nf['link'] );
				update_post_meta( $nid, '_edupro_notif_countdown_end', '' );
				update_post_meta( $nid, '_edupro_notif_rolling_hours', $nf['rolling_hours'] );
			}
		}
	}

	update_option( 'edupro_v16_maxis_synced', current_time( 'mysql' ), false );
	flush_rewrite_rules();

	return array(
		'courses'      => $synced_courses,
		'testimonials' => count( $testimonials ),
		'instructors'  => count( $maxis_instructors ),
	);
}

/**
 * Automatically run the one-time Maxis Healthcare v1.6.0 sync on existing sites
 * the first time WP Admin loads after uploading the updated theme.
 */
function edupro_maybe_sync_maxis_v16() {
	if ( ! is_admin() || wp_doing_ajax() ) {
		return;
	}
	if ( get_option( 'edupro_v16_maxis_synced' ) ) {
		return;
	}
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	edupro_sync_maxis_healthcare_content();
}
add_action( 'admin_init', 'edupro_maybe_sync_maxis_v16', 25 );
add_action( 'after_switch_theme', 'edupro_sync_maxis_healthcare_content', 30 );

/**
 * One-time safe migration (v1.6.3):
 * When the site's base currency is GBP, promote each existing course's GBP override
 * into the primary Base Currency fields (`_edupro_regular_price` / `_edupro_sale_price`)
 * and clear the redundant `_gbp` override so there is never a duplicate GBP price box.
 */
function edupro_migrate_base_gbp_prices_v163() {
	if ( ! is_admin() || wp_doing_ajax() || ! current_user_can( 'manage_options' ) ) {
		return;
	}
	if ( get_option( 'edupro_v163_base_gbp_migrated' ) ) {
		return;
	}
	$base = function_exists( 'edupro_get_default_currency' ) ? strtoupper( (string) edupro_get_default_currency() ) : 'GBP';
	if ( 'GBP' !== $base ) {
		update_option( 'edupro_v163_base_gbp_migrated', '1', false );
		return;
	}

	$courses = get_posts(
		array(
			'post_type'      => 'lms_course',
			'post_status'    => array( 'publish', 'draft', 'pending', 'private' ),
			'posts_per_page' => -1,
			'fields'         => 'ids',
		)
	);

	foreach ( $courses as $cid ) {
		$gbp_reg  = get_post_meta( $cid, '_edupro_regular_price_gbp', true );
		$gbp_sale = get_post_meta( $cid, '_edupro_sale_price_gbp', true );
		if ( '' !== (string) $gbp_reg || '' !== (string) $gbp_sale ) {
			$reg_val  = '' !== (string) $gbp_reg ? (float) $gbp_reg : '';
			$sale_val = '' !== (string) $gbp_sale ? (float) $gbp_sale : '';
			$eff_val  = ( '' !== $sale_val && $sale_val > 0 && ( '' === $reg_val || $sale_val < $reg_val ) ) ? $sale_val : (float) $reg_val;

			update_post_meta( $cid, '_edupro_regular_price', $reg_val );
			update_post_meta( $cid, '_edupro_sale_price', $sale_val );
			update_post_meta( $cid, '_edupro_course_price', $eff_val );
			update_post_meta( $cid, '_edupro_regular_price_gbp', '' );
			update_post_meta( $cid, '_edupro_sale_price_gbp', '' );
		}
	}

	update_option( 'edupro_v163_base_gbp_migrated', '1', false );
}
add_action( 'admin_init', 'edupro_migrate_base_gbp_prices_v163', 26 );
