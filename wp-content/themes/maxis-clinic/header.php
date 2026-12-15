<?php
/**
 * Header Template — Dark Rotating Top Notification Bar (NO Currency Switcher)
 * + Clean White Clinical Sticky Header (Distraction-Free on PPC Landing Pages)
 *
 * @package MaxisClinic
 */

defined( 'ABSPATH' ) || exit;

$s           = mc_get_settings();
$is_ppc      = mc_is_ppc_landing();
$courses_url = get_post_type_archive_link( 'mc_course' ) ?: home_url( '/courses/' );
$phone_href  = preg_replace( '/\s+/', '', (string) $s['phone_primary'] );
$wa_num      = preg_replace( '/\D+/', '', (string) $s['whatsapp_number'] );
$wa_url      = 'https://wa.me/' . $wa_num . '?text=' . rawurlencode( (string) $s['whatsapp_message'] );
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="theme-color" content="#0C8870">
	<?php wp_head(); ?>
</head>
<body <?php body_class( $is_ppc ? 'mc-ppc-mode' : '' ); ?>>
<?php wp_body_open(); ?>

<!-- Exact Approved Dark Rotating Top Notification Header (Managed under Notifications) -->
<?php
if ( function_exists( 'mc_render_notification_bar' ) ) {
	mc_render_notification_bar();
}
?>

