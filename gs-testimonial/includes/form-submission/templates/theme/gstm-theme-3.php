<?php

namespace GSTMFORM;

defined( 'ABSPATH' ) || exit;

?>

<div id="gstm_popup_form_<?php echo esc_attr( $form_id ); ?>" class="gsp-form-wrapper-div<?php echo esc_attr( gstm_form_look_class( $gstm_form_look ?? '' ) ); ?> <?php echo esc_attr( $preview_class ?? '' ); ?><?php echo ( isset( $display_mode ) && 'popup' === $display_mode ) ? ' mfp-hide' : ''; ?>">

    <div data-settings="<?php echo esc_attr( json_encode( $form_settings ?? array() ) ); ?>" class="gstm_form_<?php echo esc_attr( $form_id ); ?> gstm-form-wrapper gsp-form-style-03">

        <form id="gstm_form_<?php echo esc_attr( $form_id ); ?>" action="" method="post">

            <?php
            $gstm_notice_header_variant = 'theme-3';
            include GSTM_PLUGIN_DIR . 'includes/form-submission/templates/partials/form-header-notice.php';

            $gstm_field_layout = 'aligned';
            include GSTM_PLUGIN_DIR . 'includes/form-submission/templates/partials/build-fields.php';

            $theme_3_rows = array(
                array( 'type' => 'pair', 'fields' => array( 'gstm_name', 'gstm_email' ) ),
                array( 'type' => 'pair', 'fields' => array( 'gstm_designation', 'gstm_company_name' ) ),
                array( 'type' => 'full', 'fields' => array( 'gstm_title' ) ),
                array( 'type' => 'full', 'fields' => array( 'gstm_content' ) ),
                array( 'type' => 'full', 'fields' => array( 'gstm_video_url' ) ),
                array( 'type' => 'full', 'fields' => array( 'gstm_image' ) ),
                array( 'type' => 'full', 'fields' => array( 'gstm_rating' ) ),
                array( 'type' => 'pair', 'fields' => array( 'gstm_address', 'gstm_phone' ) ),
                array( 'type' => 'full', 'fields' => array( 'gstm_company_url' ) ),
                array( 'type' => 'full', 'fields' => array( 'gstm_company_logo' ) ),
                array( 'type' => 'full', 'fields' => array( 'gstm_categories' ) ),
                array( 'type' => 'full', 'fields' => array( 'gstm_social_profiles' ) ),
            );

            $grouped_fields = array();
            foreach ( $theme_3_rows as $row ) {
                $grouped_fields = array_merge( $grouped_fields, $row['fields'] );
            }

            echo '<div class="gstm-theme-3-body">';
            foreach ( $theme_3_rows as $row_index => $row ) {
                $visible_fields = gstm_get_visible_group_fields( $row['fields'], $field_order, $form_id );
                if ( empty( $visible_fields ) ) {
                    continue;
                }
                $row_class = ( 'pair' === $row['type'] ) ? 'gstm-theme-3-row gstm-theme-3-row--pair' : 'gstm-theme-3-row gstm-theme-3-row--full';
                echo '<div class="' . esc_attr( $row_class ) . '" id="gstm-theme-3-row-' . esc_attr( $row_index . '-' . $form_id ) . '">';
                foreach ( $visible_fields as $field ) {
                    if ( ! empty( $field_html[ $field ] ) ) {
                        echo $field_html[ $field ]; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                    }
                }
                echo '</div>';
            }
            echo '</div>';

            $ungrouped_fields = array_diff( $field_order, $grouped_fields );
            $visible_ungrouped = gstm_get_visible_group_fields( array_values( $ungrouped_fields ), $field_order, $form_id );
            if ( ! empty( $visible_ungrouped ) ) {
                echo '<div class="gstm-theme-3-row gstm-theme-3-row--full gstm-theme-3-ungrouped">';
                foreach ( $visible_ungrouped as $field ) {
                    if ( ! empty( $field_html[ $field ] ) ) {
                        echo $field_html[ $field ]; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                    }
                }
                echo '</div>';
            }
            ?>

            <div class="gsp-form-submit gstm-theme-3-footer">
                <div class="gsp-form-submit-empty"></div>
                <div class="gsp-form-submit-content">
                    <?php
                    include GSTM_PLUGIN_DIR . 'includes/form-submission/templates/partials/form-consent.php';
                    include GSTM_PLUGIN_DIR . 'includes/form-submission/templates/partials/form-submit-meta.php';
                    ?>
                    <input type="submit" class="gstm_submit" value="<?php echo esc_attr( $gs_submit_text ); ?>">
                </div>
            </div>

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
