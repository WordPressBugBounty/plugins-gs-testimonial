<?php

namespace GSTM;

if (!defined('ABSPATH')) exit;

trait Builder_Admin
{
    public function init()
    {
        include GSTM_PLUGIN_DIR . 'includes/shortcode-builder/shortcode_builder_fonts.php';
        include GSTM_PLUGIN_DIR . 'includes/shortcode-builder/shortcode_builder_fonts_loader.php';
    }

    public function register_sub_menu()
    {

        add_submenu_page('edit.php?post_type=gs_testimonial', __('Testimonial Shortcodes', 'gs-testimonial'), __('Shortcodes', 'gs-testimonial'), 'manage_options', 'gst-shortcodes', [$this, 'view'], 3);
        do_action('gs_tstm_after_shortcode_submenu');
    }

    public function admin_scripts($hook)
    {

        if ('gs_testimonial_page_gst-shortcodes' != $hook) {
            return;
        }

        wp_register_style(
            'gs-zmdi-fonts',
            GSTM_PLUGIN_URI .  '/assets/libs/material-design-iconic-font/css/material-design-iconic-font.min.css',
            '',
            GSTM_VERSION,
            'all'
        );

        wp_enqueue_style(
            'gs-testimonial-shortcode-builder',
            GSTM_PLUGIN_URI .  '/assets/admin/css/shortcode.min.css',
            array('gs-zmdi-fonts'),
            GSTM_VERSION,
            'all'
        );

        $data = array(
            'nonce' => array(
                'create_shortcode'                => wp_create_nonce('_gstm_create_shortcode_gs_'),
                'get_shortcode'                   => wp_create_nonce('_gstm_get_shortcode_gs_'),
                'get_shortcodes'                  => wp_create_nonce('_gstm_get_shortcodes_gs_'),
                'get_shortcode_usage'             => wp_create_nonce('_gstm_get_shortcode_usage_gs_'),
                'get_shortcode_pref'              => wp_create_nonce('_gstm_get_shortcode_pref_gs_'),
                'bulk_import'                     => wp_create_nonce('_gstm_bulk_import_gs_'),
                'clone_shortcode'                 => wp_create_nonce('_gstm_clone_shortcode_gs_'),
                'update_shortcode'                => wp_create_nonce('_gstm_update_shortcode_gs_'),
                'delete_shortcodes'               => wp_create_nonce('_gstm_delete_shortcodes_gs_'),
                'temp_save_shortcode_settings'    => wp_create_nonce('_gstm_temp_save_shortcode_settings_gs_'),
                'save_shortcode_pref'             => wp_create_nonce('_gstm_save_shortcode_pref_gs_'),
                'sync_data'                       => wp_create_nonce('_gstm_sync_data_gs_'),
                "import_gstm_demo"                => wp_create_nonce("_gstm_simport_gstm_demo_gs_"),
                "import_gstm_data"                => wp_create_nonce("_gstm_import_gstm_data_"),
                "export_gstm_data"                => wp_create_nonce("_gstm_export_gstm_data_"),
            ),
            'ajaxurl'  => admin_url('admin-ajax.php'),
            'adminurl' => admin_url(),
            'siteurl'  => home_url(),
            'images_url' => GSTM_PLUGIN_URI . '/assets/img/'
        );
        $data['shortcode_settings'] = $this->get_shortcode_default_settings();
        $data['shortcode_options']  = $this->get_shortcode_default_options();
        $data['preferences']        = $this->get_shortcode_default_prefs();
        $data['preference_options'] = $this->get_preference_options();
        $data['translations']       = $this->get_translation_srtings();
        $data['isProActivated']     = gstm_fs()->can_use_premium_code();
        $data['fonts_data']         = $this->get_fonts_list();
        $data['pro_prompts']        = $this->get_pro_prompts();

        // A published testimonial to preview single page styles on (Preferences page).
        $preview_post = get_posts( [ 'post_type' => 'gs_testimonial', 'post_status' => 'publish', 'numberposts' => 1, 'fields' => 'ids' ] );
        $data['single_preview_url'] = $preview_post ? get_permalink( $preview_post[0] ) : '';

        // Upgrade links go to the website pricing page (not the Freemius in-dashboard
        // checkout) so Google Analytics sees the visit and which placement sent it.
        $data['pricing_urls'] = [
            'shortcode_builder' => pricing_url( 'shortcode-builder' ),
            'bulk_import'       => pricing_url( 'bulk-import' ),
        ];

        // Links for the Go Pro page.
        $data['go_pro'] = [
            'pricing_url' => pricing_url( 'go-pro' ),
            'demo_url'    => tracked_url( 'https://testimonial.gsplugins.com/', 'go-pro-demo' ),
            'docs_url'    => tracked_url( 'https://docs.gsplugins.com/gs-testimonial-slider/free-vs-pro/', 'go-pro-docs' ),
            'trial_url'   => gstm_fs()->get_trial_url(),
        ];

        $data['bulk_import'] = [
            'guide_url' => 'https://docs.gsplugins.com/gs-testimonial-slider/bulk-import/',
        ];

        $data['demo_data'] = [
            'items_data'     => wp_validate_boolean(get_option('gstm_dummy_items_data_created')),
            'shortcode_data' => wp_validate_boolean(get_option('gstm_dummy_shortcode_data_created'))
        ];

        $preview_posts = get_posts(
            array(
                'post_type'      => 'gs_testimonial',
                'posts_per_page' => 1,
                'orderby'        => 'date',
                'order'          => 'DESC',
                'post_status'    => 'publish',
            )
        );
        $data['preview_testimonial_url'] = ! empty( $preview_posts ) ? get_permalink( $preview_posts[0] ) : '';

        wp_enqueue_script(
            'gs-testimonial-shortcode-builder',
            GSTM_PLUGIN_URI .  '/assets/admin/js/shortcode.min.js',
            array('jquery'),
            GSTM_VERSION,
            true
        );

        wp_localize_script('gs-testimonial-shortcode-builder', 'GSTM_DATA', $data);
        wp_localize_script(
            'gs-testimonial-shortcode-builder',
            'GSTM_VISIBILITY_ORDER_DATA',
            [
                'ajaxurl' => admin_url('admin-ajax.php'),
                'nonce'   => wp_create_nonce('gstm_update_visibility_order'),
                'popup_action'       => 'gstm_update_popup_visibility_order',
                'card_action'        => 'save_card_visibility',
                'single_page_action' => 'gstm_update_single_page_visibility_order',
            ]
        );
    }

