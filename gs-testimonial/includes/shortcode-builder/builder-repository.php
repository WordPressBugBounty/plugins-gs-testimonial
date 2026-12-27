<?php

namespace GSTM;

if ( !defined( 'ABSPATH' ) ) {
    exit;
}
trait Builder_Repository
{
    public function validate_preference( $settings ) {
        $defaults = $this->get_shortcode_default_prefs();
        $settings = shortcode_atts( $defaults, $settings );
        $settings['enable_single_page'] = wp_validate_boolean( $settings['enable_single_page'] );
        $settings['single_page_style'] = sanitize_key( $settings['single_page_style'] ?? 'default' );
        if ( !in_array( $settings['single_page_style'], array('default', 'style-one', 'style-two'), true ) ) {
            $settings['single_page_style'] = 'default';
        }
        // Style 1 and Style 2 are Pro.
        if ( 'default' !== $settings['single_page_style'] && !gstm_fs()->can_use_premium_code() ) {
            $settings['single_page_style'] = 'default';
        }
        $settings['single_page_look'] = ( 'classic' === $settings['single_page_look'] ? 'classic' : 'modern' );
        $settings['read_more_text'] = sanitize_text_field( $settings['read_more_text'] );
        $settings['gstm_custom_css'] = wp_strip_all_tags( $settings['gstm_custom_css'] );
        if ( isset( $settings['single_page_visibility_settings'] ) ) {
            unset($settings['single_page_visibility_settings']);
        }
        return $settings;
    }

    public function _save_shortcode_pref( $settings, $is_ajax ) {
        $settings = $this->validate_preference( $settings );
        update_option( 'gstm_shortcode_prefs', $settings );
        do_action( 'gstm_preference_update' );
        do_action( 'gsp_preference_update' );
        delete_option( 'gs_testimonial_plugin_permalinks_flushed' );
        if ( $is_ajax ) {
            wp_send_json_success( __( 'Preference saved', 'gs-testimonial' ) );
        }
    }

    /**
     * Returns option based on the option key.
     * 
     * @since  2.0.12
     * 
     * @param string $option  The option key.
     * @param string $default The default value incase doesn't get the actual value.
     * 
     * @return mixed option value.
     */
    public function get( $option, $default = '' ) {
        $options = $this->_get_shortcode_pref( false );
        if ( isset( $options[$option] ) ) {
            return $options[$option];
        }
        return $default;
    }

    public function _get_shortcode_pref( $is_ajax ) {
        $pref = get_option( 'gstm_shortcode_prefs', [] );
        $pref = $this->validate_preference( $pref );
        if ( $is_ajax ) {
            wp_send_json_success( $pref );
        }
        return $pref;
    }

    public static function get_wpdb() {
        global $wpdb;
        if ( wp_doing_ajax() ) {
            $wpdb->show_errors = false;
        }
        return $wpdb;
    }

    /**
     * Checks for database errors.
     * 
     * @since  1.10.14
     * @return bool true/false based on the error status.
     */
    public function gstm_check_db_error() {
        $wpdb = self::get_wpdb();
        if ( '' === $wpdb->last_error ) {
            return false;
        }
        return true;
    }

