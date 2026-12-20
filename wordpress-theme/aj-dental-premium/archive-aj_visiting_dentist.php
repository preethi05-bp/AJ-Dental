<?php
/**
 * Archive Template: Visiting Dentists Directory.
 */
get_header();
$specs = get_terms( array( 'taxonomy' => 'aj_dentist_specialty', 'hide_empty' => true ) );
$docs  = get_posts(
	apply_filters(
		'aj_dental_dentist_query_args',
		array(
			'post_type'      => 'aj_visiting_dentist',
			'post_status'    => 'publish',
			'posts_per_page' => -1,
			'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
		)
	)
);
?>

<section class="page-hero">
	<div class="container">
		<nav class="breadcrumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> / <span>Visiting Dentists</span></nav>
		<span class="eyebrow eyebrow--light"><?php esc_html_e( 'Multispeciality Consultant Panel', 'aj-dental-premium' ); ?></span>
		<h1 class="page-hero__title"><?php esc_html_e( 'Visiting Dental Specialists', 'aj-dental-premium' ); ?></h1>
		<p class="page-hero__lead"><?php esc_html_e( 'Fully editable through WordPress Admin -> Visiting Dentists without touching code.', 'aj-dental-premium' ); ?></p>
	</div>
</section>

<?php get_template_part( 'template-parts/smile-divider', null, array( 'fill' => '#FAF7F2' ) ); ?>

<section class="section section--ivory">
	<div class="container">
		<div class="demo-banner" role="alert">
			<div>
				<strong><?php esc_html_e( 'DEMO / SAMPLE CONTENT NOTICE:', 'aj-dental-premium' ); ?></strong>
				<?php esc_html_e( 'Profiles carrying the DEMO / SAMPLE badge are placeholder entries demonstrating the directory workflow. Replace or remove them under WordPress Admin -> Visiting Dentists.', 'aj-dental-premium' ); ?>
			</div>
		</div>

		<div class="filter-bar" data-filter-group="#aj-dentists-grid .dentist-card" role="tablist">
			<button type="button" role="tab" aria-selected="true" class="filter-pill filter-pill--active" data-filter-value="all"><?php esc_html_e( 'All Specialties', 'aj-dental-premium' ); ?></button>
			<?php if ( ! is_wp_error( $specs ) ) : foreach ( $specs as $s ) : ?>
				<button type="button" role="tab" aria-selected="false" class="filter-pill" data-filter-value="<?php echo esc_attr( $s->slug ); ?>"><?php echo esc_html( $s->name ); ?></button>
			<?php endforeach; endif; ?>
		</div>

		<div id="aj-dentists-grid" class="grid-2">
			<?php foreach ( $docs as $doc ) { aj_dental_render_dentist_card( $doc->ID, 'h2' ); } ?>
		</div>
	</div>
</section>

<?php get_footer(); ?>
