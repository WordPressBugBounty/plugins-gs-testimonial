<?php namespace GSTMFORM; defined( 'ABSPATH' ) || exit; ?>

<div class="form-msg-container form-messages" data-tab="form-messages">

    <div class="gstm-panel-heading gstm-tab-hero gstm-messages-overview">
        <div>
            <span class="gstm-panel-kicker"><?php esc_html_e( 'Messages', 'gs-testimonial' ); ?></span>
            <h3><?php esc_html_e( 'Control labels, submission flow, and display behavior', 'gs-testimonial' ); ?></h3>
            <p><?php esc_html_e( 'Fine tune the helper notice, success/error messages, redirect behavior, popup mode, and submit button text.', 'gs-testimonial' ); ?></p>
        </div>
        <span class="gstm-tab-hero-icon dashicons dashicons-format-chat"></span>
    </div>

    <div class="gstm-settings-card gstm-card-general gstm-card-accent-purple">
        <div class="gstm-card-title-row">
            <div>
                <span class="gstm-card-kicker"><?php esc_html_e( 'Form Guidance', 'gs-testimonial' ); ?></span>
                <h4><?php esc_html_e( 'Notice and helper labels', 'gs-testimonial' ); ?></h4>
                <p><?php esc_html_e( 'Show a short instruction at the top of the frontend form and control character counter visibility.', 'gs-testimonial' ); ?></p>
            </div>
            <span class="dashicons dashicons-megaphone"></span>
        </div>

        <div class="switcher-wrapper gstm-setting-row gstm-toggle-row">
            <div class="req-notice gstm-msg-label">
                <b><?php esc_html_e( 'Required Notice', 'gs-testimonial' ); ?></b>
                <p><?php esc_html_e( 'Display a short required-fields note above the form.', 'gs-testimonial' ); ?></p>
            </div>

            <div class="gstm-switch">
                <input type="checkbox" name="toggle_switch" <?php checked( $toggle_switch, 'on' ); ?> id="toggle-switch">
                <label class="slider" for="toggle-switch"></label>
            </div>
        </div>

        <div class="input-label gstm-setting-row">
            <div class="notice-label gstm-msg-label"><b><label><?php esc_html_e( 'Notice Label', 'gs-testimonial' ); ?></label></b></div>
            <div><input type="text" name="notice_label" value="<?php echo esc_attr( $notice_label ?? '' ); ?>"></div>
        </div>

        <div class="input-label gstm-setting-row">
            <div class="notice-sub-label gstm-msg-label"><b><label><?php esc_html_e( 'Notice Sub Label', 'gs-testimonial' ); ?></label></b></div>
            <div><input type="text" name="notice_sub_label" value="<?php echo esc_attr( $notice_sub_label ?? '' ); ?>"></div>
        </div>

        <div class="switcher-wrapper gstm-setting-row gstm-toggle-row">
            <div class="req-notice gstm-msg-label">
                <b><?php esc_html_e( 'Character Counter', 'gs-testimonial' ); ?></b>
                <p><?php esc_html_e( 'Show live character counts for title and testimonial text.', 'gs-testimonial' ); ?></p>
            </div>
            <div class="gstm-switch">
                <input type="checkbox" name="gstm_char_counter" <?php checked( $gstm_char_counter ?? 'on', 'on' ); ?> id="char-counter-toggle">
                <label class="slider" for="char-counter-toggle"></label>
            </div>
        </div>
    </div>

    <div class="gstm-settings-card gstm-card-accent-teal">
        <div class="gstm-card-title-row">
            <div>
                <span class="gstm-card-kicker"><?php esc_html_e( 'Submission Flow', 'gs-testimonial' ); ?></span>
                <h4><?php esc_html_e( 'Success, error, and redirect settings', 'gs-testimonial' ); ?></h4>
                <p><?php esc_html_e( 'Choose how the form behaves after a visitor submits a testimonial.', 'gs-testimonial' ); ?></p>
            </div>
            <span class="dashicons dashicons-randomize"></span>
        </div>

        <div class="switcher-wrapper gstm-setting-row gstm-toggle-row">
            <div class="req-notice gstm-msg-label">
                <b><?php esc_html_e( 'Ajax Submission', 'gs-testimonial' ); ?></b>
                <p><?php esc_html_e( 'Submit the form without reloading the page.', 'gs-testimonial' ); ?></p>
            </div>
            <div class="gstm-switch">
                <input type="checkbox" name="ajax_toggle" value="on" <?php checked( ! isset( $ajax_toggle ) || 'off' !== $ajax_toggle ); ?> id="ajax-toggle">
                <label class="slider" for="ajax-toggle"></label>
            </div>
        </div>

        <div class="gstm-redirect gstm-setting-row">
            <div class="label gstm-msg-label"><b><?php esc_html_e( 'Redirect', 'gs-testimonial' ); ?></b></div>
            <select name="redirect_option" class="redirect_option">
                <option value="same-page" <?php selected( $redirect_option, 'same-page' ); ?>><?php esc_html_e( 'Same Page', 'gs-testimonial' ); ?></option>
                <option value="new-page" <?php selected( $redirect_option, 'new-page' ); ?>><?php esc_html_e( 'New Page', 'gs-testimonial' ); ?></option>
                <option value="custom-url" <?php selected( $redirect_option, 'custom-url' ); ?>><?php esc_html_e( 'Custom URL', 'gs-testimonial' ); ?></option>
            </select>
        </div>

        <div class="gstm-pages gstm-setting-row">
            <div class="gstm-msg-label"><b><label for=""><?php esc_html_e( 'Select Page', 'gs-testimonial' ); ?></label></b></div>
            <select name="gstm_pages">
                <option value=""><?php esc_html_e( 'Select Page', 'gs-testimonial' ); ?></option>
                <?php
                $pages = get_pages();
                foreach ( $pages as $page ) {
                    echo '<option value="' . esc_attr($page->ID) . '" ' . selected( $gstm_pages, $page->ID, false ) . '>' . esc_attr($page->post_title) . '</option>';
                }
                ?>
            </select>
        </div>

        <div class="gstm-redirect-url gstm-setting-row">
            <div class="gstm-msg-label"><b><label for=""><?php esc_html_e( 'Custom URL', 'gs-testimonial' ); ?></label></b></div>
            <div><input type="text" name="gstm_custom_url" value="<?php echo esc_attr( $gstm_custom_url ?? '' ); ?>"></div>
        </div>

        <div class="success-message gstm-setting-row">
            <div class="sm-label gstm-msg-label"><b><label><?php esc_html_e( 'Success Message', 'gs-testimonial' ); ?></label></b></div>
            <div><input type="text" name="sm_label" value="<?php echo esc_attr( $sm_label ?? '' ); ?>"></div>
        </div>
        
        <div class="gstm-error-message gstm-setting-row">
            <div class="em-label gstm-msg-label"><b><label><?php esc_html_e( 'Error Message', 'gs-testimonial' ); ?></label></b></div>
            <div><input type="text" name="em_label" value="<?php echo esc_attr( $em_label ?? '' ); ?>"></div>
        </div>

        <div class="gstm-error-message gstm-setting-row">
            <div class="em-label gstm-msg-label"><b><label><?php esc_html_e( 'Submit Button Text', 'gs-testimonial' ); ?></label></b></div>
            <div><input type="text" name="gs_submit_text" value="<?php echo esc_attr( $gs_submit_text ?? '' ); ?>"></div>
        </div>
    </div>

    <div class="gstm-settings-card gstm-card-accent-orange">
        <div class="gstm-card-title-row">
            <div>
                <span class="gstm-card-kicker"><?php esc_html_e( 'Display Options', 'gs-testimonial' ); ?></span>
                <h4><?php esc_html_e( 'Message placement and popup button', 'gs-testimonial' ); ?></h4>
                <p><?php esc_html_e( 'Control where messages appear and how popup mode is triggered.', 'gs-testimonial' ); ?></p>
            </div>
            <span class="dashicons dashicons-layout"></span>
        </div>

        <div class="form-submission gstm-setting-row">
            <div class="gstm-msg-label"><b><label for=""><?php esc_html_e( 'Message Position', 'gs-testimonial' ); ?></label></b></div>
            <div class="tabs">
                <label class="tab">
                    <input type="radio" name="tab_input" class="tab-input" <?php checked( $tab_input, 'gstm_top' ); ?> value="gstm_top">
                    <div class="tab-box"><b><?php esc_html_e( 'Top', 'gs-testimonial' ); ?></b></div>
                </label>

                <label class="tab">
                    <input type="radio" name="tab_input" class="tab-input" <?php checked( $tab_input, 'gstm_bottom' ); ?> value="gstm_bottom">
                    <div class="tab-box"><b><?php esc_html_e( 'Bottom', 'gs-testimonial' ); ?></b></div>
                </label>
            </div>
        </div>

        <div class="display-mode gstm-setting-row">
            <div class="gstm-msg-label"><b><label for=""><?php esc_html_e( 'Display Mode', 'gs-testimonial' ); ?></label></b></div>
            <div class="tabs">
                <label class="tab">
                    <input type="radio" name="display_mode" class="gstm-display" <?php checked( $display_mode, 'on_page' ); ?> value="on_page">
                    <div class="tab-box"><b><?php esc_html_e( 'On Page', 'gs-testimonial' ); ?></b></div>
                </label>

                <label class="tab">
                    <input type="radio" name="display_mode" class="gstm-display" <?php checked( $display_mode, 'popup' ); ?> value="popup">
                    <div class="tab-box"><b><?php esc_html_e( 'Popup', 'gs-testimonial' ); ?></b></div>
                </label>
            </div>
        </div>

        <div class="popup-btn gstm-setting-row">
            <div class="gstm-msg-label"><b><label for=""><?php esc_html_e( 'Button Style', 'gs-testimonial' ); ?></label></b></div>
            <div class="tabs">
                <label class="tab">
                    <input type="radio" name="popup_btn" class="gstm-display" <?php checked( $popup_btn, 'gstm_btn' ); ?> value="gstm_btn">
                    <div class="tab-box"><b><?php esc_html_e( 'Button', 'gs-testimonial' ); ?></b></div>
                </label>

                <label class="tab">
                    <input type="radio" name="popup_btn" class="gstm-display" <?php checked( $popup_btn, 'gstm_text_link' ); ?> value="gstm_text_link">
                    <div class="tab-box"><b><?php esc_html_e( 'Text Link', 'gs-testimonial' ); ?></b></div>
                </label>
            </div>
        </div>

        <div class="gstm-btn-label gstm-setting-row">
            <div class="btn-label gstm-msg-label"><b><label><?php esc_html_e( 'Button Label', 'gs-testimonial' ); ?></label></b></div>
            <div><input type="text" name="btn_label" value="<?php echo esc_attr( $btn_label ?? '' ); ?>"></div>
        </div>
    </div>

</div>
