<?php
namespace GSTM;

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * The "Section" panel of our blocks.
 *
 * Background, desktop spacing, corners and border are WordPress's own block styles,
 * so the Styles tab and our panel change the same thing. What WordPress has no place
 * for is kept in one attribute, gstmSection:
 *   padTablet, padMobile  [ 'y' => px, 'x' => px ]  space inside on smaller screens
 *   shadow                soft | medium | strong
 *   hide                  [ desktop, tablet, mobile ]
 * and, in Pro:
 *   who                   in | out              only visitors who are, or are not, logged in
 *   from, until           Y-m-d\TH:i (site time) shown only between these
 *   anim, animSpeed       fade-up | fade | zoom | slide, fast | normal | slow
 *   stagger               cards come one after another
 *   hover                 lift | grow | glow | tilt
 *   shapeTop, shapeBottom [ 'type' => wave | curve | slant | zigzag, 'color' => hex, 'size' => s | m | l ]
 * It is written out as a small style block next to the block on the page.
 */
class Block_Section {

	const BLOCKS = [ 'gstm/shortcodes', 'gstm/single-testimonial', 'gstm/rating-summary', 'gstm/testimonial-form', 'gstm/testimonial-cards' ];

	const SHADOWS = [
		'soft'   => '0 4px 18px rgba(16, 24, 40, .07)',
		'medium' => '0 12px 32px rgba(16, 24, 40, .12)',
		'strong' => '0 24px 56px rgba(16, 24, 40, .2)',
	];

	// Same sizes as the cards: tablet up to 1024px, phone up to 600px.
	const SCREENS = [
		'desktop' => '(min-width: 1025px)',
		'tablet'  => '(min-width: 601px) and (max-width: 1024px)',
		'mobile'  => '(max-width: 600px)',
	];

	const ANIMS  = [ 'fade-up', 'fade', 'zoom', 'slide' ];
	const SPEEDS = [ 'fast' => 400, 'normal' => 700, 'slow' => 1100 ];
	const HOVERS = [ 'lift', 'grow', 'glow', 'tilt' ];
	const SHAPE_SIZES = [ 's' => 40, 'm' => 70, 'l' => 110 ];

	// Blocks that move as one piece; the others move card by card.
	const WHOLE = [ 'gstm/rating-summary', 'gstm/testimonial-form' ];

	/**
	 * Edge shapes, drawn at the top of a 1200 x 100 box; the bottom one is the same, turned over.
	 */
	public static function shapes() {
		$zigzag = 'M0 0';
		for ( $i = 0; $i < 12; $i++ ) $zigzag .= sprintf( 'L%d 60L%d 0', $i * 100 + 50, ( $i + 1 ) * 100 );
		return [
			'wave'   => 'M0 0H1200V46C1050 96 900 96 750 56S450 6 300 46S60 70 0 52Z',
			'curve'  => 'M0 0H1200Q600 200 0 0Z',
			'slant'  => 'M0 0H1200L0 100Z',
			'zigzag' => $zigzag . 'Z',
		];
	}

