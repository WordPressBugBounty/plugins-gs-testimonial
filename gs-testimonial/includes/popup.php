<?php
/**
 * Testimonial popups, loaded on demand.
 *
 * A card's popup used to be printed inline with every card (about 5 KB each), so a page with
 * many shortcodes carried hundreds of KB of hidden markup. Now the page only prints the
 * "Read more" link; the popup is fetched from a REST route when the link is hovered, focused
 * or clicked, and is rendered by the same templates as before.
 *
 * Builder previews and page-builder editors still print popups inline.
 */

namespace GSTM;

defined( 'ABSPATH' ) || exit;

const POPUP_ROUTE_NAMESPACE = 'gstm/v1';
const POPUP_ROUTE           = '/popup';

/**
 * Whether a shortcode's popups should be fetched on demand instead of printed inline.
 *
 * @param array $shortcode_settings Validated shortcode settings.
 * @param bool  $is_preview         Builder preview (unsaved settings that the route cannot read).
 */
function gstm_popup_on_demand( $shortcode_settings, $is_preview = false ) {

	$on_demand = ! $is_preview
		&& empty( $shortcode_settings['is_preview'] )
		&& ! plugin()->shortcode->should_custom_script_render()
		&& ! wp_doing_ajax()
		&& ! ( defined( 'REST_REQUEST' ) && REST_REQUEST );

	/**
	 * Filter: print popups inline (false) or load them on demand (true).
	 */
	return (bool) apply_filters( 'gstm_popup_on_demand', $on_demand, $shortcode_settings );
}

/**
 * Photo size where the photo is big: Video Reel and Spotlight cards, popup styles 1 to 3. They
 * show it at 200 to 440 pixels, so the default small thumbnail would look blurry there.
 */
function gstm_big_photo_size( $size ) {
	return in_array( $size, [ '', 'thumbnail', 'medium' ], true ) ? 'large' : $size;
}

/**
 * Photo size for the round photo in the default popup. The thumbnail size is cut square from the
 * middle, which can take the top of the head off, so use the uncut medium size instead.
 */
function gstm_popup_photo_size( $size ) {
	return in_array( $size, [ '', 'thumbnail' ], true ) ? 'medium' : $size;
}

/**
 * Key that proves this testimonial is shown by this shortcode, so the route only serves
 * popups a page could have printed. It does not depend on the visitor, so cached pages work.
 */
function gstm_popup_key( $post_id, $shortcode_id ) {
	return substr( wp_hash( 'gstm_popup|' . absint( $post_id ) . '|' . $shortcode_id, 'nonce' ), 0, 16 );
}

/**
 * URL the front end fetches a popup from (the shortcode is part of it, the post is added by JS).
 */
function gstm_popup_url( $shortcode_id ) {
	return add_query_arg( 'shortcode', rawurlencode( $shortcode_id ), rest_url( POPUP_ROUTE_NAMESPACE . POPUP_ROUTE ) );
}

/**
 * Render one testimonial's popup with the same variables the card loop gives the templates.
 *
 * @param \WP_Post $post               The testimonial.
 * @param string   $shortcode_id       Shortcode id.
 * @param array    $shortcode_settings Validated shortcode settings.
 */