    /**
     * Clean one typography group. Every value ends up inside generated CSS.
     *
     * @param mixed $typography Raw typography settings.
     * @return array
     */
    public function sanitize_typography( $typography ) {
        $typography = (array) $typography;
        $clean = array();
        $color_re = '/^(#[0-9a-f]{3,8}|(rgb|hsl)a?\\(\\s*[\\d.]+%?\\s*[,\\s]\\s*[\\d.]+%?\\s*[,\\s]\\s*[\\d.]+%?\\s*([,\\/]\\s*[\\d.]+%?\\s*)?\\)|[a-z]{3,30})$/i';
        foreach ( array('color', 'hoverColor') as $key ) {
            $value = ( isset( $typography[$key] ) && is_scalar( $typography[$key] ) ? trim( (string) $typography[$key] ) : '' );
            if ( '' !== $value && preg_match( $color_re, $value ) ) {
                $clean[$key] = $value;
            }
        }
        $font = ( isset( $typography['fontFamily'] ) && is_scalar( $typography['fontFamily'] ) ? trim( (string) $typography['fontFamily'] ) : '' );
        if ( '' !== $font && preg_match( '/^[A-Za-z0-9 _-]{1,80}$/', $font ) ) {
            $clean['fontFamily'] = $font;
        }
        foreach ( array('size', 'lineHeight', 'letterSpacing') as $key ) {
            if ( isset( $typography[$key] ) && is_scalar( $typography[$key] ) && is_numeric( $typography[$key] ) ) {
                $clean[$key] = (string) (0 + $typography[$key]);
            }
        }
        $lists = array(
            'weight'     => array(
                '100',
                '200',
                '300',
                '400',
                '500',
                '600',
                '700',
                '800',
                '900',
                'normal',
                'bold',
                'bolder',
                'lighter'
            ),
            'transform'  => array(
                'none',
                'uppercase',
                'lowercase',
                'capitalize',
                'normal'
            ),
            'style'      => array('normal', 'italic', 'oblique'),
            'decoration' => array(
                'none',
                'underline',
                'overline',
                'line-through'
            ),
        );
        foreach ( $lists as $key => $allowed ) {
            $value = ( isset( $typography[$key] ) && is_scalar( $typography[$key] ) ? strtolower( (string) $typography[$key] ) : '' );
            if ( in_array( $value, $allowed, true ) ) {
                $clean[$key] = $value;
            }
        }
        return $clean;
    }

