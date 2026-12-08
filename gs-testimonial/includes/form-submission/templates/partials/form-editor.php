<?php

namespace GSTMFORM;

defined( 'ABSPATH' ) || exit;

?>

<div class="gsp-testimonial-form form-editor" data-tab="form-editor">
	<input type="hidden" name="gstm_field_order" id="gstm_field_order" value="<?php echo esc_attr($gstm_field_order ?? ''); ?>">

	<?php require GSTM_PLUGIN_DIR . 'includes/form-submission/templates/gstm-form-switcher.php'; ?>

	<?php
	$title_class           = gstm_field_row_hidden_class( $gstm_title ?? '' );
	$content_class         = gstm_field_row_hidden_class( $gstm_content ?? '' );
	$name_class            = gstm_field_row_hidden_class( $gstm_name ?? '' );
	$rating_class          = gstm_field_row_hidden_class( $gstm_rating ?? '' );
	$email_class           = gstm_field_row_hidden_class( $gstm_email ?? '' );
	$address_class         = gstm_field_row_hidden_class( $gstm_address ?? '' );
	$designation_class     = gstm_field_row_hidden_class( $gstm_designation ?? '' );
	$company_name_class    = gstm_field_row_hidden_class( $gstm_company_name ?? '' );
	$phone_class           = gstm_field_row_hidden_class( $gstm_phone ?? '' );
	$company_logo_class    = gstm_field_row_hidden_class( $gstm_company_logo ?? '' );
	$company_url_class     = gstm_field_row_hidden_class( $gstm_company_url ?? '' );
	$video_url_class       = gstm_field_row_hidden_class( $gstm_video_url ?? '' );
	$social_profiles_class = gstm_field_row_hidden_class( $gstm_social_profiles ?? '' );
	$categories_list_class = gstm_field_row_hidden_class( $gstm_categories ?? '' );
	$image_class           = gstm_field_row_hidden_class( $gstm_image ?? '' );
	?>

	<div class="gstm-field-editor-panel">
		<div class="gstm-panel-heading gstm-panel-heading-compact">
			<div>
				<span class="gstm-panel-kicker"><?php esc_html_e('Field settings', 'gs-testimonial'); ?></span>
				<h3><?php esc_html_e('Edit labels, placeholders, requirements, and width', 'gs-testimonial'); ?></h3>
			</div>
			<span class="gstm-drag-note"><span class="dashicons dashicons-move"></span><?php esc_html_e('Drag to reorder', 'gs-testimonial'); ?></span>
		</div>
	</div>

	<?php
	$field_html = [];
	?>


    
	<?php ob_start(); ?>
<div class="gstm_title <?php echo esc_attr($title_class); ?>">
        <div class="icons-with-title">
            <i class="fas fa-grip-vertical"></i>
            <h4 class="full-name"><?php echo esc_html__('Testimonial Title', 'gs-testimonial'); ?></h4>
            <i class="fas fa-chevron-down"></i>
        </div>

        <div class="name-fields-wrapper">
            <div class="name_fields">
                <div class="gstm-label">
                    <label for="gstm_name"><?php esc_html_e('Label: ', 'gs-testimonial'); ?></label>
                    <input id="gstm_name" name="gstm_title_label" value="<?php echo esc_attr($gstm_title_label ?? ''); ?>" type="text">
                </div>

                <div class="gstm-placeholder-label">
                    <label for="gstm_placeholder"><?php esc_html_e('Placeholder: ', 'gs-testimonial'); ?></label>
                    <input id="gstm_placeholder" name="gstm_title_placeholder" value="<?php echo esc_attr($gstm_title_placeholder ?? ''); ?>" type="text">
                </div>

                <div class="gstm-before">
                    <label for="gstm_before"><?php esc_html_e('Before: ', 'gs-testimonial'); ?></label>
                    <input id="gstm_before" name="gstm_title_before" value="<?php echo esc_attr($gstm_title_before ?? ''); ?>" type="text">
                </div>

                <div class="gstm-after">
                    <label for="gstm_after"><?php esc_html_e('After: ', 'gs-testimonial'); ?></label>
                    <input id="gstm_after" name="gstm_title_after" value="<?php echo esc_attr($gstm_title_after ?? ''); ?>" type="text">
                </div>

                <div class="gstm-checkbox">
                    <label for="gstm_name_fields"><?php esc_html_e('Required: ', 'gs-testimonial'); ?></label>
                    <input id="gstm_name_fields" name="gstm_name_checkbox" <?php echo checked($gstm_title_checkbox, 'on'); ?> type="checkbox">
                </div>
                <!-- Width Selector -->
                <div class="gstm-width-select" style="flex: 1 1 100%; display: flex; align-items: center; margin-top: 0; padding-top: 15px; border-top: 1px dashed #e2e8f0; gap: 10px;">
                    <label for="gstm_title_col" style="font-weight: 500; font-size: 13px;"><?php esc_html_e('Field Width: ', 'gs-testimonial'); ?></label>
                    <select id="gstm_title_col" name="gstm_title_col" style="width: 120px; padding: 4px 8px;">
                        <option value="100" <?php selected($gstm_title_col ?? '100', '100'); ?>>100%</option>
                        <option value="50" <?php selected($gstm_title_col ?? '100', '50'); ?>>50%</option>
                        <option value="33" <?php selected($gstm_title_col ?? '100', '33'); ?>>33%</option>
                        <option value="25" <?php selected($gstm_title_col ?? '100', '25'); ?>>25%</option>
                    </select>
                </div>


            </div>
        </div>

    </div>


    
	<?php $field_html['gstm_title'] = ob_get_clean(); ?>

	<?php ob_start(); ?>
