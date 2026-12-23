<?php
namespace GSTM;

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Turns the settings saved on a Testimonials block into full shortcode settings.
 *
 * Anyone who can edit a post can write these, so only known keys pass, colors must look
 * like colors, and Pro values fall back to the free default when Pro is not active.
 */
class Block_Settings {

	/** Block setting => list in Builder::get_shortcode_default_options() style getters. */
	private static function choices() {
		$builder = plugin()->builder;

		return [
			'view_type'              => $builder->get_view_types(),
			'theme'                  => $builder->_themes(),
			'design_version'         => $builder->get_design_versions(),
			'image_style'            => $builder->get_image_styles(),
			'imageMode'              => $builder->get_image_modes(),
			'imageSize'              => $builder->get_possible_thumbnail_sizes(),
			'orderby'                => $builder->get_order_by(),
			'order'                  => $builder->_get_order(),
			'pagination'             => Pagination::modes(),
			'gstm_link_type'         => $builder->get_link_types(),
			'gs_tm_text_unit'        => $builder->get_text_units(),
			'popup_style'            => $builder->get_popup_styles(),
			'desktop_columns'        => $builder->get_columns_all(),
			'tablet_columns'         => $builder->get_columns_all(),
			'columns_mobile'         => $builder->get_columns_all(),
			'columns_small_mobile'   => $builder->get_columns_all(),
			'carousel_navs_style'    => $builder->get_carousel_nav_styles(),
			'carousel_dots_style'    => $builder->get_carousel_dot_styles(),
			'gs_filter_by'           => $builder->gs_filter_by(),
			'filters_tab_style'      => $builder->get_filters_tab_styles(),
			'filters_tab_align'      => $builder->get_filters_tab_align_options(),
			'filters_rats_tab_style' => $builder->get_filters_rats_tab_styles(),
			'social_icon_style'      => $builder->get_social_icon_style(),
			'carousel_dots_position' => $builder->get_carousel_dot_positions(),
			'filter_hover_on_active' => $builder->get_filter_hover_on_active_options(),
			'gs_box_bg_color'        => $builder->gs_box_bg_color_option(),
			'gs_ratings_icon'        => self::rating_icons(),
		];
	}

	const TOGGLES = [ 'isAutoplay', 'pause_on_hover', 'carousel_navs_enabled', 'carousel_dots_enabled', 'filter_show_count', 'dynamic_dots_enabled', 'gs_tm_readmore', 'gs_average_ratings', 'gs_rating_show_distribution', 'gs_rating_show_chips' ];

	const PRO_TOGGLES = [ 'reverse_direction', 'allow_html' ];

	/** Key => [ min, max ]. */
	const NUMBERS = [
		'count'              => [ -1, 200 ],
		'gs_tm_details_contl' => [ 0, 5000 ],
		'speed'              => [ 100, 20000 ],
		'autoplay_delay'     => [ 500, 60000 ],
		'per_page'           => [ 1, Pagination::MAX_PER_PAGE ],
		'gs_tm_line_contl'   => [ 1, 20 ],
		'gs_slider_move_items' => [ 1, 10 ],
		'rating_distribution_track_height' => [ 2, 48 ],
	];

	const TERM_LISTS = [ 'categories', 'excludeCategories' ];

	const PRO_NUMBER_LISTS = [ 'tags', 'excludeTags', 'ratings', 'excludeRatings' ];

	const PRO_TEXT_LISTS = [ 'authors', 'excludeAuthors' ];

	/** Pro numbers. Key => [ min, max ]. */
	const PRO_NUMBERS = [
		'linear_range'               => [ 0, 360 ],
		'gstm_social_icon_font_size' => [ 8, 80 ],
		'gstm_social_icon_width'     => [ 16, 120 ],
		'gstm_social_icon_height'    => [ 16, 120 ],
		'popup_hover_icon_font_size' => [ 8, 80 ],
	];

	const PRO_COLORS = [
		'gstm_social_icon_bg_color', 'gstm_social_icon_color', 'gstm_social_icon_hover_bg_color', 'gstm_social_icon_hover_color',
		'gs_box_gradient_bg_1', 'gs_box_gradient_bg_2', 'gs_box_gradient_bg_3',
	];

