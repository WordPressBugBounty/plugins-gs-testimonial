<?php

namespace GSTM;

if (!defined('ABSPATH')) exit;

trait Builder_Options
{
    public function get_shortcode_default_prefs()
    {
        return [
            'enable_single_page' => false,
            'single_page_style'  => 'default',
            'single_page_look'   => 'modern',
            'read_more_text'     => 'Read More',
            'gstm_custom_css'    => ''
        ];
    }

    /**
     * Returns the shortcode default settings.
     * 
     * @since  2.0.12
     * @return array The predefined default settings for each shortcode.
     */
    public function get_shortcode_default_settings()
    {
        $shortcode_id = isset($_GET['id']) ? $_GET['id'] : '';

        $defaults = [
            'count'                     => -1,
            'theme'                     => 'grid_style1',
            'design_version'            => 'modern',
            'border_style'              => 'none',
            'view_type'                 => 'grid',
            'popup_style'               => 'popup-style-default',
            'gstm_link_type'            => 'popup',
            'social_icon_style'         => 'default',
            'gstm_social_icon_bg_color'          => '',
            'gstm_social_icon_color'             => '',
            'gstm_social_icon_hover_bg_color'    => '',
            'gstm_social_icon_hover_color'       => '',
            'gstm_social_icon_font_size'         => '',
            'gstm_social_icon_width'             => '',
            'gstm_social_icon_height'            => '',
            'popup_hover_icon_font_size'       => '',
            'image_style'               => 'none',
            'desktop_columns'           => '4', // 3 columns (12-unit grid: 12 / 4)
            'tablet_columns'            => '4',
            'columns_mobile'            => '6',
            'columns_small_mobile'      => '12',
            'speed'                           => 2000,
            'allow_html'                      => false,
            'show_popup_rating'               => true,
            'show_published_date'             => true,
            'isAutoplay'                      => true,
            'autoplay_delay'                  => 2500,
            'pause_on_hover'                  => true,
            'filter_all_text'                 => 'All',
            'carousel_navs_enabled'           => true,
            'carousel_dots_enabled'           => true,
            'dynamic_dots_enabled'            => true,
            'carousel_navs_style'             => 'default',
            'carousel_dots_style'             => 'default',
            'carousel_dots_position'          => 'bottom',
            'gs_slider_nav_color'             => '',
            'gs_slider_nav_bg_color'          => '',
            'gs_slider_nav_hover_color'       => '',
            'gs_slider_nav_hover_bg_color'    => '',
            'gs_slider_dot_color'             => '',
            'gs_slider_dot_hover_color'       => '',
            'filters_tab_style'                 => 'style-one',
            'filters_tab_align'                 => 'center',
            'filter_show_count'                 => false,
            'filter_color'                      => '',
            'filter_color_hover'                => '',
            'filter_bg_color'                   => '',
            'filter_bg_color_hover'             => '',
            'filter_border_color'               => '',
            'filter_color_active'               => '',
            'filter_bg_color_active'            => '',
            'filter_border_color_active'        => '',
            'filter_hover_on_active'            => 'keep_active',
            'ratings_color'                   => '',
            'rating_distribution_bar_color'   => '',
            'rating_distribution_track_color'   => '',
            'rating_distribution_track_height'  => '',
            'item_bg_color'                   => '',
            'info_color'                      => '',
            'info_icon_color'                 => '',
            'imageMode'                       => 'normal',
            'imageSize'                       => 'thumbnail',
            'orderby'                         => 'date',
            'order'                           => 'DESC',
            'filter_cat_pos'                  => 'cat_center',
            'categories'                      => [],
            'tags'                            => [],
            'gs_tm_details_contl'             => 200,
            'gs_tm_text_unit'                 => '',
            'gs_tm_readmore'                  => true,
            'gs_tm_line_contl'                => 5,
            'reverse_direction'               => false,
            'excludeCategories'               => [],
            'ratings'                         => [],
            'excludeRatings'                  => [],
            'excludeTags'                     => [],
            'authors'                         => [],
            'excludeAuthors'                  => [],
            'popup_visibility_settings'       => $this->get_popup_visibility_defaults($shortcode_id),
            'single_page_visibility_settings' => $this->get_single_page_visibility_defaults($shortcode_id),
            'card_visibility_settings'        => $this->get_card_visibility_defaults('',$shortcode_id),
            // Empty keeps each design's own order. Set only when someone changes the order.
            'card_order'                      => [],
            'gs_filter_by'                    => 'cats',
            'gs_average_ratings'              => true,
            'gs_rating_show_distribution'     => true,
            'gs_rating_show_chips'            => true,
            'filters_rats_tab_style'          => 'rating-temp-01',
            'gs_ratings_icon'                 => 'star',

            'typography_title'                   => (object)[],
            'typography_testimonial'             => (object)[],
            'typography_read_more'               => (object)[],
            'typography_reviewer_name'           => (object)[],
            'typography_designation'             => (object)[],
            'typography_company_name'            => (object)[],
            'typography_company_email'           => (object)[],
            'typography_company_phone'           => (object)[],

            'gs_box_bg_color'                    => 'bg-color',
            'gs_box_gradient_bg'                 => '',
            'gs_box_gradient_bg_1'               => '',
            'gs_box_gradient_bg_2'               => '',
            'gs_box_gradient_bg_3'               => '',
            'linear_range'                       => '200',
            'gs_slider_move_items'               => '1',
        ];

        return array_merge( $defaults, Card_Gap::defaults(), Pagination::defaults(), Review_Schema::defaults() );
    }

     public function gs_box_bg_color_option()
    {
        $free_version = ! gstm_fs()->can_use_premium_code();

        return [
            [
                'label' => __('BG Color', 'gs-testimonial'),
                'value' => 'bg-color'
            ],
            [
                'label' => __('Gradient Color', 'gs-testimonial') . ( $free_version ? ' (Pro)' : '' ),
                'value' => 'gradient-bg-color',
                'pro'   => $free_version,
            ],
        ];
    }

    /**
     * Returns default options.
     * 
     * @since  2.0.12
     * @return array Default options.
     */
    public function get_shortcode_default_options()
    {
        $options = [

            'view_types'                => $this->get_view_types(),
            'gstm_link_type'            => $this->get_link_types(),
            'gs_tm_text_unit'           => $this->get_text_units(),
            'popup_style'               => $this->get_popup_styles(),
            'social_icon_style'         => $this->get_social_icon_style(),
            'themes'                    => $this->_themes(),
            'image_styles'              => $this->get_image_styles(),
            'orderby'                   => $this->get_order_by(),
            'order'                     => $this->_get_order(),
            'pagination'                => Pagination::modes(),
            'imageModes'                => $this->get_image_modes(),
            'imageSizes'                => $this->get_possible_thumbnail_sizes(),

            // responsive
            'columns'                   => $this->get_columns_all(),

            'design_version'            => $this->get_design_versions(),
            'carousel_navs_style'       => $this->get_carousel_nav_styles(),
            'carousel_dots_style'       => $this->get_carousel_dot_styles(),
            'carousel_dots_position'    => $this->get_carousel_dot_positions(),

            'filters_tab_style'         => $this->get_filters_tab_styles(),
            'filters_tab_align'         => $this->get_filters_tab_align_options(),
            'filter_hover_on_active'    => $this->get_filter_hover_on_active_options(),
            'categories'                => $this->get_testimonial_terms(),
            'tags'                      => $this->get_testimonial_terms('gs_testimonial_tag'),
            'authors'                   => [],
            'gs_filter_by'              => $this->gs_filter_by(),
            'filters_rats_tab_style'    => $this->get_filters_rats_tab_styles(),
            'gs_box_bg_color'           => $this->gs_box_bg_color_option(),

            'schema_type'               => Review_Schema::types(),
            'schema_fields'             => Review_Schema::field_options(),

        ];


        // Reviewer names for the Reviewer filters. Free users can try these in the preview.
        $options['authors'] = $this->get_authors();
        $options['excludeAuthors'] = $this->get_authors();
        $options['excludeTags'] = $this->get_testimonial_terms('gs_testimonial_tag');
        $options['excludeCategories']   = $this->get_testimonial_terms();
        $options['ratings']             = $this->get_rating_options();
        $options['excludeRatings']      = $this->get_rating_options();


        return $options;
    }

    public function get_rating_options()
    {
        return [
            ['label' => __('5 Stars', 'gs-testimonial'), 'value' => '5'],
            ['label' => __('4 Stars', 'gs-testimonial'), 'value' => '4'],
            ['label' => __('3 Stars', 'gs-testimonial'), 'value' => '3'],
            ['label' => __('2 Stars', 'gs-testimonial'), 'value' => '2'],
            ['label' => __('1 Star', 'gs-testimonial'), 'value' => '1'],
        ];
    }

    public function get_filter_hover_on_active_options()
    {
        return [
            [
                'label' => __('Keep active colors', 'gs-testimonial'),
                'value' => 'keep_active',
            ],
            [
                'label' => __('Use hover colors', 'gs-testimonial'),
                'value' => 'use_hover',
            ],
        ];
    }

      public function get_filters_rats_tab_styles()
    {
        return [
            [
                'label' => __('Rating 1', 'gs-testimonial'),
                'value' => 'rating-temp-01'
            ],
            [
                'label' => __('Rating 2', 'gs-testimonial'),
                'value' => 'rating-temp-02'
            ],
            [
                'label' => __('Rating 3', 'gs-testimonial'),
                'value' => 'rating-temp-03'
            ],
            [
                'label' => __('Rating 4', 'gs-testimonial'),
                'value' => 'rating-temp-04'
            ],
            [
                'label' => __('Rating 5', 'gs-testimonial'),
                'value' => 'rating-temp-05'
            ],
        ];
    }

