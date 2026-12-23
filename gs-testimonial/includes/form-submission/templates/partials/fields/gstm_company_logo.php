<?php
defined( 'ABSPATH' ) || exit;
/** @var GSTMFORM\Field_Renderer $gstm_renderer */
$hidden = $gstm_renderer->hidden_class( 'gstm_company_logo' );
$col    = $gstm_renderer->col( 'gstm_company_logo_col' );
?>
<div class="gstm_company_logo gsp-form-input-wrapper gsp-col-<?php echo esc_attr( $col ); ?> <?php echo esc_attr( $hidden ); ?>">
	<div class="gsp-form-input-label">
		<label for="<?php echo esc_attr( $gstm_renderer->field_id( 'company_logo_file' ) ); ?>"><?php echo esc_html( $gstm_company_logo_label ); ?></label>
		<span class="gsp-form-required-star"><?php $gstm_renderer->star( 'gstm_company_logo_checkbox' ); ?></span>
	</div>
	<span class="gsp-form-before-label gsp-form-beaf-label"><?php echo esc_html( $gstm_company_logo_before ); ?></span>
	<?php
	$image_id     = get_post_meta( get_the_ID(), 'company_logo' );
	$image_str_id = $image_id[0] ?? '';
	echo '<div class="gs-tm-company-thumb">';
	if ( $image = wp_get_attachment_image_url( $image_str_id, 'full' ) ) :
		?>
		<div class="uploaded-image-preview">
			<?php echo wp_get_attachment_image( $image_str_id, 'full' ); ?>
		</div>
		<a href="#" class="rudr-remove"><?php echo esc_html__( 'Remove Logo', 'gs-testimonial' ); ?></a>
		<input type="file" name="company_logo_file" id="<?php echo esc_attr( $gstm_renderer->field_id( 'company_logo_file' ) ); ?>" accept="image/*" style="display: none;">
		<input type="hidden" name="company_logo" value="<?php echo absint( $image_str_id ); ?>">
	<?php else : ?>
		<input type="file" name="company_logo_file" id="<?php echo esc_attr( $gstm_renderer->field_id( 'company_logo_file' ) ); ?>" accept="image/*">
		<a href="#" class="rudr-remove" style="display:none"><?php esc_html_e( 'Remove Logo', 'gs-testimonial' ); ?></a>
		<input type="hidden" name="company_logo" value="">
	<?php endif; ?>
	</div>
	<span class="after_company_logo gsp-form-beaf-label"><?php echo esc_html( $gstm_company_logo_after ); ?></span>
</div>
