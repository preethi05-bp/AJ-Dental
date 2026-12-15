<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$cfg        = aj_clinic_config();
$treatments = get_posts(
	array(
		'post_type'      => 'aj_treatment',
		'post_status'    => 'publish',
		'posts_per_page' => 8,
		'orderby'        => 'menu_order',
		'order'          => 'ASC',
	)
);
$modal_title = aj_mod( 'aj_modal_heading', 'Schedule Your Visit' );
?>
</main>

<footer class="site-footer">
	<div class="container">
		<div class="footer-grid">
			<div>
				<div style="display:flex;align-items:center;gap:0.8rem;margin-bottom:1rem;">
					<span class="brand-lockup__mark">
						<svg width="24" height="24" viewBox="0 0 48 48" fill="none" aria-hidden="true">
							<path d="M15.5 11.5C11 11.5 8 15.8 8 21.2C8 26.2 10.6 30.8 12.7 36C13.7 38.6 15 40.5 16.6 40.5C18.3 40.5 19.2 38 20.3 34.4C21.3 31.3 22.5 29.8 24 29.8C25.5 29.8 26.7 31.3 27.7 34.4C28.8 38 29.7 40.5 31.4 40.5C33 40.5 34.3 38.6 35.3 36C37.4 30.8 40 26.2 40 21.2C40 15.8 37 11.5 32.5 11.5C29.4 11.5 27.2 13 24 13C20.8 13 18.6 11.5 15.5 11.5Z" stroke="#E2C799" stroke-width="2.2"/>
						</svg>
					</span>
					<div>
						<div style="font-family:var(--font-display);font-size:1.35rem;color:#F7F3EC;font-weight:600;"><?php echo esc_html( $cfg['name'] ); ?></div>
						<div style="font-size:0.72rem;letter-spacing:0.14em;text-transform:uppercase;color:#E2C799;">West Tambaram, Chennai</div>
					</div>
				</div>
				<p style="font-size:0.9rem;line-height:1.7;color:var(--aj-ivory-muted);margin-bottom:1.25rem;">
					<?php echo esc_html( $cfg['footer_summary'] ); ?>
				</p>
				<div style="display:flex;flex-wrap:wrap;gap:0.65rem;">
					<a href="<?php echo esc_url( aj_whatsapp_url() ); ?>" target="_blank" rel="noopener noreferrer" class="btn btn--whatsapp btn--sm">WhatsApp Clinic</a>
					<a href="<?php echo esc_url( $cfg['instagram_url'] ); ?>" target="_blank" rel="noopener noreferrer" class="btn btn--outline-dark btn--sm"><?php echo esc_html( $cfg['instagram_handle'] ); ?></a>
				</div>
			</div>

			<div>
				<h3 class="footer-heading"><?php esc_html_e( 'Clinical Treatments', 'aj-dental-premium' ); ?></h3>
				<ul class="footer-links">
					<?php foreach ( $treatments as $tr ) : ?>
						<li><a href="<?php echo esc_url( get_permalink( $tr->ID ) ); ?>"><?php echo esc_html( $tr->post_title ); ?></a></li>
					<?php endforeach; ?>
					<li><a href="<?php echo esc_url( get_post_type_archive_link( 'aj_treatment' ) ); ?>" style="color:#E2C799;font-weight:600;">All 12 Treatments →</a></li>
				</ul>
			</div>

			<div>
				<h3 class="footer-heading"><?php esc_html_e( 'Clinic Navigation', 'aj-dental-premium' ); ?></h3>
				<ul class="footer-links">
					<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
					<li><a href="<?php echo esc_url( aj_get_page_url_by_slug( 'about', '/about/' ) ); ?>">About <?php echo esc_html( $cfg['director'] ); ?></a></li>
					<li><a href="<?php echo esc_url( get_post_type_archive_link( 'aj_visiting_dentist' ) ); ?>">Visiting Dentists Directory</a></li>
					<li><a href="<?php echo esc_url( aj_get_page_url_by_slug( 'riyas-pedo-care', '/riyas-pedo-care/' ) ); ?>">Riya&apos;s Pedo Care</a></li>
					<li><a href="<?php echo esc_url( aj_get_page_url_by_slug( 'dental-tourism', '/dental-tourism/' ) ); ?>">International Dental Tourism</a></li>
					<li><a href="<?php echo esc_url( aj_get_page_url_by_slug( 'gallery', '/gallery/' ) ); ?>">Clinic Gallery &amp; Clinical Cases</a></li>
					<li><a href="<?php echo esc_url( aj_get_page_url_by_slug( 'faq', '/faq/' ) ); ?>">Frequently Asked Questions</a></li>
					<li><a href="<?php echo esc_url( aj_get_page_url_by_slug( 'contact', '/contact/' ) ); ?>">Contact &amp; Directions</a></li>
				</ul>
			</div>

			<div>
				<h3 class="footer-heading"><?php esc_html_e( 'Clinic Location & Hours', 'aj-dental-premium' ); ?></h3>
				<ul class="footer-links" style="gap:0.85rem;">
					<li><?php echo esc_html( $cfg['address'] ); ?></li>
					<li>
						<a href="<?php echo esc_attr( aj_tel_href( $cfg['primary_phone'] ) ); ?>"><?php echo esc_html( $cfg['primary_phone'] ); ?></a><br/>
						<a href="<?php echo esc_attr( aj_tel_href( $cfg['secondary_phone'] ) ); ?>"><?php echo esc_html( $cfg['secondary_phone'] ); ?></a>
					</li>
					<li>
						<a href="mailto:<?php echo esc_attr( $cfg['primary_email'] ); ?>"><?php echo esc_html( $cfg['primary_email'] ); ?></a><br/>
						<a href="mailto:<?php echo esc_attr( $cfg['secondary_email'] ); ?>"><?php echo esc_html( $cfg['secondary_email'] ); ?></a>
					</li>
					<li>
						<?php echo esc_html( $cfg['hours_mon_sat'] ); ?><br/>
						<?php echo esc_html( $cfg['hours_sunday'] ); ?>
					</li>
				</ul>
			</div>
		</div>

		<div class="footer-disclaimer">
			<strong><?php esc_html_e( 'Medical & Clinical Disclaimer:', 'aj-dental-premium' ); ?></strong>
			<?php echo esc_html( $cfg['footer_disclaimer'] ); ?>
		</div>

		<div class="footer-bottom">
			<span>© <?php echo esc_html( gmdate( 'Y' ) . ' ' . $cfg['name'] ); ?>. All rights reserved.</span>
			<div style="display:flex;flex-wrap:wrap;gap:1.25rem;">
				<a href="<?php echo esc_url( aj_get_page_url_by_slug( 'privacy-policy', '/privacy-policy/' ) ); ?>">Privacy Policy</a>
				<a href="<?php echo esc_url( aj_get_page_url_by_slug( 'terms-of-service', '/terms-of-service/' ) ); ?>">Terms &amp; Medical Disclaimer</a>
				<a href="<?php echo esc_url( aj_get_page_url_by_slug( 'sitemap', '/sitemap/' ) ); ?>">Sitemap</a>
			</div>
		</div>
	</div>