	/**
	 * Rules shared by every block that uses effects. The editor uses them too.
	 */
	public static function base_css() {
		// The cards of a block, or the block itself when it moves as one piece.
		$items = static function ( $block, $end = '' ) {
			return "{$block} .gs_testimonial_single{$end},{$block}>li{$end},{$block}.gstm-fx-whole{$end}";
		};
		return $items( '.gstm-fx-wait' ) . '{opacity:0;transform:var(--gstm-fx-from,none)}'
			. $items( '.gstm-fx-on' ) . '{transition:opacity var(--gstm-fx-time,.7s) ease,transform var(--gstm-fx-time,.7s) cubic-bezier(.2,.7,.2,1),filter .3s ease;transition-delay:calc(var(--gstm-fx-i,0) * var(--gstm-fx-step,0ms))}'
			. $items( '.gstm-fx-done' ) . '{transition-delay:0ms}'
			. '.gstm-fx-fade-up{--gstm-fx-from:translateY(36px)}.gstm-fx-zoom{--gstm-fx-from:scale(.9)}.gstm-fx-slide{--gstm-fx-from:translateX(-48px)}'
			. $items( '.gstm-fx-h' ) . '{transition:transform .3s ease,filter .3s ease}'
			. $items( '.gstm-fx-on.gstm-fx-h' ) . '{transition:opacity var(--gstm-fx-time,.7s) ease,transform var(--gstm-fx-time,.7s) cubic-bezier(.2,.7,.2,1),filter .3s ease;transition-delay:calc(var(--gstm-fx-i,0) * var(--gstm-fx-step,0ms))}'
			. $items( '.gstm-fx-done.gstm-fx-h' ) . '{transition:transform .3s ease,filter .3s ease}'
			. $items( '.gstm-fx-lift', ':hover' ) . '{transform:translateY(-8px)}'
			. $items( '.gstm-fx-grow', ':hover' ) . '{transform:scale(1.03)}'
			. $items( '.gstm-fx-tilt', ':hover' ) . '{transform:rotate(-1.2deg) scale(1.01)}'
			. $items( '.gstm-fx-glow', ':hover' ) . '{filter:drop-shadow(0 14px 28px rgba(232,56,106,.25))}'
			. '.gstm-fx-shape{position:relative}.gstm-fx-shape::before,.gstm-fx-shape::after{content:"";position:absolute;left:0;right:0;z-index:1;pointer-events:none;background:center/100% 100% no-repeat}'
			. '.gstm-fx-shape::before{top:-1px;height:var(--gstm-fx-top,0);background-image:var(--gstm-fx-top-img,none)}'
			. '.gstm-fx-shape::after{bottom:-1px;height:var(--gstm-fx-bottom,0);background-image:var(--gstm-fx-bottom-img,none);transform:scaleY(-1)}'
			. '@media (prefers-reduced-motion:reduce){' . $items( '.gstm-fx-wait' ) . '{opacity:1;transform:none}' . $items( '.gstm-fx-on' ) . '{transition:none}}';
	}

	/**
	 * Plays the entrance when the block scrolls into view.
	 */
	public static function script() {
		return '(function(){var I=".gs_testimonial_single,:scope>li";function go(b){var l=b.classList.contains("gstm-fx-whole")?[b]:[].slice.call(b.querySelectorAll(I)),s=parseInt(getComputedStyle(b).getPropertyValue("--gstm-fx-step"))||0,t=parseFloat(getComputedStyle(b).getPropertyValue("--gstm-fx-time"))*1e3||700;l.forEach(function(e,i){e.style.setProperty("--gstm-fx-i",Math.min(i,8))});b.classList.add("gstm-fx-on");requestAnimationFrame(function(){requestAnimationFrame(function(){b.classList.remove("gstm-fx-wait");setTimeout(function(){b.classList.add("gstm-fx-done")},t+8*s+50)})})}var w=[];function check(){w=w.filter(function(b){if(b.getBoundingClientRect().top<innerHeight*.92){go(b);return false}return true})}var q=0;function soon(){if(!q){q=1;requestAnimationFrame(function(){q=0;check()})}}addEventListener("scroll",soon,{passive:true});addEventListener("resize",soon);window.gstmFx=function(b){if(w.indexOf(b)<0&&b.classList.contains("gstm-fx-wait")){w.push(b);soon()}};[].forEach.call(document.querySelectorAll(".gstm-fx-wait"),window.gstmFx)})();';
	}

	public static function init() {
		add_filter( 'register_block_type_args', [ __CLASS__, 'block_args' ], 10, 2 );
		add_filter( 'render_block', [ __CLASS__, 'render' ], 10, 2 );
	}

