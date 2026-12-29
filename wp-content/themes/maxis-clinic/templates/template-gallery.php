<?php
/**
 * Template Name: Phlebotomy Images Gallery
 *
 * Displays all clinic & training photos managed from WP Admin -> Clinic Bookings -> Images Gallery
 * with full-size responsive Lightbox zoom.
 *
 * @package MaxisClinic
 */

defined( 'ABSPATH' ) || exit;

get_header();

$images = mc_get_gallery_images();
$s      = mc_get_settings();
?>

<section class="mc-contact-hero" style="text-align:center;">
	<div class="mc-container" style="max-width:760px;">
		<div style="font-size:13px;color:#64748B;margin-bottom:12px;">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" style="color:#64748B;">Home</a> / <strong style="color:#0F172A;">Phlebotomy Images Gallery</strong>
		</div>
		<span class="mc-section-kicker"><?php echo esc_html( mc_pf( 'kicker', 'Inside Our West London Clinic' ) ); ?></span>
		<h1 style="margin-bottom:10px;"><?php echo esc_html( mc_pf( 'h1', 'Phlebotomy Training Images Gallery' ) ); ?></h1>
		<p style="color:#475569;margin:0;"><?php echo esc_html( mc_pf( 'subtitle', 'Explore real classroom sessions, hands-on mannequin dry lab training, and live NHS clinic moments at Maxis Healthcare. Click any photo to view full size.' ) ); ?></p>
	</div>
</section>

<?php mc_render_classic_editor_content(); ?>

<section class="mc-section mc-section-surface">
	<div class="mc-container">
		<?php if ( ! empty( $images ) ) : ?>
			<div class="mc-gallery-grid">
				<?php foreach ( $images as $idx => $img ) : ?>
					<button type="button" class="mc-gallery-item" data-lightbox-index="<?php echo esc_attr( (string) $idx ); ?>" data-lightbox-src="<?php echo esc_url( $img['full'] ); ?>" data-lightbox-caption="<?php echo esc_attr( $img['caption'] ); ?>">
						<img src="<?php echo esc_url( $img['thumb'] ); ?>" alt="<?php echo esc_attr( $img['caption'] ); ?>" loading="lazy">
						<span class="mc-gallery-zoom" aria-hidden="true">⤢</span>
						<?php if ( ! empty( $img['caption'] ) ) : ?>
							<span class="mc-gallery-cap"><?php echo esc_html( $img['caption'] ); ?></span>
						<?php endif; ?>
					</button>
				<?php endforeach; ?>
			</div>
		<?php else : ?>
			<div class="mc-info-box" style="text-align:center;max-width:640px;margin:0 auto;">
				<h2 style="font-size:22px;margin-bottom:8px;">Gallery Photos Coming Soon</h2>
				<p style="color:#64748B;margin:0 0 18px;">Add your Phlebotomy training photos anytime from <strong>WP Admin → Clinic Bookings → Images Gallery</strong> — they will appear here automatically with full Lightbox zoom.</p>
				<button type="button" class="mc-btn mc-btn-primary" data-open-booking="1">Reserve Your Seat &rarr;</button>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php get_footer(); ?>