	/** Text that can be styled => typography group. The title is free, the rest Pro. */
	const TEXT_PARTS = [
		'title'       => 'typography_title',
		'content'     => 'typography_testimonial',
		'readmore'    => 'typography_read_more',
		'name'        => 'typography_reviewer_name',
		'designation' => 'typography_designation',
		'company'     => 'typography_company_name',
		'email'       => 'typography_company_email',
		'phone'       => 'typography_company_phone',
	];

	/** Popup field that can be hidden => key in popup_visibility_settings. */
	const POPUP_PARTS = [
		'logo' => 'gstm_logo', 'title' => 'gstm_title', 'content' => 'gstm_description', 'rating' => 'gstm_ratings',
		'image' => 'gstm_reviewer_image', 'name' => 'gstm_reviewer_name', 'designation' => 'gstm_reviewer_designation',
		'company' => 'gstm_company_name', 'phone' => 'gstm_mobile', 'email' => 'gstm_email', 'address' => 'gstm_address',
		'website' => 'gstm_website', 'date' => 'gstm_publish_date', 'social' => 'gstm_social_icons',
	];

	/** Rating icons, as the shortcode builder offers them. Only the star is free. */
	public static function rating_icons() {
		return array_map( static function ( $value ) {
			return [ 'label' => $value, 'value' => $value, 'pro' => 'star' !== $value && ! gstm_fs()->can_use_premium_code() ];
		}, [ 'star', 'love', 'thumb', 'comment', 'grin-stars', 'diamond', 'hourglass', 'circle', 'trophy', 'square', 'moon' ] );
	}

	const COLORS = [
		'item_bg_color', 'ratings_color',
		'gs_slider_nav_color', 'gs_slider_nav_bg_color', 'gs_slider_dot_color', 'gs_slider_dot_hover_color',
		'filter_color', 'filter_bg_color', 'filter_color_active', 'filter_bg_color_active', 'pagination_color',
		'gs_slider_nav_hover_color', 'gs_slider_nav_hover_bg_color', 'filter_color_hover', 'filter_bg_color_hover',
		'filter_border_color', 'filter_border_color_active', 'rating_distribution_bar_color', 'rating_distribution_track_color',
		'info_icon_color',
	];

	/** Block color => typography group it sets. */
	const TEXT_COLORS = [ 'title_color' => 'typography_title' ];

	const PRO_TEXT_COLORS = [
		'content_color'     => 'typography_testimonial',
		'name_color'        => 'typography_reviewer_name',
		'designation_color' => 'typography_designation',
		'readmore_color'    => 'typography_read_more',
		'company_color'     => 'typography_company_name',
		'email_color'       => 'typography_company_email',
		'phone_color'       => 'typography_company_phone',
	];

	/** Card part that can be hidden => key in card_visibility_settings. */
	const CARD_PARTS = [
		'title'       => 'gstm_card_title',
		'content'     => 'gstm_card_description',
		'rating'      => 'gstm_card_ratings',
		'image'       => 'gstm_card_reviewer_image',
		'name'        => 'gstm_card_reviewer_name',
		'designation' => 'gstm_card_reviewer_designation',
		'company'     => 'gstm_card_company_name',
		'logo'        => 'gstm_card_company_image',
		'social'      => 'gstm_card_social_icons',
	];

	const SCREENS = [ 'desktop', 'tablet', 'mobile_landscape', 'mobile' ];

	/**
	 * Parts hidden on some screens: { part: [ screen, … ] }. A part hidden everywhere is left as it is.
	 * Hidden on all four screens counts as hidden, so a reviewer's email then stays out of the page.
	 */
	private static function screens( $clean, $raw, $parts, $target ) {
		if ( ! is_array( $raw ) ) return $clean;
		foreach ( $raw as $part => $screens ) {
			if ( ! isset( $parts[ $part ] ) || ! is_array( $screens ) ) continue;
			$key = $parts[ $part ];
			if ( isset( $clean[ $target ][ $key ] ) ) continue; // Hidden everywhere already.
			$off = array_intersect( self::SCREENS, array_filter( $screens, 'is_string' ) );
			if ( ! $off ) continue;
			foreach ( self::SCREENS as $screen ) {
				$clean[ $target ][ $key ][ $screen ] = ! in_array( $screen, $off, true );
			}
		}
		return $clean;
	}

