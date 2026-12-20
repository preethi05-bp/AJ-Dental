<?php
/**
 * Archive Template: Dental Treatments Directory.
 */
get_header();
$terms = get_terms( array( 'taxonomy' => 'aj_treatment_category', 'hide_empty' => true ) );
$posts = get_posts( array( 'post_type' => 'aj_treatment', 'post_status' => 'publish', 'posts_per_page' => -1, 'orderby' => 'menu_order', 'order' => 'ASC' ) );
?>

<section class="page-hero">
	<div class="container">
		<nav class="breadcrumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> / <span>Treatments</span></nav>
		<span class="eyebrow eyebrow--light"><?php esc_html_e( '12 Clinical Specialties', 'aj-dental-premium' ); ?></span>
		<h1 class="page-hero__title"><?php esc_html_e( 'Comprehensive Dental Treatments', 'aj-dental-premium' ); ?></h1>
		<p class="page-hero__lead"><?php esc_html_e( 'Filter by clinical department or open any treatment guide for full procedure steps, options, limitations, and aftercare.', 'aj-dental-premium' ); ?></p>
	</div>
</section>

<?php get_template_part( 'template-parts/smile-divider', null, array( 'fill' => '#FAF7F2' ) ); ?>

<section class="section section--ivory">
	<div class="container">
		<div class="filter-bar" data-filter-group="#aj-all-treatments .treatment-card" role="tablist">
			<button type="button" role="tab" aria-selected="true" class="filter-pill filter-pill--active" data-filter-value="all"><?php esc_html_e( 'All Treatments', 'aj-dental-premium' ); ?></button>
			<?php if ( ! is_wp_error( $terms ) ) : foreach ( $terms as $term ) : ?>
				<button type="button" role="tab" aria-selected="false" class="filter-pill" data-filter-value="<?php echo esc_attr( $term->slug ); ?>"><?php echo esc_html( $term->name ); ?></button>
			<?php endforeach; endif; ?>
		</div>

		<div id="aj-all-treatments" class="grid-3">
			<?php foreach ( $posts as $idx => $p ) : ?>
				<?php get_template_part( 'template-parts/treatment-card', null, array( 'post_id' => $p->ID, 'eager' => ( 0 === $idx ), 'priority' => ( 0 === $idx ), 'heading_tag' => 'h2' ) ); ?>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<section class="section section--alabaster">
	<div class="container">
		<div class="section-header section-header--center" data-reveal>
			<span class="eyebrow"><?php esc_html_e( 'Simple Guidance', 'aj-dental-premium' ); ?></span>
			<h2><?php esc_html_e( 'Common Questions About Our Treatments', 'aj-dental-premium' ); ?></h2>
		</div>
		<div class="grid-3">
			<article class="editorial-card" data-reveal>
				<h3 style="font-size:1.25rem;margin-bottom:0.5rem;">Which dental clinic in Tambaram offers multispeciality care?</h3>
				<p class="editorial-card__text">AJ Multispeciality Dental Clinic on Mudichur Road brings general dentistry, implants, root canals, braces, aligners, gum care, oral surgery, dentures, and <a href="<?php echo esc_url( aj_get_page_url_by_slug( 'riyas-pedo-care', '/riyas-pedo-care/' ) ); ?>">children&apos;s dentistry</a> together in one place.</p>
			</article>
			<article class="editorial-card" data-reveal>
				<h3 style="font-size:1.25rem;margin-bottom:0.5rem;">How do I know which treatment I need?</h3>
				<p class="editorial-card__text">Start with a simple check-up. Dr. Mercy Sakthivel examines your teeth and gums, takes digital X-rays only if needed, and explains your choices clearly before any treatment begins.</p>
			</article>
			<article class="editorial-card" data-reveal>
				<h3 style="font-size:1.25rem;margin-bottom:0.5rem;">How can I ask about treatment costs?</h3>
				<p class="editorial-card__text">Costs vary based on your tooth condition and chosen materials. <a href="<?php echo esc_url( aj_get_page_url_by_slug( 'contact', '/contact/' ) ); ?>">Contact the clinic</a> or book a visit to get a clear estimate after your examination.</p>
			</article>
		</div>
	</div>
</section>

<?php get_footer(); ?>
