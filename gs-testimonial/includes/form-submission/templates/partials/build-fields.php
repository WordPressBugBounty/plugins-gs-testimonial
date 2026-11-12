<?php
/**
 * Build $field_html and $field_order from current template scope.
 *
 * Included from theme templates after extract( $form_data ).
 * Inherited variables are visible here, but get_defined_vars() does not include them.
 *
 * @package GSTMFORM
 */

namespace GSTMFORM;

defined( 'ABSPATH' ) || exit;

if ( ! function_exists( __NAMESPACE__ . '\\gstm_build_field_html' ) ) {
	require_once GSTM_PLUGIN_DIR . 'includes/form-submission/functions.php';
	require_once GSTM_PLUGIN_DIR . 'includes/form-submission/class-field-renderer.php';
}

$scope = allow_defauls();

$scope_keys = array_keys( $scope );
$scope_keys = array_merge(
	$scope_keys,
	array(
		'record_video',
		'gstm_field_layout',
		'gs_submit_text',
		'btn_label',
		'popup_btn',
		'gstm_video_review',
		'gstm_form_theme',
		'display_mode',
		'preview_class',
	)
);

foreach ( $scope_keys as $key ) {
	if ( isset( $$key ) ) {
		$scope[ $key ] = $$key;
	}
}

if ( isset( $form_id ) ) {
	$scope['form_id'] = $form_id;
}

$gstm_field_bundle = gstm_build_field_html(
	array(
		'layout'  => isset( $gstm_field_layout ) ? $gstm_field_layout : 'stacked',
		'form_id' => isset( $form_id ) ? $form_id : 0,
	),
	$scope
);

$field_html  = $gstm_field_bundle['html'];
$field_order = $gstm_field_bundle['order'];
