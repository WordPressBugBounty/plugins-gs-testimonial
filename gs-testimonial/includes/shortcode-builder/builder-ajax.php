<?php

namespace GSTM;

if (!defined('ABSPATH')) exit;

trait Builder_Ajax
{
    public function save_card_visibility()
    {

        check_ajax_referer(
            'gstm_update_visibility_order',
            '_ajax_nonce'
        );
        if (!current_user_can('manage_options')) {
            wp_send_json_error('Unauthorised Request', 403);
        }


        if (empty($_POST['order']) || ! is_array($_POST['order'])) {
            wp_send_json_error('Invalid order data');
        }

        $shortcode_id    = absint($_POST['shortcode_id'] ?? 0);
        
        $card_visibility = [];
        foreach ( wp_unslash( $_POST['order'] ) as $key => $val ) {
            $sanitized_key = sanitize_key( $key );
            if ( is_array( $val ) ) {
                $card_visibility[ $sanitized_key ] = array_map( 'sanitize_text_field', $val );
            }
        }

        update_option(
            'gstm_card_visibility_' . $shortcode_id,
            $card_visibility
        );

        wp_send_json_success('Card order saved');
    }

    public function gstm_update_popup_visibility_order()
    {

        check_ajax_referer(
            'gstm_update_visibility_order',
            '_ajax_nonce'
        );
        if (!current_user_can('manage_options')) {
            wp_send_json_error('Unauthorised Request', 403);
        }


        if (empty($_POST['order']) || ! is_array($_POST['order'])) {
            wp_send_json_error('Invalid order data');
        }

        $shortcode_id     = absint($_POST['shortcode_id'] ?? 0);
        
        $popup_visibility = [];
        foreach ( wp_unslash( $_POST['order'] ) as $key => $val ) {
            $sanitized_key = sanitize_key( $key );
            if ( is_array( $val ) ) {
                $popup_visibility[ $sanitized_key ] = array_map( 'sanitize_text_field', $val );
            }
        }

        update_option(
            'gstm_popup_visibility_order_' . $shortcode_id,
            $popup_visibility
        );

        wp_send_json_success('Popup order saved');
    }

    public function gstm_update_single_page_visibility_order()
    {

        check_ajax_referer(
            'gstm_update_visibility_order',
            '_ajax_nonce'
        );
        if (!current_user_can('manage_options')) {
            wp_send_json_error('Unauthorised Request', 403);
        }

        if (empty($_POST['order']) || ! is_array($_POST['order'])) {
            wp_send_json_error('Invalid order data');
        }

        $shortcode_id     = absint($_POST['shortcode_id'] ?? 0);
        
        $single_page_visibility = [];
        foreach ( wp_unslash( $_POST['order'] ) as $key => $val ) {
            $sanitized_key = sanitize_key( $key );
            if ( is_array( $val ) ) {
                $single_page_visibility[ $sanitized_key ] = array_map( 'sanitize_text_field', $val );
            }
        }

        update_option(
            'gstm_single_page_visibility_order_' . $shortcode_id,
            $single_page_visibility
        );

        wp_send_json_success('Single page field order saved');
    }

    public function create_shortcode()
    {

        if (!check_admin_referer('_gstm_create_shortcode_gs_') || !current_user_can('manage_options')) {
            wp_send_json_error(__('Unauthorised Request', 'gs-testimonial'), 401);
        }

        $name       = !empty($_POST['shortcode_name']) ? sanitize_text_field(wp_unslash($_POST['shortcode_name'])) : __('Untitled', 'gs-testimonial');
        $settings   = !empty($_POST['shortcode_settings']) ? wp_unslash($_POST['shortcode_settings']) : '';

        if (empty($settings) || !is_array($settings)) {
            wp_send_json_error(__('Please configure the settings properly', 'gs-testimonial'), 206);
        }

        $settings  = $this->validate_shortcode_settings($settings);
        $wpdb      = self::get_wpdb();
        $tableName = table_name();

        $data = array(
            'shortcode_name'     => $name,
            'shortcode_settings' => json_encode($settings),
            "created_at"         => current_time('mysql'),
            "updated_at"         => current_time('mysql')
        );

        $wpdb->insert($tableName, $data, $this->get_db_columns());

        // check for database error
        if ($this->gstm_check_db_error()) {
            wp_send_json_error(sprintf(__('Database Error: %s'), $wpdb->last_error), 500);
        }

        wp_cache_delete('gstm_shortcodes', 'gs_testimonials');

        do_action('gstm_shortcode_created', $wpdb->insert_id);
        do_action('gsp_shortcode_created', $wpdb->insert_id);

        // send success response with inserted id
        wp_send_json_success([
            'message'      => __('Shortcode created successfully', 'gs-testimonial'),
            'shortcode_id' => $wpdb->insert_id
        ]);
    }

