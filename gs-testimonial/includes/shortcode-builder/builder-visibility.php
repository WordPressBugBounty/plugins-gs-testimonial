<?php

namespace GSTM;

if (!defined('ABSPATH')) exit;

trait Builder_Visibility
{
    public function get_card_visibility_defaults($theme = '',$shortcode_id = 0)
    {

        $shortcode_id = absint($shortcode_id);
        $order_data   = get_option('gstm_card_visibility_' . $shortcode_id, []);

        $fields = [
            'gstm_card_title' => [
                'translation_key'  => 'gstm-card-title',
                'desktop'          => true,
                'tablet'           => true,
                'mobile_landscape' => true,
                'mobile'           => true,
            ],
            'gstm_card_description' => [
                'translation_key'  => 'gstm-card-description',
                'desktop'          => true,
                'tablet'           => true,
                'mobile_landscape' => true,
                'mobile'           => true,
            ],
            'gstm_card_ratings' => [
                'translation_key'  => 'gstm-card-ratings',
                'desktop'          => true,
                'tablet'           => true,
                'mobile_landscape' => true,
                'mobile' => true,
            ],
            'gstm_card_social_icons' => [
                'translation_key'  => 'gstm-card-social-icons',
                'desktop'          => true,
                'tablet'           => true,
                'mobile_landscape' => true,
                'mobile' => true,
            ],
            'gstm_card_reviewer_name' => [
                'translation_key' => 'gstm-card-reviewer-name',
                'desktop'         => true,
                'tablet'          => true,
                'mobile_landscape'=> true,
                'mobile'          => true,
            ],
            'gstm_card_reviewer_image'  => [
                'translation_key'  => 'gstm-card-reviewer-image',
                'desktop'          => true,
                'tablet'           => true,
                'mobile_landscape' => true,
                'mobile'           => true,
            ],
            'gstm_card_reviewer_designation' => [
                'translation_key' => 'gstm-card-reviewer-designation',
                'desktop'         => true,
                'tablet'          => true,
                'mobile_landscape'=> true,
                'mobile'          => true,
            ],
            'gstm_card_company_name' => [
                'translation_key' => 'gstm-card-company-name',
                'desktop'         => true,
                'tablet'          => true,
                'mobile_landscape'=> true,
                'mobile'          => true,
            ],
            'gstm_card_company_image' => [
                'translation_key' => 'gstm-card-company-image',
                'desktop'         => true,
                'tablet'          => true,
                'mobile_landscape'=> true,
                'mobile'          => true,
            ],
            'gstm_card_mobile' => [
                'translation_key' => 'gstm-card-mobile',
                'desktop'         => true,
                'tablet'          => true,
                'mobile_landscape'=> true,
                'mobile'          => true,
            ],
            'gstm_card_email' => [
                'translation_key' => 'gstm-card-email',
                'desktop'         => true,
                'tablet'          => true,
                'mobile_landscape'=> true,
                'mobile'          => true,
            ],
            'gstm_card_address' => [
                'translation_key' => 'gstm-card-address',
                'desktop'         => true,
                'tablet'          => true,
                'mobile_landscape'=> true,
                'mobile'          => true,
            ],
            'gstm_card_website' => [
                'translation_key' => 'gstm-card-website-url',
                'desktop'         => true,
                'tablet'          => true,
                'mobile_landscape'=> true,
                'mobile'          => true,
            ],
            'gstm_card_bg_icon' => [
                'translation_key' => 'gstm-card-bg-icon',
                'desktop'         => true,
                'tablet'          => true,
                'mobile_landscape'=> true,
                'mobile'          => true,
            ],
        ];

        if (is_array($order_data) && !empty($order_data)) {
            $clean_order_data = [];
            foreach ($order_data as $key => $val) {
                if (isset($fields[$key]) && is_array($val)) {
                    $clean_order_data[$key] = array_merge($fields[$key], $val);
                }
            }
            if (!empty($clean_order_data)) {
                foreach ($fields as $key => $default_val) {
                    if (!isset($clean_order_data[$key])) {
                        $clean_order_data[$key] = $default_val;
                    }
                }
                return $clean_order_data;
            }
        }

        $theme = isset($theme) ? trim((string) $theme) : '';

        return $fields;
    }

