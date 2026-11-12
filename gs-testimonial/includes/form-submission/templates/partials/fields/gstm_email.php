<?php
defined( 'ABSPATH' ) || exit;
$wrapper_class = 'gstm_email gsp-form-user-email gsp-form-input-wrapper gsp-col-' . esc_attr( $gstm_renderer->col( 'gstm_email_col' ) ) . ' ' . esc_attr( $gstm_renderer->hidden_class( 'gstm_email' ) );
$label_text    = $gstm_email_label;
$checkbox_key  = 'gstm_email_checkbox';
$before_text   = $gstm_email_before;
$after_text    = $gstm_email_after;
$input_name    = 'gstm_client_email_address';
$input_id      = 'email';
$placeholder   = $gstm_email_placeholder;
$extra_input_attrs = '';
include __DIR__ . '/_layout-text.php';
