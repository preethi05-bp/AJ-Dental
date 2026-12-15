<?php
/**
 * Custom Post Types & Taxonomies for AJ Multispeciality Dental Clinic.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class AJ_Post_Types {

	public static function init() {
		add_action( 'init', array( __CLASS__, 'register_types' ), 5 );
	}

	public static function register_types() {
		// 1. Treatment Categories Taxonomy
		register_taxonomy(
			'aj_treatment_category',
			array( 'aj_treatment' ),
			array(
				'labels'            => array(
					'name'          => __( 'Treatment Categories', 'aj-dental-core' ),
					'singular_name' => __( 'Treatment Category', 'aj-dental-core' ),
				),
				'hierarchical'      => true,
				'public'            => true,
				'show_in_rest'      => true,
				'show_admin_column' => true,
				'rewrite'           => array( 'slug' => 'treatment-category' ),
			)
		);

		// 2. Dental Treatments CPT
		register_post_type(
			'aj_treatment',
			array(
				'labels'             => array(
					'name'               => __( 'Dental Treatments', 'aj-dental-core' ),
					'singular_name'      => __( 'Dental Treatment', 'aj-dental-core' ),
					'add_new_item'       => __( 'Add New Treatment', 'aj-dental-core' ),
					'edit_item'          => __( 'Edit Treatment', 'aj-dental-core' ),
					'all_items'          => __( 'All Treatments', 'aj-dental-core' ),
				),
				'public'             => true,
				'has_archive'        => 'treatments',
				'rewrite'            => array( 'slug' => 'treatment', 'with_front' => false ),
				'menu_icon'          => 'dashicons-heart',
				'menu_position'      => 21,
				'show_in_rest'       => true,
				'supports'           => array( 'title', 'editor', 'excerpt', 'thumbnail', 'page-attributes', 'revisions' ),
				'taxonomies'         => array( 'aj_treatment_category' ),
			)
		);

		// 3. Visiting Dentist Specialty Taxonomy
		register_taxonomy(
			'aj_dentist_specialty',
			array( 'aj_visiting_dentist' ),
			array(
				'labels'            => array(
					'name'          => __( 'Specialties', 'aj-dental-core' ),
					'singular_name' => __( 'Specialty', 'aj-dental-core' ),
				),
				'hierarchical'      => true,
				'public'            => true,
				'show_in_rest'      => true,
				'show_admin_column' => true,
				'rewrite'           => array( 'slug' => 'dentist-specialty' ),
			)
		);

		// 4. Visiting Dentists CPT
		register_post_type(
			'aj_visiting_dentist',
			array(
				'labels'             => array(
					'name'               => __( 'Visiting Dentists', 'aj-dental-core' ),
					'singular_name'      => __( 'Visiting Dentist', 'aj-dental-core' ),
					'add_new_item'       => __( 'Add Visiting Dentist', 'aj-dental-core' ),
					'edit_item'          => __( 'Edit Dentist Profile', 'aj-dental-core' ),
					'all_items'          => __( 'All Visiting Dentists', 'aj-dental-core' ),
				),
				'public'             => true,
				'has_archive'        => 'visiting-dentists',
				'rewrite'            => array( 'slug' => 'visiting-dentist', 'with_front' => false ),
				'menu_icon'          => 'dashicons-businessperson',
				'menu_position'      => 22,
				'show_in_rest'       => true,
				'supports'           => array( 'title', 'editor', 'thumbnail', 'page-attributes', 'revisions' ),
				'taxonomies'         => array( 'aj_dentist_specialty' ),
			)
		);

		// 5. Gallery Category Taxonomy
		register_taxonomy(
			'aj_gallery_category',
			array( 'aj_gallery_item' ),
			array(
				'labels'            => array(
					'name'          => __( 'Gallery Categories', 'aj-dental-core' ),
					'singular_name' => __( 'Gallery Category', 'aj-dental-core' ),
				),
				'hierarchical'      => true,
				'public'            => true,
				'show_in_rest'      => true,
				'show_admin_column' => true,
				'rewrite'           => array( 'slug' => 'gallery-category' ),
			)
		);

		// 6. Gallery & Clinical Documentation CPT
		register_post_type(
			'aj_gallery_item',
			array(
				'labels'             => array(
					'name'               => __( 'Clinic Gallery', 'aj-dental-core' ),
					'singular_name'      => __( 'Gallery Item', 'aj-dental-core' ),
					'add_new_item'       => __( 'Add Gallery Photo / Case', 'aj-dental-core' ),
					'edit_item'          => __( 'Edit Gallery Item', 'aj-dental-core' ),
				),
				'public'             => true,
				'has_archive'        => 'gallery-archive',
				'rewrite'            => array( 'slug' => 'clinic-gallery-item', 'with_front' => false ),
				'menu_icon'          => 'dashicons-format-gallery',
				'menu_position'      => 23,
				'show_in_rest'       => true,
				'supports'           => array( 'title', 'editor', 'thumbnail', 'page-attributes' ),
				'taxonomies'         => array( 'aj_gallery_category' ),
			)
		);

		// 7. Appointment & Contact Enquiries CPT (Private Admin-Only)
		register_post_type(
			'aj_enquiry',
			array(
				'labels'             => array(
					'name'               => __( 'Appointment Enquiries', 'aj-dental-core' ),
					'singular_name'      => __( 'Enquiry', 'aj-dental-core' ),
					'edit_item'          => __( 'Manage Appointment Request', 'aj-dental-core' ),
					'all_items'          => __( 'All Enquiries', 'aj-dental-core' ),
				),
				'public'             => false,
				'publicly_queryable' => false,
				'show_ui'            => true,
				'show_in_menu'       => true,
				'menu_icon'          => 'dashicons-calendar-alt',
				'menu_position'      => 24,
				'show_in_rest'       => false,
				'supports'           => array( 'title' ),
				'capabilities'       => array(
					'create_posts' => 'do_not_allow',
				),
				'map_meta_cap'       => true,
			)
		);
	}
}
