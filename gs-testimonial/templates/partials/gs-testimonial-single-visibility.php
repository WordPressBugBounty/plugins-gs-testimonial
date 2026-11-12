<?php



namespace GSTM;



defined( 'ABSPATH' ) || exit;



$single_visibility_settings = gstm_get_single_page_visibility_settings();



$single_field_positions = array();

foreach ( array_keys( $single_visibility_settings ) as $index => $field_key ) {

	$single_field_positions[ $field_key ] = $index;

}



$get_single_visibility_class = function ( $key ) use ( $single_visibility_settings ) {

	return gstm_get_visibility_class( $key, $single_visibility_settings );

};



$get_single_field_order_attr = function ( $key ) use ( $single_field_positions ) {

	$order = isset( $single_field_positions[ $key ] ) ? (int) $single_field_positions[ $key ] : 999;

	return 'order: ' . $order;

};



$get_single_group_order_attr = function ( $keys ) use ( $single_field_positions ) {

	$order = 999;

	foreach ( (array) $keys as $key ) {

		if ( isset( $single_field_positions[ $key ] ) ) {

			$order = min( $order, (int) $single_field_positions[ $key ] );

		}

	}

	return 'order: ' . $order;

};

