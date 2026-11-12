<?php

namespace GSTM;

defined( 'ABSPATH' ) || exit;

include Template_Loader::locate_template( 'partials/gs-testimonial-single-data.php' );

$get_single_field_order_attr = $get_single_field_order_attr ?? function () {
	return 'order: 999';
};
?>

<article <?php post_class( 'gstm-single-card gstm-single-card--default' ); ?>>

	<div class="gstm-single-card__body">

		<?php if ( has_post_thumbnail() ) : ?>
			<div class="gstm-single-card__media <?php echo esc_attr( $get_single_visibility_class( 'gstm_reviewer_image' ) ); ?>" style="<?php echo esc_attr( $get_single_field_order_attr( 'gstm_reviewer_image' ) ); ?>">
				<?php the_post_thumbnail( $image_size, array( 'class' => 'gstm-single-card__avatar' ) ); ?>
			</div>
		<?php endif; ?>

		<?php if ( ! empty( $rating ) ) : ?>
			<div class="gstm-single-card__rating <?php echo esc_attr( $get_single_visibility_class( 'gstm_ratings' ) ); ?>" style="<?php echo esc_attr( $get_single_field_order_attr( 'gstm_ratings' ) ); ?>">
				<?php
				gs_wp_star_rating(
					array(
						'rating' => $rating,
						'type'   => 'rating',
						'number' => '',
						'echo'   => true,
					)
				);
				?>
			</div>
		<?php endif; ?>

		<?php if ( $testi_title ) : ?>
			<h1 class="gstm-single-card__title box-tm-title <?php echo esc_attr( $get_single_visibility_class( 'gstm_title' ) ); ?>" style="<?php echo esc_attr( $get_single_field_order_attr( 'gstm_title' ) ); ?>"><?php echo esc_html( $testi_title ); ?></h1>
		<?php endif; ?>

		<div class="gstm-single-card__content reviewer-content <?php echo esc_attr( $get_single_visibility_class( 'gstm_description' ) ); ?>" style="<?php echo esc_attr( $get_single_field_order_attr( 'gstm_description' ) ); ?>">
			<?php the_content(); ?>
		</div>

		<?php if ( ! empty( $image_id ) ) : ?>
			<div class="gstm-single-card__company-logo reviewer-company-image <?php echo esc_attr( $get_single_visibility_class( 'gstm_logo' ) ); ?>" style="<?php echo esc_attr( $get_single_field_order_attr( 'gstm_logo' ) ); ?>">
				<?php echo wp_get_attachment_image( $image_id, 'medium' ); ?>
			</div>
		<?php endif; ?>

		<?php include Template_Loader::locate_template( 'partials/gs-testimonial-single-meta.php' ); ?>
		<?php include Template_Loader::locate_template( 'partials/gs-testimonial-single-social.php' ); ?>

	</div>
</article>
