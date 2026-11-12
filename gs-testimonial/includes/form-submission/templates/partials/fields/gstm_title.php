<?php
defined( 'ABSPATH' ) || exit;
$wrapper_class = 'gstm_title gsp-form-input-wrapper gsp-col-' . esc_attr( $gstm_renderer->col( 'gstm_title_col' ) ) . ' ' . esc_attr( $gstm_renderer->hidden_class( 'gstm_title' ) );
$label_text    = $gstm_title_label;
$checkbox_key  = 'gstm_title_checkbox';
$before_text   = $gstm_title_before;
$after_text    = $gstm_title_after;
$placeholder   = $gstm_title_placeholder;
include __DIR__ . '/_layout-title.php';
