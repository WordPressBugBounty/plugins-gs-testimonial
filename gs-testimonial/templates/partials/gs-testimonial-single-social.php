<?php

namespace GSTM;

defined( 'ABSPATH' ) || exit;

$social_links = (array) get_post_meta( get_the_ID(), 'gs_t_social_profiles', true );
$social_links = gstm_filter_social_links( $social_links );

$get_single_visibility_class = $get_single_visibility_class ?? function () {
	return '';
};

$get_single_field_order_attr = $get_single_field_order_attr ?? function () {
	return 'order: 999';
};

if ( empty( $social_links ) ) {
	return;
}

$social_wrapper_class = 'gs-tai-socials-icon gstm-single-socials';

if ( '' !== $icon_style_suffix ) {
	$social_wrapper_class .= ' gstm-icon-style-' . $icon_style_suffix;
}
?>

<ul class="<?php echo esc_attr( $social_wrapper_class . ' ' . $get_single_visibility_class( 'gstm_social_icons' ) ); ?>" style="<?php echo esc_attr( $get_single_field_order_attr( 'gstm_social_icons' ) ); ?>">
	<?php foreach ( $social_links as $icon => $url ) : ?>
		<?php
		$linkclass = str_replace( array( 'fa-', 'fab', 'fas', 'far' ), '', $icon );
		$linkclass = trim( $linkclass );

		if ( str_contains( $icon, 'envelope' ) ) {
			$url = ! empty( $url ) ? 'mailto:' . $url : '#';
		} else {
			$url = ! empty( $url ) ? $url : '#';
		}
		?>
		<li>
			<?php echo gstm_render_social_icon_anchor( $linkclass, $url, $icon, $icon_style_suffix ); ?>
		</li>
	<?php endforeach; ?>
</ul>
