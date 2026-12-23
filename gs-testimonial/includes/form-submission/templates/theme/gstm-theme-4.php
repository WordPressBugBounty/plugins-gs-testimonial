<?php

namespace GSTMFORM;

defined( 'ABSPATH' ) || exit;

?>

<div id="gstm_popup_form_<?php echo esc_attr( $form_id ); ?>" class="gsp-form-wrapper-div<?php echo esc_attr( gstm_form_look_class( $gstm_form_look ?? '' ) ); ?> <?php echo esc_attr( $preview_class ?? '' ); ?><?php echo ( isset( $display_mode ) && 'popup' === $display_mode ) ? ' mfp-hide' : ''; ?>">

    <div data-settings="<?php echo esc_attr( json_encode( $form_settings ?? array() ) ); ?>" class="gstm_form_<?php echo esc_attr( $form_id ); ?> gstm-form-wrapper gsp-form-style-04">

        <form id="gstm_form_<?php echo esc_attr( $form_id ); ?>" action="" method="post">

            <?php
            $gstm_notice_header_variant = 'theme-4';
            include GSTM_PLUGIN_DIR . 'includes/form-submission/templates/partials/form-header-notice.php';

            $gstm_field_layout = 'aligned';
            include GSTM_PLUGIN_DIR . 'includes/form-submission/templates/partials/build-fields.php';

            $dv = 'd' . 'iv';
            $theme_4_cards = array(
                array(
                    'key'      => 'identity',
                    'class'    => 'gstm-theme-4-card--identity',
                    'icon'     => 'fas fa-user',
                    'title'    => esc_html__( 'Identity', 'gs-testimonial' ),
                    'subtitle' => esc_html__( 'Tell us who you are.', 'gs-testimonial' ),
                    'fields'   => array( 'gstm_name', 'gstm_email', 'gstm_designation', 'gstm_company_name' ),
                ),
                array(
                    'key'      => 'review',
                    'class'    => 'gstm-theme-4-card--review',
                    'icon'     => 'fas fa-star',
                    'title'    => esc_html__( 'Review', 'gs-testimonial' ),
                    'subtitle' => esc_html__( 'Share your thoughts.', 'gs-testimonial' ),
                    'fields'   => array( 'gstm_title', 'gstm_content', 'gstm_rating', 'gstm_video_url' ),
                    'decor'    => true,
                ),
                array(
                    'key'      => 'media',
                    'class'    => 'gstm-theme-4-card--media',
                    'icon'     => 'fas fa-camera',
                    'title'    => esc_html__( 'Media', 'gs-testimonial' ),
                    'subtitle' => esc_html__( 'Add your photo.', 'gs-testimonial' ),
                    'fields'   => array( 'gstm_image', 'gstm_company_logo', 'gstm_categories' ),
                ),
                array(
                    'key'      => 'contact',
                    'class'    => 'gstm-theme-4-card--contact',
                    'icon'     => 'fas fa-link',
                    'title'    => esc_html__( 'Contact & Social', 'gs-testimonial' ),
                    'subtitle' => esc_html__( 'Help others connect with you.', 'gs-testimonial' ),
                    'fields'   => array( 'gstm_address', 'gstm_phone', 'gstm_company_url', 'gstm_social_profiles' ),
                ),
            );

            $grouped_fields = array();
            foreach ( $theme_4_cards as $card ) {
                $grouped_fields = array_merge( $grouped_fields, $card['fields'] );
            }

            echo '<' . $dv . ' class="gstm-theme-4-layout">';
            foreach ( $theme_4_cards as $card ) {
                $visible_fields = gstm_get_visible_group_fields( $card['fields'], $field_order, $form_id );
                if ( empty( $visible_fields ) ) {
                    continue;
                }
                echo '<' . $dv . ' class="gstm-theme-4-card ' . esc_attr( $card['class'] ) . '" id="gstm-theme-4-' . esc_attr( $card['key'] . '-' . $form_id ) . '">';
                if ( ! empty( $card['decor'] ) ) {
                    echo '<span class="gstm-theme-4-card-quote" aria-hidden="true">&ldquo;</span>';
                }
                echo '<' . $dv . ' class="gstm-theme-4-card-head">';
                echo '<span class="gstm-theme-4-card-icon" aria-hidden="true"><i class="' . esc_attr( $card['icon'] ) . '"></i></span>';
                echo '<' . $dv . ' class="gstm-theme-4-card-titles">';
                echo '<h3 class="gstm-theme-4-card-title">' . esc_html( $card['title'] ) . '</h3>';
                echo '<p class="gstm-theme-4-card-subtitle">' . esc_html( $card['subtitle'] ) . '</p>';
                echo '</' . $dv . '></' . $dv . '>';
                echo '<' . $dv . ' class="gstm-theme-4-card-body">';
                foreach ( $visible_fields as $field ) {
                    if ( ! empty( $field_html[ $field ] ) ) {
                        echo $field_html[ $field ]; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                    }
                }
                echo '</' . $dv . '></' . $dv . '>';
            }
            echo '</' . $dv . '>';

            $ungrouped_fields = array_diff( $field_order, $grouped_fields );
            $visible_ungrouped = gstm_get_visible_group_fields( array_values( $ungrouped_fields ), $field_order, $form_id );
            if ( ! empty( $visible_ungrouped ) ) {
                echo '<' . $dv . ' class="gstm-theme-4-card gstm-theme-4-card--ungrouped">';
                echo '<' . $dv . ' class="gstm-theme-4-card-body">';
                foreach ( $visible_ungrouped as $field ) {
                    if ( ! empty( $field_html[ $field ] ) ) {
                        echo $field_html[ $field ]; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
                    }
                }
                echo '</' . $dv . '></' . $dv . '>';
            }
            ?>

            <div class="gstm-theme-4-bottom">
                <div class="gstm-theme-4-card gstm-theme-4-card--confirm">
                    <div class="gstm-theme-4-card-head">
                        <span class="gstm-theme-4-card-icon gstm-theme-4-card-icon--shield" aria-hidden="true"><i class="fas fa-shield-alt"></i></span>
                        <div class="gstm-theme-4-card-titles">
                            <h3 class="gstm-theme-4-card-title"><?php esc_html_e( 'Almost there!', 'gs-testimonial' ); ?></h3>
                            <p class="gstm-theme-4-card-subtitle"><?php esc_html_e( 'Please confirm to publish your testimonial.', 'gs-testimonial' ); ?></p>
                        </div>
                    </div>
                    <div class="gstm-theme-4-card-body gstm-theme-4-card-body--confirm">
                        <?php include GSTM_PLUGIN_DIR . 'includes/form-submission/templates/partials/form-consent.php'; ?>
                    </div>
                </div>

                <?php
                echo '<' . $dv . ' class="gsp-form-submit gstm-theme-4-footer">';
                echo '<' . $dv . ' class="gsp-form-submit-empty"></' . $dv . '>';
                echo '<' . $dv . ' class="gsp-form-submit-content">';
                include GSTM_PLUGIN_DIR . 'includes/form-submission/templates/partials/form-submit-meta.php';
                ?>
                <input type="submit" class="gstm_submit" value="<?php echo esc_attr( $gs_submit_text ); ?>">
                </div>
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
