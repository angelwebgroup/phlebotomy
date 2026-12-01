<?php
/**
 * Maxis Clinic Booking Theme — Core Bootstrap & Helpers
 *
 * Ultra-lightweight, zero-LMS WordPress theme focused 90% on clinic date/time
 * booking, lead capture, multi-PayPal routing, and PPC ad conversions.
 *
 * @package MaxisClinic
 */

defined( 'ABSPATH' ) || exit;

define( 'MC_VERSION', '1.3.5' );
define( 'MC_DIR', get_template_directory() );
define( 'MC_URI', get_template_directory_uri() );

// Load modular theme components.
require_once MC_DIR . '/inc/booking-db.php';
require_once MC_DIR . '/inc/courses-cpt.php';
require_once MC_DIR . '/inc/notifications.php';
require_once MC_DIR . '/inc/content-seed.php';
require_once MC_DIR . '/inc/booking-ajax.php';
require_once MC_DIR . '/inc/admin-menu.php';

/**
 * Theme setup: clean WordPress features only.
 */
function mc_theme_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);

	register_nav_menus(
		array(
			'primary' => __( 'Primary Navigation', 'maxis-clinic' ),
			'footer'  => __( 'Footer Navigation', 'maxis-clinic' ),
		)
	);
}
add_action( 'after_setup_theme', 'mc_theme_setup' );

/**
 * Strip unnecessary WordPress front-end bloat for 98+ PPC PageSpeed.
 */
function mc_optimize_wp_head() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'wp_head', 'wp_generator' );
	remove_action( 'wp_head', 'rsd_link' );
	remove_action( 'wp_head', 'wlwmanifest_link' );
	remove_action( 'wp_head', 'wp_shortlink_wp_head' );
}
add_action( 'init', 'mc_optimize_wp_head' );

/**
 * Enqueue lightweight front-end styles and vanilla JS (zero jQuery on frontend).
 */