<!-- Clean Sticky Clinical Navigation -->
<?php
$mc_brand        = function_exists( 'mc_get_site_branding' ) ? mc_get_site_branding() : array();
$mc_logo         = ! empty( $mc_brand['logo_url'] ) ? $mc_brand['logo_url'] : ( ! empty( $s['logo_url'] ) ? $s['logo_url'] : '' );
$mc_tel_lbl      = ! empty( $mc_brand['header_tel_label'] ) ? $mc_brand['header_tel_label'] : 'Have any queries Call Us Anytime';
$mc_hdr_cta_lbl  = ! empty( $mc_brand['header_cta_label'] ) ? $mc_brand['header_cta_label'] : 'Book Now →';
$mc_hdr_cta_url  = ! empty( $mc_brand['header_cta_url'] ) ? $mc_brand['header_cta_url'] : mc_get_page_url( 'book-your-clinic-slot' );
?>
<header class="mc-header">
	<div class="mc-container mc-header-inner">
		<a class="mc-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<?php if ( $mc_logo ) : ?>
				<img src="<?php echo esc_url( $mc_logo ); ?>" alt="<?php echo esc_attr( $s['clinic_name'] ); ?>" width="146" height="46">
			<?php else : ?>
				<strong style="font-size:20px;color:#064E40;"><?php echo esc_html( $s['clinic_name'] ); ?></strong>
			<?php endif; ?>
		</a>

		<?php if ( ! $is_ppc ) : ?>
			<nav class="mc-nav" aria-label="Primary Navigation">
				<?php
				$mc_menu_locs = get_nav_menu_locations();
				$mc_nav_items = ( ! empty( $mc_menu_locs['primary'] ) ) ? wp_get_nav_menu_items( $mc_menu_locs['primary'] ) : false;
				if ( is_array( $mc_nav_items ) && ! empty( $mc_nav_items ) ) :
					$mc_children = array();
					foreach ( $mc_nav_items as $item ) {
						$pid = (int) $item->menu_item_parent;
						if ( $pid > 0 ) {
							$mc_children[ $pid ][] = $item;
						}
					}
					$mc_cur_url = untrailingslashit( home_url( add_query_arg( array() ) ) );
					foreach ( $mc_nav_items as $item ) :
						if ( (int) $item->menu_item_parent !== 0 ) {
							continue;
						}
						$is_cur = ( untrailingslashit( $item->url ) === $mc_cur_url ) ? 'is-active' : '';
						if ( ! empty( $mc_children[ $item->ID ] ) ) :
							?>
							<div class="mc-nav-dropdown">
								<a href="<?php echo esc_url( $item->url ); ?>" class="mc-nav-dropdown-toggle <?php echo esc_attr( $is_cur ); ?>"><?php echo esc_html( $item->title ); ?> <span aria-hidden="true">&#9662;</span></a>
								<div class="mc-nav-dropdown-menu" role="menu" style="display:none;">
									<?php foreach ( $mc_children[ $item->ID ] as $sub ) : ?>
										<a href="<?php echo esc_url( $sub->url ); ?>"><?php echo esc_html( $sub->title ); ?></a>
									<?php endforeach; ?>
								</div>
							</div>
							<?php
						else :
							?>
							<a href="<?php echo esc_url( $item->url ); ?>" class="<?php echo esc_attr( $is_cur ); ?>"><?php echo esc_html( $item->title ); ?></a>
							<?php
						endif;
					endforeach;
				else :
					?>
					<a href="<?php echo esc_url( $courses_url ); ?>" class="<?php echo ( is_post_type_archive( 'mc_course' ) || is_singular( 'mc_course' ) ) ? 'is-active' : ''; ?>">Courses</a>
					<a href="<?php echo esc_url( mc_get_page_url( 'testimonials' ) ); ?>" class="<?php echo is_page( 'testimonials' ) ? 'is-active' : ''; ?>">Testimonials</a>
					<a href="<?php echo esc_url( mc_get_page_url( 'hundred-percent-guarantee' ) ); ?>" class="<?php echo is_page( 'hundred-percent-guarantee' ) ? 'is-active' : ''; ?>">100% Guarantee</a>
					<div class="mc-nav-dropdown">
						<a href="<?php echo esc_url( mc_get_page_url( 'phlebotomy-blog' ) ); ?>" class="mc-nav-dropdown-toggle <?php echo ( is_page( 'phlebotomy-blog' ) || is_singular( 'post' ) ) ? 'is-active' : ''; ?>">Blog <span aria-hidden="true">&#9662;</span></a>
						<div class="mc-nav-dropdown-menu" role="menu" style="display:none;">
							<a href="<?php echo esc_url( home_url( '/what-is-phlebotomy-guide/' ) ); ?>">What is Phlebotomy?</a>
							<a href="<?php echo esc_url( home_url( '/why-become-a-phlebotomist-guide/' ) ); ?>">Why become a Phlebotomist?</a>
							<a href="<?php echo esc_url( home_url( '/how-to-become-a-phlebotomist-uk/' ) ); ?>">How to become a Phlebotomist?</a>
							<a href="<?php echo esc_url( mc_get_page_url( 'hundred-percent-guarantee' ) ); ?>">100% Guarantee</a>
							<a href="<?php echo esc_url( mc_get_page_url( 'useful-resources' ) ); ?>">Useful Resources</a>
						</div>
					</div>
					<a href="<?php echo esc_url( mc_get_page_url( 'about-us' ) ); ?>" class="<?php echo is_page( 'about-us' ) ? 'is-active' : ''; ?>">About Us</a>
					<a href="<?php echo esc_url( mc_get_page_url( 'contact' ) ); ?>" class="<?php echo is_page( 'contact' ) ? 'is-active' : ''; ?>">Contact</a>
				<?php endif; ?>
			</nav>
		<?php endif; ?>

		<div class="mc-header-cta">
			<a class="mc-header-phone" href="tel:<?php echo esc_attr( $phone_href ); ?>" data-track-tel="1">
				<small><?php echo esc_html( $mc_tel_lbl ); ?></small>
				<span><?php echo esc_html( $s['phone_primary'] ); ?></span>
			</a>
			<?php if ( $is_ppc ) : ?>
				<a class="mc-ppc-mobile-tel" href="tel:<?php echo esc_attr( $phone_href ); ?>" data-track-tel="1" aria-label="Call <?php echo esc_attr( $s['phone_primary'] ); ?>">
					<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
					<span><?php echo esc_html( $s['phone_primary'] ); ?></span>
				</a>
				<a href="#ppc-schedule" class="mc-btn mc-btn-primary mc-btn-sm"><?php echo esc_html( $mc_hdr_cta_lbl ); ?></a>
			<?php else : ?>
				<a href="<?php echo esc_url( $mc_hdr_cta_url ); ?>" class="mc-btn mc-btn-primary mc-btn-sm mc-header-book-btn"><?php echo esc_html( $mc_hdr_cta_lbl ); ?></a>
				<button type="button" class="mc-mobile-toggle" id="mc-mobile-toggle" aria-label="Open Navigation Menu" aria-expanded="false" aria-controls="mc-mobile-menu">
					<span class="mc-burger" aria-hidden="true"><span></span><span></span><span></span></span>
				</button>
			<?php endif; ?>
		</div>
	</div>
</header>

