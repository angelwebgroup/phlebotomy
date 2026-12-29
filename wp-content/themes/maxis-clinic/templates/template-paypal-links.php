<?php
/**
 * Template Name: PayPal Payment Links Hub
 *
 * Clean, trustworthy page listing all active client PayPal links configured in
 * WP Admin -> Clinic Bookings -> PayPal Links, alongside the global booking CTA.
 *
 * @package MaxisClinic
 */

defined( 'ABSPATH' ) || exit;

get_header();

$s     = mc_get_settings();
$links = mc_get_paypal_links( true );
?>

<section class="mc-contact-hero" style="padding:40px 0;">
	<div class="mc-container" style="text-align:center;max-width:740px;">
		<span class="mc-section-kicker"><?php echo esc_html( mc_pf( 'kicker', 'Verified Maxis Healthcare Payment Links' ) ); ?></span>
		<h1 style="margin-bottom:10px;"><?php echo esc_html( mc_pf( 'h1', 'PayPal Course & Balance Payments' ) ); ?></h1>
		<p style="color:#475569;margin:0;"><?php echo esc_html( mc_pf( 'subtitle', 'New students should reserve their clinic date first so we hold your seat. Returning students or those paying a deposit/balance can pay directly using the official PayPal links below.' ) ); ?></p>
	</div>
</section>

<?php mc_render_classic_editor_content(); ?>

<section class="mc-section">
	<div class="mc-container">
		<div class="mc-paypal-card-grid">
			<?php foreach ( $links as $lk ) : ?>
				<div class="mc-paypal-item">
					<div>
						<div style="display:flex;justify-content:space-between;align-items:flex-start;gap:12px;margin-bottom:8px;">
							<h2 style="font-size:19px;margin:0;color:#064E40;"><?php echo esc_html( $lk['label'] ); ?></h2>
							<?php if ( ! empty( $lk['amount'] ) ) : ?>
								<strong style="font-size:22px;color:#0C8870;white-space:nowrap;">£<?php echo esc_html( $lk['amount'] ); ?></strong>
							<?php endif; ?>
						</div>
						<?php if ( ! empty( $lk['note'] ) ) : ?>
							<p style="font-size:14px;color:#64748B;margin:0;"><?php echo esc_html( $lk['note'] ); ?></p>
						<?php endif; ?>
					</div>
					<div style="display:flex;gap:10px;flex-wrap:wrap;">
						<?php if ( ! empty( $lk['url'] ) ) : ?>
							<a href="<?php echo esc_url( $lk['url'] ); ?>" target="_blank" rel="noopener" class="mc-btn mc-btn-paypal" style="flex:1;padding:11px 18px;font-size:14.5px;">Pay via PayPal &rarr;</a>
						<?php endif; ?>
						<button type="button" class="mc-btn mc-btn-outline mc-btn-sm" data-open-booking="1" data-course-id="<?php echo esc_attr( (string) ( $lk['course_id'] ?? 0 ) ); ?>">Reserve Date First</button>
					</div>
				</div>
			<?php endforeach; ?>
		</div>

		<div class="mc-info-box" style="margin-top:34px;text-align:center;">
			<p style="margin:0;">Need help with a PayPal payment or Part Two placement fee? Call Maxis Directorate on <a href="tel:<?php echo esc_attr( preg_replace( '/\s+/', '', (string) $s['phone_primary'] ) ); ?>"><strong><?php echo esc_html( $s['phone_primary'] ); ?></strong></a> or <strong><?php echo esc_html( $s['mobile_phone'] ); ?></strong>.</p>
		</div>
	</div>
</section>

<?php get_footer(); ?>
