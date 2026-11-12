<?php

namespace GSTM;

defined( 'ABSPATH' ) || exit;

$prev = get_previous_post( true, '', 'gs_testimonial_category' );
$next = get_next_post( true, '', 'gs_testimonial_category' );

if ( ! $prev && ! $next ) {
	return;
}
?>

<nav class="gstm-single-nav" aria-label="<?php esc_attr_e( 'Testimonial navigation', 'gs-testimonial' ); ?>">
	<?php if ( $prev ) : ?>
		<a class="gstm-single-nav__link gstm-single-nav__link--prev" href="<?php echo esc_url( get_permalink( $prev ) ); ?>">
			<span class="gstm-single-nav__label"><?php esc_html_e( 'Previous', 'gs-testimonial' ); ?></span>
			<span class="gstm-single-nav__title"><?php echo esc_html( get_the_title( $prev ) ); ?></span>
		</a>
	<?php endif; ?>

	<?php if ( $next ) : ?>
		<a class="gstm-single-nav__link gstm-single-nav__link--next" href="<?php echo esc_url( get_permalink( $next ) ); ?>">
			<span class="gstm-single-nav__label"><?php esc_html_e( 'Next', 'gs-testimonial' ); ?></span>
			<span class="gstm-single-nav__title"><?php echo esc_html( get_the_title( $next ) ); ?></span>
		</a>
	<?php endif; ?>
</nav>