    public function is_preview() {

        // The preview script listens for postMessage() data, so it must never load for anyone but admins.
        return ! empty( $_REQUEST['gstm_shortcode_preview'] ) && current_user_can( 'manage_options' );

    }

    public function preview_scripts($hook)
    {

        if (! $this->is_preview()) return;
            wp_enqueue_style('gstm-shortcode-preview', GSTM_PLUGIN_URI .  '/assets/css/preview.min.css', [], GSTM_VERSION);
            wp_enqueue_script('gstm-shortcode-preview', GSTM_PLUGIN_URI .  '/assets/js/preview.min.js', ['jquery'], GSTM_VERSION, true);
        }

       public function get_fonts_list($include_empty_one = true)
    {

        $fonts = GSTM_SEC_Shortcode_Fonts::get_fonts();

        $fonts = array_keys($fonts);

        $fonts = array_map(function ($item) {
            return [
                'label' => $item,
                'value' => $item
            ];
        }, $fonts);

        if ($include_empty_one) {
            array_unshift($fonts, [
                'label' => __('Default', 'gs-sm-sec'),
                'value' => ''
            ]);
        }

        return $fonts;
    }

    public function view()
    {
        include GSTM_PLUGIN_DIR . 'includes/shortcode-builder/page.php';
    }
}
