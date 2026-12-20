<?php
/**
 * Template Name: Frequently Asked Questions
 */
get_header();
?>

<section class="page-hero">
	<div class="container">
		<nav class="breadcrumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> / <span>FAQs</span></nav>
		<span class="eyebrow eyebrow--light"><?php esc_html_e( 'Patient Clarity', 'aj-dental-premium' ); ?></span>
		<h1 class="page-hero__title"><?php esc_html_e( 'Frequently Asked Questions', 'aj-dental-premium' ); ?></h1>
		<p class="page-hero__lead"><?php esc_html_e( "Answers to common patient questions on consultations, root canals, children's care, sterilization, and international visits.", 'aj-dental-premium' ); ?></p>
	</div>
</section>

<?php get_template_part( 'template-parts/smile-divider', null, array( 'fill' => '#FAF7F2' ) ); ?>

<section class="section section--ivory">
	<div class="container container--narrow">
		<?php
		$faqs = aj_get_faqs_data( 'all' );
		$cats = array();
		foreach ( $faqs as $f ) {
			$slug          = sanitize_title( $f['cat'] );
			$cats[ $slug ] = $f['cat'];
		}
		?>
		<h2 class="sr-only"><?php esc_html_e( 'Patient FAQ Directory', 'aj-dental-premium' ); ?></h2>
		<div class="filter-bar" data-filter-group="#aj-faq-list .faq-item" role="tablist">
			<button type="button" role="tab" aria-selected="true" class="filter-pill filter-pill--active" data-filter-value="all"><?php esc_html_e( 'All Questions', 'aj-dental-premium' ); ?></button>
			<?php foreach ( $cats as $cslug => $cname ) : ?>
				<button type="button" role="tab" aria-selected="false" class="filter-pill" data-filter-value="<?php echo esc_attr( $cslug ); ?>"><?php echo esc_html( $cname ); ?></button>
			<?php endforeach; ?>
		</div>

		<div id="aj-faq-list" class="faq-list">
			<?php foreach ( $faqs as $idx => $f ) : $cslug = sanitize_title( $f['cat'] ); ?>
				<div class="faq-item <?php echo 0 === $idx ? 'faq-item--open' : ''; ?>" data-categories="<?php echo esc_attr( $cslug ); ?>">
					<button type="button" class="faq-trigger" aria-expanded="<?php echo 0 === $idx ? 'true' : 'false'; ?>">
						<span><?php echo esc_html( $f['q'] ); ?></span><span>− / +</span>
					</button>
					<div class="faq-panel" <?php echo 0 !== $idx ? 'hidden' : ''; ?>>
						<p><?php echo esc_html( $f['a'] ); ?></p>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php get_footer(); ?>
