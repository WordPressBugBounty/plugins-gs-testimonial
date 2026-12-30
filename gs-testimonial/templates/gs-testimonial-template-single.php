<?php

namespace GSTM;

defined( 'ABSPATH' ) || exit;

gstm_single_page_header();

include Template_Loader::locate_template( 'partials/gs-testimonial-layout-single.php' );

gstm_single_page_footer();
