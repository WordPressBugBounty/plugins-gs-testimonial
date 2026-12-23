<?php
namespace GSTMFORM;

// if direct access than exit the file.
defined( 'ABSPATH' ) || exit;

/**
 * Handles plugin shortcode.
 *
 * @since 1.0.0
 */
class Generate_CSS {

    /**
     * Generate CSS
     */
    public function generate_css( $selector, $targets, $prop, $value ) {

        $selectors = [];

		if ( gettype($targets) !== 'array' ) $targets = [$targets];

		foreach ( $targets as $target ) $selectors[] = $selector . $target;

		echo wp_strip_all_tags( sprintf( '%s{%s:%s}', join(',', $selectors), $prop, $value ) );

    }

    /**
     * Custom properties read by the Modern form look.
     */
    private function modern_vars( $selector, $settings ) {
        $vars = array();
        $px   = function ( $key ) use ( $settings ) {
            return ( isset( $settings[ $key ] ) && '' !== (string) $settings[ $key ] ) ? (float) $settings[ $key ] . 'px' : '';
        };
        $map = array(
            '--gstm-mf-label'          => $settings['gstm_label_color'] ?? '',
            '--gstm-mf-input-border'   => $settings['gstm_input_color'] ?? '',
            '--gstm-mf-input-bg'       => $settings['gstm_bg_color'] ?? '',
            '--gstm-mf-input-radius'   => $px( 'gstm_radius_width' ),
            '--gstm-mf-card-bg'        => $settings['gstm_form_background'] ?? '',
            '--gstm-mf-card-radius'    => $px( 'gstm_border_radius' ),
            '--gstm-mf-accent'         => $settings['gstm_submit_btn_bg'] ?? '',
            '--gstm-mf-btn-bg'         => $settings['gstm_submit_btn_bg'] ?? '',
            '--gstm-mf-btn-bg-hover'   => $settings['gstm_submit_btn_bg_hover'] ?? '',
            '--gstm-mf-btn-color'      => $settings['gstm_submit_button'] ?? '',
            '--gstm-mf-btn-color-hover'=> $settings['gstm_submit_btn_hover'] ?? '',
            '--gstm-mf-star'           => $settings['gstm_star_color'] ?? '',
            '--gstm-mf-star-empty'     => $settings['gstm_empty_color'] ?? '',
        );
        if ( gstm_should_emit_border_style( $settings, 'gstm_border_width' ) && ! empty( $settings['gstm_border_color'] ) ) {
            $type = ! empty( $settings['gstm_border_type'] ) && 'none' !== $settings['gstm_border_type'] ? $settings['gstm_border_type'] : 'solid';
            $map['--gstm-mf-card-border'] = (float) $settings['gstm_border_width'] . 'px ' . $type . ' ' . $settings['gstm_border_color'];
        }
        $font = gstm_sanitize_font_family( $settings['gstm_font_family'] ?? '' );
        if ( '' !== $font && 'inherit' !== strtolower( $font ) ) {
            $map['--gstm-mf-font'] = '"' . $font . '"';
        }
        if ( gstm_should_emit_box_shadow( $settings ) ) {
            $inset = 'inset' === $settings['box_shadow'] ? ' inset' : '';
            $map['--gstm-mf-card-shadow'] = (float) $settings['gstm_x_offset'] . 'px ' . (float) $settings['gstm_y_offset'] . 'px ' . (float) $settings['gstm_shadow_blur'] . 'px ' . (float) $settings['gstm_shadow_spread'] . 'px ' . $settings['gstm_box_shadow_color'] . $inset;
        }
        foreach ( array( 'top', 'right', 'bottom', 'left' ) as $side ) {
            if ( gstm_should_emit_padding_style( $settings, 'gstm_padding_' . $side ) ) {
                $map[ '--gstm-mf-pad-' . $side ] = $px( 'gstm_padding_' . $side );
            }
        }
        foreach ( $map as $name => $value ) {
            $value = trim( (string) $value );
            if ( '' !== $value && false === strpbrk( $value, '{};<>' ) ) {
                $vars[] = $name . ':' . $value;
            }
        }
        return $vars ? $selector . '{' . implode( ';', $vars ) . '}' : '';
    }

