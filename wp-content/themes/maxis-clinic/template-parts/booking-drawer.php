<?php
/**
 * Global Slide-Over Booking Drawer — Uses the Exact Same Single Booking Form
 *
 * Triggered from any "Book Now", "Book This Course", or "Reserve Slot" button across the website.
 *
 * @package MaxisClinic
 */

defined( 'ABSPATH' ) || exit;
?>
<div class="mc-drawer-overlay" id="mc-booking-drawer" aria-hidden="true">
	<div class="mc-drawer-panel" role="dialog" aria-modal="true" aria-label="Book Clinic Training Slot">
		<button type="button" class="mc-drawer-close" aria-label="Close booking form">&times;</button>
		<div style="clear:both;padding-top:8px;">
			<?php
			get_template_part(
				'template-parts/booking-form',
				null,
				array(
					'course_id' => is_singular( 'mc_course' ) ? get_the_ID() : 0,
					'context'   => 'global_drawer',
					'title'     => 'Reserve Your Seat',
					'subtitle'  => 'Maxis Healthcare — 59A Greenford Ave, London W7 1LL',
				)
			);
			?>
		</div>
	</div>
</div>
