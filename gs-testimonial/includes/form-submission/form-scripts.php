<?php
namespace GSTMFORM;

// if direct access than exit the file.
defined('ABSPATH') || exit;

/**
 * Handles plugin shortcode.
 *
 * @since 1.0.0
 */
class Form_Scripts
{

    /**
     * Initialize the class
     *
     * @since 1.0.0
     */
    public function __construct()
    {
        add_action('admin_enqueue_scripts', [$this, 'enqueue_scripts']);
        add_action('wp_enqueue_scripts', [$this, 'public_enqueue_scripts']);
    }

    /**
     * Enqueue scripts
     *
     * @since 1.0.0
     */
    public function enqueue_scripts($hook = '')
    {

        global $post;
        $load_script = false;

        // Free version: the Forms list shows a note about the one free form, which needs the builder styles.
        if ('edit.php' === $hook && ! gstm_forms_pro() && isset($_GET['post_type']) && 'gs_testimonial_form' === $_GET['post_type']) {
            $builder_css = 'includes/form-submission/assets/admin/css/form-admin-builder.css';
            wp_enqueue_style('gstm-admin-builder-css', GSTM_PLUGIN_URI . '/' . $builder_css, array(), self::asset_ver($builder_css));
            return;
        }

        // The builder assets are only needed on the form edit screen.
        if (in_array($hook, array('post.php', 'post-new.php'), true) && isset($post->post_type) && $post->post_type === 'gs_testimonial_form') {
            $load_script = true;
        }
        if (!$load_script) {
            return;
        }

        wp_enqueue_style('wp-color-picker');
        wp_enqueue_style('gs-font-awesome', GSTM_PLUGIN_URI . '/assets/libs/font-awesome/css/font-awesome.min.css', array(), GSTM_VERSION);
        wp_enqueue_style('gs-select2', GSTM_PLUGIN_URI . '/assets/libs/select2/select2.min.css', array(), GSTM_VERSION, 'all');
        $css_ver = file_exists(GSTM_PLUGIN_DIR . 'includes/form-submission/assets/admin/css/form-admin.min.css') ? filemtime(GSTM_PLUGIN_DIR . 'includes/form-submission/assets/admin/css/form-admin.min.css') : GSTM_VERSION;
        $js_ver  = file_exists(GSTM_PLUGIN_DIR . 'includes/form-submission/assets/admin/js/form-admin.min.js') ? filemtime(GSTM_PLUGIN_DIR . 'includes/form-submission/assets/admin/js/form-admin.min.js') : GSTM_VERSION;

        wp_enqueue_style('gstm-admin-css', GSTM_PLUGIN_URI . '/includes/form-submission/assets/admin/css/form-admin.min.css', array(), $css_ver);

        $builder_css_ver = file_exists(GSTM_PLUGIN_DIR . 'includes/form-submission/assets/admin/css/form-admin-builder.css') ? filemtime(GSTM_PLUGIN_DIR . 'includes/form-submission/assets/admin/css/form-admin-builder.css') : GSTM_VERSION;
        $builder_js_ver  = file_exists(GSTM_PLUGIN_DIR . 'includes/form-submission/assets/admin/js/form-admin-builder.js') ? filemtime(GSTM_PLUGIN_DIR . 'includes/form-submission/assets/admin/js/form-admin-builder.js') : GSTM_VERSION;

        wp_enqueue_style('gstm-admin-builder-css', GSTM_PLUGIN_URI . '/includes/form-submission/assets/admin/css/form-admin-builder.css', array('gstm-admin-css'), $builder_css_ver);
        wp_enqueue_script('gs-select2', GSTM_PLUGIN_URI . '/assets/libs/select2/select2.min.js', array('jquery'), GSTM_VERSION, true);
        wp_enqueue_script('gstm-admin-js', GSTM_PLUGIN_URI . '/includes/form-submission/assets/admin/js/form-admin.min.js', array('jquery', 'wp-color-picker', 'gs-select2', 'jquery-ui-sortable'), $js_ver, true);
        wp_enqueue_script('gstm-admin-builder-js', GSTM_PLUGIN_URI . '/includes/form-submission/assets/admin/js/form-admin-builder.js', array('jquery', 'gstm-admin-js'), $builder_js_ver, true);
        wp_localize_script('gstm-admin-builder-js', 'gstmBuilderPower', array(
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce'   => wp_create_nonce('gstm_form_builder_power_nonce'),
            'postId'  => isset($post->ID) ? absint($post->ID) : 0,
            'isPro'   => gstm_forms_pro(),
            'i18n'    => array(
                'exported'          => __('Form settings exported.', 'gs-testimonial'),
                'imported'          => __('Form settings imported. Click Save Changes to keep them.', 'gs-testimonial'),
                'invalidImport'     => __('Invalid import file. Please upload a valid GS Testimonial form JSON file.', 'gs-testimonial'),
                'confirmImport'     => __('Importing will replace the current builder values on this screen. Continue?', 'gs-testimonial'),
                'confirmResetStyle' => __('Reset style settings to defaults? Field and message settings will stay unchanged.', 'gs-testimonial'),
                'confirmDuplicate'  => __('Duplicate this form now?', 'gs-testimonial'),
                'duplicated'        => __('Form duplicated successfully.', 'gs-testimonial'),
                'resetDone'         => __('Style settings reset successfully.', 'gs-testimonial'),
                'error'             => __('Something went wrong. Please try again.', 'gs-testimonial'),
            ),
        ));

        // Theme preset loader
        wp_enqueue_style('gstm-theme-presets-admin', GSTM_PLUGIN_URI . '/includes/form-submission/assets/admin/css/theme-presets.css', array(), GSTM_VERSION);
        wp_enqueue_script('gstm-theme-presets', GSTM_PLUGIN_URI . '/includes/form-submission/assets/admin/js/theme-presets.js', array('jquery', 'wp-color-picker'), GSTM_VERSION, true);
        wp_localize_script('gstm-theme-presets', 'gstmPresetData', array(
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce'   => wp_create_nonce('gstm_theme_preset_nonce'),
            'i18n'    => array(
                'presetApplied' => __('Preset applied!', 'gs-testimonial'),
                'undo'          => __('Undo', 'gs-testimonial'),
                'reverted'      => __('Reverted to previous theme.', 'gs-testimonial'),
                'error'         => __('Could not load preset.', 'gs-testimonial'),
                'noPrev'        => __('No previous theme data saved yet.', 'gs-testimonial'),
            ),
        ));

        // Load RateIt for form preview in admin
        wp_enqueue_style('gstm-star-rating', GSTM_PLUGIN_URI . '/assets/rateit-js/rateit.css', array(), GSTM_VERSION);
        wp_enqueue_script('gstm-star-rating', GSTM_PLUGIN_URI . '/assets/rateit-js/jquery.rateit.min.js', array('jquery'), GSTM_VERSION, true);

        // Frontend form + theme styles (live preview in admin meta box)
        if (isset($post->post_type) && $post->post_type === 'gs_testimonial_form') {
            $public_css_ver = file_exists(GSTM_PLUGIN_DIR . 'includes/form-submission/assets/public/css/form-public.min.css') ? filemtime(GSTM_PLUGIN_DIR . 'includes/form-submission/assets/public/css/form-public.min.css') : GSTM_VERSION;
            $themes_css_ver = file_exists(GSTM_PLUGIN_DIR . 'includes/form-submission/assets/public/css/form-themes.css') ? filemtime(GSTM_PLUGIN_DIR . 'includes/form-submission/assets/public/css/form-themes.css') : GSTM_VERSION;
            wp_enqueue_style('gstm-public-css', GSTM_PLUGIN_URI . '/includes/form-submission/assets/public/css/form-public.min.css', array(), $public_css_ver);
            wp_enqueue_style('gstm-form-themes', GSTM_PLUGIN_URI . '/includes/form-submission/assets/public/css/form-themes.css', array('gstm-public-css'), $themes_css_ver);
        }
    }

