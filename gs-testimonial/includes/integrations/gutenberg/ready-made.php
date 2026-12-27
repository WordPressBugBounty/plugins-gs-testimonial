<?php
namespace GSTM;

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Ready-made starts for the block editor: designs to pick when a Testimonials block is added,
 * and whole page sections (patterns).
 */
class Ready_Made {

	const PATTERN_CATEGORY = 'solid-testimonials';

	/**
	 * Designs for the Testimonials block. The picture is assets/img/block-designs/<name>.svg.
	 */
	public static function designs() {

		$is_free = ! gstm_fs()->can_use_premium_code();

		$designs = [
			'cards'      => [ __( 'Clean cards', 'gs-testimonial' ), [ 'theme' => 'grid_style1' ] ],
			'centered'   => [ __( 'Centered photo', 'gs-testimonial' ), [ 'theme' => 'grid_style2' ] ],
			'corner'     => [ __( 'Corner photo', 'gs-testimonial' ), [ 'theme' => 'grid_style3' ] ],
			'slider'     => [ __( 'Card slider', 'gs-testimonial' ), [ 'theme' => 'grid_style1', 'view_type' => 'carousel' ] ],
			'list'       => [ __( 'Long reviews in a list', 'gs-testimonial' ), [ 'theme' => 'grid_style5', 'view_type' => 'list' ] ],
			'quotes'     => [ __( 'Quote cards', 'gs-testimonial' ), [ 'theme' => 'grid_style9' ] ],
			'bubbles'    => [ __( 'Speech bubbles', 'gs-testimonial' ), [ 'theme' => 'grid_style12' ] ],
			'dark'       => [ __( 'Dark cards', 'gs-testimonial' ), [ 'theme' => 'grid_style4' ], true ],
			'pastel'     => [ __( 'Pastel wall', 'gs-testimonial' ), [ 'theme' => 'grid_style6', 'view_type' => 'masonry' ], true ],
			'vivid'      => [ __( 'Vivid slider', 'gs-testimonial' ), [ 'theme' => 'grid_style11', 'view_type' => 'carousel' ], true ],
			'profile'    => [ __( 'Profiles with filter', 'gs-testimonial' ), [ 'theme' => 'grid_style15', 'view_type' => 'filter' ], true ],
			'side-photo' => [ __( 'Big side photo', 'gs-testimonial' ), [ 'theme' => 'grid_style18' ], true ],
		];

		$list = [];
		foreach ( $designs as $name => $design ) {
			$list[] = [
				'name'     => $name,
				'title'    => $design[0],
				'image'    => GSTM_PLUGIN_URI . '/assets/img/block-designs/' . $name . '.svg',
				'settings' => $design[1],
				'pro'      => $is_free && ! empty( $design[2] ),
			];
		}

		return $list;
	}

	/**
	 * One of our blocks. `$top` is the space above it, written into the block so it shows
	 * in every theme, also in themes that turn the space between blocks off.
	 */
	private static function block( $name, $attributes = [], $top = 0 ) {
		if ( $top ) {
			$attributes['style']['spacing']['margin']['top'] = $top . 'px';
		}
		return '<!-- wp:gstm/' . $name . ( $attributes ? ' ' . serialize_block_attributes( $attributes ) : '' ) . ' /-->';
	}

	private static function testimonials( $settings, $top = 0 ) {
		return self::block( 'shortcodes', [ 'source' => 'custom', 'settings' => $settings ], $top );
	}

	// Space under a heading, and above the content that follows the heading and its line.
	const HEADING_GAP = 12;
	const CONTENT_GAP = 40;

	/** A heading with its own space: none above (the section gives that), a little below. */
	private static function heading( $text, $center = true, $color = '' ) {
		$attributes = [ 'style' => [ 'spacing' => [ 'margin' => [ 'top' => '0px', 'bottom' => self::HEADING_GAP . 'px' ] ] ] ];
		$classes    = 'wp-block-heading';
		$style      = 'margin-top:0px;margin-bottom:' . self::HEADING_GAP . 'px';
		if ( $center ) {
			$attributes = [ 'textAlign' => 'center' ] + $attributes;
			$classes   .= ' has-text-align-center';
		}
		if ( $color ) {
			$attributes['style']['color'] = [ 'text' => $color ];
			$classes .= ' has-text-color';
			$style    = 'color:' . $color . ';' . $style;
		}
		return '<!-- wp:heading ' . serialize_block_attributes( $attributes ) . ' --><h2 class="' . $classes . '" style="' . $style . '">' . esc_html( $text ) . '</h2><!-- /wp:heading -->';
	}

