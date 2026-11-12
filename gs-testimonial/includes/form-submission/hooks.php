<?php

namespace GSTMFORM;

// if direct access than exit the file.
defined('ABSPATH') || exit;

/**
 * Handles plugin shortcode.
 *
 * @since 1.0.0
 */
class Hooks
{

	public function __construct()
	{
		add_action('transition_post_status', array($this, 'published_testimonial'), 10, 3);
		add_action('template_redirect', array($this, 'after_form_submit'));
		add_action('admin_footer', [$this, 'form_preview_button']);
	}


	public function form_preview_button()
	{
		global $post;

		$action = isset($_GET['action']) ? $_GET['action'] : '';

		if (!is_admin() || $action !== 'edit' || !isset($post) || get_post_type($post) !== 'gs_testimonial_form') return;
?>
		<div id="gstm-preview-float-button">
			<div class="gstm-preview-button" data-preview="show" role="button" tabindex="0"><i class="fa fa-eye" aria-hidden="true"></i><span><?php echo esc_html__(' Show Preview', 'gs-testimonial'); ?></span></div>
			<button type="button" class="gstm-update-post hidden"><?php echo esc_html__('Update Post', 'gs-testimonial'); ?></button>
		</div>

<?php
	}

	/**
	 * Approval email, once, the first time a form submission goes live.
	 *
	 * Testimonials added by hand or by import have no form and get no email.
	 *
	 * @param string   $new_status New post status.
	 * @param string   $old_status Previous post status.
	 * @param \WP_Post $post       Post object.
	 */
	public function published_testimonial( $new_status, $old_status, $post ) {
		if ( 'publish' !== $new_status || 'publish' === $old_status || 'gs_testimonial' !== $post->post_type ) {
			return;
		}

		$form_id = absint( get_post_meta( $post->ID, '_gstm_form_id', true ) );
		if ( ! $form_id || 'gs_testimonial_form' !== get_post_type( $form_id ) || get_post_meta( $post->ID, '_gstm_approval_sent', true ) ) {
			return;
		}

		if ( gstm_send_notification( 'approval', $form_id, $post->ID ) ) {
			update_post_meta( $post->ID, '_gstm_approval_sent', 1 );
		}
	}

	public function after_form_submit() {
		if ( empty( $_POST['form_id'] ) ) {
			return;
		}

		$form_id = absint( $_POST['form_id'] );
		if ( ! gstm_is_active_form( $form_id ) ) {
			return;
		}

		$data = get_form_settings( $form_id );

		// AJAX forms are handled in Ajax_Handler.
		if ( ! empty( $data['ajax_toggle'] ) && 'on' === $data['ajax_toggle'] ) {
			return;
		}

		$nonce_ok = isset( $_POST['_wpnonce'] )
			&& wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['_wpnonce'] ) ), 'gstm_form_submission_nonce' );

		// Another plugin's form can post its own `form_id`; leave anything that is not ours alone.
		if ( empty( $_POST['gstm_form_submit'] ) && ! $nonce_ok ) {
			return;
		}

		if ( ! $nonce_ok ) {
			wp_die( esc_html__( 'Security check failed. Please try again.', 'gs-testimonial' ), 403 );
		}

		$validation = gstm_validate_form_submission( $form_id );

		if ( ! empty( $validation['spam'] ) ) {
			return;
		}

		if ( empty( $validation['ok'] ) ) {
			wp_die( esc_html( $validation['message'] ), esc_html__( 'Submission failed', 'gs-testimonial' ), array( 'response' => 400 ) );
		}

		$post_id = gstm_insert_post();
		if ( is_wp_error( $post_id ) || ! $post_id ) {
			wp_die( esc_html__( 'Could not save your testimonial. Please try again.', 'gs-testimonial' ), esc_html__( 'Submission failed', 'gs-testimonial' ), array( 'response' => 500 ) );
		}

		gstm_bump_submission_rate_limit( $form_id );
		gstm_mail_and_redirect( $form_id, $post_id );
		gstm_redirect_after_submit( $form_id );
	}
}
