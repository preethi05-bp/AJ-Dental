<?php
/**
 * Gutenberg Block Patterns & Clinic Shortcodes.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class AJ_Blocks {

	public static function init() {
		add_action( 'init', array( __CLASS__, 'register_patterns' ), 20 );
		add_shortcode( 'aj_appointment_form', array( __CLASS__, 'shortcode_appointment_form' ) );
		add_shortcode( 'aj_dental_tourism_form', array( __CLASS__, 'shortcode_tourism_form' ) );
		add_shortcode( 'aj_visiting_dentists', array( __CLASS__, 'shortcode_visiting_dentists' ) );
	}

	public static function register_patterns() {
		if ( function_exists( 'register_block_pattern_category' ) ) {
			register_block_pattern_category(
				'aj-dental',
				array( 'label' => __( 'AJ Dental Clinic Editorial', 'aj-dental-core' ) )
			);
		}

		if ( ! function_exists( 'register_block_pattern' ) ) {
			return;
		}

		register_block_pattern(
			'aj-dental/appointment-callout',
			array(
				'title'       => __( 'Appointment Consultation Callout', 'aj-dental-core' ),
				'categories'  => array( 'aj-dental' ),
				'description' => __( 'Editorial callout inviting patients to schedule a West Tambaram consultation.', 'aj-dental-core' ),
				'content'     => '<!-- wp:group {"className":"form-card"} --><div class="wp-block-group form-card"><!-- wp:heading {"level":2} --><h2>Schedule Your Dental Assessment in West Tambaram</h2><!-- /wp:heading --><!-- wp:paragraph --><p>Our clinical team reviews every appointment enquiry personally and confirms convenient morning (9:00 AM – 1:30 PM) or evening (4:30 PM – 9:00 PM) consultation slots.</p><!-- /wp:paragraph --><!-- wp:shortcode -->[aj_appointment_form]<!-- /wp:shortcode --></div><!-- /wp:group -->',
			)
		);

		register_block_pattern(
			'aj-dental/sterilization-banner',
			array(
				'title'       => __( 'Class-B Sterilization Standards Block', 'aj-dental-core' ),
				'categories'  => array( 'aj-dental' ),
				'description' => __( 'Highlights multi-step autoclaving and disposable clinical safety.', 'aj-dental-core' ),
				'content'     => '<!-- wp:group {"className":"editorial-card"} --><div class="wp-block-group editorial-card"><!-- wp:heading {"level":3} --><h3>Hospital-Grade Class-B Autoclave Sterilization</h3><!-- /wp:heading --><!-- wp:paragraph --><p>Every reusable dental instrument undergoes ultrasonic cleaning, chemical-indicator pouch sealing, and pressurized autoclave sterilization, paired with single-use disposables opened fresh for each patient.</p><!-- /wp:paragraph --></div><!-- /wp:group -->',
			)
		);

		register_block_pattern(
			'aj-dental/pedocare-highlight',
			array(
				'title'       => __( "Riya's Pedo Care Tell-Show-Do Highlight", 'aj-dental-core' ),
				'categories'  => array( 'aj-dental' ),
				'description' => __( 'Gentle child-friendly approach introduction block.', 'aj-dental-core' ),
				'content'     => '<!-- wp:group {"className":"editorial-card"} --><div class="wp-block-group editorial-card"><!-- wp:heading {"level":3} --><h3>Fear-Free Visits with Tell-Show-Do Care</h3><!-- /wp:heading --><!-- wp:paragraph --><p>At Riya\'s Pedo Care, children explore instruments at their own pace with friendly language, pit and fissure sealants, topical fluoride, and gentle restorative guidance.</p><!-- /wp:paragraph --></div><!-- /wp:group -->',
			)
		);

		register_block_pattern(
			'aj-dental/visiting-specialists-directory',
			array(
				'title'       => __( 'Visiting Specialists Directory Block', 'aj-dental-core' ),
				'categories'  => array( 'aj-dental' ),
				'description' => __( 'Embeds live Visiting Dentists directory synced from WordPress Admin.', 'aj-dental-core' ),
				'content'     => '<!-- wp:shortcode -->[aj_visiting_dentists]<!-- /wp:shortcode -->',
			)
		);
	}

	public static function shortcode_appointment_form( $atts ) {
		$atts = shortcode_atts(
			array(
				'mode'      => 'appointment',
				'treatment' => 'General Dental Checkup',
			),
			$atts,
			'aj_appointment_form'
		);

		if ( function_exists( 'aj_dental_render_enquiry_form' ) ) {
			return aj_dental_render_enquiry_form( $atts['mode'], $atts['treatment'] );
		}

		return '<p>' . esc_html__( 'Please activate the AJ Dental Premium theme to render the interactive enquiry form.', 'aj-dental-core' ) . '</p>';
	}

	public static function shortcode_tourism_form() {
		return self::shortcode_appointment_form(
			array(
				'mode'      => 'tourism',
				'treatment' => 'International Dental Tourism Consultation',
			)
		);
	}

	public static function shortcode_visiting_dentists( $atts ) {
		$atts  = shortcode_atts( array( 'limit' => -1 ), $atts, 'aj_visiting_dentists' );
		$query = new WP_Query(
			apply_filters(
				'aj_dental_dentist_query_args',
				array(
					'post_type'      => 'aj_visiting_dentist',
					'post_status'    => 'publish',
					'posts_per_page' => (int) $atts['limit'],
					'orderby'        => array( 'menu_order' => 'ASC', 'date' => 'DESC' ),
				)
			)
		);

		if ( ! $query->have_posts() ) {
			return '<p>' . esc_html__( 'No visiting dentist profiles are currently published.', 'aj-dental-core' ) . '</p>';
		}

		ob_start();
		echo '<div class="grid-2">';
		while ( $query->have_posts() ) {
			$query->the_post();
			if ( function_exists( 'aj_dental_render_dentist_card' ) ) {
				aj_dental_render_dentist_card( get_the_ID() );
			} else {
				echo '<article class="editorial-card"><h3>' . esc_html( get_the_title() ) . '</h3></article>';
			}
		}
		echo '</div>';
		wp_reset_postdata();
		return ob_get_clean();
	}
}
