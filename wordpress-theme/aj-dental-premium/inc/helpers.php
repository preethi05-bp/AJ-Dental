<?php
/**
 * Helper functions & verified clinic defaults for AJ Dental Premium Theme.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function aj_mod( $key, $default = '' ) {
	return get_theme_mod( $key, $default );
}

function aj_clinic_config() {
	return array(
		'name'               => aj_mod( 'aj_clinic_name', 'AJ Multispeciality Dental Clinic' ),
		'director'           => aj_mod( 'aj_director_name', 'Dr. Mercy Sakthivel' ),
		'director_role'      => aj_mod( 'aj_director_role', 'Managing Director & Dental Surgeon' ),
		'director_bio'       => aj_mod(
			'aj_director_bio',
			'Dr. Mercy Sakthivel leads the clinical philosophy and patient care standards at AJ Multispeciality Dental Clinic. Known for her gentle chairside manner, thorough diagnostic explanations, and active listening, she ensures that every patient—from young children to seniors requiring restorative care—feels genuinely heard and cared for.'
		),
		'director_photo'     => aj_mod( 'aj_director_photo', AJ_THEME_URI . '/assets/images/clinic-dr-mercy-portrait.webp' ),
		'address'            => aj_mod( 'aj_clinic_address', '#54, First Floor, Indane - Pattammal Gas Agency, Mudichur Road, West Tambaram, Tambaram, Chennai - 600045, Tamil Nadu, India' ),
		'primary_phone'      => aj_mod( 'aj_primary_phone', '+91 99766 75353' ),
		'secondary_phone'    => aj_mod( 'aj_secondary_phone', '+91 73972 32369' ),
		'whatsapp_number'    => preg_replace( '/[^\d]/', '', aj_mod( 'aj_whatsapp_number', '919976675353' ) ),
		'whatsapp_prefill'   => aj_mod( 'aj_whatsapp_prefill', 'Hello AJ Multispeciality Dental Clinic, I would like to enquire about an appointment.' ),
		'primary_email'      => aj_mod( 'aj_primary_email', 'clinicajdental@gmail.com' ),
		'secondary_email'    => aj_mod( 'aj_secondary_email', 'mercydentist1999@gmail.com' ),
		'hours_mon_sat'      => aj_mod( 'aj_hours_mon_sat', 'Mon – Sat: 9:00 AM – 1:30 PM & 4:30 PM – 9:00 PM' ),
		'hours_sunday'       => aj_mod( 'aj_hours_sunday', 'Sunday: By Appointment' ),
		'instagram_url'      => aj_mod( 'aj_instagram_url', 'https://www.instagram.com/a.j.dentalcare?igsh=NHA1MHRiZWF5enVm' ),
		'instagram_handle'   => aj_mod( 'aj_instagram_handle', '@a.j.dentalcare' ),
		'maps_embed_url'     => aj_mod( 'aj_maps_embed_url', 'https://www.google.com/maps?q=AJ+Multispeciality+Dental+Clinic,+54+Mudichur+Road,+West+Tambaram,+Chennai+600045&output=embed' ),
		'maps_directions'    => aj_mod( 'aj_maps_directions_url', 'https://www.google.com/maps/dir/?api=1&destination=AJ+Multispeciality+Dental+Clinic+54+Mudichur+Road+West+Tambaram+Chennai+600045' ),
		'footer_summary'     => aj_mod( 'aj_footer_summary', 'Ethical, patient-centric dental healthcare in West Tambaram, Chennai. Blending modern clinical dentistry, Class-B autoclave sterilization, and gentle family care for every smile.' ),
		'footer_disclaimer'  => aj_mod( 'aj_footer_disclaimer', 'Information published on this website is for general educational awareness and appointment enquiry facilitation only. It does not constitute a definitive medical diagnosis, dental prognosis, or substitute for an in-person clinical examination and diagnostic radiography by a qualified dental surgeon. Treatment plans and outcomes vary per individual.' ),
	);
}

function aj_whatsapp_url( $custom_text = '' ) {
	$cfg  = aj_clinic_config();
	$text = $custom_text ? $custom_text : $cfg['whatsapp_prefill'];
	return 'https://api.whatsapp.com/send/?phone=' . rawurlencode( $cfg['whatsapp_number'] ) . '&text=' . rawurlencode( $text );
}

function aj_tel_href( $phone ) {
	return 'tel:' . preg_replace( '/[^\d+]/', '', $phone );
}

function aj_asset_image_or_thumb( $post_id, $meta_key, $fallback_file ) {
	if ( $post_id && has_post_thumbnail( $post_id ) ) {
		return get_the_post_thumbnail_url( $post_id, 'large' );
	}
	$meta_file = $post_id ? get_post_meta( $post_id, $meta_key, true ) : '';
	$file      = $meta_file ? $meta_file : $fallback_file;
	return $file ? AJ_THEME_URI . '/assets/images/' . ltrim( $file, '/' ) : '';
}

function aj_get_page_url_by_slug( $slug, $fallback = '/' ) {
	$candidates = is_array( $slug ) ? $slug : array( $slug );
	if ( in_array( 'about', $candidates, true ) && ! in_array( 'about-us', $candidates, true ) ) {
		$candidates[] = 'about-us';
	}

	foreach ( $candidates as $candidate ) {
		$page = get_page_by_path( $candidate );
		if ( $page && 'publish' === $page->post_status ) {
			return get_permalink( $page );
		}
	}

	if ( in_array( 'about', $candidates, true ) ) {
		$assigned = get_pages(
			array(
				'meta_key'    => '_wp_page_template',
				'meta_value'  => 'templates/page-about.php',
				'post_status' => 'publish',
				'number'      => 1,
			)
		);
		if ( ! empty( $assigned ) ) {
			return get_permalink( $assigned[0] );
		}
	}

	return home_url( $fallback );
}

/**
 * Determine whether current request displays the About Us page regardless of slug or template assignment.
 */
