<?php

namespace GSTM;

// if direct access than exit the file.
defined( 'ABSPATH' ) || exit;
/**
 * Handles plugin shortcode.
 *
 * @since 1.0.0
 */
class Shortcode {
    /**
     * Class constructor
     *
     * @since 1.0.0
     */
    public function __construct() {
        add_shortcode( 'gs_testimonial', [$this, 'render'] );
    }

    /**
     * Render the shortcode.
     *
     * @since 1.0.0
     *
     * @param  array        $atts Shortcode attributes.
     * 
     * @return string       Shortcode output.
     */
    public function render( $atts ) {
        if ( !is_array( $atts ) ) {
            $atts = [];
        }
        if ( empty( $atts['id'] ) ) {
            return __( 'No shortcode ID found', 'gs-testimonial' );
        }
        $shortcode_id = sanitize_key( $atts['id'] );
        // Preview reads unsaved settings from a transient, so it is for admins only.
        // Only the builder's own preview request may read a temporary key (gstm_<random>).
        $is_preview = !empty( $atts['preview'] ) && current_user_can( 'manage_options' ) && 0 === strpos( $shortcode_id, 'gstm_' ) && plugin()->builder->is_gstm_shortcode_preview();
        $settings = (array) $this->get_shortcode_settings( $shortcode_id, $is_preview );
        return $this->render_settings( $settings, $shortcode_id, $is_preview );
    }

    /**
     * Render a Testimonials block that carries its own settings instead of a saved shortcode.
     *
     * @param  array  $block_settings Clean settings from Block_Settings::sanitize().
     * @param  int    $post_id        Show only this testimonial.
     * @return string
     */
    public function render_block( $block_settings, $post_id = 0 ) {
        // The id ties the generated CSS to this block. Blocks with equal settings share it.
        $block_id = 'b' . substr( md5( wp_json_encode( $block_settings ) . (( $post_id ? '|' . $post_id : '' )) ), 0, 10 );
        $defaults = array_merge( [
            'id'         => $block_id,
            'is_preview' => false,
        ], plugin()->builder->get_shortcode_default_settings() );
        $settings = normalize_query_filters( shortcode_atts( $defaults, $block_settings ) );
        return $this->render_settings(
            $settings,
            $block_id,
            false,
            true,
            $post_id
        );
    }

    /**
     * Full, validated settings for the clean settings of a block.
     */
    public function get_block_settings( $block_settings ) {
        return plugin()->builder->validate_shortcode_settings( shortcode_atts( plugin()->builder->get_shortcode_default_settings(), $block_settings ) );
    }