    public function get_popup_visibility_defaults($shortcode_id = 0)
    {

        $shortcode_id = absint($shortcode_id);
        $order_data = get_option('gstm_popup_visibility_order_' . $shortcode_id, []);

        $fields = [
            'gstm_logo' => [
                'translation_key'  => 'gstm-company-logo',
                'desktop'          => true,
                'tablet'           => true,
                'mobile_landscape' => true,
                'mobile'           => true,
            ],
            'gstm_title' => [
                'translation_key'  => 'gstm-title',
                'desktop'          => true,
                'tablet'           => true,
                'mobile_landscape' => true,
                'mobile'           => true,
            ],
            'gstm_description' => [
                'translation_key'  => 'gstm-description',
                'desktop'          => true,
                'tablet'           => true,
                'mobile_landscape' => true,
                'mobile'           => true,
            ],
            'gstm_ratings' => [
                'translation_key'  => 'gstm-ratings',
                'desktop'          => true,
                'tablet'           => true,
                'mobile_landscape' => true,
                'mobile' => true,
            ],
            'gstm_reviewer_image'  => [
                'translation_key'  => 'gstm-reviewer-image',
                'desktop'          => true,
                'tablet'           => true,
                'mobile_landscape' => true,
                'mobile'           => true,
            ],
            'gstm_reviewer_name' => [
                'translation_key' => 'gstm-reviewer-name',
                'desktop'         => true,
                'tablet'          => true,
                'mobile_landscape'=> true,
                'mobile'          => true,
            ],
            'gstm_reviewer_designation' => [
                'translation_key' => 'gstm-reviewer-designation',
                'desktop'         => true,
                'tablet'          => true,
                'mobile_landscape'=> true,
                'mobile'          => true,
            ],
            'gstm_company_name' => [
                'translation_key' => 'gstm-company-name',
                'desktop'         => true,
                'tablet'          => true,
                'mobile_landscape'=> true,
                'mobile'          => true,
            ],
            'gstm_mobile' => [
                'translation_key' => 'gstm-mobile',
                'desktop'         => true,
                'tablet'          => true,
                'mobile_landscape'=> true,
                'mobile'          => true,
            ],
            'gstm_email' => [
                'translation_key' => 'gstm-email',
                'desktop'         => true,
                'tablet'          => true,
                'mobile_landscape'=> true,
                'mobile'          => true,
            ],
            'gstm_address' => [
                'translation_key' => 'gstm-address',
                'desktop'         => true,
                'tablet'          => true,
                'mobile_landscape'=> true,
                'mobile'          => true,
            ],
            'gstm_website' => [
                'translation_key' => 'gstm-website-url',
                'desktop'         => true,
                'tablet'          => true,
                'mobile_landscape'=> true,
                'mobile'          => true,
            ],
            'gstm_publish_date' => [
                'translation_key' => 'gstm-publish-date',
                'desktop'         => true,
                'tablet'          => true,
                'mobile_landscape'=> true,
                'mobile'          => true,
            ],
            'gstm_social_icons' => [
                'translation_key' => 'gstm-social-icons',
                'desktop'         => true,
                'tablet'          => true,
                'mobile_landscape'=> true,
                'mobile'          => true,
            ]
        ];

        if (is_array($order_data) && !empty($order_data)) {
            $clean_order_data = [];
            foreach ($order_data as $key => $val) {
                if (isset($fields[$key]) && is_array($val)) {
                    $clean_order_data[$key] = array_merge($fields[$key], $val);
                }
            }
            if (!empty($clean_order_data)) {
                foreach ($fields as $key => $default_val) {
                    if (!isset($clean_order_data[$key])) {
                        $clean_order_data[$key] = $default_val;
                    }
                }
                return $clean_order_data;
            }
        }

        return $fields;
    }

