<?php
/**
 * Custom Meta Boxes for Treatments, Visiting Dentists, Gallery Items & Appointment Enquiries.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

class AJ_Meta_Boxes {

	public static function init() {
		add_action( 'add_meta_boxes', array( __CLASS__, 'register_meta_boxes' ) );
		add_action( 'save_post', array( __CLASS__, 'save_meta_boxes' ), 10, 2 );
	}

	public static function register_meta_boxes() {
		add_meta_box(
			'aj_treatment_details',
			__( 'Clinical Treatment Structure & Options', 'aj-dental-core' ),
			array( __CLASS__, 'render_treatment_box' ),
			'aj_treatment',
			'normal',
			'high'
		);

		add_meta_box(
			'aj_visiting_dentist_details',
			__( 'Visiting Dentist Profile, Schedule & Demo Flag', 'aj-dental-core' ),
			array( __CLASS__, 'render_dentist_box' ),
			'aj_visiting_dentist',
			'normal',
			'high'
		);

		add_meta_box(
			'aj_gallery_details',
			__( 'Clinical Documentation & Patient Consent', 'aj-dental-core' ),
			array( __CLASS__, 'render_gallery_box' ),
			'aj_gallery_item',
			'normal',
			'high'
		);

		add_meta_box(
			'aj_enquiry_details',
			__( 'Patient Enquiry & Reception Confirmation Status', 'aj-dental-core' ),
			array( __CLASS__, 'render_enquiry_box' ),
			'aj_enquiry',
			'normal',
			'high'
		);
	}

	public static function render_treatment_box( $post ) {
		wp_nonce_field( 'aj_save_treatment_meta', 'aj_treatment_nonce' );
		$tagline   = get_post_meta( $post->ID, '_aj_tr_tagline', true );
		$involves  = get_post_meta( $post->ID, '_aj_tr_involves', true );
		$reasons   = get_post_meta( $post->ID, '_aj_tr_reasons', true );
		$steps     = get_post_meta( $post->ID, '_aj_tr_steps', true );
		$options   = get_post_meta( $post->ID, '_aj_tr_options', true );
		$benefits  = get_post_meta( $post->ID, '_aj_tr_benefits', true );
		$limits    = get_post_meta( $post->ID, '_aj_tr_limitations', true );
		$aftercare = get_post_meta( $post->ID, '_aj_tr_aftercare', true );
		$faqs      = get_post_meta( $post->ID, '_aj_tr_faqs', true );
		$wa_text   = get_post_meta( $post->ID, '_aj_tr_whatsapp', true );
		$related   = get_post_meta( $post->ID, '_aj_tr_related', true );
		?>
		<table class="form-table">
			<tr>
				<th><label for="aj_tr_tagline"><?php esc_html_e( 'Short Tagline', 'aj-dental-core' ); ?></label></th>
				<td><input type="text" id="aj_tr_tagline" name="aj_tr_tagline" class="large-text" value="<?php echo esc_attr( $tagline ); ?>" /></td>
			</tr>
			<tr>
				<th><label for="aj_tr_involves"><?php esc_html_e( 'What the Treatment Involves', 'aj-dental-core' ); ?></label></th>
				<td><textarea id="aj_tr_involves" name="aj_tr_involves" rows="3" class="large-text"><?php echo esc_textarea( $involves ); ?></textarea></td>
			</tr>
			<tr>
				<th><label for="aj_tr_reasons"><?php esc_html_e( 'Common Reasons Needed (one per line)', 'aj-dental-core' ); ?></label></th>
				<td><textarea id="aj_tr_reasons" name="aj_tr_reasons" rows="4" class="large-text"><?php echo esc_textarea( $reasons ); ?></textarea></td>
			</tr>
			<tr>
				<th><label for="aj_tr_steps"><?php esc_html_e( 'Procedure Steps (Title | Description per line)', 'aj-dental-core' ); ?></label></th>
				<td><textarea id="aj_tr_steps" name="aj_tr_steps" rows="5" class="large-text" placeholder="Clinical Assessment | Description here"><?php echo esc_textarea( $steps ); ?></textarea></td>
			</tr>
			<tr>
				<th><label for="aj_tr_options"><?php esc_html_e( 'Available Options (one per line)', 'aj-dental-core' ); ?></label></th>
				<td><textarea id="aj_tr_options" name="aj_tr_options" rows="3" class="large-text"><?php echo esc_textarea( $options ); ?></textarea></td>
			</tr>
			<tr>
				<th><label for="aj_tr_benefits"><?php esc_html_e( 'Expected Benefits (one per line)', 'aj-dental-core' ); ?></label></th>
				<td><textarea id="aj_tr_benefits" name="aj_tr_benefits" rows="3" class="large-text"><?php echo esc_textarea( $benefits ); ?></textarea></td>
			</tr>
			<tr>
				<th><label for="aj_tr_limitations"><?php esc_html_e( 'Clinical Limitations (one per line)', 'aj-dental-core' ); ?></label></th>
				<td><textarea id="aj_tr_limitations" name="aj_tr_limitations" rows="3" class="large-text"><?php echo esc_textarea( $limits ); ?></textarea></td>
			</tr>
			<tr>
				<th><label for="aj_tr_aftercare"><?php esc_html_e( 'Aftercare Guidance (one per line)', 'aj-dental-core' ); ?></label></th>
				<td><textarea id="aj_tr_aftercare" name="aj_tr_aftercare" rows="3" class="large-text"><?php echo esc_textarea( $aftercare ); ?></textarea></td>
			</tr>
			<tr>
				<th><label for="aj_tr_faqs"><?php esc_html_e( 'Treatment FAQs (Question | Answer per line)', 'aj-dental-core' ); ?></label></th>
				<td><textarea id="aj_tr_faqs" name="aj_tr_faqs" rows="4" class="large-text"><?php echo esc_textarea( $faqs ); ?></textarea></td>
			</tr>
			<tr>
				<th><label for="aj_tr_whatsapp"><?php esc_html_e( 'WhatsApp Prefill Enquiry Text', 'aj-dental-core' ); ?></label></th>
				<td><input type="text" id="aj_tr_whatsapp" name="aj_tr_whatsapp" class="large-text" value="<?php echo esc_attr( $wa_text ); ?>" /></td>
			</tr>
			<tr>
				<th><label for="aj_tr_related"><?php esc_html_e( 'Related Treatment Slugs (comma-separated)', 'aj-dental-core' ); ?></label></th>
				<td><input type="text" id="aj_tr_related" name="aj_tr_related" class="regular-text" value="<?php echo esc_attr( $related ); ?>" /></td>
			</tr>
		</table>
		<?php
	}

	public static function render_dentist_box( $post ) {
		wp_nonce_field( 'aj_save_dentist_meta', 'aj_dentist_nonce' );
		$is_demo   = get_post_meta( $post->ID, '_aj_dentist_is_demo', true );
		$featured  = get_post_meta( $post->ID, '_aj_dentist_featured', true );
		$qual      = get_post_meta( $post->ID, '_aj_dentist_qualifications', true );
		$spec      = get_post_meta( $post->ID, '_aj_dentist_specialization', true );
		$exp       = get_post_meta( $post->ID, '_aj_dentist_experience', true );
		$reg       = get_post_meta( $post->ID, '_aj_dentist_reg_number', true );
		$days      = get_post_meta( $post->ID, '_aj_dentist_visiting_days', true );
		$timings   = get_post_meta( $post->ID, '_aj_dentist_timings', true );
		$expertise = get_post_meta( $post->ID, '_aj_dentist_expertise', true );
		?>
		<p class="description" style="background:#fff3d6;border:1px solid #d19b3e;padding:10px;border-radius:6px;">
			<?php esc_html_e( 'Upload a portrait using the "Featured Image" panel on the right. Uncheck "Mark as Demo / Sample Profile" only once verified doctor details and consent are entered.', 'aj-dental-core' ); ?>
		</p>
		<table class="form-table">
			<tr>
				<th><?php esc_html_e( 'Profile Status Flags', 'aj-dental-core' ); ?></th>
				<td>
					<label style="margin-right:20px;">
						<input type="checkbox" name="aj_dentist_is_demo" value="1" <?php checked( $is_demo, '1' ); ?> />
						<strong><?php esc_html_e( 'Mark as DEMO / SAMPLE CONTENT', 'aj-dental-core' ); ?></strong>
					</label>
					<label>
						<input type="checkbox" name="aj_dentist_featured" value="1" <?php checked( $featured, '1' ); ?> />
						<strong><?php esc_html_e( 'Feature on Homepage & Top of Directory', 'aj-dental-core' ); ?></strong>
					</label>
				</td>
			</tr>
			<tr>
				<th><label for="aj_dentist_qualifications"><?php esc_html_e( 'Qualifications (e.g., BDS, MDS)', 'aj-dental-core' ); ?></label></th>
				<td><input type="text" id="aj_dentist_qualifications" name="aj_dentist_qualifications" class="large-text" value="<?php echo esc_attr( $qual ); ?>" /></td>
			</tr>
			<tr>
				<th><label for="aj_dentist_specialization"><?php esc_html_e( 'Specialization Title', 'aj-dental-core' ); ?></label></th>
				<td><input type="text" id="aj_dentist_specialization" name="aj_dentist_specialization" class="large-text" value="<?php echo esc_attr( $spec ); ?>" /></td>
			</tr>
			<tr>
				<th><label for="aj_dentist_experience"><?php esc_html_e( 'Clinical Experience', 'aj-dental-core' ); ?></label></th>
				<td><input type="text" id="aj_dentist_experience" name="aj_dentist_experience" class="regular-text" value="<?php echo esc_attr( $exp ); ?>" /></td>
			</tr>
			<tr>
				<th><label for="aj_dentist_reg_number"><?php esc_html_e( 'Verified Dental Council Registration No.', 'aj-dental-core' ); ?></label></th>
				<td><input type="text" id="aj_dentist_reg_number" name="aj_dentist_reg_number" class="regular-text" value="<?php echo esc_attr( $reg ); ?>" /></td>
			</tr>
			<tr>
				<th><label for="aj_dentist_visiting_days"><?php esc_html_e( 'Visiting Days', 'aj-dental-core' ); ?></label></th>
				<td><input type="text" id="aj_dentist_visiting_days" name="aj_dentist_visiting_days" class="regular-text" value="<?php echo esc_attr( $days ); ?>" placeholder="e.g., Tuesdays & Fridays" /></td>
			</tr>
			<tr>
				<th><label for="aj_dentist_timings"><?php esc_html_e( 'Consultation Timings', 'aj-dental-core' ); ?></label></th>
				<td><input type="text" id="aj_dentist_timings" name="aj_dentist_timings" class="regular-text" value="<?php echo esc_attr( $timings ); ?>" placeholder="e.g., 5:00 PM – 8:30 PM" /></td>
			</tr>
			<tr>
				<th><label for="aj_dentist_expertise"><?php esc_html_e( 'Areas of Expertise (one per line)', 'aj-dental-core' ); ?></label></th>
				<td><textarea id="aj_dentist_expertise" name="aj_dentist_expertise" rows="4" class="large-text"><?php echo esc_textarea( $expertise ); ?></textarea></td>
			</tr>
		</table>
		<?php
	}

	public static function render_gallery_box( $post ) {
		wp_nonce_field( 'aj_save_gallery_meta', 'aj_gallery_nonce' );
		$is_case = get_post_meta( $post->ID, '_aj_gallery_is_case', true );
		$consent = get_post_meta( $post->ID, '_aj_gallery_consent', true );
		$caption = get_post_meta( $post->ID, '_aj_gallery_caption', true );
		?>
		<table class="form-table">
			<tr>
				<th><?php esc_html_e( 'Clinical Case & Consent', 'aj-dental-core' ); ?></th>
				<td>
					<label style="margin-right:20px;">
						<input type="checkbox" name="aj_gallery_is_case" value="1" <?php checked( $is_case, '1' ); ?> />
						<?php esc_html_e( 'Before/After Clinical Result Documentation', 'aj-dental-core' ); ?>
					</label>
					<label>
						<input type="checkbox" name="aj_gallery_consent" value="1" <?php checked( $consent, '1' ); ?> />
						<?php esc_html_e( 'Patient Consent Confirmed on File', 'aj-dental-core' ); ?>
					</label>
				</td>
			</tr>
			<tr>
				<th><label for="aj_gallery_caption"><?php esc_html_e( 'Short Caption', 'aj-dental-core' ); ?></label></th>
				<td><input type="text" id="aj_gallery_caption" name="aj_gallery_caption" class="large-text" value="<?php echo esc_attr( $caption ); ?>" /></td>
			</tr>
		</table>
		<?php
	}

	public static function render_enquiry_box( $post ) {
		wp_nonce_field( 'aj_save_enquiry_meta', 'aj_enquiry_nonce' );
		$ref     = get_post_meta( $post->ID, '_aj_enq_ref', true );
		$mode    = get_post_meta( $post->ID, '_aj_enq_mode', true );
		$name    = get_post_meta( $post->ID, '_aj_enq_name', true );
		$phone   = get_post_meta( $post->ID, '_aj_enq_phone', true );
		$email   = get_post_meta( $post->ID, '_aj_enq_email', true );
		$country = get_post_meta( $post->ID, '_aj_enq_country', true );
		$treat   = get_post_meta( $post->ID, '_aj_enq_treatment', true );
		$date    = get_post_meta( $post->ID, '_aj_enq_date', true );
		$time    = get_post_meta( $post->ID, '_aj_enq_time', true );
		$travel  = get_post_meta( $post->ID, '_aj_enq_travel', true );
		$notes   = get_post_meta( $post->ID, '_aj_enq_notes', true );
		$status  = get_post_meta( $post->ID, '_aj_enq_status', true );
		$admin_n = get_post_meta( $post->ID, '_aj_enq_admin_notes', true );
		if ( ! $status ) {
			$status = 'pending';
		}
		$wa_clean = preg_replace( '/[^\d]/', '', $phone );
		?>
		<table class="form-table">
			<tr>
				<th><?php esc_html_e( 'Reference Code / Type', 'aj-dental-core' ); ?></th>
				<td><code><?php echo esc_html( $ref ); ?></code> — <strong><?php echo esc_html( ucfirst( $mode ?: 'appointment' ) ); ?></strong></td>
			</tr>
			<tr>
				<th><?php esc_html_e( 'Patient Name', 'aj-dental-core' ); ?></th>
				<td><?php echo esc_html( $name ); ?></td>
			</tr>
			<tr>
				<th><?php esc_html_e( 'Phone / WhatsApp', 'aj-dental-core' ); ?></th>
				<td>
					<a href="tel:<?php echo esc_attr( preg_replace( '/[^\d+]/', '', $phone ) ); ?>"><?php echo esc_html( $phone ); ?></a>
					<?php if ( $wa_clean ) : ?>
						| <a class="button button-small" target="_blank" rel="noopener noreferrer" href="https://api.whatsapp.com/send/?phone=<?php echo esc_attr( $wa_clean ); ?>"><?php esc_html_e( 'Message on WhatsApp', 'aj-dental-core' ); ?></a>
					<?php endif; ?>
				</td>
			</tr>
			<tr>
				<th><?php esc_html_e( 'Email / Country', 'aj-dental-core' ); ?></th>
				<td>
					<?php echo $email ? '<a href="mailto:' . esc_attr( $email ) . '">' . esc_html( $email ) . '</a>' : '—'; ?>
					<?php echo $country ? ' (' . esc_html( $country ) . ')' : ''; ?>
				</td>
			</tr>
			<tr>
				<th><?php esc_html_e( 'Treatment & Preferred Slot', 'aj-dental-core' ); ?></th>
				<td>
					<strong><?php echo esc_html( $treat ); ?></strong><br/>
					<?php if ( $date ) : ?><?php esc_html_e( 'Date:', 'aj-dental-core' ); ?> <?php echo esc_html( $date ); ?> <?php endif; ?>
					<?php if ( $time ) : ?>(<?php echo esc_html( $time ); ?>)<?php endif; ?>
					<?php if ( $travel ) : ?><?php esc_html_e( 'Planned Travel:', 'aj-dental-core' ); ?> <?php echo esc_html( $travel ); ?><?php endif; ?>
				</td>
			</tr>
			<tr>
				<th><?php esc_html_e( 'Patient Note', 'aj-dental-core' ); ?></th>
				<td><?php echo $notes ? nl2br( esc_html( $notes ) ) : '—'; ?></td>
			</tr>
			<tr>
				<th><label for="aj_enq_status"><?php esc_html_e( 'Reception Status', 'aj-dental-core' ); ?></label></th>
				<td>
					<select id="aj_enq_status" name="aj_enq_status">
						<option value="pending" <?php selected( $status, 'pending' ); ?>><?php esc_html_e( 'Pending Reception Confirmation', 'aj-dental-core' ); ?></option>
						<option value="confirmed" <?php selected( $status, 'confirmed' ); ?>><?php esc_html_e( 'Slot Confirmed', 'aj-dental-core' ); ?></option>
						<option value="completed" <?php selected( $status, 'completed' ); ?>><?php esc_html_e( 'Consultation Completed', 'aj-dental-core' ); ?></option>
						<option value="cancelled" <?php selected( $status, 'cancelled' ); ?>><?php esc_html_e( 'Cancelled / Rescheduled', 'aj-dental-core' ); ?></option>
					</select>
				</td>
			</tr>
			<tr>
				<th><label for="aj_enq_admin_notes"><?php esc_html_e( 'Internal Reception Notes', 'aj-dental-core' ); ?></label></th>
				<td><textarea id="aj_enq_admin_notes" name="aj_enq_admin_notes" rows="3" class="large-text"><?php echo esc_textarea( $admin_n ); ?></textarea></td>
			</tr>
		</table>
		<?php
	}

	public static function save_meta_boxes( $post_id, $post ) {
		if ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) {
			return;
		}
		if ( ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}

		if ( 'aj_treatment' === $post->post_type && isset( $_POST['aj_treatment_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['aj_treatment_nonce'] ) ), 'aj_save_treatment_meta' ) ) {
			$text_keys = array(
				'aj_tr_tagline'  => '_aj_tr_tagline',
				'aj_tr_whatsapp' => '_aj_tr_whatsapp',
				'aj_tr_related'  => '_aj_tr_related',
			);
			foreach ( $text_keys as $field => $meta ) {
				if ( isset( $_POST[ $field ] ) ) {
					update_post_meta( $post_id, $meta, sanitize_text_field( wp_unslash( $_POST[ $field ] ) ) );
				}
			}
			$area_keys = array(
				'aj_tr_involves'    => '_aj_tr_involves',
				'aj_tr_reasons'     => '_aj_tr_reasons',
				'aj_tr_steps'       => '_aj_tr_steps',
				'aj_tr_options'     => '_aj_tr_options',
				'aj_tr_benefits'    => '_aj_tr_benefits',
				'aj_tr_limitations' => '_aj_tr_limitations',
				'aj_tr_aftercare'   => '_aj_tr_aftercare',
				'aj_tr_faqs'        => '_aj_tr_faqs',
			);
			foreach ( $area_keys as $field => $meta ) {
				if ( isset( $_POST[ $field ] ) ) {
					update_post_meta( $post_id, $meta, sanitize_textarea_field( wp_unslash( $_POST[ $field ] ) ) );
				}
			}
		}

		if ( 'aj_visiting_dentist' === $post->post_type && isset( $_POST['aj_dentist_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['aj_dentist_nonce'] ) ), 'aj_save_dentist_meta' ) ) {
			do_action( 'aj_dental_before_save_dentist', $post_id );
			update_post_meta( $post_id, '_aj_dentist_is_demo', isset( $_POST['aj_dentist_is_demo'] ) ? '1' : '0' );
			update_post_meta( $post_id, '_aj_dentist_featured', isset( $_POST['aj_dentist_featured'] ) ? '1' : '0' );
			$fields = array(
				'aj_dentist_qualifications' => '_aj_dentist_qualifications',
				'aj_dentist_specialization' => '_aj_dentist_specialization',
				'aj_dentist_experience'     => '_aj_dentist_experience',
				'aj_dentist_reg_number'     => '_aj_dentist_reg_number',
				'aj_dentist_visiting_days'  => '_aj_dentist_visiting_days',
				'aj_dentist_timings'        => '_aj_dentist_timings',
			);
			foreach ( $fields as $f => $m ) {
				if ( isset( $_POST[ $f ] ) ) {
					update_post_meta( $post_id, $m, sanitize_text_field( wp_unslash( $_POST[ $f ] ) ) );
				}
			}
			if ( isset( $_POST['aj_dentist_expertise'] ) ) {
				update_post_meta( $post_id, '_aj_dentist_expertise', sanitize_textarea_field( wp_unslash( $_POST['aj_dentist_expertise'] ) ) );
			}
		}

		if ( 'aj_gallery_item' === $post->post_type && isset( $_POST['aj_gallery_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['aj_gallery_nonce'] ) ), 'aj_save_gallery_meta' ) ) {
			update_post_meta( $post_id, '_aj_gallery_is_case', isset( $_POST['aj_gallery_is_case'] ) ? '1' : '0' );
			update_post_meta( $post_id, '_aj_gallery_consent', isset( $_POST['aj_gallery_consent'] ) ? '1' : '0' );
			if ( isset( $_POST['aj_gallery_caption'] ) ) {
				update_post_meta( $post_id, '_aj_gallery_caption', sanitize_text_field( wp_unslash( $_POST['aj_gallery_caption'] ) ) );
			}
		}

		if ( 'aj_enquiry' === $post->post_type && isset( $_POST['aj_enquiry_nonce'] ) && wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['aj_enquiry_nonce'] ) ), 'aj_save_enquiry_meta' ) ) {
			$allowed = array( 'pending', 'confirmed', 'completed', 'cancelled' );
			$status  = isset( $_POST['aj_enq_status'] ) ? sanitize_key( wp_unslash( $_POST['aj_enq_status'] ) ) : 'pending';
			if ( in_array( $status, $allowed, true ) ) {
				update_post_meta( $post_id, '_aj_enq_status', $status );
			}
			if ( isset( $_POST['aj_enq_admin_notes'] ) ) {
				update_post_meta( $post_id, '_aj_enq_admin_notes', sanitize_textarea_field( wp_unslash( $_POST['aj_enq_admin_notes'] ) ) );
			}
		}
	}
}
