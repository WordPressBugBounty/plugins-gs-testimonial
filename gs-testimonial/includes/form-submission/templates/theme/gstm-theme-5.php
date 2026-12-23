<?php

namespace GSTMFORM;

defined( 'ABSPATH' ) || exit;

?>

<div id="gstm_popup_form_<?php echo esc_attr( $form_id ); ?>" class="gsp-form-wrapper-div<?php echo esc_attr( gstm_form_look_class( $gstm_form_look ?? '' ) ); ?> <?php echo esc_attr( $preview_class ?? '' ); ?><?php echo ( isset( $display_mode ) && 'popup' === $display_mode ) ? ' mfp-hide' : ''; ?>">

    <div data-settings="<?php echo esc_attr( json_encode( $form_settings ?? array() ) ); ?>" class="gstm_form_<?php echo esc_attr( $form_id ); ?> gstm-form-wrapper gsp-form-style-05">

        <form id="gstm_form_<?php echo esc_attr( $form_id ); ?>" class="gstm-theme-5-multistep" action="" method="post" data-current-step="1">

            <?php include GSTM_PLUGIN_DIR . 'includes/form-submission/templates/partials/form-header-notice.php'; ?>

            <?php
            $gstm_field_layout = 'aligned';
            include GSTM_PLUGIN_DIR . 'includes/form-submission/templates/partials/build-fields.php';

            $theme5_field_status = array(
                'gstm_title'           => $gstm_title ?? '',
                'gstm_content'         => $gstm_content ?? '',
                'gstm_rating'          => $gstm_rating ?? '',
                'gstm_name'            => $gstm_name ?? '',
                'gstm_email'           => $gstm_email ?? '',
                'gstm_address'         => $gstm_address ?? '',
                'gstm_phone'           => $gstm_phone ?? '',
                'gstm_designation'     => $gstm_designation ?? '',
                'gstm_image'           => $gstm_image ?? '',
                'gstm_company_name'    => $gstm_company_name ?? '',
                'gstm_company_logo'    => $gstm_company_logo ?? '',
                'gstm_company_url'     => $gstm_company_url ?? '',
                'gstm_video_url'       => $gstm_video_url ?? '',
                'gstm_social_profiles' => $gstm_social_profiles ?? '',
                'gstm_categories'      => $gstm_categories ?? '',
            );

            $theme5_step_map = array(
                array(
                    'key'      => 'review',
                    'icon'     => '“',
                    'title'    => esc_html__( 'Review Details', 'gs-testimonial' ),
                    'subtitle' => esc_html__( 'Share the story, title, and rating.', 'gs-testimonial' ),
                    'fields'   => array( 'gstm_title', 'gstm_content', 'gstm_rating' ),
                ),
                array(
                    'key'      => 'reviewer',
                    'icon'     => '👤',
                    'title'    => esc_html__( 'Reviewer Info', 'gs-testimonial' ),
                    'subtitle' => esc_html__( 'Add personal and contact details.', 'gs-testimonial' ),
                    'fields'   => array( 'gstm_name', 'gstm_email', 'gstm_address', 'gstm_phone', 'gstm_designation', 'gstm_image' ),
                ),
                array(
                    'key'      => 'company',
                    'icon'     => '▣',
                    'title'    => esc_html__( 'Company & Media', 'gs-testimonial' ),
                    'subtitle' => esc_html__( 'Add brand, video, and social details.', 'gs-testimonial' ),
                    'fields'   => array( 'gstm_company_name', 'gstm_company_url', 'gstm_company_logo', 'gstm_video_url', 'gstm_social_profiles' ),
                ),
            );

            $theme5_steps = array();
            foreach ( $theme5_step_map as $step ) {
                $enabled_fields = array();
                foreach ( $step['fields'] as $field ) {
                    if ( isset( $field_html[ $field ] ) && 'on' === ( $theme5_field_status[ $field ] ?? '' ) ) {
                        $enabled_fields[] = $field;
                    }
                }
                if ( ! empty( $enabled_fields ) ) {
                    $step['fields']  = $enabled_fields;
                    $theme5_steps[] = $step;
                }
            }

            $finish_fields = array();
            if ( isset( $field_html['gstm_categories'] ) && 'on' === ( $theme5_field_status['gstm_categories'] ?? '' ) ) {
                $finish_fields[] = 'gstm_categories';
            }

            $theme5_steps[] = array(
                'key'      => 'finish',
                'icon'     => '✓',
                'title'    => esc_html__( 'Review & Submit', 'gs-testimonial' ),
                'subtitle' => esc_html__( 'Choose a category, agree, and submit.', 'gs-testimonial' ),
                'fields'   => $finish_fields,
            );

            $theme5_total_steps = count( $theme5_steps );
            ?>

            <div class="gstm-theme-5-shell" data-total-steps="<?php echo esc_attr( $theme5_total_steps ); ?>">
                <div class="gstm-theme-5-stepper-wrap">
                    <div class="gstm-theme-5-progress" aria-label="<?php esc_attr_e( 'Form steps', 'gs-testimonial' ); ?>">
                        <?php foreach ( $theme5_steps as $index => $step ) :
                            $step_number = $index + 1;
                            ?>
                            <button type="button" class="gstm-theme-5-progress-item <?php echo 1 === $step_number ? 'is-active' : ''; ?>" data-step-target="<?php echo esc_attr( $step_number ); ?>" data-step-title="<?php echo esc_attr( $step['title'] ); ?>" aria-current="<?php echo 1 === $step_number ? 'step' : 'false'; ?>" aria-label="<?php echo esc_attr( sprintf( __( 'Go to step %1$d: %2$s', 'gs-testimonial' ), $step_number, $step['title'] ) ); ?>">
                                <span class="gstm-theme-5-progress-count" aria-hidden="true">
                                    <span class="gstm-theme-5-progress-number"><?php echo esc_html( $step_number ); ?></span>
                                    <span class="gstm-theme-5-progress-check">✓</span>
                                </span>
                                <span class="gstm-theme-5-progress-label"><?php echo esc_html( $step['title'] ); ?></span>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="gstm-theme-5-step-panels">
                    <?php foreach ( $theme5_steps as $index => $step ) :
                        $step_number = $index + 1;
                        $is_finish   = ( 'finish' === $step['key'] );
                        ?>
                        <section class="gstm-theme-5-step <?php echo 1 === $step_number ? 'is-active' : ''; ?>" data-step="<?php echo esc_attr( $step_number ); ?>" <?php echo 1 === $step_number ? '' : 'hidden'; ?>>
                            <div class="gstm-theme-5-step-head">
                                <span class="gstm-theme-5-step-icon"><?php echo esc_html( $step['icon'] ); ?></span>
                                <div>
                                    <span class="gstm-theme-5-step-kicker"><?php echo esc_html( sprintf( __( 'Step %1$d of %2$d', 'gs-testimonial' ), $step_number, $theme5_total_steps ) ); ?></span>
                                    <h3><?php echo esc_html( $step['title'] ); ?></h3>
                                    <p><?php echo esc_html( $step['subtitle'] ); ?></p>
                                </div>
                            </div>
                            <div class="gstm-theme-5-step-body">
                                <?php if ( ! $is_finish ) : ?>
                                    <?php foreach ( $step['fields'] as $field ) : ?>
                                        <?php echo $field_html[ $field ]; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                                    <?php endforeach; ?>
                                <?php else : ?>
                                    <div class="gstm-theme-5-submit-card">
                                        <div class="gstm-theme-5-submit-copy">
                                            <span><?php esc_html_e( 'Almost done', 'gs-testimonial' ); ?></span>
                                            <h3><?php esc_html_e( 'Review your details and submit the testimonial.', 'gs-testimonial' ); ?></h3>
                                            <p><?php esc_html_e( 'You can go back to edit any previous step before submitting.', 'gs-testimonial' ); ?></p>
                                        </div>
                                        <?php foreach ( $step['fields'] as $field ) : ?>
                                            <?php echo $field_html[ $field ]; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
                                        <?php endforeach; ?>
                                        <?php
                                        include GSTM_PLUGIN_DIR . 'includes/form-submission/templates/partials/form-consent.php';
                                        include GSTM_PLUGIN_DIR . 'includes/form-submission/templates/partials/form-submit-meta.php';
                                        ?>
                                        <input type="submit" class="gstm_submit" value="<?php echo esc_attr( $gs_submit_text ); ?>">
                                    </div>
                                <?php endif; ?>
                            </div>
                        </section>
                    <?php endforeach; ?>
                </div>

                <div class="gstm-theme-5-nav">
                    <button type="button" class="gstm-theme-5-prev" disabled><?php esc_html_e( 'Back', 'gs-testimonial' ); ?></button>
                    <span class="gstm-theme-5-nav-status"><?php echo esc_html( sprintf( __( 'Step %1$d of %2$d', 'gs-testimonial' ), 1, $theme5_total_steps ) ); ?></span>
                    <button type="button" class="gstm-theme-5-next"><?php esc_html_e( 'Next Step', 'gs-testimonial' ); ?></button>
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