	/**
	 * Adds the attribute, and the WordPress styles a block does not have yet.
	 */
	public static function block_args( $args, $name ) {

		if ( ! in_array( $name, self::BLOCKS, true ) ) return $args;

		$args['attributes']                = $args['attributes'] ?? [];
		$args['attributes']['gstmSection'] = [ 'type' => 'object', 'default' => [] ];

		$supports = $args['supports'] ?? [];

		if ( ! isset( $supports['color'] ) || ! is_array( $supports['color'] ) ) {
			$supports['color'] = [ 'text' => false ];
		}
		$supports['color']['background'] = true;
		$supports['color']['gradients']  = true;

		$supports['spacing'] = array_merge( (array) ( $supports['spacing'] ?? [] ), [ 'margin' => true, 'padding' => true ] );

		$supports['__experimentalBorder'] = array_merge(
			(array) ( $supports['__experimentalBorder'] ?? [] ),
			[ 'color' => true, 'radius' => true, 'style' => true, 'width' => true ]
		);

		$supports['background'] = array_merge(
			(array) ( $supports['background'] ?? [] ),
			[ 'backgroundImage' => true, 'backgroundSize' => true ]
		);

		$args['supports'] = $supports;

		return $args;
	}

	/**
	 * Only known keys, in range.
	 */
	public static function sanitize( $section ) {

		$section = is_array( $section ) ? $section : [];
		$clean   = [];

		foreach ( [ 'padTablet', 'padMobile' ] as $key ) {
			if ( empty( $section[ $key ] ) || ! is_array( $section[ $key ] ) ) continue;
			foreach ( [ 'y', 'x' ] as $axis ) {
				if ( isset( $section[ $key ][ $axis ] ) && '' !== $section[ $key ][ $axis ] && is_numeric( $section[ $key ][ $axis ] ) ) {
					$clean[ $key ][ $axis ] = max( 0, min( 300, (int) $section[ $key ][ $axis ] ) );
				}
			}
		}

		if ( ! empty( $section['shadow'] ) && isset( self::SHADOWS[ $section['shadow'] ] ) ) {
			$clean['shadow'] = $section['shadow'];
		}

		if ( ! empty( $section['hide'] ) && is_array( $section['hide'] ) ) {
			$hide = array_values( array_intersect( array_keys( self::SCREENS ), $section['hide'] ) );
			if ( $hide ) $clean['hide'] = $hide;
		}

		// Pro.
		if ( ! empty( $section['who'] ) && in_array( $section['who'], [ 'in', 'out' ], true ) ) $clean['who'] = $section['who'];
		foreach ( [ 'from', 'until' ] as $key ) {
			if ( ! empty( $section[ $key ] ) && is_string( $section[ $key ] ) && preg_match( '/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}/', $section[ $key ] ) ) $clean[ $key ] = substr( $section[ $key ], 0, 16 );
		}
		if ( ! empty( $section['anim'] ) && in_array( $section['anim'], self::ANIMS, true ) ) {
			$clean['anim']      = $section['anim'];
			$clean['animSpeed'] = isset( self::SPEEDS[ $section['animSpeed'] ?? '' ] ) ? $section['animSpeed'] : 'normal';
			if ( ! empty( $section['stagger'] ) ) $clean['stagger'] = true;
		}
		if ( ! empty( $section['hover'] ) && in_array( $section['hover'], self::HOVERS, true ) ) $clean['hover'] = $section['hover'];
		foreach ( [ 'shapeTop', 'shapeBottom' ] as $key ) {
			$shape = $section[ $key ] ?? null;
			if ( ! is_array( $shape ) || empty( $shape['type'] ) || ! isset( self::shapes()[ $shape['type'] ] ) ) continue;
			$clean[ $key ] = [
				'type'  => $shape['type'],
				'color' => sanitize_hex_color( $shape['color'] ?? '' ) ?: '#ffffff',
				'size'  => isset( self::SHAPE_SIZES[ $shape['size'] ?? '' ] ) ? $shape['size'] : 'm',
			];
		}

		return $clean;
	}

