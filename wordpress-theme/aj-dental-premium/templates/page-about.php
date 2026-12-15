<?php
/**
 * Template Name: About AJ Dental Clinic
 */
get_header();
$cfg = aj_clinic_config();
?>

<section class="page-hero">
	<div class="container">
		<nav class="breadcrumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> / <span><?php the_title(); ?></span></nav>
		<span class="eyebrow eyebrow--light"><?php esc_html_e( 'Dedicated to Ethical Healthcare', 'aj-dental-premium' ); ?></span>
		<h1 class="page-hero__title"><?php esc_html_e( 'About AJ Multispeciality Dental Clinic', 'aj-dental-premium' ); ?></h1>
		<p class="page-hero__lead"><?php esc_html_e( 'Combining clinical precision with genuine human compassion to provide family-centered dental care in West Tambaram, Chennai.', 'aj-dental-premium' ); ?></p>
	</div>
</section>

<?php get_template_part( 'template-parts/smile-divider', null, array( 'fill' => '#FAF7F2' ) ); ?>

<section class="section section--ivory">
	<div class="container">
		<div class="split-feature">
			<div data-reveal>
				<span class="eyebrow"><?php esc_html_e( 'Our Clinical Approach', 'aj-dental-premium' ); ?></span>
				<h2><?php esc_html_e( 'Redefining the Dental Experience in Tambaram', 'aj-dental-premium' ); ?></h2>
				<p class="section-lead">
					AJ Multispeciality Dental Clinic was founded with a singular purpose: to deliver ethical, thorough dental treatments in a welcoming, stress-free setting where every patient is treated with warmth and respect.
				</p>
				<p style="color:var(--aj-ink-secondary);margin-top:1rem;">
					From routine check-ups and preventive maintenance to complex restorative and cosmetic care, our focus remains squarely on long-term oral health rather than temporary fixes.
				</p>
				<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); if ( trim( get_the_content() ) ) : ?>
					<div class="prose" style="margin-top:1rem;"><?php the_content(); ?></div>
				<?php endif; endwhile; endif; ?>
				<div style="margin-top:1.6rem;">
					<button type="button" class="btn btn--primary" data-open-booking><?php esc_html_e( 'Schedule a Consultation', 'aj-dental-premium' ); ?></button>
				</div>
			</div>
			<div class="framed-photo" data-reveal>
				<img src="<?php echo esc_url( AJ_THEME_URI . '/assets/images/clinic-operatory-green.webp' ); ?>" alt="AJ Dental Clinic operatory room in West Tambaram" width="590" height="690" loading="lazy" />
			</div>
		</div>
	</div>
</section>

<section class="section section--alabaster">
	<div class="container">
		<div class="split-feature split-feature--reverse">
			<div class="framed-photo" data-reveal>
				<img src="<?php echo esc_url( AJ_THEME_URI . '/assets/images/clinic-dr-mercy-reception.webp' ); ?>" alt="<?php echo esc_attr( $cfg['director'] ); ?>" width="1400" height="933" loading="lazy" />
				<div class="framed-photo__caption">
					<div class="framed-photo__caption-title"><?php echo esc_html( $cfg['director'] ); ?></div>
					<div class="framed-photo__caption-sub"><?php echo esc_html( $cfg['director_role'] ); ?></div>
				</div>
			</div>
			<div data-reveal>
				<span class="eyebrow"><?php esc_html_e( 'Managing Director', 'aj-dental-premium' ); ?></span>
				<h2><?php echo esc_html( $cfg['director'] ); ?></h2>
				<p class="section-lead"><?php echo esc_html( $cfg['director_bio'] ); ?></p>
				<p style="color:var(--aj-ink-secondary);margin-top:1rem;">
					Under her guidance, the clinic developed dedicated wings—including child-friendly <strong>Riya&apos;s Pedo Care</strong> and an international <strong>Dental Tourism Desk</strong>.
				</p>
			</div>
		</div>
	</div>
