<?php
/**
 * Hidden fields: form ID, nonce, honeypot.
 *
 * @package GSTMFORM
 */

defined( 'ABSPATH' ) || exit;

$hp_enabled = (
	isset( $form_settings['gstm_enable_honeypot'] )
		? 'on' === $form_settings['gstm_enable_honeypot']
		: ( isset( $gstm_enable_honeypot ) && 'on' === $gstm_enable_honeypot )
);
?>
<?php if ( $hp_enabled ) : ?>
	<div class="gstm-honeypot-wrap" style="display:none !important;visibility:hidden;position:absolute;left:-9999px;" aria-hidden="true">
		<label for="gstm_website_url_hp_<?php echo esc_attr( $form_id ); ?>"><?php esc_html_e( 'Leave this field empty', 'gs-testimonial' ); ?></label>
		<input type="text" name="gstm_website_url_hp" id="gstm_website_url_hp_<?php echo esc_attr( $form_id ); ?>" value="" tabindex="-1" autocomplete="off">
	</div>
<?php endif; ?>
<input type="hidden" name="form_id" value="<?php echo esc_attr( $form_id ); ?>">
<input type="hidden" name="gstm_form_submit" value="1">
<?php // No id here: wp_nonce_field() prints id="_wpnonce", which repeats when a page has several forms. ?>
<input type="hidden" name="_wpnonce" value="<?php echo esc_attr( wp_create_nonce( 'gstm_form_submission_nonce' ) ); ?>">
<?php wp_referer_field(); ?>
