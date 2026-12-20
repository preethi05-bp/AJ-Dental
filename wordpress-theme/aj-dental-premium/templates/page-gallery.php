<?php
/**
 * Template Name: Clinic Gallery & Clinical Results
 */
get_header();
$cats  = get_terms( array( 'taxonomy' => 'aj_gallery_category', 'hide_empty' => true ) );
$items = get_posts( array( 'post_type' => 'aj_gallery_item', 'post_status' => 'publish', 'posts_per_page' => -1, 'orderby' => 'menu_order', 'order' => 'ASC' ) );
?>

<section class="page-hero">
	<div class="container">
		<nav class="breadcrumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> / <span>Gallery</span></nav>
		<span class="eyebrow eyebrow--light"><?php esc_html_e( 'Clinic Tour & Case Records', 'aj-dental-premium' ); ?></span>
		<h1 class="page-hero__title"><?php esc_html_e( 'Gallery & Clinical Documentation', 'aj-dental-premium' ); ?></h1>
		<p class="page-hero__lead"><?php esc_html_e( 'Filterable gallery of our operatories, Riya\'s Pedo Care bay, team, and authorized clinical cases.', 'aj-dental-premium' ); ?></p>
	</div>
</section>

<?php get_template_part( 'template-parts/smile-divider', null, array( 'fill' => '#FAF7F2' ) ); ?>

<section class="section section--ivory">
	<div class="container">
		<h2 class="sr-only"><?php esc_html_e( 'Filterable Clinic & Clinical Case Gallery', 'aj-dental-premium' ); ?></h2>
		<div class="filter-bar" data-filter-group="#aj-gallery-grid .gallery-tile" role="tablist">
			<button type="button" role="tab" aria-selected="true" class="filter-pill filter-pill--active" data-filter-value="all"><?php esc_html_e( 'All', 'aj-dental-premium' ); ?></button>
			<?php if ( ! is_wp_error( $cats ) ) : foreach ( $cats as $c ) : ?>
				<button type="button" role="tab" aria-selected="false" class="filter-pill" data-filter-value="<?php echo esc_attr( $c->slug ); ?>"><?php echo esc_html( $c->name ); ?></button>
			<?php endforeach; endif; ?>
		</div>

		<div id="aj-gallery-grid" class="grid-3">
			<?php foreach ( $items as $idx => $item ) :
				$img     = aj_asset_image_or_thumb( $item->ID, '_aj_gallery_default_file', '' );
				$caption = get_post_meta( $item->ID, '_aj_gallery_caption', true );
				$terms   = wp_get_post_terms( $item->ID, 'aj_gallery_category' );
				$cat_n   = ( ! is_wp_error( $terms ) && ! empty( $terms ) ) ? $terms[0]->name : 'Clinic';
				$cat_s   = ( ! is_wp_error( $terms ) && ! empty( $terms ) ) ? implode( '|', wp_list_pluck( $terms, 'slug' ) ) : '';
			?>
				<button type="button" class="gallery-tile" data-categories="<?php echo esc_attr( $cat_s ); ?>" data-lightbox-src="<?php echo esc_url( $img ); ?>" data-lightbox-alt="<?php echo esc_attr( $item->post_title ); ?>" data-lightbox-title="<?php echo esc_attr( $item->post_title ); ?>" data-lightbox-category="<?php echo esc_attr( $cat_n ); ?>" data-lightbox-caption="<?php echo esc_attr( $caption ); ?>" data-reveal>
					<div class="gallery-tile__img">
						<?php echo aj_render_img( $img, $item->post_title . ' — AJ Multispeciality Dental Clinic West Tambaram', 403, 403, array( 'eager' => ( 0 === $idx ), 'priority' => ( 0 === $idx ), 'sizes' => '(max-width:768px) 84vw, 403px' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
					</div>
					<div class="gallery-tile__body">
						<div class="gallery-tile__cat"><?php echo esc_html( $cat_n ); ?></div>
						<div class="gallery-tile__title"><?php echo esc_html( $item->post_title ); ?></div>
						<?php if ( $caption ) : ?><p style="font-size:0.83rem;color:var(--aj-ink-secondary);margin-top:4px;margin-bottom:0;"><?php echo esc_html( $caption ); ?></p><?php endif; ?>
					</div>
				</button>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php get_footer(); ?>
