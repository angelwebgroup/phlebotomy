<?php
/**
 * LMS Pro — Per-Page Section Builder (Home, About Us & Contact Us)
 *
 * Adds a clean, zero-bloat tabbed Page Sections Manager directly inside
 * WordPress → Pages → Edit for Home, About Us, and Contact Us pages:
 * - Toggle any section ON / OFF with iOS-style switches
 * - Edit Headings, Subtitles, Paragraphs, Stats, Cards, FAQs, CTA Buttons & Design Style
 * - Pick Images directly from the native WordPress Media Library
 * - Leaves all other pages (Privacy Policy, Terms, Custom Landing Pages) on the
 *   standard WordPress Gutenberg / Classic Editor untouched.
 *
 * Meta Key: _edupro_page_sections (associative array)
 *
 * @package EduPro
 * @since   1.7.0
 */

defined( 'ABSPATH' ) || exit;

/**
 * Detect whether a Page post belongs to a built-in LMS Page Builder layout.
 *
 * @param int $post_id Page post ID.
 * @return string 'home' | 'about' | 'contact' | ''
 */
function edupro_get_page_builder_type( $post_id ) {
	$post_id = absint( $post_id );
	if ( ! $post_id || 'page' !== get_post_type( $post_id ) ) {
		return '';
	}

	$front_id = (int) get_option( 'page_on_front', 0 );
	$slug     = (string) get_post_field( 'post_name', $post_id );
	$tpl      = (string) get_post_meta( $post_id, '_wp_page_template', true );

	if ( ( $front_id > 0 && $front_id === $post_id ) || 'home' === $slug ) {
		return 'home';
	}
	if ( 'templates/template-about.php' === $tpl || in_array( $slug, array( 'about-us', 'about' ), true ) ) {
		return 'about';
	}
	if ( 'templates/template-contact.php' === $tpl || in_array( $slug, array( 'contact-us', 'contact' ), true ) ) {
		return 'contact';
	}

	return '';
}

/**
 * Retrieve all saved Page Builder fields for a given page.
 *
 * @param int $page_id Page ID (defaults to current queried page / front page).
 * @return array<string, mixed>
 */
function edupro_get_page_sections( $page_id = 0 ) {
	$page_id = absint( $page_id );
	if ( ! $page_id ) {
		$page_id = get_queried_object_id();
	}
	if ( ! $page_id ) {
		return array();
	}
	$saved = get_post_meta( $page_id, '_edupro_page_sections', true );
	return is_array( $saved ) ? $saved : array();
}

/**
 * Read a single Page Builder field with fallback to default value.
 *
 * @param int    $page_id Page ID.
 * @param string $key     Field key.
 * @param mixed  $default Fallback when unset or blank.
 * @return mixed
 */
function edupro_get_page_field( $page_id, $key, $default = '' ) {
	$data = edupro_get_page_sections( $page_id );
	if ( isset( $data[ $key ] ) && '' !== $data[ $key ] && null !== $data[ $key ] ) {
		return $data[ $key ];
	}
	return $default;
}

/**
 * Check whether a Page Builder section toggle is enabled (defaults to $default when never saved).
 *
 * @param int    $page_id Page ID.
 * @param string $key     Toggle key (e.g. 'show_hero').
 * @param bool   $default Default enabled state.
 * @return bool
 */
function edupro_is_page_section_enabled( $page_id, $key, $default = true ) {
	$data = edupro_get_page_sections( $page_id );
	if ( array_key_exists( $key, $data ) ) {
		return '1' === (string) $data[ $key ];
	}
	return (bool) $default;
}

/**
 * Return the declarative Tab + Field schema for Home, About Us, or Contact Us.
 *
 * @param string $type 'home' | 'about' | 'contact'
 * @return array<string, array<string, mixed>>
 */