    public function clone_shortcode()
    {

        if (!check_admin_referer('_gstm_clone_shortcode_gs_') || !current_user_can('manage_options')) {
            wp_send_json_error(__('Unauthorised Request', 'gs-testimonial'), 401);
        }

        $clone_id  = !empty($_POST['clone_id']) ? absint($_POST['clone_id']) : '';

        if (empty($clone_id)) {
            wp_send_json_error(__('Clone Id not provided', 'gs-testimonial'), 400);
        }

        $clone_shortcode = $this->_get_shortcode($clone_id, false);

        if (empty($clone_shortcode)) {
            wp_send_json_error(__('No shortcode found to clone.', 'gs-testimonial'), 404);
        }

        $shortcode_settings = $clone_shortcode['shortcode_settings'];
        $shortcode_name     = $clone_shortcode['shortcode_name'] . ' ' . __('- Cloned', 'gs-testimonial');
        $shortcode_settings = $this->validate_shortcode_settings($shortcode_settings);

        $wpdb      = self::get_wpdb();
        $tableName = table_name();

        $data = array(
            "shortcode_name"     => $shortcode_name,
            "shortcode_settings" => json_encode($shortcode_settings),
            "created_at" => current_time('mysql'),
            "updated_at" => current_time('mysql'),
        );

        $wpdb->insert(
            $tableName,
            $data,
            $this->get_db_columns()
        );

        if ($this->gstm_check_db_error()) {
            wp_send_json_error(sprintf(__('Database Error: %s'), $wpdb->last_error), 500);
        }

        wp_cache_delete('gstm_shortcodes', 'gs_testimonials');

        // Get the cloned shortcode
        $shotcode = $this->_get_shortcode($wpdb->insert_id, false);

        // send success response with inserted id
        wp_send_json_success(array(
            'message'   => __('Shortcode cloned successfully', 'gs-testimonial'),
            'shortcode' => $shotcode,
        ));
    }

    public function get_shortcode()
    {
        if ( ! check_ajax_referer( '_gstm_get_shortcode_gs_', '_wpnonce', false ) || ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( __( 'Unauthorised Request', 'gs-testimonial' ), 401 );
        }

        $shortcode_id = !empty($_GET['id']) ? absint($_GET['id']) : null;
        return $this->_get_shortcode($shortcode_id, wp_doing_ajax());
    }

    public function get_shortcodes()
    {
        if ( ! check_ajax_referer( '_gstm_get_shortcodes_gs_', '_wpnonce', false ) || ! current_user_can( 'manage_options' ) ) {
            wp_send_json_error( __( 'Unauthorised Request', 'gs-testimonial' ), 401 );
        }

        return $this->fetch_shortcodes(null, wp_doing_ajax());
    }

