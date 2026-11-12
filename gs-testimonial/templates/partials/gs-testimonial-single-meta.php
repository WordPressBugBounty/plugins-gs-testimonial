<?php

namespace GSTM;

defined( 'ABSPATH' ) || exit;

$get_single_visibility_class = $get_single_visibility_class ?? function () {
	return '';
};

$get_single_field_order_attr = $get_single_field_order_attr ?? function () {
	return 'order: 999';
};
?>

<div class="gstm-single-meta gstm-reviewer-info">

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

	<?php if ( $client_phone ) : ?>
		<div class="gstm-single-meta__phone reviewer-company-phone <?php echo esc_attr( $get_single_visibility_class( 'gstm_mobile' ) ); ?>" style="<?php echo esc_attr( $get_single_field_order_attr( 'gstm_mobile' ) ); ?>">
			<a class="gstm-phone" href="tel:<?php echo esc_attr( preg_replace( '/\s+/', '', $client_phone ) ); ?>"><?php echo esc_html( $client_phone ); ?></a>
		</div>
	<?php endif; ?>

	<?php if ( $client_email ) : ?>
		<div class="gstm-single-meta__email gs-tai-email <?php echo esc_attr( $get_single_visibility_class( 'gstm_email' ) ); ?>" style="<?php echo esc_attr( $get_single_field_order_attr( 'gstm_email' ) ); ?>">
			<a href="mailto:<?php echo esc_attr( $client_email ); ?>"><?php echo esc_html( $client_email ); ?></a>
		</div>
	<?php endif; ?>

	<?php if ( $client_address ) : ?>
		<div class="gstm-single-meta__address reviewer-address <?php echo esc_attr( $get_single_visibility_class( 'gstm_address' ) ); ?>" style="<?php echo esc_attr( $get_single_field_order_attr( 'gstm_address' ) ); ?>">
			<span><?php echo esc_html( $client_address ); ?></span>
		</div>
	<?php endif; ?>

	<?php if ( $client_website ) : ?>
		<div class="gstm-single-meta__website reviewer-website <?php echo esc_attr( $get_single_visibility_class( 'gstm_website' ) ); ?>" style="<?php echo esc_attr( $get_single_field_order_attr( 'gstm_website' ) ); ?>">
			<a href="<?php echo esc_url( $client_website ); ?>" target="_blank" rel="noopener noreferrer"><?php echo esc_html( $client_website ); ?></a>
		</div>
	<?php endif; ?>

	<?php if ( $video_url ) : ?>
		<div class="gstm-single-meta__video">
			<a class="gstm-single-video-link" href="<?php echo esc_url( $video_url ); ?>" target="_blank" rel="noopener noreferrer">
				<?php esc_html_e( 'Watch Video', 'gs-testimonial' ); ?>
			</a>
		</div>
	<?php endif; ?>

	<div class="gstm-single-meta__date gstm-review-date <?php echo esc_attr( $get_single_visibility_class( 'gstm_publish_date' ) ); ?>" style="<?php echo esc_attr( $get_single_field_order_attr( 'gstm_publish_date' ) ); ?>">
		<time datetime="<?php echo esc_attr( get_the_date( 'c' ) ); ?>"><?php echo esc_html( get_the_date() ); ?></time>
	</div>

</div>
