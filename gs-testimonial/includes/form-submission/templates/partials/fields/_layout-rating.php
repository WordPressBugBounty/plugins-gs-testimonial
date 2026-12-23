<?php
defined( 'ABSPATH' ) || exit;
/** @var GSTMFORM\Field_Renderer $gstm_renderer */
?>
<div class="<?php echo esc_attr( $wrapper_class ); ?>">
	<div class="gsp-form-input-label">
		<label for="<?php echo esc_attr( $gstm_renderer->field_id( 'rating' ) ); ?>"><?php echo esc_html( $label_text ); ?></label>
		<span class="gsp-form-required-star"><?php $gstm_renderer->star( $checkbox_key ); ?></span>
	</div>
	<?php if ( $before_text ) : ?>
		<span class="gsp-form-before-label gsp-form-beaf-label"><?php echo esc_html( $before_text ); ?></span>
	<?php endif; ?>
	<?php
	$rating_field_id = $gstm_renderer->field_id( 'rating' );
	?>
	<input name="gs_t_rating" type="range" value="4" step="0.25" id="<?php echo esc_attr( $rating_field_id ); ?>" style="display:none" />
	<div class="rateit bigstars" data-rateit-starwidth="32" data-rateit-starheight="32" data-rateit-backingfld="#<?php echo esc_attr( $rating_field_id ); ?>" data-rateit-resetable="false" data-rateit-ispreset="true" data-rateit-min="0" data-rateit-max="5"></div>
	<?php if ( $after_text ) : ?>
		<span class="gsp-form-after-label gsp-form-beaf-label"><?php echo esc_html( $after_text ); ?></span>
	<?php endif; ?>
</div>
