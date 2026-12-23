<?php

namespace GSTM;

if (!defined('ABSPATH')) exit;

/**
 * Finds the posts that use each shortcode, for the "Used On" column of the shortcodes list.
 *
 * Covers the [gs_testimonial] shortcode in post content (classic editor, WPBakery and
 * shortcode widgets inside posts), the Gutenberg block, the Divi module and the
 * Elementor widget. Widget areas and other page builders are not scanned.
 */
trait Builder_Usage
{
    public static $usage_cache_key = 'gstm_shortcode_usage';

    public function clear_shortcode_usage_cache()
    {
        delete_transient(self::$usage_cache_key);
    }

    public function get_shortcode_usage()
    {
        if (! check_ajax_referer('_gstm_get_shortcode_usage_gs_', '_wpnonce', false) || ! current_user_can('manage_options')) {
            wp_send_json_error(__('Unauthorised Request', 'gs-testimonial'), 401);
        }

        $usage = get_transient(self::$usage_cache_key);

        if (! is_array($usage)) {
            $usage = $this->find_shortcode_usage();
            set_transient(self::$usage_cache_key, $usage, HOUR_IN_SECONDS);
        }

        wp_send_json_success((object) $usage);
    }

    private function find_shortcode_usage()
    {
        $found = [];

        foreach ($this->get_usage_content_rows() as $row) {
            foreach ($this->shortcode_ids_in_content($row->post_content) as $shortcode_id) {
                $found[$shortcode_id][$row->ID] = true;
            }
        }

        foreach ($this->get_usage_elementor_rows() as $row) {
            foreach ($this->shortcode_ids_in_elementor(json_decode($row->meta_value, true)) as $shortcode_id) {
                $found[$shortcode_id][$row->post_id] = true;
            }
        }

        $usage = [];

        foreach ($found as $shortcode_id => $post_ids) {
            $usage[$shortcode_id] = array_map([$this, 'describe_usage_post'], array_keys($post_ids));
        }

        return $usage;
    }

    private function usage_statuses_sql()
    {
        return "'publish', 'future', 'draft', 'pending', 'private'";
    }

    private function get_usage_content_rows()
    {
        global $wpdb;

        $likes = [
            '%' . $wpdb->esc_like('[gs_testimonial') . '%',
            '%' . $wpdb->esc_like('<!-- wp:gstm/shortcodes') . '%',
        ];

        return $wpdb->get_results($wpdb->prepare(
            "SELECT ID, post_content FROM {$wpdb->posts}
            WHERE post_status IN ( {$this->usage_statuses_sql()} )
            AND post_type NOT IN ( 'revision', 'attachment', 'nav_menu_item' )
            AND ( post_content LIKE %s OR post_content LIKE %s )",
            $likes
        ));
    }

    private function get_usage_elementor_rows()
    {
        global $wpdb;

        return $wpdb->get_results($wpdb->prepare(
            "SELECT m.post_id, m.meta_value FROM {$wpdb->postmeta} m
            INNER JOIN {$wpdb->posts} p ON p.ID = m.post_id
            WHERE m.meta_key = '_elementor_data'
            AND p.post_status IN ( {$this->usage_statuses_sql()} )
            AND p.post_type <> 'revision'
            AND m.meta_value LIKE %s",
            '%' . $wpdb->esc_like('"widgetType":"gs-testimonial"') . '%'
        ));
    }

    private function shortcode_ids_in_content($content)
    {
        $ids = [];

        // [gs_testimonial id=5], [gs_testimonial id="5"]; also matches WPBakery's saved shortcode.
        if (preg_match_all('/\[gs_testimonial\b[^\]]*?\bid=["\']?(\d+)/', $content, $matches)) {
            $ids = $matches[1];
        }

        // Divi module: [gs_testimonial_slider shortcode="5"].
        if (preg_match_all('/\[gs_testimonial_slider\b[^\]]*?\bshortcode=["\']?(\d+)/', $content, $matches)) {
            $ids = array_merge($ids, $matches[1]);
        }

        // Gutenberg block; it falls back to the first shortcode when none is picked.
        if (preg_match_all('/<!-- wp:gstm\/shortcodes(?:\s+(\{.*?\}))?\s*\/?-->/s', $content, $blocks)) {
            foreach ($blocks[1] as $attributes) {
                $attributes = json_decode($attributes, true);
                // Designed in the editor: no saved shortcode involved.
                if ('custom' === ($attributes['source'] ?? '')) continue;
                $ids[]      = ! empty($attributes['shortcode']) ? $attributes['shortcode'] : $this->default_usage_shortcode_id();
            }
        }

        return array_filter(array_map('absint', $ids));
    }

    private function shortcode_ids_in_elementor($elements)
    {
        $ids = [];

        if (! is_array($elements)) return $ids;

        foreach ($elements as $element) {

            if (isset($element['widgetType']) && 'gs-testimonial' === $element['widgetType'] && ! empty($element['settings']['gs_testimonial_slider_shortcode'])) {
                $ids[] = absint($element['settings']['gs_testimonial_slider_shortcode']);
            }

            if (! empty($element['elements'])) {
                $ids = array_merge($ids, $this->shortcode_ids_in_elementor($element['elements']));
            }
        }

        return array_filter($ids);
    }

    private function default_usage_shortcode_id()
    {
        static $default_id = null;

        if (null === $default_id) {
            $shortcodes = array_values((array) get_shortcodes());
            $default_id = empty($shortcodes) ? 0 : absint($shortcodes[0]['id']);
        }

        return $default_id;
    }

    private function describe_usage_post($post_id)
    {
        $type = get_post_type_object(get_post_type($post_id));

        return [
            'id'       => $post_id,
            // The list prints it as text, so turn entities such as &#038; back into characters.
            'title'    => html_entity_decode(get_the_title($post_id), ENT_QUOTES, get_bloginfo('charset')) ?: __('(no title)', 'gs-testimonial'),
            'type'     => $type ? $type->labels->singular_name : '',
            'edit_url' => get_edit_post_link($post_id, 'raw'),
        ];
    }
}