     public function gs_filter_by()
    {
        return [
            [
                'label' => __('Category', 'gs-testimonial'),
                'value' => 'cats'
            ],
            [
                'label' => __('Tags', 'gs-testimonial'),
                'value' => 'tags'
            ],
            [
                'label' => __('Ratings', 'gs-testimonial'),
                'value' => 'rats'
            ],
        ];
    }

    public function get_authors()
    {
        global $wpdb;

        $meta_values = $wpdb->get_results("SELECT DISTINCT `meta_value` FROM {$wpdb->postmeta} WHERE `meta_key` = 'gs_t_client_name' AND `meta_value` <> ''", ARRAY_A);

        if (empty($meta_values)) return [];

        $client_names = wp_list_pluck($meta_values, 'meta_value');

        $client_names = array_unique($client_names);

        $client_names = array_values($client_names);

        return array_map(function ($client_name) {
            return [
                'label' => $client_name,
                'value' => $client_name
            ];
        }, $client_names);
    }

    /**
     * Retrives WP registered possible thumbnail sizes.
     * 
     * @since  1.10.14
     * @return array   image sizes.
     */
    public function get_possible_thumbnail_sizes()
    {
        $sizes = get_intermediate_image_sizes();

        if (empty($sizes)) {
            return [];
        }

        $result = [];
        foreach ($sizes as $size) {
            $result[] = [
                'label' => ucwords(preg_replace('/_|-/', ' ', $size)),
                'value' => $size
            ];
        }

        return $result;
    }

    /**
     * Returns predefined columns
     * 
     * @since  2.0.12
     * @return array Predefined columns.
     */
    public function get_columns_all()
    {
        return array(
            array(
                'label' => __('1 Column', 'gs-testimonial'),
                'value' => '12'
            ),
            array(
                'label' => __('2 Columns', 'gs-testimonial'),
                'value' => '6'
            ),
            array(
                'label' => __('3 Columns', 'gs-testimonial'),
                'value' => '4'
            ),
            array(
                'label' => __('4 Columns', 'gs-testimonial'),
                'value' => '3'
            )
        );
    }

    function get_social_icon_style()
    {
        $styles = array(
            array(
                'label' => __('Default', 'gs-testimonial'),
                'value' => 'default',
            ),
            array(
                'label' => __('Icon Style 1', 'gs-testimonial'),
                'value' => 'icon_style_1',
            ),
            array(
                'label' => __('Icon Style 2', 'gs-testimonial'),
                'value' => 'icon_style_2',
            ),
            array(
                'label' => __('Icon Style 3', 'gs-testimonial'),
                'value' => 'icon_style_3',
            ),
            array(
                'label' => __('Icon Style 4', 'gs-testimonial'),
                'value' => 'icon_style_4',
            ),
            array(
                'label' => __('Icon Style 5', 'gs-testimonial'),
                'value' => 'icon_style_5',
            ),
            array(
                'label' => __('Icon Style 6', 'gs-testimonial'),
                'value' => 'icon_style_6',
            ),
            array(
                'label' => __('Icon Style 7', 'gs-testimonial'),
                'value' => 'icon_style_7',
            ),
            array(
                'label' => __('Icon Style 8', 'gs-testimonial'),
                'value' => 'icon_style_8',
            ),
            array(
                'label' => __('Icon Style 9', 'gs-testimonial'),
                'value' => 'icon_style_9',
            ),
            array(
                'label' => __('Icon Style 10', 'gs-testimonial'),
                'value' => 'icon_style_10',
            ),
            array(
                'label' => __('Icon Style 11', 'gs-testimonial'),
                'value' => 'icon_style_11',
            )
        );

        // Social profiles can only be added in Pro, so the free version shows no icons to style.
        if ( ! gstm_fs()->can_use_premium_code() ) {
            $styles = array_map( function ( $item ) {
                if ( 'default' !== $item['value'] ) {
                    $item['label'] .= ' (Pro)';
                    $item['pro']    = true;
                }
                return $item;
            }, $styles );
        }

        return $styles;
    }

    /**
     * Upgrade prompts shown in the shortcode builder when a free user picks a Pro option.
     * Empty when Pro is active, so the builder shows no prompts.
     *
     * @since 3.3.11
     * @return array
     */
    public function get_pro_prompts()
    {
        if (gstm_fs()->can_use_premium_code()) {
            return [];
        }

        return [
            'theme'        => [
                'title'  => __('This design is part of Pro.', 'gs-testimonial'),
                'text'   => __('Get 13 more designs, including a video popup design, and masonry, filter and ticker views.', 'gs-testimonial'),
                'button' => __('Unlock Pro designs', 'gs-testimonial'),
                'url'    => pricing_url('shortcode-builder'),
            ],
            'masonry'      => [
                'title'  => __('Show your reviews as a masonry wall.', 'gs-testimonial'),
                'text'   => __('Cards of any length fit together with no gaps. Masonry, filter and ticker views are part of Pro.', 'gs-testimonial'),
                'button' => __('Unlock Pro views', 'gs-testimonial'),
                'url'    => pricing_url('shortcode-builder'),
            ],
            'ticker'       => [
                'title'  => __('Scroll your reviews in a continuous ticker.', 'gs-testimonial'),
                'text'   => __('Masonry, filter and ticker views are part of Pro.', 'gs-testimonial'),
                'button' => __('Unlock Pro views', 'gs-testimonial'),
                'url'    => pricing_url('shortcode-builder'),
            ],
            'filter'       => [
                'title'  => __('Let visitors find the reviews that matter to them.', 'gs-testimonial'),
                'text'   => __('Filter tabs by category, tag or rating.', 'gs-testimonial'),
                'button' => __('Unlock filter view', 'gs-testimonial'),
                'url'    => pricing_url('shortcode-builder'),
            ],
            'popup'        => [
                'title'  => __('More popup designs are part of Pro.', 'gs-testimonial'),
                'text'   => __('Open each full testimonial in one of 3 extra popup layouts. The free version uses the Centered popup.', 'gs-testimonial'),
                'button' => __('Unlock popup styles', 'gs-testimonial'),
                'url'    => pricing_url('shortcode-builder'),
            ],
            'ratings_icon' => [
                'title'  => __('Rating icons are part of Pro.', 'gs-testimonial'),
                'text'   => __('Show ratings as hearts, thumbs up, trophies and 9 more icons. The free version uses stars.', 'gs-testimonial'),
                'button' => __('Unlock rating icons', 'gs-testimonial'),
                'url'    => pricing_url('shortcode-builder'),
            ],
            'allow_html'   => [
                'title'  => __('Keep the formatting of each review.', 'gs-testimonial'),
                'text'   => __('Show bold text, links and line breaks, and shorten by lines instead of characters. Available in Pro.', 'gs-testimonial'),
                'button' => __('Unlock formatted reviews', 'gs-testimonial'),
                'url'    => pricing_url('shortcode-builder'),
            ],
            'reverse_direction' => [
                'title'  => '',
                'text'   => __('Slide the other way, from left to right. Available in Pro.', 'gs-testimonial'),
                'button' => __('Unlock reverse direction', 'gs-testimonial'),
                'url'    => pricing_url('shortcode-builder'),
            ],
            'gradient'     => [
                'title'  => '',
                'text'   => __('Fill each card with a two or three color gradient. Available in Pro.', 'gs-testimonial'),
                'button' => __('Unlock gradients', 'gs-testimonial'),
                'url'    => pricing_url('shortcode-builder'),
            ],
            'typography'   => [
                'title'  => '',
                'text'   => __('Set the font, size and color of this text. Typography is available in Pro for everything except the title.', 'gs-testimonial'),
                'button' => __('Unlock typography', 'gs-testimonial'),
                'url'    => pricing_url('shortcode-builder'),
            ],
            'pagination'   => [
                'title'  => '',
                'text'   => __('Let visitors browse with page numbers, or load testimonials as they scroll. Available in Pro. The Load more button is free.', 'gs-testimonial'),
                'button' => __('Unlock more paging', 'gs-testimonial'),
                'url'    => pricing_url('shortcode-builder'),
            ],
            'query'        => [
                'title'  => '',
                'text'   => __('Show or hide testimonials by tag, reviewer or star rating. Available in Pro.', 'gs-testimonial'),
                'button' => __('Unlock more filters', 'gs-testimonial'),
                'url'    => pricing_url('shortcode-builder'),
            ],
            'social_icons' => [
                'title'  => __('Social profile icons are part of Pro.', 'gs-testimonial'),
                'text'   => __("Link each reviewer's social profiles and show them in one of 11 icon styles.", 'gs-testimonial'),
                'button' => __('Unlock social profiles', 'gs-testimonial'),
                'url'    => pricing_url('shortcode-builder'),
            ],
            'schema'       => [
                'title'  => '',
                'text'   => __('Add reviews of software, courses, books and events to your page data, with image, price, brand and more. Available in Pro.', 'gs-testimonial'),
                'button' => __('Unlock all item types', 'gs-testimonial'),
                'url'    => pricing_url('shortcode-builder'),
            ],
            'image'        => [
                'title'  => '',
                'text'   => __('Show reviewer photos as circles or rounded squares, with a shadow or a grayscale effect. Available in Pro.', 'gs-testimonial'),
                'button' => __('Unlock image styles', 'gs-testimonial'),
                'url'    => pricing_url('shortcode-builder'),
            ],
            'single_page'  => [
                'title'   => __('Single page styles are part of Pro.', 'gs-testimonial'),
                'text'    => __('Give each testimonial page a richer layout with Style 1 or Style 2. The free version uses the Default style.', 'gs-testimonial'),
                'button'  => __('Unlock single page styles', 'gs-testimonial'),
                'url'     => pricing_url('preferences'),
                'preview' => __('Preview this style', 'gs-testimonial'),
                'save_blocked' => __('Style 1 and Style 2 are part of Pro. Choose the Default style to save, or upgrade to Pro.', 'gs-testimonial'),
            ],
            'option'       => [
                /* translators: %s: name of the locked option, e.g. Custom Order. */
                'text'   => __('%s is part of Pro. Upgrade to Solid Testimonials Pro to use it.', 'gs-testimonial'),
                'button' => __('See Pro plans', 'gs-testimonial'),
                'url'    => pricing_url('shortcode-builder'),
            ],
            'save_blocked' => __('This shortcode uses a Pro option. Choose a free option to save it, or upgrade to Pro.', 'gs-testimonial'),
            'pricing_note' => __('The preview shows a free design until Pro is active. Plans from $49/year, 7-day refund.', 'gs-testimonial'),
            'pricing_url'  => pricing_url('builder-preview'),
            'pricing_btn'  => __('See Pro plans', 'gs-testimonial'),
        ];
    }