<div class="gstm_content <?php echo esc_attr($content_class); ?>">

        <div class="icons-with-title">
            <i class="fas fa-grip-vertical"></i>
            <h4 class="gstm-content"><?php echo esc_html__('Testimonial Content', 'gs-testimonial'); ?></h4>
            <i class="fas fa-chevron-down"></i>
        </div>

        <div class="content-fields-wrapper">
            <div class="content_fields">
                <div class="gstm-label">
                    <label for="gstm_content"><?php esc_html_e('Label: ', 'gs-testimonial'); ?></label>
                    <input id="gstm_content" name="gstm_content_label" value="<?php echo esc_attr($gstm_content_label ?? ''); ?>" type="text">
                </div>

                <div class="gstm-placeholder-label">
                    <label for="gstm_placeholder"><?php esc_html_e('Placeholder: ', 'gs-testimonial'); ?></label>
                    <input id="gstm_placeholder" name="gstm_content_placeholder" value="<?php echo esc_attr($gstm_content_placeholder ?? ''); ?>" type="text">
                </div>

                <div class="gstm-before">
                    <label for="gstm_before"><?php esc_html_e('Before: ', 'gs-testimonial'); ?></label>
                    <input id="gstm_before" name="gstm_content_before" value="<?php echo esc_attr($gstm_content_before ?? ''); ?>" type="text">
                </div>

                <div class="gstm-after">
                    <label for="gstm_after"><?php esc_html_e('After: ', 'gs-testimonial'); ?></label>
                    <input id="gstm_after" name="gstm_content_after" value="<?php echo esc_attr($gstm_content_after ?? ''); ?>" type="text">
                </div>

                <div class="gstm-checkbox">
                    <label for="gstm_content_checkbox"><?php esc_html_e('Required: ', 'gs-testimonial'); ?></label>
                    <input id="gstm_content_checkbox" name="gstm_content_checkbox" <?php checked($gstm_content_checkbox, 'on'); ?> type="checkbox">
                </div>
                <!-- Width Selector -->
                <div class="gstm-width-select" style="flex: 1 1 100%; display: flex; align-items: center; margin-top: 0; padding-top: 15px; border-top: 1px dashed #e2e8f0; gap: 10px;">
                    <label for="gstm_content_col" style="font-weight: 500; font-size: 13px;"><?php esc_html_e('Field Width: ', 'gs-testimonial'); ?></label>
                    <select id="gstm_content_col" name="gstm_content_col" style="width: 120px; padding: 4px 8px;">
                        <option value="100" <?php selected($gstm_content_col ?? '100', '100'); ?>>100%</option>
                        <option value="50" <?php selected($gstm_content_col ?? '100', '50'); ?>>50%</option>
                        <option value="33" <?php selected($gstm_content_col ?? '100', '33'); ?>>33%</option>
                        <option value="25" <?php selected($gstm_content_col ?? '100', '25'); ?>>25%</option>
                    </select>
                </div>


            </div>
        </div>
    </div>


    
	<?php $field_html['gstm_content'] = ob_get_clean(); ?>

	<?php ob_start(); ?>
<div class="gstm_name <?php echo esc_attr($name_class); ?>">

        <div class="icons-with-title">
            <i class="fas fa-grip-vertical"></i>
            <h4 class="gstm-reviewer-name"><?php echo esc_html__('Reviewer Name', 'gs-testimonial'); ?></h4>
            <i class="fas fa-chevron-down"></i>
        </div>

        <div class="reviewer-fields-wrapper">
            <div class="name_fields">
                <div class="gstm-label">
                    <label for="gstm_name"><?php esc_html_e('Label: ', 'gs-testimonial'); ?></label>
                    <input id="gstm_name" name="gstm_reviewer_label" value="<?php echo esc_attr($gstm_reviewer_label ?? ''); ?>" type="text">
                </div>

                <div class="gstm-placeholder-label">
                    <label for="gstm_placeholder"><?php esc_html_e('Placeholder: ', 'gs-testimonial'); ?></label>
                    <input id="gstm_placeholder" name="gstm_reviewer_placeholder" value="<?php echo esc_attr($gstm_reviewer_placeholder ?? ''); ?>" type="text">
                </div>

                <div class="gstm-before">
                    <label for="gstm_before"><?php esc_html_e('Before: ', 'gs-testimonial'); ?></label>
                    <input id="gstm_before" name="gstm_reviewer_before" value="<?php echo esc_attr($gstm_reviewer_before ?? ''); ?>" type="text">
                </div>

                <div class="gstm-after">
                    <label for="gstm_after"><?php esc_html_e('After: ', 'gs-testimonial'); ?></label>
                    <input id="gstm_after" name="gstm_reviewer_after" value="<?php echo esc_attr($gstm_reviewer_after ?? ''); ?>" type="text">
                </div>

                <div class="gstm-checkbox">
                    <label for="gstm_name_checkbox"><?php esc_html_e('Required: ', 'gs-testimonial'); ?></label>
                    <input id="gstm_name_checkbox" name="gstm_reviewer_checkbox" <?php checked($gstm_reviewer_checkbox, 'on'); ?> type="checkbox">
                </div>
                <!-- Width Selector -->
                <div class="gstm-width-select" style="flex: 1 1 100%; display: flex; align-items: center; margin-top: 0; padding-top: 15px; border-top: 1px dashed #e2e8f0; gap: 10px;">
                    <label for="gstm_name_col" style="font-weight: 500; font-size: 13px;"><?php esc_html_e('Field Width: ', 'gs-testimonial'); ?></label>
                    <select id="gstm_name_col" name="gstm_name_col" style="width: 120px; padding: 4px 8px;">
                        <option value="100" <?php selected($gstm_name_col ?? '100', '100'); ?>>100%</option>
                        <option value="50" <?php selected($gstm_name_col ?? '100', '50'); ?>>50%</option>
                        <option value="33" <?php selected($gstm_name_col ?? '100', '33'); ?>>33%</option>
                        <option value="25" <?php selected($gstm_name_col ?? '100', '25'); ?>>25%</option>
                    </select>
                </div>


            </div>
        </div>
    </div>



    
	<?php $field_html['gstm_name'] = ob_get_clean(); ?>

	<?php ob_start(); ?>