    public function update_shortcode($shortcode_id = null, $nonce = null)
    {

        if (! check_admin_referer('_gstm_update_shortcode_gs_') || !current_user_can('manage_options')) {
            wp_send_json_error(__('Unauthorised Request', 'gs-testimonial'), 401);
        }

        $shortcode_id = !empty($_POST['id']) ? absint($_POST['id']) : null;

        if (empty($shortcode_id)) {
            wp_send_json_error(__('Shortcode ID missing', 'gs-testimonial'), 400);
        }

        $shortcode = $this->_get_shortcode($shortcode_id, false);

        if (empty($shortcode)) {
            wp_send_json_error(__('No shortcode found to update', 'gs-testimonial'), 404);
        }

        $name       = !empty($_POST['shortcode_name']) ? sanitize_text_field(wp_unslash($_POST['shortcode_name'])) : sanitize_text_field($shortcode['shortcode_name']);
        $settings   = !empty($_POST['shortcode_settings']) ? wp_unslash($_POST['shortcode_settings']) : $shortcode['shortcode_settings'];
        $settings   = $this->validate_shortcode_settings($settings);

        $tableName  = table_name();
        $wpdb       = self::get_wpdb();

        $data = array(
            'shortcode_name'     => $name,
            'shortcode_settings' => json_encode($settings),
            "updated_at"          => current_time('mysql')
        );

        $updateId = $wpdb->update(
            $tableName,
            $data,
            array(
                'id' => $shortcode_id
            ),
            $this->get_db_columns()
        );

        if ($this->gstm_check_db_error()) {
            wp_send_json_error(
                sprintf(
                    __('Database Error: %1$s', 'gs-testimonial'),
                    $wpdb->last_error
                ),
                500
            );
        }


        wp_cache_delete('gstm_shortcodes', 'gs_testimonials');
        wp_cache_delete('gstm_shortcode' . $shortcode_id, 'gs_testimonials');

        do_action('gstm_shortcode_updated', $shortcode_id);
        do_action('gsp_shortcode_updated', $shortcode_id);

        wp_send_json_success(array(
            'message'      => __('Shortcode updated', 'gs-testimonial'),
            'shortcode_id' => $shortcode_id
        ));
    }

    public function delete_shortcodes()
    {

        if (!check_admin_referer('_gstm_delete_shortcodes_gs_') || !current_user_can('manage_options')) {
            wp_send_json_error(__('Unauthorised Request', 'gs-testimonial'), 401);
        }

        $ids = isset($_POST['ids']) ? array_values( array_filter( array_map( 'absint', (array) $_POST['ids'] ) ) ) : array();

        if (empty($ids)) {
            wp_send_json_error(__('No shortcode ids provided', 'gs-testimonial'), 400);
        }

        $wpdb  = self::get_wpdb();
        $count = count($ids);

        $placeholders = implode( ',', array_fill( 0, $count, '%d' ) );
        $tableName = table_name();
        $wpdb->query( $wpdb->prepare( "DELETE FROM {$tableName} WHERE ID IN ($placeholders)", ...$ids ) );

        if ($this->gstm_check_db_error()) {
            wp_send_json_error(sprintf(__('Database Error: %s'), $wpdb->last_error), 500);
        }

        wp_cache_delete('gstm_shortcodes', 'gs_testimonials');

        do_action('gstm_shortcode_deleted');
        do_action('gsp_shortcode_deleted');

        $m = _n("Shortcode has been deleted", "Shortcodes have been deleted", $count, 'gs-testimonial');
        wp_send_json_success(['message' => $m]);
    }

    public function temp_save_shortcode_settings()
    {

        if (!check_admin_referer('_gstm_temp_save_shortcode_settings_gs_') || !current_user_can('manage_options')) {
            wp_send_json_error(__('Unauthorised Request', 'gs-testimonial'), 401);
        }

        $temp_key           = isset($_POST['temp_key']) ? sanitize_key( wp_unslash( $_POST['temp_key'] ) ) : null;
        $shortcode_settings = isset($_POST['shortcode_settings']) ? wp_unslash($_POST['shortcode_settings']) : [];

        // Preview keys are created by the builder as gstm_<random>; never let this overwrite other transients.
        if (empty($temp_key) || 0 !== strpos($temp_key, 'gstm_') || strlen($temp_key) > 40) {
            wp_send_json_error(__('No temp key provided', 'gs-testimonial'), 400);
        }

        if (empty($shortcode_settings)) {
            wp_send_json_error(__('No temp settings provided', 'gs-testimonial'), 400);
        }

        set_transient($temp_key, $this->validate_shortcode_settings((array) $shortcode_settings), DAY_IN_SECONDS); // save the transient for 1 day
        wp_send_json_success(__('Temp data saved', 'gs-testimonial'));
    }

    public function get_shortcode_pref()
    {
        if ( wp_doing_ajax() && ( ! check_ajax_referer( '_gstm_get_shortcode_pref_gs_', '_wpnonce', false ) || ! current_user_can( 'manage_options' ) ) ) {
            wp_send_json_error( __( 'Unauthorised Request', 'gs-testimonial' ), 401 );
        }

        return $this->_get_shortcode_pref(wp_doing_ajax());
    }