    public function validate_shortcode_settings( $shortcode_settings ) {
        $shortcode_id = absint( $_GET['id'] ?? 0 );
        if ( !is_array( $shortcode_settings ) ) {
            $shortcode_settings = [];
        }
        // Legacy: old JSON had filter_cat_pos (cat_*) but no filters_tab_align — map once before defaults merge.
        $filters_tab_align_legacy_map = [
            'cat_left'   => 'left',
            'cat_center' => 'center',
            'cat_right'  => 'right',
        ];
        if ( !array_key_exists( 'filters_tab_align', $shortcode_settings ) || $shortcode_settings['filters_tab_align'] === '' || $shortcode_settings['filters_tab_align'] === null ) {
            $cat_pos = ( isset( $shortcode_settings['filter_cat_pos'] ) ? (string) $shortcode_settings['filter_cat_pos'] : 'cat_center' );
            $shortcode_settings['filters_tab_align'] = ( isset( $filters_tab_align_legacy_map[$cat_pos] ) ? $filters_tab_align_legacy_map[$cat_pos] : 'center' );
        }
        $shortcode_settings = shortcode_atts( $this->get_shortcode_default_settings(), $shortcode_settings );
        $shortcode_settings = normalize_query_filters( $shortcode_settings );
        $shortcode_settings['count'] = intval( $shortcode_settings['count'] );
        $shortcode_settings['theme'] = sanitize_text_field( $shortcode_settings['theme'] );
        $shortcode_settings['image_style'] = sanitize_text_field( $shortcode_settings['image_style'] );
        $shortcode_settings['desktop_columns'] = sanitize_text_field( $shortcode_settings['desktop_columns'] );
        $shortcode_settings['tablet_columns'] = sanitize_text_field( $shortcode_settings['tablet_columns'] );
        $shortcode_settings['columns_mobile'] = sanitize_text_field( $shortcode_settings['columns_mobile'] );
        $shortcode_settings['columns_small_mobile'] = sanitize_text_field( $shortcode_settings['columns_small_mobile'] );
        $shortcode_settings['speed'] = intval( $shortcode_settings['speed'] );
        $shortcode_settings['allow_html'] = wp_validate_boolean( $shortcode_settings['allow_html'] );
        $shortcode_settings['show_popup_rating'] = wp_validate_boolean( $shortcode_settings['show_popup_rating'] );
        $shortcode_settings['show_published_date'] = wp_validate_boolean( $shortcode_settings['show_published_date'] );
        $shortcode_settings['isAutoplay'] = wp_validate_boolean( $shortcode_settings['isAutoplay'] );
        $shortcode_settings['autoplay_delay'] = intval( $shortcode_settings['autoplay_delay'] );
        $shortcode_settings['filter_all_text'] = sanitize_text_field( $shortcode_settings['filter_all_text'] );
        $shortcode_settings['carousel_navs_enabled'] = wp_validate_boolean( $shortcode_settings['carousel_navs_enabled'] );
        $shortcode_settings['carousel_dots_enabled'] = wp_validate_boolean( $shortcode_settings['carousel_dots_enabled'] );
        $shortcode_settings['dynamic_dots_enabled'] = wp_validate_boolean( $shortcode_settings['dynamic_dots_enabled'] );
        $shortcode_settings['carousel_navs_style'] = sanitize_text_field( $shortcode_settings['carousel_navs_style'] );
        $shortcode_settings['design_version'] = ( 'classic' === ($shortcode_settings['design_version'] ?? '') ? 'classic' : 'modern' );
        $shortcode_settings['carousel_dots_style'] = sanitize_text_field( $shortcode_settings['carousel_dots_style'] );
        $shortcode_settings['carousel_dots_position'] = sanitize_text_field( $shortcode_settings['carousel_dots_position'] );
        $shortcode_settings['gs_slider_nav_color'] = sanitize_text_field( $shortcode_settings['gs_slider_nav_color'] );
        $shortcode_settings['gs_slider_nav_bg_color'] = sanitize_text_field( $shortcode_settings['gs_slider_nav_bg_color'] );
        $shortcode_settings['gs_slider_nav_hover_color'] = sanitize_text_field( $shortcode_settings['gs_slider_nav_hover_color'] );
        $shortcode_settings['gs_slider_nav_hover_bg_color'] = sanitize_text_field( $shortcode_settings['gs_slider_nav_hover_bg_color'] );
        $shortcode_settings['gs_slider_dot_color'] = sanitize_text_field( $shortcode_settings['gs_slider_dot_color'] );
        $shortcode_settings['gs_slider_dot_hover_color'] = sanitize_text_field( $shortcode_settings['gs_slider_dot_hover_color'] );
        $shortcode_settings['filters_tab_style'] = sanitize_text_field( $shortcode_settings['filters_tab_style'] );
        $shortcode_settings['filter_color'] = sanitize_text_field( $shortcode_settings['filter_color'] );
        $shortcode_settings['filter_color_hover'] = sanitize_text_field( $shortcode_settings['filter_color_hover'] );
        $shortcode_settings['filter_bg_color'] = sanitize_text_field( $shortcode_settings['filter_bg_color'] );
        $shortcode_settings['filter_bg_color_hover'] = sanitize_text_field( $shortcode_settings['filter_bg_color_hover'] );
        $shortcode_settings['filter_border_color'] = sanitize_text_field( $shortcode_settings['filter_border_color'] );
        $shortcode_settings['filter_color_active'] = sanitize_text_field( $shortcode_settings['filter_color_active'] );
        $shortcode_settings['filter_bg_color_active'] = sanitize_text_field( $shortcode_settings['filter_bg_color_active'] );
        $shortcode_settings['filter_border_color_active'] = sanitize_text_field( $shortcode_settings['filter_border_color_active'] );
        $allowed_filter_hover_on_active = ['keep_active', 'use_hover'];
        $raw_filter_hover_on_active = ( isset( $shortcode_settings['filter_hover_on_active'] ) ? $shortcode_settings['filter_hover_on_active'] : 'keep_active' );
        $shortcode_settings['filter_hover_on_active'] = ( in_array( $raw_filter_hover_on_active, $allowed_filter_hover_on_active, true ) ? $raw_filter_hover_on_active : 'keep_active' );
        $shortcode_settings['ratings_color'] = sanitize_text_field( $shortcode_settings['ratings_color'] );
        $shortcode_settings['rating_distribution_bar_color'] = ( isset( $shortcode_settings['rating_distribution_bar_color'] ) ? sanitize_text_field( $shortcode_settings['rating_distribution_bar_color'] ) : '' );
        $shortcode_settings['rating_distribution_track_color'] = ( isset( $shortcode_settings['rating_distribution_track_color'] ) ? sanitize_text_field( $shortcode_settings['rating_distribution_track_color'] ) : '' );
        $raw_track_h = ( isset( $shortcode_settings['rating_distribution_track_height'] ) ? trim( (string) $shortcode_settings['rating_distribution_track_height'] ) : '' );
        $shortcode_settings['rating_distribution_track_height'] = ( '' === $raw_track_h ? '' : (string) max( 2, min( 48, absint( $raw_track_h ) ) ) );
        $shortcode_settings['item_bg_color'] = sanitize_text_field( $shortcode_settings['item_bg_color'] );
        $shortcode_settings['info_color'] = sanitize_text_field( $shortcode_settings['info_color'] );
        $shortcode_settings['info_icon_color'] = sanitize_text_field( $shortcode_settings['info_icon_color'] );
        $shortcode_settings['imageMode'] = sanitize_text_field( $shortcode_settings['imageMode'] );
        $shortcode_settings['imageSize'] = sanitize_text_field( $shortcode_settings['imageSize'] );
        $allowed_orderby = wp_list_pluck( $this->get_order_by(), 'value' );
        $orderby = sanitize_text_field( $shortcode_settings['orderby'] );
        $shortcode_settings['orderby'] = ( in_array( $orderby, $allowed_orderby, true ) ? $orderby : 'date' );
        $order = strtoupper( sanitize_text_field( $shortcode_settings['order'] ) );
        $shortcode_settings['order'] = ( in_array( $order, array('ASC', 'DESC'), true ) ? $order : 'DESC' );
        $shortcode_settings['filter_cat_pos'] = sanitize_text_field( $shortcode_settings['filter_cat_pos'] );
        $allowed_filters_tab_align = ['left', 'center', 'right'];
        $shortcode_settings['filters_tab_align'] = ( in_array( $shortcode_settings['filters_tab_align'], $allowed_filters_tab_align, true ) ? $shortcode_settings['filters_tab_align'] : 'center' );
        $shortcode_settings['gs_tm_details_contl'] = max( 0, absint( $shortcode_settings['gs_tm_details_contl'] ) );
        $shortcode_settings['gs_tm_text_unit'] = ( in_array( $shortcode_settings['gs_tm_text_unit'] ?? '', ['characters', 'words'], true ) ? $shortcode_settings['gs_tm_text_unit'] : '' );
        $shortcode_settings['gs_tm_readmore'] = wp_validate_boolean( $shortcode_settings['gs_tm_readmore'] );
        $shortcode_settings['gs_tm_line_contl'] = max( 0, absint( $shortcode_settings['gs_tm_line_contl'] ) );
        $shortcode_settings['popup_visibility_settings'] = $this->validate_popup_fields_visibility_settings( $shortcode_settings['popup_visibility_settings'] ?? [], $shortcode_id );
        $shortcode_settings['card_order'] = gstm_sanitize_card_order( $shortcode_settings['card_order'] ?? [] );
        $shortcode_settings['single_page_visibility_settings'] = $this->validate_single_page_fields_visibility_settings( $shortcode_settings['single_page_visibility_settings'] ?? [], $shortcode_id );
        $shortcode_settings['card_visibility_settings'] = $this->validate_card_fields_visibility_settings( $shortcode_settings['card_visibility_settings'], $shortcode_settings['theme'], $shortcode_id );
        $shortcode_settings['gs_filter_by'] = sanitize_text_field( $shortcode_settings['gs_filter_by'] );
        $shortcode_settings['gs_average_ratings'] = wp_validate_boolean( $shortcode_settings['gs_average_ratings'] ?? true );
        $shortcode_settings['gs_rating_show_distribution'] = wp_validate_boolean( $shortcode_settings['gs_rating_show_distribution'] ?? true );
        $shortcode_settings['gs_rating_show_chips'] = wp_validate_boolean( $shortcode_settings['gs_rating_show_chips'] ?? true );
        $shortcode_settings['filter_show_count'] = wp_validate_boolean( $shortcode_settings['filter_show_count'] ?? false );
        foreach ( array(
            'typography_title',
            'typography_testimonial',
            'typography_read_more',
            'typography_reviewer_name',
            'typography_designation',
            'typography_company_name',
            'typography_company_email',
            'typography_company_phone'
        ) as $typography_key ) {
            $shortcode_settings[$typography_key] = (object) $this->sanitize_typography( $shortcode_settings[$typography_key] ?? array() );
        }
        // Values below end up in CSS classes, file names or query args, so keep them to safe characters.
        foreach ( array(
            'theme',
            'view_type',
            'image_style',
            'imageMode',
            'imageSize',
            'border_style',
            'carousel_navs_style',
            'carousel_dots_style',
            'carousel_dots_position',
            'filters_tab_style',
            'gs_filter_by',
            'social_icon_style',
            'gs_box_bg_color',
            'filter_cat_pos'
        ) as $slug_key ) {
            $shortcode_settings[$slug_key] = preg_replace( '/[^A-Za-z0-9_-]/', '', (string) (( is_scalar( $shortcode_settings[$slug_key] ?? '' ) ? $shortcode_settings[$slug_key] : '' )) );
        }
        // The rating filter style is used to build a template path: only the shipped styles are allowed.
        $allowed_rats_styles = wp_list_pluck( $this->get_filters_rats_tab_styles(), 'value' );
        $shortcode_settings['filters_rats_tab_style'] = ( in_array( $shortcode_settings['filters_rats_tab_style'], $allowed_rats_styles, true ) ? $shortcode_settings['filters_rats_tab_style'] : 'rating-temp-01' );
        $shortcode_settings['pause_on_hover'] = wp_validate_boolean( $shortcode_settings['pause_on_hover'] );
        $shortcode_settings['categories'] = array_values( array_filter( array_map( 'absint', (array) $shortcode_settings['categories'] ) ) );
        $shortcode_settings['tags'] = array_values( array_filter( array_map( 'absint', (array) $shortcode_settings['tags'] ) ) );
        $shortcode_settings['gs_box_bg_color'] = sanitize_text_field( $shortcode_settings['gs_box_bg_color'] );
        $shortcode_settings['gs_box_gradient_bg'] = sanitize_text_field( $shortcode_settings['gs_box_gradient_bg'] );
        $shortcode_settings['gs_slider_move_items'] = sanitize_text_field( $shortcode_settings['gs_slider_move_items'] );
        $shortcode_settings['social_icon_style'] = sanitize_text_field( $shortcode_settings['social_icon_style'] );
        $shortcode_settings['gstm_social_icon_bg_color'] = sanitize_text_field( $shortcode_settings['gstm_social_icon_bg_color'] );
        $shortcode_settings['gstm_social_icon_color'] = sanitize_text_field( $shortcode_settings['gstm_social_icon_color'] );
        $shortcode_settings['gstm_social_icon_hover_bg_color'] = sanitize_text_field( $shortcode_settings['gstm_social_icon_hover_bg_color'] );
        $shortcode_settings['gstm_social_icon_hover_color'] = sanitize_text_field( $shortcode_settings['gstm_social_icon_hover_color'] );
        $shortcode_settings['gstm_social_icon_font_size'] = sanitize_text_field( $shortcode_settings['gstm_social_icon_font_size'] );
        $shortcode_settings['gstm_social_icon_width'] = sanitize_text_field( $shortcode_settings['gstm_social_icon_width'] );
        $shortcode_settings['gstm_social_icon_height'] = sanitize_text_field( $shortcode_settings['gstm_social_icon_height'] );
        $shortcode_settings['popup_hover_icon_font_size'] = sanitize_text_field( $shortcode_settings['popup_hover_icon_font_size'] );
        $shortcode_settings['popup_style'] = sanitize_key( $shortcode_settings['popup_style'] );
        $shortcode_settings['gstm_link_type'] = sanitize_key( $shortcode_settings['gstm_link_type'] ?? 'popup' );
        if ( !in_array( $shortcode_settings['gstm_link_type'], array('popup', 'single_page', 'none'), true ) ) {
            $shortcode_settings['gstm_link_type'] = 'popup';
        }
        $shortcode_settings = array_merge( $shortcode_settings, Pagination::sanitize( $shortcode_settings ), Review_Schema::sanitize( $shortcode_settings ) );
        return (array) $shortcode_settings;
    }