    public function get_preference_options()
    {
        return array(
            'single_page_style' => $this->get_single_page_styles(),
            'single_page_look'  => $this->get_design_versions(),
        );
    }

    public function get_single_page_styles()
    {
        $styles = array(
            array(
                'label' => __( 'Default', 'gs-testimonial' ),
                'value' => 'default',
            ),
            array(
                'label' => __( 'Style 1', 'gs-testimonial' ),
                'value' => 'style-one',
            ),
            array(
                'label' => __( 'Style 2', 'gs-testimonial' ),
                'value' => 'style-two',
            ),
        );

        // Default is free; Style 1 and Style 2 can be picked and previewed, but only Pro saves them.
        if ( ! gstm_fs()->can_use_premium_code() ) {
            foreach ( $styles as $i => $style ) {
                if ( 'default' !== $style['value'] ) {
                    $styles[ $i ]['label'] .= ' (Pro)';
                    $styles[ $i ]['pro']    = true;
                }
            }
        }

        return $styles;
    }

    /** What the text length counts. Empty is the old way: characters, and Masonry shows the whole text. */
    public function get_text_units()
    {
        return array(
            array( 'label' => __( 'Characters', 'gs-testimonial' ), 'value' => 'characters' ),
            array( 'label' => __( 'Words', 'gs-testimonial' ), 'value' => 'words' ),
        );
    }

    public function get_link_types()
    {
        $types = array(
            array(
                'label' => __( 'Popup', 'gs-testimonial' ),
                'value' => 'popup',
            ),
            array(
                'label' => __( 'Single Page', 'gs-testimonial' ),
                'value' => 'single_page',
            ),
            array(
                'label' => __( 'None', 'gs-testimonial' ),
                'value' => 'none',
            ),
        );

        if ( ! gstm_is_single_page_enabled() ) {
            foreach ( $types as &$type ) {
                if ( 'single_page' === $type['value'] ) {
                    $type['label'] .= ' (' . __( 'Enable Single Pages in Preferences', 'gs-testimonial' ) . ')';
                    $type['disabled'] = true;
                    $type['disabledReason'] = __( 'Turn on Single Pages in Shortcodes > Preferences to use this link type.', 'gs-testimonial' );
                }
            }
            unset( $type );
        }

        return $types;
    }

     public function get_popup_styles()
    {
        $free = [
            [
                'label' => __('Centered', 'gs-testimonial'),
                'value' => 'popup-style-default'
            ],
        ];

        // These load templates from templates/pro/popup, which only Pro has.
        // Styles 4 to 9 have empty template files, so they are not offered.
        $pro = [
            [
                'label' => __('Photo by the name', 'gs-testimonial'),
                'value' => 'popup-style-1'
            ],
            [
                'label' => __('Photo on the right', 'gs-testimonial'),
                'value' => 'popup-style-2'
            ],
            [
                'label' => __('Big photo on top', 'gs-testimonial'),
                'value' => 'popup-style-3'
            ],
        ];

        if (!gstm_fs()->can_use_premium_code()) {

            $pro = array_map(function ($item) {
                $item['label'] = $item['label'] . ' (Pro)';
                $item['pro'] = true;
                return $item;
            }, $pro);
        }

        return array_merge($free, $pro);
    }

    /**
     * Returns theme supported transitions.
     * 
     * @since  2.0.12
     * @return array Predefined transitions.
     */
    public function get_view_types()
    {
        $freeViewTypes = [
            [
                'label' => __('Grid', 'gs-testimonial'),
                'value' => 'grid'
            ],
            [
                'label' => __('List', 'gs-testimonial'),
                'value' => 'list'
            ],
            [
                'label' => __('Carousel', 'gs-testimonial'),
                'value' => 'carousel'
            ]
        ];

        $proViewTypes = [
            [
                'label' => __('Masonry', 'gs-testimonial'),
                'value' => 'masonry'
            ],
            [
                'label' => __('Filter', 'gs-testimonial'),
                'value' => 'filter'
            ],
            [
                'label' => __('Ticker', 'gs-testimonial'),
                'value' => 'ticker'
            ]
        ];

        // can_use_premium_code(), not the __premium_only variant: Freemius strips that from the free build.
        if (!gstm_fs()->can_use_premium_code()) {
            $proViewTypes = array_map(function ($item) {
                $item['label'] = $item['label'] . ' (Pro)';
                $item['pro'] = true;
                return $item;
            }, $proViewTypes);
        }

        return array_merge($freeViewTypes, $proViewTypes);
    }

    /**
     * Returns themes options.
     * 
     * @since  2.0.12
     * @return array Themes options.
     */
    public function _themes()
    {
        $themes = array(
            [
                'label' => sprintf( '%s – %s', __('Style 1', 'gs-testimonial'), __('Brand Badge', 'gs-testimonial') ),
                'value' => 'grid_style1'
            ],
            [
                'label' => sprintf( '%s – %s', __('Style 2', 'gs-testimonial'), __('Avatar Drop', 'gs-testimonial') ),
                'value' => 'grid_style2'
            ],
            [
                'label' => sprintf( '%s – %s', __('Style 3', 'gs-testimonial'), __('Corner Pop', 'gs-testimonial') ),
                'value' => 'grid_style3'
            ],
            [
                'label' => sprintf( '%s – %s', __('Style 4', 'gs-testimonial'), __('Spectrum', 'gs-testimonial') ),
                'value' => 'grid_style4'
            ],
            [
                'label' => sprintf( '%s – %s', __('Style 5', 'gs-testimonial'), __('Clean Columns', 'gs-testimonial') ),
                'value' => 'grid_style5'
            ],
            [
                'label' => sprintf( '%s – %s', __('Style 6', 'gs-testimonial'), __('Soft Card', 'gs-testimonial') ),
                'value' => 'grid_style6'
            ],
            [
                'label' => sprintf( '%s – %s', __('Style 7', 'gs-testimonial'), __('Video Reel', 'gs-testimonial') ),
                'value' => 'grid_style7'
            ],
            [
                'label' => sprintf( '%s – %s', __('Style 8', 'gs-testimonial'), __('Center Stage', 'gs-testimonial') ),
                'value' => 'grid_style8'
            ],
            [
                'label' => sprintf( '%s – %s', __('Style 9', 'gs-testimonial'), __('Classic Profile', 'gs-testimonial') ),
                'value' => 'grid_style9'
            ],
            [
                'label' => sprintf( '%s – %s', __('Style 10', 'gs-testimonial'), __('Brand Story', 'gs-testimonial') ),
                'value' => 'grid_style10'
            ],
            [
                'label' => sprintf( '%s – %s', __('Style 11', 'gs-testimonial'), __('Sunset', 'gs-testimonial') ),
                'value' => 'grid_style11'
            ],
            [
                'label' => sprintf( '%s – %s', __('Style 12', 'gs-testimonial'), __('Quote Mark', 'gs-testimonial') ),
                'value' => 'grid_style12'
            ],
            [
                'label' => sprintf( '%s – %s', __('Style 13', 'gs-testimonial'), __('Open Air', 'gs-testimonial') ),
                'value' => 'grid_style13'
            ],
            [
                'label' => sprintf( '%s – %s', __('Style 14', 'gs-testimonial'), __('Quote Badge', 'gs-testimonial') ),
                'value' => 'grid_style14'
            ],
            [
                'label' => sprintf( '%s – %s', __('Style 15', 'gs-testimonial'), __('Social Profile', 'gs-testimonial') ),
                'value' => 'grid_style15'
            ],
            [
                'label' => sprintf( '%s – %s', __('Style 16', 'gs-testimonial'), __('Side Portrait', 'gs-testimonial') ),
                'value' => 'grid_style16'
            ],
            [
                'label' => sprintf( '%s – %s', __('Style 17', 'gs-testimonial'), __('Big Quote', 'gs-testimonial') ),
                'value' => 'grid_style17'
            ],
            [
                'label' => sprintf( '%s – %s', __('Style 18', 'gs-testimonial'), __('Spotlight', 'gs-testimonial') ),
                'value' => 'grid_style18'
            ],
            [
                'label' => sprintf( '%s – %s', __('Carousel Style 1', 'gs-testimonial'), __('Showcase', 'gs-testimonial') ),
                'value' => 'carousel_style_1'
            ],
        );

        if (!gstm_fs()->can_use_premium_code()) {

            $freeThemes = [];
            $proThemes  = [];

            // The free designs come first.
            foreach ( $themes as $item ) {
                if ( in_array( $item['value'], free_themes(), true ) ) {
                    $freeThemes[] = $item;
                    continue;
                }

                $item['label'] = $item['label'] . ' (Pro)';
                $item['pro']   = true;
                $proThemes[]   = $item;
            }

            $themes = array_merge( $freeThemes, $proThemes );
        }

        return $themes;
    }