    public function generate_custom_css( $settings, $shortcode_id ) {

        $parent_selector =  '.gstm_form_' . $shortcode_id;

        ob_start();

        // Modern look: preset values are not printed, and the user's own values reach the modern styles as variables.
        if ( gstm_is_modern_form_look( $settings['gstm_form_look'] ?? '' ) ) {
            $settings = gstm_strip_preset_styles( $settings );
            echo wp_strip_all_tags( $this->modern_vars( $parent_selector, $settings ) );
        }

        // Enqueue Google Font via @import if selected
        $font_family = gstm_sanitize_font_family( $settings['gstm_font_family'] ?? '' );

        if ($font_family !== '') {
            $standard_fonts = [
                'Arial', 'Helvetica', 'Times New Roman', 'Times', 'Courier New', 'Courier',
                'Verdana', 'Georgia', 'Palatino', 'Garamond', 'Bookman', 'Comic Sans MS',
                'Trebuchet MS', 'Arial Black', 'Impact', 'Tahoma', 'Geneva', 'Lucida Console', 'Inherit'
            ];
            
            if (!in_array($font_family, $standard_fonts, true)) {
                $font_query = rawurlencode( $font_family );
                echo "@import url('https://fonts.googleapis.com/css2?family={$font_query}:wght@400;700&display=swap');\n";
            }
        }

        if( !empty( $settings['gstm_width'] ) ) {
            $width_unit = !empty( $settings['gstm_width_unit'] ) ? $settings['gstm_width_unit'] : 'px';
            $this->generate_css( $parent_selector, '', 'width', $settings['gstm_width'] . $width_unit );
        }
        
        if ( ! empty( $settings['gstm_label_color'] ) ) {
            $label_color = $settings['gstm_label_color'];
            $this->generate_css( $parent_selector, '', '--gsp-form-input-label-color', $label_color );
            $label_targets = array(
                ' .gsp-form-input-label label',
                ' .gsp-form-content label',
                ' label',
            );
            $this->generate_css( $parent_selector, $label_targets, 'color', $label_color . ' !important' );
        }

        if ($font_family !== '') {
            $this->generate_css($parent_selector, ' label', '--gsp-form-input-label-font-family', '"' . $font_family . '"');

            // Buttons and file inputs don't inherit from labels, so apply the font to them too.
            $control_font = ( 'inherit' === strtolower( $font_family ) ) ? 'inherit' : '"' . $font_family . '"';
            $control_targets = array(
                ' button',
                ' input[type=submit]',
                ' input[type=button]',
                ' input[type=file]',
                ' input[type=file]::file-selector-button',
                ' input[type=file]::-webkit-file-upload-button',
                ' .gstm_submit',
                ' .gstm-repeater-add',
                ' select',
                ' .select2-container',
                ' .select2-selection__rendered',
                ' .select2-selection__placeholder',
            );
            foreach ( $control_targets as $control_target ) {
                // One rule per target: an unsupported pseudo-element must not invalidate the others.
                $this->generate_css( $parent_selector, $control_target, 'font-family', $control_font . ' !important' );
            }
        }

        if( !empty( $settings['gstm_inp_width'] ) ) {
            $this->generate_css( $parent_selector, ' input[type=text]', 'width', $settings['gstm_inp_width'].'px' );
        }
        
        if( !empty( $settings['gstm_input_type'] ) ) {
            $this->generate_css( $parent_selector, ' input[type=text]', 'border-style', $settings['gstm_input_type'] );
        }
        
        if( !empty( $settings['gstm_input_color'] ) ) {
            $this->generate_css( $parent_selector, ' input[type=text]', 'border-color', $settings['gstm_input_color'] );
        }
        
        if( !empty( $settings['gstm_bg_color'] ) ) {
            $this->generate_css( $parent_selector, ' input[type=text]', 'background', $settings['gstm_bg_color'] );
        }
        
        if( !empty( $settings['gstm_radius_width'] ) ) {
            $this->generate_css( $parent_selector, ' input[type=text]', 'border-radius', $settings['gstm_radius_width'].'px' );
        }

        if( gstm_should_emit_padding_style( $settings, 'gstm_padding_top' ) ) {
            $this->generate_css( $parent_selector, '', 'padding-top', $settings['gstm_padding_top'].'px' );
        }
        
        if( gstm_should_emit_padding_style( $settings, 'gstm_padding_left' ) ) {
            $this->generate_css( $parent_selector, '', 'padding-left', $settings['gstm_padding_left'].'px' );
        }
        
        if( gstm_should_emit_padding_style( $settings, 'gstm_padding_bottom' ) ) {
            $this->generate_css( $parent_selector, '', 'padding-bottom', $settings['gstm_padding_bottom'].'px' );
        }
        
        if( gstm_should_emit_padding_style( $settings, 'gstm_padding_right' ) ) {
            $this->generate_css( $parent_selector, '', 'padding-right', $settings['gstm_padding_right'].'px' );
        }

        $popup_selector = '#gstm_popup_form_' . $shortcode_id;

        if( !empty( $settings['gstm_alignment']) &&  $settings['gstm_alignment'] == 'align_center' ) {
            $this->generate_css( '', $popup_selector, 'display', 'flex' );
            $this->generate_css( '', $popup_selector, 'justify-content', 'center' );
        }
        
        if( !empty( $settings['gstm_alignment']) &&  $settings['gstm_alignment'] == 'align_right' ) {
            $this->generate_css( '', $popup_selector, 'display', 'flex' );
            $this->generate_css( '', $popup_selector, 'justify-content', 'flex-end' );
        }
        
        if( !empty( $settings['gstm_alignment']) &&  $settings['gstm_alignment'] == 'align_left' ) {
            $this->generate_css( '', $popup_selector, 'display', 'flex' );
            $this->generate_css( '', $popup_selector, 'justify-content', 'flex-start' );
        }

        if( gstm_should_emit_border_style( $settings, 'gstm_border_width' ) ) {
            $this->generate_css( $parent_selector, '', 'border-width', $settings['gstm_border_width'].'px !important' );
        }

        if( gstm_should_emit_border_style( $settings, 'gstm_border_type' ) ) {
            $this->generate_css( $parent_selector, '', 'border-style', $settings['gstm_border_type'] . ' !important' );
        }
        
        if( gstm_should_emit_form_background( $settings ) ) {
            $this->generate_css( $parent_selector, '', 'background-color', $settings['gstm_form_background'] . ' !important' );
        }
        
        if( gstm_should_emit_border_style( $settings, 'gstm_border_color' ) ) {
            $this->generate_css( $parent_selector, '', 'border-color', $settings['gstm_border_color'] . ' !important' );
        }
        
        if( gstm_should_emit_border_style( $settings, 'gstm_border_radius' ) ) {
            $this->generate_css( $parent_selector, '', 'border-radius', $settings['gstm_border_radius'].'px !important' );
        }
        
        if( gstm_should_emit_submit_style( $settings, 'gstm_submit_button' ) ) {
            $this->generate_css( $parent_selector, ' .gstm_submit', 'color', $settings['gstm_submit_button'] . ' !important' );
        }
        
        if( gstm_should_emit_submit_style( $settings, 'gstm_submit_btn_hover' ) ) {
            $this->generate_css( $parent_selector, ' .gstm_submit:hover', 'color', $settings['gstm_submit_btn_hover'] . ' !important' );
        }
        
        if( gstm_should_emit_submit_style( $settings, 'gstm_submit_btn_bg' ) ) {
            $this->generate_css( $parent_selector, ' .gstm_submit', 'background', $settings['gstm_submit_btn_bg'] . ' !important' );
        }
        
        if( gstm_should_emit_submit_style( $settings, 'gstm_submit_btn_bg_hover' ) ) {
            $this->generate_css( $parent_selector, ' .gstm_submit:hover', 'background', $settings['gstm_submit_btn_bg_hover'] . ' !important' );
        }

        if( !empty( $settings['gstm_btn_color'] ) ) {
            $this->generate_css( $parent_selector, ' .gstm_video_btn', 'color', $settings['gstm_btn_color'] );
        }
        
        if( !empty( $settings['gstm_btn_hover'] ) ) {
            $this->generate_css( $parent_selector, ' .gstm_video_btn:hover', 'color', $settings['gstm_btn_hover'] );
        }
        
        if( !empty( $settings['gstm_btn_bg'] ) ) {
            $this->generate_css( $parent_selector, ' .gstm_video_btn', 'background', $settings['gstm_btn_bg'] );
        }
        
        if( !empty( $settings['gstm_btn_bg_hover'] ) ) {
            $this->generate_css( $parent_selector, ' .gstm_video_btn:hover', 'background', $settings['gstm_btn_bg_hover'] );
        }
        
        if( gstm_should_emit_box_shadow( $settings ) ) {

            $box_shadow = $settings['box_shadow'] === 'inset' ? 'inset' : '';
            $shadow = [ $settings['gstm_y_offset'].'px', $settings['gstm_x_offset'].'px', $settings['gstm_shadow_blur'].'px', $settings['gstm_shadow_spread'].'px', $settings['gstm_box_shadow_color'], $box_shadow ];
            $this->generate_css( $parent_selector, '', 'box-shadow', implode( ' ', $shadow ) . ' !important' );
        }

        return ob_get_clean();
    }

}
