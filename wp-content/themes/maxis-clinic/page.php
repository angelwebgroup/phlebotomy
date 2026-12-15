<?php
/**
 * Standard WordPress Page Template (with embedded global booking form sidebar)
 *
 * @package MaxisClinic
 */

defined( 'ABSPATH' ) || exit;

get_header();
while ( have_posts() ) :
	the_post();
	$raw_content = get_the_content();
	$is_lms_page = has_shortcode( $raw_content, 'maxis_lms_portal' ) || has_shortcode( $raw_content, 'maxis_lms_register' );
	?>
	<?php if ( $is_lms_page ) : ?>
		<section class="mc-section" style="padding-top:28px;">
			<div class="mc-container">
				<div style="color:#334155;"><?php the_content(); ?></div>
			</div>
		</section>
	<?php else : ?>
		<section class="mc-section">
			<div class="mc-container mc-course-detail-grid">
				<div>
					<h1><?php the_title(); ?></h1>
					<div style="color:#334155;"><?php the_content(); ?></div>
				</div>
				<div class="mc-sticky-col">
					<?php
					get_template_part(
						'template-parts/booking-form',
						null,
						array(
							'course_id' => 0,
							'context'   => 'page_' . get_post_field( 'post_name', get_the_ID() ),
							'title'     => 'Reserve Your Clinic Date',
						)
					);
					?>
				</div>
			</div>
		</section>
	<?php endif; ?>
	<?php
endwhile;
get_footer();