	/**
	 * The popup shows its parts in the order of popup_visibility_settings. With an order picked,
	 * every part is listed in it; without one nothing changes.
	 */
	private static function popup_order( $clean, $order ) {
		if ( ! is_array( $order ) || ! $order ) return $clean;
		$keys = [];
		foreach ( $order as $part ) {
			if ( is_string( $part ) && isset( self::POPUP_PARTS[ $part ] ) ) $keys[] = self::POPUP_PARTS[ $part ];
		}
		$keys   = array_unique( array_merge( $keys, array_values( self::POPUP_PARTS ) ) );
		$set    = (array) ( $clean['popup_visibility_settings'] ?? [] );
		$all_on = array_fill_keys( self::SCREENS, true );
		$sorted = [];
		foreach ( $keys as $key ) {
			$sorted[ $key ] = $set[ $key ] ?? $all_on;
		}
		$clean['popup_visibility_settings'] = $sorted;
		return $clean;
	}

	public static function color_value( $value ) {
		$value = is_scalar( $value ) ? trim( (string) $value ) : '';

		if ( preg_match( '/^(#[0-9a-f]{3,8}|(rgb|hsl)a?\([\d.,%\s\/]+\)|var\(--wp--preset--color--[a-z0-9-]+\)|[a-z]{3,30})$/i', $value ) ) {
			return $value;
		}

		return '';
	}

	/**
	 * Size, weight, line height, letter spacing, case and slant of one text.
	 */
	public static function text_style( $raw ) {
		$raw   = is_array( $raw ) ? $raw : [];
		$style = [];
		if ( isset( $raw['size'] ) && is_numeric( $raw['size'] ) ) $style['size'] = max( 8, min( 120, (int) $raw['size'] ) );
		if ( isset( $raw['weight'] ) && in_array( (string) $raw['weight'], [ '300', '400', '500', '600', '700', '800' ], true ) ) $style['weight'] = (string) $raw['weight'];
		if ( isset( $raw['lineHeight'] ) && is_numeric( $raw['lineHeight'] ) ) $style['lineHeight'] = max( 0.8, min( 3, round( (float) $raw['lineHeight'], 2 ) ) );
		if ( isset( $raw['letterSpacing'] ) && is_numeric( $raw['letterSpacing'] ) ) $style['letterSpacing'] = max( -5, min( 20, round( (float) $raw['letterSpacing'], 1 ) ) );
		if ( isset( $raw['transform'] ) && in_array( $raw['transform'], [ 'none', 'uppercase', 'lowercase', 'capitalize' ], true ) ) $style['transform'] = $raw['transform'];
		if ( isset( $raw['style'] ) && in_array( $raw['style'], [ 'normal', 'italic' ], true ) ) $style['style'] = $raw['style'];
		return $style;
	}

