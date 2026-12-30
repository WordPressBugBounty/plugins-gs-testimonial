<?php

namespace GSTM;

defined( 'ABSPATH' ) || exit;

include Template_Loader::locate_template( 'partials/gs-testimonial-single-data.php' );

$get_single_field_order_attr = $get_single_field_order_attr ?? function () {
	return 'order: 999';
};

$get_single_group_order_attr = $get_single_group_order_attr ?? function () {
	return 'order: 999';
};

$style_two_author_order = $get_single_group_order_attr(
	array( 'gstm_reviewer_name', 'gstm_reviewer_designation', 'gstm_company_name' )
);

$style_two_details_order = $get_single_group_order_attr(
	array( 'gstm_mobile', 'gstm_email', 'gstm_address', 'gstm_website', 'gstm_publish_date', 'gstm_social_icons' )
);

?>

<article <?php post_class( 'gstm-single-card gstm-single-card--style-two' ); ?>>

	<header class="gstm-single-card__spotlight">
		<div class="gstm-single-card__spotlight-inner">
			<span class="gstm-single-card__quote-icon" aria-hidden="true">&ldquo;</span>

			<?php if ( ! empty( $image_id ) ) : ?>
				<div class="gstm-single-card__company-logo reviewer-company-image <?php echo esc_attr( $get_single_visibility_class( 'gstm_logo' ) ); ?>" style="<?php echo esc_attr( $get_single_field_order_attr( 'gstm_logo' ) ); ?>">
					<?php echo wp_get_attachment_image( $image_id, 'medium' ); ?>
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
		</div>
	</header>

	<div class="gstm-single-card__spotlight-body">

		<?php if ( has_post_thumbnail() ) : ?>
			<div class="gstm-single-card__media gstm-single-card__spotlight-media <?php echo esc_attr( $get_single_visibility_class( 'gstm_reviewer_image' ) ); ?>" style="<?php echo esc_attr( $get_single_field_order_attr( 'gstm_reviewer_image' ) ); ?>">
				<?php the_post_thumbnail( gstm_small_photo_size( $image_size ), array( 'class' => 'gstm-single-card__avatar gstm-single-card__spotlight-avatar' ) ); ?>
			</div>
		<?php endif; ?>

		<div class="gstm-single-card__content reviewer-content gstm-single-card__spotlight-content <?php echo esc_attr( $get_single_visibility_class( 'gstm_description' ) ); ?>" style="<?php echo esc_attr( $get_single_field_order_attr( 'gstm_description' ) ); ?>">
			<?php the_content(); ?>
		</div>

		<?php if ( ( empty( $hide_single_name ) && ! empty( $client_name ) ) || $designatin || $company ) : ?>
			<div class="gstm-single-card__spotlight-author" style="<?php echo esc_attr( $style_two_author_order ); ?>">
				<?php if ( empty( $hide_single_name ) && ! empty( $client_name ) ) : ?>
					<h4 class="gstm-single-meta__name reviewer-name box-client-name <?php echo esc_attr( $get_single_visibility_class( 'gstm_reviewer_name' ) ); ?>" style="<?php echo esc_attr( $get_single_field_order_attr( 'gstm_reviewer_name' ) ); ?>"><?php echo esc_html( $client_name ); ?></h4>
				<?php endif; ?>

				<?php if ( $designatin && empty( $hide_single_role ) ) : ?>
					<div class="gstm-single-meta__designation reviewer-designation <?php echo esc_attr( $get_single_visibility_class( 'gstm_reviewer_designation' ) ); ?>" style="<?php echo esc_attr( $get_single_field_order_attr( 'gstm_reviewer_designation' ) ); ?>">
						<span class="box-design-name"><?php echo esc_html( $designatin ); ?></span>
					</div>
				<?php endif; ?>

				<?php if ( $company && empty( $hide_single_role ) ) : ?>
					<div class="gstm-single-meta__company reviewer-company <?php echo esc_attr( $get_single_visibility_class( 'gstm_company_name' ) ); ?>" style="<?php echo esc_attr( $get_single_field_order_attr( 'gstm_company_name' ) ); ?>">
						<span class="reviewer-company-name"><?php echo esc_html( $company ); ?></span>
					</div>
				<?php endif; ?>
			</div>
		<?php endif; ?>

		<div class="gstm-single-card__spotlight-details" style="<?php echo esc_attr( $style_two_details_order ); ?>">
			<?php $hide_single_name = true; $hide_single_role = true; ?>
			<?php include Template_Loader::locate_template( 'partials/gs-testimonial-single-meta.php' ); ?>
			<?php include Template_Loader::locate_template( 'partials/gs-testimonial-single-social.php' ); ?>
		</div>

	</div>

</article>
