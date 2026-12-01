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
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="theme-color" content="#005EB8">
	<?php wp_head(); ?>
</head>
<body <?php body_class( $is_ppc ? 'mc-ppc-mode' : '' ); ?>>
<?php wp_body_open(); ?>

<?php if ( ! empty( $s['gtm_id'] ) ) : ?>
	<noscript><iframe src="https://www.googletagmanager.com/ns.html?id=<?php echo esc_attr( trim( $s['gtm_id'] ) ); ?>" height="0" width="0" style="display:none;visibility:hidden"></iframe></noscript>
<?php endif; ?>

<!-- Exact Approved Dark Rotating Top Notification Header (Managed under Notifications) -->
<?php
if ( function_exists( 'mc_render_notification_bar' ) ) {
	mc_render_notification_bar();
}
?>

<!-- Clean Sticky Clinical Navigation -->
<header class="mc-header">
	<div class="mc-container mc-header-inner">
		<a class="mc-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<?php if ( ! empty( $s['logo_url'] ) ) : ?>
				<img src="<?php echo esc_url( $s['logo_url'] ); ?>" alt="<?php echo esc_attr( $s['clinic_name'] ); ?>" width="146" height="46">
			<?php else : ?>
				<strong style="font-size:20px;color:#003087;"><?php echo esc_html( $s['clinic_name'] ); ?></strong>
			<?php endif; ?>
		</a>

		<?php if ( ! $is_ppc ) : ?>
			<nav class="mc-nav" aria-label="Primary Navigation">
				<a href="<?php echo esc_url( $courses_url ); ?>" class="<?php echo ( is_post_type_archive( 'mc_course' ) || is_singular( 'mc_course' ) ) ? 'is-active' : ''; ?>">Courses</a>
				<a href="<?php echo esc_url( mc_get_page_url( 'what-is-phlebotomy' ) ); ?>" class="<?php echo is_page( 'what-is-phlebotomy' ) ? 'is-active' : ''; ?>">What is Phlebotomy?</a>
				<a href="<?php echo esc_url( mc_get_page_url( 'images-gallery' ) ); ?>" class="<?php echo is_page( 'images-gallery' ) ? 'is-active' : ''; ?>">Gallery</a>
				<a href="<?php echo esc_url( mc_get_page_url( 'paypal-payments' ) ); ?>" class="<?php echo is_page( 'paypal-payments' ) ? 'is-active' : ''; ?>">PayPal Links</a>
				<a href="<?php echo esc_url( mc_get_page_url( 'about-clinic' ) ); ?>" class="<?php echo is_page( 'about-clinic' ) ? 'is-active' : ''; ?>">About</a>
				<a href="<?php echo esc_url( mc_get_page_url( 'contact' ) ); ?>" class="<?php echo is_page( 'contact' ) ? 'is-active' : ''; ?>">Contact</a>
			</nav>
		<?php endif; ?>

		<div class="mc-header-cta">
			<a class="mc-header-phone" href="tel:<?php echo esc_attr( $phone_href ); ?>">
				<small>London Clinic Directorate</small>
				<span><?php echo esc_html( $s['phone_primary'] ); ?></span>
			</a>
			<a href="<?php echo esc_url( mc_get_page_url( 'book-your-clinic-slot' ) ); ?>" class="mc-btn mc-btn-primary mc-btn-sm">
				Book Your Clinic Slot &rarr;
			</a>
			<?php if ( ! $is_ppc ) : ?>
				<button type="button" class="mc-mobile-toggle" id="mc-mobile-toggle" aria-label="Toggle Menu">☰</button>
			<?php endif; ?>
		</div>
	</div>

	<?php if ( ! $is_ppc ) : ?>
		<div class="mc-mobile-menu" id="mc-mobile-menu">
			<a href="<?php echo esc_url( $courses_url ); ?>">Clinic Courses</a>
			<a href="<?php echo esc_url( mc_get_page_url( 'book-your-clinic-slot' ) ); ?>">Book Your Clinic Slot</a>
			<a href="<?php echo esc_url( mc_get_page_url( 'what-is-phlebotomy' ) ); ?>">What is Phlebotomy?</a>
			<a href="<?php echo esc_url( mc_get_page_url( '100-guarantee' ) ); ?>">100% Satisfaction Guarantee</a>
			<a href="<?php echo esc_url( mc_get_page_url( 'images-gallery' ) ); ?>">Images Gallery</a>
			<a href="<?php echo esc_url( mc_get_page_url( 'paypal-payments' ) ); ?>">PayPal Payment Links</a>
			<a href="<?php echo esc_url( mc_get_page_url( 'about-clinic' ) ); ?>">About Maxis Healthcare</a>
			<a href="<?php echo esc_url( mc_get_page_url( 'contact' ) ); ?>">Contact &amp; Directions</a>
		</div>
	<?php endif; ?>
</header>
<main>
