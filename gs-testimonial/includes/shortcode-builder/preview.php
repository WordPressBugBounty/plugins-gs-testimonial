<?php defined( 'ABSPATH' ) || exit; ?>
<html class="no-js" <?php language_attributes(); ?>>

    <head>

        <meta charset="<?php bloginfo( 'charset' ); ?>">
        <meta name="viewport" content="width=device-width, initial-scale=1.0" >

        <script>
        (function () {
            // The active theme may ship its own unrelated "msNav" widget script
            // (e.g. a multi-step form) that isn't relevant to this isolated
            // shortcode preview and can throw when its markup isn't present.
            // We only silence that specific noise instead of touching the
            // global binding, since redefining it can conflict with the
            // theme's own declaration.
            window.addEventListener('error', function (event) {
                if (!event) {
                    return;
                }

                var haystack = '';

                if (typeof event.message === 'string') {
                    haystack += event.message;
                }

                if (typeof event.filename === 'string') {
                    haystack += event.filename;
                }

                if (event.error && typeof event.error.stack === 'string') {
                    haystack += event.error.stack;
                }

                if (haystack.indexOf('msNav') !== -1) {
                    event.preventDefault();
                    return true;
                }
            }, true);
        }());
        </script>

        <?php wp_head(); ?>

    </head>

    <body class="gstm-shortcode-preview--page">

        <div class="gs-shortcode-preview--container">

            <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>

                <div class="gs-shortcode-preview--wrapper shortcode-found">

                    <?php echo do_shortcode( get_the_content() ); ?>
                
                </div>

            <?php endwhile;
            wp_reset_postdata();
        else: ?>

                <div class="gs-shortcode-preview--wrapper something-wrong">

                    <h2><?php _e( 'Something went wrong!', 'gs-testimonial' ); ?></h2>
                    <p><?php _e( 'Data not found for preview, probably it\'s a bug, contact with plugin author', 'gs-testimonial' ); ?></p>

                </div>

            <?php endif; ?>

        </div>

        <?php wp_footer(); ?>

    </body>
    
</html>
