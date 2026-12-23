<?php
defined( 'ABSPATH' ) || exit;
/** @var GSTMFORM\Field_Renderer $gstm_renderer */
$hidden          = $gstm_renderer->hidden_class( 'gstm_categories' );
$col             = $gstm_renderer->col( 'gstm_categories_col' );
$category_array  = \GSTMFORM\gs_get_terms( 'gs_testimonial_category' );
?>
<div class="gstm_categories gstm_categories_lebel gsp-form-input-wrapper gsp-col-<?php echo esc_attr( $col ); ?> <?php echo esc_attr( $hidden ); ?>">
	<div class="gsp-form-input-label">
		<label for="<?php echo esc_attr( $gstm_renderer->field_id( 'categories' ) ); ?>"><?php echo esc_html( $gstm_category_lebel ); ?></label>
		<span class="gstm_star"><?php $gstm_renderer->star( 'gstm_category_checkbox' ); ?></span>
	</div>
	<span class="before_social_profile gsp-form-beaf-label"><?php echo esc_html( $gstm_category_before ); ?></span>
	<select class="gstm_categories_list" id="<?php echo esc_attr( $gstm_renderer->field_id( 'categories' ) ); ?>" name="testimonial_categories[]" multiple="multiple">
		<?php foreach ( $category_array as $category ) : ?>
			<option value="<?php echo esc_attr( $category['value'] ); ?>"><?php echo esc_html( $category['label'] ); ?></option>
		<?php endforeach; ?>
	</select>
	<span class="after_name gsp-form-beaf-label"><?php echo esc_html( $gstm_category_after ); ?></span>
</div>
