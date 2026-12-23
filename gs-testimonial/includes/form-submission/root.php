<?php
namespace GSTMFORM;

// if direct access than exit the file.
defined( 'ABSPATH' ) || exit;

/**
 * Handles plugin shortcode.
 *
 * @since 1.0.0
 */
class Root {

    // Instance
    public static $instance = null;
    public $generate_css;
    public $form_shortcode;

    public static function get_instance() {
    
        if ( ! self::$instance ) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Initialize the class
     */
    public function __construct() {
        add_action( 'init', [ $this, 'root_files' ] );
    }

    public function root_files() {

        require_once GSTM_PLUGIN_DIR . 'includes/form-submission/functions.php';
        require_once GSTM_PLUGIN_DIR . 'includes/form-submission/class-field-renderer.php';
        include_once GSTM_PLUGIN_DIR . 'includes/form-submission/form-shortcode.php';
        include_once GSTM_PLUGIN_DIR . 'includes/form-submission/form-scripts.php';
        include_once GSTM_PLUGIN_DIR . 'includes/form-submission/ajax-handler.php';
        include_once GSTM_PLUGIN_DIR . 'includes/form-submission/generate-css.php';
        include_once GSTM_PLUGIN_DIR . 'includes/form-submission/hooks.php';
        include_once GSTM_PLUGIN_DIR . 'includes/form-submission/form-rest.php';
        
        $this->generate_css = new Generate_CSS();
        $this->form_shortcode = new Form_Shortcode();
        new Ajax_Handler();
        new Form_Scripts();
        new Hooks();            
    } 

}

function root() {
    return Root::get_instance();
}
root();