    /**
     * Front-end hook: load the form assets only on pages that contain a form.
     *
     * Pages that build the form later (page builders, widgets) get the assets
     * from enqueue_public_assets(), which Form_Shortcode::form_render() calls.
     * Use the `gstm_load_form_assets` filter to force them on for a page.
     */
    public function public_enqueue_scripts()
    {
        if (self::page_has_form()) {
            self::enqueue_public_assets();
        }
    }

    /**
     * Whether the current request's main content holds a [gstm_form] shortcode.
     *
     * @return bool
     */
    public static function page_has_form()
    {
        $load = false;
        $post = is_singular() ? get_post() : null;

        if ($post instanceof \WP_Post && (has_shortcode((string) $post->post_content, 'gstm_form') || has_block('gstm/testimonial-form', $post))) {
            $load = true;
        }

        return (bool) apply_filters('gstm_load_form_assets', $load);
    }

    /**
     * Version string from a file's modified time, so a missing file never raises a warning.
     *
     * @param string $relative_path Path inside the plugin folder.
     * @return string|int
     */
    private static function asset_ver($relative_path)
    {
        $file = GSTM_PLUGIN_DIR . $relative_path;
        $time = file_exists($file) ? filemtime($file) : false;

        return $time ? $time : GSTM_VERSION;
    }

