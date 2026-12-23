<?php

namespace GSTM;

// if direct access than exit the file.
defined('ABSPATH') || exit;

/**
 * Pages for the grid, list and masonry views: a Load more button, page numbers or infinite scroll.
 *
 * Every page has a normal link, so it works without JavaScript and with page caches.
 * public.js follows the link in the background and moves the cards over.
 */
class Pagination {

	const MAX_PER_PAGE = 100;

	private $id;
	private $mode;
	private $settings;
	private $per_page;
	private $limit;
	private $page;
	private $pages = 1;
	private $seed  = 0;

	public static function modes() {

		$modes = [
			[ 'label' => __( 'Off', 'gs-testimonial' ), 'value' => 'none' ],
			[ 'label' => __( 'Load more button', 'gs-testimonial' ), 'value' => 'load_more' ],
		];

		$pro_modes = [
			[ 'label' => __( 'Page numbers', 'gs-testimonial' ), 'value' => 'numbered' ],
			[ 'label' => __( 'Infinite scroll', 'gs-testimonial' ), 'value' => 'infinite' ],
		];

		if ( ! gstm_fs()->can_use_premium_code() ) {
			$pro_modes = array_map( static function ( $item ) {
				$item['label'] = $item['label'] . ' (Pro)';
				$item['pro']   = true;
				return $item;
			}, $pro_modes );
		}

		return array_merge( $modes, $pro_modes );
	}

	public static function defaults() {
		return [
			'pagination'       => 'none',
			'per_page'         => 6,
			'load_more_text'   => '',
			'pagination_color' => '',
		];
	}

	/**
	 * Only the pagination settings, cleaned. Missing ones are left out.
	 */
	public static function sanitize( $raw ) {

		$clean = [];

		if ( isset( $raw['pagination'] ) ) {
			$mode                = is_scalar( $raw['pagination'] ) ? (string) $raw['pagination'] : '';
			$clean['pagination'] = in_array( $mode, wp_list_pluck( self::modes(), 'value' ), true ) ? $mode : 'none';
		}

		if ( isset( $raw['per_page'] ) && is_numeric( $raw['per_page'] ) ) {
			$clean['per_page'] = max( 1, min( self::MAX_PER_PAGE, (int) $raw['per_page'] ) );
		}

		if ( isset( $raw['load_more_text'] ) && is_scalar( $raw['load_more_text'] ) ) {
			$clean['load_more_text'] = sanitize_text_field( (string) $raw['load_more_text'] );
		}

		if ( isset( $raw['pagination_color'] ) ) {
			$clean['pagination_color'] = self::color( $raw['pagination_color'] );
		}

		return $clean;
	}

	private static function color( $value ) {
		$value = is_scalar( $value ) ? trim( (string) $value ) : '';
		return preg_match( '/^(#[0-9a-f]{3,8}|(rgb|hsl)a?\([\d.,%\s\/]+\)|var\(--wp--preset--color--[a-z0-9-]+\)|[a-z]{3,30})$/i', $value ) ? $value : '';
	}

	/**
	 * @return self|null Null when these testimonials have no pages.
	 */
	public static function for_settings( $settings, $id ) {

		$mode = $settings['pagination'] ?? 'none';
		$view = $settings['view_type'] ?? 'grid';

		if ( ! in_array( $mode, [ 'load_more', 'numbered', 'infinite' ], true ) ) return null;

		// The same fallbacks as the views and designs: without Pro it stays usable.
		if ( ! can_preview_pro_option() ) {
			$mode = 'load_more';
			if ( ! in_array( $view, free_view_types(), true ) ) $view = 'grid';
		}

		if ( ! in_array( $view, [ 'grid', 'list', 'masonry' ], true ) || 0 === strpos( (string) ( $settings['theme'] ?? '' ), 'carousel_' ) ) return null;

		return new self( $settings, $id, $mode );
	}

	private function __construct( $settings, $id, $mode ) {

		$this->id       = $id;
		$this->mode     = $mode;
		$this->settings = $settings;
		$this->per_page = max( 1, min( self::MAX_PER_PAGE, (int) ( $settings['per_page'] ?? 6 ) ) );
		$this->limit    = max( 0, (int) $settings['count'] );

		// phpcs:disable WordPress.Security.NonceVerification.Recommended -- public page links.
		$page       = $_GET[ $this->page_var() ] ?? 1;
		$this->page = is_scalar( $page ) ? max( 1, absint( $page ) ) : 1;

		if ( 'rand' === ( $settings['orderby'] ?? '' ) ) {
			$seed       = $_GET['gstm_seed'] ?? 0;
			$this->seed = is_scalar( $seed ) && absint( $seed ) ? absint( $seed ) % 100000 : wp_rand( 1, 99999 );
		}
		// phpcs:enable
	}

	private function page_var() {
		return 'gstm_page_' . $this->id;
	}

