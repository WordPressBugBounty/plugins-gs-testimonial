<?php
defined( 'ABSPATH' ) || exit;
$wrapper_class = 'gstm_content gsp-form-input-wrapper gsp-col-' . esc_attr( $gstm_renderer->col( 'gstm_content_col' ) ) . ' ' . esc_attr( $gstm_renderer->hidden_class( 'gstm_content' ) );
$label_text    = $gstm_content_label;
$checkbox_key  = 'gstm_content_checkbox';
$before_text   = $gstm_content_before;
$after_text    = $gstm_content_after;
$placeholder   = $gstm_content_placeholder;
include __DIR__ . '/_layout-content.php';
