<?php
/**
 * Single Online eLearning Course Template (Zero Seat Booking — Direct Sign Up / Pay & Learn)
 *
 * @package MaxisClinic
 */

defined( 'ABSPATH' ) || exit;

get_header();
?>
<section class="mc-section" style="padding:28px 0 60px;">
	<div class="mc-container">
		<?php
		if ( ! empty( $GLOBALS['mc_lms_frontend'] ) ) {
			echo $GLOBALS['mc_lms_frontend']->render_single_elearning( get_the_ID() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		}
		?>
	</div>
</section>
<?php
get_footer();