<div class="gstm_rating <?php echo esc_attr($rating_class); ?>">

        <div class="icons-with-title">
            <i class="fas fa-grip-vertical"></i>
            <h4 class="gstm-rating"><?php echo esc_html__('Rating', 'gs-testimonial'); ?></h4>
            <i class="fas fa-chevron-down"></i>
        </div>

        <div class="name-fields-wrapper">
            <div class="name_fields">
                <div class="gstm-label">
                    <label for="gstm_name"><?php esc_html_e('Label: ', 'gs-testimonial'); ?></label>
                    <input id="gstm_name" name="gstm_rating_label" value="<?php echo esc_attr($gstm_rating_label ?? ''); ?>" type="text">
                </div>

                <div class="gstm-placeholder-label">
                    <label for="gstm_placeholder"><?php esc_html_e('Placeholder: ', 'gs-testimonial'); ?></label>
                    <input id="gstm_placeholder" name="gstm_rating_placeholder" value="<?php echo esc_attr($gstm_rating_placeholder ?? ''); ?>" type="text">
                </div>

                <div class="gstm-before">
                    <label for="gstm_before"><?php esc_html_e('Before: ', 'gs-testimonial'); ?></label>
                    <input id="gstm_before" name="gstm_rating_before" value="<?php echo esc_attr($gstm_rating_before ?? ''); ?>" type="text">
                </div>

                <div class="gstm-after">
                    <label for="gstm_after"><?php esc_html_e('After: ', 'gs-testimonial'); ?></label>
                    <input id="gstm_after" name="gstm_rating_after" value="<?php echo esc_attr($gstm_rating_after ?? ''); ?>" type="text">
                </div>

                <div class="gstm-checkbox">
                    <label for="gstm_rating_checkbox"><?php esc_html_e('Required: ', 'gs-testimonial'); ?></label>
                    <input id="gstm_rating_checkbox" name="gstm_rating_checkbox" <?php checked($gstm_rating_checkbox, 'on'); ?> type="checkbox">
                </div>
                <!-- Width Selector -->
                <div class="gstm-width-select" style="flex: 1 1 100%; display: flex; align-items: center; margin-top: 0; padding-top: 15px; border-top: 1px dashed #e2e8f0; gap: 10px;">
                    <label for="gstm_rating_col" style="font-weight: 500; font-size: 13px;"><?php esc_html_e('Field Width: ', 'gs-testimonial'); ?></label>
                    <select id="gstm_rating_col" name="gstm_rating_col" style="width: 120px; padding: 4px 8px;">
                        <option value="100" <?php selected($gstm_rating_col ?? '100', '100'); ?>>100%</option>
                        <option value="50" <?php selected($gstm_rating_col ?? '100', '50'); ?>>50%</option>
                        <option value="33" <?php selected($gstm_rating_col ?? '100', '33'); ?>>33%</option>
                        <option value="25" <?php selected($gstm_rating_col ?? '100', '25'); ?>>25%</option>
                    </select>
                </div>


            </div>
        </div>
    </div>


    
	<?php $field_html['gstm_rating'] = ob_get_clean(); ?>

	<?php ob_start(); ?>
<div class="gstm_email <?php echo esc_attr($email_class); ?>">

        <div class="icons-with-title">
            <i class="fas fa-grip-vertical"></i>
            <h4 class="gstm-email"><?php echo esc_html__('Email', 'gs-testimonial'); ?></h4>
            <i class="fas fa-chevron-down"></i>
        </div>

        <div class="name-fields-wrapper">
            <div class="name_fields">
                <div class="gstm-label">
                    <label for="gstm_name"><?php esc_html_e('Label: ', 'gs-testimonial'); ?></label>
                    <input id="gstm_name" name="gstm_email_label" value="<?php echo esc_attr($gstm_email_label ?? ''); ?>" type="text">
                </div>

                <div class="gstm-placeholder-label">
                    <label for="gstm_placeholder"><?php esc_html_e('Placeholder: ', 'gs-testimonial'); ?></label>
                    <input id="gstm_placeholder" name="gstm_email_placeholder" value="<?php echo esc_attr($gstm_email_placeholder ?? ''); ?>" type="text">
                </div>

                <div class="gstm-before">
                    <label for="gstm_before"><?php esc_html_e('Before: ', 'gs-testimonial'); ?></label>
                    <input id="gstm_before" name="gstm_email_before" value="<?php echo esc_attr($gstm_email_before ?? ''); ?>" type="text">
                </div>

                <div class="gstm-after">
                    <label for="gstm_after"><?php esc_html_e('After: ', 'gs-testimonial'); ?></label>
                    <input id="gstm_after" name="gstm_email_after" value="<?php echo esc_attr($gstm_email_after ?? ''); ?>" type="text">
                </div>

                <div class="gstm-checkbox">
                    <label for="gstm_email_checkbox"><?php esc_html_e('Required: ', 'gs-testimonial'); ?></label>
                    <input id="gstm_email_checkbox" name="gstm_email_checkbox" <?php checked($gstm_email_checkbox, 'on'); ?> type="checkbox">
                </div>
                <!-- Width Selector -->
                <div class="gstm-width-select" style="flex: 1 1 100%; display: flex; align-items: center; margin-top: 0; padding-top: 15px; border-top: 1px dashed #e2e8f0; gap: 10px;">
                    <label for="gstm_email_col" style="font-weight: 500; font-size: 13px;"><?php esc_html_e('Field Width: ', 'gs-testimonial'); ?></label>
                    <select id="gstm_email_col" name="gstm_email_col" style="width: 120px; padding: 4px 8px;">
                        <option value="100" <?php selected($gstm_email_col ?? '100', '100'); ?>>100%</option>
                        <option value="50" <?php selected($gstm_email_col ?? '100', '50'); ?>>50%</option>
                        <option value="33" <?php selected($gstm_email_col ?? '100', '33'); ?>>33%</option>
                        <option value="25" <?php selected($gstm_email_col ?? '100', '25'); ?>>25%</option>
                    </select>
                </div>


            </div>
        </div>
    </div>


    
	<?php $field_html['gstm_email'] = ob_get_clean(); ?>

	<?php ob_start(); ?>
<div class="gstm_address <?php echo esc_attr($address_class); ?>">

        <div class="icons-with-title">
            <i class="fas fa-grip-vertical"></i>
            <h4 class="gstm-content"><?php echo esc_html__('Address', 'gs-testimonial'); ?></h4>
            <i class="fas fa-chevron-down"></i>
        </div>

        <div class="name-fields-wrapper">
            <div class="name_fields">
                <div class="gstm-label">
                    <label for="gstm_name"><?php esc_html_e('Label: ', 'gs-testimonial'); ?></label>
                    <input id="gstm_name" name="gstm_address_label" value="<?php echo esc_attr($gstm_address_label ?? ''); ?>" type="text">
                </div>

                <div class="gstm-placeholder-label">
                    <label for="gstm_placeholder"><?php esc_html_e('Placeholder: ', 'gs-testimonial'); ?></label>
                    <input id="gstm_placeholder" name="gstm_address_placeholder" value="<?php echo esc_attr($gstm_address_placeholder ?? ''); ?>" type="text">
                </div>

                <div class="gstm-before">
                    <label for="gstm_before"><?php esc_html_e('Before: ', 'gs-testimonial'); ?></label>
                    <input id="gstm_before" name="gstm_address_before" value="<?php echo esc_attr($gstm_address_before ?? ''); ?>" type="text">
                </div>

                <div class="gstm-after">
                    <label for="gstm_after"><?php esc_html_e('After: ', 'gs-testimonial'); ?></label>
                    <input id="gstm_after" name="gstm_address_after" value="<?php echo esc_attr($gstm_address_after ?? ''); ?>" type="text">
                </div>

                <div class="gstm-checkbox">
                    <label for="gstm_address_checkbox"><?php esc_html_e('Required: ', 'gs-testimonial'); ?></label>
                    <input id="gstm_address_checkbox" name="gstm_address_checkbox" <?php checked($gstm_address_checkbox, 'on'); ?> type="checkbox">
                </div>
                <!-- Width Selector -->
                <div class="gstm-width-select" style="flex: 1 1 100%; display: flex; align-items: center; margin-top: 0; padding-top: 15px; border-top: 1px dashed #e2e8f0; gap: 10px;">
                    <label for="gstm_address_col" style="font-weight: 500; font-size: 13px;"><?php esc_html_e('Field Width: ', 'gs-testimonial'); ?></label>
                    <select id="gstm_address_col" name="gstm_address_col" style="width: 120px; padding: 4px 8px;">
                        <option value="100" <?php selected($gstm_address_col ?? '100', '100'); ?>>100%</option>
                        <option value="50" <?php selected($gstm_address_col ?? '100', '50'); ?>>50%</option>
                        <option value="33" <?php selected($gstm_address_col ?? '100', '33'); ?>>33%</option>
                        <option value="25" <?php selected($gstm_address_col ?? '100', '25'); ?>>25%</option>
                    </select>
                </div>


            </div>
        </div>
    </div>


    
	<?php $field_html['gstm_address'] = ob_get_clean(); ?>

	<?php ob_start(); ?>
