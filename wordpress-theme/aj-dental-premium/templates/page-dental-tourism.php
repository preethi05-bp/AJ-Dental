<?php
/**
 * Template Name: Dental Tourism (International Patients)
 */
get_header();
$cfg = aj_clinic_config();
?>

<section class="page-hero">
	<div class="container">
		<nav class="breadcrumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> / <span>Dental Tourism</span></nav>
		<div class="split-feature">
			<div>
				<span class="eyebrow eyebrow--light"><?php esc_html_e( 'Global Healthcare Destination • Chennai', 'aj-dental-premium' ); ?></span>
				<h1 class="page-hero__title"><?php esc_html_e( 'Your Smile Journey Begins in India', 'aj-dental-premium' ); ?></h1>
				<p class="page-hero__lead"><?php esc_html_e( 'Plan personalized implants, monolithic zirconia crowns, or aligners in West Tambaram, Chennai—located 15–20 minutes from Chennai International Airport (MAA).', 'aj-dental-premium' ); ?></p>
				<div style="display:flex;flex-wrap:wrap;gap:0.85rem;margin-top:1.75rem;">
					<a href="#wp-tourism-form" class="btn btn--primary">Request International Consultation</a>
					<a href="<?php echo esc_url( aj_whatsapp_url( 'Hello AJ Dental, I am inquiring from overseas regarding dental treatment in Chennai.' ) ); ?>" target="_blank" rel="noopener noreferrer" class="btn btn--whatsapp">Chat on WhatsApp</a>
				</div>
			</div>
			<div class="framed-photo" style="aspect-ratio:16/10;">
				<?php echo aj_render_img( AJ_THEME_URI . '/assets/images/clinic-dr-mercy-reception.webp', 'Dr. Mercy Sakthivel at AJ Multispeciality Dental Clinic in West Tambaram', 1400, 933, array( 'eager' => true, 'priority' => true, 'sizes' => '(max-width:768px) 92vw, 560px' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
		</div>
	</div>
</section>

<?php get_template_part( 'template-parts/smile-divider', null, array( 'fill' => '#FAF7F2' ) ); ?>

<section class="section section--obsidian">
	<div class="container">
		<div class="section-header section-header--center">
			<span class="eyebrow eyebrow--light">Structured Process</span>
			<h2>Your 5-Step International Patient Journey</h2>
		</div>
		<div class="grid-3">
			<article class="editorial-card editorial-card--dark"><span style="font-family:var(--font-mono);color:var(--aj-champagne-light);">01</span><h3 style="color:#F7F3EC;">Initial Enquiry</h3><p class="editorial-card__text">Submit concerns, past dental history, and proposed travel timeframe.</p></article>
			<article class="editorial-card editorial-card--dark"><span style="font-family:var(--font-mono);color:var(--aj-champagne-light);">02</span><h3 style="color:#F7F3EC;">Preliminary Review</h3><p class="editorial-card__text"><?php echo esc_html( $cfg['director'] ); ?> reviews details and outlines tentative paths.</p></article>
			<article class="editorial-card editorial-card--dark"><span style="font-family:var(--font-mono);color:var(--aj-champagne-light);">03</span><h3 style="color:#F7F3EC;">Virtual Consultation</h3><p class="editorial-card__text">Discuss alternatives via WhatsApp or video before finalizing flights.</p></article>
			<article class="editorial-card editorial-card--dark"><span style="font-family:var(--font-mono);color:var(--aj-champagne-light);">04</span><h3 style="color:#F7F3EC;">In-Person Care</h3><p class="editorial-card__text">Diagnostic digital imaging and scheduled visits 15–20 mins from MAA Airport.</p></article>
			<article class="editorial-card editorial-card--dark"><span style="font-family:var(--font-mono);color:var(--aj-champagne-light);">05</span><h3 style="color:#F7F3EC;">Post-Op Follow-Up</h3><p class="editorial-card__text">Receive treatment summaries and remote post-care check-ins back home.</p></article>
		</div>
	</div>
</section>

<?php get_template_part( 'template-parts/smile-divider', null, array( 'fill' => '#FAF7F2' ) ); ?>

<section id="wp-tourism-form" class="section section--ivory">
	<div class="container">
		<div class="grid-2" style="align-items:start;">
			<div class="form-card">
				<span class="eyebrow">Begin Planning Today</span>
				<h2 style="font-size:1.9rem;margin-bottom:0.5rem;">International Patient Enquiry Form</h2>
				<p style="color:var(--aj-ink-secondary);margin-bottom:1.4rem;">Note: AJ Dental coordinates dental clinical care directly and does not arrange flights, hotels, or visas.</p>
				<?php echo aj_dental_render_enquiry_form( 'tourism', 'International Dental Tourism Consultation' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
			<div>
				<span class="eyebrow">Connectivity &amp; FAQ</span>
				<h2 style="margin-bottom:1.25rem;">15–20 Mins from Chennai Airport (MAA)</h2>
				<p style="color:var(--aj-ink-secondary);margin-bottom:1.5rem;">Located ~9–10 km from Chennai International Airport via GST Road, near lodging corridors in Chromepet and Tambaram. Exact address: <?php echo esc_html( $cfg['address'] ); ?>.</p>
				<div class="faq-list">
					<div class="faq-item faq-item--open"><button type="button" class="faq-trigger" aria-expanded="true"><span>Can I consult before traveling to India?</span><span>− / +</span></button><div class="faq-panel"><p>Yes. Share symptoms and digital radiographs via our form or WhatsApp for preliminary review prior to booking travel.</p></div></div>
					<div class="faq-item"><button type="button" class="faq-trigger" aria-expanded="false"><span>How long should I plan my stay in Chennai?</span><span>− / +</span></button><div class="faq-panel" hidden><p>Cleanings and fillings finish in 1–2 visits. Crowns/bridges take 3–7 business days. Implants typically heal 3–4 months before permanent crown attachment unless immediate loading applies.</p></div></div>
				</div>
			</div>
		</div>
	</div>
</section>

<?php get_footer(); ?>
