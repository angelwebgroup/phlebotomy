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
$mc_brand   = function_exists( 'mc_get_site_branding' ) ? mc_get_site_branding() : array();
$mc_f_logo  = ! empty( $mc_brand['footer_logo_url'] ) ? $mc_brand['footer_logo_url'] : ( ! empty( $mc_brand['logo_url'] ) ? $mc_brand['logo_url'] : ( ! empty( $s['logo_url'] ) ? $s['logo_url'] : '' ) );
$mc_f_col2  = ! empty( $mc_brand['footer_col2_title'] ) ? $mc_brand['footer_col2_title'] : 'Compliance & Policies';
$mc_f_col3  = ! empty( $mc_brand['footer_col3_title'] ) ? $mc_brand['footer_col3_title'] : 'UK Contact & Venue';
$mc_f_tag   = ! empty( $mc_brand['footer_tagline'] ) ? $mc_brand['footer_tagline'] : ( $s['clinic_name'] . ' — Specialist UK Phlebotomy Training established since 2005. ' . $s['ukrlp_number'] . ' · Skills for Health NOS Aligned · ' . $s['pass_rate'] . ' Pass Rate.' );
$mc_f_copy  = ! empty( $mc_brand['footer_copyright'] ) ? $mc_brand['footer_copyright'] : ( '© ' . gmdate( 'Y' ) . ' ' . $s['clinic_name'] . ' — Phlebotomy Training Specialists. All rights reserved.' );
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
<!-- Minimalist Compliance Footer (Company Registration, Legal/Refund Links, UK Address & Phone — Zero External Social/Blog Clutter) -->
<footer class="mc-footer mc-footer-minimal">
	<div class="mc-container">
		<div class="mc-footer-compliance-grid">
			<!-- Col 1: Brand & Company Registration -->
			<div>
				<?php if ( $mc_f_logo ) : ?>
					<div class="mc-footer-logo-box">
						<img src="<?php echo esc_url( $mc_f_logo ); ?>" alt="<?php echo esc_attr( $s['clinic_name'] ); ?>">
					</div>
				<?php endif; ?>
				<p style="font-size:13.5px;line-height:1.65;margin:0;color:rgba(255,255,255,0.78);max-width:400px;">
					<?php echo esc_html( $mc_f_tag ); ?>
				</p>
				<div class="mc-footer-badges" style="margin-top:14px;">
					<?php if ( $ukrlp_img ) : ?>
						<img src="<?php echo esc_url( $ukrlp_img ); ?>" alt="UKRLP Reg. 10029319">
					<?php endif; ?>
					<?php if ( $sfh_img ) : ?>
						<img src="<?php echo esc_url( $sfh_img ); ?>" alt="Skills for Health NOS">
					<?php endif; ?>
				</div>
			</div>

			<!-- Col 2: Compliance & Policies (Managed via Appearance -> Menus -> Footer Navigation) -->
			<div>
				<h4><?php echo esc_html( $mc_f_col2 ); ?></h4>
				<ul>
					<?php
					$mc_f_locs  = get_nav_menu_locations();
					$mc_f_items = ( ! empty( $mc_f_locs['footer'] ) ) ? wp_get_nav_menu_items( $mc_f_locs['footer'] ) : false;
					if ( is_array( $mc_f_items ) && ! empty( $mc_f_items ) ) :
						foreach ( $mc_f_items as $f_item ) :
							?>
							<li><a href="<?php echo esc_url( $f_item->url ); ?>"><?php echo esc_html( $f_item->title ); ?></a></li>
							<?php
						endforeach;
					else :
						?>
						<li><a href="<?php echo esc_url( mc_get_page_url( 'maxis-privacy-policy' ) ); ?>">Privacy Policy</a></li>
						<li><a href="<?php echo esc_url( mc_get_page_url( 'maxishealthcare-terms-conditions' ) ); ?>">Terms &amp; Conditions</a></li>
						<li><a href="<?php echo esc_url( mc_get_page_url( 'hundred-percent-guarantee' ) ); ?>">100% Refund Policy &amp; Guarantee</a></li>
						<li><a href="<?php echo esc_url( mc_get_page_url( 'paypal-payments' ) ); ?>">Secure PayPal Payments</a></li>
					<?php endif; ?>
				</ul>
			</div>

			<!-- Col 3: UK Clinic Contact -->
			<div>
				<h4><?php echo esc_html( $mc_f_col3 ); ?></h4>
				<ul>
					<li><a href="tel:<?php echo esc_attr( $phone_href ); ?>" data-track-tel="1">📞 <?php echo esc_html( $s['phone_primary'] ); ?></a></li>
					<li><a href="mailto:<?php echo esc_attr( $s['email_clinic'] ); ?>">✉ <?php echo esc_html( $s['email_clinic'] ); ?></a></li>
					<li style="font-size:13.5px;">📍 <?php echo esc_html( $s['address_line'] ); ?><br><small style="opacity:0.75;"><?php echo esc_html( $s['stations_note'] ); ?></small></li>
				</ul>
			</div>
		</div>

		<!-- Accepted Payment Tiles Bar -->
		<div class="mc-footer-midbar mc-footer-midbar-clean">
			<span class="mc-footer-reg-note">🛡 <?php echo esc_html( $s['ukrlp_number'] ); ?> · 100% SSL Encrypted PayPal &amp; Card Checkout</span>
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

		<!-- Final Compliance Copyright Row -->
		<div class="mc-footer-bottom">
			<span><?php echo esc_html( $mc_f_copy ); ?></span>
			<div style="display:flex;gap:16px;flex-wrap:wrap;align-items:center;">
				<a href="<?php echo esc_url( mc_get_page_url( 'maxis-privacy-policy' ) ); ?>">Privacy Policy</a>
				<a href="<?php echo esc_url( mc_get_page_url( 'maxishealthcare-terms-conditions' ) ); ?>">Terms &amp; Conditions</a>
				<a href="<?php echo esc_url( mc_get_page_url( 'hundred-percent-guarantee' ) ); ?>">Refund Policy</a>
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