	/**
	 * Only the settings that are valid for this site, in shortcode settings format.
	 */
	public static function sanitize( $raw ) {

		$raw    = (array) $raw;
		$is_pro = (bool) gstm_fs()->can_use_premium_code();
		$clean  = [];

		foreach ( self::choices() as $key => $options ) {
			if ( ! isset( $raw[ $key ] ) || ! is_scalar( $raw[ $key ] ) ) continue;

			foreach ( $options as $option ) {
				if ( (string) $option['value'] !== (string) $raw[ $key ] ) continue;
				if ( $is_pro || empty( $option['pro'] ) ) $clean[ $key ] = (string) $option['value'];
				break;
			}
		}

		// Blocks made with Pro keep their pages when Pro ends.
		if ( ! isset( $clean['pagination'] ) && in_array( $raw['pagination'] ?? '', [ 'numbered', 'infinite' ], true ) ) {
			$clean['pagination'] = 'load_more';
		}

		foreach ( array_merge( self::TOGGLES, $is_pro ? self::PRO_TOGGLES : [] ) as $key ) {
			if ( isset( $raw[ $key ] ) ) $clean[ $key ] = wp_validate_boolean( $raw[ $key ] );
		}

		foreach ( self::NUMBERS as $key => $range ) {
			if ( isset( $raw[ $key ] ) && is_numeric( $raw[ $key ] ) ) {
				$clean[ $key ] = max( $range[0], min( $range[1], (int) $raw[ $key ] ) );
			}
		}

		foreach ( array_merge( self::TERM_LISTS, $is_pro ? self::PRO_NUMBER_LISTS : [] ) as $key ) {
			if ( ! empty( $raw[ $key ] ) ) {
				$clean[ $key ] = array_values( array_filter( array_map( 'absint', array_filter( (array) $raw[ $key ], 'is_scalar' ) ) ) );
			}
		}

		if ( $is_pro ) {
			foreach ( self::PRO_TEXT_LISTS as $key ) {
				if ( ! empty( $raw[ $key ] ) ) {
					$clean[ $key ] = array_values( array_filter( array_map( 'sanitize_text_field', array_filter( (array) $raw[ $key ], 'is_scalar' ) ) ) );
				}
			}
		}

		foreach ( [ 'filter_all_text', 'load_more_text' ] as $key ) {
			if ( isset( $raw[ $key ] ) && is_scalar( $raw[ $key ] ) ) {
				$clean[ $key ] = sanitize_text_field( (string) $raw[ $key ] );
			}
		}

		foreach ( self::COLORS as $key ) {
			$color = self::color_value( $raw[ $key ] ?? '' );
			if ( '' !== $color ) $clean[ $key ] = $color;
		}

		foreach ( array_merge( self::TEXT_COLORS, $is_pro ? self::PRO_TEXT_COLORS : [] ) as $key => $typography ) {
			$color = self::color_value( $raw[ $key ] ?? '' );
			if ( '' !== $color ) $clean[ $typography ] = [ 'color' => $color ];
		}

		if ( $is_pro ) {
			foreach ( self::PRO_NUMBERS as $key => $range ) {
				if ( isset( $raw[ $key ] ) && is_numeric( $raw[ $key ] ) ) {
					$clean[ $key ] = max( $range[0], min( $range[1], (int) $raw[ $key ] ) );
				}
			}
			foreach ( self::PRO_COLORS as $key ) {
				$color = self::color_value( $raw[ $key ] ?? '' );
				if ( '' !== $color ) $clean[ $key ] = $color;
			}
		}

		// Text size and weight, kept with the colors above.
		$text = is_array( $raw['text'] ?? null ) ? $raw['text'] : [];
		foreach ( self::TEXT_PARTS as $part => $typography ) {
			if ( 'title' !== $part && ! $is_pro ) continue;
			$style = self::text_style( $text[ $part ] ?? [] );
			if ( $style ) $clean[ $typography ] = array_merge( (array) ( $clean[ $typography ] ?? [] ), $style );
		}

		foreach ( array_filter( (array) ( $raw['hidePopup'] ?? [] ), 'is_string' ) as $part ) {
			if ( isset( self::POPUP_PARTS[ $part ] ) ) {
				$clean['popup_visibility_settings'][ self::POPUP_PARTS[ $part ] ] = [
					'desktop'          => false,
					'tablet'           => false,
					'mobile_landscape' => false,
					'mobile'           => false,
				];
			}
		}

		foreach ( array_filter( (array) ( $raw['hide'] ?? [] ), 'is_string' ) as $part ) {
			if ( isset( self::CARD_PARTS[ $part ] ) ) {
				$clean['card_visibility_settings'][ self::CARD_PARTS[ $part ] ] = [
					'desktop'          => false,
					'tablet'           => false,
					'mobile_landscape' => false,
					'mobile'           => false,
				];
			}
		}

		// Parts hidden on some screens only, and the popup's own order.
		$clean = self::screens( $clean, $raw['hideOn'] ?? [], self::CARD_PARTS, 'card_visibility_settings' );
		$clean = self::screens( $clean, $raw['hidePopupOn'] ?? [], self::POPUP_PARTS, 'popup_visibility_settings' );
		$clean = self::popup_order( $clean, $raw['popupOrder'] ?? null );

		// The card's own order, inside the text and the person group.
		if ( ! empty( $raw['cardOrder'] ) && is_array( $raw['cardOrder'] ) ) {
			$order = [];
			foreach ( $raw['cardOrder'] as $part ) {
				if ( is_string( $part ) && isset( self::CARD_PARTS[ $part ] ) ) $order[] = self::CARD_PARTS[ $part ];
			}
			$order = gstm_sanitize_card_order( $order );
			if ( count( $order ) > 1 ) $clean['card_order'] = $order;
		}

		$clean = array_merge( $clean, Card_Gap::sanitize( $raw ), Review_Schema::sanitize( $raw ) );

		// This design is a slider by itself (same rule as the shortcode builder).
		if ( 0 === strpos( $clean['theme'] ?? '', 'carousel_' ) ) {
			$clean['view_type'] = 'carousel';
		}

		return $clean;
	}
}