function mc_enqueue_assets() {
	// Clean clinical sans-serif font with display=swap.
	wp_enqueue_style(
		'mc-fonts',
		'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'mc-main',
		MC_URI . '/assets/css/main.css',
		array( 'mc-fonts' ),
		MC_VERSION
	);

	wp_enqueue_script(
		'mc-booking',
		MC_URI . '/assets/js/booking.js',
		array(),
		MC_VERSION,
		true
	);

	$settings      = mc_get_settings();
	$paypal_links  = mc_get_paypal_links( true );
	$courses       = mc_get_courses_list();
	$thank_you_url = mc_get_thank_you_url();

	// Current month with first available date for instant calendar render.
	$today        = current_time( 'Y-m-d' );
	$initial_ym   = mc_get_first_available_month();
	$initial_data = mc_get_month_availability_payload( $initial_ym );

	wp_localize_script(
		'mc-booking',
		'MCBookingConfig',
		array(
			'ajaxUrl'         => admin_url( 'admin-ajax.php' ),
			'nonce'           => wp_create_nonce( 'mc_booking_nonce' ),
			'today'           => $today,
			'initialMonth'    => $initial_ym,
			'initialCalendar' => $initial_data,
			'courses'         => $courses,
			'paypalLinks'     => $paypal_links,
			'thankYouUrl'     => $thank_you_url,
			'redirectMode'    => $settings['post_submit_action'] ?? 'thank_you',
			'adsConversionId' => $settings['google_ads_id'] ?? '',
			'adsLabel'        => $settings['google_ads_label'] ?? '',
			'metaPixelId'     => $settings['meta_pixel_id'] ?? '',
			'clinicPhone'     => $settings['phone_primary'] ?? '0203 004 9772',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'mc_enqueue_assets' );

/**
 * Enqueue WP Admin styles and scripts only on Clinic Bookings pages.
 *
 * @param string $hook Current admin page hook.
 */
function mc_enqueue_admin_assets( $hook ) {
	if ( false === strpos( (string) $hook, 'mc-' ) && 'post.php' !== $hook && 'post-new.php' !== $hook ) {
		return;
	}

	wp_enqueue_style(
		'mc-admin',
		MC_URI . '/assets/css/admin.css',
		array(),
		MC_VERSION
	);

	if ( false !== strpos( (string) $hook, 'mc-' ) ) {
		if ( false !== strpos( (string) $hook, 'mc-gallery' ) ) {
			wp_enqueue_media();
		}

		wp_enqueue_script(
			'mc-admin-schedule',
			MC_URI . '/assets/js/admin-schedule.js',
			array(),
			MC_VERSION,
			true
		);

		wp_localize_script(
			'mc-admin-schedule',
			'MCAdminConfig',
			array(
				'ajaxUrl' => admin_url( 'admin-ajax.php' ),
				'nonce'   => wp_create_nonce( 'mc_admin_nonce' ),
				'courses' => mc_get_courses_list(),
				'today'   => current_time( 'Y-m-d' ),
			)
		);
	}
}
add_action( 'admin_enqueue_scripts', 'mc_enqueue_admin_assets' );

/**
 * Retrieve clinic & PPC settings with clean Maxis Healthcare defaults.
 *
 * @return array<string, mixed>
 */
function mc_get_settings() {
	$defaults = array(
		'clinic_name'        => 'Maxis Healthcare',
		'clinic_tagline'     => 'Phlebotomy Training Specialists — London (Est. 2005)',
		'logo_url'           => file_exists( MC_DIR . '/assets/images/maxis-logo.png' ) ? MC_URI . '/assets/images/maxis-logo.png' : '',
		'phone_primary'      => '0203 004 9772',
		'phone_secondary'    => '0208 426 4506',
		'mobile_phone'       => '07540 801 772',
		'whatsapp_number'    => '447540801772',
		'whatsapp_message'   => 'Hi Maxis Healthcare, I would like to book a Phlebotomy training slot.',
		'email_clinic'       => 'info@phlebotomy.org.uk',
		'admin_notify_email' => get_option( 'admin_email', 'info@phlebotomy.org.uk' ),
		'address_line'       => '59A Greenford Avenue, London W7 1LL',
		'stations_note'      => '3–5 mins walk from Hanwell Station (Elizabeth Line) & West Ealing',
		'tfl_url'            => 'https://tfl.gov.uk/plan-a-journey/',
		'map_embed_src'      => 'https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d2482.943693342194!2d-0.25609400000000004!3d51.514249!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x48760d890c531bd9%3A0xe3820eabc830d958!2sNHS%20Accepted%20Phlebotomy%20Courses%20%26%20Phlebotomy%20Training%20-%20Maxis%20Healthcare!5e0!3m2!1sen!2sus!4v1795183557388!5m2!1sen!2sus',
		'announcement_text'      => 'NHS-Accepted In-Clinic Phlebotomy Training in London (W7 1LL) • 2026–2027 Slots Open • 99.6% Pass Rate',
		'ukrlp_number'           => 'UKRLP Reg. 10029319',
		'footer_accred_note'     => 'UKRLP Reg. 10029319 · Skills for Health NOS Aligned',
		'pass_rate'              => '99.6%',
		'float_phone_enabled'    => '1',
		'float_whatsapp_enabled' => '1',
		'guarantee_title'    => '100% Iron-Clad Satisfaction Guarantee',
		'guarantee_text'     => 'If by 12:00 PM noon on Day 1 you are disappointed for any reason, we refund your course fee in full PLUS £25 towards your documented travel expenses.',
		'facebook_url'       => 'https://www.facebook.com/maxishealthcaree/',
		'twitter_url'        => 'https://x.com/maxishealthcare',
		'youtube_url'        => 'https://www.youtube.com/channel/UCpBO6aCf7hSxM5E3vt84HQA/videos',
		// PPC & Analytics.
		'gtm_id'             => '',
		'ga4_id'             => '',
		'google_ads_id'      => '',
		'google_ads_label'   => '',
		'meta_pixel_id'      => '',
		'post_submit_action' => 'thank_you', // 'thank_you' or 'inline'.
		'auto_paypal_delay'  => '0',         // '0' = manual button click, or seconds e.g. '5'.
	);

	$saved = get_option( 'mc_clinic_settings', array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}

	return wp_parse_args( $saved, $defaults );
}

/**
 * Retrieve all configured PayPal payment links.
 *
 * @param bool $active_only Whether to filter to active links only.
 * @return array<int, array<string, mixed>>
 */
function mc_get_paypal_links( $active_only = false ) {
	$links = get_option( 'mc_paypal_links', null );
	if ( null === $links || ! is_array( $links ) ) {
		$links = mc_get_default_paypal_links();
	}

	if ( $active_only ) {
		$links = array_values(
			array_filter(
				$links,
				static function ( $item ) {
					return ! empty( $item['active'] );
				}
			)
		);
	}

	return $links;
}

/**
 * Find the best matching PayPal link for a given course ID or explicit link ID.
 *
 * @param int    $course_id Course post ID.
 * @param string $link_id   Optional explicit PayPal link ID selected by user.
 * @return array<string, mixed>|null
 */
function mc_resolve_paypal_link( $course_id = 0, $link_id = '' ) {
	$links = mc_get_paypal_links( true );

	// 1. Exact PayPal link chosen in booking form.
	if ( '' !== $link_id ) {
		foreach ( $links as $link ) {
			if ( (string) ( $link['id'] ?? '' ) === (string) $link_id && ! empty( $link['url'] ) ) {
				return $link;
			}
		}
	}

	// 2. Course-level direct PayPal URL override.
	if ( $course_id > 0 ) {
		$course_paypal = trim( (string) get_post_meta( $course_id, '_mc_paypal_url', true ) );
		if ( '' !== $course_paypal ) {
			$price = get_post_meta( $course_id, '_mc_price', true );
			return array(
				'id'        => 'course_' . $course_id,
				'label'     => get_the_title( $course_id ) . ( $price ? ' (£' . number_format( (float) $price, 2 ) . ')' : '' ),
				'amount'    => $price,
				'url'       => $course_paypal,
				'course_id' => $course_id,
			);
		}
	}

	// 3. Primary link matching course_id in PayPal Links Manager.
	if ( $course_id > 0 ) {
		foreach ( $links as $link ) {
			if ( (int) ( $link['course_id'] ?? 0 ) === (int) $course_id && ! empty( $link['is_primary'] ) && ! empty( $link['url'] ) ) {
				return $link;
			}
		}
		foreach ( $links as $link ) {
			if ( (int) ( $link['course_id'] ?? 0 ) === (int) $course_id && ! empty( $link['url'] ) ) {
				return $link;
			}
		}
	}

	// 4. First active general link fallback.
	foreach ( $links as $link ) {
		if ( ! empty( $link['url'] ) ) {
			return $link;
		}
	}

	return null;
}

/**
 * Helper: Get structured list of published courses for frontend & admin dropdowns.
 *
 * @return array<int, array<string, mixed>>
 */
function mc_get_courses_list() {
	$posts = get_posts(
		array(
			'post_type'      => 'mc_course',
			'post_status'    => 'publish',
			'posts_per_page' => 50,
			'orderby'        => 'menu_order date',
			'order'          => 'ASC',
		)
	);

	$list = array();
	foreach ( $posts as $post ) {
		$price       = (float) get_post_meta( $post->ID, '_mc_price', true );
		$short_title = get_post_meta( $post->ID, '_mc_short_title', true ) ?: $post->post_title;
		$badge       = get_post_meta( $post->ID, '_mc_badge', true );
		$duration    = get_post_meta( $post->ID, '_mc_duration', true ) ?: '1 Full Day + Live Bloods';
		$location    = get_post_meta( $post->ID, '_mc_location', true ) ?: 'London (W7 1LL)';
		$paypal_url  = get_post_meta( $post->ID, '_mc_paypal_url', true );

		$list[] = array(
			'id'          => (int) $post->ID,
			'slug'        => $post->post_name,
			'title'       => $post->post_title,
			'short_title' => $short_title,
			'badge'       => $badge,
			'price'       => $price,
			'price_fmt'   => '£' . number_format( $price, 0 ),
			'duration'    => $duration,
			'location'    => $location,
			'paypal_url'  => $paypal_url,
			'permalink'   => get_permalink( $post->ID ),
			'excerpt'     => has_excerpt( $post->ID ) ? get_the_excerpt( $post->ID ) : wp_trim_words( wp_strip_all_tags( $post->post_content ), 24 ),
		);
	}

	return $list;
}

/**
 * Helper: Get Thank-You page URL for PPC conversion tracking.
 *
 * @return string
 */
function mc_get_thank_you_url() {
	$page = get_page_by_path( 'booking-confirmed' );
	if ( $page && 'publish' === $page->post_status ) {
		return get_permalink( $page->ID );
	}
	return home_url( '/booking-confirmed/' );
}

/**
 * Helper: Get page URL by slug with fallback.
 *
 * @param string $slug Page slug.
 * @return string
 */
function mc_get_page_url( $slug ) {
	$page = get_page_by_path( $slug );
	if ( $page && 'publish' === $page->post_status ) {
		return get_permalink( $page->ID );
	}
	return home_url( '/' . trim( $slug, '/' ) . '/' );
}

/**
 * Output Google Tag Manager / GA4 / Google Ads / Meta Pixel scripts in <head>.
 */
function mc_output_ppc_head_scripts() {
	$s = mc_get_settings();

	if ( ! empty( $s['gtm_id'] ) ) {
		$gtm = esc_js( trim( $s['gtm_id'] ) );
		echo "<script>(function(w,d,s,l,i){w[l]=w[l]||[];w[l].push({'gtm.start':new Date().getTime(),event:'gtm.js'});var f=d.getElementsByTagName(s)[0],j=d.createElement(s),dl=l!='dataLayer'?'&l='+l:'';j.async=true;j.src='https://www.googletagmanager.com/gtm.js?id='+i+dl;f.parentNode.insertBefore(j,f);})(window,document,'script','dataLayer','{$gtm}');</script>\n";
	}

	$primary_gtag = ! empty( $s['ga4_id'] ) ? trim( $s['ga4_id'] ) : trim( (string) ( $s['google_ads_id'] ?? '' ) );
	if ( '' !== $primary_gtag ) {
		echo '<script async src="https://www.googletagmanager.com/gtag/js?id=' . esc_attr( $primary_gtag ) . '"></script>' . "\n";
		echo "<script>window.dataLayer=window.dataLayer||[];function gtag(){dataLayer.push(arguments);}gtag('js',new Date());";
		if ( ! empty( $s['ga4_id'] ) ) {
			echo "gtag('config','" . esc_js( trim( $s['ga4_id'] ) ) . "');";
		}
		if ( ! empty( $s['google_ads_id'] ) ) {
			echo "gtag('config','" . esc_js( trim( $s['google_ads_id'] ) ) . "');";
		}
		echo "</script>\n";
	}

	if ( ! empty( $s['meta_pixel_id'] ) ) {
		$px = esc_js( trim( $s['meta_pixel_id'] ) );
		echo "<script>!function(f,b,e,v,n,t,s){if(f.fbq)return;n=f.fbq=function(){n.callMethod?n.callMethod.apply(n,arguments):n.queue.push(arguments)};if(!f._fbq)f._fbq=n;n.push=n;n.loaded=!0;n.version='2.0';n.queue=[];t=b.createElement(e);t.async=!0;t.src=v;s=b.getElementsByTagName(e)[0];s.parentNode.insertBefore(t,s)}(window,document,'script','https://connect.facebook.net/en_US/fbevents.js');fbq('init','{$px}');fbq('track','PageView');</script>\n";
	}
}
add_action( 'wp_head', 'mc_output_ppc_head_scripts', 5 );

/**
 * Shortcode: [maxis_booking_form course="0" context="shortcode" title="..."]
 * Allows embedding the single global booking form on any WordPress page.
 *
 * @param array<string, mixed> $atts Shortcode attributes.
 * @return string
 */
function mc_booking_form_shortcode( $atts ) {
	$atts = shortcode_atts(
		array(
			'course'  => 0,
			'context' => 'page_embed',
			'title'   => 'Book Your Clinic Training Slot',
			'compact' => '0',
		),
		$atts,
		'maxis_booking_form'
	);

	ob_start();
	get_template_part(
		'template-parts/booking-form',
		null,
		array(
			'course_id' => absint( $atts['course'] ),
			'context'   => sanitize_key( $atts['context'] ),
			'title'     => sanitize_text_field( $atts['title'] ),
			'compact'   => '1' === (string) $atts['compact'],
		)
	);
	return (string) ob_get_clean();
}
add_shortcode( 'maxis_booking_form', 'mc_booking_form_shortcode' );

/**
 * Check whether current page uses the distraction-free PPC Landing Page template.
 *
 * @return bool
 */
function mc_is_ppc_landing() {
	return is_page_template( 'templates/template-ppc-landing.php' );
}

/**
 * Retrieve dashboard-managed Phlebotomy Clinic Gallery images.
 *
 * @return array<int, array<string, mixed>>
 */
function mc_get_gallery_images() {
	$saved = get_option( 'mc_gallery_images', array() );
	if ( ! is_array( $saved ) ) {
		return array();
	}

	$items = array();
	foreach ( $saved as $row ) {
		$att_id  = absint( $row['id'] ?? 0 );
		$caption = sanitize_text_field( (string) ( $row['caption'] ?? '' ) );
		$full    = '';
		$thumb   = '';

		if ( $att_id > 0 ) {
			$full  = (string) wp_get_attachment_image_url( $att_id, 'full' );
			$thumb = (string) wp_get_attachment_image_url( $att_id, 'medium_large' ) ?: $full;
			if ( '' === $caption ) {
				$caption = (string) wp_get_attachment_caption( $att_id );
			}
		} elseif ( ! empty( $row['url'] ) ) {
			$full  = esc_url_raw( (string) $row['url'] );
			$thumb = $full;
		}

		// Suppress raw numeric/camera filenames (e.g. "1", "IMG_4821") from cluttering gallery overlays.
		if ( preg_match( '/^(\d+|img[-_\s]?\d+|dsc[-_\s]?\d+|pxl[-_\s]?\d+|whatsapp.*)$/i', trim( $caption ) ) ) {
			$caption = '';
		}

		if ( '' !== $full ) {
			$items[] = array(
				'id'      => $att_id,
				'full'    => $full,
				'thumb'   => $thumb,
				'caption' => $caption,
			);
		}
	}

	return $items;
}

/**
 * Virtual fallback route for /images-gallery/ so it NEVER 404s even before
 * WordPress admin runs or if the page slug was deleted.
 *
 * @param string $template Resolved WP template path.
 * @return string
 */
function mc_gallery_virtual_fallback( $template ) {
	if ( ! is_404() ) {
		return $template;
	}
	$req_path = trim( (string) wp_parse_url( (string) ( $_SERVER['REQUEST_URI'] ?? '' ), PHP_URL_PATH ), '/' );
	$routes   = array(
		'images-gallery'        => '/templates/template-gallery.php',
		'gallery'               => '/templates/template-gallery.php',
		'book-your-clinic-slot' => '/templates/template-booking.php',
		'what-is-phlebotomy'    => '/templates/template-what-is-phlebotomy.php',
		'100-guarantee'         => '/templates/template-guarantee.php',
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
add_filter( 'template_include', 'mc_gallery_virtual_fallback', 99 );

/**
 * Shortcode: [maxis_gallery limit="0"] — Renders lightbox-enabled clinic gallery anywhere.
 *
 * @param array<string, mixed> $atts Shortcode attributes.
 * @return string
 */
function mc_gallery_shortcode( $atts ) {
	$atts   = shortcode_atts( array( 'limit' => 0 ), $atts, 'maxis_gallery' );
	$images = mc_get_gallery_images();
	$limit  = absint( $atts['limit'] );
	if ( $limit > 0 ) {
		$images = array_slice( $images, 0, $limit );
	}
	if ( empty( $images ) ) {
		return '';
	}
	ob_start();
	echo '<div class="mc-gallery-grid">';
	foreach ( $images as $idx => $img ) {
		echo '<button type="button" class="mc-gallery-item" data-lightbox-index="' . esc_attr( (string) $idx ) . '" data-lightbox-src="' . esc_url( $img['full'] ) . '" data-lightbox-caption="' . esc_attr( $img['caption'] ) . '">'
			. '<img src="' . esc_url( $img['thumb'] ) . '" alt="' . esc_attr( $img['caption'] ) . '" loading="lazy">'
			. '<span class="mc-gallery-zoom" aria-hidden="true">⤢</span>'
			. ( $img['caption'] ? '<span class="mc-gallery-cap">' . esc_html( $img['caption'] ) . '</span>' : '' )
			. '</button>';
	}
	echo '</div>';
	return (string) ob_get_clean();
}
add_shortcode( 'maxis_gallery', 'mc_gallery_shortcode' );

/**
 * Retrieve editable Top Bar rotating notification slides (managed under Clinic Bookings -> Top Bar Notices).
 *
 * @param bool $active_only Filter to active slides only.
 * @return array<int, array<string, mixed>>
 */
function mc_get_top_notifications( $active_only = false ) {
	$defaults = array(
		array(
			'badge'          => 'LONDON DATES OPEN',
			'badge_color'    => 'blue',
			'prefix'         => 'NHS-Accepted Phlebotomy Training + Live Bloods —',
			'highlight_text' => 'Medical £187 • Non-Medical £227',
			'highlight_url'  => home_url( '/#book-now' ),
			'suffix'         => '• 59A Greenford Ave, W7 1LL',
			'show_countdown' => 1,
			'active'         => 1,
		),
		array(
			'badge'          => '99.6% PASS RATE',
			'badge_color'    => 'green',
			'prefix'         => 'UKRLP Reg. 10029319 •',
			'highlight_text' => '100% Iron-Clad Satisfaction Guarantee',
			'highlight_url'  => home_url( '/#guarantee' ),
			'suffix'         => 'Full Refund + £25 Travel • Call 0203 004 9772',
			'show_countdown' => 0,
			'active'         => 1,
		),
	);

	$saved = get_option( 'mc_top_notifications', null );
	$list  = ( null !== $saved && is_array( $saved ) ) ? $saved : $defaults;

	if ( $active_only ) {
		$list = array_values(
			array_filter(
				$list,
				static function ( $item ) {
					return ! empty( $item['active'] );
				}
			)
		);
	}

	return $list;
}

/**
 * Extract a clean 11-character YouTube video ID from any YouTube URL or raw ID.
 * Supports youtube.com/watch?v=, youtu.be/, youtube.com/shorts/, youtube.com/embed/.
 *
 * @param string $input Full URL or video ID.
 * @return string
 */
function mc_extract_youtube_id( $input ) {
	$input = trim( (string) $input );
	if ( '' === $input ) {
		return '';
	}
	if ( preg_match( '/^[a-zA-Z0-9_-]{11}$/', $input ) ) {
		return $input;
	}
	if ( preg_match( '/(?:youtube\.com\/(?:watch\?(?:.*&)?v=|embed\/|shorts\/)|youtu\.be\/)([a-zA-Z0-9_-]{11})/', $input, $m ) ) {
		return $m[1];
	}
	return '';
}

/**
 * Default client YouTube videos (fallback before admin edits).
 *
 * @return array<string, mixed>
 */
function mc_get_default_clinic_videos() {
	return array(
		'featured'     => array(
			'id'    => '74Z9CN90LTM',
			'url'   => 'https://youtu.be/74Z9CN90LTM',
			'title' => 'Maxis Healthcare — In-Clinic Phlebotomy Training & NHS Live Bloods',
		),
		'testimonials' => array(
			array( 'id' => '_XHRNhtFCQk', 'url' => 'https://www.youtube.com/watch?v=_XHRNhtFCQk', 'title' => 'David — Nurse at Royal London Hospital', 'subtitle' => '1-Day Intensive Phlebotomy Graduate', 'active' => 1 ),
			array( 'id' => 'c-Iq5fTrh-Y', 'url' => 'https://www.youtube.com/watch?v=c-Iq5fTrh-Y', 'title' => 'Alec — Maxis Phlebotomy Graduate', 'subtitle' => 'Hands-On Clinic & Live Bloods Experience', 'active' => 1 ),
			array( 'id' => '9v48IeRr7ss', 'url' => 'https://www.youtube.com/watch?v=9v48IeRr7ss', 'title' => 'Parminder — Practising Nurse Graduate', 'subtitle' => 'NHS Trainer Guidance & Dry Lab Review', 'active' => 1 ),
			array( 'id' => '7dAsNsbU_e4', 'url' => 'https://www.youtube.com/watch?v=7dAsNsbU_e4', 'title' => 'Dona & Devi — Phlebotomy Graduates', 'subtitle' => 'West London Practical Session Feedback', 'active' => 1 ),
			array( 'id' => 'QWtXU1hM_XA', 'url' => 'https://www.youtube.com/watch?v=QWtXU1hM_XA', 'title' => 'Gina — Maxis Healthcare Graduate', 'subtitle' => 'London W7 1LL Phlebotomy Course Story', 'active' => 1 ),
			array( 'id' => 'fdIuGkFCP40', 'url' => 'https://www.youtube.com/watch?v=fdIuGkFCP40', 'title' => 'Gwendolyn Anderson — Beginners Graduate', 'subtitle' => 'Zero Experience to Certified Phlebotomist', 'active' => 1 ),
		),
	);
}

/**
 * Retrieve Featured Video + Video Testimonials managed from WP Admin -> Clinic Bookings -> Testimonials.
 *
 * @param bool $active_only Filter video testimonials to active items only.
 * @return array<string, mixed>
 */
function mc_get_clinic_videos( $active_only = true ) {
	$defaults = mc_get_default_clinic_videos();

	$saved_feat = get_option( 'mc_featured_video', null );
	$featured   = ( is_array( $saved_feat ) && ! empty( $saved_feat['id'] ) ) ? $saved_feat : $defaults['featured'];

	$saved_list = get_option( 'mc_video_testimonials', null );
	$list       = ( null !== $saved_list && is_array( $saved_list ) ) ? $saved_list : $defaults['testimonials'];

	if ( $active_only ) {
		$list = array_values(
			array_filter(
				$list,
				static function ( $item ) {
					return ! empty( $item['id'] ) && ( ! isset( $item['active'] ) || ! empty( $item['active'] ) );
				}
			)
		);
	}

	return array(
		'featured'     => $featured,
		'testimonials' => $list,
	);
}