function edupro_get_page_builder_schema( $type ) {
	if ( 'home' === $type ) {
		return array(
			'visibility' => array(
				'label'  => 'Visibility & Design',
				'fields' => array(
					array( 'key' => 'show_hero',       'label' => 'Hero Section',                    'type' => 'toggle', 'default' => '1' ),
					array( 'key' => 'show_brands',     'label' => 'Trusted Brands / Accreditations', 'type' => 'toggle', 'default' => '1' ),
					array( 'key' => 'show_categories', 'label' => 'Popular Categories Grid',         'type' => 'toggle', 'default' => '1' ),
					array( 'key' => 'show_courses',    'label' => 'Featured Courses Grid',           'type' => 'toggle', 'default' => '1' ),
					array( 'key' => 'show_spotlight',  'label' => 'Alumni Spotlight / Video Story',  'type' => 'toggle', 'default' => '1' ),
					array( 'key' => 'show_giftcard',   'label' => 'Gift Card Section',               'type' => 'toggle', 'default' => '1' ),
					array( 'key' => 'show_stats',      'label' => 'Animated Stats Counter Bar',      'type' => 'toggle', 'default' => '1' ),
					array( 'key' => 'show_why',        'label' => 'Why Choose Us (3 Pillars)',       'type' => 'toggle', 'default' => '1' ),
					array( 'key' => 'show_guarantee',  'label' => '100% Iron-Clad Guarantee Banner', 'type' => 'toggle', 'default' => '1' ),
					array( 'key' => 'show_reviews',    'label' => 'Student Testimonials / Reviews',  'type' => 'toggle', 'default' => '1' ),
					array( 'key' => 'show_newsletter', 'label' => 'Newsletter CTA Banner',           'type' => 'toggle', 'default' => '1' ),
					array(
						'key'     => 'hero_style',
						'label'   => 'Hero Layout Theme',
						'type'    => 'select',
						'options' => array(
							''            => 'Inherit from Website Settings',
							'glass_light' => 'Luminous Glass (Light Editorial)',
							'dark_pro'    => 'Dark Pro (High Contrast)',
						),
					),
					array( 'key' => 'hero_bg_image', 'label' => 'Optional Hero Background Image', 'type' => 'image', 'hint' => 'Subtle full-bleed background image for the Hero section.' ),
				),
			),
			'hero' => array(
				'label'  => 'Hero & Card',
				'fields' => array(
					array( 'key' => 'hero_badge',           'label' => 'Top Eyebrow Line',         'type' => 'text',     'placeholder' => 'London’s Specialist NHS-Accepted Phlebotomy Training Provider — Est. 2005' ),
					array( 'key' => 'hero_heading',         'label' => 'Main Heading (H1)',        'type' => 'text',     'placeholder' => 'Become a Certified' ),
					array( 'key' => 'hero_highlight_word',  'label' => 'Highlighted Accent Word',  'type' => 'text',     'placeholder' => 'Phlebotomist' ),
					array( 'key' => 'hero_subtitle',        'label' => 'Hero Subtitle Paragraph',  'type' => 'textarea', 'rows' => 3 ),
					array( 'key' => 'hero_search_placeholder', 'label' => 'Search Bar Placeholder','type' => 'text',     'placeholder' => 'Search courses (e.g., Phlebotomy, Medical, Beginners)…' ),
					array( 'key' => 'hero_card_badge',      'label' => 'Right Card Top Badge',     'type' => 'text',     'placeholder' => 'NHS Practising Trainers • Est. 2005' ),
					array( 'key' => 'hero_card_heading',    'label' => 'Right Card Heading',       'type' => 'text',     'placeholder' => 'Fast-Track Phlebotomy Certification' ),
					array( 'key' => 'hero_card_checklist',  'label' => 'Right Card Checklist (1 per line)', 'type' => 'textarea', 'rows' => 4 ),
					array( 'key' => 'hero_card_stat1_val',  'label' => 'Card Stat 1 Value',        'type' => 'text',     'placeholder' => '99.5%' ),
					array( 'key' => 'hero_card_stat1_lbl',  'label' => 'Card Stat 1 Label',        'type' => 'text',     'placeholder' => 'Pass Rate' ),
					array( 'key' => 'hero_card_stat2_val',  'label' => 'Card Stat 2 Value',        'type' => 'text',     'placeholder' => '20+ Yrs' ),
					array( 'key' => 'hero_card_stat2_lbl',  'label' => 'Card Stat 2 Label',        'type' => 'text',     'placeholder' => 'London Est. 2005' ),
					array( 'key' => 'hero_cta1_text',       'label' => 'Primary Button Text',      'type' => 'text',     'placeholder' => 'View Courses & 2026–27 Dates' ),
					array( 'key' => 'hero_cta1_url',        'label' => 'Primary Button URL',       'type' => 'url' ),
					array( 'key' => 'hero_cta2_text',       'label' => 'Secondary Button Text',    'type' => 'text',     'placeholder' => 'Register for Free E-Lessons' ),
					array( 'key' => 'hero_cta2_url',        'label' => 'Secondary Button URL',     'type' => 'url' ),
					array( 'key' => 'hero_hl1_title',       'label' => 'Highlight Card 1 Title',   'type' => 'text' ),
					array( 'key' => 'hero_hl1_desc',        'label' => 'Highlight Card 1 Text',    'type' => 'text' ),
					array( 'key' => 'hero_hl2_title',       'label' => 'Highlight Card 2 Title',   'type' => 'text' ),
					array( 'key' => 'hero_hl2_desc',        'label' => 'Highlight Card 2 Text',    'type' => 'text' ),
					array( 'key' => 'hero_hl3_title',       'label' => 'Highlight Card 3 Title',   'type' => 'text' ),
					array( 'key' => 'hero_hl3_desc',        'label' => 'Highlight Card 3 Text',    'type' => 'text' ),
				),
			),
			'catalog' => array(
				'label'  => 'Categories & Courses',
				'fields' => array(
					array( 'key' => 'cat_eyebrow',      'label' => 'Categories Eyebrow',        'type' => 'text', 'placeholder' => 'Browse By Subject' ),
					array( 'key' => 'cat_heading',      'label' => 'Categories Heading',        'type' => 'text', 'placeholder' => 'Explore Popular Course Categories' ),
					array( 'key' => 'cat_btn_text',     'label' => 'Categories Button Text',    'type' => 'text', 'placeholder' => 'View All Categories →' ),
					array( 'key' => 'courses_eyebrow',  'label' => 'Featured Courses Eyebrow',  'type' => 'text', 'placeholder' => 'Most Popular' ),
					array( 'key' => 'courses_heading',  'label' => 'Featured Courses Heading',  'type' => 'text', 'placeholder' => 'Featured Career-Ready Courses' ),
					array( 'key' => 'courses_btn_text', 'label' => 'Featured Courses Button',   'type' => 'text', 'placeholder' => 'View All Courses →' ),
					array(
						'key'     => 'courses_count',
						'label'   => 'Number of Courses to Show',
						'type'    => 'select',
						'options' => array( '' => 'Default (8)', '4' => '4 Courses', '8' => '8 Courses', '12' => '12 Courses' ),
					),
				),
			),
			'spotlight' => array(
				'label'  => 'Spotlight & Gift Card',
				'fields' => array(
					array( 'key' => 'spotlight_badge',       'label' => 'Spotlight Eyebrow',       'type' => 'text' ),
					array( 'key' => 'spotlight_heading',     'label' => 'Spotlight Heading',       'type' => 'text' ),
					array( 'key' => 'spotlight_text',        'label' => 'Spotlight Paragraph 1',   'type' => 'textarea', 'rows' => 3 ),
					array( 'key' => 'spotlight_text_2',      'label' => 'Spotlight Paragraph 2',   'type' => 'textarea', 'rows' => 3 ),
					array( 'key' => 'spotlight_stat_1_val',  'label' => 'Spotlight Stat 1 Value',  'type' => 'text' ),
					array( 'key' => 'spotlight_stat_1_label','label' => 'Spotlight Stat 1 Label',  'type' => 'text' ),
					array( 'key' => 'spotlight_stat_2_val',  'label' => 'Spotlight Stat 2 Value',  'type' => 'text' ),
					array( 'key' => 'spotlight_stat_2_label','label' => 'Spotlight Stat 2 Label',  'type' => 'text' ),
					array( 'key' => 'spotlight_video_url',   'label' => 'Video URL (YouTube / MP4)', 'type' => 'url' ),
					array( 'key' => 'spotlight_video_thumb', 'label' => 'Video Poster Image',      'type' => 'image' ),
					array( 'key' => 'spotlight_video_name',  'label' => 'Video Caption Name',      'type' => 'text' ),
					array( 'key' => 'spotlight_video_label', 'label' => 'Video Top Pill Label',    'type' => 'text' ),
					array( 'key' => 'giftcard_eyebrow',      'label' => 'Gift Card Eyebrow',       'type' => 'text' ),
					array( 'key' => 'giftcard_heading',      'label' => 'Gift Card Heading',       'type' => 'text' ),
					array( 'key' => 'giftcard_desc',         'label' => 'Gift Card Description',   'type' => 'textarea', 'rows' => 3 ),
					array( 'key' => 'giftcard_bullets',      'label' => 'Gift Card Bullets (1 per line)', 'type' => 'textarea', 'rows' => 4 ),
					array( 'key' => 'giftcard_value_label',  'label' => 'Gift Card Denominations', 'type' => 'text', 'placeholder' => '£25 – £150' ),
					array( 'key' => 'giftcard_cta_text',     'label' => 'Gift Card Button Text',   'type' => 'text' ),
					array( 'key' => 'giftcard_cta_url',      'label' => 'Gift Card Button URL',    'type' => 'url' ),
				),
			),
			'stats_why' => array(
				'label'  => 'Stats & Why Us',
				'fields' => array(
					array( 'key' => 'stat1_val', 'label' => 'Stat 1 Value', 'type' => 'text', 'placeholder' => '10,000+' ),
					array( 'key' => 'stat1_lbl', 'label' => 'Stat 1 Label', 'type' => 'text', 'placeholder' => 'Enrolled Students' ),
					array( 'key' => 'stat2_val', 'label' => 'Stat 2 Value', 'type' => 'text', 'placeholder' => '99.5%' ),
					array( 'key' => 'stat2_lbl', 'label' => 'Stat 2 Label', 'type' => 'text', 'placeholder' => 'Pass Rate' ),
					array( 'key' => 'stat3_val', 'label' => 'Stat 3 Value', 'type' => 'text', 'placeholder' => '20+ Yrs' ),
					array( 'key' => 'stat3_lbl', 'label' => 'Stat 3 Label', 'type' => 'text', 'placeholder' => 'London Est. 2005' ),
					array( 'key' => 'stat4_val', 'label' => 'Stat 4 Value', 'type' => 'text', 'placeholder' => '4.9 ★' ),
					array( 'key' => 'stat4_lbl', 'label' => 'Stat 4 Label', 'type' => 'text', 'placeholder' => 'Student Satisfaction' ),
					array( 'key' => 'why_eyebrow',  'label' => 'Why Us Eyebrow',     'type' => 'text' ),
					array( 'key' => 'why_heading',  'label' => 'Why Us Heading',     'type' => 'text' ),
					array( 'key' => 'why_subtitle', 'label' => 'Why Us Subtitle',    'type' => 'textarea', 'rows' => 2 ),
					array( 'key' => 'why1_title',   'label' => 'Feature 1 Title',    'type' => 'text' ),
					array( 'key' => 'why1_desc',    'label' => 'Feature 1 Text',     'type' => 'textarea', 'rows' => 2 ),
					array( 'key' => 'why2_title',   'label' => 'Feature 2 Title',    'type' => 'text' ),
					array( 'key' => 'why2_desc',    'label' => 'Feature 2 Text',     'type' => 'textarea', 'rows' => 2 ),
					array( 'key' => 'why3_title',   'label' => 'Feature 3 Title',    'type' => 'text' ),
					array( 'key' => 'why3_desc',    'label' => 'Feature 3 Text',     'type' => 'textarea', 'rows' => 2 ),
				),
			),
			'guarantee_reviews' => array(
				'label'  => 'Guarantee & Reviews',
				'fields' => array(
					array( 'key' => 'guarantee_eyebrow', 'label' => 'Guarantee Eyebrow',          'type' => 'text' ),
					array( 'key' => 'guarantee_heading', 'label' => 'Guarantee Heading',          'type' => 'text' ),
					array( 'key' => 'guarantee_quote',   'label' => 'Guarantee Quote Statement',  'type' => 'textarea', 'rows' => 3 ),
					array( 'key' => 'guarantee_meta',    'label' => 'Guarantee Leadership / Meta','type' => 'text' ),
					array( 'key' => 'badge1_image',      'label' => 'Accreditation Badge 1 Image','type' => 'image' ),
					array( 'key' => 'badge1_label',      'label' => 'Accreditation Badge 1 Label','type' => 'text', 'placeholder' => 'UKRLP Reg. No. 10029319' ),
					array( 'key' => 'badge2_image',      'label' => 'Accreditation Badge 2 Image','type' => 'image' ),
					array( 'key' => 'badge2_label',      'label' => 'Accreditation Badge 2 Label','type' => 'text', 'placeholder' => 'Skills for Health NOS' ),
					array( 'key' => 'reviews_eyebrow',   'label' => 'Reviews Eyebrow',            'type' => 'text' ),
					array( 'key' => 'reviews_heading',   'label' => 'Reviews Heading',            'type' => 'text' ),
					array( 'key' => 'reviews_subtitle',  'label' => 'Reviews Subtitle',           'type' => 'textarea', 'rows' => 2 ),
				),
			),
			'newsletter' => array(
				'label'  => 'Newsletter CTA',
				'fields' => array(
					array( 'key' => 'news_badge',    'label' => 'Newsletter Badge',       'type' => 'text' ),
					array( 'key' => 'news_heading',  'label' => 'Newsletter Heading',     'type' => 'text' ),
					array( 'key' => 'news_desc',     'label' => 'Newsletter Description', 'type' => 'textarea', 'rows' => 2 ),
					array( 'key' => 'news_btn_text', 'label' => 'Subscribe Button Text',  'type' => 'text', 'placeholder' => 'Subscribe Free' ),
					array( 'key' => 'news_note',     'label' => 'Privacy Note Below Form','type' => 'text', 'placeholder' => 'No spam, ever. Unsubscribe anytime.' ),
				),
			),
		);
	}

	if ( 'about' === $type ) {
		return array(
			'visibility' => array(
				'label'  => 'Visibility',
				'fields' => array(
					array( 'key' => 'show_hero',        'label' => 'Hero & 4 KPI Stats',            'type' => 'toggle', 'default' => '1' ),
					array( 'key' => 'show_story_mv',    'label' => 'About Story, Badges & Mission', 'type' => 'toggle', 'default' => '1' ),
					array( 'key' => 'show_pillars',     'label' => '4 Core Pillars Section',        'type' => 'toggle', 'default' => '1' ),
					array( 'key' => 'show_brands',      'label' => 'Trusted Brands Carousel',       'type' => 'toggle', 'default' => '1' ),
					array( 'key' => 'show_instructors', 'label' => 'Meet Our Instructors Grid',     'type' => 'toggle', 'default' => '1' ),
					array( 'key' => 'show_reviews',     'label' => 'Graduate Testimonials Carousel','type' => 'toggle', 'default' => '1' ),
					array( 'key' => 'show_cta',         'label' => 'Bottom Gradient CTA Banner',    'type' => 'toggle', 'default' => '1' ),
				),
			),
			'hero' => array(
				'label'  => 'Hero & KPIs',
				'fields' => array(
					array( 'key' => 'hero_eyebrow',   'label' => 'Hero Eyebrow',             'type' => 'text' ),
					array( 'key' => 'hero_title',     'label' => 'Hero Heading (H1)',        'type' => 'text' ),
					array( 'key' => 'hero_highlight', 'label' => 'Hero Highlight Text',      'type' => 'text' ),
					array( 'key' => 'hero_subtitle',  'label' => 'Hero Subtitle Paragraph',  'type' => 'textarea', 'rows' => 3 ),
					array( 'key' => 'hero_image',     'label' => 'Optional Hero Banner Image','type' => 'image' ),
					array( 'key' => 'hero_cta1_text', 'label' => 'Primary Button Text',      'type' => 'text' ),
					array( 'key' => 'hero_cta1_url',  'label' => 'Primary Button URL',       'type' => 'url' ),
					array( 'key' => 'hero_cta2_text', 'label' => 'Secondary Button Text',    'type' => 'text' ),
					array( 'key' => 'hero_cta2_url',  'label' => 'Secondary Button URL',     'type' => 'url' ),
					array( 'key' => 'kpi1_val',       'label' => 'KPI 1 Value',              'type' => 'text', 'placeholder' => 'Est. 2005' ),
					array( 'key' => 'kpi1_lbl',       'label' => 'KPI 1 Label',              'type' => 'text', 'placeholder' => '20+ Years in London' ),
					array( 'key' => 'kpi2_val',       'label' => 'KPI 2 Value',              'type' => 'text', 'placeholder' => '99.5%' ),
					array( 'key' => 'kpi2_lbl',       'label' => 'KPI 2 Label',              'type' => 'text', 'placeholder' => 'Phlebotomy Pass Rate' ),
					array( 'key' => 'kpi3_val',       'label' => 'KPI 3 Value',              'type' => 'text', 'placeholder' => 'NHS' ),
					array( 'key' => 'kpi3_lbl',       'label' => 'KPI 3 Label',              'type' => 'text', 'placeholder' => 'Practising Trainers' ),
					array( 'key' => 'kpi4_val',       'label' => 'KPI 4 Value',              'type' => 'text', 'placeholder' => '4.9/5' ),
					array( 'key' => 'kpi4_lbl',       'label' => 'KPI 4 Label',              'type' => 'text', 'placeholder' => 'Graduate Satisfaction' ),
				),
			),
			'story_mv' => array(
				'label'  => 'Story & Mission',
				'fields' => array(
					array( 'key' => 'story_eyebrow', 'label' => 'Story Eyebrow',                'type' => 'text' ),
					array( 'key' => 'story_heading', 'label' => 'Story Heading (Body edits in WP Editor above)', 'type' => 'text' ),
					array( 'key' => 'badge1_image',  'label' => 'Accreditation Badge 1 Image',  'type' => 'image' ),
					array( 'key' => 'badge1_label',  'label' => 'Accreditation Badge 1 Label',  'type' => 'text' ),
					array( 'key' => 'badge2_image',  'label' => 'Accreditation Badge 2 Image',  'type' => 'image' ),
					array( 'key' => 'badge2_label',  'label' => 'Accreditation Badge 2 Label',  'type' => 'text' ),
					array( 'key' => 'mission_title', 'label' => 'Left Card (Mission) Heading',  'type' => 'text' ),
					array( 'key' => 'mission_text',  'label' => 'Left Card (Mission) Copy',     'type' => 'textarea', 'rows' => 3 ),
					array( 'key' => 'vision_title',  'label' => 'Right Card (Vision/Guarantee) Heading', 'type' => 'text' ),
					array( 'key' => 'vision_text',   'label' => 'Right Card (Vision/Guarantee) Copy',    'type' => 'textarea', 'rows' => 3 ),
				),
			),
			'pillars' => array(
				'label'  => '4 Core Pillars',
				'fields' => array(
					array( 'key' => 'pillars_eyebrow',  'label' => 'Section Eyebrow',   'type' => 'text' ),
					array( 'key' => 'pillars_heading',  'label' => 'Section Heading',   'type' => 'text' ),
					array( 'key' => 'pillars_subtitle', 'label' => 'Section Subtitle',  'type' => 'text' ),
					array( 'key' => 'pillar1_title',    'label' => 'Pillar 1 Title',    'type' => 'text' ),
					array( 'key' => 'pillar1_desc',     'label' => 'Pillar 1 Text',     'type' => 'textarea', 'rows' => 2 ),
					array( 'key' => 'pillar2_title',    'label' => 'Pillar 2 Title',    'type' => 'text' ),
					array( 'key' => 'pillar2_desc',     'label' => 'Pillar 2 Text',     'type' => 'textarea', 'rows' => 2 ),
					array( 'key' => 'pillar3_title',    'label' => 'Pillar 3 Title',    'type' => 'text' ),
					array( 'key' => 'pillar3_desc',     'label' => 'Pillar 3 Text',     'type' => 'textarea', 'rows' => 2 ),
					array( 'key' => 'pillar4_title',    'label' => 'Pillar 4 Title',    'type' => 'text' ),
					array( 'key' => 'pillar4_desc',     'label' => 'Pillar 4 Text',     'type' => 'textarea', 'rows' => 2 ),
				),
			),
			'footer_cta' => array(
				'label'  => 'Team, Reviews & CTA',
				'fields' => array(
					array( 'key' => 'inst_eyebrow',    'label' => 'Instructors Eyebrow',  'type' => 'text' ),
					array( 'key' => 'inst_heading',    'label' => 'Instructors Heading',  'type' => 'text' ),
					array( 'key' => 'inst_subtitle',   'label' => 'Instructors Subtitle', 'type' => 'text' ),
					array( 'key' => 'reviews_eyebrow', 'label' => 'Reviews Eyebrow',      'type' => 'text' ),
					array( 'key' => 'reviews_heading', 'label' => 'Reviews Heading',      'type' => 'text' ),
					array( 'key' => 'cta_heading',     'label' => 'Bottom CTA Heading',   'type' => 'text' ),
					array( 'key' => 'cta_desc',        'label' => 'Bottom CTA Text',      'type' => 'textarea', 'rows' => 2 ),
					array( 'key' => 'cta_btn1_text',   'label' => 'CTA Button 1 Text',    'type' => 'text' ),
					array( 'key' => 'cta_btn1_url',    'label' => 'CTA Button 1 URL',     'type' => 'url' ),
					array( 'key' => 'cta_btn2_text',   'label' => 'CTA Button 2 Text',    'type' => 'text' ),
					array( 'key' => 'cta_btn2_url',    'label' => 'CTA Button 2 URL',     'type' => 'url' ),
				),
			),
		);
	}

	if ( 'contact' === $type ) {
		return array(
			'visibility' => array(
				'label'  => 'Visibility',
				'fields' => array(
					array( 'key' => 'show_hero', 'label' => 'Hero Header & Quick-Action Pills', 'type' => 'toggle', 'default' => '1' ),
					array( 'key' => 'show_form', 'label' => 'Contact Form & Info Sidebar',      'type' => 'toggle', 'default' => '1' ),
					array( 'key' => 'show_map',  'label' => 'Interactive Google Map Section',   'type' => 'toggle', 'default' => '1' ),
					array( 'key' => 'show_faqs', 'label' => 'Admissions & Support FAQs',        'type' => 'toggle', 'default' => '1' ),
				),
			),
			'hero_form' => array(
				'label'  => 'Hero & Form',
				'fields' => array(
					array( 'key' => 'hero_eyebrow',  'label' => 'Hero Eyebrow',             'type' => 'text',     'placeholder' => "We're Here To Help" ),
					array( 'key' => 'hero_title',    'label' => 'Hero Heading (H1)',        'type' => 'text',     'placeholder' => 'Get in Touch With Our Team' ),
					array( 'key' => 'hero_subtitle', 'label' => 'Hero Subtitle',            'type' => 'textarea', 'rows' => 2 ),
					array( 'key' => 'form_heading',  'label' => 'Contact Form Heading',     'type' => 'text',     'placeholder' => 'Send Us a Message' ),
					array( 'key' => 'form_subtitle', 'label' => 'Contact Form Description', 'type' => 'textarea', 'rows' => 2 ),
					array( 'key' => 'map_eyebrow',   'label' => 'Map Section Eyebrow',      'type' => 'text',     'placeholder' => 'Find Us' ),
					array( 'key' => 'map_heading',   'label' => 'Map Section Heading',      'type' => 'text',     'placeholder' => 'Visit Our Location' ),
				),
			),
			'faqs' => array(
				'label'  => 'Custom FAQs',
				'fields' => array(
					array( 'key' => 'faq_eyebrow',  'label' => 'FAQ Eyebrow',   'type' => 'text', 'placeholder' => 'Quick Answers' ),
					array( 'key' => 'faq_heading',  'label' => 'FAQ Heading',   'type' => 'text', 'placeholder' => 'Admissions & Support FAQs' ),
					array( 'key' => 'faq_subtitle', 'label' => 'FAQ Subtitle',  'type' => 'text' ),
					array( 'key' => 'faq1_q',       'label' => 'FAQ 1 Question','type' => 'text' ),
					array( 'key' => 'faq1_a',       'label' => 'FAQ 1 Answer',  'type' => 'textarea', 'rows' => 2 ),
					array( 'key' => 'faq2_q',       'label' => 'FAQ 2 Question','type' => 'text' ),
					array( 'key' => 'faq2_a',       'label' => 'FAQ 2 Answer',  'type' => 'textarea', 'rows' => 2 ),
					array( 'key' => 'faq3_q',       'label' => 'FAQ 3 Question','type' => 'text' ),
					array( 'key' => 'faq3_a',       'label' => 'FAQ 3 Answer',  'type' => 'textarea', 'rows' => 2 ),
					array( 'key' => 'faq4_q',       'label' => 'FAQ 4 Question','type' => 'text' ),
					array( 'key' => 'faq4_a',       'label' => 'FAQ 4 Answer',  'type' => 'textarea', 'rows' => 2 ),
				),
			),
		);
	}

	return array();
}

