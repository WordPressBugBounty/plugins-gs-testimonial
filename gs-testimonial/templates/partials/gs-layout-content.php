<?php
namespace GSTM;
defined('ABSPATH') || exit;


if ($allow_html && can_preview_pro_option()) : ?>

    <div class="box-content">
        <div class="box-content--wrapper">
            <?php echo wpautop(wp_kses_post(get_the_content())); ?>
        </div>
        <?php

        if (wp_validate_boolean($settings['gs_tm_readmore'] ?? false)) {
            echo gstm_read_more( $gstm_link_type ?? 'popup', $shortcode_id );
        } ?>
    </div>

<?php else: ?>

    <div class="box-content"><?php echo wpautop(get_description($gs_tm_details_contl, $gstm_link_type ?? 'popup', $shortcode_id, $gs_tm_text_unit ?? '')); ?></div>

<?php endif; ?>