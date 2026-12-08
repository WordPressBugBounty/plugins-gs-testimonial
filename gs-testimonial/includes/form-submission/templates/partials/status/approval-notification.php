<?php defined( 'ABSPATH' ) || exit; ?>
<div class="approval-notification-container gstm-hide gstm-notification-template-panel">

    <div class="gstm-approval-notification gstm-setting-row gstm-toggle-row">
        <div class="gstm-admin-label gstm-msg-label">
            <b><?php esc_html_e( 'Approval Notification', 'gs-testimonial' ); ?></b>
            <p><?php esc_html_e( 'Send an email when the testimonial is approved.', 'gs-testimonial' ); ?></p>
        </div>
        <div class="gstm-switch">
            <input type="checkbox" name="approval_notification" <?php checked( $approval_notification, 'on' ); ?> id="approval_notification">
            <label class="slider" for="approval_notification"></label>
        </div>
    </div>

    <div class="approval-notification-to gstm-setting-row">
        <div class="gstm-admin-label gstm-msg-label"><b><label for="approval_notification_to"><?php esc_html_e( 'To', 'gs-testimonial' ); ?></label></b></div>
        <div class="gstm-text-field"><input type="text" name="approval_notification_to" id="approval_notification_to" value="<?php echo esc_attr($approval_notification_to); ?>"></div>        
    </div>

    <div class="approval-notification-from gstm-setting-row">
        <div class="gstm-msg-label"><b><label for="approval_notification_from"><?php esc_html_e( 'From', 'gs-testimonial' ); ?></label></b></div>
        <div class="gstm-text-field"><input type="text" name="approval_notification_from" id="approval_notification_from" value="<?php echo esc_attr($approval_notification_from); ?>"></div>        
    </div>

    <div class="approval-notification-subject gstm-setting-row">
        <div class="gstm-msg-label"><b><label for="approval_notification_subject"><?php esc_html_e( 'Subject', 'gs-testimonial' ); ?></label></b></div>
        <div class="gstm-text-field"><input type="text" name="approval_notification_subject" id="approval_notification_subject" value="<?php echo esc_attr($approval_notification_subject); ?>"></div>        
    </div>

    <div class="approval-notification-message gstm-setting-row gstm-editor-row">
        <div class="gstm-msg-label"><b><label for="gstm_approval_notification"><?php esc_html_e( 'Message Body', 'gs-testimonial' ); ?></label></b></div>
        <div class="gstm-text-field"><?php wp_editor( $gstm_approval_notification, 'gstm_approval_notification', [] ); ?></div>        
    </div>

</div>