function aj_is_about_page() {
	return is_page( array( 'about', 'about-us' ) ) || is_page_template( 'templates/page-about.php' );
}

/**
 * Redirect /about-us/ -> /about/ (or /about/ -> /about-us/) only on 404 when the alternate slug exists,
 * guaranteeing both URLs render the complete About Us page without creating duplicate DB pages.
 */
function aj_about_slug_redirect() {
	if ( ! is_404() || is_admin() ) {
		return;
	}
	global $wp;
	$request_path = isset( $wp->request ) ? trim( (string) $wp->request, '/' ) : '';
	if ( 'about-us' === $request_path ) {
		$target = get_page_by_path( 'about' );
		if ( $target && 'publish' === $target->post_status ) {
			wp_safe_redirect( get_permalink( $target ), 301 );
			exit;
		}
	} elseif ( 'about' === $request_path ) {
		$target = get_page_by_path( 'about-us' );
		if ( $target && 'publish' === $target->post_status ) {
			wp_safe_redirect( get_permalink( $target ), 301 );
			exit;
		}
	}
}
add_action( 'template_redirect', 'aj_about_slug_redirect' );

/**
 * Resolve configurable About Us settings with verified defaults matching React AboutPage.jsx.
 */
function aj_about_config() {
	$cfg       = aj_clinic_config();
	$mods      = (array) get_theme_mods();
	$reception = AJ_THEME_URI . '/assets/images/clinic-dr-mercy-reception.webp';
	$portrait  = AJ_THEME_URI . '/assets/images/clinic-dr-mercy-portrait.webp';

	if ( array_key_exists( 'aj_about_director_photo', $mods ) && ! empty( $mods['aj_about_director_photo'] ) ) {
		$director_photo = $mods['aj_about_director_photo'];
	} elseif ( array_key_exists( 'aj_director_photo', $mods ) && ! empty( $mods['aj_director_photo'] ) && $mods['aj_director_photo'] !== $portrait ) {
		$director_photo = $mods['aj_director_photo'];
	} else {
		$director_photo = $reception;
	}

	$raw_badges = aj_mod( 'aj_about_leader_badges', 'Active Listening, Tooth Preservation, Gentle Pediatric Care, Hospital Hygiene' );
	$badges     = array_values( array_filter( array_map( 'trim', preg_split( '/[\r\n,|]+/', (string) $raw_badges ) ) ) );

	$default_bio_1 = 'AJ Multispeciality Dental Clinic is led by ' . $cfg['director'] . ', a dedicated dental surgeon respected for hands-on care, meticulous clinical standards, and deep ties to the Tambaram community.';
	$default_bio_2 = "Dr. Sakthivel believes exceptional dentistry begins with active listening. By taking time to understand each patient's symptoms, concerns, and goals, she creates tailored treatment roadmaps prioritizing natural tooth preservation, biological function, and harmonious aesthetics. Under her guidance, the clinic established Riya's Pedo Care for children and an international Dental Tourism Desk.";

	$treatments_url = get_post_type_archive_link( 'aj_treatment' ) ?: home_url( '/treatments/' );
	$gallery_url    = aj_get_page_url_by_slug( 'gallery', '/gallery/' );
	$dentists_url   = get_post_type_archive_link( 'aj_visiting_dentist' ) ?: home_url( '/visiting-dentists/' );

	return array(
		'show_intro'              => (bool) aj_mod( 'aj_about_show_intro', true ),
		'show_leadership'         => (bool) aj_mod( 'aj_about_show_leadership', true ),
		'show_values'             => (bool) aj_mod( 'aj_about_show_values', true ),
		'show_sterilization'      => (bool) aj_mod( 'aj_about_show_sterilization', true ),
		'gutenberg_mode'          => aj_mod( 'aj_about_gutenberg_mode', 'append' ),
		'hero_eyebrow'            => aj_mod( 'aj_about_hero_eyebrow', 'Dedicated to Ethical Healthcare' ),
		'hero_title'              => aj_mod( 'aj_about_hero_title', 'About AJ Multispeciality Dental Clinic' ),
		'hero_lead'               => aj_mod( 'aj_about_hero_lead', 'Combining clinical precision with genuine human compassion to provide family-centered dental care in West Tambaram, Chennai.' ),
		'intro_eyebrow'           => aj_mod( 'aj_about_intro_eyebrow', 'Our Clinical Approach' ),
		'intro_heading'           => aj_mod( 'aj_about_intro_heading', 'Redefining the Dental Experience in Tambaram' ),
		'intro_lead'              => aj_mod( 'aj_about_intro_lead', 'AJ Multispeciality Dental Clinic was founded with a singular purpose: to deliver ethical, thorough dental treatments in a welcoming, stress-free setting where every patient is treated with warmth and respect.' ),
		'intro_body'              => aj_mod( 'aj_about_intro_body', 'From routine preventive check-ups to complex restorative and cosmetic care, our focus remains squarely on long-term oral health rather than quick, temporary fixes. Recognizing that dental visits can feel overwhelming for many individuals, our team prioritizes unhurried explanations, gentle chairside technique, and clear dialogue.' ),
		'intro_cta_primary_label' => aj_mod( 'aj_about_intro_cta_primary_label', 'Schedule a Consultation' ),
		'intro_cta_primary_url'   => aj_mod( 'aj_about_intro_cta_primary_url', '' ),
		'intro_cta_sec_label'     => aj_mod( 'aj_about_intro_cta_sec_label', 'Explore Dental Treatments' ),
		'intro_cta_sec_url'       => aj_mod( 'aj_about_intro_cta_sec_url', '' ) ?: $treatments_url,
		'operatory_photo'         => aj_mod( 'aj_about_operatory_photo', AJ_THEME_URI . '/assets/images/clinic-operatory-green.webp' ),
		'operatory_caption_title' => aj_mod( 'aj_about_operatory_caption_title', 'Patient-First Operatories' ),
		'operatory_caption_sub'   => aj_mod( 'aj_about_operatory_caption_sub', 'West Tambaram, Chennai • Mudichur Road' ),
		'leader_eyebrow'          => aj_mod( 'aj_about_leader_eyebrow', 'Managing Director' ),
		'director_photo'          => $director_photo,
		'leader_bio_1'            => aj_mod( 'aj_about_leader_bio_1', $default_bio_1 ),
		'leader_bio_2'            => aj_mod( 'aj_about_leader_bio_2', $default_bio_2 ),
		'leader_badges'           => $badges,
		'values_eyebrow'          => aj_mod( 'aj_about_values_eyebrow', 'Rooted in Purpose' ),
		'values_heading'          => aj_mod( 'aj_about_values_heading', 'Vision, Mission & Core Values' ),
		'values_lead'             => aj_mod( 'aj_about_values_lead', 'Guiding principles behind every consultation, diagnosis, and clinical procedure at AJ Multispeciality Dental Clinic.' ),
		'vision_eyebrow'          => aj_mod( 'aj_about_vision_eyebrow', 'Our Vision' ),
		'vision_title'            => aj_mod( 'aj_about_vision_title', 'Trusted Advancement in Tambaram' ),
		'vision_text'             => aj_mod( 'aj_about_vision_text', 'To become the most trusted and advanced dental clinic in Tambaram, known for delivering exceptional care, pioneering modern dentistry, and inspiring confident smiles through integrity, innovation, and community-focused service.' ),
		'mission_eyebrow'         => aj_mod( 'aj_about_mission_eyebrow', 'Our Mission' ),
		'mission_title'           => aj_mod( 'aj_about_mission_title', 'Compassionate, Ethical Precision' ),
		'mission_text'            => aj_mod( 'aj_about_mission_text', 'To provide personalized, ethical, and high-quality dental care that prioritizes patient comfort, long-term health, and clinical excellence. By integrating modern dental technology with skilled hands and compassionate hearts, we aim to redefine the dental experience for families.' ),
		'core_values'             => array(
			array(
				'num'   => '01',
				'title' => aj_mod( 'aj_about_value_1_title', 'Compassion' ),
				'desc'  => aj_mod( 'aj_about_value_1_desc', 'Treating every patient with empathy, warmth, and gentle respect.' ),
			),
			array(
				'num'   => '02',
				'title' => aj_mod( 'aj_about_value_2_title', 'Integrity' ),
				'desc'  => aj_mod( 'aj_about_value_2_desc', 'Honest advice without unnecessary procedures.' ),
			),
			array(
				'num'   => '03',
				'title' => aj_mod( 'aj_about_value_3_title', 'Precision' ),
				'desc'  => aj_mod( 'aj_about_value_3_desc', 'High-standard dental engineering and clinical accuracy.' ),
			),
			array(
				'num'   => '04',
				'title' => aj_mod( 'aj_about_value_4_title', 'Excellence' ),
				'desc'  => aj_mod( 'aj_about_value_4_desc', 'Continuous learning and modern hygiene standards.' ),
			),
		),
		'steril_eyebrow'          => aj_mod( 'aj_about_steril_eyebrow', 'Zero Compromise Safety' ),
		'steril_heading'          => aj_mod( 'aj_about_steril_heading', 'Hospital-Grade Infection Control & Autoclave Sterilization' ),
		'steril_lead'             => aj_mod( 'aj_about_steril_lead', 'Every operatory and instrument follows a verifiable multi-step sterilization cycle between appointments.' ),
		'steril_cards'            => array(
			array(
				'title' => aj_mod( 'aj_about_steril_1_title', 'Multi-Step Pressurized Autoclaving' ),
				'desc'  => aj_mod( 'aj_about_steril_1_desc', 'All surgical and non-disposable instruments undergo ultrasonic pre-cleaning, sterilization pouch packaging with chemical indicators, and Class-B autoclave sterilization.' ),
			),
			array(
				'title' => aj_mod( 'aj_about_steril_2_title', 'Disposables for Every Patient' ),
				'desc'  => aj_mod( 'aj_about_steril_2_desc', 'Gloves, suction tips, patient drapes, glasses, and needles are single-use disposables opened directly in front of the patient and safely discarded.' ),
			),
			array(
				'title' => aj_mod( 'aj_about_steril_3_title', 'Operatory Surface Disinfection' ),
				'desc'  => aj_mod( 'aj_about_steril_3_desc', 'Dental chairs, unit surfaces, and overhead operatory lights are thoroughly disinfected with hospital-grade broad-spectrum surface antimicrobials between every appointment.' ),
			),
		),
		'cta_gallery_label'       => aj_mod( 'aj_about_cta_gallery_label', 'Tour Our Clinic & Team' ),
		'cta_gallery_url'         => aj_mod( 'aj_about_cta_gallery_url', '' ) ?: $gallery_url,
		'cta_dentists_label'      => aj_mod( 'aj_about_cta_dentists_label', 'Meet Visiting Specialists (Demo Directory)' ),
		'cta_dentists_url'        => aj_mod( 'aj_about_cta_dentists_url', '' ) ?: $dentists_url,
	);
}

