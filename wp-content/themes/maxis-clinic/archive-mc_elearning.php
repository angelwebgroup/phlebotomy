<?php
/**
 * Archive Online eLearning Courses Grid Template (/elearning/)
 *
 * @package MaxisClinic
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<section class="mc-section" style="padding:28px 0 60px;">
	<div class="mc-container">
		<?php echo do_shortcode( '[maxis_lms_portal]' ); ?>
	</div>
</section>
<?php
get_footer();
