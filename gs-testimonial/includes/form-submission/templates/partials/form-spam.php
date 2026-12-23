<?php namespace GSTMFORM; defined( 'ABSPATH' ) || exit; ?>

<div class="form-spam" data-tab="form-spam">

    <div class="gstm-panel-heading gstm-tab-hero gstm-security-overview">
        <div>
            <span class="gstm-panel-kicker"><?php esc_html_e( 'Security', 'gs-testimonial' ); ?></span>
            <h3><?php esc_html_e( 'Protect the form from spam and unsafe uploads', 'gs-testimonial' ); ?></h3>
            <p><?php esc_html_e( 'Enable honeypot protection, Google reCAPTCHA v3, rate limiting, and upload restrictions from one place.', 'gs-testimonial' ); ?></p>
        </div>
        <span class="gstm-tab-hero-icon dashicons dashicons-shield-alt"></span>
    </div>
    
    <div class="gstm-settings-card gstm-card-accent-purple">
        <div class="gstm-card-title-row">
            <div>
                <span class="gstm-card-kicker"><?php esc_html_e( 'Anti-Spam Layer', 'gs-testimonial' ); ?></span>
                <h4><?php esc_html_e( 'Honeypot and reCAPTCHA', 'gs-testimonial' ); ?></h4>
                <p><?php esc_html_e( 'Use frictionless spam protection first, then add reCAPTCHA when you need stronger protection.', 'gs-testimonial' ); ?></p>
            </div>
            <span class="dashicons dashicons-hidden"></span>
        </div>

        <div class="gstm-status gstm-setting-row">
            <div class="gstm-status-label gstm-msg-label">
                <b><?php esc_html_e( 'Enable Honeypot Anti-Spam', 'gs-testimonial' ); ?></b>
                <p class="description"><?php esc_html_e( 'Adds an invisible field to trap spambots. Highly recommended.', 'gs-testimonial' ); ?></p>
            </div>
            <select name="gstm_enable_honeypot">
                <option value="on" <?php selected( $gstm_enable_honeypot, 'on' ); ?>><?php esc_html_e( 'Enable', 'gs-testimonial' ); ?></option>
                <option value="off" <?php selected( $gstm_enable_honeypot, 'off' ); ?>><?php esc_html_e( 'Disable', 'gs-testimonial' ); ?></option>
            </select>
        </div>

        <?php gstm_free_lock_start( __( 'Google reCAPTCHA is part of Pro. The hidden spam trap works in the free version.', 'gs-testimonial' ) ); ?>
        <div class="gstm-status gstm-setting-row">
            <div class="gstm-status-label gstm-msg-label">
                <b><?php esc_html_e( 'Enable Google reCAPTCHA v3', 'gs-testimonial' ); ?></b>
                <p class="description"><?php esc_html_e( 'Protects your form from spam without user friction.', 'gs-testimonial' ); ?></p>
            </div>
            <select name="gstm_enable_recaptcha">
                <option value="on" <?php selected( $gstm_enable_recaptcha, 'on' ); ?>><?php esc_html_e( 'Enable', 'gs-testimonial' ); ?></option>
                <option value="off" <?php selected( $gstm_enable_recaptcha, 'off' ); ?>><?php esc_html_e( 'Disable', 'gs-testimonial' ); ?></option>
            </select>
        </div>

        <div class="gsp-field-settings gstm-setting-row">
            <label class="gstm-msg-label"><b><?php esc_html_e( 'reCAPTCHA Site Key', 'gs-testimonial' ); ?></b></label>
            <input type="text" name="gstm_recaptcha_site_key" value="<?php echo esc_attr( $gstm_recaptcha_site_key ); ?>" placeholder="<?php esc_attr_e( 'Enter your Site Key', 'gs-testimonial' ); ?>">
        </div>

        <div class="gsp-field-settings gstm-setting-row">
            <label class="gstm-msg-label"><b><?php esc_html_e( 'reCAPTCHA Secret Key', 'gs-testimonial' ); ?></b></label>
            <div>
                <input type="text" name="gstm_recaptcha_secret_key" value="<?php echo esc_attr( $gstm_recaptcha_secret_key ); ?>" placeholder="<?php esc_attr_e( 'Enter your Secret Key', 'gs-testimonial' ); ?>">
                <p class="description gstm-help-text">
                    <?php printf( __( 'Get your reCAPTCHA v3 keys from the <a href="%s" target="_blank">Google reCAPTCHA Admin Console</a>.', 'gs-testimonial' ), 'https://www.google.com/recaptcha/admin/create' ); ?>
                </p>
            </div>
        </div>
        <?php gstm_free_lock_end(); ?>
    </div>

    <div class="gstm-settings-card gstm-card-accent-orange">
        <div class="gstm-card-title-row">
            <div>
                <span class="gstm-card-kicker"><?php esc_html_e( 'Rate Limiting', 'gs-testimonial' ); ?></span>
                <h4><?php esc_html_e( 'Prevent repeated submissions', 'gs-testimonial' ); ?></h4>
                <p><?php esc_html_e( 'Limit how many testimonials can be submitted from the same IP within a selected time window.', 'gs-testimonial' ); ?></p>
            </div>
            <span class="dashicons dashicons-clock"></span>
        </div>

        <div class="gstm-status gstm-setting-row">
            <div class="gstm-status-label gstm-msg-label">
                <b><?php esc_html_e( 'Enable Submission Rate Limiting', 'gs-testimonial' ); ?></b>
                <p class="description"><?php esc_html_e( 'Prevents abuse by limiting repeat submissions from the same IP.', 'gs-testimonial' ); ?></p>
            </div>
            <select name="gstm_enable_rate_limit">
                <option value="on" <?php selected( $gstm_enable_rate_limit, 'on' ); ?>><?php esc_html_e( 'Enable', 'gs-testimonial' ); ?></option>
                <option value="off" <?php selected( $gstm_enable_rate_limit, 'off' ); ?>><?php esc_html_e( 'Disable', 'gs-testimonial' ); ?></option>
            </select>
        </div>

        <div class="gstm-inline-grid">
            <div class="gsp-field-settings">
                <label>
                    <b><?php esc_html_e( 'Submission Limit', 'gs-testimonial' ); ?></b>
                    <input type="number" name="gstm_submission_limit" value="<?php echo esc_attr( $gstm_submission_limit ); ?>" min="1">
                    <p class="description"><?php esc_html_e( 'Max submissions allowed per IP.', 'gs-testimonial' ); ?></p>
                </label>
            </div>

            <div class="gsp-field-settings">
                <label>
                    <b><?php esc_html_e( 'Limit Duration (Minutes)', 'gs-testimonial' ); ?></b>
                    <input type="number" name="gstm_limit_duration" value="<?php echo esc_attr( $gstm_limit_duration ); ?>" min="1">
                    <p class="description"><?php esc_html_e( 'Time window for the limit.', 'gs-testimonial' ); ?></p>
                </label>
            </div>
        </div>
    </div>

    <div class="gstm-settings-card gstm-card-accent-teal">
        <div class="gstm-card-title-row">
            <div>
                <span class="gstm-card-kicker"><?php esc_html_e( 'Upload Rules', 'gs-testimonial' ); ?></span>
                <h4><?php esc_html_e( 'File upload security', 'gs-testimonial' ); ?></h4>
                <p><?php esc_html_e( 'Restrict the size and type of images uploaded through the form.', 'gs-testimonial' ); ?></p>
            </div>
            <span class="dashicons dashicons-upload"></span>
        </div>

        <div class="gstm-inline-grid">
            <div class="gsp-field-settings">
                <label>
                    <b><?php esc_html_e( 'Max File Size (MB)', 'gs-testimonial' ); ?></b>
                    <input type="number" name="gstm_max_file_size" value="<?php echo esc_attr( $gstm_max_file_size ); ?>" min="1" step="0.5">
                    <p class="description"><?php esc_html_e( 'Maximum allowed size per image.', 'gs-testimonial' ); ?></p>
                </label>
            </div>

            <div class="gsp-field-settings">
                <label>
                    <b><?php esc_html_e( 'Allowed Extensions', 'gs-testimonial' ); ?></b>
                    <input type="text" name="gstm_allowed_file_types" value="<?php echo esc_attr( $gstm_allowed_file_types ); ?>" placeholder="jpg,jpeg,png">
                    <p class="description"><?php esc_html_e( 'Comma-separated values, for example jpg, png, webp.', 'gs-testimonial' ); ?></p>
                </label>
            </div>
        </div>
    </div>

</div>