/**
 * Safely link Riya's Pedo Care and Dental Tourism Desk mentions inside escaped leader bio copy.
 */
function aj_format_about_leader_bio( $text ) {
	$escaped     = esc_html( (string) $text );
	$pedo_url    = esc_url( aj_get_page_url_by_slug( 'riyas-pedo-care', '/riyas-pedo-care/' ) );
	$tourism_url = esc_url( aj_get_page_url_by_slug( 'dental-tourism', '/dental-tourism/' ) );

	$pedo_link    = '<a href="' . $pedo_url . '" style="color:var(--aj-champagne-text);font-weight:600;">Riya&#039;s Pedo Care</a>';
	$tourism_link = '<a href="' . $tourism_url . '" style="color:var(--aj-champagne-text);font-weight:600;">Dental Tourism Desk</a>';

	// Single-pass strtr prevents sequential re-matching into nested <a> tags.
	return strtr(
		$escaped,
		array(
			'Riya&#039;s Pedo Care' => $pedo_link,
			'Riya&apos;s Pedo Care' => $pedo_link,
			"Riya's Pedo Care"      => $pedo_link,
			'Riya’s Pedo Care'      => $pedo_link,
			'Dental Tourism Desk'   => $tourism_link,
		)
	);
}

/**
 * Render an optimized WebP <img> with optional responsive -480w.webp srcset, dimensions, decoding & priority.
 */
