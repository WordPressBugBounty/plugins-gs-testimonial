<?php

namespace GSTM;

defined('ABSPATH') || exit;

/**
 * Review structured data (JSON-LD) for search engines.
 *
 * Shortcodes and blocks hand over the reviews they show. Everything about the same item is
 * merged and printed once in the footer, so two blocks on a page never describe it twice.
 *
 * Google: https://developers.google.com/search/docs/appearance/structured-data/review-snippet
 */
class Review_Schema {

	/** Single reviews per item. The average always counts all of them. */
	const MAX_REVIEWS = 100;

	private static $items = [];

	/** Setting => default. */
	public static function defaults() {
		return array_merge( [ 'schema_enabled' => false, 'schema_type' => 'Product' ], array_fill_keys( array_keys( self::fields() ), '' ) );
	}

	/** Item types Google accepts reviews for. */
	public static function types() {
		$free_version = ! gstm_fs()->can_use_premium_code();

		$types = [
			[ 'label' => __( 'Product', 'gs-testimonial' ), 'value' => 'Product' ],
			[ 'label' => __( 'Local business', 'gs-testimonial' ), 'value' => 'LocalBusiness' ],
			[ 'label' => __( 'Organization', 'gs-testimonial' ), 'value' => 'Organization' ],
		];

		$pro_types = [
			'SoftwareApplication' => __( 'Software or app', 'gs-testimonial' ),
			'Course'              => __( 'Course', 'gs-testimonial' ),
			'Book'                => __( 'Book', 'gs-testimonial' ),
			'Event'               => __( 'Event', 'gs-testimonial' ),
		];

		foreach ( $pro_types as $value => $label ) {
			$types[] = [
				'label' => $label . ( $free_version ? ' (Pro)' : '' ),
				'value' => $value,
				'pro'   => $free_version,
			];
		}

		return $types;
	}

	/**
	 * Item details. `types` limits a field to some item types, `required` lists the types that
	 * are not valid without it.
	 */
	public static function fields() {

		$all = [ 'Product', 'LocalBusiness', 'Organization', 'SoftwareApplication', 'Course', 'Book', 'Event' ];

		return [
			'schema_name' => [
				'label'    => __( 'Item name', 'gs-testimonial' ),
				'help'     => __( 'What the reviews are about, e.g. the name of your product. For a business or organization the site title is used when this is empty.', 'gs-testimonial' ),
				'types'    => $all,
				'required' => [ 'Product', 'SoftwareApplication', 'Course', 'Book', 'Event' ],
			],
			'schema_address' => [
				'label'    => __( 'Address', 'gs-testimonial' ),
				'help'     => __( 'Street, city and country.', 'gs-testimonial' ),
				'types'    => [ 'LocalBusiness', 'Event' ],
				'required' => [ 'LocalBusiness', 'Event' ],
			],
			'schema_description' => [
				'label'    => __( 'Description', 'gs-testimonial' ),
				'help'     => __( 'One or two sentences about the item.', 'gs-testimonial' ),
				'types'    => $all,
				'required' => [ 'Course' ],
				'pro'      => true,
			],
			'schema_image' => [
				'label' => __( 'Image URL', 'gs-testimonial' ),
				'help'  => __( 'A picture or logo of the item.', 'gs-testimonial' ),
				'types' => $all,
				'input' => 'url',
				'pro'   => true,
			],
			'schema_url' => [
				'label' => __( 'Page URL', 'gs-testimonial' ),
				'help'  => __( 'The main page of the item.', 'gs-testimonial' ),
				'types' => $all,
				'input' => 'url',
				'pro'   => true,
			],
			'schema_brand' => [
				'label' => __( 'Brand', 'gs-testimonial' ),
				'help'  => __( 'The brand that makes the product.', 'gs-testimonial' ),
				'types' => [ 'Product' ],
				'pro'   => true,
			],
			'schema_price' => [
				'label'    => __( 'Price', 'gs-testimonial' ),
				'help'     => __( 'Numbers only, e.g. 49.99. Use 0 for a free app.', 'gs-testimonial' ),
				'types'    => [ 'Product', 'SoftwareApplication' ],
				'required' => [ 'SoftwareApplication' ],
				'input'    => 'number',
				'pro'      => true,
			],
			'schema_currency' => [
				'label' => __( 'Currency', 'gs-testimonial' ),
				'help'  => __( 'Three-letter code, e.g. USD. A price above 0 is only added together with it.', 'gs-testimonial' ),
				'types' => [ 'Product', 'SoftwareApplication' ],
				'pro'   => true,
			],
			'schema_app_category' => [
				'label'   => __( 'App category', 'gs-testimonial' ),
				'help'    => __( 'The kind of app.', 'gs-testimonial' ),
				'types'   => [ 'SoftwareApplication' ],
				'input'   => 'select',
				'options' => self::app_categories(),
				'pro'     => true,
			],
			'schema_os' => [
				'label' => __( 'Operating system', 'gs-testimonial' ),
				'help'  => __( 'e.g. Windows, Android or Web.', 'gs-testimonial' ),
				'types' => [ 'SoftwareApplication' ],
				'pro'   => true,
			],
			'schema_provider' => [
				'label' => __( 'Course provider', 'gs-testimonial' ),
				'help'  => __( 'The school or company that runs the course.', 'gs-testimonial' ),
				'types' => [ 'Course' ],
				'pro'   => true,
			],
			'schema_author' => [
				'label' => __( 'Book author', 'gs-testimonial' ),
				'help'  => __( 'The person who wrote the book.', 'gs-testimonial' ),
				'types' => [ 'Book' ],
				'pro'   => true,
			],
			'schema_start_date' => [
				'label'    => __( 'Start date', 'gs-testimonial' ),
				'help'     => __( 'The day the event starts.', 'gs-testimonial' ),
				'types'    => [ 'Event' ],
				'required' => [ 'Event' ],
				'input'    => 'date',
				'pro'      => true,
			],
			'schema_venue' => [
				'label'    => __( 'Venue', 'gs-testimonial' ),
				'help'     => __( 'The name of the place.', 'gs-testimonial' ),
				'types'    => [ 'Event' ],
				'required' => [ 'Event' ],
				'pro'      => true,
			],
		];
	}