<div class="gstm_phone <?php echo esc_attr($phone_class); ?>">

        <div class="icons-with-title">
            <i class="fas fa-grip-vertical"></i>
            <h4 class="gstm-content"><?php echo esc_html__('Phone/ Mobile', 'gs-testimonial'); ?></h4>
            <i class="fas fa-chevron-down"></i>
        </div>

        <div class="name-fields-wrapper">
            <div class="name_fields">
                <div class="gstm-label">
                    <label for="gstm_name"><?php esc_html_e('Label: ', 'gs-testimonial'); ?></label>
                    <input id="gstm_name" name="gstm_phone_label" value="<?php echo esc_attr($gstm_phone_label ?? ''); ?>" type="text">
                </div>

                <div class="gstm-placeholder-label">
                    <label for="gstm_placeholder"><?php esc_html_e('Placeholder: ', 'gs-testimonial'); ?></label>
                    <input id="gstm_placeholder" name="gstm_phone_placeholder" value="<?php echo esc_attr($gstm_phone_placeholder ?? ''); ?>" type="text">
                </div>

                <div class="gstm-before">
                    <label for="gstm_before"><?php esc_html_e('Before: ', 'gs-testimonial'); ?></label>
                    <input id="gstm_before" name="gstm_phone_before" value="<?php echo esc_attr($gstm_phone_before ?? ''); ?>" type="text">
                </div>

                <div class="gstm-after">
                    <label for="gstm_after"><?php esc_html_e('After: ', 'gs-testimonial'); ?></label>
                    <input id="gstm_after" name="gstm_phone_after" value="<?php echo esc_attr($gstm_phone_after ?? ''); ?>" type="text">
                </div>

                <div class="gstm-checkbox">
                    <label for="gstm_phone_checkbox"><?php esc_html_e('Required: ', 'gs-testimonial'); ?></label>
                    <input id="gstm_phone_checkbox" name="gstm_phone_checkbox" <?php checked($gstm_phone_checkbox, 'on'); ?> type="checkbox">
                </div>
                <!-- Width Selector -->
                <div class="gstm-width-select" style="flex: 1 1 100%; display: flex; align-items: center; margin-top: 0; padding-top: 15px; border-top: 1px dashed #e2e8f0; gap: 10px;">
                    <label for="gstm_phone_col" style="font-weight: 500; font-size: 13px;"><?php esc_html_e('Field Width: ', 'gs-testimonial'); ?></label>
                    <select id="gstm_phone_col" name="gstm_phone_col" style="width: 120px; padding: 4px 8px;">
                        <option value="100" <?php selected($gstm_phone_col ?? '100', '100'); ?>>100%</option>
                        <option value="50" <?php selected($gstm_phone_col ?? '100', '50'); ?>>50%</option>
                        <option value="33" <?php selected($gstm_phone_col ?? '100', '33'); ?>>33%</option>
                        <option value="25" <?php selected($gstm_phone_col ?? '100', '25'); ?>>25%</option>
                    </select>
                </div>


            </div>
        </div>
    </div>


    
	<?php $field_html['gstm_phone'] = ob_get_clean(); ?>

	<?php ob_start(); ?>
<div class="gstm_designation <?php echo esc_attr($designation_class); ?>">

        <div class="icons-with-title">
            <i class="fas fa-grip-vertical"></i>
            <h4 class="gstm-content"><?php echo esc_html__('Designation', 'gs-testimonial'); ?></h4>
            <i class="fas fa-chevron-down"></i>
        </div>

        <div class="name-fields-wrapper">
            <div class="name_fields">
                <div class="gstm-label">
                    <label for="gstm_name"><?php esc_html_e('Label: ', 'gs-testimonial'); ?></label>
                    <input id="gstm_name" name="gstm_designation_label" value="<?php echo esc_attr($gstm_designation_label ?? ''); ?>" type="text">
                </div>

                <div class="gstm-placeholder-label">
                    <label for="gstm_placeholder"><?php esc_html_e('Placeholder: ', 'gs-testimonial'); ?></label>
                    <input id="gstm_placeholder" name="gstm_designation_placeholder" value="<?php echo esc_attr($gstm_designation_placeholder ?? ''); ?>" type="text">
                </div>

                <div class="gstm-before">
                    <label for="gstm_before"><?php esc_html_e('Before: ', 'gs-testimonial'); ?></label>
                    <input id="gstm_before" name="gstm_designation_before" value="<?php echo esc_attr($gstm_designation_before ?? ''); ?>" type="text">
                </div>

                <div class="gstm-after">
                    <label for="gstm_after"><?php esc_html_e('After: ', 'gs-testimonial'); ?></label>
                    <input id="gstm_after" name="gstm_designation_after" value="<?php echo esc_attr($gstm_designation_after ?? ''); ?>" type="text">
                </div>

                <div class="gstm-checkbox">
                    <label for="gstm_designation_checkbox"><?php esc_html_e('Required: ', 'gs-testimonial'); ?></label>
                    <input id="gstm_designation_checkbox" name="gstm_designation_checkbox" <?php checked($gstm_designation_checkbox, 'on'); ?> type="checkbox">
                </div>
                <!-- Width Selector -->
                <div class="gstm-width-select" style="flex: 1 1 100%; display: flex; align-items: center; margin-top: 0; padding-top: 15px; border-top: 1px dashed #e2e8f0; gap: 10px;">
                    <label for="gstm_designation_col" style="font-weight: 500; font-size: 13px;"><?php esc_html_e('Field Width: ', 'gs-testimonial'); ?></label>
                    <select id="gstm_designation_col" name="gstm_designation_col" style="width: 120px; padding: 4px 8px;">
                        <option value="100" <?php selected($gstm_designation_col ?? '100', '100'); ?>>100%</option>
                        <option value="50" <?php selected($gstm_designation_col ?? '100', '50'); ?>>50%</option>
                        <option value="33" <?php selected($gstm_designation_col ?? '100', '33'); ?>>33%</option>
                        <option value="25" <?php selected($gstm_designation_col ?? '100', '25'); ?>>25%</option>
                    </select>
                </div>


            </div>
        </div>
    </div>


    
	<?php $field_html['gstm_designation'] = ob_get_clean(); ?>

	<?php ob_start(); ?>
