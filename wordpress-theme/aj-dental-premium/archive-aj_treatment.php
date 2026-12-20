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

<?php get_footer(); ?>
