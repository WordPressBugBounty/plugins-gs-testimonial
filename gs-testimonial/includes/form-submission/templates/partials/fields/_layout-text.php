<?php
defined( 'ABSPATH' ) || exit;
/** @var GSTMFORM\Field_Renderer $gstm_renderer */
/** @var string $wrapper_class */
/** @var string $label_for */
/** @var string $label_text */
/** @var string $checkbox_key */
/** @var string $before_text */
/** @var string $after_text */
/** @var string $input_name */
/** @var string $input_id */
/** @var string $placeholder */
/** @var string $extra_input_attrs */
?>
<div class="<?php echo esc_attr( $wrapper_class ); ?>">
	<?php if ( 'aligned' === $gstm_field_layout ) : ?>
		<div class="gsp-fst-alignment">
			<div class="gsp-form-input-label">
				<label for="<?php echo esc_attr( $gstm_renderer->field_id( $input_id ) ); ?>"><?php echo esc_html( $label_text ); ?></label>
				<span class="gsp-form-required-star"><?php $gstm_renderer->star( $checkbox_key ); ?></span>
			</div>
			<input type="text" name="<?php echo esc_attr( $input_name ); ?>" id="<?php echo esc_attr( $gstm_renderer->field_id( $input_id ) ); ?>" placeholder="<?php echo esc_attr( $placeholder ); ?>" <?php echo $gstm_renderer->req( $checkbox_key ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php echo $extra_input_attrs; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
		</div>
		<?php if ( $before_text ) : ?>
			<span class="gsp-form-before-label gsp-form-beaf-label"><?php echo esc_html( $before_text ); ?></span>
		<?php endif; ?>
		<?php if ( $after_text ) : ?>
			<span class="gsp-form-after-label gsp-form-beaf-label"><?php echo esc_html( $after_text ); ?></span>
		<?php endif; ?>
	<?php else : ?>
		<div class="gsp-form-input-label">
			<label for="<?php echo esc_attr( $gstm_renderer->field_id( $input_id ) ); ?>"><?php echo esc_html( $label_text ); ?></label>
			<span class="gsp-form-required-star"><?php $gstm_renderer->star( $checkbox_key ); ?></span>
		</div>
		<?php if ( $before_text ) : ?>
			<span class="gsp-form-before-label gsp-form-beaf-label"><?php echo esc_html( $before_text ); ?></span>
		<?php endif; ?>
		<input type="text" name="<?php echo esc_attr( $input_name ); ?>" id="<?php echo esc_attr( $gstm_renderer->field_id( $input_id ) ); ?>" placeholder="<?php echo esc_attr( $placeholder ); ?>" <?php echo $gstm_renderer->req( $checkbox_key ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php echo $extra_input_attrs; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
		<?php if ( $after_text ) : ?>
			<span class="gsp-form-after-label gsp-form-beaf-label"><?php echo esc_html( $after_text ); ?></span>
		<?php endif; ?>
	<?php endif; ?>
</div>
