<?php
/**
 * Helper functions & verified clinic defaults for AJ Dental Premium Theme.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function aj_mod( $key, $default = '' ) {
	return get_theme_mod( $key, $default );
}

function aj_clinic_config() {
	return array(
		'name'               => aj_mod( 'aj_clinic_name', 'AJ Multispeciality Dental Clinic' ),
		'director'           => aj_mod( 'aj_director_name', 'Dr. Mercy Sakthivel' ),
		'director_role'      => aj_mod( 'aj_director_role', 'Managing Director & Dental Surgeon' ),
		'director_bio'       => aj_mod(
			'aj_director_bio',
			'Dr. Mercy Sakthivel leads the clinical philosophy and patient care standards at AJ Multispeciality Dental Clinic. Known for her gentle chairside manner, thorough diagnostic explanations, and active listening, she ensures that every patient—from young children to seniors requiring restorative care—feels genuinely heard and cared for.'
		),
		'director_photo'     => aj_mod( 'aj_director_photo', AJ_THEME_URI . '/assets/images/clinic-dr-mercy-portrait.webp' ),
		'address'            => aj_mod( 'aj_clinic_address', '#54, First Floor, Indane - Pattammal Gas Agency, Mudichur Road, West Tambaram, Tambaram, Chennai - 600045, Tamil Nadu, India' ),
		'primary_phone'      => aj_mod( 'aj_primary_phone', '+91 99766 75353' ),
		'secondary_phone'    => aj_mod( 'aj_secondary_phone', '+91 73972 32369' ),
		'whatsapp_number'    => preg_replace( '/[^\d]/', '', aj_mod( 'aj_whatsapp_number', '919976675353' ) ),
		'whatsapp_prefill'   => aj_mod( 'aj_whatsapp_prefill', 'Hello AJ Multispeciality Dental Clinic, I would like to enquire about an appointment.' ),
		'primary_email'      => aj_mod( 'aj_primary_email', 'clinicajdental@gmail.com' ),
		'secondary_email'    => aj_mod( 'aj_secondary_email', 'mercydentist1999@gmail.com' ),
		'hours_mon_sat'      => aj_mod( 'aj_hours_mon_sat', 'Mon – Sat: 9:00 AM – 1:30 PM & 4:30 PM – 9:00 PM' ),
		'hours_sunday'       => aj_mod( 'aj_hours_sunday', 'Sunday: By Appointment' ),
		'instagram_url'      => aj_mod( 'aj_instagram_url', 'https://www.instagram.com/a.j.dentalcare?igsh=NHA1MHRiZWF5enVm' ),
		'instagram_handle'   => aj_mod( 'aj_instagram_handle', '@a.j.dentalcare' ),
		'maps_embed_url'     => aj_mod( 'aj_maps_embed_url', 'https://www.google.com/maps?q=AJ+Multispeciality+Dental+Clinic,+54+Mudichur+Road,+West+Tambaram,+Chennai+600045&output=embed' ),
		'maps_directions'    => aj_mod( 'aj_maps_directions_url', 'https://www.google.com/maps/dir/?api=1&destination=AJ+Multispeciality+Dental+Clinic+54+Mudichur+Road+West+Tambaram+Chennai+600045' ),
		'footer_summary'     => aj_mod( 'aj_footer_summary', 'Ethical, patient-centric dental healthcare in West Tambaram, Chennai. Blending modern clinical dentistry, Class-B autoclave sterilization, and gentle family care for every smile.' ),
		'footer_disclaimer'  => aj_mod( 'aj_footer_disclaimer', 'Information published on this website is for general educational awareness and appointment enquiry facilitation only. It does not constitute a definitive medical diagnosis, dental prognosis, or substitute for an in-person clinical examination and diagnostic radiography by a qualified dental surgeon. Treatment plans and outcomes vary per individual.' ),
	);
}

function aj_whatsapp_url( $custom_text = '' ) {
	$cfg  = aj_clinic_config();
	$text = $custom_text ? $custom_text : $cfg['whatsapp_prefill'];
	return 'https://api.whatsapp.com/send/?phone=' . rawurlencode( $cfg['whatsapp_number'] ) . '&text=' . rawurlencode( $text );
}

function aj_tel_href( $phone ) {
	return 'tel:' . preg_replace( '/[^\d+]/', '', $phone );
}

function aj_asset_image_or_thumb( $post_id, $meta_key, $fallback_file ) {
	if ( $post_id && has_post_thumbnail( $post_id ) ) {
		return get_the_post_thumbnail_url( $post_id, 'large' );
	}
	$meta_file = $post_id ? get_post_meta( $post_id, $meta_key, true ) : '';
	$file      = $meta_file ? $meta_file : $fallback_file;
	return $file ? AJ_THEME_URI . '/assets/images/' . ltrim( $file, '/' ) : '';
}

function aj_get_page_url_by_slug( $slug, $fallback = '/' ) {
	$page = get_page_by_path( $slug );
	if ( $page ) {
		return get_permalink( $page );
	}
	return home_url( $fallback );
}

/**
 * Reusable PHP Renderer for Enquiry / Appointment Form (used by templates & plugin shortcodes).
 */
