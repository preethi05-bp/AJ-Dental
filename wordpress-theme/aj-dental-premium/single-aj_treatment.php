<?php
/**
 * Single Template: Individual Dental Treatment Detail Page.
 */
get_header();
while ( have_posts() ) :
	the_post();
	$pid       = get_the_ID();
	$slug      = get_post_field( 'post_name', $pid );
	$tagline   = get_post_meta( $pid, '_aj_tr_tagline', true ) ?: get_the_excerpt();
	$involves  = get_post_meta( $pid, '_aj_tr_involves', true );
	$reasons   = array_filter( array_map( 'trim', explode( "\n", (string) get_post_meta( $pid, '_aj_tr_reasons', true ) ) ) );
	$steps_raw = array_filter( array_map( 'trim', explode( "\n", (string) get_post_meta( $pid, '_aj_tr_steps', true ) ) ) );
	$options   = array_filter( array_map( 'trim', explode( "\n", (string) get_post_meta( $pid, '_aj_tr_options', true ) ) ) );
	$benefits  = array_filter( array_map( 'trim', explode( "\n", (string) get_post_meta( $pid, '_aj_tr_benefits', true ) ) ) );
	$limits    = array_filter( array_map( 'trim', explode( "\n", (string) get_post_meta( $pid, '_aj_tr_limitations', true ) ) ) );
	$aftercare = array_filter( array_map( 'trim', explode( "\n", (string) get_post_meta( $pid, '_aj_tr_aftercare', true ) ) ) );
	$faqs_raw  = array_filter( array_map( 'trim', explode( "\n", (string) get_post_meta( $pid, '_aj_tr_faqs', true ) ) ) );
	$wa_text   = get_post_meta( $pid, '_aj_tr_whatsapp', true );
	$rel_slugs = array_filter( array_map( 'trim', explode( ',', (string) get_post_meta( $pid, '_aj_tr_related', true ) ) ) );
	$terms     = wp_get_post_terms( $pid, 'aj_treatment_category' );
	$cat_name  = ( ! is_wp_error( $terms ) && ! empty( $terms ) ) ? $terms[0]->name : 'Clinical Care';
	$img_url   = aj_asset_image_or_thumb( $pid, '_aj_tr_default_image', '' );
?>

