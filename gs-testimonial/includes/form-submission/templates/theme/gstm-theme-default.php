<?php

namespace GSTMFORM;

defined( 'ABSPATH' ) || exit;

?>

<div id="gstm_popup_form_<?php echo esc_attr( $form_id ); ?>" class="gsp-form-wrapper-div<?php echo esc_attr( gstm_form_look_class( $gstm_form_look ?? '' ) ); ?> <?php echo esc_attr( $preview_class ?? '' ); ?><?php echo ( isset( $display_mode ) && 'popup' === $display_mode ) ? ' mfp-hide' : ''; ?>">

    <div data-settings="<?php echo esc_attr( json_encode( $form_settings ?? array() ) ); ?>" class="gstm_form_<?php echo esc_attr( $form_id ); ?> gstm-form-wrapper gsp-form-style-default">

        <form id="gstm_form_<?php echo esc_attr( $form_id ); ?>" action="" method="post">

            <?php include GSTM_PLUGIN_DIR . 'includes/form-submission/templates/partials/form-header-notice.php'; ?>

            <?php
            $gstm_field_layout = 'stacked';
            include GSTM_PLUGIN_DIR . 'includes/form-submission/templates/partials/build-fields.php';

            foreach ( $field_order as $field ) {
                if ( ! empty( $field_html[ $field ] ) ) {
                    echo $field_html[ $field ]; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                }
            }

            include GSTM_PLUGIN_DIR . 'includes/form-submission/templates/partials/form-consent.php';
            include GSTM_PLUGIN_DIR . 'includes/form-submission/templates/partials/form-submit-meta.php';
            ?>
            <input type="submit" class="gstm_submit" value="<?php echo esc_attr( $gs_submit_text ); ?>">

            <div class="gstm_shortcode_template"><?php echo esc_html( gstm_get_submission_notice( $form_id ) ); ?></div>

        </form>

    </div>

</div>

<?php
if ( isset( $display_mode ) && 'popup' === $display_mode && isset( $popup_btn ) && 'gstm_text_link' === $popup_btn ) {
	?>
	<a href="#gstm_popup_form_<?php echo esc_attr( $form_id ); ?>" class="gstm_popup_text"><?php echo esc_html( $btn_label ); ?></a>
	<?php
}
if ( isset( $display_mode ) && 'popup' === $display_mode && isset( $popup_btn ) && 'gstm_btn' === $popup_btn ) {
	?>
	<a href="#gstm_popup_form_<?php echo esc_attr( $form_id ); ?>" class="gstm_popup_text"><button type="button"><?php echo esc_html( $btn_label ); ?></button></a>
	<?php
}
