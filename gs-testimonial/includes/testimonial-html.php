<?php
/**
 * The text of a testimonial, ready to print.
 *
 * Testimonials come from visitors too, and their text is printed inside the plugin's own
 * containers. So it must not close those containers or look like a part of them.
 */

namespace GSTM;

defined( 'ABSPATH' ) || exit;

/**
 * Whether a testimonial was sent through the public form.
 *
 * @param int|\WP_Post|null $post Post, or null for the current one.
 */
function gstm_is_visitor_testimonial( $post = null ) {

	$post = get_post( $post );

	if ( ! $post || 'gs_testimonial' !== $post->post_type ) return false;

	// Forms of old versions did not leave their id; a visitor who is not logged in has no author id.
	return (bool) get_post_meta( $post->ID, '_gstm_form_id', true ) || ! (int) $post->post_author;
}

/**
 * Visitor text: simple text tags without classes, styles or ids, every tag closed, and no
 * comments, blocks or shortcodes.
 *
 * @param string $html   Raw text.
 * @param bool   $images Keep pictures. An editor may add one later; the form itself saves none.
 */
function gstm_clean_visitor_html( $html, $images = true ) {

	$tags = [
		'a'          => [ 'href' => true, 'title' => true, 'rel' => true, 'target' => true ],
		'img'        => [ 'src' => true, 'alt' => true, 'width' => true, 'height' => true ],
		'blockquote' => [],
		'br'         => [],
		'code'       => [],
		'del'        => [],
		'em'         => [],
		'b'          => [],
		'i'          => [],
		's'          => [],
		'u'          => [],
		'strong'     => [],
		'span'       => [],
		'p'          => [],
		'ul'         => [],
		'ol'         => [],
		'li'         => [],
		'h2'         => [],
		'h3'         => [],
		'h4'         => [],
		'h5'         => [],
		'h6'         => [],
	];

	if ( ! $images ) unset( $tags['img'] );

	$html = gstm_strip_html_comments( $html );
	$html = force_balance_tags( wp_kses( $html, $tags, [ 'http', 'https', 'mailto', 'tel' ] ) );

	return str_replace( [ '[', ']' ], [ '&#91;', '&#93;' ], $html );
}

/**
 * Repeated until nothing is left, so that removing one comment cannot build another.
 */
function gstm_strip_html_comments( $html ) {

	$html = (string) $html;

	do {
		$before = $html;
		$html   = (string) preg_replace( '/<!--.*?(?:-->|$)/s', '', $html );
	} while ( $before !== $html );

	return $html;
}

/**
 * Takes the plugin's own class names, ids and data attributes out of a text.
 */
function gstm_strip_plugin_markup( $html ) {

	if ( ! class_exists( '\WP_HTML_Tag_Processor' ) ) return $html;

	$own  = '/^(gs[_-]|gsp-|gstm|mfp-|swiper|carousel[_-]|view-type-)/i';
	$tags = new \WP_HTML_Tag_Processor( $html );

	while ( $tags->next_tag() ) {

		$class = $tags->get_attribute( 'class' );
		if ( is_string( $class ) && '' !== $class ) {
			$keep = array_filter( preg_split( '/\s+/', $class ), static function ( $name ) use ( $own ) {
				return ! preg_match( $own, $name );
			} );
			if ( implode( ' ', $keep ) !== $class ) {
				$keep ? $tags->set_attribute( 'class', implode( ' ', $keep ) ) : $tags->remove_attribute( 'class' );
			}
		}

		$id = $tags->get_attribute( 'id' );
		if ( is_string( $id ) && preg_match( $own, $id ) ) $tags->remove_attribute( 'id' );

		foreach ( [ 'data-gstm', 'data-mfp', 'data-carousel', 'data-settings', 'data-effect', 'data-filter' ] as $prefix ) {
			foreach ( (array) $tags->get_attribute_names_with_prefix( $prefix ) as $name ) {
				$tags->remove_attribute( $name );
			}
		}
	}

	return $tags->get_updated_html();
}

/**
 * The text for cards and popups.
 *
 * @param \WP_Post|null $post Testimonial, or null for the current one of the loop.
 */
function gstm_testimonial_html( $post = null ) {

	$html = (string) ( $post ? strip_shortcodes( $post->post_content ) : get_the_content() );

	if ( gstm_is_visitor_testimonial( $post ) ) {
		$html = gstm_clean_visitor_html( $html );
	} else {
		$html = gstm_strip_plugin_markup( wp_kses_post( gstm_strip_html_comments( $html ) ) );
	}

	return force_balance_tags( wpautop( $html ) );
}

/**
 * The same rules where WordPress prints the text itself: the testimonial's own page and feeds.
 * Runs before blocks and shortcodes do.
 */
function gstm_filter_testimonial_content( $html ) {

	if ( 'gs_testimonial' !== get_post_type() ) return $html;

	return gstm_is_visitor_testimonial() ? gstm_clean_visitor_html( $html ) : gstm_strip_plugin_markup( $html );
}
add_filter( 'the_content', __NAMESPACE__ . '\\gstm_filter_testimonial_content', 1 );

/**
 * Finished cards go through the page's own content filters again, where WordPress looks for
 * shortcodes. A name or a title such as "[gallery]" is text and has to stay text.
 */
function gstm_escape_shortcodes( $html ) {

	global $shortcode_tags;

	if ( ! $shortcode_tags || false === strpos( $html, '[' ) ) return $html;

	$names = implode( '|', array_map( static function ( $name ) {
		return preg_quote( $name, '/' );
	}, array_keys( $shortcode_tags ) ) );

	$parts = preg_split( '#(<(?:style|script)\b.*?</(?:style|script)>)#is', $html, -1, PREG_SPLIT_DELIM_CAPTURE );

	if ( ! $parts ) return $html;

	foreach ( $parts as $i => $part ) {
		// Odd parts are styles and scripts.
		if ( 0 === $i % 2 ) $parts[ $i ] = preg_replace( '/\[(?=\/?(?:' . $names . ')(?![\w-]))/', '&#91;', $part ) ?? $part;
	}

	return implode( '', $parts );
}
