<?php
namespace GSTMFORM;

// if direct access than exit the file.
defined( 'ABSPATH' ) || exit;

/**
 * Handles plugin shortcode.
 *
 * @since 1.0.0
 */
class Ajax_Handler {

	/**
	 * Class constructor
	 */
	public function __construct() {
		add_action( 'wp_ajax_gstm_save_testimonial', array( $this, 'gstm_form_submit' ) );
		add_action( 'wp_ajax_nopriv_gstm_save_testimonial', array( $this, 'gstm_form_submit' ) );

		add_action( 'wp_ajax_upload_video', array( $this, 'handle_video_upload' ) );
		add_action( 'wp_ajax_nopriv_upload_video', array( $this, 'handle_video_upload' ) );
	}

	public function gstm_form_submit() {

		// Testimonial Forms are a Pro feature.
		if ( ! gstm_forms_enabled() ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Testimonial submissions are not available.', 'gs-testimonial' ) ), 403 );
		}

		$status = check_ajax_referer( 'gstm_form_submission_nonce', '_wpnonce', false );

		$form_id = isset( $_POST['form_id'] ) ? absint( $_POST['form_id'] ) : 0;

		// Spam settings come from the form, so a made-up ID must never reach validation.
		if ( ! gstm_is_active_form( $form_id ) ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Invalid form.', 'gs-testimonial' ) ) );
		}

		$data = get_form_settings( $form_id );

		if ( ! $status ) {
			wp_send_json_error( array( 'message' => $data['em_label'] ) );
		}

		$validation = gstm_validate_form_submission( $form_id );

		if ( ! empty( $validation['spam'] ) ) {
			wp_send_json_success( array( 'message' => esc_html( $validation['message'] ) ) );
		}

		if ( empty( $validation['ok'] ) ) {
			wp_send_json_error( array( 'message' => esc_html( $validation['message'] ) ) );
		}

		$post_id = gstm_insert_post();
		if ( is_wp_error( $post_id ) || ! $post_id ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Could not save your testimonial. Please try again.', 'gs-testimonial' ) ) );
		}

		gstm_bump_submission_rate_limit( $form_id );

		gstm_mail_and_redirect( $form_id, $post_id );

		$message = $data['sm_label'] ? $data['sm_label'] : esc_html__('Thank You for Your Submission','gs-testimonial');
		wp_send_json_success( array( 'message' => esc_html($message)) );
	}