/**
 * Enqueue WP Media Library scripts on the Page edit screen so Image fields work seamlessly.
 */
add_action( 'admin_enqueue_scripts', function ( $hook ) {
	if ( ! in_array( $hook, array( 'post.php', 'post-new.php' ), true ) ) {
		return;
	}
	$screen = get_current_screen();
	if ( $screen && 'page' === $screen->post_type ) {
		wp_enqueue_media();
	}
} );

/**
 * Register the Per-Page Section Builder metabox on Home, About Us, and Contact Us pages.
 */
add_action( 'add_meta_boxes', function () {
	global $post;
	if ( ! $post || 'page' !== $post->post_type ) {
		return;
	}
	$builder_type = edupro_get_page_builder_type( $post->ID );
	if ( '' === $builder_type ) {
		return;
	}

	$titles = array(
		'home'    => __( 'Home Page Sections Builder (Toggle, Edit Copy, Images & Design)', 'edupro' ),
		'about'   => __( 'About Us Page Sections Builder (Toggle, Edit Copy, KPIs & Images)', 'edupro' ),
		'contact' => __( 'Contact Us Page Sections Builder (Toggle, Edit Copy, Map & FAQs)', 'edupro' ),
	);

	add_meta_box(
		'edupro_page_sections_builder',
		$titles[ $builder_type ],
		'edupro_render_page_builder_metabox',
		'page',
		'normal',
		'high',
		array( 'builder_type' => $builder_type )
	);
} );

