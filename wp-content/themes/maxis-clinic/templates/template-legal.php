<?php
/**
 * Template Name: Legal Page (Privacy Policy / Terms & Conditions)
 *
 * Powers /maxis-privacy-policy/ and /maxishealthcare-terms-conditions/ cleanly
 * with UK GDPR / DPA 2018 & UK course booking compliance copy (editable in WP Editor too).
 *
 * @package MaxisClinic
 */

defined( 'ABSPATH' ) || exit;

get_header();

$s        = mc_get_settings();
$req_path = trim( (string) wp_parse_url( (string) ( $_SERVER['REQUEST_URI'] ?? '' ), PHP_URL_PATH ), '/' );
$is_terms = ( false !== strpos( $req_path, 'terms' ) || ( get_post() && false !== strpos( (string) get_post()->post_name, 'terms' ) ) );
$heading  = $is_terms ? 'Terms & Conditions' : 'Privacy Policy';
?>

<section class="mc-dark-hero" style="padding:44px 0;">
	<div class="mc-container" style="max-width:820px;">
		<div class="mc-breadcrumb-dark">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> / <span><?php echo esc_html( $heading ); ?></span>
		</div>
		<h1 style="margin-bottom:8px;"><?php echo esc_html( $s['clinic_name'] . ' — ' . $heading ); ?></h1>
		<p style="margin:0;">Last Updated: <?php echo esc_html( gmdate( 'F Y' ) ); ?> · <?php echo esc_html( $s['address_line'] ); ?></p>
	</div>
</section>

<section class="mc-section mc-section-surface">
	<div class="mc-container" style="max-width:860px;">
		<div class="mc-info-box" style="line-height:1.75;color:#334155;">
			<?php
			$custom_body = have_posts() ? trim( (string) get_post_field( 'post_content', get_the_ID() ) ) : '';
			if ( '' !== $custom_body ) :
				while ( have_posts() ) :
					the_post();
					the_content();
				endwhile;
			elseif ( $is_terms ) :
				?>
				<h2>1. Course Bookings &amp; Seat Confirmation</h2>
				<p>All in-clinic Phlebotomy training sessions at Maxis Healthcare (<?php echo esc_html( $s['address_line'] ); ?>) are capped at small group sizes (maximum 10 learners per session) to guarantee supervised hands-on instruction. Your seat is provisionally reserved upon submitting the booking form and fully confirmed upon receipt of your PayPal / card course fee.</p>

				<h2>2. 100% Iron-Clad Satisfaction Guarantee &amp; Refunds</h2>
				<p>If, for any reason, before <strong>12:00 PM noon on Day 1</strong> of your classroom and dry lab training you are disappointed with the training, we will refund your course fee in full plus up to £25 towards documented travel expenses (upon presentation of valid travel receipts/tickets).</p>

				<h2>3. Rescheduling &amp; Transfers</h2>
				<p>If you need to move your booked clinic date, please notify Maxis Directorate on <strong><?php echo esc_html( $s['phone_primary'] ); ?></strong> or <strong><?php echo esc_html( $s['email_clinic'] ); ?></strong> at least 48 hours prior to your scheduled session and we will arrange an alternative available date at no extra administrative charge.</p>

				<h2>4. Part Two Supervised Live Bloods Placement</h2>
				<p>Part One awards your Certificate of Attendance. Part Two supervised live bloods clinical placement with real patients is scheduled directly with Maxis Directorate following completion of Part One, leading to your NHS-accepted Certificate of Competence.</p>

				<h2>5. Contact Details</h2>
				<p><strong><?php echo esc_html( $s['clinic_name'] ); ?></strong><br><?php echo esc_html( $s['address_line'] ); ?><br>Tel: <?php echo esc_html( $s['phone_primary'] ); ?> · Email: <?php echo esc_html( $s['email_clinic'] ); ?></p>
				<?php
			else :
				?>
				<h2>1. Who We Are</h2>
				<p>Maxis Healthcare (<?php echo esc_html( $s['ukrlp_number'] ); ?>) operates <strong>phlebotomy.org.uk</strong> from <?php echo esc_html( $s['address_line'] ); ?>. We are committed to protecting your personal data in accordance with the UK General Data Protection Regulation (UK GDPR) and the Data Protection Act 2018.</p>

				<h2>2. Information We Collect</h2>
				<p>When you book a clinic slot or submit an enquiry, we collect your name, email address, telephone number, chosen course, preferred clinic date/time slot, and standard technical referral/campaign parameters to process your booking, send your course confirmation, and improve our student services.</p>

				<h2>3. Payment Security</h2>
				<p>All online payments are processed securely through verified external payment providers (such as PayPal). Maxis Healthcare never stores your credit/debit card numbers on our web servers.</p>

				<h2>4. How We Use Your Data &amp; Your Rights</h2>
				<p>We use your contact details solely to confirm your training dates, coordinate Part Two clinical placements, issue your certificates, and respond to your enquiries. We never sell or rent student data to third parties. You may request access, correction, or deletion of your personal data at any time by emailing <a href="mailto:<?php echo esc_attr( $s['email_clinic'] ); ?>"><?php echo esc_html( $s['email_clinic'] ); ?></a>.</p>
				<?php
			endif;
			?>
		</div>
	</div>
</section>

<?php get_footer(); ?>
