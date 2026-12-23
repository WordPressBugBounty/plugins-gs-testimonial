<?php

namespace GSTMFORM;

defined( 'ABSPATH' ) || exit;

?>

<div id="gstm_popup_form_<?php echo esc_attr( $form_id ); ?>" class="gsp-form-wrapper-div<?php echo esc_attr( gstm_form_look_class( $gstm_form_look ?? '' ) ); ?> <?php echo esc_attr( $preview_class ?? '' ); ?><?php echo ( isset( $display_mode ) && 'popup' === $display_mode ) ? ' mfp-hide' : ''; ?>">

    <div data-settings="<?php echo esc_attr( json_encode( $form_settings ?? array() ) ); ?>" class="gstm_form_<?php echo esc_attr( $form_id ); ?> gstm-form-wrapper gsp-form-style-01">

        <form id="gstm_form_<?php echo esc_attr( $form_id ); ?>" action="" method="post">

            <?php
            $gstm_notice_header_variant = 'fancy';
            include GSTM_PLUGIN_DIR . 'includes/form-submission/templates/partials/form-header-notice.php';

            $gstm_field_layout = 'stacked';
            include GSTM_PLUGIN_DIR . 'includes/form-submission/templates/partials/build-fields.php';

            $groups = array(
                'personal_info' => array(
                    'icon'   => 'far fa-user-circle',
                    'title'  => esc_html__( 'Personal Info', 'gs-testimonial' ),
                    'fields' => array( 'gstm_name', 'gstm_email', 'gstm_designation', 'gstm_company_name', 'gstm_company_logo' ),
                ),
                'your_review'   => array(
                    'icon'   => 'far fa-star',
                    'title'  => esc_html__( 'Your Review', 'gs-testimonial' ),
                    'fields' => array( 'gstm_title', 'gstm_content', 'gstm_rating', 'gstm_video_url', 'gstm_image', 'gstm_categories' ),
                ),
                'contact_social' => array(
                    'icon'   => 'fas fa-share-alt',
                    'title'  => esc_html__( 'Contact & Social', 'gs-testimonial' ),
                    'fields' => array( 'gstm_address', 'gstm_phone', 'gstm_company_url', 'gstm_social_profiles' ),
                ),
            );

            foreach ( $groups as $group_key => $group_data ) {
                $visible_group_fields = gstm_get_visible_group_fields( $group_data['fields'], $field_order, $form_id );
                if ( empty( $visible_group_fields ) ) {
                    continue;
                }
                echo '<div class="gstm-theme-1-card" id="gstm-card-' . esc_attr( $group_key . '-' . $form_id ) . '">';
                echo '<div class="gstm-card-header"><i class="' . esc_attr( $group_data['icon'] ) . '"></i> ' . esc_html( $group_data['title'] ) . '</div>';
                echo '<div class="gstm-card-body">';
                foreach ( $visible_group_fields as $field ) {
                    if ( ! empty( $field_html[ $field ] ) ) {
                        echo $field_html[ $field ]; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                    }
                }
                echo '</div></div>';
            }

            include GSTM_PLUGIN_DIR . 'includes/form-submission/templates/partials/form-consent.php';
            include GSTM_PLUGIN_DIR . 'includes/form-submission/templates/partials/form-submit-meta.php';
            ?>
            <button type="submit" class="gstm_submit"><i class="fas fa-paper-plane"></i> <?php echo esc_attr( $gs_submit_text ); ?></button>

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