    /**
     * Returns image styles options.
     * 
     * @since  2.0.12
     * @return array Returns predefined image styles.
     */
    public function get_image_styles()
    {

        $free = [
            [
                'label' => __('Default', 'gs-testimonial'),
                'value' => 'none'
            ]
        ];

        $pro = [
            [
                'label' => __('Square', 'gs-testimonial'),
                'value' => 'gs_square'
            ],
            [
                'label' => __('Circle', 'gs-testimonial'),
                'value' => 'gs_circle'
            ],
            [
                'label' => __('Radius', 'gs-testimonial'),
                'value' => 'gs_radius'
            ],
            [
                'label' => __('Square Shadow', 'gs-testimonial'),
                'value' => 'gs_square_shadow'
            ],
            [
                'label' => __('Circle Shadow', 'gs-testimonial'),
                'value' => 'gs_circle_shadow'
            ],
            [
                'label' => __('Radius Shadow', 'gs-testimonial'),
                'value' => 'gs_radius_shadow'
            ]
        ];

        if (!gstm_fs()->can_use_premium_code()) {

            $pro = array_map(function ($item) {
                $item['label'] = $item['label'] . ' (Pro)';
                $item['pro'] = true;
                return $item;
            }, $pro);
        }

        return array_merge($free, $pro);
    }

    /**
     * Returns orderby options.
     * 
     * @since  2.0.12
     * @return array Returns orderby options.
     */
    public function get_order_by()
    {
        $free = [
            [
                'label' => __('ID', 'gs-testimonial'),
                'value' => 'ID'
            ],
            [
                'label' => __('Title', 'gs-testimonial'),
                'value' => 'title'
            ],
            [
                'label' => __('Random', 'gs-testimonial'),
                'value' => 'rand'
            ],
            [
                'label' => __('Date', 'gs-testimonial'),
                'value' => 'date'
            ]
        ];

        $pro = [
            [
                'label' => __('Custom Order', 'gs-testimonial'),
                'value' => 'menu_order'
            ]
        ];

        if (!gstm_fs()->can_use_premium_code()) {

            $pro = array_map(function ($item) {
                $item['label'] = $item['label'] . ' (Pro)';
                $item['disabled'] = true;
                $item['pro'] = true;
                return $item;
            }, $pro);
        }

        return array_merge($free, $pro);
    }

    /**
     * Returns order options.
     * 
     * @since  2.0.12
     * @return array Returns predefined order options.
     */
    public function _get_order()
    {
        return [
            [
                'label' => __('DESC', 'gs-testimonial'),
                'value' => 'DESC'
            ],
            [
                'label' => __('ASC', 'gs-testimonial'),
                'value' => 'ASC'
            ]
        ];
    }

    /**
     * Returns image mode options.
     * 
     * @since  2.0.12
     * @return array Returns predefined image mode options.
     */
    public function get_image_modes()
    {

        $free = [
            [
                'label' => __('Normal', 'gs-testimonial'),
                'value' => 'normal'
            ]
        ];

        $pro = [
            [
                'label' => __('Gray to Normal', 'gs-testimonial'),
                'value' => 'gray-to-normal'
            ],
            [
                'label' => __('Grey on Hover', 'gs-testimonial'),
                'value' => 'gray-on-hover'
            ],
            [
                'label' => __('Always Gray', 'gs-testimonial'),
                'value' => 'always-gray'
            ]
        ];

        if (!gstm_fs()->can_use_premium_code()) {

            $pro = array_map(function ($item) {
                $item['label'] = $item['label'] . ' (Pro)';
                $item['pro'] = true;
                return $item;
            }, $pro);
        }

        return array_merge($free, $pro);
    }

    public function get_cat_pos()
    {

        return [
            [
                'label' => __('Left', 'gs-testimonial'),
                'value' => 'cat_left'
            ],
            [
                'label' => __('Center', 'gs-testimonial'),
                'value' => 'cat_center'
            ],
            [
                'label' => __('Right', 'gs-testimonial'),
                'value' => 'cat_right'
            ]
        ];
    }

    public function get_filters_tab_align_options()
    {
        return [
            [
                'label' => __('Left', 'gs-testimonial'),
                'value' => 'left',
            ],
            [
                'label' => __('Center', 'gs-testimonial'),
                'value' => 'center',
            ],
            [
                'label' => __('Right', 'gs-testimonial'),
                'value' => 'right',
            ],
        ];
    }

    /**
     * Card look: the refreshed design, or the original one for sites that want to keep it.
     */
    public function get_design_versions()
    {
        return [
            [
                'label' => __('Modern', 'gs-testimonial'),
                'value' => 'modern'
            ],
            [
                'label' => __('Classic', 'gs-testimonial'),
                'value' => 'classic'
            ],
        ];
    }

    public function get_carousel_nav_styles()
    {

        $styles = [
            [
                'label' => __('Default', 'gs-testimonial'),
                'value' => 'default'
            ],
            [
                'label' => __('Style One', 'gs-testimonial'),
                'value' => 'style-one'
            ],
            [
                'label' => __('Style Two', 'gs-testimonial'),
                'value' => 'style-two'
            ],
            [
                'label' => __('Style Three', 'gs-testimonial'),
                'value' => 'style-three'
            ]

        ];

        return $styles;
    }

    public function get_carousel_dot_styles()
    {

        $styles = [
            [
                'label' => __('Default', 'gs-testimonial'),
                'value' => 'default'
            ],
            [
                'label' => __('Style One', 'gs-testimonial'),
                'value' => 'style-one'
            ],
            [
                'label' => __('Style Two', 'gs-testimonial'),
                'value' => 'style-two'
            ],
            [
                'label' => __('Style Three', 'gs-testimonial'),
                'value' => 'style-three'
            ]

        ];

        return $styles;
    }

    public function get_carousel_dot_positions()
    {

        $styles = [
            [
                'label' => __('Bottom', 'gs-testimonial'),
                'value' => 'bottom'
            ],
            [
                'label' => __('Bottom Inside Left', 'gs-testimonial'),
                'value' => 'bottom-inside-left'
            ],
            [
                'label' => __('Bottom Inside Right', 'gs-testimonial'),
                'value' => 'bottom-inside-right'
            ]

        ];

        return $styles;
    }

    public function get_filters_tab_styles()
    {

        $styles = [
            [
                'label' => __('Style One', 'gs-testimonial'),
                'value' => 'style-one'
            ],
            [
                'label' => __('Style Two', 'gs-testimonial'),
                'value' => 'style-two'
            ],
            [
                'label' => __('Style Three', 'gs-testimonial'),
                'value' => 'style-three'
            ],
            [
                'label' => __('Style Four', 'gs-testimonial'),
                'value' => 'style-four'
            ],
            [
                'label' => __('Style Five', 'gs-testimonial'),
                'value' => 'style-five'
            ],
            [
                'label' => __('Style Six (Rainbow Chips)', 'gs-testimonial'),
                'value' => 'style-six'
            ],
            [
                'label' => __('Style Seven (Highlighter)', 'gs-testimonial'),
                'value' => 'style-seven'
            ],
            [
                'label' => __('Style Eight (Folder Tabs)', 'gs-testimonial'),
                'value' => 'style-eight'
            ]

        ];

        return $styles;
    }

    /**
     * Returns testimonial categories.
     *
     * @since  2.0.12
     * @param  bool $idsOnly For extracting category ids only.
     * @return array        Testimonial categories.
     */
    public function get_testimonial_terms($taxonomy = 'gs_testimonial_category', $idsOnly = false)
    {
        $terms = get_terms(
            array(
                'taxonomy'   => $taxonomy,
                'hide_empty' => false,
            )
        );

        if ( is_wp_error( $terms ) || empty($terms)) {
            return array();
        }

        // Follow the order set on Sort Order > Categories; otherwise the order they were added
        // rather than alphabetical.
        usort( $terms, function ( $a, $b ) {
            $order_a = get_term_meta( $a->term_id, 'gstm_term_order', true );
            $order_b = get_term_meta( $b->term_id, 'gstm_term_order', true );
            $order_a = '' === $order_a ? PHP_INT_MAX : (int) $order_a;
            $order_b = '' === $order_b ? PHP_INT_MAX : (int) $order_b;

            return $order_a <=> $order_b ?: $a->term_id <=> $b->term_id;
        } );

        if ($idsOnly) {
            return wp_list_pluck($terms, 'term_id');
        }

        $result = array();

        foreach ($terms as $term) {
            $result[] = array(
                'label' => $term->name,
                'value' => $term->term_id,
            );
        }

        return $result;
    }

