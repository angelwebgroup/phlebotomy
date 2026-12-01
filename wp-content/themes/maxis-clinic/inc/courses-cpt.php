<?php
/**
 * Lightweight Courses Custom Post Type (5% Showcase — Zero LMS Bloat)
 *
 * Only stores clean display info + pricing + direct PayPal link(s) + FAQs.
 *
 * @package MaxisClinic
 */

defined( 'ABSPATH' ) || exit;

/**
 * Register the clean `mc_course` post type.
 */
function mc_register_course_cpt() {
	register_post_type(
		'mc_course',
		array(
			'labels'        => array(
				'name'               => __( 'Clinic Courses', 'maxis-clinic' ),
				'singular_name'      => __( 'Clinic Course', 'maxis-clinic' ),
				'add_new_item'       => __( 'Add New Clinic Course', 'maxis-clinic' ),
				'edit_item'          => __( 'Edit Clinic Course', 'maxis-clinic' ),
				'all_items'          => __( 'All Clinic Courses', 'maxis-clinic' ),
				'menu_name'          => __( 'Clinic Courses', 'maxis-clinic' ),
			),
			'public'        => true,
			'has_archive'   => true,
			'rewrite'       => array( 'slug' => 'courses', 'with_front' => false ),
			'menu_icon'     => 'dashicons-heart',
			'menu_position' => 26,
			'supports'      => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes' ),
			'show_in_rest'  => true,
		)
	);
}
add_action( 'init', 'mc_register_course_cpt' );

/**
 * Add streamlined Course Details & PayPal Link metabox.
 */
function mc_add_course_metaboxes() {
	add_meta_box(
		'mc_course_details',
		__( 'Clinic Course Details & PayPal Payment Link', 'maxis-clinic' ),
		'mc_render_course_metabox',
		'mc_course',
		'normal',
		'high'
	);
}
add_action( 'add_meta_boxes', 'mc_add_course_metaboxes' );

/**
 * Render the Course Details metabox.
 *
 * @param WP_Post $post Current course post.
 */
function mc_render_course_metabox( $post ) {
	wp_nonce_field( 'mc_save_course_meta', 'mc_course_meta_nonce' );

	$fields = array(
		'short_title'    => get_post_meta( $post->ID, '_mc_short_title', true ),
		'badge'          => get_post_meta( $post->ID, '_mc_badge', true ),
		'price'          => get_post_meta( $post->ID, '_mc_price', true ),
		'duration'       => get_post_meta( $post->ID, '_mc_duration', true ),
		'location'       => get_post_meta( $post->ID, '_mc_location', true ),
		'audience'       => get_post_meta( $post->ID, '_mc_audience', true ),
		'paypal_url'     => get_post_meta( $post->ID, '_mc_paypal_url', true ),
		'paypal_alt_lbl' => get_post_meta( $post->ID, '_mc_paypal_alt_label', true ),
		'paypal_alt_url' => get_post_meta( $post->ID, '_mc_paypal_alt_url', true ),
		'certificate'    => get_post_meta( $post->ID, '_mc_certificate', true ),
		'part_two'       => get_post_meta( $post->ID, '_mc_part_two', true ),
		'highlights'     => get_post_meta( $post->ID, '_mc_highlights', true ),
		'faqs_raw'       => get_post_meta( $post->ID, '_mc_faqs_raw', true ),
	);
	?>
	<div class="mc-metabox-grid">
		<p>
			<label for="mc_short_title"><strong>Short Display Title (used in Booking Form & Cards)</strong></label>
			<input type="text" id="mc_short_title" name="mc_short_title" class="widefat" value="<?php echo esc_attr( $fields['short_title'] ); ?>" placeholder="e.g., Medical Background — Fast Track Phlebotomy">
		</p>
		<p>
			<label for="mc_badge"><strong>Top Badge Label</strong></label>
			<input type="text" id="mc_badge" name="mc_badge" class="widefat" value="<?php echo esc_attr( $fields['badge'] ); ?>" placeholder="e.g., MEDICAL BACKGROUND • LONDON">
		</p>
		<p>
			<label for="mc_price"><strong>Course Fee (£ GBP)</strong></label>
			<input type="number" step="0.01" id="mc_price" name="mc_price" class="widefat" value="<?php echo esc_attr( $fields['price'] ); ?>" placeholder="187">
		</p>
		<p>
			<label for="mc_duration"><strong>Course Duration</strong></label>
			<input type="text" id="mc_duration" name="mc_duration" class="widefat" value="<?php echo esc_attr( $fields['duration'] ); ?>" placeholder="1 Full Day (Theory + Dry Lab) + Live Bloods">
		</p>
		<p>
			<label for="mc_location"><strong>Clinic Location</strong></label>
			<input type="text" id="mc_location" name="mc_location" class="widefat" value="<?php echo esc_attr( $fields['location'] ); ?>" placeholder="59A Greenford Avenue, London W7 1LL">
		</p>
		<p>
			<label for="mc_audience"><strong>Who Is This For?</strong></label>
			<input type="text" id="mc_audience" name="mc_audience" class="widefat" value="<?php echo esc_attr( $fields['audience'] ); ?>" placeholder="Nurses, Doctors, Paramedics, Lab & Biomedical Staff">
		</p>
		<p class="mc-col-full">
			<label for="mc_paypal_url"><strong>Primary PayPal Payment Link URL (for this course)</strong></label>
			<input type="url" id="mc_paypal_url" name="mc_paypal_url" class="widefat" value="<?php echo esc_url( $fields['paypal_url'] ); ?>" placeholder="https://www.paypal.com/ncp/payment/...">
			<span class="description">Students booking this course will be routed directly to this PayPal link after their booking & lead are saved. You can also manage multiple PayPal links under <strong>Clinic Bookings → PayPal Links</strong>.</span>
		</p>
		<p>
			<label for="mc_paypal_alt_label"><strong>Optional 2nd PayPal Link Label (e.g., Deposit / Part 2)</strong></label>
			<input type="text" id="mc_paypal_alt_label" name="mc_paypal_alt_label" class="widefat" value="<?php echo esc_attr( $fields['paypal_alt_lbl'] ); ?>" placeholder="e.g., Pay Deposit Only (£50)">
		</p>
		<p>
			<label for="mc_paypal_alt_url"><strong>Optional 2nd PayPal Link URL</strong></label>
			<input type="url" id="mc_paypal_alt_url" name="mc_paypal_alt_url" class="widefat" value="<?php echo esc_url( $fields['paypal_alt_url'] ); ?>" placeholder="https://www.paypal.com/...">
		</p>
		<p class="mc-col-full">
			<label for="mc_certificate"><strong>Accreditation & Certification</strong></label>
			<input type="text" id="mc_certificate" name="mc_certificate" class="widefat" value="<?php echo esc_attr( $fields['certificate'] ); ?>" placeholder="UKRLP Reg. 10029319 • Skills for Health NOS Certificate of Competence">
		</p>
		<p class="mc-col-full">
			<label for="mc_highlights"><strong>What You Will Learn (one point per line)</strong></label>
			<textarea id="mc_highlights" name="mc_highlights" rows="5" class="widefat"><?php echo esc_textarea( $fields['highlights'] ); ?></textarea>
		</p>
		<p class="mc-col-full">
			<label for="mc_part_two"><strong>Part Two — Supervised Live Bloods Placement Info</strong></label>
			<textarea id="mc_part_two" name="mc_part_two" rows="4" class="widefat"><?php echo esc_textarea( $fields['part_two'] ); ?></textarea>
		</p>
		<p class="mc-col-full">
			<label for="mc_faqs_raw"><strong>Course FAQs (format: <code>Question? | Answer</code> — one per line)</strong></label>
			<textarea id="mc_faqs_raw" name="mc_faqs_raw" rows="5" class="widefat"><?php echo esc_textarea( $fields['faqs_raw'] ); ?></textarea>
		</p>
	</div>
	<?php
}

