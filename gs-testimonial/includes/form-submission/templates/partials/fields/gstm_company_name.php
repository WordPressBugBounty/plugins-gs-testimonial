<?php
defined( 'ABSPATH' ) || exit;
$wrapper_class = 'gstm_company_name gsp-form-input-wrapper gsp-col-' . esc_attr( $gstm_renderer->col( 'gstm_company_name_col' ) ) . ' ' . esc_attr( $gstm_renderer->hidden_class( 'gstm_company_name' ) );
$label_text    = $gstm_company_label;
$checkbox_key  = 'gstm_company_checkbox';
$before_text   = $gstm_company_before;
$after_text    = $gstm_company_after;
$input_name    = 'gstm_client_company';
$input_id      = 'company_name';
$placeholder   = $gstm_company_placeholder;
$extra_input_attrs = '';
include __DIR__ . '/_layout-text.php';