	/** The short line under a heading, with no space of its own around it. */
	private static function paragraph( $text, $center = true, $color = '' ) {
		$attributes = [ 'style' => [ 'spacing' => [ 'margin' => [ 'top' => '0px', 'bottom' => '0px' ] ] ] ];
		$classes    = [];
		$style      = 'margin-top:0px;margin-bottom:0px';
		if ( $center ) {
			$attributes = [ 'align' => 'center' ] + $attributes;
			$classes[]  = 'has-text-align-center';
		}
		if ( $color ) {
			$attributes['style']['color'] = [ 'text' => $color ];
			$classes[] = 'has-text-color';
			$style     = 'color:' . $color . ';' . $style;
		}
		return '<!-- wp:paragraph ' . serialize_block_attributes( $attributes ) . ' --><p' . ( $classes ? ' class="' . implode( ' ', $classes ) . '"' : '' ) . ' style="' . $style . '">' . esc_html( $text ) . '</p><!-- /wp:paragraph -->';
	}

	private static function button( $text, $justify = 'center', $top = self::CONTENT_GAP ) {
		$attributes = [ 'style' => [ 'spacing' => [ 'margin' => [ 'top' => $top . 'px' ] ] ], 'layout' => [ 'type' => 'flex', 'justifyContent' => $justify ] ];
		return '<!-- wp:buttons ' . serialize_block_attributes( $attributes ) . ' --><div class="wp-block-buttons" style="margin-top:' . $top . 'px"><!-- wp:button --><div class="wp-block-button"><a class="wp-block-button__link wp-element-button">' . esc_html( $text ) . '</a></div><!-- /wp:button --></div><!-- /wp:buttons -->';
	}

	private static function columns( $left, $right, $left_width ) {
		$column = static function ( $width, $content ) {
			return '<!-- wp:column {"verticalAlignment":"center","width":"' . $width . '%"} --><div class="wp-block-column is-vertically-aligned-center" style="flex-basis:' . $width . '%">' . $content . '</div><!-- /wp:column -->';
		};

		return '<!-- wp:columns {"verticalAlignment":"center","align":"wide"} --><div class="wp-block-columns alignwide are-vertically-aligned-center">' . $column( $left_width, $left ) . $column( 100 - $left_width, $right ) . '</div><!-- /wp:columns -->';
	}

	private static function section( $content ) {
		return '<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"64px","right":"24px","bottom":"64px","left":"24px"}}},"layout":{"type":"constrained"}} --><div class="wp-block-group alignfull" style="padding-top:64px;padding-right:24px;padding-bottom:64px;padding-left:24px">' . $content . '</div><!-- /wp:group -->';
	}

	/** A full width band with a dark background, for designs made for dark pages. */
	private static function dark_section( $content ) {
		return '<!-- wp:group {"align":"full","style":{"spacing":{"padding":{"top":"72px","right":"24px","bottom":"72px","left":"24px"}},"color":{"background":"#0f1225","text":"#ffffff"}},"layout":{"type":"constrained"}} --><div class="wp-block-group alignfull has-text-color has-background" style="color:#ffffff;background-color:#0f1225;padding-top:72px;padding-right:24px;padding-bottom:72px;padding-left:24px">' . $content . '</div><!-- /wp:group -->';
	}

	/** The groups of the Templates window, in the order it lists them. */
	public static function categories() {
		return [
			'home'    => __( 'Home page', 'gs-testimonial' ),
			'wall'    => __( 'Wall of Love', 'gs-testimonial' ),
			'sliders' => __( 'Sliders', 'gs-testimonial' ),
			'ratings' => __( 'Ratings', 'gs-testimonial' ),
			'stories' => __( 'Featured story', 'gs-testimonial' ),
			'forms'   => __( 'Collect reviews', 'gs-testimonial' ),
		];
	}

