<?php

namespace GSTMFORM;

defined( 'ABSPATH' ) || exit;

// Visibility values come from the parent template scope (gstm-form-template.php).
$gstm_switcher_fields = array(
    'gstm_title'           => array('label' => __('Testimonial Title', 'gs-testimonial'), 'icon' => 'dashicons-edit-page'),
    'gstm_content'         => array('label' => __('Testimonial Content', 'gs-testimonial'), 'icon' => 'dashicons-testimonial'),
    'gstm_name'            => array('label' => __('Reviewer Name', 'gs-testimonial'), 'icon' => 'dashicons-admin-users'),
    'gstm_rating'          => array('label' => __('Rating', 'gs-testimonial'), 'icon' => 'dashicons-star-filled'),
    'gstm_email'           => array('label' => __('Email', 'gs-testimonial'), 'icon' => 'dashicons-email-alt'),
    'gstm_address'         => array('label' => __('Address', 'gs-testimonial'), 'icon' => 'dashicons-location'),
    'gstm_phone'           => array('label' => __('Phone', 'gs-testimonial'), 'icon' => 'dashicons-phone'),
    'gstm_designation'     => array('label' => __('Designation', 'gs-testimonial'), 'icon' => 'dashicons-businessperson'),
    'gstm_company_name'    => array('label' => __('Company Name', 'gs-testimonial'), 'icon' => 'dashicons-building'),
    'gstm_company_logo'    => array('label' => __('Company Logo', 'gs-testimonial'), 'icon' => 'dashicons-format-image'),
    'gstm_company_url'     => array('label' => __('Company URL', 'gs-testimonial'), 'icon' => 'dashicons-admin-links'),
    'gstm_video_url'       => array('label' => __('Video URL', 'gs-testimonial'), 'icon' => 'dashicons-video-alt3'),
    'gstm_social_profiles' => array('label' => __('Social Profiles', 'gs-testimonial'), 'icon' => 'dashicons-share'),
    'gstm_categories'      => array('label' => __('Categories', 'gs-testimonial'), 'icon' => 'dashicons-category'),
    'gstm_image'           => array('label' => __('Reviewer Image', 'gs-testimonial'), 'icon' => 'dashicons-format-gallery'),
);
?>

<div class="gstm-field-switcher-panel">
    <div class="gstm-panel-heading">
        <div>
            <span class="gstm-panel-kicker"><?php esc_html_e('Field visibility', 'gs-testimonial'); ?></span>
            <h3><?php esc_html_e('Choose fields for this form', 'gs-testimonial'); ?></h3>
            <p><?php esc_html_e('Enable, disable, and then drag the field cards below to control the frontend form order.', 'gs-testimonial'); ?></p>
        </div>
        <div class="gstm-field-count">
            <?php
            // Start with the real count; the builder script keeps it updated as fields are toggled.
            $gstm_enabled_count = 0;
            foreach (array_keys($gstm_switcher_fields) as $gstm_field_key) {
                if (isset(${$gstm_field_key}) && ${$gstm_field_key} === 'on') {
                    $gstm_enabled_count++;
                }
            }
            ?>
            <span class="gstm-enabled-count"><?php echo (int) $gstm_enabled_count; ?></span>
            <small><?php esc_html_e('enabled', 'gs-testimonial'); ?></small>
        </div>
    </div>

    <div class="gstm-filed-lists gstm-field-switcher-grid">
        <ul>
            <?php foreach ($gstm_switcher_fields as $field_name => $field) : ?>
                <?php
                $is_locked  = ! gstm_forms_pro() && ! in_array($field_name, gstm_free_form_fields(), true);
                $is_checked = ! $is_locked && (isset(${$field_name}) && ${$field_name} === 'on');
                ?>
                <li>
                    <label class="gstm-field-toggle-card <?php echo $is_checked ? 'is-enabled' : ''; ?> <?php echo $is_locked ? 'is-locked' : ''; ?>">
                        <span class="dashicons <?php echo esc_attr($field['icon']); ?>"></span>
                        <span class="gstm-field-toggle-title"><?php echo esc_html($field['label']); ?></span>
                        <?php if ($is_locked) : ?>
                            <span class="gstm-free-lock__pill"><span class="dashicons dashicons-lock" aria-hidden="true"></span>PRO</span>
                        <?php else : ?>
                            <input type="checkbox" name="<?php echo esc_attr($field_name); ?>" value="on" <?php checked($is_checked); ?>>
                            <span class="gstm-toggle-ui" aria-hidden="true"></span>
                        <?php endif; ?>
                    </label>
                </li>
            <?php endforeach; ?>
            <?php if (! gstm_forms_pro()) : ?>
                <li class="gstm-field-switcher-note">
                    <?php esc_html_e('Name, email, testimonial, rating and photo are free. The other fields are part of Pro.', 'gs-testimonial'); ?>
                    <a target="_blank" rel="noopener" href="<?php echo esc_url(\GSTM\pricing_url('testimonial-forms')); ?>"><?php esc_html_e('Upgrade', 'gs-testimonial'); ?></a>
                </li>
            <?php endif; ?>
        </ul>
    </div>
</div>
