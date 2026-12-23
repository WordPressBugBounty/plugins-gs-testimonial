<?php

namespace GSTM;

defined( 'ABSPATH' ) || exit;

$post_id = get_the_ID();

$testi_title    = get_the_title();
$rating         = get_post_meta( $post_id, 'gs_t_rating', true );
$designatin     = get_post_meta( $post_id, 'gs_t_client_design', true );
$client_name    = get_post_meta( $post_id, 'gs_t_client_name', true );
$company        = get_post_meta( $post_id, 'gs_t_client_company', true );
$client_phone   = get_post_meta( $post_id, 'gs_t_client_phone', true );
$client_email   = get_post_meta( $post_id, 'gs_t_client_email_address', true );
$client_address = get_post_meta( $post_id, 'gs_t_client_location', true );
$client_website = get_post_meta( $post_id, 'gs_t_website_url', true );
$video_url      = get_post_meta( $post_id, 'gs_t_video_url', true );
$image_id       = get_post_meta( $post_id, 'rudr_img', true );
$image_size     = 'medium';

$single_shortcode_context = gstm_get_single_page_shortcode_context();
$shortcode_settings       = is_array( $single_shortcode_context ) ? ( $single_shortcode_context['settings'] ?? array() ) : array();
$icon_style_suffix        = gstm_resolve_social_icon_style_suffix( $shortcode_settings['social_icon_style'] ?? 'default' );

include Template_Loader::locate_template( 'partials/gs-testimonial-single-visibility.php' );

// The email needs a shortcode whose settings show it. A direct link, or one with an unknown
// shortcode, has none. Hidden on every device: leave it out of the page code too.
if ( ! $single_shortcode_context || gstm_is_hidden_everywhere( 'gstm_email', $single_visibility_settings ?? array() ) ) {
	$client_email = '';
}
