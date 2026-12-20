<?php
/**
 * Front Page Template — Interactive 3D Hero + Modular Customizer Sections.
 */
get_header();
$cfg = aj_clinic_config();
?>

<section id="aj-hero-stage" class="hero-stage">
	<div class="container hero-grid">
		<div>
			<div class="hero-location-pill">
				<span class="hero-location-pill__dot" aria-hidden="true"></span>
				<span><?php echo esc_html( aj_mod( 'aj_hero_location', 'Trusted Multispeciality Dental Care in West Tambaram' ) ); ?></span>
			</div>

			<div class="hero-clinic-kicker"><?php echo esc_html( aj_mod( 'aj_hero_kicker', $cfg['name'] . ' • Mudichur Road' ) ); ?></div>

			<h1 class="hero-headline"><?php echo esc_html( aj_mod( 'aj_hero_heading', 'Looking for the Best Dental Clinic in West Tambaram?' ) ); ?></h1>

			<p class="hero-lead">
				<?php echo esc_html( aj_mod( 'aj_hero_description', "Discover comprehensive dental care at AJ Multispeciality Dental Clinic, West Tambaram. From dental implants and root canal treatments to braces, clear aligners, and children's dentistry at Riya's Pedo Care, explore attentive care in one convenient Mudichur Road location." ) ); ?>
			</p>

			<div class="hero-actions">
				<button type="button" class="btn btn--primary" data-open-booking>
					<?php echo esc_html( aj_mod( 'aj_hero_cta_primary', 'Book Your Appointment' ) ); ?>
				</button>
				<a href="<?php echo esc_url( get_post_type_archive_link( 'aj_treatment' ) ); ?>" class="btn btn--outline-dark">
					<?php echo esc_html( aj_mod( 'aj_hero_cta_sec', 'Explore Our Treatments' ) ); ?> →
				</a>
				<a href="<?php echo esc_url( aj_whatsapp_url() ); ?>" target="_blank" rel="noopener noreferrer" class="btn btn--whatsapp">
					WhatsApp
				</a>
			</div>

			<p class="hero-location-note" style="font-size:0.88rem;color:rgba(247,243,236,0.82);margin:-0.5rem 0 1.35rem;"><?php esc_html_e( 'Conveniently located on Mudichur Road, West Tambaram, Chennai - 600045.', 'aj-dental-premium' ); ?></p>

			<div class="hero-trust-row">
				<div class="hero-trust-item">
					<span class="hero-trust-item__title"><?php esc_html_e( 'Class-B Autoclaving', 'aj-dental-premium' ); ?></span>
					<span class="hero-trust-item__sub"><?php esc_html_e( 'Strict Sterilization Protocol', 'aj-dental-premium' ); ?></span>
				</div>
				<div class="hero-trust-item">
					<span class="hero-trust-item__title"><?php esc_html_e( "Riya's Pedo Care", 'aj-dental-premium' ); ?></span>
					<span class="hero-trust-item__sub"><?php esc_html_e( 'Gentle Child Dental Wing', 'aj-dental-premium' ); ?></span>
				</div>
				<div class="hero-trust-item">
					<span class="hero-trust-item__title"><?php esc_html_e( 'Dental Tourism', 'aj-dental-premium' ); ?></span>
					<span class="hero-trust-item__sub"><?php esc_html_e( '15–20 Mins from Airport', 'aj-dental-premium' ); ?></span>
				</div>
			</div>
		</div>

		<?php get_template_part( 'template-parts/hero-3d' ); ?>
	</div>
</section>

<?php get_template_part( 'template-parts/smile-divider', null, array( 'fill' => '#FAF7F2' ) ); ?>

