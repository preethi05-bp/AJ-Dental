<?php
/**
 * Plugin Name:       AJ Dental Core
 * Plugin URI:        https://ajmultispecialitydentalclinics.com/
 * Description:       Core clinical functionality for AJ Multispeciality Dental Clinic: Dental Treatments CPT, Visiting Dentists directory (with Demo profile guards), Gallery & Clinical Documentation, Appointment & International Enquiries API, Gutenberg Patterns, and Admin Settings.
 * Version:           1.0.0
 * Author:            AJ Multispeciality Dental Clinic
 * Text Domain:       aj-dental-core
 * Requires at least: 6.2
 * Requires PHP:      8.0
 * License:           GPL-2.0-or-later
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'AJ_DENTAL_CORE_VERSION', '1.0.0' );
define( 'AJ_DENTAL_CORE_PATH', plugin_dir_path( __FILE__ ) );
define( 'AJ_DENTAL_CORE_URL', plugin_dir_url( __FILE__ ) );

require_once AJ_DENTAL_CORE_PATH . 'includes/class-aj-post-types.php';
require_once AJ_DENTAL_CORE_PATH . 'includes/class-aj-meta-boxes.php';
require_once AJ_DENTAL_CORE_PATH . 'includes/class-aj-admin-columns.php';
require_once AJ_DENTAL_CORE_PATH . 'includes/class-aj-enquiries-api.php';
require_once AJ_DENTAL_CORE_PATH . 'includes/class-aj-blocks.php';
require_once AJ_DENTAL_CORE_PATH . 'includes/class-aj-seeder.php';

/**
 * Initialize core plugin subsystems.
 */
function aj_dental_core_init() {
	AJ_Post_Types::init();
	AJ_Meta_Boxes::init();
	AJ_Admin_Columns::init();
	AJ_Enquiries_API::init();
	AJ_Blocks::init();
	AJ_Seeder::maybe_migrate();
}
add_action( 'init', 'aj_dental_core_init', 0 );

/**
 * Plugin activation: register CPTs, seed starter clinic data & demo dentists, flush rewrite rules.
 */
function aj_dental_core_activate() {
	AJ_Post_Types::register_types();
	AJ_Seeder::seed_defaults();
	flush_rewrite_rules();
}
register_activation_hook( __FILE__, 'aj_dental_core_activate' );

/**
 * Plugin deactivation: flush rewrite rules cleanly without deleting clinical content.
 */
function aj_dental_core_deactivate() {
	flush_rewrite_rules();
}
register_deactivation_hook( __FILE__, 'aj_dental_core_deactivate' );

/**
 * Helper to fetch configurable clinic notification settings.
 */
function aj_dental_get_core_settings() {
	$defaults = array(
		'notification_emails' => get_option( 'admin_email' ),
		'clinic_name'         => 'AJ Multispeciality Dental Clinic',
		'primary_phone'       => '+91 99766 75353',
		'whatsapp_number'     => '919976675353',
		'enable_email_alerts' => '1',
		'enable_auto_reply'   => '0',
	);
	$saved = get_option( 'aj_dental_core_settings', array() );
	if ( ! is_array( $saved ) ) {
		$saved = array();
	}
	return apply_filters( 'aj_dental_core_settings', wp_parse_args( $saved, $defaults ) );
}
