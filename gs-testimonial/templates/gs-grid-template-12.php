<?php

namespace GSTM;

defined( 'ABSPATH' ) || exit;
?>
<div class="gs-containeer">

	<?php 
?>

	<?php 
if ( $gs_t_loop->have_posts() ) {
    ?>
		<div class="<?php 
    echo esc_attr( implode( ' ', $gs_row_classes ) );
    ?>">
			<?php 
    while ( $gs_t_loop->have_posts() ) {
        $gs_t_loop->the_post();
        $classes = ["gs_testimonial_single gs-col-lg-{$desktop_columns} gs-col-md-{$tablet_columns} gs-col-sm-{$columns_mobile} gs-col-xs-{$columns_small_mobile} {$box_bg_color}"];
        $image_id = gstm_get_company_logo_id();
        $rating = get_post_meta( get_the_ID(), 'gs_t_rating', true );
        $testi_title = get_the_title();
        $designatin = get_post_meta( get_the_ID(), 'gs_t_client_design', true );
        $client_name = get_post_meta( get_the_ID(), 'gs_t_client_name', true );
        $testi_date = get_the_date( get_option( 'date_format' ) );
        $company = get_post_meta( get_the_ID(), 'gs_t_client_company', true );
        $client_phone = get_post_meta( get_the_ID(), 'gs_t_client_phone', true );
        $client_email = get_post_meta( get_the_ID(), 'gs_t_client_email_address', true );
        $client_address = get_post_meta( get_the_ID(), 'gs_t_client_location', true );
        $client_website = get_post_meta( get_the_ID(), 'gs_t_website_url', true );
        if ( $view_type == 'filter' && $gs_filter_by == 'tags' ) {
            $classes[] = get_terms_slugs( 'gs_testimonial_tag' );
        }
        if ( $view_type == 'filter' && $gs_filter_by == 'cats' ) {
            $classes[] = get_terms_slugs( 'gs_testimonial_category' );
        }
        if ( $view_type == 'filter' && $gs_filter_by == 'rats' && null !== ($rating_bin = gstm_rating_integer_bin( $rating )) ) {
            $classes[] = 'gs-star-' . $rating_bin;
        }
        ?>
				
				<div class="<?php 
        echo esc_attr( implode( ' ', $classes ) );
        ?>">

					<div class="testimonial-box">

						<div class="qoute-icon <?php 
        echo esc_attr( gstm_get_visibility_class( 'gstm_card_bg_icon', $card_visibility_settings ) );
        ?>">
							<svg  xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="58px" height="51px">
								<path fill-rule="evenodd"  fill-opacity="0.251" fill="rgb(118, 71, 255)" d="M51.999,50.999 L35.999,50.999 C32.889,50.999 30.999,49.109 30.999,45.998 L30.999,27.998 C30.999,18.987 32.815,12.342 36.704,7.553 C40.634,2.714 46.225,0.436 53.999,0.0 C53.751,0.13 54.999,0.12 54.999,0.999 L54.999,11.999 C54.999,12.582 54.583,12.999 53.999,12.999 C47.326,12.999 44.999,18.570 44.999,26.999 L51.999,26.999 C55.110,26.999 57.999,28.888 57.999,31.999 L57.999,45.998 C57.999,49.109 55.110,50.999 51.999,50.999 ZM55.999,31.999 C55.999,30.133 53.866,28.999 51.999,28.999 L43.999,28.999 C43.376,28.999 42.999,28.622 42.999,27.998 C42.999,16.803 45.642,12.143 52.999,10.998 L52.999,1.999 C39.425,3.213 32.999,11.455 32.999,27.998 L32.999,45.998 C32.999,47.865 34.133,48.999 35.999,48.999 L51.999,48.999 C53.866,48.999 55.999,47.865 55.999,45.998 L55.999,31.999 ZM20.999,50.999 L5.999,50.999 C2.889,50.999 0.0,49.109 0.0,45.998 L0.0,27.998 C0.0,18.987 1.902,12.342 5.791,7.553 C9.722,2.714 15.225,0.436 22.999,0.0 C24.26,0.0 24.999,0.415 24.999,1.999 L24.999,11.999 C24.999,12.582 23.580,12.946 22.999,12.999 C16.700,13.572 14.256,18.570 13.999,26.999 L20.999,26.999 C24.110,26.999 26.999,28.888 26.999,31.999 L26.999,45.998 C26.999,49.109 24.110,50.999 20.999,50.999 ZM24.999,31.999 C24.999,30.133 22.866,28.999 20.999,28.999 L12.999,28.999 C12.376,28.999 11.999,28.622 11.999,27.998 C11.999,22.904 12.544,18.489 14.468,15.703 C16.281,13.78 19.568,11.532 22.999,10.998 L22.999,1.999 C9.429,1.973 1.763,11.317 1.999,27.998 L1.999,45.998 C1.999,47.789 3.584,48.888 5.346,49.4 L21.140,49.12 C23.7,49.12 24.999,47.865 24.999,45.998 L24.999,31.999 Z"/>
							</svg>
						</div>

						<!-- Testimonial Title -->
						<?php 
        if ( $testi_title ) {
            ?>
							<h3 class="box-tm-title <?php 
            echo esc_attr( gstm_get_visibility_class( 'gstm_card_title', $card_visibility_settings ) );
            ?>"><?php 
            echo esc_html( $testi_title );
            ?></h3>
						<?php 
        }
        ?>

						<!-- Testimonial Content -->
						<div class="<?php 
        echo esc_attr( gstm_get_visibility_class( 'gstm_card_description', $card_visibility_settings ) );
        ?>">
							<?php 
        include Template_Loader::locate_template( 'partials/gs-layout-content.php' );
        ?>
						</div>

						<div class="testimonial-author-info">

							<!-- Testimonial Image -->
							<?php 
        if ( has_post_thumbnail() ) {
            ?>
								<div class="box-image <?php 
            echo esc_attr( gstm_get_visibility_class( 'gstm_card_reviewer_image', $card_visibility_settings ) );
            ?>"><?php 
            the_post_thumbnail( gstm_small_photo_size( $shortcode_settings['imageSize'] ) );
            ?></div>
							<?php 
        }
        ?>

							<div class="gs-tai-client">

								<!-- Testimonial Name -->
								<h4 class="box-client-name <?php 
        echo esc_attr( gstm_get_visibility_class( 'gstm_card_reviewer_name', $card_visibility_settings ) );
        ?>"><?php 
        echo esc_html( $client_name );
        ?></h4>

								<!-- Client Designation -->
								<?php 
        if ( $designatin ) {
            ?>
									<div class="box-desiginfo <?php 
            echo esc_attr( gstm_get_visibility_class( 'gstm_card_reviewer_designation', $card_visibility_settings ) );
            ?>">
										<span class="box-design-name"><?php 
            echo esc_html( $designatin );
            ?></span>
									</div>
								<?php 
        }
        ?>

								<!-- Client Company -->
								<?php 
        if ( gstm_fs()->can_use_premium_code__premium_only() && $company ) {
            ?>
									<div class="box-companyinfo <?php 
            echo esc_attr( gstm_get_visibility_class( 'gstm_card_company_name', $card_visibility_settings ) );
            ?>">
										<span class="box-company-name"><?php 
            echo esc_html( $company );
            ?></span>
									</div>
								<?php 
        }
        ?>

							</div>

						</div> <!-- End of testimonial-author-info -->
						
					</div> <!-- End of testimonial-box -->

					<?php 
        include Template_Loader::locate_template( 'partials/gs-popup-content.php' );
        ?>

				</div> <!-- End of gs_testimonial_single -->

			<?php 
    }
    wp_reset_postdata();
    ?>
		</div>
	<?php 
} else {
    include Template_Loader::locate_template( 'partials/gs-layout-no-testimonial.php' );
}
wp_reset_query();
?>
</div><?php 