    public function save_shortcode_pref()
    {

        check_ajax_referer('_gstm_save_shortcode_pref_gs_');

        if (!current_user_can('manage_options')) {
            wp_send_json_error(__('Unauthorised Request', 'gs-testimonial'), 401);
        }

        if (empty($_POST['prefs'])) {
            wp_send_json_error(__('No preferences provided', 'gs-testimonial'), 400);
        }

        $this->_save_shortcode_pref(wp_unslash($_POST['prefs']), true);
    }

    public function populate_shortcode_preview($template)
    {

        global $wp, $wp_query;

        if ($this->is_gstm_shortcode_preview()) {
            // Create our fake post
            // $post_id              = rand(1, 99999) - 9999999;
            $post_id = -1 * wp_rand(100000, 999999);
            $post                 = new \stdClass();
            $post->ID             = $post_id;
            $post->post_author    = 1;
            $post->post_date      = current_time('mysql');
            $post->post_date_gmt  = current_time('mysql', 1);
            $post->post_title     = __('Shortcode Preview', 'gs-testimonial');
            $post->post_content   = '[gs_testimonial preview="yes" id="' . esc_attr(sanitize_key($_REQUEST['gstm_shortcode_preview'])) . '"]';
            $post->post_status    = 'publish';
            $post->comment_status = 'closed';
            $post->ping_status    = 'closed';
            $post->post_name      = 'fake-page-' . rand(1, 99999); // append random number to avoid clash
            $post->post_type      = 'page';
            $post->filter         = 'raw'; // important!

            // Convert to WP_Post object
            $wp_post = new \WP_Post($post);

            // Add the fake post to the cache
            wp_cache_add($post_id, $wp_post, 'posts');

            // Update the main query
            $wp_query->post                 = $wp_post;
            $wp_query->posts                = array($wp_post);
            $wp_query->queried_object       = $wp_post;
            $wp_query->queried_object_id    = $post_id;
            $wp_query->found_posts          = 1;
            $wp_query->post_count           = 1;
            $wp_query->max_num_pages        = 1;
            $wp_query->is_page              = true;
            $wp_query->is_singular          = true;
            $wp_query->is_single            = false;
            $wp_query->is_attachment        = false;
            $wp_query->is_archive           = false;
            $wp_query->is_category          = false;
            $wp_query->is_tag               = false;
            $wp_query->is_tax               = false;
            $wp_query->is_author            = false;
            $wp_query->is_date              = false;
            $wp_query->is_year              = false;
            $wp_query->is_month             = false;
            $wp_query->is_day               = false;
            $wp_query->is_time              = false;
            $wp_query->is_search            = false;
            $wp_query->is_feed              = false;
            $wp_query->is_comment_feed      = false;
            $wp_query->is_trackback         = false;
            $wp_query->is_home              = false;
            $wp_query->is_embed             = false;
            $wp_query->is_404               = false;
            $wp_query->is_paged             = false;
            $wp_query->is_admin             = false;
            $wp_query->is_preview           = false;
            $wp_query->is_robots            = false;
            $wp_query->is_posts_page        = false;
            $wp_query->is_post_type_archive = false;

            // Update globals
            $GLOBALS['wp_query'] = $wp_query;
            $wp->register_globals();

            // The fake post has a negative ID, which WordPress (WP_Post::get_instance)
            // rejects. Drop head output that tries to look the post up by ID.
            add_filter( 'pre_get_shortlink', '__return_empty_string' );
            remove_action( 'wp_head', 'wp_shortlink_wp_head', 10 );
            remove_action( 'wp_head', 'rel_canonical' );

            include GSTM_PLUGIN_DIR . 'includes/shortcode-builder/preview.php';

            return;
        }

        return $template;
    }

    public function hide_admin_bar_from_preview($visibility)
    {

        if ($this->is_gstm_shortcode_preview()) return false;
        if ($this->is_gstm_single_page_preview()) return false;

        return $visibility;
    }

    /**
     * Preview URLs read unsaved settings from transients, so only admins get them.
     */
    public function is_gstm_single_page_preview()
    {
        return ! empty( $_REQUEST['gstm_single_preview'] ) && current_user_can( 'manage_options' );
    }

    public function is_gstm_shortcode_preview()
    {
        return ! empty( $_REQUEST['gstm_shortcode_preview'] ) && current_user_can( 'manage_options' );
    }
}