	public function handle_video_upload() {
		if ( ! gstm_forms_enabled() ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Video uploads are not available.', 'gs-testimonial' ) ), 403 );
		}

		$nonce_ok = check_ajax_referer( 'gstm_upload_video', 'nonce', false )
			|| check_ajax_referer( 'gstm_upload_video', '_wpnonce', false );

		if ( ! $nonce_ok ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Security check failed. Please refresh and try again.', 'gs-testimonial' ) ), 403 );
		}

		$form_id = isset( $_POST['form_id'] ) ? absint( $_POST['form_id'] ) : 0;
		if ( ! gstm_is_active_form( $form_id ) ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Invalid form.', 'gs-testimonial' ) ), 400 );
		}

		$settings = get_form_settings( $form_id );
		if ( ! gstm_field_is_enabled( 'gstm_video_url', $settings ) || 'video_by_url' === ( $settings['record_video'] ?? '' ) ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Video uploads are not enabled for this form.', 'gs-testimonial' ) ), 403 );
		}

		if ( $this->video_upload_is_limited() ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Too many video uploads. Please try again later.', 'gs-testimonial' ) ), 429 );
		}

		$this->purge_abandoned_videos();

		if ( empty( $_FILES['video']['tmp_name'] ) || ! is_string( $_FILES['video']['tmp_name'] ) || ! is_uploaded_file( $_FILES['video']['tmp_name'] ) ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Video Upload Failed', 'gs-testimonial' ) ) );
		}

		$file = $_FILES['video'];

		// The form's "Max File Size" setting is for images, so it does not apply here.
		$max_mb = (float) apply_filters( 'gstm_video_max_upload_mb', 20, $form_id );

		if ( ! empty( $file['size'] ) && $file['size'] > ( $max_mb * 1024 * 1024 ) ) {
			wp_send_json_error(
				array(
					'message' => sprintf(
						/* translators: %s: maximum megabytes */
						esc_html__( 'Video is too large. Max allowed size is %sMB.', 'gs-testimonial' ),
						$max_mb
					),
				)
			);
		}

		$allowed_mimes = array(
			'mp4'  => 'video/mp4',
			'm4v'  => 'video/mp4',
			'webm' => 'video/webm',
			'ogg'  => 'video/ogg',
			'ogv'  => 'video/ogg',
			'mov'  => 'video/quicktime',
		);

		$checked = wp_check_filetype_and_ext( $file['tmp_name'], $file['name'], $allowed_mimes );
		if ( empty( $checked['type'] ) || 0 !== strpos( $checked['type'], 'video/' ) ) {
			wp_send_json_error( array( 'message' => esc_html__( 'Only video files can be uploaded.', 'gs-testimonial' ) ) );
		}

		$upload = wp_handle_upload(
			$file,
			array(
				'test_form' => false,
				'mimes'     => $allowed_mimes,
			)
		);

		if ( isset( $upload['error'] ) || empty( $upload['file'] ) || empty( $upload['type'] ) || 0 !== strpos( $upload['type'], 'video/' ) ) {
			if ( ! empty( $upload['file'] ) && file_exists( $upload['file'] ) ) {
				wp_delete_file( $upload['file'] );
			}
			wp_send_json_error(
				array(
					'message' => isset( $upload['error'] ) ? esc_html( $upload['error'] ) : esc_html__( 'Only video files can be uploaded.', 'gs-testimonial' ),
				)
			);
		}

		$attachment = array(
			'post_mime_type' => $upload['type'],
			'post_title'     => sanitize_file_name( $file['name'] ),
			'post_content'   => '',
			'post_status'    => 'inherit',
		);

		$attach_id = wp_insert_attachment( $attachment, $upload['file'] );
		if ( is_wp_error( $attach_id ) || ! $attach_id ) {
			wp_delete_file( $upload['file'] );
			wp_send_json_error( array( 'message' => esc_html__( 'Video Upload Failed', 'gs-testimonial' ) ) );
		}

		require_once ABSPATH . 'wp-admin/includes/image.php';
		$attach_data = wp_generate_attachment_metadata( $attach_id, $upload['file'] );
		wp_update_attachment_metadata( $attach_id, $attach_data );
		update_post_meta( $attach_id, '_gstm_pending_video', time() );
		$this->bump_video_upload_limit();

		wp_send_json_success(
			array(
				'message' => esc_html__( 'Video Uploaded Successfully', 'gs-testimonial' ),
				'url'     => $upload['url'],
			)
		);
	}

	private function video_upload_is_limited() {
		$key = 'gstm_vid_' . md5( gstm_get_client_ip() );
		if ( (int) get_transient( $key ) >= 6 ) {
			return true;
		}

		// A site-wide cap, so changing IP addresses cannot fill the disk.
		$daily_limit = (int) apply_filters( 'gstm_video_daily_upload_limit', 100 );
		return (int) get_transient( $this->video_daily_key() ) >= $daily_limit;
	}

	private function video_daily_key() {
		return 'gstm_vid_daily_' . gmdate( 'Ymd' );
	}

	private function bump_video_upload_limit() {
		$key   = 'gstm_vid_' . md5( gstm_get_client_ip() );
		$count = (int) get_transient( $key );
		set_transient( $key, $count + 1, HOUR_IN_SECONDS );

		$daily_key = $this->video_daily_key();
		set_transient( $daily_key, (int) get_transient( $daily_key ) + 1, DAY_IN_SECONDS );
	}

	/**
	 * Delete recordings that were uploaded but never attached to a submitted testimonial.
	 */
	private function purge_abandoned_videos() {
		$abandoned = get_posts(
			array(
				'post_type'      => 'attachment',
				'post_status'    => 'inherit',
				'posts_per_page' => 10,
				'fields'         => 'ids',
				'meta_query'     => array(
					array(
						'key'     => '_gstm_pending_video',
						'value'   => time() - DAY_IN_SECONDS,
						'compare' => '<',
						'type'    => 'NUMERIC',
					),
				),
			)
		);

		foreach ( $abandoned as $attachment_id ) {
			wp_delete_attachment( $attachment_id, true );
		}
	}
}