<div class="gstm_company_name <?php echo esc_attr($company_name_class); ?>">

        <div class="icons-with-title">
            <i class="fas fa-grip-vertical"></i>
            <h4 class="gstm-content"><?php echo esc_html__('Company Name', 'gs-testimonial'); ?></h4>
            <i class="fas fa-chevron-down"></i>
        </div>

        <div class="name-fields-wrapper">
            <div class="name_fields">
                <div class="gstm-label">
                    <label for="gstm_name"><?php esc_html_e('Label: ', 'gs-testimonial'); ?></label>
                    <input id="gstm_name" name="gstm_company_label" value="<?php echo esc_attr($gstm_company_label ?? ''); ?>" type="text">
                </div>

                <div class="gstm-placeholder-label">
                    <label for="gstm_placeholder"><?php esc_html_e('Placeholder: ', 'gs-testimonial'); ?></label>
                    <input id="gstm_placeholder" name="gstm_company_placeholder" value="<?php echo esc_attr($gstm_company_placeholder ?? ''); ?>" type="text">
                </div>

                <div class="gstm-before">
                    <label for="gstm_before"><?php esc_html_e('Before: ', 'gs-testimonial'); ?></label>
                    <input id="gstm_before" name="gstm_company_before" value="<?php echo esc_attr($gstm_company_before ?? ''); ?>" type="text">
                </div>

                <div class="gstm-after">
                    <label for="gstm_after"><?php esc_html_e('After: ', 'gs-testimonial'); ?></label>
                    <input id="gstm_after" name="gstm_company_after" value="<?php echo esc_attr($gstm_company_after ?? ''); ?>" type="text">
                </div>

                <div class="gstm-checkbox">
                    <label for="gstm_company_checkbox"><?php esc_html_e('Required: ', 'gs-testimonial'); ?></label>
                    <input id="gstm_company_checkbox" name="gstm_company_checkbox" <?php checked($gstm_company_checkbox, 'on'); ?> type="checkbox">
                </div>
                <!-- Width Selector -->
                <div class="gstm-width-select" style="flex: 1 1 100%; display: flex; align-items: center; margin-top: 0; padding-top: 15px; border-top: 1px dashed #e2e8f0; gap: 10px;">
                    <label for="gstm_company_name_col" style="font-weight: 500; font-size: 13px;"><?php esc_html_e('Field Width: ', 'gs-testimonial'); ?></label>
                    <select id="gstm_company_name_col" name="gstm_company_name_col" style="width: 120px; padding: 4px 8px;">
                        <option value="100" <?php selected($gstm_company_name_col ?? '100', '100'); ?>>100%</option>
                        <option value="50" <?php selected($gstm_company_name_col ?? '100', '50'); ?>>50%</option>
                        <option value="33" <?php selected($gstm_company_name_col ?? '100', '33'); ?>>33%</option>
                        <option value="25" <?php selected($gstm_company_name_col ?? '100', '25'); ?>>25%</option>
                    </select>
                </div>


            </div>
        </div>
    </div>


    
	<?php $field_html['gstm_company_name'] = ob_get_clean(); ?>

	<?php ob_start(); ?>
<div class="gstm_company_logo <?php echo esc_attr($company_logo_class); ?>">

        <div class="icons-with-title">
            <i class="fas fa-grip-vertical"></i>
            <h4 class="gstm-content"><?php echo esc_html__('Company Logo', 'gs-testimonial'); ?></h4>
            <i class="fas fa-chevron-down"></i>
        </div>

        <div class="name-fields-wrapper">
            <div class="name_fields">
                <div class="gstm-label">
                    <label for="gstm_name"><?php esc_html_e('Label: ', 'gs-testimonial'); ?></label>
                    <input id="gstm_name" name="gstm_company_logo_label" value="<?php echo esc_attr($gstm_company_logo_label ?? ''); ?>" type="text">
                </div>

                <div class="gstm-placeholder-label">
                    <label for="gstm_placeholder"><?php esc_html_e('Placeholder: ', 'gs-testimonial'); ?></label>
                    <input id="gstm_placeholder" name="gstm_company_logo_placeholder" value="<?php echo esc_attr($gstm_company_logo_placeholder ?? ''); ?>" type="text">
                </div>

                <div class="gstm-before">
                    <label for="gstm_before"><?php esc_html_e('Before: ', 'gs-testimonial'); ?></label>
                    <input id="gstm_before" name="gstm_company_logo_before" value="<?php echo esc_attr($gstm_company_logo_before ?? ''); ?>" type="text">
                </div>

                <div class="gstm-after">
                    <label for="gstm_after"><?php esc_html_e('After: ', 'gs-testimonial'); ?></label>
                    <input id="gstm_after" name="gstm_company_logo_after" value="<?php echo esc_attr($gstm_company_logo_after ?? ''); ?>" type="text">
                </div>

                <div class="gstm-checkbox">
                    <label for="gstm_company_logo_checkbox"><?php esc_html_e('Required: ', 'gs-testimonial'); ?></label>
                    <input id="gstm_company_logo_checkbox" name="gstm_company_logo_checkbox" <?php checked($gstm_company_logo_checkbox, 'on'); ?> type="checkbox">
                </div>
                <!-- Width Selector -->
                <div class="gstm-width-select" style="flex: 1 1 100%; display: flex; align-items: center; margin-top: 0; padding-top: 15px; border-top: 1px dashed #e2e8f0; gap: 10px;">
                    <label for="gstm_company_logo_col" style="font-weight: 500; font-size: 13px;"><?php esc_html_e('Field Width: ', 'gs-testimonial'); ?></label>
                    <select id="gstm_company_logo_col" name="gstm_company_logo_col" style="width: 120px; padding: 4px 8px;">
                        <option value="100" <?php selected($gstm_company_logo_col ?? '100', '100'); ?>>100%</option>
                        <option value="50" <?php selected($gstm_company_logo_col ?? '100', '50'); ?>>50%</option>
                        <option value="33" <?php selected($gstm_company_logo_col ?? '100', '33'); ?>>33%</option>
                        <option value="25" <?php selected($gstm_company_logo_col ?? '100', '25'); ?>>25%</option>
                    </select>
                </div>


            </div>
        </div>
    </div>


    
	<?php $field_html['gstm_company_logo'] = ob_get_clean(); ?>

	<?php ob_start(); ?>
