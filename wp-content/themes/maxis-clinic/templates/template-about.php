<?php
/**
 * Template Name: About Clinic
 *
 * @package MaxisClinic
 */

defined( 'ABSPATH' ) || exit;

get_header();

$s        = mc_get_settings();
$trainers = mc_get_clinic_trainers();
?>

<section class="mc-contact-hero" style="padding:44px 0;">
	<div class="mc-container mc-course-detail-grid">
		<div>
			<span class="mc-section-kicker"><?php echo esc_html( mc_pf( 'kicker', 'Established Since 2005 · London W7 1LL' ) ); ?></span>
			<h1 style="margin-bottom:14px;"><?php echo esc_html( mc_pf( 'h1', 'About Maxis Healthcare Phlebotomy Clinic' ) ); ?></h1>
			<p style="color:#334155;font-size:16px;">
				<?php echo esc_html( mc_pf( 'subtitle', 'Maxis Healthcare is passionate about hands-on clinical training. Established since 2005 in London, we specialise in core-competency Phlebotomy skill training for medical practitioners, healthcare workers, and complete beginners entering the medical arena.' ) ); ?>
			</p>
			<?php mc_render_classic_editor_content( false ); ?>
			<?php
			$about_img = mc_pf( 'image_url', '' );
			if ( $about_img ) :
				?>
				<p><img src="<?php echo esc_url( $about_img ); ?>" alt="<?php echo esc_attr( mc_pf( 'h1', 'About Maxis Healthcare' ) ); ?>" style="max-width:100%;height:auto;border-radius:12px;" /></p>
			<?php endif; ?>
			<p style="color:#334155;font-size:15.5px;">
				Our flagship <strong>1-Day Fast Track Intensive Phlebotomy</strong> training is taught face-to-face in our London clinic by daily practising NHS phlebotomists — combining real clinical theory, dry lab mannequin practice in small groups (max 10 learners), and supervised Part Two hospital live bloods placements.
			</p>
			<?php if ( mc_pf( 'cta_label', '' ) && mc_pf( 'cta_url', '' ) ) : ?>
				<p><a href="<?php echo esc_url( mc_pf( 'cta_url' ) ); ?>" class="mc-btn mc-btn-primary"><?php echo esc_html( mc_pf( 'cta_label' ) ); ?></a></p>
			<?php endif; ?>
			<div class="mc-info-box" style="background:#FFFFFF;">
				<h3 style="font-size:17px;color:#064E40;margin-bottom:6px;"><?php echo esc_html( $s['guarantee_title'] ); ?></h3>
				<p style="margin:0;font-size:14.5px;color:#334155;"><?php echo esc_html( $s['guarantee_text'] ); ?></p>
			</div>
		</div>

		<div>
			<?php
			get_template_part(
				'template-parts/booking-form',
				null,
				array(
					'course_id' => 0,
					'context'   => 'about_page',
					'title'     => 'Book Your Clinic Session',
					'subtitle'  => 'Join our next London training date.',
				)
			);
			?>
		</div>
	</div>
</section>

<section class="mc-section mc-section-surface">
	<div class="mc-container">
		<div class="mc-section-head">
			<span class="mc-section-kicker">Leadership &amp; Clinical Faculty</span>
			<h2>Meet Our Doctors &amp; NHS Phlebotomy Trainers</h2>
		</div>
		<div class="mc-faculty-grid">
			<?php foreach ( $trainers as $t ) : ?>
				<div class="mc-trainer-card">
					<div class="mc-trainer-avatar"><?php echo esc_html( $t['initials'] ); ?></div>
					<h3><?php echo esc_html( $t['name'] ); ?></h3>
					<span class="mc-trainer-role"><?php echo esc_html( $t['role'] ); ?></span>
					<p><?php echo esc_html( $t['bio'] ); ?></p>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php get_footer(); ?>