    /**
     * Print the testimonials for a full set of settings.
     *
     * @param array  $settings     Shortcode settings merged with the defaults.
     * @param string $shortcode_id Id used in the markup and the generated CSS.
     * @param bool   $is_preview   Shortcode builder preview.
     * @param bool   $is_block     Settings come from a block, so no saved shortcode has this id.
     * @param int    $post_id      Show only this testimonial.
     */
    private function render_settings(
        $settings,
        $shortcode_id,
        $is_preview = false,
        $is_block = false,
        $post_id = 0
    ) {
        // By default force mode
        $force_asset_load = true;
        if ( !$is_preview ) {
            // For Asset Generator
            $main_post_id = gsTestimonialAssetGenerator()->get_current_page_id();
            $asset_data = gsTestimonialAssetGenerator()->get_assets_data( $main_post_id );
            if ( empty( $asset_data ) ) {
                // Saved assets not found
                // Force load the assets for first time load
                // Generate the assets for later use
                gsTestimonialAssetGenerator()->generate( $main_post_id, $settings );
            } else {
                // Saved assets found
                // Stop force loading the assets
                // Leave the job for Asset Loader
                $force_asset_load = false;
            }
        }
        // Validate Settings
        $shortcode_settings = plugin()->builder->validate_shortcode_settings( $settings );
        if ( $post_id ) {
            $paging = null;
            $gs_t_loop = new \WP_Query([
                'post_type'   => 'gs_testimonial',
                'post_status' => 'publish',
                'p'           => $post_id,
            ]);
        } else {
            $paging = Pagination::for_settings( $shortcode_settings, $shortcode_id );
            $gs_t_loop = $this->run_query( $shortcode_settings, $paging );
        }
        if ( !$is_preview ) {
            Review_Schema::add_testimonials( $gs_t_loop->posts, $shortcode_settings );
        }
        require_once ABSPATH . 'wp-admin/includes/template.php';
        ob_start();
        extract( $shortcode_settings );
        if ( !gstm_fs()->can_use_premium_code() ) {
            if ( !in_array( $theme, free_themes(), true ) ) {
                $theme = 'grid_style1';
            }
            if ( !in_array( $view_type, free_view_types(), true ) ) {
                $view_type = 'grid';
            }
        }
        // A list is a grid with one column on every screen. The saved columns stay for the other views.
        if ( 'list' === $view_type ) {
            $desktop_columns = $tablet_columns = $columns_mobile = $columns_small_mobile = '12';
        }
        $isProActivated = 'gs-pro-not-active';
        if ( gstm_fs()->can_use_premium_code() ) {
            $isProActivated = 'gs-pro-active';
        }
        $is_popup_enabled = true;
        $gstm_link_type = gstm_get_link_type( $shortcode_settings );
        $is_popup_enabled = 'popup' === $gstm_link_type;
        // Popups come from a REST route when the link is used, instead of being printed with every card.
        // The route reads a saved shortcode, so blocks with their own settings print the popups inline.
        $gstm_popup_on_demand = $is_popup_enabled && !$is_block && gstm_popup_on_demand( $shortcode_settings, $is_preview );
        $container_classes = [
            'gs_testimonial_container',
            $isProActivated,
            'gs-filter-by-' . $gs_filter_by,
            $theme,
            'image-mode-' . $imageMode,
            'view-type-' . $view_type,
            'image-style-' . $image_style
        ];
        $gs_row_classes = ['gs-roow'];
        // Card look: the refreshed design unless the shortcode keeps the original one.
        $container_classes[] = ( 'classic' === ($design_version ?? 'modern') ? 'gstm-classic' : 'gstm-modern' );
        if ( $is_popup_enabled ) {
            $container_classes[] = 'gstm-has-popup';
        }
        if ( 'single_page' === $gstm_link_type ) {
            $container_classes[] = 'gstm-has-single-page';
        }
        if ( $theme == 'grid_style7' ) {
            $container_classes[] = 'gstm-has-video-popup';
        }
        // $is_popup_enabled = true;
        if ( $view_type == 'carousel' ) {
            $container_classes[] = 'gstm-has-carousel-swiper';
            $gs_row_classes[] = 'gs_carousel_swiper';
            if ( $carousel_navs_enabled ) {
                $container_classes[] = 'carousel-has-navs';
                $container_classes[] = 'carousel-navs--' . $carousel_navs_style;
            }
            if ( $carousel_dots_enabled ) {
                $container_classes[] = 'carousel-has-dots';
                $container_classes[] = 'carousel-dots--' . $carousel_dots_style;
                $container_classes[] = 'carousel-dots--' . $carousel_dots_position;
            }
        }
        $box_bg_color = '';
        if ( $shortcode_settings['gs_box_bg_color'] == 'gradient-bg-color' ) {
            $box_bg_color = ' gstm-box-' . $shortcode_settings['gs_box_bg_color'];
        }
        $carousel_settings = get_carousel_settings( $shortcode_settings, $view_type === 'ticker' );
        // Masonry used to show the whole text. It is shortened only once the length is set with a unit.
        $gs_tm_text_unit = $shortcode_settings['gs_tm_text_unit'] ?? '';
        if ( $view_type === 'masonry' && '' === $gs_tm_text_unit ) {
            $gs_tm_details_contl = '';
        }
        ?>
		
		<div
			id="gs_tstm_area_<?php 
        echo esc_attr( $shortcode_id );
        ?>"
			class="gs_tstm_area <?php 
        echo esc_attr( join( ' ', $container_classes ) );
        ?>"
			data-carousel-settings='<?php 
        echo esc_attr( wp_json_encode( $carousel_settings ) );
        ?>'
			<?php 
        if ( !empty( $carousel_settings['gs_tm_line_contl'] ) ) {
            ?>style="--gstm-text-lines: <?php 
            echo absint( $carousel_settings['gs_tm_line_contl'] );
            ?>"<?php 
        }
        ?>
			<?php 
        if ( $gstm_popup_on_demand ) {
            ?>data-gstm-popup-url="<?php 
            echo esc_url( gstm_popup_url( $shortcode_id ) );
            ?>"<?php 
        }
        ?>
		>

		<?php 
        $card_email_was_off = gstm_card_email_is_off( gstm_can_drop_card_email( $shortcode_settings, $is_popup_enabled && !$gstm_popup_on_demand ) );
        // A picked card order moves the parts in the printed cards.
        $gstm_card_order = gstm_sanitize_card_order( $shortcode_settings['card_order'] ?? [] );
        if ( $gstm_card_order ) {
            ob_start();
        }
        if ( 'grid_style1' === $theme ) {
            include Template_Loader::locate_template( 'gs-grid-template-01.php' );
        } else {
            if ( 'grid_style2' === $theme ) {
                include Template_Loader::locate_template( 'gs-grid-template-02.php' );
            } else {
                if ( 'grid_style3' === $theme ) {
                    include Template_Loader::locate_template( 'gs-grid-template-03.php' );
                } else {
                    if ( 'grid_style5' === $theme ) {
                        include Template_Loader::locate_template( 'gs-grid-template-05.php' );
                    } else {
                        if ( 'grid_style9' === $theme ) {
                            include Template_Loader::locate_template( 'gs-grid-template-09.php' );
                        } else {
                            if ( 'grid_style12' === $theme ) {
                                include Template_Loader::locate_template( 'gs-grid-template-12.php' );
                            }
                        }
                    }
                }
            }
        }
        if ( $gstm_card_order ) {
            echo gstm_reorder_card_parts( ob_get_clean(), $gstm_card_order );
        }
        // phpcs:ignore WordPress.Security.EscapeOutput -- the cards, escaped where printed.
        gstm_card_email_is_off( $card_email_was_off );
        if ( $paging ) {
            echo $paging->render();
        }
        // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in Pagination.
        ?></div>
		
		<?php 
        if ( $this->should_custom_script_render() || $force_asset_load ) {
            gsTestimonialAssetGenerator()->force_enqueue_assets( $settings );
            wp_add_inline_script( 'gs-testimonial-public', "jQuery(document).trigger( 'gstm:scripts:reprocess' );jQuery(function() { jQuery(document).trigger( 'gstm:scripts:reprocess' ) })" );
            $css = gsTestimonialAssetGenerator()->generateCustomCss( $shortcode_settings, $shortcode_id );
            if ( !empty( $css ) ) {
                minimize_css_simple( $css );
                echo '<style>' . preg_replace( '#</style#i', '', $css ) . '</style>';
            }
            ?>
		
		<?php 
        }
        return gstm_escape_shortcodes( ob_get_clean() );
    }