<div class="gstm_company_url <?php echo esc_attr($company_url_class); ?>">

        <div class="icons-with-title">
            <i class="fas fa-grip-vertical"></i>
            <h4 class="gstm-content"><?php echo esc_html__('Website URL', 'gs-testimonial'); ?></h4>
            <i class="fas fa-chevron-down"></i>
        </div>

        <div class="name-fields-wrapper">
            <div class="name_fields">
                <div class="gstm-label">
                    <label for="gstm_name"><?php esc_html_e('Label: ', 'gs-testimonial'); ?></label>
                    <input id="gstm_name" name="gstm_company_url_label" value="<?php echo esc_attr($gstm_company_url_label ?? ''); ?>" type="text">
                </div>

                <div class="gstm-placeholder-label">
                    <label for="gstm_placeholder"><?php esc_html_e('Placeholder: ', 'gs-testimonial'); ?></label>
                    <input id="gstm_placeholder" name="gstm_company_url_placeholder" value="<?php echo esc_attr($gstm_company_url_placeholder ?? ''); ?>" type="text">
                </div>

                <div class="gstm-before">
                    <label for="gstm_before"><?php esc_html_e('Before: ', 'gs-testimonial'); ?></label>
                    <input id="gstm_before" name="gstm_company_url_before" value="<?php echo esc_attr($gstm_company_url_before ?? ''); ?>" type="text">
                </div>

                <div class="gstm-after">
                    <label for="gstm_after"><?php esc_html_e('After: ', 'gs-testimonial'); ?></label>
                    <input id="gstm_after" name="gstm_company_url_after" value="<?php echo esc_attr($gstm_company_url_after ?? ''); ?>" type="text">
                </div>

                <div class="gstm-checkbox">
                    <label for="gstm_company_url_checkbox"><?php esc_html_e('Required: ', 'gs-testimonial'); ?></label>
                    <input id="gstm_company_url_checkbox" name="gstm_company_url_checkbox" <?php checked($gstm_company_url_checkbox, 'on'); ?> type="checkbox">
                </div>
                <!-- Width Selector -->
                <div class="gstm-width-select" style="flex: 1 1 100%; display: flex; align-items: center; margin-top: 0; padding-top: 15px; border-top: 1px dashed #e2e8f0; gap: 10px;">
                    <label for="gstm_company_url_col" style="font-weight: 500; font-size: 13px;"><?php esc_html_e('Field Width: ', 'gs-testimonial'); ?></label>
                    <select id="gstm_company_url_col" name="gstm_company_url_col" style="width: 120px; padding: 4px 8px;">
                        <option value="100" <?php selected($gstm_company_url_col ?? '100', '100'); ?>>100%</option>
                        <option value="50" <?php selected($gstm_company_url_col ?? '100', '50'); ?>>50%</option>
                        <option value="33" <?php selected($gstm_company_url_col ?? '100', '33'); ?>>33%</option>
                        <option value="25" <?php selected($gstm_company_url_col ?? '100', '25'); ?>>25%</option>
                    </select>
                </div>


            </div>
        </div>
    </div>


    
	<?php $field_html['gstm_company_url'] = ob_get_clean(); ?>

	<?php ob_start(); ?>
<div class="gstm_video_url <?php echo esc_attr($video_url_class); ?>">

        <div class="icons-with-title">
            <i class="fas fa-grip-vertical"></i>
            <h4 class="gstm-content"><?php echo esc_html__('Video URL', 'gs-testimonial'); ?></h4>
            <i class="fas fa-chevron-down"></i>
        </div>

        

