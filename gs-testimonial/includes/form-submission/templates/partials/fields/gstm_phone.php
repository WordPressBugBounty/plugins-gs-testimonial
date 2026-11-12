<?php
defined( 'ABSPATH' ) || exit;
$wrapper_class = 'gstm_phone gsp-form-input-wrapper gsp-col-' . esc_attr( $gstm_renderer->col( 'gstm_phone_col' ) ) . ' ' . esc_attr( $gstm_renderer->hidden_class( 'gstm_phone' ) );
$label_text    = $gstm_phone_label;
$checkbox_key  = 'gstm_phone_checkbox';
$before_text   = $gstm_phone_before;
$after_text    = $gstm_phone_after;
$input_name    = 'gstm_client_phone';
$input_id      = 'phone';
$placeholder   = $gstm_phone_placeholder;
$extra_input_attrs = '';
include __DIR__ . '/_layout-text.php';
