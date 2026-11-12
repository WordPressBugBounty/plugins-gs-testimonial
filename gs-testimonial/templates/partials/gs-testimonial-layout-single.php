<?php

namespace GSTM;

defined( 'ABSPATH' ) || exit;

$single_page_style = gstm_get_active_single_page_style();

?>

<div class="gs-containeer gstm-single-container gstm-single-<?php echo esc_attr( $single_page_style ); ?>">
	<div class="gstm-single-wrap" id="gstm_single_testimonial">

		<?php
		while ( have_posts() ) :
			the_post();

			switch ( $single_page_style ) {
				case 'style-one':
					include Template_Loader::locate_template( 'singles/gs-testimonial-single-style-one.php' );
					break;

				case 'style-two':
					include Template_Loader::locate_template( 'singles/gs-testimonial-single-style-two.php' );
					break;

				default:
					include Template_Loader::locate_template( 'singles/gs-testimonial-single-default.php' );
					break;
			}

		endwhile;

		include Template_Loader::locate_template( 'partials/gs-testimonial-single-navigation.php' );
		?>

	</div>
</div>