	private static function app_categories() {

		$categories = [
			''                         => __( 'Not set', 'gs-testimonial' ),
			'BusinessApplication'      => __( 'Business', 'gs-testimonial' ),
			'CommunicationApplication' => __( 'Communication', 'gs-testimonial' ),
			'DesignApplication'        => __( 'Design', 'gs-testimonial' ),
			'DeveloperApplication'     => __( 'Developer tools', 'gs-testimonial' ),
			'EducationalApplication'   => __( 'Education', 'gs-testimonial' ),
			'EntertainmentApplication' => __( 'Entertainment', 'gs-testimonial' ),
			'FinanceApplication'       => __( 'Finance', 'gs-testimonial' ),
			'GameApplication'          => __( 'Game', 'gs-testimonial' ),
			'HealthApplication'        => __( 'Health', 'gs-testimonial' ),
			'LifestyleApplication'     => __( 'Lifestyle', 'gs-testimonial' ),
			'MultimediaApplication'    => __( 'Multimedia', 'gs-testimonial' ),
			'SecurityApplication'      => __( 'Security', 'gs-testimonial' ),
			'ShoppingApplication'      => __( 'Shopping', 'gs-testimonial' ),
			'TravelApplication'        => __( 'Travel', 'gs-testimonial' ),
			'UtilitiesApplication'     => __( 'Utilities', 'gs-testimonial' ),
		];

		$options = [];
		foreach ( $categories as $value => $label ) {
			$options[] = [ 'label' => $label, 'value' => $value ];
		}

		return $options;
	}

	/** Fields as a list, for the shortcode builder and the block editor. */
	public static function field_options() {
		$fields = [];

		foreach ( self::fields() as $key => $field ) {
			$fields[] = array_merge( [ 'key' => $key, 'input' => 'text', 'required' => [], 'options' => [], 'pro' => false ], $field );
		}

		return $fields;
	}

	private static function clean_field( $input, $value ) {
		$value = is_scalar( $value ) ? trim( (string) $value ) : '';

		if ( '' === $value ) return '';
		if ( 'url' === $input ) return esc_url_raw( $value, [ 'http', 'https' ] );
		if ( 'date' === $input ) return preg_match( '/^\d{4}-\d{2}-\d{2}$/', $value ) ? $value : '';

		if ( 'number' === $input ) {
			$value = str_replace( ',', '.', $value );
			return preg_match( '/^\d{1,12}(\.\d{1,4})?$/', $value ) ? $value : '';
		}

		return sanitize_text_field( $value );
	}

