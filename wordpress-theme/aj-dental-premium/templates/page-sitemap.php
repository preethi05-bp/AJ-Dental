<?php
/**
 * Template Name: HTML Sitemap Page
 */
get_header();
$treatments = get_posts( array( 'post_type' => 'aj_treatment', 'post_status' => 'publish', 'posts_per_page' => -1, 'orderby' => 'menu_order', 'order' => 'ASC' ) );
$dentists   = get_posts( array( 'post_type' => 'aj_visiting_dentist', 'post_status' => 'publish', 'posts_per_page' => -1, 'orderby' => 'menu_order', 'order' => 'ASC' ) );
?>

<section class="page-hero">
	<div class="container">
		<nav class="breadcrumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> / <span>Sitemap</span></nav>
		<span class="eyebrow eyebrow--light">Site Index</span>
		<h1 class="page-hero__title">Website Sitemap</h1>
	</div>
</section>

<?php get_template_part( 'template-parts/smile-divider', null, array( 'fill' => '#FAF7F2' ) ); ?>

<section class="section section--ivory">
	<div class="container">
		<div class="grid-3">
			<div class="editorial-card">
				<h2 style="font-size:1.5rem;">Clinic Pages</h2>
				<ul class="footer-links" style="margin-top:0.8rem;color:var(--aj-ink-secondary);">
					<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
					<li><a href="<?php echo esc_url( aj_get_page_url_by_slug( 'about', '/about/' ) ); ?>">About Us</a></li>
					<li><a href="<?php echo esc_url( get_post_type_archive_link( 'aj_treatment' ) ); ?>">Treatments Directory</a></li>
					<li><a href="<?php echo esc_url( aj_get_page_url_by_slug( 'riyas-pedo-care', '/riyas-pedo-care/' ) ); ?>">Riya&apos;s Pedo Care</a></li>
					<li><a href="<?php echo esc_url( get_post_type_archive_link( 'aj_visiting_dentist' ) ); ?>">Visiting Dentists</a></li>
					<li><a href="<?php echo esc_url( aj_get_page_url_by_slug( 'dental-tourism', '/dental-tourism/' ) ); ?>">Dental Tourism</a></li>
					<li><a href="<?php echo esc_url( aj_get_page_url_by_slug( 'gallery', '/gallery/' ) ); ?>">Gallery</a></li>
					<li><a href="<?php echo esc_url( aj_get_page_url_by_slug( 'faq', '/faq/' ) ); ?>">FAQs</a></li>
					<li><a href="<?php echo esc_url( aj_get_page_url_by_slug( 'contact', '/contact/' ) ); ?>">Contact &amp; Map</a></li>
				</ul>
			</div>

			<div class="editorial-card">
				<h2 style="font-size:1.5rem;">All Dental Treatments</h2>
				<ul class="footer-links" style="margin-top:0.8rem;color:var(--aj-ink-secondary);">
					<?php foreach ( $treatments as $t ) : ?>
						<li><a href="<?php echo esc_url( get_permalink( $t->ID ) ); ?>"><?php echo esc_html( $t->post_title ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</div>

			<div class="editorial-card">
				<h2 style="font-size:1.5rem;">Visiting Specialists &amp; Legal</h2>
				<ul class="footer-links" style="margin-top:0.8rem;color:var(--aj-ink-secondary);">
					<?php foreach ( $dentists as $d ) : ?>
						<li><a href="<?php echo esc_url( get_permalink( $d->ID ) ); ?>"><?php echo esc_html( $d->post_title ); ?></a></li>
					<?php endforeach; ?>
					<li style="margin-top:0.75rem;padding-top:0.75rem;border-top:1px solid var(--aj-border);"><a href="<?php echo esc_url( aj_get_page_url_by_slug( 'privacy-policy', '/privacy-policy/' ) ); ?>">Privacy Policy</a></li>
					<li><a href="<?php echo esc_url( aj_get_page_url_by_slug( 'terms-of-service', '/terms-of-service/' ) ); ?>">Terms &amp; Medical Disclaimer</a></li>
				</ul>
			</div>
		</div>
	</div>
</section>

<?php get_footer(); ?>
