<?php
namespace GSTM;

defined( 'ABSPATH' ) || exit;

$popup_visibility_orders = $popup_visibility_orders ?? [];

$get_visibility_class = function( $key ) use ( $popup_visibility_orders ) {

	if ( empty( $popup_visibility_orders[ $key ] ) ) {
		return '';
	}

	$map = $popup_visibility_orders[ $key ];

	$classes = [];

	$classes[] = ! empty( $map['desktop'] ) ? 'gstm-show-desktop' : 'gstm-hide-desktop';
	$classes[] = ! empty( $map['tablet'] ) ? 'gstm-show-tablet' : 'gstm-hide-tablet';
	$classes[] = ! empty( $map['mobile_landscape'] ) ? 'gstm-show-mobile-landscape' : 'gstm-hide-mobile-landscape';
	$classes[] = ! empty( $map['mobile'] ) ? 'gstm-show-mobile' : 'gstm-hide-mobile';

	return implode( ' ', $classes );
};

$social_links = (array) get_post_meta( get_the_ID(), 'gs_t_social_profiles', true );
$social_links = gstm_filter_social_links( $social_links );

if ( empty( $social_links ) ) {
	return;
}

$shortcode_settings   = $shortcode_settings ?? array();
$icon_style_suffix    = gstm_resolve_social_icon_style_suffix( $shortcode_settings['social_icon_style'] ?? 'default' );
$social_wrapper_class = 'gs-tai-socials-icon';

if ( '' !== $icon_style_suffix ) {
	$social_wrapper_class .= ' gstm-icon-style-' . $icon_style_suffix;
}
?>

<ul class="<?php echo esc_attr( $social_wrapper_class ); ?>">

	<?php foreach ( $social_links as $icon => $url ) :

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