    public function get_single_page_visibility_defaults($shortcode_id = 0)
    {

        $shortcode_id = absint($shortcode_id);
        $order_data = get_option('gstm_single_page_visibility_order_' . $shortcode_id, []);

        if ( empty( $order_data ) && $shortcode_id ) {
            $order_data = get_option('gstm_single_page_visibility_order', []);
        }

        $fields = [
            'gstm_logo' => [
                'translation_key'  => 'gstm-company-logo',
                'desktop'          => true,
                'tablet'           => true,
                'mobile_landscape' => true,
                'mobile'           => true,
            ],
            'gstm_title' => [
                'translation_key'  => 'gstm-title',
                'desktop'          => true,
                'tablet'           => true,
                'mobile_landscape' => true,
                'mobile'           => true,
            ],
            'gstm_description' => [
                'translation_key'  => 'gstm-description',
                'desktop'          => true,
                'tablet'           => true,
                'mobile_landscape' => true,
                'mobile'           => true,
            ],
            'gstm_ratings' => [
                'translation_key'  => 'gstm-ratings',
                'desktop'          => true,
                'tablet'           => true,
                'mobile_landscape' => true,
                'mobile'           => true,
            ],
            'gstm_reviewer_image' => [
                'translation_key'  => 'gstm-reviewer-image',
                'desktop'          => true,
                'tablet'           => true,
                'mobile_landscape' => true,
                'mobile'           => true,
            ],
            'gstm_reviewer_name' => [
                'translation_key' => 'gstm-reviewer-name',
                'desktop'         => true,
                'tablet'          => true,
                'mobile_landscape'=> true,
                'mobile'          => true,
            ],
            'gstm_reviewer_designation' => [
                'translation_key' => 'gstm-reviewer-designation',
                'desktop'         => true,
                'tablet'          => true,
                'mobile_landscape'=> true,
                'mobile'          => true,
            ],
            'gstm_company_name' => [
                'translation_key' => 'gstm-company-name',
                'desktop'         => true,
                'tablet'          => true,
                'mobile_landscape'=> true,
                'mobile'          => true,
            ],
            'gstm_mobile' => [
                'translation_key' => 'gstm-mobile',
                'desktop'         => true,
                'tablet'          => true,
                'mobile_landscape'=> true,
                'mobile'          => true,
            ],
            'gstm_email' => [
                'translation_key' => 'gstm-email',
                'desktop'         => true,
                'tablet'          => true,
                'mobile_landscape'=> true,
                'mobile'          => true,
            ],
            'gstm_address' => [
                'translation_key' => 'gstm-address',
                'desktop'         => true,
                'tablet'          => true,
                'mobile_landscape'=> true,
                'mobile'          => true,
            ],
            'gstm_website' => [
                'translation_key' => 'gstm-website-url',
                'desktop'         => true,
                'tablet'          => true,
                'mobile_landscape'=> true,
                'mobile'          => true,
            ],
            'gstm_publish_date' => [
                'translation_key' => 'gstm-publish-date',
                'desktop'         => true,
                'tablet'          => true,
                'mobile_landscape'=> true,
                'mobile'          => true,
            ],
            'gstm_social_icons' => [
                'translation_key' => 'gstm-social-icons',
                'desktop'         => true,
                'tablet'          => true,
                'mobile_landscape'=> true,
                'mobile'          => true,
            ],
        ];

        if (is_array($order_data) && !empty($order_data)) {
            $clean_order_data = [];
            foreach ($order_data as $key => $val) {
                if (isset($fields[$key]) && is_array($val)) {
                    $clean_order_data[$key] = array_merge($fields[$key], $val);
                }
            }
            if (!empty($clean_order_data)) {
                foreach ($fields as $key => $default_val) {
                    if (!isset($clean_order_data[$key])) {
                        $clean_order_data[$key] = $default_val;
                    }
                }
                return $clean_order_data;
            }
        }

        return $fields;
    }

    /**
     * Reorder visibility settings using saved drag-order option (per shortcode + context).
     *
     * @param array  $settings     Validated settings.
     * @param int    $shortcode_id Shortcode ID.
     * @param string $context      popup|single_page|card
     * @return array
     */
    private function reorder_visibility_settings( $settings, $shortcode_id, $context = 'popup' ) {
        if ( ! is_array( $settings ) || ! $shortcode_id ) {
            return $settings;
        }

        $option_prefixes = array(
            'popup'       => 'gstm_popup_visibility_order_',
            'single_page' => 'gstm_single_page_visibility_order_',
            'card'        => 'gstm_card_visibility_',
        );

        if ( empty( $option_prefixes[ $context ] ) ) {
            return $settings;
        }

        $order_data = get_option( $option_prefixes[ $context ] . absint( $shortcode_id ), array() );
        if ( empty( $order_data ) || ! is_array( $order_data ) ) {
            return $settings;
        }

        $reordered = array();
        foreach ( array_keys( $order_data ) as $key ) {
            if ( array_key_exists( $key, $settings ) ) {
                $reordered[ $key ] = $settings[ $key ];
            }
        }

        foreach ( $settings as $key => $value ) {
            if ( ! array_key_exists( $key, $reordered ) ) {
                $reordered[ $key ] = $value;
            }
        }

        return $reordered;
    }

