<?php
/**
 * Template Name: About AJ Dental Clinic
 */
get_header();
$cfg   = aj_clinic_config();
$about = aj_about_config();

if ( have_posts() ) :
	the_post();
endif;

$raw_page_content = trim( (string) get_post_field( 'post_content', get_queried_object_id() ) );
$rendered_probe   = '' !== $raw_page_content ? apply_filters( 'the_content', $raw_page_content ) : '';
$has_gutenberg    = ( '' !== trim( wp_strip_all_tags( $rendered_probe ) ) ) || ( false !== strpos( $rendered_probe, '<img' ) );
$norm_default_1   = strtolower( trim( (string) preg_replace( '/\s+/', ' ', wp_strip_all_tags( $about['intro_lead'] ) ) ) );
$norm_default_2   = strtolower( trim( (string) preg_replace( '/\s+/', ' ', wp_strip_all_tags( $about['intro_body'] ) ) ) );
$norm_gutenberg   = strtolower( trim( (string) preg_replace( '/\s+/', ' ', wp_strip_all_tags( $raw_page_content ) ) ) );
$same_as_default  = $has_gutenberg && ( $norm_gutenberg === $norm_default_1 || $norm_gutenberg === $norm_default_2 || $norm_gutenberg === trim( $norm_default_1 . ' ' . $norm_default_2 ) );
$render_gutenberg = $has_gutenberg && ( 'replace_intro' === $about['gutenberg_mode'] || ! $same_as_default );
$show_default_intro = ! $has_gutenberg || 'replace_intro' !== $about['gutenberg_mode'];
?>

<section class="page-hero">
	<div class="container">
		<nav class="breadcrumbs" aria-label="<?php esc_attr_e( 'Breadcrumb', 'aj-dental-premium' ); ?>">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Home', 'aj-dental-premium' ); ?></a>
			<span aria-hidden="true">/</span>
			<span><?php the_title(); ?></span>
		</nav>
		<?php if ( $about['hero_eyebrow'] ) : ?>
			<span class="eyebrow eyebrow--light"><?php echo esc_html( $about['hero_eyebrow'] ); ?></span>
		<?php endif; ?>
		<h1 class="page-hero__title"><?php echo esc_html( $about['hero_title'] ); ?></h1>
		<?php if ( $about['hero_lead'] ) : ?>
			<p class="page-hero__lead"><?php echo esc_html( $about['hero_lead'] ); ?></p>
		<?php endif; ?>
	</div>
</section>

<?php get_template_part( 'template-parts/smile-divider', null, array( 'fill' => '#FAF7F2' ) ); ?>

