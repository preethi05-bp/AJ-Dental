<?php
/**
 * Single Template: Visiting Dentist Profile.
 */
get_header();
while ( have_posts() ) :
	the_post();
	$pid       = get_the_ID();
	$is_demo   = get_post_meta( $pid, '_aj_dentist_is_demo', true );
	$qual      = get_post_meta( $pid, '_aj_dentist_qualifications', true );
	$spec      = get_post_meta( $pid, '_aj_dentist_specialization', true );
	$exp       = get_post_meta( $pid, '_aj_dentist_experience', true );
	$reg       = get_post_meta( $pid, '_aj_dentist_reg_number', true );
	$days      = get_post_meta( $pid, '_aj_dentist_visiting_days', true );
	$timings   = get_post_meta( $pid, '_aj_dentist_timings', true );
	$expertise = array_filter( array_map( 'trim', explode( "\n", (string) get_post_meta( $pid, '_aj_dentist_expertise', true ) ) ) );
?>
<section class="page-hero">
	<div class="container">
		<nav class="breadcrumbs" aria-label="Breadcrumb">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> /
			<a href="<?php echo esc_url( get_post_type_archive_link( 'aj_visiting_dentist' ) ); ?>">Visiting Dentists</a> /
			<span><?php the_title(); ?></span>
		</nav>
		<?php if ( '1' === $is_demo ) : ?><span class="demo-badge" style="margin-bottom:0.85rem;">DEMO / SAMPLE PROFILE</span><?php endif; ?>
		<h1 class="page-hero__title"><?php the_title(); ?></h1>
		<p class="page-hero__lead"><?php echo esc_html( $qual ); ?></p>
	</div>
</section>

<?php get_template_part( 'template-parts/smile-divider', null, array( 'fill' => '#FAF7F2' ) ); ?>

<section class="section section--ivory">
	<div class="container">
		<?php if ( '1' === $is_demo ) : ?>
			<div class="demo-banner" role="alert">
				<div><strong>DEMO / SAMPLE CONTENT:</strong> Replace this temporary entry via WordPress Admin -> Visiting Dentists before live clinic launch.</div>
			</div>
		<?php endif; ?>

		<div class="split-feature" style="align-items:start;">
			<div class="dentist-card">
				<div class="dentist-card__portrait">
					<?php if ( has_post_thumbnail() ) : the_post_thumbnail( 'medium_large', array( 'style' => 'width:100%;height:100%;object-fit:cover;position:absolute;inset:0;' ) ); else : ?>
						<svg width="118" height="118" viewBox="0 0 120 120" fill="none"><circle cx="60" cy="60" r="56" fill="#fff" stroke="#235c6d" stroke-opacity="0.3"/><circle cx="60" cy="46" r="18" fill="#235c6d" fill-opacity="0.14" stroke="#235c6d"/><path d="M28 96 C32 76,46 68,60 68 C74 68,88 76,92 96" fill="#235c6d" fill-opacity="0.1" stroke="#235c6d"/></svg>
					<?php endif; ?>
				</div>
				<div class="dentist-card__body">
					<div class="dentist-card__meta" style="margin-top:0;">
						<?php if ( $spec ) : ?><span><strong>Specialization:</strong> <?php echo esc_html( $spec ); ?></span><?php endif; ?>
						<?php if ( $exp ) : ?><span><strong>Experience:</strong> <?php echo esc_html( $exp ); ?></span><?php endif; ?>
						<?php if ( $days ) : ?><span><strong>Visiting Days:</strong> <?php echo esc_html( $days ); ?></span><?php endif; ?>
						<?php if ( $timings ) : ?><span><strong>Consultation Timings:</strong> <?php echo esc_html( $timings ); ?></span><?php endif; ?>
						<?php if ( $reg ) : ?><span><strong>Registration:</strong> <code><?php echo esc_html( $reg ); ?></code></span><?php endif; ?>
					</div>
					<button type="button" class="btn btn--primary" data-open-booking data-treatment="General Dental Checkup" data-notes="<?php echo esc_attr( 'Appointment enquiry for ' . get_the_title() ); ?>">Request Visiting Consultation</button>
				</div>
			</div>

			<div class="editorial-card">
				<span class="eyebrow">Professional Biography</span>
				<h2 style="font-size:1.9rem;margin-bottom:0.8rem;"><?php echo esc_html( $spec ); ?></h2>
				<div class="editorial-card__text"><?php the_content(); ?></div>

				<?php if ( ! empty( $expertise ) ) : ?>
					<h3 style="font-size:1.35rem;margin-top:1.5rem;margin-bottom:0.7rem;">Areas of Clinical Focus</h3>
					<ul style="padding-left:1.25rem;margin:0;color:var(--aj-ink-secondary);">
						<?php foreach ( $expertise as $ex ) : ?><li><?php echo esc_html( $ex ); ?></li><?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>
<?php
endwhile;
get_footer();
