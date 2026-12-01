<?php
/**
 * Footer Template — Sleek Dark Footer Matching Approved Design (Zero LMS Clutter)
 *
 * @package MaxisClinic
 */

defined( 'ABSPATH' ) || exit;

$s          = mc_get_settings();
$is_ppc     = mc_is_ppc_landing();
$courses    = mc_get_courses_list();
$phone_href = preg_replace( '/\s+/', '', (string) $s['phone_primary'] );
$wa_num     = preg_replace( '/\D+/', '', (string) $s['whatsapp_number'] );
$wa_url     = 'https://wa.me/' . $wa_num . '?text=' . rawurlencode( (string) $s['whatsapp_message'] );
$ukrlp_img  = file_exists( MC_DIR . '/assets/images/ukrlp-badge.png' ) ? MC_URI . '/assets/images/ukrlp-badge.png' : '';
$sfh_img    = file_exists( MC_DIR . '/assets/images/skills-for-health-badge.png' ) ? MC_URI . '/assets/images/skills-for-health-badge.png' : '';
?>
</main>

<?php if ( $is_ppc ) : ?>
<!-- Minimalist Compliance Footer for PPC Landing Page (Zero Social / Blog Exit Clutter) -->
<footer class="mc-footer" style="padding:36px 0 28px;">
	<div class="mc-container">
		<div class="mc-ppc-footer-compliance">
			<div>
				<strong style="color:#FFFFFF;font-size:15px;"><?php echo esc_html( $s['clinic_name'] ); ?></strong>
				<span style="display:block;font-size:13px;color:rgba(255,255,255,0.72);margin-top:4px;">
					<?php echo esc_html( $s['address_line'] ); ?> · <?php echo esc_html( $s['ukrlp_number'] ); ?> · Tel: <a href="tel:<?php echo esc_attr( $phone_href ); ?>" data-track-tel="1" style="color:#5EEAD4;"><?php echo esc_html( $s['phone_primary'] ); ?></a>
				</span>
			</div>
			<div class="mc-ppc-legal-links">
				<a href="<?php echo esc_url( mc_get_page_url( 'maxis-privacy-policy' ) ); ?>" target="_blank" rel="noopener">Privacy Policy</a>
				<a href="<?php echo esc_url( mc_get_page_url( 'maxishealthcare-terms-conditions' ) ); ?>" target="_blank" rel="noopener">Terms &amp; Conditions</a>
				<a href="<?php echo esc_url( mc_get_page_url( 'hundred-percent-guarantee' ) ); ?>" target="_blank" rel="noopener">100% Refund Guarantee</a>
			</div>
		</div>
		<div class="mc-footer-bottom" style="margin-top:16px;border-top:1px solid rgba(255,255,255,0.1);">
			<span>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( $s['clinic_name'] ); ?>. All rights reserved.</span>
			<?php if ( ! empty( $s['footer_accred_note'] ) ) : ?>
				<span><?php echo esc_html( $s['footer_accred_note'] ); ?></span>
			<?php endif; ?>
		</div>
	</div>
