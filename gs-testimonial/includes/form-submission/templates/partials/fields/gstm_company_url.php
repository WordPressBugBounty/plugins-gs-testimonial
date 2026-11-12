<?php
defined( 'ABSPATH' ) || exit;
$wrapper_class = 'gstm_company_url gsp-form-input-wrapper gsp-col-' . esc_attr( $gstm_renderer->col( 'gstm_company_url_col' ) ) . ' ' . esc_attr( $gstm_renderer->hidden_class( 'gstm_company_url' ) );
$label_text    = $gstm_company_url_label;
$checkbox_key  = 'gstm_company_url_checkbox';
$before_text   = $gstm_company_url_before;
$after_text    = $gstm_company_url_after;
$input_name    = 'gstm_company_url_info';
$input_id      = 'company_url';
$placeholder   = $gstm_company_url_placeholder;
$extra_input_attrs = '';
include __DIR__ . '/_layout-text.php';
