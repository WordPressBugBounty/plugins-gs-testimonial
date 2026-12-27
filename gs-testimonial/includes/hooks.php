<?php

namespace GSTM;

if (!defined('ABSPATH')) exit;

class Hooks {

    public function __construct() {
        add_action( 'in_admin_header', [$this, 'disable_admin_notices'], PHP_INT_MAX );
        add_filter( 'admin_post_thumbnail_html', [ $this, 'img_size_note' ], 10, 3 );
        add_filter( 'plugin_action_links_' . plugin_basename(GSTM_PLUGIN_FILE), [ $this, 'pro_link' ] );
        add_action( 'init', [ $this, 'plugin_update_version' ], 0 );
        add_action( 'plugins_loaded', [ $this, 'plugin_loaded' ] );
        add_action( 'init', [ $this, 'gs_flush_rewrite_rules' ] );
        add_action( 'plugins_loaded', [ $this, 'i18n'] );
        add_filter( 'jetpack_content_options_featured_image_exclude_cpt', [$this, 'jetpack__featured_image_exclude_cpt']);
        add_filter( 'single_template', [ $this, 'single_template' ], -1 );
        add_filter( 'body_class', [ $this, 'single_body_class' ] );
        add_action( 'wp_enqueue_scripts', [ $this, 'single_enqueue_shortcode_assets' ], 10001 );

        // The scripts a page needs differ between Free and Pro, so build the saved lists again.
        gstm_fs()->add_action( 'after_license_change', function () {
            gsTestimonialAssetGenerator()->assets_purge_all();
        } );

        register_activation_hook( GSTM_PLUGIN_FILE, [ $this, 'plugin_activate' ] );
        add_action( 'admin_init', [ $this, 'maybe_redirect_to_welcome' ] );
        add_action( 'current_screen', [ $this, 'set_hidden_page_title' ] );
    }

    /**
     * Freemius registers its Pricing page without a parent menu when the item is hidden,
     * so WordPress finds no title for it and admin-header.php passes null to strip_tags()
     * (a deprecation notice on PHP 8.1+). Give that page a title before the header loads.
     */
    public function set_hidden_page_title() {
        global $title;

        if ( ! empty( $title ) || empty( $_GET['page'] ) ) return; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

        // Only the Freemius Pricing page: other pages get their title from their menu item.
        if ( 'gs-testimonial-pricing' !== sanitize_key( wp_unslash( $_GET['page'] ) ) ) return; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

        $title = __( 'Solid Testimonials Pricing', 'gs-testimonial' );
    }

    function jetpack__featured_image_exclude_cpt( $excluded_post_types ) {
        return array_merge( $excluded_post_types, ['gs_testimonial'] );
    }

    public function single_template( $template ) {
        global $post;

        if ( $post && 'gs_testimonial' === $post->post_type && gstm_is_single_page_enabled() ) {
            $custom = Template_Loader::locate_template( 'gs-testimonial-template-single.php' );

            if ( $custom && ! is_wp_error( $custom ) ) {
                return $custom;
            }
        }

        return $template;
    }

    public function single_body_class( $classes ) {
        if ( is_singular( 'gs_testimonial' ) && gstm_is_single_page_enabled() ) {
            $classes[] = 'gstm-single-testimonial-page';
            $classes[] = 'gstm-single-style-' . sanitize_html_class( gstm_get_active_single_page_style() );
            // Single page look: the refreshed design unless Preferences keep the original one.
            $classes[] = ( 'classic' === plugin()->builder->get( 'single_page_look', 'modern' ) ) ? 'gstm-single-classic' : 'gstm-single-modern';

            if ( ! empty( $_GET['gstm_single_preview'] ) ) {
                $classes[] = 'gstm-single-preview-page';
            }
        }

        return $classes;
    }

    public function single_enqueue_shortcode_assets() {
        if ( ! is_singular( 'gs_testimonial' ) || ! gstm_is_single_page_enabled() ) {
            return;
        }

        $context = gstm_get_single_page_shortcode_context();
        if ( empty( $context['settings'] ) ) {
            return;
        }

        $settings = $context['settings'];
        if ( empty( $settings['id'] ) ) {
            $settings['id'] = ! empty( $context['id'] ) ? absint( $context['id'] ) : 0;
        }

        $css = gsTestimonialAssetGenerator()->get_shortcode_custom_css( $settings );
        if ( $css ) {
            gsTestimonialAssetGenerator()->wp_add_inline_style( $css );
        }
    }

    function disable_admin_notices( ) {
        global $parent_file;
        if ( $parent_file != 'edit.php?post_type=gs_testimonial' ) return;
        remove_all_actions( 'network_admin_notices' );
        remove_all_actions( 'user_admin_notices' );
        remove_all_actions( 'admin_notices' );
        remove_all_actions( 'all_admin_notices' );
    }
    
