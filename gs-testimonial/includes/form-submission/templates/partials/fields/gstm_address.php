<?php
defined( 'ABSPATH' ) || exit;
$wrapper_class = 'gstm_address gsp-form-user-address gsp-form-input-wrapper gsp-col-' . esc_attr( $gstm_renderer->col( 'gstm_address_col' ) ) . ' ' . esc_attr( $gstm_renderer->hidden_class( 'gstm_address' ) );
$label_text    = $gstm_address_label;
$checkbox_key  = 'gstm_address_checkbox';
$before_text   = $gstm_address_before;
$after_text    = $gstm_address_after;
$input_name    = 'gstm_client_address';
$input_id      = 'address';
$placeholder   = $gstm_address_placeholder;
$extra_input_attrs = '';
include __DIR__ . '/_layout-text.php';
