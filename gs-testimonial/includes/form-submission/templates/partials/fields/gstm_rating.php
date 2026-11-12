<?php
defined( 'ABSPATH' ) || exit;
$wrapper_class = 'gstm_rating gsp-form-input-wrapper gsp-col-' . esc_attr( $gstm_renderer->col( 'gstm_rating_col' ) ) . ' ' . esc_attr( $gstm_renderer->hidden_class( 'gstm_rating' ) );
$label_text    = $gstm_rating_label;
$checkbox_key  = 'gstm_rating_checkbox';
$before_text   = $gstm_rating_before;
$after_text    = $gstm_rating_after;
include __DIR__ . '/_layout-rating.php';
