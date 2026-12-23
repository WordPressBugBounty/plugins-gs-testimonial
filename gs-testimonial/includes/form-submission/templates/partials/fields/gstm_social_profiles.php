<?php
defined( 'ABSPATH' ) || exit;
/** @var GSTMFORM\Field_Renderer $gstm_renderer */
$hidden       = $gstm_renderer->hidden_class( 'gstm_social_profiles' );
$col          = $gstm_renderer->col( 'gstm_social_profiles_col' );
// The icon options are printed once per page; the selects get them when opened (gsmtm-metabox.js).
echo \GSTMFORM\gstm_social_icon_options_template(); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped when built.
?>
<div class="gstm_social_profiles gstm_social_lebel gsp-form-input-wrapper gsp-col-<?php echo esc_attr( $col ); ?> <?php echo esc_attr( $hidden ); ?>">
	<div class="gsp-form-input-label">
		<label for="<?php echo esc_attr( $gstm_renderer->field_id( 'social_profile' ) ); ?>"><?php echo esc_html( $gstm_social_lebel ); ?></label>
		<span class="gstm_star"><?php $gstm_renderer->star( 'gstm_social_checkbox' ); ?></span>
	</div>
	<span class="before_social_profile gsp-form-beaf-label"><?php echo esc_html( $gstm_social_before ); ?></span>
	<ul class="gstm-social-profiles-list" id="<?php echo esc_attr( $gstm_renderer->field_id( 'social_profiles' ) ); ?>">
		<li class="gstm-repeater-item">
			<div class="gstm-repeater-content">
				<div class="gstm-field">
					<select name="gs_t_social_profiles[icon][]" class="widefat gstm-icon-select" data-gstm-icon-options="1"><option value=""><?php esc_html_e( 'Select icon', 'gs-testimonial' ); ?></option></select>
				</div>
				<div class="gstm-field gstm-field-text social-url">
					<input type="text" name="gs_t_social_profiles[url][]" id="<?php echo esc_attr( $gstm_renderer->field_id( 'social_profile' ) ); ?>" value="" placeholder="<?php echo esc_attr( $gstm_social_placeholder ); ?>" />
				</div>
			</div>
			<div class="gstm-repeater-helper">
				<div class="gstm-repeater-helper-inner">
					<i class="gstm-repeater-sort fas fa-arrows"></i>
					<i class="gstm-repeater-remove gstm-confirm fas fa-times" data-confirm="<?php echo esc_attr__( 'Are you sure to delete this item?', 'gs-testimonial' ); ?>"></i>
				</div>
			</div>
		</li>
		<li class="gstm-repeater-item screen-reader-text">
			<div class="gstm-repeater-content">
				<div class="gstm-field">
					<select name="gs_t_social_profiles[icon][]" class="widefat gstm-icon-select" data-gstm-icon-options="1"><option value=""><?php esc_html_e( 'Select icon', 'gs-testimonial' ); ?></option></select>
				</div>
				<div class="gstm-field gstm-field-text social-url">
					<input type="text" name="gs_t_social_profiles[url][]" value="" placeholder="<?php echo esc_attr( $gstm_social_placeholder ); ?>" />
				</div>
			</div>
			<div class="gstm-repeater-helper">
				<div class="gstm-repeater-helper-inner">
					<i class="gstm-repeater-remove gstm-confirm fas fa-times" data-confirm="<?php echo esc_attr__( 'Are you sure to delete this item?', 'gs-testimonial' ); ?>"></i>
				</div>
			</div>
		</li>
	</ul>
	<p class="after_name gsp-form-beaf-label"><?php echo esc_html( $gstm_social_after ); ?></p>
	<a href="#" data-form-id="<?php echo esc_attr( $form_id ); ?>" class="gstm-repeater-add"><?php esc_html_e( 'Add Social', 'gs-testimonial' ); ?></a>
</div>
