<?php
defined( 'ABSPATH' ) || exit;
/** @var GSTMFORM\Field_Renderer $gstm_renderer */
$hidden = $gstm_renderer->hidden_class( 'gstm_image' );
$col    = $gstm_renderer->col( 'gstm_image_col' );
?>
<div class="gstm_image gstm_img_lebel gsp-form-input-wrapper gsp-col-<?php echo esc_attr( $col ); ?> <?php echo esc_attr( $hidden ); ?>">
	<div class="gsp-form-input-label">
		<label for="<?php echo esc_attr( $gstm_renderer->field_id( 'rudr_img_file' ) ); ?>"><?php echo esc_html( $gstm_reviewer_img_lebel ); ?></label>
		<span class="gstm_star"><?php $gstm_renderer->star( 'gstm_reviewer_img_checkbox' ); ?></span>
	</div>
	<span class="before_image_label gsp-form-beaf-label"><?php echo esc_html( $gstm_reviewer_img_before ); ?></span>
	<?php
	$image_id     = get_post_meta( get_the_ID(), 'rudr_img' );
	$image_str_id = $image_id[0] ?? '';
	echo '<div class="gs-tm-company-thumb">';
	if ( $image = wp_get_attachment_image_url( $image_str_id, 'full' ) ) :
		?>
		<div class="uploaded-image-preview">
			<?php echo wp_get_attachment_image( $image_str_id, 'full' ); ?>
		</div>
		<a href="#" class="rudr-remove"><?php echo esc_html__( 'Remove image', 'gs-testimonial' ); ?></a>
		<input type="file" name="rudr_img_file" id="<?php echo esc_attr( $gstm_renderer->field_id( 'rudr_img_file' ) ); ?>" accept="image/*" style="display: none;">
		<input type="hidden" name="rudr_img" value="<?php echo absint( $image_str_id ); ?>">
	<?php else : ?>
		<input type="file" name="rudr_img_file" id="<?php echo esc_attr( $gstm_renderer->field_id( 'rudr_img_file' ) ); ?>" accept="image/*">
		<a href="#" class="rudr-remove" style="display:none"><?php esc_html_e( 'Remove Image', 'gs-testimonial' ); ?></a>
		<input type="hidden" name="rudr_img" value="">
	<?php endif; ?>
	</div>
	<span class="after_name gsp-form-beaf-label"><?php echo esc_html( $gstm_reviewer_img_after ); ?></span>
</div>
