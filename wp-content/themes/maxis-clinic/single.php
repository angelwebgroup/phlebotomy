<?php
/**
 * Single Blog Post Template — Clean Dark-Hero Clinical Article + Sticky Booking CTA
 *
 * @package MaxisClinic
 */

defined( 'ABSPATH' ) || exit;

get_header();

while ( have_posts() ) :
	the_post();
	$s        = mc_get_settings();
	$book_url = mc_get_page_url( 'book-your-clinic-slot' );
	?>
	<section class="mc-dark-hero" style="padding:46px 0;">
		<div class="mc-container" style="max-width:960px;">
			<div class="mc-breadcrumb-dark">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> /
				<a href="<?php echo esc_url( mc_get_page_url( 'phlebotomy-blog' ) ); ?>">Phlebotomy Blog</a> /
				<span>Article</span>
			</div>
			<h1 style="margin-bottom:10px;"><?php the_title(); ?></h1>
			<p style="margin:0;">Maxis Healthcare Clinical Education · West London (Est. 2005)</p>
		</div>
	</section>

	<section class="mc-section mc-section-surface">
		<div class="mc-container mc-course-detail-grid">
			<article class="mc-info-box" style="line-height:1.78;color:#334155;font-size:16px;">
				<?php the_content(); ?>

				<div style="margin-top:28px;padding-top:18px;border-top:1px solid #E2E8F0;display:flex;justify-content:space-between;align-items:center;flex-wrap:wrap;gap:12px;">
					<a href="<?php echo esc_url( mc_get_page_url( 'phlebotomy-blog' ) ); ?>" class="mc-btn mc-btn-ghost mc-btn-sm">&larr; Back to All Guides</a>
					<a href="<?php echo esc_url( $book_url ); ?>" class="mc-btn mc-btn-primary mc-btn-sm">Book Your Clinic Slot &rarr;</a>
				</div>
			</article>

			<aside class="mc-sticky-col">
				<?php
				get_template_part(
					'template-parts/booking-form',
					null,
					array(
						'course_id' => 0,
						'context'   => 'blog_post_' . get_post_field( 'post_name', get_the_ID() ),
						'title'     => 'Reserve Your Seat',
						'subtitle'  => 'Book your London clinic training date in 60 seconds.',
					)
				);
				?>
			</aside>
		</div>
	</section>
	<?php
endwhile;

get_footer();