function aj_render_img( $img_url, $alt, $width, $height, $args = array() ) {
	$eager    = ! empty( $args['eager'] );
	$priority = ! empty( $args['priority'] );
	$sizes    = isset( $args['sizes'] ) ? $args['sizes'] : '(max-width: 768px) 92vw, 480px';
	$class    = isset( $args['class'] ) ? $args['class'] : '';
	$style    = isset( $args['style'] ) ? $args['style'] : '';

	$srcset   = '';
	$base_uri = AJ_THEME_URI . '/assets/images/';
	if ( 0 === strpos( $img_url, $base_uri ) && substr( $img_url, -5 ) === '.webp' ) {
		$rel_file = substr( $img_url, strlen( $base_uri ) );
		$full_fs  = AJ_THEME_DIR . '/assets/images/' . $rel_file;
		$mob_file = substr( $rel_file, 0, -5 ) . '-480w.webp';
		$mob_fs   = AJ_THEME_DIR . '/assets/images/' . $mob_file;
		if ( file_exists( $mob_fs ) && file_exists( $full_fs ) ) {
			$srcset = AJ_THEME_URI . '/assets/images/' . $mob_file . ' 480w, ' . $img_url . ' ' . (int) $width . 'w';
		}
	}

	$attrs  = 'src="' . esc_url( $img_url ) . '" alt="' . esc_attr( $alt ) . '" width="' . (int) $width . '" height="' . (int) $height . '"';
	$attrs .= ' decoding="async" loading="' . ( $eager ? 'eager' : 'lazy' ) . '"';
	if ( $priority ) {
		$attrs .= ' fetchpriority="high"';
	}
	if ( $srcset ) {
		$attrs .= ' srcset="' . esc_attr( $srcset ) . '" sizes="' . esc_attr( $sizes ) . '"';
	}
	if ( $class ) {
		$attrs .= ' class="' . esc_attr( $class ) . '"';
	}
	if ( $style ) {
		$attrs .= ' style="' . esc_attr( $style ) . '"';
	}
	return '<img ' . $attrs . ' />';
}

