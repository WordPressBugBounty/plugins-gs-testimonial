<?php
namespace GSTM;

/**
 * Protect direct access
 */
if ( ! defined( 'ABSPATH' ) ) exit;

require_once GSTM_PLUGIN_DIR . 'includes/integrations/gutenberg/block-settings.php';
require_once GSTM_PLUGIN_DIR . 'includes/integrations/gutenberg/rating-summary.php';
require_once GSTM_PLUGIN_DIR . 'includes/integrations/gutenberg/ready-made.php';
require_once GSTM_PLUGIN_DIR . 'includes/integrations/gutenberg/block-section.php';
require_once GSTM_PLUGIN_DIR . 'includes/integrations/gutenberg/testimonial-data.php';

/**
 * Gutenberg blocks: Testimonials, Single Testimonial, Rating Summary and Testimonial Form.
 *
 * The editor script is built from dev/gutenberg. All blocks are rendered in PHP.
 */
class Integration_Gutenberg {

	private static $_instance = null;

    public static function get_instance() {

        if ( is_null( self::$_instance ) ) {
            self::$_instance = new self();
        }

        return self::$_instance;

    }

    public function __construct() {

        // After the submission form files, which load on init at the default priority.
        Block_Section::init();
        add_action( 'init', [ $this, 'register_blocks' ], 20 );

        add_action( 'rest_api_init', [ Testimonial_Data::class, 'register_route' ] );

        add_filter( 'block_categories_all', [ $this, 'add_block_category' ] );
        add_action( 'enqueue_block_editor_assets', [ $this, 'add_editor_data' ] );
        add_action( 'enqueue_block_assets', [ $this, 'enqueue_canvas_assets' ] );

        // Pages keep a list of the assets their testimonials need. A template, template part or
        // synced pattern can add a block to many pages at once, so saving one clears all lists.
        foreach ( [ 'wp_template', 'wp_template_part', 'wp_block' ] as $post_type ) {
            add_action( 'save_post_' . $post_type, function () {
                gsTestimonialAssetGenerator()->assets_purge_all();
            } );
        }

    }

    /**
     * Our own group in the block inserter, right before Widgets.
     */
    public function add_block_category( $categories ) {

        $categories = array_values( (array) $categories );
        $position   = array_search( 'widgets', wp_list_pluck( $categories, 'slug' ), true );

        array_splice( $categories, false === $position ? count( $categories ) : $position, 0, [
            [
                'slug'  => 'solid-testimonials',
                'title' => __( 'Solid Testimonials', 'gs-testimonial' ),
            ],
        ] );

        return $categories;

    }

    private static function forms_enabled() {
        return function_exists( 'GSTMFORM\gstm_forms_enabled' ) && \GSTMFORM\gstm_forms_enabled();
    }

    private static function get_forms( $number ) {

        if ( ! self::forms_enabled() ) return [];

        // The free version shows one form.
        $only = \GSTMFORM\gstm_forms_pro() ? [] : [ \GSTMFORM\gstm_free_form_id() ?: -1 ];

        return array_map( static function ( $form ) {
            $settings = get_post_meta( $form->ID, 'gstm_form_data', true );
            return [
                'value' => $form->ID,
                'label' => $form->post_title ? $form->post_title : '#' . $form->ID,
                // The free version shows every form in the default theme.
                'theme' => \GSTMFORM\gstm_forms_pro() ? \GSTMFORM\gstm_get_valid_form_theme( is_array( $settings ) ? ( $settings['gstm_form_theme'] ?? '' ) : '' ) : 'theme-default',
            ];
        }, get_posts( [
            'post_type'   => 'gs_testimonial_form',
            'post_status' => 'publish',
            'post__in'    => $only,
            'numberposts' => $number,
            'orderby'     => 'title',
            'order'       => 'ASC',
        ] ) );
    }

    /** REST_REQUEST is not set yet on init, so look at the address. */
    private static function is_rest_url() {
        $uri = isset( $_SERVER['REQUEST_URI'] ) ? (string) wp_unslash( $_SERVER['REQUEST_URI'] ) : ''; // phpcs:ignore WordPress.Security.ValidatedSanitizedInput
        return isset( $_GET['rest_route'] ) || false !== strpos( $uri, '/' . rest_get_url_prefix() . '/' ); // phpcs:ignore WordPress.Security.NonceVerification.Recommended
    }

    private static function asset_ver( $path ) {
        $file = GSTM_PLUGIN_DIR . $path;
        return file_exists( $file ) ? filemtime( $file ) : GSTM_VERSION;
    }

