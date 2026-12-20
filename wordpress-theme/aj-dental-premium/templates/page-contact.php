<?php
/**
 * Template Name: Contact Us & Appointments
 */
get_header();
$cfg = aj_clinic_config();
?>

<section class="page-hero">
	<div class="container">
		<nav class="breadcrumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> / <span>Contact Us</span></nav>
		<div class="split-feature" style="align-items:start;">
			<div>
				<span class="eyebrow eyebrow--light"><?php esc_html_e( 'West Tambaram, Chennai', 'aj-dental-premium' ); ?></span>
				<h1 class="page-hero__title"><?php esc_html_e( 'Call, Message, or Visit Our Clinic', 'aj-dental-premium' ); ?></h1>
				<p class="page-hero__lead"><?php esc_html_e( 'Centrally located on Mudichur Road above Indane - Pattammal Gas Agency, easily accessible from Tambaram Railway Station and GST Road.', 'aj-dental-premium' ); ?></p>
				<div style="display:flex;flex-wrap:wrap;gap:0.75rem;margin-top:1.6rem;">
					<a href="<?php echo esc_attr( aj_tel_href( $cfg['primary_phone'] ) ); ?>" class="btn btn--primary">Call <?php echo esc_html( $cfg['primary_phone'] ); ?></a>
					<a href="<?php echo esc_url( aj_whatsapp_url() ); ?>" target="_blank" rel="noopener noreferrer" class="btn btn--whatsapp">WhatsApp Clinic</a>
					<a href="<?php echo esc_url( $cfg['maps_directions'] ); ?>" target="_blank" rel="noopener noreferrer" class="btn btn--outline-dark">Get Directions</a>
				</div>
			</div>

			<div class="editorial-card editorial-card--dark" style="display:flex;flex-direction:column;gap:1.1rem;">
				<div>
					<div style="font-size:0.72rem;letter-spacing:0.14em;text-transform:uppercase;color:var(--aj-champagne-light);">Phone &amp; WhatsApp</div>
					<div><strong>Primary:</strong> <a href="<?php echo esc_attr( aj_tel_href( $cfg['primary_phone'] ) ); ?>"><?php echo esc_html( $cfg['primary_phone'] ); ?></a></div>
					<div style="color:var(--aj-ivory-secondary);"><strong>Secondary:</strong> <a href="<?php echo esc_attr( aj_tel_href( $cfg['secondary_phone'] ) ); ?>"><?php echo esc_html( $cfg['secondary_phone'] ); ?></a></div>
				</div>
				<div style="border-top:1px solid var(--aj-border-dark);padding-top:0.9rem;">
					<div style="font-size:0.72rem;letter-spacing:0.14em;text-transform:uppercase;color:var(--aj-champagne-light);">Email Enquiries</div>
					<div><a href="mailto:<?php echo esc_attr( $cfg['primary_email'] ); ?>"><?php echo esc_html( $cfg['primary_email'] ); ?></a></div>
					<div><a href="mailto:<?php echo esc_attr( $cfg['secondary_email'] ); ?>"><?php echo esc_html( $cfg['secondary_email'] ); ?></a></div>
				</div>
				<div style="border-top:1px solid var(--aj-border-dark);padding-top:0.9rem;">
					<div style="font-size:0.72rem;letter-spacing:0.14em;text-transform:uppercase;color:var(--aj-champagne-light);">Clinic Address</div>
					<div style="font-size:0.92rem;color:var(--aj-ivory-secondary);"><?php echo esc_html( $cfg['name'] . ', ' . $cfg['address'] ); ?></div>
				</div>
			</div>
		</div>
	</div>
</section>

<?php get_template_part( 'template-parts/smile-divider', null, array( 'fill' => '#FAF7F2' ) ); ?>

