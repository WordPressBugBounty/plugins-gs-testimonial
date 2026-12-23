<?php
defined( 'ABSPATH' ) || exit;
/** @var GSTMFORM\Field_Renderer $gstm_renderer */
?>
<div class="<?php echo esc_attr( $wrapper_class ); ?>">
	<?php if ( 'aligned' === $gstm_field_layout ) : ?>
		<div class="gsp-fst-alignment">
			<div class="gsp-form-input-label">
				<label for="<?php echo esc_attr( $gstm_renderer->field_id( 'title' ) ); ?>"><?php echo esc_html( $label_text ); ?></label>
				<span class="gsp-form-required-star"><?php $gstm_renderer->star( $checkbox_key ); ?></span>
			</div>
			<input type="text" name="gstm_name_title" id="<?php echo esc_attr( $gstm_renderer->field_id( 'title' ) ); ?>" maxlength="50" placeholder="<?php echo esc_attr( $placeholder ); ?>" <?php echo $gstm_renderer->req( $checkbox_key ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
		</div>
		<?php if ( $after_text ) : ?>
			<span class="gsp-form-after-label gsp-form-beaf-label"><?php echo esc_html( $after_text ); ?></span>
		<?php endif; ?>
	<?php else : ?>
		<div class="gsp-fst-alignment">
			<div class="gsp-form-input-label">
				<label for="<?php echo esc_attr( $gstm_renderer->field_id( 'title' ) ); ?>"><?php echo esc_html( $label_text ); ?></label>
				<span class="gsp-form-required-star"><?php $gstm_renderer->star( $checkbox_key ); ?></span>
			</div>
			<div class="gsp-fst-alignment-right">
				<?php if ( $before_text ) : ?>
					<span class="gsp-form-before-label gsp-form-beaf-label"><?php echo esc_html( $before_text ); ?></span>
				<?php endif; ?>
				<input type="text" name="gstm_name_title" id="<?php echo esc_attr( $gstm_renderer->field_id( 'title' ) ); ?>" maxlength="50" placeholder="<?php echo esc_attr( $placeholder ); ?>" <?php echo $gstm_renderer->req( $checkbox_key ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			</div>
		</div>
		<?php if ( $after_text ) : ?>
			<span class="gsp-form-after-label gsp-form-beaf-label"><?php echo esc_html( $after_text ); ?></span>
		<?php endif; ?>
	<?php endif; ?>
</div>