<div class="gstm_video_wrapper">

            <div class="gstm_tabs">
                <div class="gstm_tab">
                    <input type="radio" id="record_video" name="record_video" class="tab-input" <?php checked($record_video, 'video_record'); ?> value="video_record">
                    <label class="tab-area" for="record_video"><b><?php esc_html_e('Record Video', 'gs-testimonial'); ?></b></label>
                </div>

                <div class="gstm_tab">
                    <input type="radio" name="record_video" id="video_by_url" class="tab-input" <?php checked($record_video, 'video_by_url'); ?> value="video_by_url">
                    <label class="tab-area" for="video_by_url"><b><?php esc_html_e('Video By URL', 'gs-testimonial'); ?></b></label>
                </div>
            </div>

            <div class="video_tabs">
                <div class="gstm_type_one">
                    <div class="gstm-video-review">
                        <label for="gstm_name"><?php esc_html_e('Label: ', 'gs-testimonial'); ?></label>
                        <input id="gstm_name" name="gstm_video_review" value="<?php echo esc_attr($gstm_video_review ?? ''); ?>" type="text">
                    </div>
                    <div class="gstm-video-button">
                        <label for="gstm_name"><?php esc_html_e('Record Button Text: ', 'gs-testimonial'); ?></label>
                        <input id="gstm_name" name="gstm_button_review" value="<?php echo esc_attr($gstm_button_review ?? ''); ?>" type="text">
                    </div>
                    <div class="gstm-video-duration">
                        <label for="gstm_name"><?php esc_html_e('Maximum Recording Time: ', 'gs-testimonial'); ?></label>
                        <input id="gstm_name" name="gstm_max_record_time" value="<?php echo esc_attr($gstm_max_record_time ?? ''); ?>" type="number">
                    </div>
                    <div class="gstm-checkbox">
                        <label for="gstm_checkbox"><?php esc_html_e('Required: ', 'gs-testimonial'); ?></label>
                        <input id="gstm_checkbox" name="gstm_video_record_time" <?php checked($gstm_video_record_time, 'on'); ?> type="checkbox">
                    </div>
                </div>

                <div class="gstm_type_two">
                    <div class="name_fields">
                        <div class="gstm-label">
                            <label for="gstm_name"><?php esc_html_e('Label: ', 'gs-testimonial'); ?></label>
                            <input id="gstm_name" name="gstm_video_url_label" value="<?php echo esc_attr($gstm_video_url_label ?? ''); ?>" type="text">
                        </div>

                        <div class="gstm-placeholder-label">
                            <label for="gstm_placeholder"><?php esc_html_e('Placeholder: ', 'gs-testimonial'); ?></label>
                            <input id="gstm_placeholder" name="gstm_video_url_placeholder" value="<?php echo esc_attr($gstm_video_url_placeholder ?? ''); ?>" type="text">
                        </div>

                        <div class="gstm-before">
                            <label for="gstm_before"><?php esc_html_e('Before: ', 'gs-testimonial'); ?></label>
                            <input id="gstm_before" name="gstm_video_url_before" value="<?php echo esc_attr($gstm_video_url_before ?? ''); ?>" type="text">
                        </div>

                        <div class="gstm-after">
                            <label for="gstm_after"><?php esc_html_e('After: ', 'gs-testimonial'); ?></label>
                            <input id="gstm_after" name="gstm_video_url_after" value="<?php echo esc_attr($gstm_video_url_after ?? ''); ?>" type="text">
                        </div>

                        <div class="gstm-checkbox">
                            <label for="gstm_video_url_checkbox"><?php esc_html_e('Required: ', 'gs-testimonial'); ?></label>
                            <input id="gstm_video_url_checkbox" name="gstm_video_url_checkbox" <?php checked($gstm_video_url_checkbox, 'on'); ?> type="checkbox">
                        </div>
                <!-- Width Selector -->
                <div class="gstm-width-select" style="flex: 1 1 100%; display: flex; align-items: center; margin-top: 0; padding-top: 15px; border-top: 1px dashed #e2e8f0; gap: 10px;">
                    <label for="gstm_video_url_col" style="font-weight: 500; font-size: 13px;"><?php esc_html_e('Field Width: ', 'gs-testimonial'); ?></label>
                    <select id="gstm_video_url_col" name="gstm_video_url_col" style="width: 120px; padding: 4px 8px;">
                        <option value="100" <?php selected($gstm_video_url_col ?? '100', '100'); ?>>100%</option>
                        <option value="50" <?php selected($gstm_video_url_col ?? '100', '50'); ?>>50%</option>
                        <option value="33" <?php selected($gstm_video_url_col ?? '100', '33'); ?>>33%</option>
                        <option value="25" <?php selected($gstm_video_url_col ?? '100', '25'); ?>>25%</option>
                    </select>
                </div>


                    </div>
                </div>
            </div>

        </div>

    </div>


    
	<?php $field_html['gstm_video_url'] = ob_get_clean(); ?>
	<?php ob_start(); ?>

<div class="gstm_social_profiles <?php echo esc_attr( $social_profiles_class); ?>">

        <div class="icons-with-title">
            <i class="fas fa-grip-vertical"></i>
            <h4 class="gstm-content"><?php echo esc_html__('Social Profiles', 'gs-testimonial'); ?></h4>
            <i class="fas fa-chevron-down"></i>
        </div>

        <div class="name-fields-wrapper">
            <div class="name_fields">
                <div class="gstm-label">
                    <label for="gstm_name"><?php esc_html_e('Label: ', 'gs-testimonial'); ?></label>
                    <input id="gstm_name" name="gstm_social_lebel" value="<?php echo esc_attr($gstm_social_lebel ?? ''); ?>" type="text">
                </div>

                <div class="gstm-placeholder-label">
                    <label for="gstm_placeholder"><?php esc_html_e('Placeholder: ', 'gs-testimonial'); ?></label>
                    <input id="gstm_placeholder" name="gstm_social_placeholder" value="<?php echo esc_attr($gstm_social_placeholder ?? ''); ?>" type="text">
                </div>

                <div class="gstm-before">
                    <label for="gstm_before"><?php esc_html_e('Before: ', 'gs-testimonial'); ?></label>
                    <input id="gstm_before" name="gstm_social_before" value="<?php echo esc_attr($gstm_social_before ?? ''); ?>" type="text">
                </div>

                <div class="gstm-after">
                    <label for="gstm_after"><?php esc_html_e('After: ', 'gs-testimonial'); ?></label>
                    <input id="gstm_after" name="gstm_social_after" value="<?php echo esc_attr($gstm_social_after ?? ''); ?>" type="text">
                </div>

                <div class="gstm-checkbox">
                    <label for="gstm_social_checkbox"><?php esc_html_e('Required: ', 'gs-testimonial'); ?></label>
                    <input id="gstm_social_checkbox" name="gstm_social_checkbox" <?php checked($gstm_social_checkbox, 'on'); ?> type="checkbox">
                </div>
                <!-- Width Selector -->
                <div class="gstm-width-select" style="flex: 1 1 100%; display: flex; align-items: center; margin-top: 0; padding-top: 15px; border-top: 1px dashed #e2e8f0; gap: 10px;">
                    <label for="gstm_social_profiles_col" style="font-weight: 500; font-size: 13px;"><?php esc_html_e('Field Width: ', 'gs-testimonial'); ?></label>
                    <select id="gstm_social_profiles_col" name="gstm_social_profiles_col" style="width: 120px; padding: 4px 8px;">
                        <option value="100" <?php selected($gstm_social_profiles_col ?? '100', '100'); ?>>100%</option>
                        <option value="50" <?php selected($gstm_social_profiles_col ?? '100', '50'); ?>>50%</option>
                        <option value="33" <?php selected($gstm_social_profiles_col ?? '100', '33'); ?>>33%</option>
                        <option value="25" <?php selected($gstm_social_profiles_col ?? '100', '25'); ?>>25%</option>
                    </select>
                </div>


            </div>
        </div>
    </div>


    
	<?php $field_html['gstm_social_profiles'] = ob_get_clean(); ?>

	<?php ob_start(); ?>