<section class="section section--ivory" style="padding-bottom:2rem;">
	<div class="container">
		<div class="editorial-card">
			<span class="eyebrow">Consultation Schedule</span>
			<h2 style="font-size:1.85rem;margin-bottom:1rem;">Clinic Opening Hours</h2>
			<div class="hours-strip">
				<?php
				$days   = array( 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat', 'Sun' );
				$today  = gmdate( 'D', current_time( 'timestamp' ) );
				foreach ( $days as $d ) :
					$is_sun = ( 'Sun' === $d );
					$is_now = ( $d === $today );
				?>
					<div class="hours-day <?php echo $is_now ? 'hours-day--today' : ''; ?>">
						<div class="hours-day__name"><?php echo esc_html( $d . ( $is_now ? ' • Today' : '' ) ); ?></div>
						<div class="hours-day__slots"><?php echo $is_sun ? 'By Appointment' : "9:00 AM – 1:30 PM<br/>4:30 PM – 9:00 PM"; ?></div>
					</div>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</section>

<section class="section section--ivory" style="padding-top:1.5rem;">
	<div class="container">
		<div class="grid-2" style="align-items:start;">
			<div class="form-card">
				<span class="eyebrow">Appointment Request</span>
				<h2 style="font-size:1.9rem;margin-bottom:0.45rem;">Send an Appointment Message</h2>
				<p style="color:var(--aj-ink-secondary);margin-bottom:1.4rem;">Our reception desk confirms slot availability via phone or WhatsApp.</p>
				<?php echo aj_dental_render_enquiry_form( 'contact', 'General Dental Checkup' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
			</div>

			<div class="editorial-card" style="padding:1.35rem;">
				<div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:0.85rem;flex-wrap:wrap;gap:0.5rem;">
					<div>
						<span class="eyebrow" style="margin-bottom:2px;">Exact Location Map</span>
						<h3 style="font-size:1.45rem;">West Tambaram Clinic Map</h3>
					</div>
					<a href="<?php echo esc_url( $cfg['maps_directions'] ); ?>" target="_blank" rel="noopener noreferrer" class="btn btn--obsidian btn--sm">Get Directions</a>
				</div>
				<div style="border-radius:14px;overflow:hidden;border:1px solid var(--aj-border);height:360px;background:var(--aj-alabaster);">
					<iframe title="Google Map — AJ Multispeciality Dental Clinic West Tambaram" src="<?php echo esc_url( $cfg['maps_embed_url'] ); ?>" width="100%" height="360" style="border:0;" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
				</div>
				<p style="font-size:0.82rem;color:var(--aj-ink-muted);margin-top:0.75rem;margin-bottom:0;"><?php echo esc_html( $cfg['address'] ); ?></p>
			</div>
		</div>
	</div>
</section>

<section class="section section--alabaster">
	<div class="container">
		<div class="section-header section-header--center" data-reveal>
			<span class="eyebrow"><?php esc_html_e( 'Getting Here', 'aj-dental-premium' ); ?></span>
			<h2><?php esc_html_e( 'Local Directions & First-Visit Questions', 'aj-dental-premium' ); ?></h2>
		</div>
		<div class="grid-3">
			<article class="editorial-card" data-reveal>
				<h3 style="font-size:1.25rem;margin-bottom:0.5rem;">How do I reach the clinic from Tambaram bus stand or station?</h3>
				<p class="editorial-card__text">AJ Multispeciality Dental Clinic is on Mudichur Road in West Tambaram (#54, First Floor, above Indane – Pattammal Gas Agency), a short local bus or auto ride from Tambaram hub.</p>
			</article>
			<article class="editorial-card" data-reveal>
				<h3 style="font-size:1.25rem;margin-bottom:0.5rem;">Can patients from Mudichur, Perungalathur, Selaiyur, and Chromepet visit easily?</h3>
				<p class="editorial-card__text">Yes. Our Mudichur Road location connects smoothly with families coming from Mudichur, Tambaram, Perungalathur, Selaiyur, and Chromepet.</p>
			</article>
			<article class="editorial-card" data-reveal>
				<h3 style="font-size:1.25rem;margin-bottom:0.5rem;">What should I bring to my first dental appointment?</h3>
				<p class="editorial-card__text">Bring any recent dental X-rays or notes, a list of current medicines, and details about allergies or health conditions so we can plan safe care.</p>
			</article>
		</div>
	</div>
</section>

<?php get_footer(); ?>