/**
 * Verified clinic FAQ catalog used consistently across UI templates and FAQPage JSON-LD.
 */
function aj_get_faqs_data( $scope = 'all' ) {
	$cfg = aj_clinic_config();
	$all = array(
		array(
			'cat'   => 'Choosing & Booking',
			'home'  => true,
			'q'     => 'How do I choose a dental clinic in West Tambaram?',
			'a'     => 'Look for verified dental surgeon oversight, documented Class-B autoclave sterilization protocols, transparent pre-treatment review of options and timelines, dedicated specialty support for children and restorative procedures, and convenient local clinic timings.',
		),
		array(
			'cat'   => 'Treatments',
			'home'  => true,
			'q'     => 'What dental treatments are available at AJ Dental in Tambaram?',
			'a'     => "AJ Multispeciality Dental Clinic offers 12 core clinical services including Dental Implants, Clear Aligners & Braces, Root Canal Treatment, Crowns & Fixed Bridges, Teeth Whitening & Cosmetic Dentistry, Pediatric Dentistry at Riya's Pedo Care, Gum Treatments & Flap Surgery, Oral Surgery & Wisdom Teeth, Dental Trauma Care, Complete & Partial Dentures, Scaling & Polishing, and Dental Tourism coordination.",
		),
		array(
			'cat'   => 'Choosing & Booking',
			'home'  => true,
			'q'     => 'How can I book an appointment or contact AJ Dental via WhatsApp?',
			'a'     => 'Request a slot through our online booking form, call ' . $cfg['primary_phone'] . ' or ' . $cfg['secondary_phone'] . ', or message us directly via WhatsApp. Online submissions remain pending until reception confirms your consultation timing.',
		),
		array(
			'cat'   => 'Treatments',
			'home'  => false,
			'q'     => 'Does AJ Dental provide dental implants, braces, and clear aligners?',
			'a'     => 'Yes. Dental Implants are planned using clinical assessments and digital imaging, while orthodontic care includes transparent removable Clear Aligners as well as metal and ceramic braces.',
		),
		array(
			'cat'   => 'Pediatric Dentistry',
			'home'  => true,
			'q'     => "Is pediatric dental care available at Riya's Pedo Care?",
			'a'     => "Yes. Riya's Pedo Care is AJ Multispeciality Dental Clinic's child-focused dental wing in West Tambaram, utilizing gentle Tell-Show-Do visits, pit and fissure sealants, topical fluoride, oral habit guidance, and child-friendly restorations.",
		),
		array(
			'cat'   => 'Location & Timings',
			'home'  => true,
			'q'     => 'Where is AJ Multispeciality Dental Clinic located and what are the hours?',
			'a'     => $cfg['address'] . '. Open ' . $cfg['hours_mon_sat'] . '; ' . $cfg['hours_sunday'] . '.',
		),
		array(
			'cat'   => 'Clinical Care & Hygiene',
			'home'  => false,
			'q'     => 'What happens during my first dental consultation with Dr. Mercy Sakthivel?',
			'a'     => $cfg['director'] . ' conducts an unhurried oral examination, checks digital X-rays when indicated, explains findings transparently, and discusses suitable treatment options before starting care.',
		),
		array(
			'cat'   => 'Treatments',
			'home'  => false,
			'q'     => 'Are root canal treatments and dental fillings uncomfortable?',
			'a'     => 'Modern local anesthesia, rotary endodontics, and patient-paced care keep root canal therapy and tooth-colored fillings gentle and comfortable.',
		),
		array(
			'cat'   => 'Clinical Care & Hygiene',
			'home'  => false,
			'q'     => 'What sterilization standards does AJ Multispeciality Dental Clinic follow?',
			'a'     => 'Reusable instruments undergo ultrasonic cleaning, indicator pouch sealing, and pressurized Class-B autoclave sterilization, paired with fresh single-use disposables for every patient and surface disinfection between visits.',
		),
		array(
			'cat'   => 'Clinical Care & Hygiene',
			'home'  => false,
			'q'     => 'Are visiting dental specialist consultations available?',
			'a'     => 'Yes. Multispeciality care spans orthodontics, endodontics, prosthodontics, periodontics, and oral surgery alongside general and pediatric consultations. Please contact reception for visiting specialist timings.',
		),
		array(
			'cat'   => 'Dental Tourism',
			'home'  => false,
			'q'     => 'How do international patients plan dental tourism visits in Chennai?',
			'a'     => 'Overseas patients submit an enquiry or share X-rays remotely for preliminary review and virtual discussion prior to traveling. Our West Tambaram clinic sits approximately 15 to 20 minutes from Chennai International Airport (MAA).',
		),
	);

	if ( 'home' === $scope ) {
		return array_values( array_filter( $all, function ( $item ) { return ! empty( $item['home'] ); } ) );
	}
	if ( 'pedo' === $scope ) {
		return array(
			array(
				'cat' => 'Pediatric Dentistry',
				'q'   => "When should my child first visit Riya's Pedo Care?",
				'a'   => 'An initial check-up around age 1 or within 6 months of the first baby tooth erupting is recommended so children build comfort with positive preventive visits early.',
			),
			array(
				'cat' => 'Pediatric Dentistry',
				'q'   => 'Are primary milk teeth important if they shed later?',
				'a'   => 'Yes. Healthy milk teeth support comfortable chewing, clear speech development, and hold natural arch space guiding permanent adult teeth into proper alignment.',
			),
			array(
				'cat' => 'Pediatric Dentistry',
				'q'   => 'How does the Tell-Show-Do approach help anxious children?',
				'a'   => 'We introduce dental mirrors and gentle air/water using friendly non-threatening words, demonstrate softly on a fingertip first, and move at a calm pace only once your child feels relaxed.',
			),
			array(
				'cat' => 'Pediatric Dentistry',
				'q'   => 'What oral habit guidance and preventive options are offered?',
				'a'   => 'Services include pit and fissure sealants, topical fluoride remineralization, tooth-colored fillings, milk-tooth crowns, and supportive guidance for thumb-sucking or tongue-thrusting habits.',
			),
		);
	}
	return $all;
}

