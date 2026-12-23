<?php
namespace GSTM;

if ( ! defined( 'ABSPATH' ) ) exit;

/**
 * Rating Summary block: average rating, number of reviews and a star breakdown.
 */
class Rating_Summary {

	/**
	 * Rating totals of the published testimonials.
	 *
	 * @param int[] $categories Limit to these testimonial categories.
	 * @return array{count:int, average:float, bins:array<int,int>, ratings:array<int,float>}
	 */
	public static function get_totals( $categories = [] ) {

		$args = [
			'post_type'              => 'gs_testimonial',
			'post_status'            => 'publish',
			'posts_per_page'         => -1,
			'fields'                 => 'ids',
			'no_found_rows'          => true,
			'update_post_term_cache' => false,
		];

		$categories = array_filter( array_map( 'absint', (array) $categories ) );

		if ( $categories ) {
			$args['tax_query'] = [
				[
					'taxonomy' => 'gs_testimonial_category',
					'field'    => 'term_id',
					'terms'    => $categories,
				],
			];
		}

		$ids = ( new \WP_Query( $args ) )->posts;
		update_meta_cache( 'post', $ids );

		$bins  = [ 5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0 ];
		$ratings = [];

		foreach ( $ids as $id ) {
			$rating = get_post_meta( $id, 'gs_t_rating', true );
			$bin    = gstm_rating_integer_bin( $rating );

			if ( null === $bin ) continue;

			$bins[ $bin ]++;
			$ratings[ $id ] = gstm_normalize_rating( $rating );
		}

		$count = count( $ratings );

		return [
			'count'   => $count,
			'average' => $count ? array_sum( $ratings ) / $count : 0,
			'bins'    => $bins,
			'ratings' => $ratings,
		];
	}

	/**
	 * Five stars, filled to the exact average.
	 */
	public static function stars( $average ) {

		$path = 'M12 1.8l3.15 6.38 7.05 1.03-5.1 4.97 1.2 7.02L12 17.88 5.7 21.2l1.2-7.02-5.1-4.97 7.05-1.03z';
		$row  = '';

		for ( $i = 0; $i < 5; $i++ ) {
			$row .= '<svg viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="' . $path . '"/></svg>';
		}

		return sprintf(
			'<span class="gstm-rs__stars" role="img" aria-label="%1$s"><span class="gstm-rs__stars-row">%2$s</span><span class="gstm-rs__stars-row gstm-rs__stars-row--on" style="width:%3$s%%">%2$s</span></span>',
			/* translators: %s: average rating, e.g. 4.8. */
			esc_attr( sprintf( __( '%s out of 5 stars', 'gs-testimonial' ), number_format_i18n( $average, 1 ) ) ),
			$row,
			esc_attr( number_format( $average / 5 * 100, 2, '.', '' ) )
		);
	}

	public static function render( $attributes, $in_editor = false ) {

		$totals = self::get_totals( $attributes['categories'] ?? [] );

		// Nothing to show visitors yet; the editor says why.
		if ( ! $totals['count'] ) {
			return $in_editor ? '<p>' . esc_html__( 'No rated testimonials found yet. Add a star rating to a testimonial to see the summary.', 'gs-testimonial' ) . '</p>' : '';
		}

		$layout = 'inline' === ( $attributes['layout'] ?? '' ) ? 'inline' : 'card';
		$shows  = static function ( $key ) use ( $attributes ) {
			return ! isset( $attributes[ $key ] ) || wp_validate_boolean( $attributes[ $key ] );
		};

		// Only a rating visitors can see may be marked up.
		if ( ! $in_editor && ( $shows( 'showAverage' ) || $shows( 'showStars' ) ) ) {
			Review_Schema::add_ratings( $totals['ratings'], $attributes['schema'] ?? [] );
		}

		$vars = '';
		foreach ( [ 'starColor' => '--gstm-rs-star', 'barColor' => '--gstm-rs-bar' ] as $key => $var ) {
			$color = Block_Settings::color_value( $attributes[ $key ] ?? '' );
			if ( '' !== $color ) $vars .= $var . ':' . $color . ';';
		}

		ob_start(); ?>

		<div class="gstm-rs gstm-rs--<?php echo esc_attr( $layout ); ?>"<?php if ( $vars ) echo ' style="' . esc_attr( $vars ) . '"'; ?>>
			<div class="gstm-rs__score">
				<?php if ( $shows( 'showAverage' ) ) : ?>
					<span class="gstm-rs__average"><?php echo esc_html( number_format_i18n( $totals['average'], 1 ) ); ?></span>
				<?php endif; ?>
				<?php if ( $shows( 'showStars' ) ) echo self::stars( $totals['average'] ); // phpcs:ignore WordPress.Security.EscapeOutput -- escaped in stars(). ?>
				<?php if ( $shows( 'showCount' ) ) : ?>
					<span class="gstm-rs__count"><?php
						/* translators: %s: number of reviews. */
						echo esc_html( sprintf( _n( 'Based on %s review', 'Based on %s reviews', $totals['count'], 'gs-testimonial' ), number_format_i18n( $totals['count'] ) ) );
					?></span>
				<?php endif; ?>
			</div>
			<?php if ( 'card' === $layout && $shows( 'showBars' ) ) : ?>
				<ul class="gstm-rs__bars">
					<?php foreach ( $totals['bins'] as $star => $number ) : ?>
						<li>
							<span class="gstm-rs__label"><?php
								/* translators: %s: number of stars. */
								echo esc_html( sprintf( _n( '%s star', '%s stars', $star, 'gs-testimonial' ), number_format_i18n( $star ) ) );
							?></span>
							<span class="gstm-rs__track" aria-hidden="true"><span style="width:<?php echo esc_attr( number_format( $number / $totals['count'] * 100, 2, '.', '' ) ); ?>%"></span></span>
							<span class="gstm-rs__number"><?php echo esc_html( number_format_i18n( $number ) ); ?></span>
						</li>
					<?php endforeach; ?>
				</ul>
			<?php endif; ?>
		</div>

		<?php return ob_get_clean();
	}
}
