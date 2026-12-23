<?php
namespace GSTM;

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Space between the cards, per screen size. Empty keeps the space of the design (30px).
 * A size that is not set follows the next larger one.
 */
class Card_Gap {

	const MAX = 100;

	/** Setting suffix => media query of that size and smaller. Same breakpoints as the columns. */
	const SIZES = [
		''        => '',
		'_tablet' => '@media (max-width: 1024px)',
		'_mobile' => '@media (max-width: 767px)',
	];

	public static function defaults() {
		$defaults = [];
		foreach ( self::SIZES as $size => $media ) {
			$defaults[ 'gap_x' . $size ] = '';
			$defaults[ 'gap_y' . $size ] = '';
		}
		return $defaults;
	}

	/** Only the ones that hold a usable number. */
	public static function sanitize( $raw ) {
		$clean = [];
		foreach ( self::defaults() as $key => $default ) {
			if ( isset( $raw[ $key ] ) && is_numeric( $raw[ $key ] ) ) {
				$clean[ $key ] = max( 0, min( self::MAX, (int) $raw[ $key ] ) );
			}
		}
		return $clean;
	}

	public static function css( $selector, $settings ) {
		$gap = self::sanitize( (array) $settings );
		$css = '';

		foreach ( self::SIZES as $size => $media ) {
			$rules = '';

			// Half on each side of a card; the row pulls the outer halves back in.
			if ( isset( $gap[ 'gap_x' . $size ] ) ) {
				$half   = $gap[ 'gap_x' . $size ] / 2;
				$rules .= "$selector .gs-roow{margin-left:-{$half}px;margin-right:-{$half}px}";
				$rules .= "$selector .gs-roow .gs_testimonial_single{padding-left:{$half}px;padding-right:{$half}px}";
			}

			if ( isset( $gap[ 'gap_y' . $size ] ) ) {
				$rules .= "$selector .gs-roow .gs_testimonial_single{margin-bottom:{$gap[ 'gap_y' . $size ]}px}";
			}

			if ( $rules ) $css .= $media ? $media . '{' . $rules . '}' : $rules;
		}

		return $css;
	}
}
