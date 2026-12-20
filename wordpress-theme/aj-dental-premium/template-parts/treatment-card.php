<?php
$post_id     = isset( $args['post_id'] ) ? (int) $args['post_id'] : get_the_ID();
$eager       = ! empty( $args['eager'] );
$priority    = ! empty( $args['priority'] );
$heading_tag = ( isset( $args['heading_tag'] ) && in_array( $args['heading_tag'], array( 'h2', 'h3', 'h4' ), true ) ) ? $args['heading_tag'] : 'h3';
$tagline     = get_post_meta( $post_id, '_aj_tr_tagline', true ) ?: get_the_excerpt( $post_id );
$terms   = wp_get_post_terms( $post_id, 'aj_treatment_category' );
$cat     = ( ! is_wp_error( $terms ) && ! empty( $terms ) ) ? $terms[0]->name : 'Dental Care';
$slugs   = ( ! is_wp_error( $terms ) && ! empty( $terms ) ) ? implode( '|', wp_list_pluck( $terms, 'slug' ) ) : '';
$slug    = get_post_field( 'post_name', $post_id );
$img_url = aj_asset_image_or_thumb( $post_id, '_aj_tr_default_image', '' );
?>
<article class="treatment-card" data-categories="<?php echo esc_attr( $slugs ); ?>" data-reveal>
	<div class="treatment-card__media">
		<?php if ( 'dental-trauma' === $slug && ! has_post_thumbnail( $post_id ) ) : ?>
			<div style="padding:0.75rem;height:100%;display:grid;align-items:center;">
				<?php get_template_part( 'template-parts/trauma-visual' ); ?>
			</div>
		<?php elseif ( $img_url ) : ?>
			<?php echo aj_render_img( $img_url, get_the_title( $post_id ) . ' — AJ Multispeciality Dental Clinic West Tambaram', 960, 640, array( 'eager' => $eager, 'priority' => $priority, 'sizes' => '(max-width:768px) 92vw, 390px' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<?php endif; ?>
		<span class="treatment-card__category"><?php echo esc_html( $cat ); ?></span>
	</div>
	<div class="treatment-card__body">
		<<?php echo tag_escape( $heading_tag ); ?> class="treatment-card__title"><?php echo esc_html( get_the_title( $post_id ) ); ?></<?php echo tag_escape( $heading_tag ); ?>>
		<p class="treatment-card__desc"><?php echo esc_html( $tagline ); ?></p>
		<div class="treatment-card__actions">
			<a href="<?php echo esc_url( get_permalink( $post_id ) ); ?>" class="link-arrow">Treatment Details →</a>
			<button type="button" class="btn btn--outline-light btn--sm" data-open-booking data-treatment="<?php echo esc_attr( get_the_title( $post_id ) ); ?>">Enquire</button>
		</div>
	</div>
</article>