    /**
     * The styles and the star field, for the form preview in the block editor.
     */
    public static function enqueue_preview_assets()
    {
        $public_css = 'includes/form-submission/assets/public/css/form-public.min.css';
        $themes_css = 'includes/form-submission/assets/public/css/form-themes.css';

        wp_enqueue_style('gstm-star-rating', GSTM_PLUGIN_URI . '/assets/rateit-js/rateit.css', array(), GSTM_VERSION);
        wp_enqueue_style('gs-font-awesome', GSTM_PLUGIN_URI . '/assets/libs/font-awesome/css/font-awesome.min.css', array(), GSTM_VERSION);
        wp_enqueue_style('gstm-metabox', GSTM_PLUGIN_URI . '/assets/css/gstm-metabox.css', array(), GSTM_VERSION);
        wp_enqueue_style('gstm-public-css', GSTM_PLUGIN_URI . '/' . $public_css, array(), self::asset_ver($public_css));
        wp_enqueue_style('gstm-form-themes', GSTM_PLUGIN_URI . '/' . $themes_css, array('gstm-public-css'), self::asset_ver($themes_css));
        wp_enqueue_script('gstm-star-rating', GSTM_PLUGIN_URI . '/assets/rateit-js/jquery.rateit.min.js', array('jquery'), GSTM_VERSION, true);
    }

    /**
     * Enqueue everything a front-end form needs. Safe to call more than once.
     */
    public static function enqueue_public_assets()
    {
        static $done = false;

        if ($done) {
            return;
        }
        $done = true;

        // The media library (and its ~80 KB of templates) only for people who may upload;
        // the front-end form itself uses plain file inputs.
        $can_upload = current_user_can('upload_files');
        if ($can_upload) {
            wp_enqueue_media();
        }
        wp_enqueue_style('gstm-star-rating', GSTM_PLUGIN_URI . '/assets/rateit-js/rateit.css', array(), GSTM_VERSION);
        wp_enqueue_script('gstm-star-rating', GSTM_PLUGIN_URI . '/assets/rateit-js/jquery.rateit.min.js', array('jquery'), GSTM_VERSION, true);

        wp_enqueue_style('gs-select2', GSTM_PLUGIN_URI . '/assets/libs/select2/select2.min.css', array(), GSTM_VERSION, 'all');
        wp_enqueue_style('gs-font-awesome', GSTM_PLUGIN_URI . '/assets/libs/font-awesome/css/font-awesome.min.css', array(), GSTM_VERSION, 'all');

        wp_enqueue_style('gstm-metabox', GSTM_PLUGIN_URI . '/assets/css/gstm-metabox.css', array(), GSTM_VERSION);
        // jquery-ui-sortable used to arrive with the media library; social rows need it to reorder.
        // These two files are Pro only and are not in the free build, so ask for them only when they are there.
        $has_pro_js = file_exists(GSTM_PLUGIN_DIR . 'assets/js/gsmtm-metabox.js');
        if ($has_pro_js) {
            wp_enqueue_script('gstm-metabox-pro', GSTM_PLUGIN_URI . '/assets/js/gsmtm-metabox.js', array('jquery', 'gs-select2', 'jquery-ui-sortable'), GSTM_VERSION, true);
        }

        if ($can_upload && file_exists(GSTM_PLUGIN_DIR . 'assets/js/gs_custom_media_uploader.js')) {
            wp_enqueue_script('gs-media-uploader', GSTM_PLUGIN_URI . '/assets/js/gs_custom_media_uploader.js', array('jquery', 'media-upload'), GSTM_VERSION, true);
        }
        wp_enqueue_script('gs-select2', GSTM_PLUGIN_URI . '/assets/libs/select2/select2.min.js', array('jquery'), GSTM_VERSION, true);

        wp_enqueue_style('gs-magnific-popup', GSTM_PLUGIN_URI . '/includes/form-submission/assets/libs/magnific-popup/magnific-popup.min.css', array(), GSTM_VERSION);
        wp_enqueue_script('gs-magnific-popup', GSTM_PLUGIN_URI . '/includes/form-submission/assets/libs/magnific-popup/magnific-popup.min.js', array('jquery'), GSTM_VERSION, true);

        $rtc_path = 'includes/form-submission/assets/public/js/recordrtc.min.js';
        wp_enqueue_script('gstm-recordrtc', GSTM_PLUGIN_URI . '/' . $rtc_path, array('jquery'), self::asset_ver($rtc_path), true);

        $public_css = 'includes/form-submission/assets/public/css/form-public.min.css';
        $themes_css = 'includes/form-submission/assets/public/css/form-themes.css';
        $public_js  = 'includes/form-submission/assets/public/js/form-public.min.js';

        wp_enqueue_style('gstm-public-css', GSTM_PLUGIN_URI . '/' . $public_css, array(), self::asset_ver($public_css));
        wp_enqueue_style('gstm-form-themes', GSTM_PLUGIN_URI . '/' . $themes_css, array('gstm-public-css'), self::asset_ver($themes_css));
        wp_enqueue_script('gstm-public-js', GSTM_PLUGIN_URI . '/' . $public_js, array('jquery', 'gstm-star-rating', 'gs-select2', 'gs-magnific-popup'), self::asset_ver($public_js), true);

        wp_localize_script(
            'gstm-recordrtc',
            'gstm_video_recorder',
            [
                'ajax_url' => admin_url('admin-ajax.php'),
                'nonce'    => wp_create_nonce('gstm_upload_video'),
            ]
        );
    }
}
