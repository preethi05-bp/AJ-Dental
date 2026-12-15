<?php
/**
 * Template Name: Legal & Clinical Disclaimer Page
 */
get_header();
$cfg     = aj_clinic_config();
$slug    = get_post_field( 'post_name', get_the_ID() );
$is_priv = ( false !== strpos( $slug, 'privacy' ) );
?>

<section class="page-hero">
	<div class="container">
		<nav class="breadcrumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> / <span><?php the_title(); ?></span></nav>
		<span class="eyebrow eyebrow--light"><?php esc_html_e( 'Legal & Clinical Notice', 'aj-dental-premium' ); ?></span>
		<h1 class="page-hero__title"><?php the_title(); ?></h1>
	</div>
</section>

<?php get_template_part( 'template-parts/smile-divider', null, array( 'fill' => '#FAF7F2' ) ); ?>

<section class="section section--ivory">
	<div class="container container--narrow prose">
		<?php if ( have_posts() ) : while ( have_posts() ) : the_post(); if ( trim( get_the_content() ) ) : the_content(); else : ?>
			<?php if ( $is_priv ) : ?>
				<h2>1. Information We Collect</h2>
				<p><?php echo esc_html( $cfg['name'] ); ?> collects information submitted voluntarily via appointment request, contact, and international enquiry forms (name, phone, optional email, preferred date/session, and brief dental concern). Avoid transmitting sensitive full medical records through web forms.</p>
				<h2>2. How We Use Information</h2>
				<p>Submitted information is used strictly to schedule/confirm appointment requests, offer preliminary travel guidance for international patients, and reply to emails sent to <?php echo esc_html( $cfg['primary_email'] ); ?>.</p>
				<h2>3. No Sale or Commercial Sharing</h2>
				<p>We never sell, rent, or disclose personal details to third-party advertisers or marketers.</p>
				<h2>4. Contact</h2>
				<p>Reach <?php echo esc_html( $cfg['director'] ); ?> at <?php echo esc_html( $cfg['address'] ); ?>, <a href="mailto:<?php echo esc_attr( $cfg['primary_email'] ); ?>"><?php echo esc_html( $cfg['primary_email'] ); ?></a>, or <a href="<?php echo esc_attr( aj_tel_href( $cfg['primary_phone'] ) ); ?>"><?php echo esc_html( $cfg['primary_phone'] ); ?></a>.</p>
			<?php else : ?>
				<h2>1. Medical &amp; Clinical Disclaimer</h2>
				<p>Information, treatment guides, FAQs, and 3D dental illustrations on this website are provided purely for general patient education and appointment enquiry facilitation. Nothing here constitutes medical diagnosis, prognosis, or a substitute for in-person clinical examination and diagnostic radiography by a qualified dental surgeon.</p>
				<h2>2. Appointment Requests &amp; Preliminary Reviews</h2>
				<p>Submitted forms remain pending requests until clinic reception confirms availability. Preliminary comments for remote or dental tourism enquiries are tentative until in-person assessment.</p>
				<h2>3. Emergencies</h2>
				<p>In severe trauma, uncontrolled bleeding, or breathing/swallowing difficulty, seek immediate hospital emergency care.</p>
				<h2>4. Governing Law</h2>
				<p>Governed by the laws of Tamil Nadu and India within Chennai jurisdiction.</p>
			<?php endif; ?>
		<?php endif; endwhile; endif; ?>
	</div>
</section>

<?php get_footer(); ?>