    static function maybe_create_shortcodes_table() {
        global $wpdb;
        // 1.1: same table as 1.0. Sites that saved 1.0 without getting the table are checked once more.
        $gstm_db_version = '1.1';
        $version_key = "{$wpdb->prefix}gstm_db_version";
        if ( get_option( $version_key ) === $gstm_db_version ) {
            return;
            // bail early
        }
        if ( !self::shortcodes_table_exists() ) {
            $sql = "CREATE TABLE IF NOT EXISTS {$wpdb->prefix}gstm_shortcodes (\n                id BIGINT(20) unsigned NOT NULL AUTO_INCREMENT,\n                shortcode_name TEXT NOT NULL,\n                shortcode_settings LONGTEXT NOT NULL,\n                created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,\n                updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,\n                PRIMARY KEY (id)\n            ) ";
            $suppress = $wpdb->suppress_errors( true );
            $created = $wpdb->query( $sql . get_charset() );
            // A wrong DB_CHARSET or DB_COLLATE in wp-config.php makes MySQL refuse the table.
            if ( false === $created ) {
                $wpdb->query( $sql . 'DEFAULT CHARACTER SET utf8mb4' );
            }
            $wpdb->suppress_errors( $suppress );
            // Save the version only once the table is there, so a failed attempt is tried again.
            if ( !self::shortcodes_table_exists() ) {
                return;
            }
            wp_cache_delete( 'gstm_shortcodes', 'gs_testimonials' );
        }
        update_option( $version_key, $gstm_db_version );
    }