</section>

<section class="section section--ivory">
	<div class="container">
		<div class="section-header section-header--center" data-reveal>
			<span class="eyebrow"><?php esc_html_e( 'Rooted in Purpose', 'aj-dental-premium' ); ?></span>
			<h2><?php esc_html_e( 'Vision, Mission & Core Values', 'aj-dental-premium' ); ?></h2>
		</div>

		<div class="grid-2" style="margin-bottom:2.2rem;">
			<article class="editorial-card" data-reveal>
				<span class="eyebrow"><?php esc_html_e( 'Our Vision', 'aj-dental-premium' ); ?></span>
				<h3>Trusted Advancement in Tambaram</h3>
				<p class="editorial-card__text">To become the most trusted and advanced dental clinic in Tambaram, known for delivering exceptional care, pioneering modern dentistry, and inspiring confident smiles through integrity, innovation, and community-focused service.</p>
			</article>
			<article class="editorial-card" data-reveal>
				<span class="eyebrow"><?php esc_html_e( 'Our Mission', 'aj-dental-premium' ); ?></span>
				<h3>Compassionate, Ethical Precision</h3>
				<p class="editorial-card__text">To provide personalized, ethical, and high-quality dental care that prioritizes patient comfort, long-term health, and clinical excellence.</p>
			</article>
		</div>

		<div class="grid-4">
			<article class="editorial-card" data-reveal><span style="font-family:var(--font-mono);font-size:0.74rem;color:var(--aj-champagne-text);">01</span><h3>Compassion</h3><p class="editorial-card__text">Treating every patient with empathy, warmth, and gentle respect.</p></article>
			<article class="editorial-card" data-reveal><span style="font-family:var(--font-mono);font-size:0.74rem;color:var(--aj-champagne-text);">02</span><h3>Integrity</h3><p class="editorial-card__text">Honest advice without unnecessary procedures.</p></article>
			<article class="editorial-card" data-reveal><span style="font-family:var(--font-mono);font-size:0.74rem;color:var(--aj-champagne-text);">03</span><h3>Precision</h3><p class="editorial-card__text">High-standard dental engineering and clinical accuracy.</p></article>
			<article class="editorial-card" data-reveal><span style="font-family:var(--font-mono);font-size:0.74rem;color:var(--aj-champagne-text);">04</span><h3>Excellence</h3><p class="editorial-card__text">Continuous learning and modern hygiene standards.</p></article>
		</div>
	</div>
</section>

<section class="section section--obsidian">
	<div class="container">
		<div class="section-header" data-reveal>
			<span class="eyebrow eyebrow--light"><?php esc_html_e( 'Zero Compromise Safety', 'aj-dental-premium' ); ?></span>
			<h2><?php esc_html_e( 'Hospital-Grade Infection Control & Autoclave Sterilization', 'aj-dental-premium' ); ?></h2>
		</div>
		<div class="grid-3">
			<article class="editorial-card editorial-card--dark" data-reveal><h3 style="color:#F7F3EC;font-size:1.38rem;">Multi-Step Pressurized Autoclaving</h3><p class="editorial-card__text">Surgical and non-disposable instruments undergo ultrasonic cleaning, indicator pouch sealing, and Class-B autoclave sterilization.</p></article>
			<article class="editorial-card editorial-card--dark" data-reveal><h3 style="color:#F7F3EC;font-size:1.38rem;">Disposables for Every Patient</h3><p class="editorial-card__text">Gloves, suction tips, drapes, glasses, and needles are single-use disposables opened directly in front of each patient.</p></article>
			<article class="editorial-card editorial-card--dark" data-reveal><h3 style="color:#F7F3EC;font-size:1.38rem;">Operatory Surface Disinfection</h3><p class="editorial-card__text">Chairs, tray units, and operatory lights are disinfected with broad-spectrum clinical antimicrobials between visits.</p></article>
		</div>
	</div>
</section>

<?php get_footer(); ?>