	/** Clean values for every schema setting found in $raw. */
	public static function sanitize( $raw ) {

		$raw   = (array) $raw;
		$clean = [];

		if ( isset( $raw['schema_enabled'] ) ) {
			$clean['schema_enabled'] = is_scalar( $raw['schema_enabled'] ) && wp_validate_boolean( $raw['schema_enabled'] );
		}

		if ( isset( $raw['schema_type'] ) ) {
			$clean['schema_type'] = in_array( $raw['schema_type'], wp_list_pluck( self::types(), 'value' ), true ) ? $raw['schema_type'] : 'Product';
		}

		foreach ( self::fields() as $key => $field ) {
			if ( ! isset( $raw[ $key ] ) ) continue;

			$value = self::clean_field( $field['input'] ?? 'text', $raw[ $key ] );

			if ( 'schema_currency' === $key ) {
				$value = preg_match( '/^[a-z]{3}$/i', $value ) ? strtoupper( $value ) : '';
			}

			if ( ! empty( $field['options'] ) && ! in_array( $value, array_map( 'strval', wp_list_pluck( $field['options'], 'value' ) ), true ) ) {
				$value = '';
			}

			$clean[ $key ] = $value;
		}

		return $clean;
	}

	/**
	 * The reviewed item without its reviews, or null when it is off or not valid yet.
	 */
	public static function build_item( $settings ) {

		$settings = array_merge( self::defaults(), self::sanitize( $settings ) );

		if ( ! $settings['schema_enabled'] ) return null;

		$is_pro = (bool) gstm_fs()->can_use_premium_code();
		$type   = $settings['schema_type'];

		foreach ( self::types() as $option ) {
			if ( $option['value'] === $type && ! empty( $option['pro'] ) ) return null;
		}

		if ( '' === $settings['schema_name'] && in_array( $type, [ 'LocalBusiness', 'Organization' ], true ) ) {
			$settings['schema_name'] = trim( wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES ) );
		}

		$value = [];
		foreach ( self::fields() as $key => $field ) {
			$used = in_array( $type, $field['types'], true ) && ( $is_pro || empty( $field['pro'] ) );
			$name = substr( $key, strlen( 'schema_' ) );

			$value[ $name ] = $used ? $settings[ $key ] : '';

			// Search engines reject an item without these, so print nothing instead.
			if ( '' === $value[ $name ] && in_array( $type, $field['required'] ?? [], true ) ) return null;
		}

		// A business or organization with no site title to fall back on.
		if ( '' === $value['name'] ) return null;

		$item = [
			'@type'       => $type,
			'name'        => $value['name'],
			'description' => $value['description'],
			'image'       => $value['image'],
			'url'         => $value['url'],
		];

		if ( '' !== $value['brand'] ) $item['brand'] = [ '@type' => 'Brand', 'name' => $value['brand'] ];
		if ( '' !== $value['provider'] ) $item['provider'] = [ '@type' => 'Organization', 'name' => $value['provider'] ];
		if ( '' !== $value['author'] ) $item['author'] = [ '@type' => 'Person', 'name' => $value['author'] ];
		if ( '' !== $value['app_category'] ) $item['applicationCategory'] = $value['app_category'];
		if ( '' !== $value['os'] ) $item['operatingSystem'] = $value['os'];

		if ( '' !== $value['price'] ) {
			if ( 0.0 === (float) $value['price'] || '' !== $value['currency'] ) {
				$item['offers'] = [ '@type' => 'Offer', 'price' => $value['price'] ];
				if ( '' !== $value['currency'] ) $item['offers']['priceCurrency'] = $value['currency'];
			} elseif ( 'SoftwareApplication' === $type ) {
				return null;
			}
		}

		if ( 'LocalBusiness' === $type ) $item['address'] = $value['address'];

		if ( 'Event' === $type ) {
			$item['startDate'] = $value['start_date'];
			$item['location']  = [ '@type' => 'Place', 'name' => $value['venue'], 'address' => $value['address'] ];
		}

