<?php
defined( 'ABSPATH' ) || exit;
?>
<div class="gstm_checkboox_lebel gsp-form-input-wrapper">
	<div class="gsp-form-input-label">
		<input type="checkbox" name="gstm_checkbox" id="gstm_checkbox_<?php echo esc_attr( $form_id ); ?>">
		<label for="gstm_checkbox_<?php echo esc_attr( $form_id ); ?>"><?php echo esc_html__( 'I agree to publish the testimonial on the website.', 'gs-testimonial' ); ?></label>
		<span class="gstm_star"></span>
	</div>
</div>
