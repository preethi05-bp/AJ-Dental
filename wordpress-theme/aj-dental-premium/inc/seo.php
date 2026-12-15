<?php
/**
 * SEO Metadata, Canonical Links, Open Graph & Verified Dentist / Procedure Schema.org JSON-LD.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function aj_dental_render_seo_head() {
	$cfg = aj_clinic_config();
	if ( is_front_page() ) {
		$desc = 'Compassionate multispeciality dental care in West Tambaram, Chennai led by ' . $cfg['director'] . '. Dental implants, clear aligners, root canal treatment, Riya\'s Pedo Care, and international dental tourism.';
	} elseif ( is_singular( 'aj_treatment' ) ) {
		$tagline = get_post_meta( get_the_ID(), '_aj_tr_tagline', true );
		$desc    = $tagline ?: wp_strip_all_tags( get_the_excerpt() );
	} elseif ( is_singular() && has_excerpt() ) {
		$desc = wp_strip_all_tags( get_the_excerpt() );
	} elseif ( is_post_type_archive( 'aj_treatment' ) ) {
		$desc = 'Explore all 12 dental treatments at AJ Multispeciality Dental Clinic in West Tambaram, Chennai.';
	} else {
		$desc = get_bloginfo( 'description' ) ?: 'Multispeciality dental care in West Tambaram, Chennai.';
	}

	$canonical = is_singular() ? get_permalink() : home_url( add_query_arg( array(), $GLOBALS['wp']->request ?? '' ) );
	$title     = wp_get_document_title();
	$og_image  = is_singular() && has_post_thumbnail()
		? get_the_post_thumbnail_url( get_the_ID(), 'large' )
		: AJ_THEME_URI . '/assets/images/clinic-dr-mercy-reception.webp';
	?>
	<meta name="description" content="<?php echo esc_attr( wp_trim_words( $desc, 28, '' ) ); ?>" />
	<link rel="canonical" href="<?php echo esc_url( $canonical ); ?>" />
	<meta property="og:site_name" content="<?php echo esc_attr( $cfg['name'] ); ?>" />
	<meta property="og:title" content="<?php echo esc_attr( $title ); ?>" />
	<meta property="og:description" content="<?php echo esc_attr( wp_trim_words( $desc, 28, '' ) ); ?>" />
	<meta property="og:type" content="<?php echo is_front_page() ? 'website' : 'article'; ?>" />
	<meta property="og:url" content="<?php echo esc_url( $canonical ); ?>" />
	<meta property="og:image" content="<?php echo esc_url( $og_image ); ?>" />
	<?php
	// Verified Dentist Schema (NO fabricated aggregateRating or review counts)
	$schema = array(
		'@context'           => 'https://schema.org',
		'@type'              => 'Dentist',
		'name'               => $cfg['name'],
		'url'                => home_url( '/' ),
		'telephone'          => array( $cfg['primary_phone'], $cfg['secondary_phone'] ),
		'email'              => $cfg['primary_email'],
		'founder'            => array(
			'@type' => 'Person',
			'name'  => $cfg['director'],
		),
		'address'            => array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => '#54, First Floor, Indane - Pattammal Gas Agency, Mudichur Road, West Tambaram',
			'addressLocality' => 'Chennai',
			'addressRegion'   => 'Tamil Nadu',
			'postalCode'      => '600045',
			'addressCountry'  => 'IN',
		),
		'openingHoursSpecification' => array(
			array(
				'@type'     => 'OpeningHoursSpecification',
				'dayOfWeek' => array( 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday' ),
				'opens'     => '09:00',
				'closes'    => '13:30',
			),
			array(
				'@type'     => 'OpeningHoursSpecification',
				'dayOfWeek' => array( 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday' ),
				'opens'     => '16:30',
				'closes'    => '21:00',
			),
		),
		'sameAs'             => array( $cfg['instagram_url'] ),
	);
	?>
	<script type="application/ld+json"><?php echo wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ); ?></script>
	<?php
	if ( is_singular( 'aj_treatment' ) ) {
		$proc = array(
			'@context'    => 'https://schema.org',
			'@type'       => 'MedicalProcedure',
			'name'        => get_the_title(),
			'description' => wp_trim_words( $desc, 32, '' ),
			'url'         => get_permalink(),
			'provider'    => array(
				'@type' => 'Dentist',
				'name'  => $cfg['name'],
			),
		);
		?>
		<script type="application/ld+json"><?php echo wp_json_encode( $proc, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ); ?></script>
		<?php
	}
}
add_action( 'wp_head', 'aj_dental_render_seo_head', 5 );
