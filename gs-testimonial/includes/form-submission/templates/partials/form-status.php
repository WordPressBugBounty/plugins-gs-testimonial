<?php namespace GSTMFORM; defined( 'ABSPATH' ) || exit; ?>

<div class="form-status" data-tab="form-status">

    <div class="gstm-panel-heading gstm-tab-hero gstm-notifications-overview">
        <div>
            <span class="gstm-panel-kicker"><?php esc_html_e( 'Notifications', 'gs-testimonial' ); ?></span>
            <h3><?php esc_html_e( 'Manage testimonial status and email notifications', 'gs-testimonial' ); ?></h3>
            <p><?php esc_html_e( 'Choose the default status for new submissions and customize the emails sent to admins and reviewers.', 'gs-testimonial' ); ?></p>
        </div>
        <span class="gstm-tab-hero-icon dashicons dashicons-email-alt2"></span>
    </div>

    <?php gstm_free_lock_start( __( 'Email notifications and the default status are part of Pro. New testimonials wait for your review.', 'gs-testimonial' ) ); ?>

    <div class="gstm-settings-card gstm-card-accent-teal gstm-submission-status-card">
        <div class="gstm-card-title-row">
            <div>
                <span class="gstm-card-kicker"><?php esc_html_e( 'Submission Status', 'gs-testimonial' ); ?></span>
                <h4><?php esc_html_e( 'Default status for new testimonials', 'gs-testimonial' ); ?></h4>
                <p><?php esc_html_e( 'Pending review is recommended if you want to approve testimonials manually before publishing.', 'gs-testimonial' ); ?></p>
            </div>
            <span class="dashicons dashicons-yes-alt"></span>
        </div>

        <div class="gstm-status gstm-setting-row">
            <div class="gstm-status-label gstm-msg-label">
                <b><?php esc_html_e( 'Testimonial Status', 'gs-testimonial' ); ?></b>
            </div>

            <select name="gstm_status_options">
                <option value="pending" <?php selected( $gstm_status_options, 'pending' ); ?>><?php esc_html_e( 'Pending Review', 'gs-testimonial' ); ?></option>
                <option value="private" <?php selected( $gstm_status_options, 'private' ); ?>><?php esc_html_e( 'Private', 'gs-testimonial' ); ?></option>
                <option value="draft" <?php selected( $gstm_status_options, 'draft' ); ?>><?php esc_html_e( 'Draft', 'gs-testimonial' ); ?></option>
                <option value="publish" <?php selected( $gstm_status_options, 'publish' ); ?>><?php esc_html_e( 'Auto Publish', 'gs-testimonial' ); ?></option>
            </select>
        </div>
    </div>

    <div class="gstm-settings-card gstm-card-accent-purple gstm-notification-card">
        <div class="gstm-card-title-row">
            <div>
                <span class="gstm-card-kicker"><?php esc_html_e( 'Email Templates', 'gs-testimonial' ); ?></span>
                <h4><?php esc_html_e( 'Notification emails', 'gs-testimonial' ); ?></h4>
                <p><?php esc_html_e( 'Switch between admin, awaiting, and approval templates. Placeholders: {name}, {email}, {title}, {content}, {rating}, {site_name}, {site_url}. Use {email} in the To field to reach the reviewer.', 'gs-testimonial' ); ?></p>
            </div>
            <span class="dashicons dashicons-email"></span>
        </div>

        <div class="status-tabs gstm-modern-status-tabs">
            <div class="admin-notification"><span class="dashicons dashicons-email-alt"></span> <?php esc_html_e( 'Admin Notification', 'gs-testimonial' ); ?></div>
            <div class="awaiting-notification"><span class="dashicons dashicons-clock"></span> <?php esc_html_e( 'Awaiting Notification', 'gs-testimonial' ); ?></div>
            <div class="approval-notification"><span class="dashicons dashicons-yes"></span> <?php esc_html_e( 'Approval Notification', 'gs-testimonial' ); ?></div>
        </div>

        <?php
            $gstm_admin_notification    = $gstm_admin_notification ? $gstm_admin_notification : gstm_get_default_notification_body( 'admin' );
            $gstm_awaiting_notification = $gstm_awaiting_notification ? $gstm_awaiting_notification : gstm_get_default_notification_body( 'awaiting' );
            $gstm_approval_notification = $gstm_approval_notification ? $gstm_approval_notification : gstm_get_default_notification_body( 'approval' );
        ?>

        <div class="status-tab-contents gstm-notification-content">
            <?php include_once GSTM_PLUGIN_DIR . 'includes/form-submission/templates/partials/status/admin-notification.php'; ?>
            <?php include_once GSTM_PLUGIN_DIR . 'includes/form-submission/templates/partials/status/awaiting-notification.php'; ?>
            <?php include_once GSTM_PLUGIN_DIR . 'includes/form-submission/templates/partials/status/approval-notification.php'; ?>
        </div>
    </div>

<?php gstm_free_lock_end(); ?>

</div>