    /**
     * The testimonials for validated settings.
     *
     * @param array           $shortcode_settings Validated settings.
     * @param Pagination|null $paging             Set when only one page of them is needed.
     */
    public function run_query( $shortcode_settings, $paging = null ) {
        $queryArgs = [
            'post_type'      => 'gs_testimonial',
            'order'          => $shortcode_settings['order'],
            'orderby'        => $shortcode_settings['orderby'],
            'posts_per_page' => $shortcode_settings['count'],
            'tax_query'      => [],
            'meta_query'     => [],
        ];
        $categories = (array) $shortcode_settings['categories'];
        $categories = array_filter( $categories );
        if ( !empty( $categories ) ) {
            $queryArgs['tax_query'][] = [
                'taxonomy' => 'gs_testimonial_category',
                'field'    => 'term_id',
                'terms'    => $categories,
            ];
        }
        $tags = (array) $shortcode_settings['tags'];
        $tags = array_filter( $tags );
        if ( !empty( $tags ) ) {
            $queryArgs['tax_query'][] = [
                'taxonomy' => 'gs_testimonial_tag',
                'field'    => 'term_id',
                'terms'    => $tags,
            ];
        }
        $excludeCategories = (array) $shortcode_settings['excludeCategories'];
        $excludeCategories = array_filter( $excludeCategories );
        $excludeCategories = array_diff( $excludeCategories, $categories );
        if ( !empty( $excludeCategories ) ) {
            $queryArgs['tax_query'][] = [
                'taxonomy' => 'gs_testimonial_category',
                'field'    => 'term_id',
                'terms'    => $excludeCategories,
                'operator' => 'NOT IN',
            ];
        }
        // Pro query filters. They also run in the builder preview, so free users can try them.
        if ( can_preview_pro_option() ) {
            $excludeTags = (array) $shortcode_settings['excludeTags'];
            $excludeTags = array_filter( $excludeTags );
            $excludeTags = array_diff( $excludeTags, $tags );
            if ( !empty( $excludeTags ) ) {
                $queryArgs['tax_query'][] = [
                    'taxonomy' => 'gs_testimonial_tag',
                    'field'    => 'term_id',
                    'terms'    => $excludeTags,
                    'operator' => 'NOT IN',
                ];
            }
            $authors = (array) $shortcode_settings['authors'];
            $authors = array_filter( $authors );
            if ( !empty( $authors ) ) {
                $queryArgs['meta_query'][] = [
                    'key'     => 'gs_t_client_name',
                    'value'   => $authors,
                    'compare' => 'IN',
                ];
            }
            $excludeAuthors = (array) $shortcode_settings['excludeAuthors'];
            $excludeAuthors = array_filter( $excludeAuthors );
            $excludeAuthors = array_diff( $excludeAuthors, $authors );
            if ( !empty( $excludeAuthors ) ) {
                $queryArgs['meta_query'][] = [
                    'key'     => 'gs_t_client_name',
                    'value'   => $excludeAuthors,
                    'compare' => 'NOT IN',
                ];
            }
            $ratings = ( isset( $shortcode_settings['ratings'] ) ? (array) $shortcode_settings['ratings'] : [] );
            $ratings = array_filter( $ratings );
            if ( !empty( $ratings ) ) {
                $rating_query = [
                    'relation' => 'OR',
                ];
                foreach ( $ratings as $r ) {
                    $range = gstm_rating_query_range( (int) $r );
                    $rating_query[] = [
                        'key'     => 'gs_t_rating',
                        'value'   => $range,
                        'compare' => 'BETWEEN',
                        'type'    => 'DECIMAL',
                    ];
                }
                $queryArgs['meta_query'][] = $rating_query;
            }
            $excludeRatings = ( isset( $shortcode_settings['excludeRatings'] ) ? (array) $shortcode_settings['excludeRatings'] : [] );
            $excludeRatings = array_filter( $excludeRatings );
            $excludeRatings = array_diff( $excludeRatings, $ratings );
            if ( !empty( $excludeRatings ) ) {
                $exclude_query = [
                    'relation' => 'AND',
                ];
                foreach ( $excludeRatings as $r ) {
                    $range = gstm_rating_query_range( (int) $r );
                    $exclude_query[] = [
                        'key'     => 'gs_t_rating',
                        'value'   => $range,
                        'compare' => 'NOT BETWEEN',
                        'type'    => 'DECIMAL',
                    ];
                }
                $queryArgs['meta_query'][] = $exclude_query;
            }
        }
        // Picked reviewers show in the order they were arranged in the builder (Pro, previewable).
        $gstm_reviewer_order = array_values( array_filter( (array) ($shortcode_settings['authors'] ?? []) ) );
        $gstm_reorder = null;
        if ( count( $gstm_reviewer_order ) > 1 && can_preview_pro_option() ) {
            $gstm_reorder = static function ( $gs_t_loop ) use($gstm_reviewer_order) {
                if ( empty( $gs_t_loop->posts ) ) {
                    return;
                }
                $gstm_reviewer_rank = array_flip( array_map( 'strval', $gstm_reviewer_order ) );
                $gstm_posts = $gs_t_loop->posts;
                $gstm_positions = array_flip( wp_list_pluck( $gstm_posts, 'ID' ) );
                usort( $gstm_posts, function ( $a, $b ) use($gstm_reviewer_rank, $gstm_positions) {
                    $rank_a = $gstm_reviewer_rank[(string) get_post_meta( $a->ID, 'gs_t_client_name', true )] ?? PHP_INT_MAX;
                    $rank_b = $gstm_reviewer_rank[(string) get_post_meta( $b->ID, 'gs_t_client_name', true )] ?? PHP_INT_MAX;
                    // Same reviewer: keep the shortcode's own order.
                    return ( $rank_a <=> $rank_b ?: $gstm_positions[$a->ID] <=> $gstm_positions[$b->ID] );
                } );
                $gs_t_loop->posts = $gstm_posts;
                $gs_t_loop->post = $gstm_posts[0];
            };
        }
        if ( $paging ) {
            return $paging->query( $queryArgs, $gstm_reorder );
        }
        $gs_t_loop = new \WP_Query($queryArgs);
        if ( $gstm_reorder ) {
            $gstm_reorder( $gs_t_loop );
        }
        return $gs_t_loop;
    }