    /**
     * Plugin dashboard strings.
     * 
     * @since  2.0.12
     * @return array Array of the plugin dashboard strings.
     */
    public function get_translation_srtings()
    {
        return [
            // Builder notes and labels added in 3.3.11.
            'typo_reset' => __('Reset to default', 'gs-testimonial'),
            'reviewer-order' => __('Display order', 'gs-testimonial'),
            'reviewer-order-help' => __('Drag to change the order.', 'gs-testimonial'),
            'pro-preview-notice' => __('The preview shows the Pro options you picked. Saving them needs Pro. Plans from $49/year, 7-day refund.', 'gs-testimonial'),
            'rating_icon_star' => __('Star', 'gs-testimonial'),
            'rating_icon_love' => __('Heart', 'gs-testimonial'),
            'rating_icon_thumb' => __('Thumbs up', 'gs-testimonial'),
            'rating_icon_comment' => __('Comment', 'gs-testimonial'),
            'rating_icon_grin_stars' => __('Smile', 'gs-testimonial'),
            'rating_icon_diamond' => __('Diamond', 'gs-testimonial'),
            'rating_icon_hourglass' => __('Hourglass', 'gs-testimonial'),
            'rating_icon_circle' => __('Circle', 'gs-testimonial'),
            'rating_icon_trophy' => __('Trophy', 'gs-testimonial'),
            'rating_icon_square' => __('Square', 'gs-testimonial'),
            'rating_icon_moon' => __('Moon', 'gs-testimonial'),
            'rating_icon_hand_holding_heart' => __('Hand holding heart', 'gs-testimonial'),
            'rating_icon_hand_paper' => __('Hand', 'gs-testimonial'),
            'pro' => __('Pro', 'gs-testimonial'),
            'shortcode-name__note' => __('A name to find this shortcode later in the Shortcodes list. Visitors never see it.', 'gs-testimonial'),
            'theme__note' => __('The card design for each testimonial. The live preview updates as you change it.', 'gs-testimonial'),
            'view_type__note' => __('How testimonials are laid out: a grid, a list with one testimonial per row, or a sliding carousel. Masonry, filter tabs and a scrolling ticker are in Pro.', 'gs-testimonial'),
            'columns__note' => __('How many testimonials sit side by side. Use the device icon to set desktop, tablet and phone separately.', 'gs-testimonial'),
            'popup_style__note' => __('The design of the popup that opens when a visitor clicks Read More. Only Centered is in the free version.', 'gs-testimonial'),
            'show_all' => __('Show all %d', 'gs-testimonial'),
            'show_less' => __('Show less', 'gs-testimonial'),
            'social_icon_style__note' => __('The shape of the reviewer\'s social profile icons. Social profiles and these styles are in Pro.', 'gs-testimonial'),
            'gstm_social_icon_bg_color__note' => __('The background color behind the social profile icons.', 'gs-testimonial'),
            'gs_filter_by__note' => __('What the filter tabs sort by: categories, tags or star ratings.', 'gs-testimonial'),
            'gs_ratings_icon__note' => __('The icon used for ratings. Stars are free; the other icons are in Pro.', 'gs-testimonial'),
            'imageModes__note' => __('Show reviewer photos in color or in grayscale. Grayscale modes are in Pro.', 'gs-testimonial'),
            'image_style__note' => __('The shape of reviewer photos. Square, circle and rounded shapes, with or without a shadow, are in Pro.', 'gs-testimonial'),
            'speed__note' => __('How long one slide takes to move, in milliseconds. 1000 is one second.', 'gs-testimonial'),
            'autoplay__note' => __('Move the slides on their own, without visitors clicking the arrows.', 'gs-testimonial'),
            'autoplay_delay__note' => __('How long each slide stays before the next one, in milliseconds. 2500 is two and a half seconds.', 'gs-testimonial'),
            'gs_tm_readmore__note' => __('Show a Read More link after the shortened text, so visitors can open the full testimonial.', 'gs-testimonial'),
            'gs_slider_nav_color__note' => __('The color of the carousel arrows.', 'gs-testimonial'),
            'gs_slider_nav_bg_color__note' => __('The background color of the carousel arrows.', 'gs-testimonial'),
            'gs_slider_nav_hover_color__note' => __('The arrow color when a visitor hovers over it.', 'gs-testimonial'),
            'gs_slider_nav_hover_bg_color__note' => __('The arrow background color when a visitor hovers over it.', 'gs-testimonial'),
            'gs_slider_dot_color__note' => __('The color of the carousel dots.', 'gs-testimonial'),
            'gs_slider_dot_hover_color__note' => __('The color of the dot for the slide on show.', 'gs-testimonial'),
            'filters_rats_tab_style__note' => __('The design of the star rating filter tabs.', 'gs-testimonial'),
            'gs_box_bg_color__note' => __('Fill each testimonial card with a solid color, or with a gradient in Pro.', 'gs-testimonial'),
            'gs_box_gradient_bg__note' => __('The two colors of the card gradient.', 'gs-testimonial'),
            'linear_range__note' => __('The direction of the gradient, in degrees. 90 runs left to right; 180 runs top to bottom.', 'gs-testimonial'),
            'item_bg_color__note' => __('The background color of each testimonial card.', 'gs-testimonial'),
            'ratings_color__note' => __('The color of the star rating icons.', 'gs-testimonial'),
            'typography_title__note' => __('Font, size, color and spacing of the testimonial title.', 'gs-testimonial'),
            'typography_testimonial__note' => __('Font, size, color and spacing of the testimonial text.', 'gs-testimonial'),
            'typography_read_more__note' => __('Font, size, color and spacing of the Read More link.', 'gs-testimonial'),
            'typography_reviewer_name__note' => __('Font, size, color and spacing of the reviewer\'s name.', 'gs-testimonial'),
            'typography_designation__note' => __('Font, size, color and spacing of the reviewer\'s job title.', 'gs-testimonial'),
            'typography_company_name__note' => __('Font, size, color and spacing of the company name.', 'gs-testimonial'),
            'typography_company_email__note' => __('Font, size, color and spacing of the reviewer\'s email.', 'gs-testimonial'),
            'typography_company_phone__note' => __('Font, size, color and spacing of the reviewer\'s phone number.', 'gs-testimonial'),
            'info_icon_color__note' => __('The color of the small icons beside the reviewer\'s contact details.', 'gs-testimonial'),
            'gs_average_ratings__details' => __('Show the average star rating of all the testimonials above the rating filter tabs.', 'gs-testimonial'),
            'gs_slider_move_items__details' => __('How many testimonials move with each arrow click or autoplay step.', 'gs-testimonial'),
            'line-control__help' => __('With Allow HTML on, the text is cut after this many lines and a Read More link shows the rest.', 'gs-testimonial'),
            'categories__help' => __('Show only testimonials in these categories. Leave empty to show all.', 'gs-testimonial'),
            'tags__help' => __('Show only testimonials with these tags. Leave empty to show all.', 'gs-testimonial'),
            'authors__help' => __('Show only testimonials from these reviewers, in the order you set below. Leave empty to show all.', 'gs-testimonial'),
            'exclude_categories__help' => __('Hide testimonials in these categories.', 'gs-testimonial'),
            'exclude_tags__help' => __('Hide testimonials with these tags.', 'gs-testimonial'),
            'exclude_authors__help' => __('Hide testimonials from these reviewers.', 'gs-testimonial'),
            'toggle_on' => __('On', 'gs-testimonial'),
            'toggle_off' => __('Off', 'gs-testimonial'),
            'auto' => __('Auto', 'gs-testimonial'),
            'default' => __('Default', 'gs-testimonial'),
            'clear' => __('Clear', 'gs-testimonial'),
            'loading' => __('Loading...', 'gs-testimonial'),
            'no-matching-options' => __('Sorry, no matching options.', 'gs-testimonial'),
            'option-not-available' => __('This option is not available here.', 'gs-testimonial'),
            'upgrade-to-pro-link' => __('Upgrade to Pro', 'gs-testimonial'),
            'to-get-advanced-features' => __('to get the advanced features.', 'gs-testimonial'),
            'include' => __('Include', 'gs-testimonial'),
            'exclude' => __('Exclude', 'gs-testimonial'),
            'card_fields' => __('Card Fields', 'gs-testimonial'),
            'popup_fields' => __('Popup Fields', 'gs-testimonial'),
            'drag' => __('Drag', 'gs-testimonial'),
            'card_order_help' => __('Parts with arrows can change place inside their own group: title, text and rating together, and name, job title, company, phone and email together. Other parts keep the place the design gives them.', 'gs-testimonial'),
            'move_up' => __('Move up', 'gs-testimonial'),
            'move_down' => __('Move down', 'gs-testimonial'),
            'typo_family' => __('Family', 'gs-testimonial'),
            'typo_size' => __('Size', 'gs-testimonial'),
            'typo_color' => __('Color', 'gs-testimonial'),
            'typo_hover_color' => __('Hover Color', 'gs-testimonial'),
            'typo_weight' => __('Weight', 'gs-testimonial'),
            'typo_transform' => __('Transform', 'gs-testimonial'),
            'typo_style' => __('Style', 'gs-testimonial'),
            'typo_decoration' => __('Decoration', 'gs-testimonial'),
            'typo_line_height' => __('Line Height', 'gs-testimonial'),
            'typo_letter_spacing' => __('Letter Spacing', 'gs-testimonial'),
            'bulk-col-no' => __('No', 'gs-testimonial'),
            'bulk-col-image' => __('Image', 'gs-testimonial'),
            'bulk-col-title' => __('Title', 'gs-testimonial'),
            'bulk-col-reviewer' => __('Reviewer', 'gs-testimonial'),
            'bulk-col-designation' => __('Designation', 'gs-testimonial'),
            'bulk-col-email' => __('Email', 'gs-testimonial'),
            'bulk-col-status' => __('Status', 'gs-testimonial'),
            'bulk-waiting' => __('Waiting', 'gs-testimonial'),
            'bulk-importing' => __('Importing', 'gs-testimonial'),
            'bulk-done' => __('Done', 'gs-testimonial'),
            'bulk-failed' => __('Failed', 'gs-testimonial'),
            'something-wrong' => __('Something went wrong. Please try again.', 'gs-testimonial'),
            'import-done' => __('Import finished.', 'gs-testimonial'),
            'export-success' => __('Data exported.', 'gs-testimonial'),
            'export-failed' => __('Could not export the data. Please try again.', 'gs-testimonial'),
            'demo-remove-all-confirm' => __('This removes the demo testimonials, shortcodes, images and categories that the demo importer added. Anything you have changed stays.', 'gs-testimonial'),
            'demo-remove-items-confirm' => __('This removes the demo testimonials, images and categories that the demo importer added. Anything you have changed stays.', 'gs-testimonial'),
            'demo-remove-shortcodes-confirm' => __('This removes the demo shortcodes that the demo importer added. Shortcodes you have changed stay.', 'gs-testimonial'),
            'please-select-any-shortcode' => __('Select at least one shortcode first.', 'gs-testimonial'),
            'create-shortcode' => __('Create Shortcode', 'gs-testimonial'),
            'edit-shortcode' => __('Edit Shortcode', 'gs-testimonial'),
            'create-a-new-shortcode-and' => __('Create a new shortcode and add it to any page or post.', 'gs-testimonial'),

            'filter_all_text'               => __('Filter All Text', 'gs-testimonial'),
            'filter_all_text__details'      => __('The label of the tab that shows every testimonial, such as All.', 'gs-testimonial'),
            'details-control'              => __('Details Control', 'gs-testimonial'),
            'gs_tm_text_unit'              => __('Count By', 'gs-testimonial'),
            'gs_tm_text_unit__help'        => __('Shorten each testimonial by characters or by whole words. Set Details Control to 0 to show the whole text.', 'gs-testimonial'),
            'details-control__help'       => __('About how many characters of each testimonial to show before Read More. The text is cut at a whole word, so it can be a little shorter.', 'gs-testimonial'),
            'define-max-number'           => __('Define Max Number', 'gs-testimonial'),
            'autoplay'                   => __('Enable Autoplay', 'gs-testimonial'),
            'autoplay_delay'             => __('Autoplay Delay', 'gs-testimonial'),
            'pause_on_hover'             => __('Pause On Hover', 'gs-testimonial'),
            'pause_on_hover__details'     => __('Stop autoplay while a visitor\'s mouse is over the slider, so they can finish reading.', 'gs-testimonial'),
            'reverse_direction'            => __('Reverse Direction', 'gs-testimonial'),
            'reverse_direction__details'    => __('Slide from left to right instead of right to left.', 'gs-testimonial'),
            'border_thickness'              => __('Border Thickness', 'gs-testimonial'),
            'border_thickness__help'       => __('Author image Border Thickness. Default 3 PX. Max 10 PX', 'gs-testimonial'),
            'designation_label'            => __('Designation Label', 'gs-testimonial'),
            'designation_label__help'      => __('Designation Label', 'gs-testimonial'),
            'company_label'                => __('Company Label', 'gs-testimonial'),
            'company_label__help'          => __('Company Label', 'gs-testimonial'),
            'image_height'                 => __('Image Height', 'gs-testimonial'),
            'image_height__help'           => __('Author image size in height. Default 86 PX. Max 125 PX Note : Use same size height & width to display Round image ( Pro Feature )', 'gs-testimonial'),
            'image_width'                  => __('Image Width', 'gs-testimonial'),
            'image_width__help'            => __('Author image size in width. Default 86 PX. Max 125 PX', 'gs-testimonial'),
            'filter_cat_pos'               => __('Filter Category Position', 'gs-testimonial'),
            'allow_html'                   => __('Allow HTML', 'gs-testimonial'),
            'allow_html__details'          => __('Keep formatting such as bold text and links in the testimonial. The text is then shortened by lines (Line Control) instead of characters.', 'gs-testimonial'),
            'line-control'                 => __('Line Control', 'gs-testimonial'),
            'line-control__details'        => __('Enable / Disable Line Control', 'gs-testimonial'),
            'show_popup_rating'            => __('Show Rating on Popup', 'gs-testimonial'),
            'show_popup_rating__details'   => __('Enable / Disable Rating on Popup', 'gs-testimonial'),
            'show_published_date'          => __('Show Published Date on Popup', 'gs-testimonial'),
            'show_published_date__details' => __('Enable / Disable Published Date', 'gs-testimonial'),
            'gs_tm_readmore'               => __('Show Read More', 'gs-testimonial'),
            'view_type'                    => __('View Type', 'gs-testimonial'),
            'popup_style'                  => __('Popup Style', 'gs-testimonial'),
            'imageModes'                   => __('Image Mode', 'gs-testimonial'),
            'imageSizes'                   => __('Image Sizes', 'gs-testimonial'),
            'imageSizes--help'             => __('The image size WordPress serves for reviewer photos. Smaller sizes load faster; Thumbnail suits most designs.', 'gs-testimonial'),
            'image_style'                  => __('Image Style', 'gs-testimonial'),
            'desktop_columns'              => __('Desktop Columns', 'gs-testimonial'),
            'tablet_columns'               => __('Tablet Columns', 'gs-testimonial'),
            'columns_mobile'               => __('Mobile Columns', 'gs-testimonial'),
            'columns_small_mobile'         => __('Small Mobile Columns', 'gs-testimonial'),
            'theme'                        => __('Theme', 'gs-testimonial'),
            'design_version'               => __('Card Look', 'gs-testimonial'),
            'design_version__note'         => __('Modern is the refreshed design with soft shadows, clean type and hover motion. Choose Classic to keep the original look of the cards.', 'gs-testimonial'),
            'speed'                        => __('Carousel Speed', 'gs-testimonial'),
            'count'                        => __('Count', 'gs-testimonial'),
            'count--help'                  => __('How many testimonials to show. Use -1 to show all of them.', 'gs-testimonial'),
            'pagination'                   => __('Pagination', 'gs-testimonial'),
            'pagination--help'             => __('Show the testimonials in pages. Works in the Grid, List and Masonry views. Count is still the total number of testimonials.', 'gs-testimonial'),
            'per_page'                     => __('Per Page', 'gs-testimonial'),
            'per_page--help'               => __('How many testimonials to show at a time.', 'gs-testimonial'),
            'load_more_text'               => __('Button Text', 'gs-testimonial'),
            'load_more_text--help'         => __('Text of the button. Leave empty for "Load more".', 'gs-testimonial'),
            'pagination_color'             => __('Pagination Color', 'gs-testimonial'),
            'pagination_color--help'       => __('Color of the button or the current page number.', 'gs-testimonial'),
            'orderby'                      => __('OrderBy', 'gs-testimonial'),
            'orderby--help'                => __('What to sort testimonials by. Custom Order follows the order you set on the Sort Order page (Pro).', 'gs-testimonial'),
            'order'                        => __('Order', 'gs-testimonial'),
            'order--help'                  => __('ASC shows the oldest or A to Z first; DESC shows the newest or Z to A first.', 'gs-testimonial'),
            'categories'                   => __('Categories', 'gs-testimonial'),
            'tags'                         => __('Tags', 'gs-testimonial'),
            'category--help'               => __('Select specific categories to show that specific categories testimonials.', 'gs-testimonial'),
            'exclude-category'             => __('Exclude Category', 'gs-testimonial'),
            'exclude-category--help'       => __('Select specific categories to hide that specific categories testimonials.', 'gs-testimonial'),
            'ratings'                      => __('Ratings', 'gs-testimonial'),
            'ratings--help'                => __('Show only testimonials with these star ratings. Leave empty to show all.', 'gs-testimonial'),
            'exclude-ratings'              => __('Exclude Ratings', 'gs-testimonial'),
            'exclude-ratings--help'        => __('Hide testimonials with these star ratings.', 'gs-testimonial'),
            'authors'                      => __('Reviewer', 'gs-testimonial'),
            'authors--help'                => __('Select specific authors to show that specific authors testimonials.', 'gs-testimonial'),
            'exclude-authors'              => __('Exclude Authors', 'gs-testimonial'),
            'exclude-authors--help'        => __('Select specific authors to hide that specific authors testimonials.', 'gs-testimonial'),

            'preferences'                  => __('Preferences', 'gs-testimonial'),
            'save-preferences'             => __('Save Preferences', 'gs-testimonial'),
            'custom-css'                   => __('Custom CSS', 'gs-testimonial'),
            'enable_single_page'           => __('Enable Single Pages', 'gs-testimonial'),
            'enable_single_page-details'   => __('Creates a public URL for each testimonial (e.g. /gs-testimonial/name/). Required for Single Page link type.', 'gs-testimonial'),
            'single_page_style'            => __('Single Page Style', 'gs-testimonial'),
            'single_page_style-details'    => __('Default layout for all testimonial single pages.', 'gs-testimonial'),
            'single_page_look'             => __('Single Page Look', 'gs-testimonial'),
            'single_page_look-details'     => __('Modern is the refreshed design. Choose Classic to keep the original look of the single pages.', 'gs-testimonial'),
            'single_page_fields'           => __('Single Page Fields', 'gs-testimonial'),
            'single_page_fields-details'   => __('Control which fields appear on testimonial single pages for this shortcode.', 'gs-testimonial'),
            'gstm_link_type'               => __('Details Link Type', 'gs-testimonial'),
            'gstm_link_type-details'       => __('How Read More opens testimonial details. Popup keeps users on the page; Single Page uses a dedicated URL (SEO friendly).', 'gs-testimonial'),
            'read_more_text'               => __('Read More Text', 'gs-testimonial'),
            'company-label'                => __('Company Label', 'gs-testimonial'),
            'company-label--help'          => __('Set company label', 'gs-testimonial'),
            'designation-label'            => __('Designation Label', 'gs-testimonial'),
            'designation-label--help'      => __('Set designation label', 'gs-testimonial'),
            'loadmore-button-label'        => __('Loadmore Button Label', 'gs-testimonial'),
            'loadmore-button-label--help'  => __('Set designation label', 'gs-testimonial'),

            'shortcodes'                    => __('Shortcodes', 'gs-testimonial'),
            'shortcode'                     => __('Shortcode', 'gs-testimonial'),
            'global-settings-label'         => __('Global settings which are going to work on the whole plugin.', 'gs-testimonial'),
            'all-shortcodes'                => __('All shortcodes', 'gs-testimonial'),
            'create-new-shortcode'          => __('Create New Shortcode', 'gs-testimonial'),
            'name'                          => __('Name', 'gs-testimonial'),
            'action'                        => __('Action', 'gs-testimonial'),
            'actions'                       => __('Actions', 'gs-testimonial'),
            'edit'                          => __('Edit', 'gs-testimonial'),
            'clone'                         => __('Clone', 'gs-testimonial'),
            'delete'                        => __('Delete', 'gs-testimonial'),
            'delete-all'                    => __('Delete All', 'gs-testimonial'),
            'general-settings'              => __('General', 'gs-testimonial'),
            'style-settings'                => __('Style', 'gs-testimonial'),
            'query-settings'                => __('Query', 'gs-testimonial'),
            'general-settings-short'        => __('General', 'gs-testimonial'),
            'shortcode-settings'            => __('Shortcode Settings', 'gs-testimonial'),
            'live-preview'                  => __('Live Preview', 'gs-testimonial'),
            'refresh-preview'               => __('Refresh Preview', 'gs-testimonial'),
            'live-preview-info'             => __('This is a live preview of your shortcode. Changes on the left will update automatically.', 'gs-testimonial'),
            'live-preview-info-short'       => __('Changes update automatically.', 'gs-testimonial'),
            'device-columns-hint'           => __('Set columns per device. The highlighted row matches the preview device.', 'gs-testimonial'),
            'columns'                       => __('Columns', 'gs-testimonial'),
            'copy-shortcode'                => __('Copy Shortcode', 'gs-testimonial'),
            'copy'                          => __('Copy', 'gs-testimonial'),
            'copied'                        => __('Copied', 'gs-testimonial'),
            'style-settings-short'          => __('Style', 'gs-testimonial'),
            'query-settings-short'          => __('Query', 'gs-testimonial'),
            'visibility-settings-short'     => __('Visibility', 'gs-testimonial'),
            'schema-settings-short'         => __('SEO', 'gs-testimonial'),
            'schema_enabled'                => __('Review schema', 'gs-testimonial'),
            'schema_enabled__details'       => __('Adds the reviews shown here to the page data search engines read (JSON-LD). Leave it off if another plugin already adds review schema for the same item.', 'gs-testimonial'),
            'schema_type'                   => __('Reviews are about', 'gs-testimonial'),
            'schema_type__details'          => __('Pick the kind of item your customers reviewed.', 'gs-testimonial'),
            'schema_self_note'              => __('Google does not show stars for reviews about your own business on your own site. The data is still valid and other services can read it.', 'gs-testimonial'),
            'schema_stars_note'             => __('Google decides if and when stars show up in search results. Only reviews with a star rating are used, and only real ones are allowed.', 'gs-testimonial'),
            'schema_missing'                => __('Nothing is added to the page until you fill in:', 'gs-testimonial'),
            'schema_required'               => __('required', 'gs-testimonial'),
            'visibility-settings'           => __('Visibility', 'gs-testimonial'),
            'name-of-the-shortcode'         => __('Name of the Shortcode', 'gs-testimonial'),
            'save-shortcode'                => __('Save Shortcode', 'gs-testimonial'),
            'back-to-shortcodes'            => __('Back To WP', 'gs-testimonial'),
            'shortcode-name'                => __('Shortcode Name', 'gs-testimonial'),

            'carousel_navs_enabled' => __('Enable Carousel Navs', 'gs-testimonial'),
            'carousel_navs_enabled__details' => __('Show previous and next arrows. Some designs have no arrows.', 'gs-testimonial'),

            'carousel_navs_style' => __('Carousel Navs Style', 'gs-testimonial'),
            'carousel_navs_style__details' => __('The design of the arrows. Not every design uses arrows.', 'gs-testimonial'),

            'gs_slider_nav_color' => __('Nav Color', 'gs-testimonial'),
            'gs_slider_nav_bg_color' => __('Nav BG Color', 'gs-testimonial'),
            'gs_slider_nav_hover_color' => __('Nav Hover Color', 'gs-testimonial'),
            'gs_slider_nav_hover_bg_color' => __('Nav Hover BG Color', 'gs-testimonial'),

            'carousel_dots_enabled' => __('Enable Carousel Dots', 'gs-testimonial'),
            'carousel_dots_enabled__details' => __('Show a row of dots, one per slide. Some designs have no dots.', 'gs-testimonial'),

            'dynamic_dots_enabled' => __('Enable Dynamic Dots', 'gs-testimonial'),
            'dynamic_dots_enabled__details' => __('Shrink the dots far from the current slide, so a long row of dots stays short.', 'gs-testimonial'),

            'carousel_dots_style' => __('Dots Style', 'gs-testimonial'),
            'carousel_dots_style__details' => __('The design of the dots. Not every design uses dots.', 'gs-testimonial'),

            'carousel_dots_position' => __('Dots Position', 'gs-testimonial'),
            'carousel_dots_position__details' => __('Where the dots sit. Not every design uses dots.', 'gs-testimonial'),

            'gs_slider_dot_color' => __('Dots Color', 'gs-testimonial'),
            'gs_slider_dot_hover_color' => __('Dots Active Color', 'gs-testimonial'),

            'filters_tab_style'             => __('Filter Tab Style', 'gs-testimonial'),
            'filters_tab_style__details'    => __('The design of the filter tabs.', 'gs-testimonial'),
            'filters_tab_align'             => __('Tab alignment', 'gs-testimonial'),
            'filter_show_count'             => __('Show item counts', 'gs-testimonial'),
            'filter_show_count__details'    => __('Show how many testimonials each filter tab holds, in a small badge next to its label.', 'gs-testimonial'),
            'filters_tab_align__details'    => __('Align the filter tab row to the left, center, or right.', 'gs-testimonial'),

            'filter_appearance'             => __('Filter appearance', 'gs-testimonial'),
            'filter_tab_default'            => __('Default', 'gs-testimonial'),
            'filter_tab_hover_focus'        => __('Hover & focus', 'gs-testimonial'),
            'filter_tab_active'             => __('Active', 'gs-testimonial'),
            'filter_hover_focus_hint'       => __('Keyboard focus uses the same colors as hover.', 'gs-testimonial'),
            'filter_hover_on_active'        => __('Active tab when hovered', 'gs-testimonial'),
            'filter_hover_on_active__details' => __('Keep active: selected tab stays Active colors on hover/focus. Use hover: it temporarily uses Hover & focus colors (useful to preview those colors on any tab).', 'gs-testimonial'),

            'filter_color'                  => __('Color', 'gs-testimonial'),
            'filter_color_hover'            => __('Hover Color', 'gs-testimonial'),
            'filter_bg_color'               => __('BG Color', 'gs-testimonial'),
            'filter_bg_color_hover'         => __('Hover BG Color', 'gs-testimonial'),
            'filter_border_color'           => __('Border Color', 'gs-testimonial'),

            'filter_color_active'           => __('Color', 'gs-testimonial'),
            'filter_bg_color_active'        => __('BG Color', 'gs-testimonial'),
            'filter_border_color_active'    => __('Border Color', 'gs-testimonial'),

            'item_bg_color'                 => __('Box Background Color', 'gs-testimonial'),
            'ratings_color'                 => __('Ratings Color', 'gs-testimonial'),
            'rating_distribution_bar_color'   => __('Bar Color', 'gs-testimonial'),
            'rating_distribution_track_color' => __('Bar Track Color', 'gs-testimonial'),
            'rating_distribution_track_height' => __('Bar height (px)', 'gs-testimonial'),
            'info_color'                    => __('Info Color', 'gs-testimonial'),
            'info_icon_color'               => __('Info Icon Color', 'gs-testimonial'),

            'export-data'                   => __('Export Data', 'gs-testimonial'),
            'export-data--description'      => __('Export Solid Testimonials data to use on another site.', 'gs-testimonial'),

            'import-data'                   => __('Import Data', 'gs-testimonial'),
            'import-data--description'      => __('Import Solid Testimonials data exported from another site.', 'gs-testimonial'),

            'export-testimonial-data'       => __('Export Testimonial', 'gs-testimonial'),
            'export-shortcodes-data'        => __('Export Shortcodes', 'gs-testimonial'),
            'export-settings-data'          => __('Export Settings', 'gs-testimonial'),
            'import-choose-file'            => __('Choose a .zip file or drop it here', 'gs-testimonial'),

            // Shortcodes list
            'search-shortcodes'             => __('Search shortcodes', 'gs-testimonial'),
            'page-previous'                 => __('Previous', 'gs-testimonial'),
            'page-next'                     => __('Next', 'gs-testimonial'),
            'used-on'                       => __('Used On', 'gs-testimonial'),
            'usage-none'                    => __('Not found', 'gs-testimonial'),
            'usage-checking'                => __('Checking...', 'gs-testimonial'),
            /* translators: %s: number of hidden pages */
            'usage-more'                    => __('+%s more', 'gs-testimonial'),
            'usage-less'                    => __('Show less', 'gs-testimonial'),
            'no-shortcodes-match'           => __('No shortcodes match your search.', 'gs-testimonial'),
            /* translators: 1: first row, 2: last row, 3: total rows */
            'showing-shortcodes'            => __('Showing %1$s to %2$s of %3$s', 'gs-testimonial'),
            /* translators: %s: number of selected shortcodes */
            'selected-shortcodes'           => __('%s selected', 'gs-testimonial'),
            'delete-shortcodes-title'       => __('Are you sure?', 'gs-testimonial'),
            'delete-shortcode-confirm'      => __('This deletes the shortcode. Pages that use it will no longer show its testimonials.', 'gs-testimonial'),
            /* translators: %s: number of selected shortcodes */
            'delete-shortcodes-confirm'     => __('This deletes %s shortcodes. Pages that use them will no longer show their testimonials.', 'gs-testimonial'),
            'delete-shortcodes-cancel'      => __('Cancel', 'gs-testimonial'),

            // Preferences cards
            'pref-card-pages'               => __('Single Pages', 'gs-testimonial'),
            'pref-card-pages--desc'         => __('Give each testimonial its own page and pick its layout.', 'gs-testimonial'),
            'pref-card-text'                => __('Text', 'gs-testimonial'),
            'pref-card-text--desc'          => __('Words shown on the front end of every shortcode.', 'gs-testimonial'),
            'read_more_text-details'        => __('Text of the link that opens the full testimonial.', 'gs-testimonial'),
            'pref-card-css'                 => __('Custom CSS', 'gs-testimonial'),
            'pref-card-css--desc'           => __('Your own styles for every testimonial shortcode.', 'gs-testimonial'),
            'custom-css--details'           => __('Plain CSS only. It is added with the plugin styles on every page that shows a testimonial shortcode.', 'gs-testimonial'),

            // Bulk Import
            'bulk-import'                   => __('Bulk Import', 'gs-testimonial'),
            'bulk-import-description'       => __('Add many testimonials at once from a CSV file.', 'gs-testimonial'),
            'bulk-choose-file'              => __('Choose a .csv file or drop it here', 'gs-testimonial'),
            'bulk-reading'                  => __('Reading the file…', 'gs-testimonial'),
            'bulk-empty'                    => __('No testimonials found in this file.', 'gs-testimonial'),
            'bulk-format-title'             => __('CSV Format', 'gs-testimonial'),
            'bulk-format-desc'              => __('Get the sample file from the guide so the columns match.', 'gs-testimonial'),
            'bulk-format-columns'           => __('A header row with these 15 columns: title, details, reviewer_name, designation, email, phone, organization_name, address, website_url, video_url, star_ratings, image, company_logo, categories, social_profiles', 'gs-testimonial'),
            'bulk-format-name'              => __('Title or reviewer name is required; leave other cells empty if unused', 'gs-testimonial'),
            'bulk-format-image'             => __('Image and company logo take a Media Library ID or URL', 'gs-testimonial'),
            'bulk-format-lists'             => __('Separate several categories with commas; social profiles are icon|link', 'gs-testimonial'),
            'bulk-guide'                    => __('Bulk Import Guide & Sample CSV', 'gs-testimonial'),
            /* translators: %d: number of testimonials */
            'bulk-found'                    => __('%d testimonials found', 'gs-testimonial'),
            'bulk-review-desc'              => __('Check the list, then start the import.', 'gs-testimonial'),
            'bulk-done-desc'                => __('Import finished. Choose another file to add more testimonials.', 'gs-testimonial'),
            'bulk-start'                    => __('Start Importing', 'gs-testimonial'),
            'bulk-choose-another'           => __('Choose Another File', 'gs-testimonial'),
            'bulk-pro-text'                 => __('Bulk Import is a Pro feature. Upgrade to add testimonials from a CSV file.', 'gs-testimonial'),
            'upgrade-to-pro'                => __('Upgrade to Pro', 'gs-testimonial'),

            // Demo Data
            'install-demo-data'             => __('Install Demo Data', 'gs-testimonial'),
            'demo-all-desc'                 => __('Import the testimonials and shortcodes together to see every layout in action.', 'gs-testimonial'),
            'demo-import-all'               => __('Import All', 'gs-testimonial'),
            'demo-all-imported'             => __('All imported', 'gs-testimonial'),
            'demo-remove-all'               => __('Remove All', 'gs-testimonial'),
            'demo-import'                   => __('Import', 'gs-testimonial'),
            'demo-imported'                 => __('Imported', 'gs-testimonial'),
            'demo-remove'                   => __('Remove', 'gs-testimonial'),
            'demo-items-title'              => __('Demo Testimonials', 'gs-testimonial'),
            'demo-items-desc'               => __('Sample testimonials with reviewer photos and details.', 'gs-testimonial'),
            'demo-items-count'              => __('6 testimonials', 'gs-testimonial'),
            'demo-items-photos'             => __('6 reviewer photos', 'gs-testimonial'),
            'demo-items-photos-pro'         => __('6 reviewer photos and 6 company logos', 'gs-testimonial'),
            'demo-items-taxonomies'         => __('3 testimonial categories', 'gs-testimonial'),
            'demo-shortcodes-title'         => __('Premade Shortcodes', 'gs-testimonial'),
            'demo-shortcodes-desc'          => __('Ready-made layouts to try or copy.', 'gs-testimonial'),
            'demo-shortcodes-count'         => __('4 premade shortcodes', 'gs-testimonial'),
            'demo-shortcodes-layouts'       => __('Grid, carousel and filter layouts', 'gs-testimonial'),
            'demo-processing'               => __('Processing…', 'gs-testimonial'),
            'demo-processing-desc'          => __('Please wait until the process is completed.', 'gs-testimonial'),

            // Popup Visibility Text
            'gstm-title'                   => __('Title', 'gs-testimonial'),
            'gstm-company-logo'            => __('Company Logo', 'gs-testimonial'),
            'gstm-reviewer-name'           => __('Reviewer Name', 'gs-testimonial'),
            'gstm-description'             => __('Description', 'gs-testimonial'),
            'gstm-mobile'                  => __('Mobile', 'gs-testimonial'),
            'gstm-ratings'                 => __('Ratings', 'gs-testimonial'),
            'gstm-address'                 => __('Address', 'gs-testimonial'),
            'gstm-website-url'             => __('Website URL', 'gs-testimonial'),
            'gstm-publish-date'            => __('Publish Date', 'gs-testimonial'),
            'gstm-social-icons'            => __('Social Icons', 'gs-testimonial'),
            'gstm-reviewer-image'          => __('Reviewer Image', 'gs-testimonial'),
            'gstm-company-name'            => __('Company Name', 'gs-testimonial'),
            'gstm-email'                   => __('Email Address', 'gs-testimonial'),
            'gstm-reviewer-designation'    => __('Designation', 'gs-testimonial'),

            'gstm-card-title'              =>  __('Title', 'gs-testimonial'),
            'gstm-card-designation'         =>  __('Designation', 'gs-testimonial'),
            'gstm-card-description'          =>  __('Description', 'gs-testimonial'),
            'gstm-card-ratings'               =>  __('Ratings', 'gs-testimonial'),
            'gstm-card-reviewer-image'        =>  __('Reviewer Image', 'gs-testimonial'),
            'gstm-card-reviewer-name'         =>  __('Reviewer Name', 'gs-testimonial'),
            'gstm-card-reviewer-designation'  =>  __('Reviewer Designation', 'gs-testimonial'),
            'gstm-card-company-name'         =>  __('Company Name', 'gs-testimonial'),
            'gstm-card-company-image'       =>  __('Company Logo', 'gs-testimonial'),
            'gstm-card-mobile'             =>  __('Mobile', 'gs-testimonial'),
            'gstm-card-email'             =>  __('Email', 'gs-testimonial'),
            'gstm-card-address'          =>  __('Address', 'gs-testimonial'),
            'gstm-card-bg-icon'          =>  __('Quote Icon', 'gs-testimonial'),
            'gstm-card-website-url'      =>  __('Website', 'gs-testimonial'),
            'gstm-card-publish-date'     =>  __('Publish Date', 'gs-testimonial'),
            'gstm-card-social-icons'     =>  __('Social Icons', 'gs-testimonial'),

            'gs_filter_by'                =>  __('Filter By', 'gs-testimonial'),
            'desktop'                      =>  __('Desktop', 'gs-testimonial'),
            'tablet'                        =>  __('Tablet', 'gs-testimonial'),
            'mobile_landscape'                =>  __('Mobile Landscape', 'gs-testimonial'),
            'mobile'                           =>  __('Mobile', 'gs-testimonial'),

            'filters_rats_tab_style'           =>  __('Rating Style', 'gs-testimonial'),
            'gs_ratings_icon'                 => __('Select Ratings Icon', 'gs-testimonial'),
            'gs_average_ratings'             => __('Show/Hide Average Ratings', 'gs-testimonial'),
            'gs_rating_show_distribution'    => __('Show Rating Distribution Bars', 'gs-testimonial'),
            'gs_rating_show_chips'           => __('Show Rating Filter Chips', 'gs-testimonial'),
        
            'linear_range'                 => __('Angle (°)', 'gs-testimonial'),
            'typography_title'            => __('Testimonial Title ', 'gs-testimonial'),
            'typography_testimonial'     => __('Testimonial', 'gs-testimonial'),
            'typography_read_more'       => __('Read More', 'gs-testimonial'),
            'typography_reviewer_name'   => __('Reviewer Name ', 'gs-testimonial'),
            'typography_designation'      => __('Designation', 'gs-testimonial'),
            'typography_company_name'       => __('Company Name ', 'gs-testimonial'),
            'typography_company_phone'       => __('Company Phone', 'gs-testimonial'),
            'typography_company_email'       => __('Company Email', 'gs-testimonial'),
        
            'gs_box_bg_color'              => __('Box Background Type', 'gs-testimonial'),
            'gs_box_gradient_bg'         => __('Gradient BG Color', 'gs-testimonial'),
            'gs_slider_move_items'       => __('Move Items', 'gs-testimonial'),

            'social_icon_style'                        => __('Social Icon Styles', 'gs-testimonial'),
            'gstm_social_icon_bg_color'                => __('Icon BG Color', 'gs-testimonial'),
            'gstm_social_icon_color'                   => __('Icon Color', 'gs-testimonial'),
            'gstm_social_icon_hover_bg_color'          => __('Icon Hover BG Color', 'gs-testimonial'),
            'gstm_social_icon_hover_color'             => __('Icon Hover Color', 'gs-testimonial'),
            'gstm_social_icon_font_size'               => __('Icon Size', 'gs-testimonial'),
            'gstm_social_icon_width'                   => __('Icon Width', 'gs-testimonial'),
            'gstm_social_icon_height'                  => __('Icon Height', 'gs-testimonial'),
            'popup_hover_icon_font_size'               => __('Hover Icon Size', 'gs-testimonial'),
            
        ];
    }
}