    public function img_size_note( $content, $post_id = 0, $thumbnail_id = null ) {

        // Use the post id: the box is redrawn over AJAX after an image is set or removed.
        if ( 'gs_testimonial' !== get_post_type( $post_id ) ) return $content;

        $min_size = 400;
        $size     = sprintf( '<strong>%1$d&nbsp;&times;&nbsp;%1$d&nbsp;px</strong>', $min_size );

        // No image yet: show the guideline.
        if ( (int) $thumbnail_id <= 0 ) {
            return $content . $this->img_note( sprintf(
                /* translators: %s: minimum photo size, e.g. 400 × 400 px */
                esc_html__( 'Use a square photo, at least %s, so it stays sharp and lines up with other reviewers on every screen.', 'gs-testimonial' ),
                $size
            ) );
        }

        $meta   = wp_get_attachment_metadata( $thumbnail_id );
        $width  = is_array( $meta ) && ! empty( $meta['width'] ) ? (int) $meta['width'] : 0;
        $height = is_array( $meta ) && ! empty( $meta['height'] ) ? (int) $meta['height'] : 0;

        // Size unknown (e.g. SVG), or the image fits: nothing to say.
        if ( ! $width || ! $height ) return $content;

        $is_square = abs( $width - $height ) <= max( $width, $height ) * 0.05;

        if ( $is_square && min( $width, $height ) >= $min_size ) return $content;

        return $content . $this->img_note( sprintf(
            /* translators: 1: current image size, e.g. 1536 × 1024 px, 2: recommended size, e.g. 400 × 400 px */
            esc_html__( 'This image is %1$s. A square photo of at least %2$s looks best and lines up with other reviewers.', 'gs-testimonial' ),
            sprintf( '<strong>%d&nbsp;&times;&nbsp;%d&nbsp;px</strong>', $width, $height ),
            $size
        ), 'warning' );
    }

    private function img_note( $text, $type = 'info' ) {

        $icon = 'warning' === $type ? 'dashicons-warning' : 'dashicons-info-outline';

        return sprintf(
            '<p class="gstm-img-note gstm-img-note--%s"><span class="dashicons %s" aria-hidden="true"></span><span>%s</span></p>',
            esc_attr( $type ),
            esc_attr( $icon ),
            $text
        );
    }
    
    function pro_link($gstm_links) {
        $gstm_links[] = '<a href="https://www.gsplugins.com/wordpress-plugins" target="_blank">GS Plugins</a>';
        return $gstm_links;
    }
    
    public function plugin_update_version() {
    
        $old_version = get_option('gs_testimonial_plugin_version');
    
        if (GSTM_VERSION === $old_version) return;
    
        update_option('gs_testimonial_plugin_version', GSTM_VERSION);
    
        plugin()->builder->maybe_upgrade_data($old_version);

        gsTestimonialAssetGenerator()->assets_purge_all();
        delete_option('gs_testimonial_plugin_permalinks_flushed');
        
    }
    
    // Plugin On Activation
    function plugin_activate() {
        // Divi reads the shortcodes in this same request, so the table has to be there already
        Builder::maybe_create_shortcodes_table();

        update_option( 'gstm_activation_redirect', 1 );
        plugin()->cpt->register();
        flush_rewrite_rules();
        gsTestimonialAssetGenerator()->assets_purge_all();
    }
    
    /**
     * Open the Welcome page once, right after the plugin is activated. While Freemius
     * still needs the opt-in answer it shows that screen first, then sends people to
     * the Welcome page itself (its 'first-path').
     */
    public function maybe_redirect_to_welcome() {

        if ( ! get_option( 'gstm_activation_redirect' ) ) return;

        delete_option( 'gstm_activation_redirect' );

        if ( wp_doing_ajax() || is_network_admin() || isset( $_GET['activate-multi'] ) ) return;
        if ( ! current_user_can( 'publish_pages' ) || gstm_fs()->is_activation_mode() ) return;

        wp_safe_redirect( Welcome::get_page_url() );
        exit;
    }

    // Plugin On Loaded
    function plugin_loaded() {
        Builder::maybe_create_shortcodes_table();
    }
    
    // Reset Permalinks
    function gs_flush_rewrite_rules() {
        if ( ! get_option('gs_testimonial_plugin_permalinks_flushed') ) {
            flush_rewrite_rules();
            update_option('gs_testimonial_plugin_permalinks_flushed', 1);
        }
    }
    
    // Load translations
    function i18n() {
        load_plugin_textdomain('gs-testimonial', false, dirname(plugin_basename(GSTM_PLUGIN_FILE)) . '/languages');
    }
}