/**
 * Reusable PHP Renderer for Enquiry / Appointment Form (used by templates & plugin shortcodes).
 */
function aj_dental_render_enquiry_form( $mode = 'appointment', $default_treatment = 'General Dental Checkup' ) {
	$options = apply_filters(
		'aj_dental_treatment_options',
		array(
			'General Dental Checkup',
			'Dental Implants',
			'Clear Aligners & Braces',
			'Root Canal Treatment',
			'Crowns & Fixed Bridges',
			'Teeth Whitening & Cosmetic Dentistry',
			"Riya's Pedo Care (Child Dentistry)",
			'Gum Treatments & Flap Surgery',
			'Oral Surgery & Wisdom Teeth',
			'Dental Trauma Care',
			'Complete & Partial Dentures',
			'Scaling & Polishing',
			'International Dental Tourism Consultation',
		)
	);
	$time_slots = array(
		'Morning Session (9:00 AM – 1:30 PM)',
		'Evening Session (4:30 PM – 9:00 PM)',
		'Sunday (By Prior Appointment)',
		'Any Convenient Slot',
	);
	$uid      = wp_unique_id( 'ajform-' );
	$today    = current_time( 'Y-m-d' );
	$btn_text = ( 'tourism' === $mode )
		? __( 'Submit International Consultation Enquiry', 'aj-dental-premium' )
		: __( 'Request Appointment Slot', 'aj-dental-premium' );

	ob_start();
	?>
	<form class="aj-enquiry-form" data-aj-enquiry-form novalidate>
		<input type="hidden" name="mode" value="<?php echo esc_attr( $mode ); ?>" />
		<div class="sr-only" aria-hidden="true">
			<label for="<?php echo esc_attr( $uid ); ?>-hp"><?php esc_html_e( 'Leave this field blank', 'aj-dental-premium' ); ?></label>
			<input id="<?php echo esc_attr( $uid ); ?>-hp" type="text" name="website_hp" tabindex="-1" autocomplete="off" />
		</div>

		<div class="alert" data-form-status role="status" aria-live="polite" hidden style="margin-bottom:1.1rem;"></div>

		<div class="form-grid">
			<div class="form-field">
				<label class="form-label" for="<?php echo esc_attr( $uid ); ?>-name"><?php esc_html_e( 'Patient Full Name *', 'aj-dental-premium' ); ?></label>
				<input id="<?php echo esc_attr( $uid ); ?>-name" type="text" name="fullName" class="form-control" placeholder="<?php esc_attr_e( 'Your full name', 'aj-dental-premium' ); ?>" required />
				<span class="form-error" data-err="fullName"></span>
			</div>

			<div class="form-field">
				<label class="form-label" for="<?php echo esc_attr( $uid ); ?>-phone"><?php esc_html_e( 'Phone / WhatsApp Number *', 'aj-dental-premium' ); ?></label>
				<input id="<?php echo esc_attr( $uid ); ?>-phone" type="tel" name="phone" class="form-control" placeholder="+91 9XXXX XXXXX" required />
				<span class="form-error" data-err="phone"></span>
			</div>

			<?php if ( 'tourism' === $mode ) : ?>
				<div class="form-field">
					<label class="form-label" for="<?php echo esc_attr( $uid ); ?>-country"><?php esc_html_e( 'Country of Residence *', 'aj-dental-premium' ); ?></label>
					<input id="<?php echo esc_attr( $uid ); ?>-country" type="text" name="country" class="form-control" placeholder="<?php esc_attr_e( 'e.g., UAE, UK, USA, Singapore', 'aj-dental-premium' ); ?>" required />
					<span class="form-error" data-err="country"></span>
				</div>
			<?php endif; ?>

			<div class="form-field">
				<label class="form-label" for="<?php echo esc_attr( $uid ); ?>-email">
					<?php echo ( 'tourism' === $mode ) ? esc_html__( 'Email Address *', 'aj-dental-premium' ) : esc_html__( 'Email Address (Optional)', 'aj-dental-premium' ); ?>
				</label>
				<input id="<?php echo esc_attr( $uid ); ?>-email" type="email" name="email" class="form-control" placeholder="you@example.com" <?php echo ( 'tourism' === $mode ) ? 'required' : ''; ?> />
				<span class="form-error" data-err="email"></span>
			</div>

			<div class="form-field">
				<label class="form-label" for="<?php echo esc_attr( $uid ); ?>-treatment"><?php esc_html_e( 'Treatment of Interest', 'aj-dental-premium' ); ?></label>
				<select id="<?php echo esc_attr( $uid ); ?>-treatment" name="treatment" class="form-control">
					<?php foreach ( $options as $opt ) : ?>
						<option value="<?php echo esc_attr( $opt ); ?>" <?php selected( $default_treatment, $opt ); ?>>
							<?php echo esc_html( $opt ); ?>
						</option>
					<?php endforeach; ?>
				</select>
			</div>

			<?php if ( 'tourism' === $mode ) : ?>
				<div class="form-field">
					<label class="form-label" for="<?php echo esc_attr( $uid ); ?>-travel"><?php esc_html_e( 'Approximate Planned Visit Period', 'aj-dental-premium' ); ?></label>
					<input id="<?php echo esc_attr( $uid ); ?>-travel" type="text" name="travelPeriod" class="form-control" placeholder="<?php esc_attr_e( 'e.g., February 2027 (2 weeks)', 'aj-dental-premium' ); ?>" />
				</div>
			<?php else : ?>
				<div class="form-field">
					<label class="form-label" for="<?php echo esc_attr( $uid ); ?>-date"><?php esc_html_e( 'Preferred Date', 'aj-dental-premium' ); ?></label>
					<input id="<?php echo esc_attr( $uid ); ?>-date" type="date" name="preferredDate" min="<?php echo esc_attr( $today ); ?>" class="form-control" />
				</div>

				<div class="form-field">
					<label class="form-label" for="<?php echo esc_attr( $uid ); ?>-time"><?php esc_html_e( 'Preferred Time Slot', 'aj-dental-premium' ); ?></label>
					<select id="<?php echo esc_attr( $uid ); ?>-time" name="preferredTime" class="form-control">
						<?php foreach ( $time_slots as $slot ) : ?>
							<option value="<?php echo esc_attr( $slot ); ?>"><?php echo esc_html( $slot ); ?></option>
						<?php endforeach; ?>
					</select>
				</div>
			<?php endif; ?>

			<div class="form-field form-field--full">
				<label class="form-label" for="<?php echo esc_attr( $uid ); ?>-notes"><?php esc_html_e( 'Brief Dental Concern or Note (Optional — avoid sensitive medical history)', 'aj-dental-premium' ); ?></label>
				<textarea id="<?php echo esc_attr( $uid ); ?>-notes" name="notes" class="form-control" placeholder="<?php esc_attr_e( 'Share your dental question, concern, or preferred visiting dentist.', 'aj-dental-premium' ); ?>"></textarea>
			</div>

			<div class="form-field form-field--full">
				<label class="form-consent">
					<input type="checkbox" name="consent" value="1" />
					<span><?php esc_html_e( 'I authorize AJ Multispeciality Dental Clinic to contact me via phone, WhatsApp, or email to review and confirm this appointment request. *', 'aj-dental-premium' ); ?></span>
				</label>
				<span class="form-error" data-err="consent"></span>
			</div>

			<div class="form-field form-field--full" style="display:flex;flex-wrap:wrap;gap:0.75rem;margin-top:0.35rem;">
				<button type="submit" class="btn btn--primary"><?php echo esc_html( $btn_text ); ?></button>
				<a href="<?php echo esc_url( aj_whatsapp_url() ); ?>" target="_blank" rel="noopener noreferrer" class="btn btn--whatsapp">
					<?php esc_html_e( 'Send via WhatsApp', 'aj-dental-premium' ); ?>
				</a>
			</div>
		</div>

		<p style="font-size:0.78rem;color:var(--aj-ink-muted);margin-top:0.9rem;">
			<?php esc_html_e( 'Note: Online submissions are requests until clinic reception confirms your appointment slot.', 'aj-dental-premium' ); ?>
		</p>
	</form>
	<?php
	return ob_get_clean();
}

