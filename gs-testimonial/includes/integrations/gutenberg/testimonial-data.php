<?php
namespace GSTM;

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Testimonials for the block editor: the picker of the Single Testimonial block and the
 * live cards of the card builder. The post type itself is not in the REST API.
 */
class Testimonial_Data {

	const MAX_RESULTS = 30;

	/**
	 * One testimonial as plain values.
	 */
	public static function get( $post, $photo_size = 'medium' ) {

		$rating = (float) str_replace( ',', '.', (string) get_post_meta( $post->ID, 'gs_t_rating', true ) );
		$logo   = absint( get_post_meta( $post->ID, 'rudr_img', true ) );

		return [
			'id'          => $post->ID,
			'title'       => html_entity_decode( get_the_title( $post ), ENT_QUOTES, 'UTF-8' ),
			'name'        => (string) get_post_meta( $post->ID, 'gs_t_client_name', true ),
			'designation' => (string) get_post_meta( $post->ID, 'gs_t_client_design', true ),
			'company'     => (string) get_post_meta( $post->ID, 'gs_t_client_company', true ),
			'photo'       => (string) get_the_post_thumbnail_url( $post, $photo_size ),
			'logo'        => $logo ? (string) wp_get_attachment_image_url( $logo, 'medium' ) : '',
			'text'        => trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( strip_shortcodes( $post->post_content ), true ) ) ),
			'rating'      => max( 0, min( 5, $rating ) ),
			'date'        => get_the_date( '', $post ),
		];
	}

	public static function register_route() {

		register_rest_route( 'gstm/v1', '/testimonials', [
			'methods'             => \WP_REST_Server::READABLE,
			'permission_callback' => static function () {
				return current_user_can( 'edit_posts' );
			},
			'callback'            => [ __CLASS__, 'respond' ],
			'args'                => [
				'search'   => [ 'type' => 'string', 'default' => '', 'sanitize_callback' => 'sanitize_text_field' ],
				'include'  => [ 'type' => 'integer', 'default' => 0, 'sanitize_callback' => 'absint' ],
				// Settings of a block, to get the testimonials that block shows.
				'settings' => [ 'type' => 'object', 'additionalProperties' => true ],
			],
		] );
	}

	public static function respond( \WP_REST_Request $request ) {

		if ( null !== $request['settings'] ) {
			$settings = plugin()->shortcode->get_block_settings( Block_Settings::sanitize( $request['settings'] ) );

			$settings['count'] = $settings['count'] > 0 ? min( self::MAX_RESULTS, $settings['count'] ) : self::MAX_RESULTS;

			$posts = plugin()->shortcode->run_query( $settings )->posts;
		} else {
			$posts = self::search( $request['search'], $request['include'] );
		}

		return rest_ensure_response( array_map( [ __CLASS__, 'get' ], array_values( $posts ) ) );
	}

	/** Newest first; a search looks at the title, the text and the reviewer's name. */
	private static function search( $search, $include ) {

		$args = [
			'post_type'      => 'gs_testimonial',
			'post_status'    => 'publish',
			'posts_per_page' => self::MAX_RESULTS,
			'no_found_rows'  => true,
		];

		if ( '' === $search ) {
			$posts = get_posts( $args );
		} else {
			$posts = array_merge(
				get_posts( $args + [ 'meta_query' => [ [ 'key' => 'gs_t_client_name', 'value' => $search, 'compare' => 'LIKE' ] ] ] ),
				get_posts( $args + [ 's' => $search ] )
			);
		}

		$include = $include ? get_post( $include ) : null;
		if ( $include && 'gs_testimonial' === $include->post_type && 'publish' === $include->post_status ) {
			array_unshift( $posts, $include );
		}

		$unique = [];
		foreach ( $posts as $post ) {
			$unique[ $post->ID ] = $post;
		}

		return $unique;
	}
}