function gstm_render_popup( $post, $shortcode_id, $shortcode_settings ) {

	global $wp_query;

	$GLOBALS['post'] = $post; // phpcs:ignore WordPress.WP.GlobalVariablesOverride.Prohibited
	setup_postdata( $post );

	// The card loop makes in_the_loop() true; some content filters check it.
	$was_in_the_loop = $wp_query instanceof \WP_Query ? $wp_query->in_the_loop : null;
	if ( null !== $was_in_the_loop ) {
		$wp_query->in_the_loop = true;
	}

	// A REST request has no main query, and get_the_post_thumbnail() loops over its posts.
	$no_main_posts = null !== $was_in_the_loop && ! is_array( $wp_query->posts );
	if ( $no_main_posts ) {
		$wp_query->posts = [ $post ];
	}

	ob_start();

	( static function () use ( $shortcode_id, $shortcode_settings ) {

		extract( $shortcode_settings, EXTR_SKIP ); // phpcs:ignore WordPress.PHP.DontExtract -- same as the shortcode render.

		$is_popup_enabled     = true;
		$gstm_link_type       = 'popup';
		$gstm_popup_on_demand = false;

		$image_id       = get_post_meta( get_the_ID(), 'rudr_img', true );
		$rating         = get_post_meta( get_the_ID(), 'gs_t_rating', true );
		$testi_title    = get_the_title();
		$designatin     = get_post_meta( get_the_ID(), 'gs_t_client_design', true );
		$client_name    = get_post_meta( get_the_ID(), 'gs_t_client_name', true );
		$company        = get_post_meta( get_the_ID(), 'gs_t_client_company', true );
		$client_phone   = get_post_meta( get_the_ID(), 'gs_t_client_phone', true );
		$client_email   = gstm_popup_email( get_post_meta( get_the_ID(), 'gs_t_client_email_address', true ), $shortcode_settings );
		$client_address = get_post_meta( get_the_ID(), 'gs_t_client_location', true );
		$client_website = get_post_meta( get_the_ID(), 'gs_t_website_url', true );

		// Grid style 1 never set the date for its popup; keep that as it was.
		if ( 'grid_style1' !== ( $shortcode_settings['theme'] ?? '' ) ) {
			$testi_date = get_the_date( get_option( 'date_format' ) );
		}

		// Picks the Pro popup style when one is set, else the default popup.
		include Template_Loader::locate_template( 'partials/gs-popup-content.php' );
	} )();

	// Inline popups went through the page content filters; give curly quotes the same way.
	$html = wptexturize( ob_get_clean() );

	if ( null !== $was_in_the_loop ) {
		$wp_query->in_the_loop = $was_in_the_loop;
	}
	if ( $no_main_posts ) {
		$wp_query->posts = null;
	}
	wp_reset_postdata();

	return $html;
}

/**
 * REST: GET /wp-json/gstm/v1/popup?shortcode=<id>&post=<id>&key=<key>
 */
function gstm_register_popup_route() {

	register_rest_route( POPUP_ROUTE_NAMESPACE, POPUP_ROUTE, [
		'methods'             => \WP_REST_Server::READABLE,
		'permission_callback' => '__return_true',
		'callback'            => __NAMESPACE__ . '\\gstm_popup_route_response',
		'args'                => [
			'shortcode' => [ 'required' => true, 'type' => 'string', 'sanitize_callback' => 'sanitize_key' ],
			'post'      => [ 'required' => true, 'type' => 'integer', 'sanitize_callback' => 'absint' ],
			'key'       => [ 'required' => true, 'type' => 'string', 'sanitize_callback' => 'sanitize_key' ],
		],
	] );
}
add_action( 'rest_api_init', __NAMESPACE__ . '\\gstm_register_popup_route' );

function gstm_popup_route_response( \WP_REST_Request $request ) {

	$shortcode_id = (string) $request['shortcode'];
	$post_id      = (int) $request['post'];
	$not_found    = new \WP_Error( 'gstm_popup_not_found', __( 'Testimonial not found.', 'gs-testimonial' ), [ 'status' => 404 ] );

	// Preview keys (gstm_<random>) hold unsaved settings, so they are never served here.
	if ( '' === $shortcode_id || 0 === strpos( $shortcode_id, 'gstm_' ) || ! $post_id ) {
		return $not_found;
	}

	if ( ! hash_equals( gstm_popup_key( $post_id, $shortcode_id ), (string) $request['key'] ) ) {
		return $not_found;
	}

	$post = get_post( $post_id );
	if ( ! $post || 'gs_testimonial' !== $post->post_type || 'publish' !== $post->post_status || post_password_required( $post ) ) {
		return $not_found;
	}

	$shortcode = plugin()->builder->_get_shortcode( $shortcode_id );
	if ( empty( $shortcode ) ) {
		return $not_found;
	}

	$shortcode_settings = plugin()->builder->validate_shortcode_settings( plugin()->shortcode->get_shortcode_settings( $shortcode_id ) );

	// Only shortcodes that open popups serve them.
	if ( 'popup' !== gstm_get_link_type( $shortcode_settings ) ) {
		return $not_found;
	}

	$response = rest_ensure_response( [ 'html' => gstm_render_popup( $post, $shortcode_id, $shortcode_settings ) ] );

	// Same answer for every visitor until the testimonial or the shortcode changes.
	$response->header( 'Cache-Control', 'public, max-age=300' );

	return $response;
}
