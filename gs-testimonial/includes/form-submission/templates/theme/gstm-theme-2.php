<?php

namespace GSTMFORM;

defined( 'ABSPATH' ) || exit;

?>

<div id="gstm_popup_form_<?php echo esc_attr( $form_id ); ?>" class="gsp-form-wrapper-div<?php echo esc_attr( gstm_form_look_class( $gstm_form_look ?? '' ) ); ?> <?php echo esc_attr( $preview_class ?? '' ); ?><?php echo ( isset( $display_mode ) && 'popup' === $display_mode ) ? ' mfp-hide' : ''; ?>">

    <div data-settings="<?php echo esc_attr( json_encode( $form_settings ?? array() ) ); ?>" class="gstm_form_<?php echo esc_attr( $form_id ); ?> gstm-form-wrapper gsp-form-style-02">

        <form id="gstm_form_<?php echo esc_attr( $form_id ); ?>" action="" method="post">

            <?php
            $gstm_notice_header_variant = 'theme-2';
            include GSTM_PLUGIN_DIR . 'includes/form-submission/templates/partials/form-header-notice.php';

            $gstm_field_layout = 'aligned';
            include GSTM_PLUGIN_DIR . 'includes/form-submission/templates/partials/build-fields.php';

            $theme_2_columns = array(
                'identity' => array(
                    'class'  => 'gstm-theme-2-col-identity',
                    'fields' => array( 'gstm_name', 'gstm_email', 'gstm_designation', 'gstm_company_name', 'gstm_address', 'gstm_phone', 'gstm_image', 'gstm_categories', 'gstm_company_logo' ),
                ),
                'review'   => array(
                    'class'  => 'gstm-theme-2-col-review',
                    'fields' => array( 'gstm_title', 'gstm_content', 'gstm_rating', 'gstm_video_url', 'gstm_company_url', 'gstm_social_profiles' ),
                ),
            );

            $grouped_fields = array();
            foreach ( $theme_2_columns as $column ) {
                $grouped_fields = array_merge( $grouped_fields, $column['fields'] );
            }

            $theme_2_rendered_columns = array();
            foreach ( $theme_2_columns as $column_key => $column ) {
                $visible_fields = gstm_get_visible_group_fields( $column['fields'], $field_order, $form_id );
                if ( empty( $visible_fields ) ) {
                    continue;
                }
                $theme_2_rendered_columns[] = array(
                    'key'    => $column_key,
                    'column' => $column,
                    'fields' => $visible_fields,
                );
            }

            if ( ! empty( $theme_2_rendered_columns ) ) {
                echo '<div class="gstm-theme-2-layout">';
                foreach ( $theme_2_rendered_columns as $rendered_column ) {
                    $column_key = $rendered_column['key'];
                    $column       = $rendered_column['column'];
                    $visible_fields = $rendered_column['fields'];
                    echo '<div class="gstm-theme-2-col ' . esc_attr( $column['class'] ) . '" id="gstm-theme-2-' . esc_attr( $column_key . '-' . $form_id ) . '">';
                    echo '<div class="gstm-theme-2-col-fields">';
                    foreach ( $visible_fields as $field ) {
                        if ( ! empty( $field_html[ $field ] ) ) {
                            echo $field_html[ $field ]; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                        }
                    }
                    echo '</div></div>';
                }
                echo '</div>';
            }

            $ungrouped_fields = array_diff( $field_order, $grouped_fields );
            $visible_ungrouped = gstm_get_visible_group_fields( array_values( $ungrouped_fields ), $field_order, $form_id );
            if ( ! empty( $visible_ungrouped ) ) {
                echo '<div class="gstm-theme-2-ungrouped">';
                foreach ( $visible_ungrouped as $field ) {
                    if ( ! empty( $field_html[ $field ] ) ) {
                        echo $field_html[ $field ]; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                    }
                }
                echo '</div>';
            }
            ?>

            <div class="gsp-form-submit gstm-theme-2-footer">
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