    private static function shortcodes_table_exists() {
        global $wpdb;
        $table = $wpdb->prefix . 'gstm_shortcodes';
        $found = $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $wpdb->esc_like( $table ) ) );
        // Some servers store table names in lower case.
        return 0 === strcasecmp( (string) $found, $table );
    }

    public function maybe_heal_shortcodes_settings_once() {
        if ( !current_user_can( 'manage_options' ) ) {
            return;
        }
        $healer_key = 'gstm_shortcodes_settings_healed_v2';
        if ( get_option( $healer_key ) ) {
            return;
        }
        $legacy_prefs = get_option( 'gstm_shortcode_prefs', [] );
        $legacy_single_visibility = [];
        if ( is_array( $legacy_prefs ) && !empty( $legacy_prefs['single_page_visibility_settings'] ) && is_array( $legacy_prefs['single_page_visibility_settings'] ) ) {
            $legacy_single_visibility = $this->validate_single_page_fields_visibility_settings( $legacy_prefs['single_page_visibility_settings'] );
        }
        global $wpdb;
        $table_name = $wpdb->prefix . 'gstm_shortcodes';
        // Ignore if table is unavailable for any reason.
        $table_exists = $wpdb->get_var( $wpdb->prepare( 'SHOW TABLES LIKE %s', $table_name ) );
        if ( $table_exists !== $table_name ) {
            update_option( $healer_key, 1, false );
            return;
        }
        $rows = $wpdb->get_results( "SELECT id, shortcode_settings FROM {$table_name}", ARRAY_A );
        if ( empty( $rows ) ) {
            update_option( $healer_key, 1, false );
            return;
        }
        foreach ( $rows as $row ) {
            $shortcode_id = absint( $row['id'] ?? 0 );
            if ( !$shortcode_id ) {
                continue;
            }
            $raw_settings = $row['shortcode_settings'] ?? '';
            $decoded = json_decode( $raw_settings, true );
            if ( !is_array( $decoded ) ) {
                $decoded = [];
            }
            if ( !empty( $legacy_single_visibility ) && empty( $decoded['single_page_visibility_settings'] ) ) {
                $decoded['single_page_visibility_settings'] = $legacy_single_visibility;
            }
            $existing_get_id = $_GET['id'] ?? null;
            $_GET['id'] = $shortcode_id;
            $normalized = $this->validate_shortcode_settings( $decoded );
            if ( $existing_get_id === null ) {
                unset($_GET['id']);
            } else {
                $_GET['id'] = $existing_get_id;
            }
            $normalized_json = wp_json_encode( $normalized );
            if ( $normalized_json === false || $normalized_json === $raw_settings ) {
                continue;
            }
            $wpdb->update(
                $table_name,
                [
                    'shortcode_settings' => $normalized_json,
                ],
                [
                    'id' => $shortcode_id,
                ],
                ['%s'],
                ['%d']
            );
        }
        wp_cache_delete( 'gstm_shortcodes', 'gs_testimonials' );
        update_option( $healer_key, 1, false );
    }

    public function create_dummy_shortcodes() {
        $Dummy_Data = new Dummy_Data();
        $demo_file = GSTM_PLUGIN_DIR . 'includes/demo-data/shortcodes.json';
        if ( !is_readable( $demo_file ) ) {
            return false;
        }
        $shortcodes = json_decode( file_get_contents( $demo_file ), true );
        $wpdb = self::get_wpdb();
        if ( !$shortcodes || !count( $shortcodes ) ) {
            return;
        }
        foreach ( $shortcodes as $shortcode ) {
            $shortcode_settings = $shortcode['shortcode_settings'];
            $shortcode_settings = ( is_string( $shortcode_settings ) ? json_decode( $shortcode_settings, true ) : $shortcode_settings );
            $shortcode_settings['gstm-demo_data'] = true;
            if ( !empty( $categories = $shortcode_settings['categories'] ?? [] ) ) {
                $shortcode_settings['categories'] = (array) $Dummy_Data->get_taxonomy_ids_by_slugs( 'gs_testimonial_category', $categories );
            }
            if ( !empty( $tags = $shortcode_settings['tags'] ?? [] ) ) {
                $shortcode_settings['tags'] = (array) $Dummy_Data->get_taxonomy_ids_by_slugs( 'gs_testimonial_tag', $tags );
            }
            if ( !empty( $excludeCategories = $shortcode_settings['excludeCategories'] ?? [] ) ) {
                $shortcode_settings['excludeCategories'] = (array) $Dummy_Data->get_taxonomy_ids_by_slugs( 'gs_testimonial_category', $excludeCategories );
            }
            $data = array(
                "shortcode_name"     => $shortcode['shortcode_name'],
                "shortcode_settings" => json_encode( $shortcode_settings ),
                "created_at"         => current_time( 'mysql' ),
                "updated_at"         => current_time( 'mysql' ),
            );
            $wpdb->insert( table_name(), $data, $this->get_db_columns() );
        }
        wp_cache_delete( 'gstm_shortcodes', 'gs_testimonials' );
    }

    public function delete_dummy_shortcodes() {
        $wpdb = self::get_wpdb();
        $table = table_name();
        $wpdb->query( $wpdb->prepare( "DELETE FROM {$table} WHERE shortcode_settings LIKE %s", '%"gstm-demo_data":true%' ) );
        // Delete the shortcode cache
        wp_cache_delete( 'gstm_shortcodes', 'gs_testimonials' );
    }

    /**
     * Get defined database columns.
     * 
     * @since  1.10.14
     * @return array Shortcode table database columns.
     */
    public function get_db_columns() {
        return array(
            'shortcode_name'     => '%s',
            'shortcode_settings' => '%s',
            'created_at'         => '%s',
            'updated_at'         => '%s',
        );
    }

    /**
     * Returns the shortcode by given id.
     * 
     * @since  2.0.12
     * 
     * @param mixed $shortcode_id The shortcode id.
     * @param bool  $is_ajax       Ajax status.
     * 
     * @return array|JSON The shortcode.
     */
    public function _get_shortcode( $shortcode_id, $is_ajax = false ) {
        if ( empty( $shortcode_id ) ) {
            if ( $is_ajax ) {
                wp_send_json_error( __( 'Shortcode ID missing', 'gs-testimonial' ), 400 );
            }
            return false;
        }
        $shortcode = wp_cache_get( 'gstm_shortcode' . $shortcode_id, 'gs_testimonials' );
        // Return the cache if found
        if ( $shortcode !== false ) {
            if ( $is_ajax ) {
                wp_send_json_success( $shortcode );
            }
            return $shortcode;
        }
        $wpdb = self::get_wpdb();
        $tableName = table_name();
        $shortcode = $wpdb->get_row( $wpdb->prepare( "SELECT * FROM {$tableName} WHERE id = %d LIMIT 1", absint( $shortcode_id ) ), ARRAY_A );
        if ( $shortcode ) {
            $shortcode["shortcode_settings"] = json_decode( $shortcode["shortcode_settings"], true );
            $shortcode["shortcode_settings"] = $this->validate_shortcode_settings( $shortcode["shortcode_settings"] );
            wp_cache_add( 'gstm_shortcode' . $shortcode_id, $shortcode, 'gs_testimonials' );
            if ( $is_ajax ) {
                wp_send_json_success( $shortcode );
            }
            return $shortcode;
        }
        if ( $is_ajax ) {
            wp_send_json_error( __( 'No shortcode found', 'gs-testimonial' ), 404 );
        }
        return false;
    }

    public function fetch_shortcodes( $shortcode_ids = [], $is_ajax = false, $minimal = false ) {
        global $wpdb;
        $wpdb = self::get_wpdb();
        $fields = ( $minimal ? 'id, shortcode_name' : '*' );
        $tableName = table_name();
        $error = '';
        if ( empty( $shortcode_ids ) ) {
            $shortcodes = wp_cache_get( 'gstm_shortcodes', 'gs_testimonials' );
            // Older versions could store the short list here: don't use it when settings are needed.
            if ( !$minimal && !empty( $shortcodes ) && !isset( reset( $shortcodes )['shortcode_settings'] ) ) {
                $shortcodes = false;
            }
            if ( $shortcodes === false ) {
                $shortcodes = $wpdb->get_results( "SELECT {$fields} FROM {$tableName} ORDER BY id DESC", ARRAY_A );
                $error = $wpdb->last_error;
                // The short version has no settings, so it must not stand in for the full list.
                if ( '' === $error && !$minimal ) {
                    wp_cache_set( 'gstm_shortcodes', $shortcodes, 'gs_testimonials' );
                }
            }
        } else {
            $how_many = count( $shortcode_ids );
            $placeholders = array_fill( 0, $how_many, '%d' );
            $format = implode( ', ', $placeholders );
            $query = "SELECT {$fields} FROM {$tableName} WHERE id IN({$format})";
            $shortcodes = $wpdb->get_results( $wpdb->prepare( $query, $shortcode_ids ), ARRAY_A );
            $error = $wpdb->last_error;
        }
        // check for database error
        if ( '' !== $error ) {
            // Only the builder's own request may end here: anywhere else this would stop the whole page.
            if ( $is_ajax ) {
                wp_send_json_error( sprintf( __( 'Database Error: %s' ), $error ) );
            }
            return [];
        }
        if ( $is_ajax ) {
            wp_send_json_success( $shortcodes );
        }
        return $shortcodes;
    }

}