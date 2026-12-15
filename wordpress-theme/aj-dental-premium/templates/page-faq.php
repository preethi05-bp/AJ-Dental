<?php
/**
 * Template Name: Frequently Asked Questions
 */
get_header();
$cfg = aj_clinic_config();
?>

<section class="page-hero">
	<div class="container">
		<nav class="breadcrumbs" aria-label="Breadcrumb"><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a> / <span>FAQs</span></nav>
		<span class="eyebrow eyebrow--light">Patient Clarity</span>
		<h1 class="page-hero__title">Frequently Asked Questions</h1>
		<p class="page-hero__lead">Answers to common patient questions on consultations, root canals, children's care, sterilization, and international visits.</p>
	</div>
</section>

<?php get_template_part( 'template-parts/smile-divider', null, array( 'fill' => '#FAF7F2' ) ); ?>

<section class="section section--ivory">
	<div class="container container--narrow">
		<div class="faq-list">
			<?php
			$faqs = array(
				array( 'How do I book an appointment at AJ Multispeciality Dental Clinic?', 'Request a slot online, call ' . $cfg['primary_phone'] . ' / ' . $cfg['secondary_phone'] . ', or message us on WhatsApp. Online requests remain pending until reception confirms your consultation timing.' ),
				array( 'What happens during my first dental consultation?', $cfg['director'] . ' conducts a clinical oral evaluation, checks diagnostic radiographs if needed, and reviews clear treatment options with timelines before beginning any care.' ),
				array( 'Are root canals and restorations painful?', 'Modern local anesthesia and rotary endodontics keep root canal therapy and fillings comfortable and gentle.' ),
				array( "When should my child first visit Riya's Pedo Care?", 'By age 1 or within 6 months of the first baby tooth appearing so early check-ups remain calm and positive.' ),
				array( 'What sterilization protocols does the clinic observe?', 'Instruments pass ultrasonic pre-cleaning, pouch sealing with chemical indicators, and Class-B pressurized autoclaving, alongside fresh single-use disposables.' ),
				array( 'Where is the clinic located and what are opening hours?', $cfg['address'] . '. Open ' . $cfg['hours_mon_sat'] . '; ' . $cfg['hours_sunday'] . '.' ),
			);
			foreach ( $faqs as $idx => $f ) :
			?>
				<div class="faq-item <?php echo 0 === $idx ? 'faq-item--open' : ''; ?>">
					<button type="button" class="faq-trigger" aria-expanded="<?php echo 0 === $idx ? 'true' : 'false'; ?>">
						<span><?php echo esc_html( $f[0] ); ?></span><span>− / +</span>
					</button>
					<div class="faq-panel" <?php echo 0 !== $idx ? 'hidden' : ''; ?>>
						<p><?php echo esc_html( $f[1] ); ?></p>
					</div>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>

<?php get_footer(); ?>