		return array_filter( $item, static function ( $part ) {
			return '' !== $part;
		} );
	}

	private static function can_print() {
		return ! is_admin() && ! is_feed() && ! wp_doing_ajax() && ! ( defined( 'REST_REQUEST' ) && REST_REQUEST );
	}

	/**
	 * Merge an item with what the page already has about it.
	 *
	 * @param array|null       $item    From build_item().
	 * @param array<int,float> $ratings Testimonial id => rating.
	 * @param array<int,array> $reviews Testimonial id => Review.
	 */
	private static function add( $item, $ratings, $reviews = [] ) {

		if ( ! $item || ! $ratings || ! self::can_print() ) return;

		if ( ! self::$items ) add_action( 'wp_footer', [ __CLASS__, 'print_items' ], 5 );

		$key = $item['@type'] . '|' . strtolower( $item['name'] );
		$old = self::$items[ $key ] ?? [ 'item' => [], 'ratings' => [], 'reviews' => [] ];

		self::$items[ $key ] = [
			'item'    => $old['item'] + $item,
			'ratings' => $old['ratings'] + $ratings,
			'reviews' => $old['reviews'] + $reviews,
		];
	}

	private static function is_card_part_visible( $settings, $part ) {
		$parts   = (array) ( $settings['card_visibility_settings'] ?? [] );
		$devices = (array) ( $parts[ $part ] ?? [] );

		if ( ! $devices ) return true;

		foreach ( [ 'desktop', 'tablet', 'mobile_landscape', 'mobile' ] as $device ) {
			if ( ! isset( $devices[ $device ] ) || wp_validate_boolean( $devices[ $device ] ) ) return true;
		}

		return false;
	}

	/**
	 * Reviews shown by a shortcode or a Testimonials block.
	 *
	 * @param \WP_Post[] $posts    The testimonials on show.
	 * @param array      $settings Validated shortcode settings.
	 */
	public static function add_testimonials( $posts, $settings ) {

		if ( empty( $settings['schema_enabled'] ) || ! self::can_print() ) return;

		$item = self::build_item( $settings );

		// Only what visitors can see may be marked up.
		if ( ! $item || ! self::is_card_part_visible( $settings, 'gstm_card_ratings' ) ) return;

		$with_reviews = self::is_card_part_visible( $settings, 'gstm_card_description' ) && self::is_card_part_visible( $settings, 'gstm_card_reviewer_name' );
		$ratings      = [];
		$reviews      = [];

		foreach ( $posts as $post ) {
			$rating = get_post_meta( $post->ID, 'gs_t_rating', true );
			if ( null === gstm_rating_integer_bin( $rating ) ) continue;

			$ratings[ $post->ID ] = gstm_normalize_rating( $rating );

			$author = self::text( get_post_meta( $post->ID, 'gs_t_client_name', true ) );
			$body   = self::text( strip_shortcodes( $post->post_content ) );

			if ( ! $with_reviews || '' === $author || '' === $body || count( $reviews ) >= self::MAX_REVIEWS ) continue;

			$reviews[ $post->ID ] = [
				'@type'         => 'Review',
				// Google does not accept a longer name.
				'author'        => [ '@type' => 'Person', 'name' => mb_substr( $author, 0, 99 ) ],
				'datePublished' => get_the_date( 'Y-m-d', $post ),
				'reviewBody'    => $body,
				'reviewRating'  => [ '@type' => 'Rating', 'ratingValue' => $ratings[ $post->ID ], 'bestRating' => 5, 'worstRating' => 1 ],
			];
		}

		self::add( $item, $ratings, $reviews );
	}

	/** Average shown by a Rating Summary block. */
	public static function add_ratings( $ratings, $settings ) {
		self::add( self::build_item( $settings ), $ratings );
	}

	/** Plain text on one line. */
	private static function text( $value ) {
		// A space for each tag, so words of two paragraphs do not run together.
		$value = wp_strip_all_tags( str_replace( '<', ' <', (string) $value ) );
		$value = html_entity_decode( $value, ENT_QUOTES | ENT_HTML5, 'UTF-8' );

		return trim( (string) preg_replace( '/\s+/u', ' ', $value ) );
	}

	public static function print_items() {

		$graph = [];

		foreach ( self::$items as $entry ) {
			$count = count( $entry['ratings'] );
			$item  = $entry['item'];

			// Text, because some servers print the number 4.8 as 4.7999999999999998.
			$item['aggregateRating'] = [
				'@type'       => 'AggregateRating',
				'ratingValue' => (string) round( array_sum( $entry['ratings'] ) / $count, 1 ),
				'ratingCount' => $count,
				'bestRating'  => 5,
				'worstRating' => 1,
			];

			$reviews = array_slice( array_values( $entry['reviews'] ), 0, self::MAX_REVIEWS );
			if ( $reviews ) $item['review'] = $reviews;

			/**
			 * Filter one reviewed item before it is printed. Return an empty value to drop it.
			 *
			 * @param array $item Schema.org item with its aggregateRating and reviews.
			 */
			$item = apply_filters( 'gstm_review_schema', $item );

			if ( $item ) $graph[] = $item;
		}

		if ( ! $graph ) return;

		$json = wp_json_encode( [ '@context' => 'https://schema.org', '@graph' => $graph ], JSON_HEX_TAG | JSON_HEX_AMP | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE );

		if ( $json ) {
			echo '<script type="application/ld+json" class="gstm-review-schema">' . $json . "</script>\n"; // phpcs:ignore WordPress.Security.EscapeOutput -- JSON with tags hex encoded.
		}
	}
}
