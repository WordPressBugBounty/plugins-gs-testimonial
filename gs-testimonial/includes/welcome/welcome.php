<?php
namespace GSTM;

/**
 * Protect direct access
 */
if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Welcome page shown on activation and under the Solid Testimonials menu.
 */
class Welcome {

    const PAGE_SLUG = 'gs-testimonial-welcome';

    public function __construct() {
        // Just before Help & Usage, which the common pages add at priority 500.
        add_action( 'admin_menu', [ $this, 'register_sub_menu' ], 499 );
        add_action( 'admin_enqueue_scripts', [ $this, 'enqueue_scripts' ] );
        add_action( 'admin_head', [ $this, 'menu_styles' ] );
    }

    /**
     * The crown on the Go Pro menu item, on every admin screen.
     */
    public function menu_styles() {

        if ( gstm_fs()->is_paying_or_trial() ) return;

        $crown = "url(\"data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3E%3Cpath fill='%23f5c542' d='M1.7 11.7h12.6l-1.2-6.3-3.1 2.5L8 3.4 6 7.9 2.9 5.4l-1.2 6.3z'/%3E%3Cpath fill='%23f5c542' d='M1.5 11.8h13v1.6c0 .3-.3.6-.6.6H2.1c-.3 0-.6-.3-.6-.6v-1.6z'/%3E%3Ccircle fill='%23ffe08a' cx='8' cy='3.4' r='1'/%3E%3C/svg%3E\") center/contain no-repeat";

        echo '<style>'
            . '#menu-posts-gs_testimonial .wp-submenu a[href*="gst-shortcodes#/go-pro"]{color:#c7cdfb;font-weight:600;}'
            . '#menu-posts-gs_testimonial .wp-submenu .gstm-go-pro{display:inline-flex;gap:6px;}'
            . '#menu-posts-gs_testimonial .wp-submenu .gstm-go-pro:before{content:"";width:14px;height:14px;background:' . $crown . ';filter:drop-shadow(0 0 3px rgba(245,197,66,.55));}'
            . '#menu-posts-gs_testimonial .wp-submenu a:hover .gstm-go-pro,#menu-posts-gs_testimonial .wp-submenu .current .gstm-go-pro{color:#e0e4ff;}'
            . '@media (prefers-reduced-motion:no-preference){#menu-posts-gs_testimonial .wp-submenu .gstm-go-pro:before{animation:gstm-go-pro-pulse 2.2s ease-in-out infinite;}}'
            . '@keyframes gstm-go-pro-pulse{0%,100%{transform:scale(1);filter:drop-shadow(0 0 2px rgba(245,197,66,.35))}50%{transform:scale(1.12);filter:drop-shadow(0 0 5px rgba(245,197,66,.8))}}'
            . '</style>';
    }

    public function register_sub_menu() {
        add_submenu_page(
            'edit.php?post_type=gs_testimonial', __( 'Welcome to Solid Testimonials', 'gs-testimonial' ), __( 'Welcome', 'gs-testimonial' ), 'publish_pages', self::PAGE_SLUG, [ $this, 'view' ]
        );

        if ( ! gstm_fs()->is_paying_or_trial() ) {
            // The Go Pro screen is a route of the shortcode builder app, like Install Demo and Import & Export.
            add_submenu_page(
                'edit.php?post_type=gs_testimonial',
                __( 'Go Pro', 'gs-testimonial' ),
                '<span class="gstm-go-pro">' . esc_html__( 'Go Pro', 'gs-testimonial' ) . '</span>',
                'manage_options',
                'gst-shortcodes#/go-pro',
                [ plugin()->builder, 'view' ]
            );
        }
    }

    public function enqueue_scripts( $hook ) {

        if ( $hook !== 'gs_testimonial_page_' . self::PAGE_SLUG ) return;

        wp_enqueue_style( 'gstm-welcome', GSTM_PLUGIN_URI . '/assets/admin/css/welcome.min.css', [], GSTM_VERSION );
        wp_enqueue_script( 'gstm-welcome', GSTM_PLUGIN_URI . '/assets/admin/js/welcome.min.js', [], GSTM_VERSION, true );
    }

    public function view() {
        $releases = $this->get_changelog();
        include GSTM_PLUGIN_DIR . 'includes/welcome/view.php';
    }

    public static function get_page_url() {
        return admin_url( 'edit.php?post_type=gs_testimonial&page=' . self::PAGE_SLUG );
    }

    /**
     * Parse the latest releases from the Changelog section of readme.txt.
     */
    public function get_changelog( $limit = 5 ) {

        $file = GSTM_PLUGIN_DIR . 'readme.txt';

        if ( ! is_readable( $file ) ) return [];

        $readme = file_get_contents( $file );
        $start  = strpos( $readme, '== Changelog ==' );

        if ( false === $start ) return [];

        $section = substr( $readme, $start + strlen( '== Changelog ==' ) );
        $end     = strpos( $section, "\n== " );

        if ( false !== $end ) $section = substr( $section, 0, $end );

        return $this->parse_releases( $section, $limit );
    }

    /**
     * Reads version headings in any of the formats readme.txt uses:
     *   "= Version 3.3.11 - Nov 5, 2026 =", "= Version 3.2.8 [23rd Oct 24] =" or "= Version 1.8.2 =",
     * each followed by "* [Fixed]: Text." lines (the [Tag] part is optional).
     * Anything before the first version heading is skipped.
     */
    private function parse_releases( $text, $limit ) {

        $releases = [];

        foreach ( preg_split( '/\r\n|\r|\n/', $text ) as $line ) {

            $line = trim( $line );

            if ( preg_match( '/^=\s*(?:Version\s+)?(\d[\w.]*)\s*(?:(?:-|–|—)\s*(.+?)|\[(.+?)\])?\s*=$/iu', $line, $match ) ) {

                if ( count( $releases ) >= $limit ) break;

                $date = '';
                if ( ! empty( $match[2] ) ) {
                    $date = $match[2];
                } elseif ( ! empty( $match[3] ) ) {
                    $date = $match[3];
                }

                $releases[] = [
                    'version' => $match[1],
                    'date'    => trim( $date ),
                    'items'   => [],
                ];

                continue;
            }

            if ( empty( $releases ) || ! preg_match( '/^[\*\-]\s*(?:\[([^\]]+)\]\s*:?\s*)?(.+)$/', $line, $match ) ) continue;

            $releases[ count( $releases ) - 1 ]['items'][] = [
                'tag'  => trim( $match[1] ),
                'text' => trim( $match[2] ),
            ];
        }

        return $releases;
    }

    /**
     * Escape a changelog line and convert the readme's **bold** and *italic* markup.
     */
    public static function format_changelog_text( $text ) {
        $text = esc_html( $text );
        $text = preg_replace( '/\*\*(.+?)\*\*/', '<strong>$1</strong>', $text );
        $text = preg_replace( '/\*(.+?)\*/', '<em>$1</em>', $text );
        return $text;
    }

}
