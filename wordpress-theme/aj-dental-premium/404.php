<?php
/**
 * 404 Not Found Template.
 */
get_header();
?>
<section class="section section--ivory">
	<div class="container container--narrow" style="text-align:center;">
		<span class="eyebrow">404</span>
		<h1><?php esc_html_e( 'Page Not Found', 'aj-dental-premium' ); ?></h1>
		<p class="section-lead" style="margin-inline:auto;margin-bottom:1.75rem;">
			<?php esc_html_e( 'The page you requested could not be found. Browse our dental treatments or return home.', 'aj-dental-premium' ); ?>
		</p>
		<div style="display:flex;justify-content:center;gap:0.85rem;flex-wrap:wrap;">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn btn--primary"><?php esc_html_e( 'Return Home', 'aj-dental-premium' ); ?></a>
			<a href="<?php echo esc_url( get_post_type_archive_link( 'aj_treatment' ) ); ?>" class="btn btn--outline-light"><?php esc_html_e( 'Explore Treatments', 'aj-dental-premium' ); ?></a>
		</div>
	</div>
</section>
<?php get_footer(); ?>
