<?php
defined( 'ABSPATH' ) || exit;
$wrapper_class = 'gstm_name gsp-form-user-name gsp-form-input-wrapper gsp-col-' . esc_attr( $gstm_renderer->col( 'gstm_name_col' ) ) . ' ' . esc_attr( $gstm_renderer->hidden_class( 'gstm_name' ) );
$label_text    = $gstm_reviewer_label;
$checkbox_key  = 'gstm_reviewer_checkbox';
$before_text   = $gstm_reviewer_before;
$after_text    = $gstm_reviewer_after;
$input_name    = 'gstm_client_name';
$input_id      = 'name';
$placeholder   = $gstm_reviewer_placeholder;
$extra_input_attrs = '';
include __DIR__ . '/_layout-text.php';
