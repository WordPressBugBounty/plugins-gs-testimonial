<?php
namespace GSTM;

/**
 * Protect direct access
 */
if ( ! defined( 'ABSPATH' ) ) exit;

// Integration Class
class Integration_Divi {

    private static $_instance = null;
    private $name;
    private $plugin_dir_url;
    protected $_bundle_dependencies = array();
    
    public static function get_instance() {

        if ( is_null( self::$_instance ) ) {
            self::$_instance = new self();
        }

        return self::$_instance;
        
    }

    public function __construct() {

        add_action( 'divi_extensions_init', array( $this, 'init' ) );

        // Divi 5 native module.
        add_action( 'divi_module_library_modules_dependency_tree', array( $this, 'register_divi5_module' ) );
        add_action( 'divi_visual_builder_assets_before_enqueue_scripts', array( $this, 'enqueue_divi5_builder_scripts' ) );
        add_action( 'rest_api_init', array( $this, 'register_divi5_rest_routes' ) );

    }

    public function register_divi5_module( $dependency_tree ) {

        if ( ! interface_exists( '\ET\Builder\Framework\DependencyManagement\Interfaces\DependencyInterface' ) ) return;

        require_once __DIR__ . '/divi5/class-divi5-module.php';

        $dependency_tree->add_dependency( new Divi5_Module() );

    }

    public function enqueue_divi5_builder_scripts() {

        if ( ! function_exists( 'et_builder_d5_enabled' ) || ! et_builder_d5_enabled() || ! et_core_is_fb_enabled() ) return;

        if ( ! class_exists( '\ET\Builder\VisualBuilder\Assets\PackageBuildManager' ) ) return;

        require_once __DIR__ . '/divi5/class-divi5-module.php';

        $json_folder = Divi5_Module::json_folder();

        \ET\Builder\VisualBuilder\Assets\PackageBuildManager::register_package_build(
            array(
                'name'    => 'gstm-divi5',
                'version' => GSTM_VERSION,
                'script'  => array(
                    'src'                => GSTM_PLUGIN_URI . '/includes/integrations/assets/divi/divi5-builder.js',
                    'deps'               => array( 'divi-module-library', 'divi-vendor-wp-hooks' ),
                    'enqueue_top_window' => false,
                    'enqueue_app_window' => true,
                    'data_app_window'    => array(
                        // JSON strings keep empty objects as objects ({}), which Divi expects.
                        'metadata'          => file_get_contents( $json_folder . 'module.json' ),
                        'defaultAttrs'      => file_get_contents( $json_folder . 'module-default-render-attributes.json' ),
                        'conversionOutline' => file_get_contents( $json_folder . 'conversion-outline.json' ),
                        'shortcodes'        => wp_json_encode( (object) Divi5_Module::get_shortcode_options() ),
                        'defaultShortcode'  => Divi5_Module::get_default_shortcode_id(),
                        'restRoute'         => '/gstm/v1/divi5/preview',
                    ),
                ),
            )
        );

    }

    public function register_divi5_rest_routes() {

        // The module class needs Divi 5's module library.
        if ( ! interface_exists( '\ET\Builder\Framework\DependencyManagement\Interfaces\DependencyInterface' ) ) return;

        register_rest_route( 'gstm/v1', '/divi5/preview', array(
            'methods'             => \WP_REST_Server::READABLE,
            'callback'            => array( $this, 'divi5_preview' ),
            'permission_callback' => function() {
                return current_user_can( 'edit_posts' );
            },
            'args'                => array(
                'shortcode' => array(
                    'type'              => 'integer',
                    'default'           => 0,
                    'sanitize_callback' => 'absint',
                ),
            ),
        ) );

    }

    public function divi5_preview( \WP_REST_Request $request ) {

        require_once __DIR__ . '/divi5/class-divi5-module.php';

        $shortcode_id = absint( $request->get_param( 'shortcode' ) );

        if ( ! $shortcode_id ) {
            $shortcode_id = absint( Divi5_Module::get_default_shortcode_id() );
        }

        return rest_ensure_response( array(
            'html' => Divi5_Module::render_shortcode( $shortcode_id ),
        ) );

    }