/**
 * Reusable Visiting Dentist Card Renderer.
 */
function aj_dental_render_dentist_card( $post_id, $heading_tag = 'h3' ) {
	$tag      = in_array( $heading_tag, array( 'h2', 'h3' ), true ) ? $heading_tag : 'h3';
	$is_demo  = get_post_meta( $post_id, '_aj_dentist_is_demo', true );
	$featured = get_post_meta( $post_id, '_aj_dentist_featured', true );
	$qual     = get_post_meta( $post_id, '_aj_dentist_qualifications', true );
	$spec     = get_post_meta( $post_id, '_aj_dentist_specialization', true );
	$exp      = get_post_meta( $post_id, '_aj_dentist_experience', true );
	$reg      = get_post_meta( $post_id, '_aj_dentist_reg_number', true );
	$days     = get_post_meta( $post_id, '_aj_dentist_visiting_days', true );
	$timings  = get_post_meta( $post_id, '_aj_dentist_timings', true );
	$terms    = wp_get_post_terms( $post_id, 'aj_dentist_specialty', array( 'fields' => 'slugs' ) );
	$cat_attr = ! is_wp_error( $terms ) ? implode( '|', $terms ) : '';
	?>
	<article class="dentist-card" data-categories="<?php echo esc_attr( $cat_attr ); ?>" data-reveal>
		<div class="dentist-card__portrait">
			<?php if ( '1' === $is_demo ) : ?>
				<span class="demo-badge dentist-card__demo-corner"><?php esc_html_e( 'DEMO / SAMPLE', 'aj-dental-premium' ); ?></span>
			<?php endif; ?>

			<?php if ( has_post_thumbnail( $post_id ) ) : ?>
				<?php echo get_the_post_thumbnail( $post_id, 'medium_large', array( 'loading' => 'lazy', 'decoding' => 'async', 'style' => 'width:100%;height:100%;object-fit:cover;position:absolute;inset:0;' ) ); ?>
			<?php else : ?>
				<svg width="118" height="118" viewBox="0 0 120 120" fill="none" aria-hidden="true">
					<circle cx="60" cy="60" r="56" fill="#FFFFFF" stroke="#235c6d" stroke-opacity="0.28" stroke-width="1.5" />
					<circle cx="60" cy="46" r="18" fill="#235c6d" fill-opacity="0.14" stroke="#235c6d" stroke-width="1.6" />
					<path d="M28 96 C32 76, 46 68, 60 68 C74 68, 88 76, 92 96" fill="#235c6d" fill-opacity="0.1" stroke="#235c6d" stroke-width="1.6" stroke-linecap="round" />
				</svg>
			<?php endif; ?>
		</div>
		<div class="dentist-card__body">
			<div style="display:flex;justify-content:space-between;align-items:center;gap:8px;flex-wrap:wrap;">
				<<?php echo esc_attr( $tag ); ?> class="dentist-card__name" style="font-size:1.55rem;"><?php echo esc_html( get_the_title( $post_id ) ); ?></<?php echo esc_attr( $tag ); ?>>
				<?php if ( '1' === $featured ) : ?>
					<span style="font-size:0.7rem;font-weight:700;padding:0.2rem 0.65rem;border-radius:99px;background:var(--aj-champagne-soft);color:var(--aj-champagne-text);">
						<?php esc_html_e( 'Featured', 'aj-dental-premium' ); ?>
					</span>
				<?php endif; ?>
			</div>
			<?php if ( $qual ) : ?>
				<div class="dentist-card__qual"><?php echo esc_html( $qual ); ?></div>
			<?php endif; ?>
			<div class="dentist-card__meta">
				<?php if ( $spec ) : ?><span><strong><?php esc_html_e( 'Specialization:', 'aj-dental-premium' ); ?></strong> <?php echo esc_html( $spec ); ?></span><?php endif; ?>
				<?php if ( $exp ) : ?><span><strong><?php esc_html_e( 'Experience:', 'aj-dental-premium' ); ?></strong> <?php echo esc_html( $exp ); ?></span><?php endif; ?>
				<?php if ( $days ) : ?><span><strong><?php esc_html_e( 'Visiting Days:', 'aj-dental-premium' ); ?></strong> <?php echo esc_html( $days ); ?></span><?php endif; ?>
				<?php if ( $timings ) : ?><span><strong><?php esc_html_e( 'Timings:', 'aj-dental-premium' ); ?></strong> <?php echo esc_html( $timings ); ?></span><?php endif; ?>
				<?php if ( $reg ) : ?><span><strong><?php esc_html_e( 'Reg. No:', 'aj-dental-premium' ); ?></strong> <code><?php echo esc_html( $reg ); ?></code></span><?php endif; ?>
			</div>
			<div style="margin-top:auto;display:flex;justify-content:space-between;align-items:center;gap:0.75rem;padding-top:0.9rem;border-top:1px solid var(--aj-border);">
				<a href="<?php echo esc_url( get_permalink( $post_id ) ); ?>" class="link-arrow">
					<?php esc_html_e( 'View Profile →', 'aj-dental-premium' ); ?>
				</a>
				<button type="button" class="btn btn--obsidian btn--sm" data-open-booking data-treatment="General Dental Checkup" data-notes="<?php echo esc_attr( 'Appointment enquiry regarding ' . get_the_title( $post_id ) ); ?>">
					<?php esc_html_e( 'Enquire', 'aj-dental-premium' ); ?>
				</button>
			</div>
		</div>
	</article>
	<?php
}