<!-- Floating WhatsApp Quick-Contact Button (No Duplicate Phone CTA — Phone Is Always in Sticky Header / Mobile Bar) -->
<?php
$show_float_wa = ( '1' === (string) ( $s['float_whatsapp_enabled'] ?? '1' ) ) && ! empty( $wa_num );
if ( $show_float_wa ) :
	?>
	<div class="mc-float-stack" aria-label="Quick Contact Actions">
		<a class="mc-wa-float" href="<?php echo esc_url( $wa_url ); ?>" target="_blank" rel="noopener" aria-label="Chat on WhatsApp">
			<svg width="17" height="17" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true"><path d="M20.52 3.48A11.82 11.82 0 0 0 12.06 0C5.5 0 .16 5.34.16 11.9c0 2.1.55 4.15 1.6 5.95L0 24l6.33-1.66a11.86 11.86 0 0 0 5.73 1.46h.01c6.56 0 11.9-5.34 11.9-11.9 0-3.18-1.24-6.17-3.45-8.42zM12.07 21.8h-.01a9.87 9.87 0 0 1-5.04-1.38l-.36-.21-3.76.99 1-3.66-.24-.38a9.86 9.86 0 0 1-1.51-5.26c0-5.45 4.44-9.89 9.9-9.89 2.64 0 5.13 1.03 7 2.9a9.83 9.83 0 0 1 2.9 7c0 5.46-4.44 9.89-9.88 9.89zm5.42-7.4c-.3-.15-1.76-.87-2.03-.97-.27-.1-.47-.15-.67.15-.2.3-.77.97-.94 1.17-.17.2-.35.22-.64.07-.3-.15-1.25-.46-2.38-1.47-.88-.78-1.47-1.75-1.64-2.05-.17-.3-.02-.46.13-.61.13-.13.3-.35.45-.52.15-.17.2-.3.3-.5.1-.2.05-.37-.02-.52-.07-.15-.67-1.61-.92-2.21-.24-.58-.49-.5-.67-.51h-.57c-.2 0-.52.07-.8.37-.27.3-1.04 1.02-1.04 2.48s1.07 2.88 1.22 3.08c.15.2 2.1 3.21 5.09 4.5.71.31 1.27.49 1.7.63.71.23 1.36.2 1.87.12.57-.09 1.76-.72 2.01-1.41.25-.7.25-1.29.17-1.42-.07-.12-.27-.2-.57-.35z"/></svg>
			<span>WhatsApp</span>
		</a>
	</div>
<?php endif; ?>

<!-- Mobile Sticky Bar ("Call Now" + "Check Dates & Prices") -->
<div class="mc-mobile-sticky-bar" role="region" aria-label="Quick Mobile Actions">
	<a class="mc-btn mc-btn-outline mc-btn-sm" href="tel:<?php echo esc_attr( $phone_href ); ?>" data-track-tel="1">
		<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
		<span>Call Now</span>
	</a>
	<?php if ( $is_ppc ) : ?>
		<a class="mc-btn mc-btn-primary mc-btn-sm" href="#ppc-schedule">
			<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
			<span>Check Dates &amp; Prices</span>
		</a>
	<?php else : ?>
		<a class="mc-btn mc-btn-primary mc-btn-sm" href="<?php echo esc_url( mc_get_page_url( 'book-your-clinic-slot' ) ); ?>">
			<svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
			<span>Check Dates &amp; Prices</span>
		</a>
	<?php endif; ?>
</div>

<?php wp_footer(); ?>
</body>
</html>
