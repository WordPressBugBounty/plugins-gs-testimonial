<?php
namespace GSTMFORM;

defined( 'ABSPATH' ) || exit;

/**
 * Central field HTML builder for all form themes.
 */
class Field_Renderer {

	const DEFAULT_ORDER = array(
		'gstm_title',
		'gstm_content',
		'gstm_name',
		'gstm_rating',
		'gstm_email',
		'gstm_address',
		'gstm_phone',
		'gstm_designation',
		'gstm_company_name',
		'gstm_company_logo',
		'gstm_company_url',
		'gstm_video_url',
		'gstm_social_profiles',
		'gstm_categories',
		'gstm_image',
	);

	/** @var array */
	private $scope;

	/** @var string stacked|aligned */
	private $layout;

	/** @var string|int */
	private $form_id;

	/** @var string Unique suffix for this rendered form, so element ids never repeat on a page. */
	private $uid;

	/** @var int Forms rendered so far in this request. */
	private static $instances = 0;

	/**
	 * @param array $config  layout, form_id.
	 * @param array $scope   Extracted form settings from theme template.
	 * @return array{html: array<string, string>, order: string[]}
	 */
	public static function build_from_scope( array $config, array $scope ) {
		$renderer = new self( $config, $scope );
		return $renderer->build();
	}

	/**
	 * @param array $config layout, form_id.
	 * @param array $scope  Variables from get_defined_vars() in theme.
	 */
	public function __construct( array $config, array $scope ) {
		$form_id = isset( $config['form_id'] ) ? absint( $config['form_id'] ) : 0;
		$base    = allow_defauls();

		if ( $form_id ) {
			$base = wp_parse_args( get_form_settings( $form_id ), $base );
		}

		$this->scope   = wp_parse_args( $scope, $base );
		$this->layout  = isset( $config['layout'] ) ? $config['layout'] : 'stacked';
		$this->form_id = $form_id ? $form_id : ( isset( $scope['form_id'] ) ? absint( $scope['form_id'] ) : 0 );

		// The same page can show several forms, or one form twice.
		++self::$instances;
		$this->uid = absint( $this->form_id ) . '-' . self::$instances;
	}

	/**
	 * Element id that is unique on the page for this form.
	 *
	 * @param string $base Field name, e.g. "title".
	 * @return string
	 */
	public function field_id( $base ) {
		return 'gstm-' . sanitize_key( $base ) . '-' . $this->uid;
	}

	/**
	 * @return array{html: array<string, string>, order: string[]}
	 */
	public function build() {
		$html = array();
		foreach ( self::DEFAULT_ORDER as $key ) {
			$html[ $key ] = $this->render_field( $key );
		}
		return array(
			'html'  => $html,
			'order' => self::normalize_order( $this->v( 'gstm_field_order', '' ) ),
		);
	}

	/**
	 * @param string $csv Comma-separated field keys.
	 * @return string[]
	 */
	public static function normalize_order( $csv ) {
		$order = array();
		if ( ! empty( $csv ) ) {
			$order = array_map( 'trim', explode( ',', $csv ) );
		}
		if ( empty( $order ) ) {
			$order = self::DEFAULT_ORDER;
		}
		foreach ( self::DEFAULT_ORDER as $field ) {
			if ( ! in_array( $field, $order, true ) ) {
				$order[] = $field;
			}
		}
		return $order;
	}

	/**
	 * @param string $key Field key.
	 */
	private function render_field( $key ) {
		if ( ! function_exists( __NAMESPACE__ . '\\gstm_get_social_icons' ) ) {
			require_once GSTM_PLUGIN_DIR . 'includes/form-submission/functions.php';
		}

		$partial = GSTM_PLUGIN_DIR . 'includes/form-submission/templates/partials/fields/' . $key . '.php';
		if ( ! file_exists( $partial ) ) {
			return '';
		}
		ob_start();
		$gstm_field_layout = $this->layout;
		$form_id           = $this->form_id;
		$gstm_renderer     = $this;
		// phpcs:ignore WordPress.PHP.DontExtract.extract_extract -- template scope bridge.
		extract( $this->scope, EXTR_SKIP );
		include $partial;
		return ob_get_clean();
	}

	/**
	 * Read a variable from the scoped template context.
	 *
	 * @param string $key     Variable name.
	 * @param mixed  $default Default value.
	 * @return mixed
	 */
	public function v( $key, $default = '' ) {
		return array_key_exists( $key, $this->scope ) ? $this->scope[ $key ] : $default;
	}

	/**
	 * Whether a toggle field is enabled.
	 *
	 * @param string $toggle_key Settings key (e.g. gstm_name).
	 */
	public function is_on( $toggle_key ) {
		return 'on' === $this->v( $toggle_key, '' );
	}

	/**
	 * Hidden class when field toggle is off.
	 *
	 * @param string $toggle_key Settings key.
	 */
	public function hidden_class( $toggle_key ) {
		return $this->is_on( $toggle_key ) ? '' : 'hidden';
	}

	/**
	 * Column width class suffix.
	 *
	 * @param string $col_key Column setting key.
	 */
	public function col( $col_key ) {
		$col = $this->v( $col_key, 'full' );
		return $col ? $col : 'full';
	}

	/**
	 * Required attribute HTML.
	 *
	 * @param string $checkbox_key Required toggle key.
	 */
	public function req( $checkbox_key ) {
		return required( $this->v( $checkbox_key, '' ) );
	}

	/**
	 * Required star output.
	 *
	 * @param string $checkbox_key Required toggle key.
	 */
	public function star( $checkbox_key ) {
		if ( 'on' === $this->v( $checkbox_key, '' ) ) {
			esc_html_e( '*', 'gs-testimonial' );
		}
	}
}
