<?php
defined( 'ABSPATH' ) || exit;
/** @var GSTMFORM\Field_Renderer $gstm_renderer */
$hidden = $gstm_renderer->hidden_class( 'gstm_video_url' );
$col    = $gstm_renderer->col( 'gstm_video_url_col' );
$url_id   = $gstm_renderer->field_id( 'video_url' );
$popup_id = $gstm_renderer->field_id( 'video_popup' );
$start_id = $gstm_renderer->field_id( 'video_record' );
?>
<?php if ( isset( $record_video ) && 'video_by_url' === $record_video ) : ?>
	<div class="gstm_video_url gsp-form-input-wrapper gsp-col-<?php echo esc_attr( $col ); ?> <?php echo esc_attr( $hidden ); ?>">
		<?php if ( 'aligned' === $gstm_field_layout ) : ?>
			<div class="gsp-fst-alignment">
				<div class="gsp-form-input-label">
					<label for="<?php echo esc_attr( $url_id ); ?>"><?php echo esc_html( $gstm_video_url_label ); ?></label>
					<span class="gsp-form-required-star"><?php $gstm_renderer->star( 'gstm_video_url_checkbox' ); ?></span>
				</div>
				<input type="text" name="gstm_video_url_info" id="<?php echo esc_attr( $url_id ); ?>" placeholder="<?php echo esc_attr( $gstm_video_url_placeholder ); ?>" <?php echo $gstm_renderer->req( 'gstm_video_url_checkbox' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
			</div>
		<?php else : ?>
			<label class="gsp-form-input-label" for="<?php echo esc_attr( $url_id ); ?>"><?php echo esc_html( $gstm_video_url_label ); ?></label>
			<span class="gsp-form-required-star"><?php $gstm_renderer->star( 'gstm_video_url_checkbox' ); ?></span>
			<span class="before_company_url gsp-form-beaf-label"><?php echo esc_html( $gstm_video_url_before ); ?></span>
			<input type="text" name="gstm_video_url_info" id="<?php echo esc_attr( $url_id ); ?>" placeholder="<?php echo esc_attr( $gstm_video_url_placeholder ); ?>" <?php echo $gstm_renderer->req( 'gstm_video_url_checkbox' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>>
		<?php endif; ?>
		<span class="after_company_url gsp-form-beaf-label"><?php echo esc_html( $gstm_video_url_after ); ?></span>
	</div>
<?php else : ?>
	<div class="gstm_video_url gsp-form-input-wrapper gsp-col-<?php echo esc_attr( $col ); ?> <?php echo esc_attr( $hidden ); ?>">
		<div class="gsp-form-input-label">
			<label for="<?php echo esc_attr( $start_id ); ?>"><?php echo esc_html( $gstm_video_review ); ?></label>
		</div>
		<div class="gstm_video_wrapper">
			<div id="<?php echo esc_attr( $popup_id ); ?>" class="white-popup mfp-hide gstm-video-popup">
				<h3 class="gstm_video_preview">
					<img src="<?php echo esc_url( GSTM_PLUGIN_URI . '/includes/form-submission/assets/img/video-icon.svg' ); ?>" alt="">
					<?php esc_html_e( 'Record Preview', 'gs-testimonial' ); ?>
				</h3>
				<video class="gstm-recording-preview" controls autoplay muted playsinline></video>
				<button class="gstm-stop-recording" type="button" style="display: none;"><?php esc_html_e( 'Stop Recording', 'gs-testimonial' ); ?></button>
				<button class="gstm-upload-video" type="button" style="display: none;"><?php esc_html_e( 'Upload Video', 'gs-testimonial' ); ?></button>
			</div>
			<input class="video_url" type="hidden" name="gstm_video_url_info">
			<video class="video_preview" style="display: none;" controls muted></video>
			<a href="#<?php echo esc_attr( $popup_id ); ?>" class="open-popup-link">
				<button class="gstm-start-recording" id="<?php echo esc_attr( $start_id ); ?>" type="button">
					<svg width="19" height="12" viewBox="0 0 19 12" fill="none" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
						<path d="M18.1545 1.0952C17.8991 0.975123 17.6115 0.918186 17.3223 0.930441C17.033 0.942696 16.7529 1.02368 16.5118 1.1648L13.5455 2.9048V2.0152C13.5447 1.48093 13.3032 0.968726 12.8739 0.59094C12.4446 0.213154 11.8626 0.000635153 11.2555 0H2.29C1.68288 0.000635153 1.10082 0.213154 0.671523 0.59094C0.242221 0.968726 0.000721765 1.48093 0 2.0152V9.9848C0.000721765 10.5191 0.242221 11.0313 0.671523 11.4091C1.10082 11.7868 1.68288 11.9994 2.29 12H11.2555C11.8626 11.9994 12.4446 11.7868 12.8739 11.4091C13.3032 11.0313 13.5447 10.5191 13.5455 9.9848V9.0952L16.5118 10.8352C16.7529 10.9765 17.033 11.0575 17.3223 11.0697C17.6116 11.082 17.8992 11.0249 18.1546 10.9046C18.4099 10.7844 18.6234 10.6054 18.7723 10.3868C18.9212 10.1681 18.9999 9.91807 19 9.6632V2.3368C18.9998 2.08192 18.9211 1.83185 18.7722 1.61321C18.6233 1.39458 18.4099 1.21555 18.1545 1.0952ZM11.7273 9.9848C11.7273 10.0949 11.6776 10.2005 11.5891 10.2784C11.5006 10.3563 11.3806 10.4 11.2555 10.4H2.29C2.16487 10.4 2.04486 10.3563 1.95637 10.2784C1.86789 10.2005 1.81818 10.0949 1.81818 9.9848V2.0152C1.81818 1.90508 1.86789 1.79947 1.95637 1.72161C2.04486 1.64374 2.16487 1.6 2.29 1.6H11.2555C11.3806 1.6 11.5006 1.64374 11.5891 1.72161C11.6776 1.79947 11.7273 1.90508 11.7273 2.0152V9.9848ZM17.1818 9.3056L13.5455 7.172V4.828L17.1818 2.6944V9.3056Z" fill="currentColor"/>
					</svg>
					<?php esc_html_e( 'Start Recording', 'gs-testimonial' ); ?>
				</button>
			</a>
		</div>
	</div>
<?php endif; ?>