function aj_dental_render_enquiry_form( $mode = 'appointment', $default_treatment = 'General Dental Checkup' ) {
	$options = apply_filters(
		'aj_dental_treatment_options',
		array(
			'General Dental Checkup',
			'Dental Implants',
			'Clear Aligners & Braces',
			'Root Canal Treatment',
			'Crowns & Fixed Bridges',
			'Teeth Whitening & Cosmetic Dentistry',
			"Riya's Pedo Care (Child Dentistry)",
			'Gum Treatments & Flap Surgery',
			'Oral Surgery & Wisdom Teeth',
			'Dental Trauma Care',
			'Complete & Partial Dentures',
			'Scaling & Polishing',
			'International Dental Tourism Consultation',
		)
	);
	$time_slots = array(
		'Morning Session (9:00 AM – 1:30 PM)',
		'Evening Session (4:30 PM – 9:00 PM)',
		'Sunday (By Prior Appointment)',
		'Any Convenient Slot',
	);
	$uid      = wp_unique_id( 'ajform-' );
	$today    = current_time( 'Y-m-d' );
	$btn_text = ( 'tourism' === $mode )
		? __( 'Submit International Consultation Enquiry', 'aj-dental-premium' )
		: __( 'Request Appointment Slot', 'aj-dental-premium' );

	ob_start();
	?>
	<form class="aj-enquiry-form" data-aj-enquiry-form novalidate>
		<input type="hidden" name="mode" value="<?php echo esc_attr( $mode ); ?>" />
		<div class="sr-only" aria-hidden="true">
			<label for="<?php echo esc_attr( $uid ); ?>-hp"><?php esc_html_e( 'Leave this field blank', 'aj-dental-premium' ); ?></label>
			<input id="<?php echo esc_attr( $uid ); ?>-hp" type="text" name="website_hp" tabindex="-1" autocomplete="off" />
		</div>

		<div class="alert" data-form-status role="status" aria-live="polite" hidden style="margin-bottom:1.1rem;"></div>

		<div class="form-grid">
			<div class="form-field">
				<label class="form-label" for="<?php echo esc_attr( $uid ); ?>-name"><?php esc_html_e( 'Patient Full Name *', 'aj-dental-premium' ); ?></label>
				<input id="<?php echo esc_attr( $uid ); ?>-name" type="text" name="fullName" class="form-control" placeholder="<?php esc_attr_e( 'Your full name', 'aj-dental-premium' ); ?>" required />
				<span class="form-error" data-err="fullName"></span>
			</div>

			<div class="form-field">
				<label class="form-label" for="<?php echo esc_attr( $uid ); ?>-phone"><?php esc_html_e( 'Phone / WhatsApp Number *', 'aj-dental-premium' ); ?></label>
				<input id="<?php echo esc_attr( $uid ); ?>-phone" type="tel" name="phone" class="form-control" placeholder="+91 9XXXX XXXXX" required />
				<span class="form-error" data-err="phone"></span>
			</div>

			<?php if ( 'tourism' === $mode ) : ?>
				<div class="form-field">
					<label class="form-label" for="<?php echo esc_attr( $uid ); ?>-country"><?php esc_html_e( 'Country of Residence *', 'aj-dental-premium' ); ?></label>
					<input id="<?php echo esc_attr( $uid ); ?>-country" type="text" name="country" class="form-control" placeholder="<?php esc_attr_e( 'e.g., UAE, UK, USA, Singapore', 'aj-dental-premium' ); ?>" required />
					<span class="form-error" data-err="country"></span>
				</div>
			<?php endif; ?>

			<div class="form-field">
				<label class="form-label" for="<?php echo esc_attr( $uid ); ?>-email">
					<?php echo ( 'tourism' === $mode ) ? esc_html__( 'Email Address *', 'aj-dental-premium' ) : esc_html__( 'Email Address (Optional)', 'aj-dental-premium' ); ?>
				</label>
				<input id="<?php echo esc_attr( $uid ); ?>-email" type="email" name="email" class="form-control" placeholder="you@example.com" <?php echo ( 'tourism' === $mode ) ? 'required' : ''; ?> />
				<span class="form-error" data-err="email"></span>
			</div>

			<div class="form-field">
				<label class="form-label" for="<?php echo esc_attr( $uid ); ?>-treatment"><?php esc_html_e( 'Treatment of Interest', 'aj-dental-premium' ); ?></label>
				<select id="<?php echo esc_attr( $uid ); ?>-treatment" name="treatment" class="form-control">
					<?php foreach ( $options as $opt ) : ?>
						<option value="<?php echo esc_attr( $opt ); ?>" <?php selected( $default_treatment, $opt ); ?>>
							<?php echo esc_html( $opt ); ?>
						</option>
					<?php endforeach; ?>
				</select>
			</div>

			<?php if ( 'tourism' === $mode ) : ?>
				<div class="form-field">
					<label class="form-label" for="<?php echo esc_attr( $uid ); ?>-travel"><?php esc_html_e( 'Approximate Planned Visit Period', 'aj-dental-premium' ); ?></label>
					<input id="<?php echo esc_attr( $uid ); ?>-travel" type="text" name="travelPeriod" class="form-control" placeholder="<?php esc_attr_e( 'e.g., February 2027 (2 weeks)', 'aj-dental-premium' ); ?>" />
				</div>
			<?php else : ?>
				<div class="form-field">
					<label class="form-label" for="<?php echo esc_attr( $uid ); ?>-date"><?php esc_html_e( 'Preferred Date', 'aj-dental-premium' ); ?></label>
					<input id="<?php echo esc_attr( $uid ); ?>-date" type="date" name="preferredDate" min="<?php echo esc_attr( $today ); ?>" class="form-control" />
				</div>

				<div class="form-field">
					<label class="form-label" for="<?php echo esc_attr( $uid ); ?>-time"><?php esc_html_e( 'Preferred Time Slot', 'aj-dental-premium' ); ?></label>
					<select id="<?php echo esc_attr( $uid ); ?>-time" name="preferredTime" class="form-control">
						<?php foreach ( $time_slots as $slot ) : ?>
							<option value="<?php echo esc_attr( $slot ); ?>"><?php echo esc_html( $slot ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>
			<?php endif; ?>

			<div class="form-field form-field--full">
				<label class="form-label" for="<?php echo esc_attr( $uid ); ?>-notes"><?php esc_html_e( 'Brief Dental Concern or Note (Optional — avoid sensitive medical history)', 'aj-dental-premium' ); ?></label>
				<textarea id="<?php echo esc_attr( $uid ); ?>-notes" name="notes" class="form-control" placeholder="<?php esc_attr_e( 'Share your dental question, concern, or preferred visiting dentist.', 'aj-dental-premium' ); ?>"></textarea>
			</div>

			<div class="form-field form-field--full">
				<label class="form-consent">
					<input type="checkbox" name="consent" value="1" />
					<span><?php esc_html_e( 'I authorize AJ Multispeciality Dental Clinic to contact me via phone, WhatsApp, or email to review and confirm this appointment request. *', 'aj-dental-premium' ); ?></span>
				</label>
				<span class="form-error" data-err="consent"></span>
			</div>

			<div class="form-field form-field--full" style="display:flex;flex-wrap:wrap;gap:0.75rem;margin-top:0.35rem;">
				<button type="submit" class="btn btn--primary"><?php echo esc_html( $btn_text ); ?></button>
				<a href="<?php echo esc_url( aj_whatsapp_url() ); ?>" target="_blank" rel="noopener noreferrer" class="btn btn--whatsapp">
					<?php esc_html_e( 'Send via WhatsApp', 'aj-dental-premium' ); ?>
				</a>
			</div>
		</div>

		<p style="font-size:0.78rem;color:var(--aj-ink-muted);margin-top:0.9rem;">
			<?php esc_html_e( 'Note: Online submissions are requests until clinic reception confirms your appointment slot.', 'aj-dental-premium' ); ?>
		</p>
	</form>
	<?php
	return ob_get_clean();
}

/**
 * Reusable Visiting Dentist Card Renderer.
 */
function aj_dental_render_dentist_card( $post_id ) {
	$is_demo  = get_post_meta( $post_id, '_aj_dentist_is_demo', true );
	$featured = get_post_meta( $post_id, '_aj_dentist_featured', true );
	$qual     = get_post_meta( $post_id, '_aj_dentist_qualifications', true );
	$spec     = get_post_meta( $post_id, '_aj_dentist_specialization', true );
	$exp      = get_post_meta( $post_id, '_aj_dentist_experience', true );
	$reg      = get_post_meta( $post_id, '_aj_dentist_reg_number', true );
	$days     = get_post_meta( $post_id, '_aj_dentist_visiting_days', true );
	$timings  = get_post_meta( $post_id, '_aj_dentist_timings', true );
	$terms    = wp_get_post_terms( $post_id, 'aj_dentist_specialty', array( 'fields' => 'slugs' ) );
	$cat_attr = ! is_wp_error( $terms ) ? implode( '|', $terms ) : '';
	?>
	<article class="dentist-card" data-categories="<?php echo esc_attr( $cat_attr ); ?>" data-reveal>
		<div class="dentist-card__portrait">
			<?php if ( '1' === $is_demo ) : ?>
				<span class="demo-badge dentist-card__demo-corner"><?php esc_html_e( 'DEMO / SAMPLE', 'aj-dental-premium' ); ?></span>
			<?php endif; ?>

			<?php if ( has_post_thumbnail( $post_id ) ) : ?>
				<?php echo get_the_post_thumbnail( $post_id, 'medium_large', array( 'style' => 'width:100%;height:100%;object-fit:cover;position:absolute;inset:0;' ) ); ?>
			<?php else : ?>
				<svg width="118" height="118" viewBox="0 0 120 120" fill="none" aria-hidden="true">
					<circle cx="60" cy="60" r="56" fill="#FFFFFF" stroke="#235c6d" stroke-opacity="0.28" stroke-width="1.5" />
					<circle cx="60" cy="46" r="18" fill="#235c6d" fill-opacity="0.14" stroke="#235c6d" stroke-width="1.6" />
					<path d="M28 96 C32 76, 46 68, 60 68 C74 68, 88 76, 92 96" fill="#235c6d" fill-opacity="0.1" stroke="#235c6d" stroke-width="1.6" stroke-linecap="round" />
				</svg>
			<?php endif; ?>
		</div>
		<div class="dentist-card__body">
			<div style="display:flex;justify-content:space-between;align-items:center;gap:8px;flex-wrap:wrap;">
				<h3 class="dentist-card__name" style="font-size:1.55rem;"><?php echo esc_html( get_the_title( $post_id ) ); ?></h3>
				<?php if ( '1' === $featured ) : ?>
					<span style="font-size:0.7rem;font-weight:700;padding:0.2rem 0.65rem;border-radius:99px;background:var(--aj-champagne-soft);color:var(--aj-champagne-text);">
						<?php esc_html_e( 'Featured', 'aj-dental-premium' ); ?>
					</span>
				<?php endif; ?>
			</div>
			<?php if ( $qual ) : ?>
				<div class="dentist-card__qual"><?php echo esc_html( $qual ); ?></div>
			<?php endif; ?>
			<div class="dentist-card__meta">
				<?php if ( $spec ) : ?><span><strong><?php esc_html_e( 'Specialization:', 'aj-dental-premium' ); ?></strong> <?php echo esc_html( $spec ); ?></span><?php endif; ?>
				<?php if ( $exp ) : ?><span><strong><?php esc_html_e( 'Experience:', 'aj-dental-premium' ); ?></strong> <?php echo esc_html( $exp ); ?></span><?php endif; ?>
				<?php if ( $days ) : ?><span><strong><?php esc_html_e( 'Visiting Days:', 'aj-dental-premium' ); ?></strong> <?php echo esc_html( $days ); ?></span><?php endif; ?>
				<?php if ( $timings ) : ?><span><strong><?php esc_html_e( 'Timings:', 'aj-dental-premium' ); ?></strong> <?php echo esc_html( $timings ); ?></span><?php endif; ?>
				<?php if ( $reg ) : ?><span><strong><?php esc_html_e( 'Reg. No:', 'aj-dental-premium' ); ?></strong> <code><?php echo esc_html( $reg ); ?></code></span><?php endif; ?>
			</div>
			<div style="margin-top:auto;display:flex;justify-content:space-between;align-items:center;gap:0.75rem;padding-top:0.9rem;border-top:1px solid var(--aj-border);">
				<a href="<?php echo esc_url( get_permalink( $post_id ) ); ?>" class="link-arrow">
					<?php esc_html_e( 'View Profile →', 'aj-dental-premium' ); ?>
				</a>
				<button type="button" class="btn btn--obsidian btn--sm" data-open-booking data-treatment="General Dental Checkup" data-notes="<?php echo esc_attr( 'Appointment enquiry regarding ' . get_the_title( $post_id ) ); ?>">
					<?php esc_html_e( 'Enquire', 'aj-dental-premium' ); ?>
				</button>
			</div>
		</div>
	</article>
	<?php
}