</footer>

<a href="<?php echo esc_url( aj_whatsapp_url() ); ?>" target="_blank" rel="noopener noreferrer" class="floating-whatsapp" aria-label="Chat on WhatsApp">
	<span>WhatsApp Clinic</span>
</a>

<nav class="mobile-quickbar" aria-label="<?php esc_attr_e( 'Quick Mobile Actions', 'aj-dental-premium' ); ?>">
	<button type="button" class="mobile-quickbar__btn mobile-quickbar__btn--primary" data-open-booking>Book</button>
	<a href="<?php echo esc_attr( aj_tel_href( $cfg['primary_phone'] ) ); ?>" class="mobile-quickbar__btn">Call</a>
	<a href="<?php echo esc_url( aj_whatsapp_url() ); ?>" target="_blank" rel="noopener noreferrer" class="mobile-quickbar__btn mobile-quickbar__btn--wa">WhatsApp</a>
</nav>

<!-- Global Appointment Modal -->
<div id="aj-booking-modal" class="modal-backdrop" role="dialog" aria-modal="true" aria-labelledby="aj-modal-title" hidden>
	<div class="modal-panel">
		<button type="button" class="modal-close" data-modal-close aria-label="<?php esc_attr_e( 'Close appointment booking modal', 'aj-dental-premium' ); ?>">✕</button>
		<span class="eyebrow"><?php esc_html_e( 'West Tambaram Reception', 'aj-dental-premium' ); ?></span>
		<h2 id="aj-modal-title" style="margin-bottom:0.45rem;"><?php echo esc_html( $modal_title ); ?></h2>
		<p style="color:var(--aj-ink-secondary);margin-bottom:1.35rem;font-size:0.94rem;">
			<?php esc_html_e( 'Request a morning (9:00 AM – 1:30 PM) or evening (4:30 PM – 9:00 PM) consultation slot. Our reception team will confirm your visit shortly.', 'aj-dental-premium' ); ?>
		</p>
		<?php echo aj_dental_render_enquiry_form( 'appointment', 'General Dental Checkup' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	</div>
</div>

<!-- Global Gallery Lightbox Modal -->
<div id="aj-lightbox" class="modal-backdrop" role="dialog" aria-modal="true" aria-label="<?php esc_attr_e( 'Gallery image lightbox', 'aj-dental-premium' ); ?>" hidden>
	<div class="modal-panel" style="width:min(100%,820px);padding:1.35rem;background:#14191D;color:#F7F3EC;border-color:rgba(226,199,153,0.28);">
		<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.9rem;">
			<div>
				<span id="aj-lb-cat" style="font-size:0.72rem;text-transform:uppercase;letter-spacing:0.1em;color:#E2C799;"></span>
				<h3 id="aj-lb-title" style="color:#F7F3EC;font-size:1.45rem;"></h3>
			</div>
			<button type="button" data-lb-close aria-label="<?php esc_attr_e( 'Close lightbox', 'aj-dental-premium' ); ?>" style="width:40px;height:40px;border-radius:50%;border:1px solid rgba(255,255,255,0.2);background:rgba(255,255,255,0.08);color:#F7F3EC;display:grid;place-items:center;">✕</button>
		</div>
		<div style="border-radius:14px;overflow:hidden;background:#0B0E11;max-height:62vh;display:grid;place-items:center;">
			<img id="aj-lb-img" src="" alt="" style="max-height:62vh;width:auto;object-fit:contain;" />
		</div>
		<div style="display:flex;justify-content:space-between;align-items:center;gap:1rem;margin-top:1rem;flex-wrap:wrap;">
			<p id="aj-lb-caption" style="font-size:0.88rem;color:var(--aj-ivory-secondary);margin:0;"></p>
			<div style="display:flex;gap:0.5rem;">
				<button type="button" class="btn btn--outline-dark btn--sm" data-lb-prev>‹ Prev</button>
				<button type="button" class="btn btn--outline-dark btn--sm" data-lb-next>Next ›</button>
			</div>
		</div>
	</div>
</div>

<?php wp_footer(); ?>
</body>
</html>
