<?php
defined( 'ABSPATH' ) || exit;
$wrapper_class = 'gstm_designation gsp-form-input-wrapper gsp-col-' . esc_attr( $gstm_renderer->col( 'gstm_designation_col' ) ) . ' ' . esc_attr( $gstm_renderer->hidden_class( 'gstm_designation' ) );
$label_text    = $gstm_designation_label;
$checkbox_key  = 'gstm_designation_checkbox';
$before_text   = $gstm_designation_before;
$after_text    = $gstm_designation_after;
$input_name    = 'gstm_client_design';
$input_id      = 'designation';
$placeholder   = $gstm_designation_placeholder;
$extra_input_attrs = '';
include __DIR__ . '/_layout-text.php';