<section class="page-hero">
	<div class="container">
		<nav class="breadcrumbs" aria-label="Breadcrumb">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> /
			<a href="<?php echo esc_url( get_post_type_archive_link( 'aj_treatment' ) ); ?>">Treatments</a> /
			<span><?php the_title(); ?></span>
		</nav>
		<div class="split-feature">
			<div>
				<span class="eyebrow eyebrow--light"><?php echo esc_html( $cat_name ); ?></span>
				<h1 class="page-hero__title"><?php the_title(); ?></h1>
				<p class="page-hero__lead"><?php echo esc_html( $tagline ); ?></p>
				<div style="display:flex;flex-wrap:wrap;gap:0.85rem;margin-top:1.75rem;">
					<button type="button" class="btn btn--primary" data-open-booking data-treatment="<?php echo esc_attr( get_the_title() ); ?>">Book Consultation</button>
					<a href="<?php echo esc_url( aj_whatsapp_url( $wa_text ) ); ?>" target="_blank" rel="noopener noreferrer" class="btn btn--whatsapp">Ask on WhatsApp</a>
				</div>
			</div>
			<div>
				<?php if ( 'dental-trauma' === $slug && ! has_post_thumbnail() ) : ?>
					<?php get_template_part( 'template-parts/trauma-visual' ); ?>
				<?php elseif ( $img_url ) : ?>
					<div class="framed-photo" style="aspect-ratio:16/10;"><?php echo aj_render_img( $img_url, get_the_title() . ' treatment in West Tambaram', 960, 640, array( 'eager' => true, 'priority' => true, 'sizes' => '(max-width:768px) 92vw, 560px' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></div>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>

<?php get_template_part( 'template-parts/smile-divider', null, array( 'fill' => '#FAF7F2' ) ); ?>

<section class="section section--ivory">
	<div class="container">
		<div class="grid-2" style="align-items:start;margin-bottom:3rem;">
			<article class="editorial-card">
				<span class="eyebrow">Treatment Introduction</span>
				<h2 style="font-size:1.85rem;margin-bottom:0.75rem;">What <?php the_title(); ?> Involves</h2>
				<div class="editorial-card__text"><?php the_content(); ?></div>
				<?php if ( $involves ) : ?><p class="editorial-card__text"><?php echo esc_html( $involves ); ?></p><?php endif; ?>
			</article>

			<?php if ( ! empty( $reasons ) ) : ?>
				<article class="editorial-card">
					<span class="eyebrow">Clinical Indications</span>
					<h2 style="font-size:1.85rem;margin-bottom:0.75rem;">Common Reasons Patients Need This Care</h2>
					<ul style="padding-left:1.25rem;margin:0;display:flex;flex-direction:column;gap:0.5rem;color:var(--aj-ink-secondary);">
						<?php foreach ( $reasons as $r ) : ?><li><?php echo esc_html( $r ); ?></li><?php endforeach; ?>
					</ul>
				</article>
			<?php endif; ?>
		</div>

		<?php if ( ! empty( $steps_raw ) ) : ?>
			<div style="margin-bottom:3.2rem;">
				<div class="section-header"><span class="eyebrow">Clinical Pathway</span><h2>General Procedure Overview</h2></div>
				<div class="grid-4">
					<?php foreach ( $steps_raw as $i => $line ) :
						$parts = explode( '|', $line, 2 );
					?>
						<article class="editorial-card">
							<div style="font-family:var(--font-mono);font-size:0.76rem;color:var(--aj-champagne-text);margin-bottom:6px;">STEP 0<?php echo esc_html( (string) ( $i + 1 ) ); ?></div>
							<h3 style="font-size:1.35rem;margin-bottom:0.45rem;"><?php echo esc_html( trim( $parts[0] ) ); ?></h3>
							<p class="editorial-card__text"><?php echo esc_html( isset( $parts[1] ) ? trim( $parts[1] ) : '' ); ?></p>
						</article>
					<?php endforeach; ?>
				</div>
			</div>
		<?php endif; ?>

		<div class="grid-2" style="align-items:start;margin-bottom:3.2rem;">
			<article class="editorial-card">
				<span class="eyebrow">Available Options &amp; Aftercare</span>
				<h2 style="font-size:1.75rem;margin-bottom:0.85rem;">Clinical Options</h2>
				<ul style="padding-left:1.25rem;margin:0 0 1.4rem;color:var(--aj-ink-secondary);">
					<?php foreach ( $options as $opt ) : ?><li><?php echo esc_html( $opt ); ?></li><?php endforeach; ?>
				</ul>
				<?php if ( ! empty( $aftercare ) ) : ?>
					<h3 style="font-size:1.35rem;margin-bottom:0.5rem;">Aftercare &amp; Home Guidance</h3>
					<ul style="padding-left:1.25rem;margin:0;color:var(--aj-ink-secondary);">
						<?php foreach ( $aftercare as $tip ) : ?><li><?php echo esc_html( $tip ); ?></li><?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</article>

			<article class="editorial-card">
				<span class="eyebrow">Informed Expectations</span>
				<h2 style="font-size:1.75rem;margin-bottom:0.85rem;">Benefits &amp; Limitations</h2>
				<?php if ( ! empty( $benefits ) ) : ?>
					<h3 style="font-size:1.2rem;color:var(--aj-success);margin-bottom:0.45rem;">Expected Benefits</h3>
					<ul style="padding-left:1.25rem;margin:0 0 1.2rem;color:var(--aj-ink-secondary);">
						<?php foreach ( $benefits as $b ) : ?><li><?php echo esc_html( $b ); ?></li><?php endforeach; ?>
					</ul>
				<?php endif; ?>
				<?php if ( ! empty( $limits ) ) : ?>
					<h3 style="font-size:1.2rem;color:var(--aj-warning);margin-bottom:0.45rem;">Clinical Limitations</h3>
					<ul style="padding-left:1.25rem;margin:0;color:var(--aj-ink-secondary);">
						<?php foreach ( $limits as $l ) : ?><li><?php echo esc_html( $l ); ?></li><?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</article>
		</div>

		<?php
		$tr_faqs = array();
		$seen_q  = array();
		foreach ( $faqs_raw as $fline ) {
			$fp = explode( '|', $fline, 2 );
			if ( ! empty( $fp[0] ) && isset( $fp[1] ) ) {
				$q_clean = trim( $fp[0] );
				$seen_q[ strtolower( $q_clean ) ] = true;
				$tr_faqs[] = array( 'q' => $q_clean, 'a' => trim( $fp[1] ) );
			}
		}
		foreach ( aj_get_treatment_extra_qna( $slug ) as $extra ) {
			if ( ! isset( $seen_q[ strtolower( $extra['q'] ) ] ) ) {
				$tr_faqs[] = $extra;
			}
		}
		if ( ! empty( $tr_faqs ) ) :
		?>
			<div class="grid-2" style="align-items:start;margin-bottom:3.2rem;">
				<div>
					<span class="eyebrow">Patient Questions</span>
					<h2 style="margin-bottom:1.2rem;"><?php the_title(); ?> — Questions &amp; Answers</h2>
					<div class="faq-list">
						<?php foreach ( $tr_faqs as $idx => $fq ) : ?>
							<div class="faq-item <?php echo 0 === $idx ? 'faq-item--open' : ''; ?>">
								<button type="button" class="faq-trigger" aria-expanded="<?php echo 0 === $idx ? 'true' : 'false'; ?>">
									<span><?php echo esc_html( $fq['q'] ); ?></span><span>− / +</span>
								</button>
								<div class="faq-panel" <?php echo 0 !== $idx ? 'hidden' : ''; ?>>
									<p><?php echo esc_html( $fq['a'] ); ?></p>
								</div>
							</div>
						<?php endforeach; ?>
					</div>
				</div>

				<div class="form-card">
					<span class="eyebrow">Schedule Visit</span>
					<h2 style="font-size:1.85rem;margin-bottom:0.6rem;">Book a <?php the_title(); ?> Assessment</h2>
					<p style="color:var(--aj-ink-secondary);margin-bottom:1.35rem;">Connect with our West Tambaram clinical desk for an in-person exam and individualized guidance.</p>
					<button type="button" class="btn btn--primary" data-open-booking data-treatment="<?php echo esc_attr( get_the_title() ); ?>">Request Appointment Slot</button>
				</div>
			</div>
		<?php endif; ?>

		<?php if ( ! empty( $rel_slugs ) ) : ?>
			<div>
				<span class="eyebrow">Related Dental Care</span>
				<h2 style="margin-bottom:1.5rem;">Explore Complementary Treatments</h2>
				<div class="grid-3">
					<?php foreach ( $rel_slugs as $rslug ) :
						$rel_post = get_page_by_path( $rslug, OBJECT, 'aj_treatment' );
						if ( $rel_post ) {
							get_template_part( 'template-parts/treatment-card', null, array( 'post_id' => $rel_post->ID ) );
						}
					endforeach; ?>
				</div>
			</div>
		<?php endif; ?>
	</div>
</section>

<?php
endwhile;
get_footer();
