<?php
/**
 * Main Index Fallback Template.
 */
get_header();
?>
<section class="section section--ivory">
	<div class="container container--narrow">
		<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
			<article class="editorial-card" style="margin-bottom:1.5rem;">
				<h2><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
				<div class="editorial-card__text"><?php the_excerpt(); ?></div>
			</article>
		<?php endwhile; else : ?>
			<p><?php esc_html_e( 'No content found.', 'aj-dental-premium' ); ?></p>
		<?php endif; ?>
	</div>
</section>
<?php get_footer(); ?>
