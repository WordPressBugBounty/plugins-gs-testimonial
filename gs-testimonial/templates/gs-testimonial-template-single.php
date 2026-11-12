<?php

namespace GSTM;

defined( 'ABSPATH' ) || exit;

get_header();

include Template_Loader::locate_template( 'partials/gs-testimonial-layout-single.php' );

get_footer();
