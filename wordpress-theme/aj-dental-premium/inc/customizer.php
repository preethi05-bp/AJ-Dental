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
		'aj_hero_location'     => array( 'Location Pill Text', 'West Tambaram, Chennai • Mudichur Road', 'text', 'sanitize_text_field' ),
		'aj_hero_kicker'       => array( 'Clinic Sub-Heading', 'AJ Multispeciality Dental Clinic', 'text', 'sanitize_text_field' ),
		'aj_hero_heading'      => array( 'Hero Headline', 'Exceptional Dental Care. Confident Smiles. Healthier Lives.', 'text', 'sanitize_text_field' ),
		'aj_hero_description'  => array( 'Hero Supporting Copy', 'Personalized multispeciality dentistry led by Dr. Mercy Sakthivel—uniting clinical precision, Class-B autoclave sterilization, and reassuring warmth for every generation.', 'textarea', 'sanitize_textarea_field' ),
		'aj_hero_cta_primary'  => array( 'Primary CTA Label', 'Book an Appointment', 'text', 'sanitize_text_field' ),
		'aj_hero_cta_sec'      => array( 'Secondary CTA Label', 'Explore Treatments', 'text', 'sanitize_text_field' ),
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
}
add_action( 'customize_register', 'aj_dental_customize_register' );
