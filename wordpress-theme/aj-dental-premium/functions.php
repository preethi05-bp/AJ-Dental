<?php
/**
 * AJ Dental Premium Theme Bootstrap.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'AJ_THEME_VERSION', '1.1.0' );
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

/**
 * Preload only critical above-the-fold display and body WOFF2 fonts.
 */
function aj_dental_preload_fonts() {
	$fonts_base = AJ_THEME_URI . '/assets/fonts/';
	?>
	<link rel="preload" href="<?php echo esc_url( $fonts_base . 'cormorant-garamond-latin-600-normal.woff2' ); ?>" as="font" type="font/woff2" crossorigin />
	<link rel="preload" href="<?php echo esc_url( $fonts_base . 'plus-jakarta-sans-latin-400-normal.woff2' ); ?>" as="font" type="font/woff2" crossorigin />
	<?php
}
add_action( 'wp_head', 'aj_dental_preload_fonts', 1 );

function aj_dental_enqueue_assets() {
	// Single consolidated & minified stylesheet bundle (saves 5 sequential blocking requests)
	$bundle_path = AJ_THEME_DIR . '/assets/css/aj-bundle.min.css';
	$css_ver     = file_exists( $bundle_path ) ? (string) filemtime( $bundle_path ) : AJ_THEME_VERSION;
	if ( file_exists( $bundle_path ) ) {
		wp_enqueue_style( 'aj-bundle', AJ_THEME_URI . '/assets/css/aj-bundle.min.css', array(), $css_ver );
		$inline_handle = 'aj-bundle';
	} else {
		wp_enqueue_style( 'aj-fonts', AJ_THEME_URI . '/assets/css/fonts.css', array(), AJ_THEME_VERSION );
		wp_enqueue_style( 'aj-tokens', AJ_THEME_URI . '/assets/css/design-tokens.css', array( 'aj-fonts' ), AJ_THEME_VERSION );
		wp_enqueue_style( 'aj-base', AJ_THEME_URI . '/assets/css/base.css', array( 'aj-tokens' ), AJ_THEME_VERSION );
		wp_enqueue_style( 'aj-components', AJ_THEME_URI . '/assets/css/components.css', array( 'aj-base' ), AJ_THEME_VERSION );
		wp_enqueue_style( 'aj-animations', AJ_THEME_URI . '/assets/css/animations.css', array( 'aj-components' ), AJ_THEME_VERSION );
		wp_enqueue_style( 'aj-style', get_stylesheet_uri(), array( 'aj-animations' ), AJ_THEME_VERSION );
		$inline_handle = 'aj-tokens';
	}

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
	wp_add_inline_style( $inline_handle, $custom_css );

	// Prune unused core block CSS on pages/archives without Gutenberg block content
	if ( ! is_admin() ) {
		$keep_blocks = is_singular() && ( $p = get_post() ) && has_blocks( $p );
		if ( ! $keep_blocks ) {
			wp_dequeue_style( 'wp-block-library' );
			wp_dequeue_style( 'wp-block-library-theme' );
			wp_dequeue_style( 'global-styles' );
			wp_dequeue_style( 'classic-theme-styles' );
		}
	}

	// Remove unused emoji script bloat on frontend
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );

	$has_reveals = is_front_page()
		|| aj_is_about_page()
		|| is_post_type_archive( array( 'aj_treatment', 'aj_visiting_dentist' ) )
		|| is_singular( 'aj_treatment' )
		|| is_page( array( 'gallery', 'riyas-pedo-care' ) );

	$main_js_rel = file_exists( AJ_THEME_DIR . '/assets/js/aj-theme.min.js' )
		? '/assets/js/aj-theme.min.js'
		: '/assets/js/aj-theme.js';
	$main_js_ver = (string) filemtime( AJ_THEME_DIR . $main_js_rel );

	$tooth_3d_rel = file_exists( AJ_THEME_DIR . '/assets/js/tooth3d-engine.min.js' )
		? '/assets/js/tooth3d-engine.min.js'
		: '/assets/js/tooth3d-engine.js';

	// Conditional desktop-only deferred GSAP + ScrollTrigger (0 KB on mobile; uses crisp CSS IO transitions)
	if ( $has_reveals && ! wp_is_mobile() ) {
		wp_enqueue_script( 'aj-gsap', AJ_THEME_URI . '/assets/vendor/gsap.min.js', array(), '3.12.7', array( 'strategy' => 'defer', 'in_footer' => true ) );
		wp_enqueue_script( 'aj-scrolltrigger', AJ_THEME_URI . '/assets/vendor/ScrollTrigger.min.js', array( 'aj-gsap' ), '3.12.7', array( 'strategy' => 'defer', 'in_footer' => true ) );
	}

	wp_enqueue_script( 'aj-theme-module', AJ_THEME_URI . $main_js_rel, array(), $main_js_ver, true );

	wp_localize_script(
		'aj-theme-module',
		'AJ_DENTAL_CONFIG',
		array(
			'restUrl'          => esc_url_raw( rest_url( 'aj-dental/v1/enquiries' ) ),
			'restNonce'        => wp_create_nonce( 'wp_rest' ),
			'ajaxUrl'          => esc_url_raw( admin_url( 'admin-ajax.php' ) ),
			'ajaxNonce'        => wp_create_nonce( 'aj_enquiry_nonce' ),
			'treatmentBaseUrl' => esc_url_raw( home_url( '/treatment/' ) ),
			'tooth3dUrl'       => esc_url_raw( AJ_THEME_URI . $tooth_3d_rel ),
		)
	);
}
add_action( 'wp_enqueue_scripts', 'aj_dental_enqueue_assets', 20 );

function aj_dental_script_type_module( $tag, $handle, $src ) {
	if ( 'aj-theme-module' === $handle ) {
		return '<script type="module" src="' . esc_url( $src ) . '"></script>' . "\n";
	}
	return $tag;
}
add_filter( 'script_loader_tag', 'aj_dental_script_type_module', 10, 3 );
