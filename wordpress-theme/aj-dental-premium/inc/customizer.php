<?php
/**
 * WordPress Customizer Settings for AJ Dental Premium Theme.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

function aj_dental_customize_register( WP_Customize_Manager $wp_customize ) {
	$wp_customize->add_panel(
		'aj_dental_panel',
		array(
			'title'       => __( 'AJ Dental Clinic Settings', 'aj-dental-premium' ),
			'description' => __( 'Customize clinic branding, hero 3D experience, homepage sections, Managing Director details, contact details, map, and appointment labels without editing code.', 'aj-dental-premium' ),
			'priority'    => 25,
		)
	);

	// 1. Visual Identity & Colors
	$wp_customize->add_section(
		'aj_sec_brand',
		array(
			'title' => __( '1. Colors & Typography', 'aj-dental-premium' ),
			'panel' => 'aj_dental_panel',
		)
	);

	$colors = array(
		'aj_color_champagne' => array( 'Champagne Gold Accent', '#c7a36b' ),
		'aj_color_ivory'     => array( 'Primary Ivory Surface', '#faf7f2' ),
		'aj_color_obsidian'  => array( 'Deep Obsidian Dark Surface', '#13181c' ),
		'aj_color_clinical'  => array( 'Clinical Accent Blue', '#235c6d' ),
	);
	foreach ( $colors as $id => $meta ) {
		$wp_customize->add_setting(
			$id,
			array(
				'default'           => $meta[1],
				'sanitize_callback' => 'sanitize_hex_color',
			)
		);
		$wp_customize->add_control(
			new WP_Customize_Color_Control(
				$wp_customize,
				$id,
				array(
					'label'   => $meta[0],
					'section' => 'aj_sec_brand',
				)
			)
		);
	}

	$wp_customize->add_setting(
		'aj_font_preset',
		array(
			'default'           => 'editorial',
			'sanitize_callback' => 'sanitize_key',
		)
	);
	$wp_customize->add_control(
		'aj_font_preset',
		array(
			'label'   => __( 'Heading Typography Style', 'aj-dental-premium' ),
			'section' => 'aj_sec_brand',
			'type'    => 'select',
			'choices' => array(
				'editorial' => __( 'Editorial Serif (Cormorant Garamond + Plus Jakarta Sans)', 'aj-dental-premium' ),
				'modern'    => __( 'Modern Sans (Plus Jakarta Sans)', 'aj-dental-premium' ),
			),
		)
	);

	// 2. Hero & 3D Tooth Settings
	$wp_customize->add_section(
		'aj_sec_hero',
		array(
			'title' => __( '2. Hero & 3D Tooth Experience', 'aj-dental-premium' ),
			'panel' => 'aj_dental_panel',
		)
	);

	$hero_fields = array(
		'aj_hero_location'     => array( 'Location Pill Text', 'Trusted Multispeciality Dental Care in West Tambaram', 'text', 'sanitize_text_field' ),
		'aj_hero_kicker'       => array( 'Clinic Sub-Heading', 'AJ Multispeciality Dental Clinic • Mudichur Road', 'text', 'sanitize_text_field' ),
		'aj_hero_heading'      => array( 'Hero Headline', 'Looking for the Best Dental Clinic in West Tambaram?', 'text', 'sanitize_text_field' ),
		'aj_hero_description'  => array( 'Hero Supporting Copy', "Discover comprehensive dental care at AJ Multispeciality Dental Clinic, West Tambaram. From dental implants and root canal treatments to braces, clear aligners, and children's dentistry at Riya's Pedo Care, explore attentive care in one convenient Mudichur Road location.", 'textarea', 'sanitize_textarea_field' ),
		'aj_hero_cta_primary'  => array( 'Primary CTA Label', 'Book Your Appointment', 'text', 'sanitize_text_field' ),
		'aj_hero_cta_sec'      => array( 'Secondary CTA Label', 'Explore Our Treatments', 'text', 'sanitize_text_field' ),
	);
	foreach ( $hero_fields as $id => $cfg ) {
		$wp_customize->add_setting(
			$id,
			array(
				'default'           => $cfg[1],
				'sanitize_callback' => $cfg[3],
			)
		);
		$wp_customize->add_control(
			$id,
			array(
				'label'   => $cfg[0],
				'section' => 'aj_sec_hero',
				'type'    => $cfg[2],
			)
		);
	}

	$wp_customize->add_setting(
		'aj_hero_enable_3d',
		array(
			'default'           => true,
			'sanitize_callback' => 'rest_sanitize_boolean',
		)
	);
	$wp_customize->add_control(
		'aj_hero_enable_3d',
		array(
			'label'   => __( 'Enable Interactive 3D WebGL Molar Tooth', 'aj-dental-premium' ),
			'section' => 'aj_sec_hero',
			'type'    => 'checkbox',
		)
	);

	$wp_customize->add_setting(
		'aj_hero_initial_layer',
		array(
			'default'           => 'enamel',
			'sanitize_callback' => 'sanitize_key',
		)
	);
	$wp_customize->add_control(
		'aj_hero_initial_layer',
		array(
			'label'   => __( 'Initial Highlighted Tooth Layer', 'aj-dental-premium' ),
			'section' => 'aj_sec_hero',
			'type'    => 'select',
			'choices' => array(
				'enamel' => '01 Enamel',
				'dentin' => '02 Dentin',
				'pulp'   => '03 Pulp',
				'nerves' => '04 Nerves',
				'roots'  => '05 Roots',
			),
		)
	);

	// 3. Homepage Section Visibility & Director Bio
	$wp_customize->add_section(
		'aj_sec_home',
		array(
			'title' => __( '3. Homepage Sections & Director', 'aj-dental-premium' ),
			'panel' => 'aj_dental_panel',
		)
	);

	$toggles = array(
		'aj_show_philosophy' => array( 'Show Philosophy Section', true ),
		'aj_show_treatments' => array( 'Show Treatments Discovery', true ),
		'aj_show_trust'      => array( 'Show Why Choose AJ Dental', true ),
		'aj_show_director'   => array( 'Show Managing Director Profile', true ),
		'aj_show_pedocare'   => array( "Show Riya's Pedo Care Preview", true ),
		'aj_show_dentists'   => array( 'Show Visiting Dentists Preview', true ),
		'aj_show_gallery'    => array( 'Show Gallery & Reviews', true ),
		'aj_show_tourism'    => array( 'Show Dental Tourism Section', true ),
		'aj_show_faqs'       => array( 'Show Homepage FAQs & CTA', true ),
	);
	foreach ( $toggles as $id => $t ) {
		$wp_customize->add_setting(
			$id,
			array(
				'default'           => $t[1],
				'sanitize_callback' => 'rest_sanitize_boolean',
			)
		);
		$wp_customize->add_control(
			$id,
			array(
				'label'   => $t[0],
				'section' => 'aj_sec_home',
				'type'    => 'checkbox',
			)
		);
	}

	$director_fields = array(
		'aj_director_name' => array( 'Managing Director Name', 'Dr. Mercy Sakthivel', 'text', 'sanitize_text_field' ),
		'aj_director_role' => array( 'Managing Director Role', 'Managing Director & Dental Surgeon', 'text', 'sanitize_text_field' ),
		'aj_director_bio'  => array( 'Managing Director Biography', 'Dr. Mercy Sakthivel leads the clinical philosophy and patient care standards at AJ Multispeciality Dental Clinic.', 'textarea', 'sanitize_textarea_field' ),
	);
	foreach ( $director_fields as $id => $df ) {
		$wp_customize->add_setting( $id, array( 'default' => $df[1], 'sanitize_callback' => $df[3] ) );
		$wp_customize->add_control( $id, array( 'label' => $df[0], 'section' => 'aj_sec_home', 'type' => $df[2] ) );
	}

	$wp_customize->add_setting(
		'aj_director_photo',
		array(
			'default'           => AJ_THEME_URI . '/assets/images/clinic-dr-mercy-portrait.webp',
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Image_Control(
			$wp_customize,
			'aj_director_photo',
			array(
				'label'   => __( 'Managing Director Portrait', 'aj-dental-premium' ),
				'section' => 'aj_sec_home',
			)
		)
	);

	// 4. Contact Details, Map & Hours
	$wp_customize->add_section(
		'aj_sec_contact',
		array(
			'title' => __( '4. Contact, Map, Hours & Footer', 'aj-dental-premium' ),
			'panel' => 'aj_dental_panel',
		)
	);

	$contact_fields = array(
		'aj_clinic_name'         => array( 'Clinic Display Name', 'AJ Multispeciality Dental Clinic', 'text', 'sanitize_text_field' ),
		'aj_clinic_address'      => array( 'Full Clinic Address', '#54, First Floor, Indane - Pattammal Gas Agency, Mudichur Road, West Tambaram, Tambaram, Chennai - 600045, Tamil Nadu, India', 'textarea', 'sanitize_textarea_field' ),
		'aj_primary_phone'       => array( 'Primary Phone', '+91 99766 75353', 'text', 'sanitize_text_field' ),
		'aj_secondary_phone'     => array( 'Secondary Phone', '+91 73972 32369', 'text', 'sanitize_text_field' ),
		'aj_whatsapp_number'     => array( 'WhatsApp Digits (Intl)', '919976675353', 'text', 'sanitize_text_field' ),
		'aj_whatsapp_prefill'    => array( 'Default WhatsApp Prefill', 'Hello AJ Multispeciality Dental Clinic, I would like to enquire about an appointment.', 'text', 'sanitize_text_field' ),
		'aj_primary_email'       => array( 'Primary Email', 'clinicajdental@gmail.com', 'email', 'sanitize_email' ),
		'aj_secondary_email'     => array( 'Secondary Email', 'mercydentist1999@gmail.com', 'email', 'sanitize_email' ),
		'aj_hours_mon_sat'       => array( 'Mon – Sat Hours', 'Mon – Sat: 9:00 AM – 1:30 PM & 4:30 PM – 9:00 PM', 'text', 'sanitize_text_field' ),
		'aj_hours_sunday'        => array( 'Sunday Hours', 'Sunday: By Appointment', 'text', 'sanitize_text_field' ),
		'aj_instagram_url'       => array( 'Instagram URL', 'https://www.instagram.com/a.j.dentalcare?igsh=NHA1MHRiZWF5enVm', 'url', 'esc_url_raw' ),
		'aj_instagram_handle'    => array( 'Instagram Handle', '@a.j.dentalcare', 'text', 'sanitize_text_field' ),
		'aj_maps_embed_url'      => array( 'Google Maps Embed URL', 'https://www.google.com/maps?q=AJ+Multispeciality+Dental+Clinic,+54+Mudichur+Road,+West+Tambaram,+Chennai+600045&output=embed', 'url', 'esc_url_raw' ),
		'aj_maps_directions_url' => array( 'Google Maps Directions URL', 'https://www.google.com/maps/dir/?api=1&destination=AJ+Multispeciality+Dental+Clinic+54+Mudichur+Road+West+Tambaram+Chennai+600045', 'url', 'esc_url_raw' ),
		'aj_modal_heading'       => array( 'Booking Modal Title', 'Schedule Your Visit', 'text', 'sanitize_text_field' ),
		'aj_footer_summary'      => array( 'Footer Summary Copy', 'Ethical, patient-centric dental healthcare in West Tambaram, Chennai.', 'textarea', 'sanitize_textarea_field' ),
		'aj_footer_disclaimer'   => array( 'Footer Medical Disclaimer', 'Information published on this website is for general educational awareness and appointment enquiry facilitation only. It does not constitute a definitive medical diagnosis, dental prognosis, or substitute for an in-person clinical examination and diagnostic radiography by a qualified dental surgeon.', 'textarea', 'sanitize_textarea_field' ),
	);
	foreach ( $contact_fields as $id => $cf ) {
		$wp_customize->add_setting( $id, array( 'default' => $cf[1], 'sanitize_callback' => $cf[3] ) );
		$wp_customize->add_control( $id, array( 'label' => $cf[0], 'section' => 'aj_sec_contact', 'type' => $cf[2] ) );
	}

	// 5. About Us Page Sections & Content
	$wp_customize->add_section(
		'aj_sec_about',
		array(
			'title'       => __( '5. About Us Page', 'aj-dental-premium' ),
			'description' => __( 'Customize the About Us introduction, leadership profile, vision, mission, 4 core values, sterilization protocols, section visibility, and CTAs. Leave Gutenberg editor blank or use it to append/replace intro content.', 'aj-dental-premium' ),
			'panel'       => 'aj_dental_panel',
		)
	);

	$about_toggles = array(
		'aj_about_show_intro'         => array( 'Show Clinic Introduction Section', true ),
		'aj_about_show_leadership'    => array( 'Show Managing Director Profile Section', true ),
		'aj_about_show_values'        => array( 'Show Vision, Mission & Core Values Section', true ),
		'aj_about_show_sterilization' => array( 'Show Sterilization Protocols Section', true ),
	);
	foreach ( $about_toggles as $id => $t ) {
		$wp_customize->add_setting(
			$id,
			array(
				'default'           => $t[1],
				'sanitize_callback' => 'rest_sanitize_boolean',
			)
		);
		$wp_customize->add_control(
			$id,
			array(
				'label'   => $t[0],
				'section' => 'aj_sec_about',
				'type'    => 'checkbox',
			)
		);
	}

	$wp_customize->add_setting(
		'aj_about_gutenberg_mode',
		array(
			'default'           => 'append',
			'sanitize_callback' => 'sanitize_key',
		)
	);
	$wp_customize->add_control(
		'aj_about_gutenberg_mode',
		array(
			'label'   => __( 'Gutenberg Editor Content Behaviour', 'aj-dental-premium' ),
			'section' => 'aj_sec_about',
			'type'    => 'select',
			'choices' => array(
				'append'        => __( 'Keep Default Intro & Show Gutenberg Blocks Underneath', 'aj-dental-premium' ),
				'replace_intro' => __( 'Use Gutenberg Content Instead of Default Intro Text', 'aj-dental-premium' ),
			),
		)
	);

	$wp_customize->add_setting(
		'aj_about_director_photo',
		array(
			'default'           => AJ_THEME_URI . '/assets/images/clinic-dr-mercy-reception.webp',
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Image_Control(
			$wp_customize,
			'aj_about_director_photo',
			array(
				'label'   => __( 'About Page Director Photograph', 'aj-dental-premium' ),
				'section' => 'aj_sec_about',
			)
		)
	);

	$wp_customize->add_setting(
		'aj_about_operatory_photo',
		array(
			'default'           => AJ_THEME_URI . '/assets/images/clinic-operatory-green.webp',
			'sanitize_callback' => 'esc_url_raw',
		)
	);
	$wp_customize->add_control(
		new WP_Customize_Image_Control(
			$wp_customize,
			'aj_about_operatory_photo',
			array(
				'label'   => __( 'About Page Operatory Photograph', 'aj-dental-premium' ),
				'section' => 'aj_sec_about',
			)
		)
	);

	$about_fields = array(
		'aj_about_hero_eyebrow'             => array( 'Page Banner Eyebrow', 'Dedicated to Ethical Healthcare', 'text', 'sanitize_text_field' ),
		'aj_about_hero_title'               => array( 'Page Banner Heading', 'About AJ Multispeciality Dental Clinic', 'text', 'sanitize_text_field' ),
		'aj_about_hero_lead'                => array( 'Page Banner Supporting Copy', 'Combining clinical precision with genuine human compassion to provide family-centered dental care in West Tambaram, Chennai.', 'textarea', 'sanitize_textarea_field' ),
		'aj_about_intro_eyebrow'            => array( 'Introduction Eyebrow', 'Our Clinical Approach', 'text', 'sanitize_text_field' ),
		'aj_about_intro_heading'            => array( 'Introduction Heading', 'Redefining the Dental Experience in Tambaram', 'text', 'sanitize_text_field' ),
		'aj_about_intro_lead'               => array( 'Introduction Lead Paragraph', 'AJ Multispeciality Dental Clinic was founded with a singular purpose: to deliver ethical, thorough dental treatments in a welcoming, stress-free setting where every patient is treated with warmth and respect.', 'textarea', 'sanitize_textarea_field' ),
		'aj_about_intro_body'               => array( 'Introduction History & Care Paragraph', 'From routine preventive check-ups to complex restorative and cosmetic care, our focus remains squarely on long-term oral health rather than quick, temporary fixes. Recognizing that dental visits can feel overwhelming for many individuals, our team prioritizes unhurried explanations, gentle chairside technique, and clear dialogue.', 'textarea', 'sanitize_textarea_field' ),
		'aj_about_intro_cta_primary_label'  => array( 'Intro Primary CTA Label', 'Schedule a Consultation', 'text', 'sanitize_text_field' ),
		'aj_about_intro_cta_primary_url'    => array( 'Intro Primary CTA URL (blank opens Booking Modal)', '', 'url', 'esc_url_raw' ),
		'aj_about_intro_cta_sec_label'      => array( 'Intro Secondary CTA Label', 'Explore Dental Treatments', 'text', 'sanitize_text_field' ),
		'aj_about_intro_cta_sec_url'        => array( 'Intro Secondary CTA URL (blank links to Treatments)', '', 'url', 'esc_url_raw' ),
		'aj_about_operatory_caption_title'  => array( 'Operatory Photo Caption Title', 'Patient-First Operatories', 'text', 'sanitize_text_field' ),
		'aj_about_operatory_caption_sub'    => array( 'Operatory Photo Caption Subtitle', 'West Tambaram, Chennai • Mudichur Road', 'text', 'sanitize_text_field' ),
		'aj_about_leader_eyebrow'           => array( 'Leadership Section Eyebrow', 'Managing Director', 'text', 'sanitize_text_field' ),
		'aj_about_leader_bio_1'             => array( 'Leadership Biography — Paragraph 1', 'AJ Multispeciality Dental Clinic is led by Dr. Mercy Sakthivel, a dedicated dental surgeon respected for hands-on care, meticulous clinical standards, and deep ties to the Tambaram community.', 'textarea', 'sanitize_textarea_field' ),
		'aj_about_leader_bio_2'             => array( 'Leadership Biography — Paragraph 2', "Dr. Sakthivel believes exceptional dentistry begins with active listening. By taking time to understand each patient's symptoms, concerns, and goals, she creates tailored treatment roadmaps prioritizing natural tooth preservation, biological function, and harmonious aesthetics. Under her guidance, the clinic established Riya's Pedo Care for children and an international Dental Tourism Desk.", 'textarea', 'sanitize_textarea_field' ),
		'aj_about_leader_badges'            => array( 'Leadership Highlight Badges (comma-separated)', 'Active Listening, Tooth Preservation, Gentle Pediatric Care, Hospital Hygiene', 'text', 'sanitize_text_field' ),
		'aj_about_values_eyebrow'           => array( 'Values Section Eyebrow', 'Rooted in Purpose', 'text', 'sanitize_text_field' ),
		'aj_about_values_heading'           => array( 'Values Section Heading', 'Vision, Mission & Core Values', 'text', 'sanitize_text_field' ),
		'aj_about_values_lead'              => array( 'Values Section Subtitle', 'Guiding principles behind every consultation, diagnosis, and clinical procedure at AJ Multispeciality Dental Clinic.', 'textarea', 'sanitize_textarea_field' ),
		'aj_about_vision_title'             => array( 'Vision Card Heading', 'Trusted Advancement in Tambaram', 'text', 'sanitize_text_field' ),
		'aj_about_vision_text'              => array( 'Vision Statement', 'To become the most trusted and advanced dental clinic in Tambaram, known for delivering exceptional care, pioneering modern dentistry, and inspiring confident smiles through integrity, innovation, and community-focused service.', 'textarea', 'sanitize_textarea_field' ),
		'aj_about_mission_title'            => array( 'Mission Card Heading', 'Compassionate, Ethical Precision', 'text', 'sanitize_text_field' ),
		'aj_about_mission_text'             => array( 'Mission Statement', 'To provide personalized, ethical, and high-quality dental care that prioritizes patient comfort, long-term health, and clinical excellence. By integrating modern dental technology with skilled hands and compassionate hearts, we aim to redefine the dental experience for families.', 'textarea', 'sanitize_textarea_field' ),
		'aj_about_value_1_title'            => array( 'Core Value 01 — Title', 'Compassion', 'text', 'sanitize_text_field' ),
		'aj_about_value_1_desc'             => array( 'Core Value 01 — Description', 'Treating every patient with empathy, warmth, and gentle respect.', 'textarea', 'sanitize_textarea_field' ),
		'aj_about_value_2_title'            => array( 'Core Value 02 — Title', 'Integrity', 'text', 'sanitize_text_field' ),
		'aj_about_value_2_desc'             => array( 'Core Value 02 — Description', 'Honest advice without unnecessary procedures.', 'textarea', 'sanitize_textarea_field' ),
		'aj_about_value_3_title'            => array( 'Core Value 03 — Title', 'Precision', 'text', 'sanitize_text_field' ),
		'aj_about_value_3_desc'             => array( 'Core Value 03 — Description', 'High-standard dental engineering and clinical accuracy.', 'textarea', 'sanitize_textarea_field' ),
		'aj_about_value_4_title'            => array( 'Core Value 04 — Title', 'Excellence', 'text', 'sanitize_text_field' ),
		'aj_about_value_4_desc'             => array( 'Core Value 04 — Description', 'Continuous learning and modern hygiene standards.', 'textarea', 'sanitize_textarea_field' ),
		'aj_about_steril_eyebrow'           => array( 'Sterilization Section Eyebrow', 'Zero Compromise Safety', 'text', 'sanitize_text_field' ),
		'aj_about_steril_heading'           => array( 'Sterilization Section Heading', 'Hospital-Grade Infection Control & Autoclave Sterilization', 'text', 'sanitize_text_field' ),
		'aj_about_steril_lead'              => array( 'Sterilization Section Subtitle', 'Every operatory and instrument follows a verifiable multi-step sterilization cycle between appointments.', 'textarea', 'sanitize_textarea_field' ),
		'aj_about_steril_1_title'           => array( 'Sterilization Card 1 — Title', 'Multi-Step Pressurized Autoclaving', 'text', 'sanitize_text_field' ),
		'aj_about_steril_1_desc'            => array( 'Sterilization Card 1 — Description', 'All surgical and non-disposable instruments undergo ultrasonic pre-cleaning, sterilization pouch packaging with chemical indicators, and Class-B autoclave sterilization.', 'textarea', 'sanitize_textarea_field' ),
		'aj_about_steril_2_title'           => array( 'Sterilization Card 2 — Title', 'Disposables for Every Patient', 'text', 'sanitize_text_field' ),
		'aj_about_steril_2_desc'            => array( 'Sterilization Card 2 — Description', 'Gloves, suction tips, patient drapes, glasses, and needles are single-use disposables opened directly in front of the patient and safely discarded.', 'textarea', 'sanitize_textarea_field' ),
		'aj_about_steril_3_title'           => array( 'Sterilization Card 3 — Title', 'Operatory Surface Disinfection', 'text', 'sanitize_text_field' ),
		'aj_about_steril_3_desc'            => array( 'Sterilization Card 3 — Description', 'Dental chairs, unit surfaces, and overhead operatory lights are thoroughly disinfected with hospital-grade broad-spectrum surface antimicrobials between every appointment.', 'textarea', 'sanitize_textarea_field' ),
		'aj_about_cta_gallery_label'        => array( 'Bottom Gallery CTA Label', 'Tour Our Clinic & Team', 'text', 'sanitize_text_field' ),
		'aj_about_cta_gallery_url'          => array( 'Bottom Gallery CTA URL (blank links to Gallery)', '', 'url', 'esc_url_raw' ),
		'aj_about_cta_dentists_label'       => array( 'Bottom Visiting Dentists CTA Label', 'Meet Visiting Specialists (Demo Directory)', 'text', 'sanitize_text_field' ),
		'aj_about_cta_dentists_url'         => array( 'Bottom Visiting Dentists CTA URL (blank links to Directory)', '', 'url', 'esc_url_raw' ),
	);
	foreach ( $about_fields as $id => $af ) {
		$wp_customize->add_setting( $id, array( 'default' => $af[1], 'sanitize_callback' => $af[3] ) );
		$wp_customize->add_control( $id, array( 'label' => $af[0], 'section' => 'aj_sec_about', 'type' => $af[2] ) );
	}
}
add_action( 'customize_register', 'aj_dental_customize_register' );