<?php if ( ! $is_ppc ) : ?>
	<!-- Mobile Off-Canvas Side Drawer (90% Width with Dimmed Back-Content Backdrop) -->
	<div class="mc-mobile-backdrop" id="mc-mobile-backdrop" aria-hidden="true"></div>
	<aside class="mc-mobile-menu" id="mc-mobile-menu" role="dialog" aria-modal="true" aria-label="Mobile Navigation">
		<div class="mc-mobile-drawer-head">
			<a class="mc-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
				<?php if ( ! empty( $s['logo_url'] ) ) : ?>
					<img src="<?php echo esc_url( $s['logo_url'] ); ?>" alt="<?php echo esc_attr( $s['clinic_name'] ); ?>" width="128" height="40">
				<?php else : ?>
					<strong style="font-size:18px;color:#064E40;"><?php echo esc_html( $s['clinic_name'] ); ?></strong>
				<?php endif; ?>
			</a>
			<button type="button" class="mc-mobile-close" id="mc-mobile-close" aria-label="Close Navigation Menu">
				<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/></svg>
			</button>
		</div>

		<nav class="mc-mobile-menu-list" aria-label="Primary Mobile Links">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="<?php echo is_front_page() ? 'is-active' : ''; ?>">
				<span class="mc-mm-label">Home</span>
				<span class="mc-mm-arrow" aria-hidden="true">&rsaquo;</span>
			</a>
			<a href="<?php echo esc_url( $courses_url ); ?>" class="<?php echo ( is_post_type_archive( 'mc_course' ) || is_singular( 'mc_course' ) ) ? 'is-active' : ''; ?>">
				<span class="mc-mm-label">Clinic Courses</span>
				<span class="mc-mm-arrow" aria-hidden="true">&rsaquo;</span>
			</a>
			<a href="<?php echo esc_url( mc_get_page_url( 'testimonials' ) ); ?>" class="<?php echo is_page( 'testimonials' ) ? 'is-active' : ''; ?>">
				<span class="mc-mm-label">Testimonials</span>
				<span class="mc-mm-arrow" aria-hidden="true">&rsaquo;</span>
			</a>
			<a href="<?php echo esc_url( mc_get_page_url( 'hundred-percent-guarantee' ) ); ?>" class="<?php echo is_page( 'hundred-percent-guarantee' ) ? 'is-active' : ''; ?>">
				<span class="mc-mm-label">100% Satisfaction Guarantee</span>
				<span class="mc-mm-arrow" aria-hidden="true">&rsaquo;</span>
			</a>
			<a href="<?php echo esc_url( mc_get_page_url( 'fake-trainer' ) ); ?>" class="<?php echo is_page( 'fake-trainer' ) ? 'is-active' : ''; ?>">
				<span class="mc-mm-label">Fake Trainer Awareness <em class="mc-mm-badge mc-mm-badge-warn">Alert</em></span>
				<span class="mc-mm-arrow" aria-hidden="true">&rsaquo;</span>
			</a>
			<a href="<?php echo esc_url( mc_get_page_url( 'useful-resources' ) ); ?>" class="<?php echo is_page( 'useful-resources' ) ? 'is-active' : ''; ?>">
				<span class="mc-mm-label">Useful Resources</span>
				<span class="mc-mm-arrow" aria-hidden="true">&rsaquo;</span>
			</a>
			<a href="<?php echo esc_url( mc_get_page_url( 'phlebotomy-blog' ) ); ?>" class="<?php echo ( is_page( 'phlebotomy-blog' ) || is_singular( 'post' ) ) ? 'is-active' : ''; ?>">
				<span class="mc-mm-label">Phlebotomy Blog</span>
				<span class="mc-mm-arrow" aria-hidden="true">&rsaquo;</span>
			</a>
			<a href="<?php echo esc_url( home_url( '/what-is-phlebotomy-guide/' ) ); ?>">
				<span class="mc-mm-label">What is Phlebotomy?</span>
				<span class="mc-mm-arrow" aria-hidden="true">&rsaquo;</span>
			</a>
			<a href="<?php echo esc_url( home_url( '/why-become-a-phlebotomist-guide/' ) ); ?>">
				<span class="mc-mm-label">Why become a Phlebotomist?</span>
				<span class="mc-mm-arrow" aria-hidden="true">&rsaquo;</span>
			</a>
			<a href="<?php echo esc_url( home_url( '/how-to-become-a-phlebotomist-uk/' ) ); ?>">
				<span class="mc-mm-label">How to become a Phlebotomist?</span>
				<span class="mc-mm-arrow" aria-hidden="true">&rsaquo;</span>
			</a>
			<a href="<?php echo esc_url( mc_get_page_url( 'about-us' ) ); ?>" class="<?php echo is_page( 'about-us' ) ? 'is-active' : ''; ?>">
				<span class="mc-mm-label">About Us</span>
				<span class="mc-mm-arrow" aria-hidden="true">&rsaquo;</span>
			</a>
			<a href="<?php echo esc_url( mc_get_page_url( 'contact' ) ); ?>" class="<?php echo is_page( 'contact' ) ? 'is-active' : ''; ?>">
				<span class="mc-mm-label">Contact &amp; Directions</span>
				<span class="mc-mm-arrow" aria-hidden="true">&rsaquo;</span>
			</a>
		</nav>
	</aside>
<?php endif; ?>
<main>