<?php if ( aj_mod( 'aj_show_philosophy', true ) ) : ?>
<section class="section section--ivory">
	<div class="container">
		<div class="split-feature">
			<div data-reveal>
				<span class="eyebrow"><?php esc_html_e( 'Simple Answers About Our Clinic', 'aj-dental-premium' ); ?></span>
				<h2><?php esc_html_e( 'Where Can I Find a Dental Clinic in West Tambaram?', 'aj-dental-premium' ); ?></h2>
				<p class="section-lead">
					<?php esc_html_e( 'AJ Multispeciality Dental Clinic is located on Mudichur Road in West Tambaram, Chennai. We provide gentle dental care for children, adults, and seniors—from routine cleanings and root canals to implants, braces, and aligners. Contact us to ask about an appointment.', 'aj-dental-premium' ); ?>
				</p>
				<div class="clinical-thread" style="margin-top:1.8rem;">
					<div class="clinical-thread__node">
						<h3 style="font-size:1.35rem;margin-bottom:0.25rem;"><?php esc_html_e( 'Personalized Dental Care', 'aj-dental-premium' ); ?></h3>
						<p style="font-size:0.94rem;color:var(--aj-ink-secondary);margin:0;"><?php esc_html_e( 'Every mouth is unique. We formulate treatment recommendations tailored to your clinical anatomy and personal comfort.', 'aj-dental-premium' ); ?></p>
					</div>
					<div class="clinical-thread__node">
						<h3 style="font-size:1.35rem;margin-bottom:0.25rem;"><?php esc_html_e( 'Modern Technology', 'aj-dental-premium' ); ?></h3>
						<p style="font-size:0.94rem;color:var(--aj-ink-secondary);margin:0;"><?php esc_html_e( 'Digital intraoral imaging, precise rotary endodontic systems, and ultrasonic tools supporting minimally invasive care.', 'aj-dental-premium' ); ?></p>
					</div>
					<div class="clinical-thread__node">
						<h3 style="font-size:1.35rem;margin-bottom:0.25rem;"><?php esc_html_e( 'Family-Friendly Environment', 'aj-dental-premium' ); ?></h3>
						<p style="font-size:0.94rem;color:var(--aj-ink-secondary);margin:0;"><?php esc_html_e( "From toddlers visiting Riya's Pedo Care to seniors seeking restorative comfort, we serve every generation under one roof.", 'aj-dental-premium' ); ?></p>
					</div>
					<div class="clinical-thread__node">
						<h3 style="font-size:1.35rem;margin-bottom:0.25rem;"><?php esc_html_e( 'Convenient Clinic Hours', 'aj-dental-premium' ); ?></h3>
						<p style="font-size:0.94rem;color:var(--aj-ink-secondary);margin:0;"><?php esc_html_e( 'Located centrally on Mudichur Road, West Tambaram with morning and evening consulting hours.', 'aj-dental-premium' ); ?></p>
					</div>
				</div>
			</div>

			<div class="framed-photo" data-reveal style="aspect-ratio:4/3;">
				<?php echo aj_render_img( AJ_THEME_URI . '/assets/images/clinic-operatory-teal.webp', 'AJ Multispeciality Dental Clinic operatory room in West Tambaram', 635, 437, array( 'sizes' => '(max-width:768px) 92vw, 560px' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<div class="framed-photo__caption">
					<div class="framed-photo__caption-title"><?php esc_html_e( 'Clinical Precision & Hygiene', 'aj-dental-premium' ); ?></div>
					<div class="framed-photo__caption-sub"><?php esc_html_e( 'Digital diagnostics, rotary endodontics & sanitized operatories', 'aj-dental-premium' ); ?></div>
				</div>
			</div>
		</div>
	</div>
</section>
<?php endif; ?>

<?php if ( aj_mod( 'aj_show_treatments', true ) ) : ?>
<?php
$treatments = get_posts( array( 'post_type' => 'aj_treatment', 'post_status' => 'publish', 'posts_per_page' => 9, 'orderby' => 'menu_order', 'order' => 'ASC' ) );
// Build filter tabs strictly from the 9 homepage cards and omit empty International / Preventive tabs.
$excluded_home_cats = array( 'international', 'preventive' );
$home_terms         = array();
foreach ( $treatments as $tr_item ) {
	$tr_terms = wp_get_post_terms( $tr_item->ID, 'aj_treatment_category' );
	if ( ! is_wp_error( $tr_terms ) ) {
		foreach ( $tr_terms as $tr_term ) {
			if ( ! in_array( $tr_term->slug, $excluded_home_cats, true ) ) {
				$home_terms[ $tr_term->slug ] = $tr_term;
			}
		}
	}
}
ksort( $home_terms );
?>
<section class="section section--alabaster">
	<div class="container">
		<div class="section-header" data-reveal>
			<span class="eyebrow"><?php esc_html_e( 'Multispeciality Expertise', 'aj-dental-premium' ); ?></span>
			<h2><?php esc_html_e( 'Tailored Dental Treatments in Tambaram', 'aj-dental-premium' ); ?></h2>
			<p class="section-lead"><?php esc_html_e( 'Looking for a specific treatment? Choose a category below or open any guide to read plain-English answers about what it involves.', 'aj-dental-premium' ); ?></p>
		</div>

		<div class="filter-bar" data-filter-group="#aj-home-treatments .treatment-card" role="tablist">
			<button type="button" role="tab" aria-selected="true" class="filter-pill filter-pill--active" data-filter-value="all"><?php esc_html_e( 'All Treatments', 'aj-dental-premium' ); ?></button>
			<?php foreach ( $home_terms as $term ) : ?>
				<button type="button" role="tab" aria-selected="false" class="filter-pill" data-filter-value="<?php echo esc_attr( $term->slug ); ?>"><?php echo esc_html( $term->name ); ?></button>
			<?php endforeach; ?>
		</div>

		<div id="aj-home-treatments" class="grid-3">
			<?php foreach ( $treatments as $tr ) : ?>
				<?php get_template_part( 'template-parts/treatment-card', null, array( 'post_id' => $tr->ID ) ); ?>
			<?php endforeach; ?>
		</div>

		<div style="text-align:center;margin-top:2.5rem;">
			<a href="<?php echo esc_url( get_post_type_archive_link( 'aj_treatment' ) ); ?>" class="btn btn--obsidian">
				<?php esc_html_e( 'Explore All 12 Dental Treatments →', 'aj-dental-premium' ); ?>
			</a>
		</div>
	</div>
</section>
<?php endif; ?>

<?php if ( aj_mod( 'aj_show_trust', true ) ) : ?>
<section class="section section--obsidian">
	<div class="container">
		<div class="section-header section-header--center" data-reveal>
			<span class="eyebrow eyebrow--light"><?php esc_html_e( 'Excellence in Practice', 'aj-dental-premium' ); ?></span>
			<h2><?php esc_html_e( 'Why Tambaram Families Trust AJ Dental', 'aj-dental-premium' ); ?></h2>
			<p class="section-lead"><?php esc_html_e( 'Confidence in dental care rests on strict infection control, transparent treatment planning, and thoughtful communication.', 'aj-dental-premium' ); ?></p>
		</div>

		<div class="grid-3">
			<article class="editorial-card editorial-card--dark" data-reveal>
				<h3 style="font-size:1.45rem;color:#F7F3EC;"><?php esc_html_e( 'Rigorous Infection Control & Autoclaving', 'aj-dental-premium' ); ?></h3>
				<p class="editorial-card__text"><?php esc_html_e( 'Every dental instrument undergoes multi-step ultrasonic cleaning, pouch sealing, and pressurized Class-B autoclave sterilization.', 'aj-dental-premium' ); ?></p>
			</article>
			<article class="editorial-card editorial-card--dark" data-reveal>
				<h3 style="font-size:1.45rem;color:#F7F3EC;"><?php esc_html_e( 'Transparent Treatment Planning', 'aj-dental-premium' ); ?></h3>
				<p class="editorial-card__text"><?php esc_html_e( 'No unexpected steps. We review clinical findings, alternative paths, and visit timelines clearly before beginning.', 'aj-dental-premium' ); ?></p>
			</article>
			<article class="editorial-card editorial-card--dark" data-reveal>
				<h3 style="font-size:1.45rem;color:#F7F3EC;"><?php esc_html_e( 'Central West Tambaram Access', 'aj-dental-premium' ); ?></h3>
				<p class="editorial-card__text"><?php esc_html_e( 'Conveniently situated on Mudichur Road (#54, 1st Floor, above Indane - Pattammal Gas Agency) with easy transit access.', 'aj-dental-premium' ); ?></p>
			</article>
		</div>
	</div>
</section>
<?php get_template_part( 'template-parts/smile-divider', null, array( 'fill' => '#FAF7F2' ) ); ?>
<?php endif; ?>

<?php if ( aj_mod( 'aj_show_director', true ) ) : ?>
<section class="section section--ivory">
	<div class="container">
		<div class="split-feature">
			<div class="framed-photo" data-reveal style="max-width:480px;margin-inline:auto;width:100%;">
				<?php echo aj_render_img( $cfg['director_photo'], $cfg['director'] . ' — Managing Director at AJ Multispeciality Dental Clinic West Tambaram', 590, 690, array( 'sizes' => '(max-width:768px) 90vw, 480px' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<div class="framed-photo__caption">
					<div class="framed-photo__caption-title"><?php echo esc_html( $cfg['director'] ); ?></div>
					<div class="framed-photo__caption-sub"><?php echo esc_html( $cfg['director_role'] ); ?></div>
				</div>
			</div>
			<div data-reveal>
				<span class="eyebrow"><?php esc_html_e( 'Clinic Leadership', 'aj-dental-premium' ); ?></span>
				<h2><?php echo esc_html( $cfg['director'] ); ?></h2>
				<p class="section-lead"><?php echo esc_html( $cfg['director_bio'] ); ?></p>
				<div style="margin-top:1.75rem;">
					<a href="<?php echo esc_url( aj_get_page_url_by_slug( 'about', '/about/' ) ); ?>" class="btn btn--obsidian">
						<?php esc_html_e( 'Read Clinic Philosophy & Journey →', 'aj-dental-premium' ); ?>
					</a>
				</div>
			</div>
		</div>
	</div>
</section>
<?php endif; ?>

<?php if ( aj_mod( 'aj_show_pedocare', true ) ) : ?>
<section class="section section--pedo">
	<div class="container">
		<div class="split-feature split-feature--reverse">
			<div class="framed-photo" data-reveal>
				<?php echo aj_render_img( AJ_THEME_URI . '/assets/images/clinic-pedocare-session.webp', 'Dr. Mercy Sakthivel and nurse examining a joyful child patient at Riya’s Pedo Care', 1400, 933, array( 'sizes' => '(max-width:768px) 92vw, 620px' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<div class="framed-photo__caption">
					<div class="framed-photo__caption-title"><?php esc_html_e( "Riya's Pedo Care Wing", 'aj-dental-premium' ); ?></div>
					<div class="framed-photo__caption-sub"><?php esc_html_e( 'Warm, Tell-Show-Do dental visits designed for little smiles', 'aj-dental-premium' ); ?></div>
				</div>
			</div>
			<div data-reveal>
				<span class="eyebrow" style="color:var(--aj-pedo-accent);"><?php esc_html_e( 'Dedicated Child Dentistry Wing', 'aj-dental-premium' ); ?></span>
				<h2><?php esc_html_e( 'Little Smiles Deserve Special Care', 'aj-dental-premium' ); ?></h2>
				<p class="section-lead"><?php esc_html_e( "Our Riya's Pedo Care sanctuary helps infants, children, and teens feel safe through calm Tell-Show-Do visits, preventive pit sealants, fluoride therapy, habit correction, and gentle restorations.", 'aj-dental-premium' ); ?></p>
				<div style="margin-top:1.5rem;">
					<a href="<?php echo esc_url( aj_get_page_url_by_slug( 'riyas-pedo-care', '/riyas-pedo-care/' ) ); ?>" class="btn btn--primary">
						<?php esc_html_e( "Explore Riya's Pedo Care →", 'aj-dental-premium' ); ?>
					</a>
				</div>
			</div>
		</div>
	</div>
</section>
<?php endif; ?>

<?php if ( aj_mod( 'aj_show_dentists', true ) ) : ?>
<?php
$dentists = get_posts( array( 'post_type' => 'aj_visiting_dentist', 'post_status' => 'publish', 'posts_per_page' => 3, 'orderby' => 'menu_order', 'order' => 'ASC' ) );
if ( ! empty( $dentists ) ) :
?>
<section class="section section--ivory">
	<div class="container">
		<div class="section-header" data-reveal>
			<span class="eyebrow"><?php esc_html_e( 'Multispeciality Consultant Panel', 'aj-dental-premium' ); ?></span>
			<h2><?php esc_html_e( 'Visiting Dental Specialists', 'aj-dental-premium' ); ?></h2>
			<p class="section-lead"><?php esc_html_e( 'Manage visiting consultant profiles, photos, qualifications, and timings seamlessly inside WordPress Admin.', 'aj-dental-premium' ); ?></p>
		</div>
		<div class="demo-banner" role="note">
			<div>
				<strong><?php esc_html_e( 'DEMO / SAMPLE CONTENT NOTICE:', 'aj-dental-premium' ); ?></strong>
				<?php esc_html_e( 'Any profile marked DEMO / SAMPLE is placeholder content demonstrating the WordPress directory. Replace with verified specialist doctors via WordPress Admin -> Visiting Dentists.', 'aj-dental-premium' ); ?>
			</div>
		</div>
		<div class="grid-3">
			<?php foreach ( $dentists as $d ) { aj_dental_render_dentist_card( $d->ID ); } ?>
		</div>
		<div style="margin-top:2rem;">
			<a href="<?php echo esc_url( get_post_type_archive_link( 'aj_visiting_dentist' ) ); ?>" class="btn btn--outline-light">
				<?php esc_html_e( 'View All Visiting Dentists →', 'aj-dental-premium' ); ?>
			</a>
		</div>
	</div>
</section>
<?php endif; endif; ?>

<?php if ( aj_mod( 'aj_show_gallery', true ) ) : ?>
<?php
$gallery = get_posts( array( 'post_type' => 'aj_gallery_item', 'post_status' => 'publish', 'posts_per_page' => 8, 'orderby' => 'menu_order', 'order' => 'ASC' ) );
?>
<section class="section section--alabaster">
	<div class="container">
		<div class="section-header" data-reveal>
			<span class="eyebrow"><?php esc_html_e( 'Documented Care & Tour', 'aj-dental-premium' ); ?></span>
			<h2><?php esc_html_e( 'Clinic Spaces & Clinical Cases', 'aj-dental-premium' ); ?></h2>
			<p class="section-lead"><?php esc_html_e( 'Click any image to open the full lightbox viewer.', 'aj-dental-premium' ); ?></p>
		</div>

		<div class="gallery-rail">
			<?php foreach ( $gallery as $g ) :
				$img   = aj_asset_image_or_thumb( $g->ID, '_aj_gallery_default_file', '' );
				$cap   = get_post_meta( $g->ID, '_aj_gallery_caption', true );
				$gterm = wp_get_post_terms( $g->ID, 'aj_gallery_category', array( 'fields' => 'names' ) );
				$gcat  = ! is_wp_error( $gterm ) && ! empty( $gterm ) ? $gterm[0] : 'Clinic';
			?>
				<button type="button" class="gallery-tile" data-lightbox-src="<?php echo esc_url( $img ); ?>" data-lightbox-alt="<?php echo esc_attr( $g->post_title ); ?>" data-lightbox-title="<?php echo esc_attr( $g->post_title ); ?>" data-lightbox-category="<?php echo esc_attr( $gcat ); ?>" data-lightbox-caption="<?php echo esc_attr( $cap ); ?>">
					<div class="gallery-tile__img">
						<?php echo aj_render_img( $img, $g->post_title . ' — AJ Multispeciality Dental Clinic', 403, 403, array( 'sizes' => '(max-width:768px) 84vw, 403px' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</div>
					<div class="gallery-tile__body">
						<div class="gallery-tile__cat"><?php echo esc_html( $gcat ); ?></div>
						<div class="gallery-tile__title"><?php echo esc_html( $g->post_title ); ?></div>
					</div>
				</button>
			<?php endforeach; ?>
		</div>

		<div style="margin-top:1.5rem;margin-bottom:3rem;">
			<a href="<?php echo esc_url( aj_get_page_url_by_slug( 'gallery', '/gallery/' ) ); ?>" class="link-arrow">
				<?php esc_html_e( 'Open Complete Filterable Gallery & Clinical Cases →', 'aj-dental-premium' ); ?>
			</a>
		</div>

		<div class="grid-3">
			<blockquote class="editorial-card" style="margin:0;">
				<p style="font-style:italic;color:var(--aj-ink-secondary);">&ldquo;Dr. Mercy Sakthivel explained the entire procedure before starting. The clinic is very clean, and the treatment was completely painless.&rdquo;</p>
				<footer><strong>Patient Review</strong><br/><small style="color:var(--aj-champagne-text);">West Tambaram Resident</small></footer>
			</blockquote>
			<blockquote class="editorial-card" style="margin:0;">
				<p style="font-style:italic;color:var(--aj-ink-secondary);">&ldquo;Brought my 6-year-old daughter to Riya's Pedo Care. The doctor was so patient and friendly that she completed her filling without crying once.&rdquo;</p>
				<footer><strong>Parent Review</strong><br/><small style="color:var(--aj-champagne-text);">Riya's Pedo Care Visitor</small></footer>
			</blockquote>
			<blockquote class="editorial-card" style="margin:0;">
				<p style="font-style:italic;color:var(--aj-ink-secondary);">&ldquo;Had my root canal and crown done here. Appointment scheduling was punctual, hygiene standards are excellent, and follow-up care was very reassuring.&rdquo;</p>
				<footer><strong>Dental Patient</strong><br/><small style="color:var(--aj-champagne-text);">Tambaram, Chennai</small></footer>
			</blockquote>
		</div>
	</div>
</section>
<?php endif; ?>

<?php if ( aj_mod( 'aj_show_tourism', true ) ) : ?>
<section class="section section--obsidian">
	<div class="container">
		<div class="split-feature">
			<div data-reveal>
				<span class="eyebrow eyebrow--light"><?php esc_html_e( 'International Healthcare Desk', 'aj-dental-premium' ); ?></span>
				<h2><?php esc_html_e( 'World-Class Dental Care. A Warm Welcome to Chennai.', 'aj-dental-premium' ); ?></h2>
				<p class="section-lead"><?php esc_html_e( 'Connect remotely with Dr. Mercy Sakthivel before flying to discuss concerns, review tentative options, and coordinate appointments just 15–20 minutes from Chennai International Airport (MAA).', 'aj-dental-premium' ); ?></p>
				<div style="display:flex;flex-wrap:wrap;gap:0.85rem;margin-top:1.75rem;">
					<a href="<?php echo esc_url( aj_get_page_url_by_slug( 'dental-tourism', '/dental-tourism/' ) ); ?>" class="btn btn--primary"><?php esc_html_e( 'Explore 5-Step Journey →', 'aj-dental-premium' ); ?></a>
					<a href="<?php echo esc_url( aj_whatsapp_url( 'Hello AJ Dental, I am inquiring from overseas regarding dental treatment in Chennai.' ) ); ?>" target="_blank" rel="noopener noreferrer" class="btn btn--whatsapp"><?php esc_html_e( 'WhatsApp Coordinator', 'aj-dental-premium' ); ?></a>
				</div>
			</div>
			<div class="grid-2" style="gap:0.95rem;" data-reveal>
				<div class="editorial-card editorial-card--dark" style="padding:1.25rem;"><span style="font-family:var(--font-mono);font-size:0.74rem;color:var(--aj-champagne-light);">STEP 01</span><h3 style="font-size:1.28rem;color:#F7F3EC;margin-top:4px;">Remote Enquiry</h3><p class="editorial-card__text" style="font-size:0.84rem;">Share concerns &amp; proposed travel dates.</p></div>
				<div class="editorial-card editorial-card--dark" style="padding:1.25rem;"><span style="font-family:var(--font-mono);font-size:0.74rem;color:var(--aj-champagne-light);">STEP 02</span><h3 style="font-size:1.28rem;color:#F7F3EC;margin-top:4px;">Preliminary Review</h3><p class="editorial-card__text" style="font-size:0.84rem;">Dr. Mercy evaluates feasible options.</p></div>
				<div class="editorial-card editorial-card--dark" style="padding:1.25rem;"><span style="font-family:var(--font-mono);font-size:0.74rem;color:var(--aj-champagne-light);">STEP 03</span><h3 style="font-size:1.28rem;color:#F7F3EC;margin-top:4px;">Video Consultation</h3><p class="editorial-card__text" style="font-size:0.84rem;">Discuss expectations before finalizing travel.</p></div>
				<div class="editorial-card editorial-card--dark" style="padding:1.25rem;"><span style="font-family:var(--font-mono);font-size:0.74rem;color:var(--aj-champagne-light);">STEPS 04–05</span><h3 style="font-size:1.28rem;color:#F7F3EC;margin-top:4px;">Care &amp; Follow-Up</h3><p class="editorial-card__text" style="font-size:0.84rem;">Sterile visits &amp; post-departure support.</p></div>
			</div>
		</div>
	</div>
</section>
<?php get_template_part( 'template-parts/smile-divider', null, array( 'fill' => '#FAF7F2' ) ); ?>
<?php endif; ?>

<?php if ( aj_mod( 'aj_show_faqs', true ) ) : ?>
<section class="section section--ivory">
	<div class="container">
		<div class="grid-2" style="align-items:start;">
			<div data-reveal>
				<span class="eyebrow"><?php esc_html_e( 'Patient Clarity', 'aj-dental-premium' ); ?></span>
				<h2><?php esc_html_e( 'Frequently Asked Questions', 'aj-dental-premium' ); ?></h2>
				<div class="faq-list" style="margin-top:1.4rem;">
					<?php foreach ( aj_get_faqs_data( 'home' ) as $fidx => $fq ) : $is_open = ( 0 === $fidx ); ?>
					<div class="faq-item<?php echo $is_open ? ' faq-item--open' : ''; ?>">
						<button type="button" class="faq-trigger" aria-expanded="<?php echo $is_open ? 'true' : 'false'; ?>"><span><?php echo esc_html( $fq['q'] ); ?></span><span>− / +</span></button>
						<div class="faq-panel"<?php echo $is_open ? '' : ' hidden'; ?>><p><?php echo esc_html( $fq['a'] ); ?></p></div>
					</div>
					<?php endforeach; ?>
				</div>
				<div style="margin-top:1.35rem;">
					<a href="<?php echo esc_url( aj_get_page_url_by_slug( 'faq', '/faq/' ) ); ?>" class="link-arrow"><?php esc_html_e( 'View All Clinic FAQs →', 'aj-dental-premium' ); ?></a>
				</div>
			</div>

			<div class="form-card" data-reveal>
				<span class="eyebrow"><?php esc_html_e( 'Visit West Tambaram', 'aj-dental-premium' ); ?></span>
				<h2 style="font-size:1.85rem;margin-bottom:0.75rem;"><?php esc_html_e( 'Your Journey to a Healthier Smile Starts Here', 'aj-dental-premium' ); ?></h2>
				<p style="color:var(--aj-ink-secondary);margin-bottom:1.25rem;"><?php echo esc_html( $cfg['address'] ); ?></p>
				<p style="margin-bottom:1.4rem;">
					<strong>Phone:</strong> <a href="<?php echo esc_attr( aj_tel_href( $cfg['primary_phone'] ) ); ?>"><?php echo esc_html( $cfg['primary_phone'] ); ?></a> / <a href="<?php echo esc_attr( aj_tel_href( $cfg['secondary_phone'] ) ); ?>"><?php echo esc_html( $cfg['secondary_phone'] ); ?></a><br/>
					<strong>Hours:</strong> <?php echo esc_html( $cfg['hours_mon_sat'] . ' • ' . $cfg['hours_sunday'] ); ?>
				</p>
				<div style="display:flex;flex-wrap:wrap;gap:0.75rem;">
					<button type="button" class="btn btn--primary" data-open-booking><?php esc_html_e( 'Request Appointment Slot', 'aj-dental-premium' ); ?></button>
					<a href="<?php echo esc_url( $cfg['maps_directions'] ); ?>" target="_blank" rel="noopener noreferrer" class="btn btn--outline-light"><?php esc_html_e( 'Get Directions', 'aj-dental-premium' ); ?></a>
					<a href="<?php echo esc_url( aj_get_page_url_by_slug( 'contact', '/contact/' ) ); ?>" class="btn btn--obsidian"><?php esc_html_e( 'Contact & Map Page', 'aj-dental-premium' ); ?></a>
				</div>
			</div>
		</div>
	</div>
</section>
<?php endif; ?>

<?php get_footer(); ?>