    public function get_shortcode_settings( $id, $is_preview = false ) {
        $default_settings = array_merge( [
            'id'         => $id,
            'is_preview' => $is_preview,
        ], plugin()->builder->get_shortcode_default_settings() );
        if ( $is_preview ) {
            $settings = shortcode_atts( $default_settings, (array) get_transient( $id ) );
            $settings['id'] = $id;
            $settings['is_preview'] = true;
            return normalize_query_filters( $settings );
        }
        $shortcode = plugin()->builder->_get_shortcode( $id );
        if ( !is_array( $shortcode ) || empty( $shortcode['shortcode_settings'] ) || !is_array( $shortcode['shortcode_settings'] ) ) {
            return shortcode_atts( $default_settings, [] );
        }
        return normalize_query_filters( shortcode_atts( $default_settings, $shortcode['shortcode_settings'] ) );
    }

    public function should_custom_script_render() {
        $render = false;
        // For VC
        if ( !empty( $_GET['vc_editable'] ) ) {
            return true;
        }
        // For Elementor
        if ( !empty( $_GET['action'] ) && $_GET['action'] == 'elementor' || !empty( $_POST['action'] ) && $_POST['action'] == 'elementor_ajax' ) {
            return true;
        }
        // For gutenberg
        if ( !empty( $_GET['context'] ) && $_GET['context'] == 'edit' ) {
            return true;
        }
        // Beaver Builder
        if ( isset( $_GET['fl_builder_ui_iframe'] ) || !empty( $_POST['fl_builder_data'] ) ) {
            return true;
        }
        // Oxygen Builder
        if ( !empty( $_GET['action'] ) && $_GET['action'] == 'oxy_render_oxy-solid-testimonial' ) {
            return true;
        }
        return $render;
    }

}