</footer>
<?php else : ?>
<footer class="mc-footer">
	<div class="mc-container">
		<div class="mc-footer-grid">
			<!-- Col 1: Brand, Est. 2005 & Real UK Accreditation Badges -->
			<div>
				<?php if ( ! empty( $s['logo_url'] ) ) : ?>
					<div class="mc-footer-logo-box">
						<img src="<?php echo esc_url( $s['logo_url'] ); ?>" alt="<?php echo esc_attr( $s['clinic_name'] ); ?>">
					</div>
				<?php endif; ?>
				<p style="font-size:14px;line-height:1.65;margin:0;color:rgba(255,255,255,0.78);">
					Established since 2005 in London, Maxis Healthcare specialises in core-competency Phlebotomy training taught by daily NHS practitioners — combining classroom theory, dry lab mannequins, and supervised hospital live bloods placements.
				</p>
				<div class="mc-footer-trust-pill">
					★ <strong>4.9/5</strong> · <?php echo esc_html( $s['ukrlp_number'] ); ?> · Skills for Health NOS · <?php echo esc_html( $s['pass_rate'] ); ?> Pass Rate
				</div>
				<div class="mc-footer-badges">
					<?php if ( $ukrlp_img ) : ?>
						<img src="<?php echo esc_url( $ukrlp_img ); ?>" alt="UKRLP Reg. 10029319">
					<?php endif; ?>
					<?php if ( $sfh_img ) : ?>
						<img src="<?php echo esc_url( $sfh_img ); ?>" alt="Skills for Health NOS">
					<?php endif; ?>
				</div>
			</div>

			<!-- Col 2: Phlebotomy Training & Core Pages -->
			<div>
				<h4>Phlebotomy Training</h4>
				<ul>
					<?php foreach ( $courses as $c ) : ?>
						<li><a href="<?php echo esc_url( $c['permalink'] ); ?>"><?php echo esc_html( $c['short_title'] ); ?> (<?php echo esc_html( $c['price_fmt'] ); ?>)</a></li>
					<?php endforeach; ?>
					<li><a href="<?php echo esc_url( mc_get_page_url( 'hundred-percent-guarantee' ) ); ?>">100% Iron-Clad Guarantee</a></li>
					<li><a href="<?php echo esc_url( mc_get_page_url( 'fake-trainer' ) ); ?>">Fake Trainer Awareness</a></li>
					<li><a href="<?php echo esc_url( mc_get_page_url( 'testimonials' ) ); ?>">Graduate Testimonials</a></li>
				</ul>
			</div>

			<!-- Col 3: Quick Links -->
			<div>
				<h4>Quick Links</h4>
				<ul>
					<li><a href="<?php echo esc_url( mc_get_page_url( 'book-your-clinic-slot' ) ); ?>">Book Your Clinic Slot</a></li>
					<li><a href="<?php echo esc_url( mc_get_page_url( 'phlebotomy-blog' ) ); ?>">Phlebotomy Blog &amp; Guides</a></li>
					<li><a href="<?php echo esc_url( mc_get_page_url( 'useful-resources' ) ); ?>">Useful Resources</a></li>
					<li><a href="<?php echo esc_url( mc_get_page_url( 'paypal-payments' ) ); ?>">PayPal Payment Links</a></li>
					<li><a href="<?php echo esc_url( mc_get_page_url( 'about-us' ) ); ?>">About Us</a></li>
					<li><a href="<?php echo esc_url( mc_get_page_url( 'contact' ) ); ?>">Contact &amp; Clinic Map</a></li>
				</ul>
			</div>

			<!-- Col 4: Contact & Support -->
			<div>
				<h4>Contact &amp; Support</h4>
				<ul>
					<li><a href="tel:<?php echo esc_attr( $phone_href ); ?>">📞 <?php echo esc_html( $s['phone_primary'] ); ?></a></li>
					<li style="font-size:13px;opacity:0.85;"><?php echo esc_html( $s['phone_secondary'] ); ?> / Mobile: <?php echo esc_html( $s['mobile_phone'] ); ?></li>
					<li><a href="<?php echo esc_url( $wa_url ); ?>" target="_blank" rel="noopener">💬 Chat on WhatsApp</a></li>
					<li><a href="mailto:<?php echo esc_attr( $s['email_clinic'] ); ?>">✉ <?php echo esc_html( $s['email_clinic'] ); ?></a></li>
					<li style="font-size:13.5px;">📍 <?php echo esc_html( $s['address_line'] ); ?><br><small style="opacity:0.78;"><?php echo esc_html( $s['stations_note'] ); ?></small></li>
					<li style="font-size:13px;opacity:0.85;">🛡 100% Secure PayPal &amp; SSL Booking</li>
				</ul>
			</div>
		</div>

		<!-- Row 1: Social Icons (Left) + Accepted Payment Tiles (Right) -->
		<div class="mc-footer-midbar">
			<div class="mc-footer-socials">
				<?php if ( ! empty( $s['facebook_url'] ) ) : ?>
					<a href="<?php echo esc_url( $s['facebook_url'] ); ?>" target="_blank" rel="noopener" aria-label="Facebook">
						<svg width="15" height="15" viewBox="0 0 24 24" fill="currentColor"><path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7v4h3V22h4v-8.5z"/></svg>
					</a>
				<?php endif; ?>
				<?php if ( ! empty( $s['youtube_url'] ) ) : ?>
					<a href="<?php echo esc_url( $s['youtube_url'] ); ?>" target="_blank" rel="noopener" aria-label="YouTube">
						<svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor"><path d="M23.5 6.2a3 3 0 0 0-2.1-2.1C19.5 3.6 12 3.6 12 3.6s-7.5 0-9.4.5A3 3 0 0 0 .5 6.2 31.4 31.4 0 0 0 0 12a31.4 31.4 0 0 0 .5 5.8 3 3 0 0 0 2.1 2.1c1.9.5 9.4.5 9.4.5s7.5 0 9.4-.5a3 3 0 0 0 2.1-2.1A31.4 31.4 0 0 0 24 12a31.4 31.4 0 0 0-.5-5.8zM9.6 15.6V8.4l6.3 3.6-6.3 3.6z"/></svg>
					</a>
				<?php endif; ?>
				<?php if ( ! empty( $s['twitter_url'] ) ) : ?>
					<a href="<?php echo esc_url( $s['twitter_url'] ); ?>" target="_blank" rel="noopener" aria-label="X">
						<svg width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M18.244 2.25h3.308l-7.227 8.26 8.502 11.24H16.17l-5.214-6.817L4.99 21.75H1.68l7.73-8.835L1.254 2.25H8.08l4.713 6.231zm-1.161 17.52h1.833L7.084 4.126H5.117z"/></svg>
					</a>
				<?php endif; ?>
			</div>

			<!-- High-Contrast Dark Glass SVG Payment Tiles -->
			<div class="mc-pay-badges" aria-label="Accepted Payment Methods">
				<span class="mc-payment-tile" title="PayPal">
					<svg width="58" height="22" viewBox="0 0 64 22" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="PayPal">
						<text x="32" y="16" text-anchor="middle" fill="#38bdf8" font-family="Plus Jakarta Sans,Inter,sans-serif" font-weight="800" font-style="italic" font-size="13.5" letter-spacing="-0.3">PayPal</text>
					</svg>
				</span>
				<span class="mc-payment-tile" title="Visa">
					<svg width="48" height="22" viewBox="0 0 54 22" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Visa">
						<text x="27" y="16.5" text-anchor="middle" fill="#ffffff" font-family="Plus Jakarta Sans,Inter,sans-serif" font-weight="800" font-style="italic" font-size="14.5" letter-spacing="0.8">VISA</text>
					</svg>
				</span>
				<span class="mc-payment-tile" title="Mastercard">
					<svg width="42" height="22" viewBox="0 0 42 22" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Mastercard">
						<circle cx="15.5" cy="11" r="8.2" fill="#eb001b"/>
						<circle cx="26.5" cy="11" r="8.2" fill="#f79e1b" fill-opacity="0.92"/>
					</svg>
				</span>
				<span class="mc-payment-tile" title="American Express">
					<svg width="50" height="22" viewBox="0 0 54 22" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="AMEX">
						<text x="27" y="15.5" text-anchor="middle" fill="#60a5fa" font-family="Plus Jakarta Sans,Inter,sans-serif" font-weight="800" font-size="12.5" letter-spacing="0.6">AMEX</text>
					</svg>
				</span>
				<span class="mc-payment-tile" title="Apple Pay">
					<svg width="62" height="22" viewBox="0 0 68 22" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Apple Pay">
						<path d="M16.2 7.2c.6-.7 1-1.7.9-2.7-.9.1-1.9.6-2.5 1.3-.5.6-1 1.6-.9 2.6 1 .1 2-.5 2.5-1.2zm.9 1.5c-1.4-.1-2.6.8-3.2.8-.7 0-1.7-.7-2.8-.7-1.4 0-2.8.8-3.5 2.1-1.5 2.6-.4 6.5 1.1 8.6.7 1 1.6 2.2 2.7 2.1 1.1 0 1.5-.7 2.8-.7 1.3 0 1.7.7 2.8.7 1.2 0 1.9-1 2.6-2.1.8-1.2 1.2-2.4 1.2-2.4-.1 0-2.3-.9-2.3-3.5 0-2.2 1.8-3.2 1.9-3.3-1-1.5-2.6-1.6-3.3-1.6z" fill="#ffffff"/>
						<text x="45" y="16" text-anchor="middle" fill="#ffffff" font-family="Plus Jakarta Sans,Inter,sans-serif" font-weight="700" font-size="13.5">Pay</text>
					</svg>
				</span>
				<span class="mc-payment-tile" title="Google Pay">
					<svg width="58" height="22" viewBox="0 0 64 22" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Google Pay">
						<text x="32" y="16" text-anchor="middle" fill="#ffffff" font-family="Plus Jakarta Sans,Inter,sans-serif" font-weight="700" font-size="13.5"><tspan fill="#93c5fd" font-weight="800">G</tspan> Pay</text>
					</svg>
				</span>
				<span class="mc-payment-tile" title="Klarna">
					<svg width="60" height="22" viewBox="0 0 66 22" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Klarna">
						<text x="33" y="16" text-anchor="middle" fill="#ffb3c7" font-family="Plus Jakarta Sans,Inter,sans-serif" font-weight="800" font-size="13.5" letter-spacing="-0.2">Klarna.</text>
					</svg>
				</span>
				<span class="mc-payment-tile" title="Clearpay">
					<svg width="70" height="22" viewBox="0 0 76 22" fill="none" xmlns="http://www.w3.org/2000/svg" role="img" aria-label="Clearpay">
						<text x="38" y="15.8" text-anchor="middle" fill="#b2fce4" font-family="Plus Jakarta Sans,Inter,sans-serif" font-weight="800" font-size="13" letter-spacing="-0.2">clearpay</text>
					</svg>
				</span>
			</div>
		</div>

		<!-- Row 2: Final Footer Credits (Always at the Very Bottom) -->
		<div class="mc-footer-bottom">
			<span>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( $s['clinic_name'] ); ?> — Phlebotomy Training Specialists. All rights reserved.</span>
			<div style="display:flex;gap:16px;flex-wrap:wrap;align-items:center;">
				<a href="<?php echo esc_url( mc_get_page_url( 'maxis-privacy-policy' ) ); ?>">Privacy Policy</a>
				<a href="<?php echo esc_url( mc_get_page_url( 'maxishealthcare-terms-conditions' ) ); ?>">Terms &amp; Conditions</a>
				<?php if ( ! empty( $s['footer_accred_note'] ) ) : ?>
					<span><?php echo esc_html( $s['footer_accred_note'] ); ?></span>
				<?php endif; ?>
			</div>
		</div>
	</div>
