<?php
/**
 * AJ Dental Premium Theme Bootstrap.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'AJ_THEME_VERSION', '1.0.0' );
define( 'AJ_THEME_DIR', get_template_directory() );
define( 'AJ_THEME_URI', get_template_directory_uri() );

require_once AJ_THEME_DIR . '/inc/helpers.php';
require_once AJ_THEME_DIR . '/inc/customizer.php';
require_once AJ_THEME_DIR . '/inc/seo.php';

function aj_dental_theme_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'customize-selective-refresh-widgets' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 120,
			'width'       => 120,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	register_nav_menus(
		array(
			'primary' => __( 'Primary Header Navigation', 'aj-dental-premium' ),
			'footer'  => __( 'Footer Navigation', 'aj-dental-premium' ),
		)
	);
}
add_action( 'after_setup_theme', 'aj_dental_theme_setup' );

function aj_dental_on_switch_theme() {
	if ( class_exists( 'AJ_Seeder' ) ) {
		AJ_Seeder::maybe_migrate( true );
	}
}
add_action( 'after_switch_theme', 'aj_dental_on_switch_theme' );

function aj_dental_enqueue_assets() {
	wp_enqueue_style( 'aj-fonts', AJ_THEME_URI . '/assets/css/fonts.css', array(), AJ_THEME_VERSION );
	wp_enqueue_style( 'aj-tokens', AJ_THEME_URI . '/assets/css/design-tokens.css', array( 'aj-fonts' ), AJ_THEME_VERSION );
	wp_enqueue_style( 'aj-base', AJ_THEME_URI . '/assets/css/base.css', array( 'aj-tokens' ), AJ_THEME_VERSION );
	wp_enqueue_style( 'aj-components', AJ_THEME_URI . '/assets/css/components.css', array( 'aj-base' ), AJ_THEME_VERSION );
	wp_enqueue_style( 'aj-animations', AJ_THEME_URI . '/assets/css/animations.css', array( 'aj-components' ), AJ_THEME_VERSION );
	wp_enqueue_style( 'aj-style', get_stylesheet_uri(), array( 'aj-animations' ), AJ_THEME_VERSION );

	// Dynamic Customizer CSS Variables
	$champagne = sanitize_hex_color( aj_mod( 'aj_color_champagne', '#c7a36b' ) ) ?: '#c7a36b';
	$ivory     = sanitize_hex_color( aj_mod( 'aj_color_ivory', '#faf7f2' ) ) ?: '#faf7f2';
	$obsidian  = sanitize_hex_color( aj_mod( 'aj_color_obsidian', '#13181c' ) ) ?: '#13181c';
	$clinical  = sanitize_hex_color( aj_mod( 'aj_color_clinical', '#235c6d' ) ) ?: '#235c6d';
	$font_mode = aj_mod( 'aj_font_preset', 'editorial' );

	$custom_css = ":root { --aj-champagne: {$champagne}; --aj-ivory: {$ivory}; --aj-obsidian: {$obsidian}; --aj-clinical-blue: {$clinical}; }";
	if ( 'modern' === $font_mode ) {
		$custom_css .= ' :root { --font-display: var(--font-sans); }';
	}
	wp_add_inline_style( 'aj-tokens', $custom_css );

	// GSAP + ScrollTrigger (local bundled)
	wp_enqueue_script( 'aj-gsap', AJ_THEME_URI . '/assets/vendor/gsap.min.js', array(), '3.12.7', true );
	wp_enqueue_script( 'aj-scrolltrigger', AJ_THEME_URI . '/assets/vendor/ScrollTrigger.min.js', array( 'aj-gsap' ), '3.12.7', true );

	// Main Interactive ES Module (imports local tooth3d-engine + three.module.min.js)
	wp_enqueue_script( 'aj-theme-module', AJ_THEME_URI . '/assets/js/aj-theme.js', array( 'aj-scrolltrigger' ), AJ_THEME_VERSION, true );

	wp_localize_script(
		'aj-theme-module',
		'AJ_DENTAL_CONFIG',
		array(
			'restUrl'          => esc_url_raw( rest_url( 'aj-dental/v1/enquiries' ) ),
			'restNonce'        => wp_create_nonce( 'wp_rest' ),
			'ajaxUrl'          => esc_url_raw( admin_url( 'admin-ajax.php' ) ),
			'ajaxNonce'        => wp_create_nonce( 'aj_enquiry_nonce' ),
			'treatmentBaseUrl' => esc_url_raw( home_url( '/treatment/' ) ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'aj_dental_enqueue_assets' );

function aj_dental_script_type_module( $tag, $handle, $src ) {
	if ( 'aj-theme-module' === $handle ) {
		return '<script type="module" src="' . esc_url( $src ) . '"></script>' . "\n";
	}
	return $tag;
}
add_filter( 'script_loader_tag', 'aj_dental_script_type_module', 10, 3 );