    public function register_blocks() {

        $script = 'includes/integrations/assets/gutenberg/gutenberg-widget.min.js';
        $style  = 'includes/integrations/assets/gutenberg/rating-summary.css';

        wp_register_script(
            'gs-testimonial-block',
            GSTM_PLUGIN_URI . '/' . $script,
            [ 'react', 'wp-api-fetch', 'wp-block-editor', 'wp-blocks', 'wp-components', 'wp-data', 'wp-element', 'wp-i18n', 'wp-server-side-render', 'wp-url' ],
            self::asset_ver( $script ),
            true
        );
        wp_set_script_translations( 'gs-testimonial-block', 'gs-testimonial' );

        wp_register_style( 'gs-testimonial-rating-summary', GSTM_PLUGIN_URI . '/' . $style, [], self::asset_ver( $style ) );

        $style = 'includes/integrations/assets/gutenberg/editor.css';
        wp_register_style( 'gs-testimonial-block-editor', GSTM_PLUGIN_URI . '/' . $style, [], self::asset_ver( $style ) );

        $blocks = GSTM_PLUGIN_DIR . 'includes/integrations/gutenberg/';

        register_block_type( $blocks . 'testimonials', [
            'render_callback' => [ $this, 'render_testimonials' ],
        ] );

        register_block_type( $blocks . 'single-testimonial', [
            'render_callback' => [ $this, 'render_single_testimonial' ],
        ] );

        register_block_type( $blocks . 'rating-summary', [
            'render_callback' => [ $this, 'render_rating_summary' ],
        ] );

        // Where forms are off the block stays registered, so posts that have it still open
        // cleanly, but the inserter does not offer it.
        $form_block = [ 'render_callback' => [ $this, 'render_form' ] ];

        if ( ! self::forms_enabled() ) {
            $form_block['supports'] = [ 'inserter' => false, 'html' => false, 'align' => [ 'wide', 'full' ], 'anchor' => true ];
        }

        register_block_type( $blocks . 'testimonial-form', $form_block );

        // The card builder. Its folder is not in the free build.
        $card_builder = $blocks . 'pro/card-builder.php';
        if ( file_exists( $card_builder ) ) {
            require_once $card_builder;
            Card_Builder::register();
        }

        // Patterns are only read in the editor and by the REST API.
        if ( is_admin() || self::is_rest_url() ) {
            $form = self::get_forms( 1 );
            Ready_Made::register_patterns( $form ? $form[0]['value'] : 0 );
        }

    }

    /**
     * Lists the block settings are picked from. Only printed in the block editor.
     */
    public function add_editor_data() {

        $is_pro = (bool) gstm_fs()->can_use_premium_code();
        $forms  = self::get_forms( 100 );

        $shortcodes = array_map( static function ( $shortcode ) {
            return [
                'value' => (string) $shortcode['id'],
                'label' => $shortcode['shortcode_name'],
            ];
        }, array_values( (array) get_shortcodes() ) );

        $data = [
            'isPro'        => $is_pro,
            'pricingUrl'   => $is_pro ? '' : pricing_url( 'block-editor' ),
            'canManage'    => current_user_can( 'manage_options' ),
            'hasReviews'   => (int) ( wp_count_posts( 'gs_testimonial' )->publish ?? 0 ) > 0,
            'latestId'     => (int) current( get_posts( [ 'post_type' => 'gs_testimonial', 'numberposts' => 1, 'fields' => 'ids' ] ) ),
            'addNewUrl'    => admin_url( 'post-new.php?post_type=gs_testimonial' ),
            'shortcodes'   => $shortcodes,
            'shortcodeUrl' => admin_url( 'edit.php?post_type=gs_testimonial&page=gst-shortcodes#/shortcode' ),
            'options'      => plugin()->builder->get_shortcode_default_options(),
            'defaults'     => array_filter( plugin()->builder->get_shortcode_default_settings(), 'is_scalar' ),
            'formsEnabled' => self::forms_enabled(),
            'forms'        => $forms,
            'designs'      => Ready_Made::designs(),
            'sections'     => Ready_Made::sections( $forms ? $forms[0]['value'] : 0 ),
            'sectionGroups' => Ready_Made::categories(),
            'themeImages'  => GSTM_PLUGIN_URI . '/assets/img/block-themes/',
            'popupImages'  => GSTM_PLUGIN_URI . '/assets/img/block-popups/',
            'socialImages' => GSTM_PLUGIN_URI . '/assets/img/block-social/',
            // Block background images came in WordPress 6.5.
            'backgroundImages' => version_compare( get_bloginfo( 'version' ), '6.5', '>=' ),
            'sectionCss'   => Block_Section::base_css(),
            'sectionShapes' => Block_Section::shapes(),
            'docsUrl'      => 'https://docs.gsplugins.com/gs-testimonial-slider/page-builder-support/gutenberg/',
            'formEditUrl'  => admin_url( 'post.php?action=edit&post=' ),
            'formNewUrl'   => admin_url( 'post-new.php?post_type=gs_testimonial_form' ),
        ];

        // Not wp_localize_script(): that turns every number and boolean into a string.
        wp_add_inline_script( 'gs-testimonial-block', 'window.gstmBlocks = ' . wp_json_encode( $data, JSON_HEX_TAG | JSON_HEX_AMP ) . ';', 'before' );

    }