</footer>
<?php endif; ?>

<!-- Single Global Slide-Over Booking Drawer -->
<?php get_template_part( 'template-parts/booking-drawer' ); ?>

<!-- Full-Size Image Lightbox Modal (for Phlebotomy Images Gallery) -->
<div class="mc-lightbox" id="mc-lightbox" hidden role="dialog" aria-modal="true" aria-label="Image Lightbox">
	<button type="button" class="mc-lb-close" aria-label="Close lightbox">&times;</button>
	<button type="button" class="mc-lb-nav mc-lb-prev" aria-label="Previous image">&lsaquo;</button>
	<div class="mc-lb-stage">
		<img src="" alt="" id="mc-lb-img">
		<div class="mc-lb-meta">
			<span id="mc-lb-caption"></span>
			<span id="mc-lb-counter"></span>
		</div>
	</div>
	<button type="button" class="mc-lb-nav mc-lb-next" aria-label="Next image">&rsaquo;</button>
</div>

<!-- Floating Phone & WhatsApp Quick-Contact Stack (Toggled in Clinic & PPC Settings) -->
<?php
$show_float_phone = ( '1' === (string) ( $s['float_phone_enabled'] ?? '1' ) ) && ! empty( $phone_href );
$show_float_wa    = ( '1' === (string) ( $s['float_whatsapp_enabled'] ?? '1' ) ) && ! empty( $wa_num );
if ( $show_float_phone || $show_float_wa ) :
	?>
	<div class="mc-float-stack" aria-label="Quick Contact Actions">
		<?php if ( $show_float_phone ) : ?>
			<a class="mc-phone-float" href="tel:<?php echo esc_attr( $phone_href ); ?>" aria-label="Call <?php echo esc_attr( $s['phone_primary'] ); ?>">
				<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
				<span><?php echo esc_html( $s['phone_primary'] ); ?></span>
			</a>
		<?php endif; ?>

		<?php if ( $show_float_wa ) : ?>
			<a class="mc-wa-float" href="<?php echo esc_url( $wa_url ); ?>" target="_blank" rel="noopener" aria-label="Chat on WhatsApp">
				<svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M20.52 3.48A11.82 11.82 0 0 0 12.06 0C5.5 0 .16 5.34.16 11.9c0 2.1.55 4.15 1.6 5.95L0 24l6.33-1.66a11.86 11.86 0 0 0 5.73 1.46h.01c6.56 0 11.9-5.34 11.9-11.9 0-3.18-1.24-6.17-3.45-8.42zM12.07 21.8h-.01a9.87 9.87 0 0 1-5.04-1.38l-.36-.21-3.76.99 1-3.66-.24-.38a9.86 9.86 0 0 1-1.51-5.26c0-5.45 4.44-9.89 9.9-9.89 2.64 0 5.13 1.03 7 2.9a9.83 9.83 0 0 1 2.9 7c0 5.46-4.44 9.89-9.88 9.89zm5.42-7.4c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.64.07-.3-.15-1.25-.46-2.38-1.47-.88-.78-1.47-1.75-1.64-2.05-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.07-.15-.67-1.61-.92-2.21-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.8.37-.27.3-1.04 1.02-1.04 2.48s1.07 2.88 1.22 3.08c.15.2 2.1 3.21 5.09 4.5.71.31 1.27.49 1.7.63.71.23 1.36.2 1.87.12.57-.09 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.42-.07-.12-.27-.2-.57-.35z"/></svg>
				<span>WhatsApp</span>
			</a>
		<?php endif; ?>
	</div>
<?php endif; ?>

<!-- Mobile Sticky Bar (PPC-specific "Call Now" + "Check Dates & Prices" on PPC page) -->
<div class="mc-mobile-sticky-bar">
	<a class="mc-btn mc-btn-outline mc-btn-sm" href="tel:<?php echo esc_attr( $phone_href ); ?>" data-track-tel="1">Call Now</a>
	<?php if ( $is_ppc ) : ?>
		<a class="mc-btn mc-btn-primary mc-btn-sm" href="#ppc-schedule">Check Dates &amp; Prices</a>
	<?php else : ?>
		<a class="mc-btn mc-btn-primary mc-btn-sm" href="<?php echo esc_url( mc_get_page_url( 'book-your-clinic-slot' ) ); ?>">Reserve Your Seat</a>
	<?php endif; ?>
</div>

<?php wp_footer(); ?>
</body>
</html>