	/**
	 * Run the query for the current page.
	 *
	 * @param array         $args    WP_Query arguments for all the testimonials.
	 * @param callable|null $reorder Sorts the posts of a finished query; needs all of them at once.
	 */
	public function query( $args, $reorder = null ) {

		// The order must be the same on every page: a fixed seed, or the id for equal values.
		if ( $this->seed ) {
			$args['orderby'] = 'RAND(' . $this->seed . ')';
		} elseif ( 'ID' !== $args['orderby'] ) {
			$args['orderby'] = [ $args['orderby'] => $args['order'], 'ID' => $args['order'] ];
		}

		if ( $reorder ) {
			$args['posts_per_page'] = $this->limit ? $this->limit : -1;

			$query = new \WP_Query( $args );
			$reorder( $query );

			$this->set_total( count( $query->posts ) );
			$query->posts      = array_slice( $query->posts, ( $this->page - 1 ) * $this->per_page, $this->per_page );
			$query->post_count = count( $query->posts );
			$query->post       = $query->posts[0] ?? null;

			return $query;
		}

		$query = $this->query_page( $args );

		// A page that no longer exists: show the last one.
		if ( $this->page > $this->pages ) {
			$this->page = $this->pages;
			$query      = $this->query_page( $args );
		}

		return $query;
	}

	private function query_page( $args ) {

		$offset = ( $this->page - 1 ) * $this->per_page;
		$size   = $this->per_page;

		if ( $this->limit ) $size = min( $size, $this->limit - $offset );

		// Past the limit: any size will do, the page number is corrected afterwards.
		$args['posts_per_page'] = max( 1, $size );
		$args['offset']         = $offset;

		$query = new \WP_Query( $args );
		$total = (int) $query->found_posts;

		// WordPress does not count when nothing was found that far.
		if ( ! $total && $offset ) {
			$total = (int) ( new \WP_Query( array_merge( $args, [ 'offset' => 0, 'posts_per_page' => 1, 'fields' => 'ids' ] ) ) )->found_posts;
		}

		$this->pages = max( 1, (int) ceil( ( $this->limit ? min( $this->limit, $total ) : $total ) / $this->per_page ) );

		return $query;
	}

	private function set_total( $total ) {
		$this->pages = max( 1, (int) ceil( $total / $this->per_page ) );
		$this->page  = min( $this->page, $this->pages );
	}

	private function url( $page ) {

		$args = [ $this->page_var() => $page > 1 ? $page : false ];
		if ( $this->seed ) $args['gstm_seed'] = $this->seed;

		return add_query_arg( $args );
	}

	private function link( $page, $text, $class, $label = '' ) {
		return sprintf(
			'<a class="%1$s" href="%2$s" rel="nofollow"%3$s>%4$s</a>',
			esc_attr( $class ),
			esc_url( $this->url( $page ) ),
			$label ? ' aria-label="' . esc_attr( $label ) . '"' : '',
			esc_html( $text )
		);
	}

	private function page_numbers() {

		$items = '';

		if ( $this->page > 1 ) {
			$items .= $this->link( $this->page - 1, '‹', 'gstm-page gstm-page--prev', __( 'Previous page', 'gs-testimonial' ) );
		}

		$last = 0;
		for ( $page = 1; $page <= $this->pages; $page++ ) {
			// First, last, and the ones around the current page.
			if ( 1 !== $page && $page !== $this->pages && abs( $page - $this->page ) > 1 ) continue;

			if ( $last && $page - $last > 1 ) $items .= '<span class="gstm-page gstm-page--gap" aria-hidden="true">…</span>';
			$last = $page;

			if ( $page === $this->page ) {
				$items .= '<span class="gstm-page gstm-page--current" aria-current="page">' . esc_html( number_format_i18n( $page ) ) . '</span>';
				continue;
			}

			/* translators: %s: page number. */
			$items .= $this->link( $page, number_format_i18n( $page ), 'gstm-page', sprintf( __( 'Page %s', 'gs-testimonial' ), number_format_i18n( $page ) ) );
		}

		if ( $this->page < $this->pages ) {
			$items .= $this->link( $this->page + 1, '›', 'gstm-page gstm-page--next', __( 'Next page', 'gs-testimonial' ) );
		}

		return $items;
	}

	/**
	 * The button or page numbers, printed after the cards.
	 */
	public function render() {

		if ( 'numbered' === $this->mode ) {
			$items = $this->pages > 1 ? $this->page_numbers() : '';
		} else {
			$text  = trim( (string) ( $this->settings['load_more_text'] ?? '' ) );
			$items = $this->page < $this->pages ? $this->link( $this->page + 1, '' !== $text ? $text : __( 'Load more', 'gs-testimonial' ), 'gstm-load-more' ) : '';
		}

		if ( '' === $items ) return '';

		$color = self::color( $this->settings['pagination_color'] ?? '' );

		return sprintf(
			'<nav class="gstm-pagination gstm-pagination--%1$s" data-gstm-pagination="%1$s" aria-label="%2$s"%3$s>%4$s</nav>',
			esc_attr( $this->mode ),
			esc_attr__( 'More testimonials', 'gs-testimonial' ),
			$color ? ' style="--gstm-page-accent:' . esc_attr( $color ) . '"' : '',
			$items
		);
	}
}
