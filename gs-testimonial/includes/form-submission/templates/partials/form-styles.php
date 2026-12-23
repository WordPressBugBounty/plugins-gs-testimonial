<?php

namespace GSTMFORM; 

defined( 'ABSPATH' ) || exit;

use GSTM\Builder;

$shortcode_builder = new Builder();
$fonts = $shortcode_builder->get_fonts_list(); 

?>

<div class="form-styles" data-tab="form-styles">

    <div class="gstm-panel-heading gstm-tab-hero gstm-appearance-overview">
        <div>
            <span class="gstm-panel-kicker"><?php esc_html_e( 'Appearance', 'gs-testimonial' ); ?></span>
            <h3><?php esc_html_e( 'Design the look and feel of your form', 'gs-testimonial' ); ?></h3>
            <p><?php esc_html_e( 'Control layout, typography, fields, buttons, borders, shadows, and spacing from one polished visual panel.', 'gs-testimonial' ); ?></p>
        </div>
        <span class="gstm-tab-hero-icon dashicons dashicons-admin-customizer"></span>
    </div>

    <?php gstm_free_lock_start( __( 'Themes, colors, fonts, borders and spacing are part of Pro. The free form uses the default look.', 'gs-testimonial' ) ); ?>

    <!-- =========================================================
         SECTION: Layout & Dimensions
    ========================================================== -->
    <div class="gstm-style-section gstm-section-layout">
        <div class="gstm-style-section-header">
            <span class="dashicons dashicons-layout"></span>
            <label><?php esc_html_e('Layout & Dimensions', 'gs-testimonial'); ?></label>
        </div>

        <!-- Form Width (number + unit tabs) -->
        <div class="gstm-style-row gstm-row-form-width">
            <div class="gstm-field-label">
                <?php esc_html_e('Form Width: ', 'gs-testimonial'); ?>
            </div>
            <div class="gstm-field-control">
                <div class="gstm-width gstm-width-with-unit">
                    <input type="number" name="gstm_width" id="gstm_width" value="<?php echo esc_attr($gstm_width); ?>">
                    <div class="gstm-unit-tabs">
                        <label class="gstm-unit-tab">
                            <input type="radio" name="gstm_width_unit" value="px" <?php checked($gstm_width_unit, 'px'); ?>>
                            <span>px</span>
                        </label>
                        <label class="gstm-unit-tab">
                            <input type="radio" name="gstm_width_unit" value="%" <?php checked($gstm_width_unit, '%'); ?>>
                            <span>%</span>
                        </label>
                    </div>
                </div>
            </div>
        </div>

        <!-- Select Theme (dropdown) -->
        <div class="gstm-style-row gstm-row-form-look">
            <div class="gstm-field-label">
                <?php esc_html_e('Form Look: ', 'gs-testimonial'); ?>
            </div>
            <div class="gstm-field-control">
                <select name="gstm_form_look" id="gstm_form_look">
                    <option value="modern" <?php selected( gstm_is_modern_form_look( $gstm_form_look ?? '' ) ); ?>><?php esc_html_e('Modern', 'gs-testimonial'); ?></option>
                    <option value="classic" <?php selected( $gstm_form_look ?? '', 'classic' ); ?>><?php esc_html_e('Classic', 'gs-testimonial'); ?></option>
                </select>
                <p class="description"><?php esc_html_e('Modern is the refreshed design. Choose Classic to keep the original look of the theme.', 'gs-testimonial'); ?></p>
            </div>
        </div>

        <div class="gstm-style-row gstm-row-form-theme">
            <div class="gstm-field-label">
                <?php echo esc_html__('Select Theme: ', 'gs-testimonial'); ?>
            </div>
            <div class="gstm-field-control">
                <div class="gstm-form-theme">
                    <select name="gstm_form_theme" id="gstm_form_theme">
                        <?php echo gstm_get_form_themes($gstm_form_theme); ?>
                    </select>

                    <?php
                    $gstm_theme_cards = [
                        'theme-default' => [
                            'title' => esc_html__( 'Default', 'gs-testimonial' ),
                            'desc'  => esc_html__( 'Clean single column', 'gs-testimonial' ),
                            'icon'  => 'dashicons-layout',
                        ],
                        'theme-1' => [
                            'title' => esc_html__( 'Theme 1', 'gs-testimonial' ),
                            'desc'  => esc_html__( 'Modern profile card', 'gs-testimonial' ),
                            'icon'  => 'dashicons-id',
                        ],
                        'theme-2' => [
                            'title' => esc_html__( 'Theme 2', 'gs-testimonial' ),
                            'desc'  => esc_html__( 'Split review layout', 'gs-testimonial' ),
                            'icon'  => 'dashicons-columns',
                        ],
                        'theme-3' => [
                            'title' => esc_html__( 'Theme 3', 'gs-testimonial' ),
                            'desc'  => esc_html__( 'Story focused', 'gs-testimonial' ),
                            'icon'  => 'dashicons-format-quote',
                        ],
                        'theme-4' => [
                            'title' => esc_html__( 'Theme 4', 'gs-testimonial' ),
                            'desc'  => esc_html__( 'Bento card layout', 'gs-testimonial' ),
                            'icon'  => 'dashicons-feedback',
                        ],
                        'theme-5' => [
                            'title' => esc_html__( 'Theme 5', 'gs-testimonial' ),
                            'desc'  => esc_html__( 'Multistep wizard', 'gs-testimonial' ),
                            'icon'  => 'dashicons-building',
                        ],
                    ];
                    ?>
                    <div class="gstm-theme-preset-grid" role="list" aria-label="<?php esc_attr_e( 'Theme presets', 'gs-testimonial' ); ?>">
                        <?php foreach ( $gstm_theme_cards as $theme_key => $theme_card ) : ?>
                            <button type="button"
                                class="gstm-theme-preset-card <?php echo selected( $gstm_form_theme, $theme_key, false ) ? 'is-active' : ''; ?>"
                                data-theme="<?php echo esc_attr( $theme_key ); ?>"
                                role="listitem"
                                aria-pressed="<?php echo $gstm_form_theme === $theme_key ? 'true' : 'false'; ?>">
                                <span class="gstm-theme-card-icon dashicons <?php echo esc_attr( $theme_card['icon'] ); ?>"></span>
                                <span class="gstm-theme-card-copy">
                                    <strong><?php echo esc_html( $theme_card['title'] ); ?></strong>
                                    <small><?php echo esc_html( $theme_card['desc'] ); ?></small>
                                </span>
                                <span class="gstm-theme-card-check dashicons dashicons-yes-alt"></span>
                            </button>
                        <?php endforeach; ?>
                    </div>
                    <!-- Hidden: undo support -->
                    <input type="hidden" name="gstm_prev_theme"      value="<?php echo esc_attr($gstm_prev_theme ?? ''); ?>">
                    <input type="hidden" name="gstm_prev_theme_data" value="<?php echo esc_attr($gstm_prev_theme_data ?? ''); ?>">
                </div>
                <div class="gstm-preset-actions">
                    <a href="#" id="gstm-reset-to-preset">
                        <span class="dashicons dashicons-image-rotate"></span>
                        <?php esc_html_e('Reset to Preset', 'gs-testimonial'); ?>
                    </a>
                    <a href="#" id="gstm-revert-to-prev">
                        <span class="dashicons dashicons-undo"></span>
                        <?php esc_html_e('Revert to Previous', 'gs-testimonial'); ?>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- =========================================================
         SECTION: Typography
    ========================================================== -->
    <div class="gstm-style-section gstm-section-typography">
        <div class="gstm-style-section-header">
            <span class="dashicons dashicons-editor-textcolor"></span>
            <label><?php esc_html_e('Typography', 'gs-testimonial'); ?></label>
        </div>

        <!-- Label Color (color picker) -->
        <div class="gstm-style-row gstm-row-label-color">
            <div class="gstm-field-label">
                <?php esc_html_e('Label Color: ', 'gs-testimonial'); ?>
            </div>
            <div class="gstm-field-control">
                <div class="gstm-color-picker-wrap">
                    <input type="text" id="gstm_label_color" name="gstm_label_color" value="<?php echo esc_attr($gstm_label_color); ?>" />
                </div>
            </div>
        </div>

        <!-- Select Font (dropdown) -->
        <div class="gstm-style-row gstm-row-font-family">
            <div class="gstm-field-label">
                <?php esc_html_e('Select Font: ', 'gs-testimonial'); ?>
            </div>
            <div class="gstm-field-control">
                <div class="gstm-font-select-wrap">
                    <select name="gstm_font_family" id="gstm_font_family" class="gstm_font_family">
                        <?php foreach ($fonts as $key => $val) { ?>
                            <option <?php selected( $gstm_font_family, $val['value'] ); ?> value="<?php echo esc_attr( $val['value'] ); ?>"><?php echo esc_html( $val['label'] ); ?></option>
                        <?php } ?>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <!-- =========================================================
         SECTION: Fields & Buttons
    ========================================================== -->
    <div class="gstm-style-section gstm-section-fields">
        <div class="gstm-style-section-header">
            <span class="dashicons dashicons-forms"></span>
            <label><?php esc_html_e('Fields & Buttons', 'gs-testimonial'); ?></label>
        </div>

        <!-- Input Field controls -->
        <div class="gstm-style-row gstm-row-input-field gstm-input-fields-control">
            <div class="gstm-field-label">
                <?php esc_html_e('Input Field: ', 'gs-testimonial'); ?>
            </div>
            <div class="gstm-field-control">
                <div class="gstm-inp-wrapper">
                    <div class="gstm-inp-width gstm-width-with-unit">
                        <span class="gstm-ctrl-label"><?php esc_html_e('Width', 'gs-testimonial'); ?></span>
                        <input type="number" name="gstm_inp_width" id="gstm_inp_width" value="<?php echo esc_attr($gstm_inp_width); ?>">
                        <span class="gstm-static-unit">px</span>
                    </div>

                    <div class="gstm-inp-select">
                        <span class="gstm-ctrl-label"><?php esc_html_e('Style', 'gs-testimonial'); ?></span>
                        <select name="gstm_input_type" id="gstm_input_type">
                            <?php echo get_border_style_options($gstm_input_type); ?>
                        </select>
                    </div>

                    <div class="gstm-inp-color">
                        <span class="gstm-ctrl-label"><?php esc_html_e('Color', 'gs-testimonial'); ?></span>
                        <input type="text" id="gstm_input_color" name="gstm_input_color" value="<?php echo esc_attr($gstm_input_color); ?>" />
                    </div>

                    <div class="gstm-bg-color">
                        <span class="gstm-ctrl-label"><?php esc_html_e('BG Color', 'gs-testimonial'); ?></span>
                        <input type="text" id="gstm_bg_color" name="gstm_bg_color" value="<?php echo esc_attr($gstm_bg_color); ?>" />
                    </div>

                    <div class="gstm-radius-width">
                        <span class="gstm-ctrl-label"><?php esc_html_e('Radius', 'gs-testimonial'); ?></span>
                        <input type="number" name="gstm_radius_width" id="gstm_radius_width" value="<?php echo esc_attr($gstm_radius_width); ?>">
                    </div>
                </div>
            </div>
        </div>

        <!-- Record Button Color -->
        <div class="gstm-style-row gstm-row-record-btn gstm-input-fields-control">
            <div class="gstm-field-label">
                <?php esc_html_e('Record Button Color: ', 'gs-testimonial'); ?>
            </div>
            <div class="gstm-field-control">
                <div class="gstm-btn-colors">
                    <div class="gstm-btn-color">
                        <span class="gstm-ctrl-label"><?php esc_html_e('Color', 'gs-testimonial'); ?></span>
                        <input type="text" id="gstm_btn_color" name="gstm_btn_color" value="<?php echo esc_attr($gstm_btn_color); ?>" />
                    </div>

                    <div class="gstm-btn-hover">
                        <span class="gstm-ctrl-label"><?php esc_html_e('Hover Color', 'gs-testimonial'); ?></span>
                        <input type="text" id="gstm_btn_hover" name="gstm_btn_hover" value="<?php echo esc_attr($gstm_btn_hover); ?>" />
                    </div>

                    <div class="gstm-btn-bg">
                        <span class="gstm-ctrl-label"><?php esc_html_e('Background', 'gs-testimonial'); ?></span>
                        <input type="text" id="gstm_btn_bg" name="gstm_btn_bg" value="<?php echo esc_attr($gstm_btn_bg); ?>" />
                    </div>

                    <div class="gstm-btn-bg-hover">
                        <span class="gstm-ctrl-label"><?php esc_html_e('Hover Background', 'gs-testimonial'); ?></span>
                        <input type="text" id="gstm_btn_bg_hover" name="gstm_btn_bg_hover" value="<?php echo esc_attr($gstm_btn_bg_hover); ?>" />
                    </div>
                </div>
            </div>
        </div>

        <!-- Submit Button Color -->
        <div class="gstm-style-row gstm-row-submit-btn gstm-input-fields-control">
            <div class="gstm-field-label">
                <?php esc_html_e('Submit Button Color: ', 'gs-testimonial'); ?>
            </div>
            <div class="gstm-field-control">
                <div class="gstm-submit-buttons">
                    <div class="gstm-submit-button">
                        <span class="gstm-ctrl-label"><?php esc_html_e('Color', 'gs-testimonial'); ?></span>
                        <input type="text" id="gstm_submit_button" name="gstm_submit_button" value="<?php echo esc_attr($gstm_submit_button); ?>" />
                    </div>

                    <div class="gstm-submit-btn-hover">
                        <span class="gstm-ctrl-label"><?php esc_html_e('Hover Color', 'gs-testimonial'); ?></span>
                        <input type="text" id="gstm_submit_btn_hover" name="gstm_submit_btn_hover" value="<?php echo esc_attr($gstm_submit_btn_hover); ?>" />
                    </div>

                    <div class="gstm-submit-btn-bg">
                        <span class="gstm-ctrl-label"><?php esc_html_e('Background', 'gs-testimonial'); ?></span>
                        <input type="text" id="gstm_submit_btn_bg" name="gstm_submit_btn_bg" value="<?php echo esc_attr($gstm_submit_btn_bg); ?>" />
                    </div>

                    <div class="gstm-submit-btn-bg-hover">
                        <span class="gstm-ctrl-label"><?php esc_html_e('Hover Background', 'gs-testimonial'); ?></span>
                        <input type="text" id="gstm_submit_btn_bg_hover" name="gstm_submit_btn_bg_hover" value="<?php echo esc_attr($gstm_submit_btn_bg_hover); ?>" />
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- =========================================================
         SECTION: Container Styles
    ========================================================== -->
    <div class="gstm-style-section gstm-section-container">
        <div class="gstm-style-section-header">
            <span class="dashicons dashicons-admin-appearance"></span>
            <label><?php esc_html_e('Container Styles', 'gs-testimonial'); ?></label>
        </div>

        <!-- Form Background -->
        <div class="gstm-style-row gstm-row-form-bg">
            <div class="gstm-field-label">
                <?php esc_html_e('Form Background: ', 'gs-testimonial'); ?>
            </div>
            <div class="gstm-field-control">
                <div class="gstm-color-picker-wrap">
                    <input type="text" id="gstm_form_background" name="gstm_form_background" value="<?php echo esc_attr($gstm_form_background); ?>" />
                </div>
            </div>
        </div>

        <!-- Border -->
        <div class="gstm-style-row gstm-row-border gstm-input-fields-control">
            <div class="gstm-field-label">
                <?php esc_html_e('Border: ', 'gs-testimonial'); ?>
            </div>
            <div class="gstm-field-control">
                <div class="gstm-border">
                    <div class="gstm-border-width">
                        <span class="gstm-ctrl-label"><?php esc_html_e('Width', 'gs-testimonial'); ?></span>
                        <input type="number" id="gstm_border_width" name="gstm_border_width" value="<?php echo esc_attr($gstm_border_width); ?>" />
                    </div>

                    <div class="gstm-border-select">
                        <span class="gstm-ctrl-label"><?php esc_html_e('Style', 'gs-testimonial'); ?></span>
                        <select name="gstm_border_type" id="gstm_border_type">
                            <?php echo get_border_style_options($gstm_border_type); ?>
                        </select>
                    </div>

                    <div class="gstm-border-color">
                        <span class="gstm-ctrl-label"><?php esc_html_e('Color', 'gs-testimonial'); ?></span>
                        <input type="text" id="gstm_border_color" name="gstm_border_color" value="<?php echo esc_attr($gstm_border_color); ?>" />
                    </div>

                    <div class="gstm-border-radius">
                        <span class="gstm-ctrl-label"><?php esc_html_e('Radius', 'gs-testimonial'); ?></span>
                        <input type="number" id="gstm_border_radius" name="gstm_border_radius" value="<?php echo esc_attr($gstm_border_radius); ?>" />
                    </div>
                </div>
            </div>
        </div>

        <!-- Box Shadow (type selector: Inset / Outset / None) -->
        <div class="gstm-style-row gstm-row-box-shadow gstm-input-fields-control">
            <div class="gstm-field-label">
                <?php esc_html_e('Box Shadow: ', 'gs-testimonial'); ?>
            </div>
            <div class="gstm-field-control">
                <div class="gstm-shadow-type-control">
                    <label class="gstm-option-tab">
                        <input type="radio" name="box_shadow" class="box-shadow" <?php checked($box_shadow, 'inset'); ?> value="inset">
                        <div class="gstm-option-label"><?php esc_html_e('Inset', 'gs-testimonial'); ?></div>
                    </label>

                    <label class="gstm-option-tab">
                        <input type="radio" name="box_shadow" class="box-shadow" <?php checked($box_shadow, 'outset'); ?> value="outset">
                        <div class="gstm-option-label"><?php esc_html_e('Outset', 'gs-testimonial'); ?></div>
                    </label>

                    <label class="gstm-option-tab">
                        <input type="radio" name="box_shadow" class="box-shadow box-shadow-none" <?php checked($box_shadow, 'none'); ?> value="none">
                        <div class="gstm-option-label"><?php esc_html_e('None', 'gs-testimonial'); ?></div>
                    </label>
                </div>
            </div>
        </div>

        <!-- Box Shadow Values -->
        <div class="gstm-style-row gstm-row-shadow-values gstm-input-fields-control">
            <div class="gstm-field-label">
                <?php esc_html_e('Box-Shadow Values: ', 'gs-testimonial'); ?>
            </div>
            <div class="gstm-field-control">
                <div class="gstm-shadow-wrapper">
                    <div class="gstm-x-offset">
                        <span class="gstm-ctrl-label"><?php esc_html_e('X Offset', 'gs-testimonial'); ?></span>
                        <input type="number" name="gstm_x_offset" id="gstm_x_offset" value="<?php echo esc_attr($gstm_x_offset); ?>">
                    </div>

                    <div class="gstm-y-offset">
                        <span class="gstm-ctrl-label"><?php esc_html_e('Y Offset', 'gs-testimonial'); ?></span>
                        <input type="number" name="gstm_y_offset" id="gstm_y_offset" value="<?php echo esc_attr($gstm_y_offset); ?>">
                    </div>

                    <div class="gstm-blur">
                        <span class="gstm-ctrl-label"><?php esc_html_e('Blur', 'gs-testimonial'); ?></span>
                        <input type="number" name="gstm_shadow_blur" id="gstm_shadow_blur" value="<?php echo esc_attr($gstm_shadow_blur); ?>">
                    </div>

                    <div class="gstm-shadow-spread">
                        <span class="gstm-ctrl-label"><?php esc_html_e('Spread', 'gs-testimonial'); ?></span>
                        <input type="number" name="gstm_shadow_spread" id="gstm_shadow_spread" value="<?php echo esc_attr($gstm_shadow_spread); ?>">
                    </div>

                    <div class="gstm-box-shadow-color">
                        <span class="gstm-ctrl-label"><?php esc_html_e('Color', 'gs-testimonial'); ?></span>
                        <input type="text" id="gstm_box_shadow_color" name="gstm_box_shadow_color" value="<?php echo esc_attr($gstm_box_shadow_color); ?>" />
                    </div>
                </div>
            </div>
        </div>

        <!-- Form Alignment -->
        <div class="gstm-style-row gstm-row-alignment gstm-input-fields-control">
            <div class="gstm-field-label">
                <?php esc_html_e('Form Alignment: ', 'gs-testimonial'); ?>
            </div>
            <div class="gstm-field-control">
                <div class="gstm-alignment-tabs">
                    <label class="gstm-option-tab">
                        <input type="radio" name="gstm_alignment" <?php checked($gstm_alignment, 'align_left'); ?> value="align_left">
                        <div class="gstm-option-label"><?php esc_html_e('Left', 'gs-testimonial'); ?></div>
                    </label>

                    <label class="gstm-option-tab">
                        <input type="radio" name="gstm_alignment" <?php checked($gstm_alignment, 'align_center'); ?> value="align_center">
                        <div class="gstm-option-label"><?php esc_html_e('Center', 'gs-testimonial'); ?></div>
                    </label>

                    <label class="gstm-option-tab">
                        <input type="radio" name="gstm_alignment" <?php checked($gstm_alignment, 'align_right'); ?> value="align_right">
                        <div class="gstm-option-label"><?php esc_html_e('Right', 'gs-testimonial'); ?></div>
                    </label>
                </div>
            </div>
        </div>

        <!-- Padding -->
        <div class="gstm-style-row gstm-row-padding gstm-input-fields-control">
            <div class="gstm-field-label">
                <?php esc_html_e('Padding: ', 'gs-testimonial'); ?>
            </div>
            <div class="gstm-field-control">
                <div class="gstm-padding-wrapper">
                    <div class="gstm-padding-top">
                        <span class="gstm-ctrl-label"><?php esc_html_e('Top', 'gs-testimonial'); ?></span>
                        <input type="number" name="gstm_padding_top" id="gstm_padding_top" value="<?php echo esc_attr($gstm_padding_top); ?>">
                    </div>

                    <div class="gstm-padding-right">
                        <span class="gstm-ctrl-label"><?php esc_html_e('Right', 'gs-testimonial'); ?></span>
                        <input type="number" name="gstm_padding_right" id="gstm_padding_right" value="<?php echo esc_attr($gstm_padding_right); ?>">
                    </div>

                    <div class="gstm-padding-bottom">
                        <span class="gstm-ctrl-label"><?php esc_html_e('Bottom', 'gs-testimonial'); ?></span>
                        <input type="number" name="gstm_padding_bottom" id="gstm_padding_bottom" value="<?php echo esc_attr($gstm_padding_bottom); ?>">
                    </div>

                    <div class="gstm-padding-left">
                        <span class="gstm-ctrl-label"><?php esc_html_e('Left', 'gs-testimonial'); ?></span>
                        <input type="number" name="gstm_padding_left" id="gstm_padding_left" value="<?php echo esc_attr($gstm_padding_left); ?>">
                    </div>
                </div>
            </div>
        </div>
    </div>

<?php gstm_free_lock_end(); ?>

</div>

