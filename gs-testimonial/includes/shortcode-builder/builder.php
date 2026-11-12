<?php

namespace GSTM;

/**
 * Protect direct access
 */
if (!defined('ABSPATH')) exit;

require_once GSTM_PLUGIN_DIR . 'includes/shortcode-builder/builder-admin.php';
require_once GSTM_PLUGIN_DIR . 'includes/shortcode-builder/builder-ajax.php';
require_once GSTM_PLUGIN_DIR . 'includes/shortcode-builder/builder-options.php';
require_once GSTM_PLUGIN_DIR . 'includes/shortcode-builder/builder-repository.php';
require_once GSTM_PLUGIN_DIR . 'includes/shortcode-builder/builder-visibility.php';
require_once GSTM_PLUGIN_DIR . 'includes/shortcode-builder/builder-usage.php';

final class Builder
{

    use Upgrade;
    use Builder_Admin;
    use Builder_Ajax;
    use Builder_Options;
    use Builder_Repository;
    use Builder_Visibility;
    use Builder_Usage;

    public function __construct()
    {

        add_action('admin_menu', array($this, 'register_sub_menu'));
        add_action('admin_enqueue_scripts', array($this, 'admin_scripts'));
        add_action('wp_enqueue_scripts', array($this, 'preview_scripts'));

        add_action('wp_ajax_gstm_create_shortcode', array($this, 'create_shortcode'));
        add_action('wp_ajax_gstm_clone_shortcode', array($this, 'clone_shortcode'));
        add_action('wp_ajax_gstm_get_shortcode', array($this, 'get_shortcode'));
        add_action('wp_ajax_gstm_get_shortcodes', array($this, 'get_shortcodes'));
        add_action('wp_ajax_gstm_get_shortcode_usage', array($this, 'get_shortcode_usage'));
        add_action('wp_ajax_gstm_update_shortcode', array($this, 'update_shortcode'));
        add_action('wp_ajax_gstm_delete_shortcodes', array($this, 'delete_shortcodes'));
        add_action('wp_ajax_gstm_temp_save_shortcode_settings', array($this, 'temp_save_shortcode_settings'));

        add_action('wp_ajax_gstm_get_shortcode_pref', array($this, 'get_shortcode_pref'));
        add_action('wp_ajax_gstm_save_shortcode_pref', array($this, 'save_shortcode_pref'));

        add_action('template_include', array($this, 'populate_shortcode_preview'));
        add_action('show_admin_bar', array($this, 'hide_admin_bar_from_preview'));
        add_action('wp_ajax_gstm_update_popup_visibility_order', array($this, 'gstm_update_popup_visibility_order'));
        add_action('wp_ajax_gstm_update_single_page_visibility_order', array($this, 'gstm_update_single_page_visibility_order'));
        add_action('wp_ajax_save_card_visibility', array($this, 'save_card_visibility'));

        // The "Used On" column caches its scan; any post change may add or remove a shortcode.
        foreach (['save_post', 'deleted_post', 'trashed_post', 'untrashed_post', 'gstm_shortcode_created'] as $usage_hook) {
            add_action($usage_hook, array($this, 'clear_shortcode_usage_cache'));
        }

        add_action('init', array($this, 'init'));
        add_action('admin_init', array($this, 'maybe_heal_shortcodes_settings_once'));
        
        return $this;
    }
}
