<?php
/**
 * Admin List Columns, Quick Demo Cleanup Tools & Clinic Notification Settings Page.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class AJ_Admin_Columns {

	public static function init() {
		add_filter( 'manage_aj_visiting_dentist_posts_columns', array( __CLASS__, 'dentist_columns' ) );
		add_action( 'manage_aj_visiting_dentist_posts_custom_column', array( __CLASS__, 'dentist_column_values' ), 10, 2 );

		add_filter( 'manage_aj_enquiry_posts_columns', array( __CLASS__, 'enquiry_columns' ) );
		add_action( 'manage_aj_enquiry_posts_custom_column', array( __CLASS__, 'enquiry_column_values' ), 10, 2 );

		add_action( 'admin_menu', array( __CLASS__, 'add_settings_page' ) );
		add_action( 'admin_init', array( __CLASS__, 'register_settings' ) );
		add_action( 'admin_post_aj_dental_clear_demos', array( __CLASS__, 'handle_clear_demos' ) );
		add_action( 'admin_post_aj_dental_reseed', array( __CLASS__, 'handle_reseed' ) );
	}

	public static function dentist_columns( $cols ) {
		return array(
			'cb'             => $cols['cb'],
			'title'          => __( 'Doctor Name', 'aj-dental-core' ),
			'aj_photo'       => __( 'Portrait', 'aj-dental-core' ),
			'aj_qual'        => __( 'Qualifications & Specialty', 'aj-dental-core' ),
			'aj_schedule'    => __( 'Visiting Schedule', 'aj-dental-core' ),
			'aj_reg'         => __( 'Registration', 'aj-dental-core' ),
			'aj_demo_status' => __( 'Status / Featured', 'aj-dental-core' ),
			'date'           => $cols['date'],
		);
	}

	public static function dentist_column_values( $col, $post_id ) {
		switch ( $col ) {
			case 'aj_photo':
				if ( has_post_thumbnail( $post_id ) ) {
					echo get_the_post_thumbnail( $post_id, array( 48, 48 ), array( 'style' => 'border-radius:6px;' ) );
				} else {
					echo '<span style="color:#666;">' . esc_html__( 'Placeholder SVG', 'aj-dental-core' ) . '</span>';
				}
				break;
			case 'aj_qual':
				echo '<strong>' . esc_html( get_post_meta( $post_id, '_aj_dentist_qualifications', true ) ) . '</strong><br/>';
				echo esc_html( get_post_meta( $post_id, '_aj_dentist_specialization', true ) );
				break;
			case 'aj_schedule':
				echo esc_html( get_post_meta( $post_id, '_aj_dentist_visiting_days', true ) ) . '<br/>';
				echo '<small>' . esc_html( get_post_meta( $post_id, '_aj_dentist_timings', true ) ) . '</small>';
				break;
			case 'aj_reg':
				echo '<code>' . esc_html( get_post_meta( $post_id, '_aj_dentist_reg_number', true ) ?: '—' ) . '</code>';
				break;
			case 'aj_demo_status':
				$is_demo = get_post_meta( $post_id, '_aj_dentist_is_demo', true );
				$feat    = get_post_meta( $post_id, '_aj_dentist_featured', true );
				if ( '1' === $is_demo ) {
					echo '<span style="display:inline-block;background:#fff3d6;border:1px solid #d19b3e;color:#6b470c;padding:2px 7px;border-radius:99px;font-size:11px;font-weight:700;">DEMO</span> ';
				} else {
					echo '<span style="display:inline-block;background:#e7f4ee;color:#1f6f54;padding:2px 7px;border-radius:99px;font-size:11px;font-weight:700;">VERIFIED</span> ';
				}
				if ( '1' === $feat ) {
					echo '<span style="display:inline-block;background:#13181c;color:#e2c799;padding:2px 7px;border-radius:99px;font-size:11px;">★ Featured</span>';
				}
				break;
		}
	}

	public static function enquiry_columns( $cols ) {
		return array(
			'cb'            => $cols['cb'],
			'aj_ref'        => __( 'Ref Code', 'aj-dental-core' ),
			'title'         => __( 'Patient / Enquiry', 'aj-dental-core' ),
			'aj_contact'    => __( 'Phone & Email', 'aj-dental-core' ),
			'aj_treatment'  => __( 'Treatment & Requested Slot', 'aj-dental-core' ),
			'aj_enq_status' => __( 'Reception Status', 'aj-dental-core' ),
			'date'          => __( 'Received', 'aj-dental-core' ),
		);
	}

	public static function enquiry_column_values( $col, $post_id ) {
		switch ( $col ) {
			case 'aj_ref':
				echo '<code>' . esc_html( get_post_meta( $post_id, '_aj_enq_ref', true ) ) . '</code>';
				break;
			case 'aj_contact':
				$phone = get_post_meta( $post_id, '_aj_enq_phone', true );
				$email = get_post_meta( $post_id, '_aj_enq_email', true );
				echo '<strong>' . esc_html( $phone ) . '</strong><br/>' . esc_html( $email );
				break;
			case 'aj_treatment':
				echo '<strong>' . esc_html( get_post_meta( $post_id, '_aj_enq_treatment', true ) ) . '</strong><br/>';
				echo esc_html( get_post_meta( $post_id, '_aj_enq_date', true ) . ' ' . get_post_meta( $post_id, '_aj_enq_time', true ) );
				break;
			case 'aj_enq_status':
				$status = get_post_meta( $post_id, '_aj_enq_status', true ) ?: 'pending';
				$labels = array(
					'pending'   => array( 'Pending Confirmation', '#fdf3e2', '#8f601d' ),
					'confirmed' => array( 'Confirmed', '#e7f4ee', '#1f6f54' ),
					'completed' => array( 'Completed', '#e8f2f5', '#235c6d' ),
					'cancelled' => array( 'Cancelled', '#fbeaea', '#a63434' ),
				);
				$cfg = isset( $labels[ $status ] ) ? $labels[ $status ] : $labels['pending'];
				printf(
					'<span style="display:inline-block;padding:3px 9px;border-radius:99px;font-size:11px;font-weight:700;background:%s;color:%s;">%s</span>',
					esc_attr( $cfg[1] ),
					esc_attr( $cfg[2] ),
					esc_html( $cfg[0] )
				);
				break;
		}
	}

	public static function add_settings_page() {
		add_menu_page(
			__( 'AJ Dental Settings', 'aj-dental-core' ),
			__( 'AJ Dental Core', 'aj-dental-core' ),
			'manage_options',
			'aj-dental-settings',
			array( __CLASS__, 'render_settings_page' ),
			'dashicons-shield-alt',
			20
		);
	}

	public static function register_settings() {
		register_setting(
			'aj_dental_core_group',
			'aj_dental_core_settings',
			array(
				'sanitize_callback' => array( __CLASS__, 'sanitize_settings' ),
			)
		);
	}

	public static function sanitize_settings( $input ) {
		$clean                        = array();
		$clean['clinic_name']         = sanitize_text_field( $input['clinic_name'] ?? 'AJ Multispeciality Dental Clinic' );
		$clean['primary_phone']       = sanitize_text_field( $input['primary_phone'] ?? '+91 99766 75353' );
		$clean['whatsapp_number']     = preg_replace( '/[^\d]/', '', $input['whatsapp_number'] ?? '919976675353' );
		$clean['notification_emails'] = sanitize_text_field( $input['notification_emails'] ?? get_option( 'admin_email' ) );
		$clean['enable_email_alerts'] = ! empty( $input['enable_email_alerts'] ) ? '1' : '0';
		$clean['enable_auto_reply']   = ! empty( $input['enable_auto_reply'] ) ? '1' : '0';
		return $clean;
	}

	public static function render_settings_page() {
		if ( ! current_user_can( 'manage_options' ) ) {
			return;
		}
		$settings = aj_dental_get_core_settings();
		?>
		<div class="wrap">
			<h1><?php esc_html_e( 'AJ Multispeciality Dental Clinic — Core Settings & Content Tools', 'aj-dental-core' ); ?></h1>

			<?php if ( isset( $_GET['aj_notice'] ) ) : ?>
				<div class="notice notice-success is-dismissible">
					<p><?php echo esc_html( sanitize_text_field( wp_unslash( $_GET['aj_notice'] ) ) ); ?></p>
				</div>
			<?php endif; ?>

			<form method="post" action="options.php" style="max-width:760px;background:#fff;padding:20px;border:1px solid #ccd0d4;margin-top:16px;">
				<?php settings_fields( 'aj_dental_core_group' ); ?>
				<h2><?php esc_html_e( 'Appointment & Enquiry Notifications', 'aj-dental-core' ); ?></h2>
				<table class="form-table">
					<tr>
						<th><label for="aj_clinic_name"><?php esc_html_e( 'Clinic Name', 'aj-dental-core' ); ?></label></th>
						<td><input id="aj_clinic_name" type="text" class="regular-text" name="aj_dental_core_settings[clinic_name]" value="<?php echo esc_attr( $settings['clinic_name'] ); ?>" /></td>
					</tr>
					<tr>
						<th><label for="aj_notif_emails"><?php esc_html_e( 'Notification Email Recipients', 'aj-dental-core' ); ?></label></th>
						<td>
							<input id="aj_notif_emails" type="text" class="large-text" name="aj_dental_core_settings[notification_emails]" value="<?php echo esc_attr( $settings['notification_emails'] ); ?>" />
							<p class="description"><?php esc_html_e( 'Comma-separated emails (e.g., clinicajdental@gmail.com, mercydentist1999@gmail.com).', 'aj-dental-core' ); ?></p>
						</td>
					</tr>
					<tr>
						<th><label for="aj_wa_num"><?php esc_html_e( 'WhatsApp International Number', 'aj-dental-core' ); ?></label></th>
						<td><input id="aj_wa_num" type="text" class="regular-text" name="aj_dental_core_settings[whatsapp_number]" value="<?php echo esc_attr( $settings['whatsapp_number'] ); ?>" /></td>
					</tr>
					<tr>
						<th><?php esc_html_e( 'Email Notifications', 'aj-dental-core' ); ?></th>
						<td>
							<label><input type="checkbox" name="aj_dental_core_settings[enable_email_alerts]" value="1" <?php checked( $settings['enable_email_alerts'], '1' ); ?> /> <?php esc_html_e( 'Send clinic email alerts when a new appointment or dental tourism enquiry arrives', 'aj-dental-core' ); ?></label><br/><br/>
							<label><input type="checkbox" name="aj_dental_core_settings[enable_auto_reply]" value="1" <?php checked( $settings['enable_auto_reply'], '1' ); ?> /> <?php esc_html_e( 'Send polite acknowledgement email to patient when email address is provided', 'aj-dental-core' ); ?></label>
						</td>
					</tr>
				</table>
				<?php submit_button( __( 'Save Notification Settings', 'aj-dental-core' ) ); ?>
			</form>

			<div style="max-width:760px;background:#fff;padding:20px;border:1px solid #ccd0d4;margin-top:20px;">
				<h2><?php esc_html_e( 'Clinic Data & Demo Content Management', 'aj-dental-core' ); ?></h2>
				<p><?php esc_html_e( 'Safely re-seed missing treatments, clinic pages, or remove temporary DEMO visiting dentist profiles once your actual visiting specialist profiles are ready.', 'aj-dental-core' ); ?></p>
				<div style="display:flex;gap:12px;flex-wrap:wrap;margin-top:12px;">
					<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
						<?php wp_nonce_field( 'aj_reseed_action' ); ?>
						<input type="hidden" name="action" value="aj_dental_reseed" />
						<button type="submit" class="button button-primary"><?php esc_html_e( 'Ensure All 12 Treatments & Core Pages Exist', 'aj-dental-core' ); ?></button>
					</form>

					<form method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" onsubmit="return confirm('Remove all profiles marked DEMO / SAMPLE CONTENT?');">
						<?php wp_nonce_field( 'aj_clear_demos_action' ); ?>
						<input type="hidden" name="action" value="aj_dental_clear_demos" />
						<button type="submit" class="button"><?php esc_html_e( 'Remove All DEMO Visiting Dentist Profiles', 'aj-dental-core' ); ?></button>
					</form>
				</div>
			</div>
		</div>
		<?php
	}

	public static function handle_clear_demos() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'Forbidden' );
		}
		check_admin_referer( 'aj_clear_demos_action' );

		$demos = get_posts(
			array(
				'post_type'      => 'aj_visiting_dentist',
				'posts_per_page' => -1,
				'post_status'    => 'any',
				'meta_key'       => '_aj_dentist_is_demo',
				'meta_value'     => '1',
			)
		);
		$count = 0;
		foreach ( $demos as $d ) {
			wp_delete_post( $d->ID, true );
			$count++;
		}
		wp_safe_redirect(
			add_query_arg(
				'aj_notice',
				sprintf( 'Removed %d demo visiting dentist profile(s).', $count ),
				admin_url( 'admin.php?page=aj-dental-settings' )
			)
		);
		exit;
	}

	public static function handle_reseed() {
		if ( ! current_user_can( 'manage_options' ) ) {
			wp_die( 'Forbidden' );
		}
		check_admin_referer( 'aj_reseed_action' );
		AJ_Seeder::seed_defaults( true );
		flush_rewrite_rules();

		wp_safe_redirect(
			add_query_arg(
				'aj_notice',
				'Verified clinic treatments, core pages, and missing gallery entries checked/seeded.',
				admin_url( 'admin.php?page=aj-dental-settings' )
			)
		);
		exit;
	}
}