    public function init() {

        $this->name           = 'gs-testimonial-divi';
        $this->plugin_dir_url = GSTM_PLUGIN_URI . '/includes/integrations/assets/divi';

        // Divi 5 fires these hooks more than once per request, so the loader must be idempotent.
        add_action( 'et_builder_ready', 'GSTM\divi_widget_class' );
        add_action( 'et_builder_modules_loaded', 'GSTM\divi_widget_class' );
        add_action( 'wp_enqueue_scripts', array( $this, 'wp_hook_enqueue_scripts' ) );
        add_action( 'wp_head', array( $this, 'editor_style' ) );

    }


    public function editor_style() {

        if ( ! et_core_is_fb_enabled() ) return;

        $icon = GSTM_PLUGIN_URI . '/assets/img/icon.svg';

        ob_start();

        ?>
        <style>

            .et-db #et-boc .et-l .et-fb-modules-list ul > li.gs_testimonial_slider:before {
                background: url('<?php echo esc_attr( $icon ); ?>') no-repeat center center;
                background-size: contain;
                content: "";
                height: 28px;
            }
            
            .et-db #et-boc .et-l .et-fb-modules-list ul > li.gs_testimonial_slider {
                height: 67px;
            }

        </style>
        <?php

        echo ob_get_clean();

    }

    public function wp_hook_enqueue_scripts() {

        if ( et_core_is_fb_enabled() ) {

            // Load Styles
            plugin()->scripts->wp_enqueue_style_all( 'public' );

            // Load Scripts
            plugin()->scripts->wp_enqueue_script_all( 'public' );

            $bundle_url   = "{$this->plugin_dir_url}/divi-builder.min.js";
            wp_enqueue_script( "{$this->name}-builder", $bundle_url, ['react-dom'], GSTM_VERSION, true );

        }

    }

}

function divi_widget_class() {

    // Declare and register the module only once, however often Divi fires the hook.
    if ( class_exists( __NAMESPACE__ . '\Divi_Widget', false ) || ! class_exists( '\ET_Builder_Module' ) ) return;

    // Divi Widget Class
    class Divi_Widget extends \ET_Builder_Module {                
        
        public $slug       = 'gs_testimonial_slider';
        public $vb_support = 'on';
        
        public function init() {                    
            $this->name = 'Solid Testimonials';
        }
    
        public function get_fields() {
    
            return array(
                'shortcode'     => array(
                    'label'           => esc_html__( 'Select Shortcode', 'gs-testimonial' ),
                    'type'            => 'select',
                    'option_category' => 'basic_option',
                    'description'     => 'Show Testimonials by Solid Testimonials Plugin',
                    'toggle_slug'     => 'main_content',
                    'default'         => $this->get_default_item(),
                    'options'         => $this->get_shortcode_list(),
                    'computed_affects'   => array(
                        '__shortcode',
                    ),
                ),
                '__shortcode' => array(
                    'type'                => 'computed',
                    'computed_callback'   => array( 'GSTM\Divi_Widget', 'get_shortcode' ),
                    'computed_depends_on' => array(
                        'shortcode',
                    ),
                    'computed_minimum' => array(
                        'shortcode',
                    ),
                )
            );
    
        }
    
        static function get_shortcode( $args ) {
    
            $defaults = array(
                'shortcode' => ''
            );
    
            $args = wp_parse_args( $args, $defaults );
    
            return do_shortcode( sprintf( '[gs_testimonial id="%d" /]', absint( $args['shortcode'] ) ) );
    
        }
    
        public function render( $unprocessed_props, $content, $render_slug ) {
            
            $shortcode_id = $this->props['shortcode'];
    
            $output = sprintf(
                '<div id="%2$s" class="%3$s">
                    %1$s
                </div>',
                self::get_shortcode([
                    'shortcode' => $shortcode_id
                ]),
                $this->module_id(),
                $this->module_classname( $render_slug )
            );
    
            return $output;
    
        }
    
        protected function get_shortcode_list() {
        
            $shortcodes = get_shortcodes();
    
            if ( !empty($shortcodes) ) {
                return wp_list_pluck( $shortcodes, 'shortcode_name', 'id' );
            }
            
            return [];
    
        }
    
        protected function get_default_item() {
    
            $shortcodes = get_shortcodes();
    
            if ( !empty($shortcodes) ) {
                return $shortcodes[0]['id'];
            }
    
            return '';
    
        }
    
    }
    new Divi_Widget();
}