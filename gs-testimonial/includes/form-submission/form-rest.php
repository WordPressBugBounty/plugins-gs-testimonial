<?php
namespace GSTMFORM;

defined( 'ABSPATH' ) || exit;

/**
 * Testimonial forms for the block editor, so a form can be changed right in
 * the Testimonial Form block: read, save, and a preview of unsaved changes.
 * Saving goes through the same checks as the form builder.
 *
 * @since 3.4.1
 */
class Form_Rest {

	const ROUTE = '/forms/(?P<id>\d+)';

	/** Never sent to the editor; the saved value is kept. */
	const PRIVATE_KEYS = array( 'gstm_recaptcha_secret_key' );

	public static function init() {
		add_action( 'rest_api_init', array( __CLASS__, 'register' ) );
	}

	public static function register() {
		$id = array( 'id' => array( 'type' => 'integer', 'sanitize_callback' => 'absint' ) );

		register_rest_route( 'gstm/v1', self::ROUTE, array(
			array(
				'methods'             => \WP_REST_Server::READABLE,
				'permission_callback' => array( __CLASS__, 'can_edit' ),
				'callback'            => array( __CLASS__, 'read' ),
				'args'                => $id + array( 'post' => array( 'type' => 'integer', 'default' => 0, 'sanitize_callback' => 'absint' ) ),
			),
			array(
				'methods'             => \WP_REST_Server::EDITABLE,
				'permission_callback' => array( __CLASS__, 'can_edit' ),
				'callback'            => array( __CLASS__, 'save' ),
				'args'                => $id + array(
					'title'    => array( 'type' => 'string' ),
					'settings' => array( 'type' => 'object', 'additionalProperties' => true ),
				),
			),
		) );

		register_rest_route( 'gstm/v1', self::ROUTE . '/preview', array(
			'methods'             => \WP_REST_Server::CREATABLE,
			'permission_callback' => array( __CLASS__, 'can_edit' ),
			'callback'            => array( __CLASS__, 'preview' ),
			'args'                => $id + array( 'settings' => array( 'type' => 'object', 'additionalProperties' => true ) ),
		) );
	}

	public static function can_edit( \WP_REST_Request $request ) {
		$id = absint( $request['id'] );
		return 'gs_testimonial_form' === get_post_type( $id )
			&& current_user_can( 'edit_post', $id )
			&& gstm_form_allowed( $id );
	}

	public static function read( \WP_REST_Request $request ) {
		return rest_ensure_response( self::record( absint( $request['id'] ), absint( $request['post'] ) ) );
	}

	public static function save( \WP_REST_Request $request ) {
		$id = absint( $request['id'] );

		if ( null !== $request['title'] ) {
			$title = sanitize_text_field( $request['title'] );
			if ( '' !== $title ) {
				wp_update_post( array( 'ID' => $id, 'post_title' => $title ) );
			}
		}

		if ( is_array( $request['settings'] ) ) {
			update_post_meta( $id, 'gstm_form_data', root()->form_shortcode->payload_to_save( $id, self::merge( $id, $request['settings'] ) ) );
		}

		return rest_ensure_response( self::record( $id ) );
	}

	public static function preview( \WP_REST_Request $request ) {
		$id   = absint( $request['id'] );
		$data = gstm_free_form_limits( root()->form_shortcode->payload_to_save( $id, self::merge( $id, (array) $request['settings'] ) ) );
		// Like the page itself: a form without a theme shows the default one.
		$data['gstm_form_theme'] = gstm_get_valid_form_theme( $data['gstm_form_theme'] ?? '' );
		$html = root()->form_shortcode->render_form_builder_preview_html( $id, $data );

		return rest_ensure_response( array( 'html' => '<div class="gstm-form-block">' . $html . '</div>' ) );
	}

	/**
	 * The saved settings with the editor's changes on top. Keys the form does not
	 * know are dropped, and the private ones always keep their saved value.
	 */
	private static function merge( $id, array $changes ) {
		$saved = get_post_meta( $id, 'gstm_form_data', true );
		$saved = wp_parse_args( is_array( $saved ) ? $saved : array(), allow_defauls() );

		foreach ( array_intersect_key( $changes, allow_defauls() ) as $key => $value ) {
			// A private value can be replaced, never read back: empty keeps the saved one.
			if ( ! in_array( $key, self::PRIVATE_KEYS, true ) || ( is_string( $value ) && '' !== trim( $value ) ) ) {
				$saved[ $key ] = $value;
			}
		}

		return $saved;
	}

	private static function record( $id, $current_post = 0 ) {
		$all      = get_form_settings( $id );
		$settings = array_diff_key( $all, array_flip( self::PRIVATE_KEYS ) );

		return array(
			'id'        => $id,
			'hasSecret' => '' !== (string) ( $all['gstm_recaptcha_secret_key'] ?? '' ),
			'fonts'     => array_keys( \GSTM\GSTM_SEC_Shortcode_Fonts::get_fonts() ),
			'title'    => html_entity_decode( get_the_title( $id ), ENT_QUOTES, 'UTF-8' ),
			'settings' => $settings,
			'usedOn'   => self::used_on( $id, $current_post ),
		);
	}

	/**
	 * Other pages and posts that show this form, by block or shortcode.
	 *
	 * @return array[] Up to 20, each with id and title.
	 */
	private static function used_on( $id, $exclude ) {
		global $wpdb;

		$rows = $wpdb->get_results( $wpdb->prepare(
			"SELECT ID, post_title, post_content FROM {$wpdb->posts}
			WHERE post_status IN ('publish','draft','pending','private','future')
			AND post_type NOT IN ('revision','gs_testimonial_form')
			AND ID <> %d
			AND ( post_content LIKE %s OR post_content LIKE %s )
			LIMIT 200",
			$exclude,
			'%' . $wpdb->esc_like( 'gstm/testimonial-form' ) . '%',
			'%' . $wpdb->esc_like( '[gstm_form' ) . '%'
		) );

		$found = array();
		foreach ( (array) $rows as $row ) {
			$block     = preg_match( '/wp:gstm\/testimonial-form\s+\{[^}]*"formId":' . $id . '\b/', $row->post_content );
			$shortcode = preg_match( '/\[gstm_form\s[^\]]*id=["\']?' . $id . '\b/', $row->post_content );
			if ( $block || $shortcode ) {
				$found[] = array(
					'id'    => (int) $row->ID,
					'title' => '' !== $row->post_title ? html_entity_decode( $row->post_title, ENT_QUOTES, 'UTF-8' ) : '#' . $row->ID,
				);
			}
			if ( count( $found ) >= 20 ) {
				break;
			}
		}

		return $found;
	}
}

Form_Rest::init();
