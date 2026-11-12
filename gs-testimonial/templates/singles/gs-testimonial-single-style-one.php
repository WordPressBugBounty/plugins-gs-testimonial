<?php

namespace GSTM;

defined( 'ABSPATH' ) || exit;

include Template_Loader::locate_template( 'partials/gs-testimonial-single-data.php' );

$get_single_field_order_attr = $get_single_field_order_attr ?? function () {
	return 'order: 999';
};
?>

<article <?php post_class( 'gstm-single-card gstm-single-card--style-one' ); ?>>

	<div class="gstm-single-card__hero">
		<?php if ( has_post_thumbnail() ) : ?>
			<div class="gstm-single-card__hero-media <?php echo esc_attr( $get_single_visibility_class( 'gstm_reviewer_image' ) ); ?>" style="<?php echo esc_attr( $get_single_field_order_attr( 'gstm_reviewer_image' ) ); ?>">
				<?php the_post_thumbnail( 'large', array( 'class' => 'gstm-single-card__hero-image' ) ); ?>
			</div>
		<?php endif; ?>

		<div class="gstm-single-card__hero-panel">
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

			<?php if ( ! empty( $client_name ) ) : ?>
				<p class="gstm-single-card__kicker reviewer-name <?php echo esc_attr( $get_single_visibility_class( 'gstm_reviewer_name' ) ); ?>" style="<?php echo esc_attr( $get_single_field_order_attr( 'gstm_reviewer_name' ) ); ?>"><?php echo esc_html( $client_name ); ?></p>
			<?php endif; ?>

			<?php if ( $testi_title ) : ?>
				<h1 class="gstm-single-card__title box-tm-title <?php echo esc_attr( $get_single_visibility_class( 'gstm_title' ) ); ?>" style="<?php echo esc_attr( $get_single_field_order_attr( 'gstm_title' ) ); ?>"><?php echo esc_html( $testi_title ); ?></h1>
			<?php endif; ?>

			<?php if ( $designatin ) : ?>
				<p class="gstm-single-card__subtitle reviewer-designation <?php echo esc_attr( $get_single_visibility_class( 'gstm_reviewer_designation' ) ); ?>" style="<?php echo esc_attr( $get_single_field_order_attr( 'gstm_reviewer_designation' ) ); ?>">
					<span class="box-design-name"><?php echo esc_html( $designatin ); ?></span>
				</p>
			<?php endif; ?>

			<?php if ( $company ) : ?>
				<p class="gstm-single-card__subtitle reviewer-company <?php echo esc_attr( $get_single_visibility_class( 'gstm_company_name' ) ); ?>" style="<?php echo esc_attr( $get_single_field_order_attr( 'gstm_company_name' ) ); ?>">
					<span class="reviewer-company-name"><?php echo esc_html( $company ); ?></span>
				</p>
			<?php endif; ?>
		</div>
	</div>

	<div class="gstm-single-card__main">
		<div class="gstm-single-card__content reviewer-content <?php echo esc_attr( $get_single_visibility_class( 'gstm_description' ) ); ?>" style="<?php echo esc_attr( $get_single_field_order_attr( 'gstm_description' ) ); ?>">
			<?php the_content(); ?>
		</div>

		<?php if ( ! empty( $image_id ) ) : ?>
			<div class="gstm-single-card__company-logo reviewer-company-image <?php echo esc_attr( $get_single_visibility_class( 'gstm_logo' ) ); ?>" style="<?php echo esc_attr( $get_single_field_order_attr( 'gstm_logo' ) ); ?>">
				<?php echo wp_get_attachment_image( $image_id, 'medium' ); ?>
			</div>
		<?php endif; ?>

		<?php $hide_single_name = true; $hide_single_role = true; ?>
		<?php include Template_Loader::locate_template( 'partials/gs-testimonial-single-meta.php' ); ?>
		<?php include Template_Loader::locate_template( 'partials/gs-testimonial-single-social.php' ); ?>
	</div>

</article>