	/**
	 * Whole sections, each with its group (see categories()) and whether it needs Pro.
	 * Sections with a form are left out when there is no form.
	 */
	private static function patterns( $form_id ) {

		$is_pro  = (bool) gstm_fs()->can_use_premium_code();
		$rating  = self::block( 'rating-summary', [ 'layout' => 'inline', 'align' => 'center' ], 16 );
		$wide    = static function ( $settings, $align = 'wide' ) {
			return self::block( 'shortcodes', [ 'source' => 'custom', 'settings' => $settings, 'align' => $align ], self::CONTENT_GAP );
		};
		$one_col = [ 'desktop_columns' => '12', 'tablet_columns' => '12', 'columns_mobile' => '12' ];
		$two_col = [ 'desktop_columns' => '6', 'tablet_columns' => '6', 'columns_mobile' => '12' ];

		$patterns = [
			'home-section' => [
				'category'    => 'home',
				'title'       => __( 'Reviews for the home page', 'gs-testimonial' ),
				'description' => __( 'Three testimonials with a heading and a button.', 'gs-testimonial' ),
				'keywords'    => [ 'home', 'cards', 'grid' ],
				'content'     => self::section(
					self::heading( __( 'What our customers say', 'gs-testimonial' ) ) .
					self::paragraph( __( 'See why people choose us, and stay with us.', 'gs-testimonial' ) ) .
					$wide( [ 'count' => 3, 'theme' => 'grid_style2' ] ) .
					self::button( __( 'Read all reviews', 'gs-testimonial' ) )
				),
			],
			'intro-grid' => [
				'category'    => 'home',
				'title'       => __( 'Heading beside the reviews', 'gs-testimonial' ),
				'description' => __( 'Your message and a button on the left, four short reviews on the right.', 'gs-testimonial' ),
				'keywords'    => [ 'columns', 'intro', 'cards' ],
				'content'     => self::section(
					self::columns(
						self::heading( __( 'Thousands of happy customers', 'gs-testimonial' ), false ) .
						self::paragraph( __( 'We let our customers speak for us. Here is what a few of them said.', 'gs-testimonial' ), false ) .
						self::block( 'rating-summary', [ 'layout' => 'inline' ], 24 ) .
						self::button( __( 'Start today', 'gs-testimonial' ), 'left', 28 ),
						// Short texts, so the four cards are not much taller than the message beside them.
						self::testimonials( [ 'count' => 4, 'theme' => 'grid_style1', 'gs_tm_details_contl' => 75 ] + $two_col ),
						34
					)
				),
			],
			'bubbles-section' => [
				'category'    => 'home',
				'title'       => __( 'Speech bubbles', 'gs-testimonial' ),
				'description' => __( 'Quotes in friendly speech bubbles, with the person below each one.', 'gs-testimonial' ),
				'keywords'    => [ 'bubble', 'quote', 'chat' ],
				'content'     => self::section(
					self::heading( __( 'Kind words from kind people', 'gs-testimonial' ) ) .
					$wide( [ 'count' => 3, 'theme' => 'grid_style12' ] )
				),
			],
			'dark-band' => [
				'category'    => 'home',
				'pro'         => true,
				'title'       => __( 'Dark section', 'gs-testimonial' ),
				'description' => __( 'Glowing cards in many colors on a dark band. Stands out on a light page.', 'gs-testimonial' ),
				'keywords'    => [ 'dark', 'night', 'color' ],
				'content'     => self::dark_section(
					self::heading( __( 'Loved around the world', 'gs-testimonial' ), true, '#ffffff' ) .
					self::paragraph( __( 'Teams of every size trust us with their work.', 'gs-testimonial' ), true, '#c7cbe0' ) .
					$wide( [ 'count' => 3, 'theme' => 'grid_style4' ] )
				),
			],
			'wall-of-love' => [
				'category'    => 'wall',
				// Free shows the cards in a grid, not the Pro masonry wall, so its picture says so.
				'image'       => $is_pro ? 'wall-of-love' : 'wall-of-love-free',
				'title'       => __( 'Wall of Love', 'gs-testimonial' ),
				'description' => __( 'A page full of testimonials under a heading and your average rating.', 'gs-testimonial' ),
				'keywords'    => [ 'wall', 'love', 'masonry' ],
				'content'     => self::section(
					self::heading( __( 'Loved by our customers', 'gs-testimonial' ) ) .
					self::paragraph( __( 'Real words from people who use what we make.', 'gs-testimonial' ) ) .
					$rating .
					$wide( $is_pro ? [ 'count' => 12, 'theme' => 'grid_style6', 'view_type' => 'masonry' ] : [ 'count' => 9 ] )
				),
			],
			'list-section' => [
				'category'    => 'wall',
				'title'       => __( 'Long reviews in a list', 'gs-testimonial' ),
				'description' => __( 'One testimonial under the other, with room for the whole story.', 'gs-testimonial' ),
				'keywords'    => [ 'list', 'long', 'reviews page' ],
				'content'     => self::section(
					self::heading( __( 'Customer stories', 'gs-testimonial' ) ) .
					self::paragraph( __( 'In their own words, from start to finish.', 'gs-testimonial' ) ) .
					self::testimonials( [ 'count' => 4, 'theme' => 'grid_style5', 'view_type' => 'list' ], self::CONTENT_GAP )
				),
			],
			'filter-section' => [
				'category'    => 'wall',
				'pro'         => true,
				'title'       => __( 'Reviews by topic', 'gs-testimonial' ),
				'description' => __( 'Tabs let visitors see the testimonials of one category.', 'gs-testimonial' ),
				'keywords'    => [ 'filter', 'tabs', 'category' ],
				'content'     => self::section(
					self::heading( __( 'Find a story like yours', 'gs-testimonial' ) ) .
					self::paragraph( __( 'Pick a topic to see what customers say about it.', 'gs-testimonial' ) ) .
					$wide( [ 'count' => 12, 'theme' => 'grid_style15', 'view_type' => 'filter' ] )
				),
			],
			'slider-section' => [
				'category'    => 'sliders',
				'title'       => __( 'Slider section', 'gs-testimonial' ),
				'description' => __( 'A testimonial slider with a heading and your average rating.', 'gs-testimonial' ),
				'keywords'    => [ 'slider', 'carousel' ],
				'content'     => self::section(
					self::heading( __( 'Happy customers, in their own words', 'gs-testimonial' ) ) .
					$rating .
					$wide( [ 'count' => 9, 'theme' => 'grid_style3', 'view_type' => 'carousel' ] )
				),
			],
			'vivid-slider' => [
				'category'    => 'sliders',
				'pro'         => true,
				'title'       => __( 'Colorful slider', 'gs-testimonial' ),
				'description' => __( 'Bright cards, each in its own color, that slide by.', 'gs-testimonial' ),
				'keywords'    => [ 'slider', 'color', 'gradient' ],
				'content'     => self::section(
					self::heading( __( 'People are talking', 'gs-testimonial' ) ) .
					$wide( [ 'count' => 9, 'theme' => 'grid_style11', 'view_type' => 'carousel' ] )
				),
			],
			'ticker-strip' => [
				'category'    => 'sliders',
				'pro'         => true,
				'title'       => __( 'Moving strip of reviews', 'gs-testimonial' ),
				'description' => __( 'Testimonials that scroll by under a short heading.', 'gs-testimonial' ),
				'keywords'    => [ 'ticker', 'marquee' ],
				'content'     => self::section(
					self::heading( __( 'Trusted every day', 'gs-testimonial' ) ) .
					$wide( [ 'count' => 12, 'view_type' => 'ticker' ], 'full' )
				),
			],
			'rating-slider' => [
				'category'    => 'ratings',
				'title'       => __( 'Rating next to a slider', 'gs-testimonial' ),
				'description' => __( 'Your star breakdown on one side, testimonials one by one on the other.', 'gs-testimonial' ),
				'keywords'    => [ 'rating', 'stars', 'slider' ],
				'content'     => self::section(
					self::columns(
						self::heading( __( 'Rated by real customers', 'gs-testimonial' ), false ) .
						self::paragraph( __( 'Every review comes from someone who worked with us.', 'gs-testimonial' ), false ) .
						self::block( 'rating-summary', [], 24 ),
						self::testimonials( [ 'count' => 6, 'view_type' => 'carousel' ] + $one_col ),
						45
					)
				),
			],
			'rating-cards' => [
				'category'    => 'ratings',
				'title'       => __( 'Score above the cards', 'gs-testimonial' ),
				'description' => __( 'Your average score and star count up front, three reviews below it.', 'gs-testimonial' ),
				'keywords'    => [ 'rating', 'score', 'stars' ],
				'content'     => self::section(
					self::heading( __( 'Rated excellent', 'gs-testimonial' ) ) .
					self::block( 'rating-summary', [ 'align' => 'center' ], 16 ) .
					$wide( [ 'count' => 3, 'theme' => 'grid_style1' ] )
				),
			],
			'spotlight' => [
				'category'    => 'stories',
				'pro'         => true,
				'title'       => __( 'One big story', 'gs-testimonial' ),
				'description' => __( 'A single testimonial as a large feature, with a big photo.', 'gs-testimonial' ),
				'keywords'    => [ 'feature', 'case study', 'photo' ],
				'content'     => self::section(
					self::heading( __( 'A customer story', 'gs-testimonial' ) ) .
					$wide( [ 'count' => 1, 'theme' => 'grid_style18' ] + $one_col )
				),
			],
			'story-trio' => [
				'category'    => 'stories',
				'title'       => __( 'Story with a photo in the corner', 'gs-testimonial' ),
				'description' => __( 'Two longer stories side by side, each with the photo in its corner.', 'gs-testimonial' ),
				'keywords'    => [ 'story', 'photo', 'case study' ],
				'content'     => self::section(
					self::heading( __( 'How our customers grew', 'gs-testimonial' ) ) .
					$wide( [ 'count' => 2, 'theme' => 'grid_style3' ] + $two_col )
				),
			],
		];

		if ( $form_id ) {
			$patterns['form-section'] = [
				'category'    => 'forms',
				'title'       => __( 'Ask for a testimonial', 'gs-testimonial' ),
				'description' => __( 'A short invitation next to your testimonial form.', 'gs-testimonial' ),
				'keywords'    => [ 'form', 'submit' ],
				'content'     => self::section(
					self::columns(
						self::heading( __( 'Tell us how we did', 'gs-testimonial' ), false ) .
						self::paragraph( __( 'Your words help others decide, and help us get better. It takes about a minute.', 'gs-testimonial' ), false ) .
						self::block( 'rating-summary', [ 'layout' => 'inline' ], 24 ),
						self::block( 'testimonial-form', [ 'formId' => $form_id ] ),
						40
					)
				),
			];

			$patterns['reviews-and-form'] = [
				'category'    => 'forms',
				'title'       => __( 'Reviews, then the form', 'gs-testimonial' ),
				'description' => __( 'Three testimonials first, then a heading and your form to add one more.', 'gs-testimonial' ),
				'keywords'    => [ 'form', 'reviews page' ],
				'content'     => self::section(
					self::heading( __( 'What people say about us', 'gs-testimonial' ) ) .
					$wide( [ 'count' => 3, 'theme' => 'grid_style2' ] ) .
					'<!-- wp:spacer {"height":"64px"} --><div style="height:64px" aria-hidden="true" class="wp-block-spacer"></div><!-- /wp:spacer -->' .
					self::heading( __( 'Share your story', 'gs-testimonial' ) ) .
					self::paragraph( __( 'Tell us in a few words how it went. We read every one.', 'gs-testimonial' ) ) .
					self::block( 'testimonial-form', [ 'formId' => $form_id ], 32 )
				),
			];
		}

		foreach ( $patterns as &$pattern ) {
			$pattern['pro'] = ! $is_pro && ! empty( $pattern['pro'] );
		}
		unset( $pattern );

		return $patterns;
	}