	/**
	 * Login and dates. Kept on the page only when the visitor may see the block.
	 */
	public static function visible( array $section ) {

		if ( ( $section['who'] ?? '' ) === 'in' && ! is_user_logged_in() ) return false;
		if ( ( $section['who'] ?? '' ) === 'out' && is_user_logged_in() ) return false;

		$now = new \DateTimeImmutable( 'now', wp_timezone() );
		foreach ( [ 'from' => 1, 'until' => -1 ] as $key => $side ) {
			if ( empty( $section[ $key ] ) ) continue;
			$time = \DateTimeImmutable::createFromFormat( 'Y-m-d\TH:i', $section[ $key ], wp_timezone() );
			if ( $time && ( $now <=> $time ) === -$side ) return false;
		}

		return true;
	}

	/**
	 * Classes and rules for the effects. The editor builds the same in section.js.
	 */
	public static function effects( array $section, $whole ) {

		$classes = [];
		$vars    = '';

		if ( ! empty( $section['anim'] ) ) {
			$classes[] = 'gstm-fx gstm-fx-anim gstm-fx-' . $section['anim'];
			$vars     .= sprintf( '--gstm-fx-time:%dms;--gstm-fx-step:%dms;', self::SPEEDS[ $section['animSpeed'] ], empty( $section['stagger'] ) ? 0 : 120 );
		}
		if ( ! empty( $section['hover'] ) ) $classes[] = 'gstm-fx gstm-fx-h gstm-fx-' . $section['hover'];
		if ( $classes && $whole ) $classes[] = 'gstm-fx-whole';

		foreach ( [ 'shapeTop' => 'top', 'shapeBottom' => 'bottom' ] as $key => $side ) {
			if ( empty( $section[ $key ] ) ) continue;
			$shape     = $section[ $key ];
			$svg       = sprintf( '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 1200 100" preserveAspectRatio="none"><path fill="%s" d="%s"/></svg>', $shape['color'], self::shapes()[ $shape['type'] ] );
			$classes[] = 'gstm-fx-shape';
			$vars     .= sprintf( '--gstm-fx-%1$s:%2$dpx;--gstm-fx-%1$s-img:url("data:image/svg+xml,%3$s");', $side, self::SHAPE_SIZES[ $shape['size'] ], rawurlencode( $svg ) );
		}

		return [ implode( ' ', array_unique( explode( ' ', implode( ' ', $classes ) ) ) ), $vars ];
	}

	/**
	 * The style rules for one block. The editor builds the same rules in section.js.
	 */
	public static function css( $selector, array $section ) {

		$css = '';

		if ( ! empty( $section['shadow'] ) ) {
			$css .= sprintf( '%s{box-shadow:%s}', $selector, self::SHADOWS[ $section['shadow'] ] );
		}

		// A phone without its own space uses the tablet's.
		$screens = [ 'padTablet' => '(max-width: 1024px)', 'padMobile' => '(max-width: 600px)' ];
		foreach ( $screens as $key => $query ) {
			if ( empty( $section[ $key ] ) ) continue;
			$rules = '';
			if ( isset( $section[ $key ]['y'] ) ) $rules .= sprintf( 'padding-top:%1$dpx!important;padding-bottom:%1$dpx!important;', $section[ $key ]['y'] );
			if ( isset( $section[ $key ]['x'] ) ) $rules .= sprintf( 'padding-left:%1$dpx!important;padding-right:%1$dpx!important;', $section[ $key ]['x'] );
			if ( $rules ) $css .= sprintf( '@media %s{%s{%s}}', $query, $selector, $rules );
		}

		foreach ( $section['hide'] ?? [] as $screen ) {
			$css .= sprintf( '@media %s{%s{display:none!important}}', self::SCREENS[ $screen ], $selector );
		}

		return $css;
	}

