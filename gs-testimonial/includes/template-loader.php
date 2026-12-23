<?php

namespace GSTM;
/**
 * Protect direct access
 */
if ( ! defined( 'ABSPATH' ) ) exit;


if ( ! class_exists( __NAMESPACE__ . '\\Template_Loader' ) ) {

    final class Template_Loader {

        private static $template_path = '';

        private static $theme_path = '';

        private static $child_theme_path = '';

        // These were Pro templates before. Copies in a theme's pro/ folder still work.
        private static $moved_from_pro = [ 'gs-grid-template-05.php', 'gs-grid-template-09.php', 'gs-grid-template-12.php' ];
        
        public function __construct() {

            self::$template_path = GSTM_PLUGIN_DIR . 'templates/';

            add_action( 'init', [$this, 'set_theme_template_path'] );

        }

        public function set_theme_template_path() {

            $dir = apply_filters( 'gs_testimonial_templates_folder', 'solid-testimonials' );

            if ( $dir ) {
                $dir = '/' . trailingslashit( ltrim( $dir, '/\\' ) );
                self::$theme_path = get_template_directory() . $dir;

                if ( is_child_theme() ) {
                    self::$child_theme_path = get_stylesheet_directory() . $dir;
                }
            }

        }

        public static function locate_template( $template_file ) {

            // Default path
            $path = self::$template_path;

            // Check requested file exist and has content (fallback to default popup style for empty/missing Pro popup files)
            $file_to_check = $path . $template_file;
            if ( ! file_exists( $file_to_check ) || filesize( $file_to_check ) === 0 ) {
                if ( preg_match( '/^pro\/popup\/gs-popup-style-\d+\.php$/', $template_file ) ) {
                    $template_file = 'pro/popup/gs-popup-style-default.php';
                    $file_to_check = $path . $template_file;
                } else {
                    return new \WP_Error( 'gs_testimonial_template_not_found', __( 'Template file not found - GS Plugins', 'gs-testimonial' ) );
                }
            }

            $names = [ $template_file ];

            // The old copies include files that only Pro has.
            if ( in_array( $template_file, self::$moved_from_pro, true ) && gstm_fs()->can_use_premium_code() ) {
                $names[] = 'pro/' . $template_file;
            }

            // Override default template if exist from child theme, then from theme
            foreach ( [ is_child_theme() ? self::$child_theme_path : '', self::$theme_path ] as $dir ) {
                foreach ( $names as $name ) {
                    if ( $dir && file_exists( $dir . $name ) ) return $dir . $name;
                }
            }

            return $path . $template_file;

        }
    }
}