	/**
	 * The sections for the Templates window of the blocks. The picture is
	 * assets/img/block-sections/<name>.svg. Pro ones are listed in Free without content.
	 */
	public static function sections( $form_id ) {

		$list = [];
		foreach ( self::patterns( $form_id ) as $name => $section ) {
			$list[] = [
				'name'        => $name,
				'category'    => $section['category'],
				'title'       => $section['title'],
				'description' => $section['description'],
				'keywords'    => $section['keywords'],
				'content'     => $section['pro'] ? '' : $section['content'],
				'image'       => GSTM_PLUGIN_URI . '/assets/img/block-sections/' . ( $section['image'] ?? $name ) . '.svg',
				'pro'         => $section['pro'],
			];
		}

		return $list;
	}

	/**
	 * @param int $form_id Form for the form section, 0 to leave that section out.
	 */
	public static function register_patterns( $form_id ) {

		register_block_pattern_category( self::PATTERN_CATEGORY, [
			'label'       => __( 'Solid Testimonials', 'gs-testimonial' ),
			'description' => __( 'Sections with your testimonials, ratings and forms.', 'gs-testimonial' ),
		] );

		foreach ( self::patterns( $form_id ) as $name => $pattern ) {
			if ( $pattern['pro'] ) continue;

			register_block_pattern( 'gstm/' . $name, [
				'title'         => $pattern['title'],
				'description'   => $pattern['description'],
				'content'       => $pattern['content'],
				'categories'    => [ self::PATTERN_CATEGORY, 'testimonials' ],
				'keywords'      => array_merge( [ 'testimonial', 'review' ], $pattern['keywords'] ),
				'viewportWidth' => 1280,
			] );
		}
	}
}