    /**
     * Front-end styles and scripts for the previews. This hook also fills the editor's iframe.
     */
    public function enqueue_canvas_assets() {

        if ( ! is_admin() ) return;

        plugin()->scripts->wp_enqueue_style_all( 'public', [ 'gs-testimonial-public-divi' ] );
        plugin()->scripts->wp_enqueue_script_all( 'public' );
        gsTestimonialAssetGenerator()->enqueue_prefs_custom_css();

        if ( self::forms_enabled() ) {
            \GSTMFORM\Form_Scripts::enqueue_preview_assets();
        }

    }

    private static function is_editor_preview() {
        return defined( 'REST_REQUEST' ) && REST_REQUEST && isset( $_GET['context'] ) && 'edit' === $_GET['context']; // phpcs:ignore WordPress.Security.NonceVerification.Recommended
    }

    /**
     * Wrapper with the alignment, spacing and color classes. The editor adds its own.
     */
    private static function wrap( $html ) {

        $html = (string) $html;

        if ( '' === trim( $html ) || self::is_editor_preview() ) return $html;

        return sprintf( '<div %1$s>%2$s</div>', get_block_wrapper_attributes(), $html );

    }

    public function render_testimonials( $attributes ) {

        if ( 'custom' === ( $attributes['source'] ?? 'saved' ) ) {
            return self::wrap( plugin()->shortcode->render_block( Block_Settings::sanitize( $attributes['settings'] ?? [] ) ) );
        }

        // Older blocks with nothing picked show the first shortcode.
        $shortcode_id = absint( $attributes['shortcode'] ?? 0 );
        if ( ! $shortcode_id ) $shortcode_id = $this->get_default_item();
        if ( ! $shortcode_id ) return '';

        return self::wrap( do_shortcode( sprintf( '[gs_testimonial id="%u"]', $shortcode_id ) ) );

    }

    public function render_single_testimonial( $attributes ) {

        $post = get_post( absint( $attributes['postId'] ?? 0 ) );

        if ( ! $post || 'gs_testimonial' !== $post->post_type || 'publish' !== $post->post_status ) {
            return self::is_editor_preview() ? '<p>' . esc_html__( 'This testimonial is not published any more. Please pick another one.', 'gs-testimonial' ) . '</p>' : '';
        }

        $settings = Block_Settings::sanitize( $attributes['settings'] ?? [] );

        // One card that fills the block. Sliders and other views have nothing to do here.
        foreach ( [ 'desktop_columns', 'tablet_columns', 'columns_mobile', 'columns_small_mobile' ] as $key ) {
            $settings[ $key ] = '12';
        }
        $settings['view_type'] = 'grid';
        if ( 0 === strpos( $settings['theme'] ?? '', 'carousel_' ) ) unset( $settings['theme'] );

        $html  = plugin()->shortcode->render_block( $settings, $post->ID );
        $width = absint( $attributes['maxWidth'] ?? 0 );

        return self::wrap( $width ? sprintf( '<div style="max-width:%dpx;margin-inline:auto">%s</div>', $width, $html ) : $html );

    }

    public function render_rating_summary( $attributes ) {
        return self::wrap( Rating_Summary::render( $attributes, self::is_editor_preview() ) );
    }

    public function render_form( $attributes ) {

        $form_id = absint( $attributes['formId'] ?? 0 );
        if ( ! $form_id ) return '';

        $html = do_shortcode( sprintf( '[gstm_form id="%u"]', $form_id ) );

        // The form adds its colors with a script, which does not run inside the editor preview.
        if ( self::is_editor_preview() && self::forms_enabled() && \GSTMFORM\gstm_is_active_form( $form_id ) ) {
            $css  = \GSTMFORM\root()->generate_css->generate_custom_css( \GSTMFORM\get_form_settings( $form_id ), $form_id );
            $html = '<style>' . wp_strip_all_tags( $css ) . '</style>' . $html;
        }

        return self::wrap( $html );

    }

    protected function get_default_item() {

        $shortcodes = array_values( (array) get_shortcodes() );

        return ! empty( $shortcodes ) ? absint( $shortcodes[0]['id'] ) : 0;

    }

}