/**
 * Save Course Details metabox fields.
 *
 * @param int $post_id Course post ID.
 */
function mc_save_course_metabox( $post_id ) {
	if ( ! isset( $_POST['mc_course_meta_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['mc_course_meta_nonce'] ) ), 'mc_save_course_meta' ) ) {
		return;
	}
	if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
		return;
	}
	if ( ! current_user_can( 'edit_post', $post_id ) ) {
		return;
	}

	$text_fields = array(
		'_mc_short_title'      => 'mc_short_title',
		'_mc_badge'            => 'mc_badge',
		'_mc_duration'         => 'mc_duration',
		'_mc_location'         => 'mc_location',
		'_mc_audience'         => 'mc_audience',
		'_mc_certificate'      => 'mc_certificate',
		'_mc_paypal_alt_label' => 'mc_paypal_alt_label',
	);
	foreach ( $text_fields as $meta_key => $post_key ) {
		if ( isset( $_POST[ $post_key ] ) ) {
			update_post_meta( $post_id, $meta_key, sanitize_text_field( wp_unslash( $_POST[ $post_key ] ) ) );
		}
	}

	if ( isset( $_POST['mc_price'] ) ) {
		update_post_meta( $post_id, '_mc_price', (float) wp_unslash( $_POST['mc_price'] ) );
	}

	$url_fields = array(
		'_mc_paypal_url'     => 'mc_paypal_url',
		'_mc_paypal_alt_url' => 'mc_paypal_alt_url',
	);
	foreach ( $url_fields as $meta_key => $post_key ) {
		if ( isset( $_POST[ $post_key ] ) ) {
			update_post_meta( $post_id, $meta_key, esc_url_raw( trim( (string) wp_unslash( $_POST[ $post_key ] ) ) ) );
		}
	}

	$textarea_fields = array(
		'_mc_highlights' => 'mc_highlights',
		'_mc_part_two'   => 'mc_part_two',
		'_mc_faqs_raw'   => 'mc_faqs_raw',
	);
	foreach ( $textarea_fields as $meta_key => $post_key ) {
		if ( isset( $_POST[ $post_key ] ) ) {
			update_post_meta( $post_id, $meta_key, sanitize_textarea_field( wp_unslash( $_POST[ $post_key ] ) ) );
		}
	}
}
add_action( 'save_post_mc_course', 'mc_save_course_metabox' );
