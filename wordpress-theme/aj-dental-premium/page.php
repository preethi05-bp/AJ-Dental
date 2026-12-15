<?php
/**
 * Default Gutenberg Page Template.
 */
get_header();
while ( have_posts() ) :
	the_post();
?>
<section class="page-hero">
	<div class="container">
		<nav class="breadcrumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> / <span><?php the_title(); ?></span></nav>
		<h1 class="page-hero__title"><?php the_title(); ?></h1>
	</div>
</section>
<?php get_template_part( 'template-parts/smile-divider', null, array( 'fill' => '#FAF7F2' ) ); ?>
<section class="section section--ivory">
	<div class="container container--narrow prose">
		<?php the_content(); ?>
	</div>
</section>
<?php
endwhile;
get_footer();