<div class="gstm_categories gstm_categories_list <?php echo esc_attr($categories_list_class); ?>">

        <div class="icons-with-title">
            <i class="fas fa-grip-vertical"></i>
            <h4 class="gstm-content"><?php echo esc_html__('Categories', 'gs-testimonial'); ?></h4>
            <i class="fas fa-chevron-down"></i>
        </div>

        <div class="name-fields-wrapper">
            <div class="name_fields">
                <div class="gstm-label">
                    <label for="gstm_name"><?php esc_html_e('Label: ', 'gs-testimonial'); ?></label>
                    <input id="gstm_name" name="gstm_category_lebel" value="<?php echo esc_attr($gstm_category_lebel ?? ''); ?>" type="text">
                </div>

                <div class="gstm-placeholder-label">
                    <label for="gstm_placeholder"><?php esc_html_e('Placeholder: ', 'gs-testimonial'); ?></label>
                    <input id="gstm_placeholder" name="gstm_category_placeholder" value="<?php echo esc_attr($gstm_category_placeholder ?? ''); ?>" type="text">
                </div>

                <div class="gstm-before">
                    <label for="gstm_before"><?php esc_html_e('Before: ', 'gs-testimonial'); ?></label>
                    <input id="gstm_before" name="gstm_category_before" value="<?php echo esc_attr($gstm_category_before ?? ''); ?>" type="text">
                </div>

                <div class="gstm-after">
                    <label for="gstm_after"><?php esc_html_e('After: ', 'gs-testimonial'); ?></label>
                    <input id="gstm_after" name="gstm_category_after" value="<?php echo esc_attr($gstm_category_after ?? ''); ?>" type="text">
                </div>

                <div class="gstm-checkbox">
                    <label for="gstm_category_checkbox"><?php esc_html_e('Required: ', 'gs-testimonial'); ?></label>
                    <input id="gstm_category_checkbox" name="gstm_category_checkbox" <?php checked($gstm_category_checkbox, 'on'); ?> type="checkbox">
                </div>
                <!-- Width Selector -->
                <div class="gstm-width-select" style="flex: 1 1 100%; display: flex; align-items: center; margin-top: 0; padding-top: 15px; border-top: 1px dashed #e2e8f0; gap: 10px;">
                    <label for="gstm_categories_col" style="font-weight: 500; font-size: 13px;"><?php esc_html_e('Field Width: ', 'gs-testimonial'); ?></label>
                    <select id="gstm_categories_col" name="gstm_categories_col" style="width: 120px; padding: 4px 8px;">
                        <option value="100" <?php selected($gstm_categories_col ?? '100', '100'); ?>>100%</option>
                        <option value="50" <?php selected($gstm_categories_col ?? '100', '50'); ?>>50%</option>
                        <option value="33" <?php selected($gstm_categories_col ?? '100', '33'); ?>>33%</option>
                        <option value="25" <?php selected($gstm_categories_col ?? '100', '25'); ?>>25%</option>
                    </select>
                </div>


            </div>
        </div>
    </div>


    
	<?php $field_html['gstm_categories'] = ob_get_clean(); ?>

	<?php ob_start(); ?>
<div class="gstm_image <?php echo esc_attr($image_class); ?>">

        <div class="icons-with-title">
            <i class="fas fa-grip-vertical"></i>
            <h4 class="gstm-content"><?php echo esc_html__('Reviewer Image', 'gs-testimonial'); ?></h4>
            <i class="fas fa-chevron-down"></i>
        </div>

        <div class="name-fields-wrapper">
            <div class="name_fields">
                <div class="gstm-label">
                    <label for="gstm_name"><?php esc_html_e('Label: ', 'gs-testimonial'); ?></label>
                    <input id="gstm_name" name="gstm_reviewer_img_lebel" value="<?php echo esc_attr($gstm_reviewer_img_lebel ?? ''); ?>" type="text">
                </div>

                <div class="gstm-placeholder-label">
                    <label for="gstm_placeholder"><?php esc_html_e('Placeholder: ', 'gs-testimonial'); ?></label>
                    <input id="gstm_placeholder" name="gstm_reviewer_img_placeholder" value="<?php echo esc_attr($gstm_reviewer_img_placeholder ?? ''); ?>" type="text">
                </div>

                <div class="gstm-before">
                    <label for="gstm_before"><?php esc_html_e('Before: ', 'gs-testimonial'); ?></label>
                    <input id="gstm_before" name="gstm_reviewer_img_before" value="<?php echo esc_attr($gstm_reviewer_img_before ?? ''); ?>" type="text">
                </div>

                <div class="gstm-after">
                    <label for="gstm_after"><?php esc_html_e('After: ', 'gs-testimonial'); ?></label>
                    <input id="gstm_after" name="gstm_reviewer_img_after" value="<?php echo esc_attr($gstm_reviewer_img_after ?? ''); ?>" type="text">
                </div>

                <div class="gstm-checkbox">
                    <label for="gstm_reviewer_img_checkbox"><?php esc_html_e('Required: ', 'gs-testimonial'); ?></label>
                    <input id="gstm_reviewer_img_checkbox" name="gstm_reviewer_img_checkbox" <?php checked($gstm_reviewer_img_checkbox, 'on'); ?> type="checkbox">
                </div>
                <!-- Width Selector -->
                <div class="gstm-width-select" style="flex: 1 1 100%; display: flex; align-items: center; margin-top: 0; padding-top: 15px; border-top: 1px dashed #e2e8f0; gap: 10px;">
                    <label for="gstm_image_col" style="font-weight: 500; font-size: 13px;"><?php esc_html_e('Field Width: ', 'gs-testimonial'); ?></label>
                    <select id="gstm_image_col" name="gstm_image_col" style="width: 120px; padding: 4px 8px;">
                        <option value="100" <?php selected($gstm_image_col ?? '100', '100'); ?>>100%</option>
                        <option value="50" <?php selected($gstm_image_col ?? '100', '50'); ?>>50%</option>
                        <option value="33" <?php selected($gstm_image_col ?? '100', '33'); ?>>33%</option>
                        <option value="25" <?php selected($gstm_image_col ?? '100', '25'); ?>>25%</option>
                    </select>
                </div>


            </div>
        </div>
    </div>
	<?php $field_html['gstm_image'] = ob_get_clean(); ?>


    <?php
    $default_order = ["gstm_title", "gstm_content", "gstm_name", "gstm_rating", "gstm_email", "gstm_address", "gstm_phone", "gstm_designation", "gstm_company_name", "gstm_company_logo", "gstm_company_url", "gstm_video_url", "gstm_social_profiles", "gstm_categories", "gstm_image"];

    $field_order_csv = $gstm_field_order ?? "";
    $field_order = !empty($field_order_csv) ? explode(",", $field_order_csv) : $default_order;

    foreach ($default_order as $def_field) {
        if (!in_array($def_field, $field_order)) {
            $field_order[] = $def_field;
        }
    }

    foreach ($field_order as $field) {
        if (isset($field_html[$field])) {
            echo $field_html[$field];
        }
    }
    ?>
</div>