/**
 * Render the tabbed Per-Page Section Builder metabox.
 *
 * @param WP_Post $post Current page post object.
 * @param array   $box  Metabox callback args.
 */
function edupro_render_page_builder_metabox( $post, $box ) {
	$type   = isset( $box['args']['builder_type'] ) ? $box['args']['builder_type'] : edupro_get_page_builder_type( $post->ID );
	$schema = edupro_get_page_builder_schema( $type );
	if ( empty( $schema ) ) {
		return;
	}

	wp_nonce_field( 'edupro_save_page_sections', 'edupro_page_sections_nonce' );
	$saved         = edupro_get_page_sections( $post->ID );
	$settings_link = admin_url( 'admin.php?page=edupro-site-settings' );
	?>
	<style>
		.ep-pb { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; margin: -6px -12px -12px; }
		.ep-pb__head { display:flex; align-items:center; justify-content:space-between; flex-wrap:wrap; gap:10px; padding:12px 16px; background:#0f172a; color:#fff; }
		.ep-pb__head p { margin:0; font-size:12.5px; color:rgba(255,255,255,.82); }
		.ep-pb__head a { color:#fda4af; font-weight:600; text-decoration:underline; }
		.ep-pb__tabs { display:flex; flex-wrap:wrap; gap:4px; padding:10px 14px 0; background:#f8fafc; border-bottom:1px solid #e2e8f0; }
		.ep-pb__tab { padding:9px 14px; border:1px solid transparent; border-bottom:none; border-radius:8px 8px 0 0; background:transparent; color:#475569; font-size:12.5px; font-weight:600; cursor:pointer; margin-bottom:-1px; }
		.ep-pb__tab:hover { color:#0f172a; background:#f1f5f9; }
		.ep-pb__tab.is-active { background:#fff; color:#be123c; border-color:#e2e8f0; border-bottom-color:#fff; }
		.ep-pb__panel { display:none; padding:18px 16px; background:#fff; }
		.ep-pb__panel.is-active { display:block; }
		.ep-pb__grid { display:grid; grid-template-columns:repeat(2, minmax(0, 1fr)); gap:14px 18px; }
		.ep-pb__field { display:flex; flex-direction:column; gap:5px; }
		.ep-pb__field--full { grid-column:1 / -1; }
		.ep-pb__field label { font-size:12.5px; font-weight:600; color:#1e293b; }
		.ep-pb__field input[type="text"],
		.ep-pb__field input[type="url"],
		.ep-pb__field select,
		.ep-pb__field textarea { width:100%; max-width:100%; padding:7px 10px; border:1px solid #cbd5e1; border-radius:6px; font-size:13px; background:#fff; }
		.ep-pb__field input:focus, .ep-pb__field select:focus, .ep-pb__field textarea:focus { border-color:#be123c; outline:none; box-shadow:0 0 0 2px rgba(190,18,60,.12); }
		.ep-pb__hint { margin:0; font-size:11.5px; color:#64748b; }
		.ep-pb__toggle { display:flex; align-items:center; justify-content:space-between; gap:12px; padding:10px 14px; border:1px solid #e2e8f0; border-radius:8px; background:#f8fafc; }
		.ep-pb__toggle span { font-size:13px; font-weight:600; color:#0f172a; }
		.ep-pb__switch { position:relative; display:inline-block; width:42px; height:24px; flex-shrink:0; }
		.ep-pb__switch input { opacity:0; width:0; height:0; }
		.ep-pb__slider { position:absolute; inset:0; background:#cbd5e1; border-radius:999px; cursor:pointer; transition:.2s; }
		.ep-pb__slider::before { content:""; position:absolute; width:18px; height:18px; left:3px; bottom:3px; background:#fff; border-radius:50%; transition:.2s; box-shadow:0 1px 3px rgba(0,0,0,.22); }
		.ep-pb__switch input:checked + .ep-pb__slider { background:#be123c; }
		.ep-pb__switch input:checked + .ep-pb__slider::before { transform:translateX(18px); }
		.ep-pb__img-row { display:flex; gap:8px; align-items:center; }
		.ep-pb__img-preview { margin-top:6px; max-height:74px; border-radius:6px; border:1px solid #e2e8f0; background:#f8fafc; padding:3px; display:inline-block; }
		@media (max-width:782px) { .ep-pb__grid { grid-template-columns:1fr; } }
	</style>

	<div class="ep-pb" id="edupro-page-builder">
		<div class="ep-pb__head">
			<p>
				<strong><?php esc_html_e( 'Leave any text or image field blank to inherit defaults cleanly.', 'edupro' ); ?></strong>
				<?php if ( 'contact' === $type ) : ?>
					<?php esc_html_e( 'Phone, WhatsApp, Email, Addresses & Map pull dynamically from', 'edupro' ); ?>
					<a href="<?php echo esc_url( $settings_link ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Website Settings', 'edupro' ); ?></a>.
				<?php else : ?>
					<?php esc_html_e( 'Global brand logo, phone, WhatsApp & colors live in', 'edupro' ); ?>
					<a href="<?php echo esc_url( $settings_link ); ?>" target="_blank" rel="noopener noreferrer"><?php esc_html_e( 'Website Settings', 'edupro' ); ?></a>.
				<?php endif; ?>
			</p>
			<input type="hidden" name="edupro_pb_type" value="<?php echo esc_attr( $type ); ?>">
		</div>

		<div class="ep-pb__tabs" role="tablist">
			<?php $t_idx = 0; foreach ( $schema as $tab_id => $tab_cfg ) : ?>
				<button type="button" class="ep-pb__tab<?php echo 0 === $t_idx ? ' is-active' : ''; ?>" data-ep-pb-tab="<?php echo esc_attr( $tab_id ); ?>">
					<?php echo esc_html( $tab_cfg['label'] ); ?>
				</button>
			<?php $t_idx++; endforeach; ?>
		</div>

		<?php $p_idx = 0; foreach ( $schema as $tab_id => $tab_cfg ) : ?>
			<div class="ep-pb__panel<?php echo 0 === $p_idx ? ' is-active' : ''; ?>" data-ep-pb-panel="<?php echo esc_attr( $tab_id ); ?>">
				<div class="ep-pb__grid">
					<?php foreach ( $tab_cfg['fields'] as $field ) :
						$key   = $field['key'];
						$ftype = $field['type'];
						$val   = array_key_exists( $key, $saved ) ? $saved[ $key ] : ( isset( $field['default'] ) ? $field['default'] : '' );
						$full  = in_array( $ftype, array( 'textarea', 'image' ), true ) ? ' ep-pb__field--full' : '';
						$name  = 'edupro_pb[' . $key . ']';
						$id    = 'ep_pb_' . $key;
						?>
						<?php if ( 'toggle' === $ftype ) : ?>
							<div class="ep-pb__toggle">
								<span><?php echo esc_html( $field['label'] ); ?></span>
								<label class="ep-pb__switch" for="<?php echo esc_attr( $id ); ?>">
									<input type="hidden" name="<?php echo esc_attr( $name ); ?>" value="0">
									<input type="checkbox" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" value="1" <?php checked( '1', (string) $val ); ?>>
									<span class="ep-pb__slider"></span>
								</label>
							</div>
						<?php else : ?>
							<div class="ep-pb__field<?php echo esc_attr( $full ); ?>">
								<label for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $field['label'] ); ?></label>
								<?php if ( 'textarea' === $ftype ) : ?>
									<textarea id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" rows="<?php echo isset( $field['rows'] ) ? absint( $field['rows'] ) : 3; ?>" placeholder="<?php echo isset( $field['placeholder'] ) ? esc_attr( $field['placeholder'] ) : ''; ?>"><?php echo esc_textarea( (string) $val ); ?></textarea>
								<?php elseif ( 'select' === $ftype ) : ?>
									<select id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>">
										<?php foreach ( $field['options'] as $opt_v => $opt_l ) : ?>
											<option value="<?php echo esc_attr( $opt_v ); ?>" <?php selected( (string) $val, (string) $opt_v ); ?>><?php echo esc_html( $opt_l ); ?></option>
										<?php endforeach; ?>
									</select>
								<?php elseif ( 'image' === $ftype ) : ?>
									<div class="ep-pb__img-row">
										<input type="url" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( (string) $val ); ?>" placeholder="https://…">
										<button type="button" class="button ep-pb-media-btn" data-target="#<?php echo esc_attr( $id ); ?>"><?php esc_html_e( 'Select Image', 'edupro' ); ?></button>
										<button type="button" class="button ep-pb-media-clear" data-target="#<?php echo esc_attr( $id ); ?>"><?php esc_html_e( 'Clear', 'edupro' ); ?></button>
									</div>
									<?php if ( '' !== (string) $val ) : ?>
										<div><img class="ep-pb__img-preview" src="<?php echo esc_url( (string) $val ); ?>" alt=""></div>
									<?php else : ?>
										<div><img class="ep-pb__img-preview" src="" alt="" style="display:none;"></div>
									<?php endif; ?>
								<?php else : ?>
									<input type="<?php echo 'url' === $ftype ? 'url' : 'text'; ?>" id="<?php echo esc_attr( $id ); ?>" name="<?php echo esc_attr( $name ); ?>" value="<?php echo esc_attr( (string) $val ); ?>" placeholder="<?php echo isset( $field['placeholder'] ) ? esc_attr( $field['placeholder'] ) : ''; ?>">
								<?php endif; ?>
								<?php if ( ! empty( $field['hint'] ) ) : ?>
									<p class="ep-pb__hint"><?php echo esc_html( $field['hint'] ); ?></p>
								<?php endif; ?>
							</div>
						<?php endif; ?>
					<?php endforeach; ?>
				</div>
			</div>
		<?php $p_idx++; endforeach; ?>
	</div>

	<script>
	(function(){
		var wrap = document.getElementById('edupro-page-builder');
		if (!wrap) return;

		wrap.querySelectorAll('[data-ep-pb-tab]').forEach(function(btn){
			btn.addEventListener('click', function(){
				var target = btn.getAttribute('data-ep-pb-tab');
				wrap.querySelectorAll('[data-ep-pb-tab]').forEach(function(b){ b.classList.toggle('is-active', b === btn); });
				wrap.querySelectorAll('[data-ep-pb-panel]').forEach(function(p){ p.classList.toggle('is-active', p.getAttribute('data-ep-pb-panel') === target); });
			});
		});

		wrap.querySelectorAll('.ep-pb-media-btn').forEach(function(btn){
			btn.addEventListener('click', function(e){
				e.preventDefault();
				if (typeof wp === 'undefined' || !wp.media) return;
				var input = document.querySelector(btn.getAttribute('data-target'));
				if (!input) return;
				var frame = wp.media({ title: 'Select Image', button: { text: 'Use Image' }, multiple: false, library: { type: 'image' } });
				frame.on('select', function(){
					var att = frame.state().get('selection').first().toJSON();
					input.value = att.url;
					var prev = input.closest('.ep-pb__field').querySelector('.ep-pb__img-preview');
					if (prev) { prev.src = att.url; prev.style.display = 'inline-block'; }
				});
				frame.open();
			});
		});

		wrap.querySelectorAll('.ep-pb-media-clear').forEach(function(btn){
			btn.addEventListener('click', function(){
				var input = document.querySelector(btn.getAttribute('data-target'));
				if (!input) return;
				input.value = '';
				var prev = input.closest('.ep-pb__field').querySelector('.ep-pb__img-preview');
				if (prev) { prev.src = ''; prev.style.display = 'none'; }
			});
		});
	})();
	</script>
	<?php
}

/**
 * Save Per-Page Section Builder fields securely on `save_post_page`.
 */
add_action( 'save_post_page', function ( $post_id ) {
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( wp_is_post_revision( $post_id ) || wp_is_post_autosave( $post_id ) ) {
		return;
	}
	if ( ! current_user_can( 'edit_page', $post_id ) ) {
		return;
	}
	if ( empty( $_POST['edupro_page_sections_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['edupro_page_sections_nonce'] ) ), 'edupro_save_page_sections' ) ) {
		return;
	}

	$type   = isset( $_POST['edupro_pb_type'] ) ? sanitize_key( wp_unslash( $_POST['edupro_pb_type'] ) ) : edupro_get_page_builder_type( $post_id );
	$schema = edupro_get_page_builder_schema( $type );
	if ( empty( $schema ) ) {
		return;
	}

	$raw   = isset( $_POST['edupro_pb'] ) && is_array( $_POST['edupro_pb'] ) ? wp_unslash( $_POST['edupro_pb'] ) : array();
	$clean = array();

	foreach ( $schema as $tab_cfg ) {
		foreach ( $tab_cfg['fields'] as $field ) {
			$key   = $field['key'];
			$ftype = $field['type'];
			$val   = isset( $raw[ $key ] ) ? $raw[ $key ] : '';

			if ( 'toggle' === $ftype ) {
				$clean[ $key ] = ( '1' === (string) $val ) ? '1' : '0';
			} elseif ( 'url' === $ftype || 'image' === $ftype ) {
				$clean[ $key ] = esc_url_raw( trim( (string) $val ) );
			} elseif ( 'textarea' === $ftype ) {
				$clean[ $key ] = sanitize_textarea_field( (string) $val );
			} elseif ( 'select' === $ftype ) {
				$str = sanitize_text_field( (string) $val );
				$clean[ $key ] = ( isset( $field['options'] ) && array_key_exists( $str, $field['options'] ) ) ? $str : '';
			} else {
				$clean[ $key ] = sanitize_text_field( (string) $val );
			}
		}
	}

	update_post_meta( $post_id, '_edupro_page_sections', $clean );
} );
