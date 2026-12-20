<?php
/**
 * Template Name: Riya's Pedo Care Wing
 */
get_header();
$cfg = aj_clinic_config();
?>

<section class="page-hero">
	<div class="container">
		<nav class="breadcrumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> / <span>Riya&apos;s Pedo Care</span></nav>
		<div class="split-feature">
			<div>
				<span class="eyebrow eyebrow--light"><?php esc_html_e( 'AJ Multispeciality Pediatric Wing', 'aj-dental-premium' ); ?></span>
				<h1 class="page-hero__title"><?php esc_html_e( 'Little Smiles Deserve Special Care', 'aj-dental-premium' ); ?></h1>
				<p class="page-hero__lead"><?php esc_html_e( "Looking for a gentle children's dentist in West Tambaram? Riya's Pedo Care helps kids feel calm, safe, and happy during check-ups, cleanings, sealants, and cavity care.", 'aj-dental-premium' ); ?></p>
				<div style="display:flex;flex-wrap:wrap;gap:0.85rem;margin-top:1.75rem;">
					<button type="button" class="btn btn--primary" data-open-booking data-treatment="Riya's Pedo Care (Child Dentistry)">Book Child-Friendly Visit</button>
					<a href="<?php echo esc_url( aj_whatsapp_url( "Hello AJ Dental, I would like to book a child visit at Riya's Pedo Care." ) ); ?>" target="_blank" rel="noopener noreferrer" class="btn btn--whatsapp">WhatsApp Reception</a>
				</div>
			</div>
			<div class="framed-photo" style="aspect-ratio:16/10;">
				<?php echo aj_render_img( AJ_THEME_URI . '/assets/images/clinic-pedocare-lounge.webp', "Riya's Pedo Care interior lounge in West Tambaram", 1000, 667, array( 'eager' => true, 'priority' => true, 'sizes' => '(max-width:768px) 92vw, 560px' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>
		</div>
	</div>
</section>

<?php get_template_part( 'template-parts/smile-divider', null, array( 'fill' => '#FCF4E9' ) ); ?>

<section class="section section--pedo">
	<div class="container">
		<div class="section-header section-header--center" data-reveal>
			<span class="eyebrow" style="color:var(--aj-pedo-accent);">Our Pediatric Approach</span>
			<h2>The Gentle &ldquo;Tell-Show-Do&rdquo; Method</h2>
			<p class="section-lead">We explain tools in friendly terms, demonstrate them gently on a finger, and proceed only once your child feels safe.</p>
		</div>

		<div class="filter-bar" style="justify-content:center;" role="tablist">
			<button type="button" role="tab" aria-selected="true" class="filter-pill filter-pill--active" data-tsd-btn="0">01 • Tell</button>
			<button type="button" role="tab" aria-selected="false" class="filter-pill" data-tsd-btn="1">02 • Show</button>
			<button type="button" role="tab" aria-selected="false" class="filter-pill" data-tsd-btn="2">03 • Do</button>
		</div>

		<div class="grid-3">
			<article class="editorial-card" data-tsd-card="0" style="border-color:var(--aj-pedo-accent);">
				<span style="font-family:var(--font-mono);font-size:0.74rem;color:var(--aj-pedo-accent);font-weight:700;">01 • TELL</span>
				<h3 style="margin-top:6px;">Child-Friendly Metaphors</h3>
				<p class="editorial-card__text">Introducing mirrors as &ldquo;tooth counters&rdquo; and gentle water mist as a &ldquo;tooth shower&rdquo; removes unfamiliarity.</p>
			</article>
			<article class="editorial-card" data-tsd-card="1">
				<span style="font-family:var(--font-mono);font-size:0.74rem;color:var(--aj-pedo-accent);font-weight:700;">02 • SHOW</span>
				<h3 style="margin-top:6px;">Gentle Hands-On Preview</h3>
				<p class="editorial-card__text">Children see and feel harmless air or water softly on their fingertip before anything approaches their teeth.</p>
			</article>
			<article class="editorial-card" data-tsd-card="2">
				<span style="font-family:var(--font-mono);font-size:0.74rem;color:var(--aj-pedo-accent);font-weight:700;">03 • DO</span>
				<h3 style="margin-top:6px;">Calm, Unhurried Care</h3>
				<p class="editorial-card__text">Treatment progresses calmly once your child feels ready, rewarded with positive encouragement.</p>
			</article>
		</div>
	</div>
</section>

<section class="section section--ivory">
	<div class="container">
		<div class="section-header section-header--center" data-reveal>
			<span class="eyebrow"><?php esc_html_e( 'Preventive & Restorative Services', 'aj-dental-premium' ); ?></span>
			<h2><?php esc_html_e( 'Comprehensive Child Dental Services in Tambaram', 'aj-dental-premium' ); ?></h2>
		</div>
		<div class="grid-2">
			<article class="editorial-card"><h3>Preventive Sealants &amp; Fluoride</h3><p class="editorial-card__text">Pit and fissure sealants block food trapping in young molars, while topical fluoride strengthens enamel against decay.</p></article>
			<article class="editorial-card"><h3>Oral Habit Correction</h3><p class="editorial-card__text">Supportive thumb-sucking, tongue-thrusting, and mouth-breathing guidance helping protect developing dental arches.</p></article>
			<article class="editorial-card"><h3>Pediatric Restorations</h3><p class="editorial-card__text">Biocompatible tooth-colored fillings, pulpotomy care, and stainless-steel or zirconia crowns tailored for milk teeth.</p></article>
			<article class="editorial-card"><h3>Parent Hygiene Coaching</h3><p class="editorial-card__text">Practical brushing supervision tips, age-appropriate fluoride toothpaste amounts, and tooth-healthy snack routines.</p></article>
		</div>
	</div>
</section>

<section class="section section--alabaster">
	<div class="container container--narrow">
		<div class="section-header section-header--center" data-reveal>
			<span class="eyebrow"><?php esc_html_e( 'Parent Clarity', 'aj-dental-premium' ); ?></span>
			<h2><?php esc_html_e( "Frequently Asked Questions — Riya's Pedo Care", 'aj-dental-premium' ); ?></h2>
		</div>
		<div class="faq-list">
			<?php foreach ( aj_get_faqs_data( 'pedo' ) as $pidx => $pf ) : $is_open = ( 0 === $pidx ); ?>
				<div class="faq-item<?php echo $is_open ? ' faq-item--open' : ''; ?>">
					<button type="button" class="faq-trigger" aria-expanded="<?php echo $is_open ? 'true' : 'false'; ?>">
						<span><?php echo esc_html( $pf['q'] ); ?></span><span>− / +</span>
					</button>
					<div class="faq-panel"<?php echo $is_open ? '' : ' hidden'; ?>>
						<p><?php echo esc_html( $pf['a'] ); ?></p>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php get_footer(); ?>