    /**
     * Normalize one visibility field row.
     *
     * @param array $setting        Raw field settings.
     * @param array $default_values Default field settings.
     * @return array
     */
    private function normalize_visibility_field( $setting, $default_values ) {
        if ( ! is_array( $setting ) ) {
            $setting = array();
        }

        if ( array_key_exists( 'translation_key', $setting ) ) {
            unset( $setting['translation_key'] );
        }

        $setting = shortcode_atts( $default_values, $setting );
        $setting['desktop']          = wp_validate_boolean( $setting['desktop'] ?? false );
        $setting['tablet']           = wp_validate_boolean( $setting['tablet'] ?? false );
        $setting['mobile_landscape'] = wp_validate_boolean( $setting['mobile_landscape'] ?? false );
        $setting['mobile']           = wp_validate_boolean( $setting['mobile'] ?? false );

        return $setting;
    }

    public function validate_card_fields_visibility_settings($settings,$theme, $shortcode_id = 0)
    {
        $shortcode_id = absint( $shortcode_id );
        $visibility_defaults = $this->get_card_visibility_defaults($theme, $shortcode_id);
        if (!is_array($settings)) {
            return $visibility_defaults;
        }

        $validated = array();

        foreach ($settings as $setting_key => $setting) {
            if (!isset($visibility_defaults[$setting_key]) || !is_array($visibility_defaults[$setting_key])) {
                continue;
            }

            $validated[ $setting_key ] = $this->normalize_visibility_field( $setting, $visibility_defaults[ $setting_key ] );
        }

        foreach ( $visibility_defaults as $key => $default_val ) {
            if ( ! isset( $validated[ $key ] ) ) {
                $validated[ $key ] = $default_val;
            }
        }

        return $this->reorder_visibility_settings( $validated, $shortcode_id, 'card' );
    }

    public function validate_popup_fields_visibility_settings($settings, $shortcode_id = 0)
    {
        $shortcode_id = absint( $shortcode_id );
        $visibility_defaults = $this->get_popup_visibility_defaults( $shortcode_id );
        if (!is_array($settings) || empty($settings)) {
            return $visibility_defaults;
        }

        $validated = array();

        foreach ($settings as $setting_key => $setting) {
            if (!isset($visibility_defaults[$setting_key]) || !is_array($visibility_defaults[$setting_key])) {
                continue;
            }

            $validated[ $setting_key ] = $this->normalize_visibility_field( $setting, $visibility_defaults[ $setting_key ] );
        }

        foreach ( $visibility_defaults as $key => $default_val ) {
            if ( ! isset( $validated[ $key ] ) ) {
                $validated[ $key ] = $default_val;
            }
        }

        return $this->reorder_visibility_settings( $validated, $shortcode_id, 'popup' );
    }

    public function validate_single_page_fields_visibility_settings($settings, $shortcode_id = 0)
    {
        $shortcode_id = absint( $shortcode_id );
        $visibility_defaults = $this->get_single_page_visibility_defaults( $shortcode_id );
        if (!is_array($settings) || empty($settings)) {
            return $visibility_defaults;
        }

        $validated = array();

        foreach ($settings as $setting_key => $setting) {
            if (!isset($visibility_defaults[$setting_key]) || !is_array($visibility_defaults[$setting_key])) {
                continue;
            }

            $validated[ $setting_key ] = $this->normalize_visibility_field( $setting, $visibility_defaults[ $setting_key ] );
        }

        foreach ( $visibility_defaults as $key => $default_val ) {
            if ( ! isset( $validated[ $key ] ) ) {
                $validated[ $key ] = $default_val;
            }
        }

        return $this->reorder_visibility_settings( $validated, $shortcode_id, 'single_page' );
    }
}