<?php if ( $about['show_intro'] ) : ?>
<section class="section section--ivory">
	<div class="container">
		<div class="split-feature">
			<div data-reveal>
				<?php if ( $about['intro_eyebrow'] ) : ?>
					<span class="eyebrow"><?php echo esc_html( $about['intro_eyebrow'] ); ?></span>
				<?php endif; ?>
				<h2><?php echo esc_html( $about['intro_heading'] ); ?></h2>

				<?php if ( $show_default_intro ) : ?>
					<?php if ( $about['intro_lead'] ) : ?>
						<p class="section-lead"><?php echo esc_html( $about['intro_lead'] ); ?></p>
					<?php endif; ?>
					<?php if ( $about['intro_body'] ) : ?>
						<p style="color:var(--aj-ink-secondary);margin-top:1rem;"><?php echo esc_html( $about['intro_body'] ); ?></p>
					<?php endif; ?>
				<?php endif; ?>

				<?php if ( $render_gutenberg ) : ?>
					<div class="prose" style="margin-top:1rem;"><?php echo $rendered_probe; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
				<?php endif; ?>

				<div style="margin-top:1.6rem;display:flex;flex-wrap:wrap;gap:0.85rem;">
					<?php if ( $about['intro_cta_primary_label'] ) : ?>
						<?php if ( ! empty( $about['intro_cta_primary_url'] ) ) : ?>
							<a href="<?php echo esc_url( $about['intro_cta_primary_url'] ); ?>" class="btn btn--primary"><?php echo esc_html( $about['intro_cta_primary_label'] ); ?></a>
						<?php else : ?>
							<button type="button" class="btn btn--primary" data-open-booking><?php echo esc_html( $about['intro_cta_primary_label'] ); ?></button>
						<?php endif; ?>
					<?php endif; ?>
					<?php if ( $about['intro_cta_sec_label'] && $about['intro_cta_sec_url'] ) : ?>
						<a href="<?php echo esc_url( $about['intro_cta_sec_url'] ); ?>" class="btn btn--outline-light"><?php echo esc_html( $about['intro_cta_sec_label'] ); ?></a>
					<?php endif; ?>
				</div>
			</div>

			<div class="framed-photo framed-photo--about-operatory" data-reveal>
				<?php echo aj_render_img( $about['operatory_photo'], __( 'Dental operatory chair and ultrasonic tools at AJ Multispeciality Dental Clinic', 'aj-dental-premium' ), 590, 690, array( 'eager' => true, 'priority' => true, 'sizes' => '(max-width:768px) 92vw, 480px' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<?php if ( $about['operatory_caption_title'] || $about['operatory_caption_sub'] ) : ?>
					<div class="framed-photo__caption">
						<?php if ( $about['operatory_caption_title'] ) : ?>
							<div class="framed-photo__caption-title"><?php echo esc_html( $about['operatory_caption_title'] ); ?></div>
						<?php endif; ?>
						<?php if ( $about['operatory_caption_sub'] ) : ?>
							<div class="framed-photo__caption-sub"><?php echo esc_html( $about['operatory_caption_sub'] ); ?></div>
						<?php endif; ?>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
<?php endif; ?>

<?php if ( $about['show_leadership'] ) : ?>
<section class="section section--alabaster">
	<div class="container">
		<div class="split-feature split-feature--reverse">
			<div class="framed-photo framed-photo--about-director" data-reveal>
				<?php echo aj_render_img( $about['director_photo'], $cfg['director'] . ' at ' . $cfg['name'] . ' reception in West Tambaram', 1400, 933, array( 'sizes' => '(max-width:768px) 92vw, 560px' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<div class="framed-photo__caption">
					<div class="framed-photo__caption-title"><?php echo esc_html( $cfg['director'] ); ?></div>
					<div class="framed-photo__caption-sub"><?php echo esc_html( $cfg['director_role'] ); ?></div>
				</div>
			</div>

			<div data-reveal>
				<?php if ( $about['leader_eyebrow'] ) : ?>
					<span class="eyebrow"><?php echo esc_html( $about['leader_eyebrow'] ); ?></span>
				<?php endif; ?>
				<h2><?php echo esc_html( $cfg['director'] ); ?></h2>
				<?php if ( $about['leader_bio_1'] ) : ?>
					<p class="section-lead"><?php echo esc_html( $about['leader_bio_1'] ); ?></p>
				<?php endif; ?>
				<?php if ( $about['leader_bio_2'] ) : ?>
					<p style="color:var(--aj-ink-secondary);margin-top:1rem;">
						<?php echo wp_kses_post( aj_format_about_leader_bio( $about['leader_bio_2'] ) ); ?>
					</p>
				<?php endif; ?>

				<?php if ( ! empty( $about['leader_badges'] ) ) : ?>
					<div class="about-leader-badges" style="display:flex;flex-wrap:wrap;gap:0.65rem;margin-top:1.35rem;">
						<?php foreach ( $about['leader_badges'] as $badge ) : ?>
							<span class="about-leader-badge" style="display:inline-flex;align-items:center;gap:0.4rem;padding:0.42rem 0.9rem;border-radius:99px;background:var(--aj-surface);border:1px solid var(--aj-border);font-size:0.84rem;font-weight:600;">
								<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="var(--aj-success)" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
									<circle cx="12" cy="12" r="10"/>
									<path d="m9 12 2 2 4-4"/>
								</svg>
								<?php echo esc_html( $badge ); ?>
							</span>
						<?php endforeach; ?>
					</div>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
<?php endif; ?>

<?php if ( $about['show_values'] ) : ?>
<section class="section section--ivory">
	<div class="container">
		<div class="section-header section-header--center" data-reveal>
			<?php if ( $about['values_eyebrow'] ) : ?>
				<span class="eyebrow"><?php echo esc_html( $about['values_eyebrow'] ); ?></span>
			<?php endif; ?>
			<h2><?php echo esc_html( $about['values_heading'] ); ?></h2>
			<?php if ( $about['values_lead'] ) : ?>
				<p class="section-lead"><?php echo esc_html( $about['values_lead'] ); ?></p>
			<?php endif; ?>
		</div>

		<div class="grid-2" style="margin-bottom:2.5rem;">
			<article class="editorial-card" data-reveal>
				<span class="eyebrow"><?php echo esc_html( $about['vision_eyebrow'] ); ?></span>
				<h3 style="margin-bottom:0.75rem;"><?php echo esc_html( $about['vision_title'] ); ?></h3>
				<p class="editorial-card__text"><?php echo esc_html( $about['vision_text'] ); ?></p>
			</article>
			<article class="editorial-card" data-reveal>
				<span class="eyebrow"><?php echo esc_html( $about['mission_eyebrow'] ); ?></span>
				<h3 style="margin-bottom:0.75rem;"><?php echo esc_html( $about['mission_title'] ); ?></h3>
				<p class="editorial-card__text"><?php echo esc_html( $about['mission_text'] ); ?></p>
			</article>
		</div>

		<div class="grid-4">
			<?php foreach ( $about['core_values'] as $val ) : ?>
				<article class="editorial-card" data-reveal>
					<div style="font-family:var(--font-mono);font-size:0.74rem;color:var(--aj-champagne-text);margin-bottom:6px;"><?php echo esc_html( $val['num'] ); ?></div>
					<h3><?php echo esc_html( $val['title'] ); ?></h3>
					<p class="editorial-card__text"><?php echo esc_html( $val['desc'] ); ?></p>
				</article>
			<?php endforeach; ?>
		</div>
	</div>
</section>
<?php endif; ?>

<?php if ( $about['show_sterilization'] ) : ?>
<section class="section section--obsidian">
	<div class="container">
		<div class="section-header" data-reveal>
			<?php if ( $about['steril_eyebrow'] ) : ?>
				<span class="eyebrow eyebrow--light"><?php echo esc_html( $about['steril_eyebrow'] ); ?></span>
			<?php endif; ?>
			<h2><?php echo esc_html( $about['steril_heading'] ); ?></h2>
			<?php if ( $about['steril_lead'] ) : ?>
				<p class="section-lead"><?php echo esc_html( $about['steril_lead'] ); ?></p>
			<?php endif; ?>
		</div>

		<div class="grid-3">
			<?php foreach ( $about['steril_cards'] as $card ) : ?>
				<article class="editorial-card editorial-card--dark" data-reveal>
					<div class="editorial-card__icon">
						<svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
							<path d="M20 13c0 5-3.5 7.5-7.66 8.95a1 1 0 0 1-.67-.01C7.5 20.5 4 18 4 13V6a1 1 0 0 1 1-1c2 0 4.5-1.2 6.24-2.72a1.17 1.17 0 0 1 1.52 0C14.51 3.81 17 5 19 5a1 1 0 0 1 1 1z"/>
							<path d="m9 12 2 2 4-4"/>
						</svg>
					</div>
					<h3 style="font-size:1.4rem;color:#F7F3EC;"><?php echo esc_html( $card['title'] ); ?></h3>
					<p class="editorial-card__text"><?php echo esc_html( $card['desc'] ); ?></p>
				</article>
			<?php endforeach; ?>
		</div>

		<?php if ( $about['cta_gallery_label'] || $about['cta_dentists_label'] ) : ?>
			<div style="margin-top:2.5rem;display:flex;flex-wrap:wrap;gap:1rem;align-items:center;">
				<?php if ( $about['cta_gallery_label'] && $about['cta_gallery_url'] ) : ?>
					<a href="<?php echo esc_url( $about['cta_gallery_url'] ); ?>" class="btn btn--primary">
						<?php echo esc_html( $about['cta_gallery_label'] ); ?> <span aria-hidden="true">→</span>
					</a>
				<?php endif; ?>
				<?php if ( $about['cta_dentists_label'] && $about['cta_dentists_url'] ) : ?>
					<a href="<?php echo esc_url( $about['cta_dentists_url'] ); ?>" class="btn btn--outline-dark">
						<?php echo esc_html( $about['cta_dentists_label'] ); ?>
					</a>
				<?php endif; ?>
			</div>
		<?php endif; ?>
	</div>
</section>
<?php endif; ?>

<section class="section section--alabaster">
	<div class="container">
		<div class="section-header section-header--center" data-reveal>
			<span class="eyebrow"><?php esc_html_e( 'Quick Answers', 'aj-dental-premium' ); ?></span>
			<h2><?php esc_html_e( 'Questions Patients Often Ask About Our Clinic', 'aj-dental-premium' ); ?></h2>
		</div>
		<div class="grid-3">
			<article class="editorial-card" data-reveal>
				<h3 style="font-size:1.25rem;margin-bottom:0.5rem;">Who leads AJ Multispeciality Dental Clinic?</h3>
				<p class="editorial-card__text">The clinic is led by <?php echo esc_html( $cfg['director'] ); ?>, supported by experienced dental staff and visiting specialists for complex care.</p>
			</article>
			<article class="editorial-card" data-reveal>
				<h3 style="font-size:1.25rem;margin-bottom:0.5rem;">How are dental instruments kept clean and safe?</h3>
				<p class="editorial-card__text">Instruments go through ultrasonic cleaning, pouch sealing, and Class-B autoclave sterilization. Fresh disposable items are used for every patient.</p>
			</article>
			<article class="editorial-card" data-reveal>
				<h3 style="font-size:1.25rem;margin-bottom:0.5rem;">Does the clinic treat both children and seniors?</h3>
				<p class="editorial-card__text">Yes. Children visit <a href="<?php echo esc_url( aj_get_page_url_by_slug( 'riyas-pedo-care', '/riyas-pedo-care/' ) ); ?>">Riya&apos;s Pedo Care</a>, while adults and seniors can explore cleanings, fillings, root canals, implants, and dentures.</p>
			</article>
		</div>
	</div>
</section>

<?php get_footer(); ?>