	/**
	 * Adds a class to the block's outer tag, and its rules before it.
	 */
	public static function render( $html, $block ) {

		if ( '' === trim( (string) $html ) || ! in_array( $block['blockName'] ?? '', self::BLOCKS, true ) ) return $html;

		// The editor's preview has no outer tag; the editor adds these rules itself.
		if ( defined( 'REST_REQUEST' ) && REST_REQUEST && isset( $_GET['context'] ) && 'edit' === $_GET['context'] ) return $html; // phpcs:ignore WordPress.Security.NonceVerification.Recommended

		$section = self::sanitize( $block['attrs']['gstmSection'] ?? [] );
		if ( ! $section ) return $html;

		$pro = (bool) gstm_fs()->can_use_premium_code();
		if ( $pro && ! self::visible( $section ) ) return '';

		[ $fx_class, $fx_vars ] = $pro ? self::effects( $section, in_array( $block['blockName'], self::WHOLE, true ) ) : [ '', '' ];

		$class = 'gstm-section-' . substr( md5( wp_json_encode( $section ) . wp_json_encode( $block['attrs']['style'] ?? [] ) ), 0, 8 );
		$css   = self::css( '.' . $class, $section );

		// Only Pro settings, in the free version: nothing to add.
		if ( '' === $css && '' === $fx_class ) return $html;

		$classes = array_filter( array_merge( [ $class ], explode( ' ', $fx_class ) ) );
		$tagged  = self::add_classes( $html, $classes );
		if ( null === $tagged ) return $html;

		if ( '' !== $fx_class ) {
			if ( $fx_vars ) $css .= sprintf( '.%s{%s}', $class, $fx_vars );
			$css = self::once() . $css;
		}

		$html = '<style>' . $css . '</style>' . $tagged;

		// Hidden right away, so it does not show and then vanish. Without scripts it simply shows.
		// The footer script plays it when it scrolls into view.
		if ( false !== strpos( $fx_class, 'gstm-fx-anim' ) ) {
			$html .= '<script>(function(s){var b=s&&s.previousElementSibling;if(b){b.classList.add("gstm-fx-wait");window.gstmFx&&window.gstmFx(b)}})(document.currentScript)</script>';
		}

		return $html;
	}

	/**
	 * Adds classes to the first tag of the html, or returns null when there is no tag.
	 * WP_HTML_Tag_Processor came in WordPress 6.2; older versions use a simple match.
	 */
	private static function add_classes( $html, $classes ) {

		if ( class_exists( '\WP_HTML_Tag_Processor' ) ) {
			$tags = new \WP_HTML_Tag_Processor( $html );
			if ( ! $tags->next_tag() ) return null;
			foreach ( $classes as $name ) $tags->add_class( $name );
			return $tags->get_updated_html();
		}

		if ( ! preg_match( '/<([a-zA-Z][a-zA-Z0-9-]*)\b[^>]*>/', $html, $match, PREG_OFFSET_CAPTURE ) ) return null;

		$tag   = $match[0][0];
		$names = esc_attr( implode( ' ', $classes ) );
		$new   = preg_match( '/\sclass=(["\'])/', $tag )
			? preg_replace( '/\sclass=(["\'])/', ' class=$1' . $names . ' ', $tag, 1 )
			: preg_replace( '/^<([a-zA-Z][a-zA-Z0-9-]*)/', '<$1 class="' . $names . '"', $tag, 1 );

		return substr_replace( $html, $new, $match[0][1], strlen( $tag ) );
	}

	/**
	 * The shared rules once per page, and the script in the footer.
	 */
	private static function once() {
		static $done = false;
		if ( $done ) return '';
		$done = true;
		wp_register_script( 'gstm-section-fx', false, [], GSTM_VERSION, true );
		wp_add_inline_script( 'gstm-section-fx', self::script() );
		wp_enqueue_script( 'gstm-section-fx' );
		return self::base_css();
	}
}
