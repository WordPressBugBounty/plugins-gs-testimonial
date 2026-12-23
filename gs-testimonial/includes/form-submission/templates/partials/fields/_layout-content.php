<?php
defined( 'ABSPATH' ) || exit;
/** @var GSTMFORM\Field_Renderer $gstm_renderer */
?>
<div class="<?php echo esc_attr( $wrapper_class ); ?>">
	<div class="gsp-form-content gsp-form-input-label">
		<label for="<?php echo esc_attr( $gstm_renderer->field_id( 'content' ) ); ?>"><?php echo esc_html( $label_text ); ?></label>
		<span class="gsp-form-required-star"><?php $gstm_renderer->star( $checkbox_key ); ?></span>
		<?php if ( $before_text ) : ?>
			<span class="gsp-form-before-label gsp-form-beaf-label"><?php echo esc_html( $before_text ); ?></span>
		<?php endif; ?>
	</div>
	<textarea id="<?php echo esc_attr( $gstm_renderer->field_id( 'content' ) ); ?>" maxlength="500" name="gstm_name_content" rows="4" cols="50" placeholder="<?php echo esc_attr( $placeholder ); ?>" <?php echo $gstm_renderer->req( $checkbox_key ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>></textarea>
	<?php if ( $after_text ) : ?>
		<span class="gsp-form-after-label gsp-form-beaf-label"><?php echo esc_html( $after_text ); ?></span>
	<?php endif; ?>
</div>
