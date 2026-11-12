/**
 * GS Testimonial — Theme Preset Loader
 * Watches the theme dropdown, fetches presets via AJAX,
 * populates style inputs, field visibility, and column widths.
 * Supports undo/revert to previous theme.
 */
(function ($) {
    'use strict';

    if (typeof gstmPresetData === 'undefined') return;

    // ----------------------------------------------------------------
    // Helpers
    // ----------------------------------------------------------------

    /** Set a wpColorPicker value */
    function setColor(id, val) {
        var $el = $('#' + id);
        if (!$el.length) return;
        $el.val(val || '').trigger('change');
        if ($el.hasClass('wp-color-picker') || $el.closest('.wp-picker-container').length) {
            try { $el.wpColorPicker('color', val || ''); } catch (e) {}
        }
    }

    /** Set a plain input value */
    function setInput(id, val) {
        var $el = $('#' + id);
        if ($el.length) $el.val(val || '');
    }

    /** Set a select value */
    function setSelect(id, val) {
        var $el = $('#' + id);
        if ($el.length) $el.val(val || '').trigger('change');
    }

    /** Set a radio group value */
    function setRadio(name, val) {
        $('input[name="' + name + '"]').prop('checked', false);
        $('input[name="' + name + '"][value="' + val + '"]').prop('checked', true).trigger('change');
    }

    /** Read all current style/field/column values into a snapshot object */
    function readCurrentSnapshot() {
        var snap = { styles: {}, fields: {}, columns: {} };

        // Styles
        var styleFields = [
            'gstm_form_background','gstm_label_color','gstm_font_family',
            'gstm_border_width','gstm_border_type','gstm_border_color','gstm_border_radius',
            'gstm_x_offset','gstm_y_offset','gstm_shadow_blur','gstm_shadow_spread','gstm_box_shadow_color',
            'gstm_input_color','gstm_bg_color','gstm_input_type','gstm_radius_width',
            'gstm_submit_btn_bg','gstm_submit_button','gstm_submit_btn_bg_hover','gstm_submit_btn_hover',
            'gstm_btn_bg','gstm_btn_color','gstm_btn_bg_hover','gstm_btn_hover',
            'gstm_padding_top','gstm_padding_right','gstm_padding_bottom','gstm_padding_left',
            'gstm_width','gstm_width_unit','gs_submit_text'
        ];
        styleFields.forEach(function (key) {
            var $el = $('#' + key);
            if ($el.length) snap.styles[key] = $el.val();
        });
        snap.styles.box_shadow = $('input[name="box_shadow"]:checked').val() || 'none';

        // Fields
        var fieldKeys = ['gstm_name','gstm_email','gstm_title','gstm_content','gstm_rating',
            'gstm_address','gstm_phone','gstm_designation','gstm_company_name','gstm_company_logo',
            'gstm_company_url','gstm_video_url','gstm_social_profiles','gstm_categories','gstm_image'];
        fieldKeys.forEach(function (key) {
            var $chk = $('input[name="' + key + '"]');
            snap.fields[key] = $chk.is(':checked') ? 'on' : '';
        });

        // Columns
        fieldKeys.forEach(function (key) {
            var colKey = key + '_col';
            var $sel = $('select[name="' + colKey + '"]');
            snap.columns[colKey] = $sel.length ? $sel.val() : '100';
        });

        return snap;
    }

    /** Apply a full preset snapshot to the admin UI */
    function applyPreset(preset) {
        var s = preset.styles   || {};
        var f = preset.fields   || {};
        var c = preset.columns  || {};

        // --- Styles ---
        setColor('gstm_form_background',     s.gstm_form_background);
        setColor('gstm_label_color',         s.gstm_label_color);
        setColor('gstm_input_color',         s.gstm_input_color);
        setColor('gstm_bg_color',            s.gstm_bg_color);
        setColor('gstm_border_color',        s.gstm_border_color);
        setColor('gstm_box_shadow_color',    s.gstm_box_shadow_color);
        setColor('gstm_submit_btn_bg',       s.gstm_submit_btn_bg);
        setColor('gstm_submit_button',       s.gstm_submit_button);
        setColor('gstm_submit_btn_bg_hover', s.gstm_submit_btn_bg_hover);
        setColor('gstm_submit_btn_hover',    s.gstm_submit_btn_hover);
        setColor('gstm_btn_bg',              s.gstm_btn_bg);
        setColor('gstm_btn_color',           s.gstm_btn_color);
        setColor('gstm_btn_bg_hover',        s.gstm_btn_bg_hover);
        setColor('gstm_btn_hover',           s.gstm_btn_hover);

        setInput('gstm_border_width',   s.gstm_border_width);
        setInput('gstm_border_radius',  s.gstm_border_radius);
        setInput('gstm_radius_width',   s.gstm_radius_width);
        setInput('gstm_x_offset',       s.gstm_x_offset);
        setInput('gstm_y_offset',       s.gstm_y_offset);
        setInput('gstm_shadow_blur',    s.gstm_shadow_blur);
        setInput('gstm_shadow_spread',  s.gstm_shadow_spread);
        setInput('gstm_padding_top',    s.gstm_padding_top);
        setInput('gstm_padding_right',  s.gstm_padding_right);
        setInput('gstm_padding_bottom', s.gstm_padding_bottom);
        setInput('gstm_padding_left',   s.gstm_padding_left);
        setInput('gstm_width',          s.gstm_width);
        setInput('gs_submit_text',      s.gs_submit_text);

        setSelect('gstm_border_type',  s.gstm_border_type);
        setSelect('gstm_input_type',   s.gstm_input_type);
        setSelect('gstm_font_family',  s.gstm_font_family);
        setSelect('gstm_width_unit',   s.gstm_width_unit);
        setRadio('box_shadow',         s.box_shadow || 'none');

        // --- Field visibility (Form Switcher checkboxes) ---
        Object.keys(f).forEach(function (key) {
            var $chk = $('input[name="' + key + '"]');
            if ($chk.length) {
                var checked = (f[key] === 'on');
                $chk.prop('checked', checked).trigger('change');
                // Mirror in the form-editor panel (hidden class)
                var $editorRow = $('.gsp-testimonial-form.form-editor > .' + key).first();
                if ($editorRow.length) {
                    $editorRow.toggleClass('hidden', !checked);
                }
            }
        });

        // --- Per-field column widths ---
        Object.keys(c).forEach(function (colKey) {
            $('select[name="' + colKey + '"]').val(c[colKey] || '100').trigger('change');
        });
    }

    // ----------------------------------------------------------------
    // Toast notification
    // ----------------------------------------------------------------
    function showToast(msg, type, duration) {
        duration = duration || 4000;
        var $toast = $('<div class="gstm-preset-toast gstm-preset-toast--' + (type || 'info') + '">' + msg + '</div>');
        $('body').append($toast);
        setTimeout(function () { $toast.addClass('gstm-preset-toast--visible'); }, 50);
        setTimeout(function () {
            $toast.removeClass('gstm-preset-toast--visible');
            setTimeout(function () { $toast.remove(); }, 400);
        }, duration);
    }

    // ----------------------------------------------------------------
    // Main: watch theme dropdown
    // ----------------------------------------------------------------
    $(document).ready(function () {

        var $themeSelect = $('#gstm_form_theme');
        var $prevThemeInput = $('input[name="gstm_prev_theme"]');
        var $prevDataInput  = $('input[name="gstm_prev_theme_data"]');

        if (!$themeSelect.length) return;

        $themeSelect.on('change', function () {
            var newTheme = $(this).val();
            if (!newTheme) return;

            // Save current state before overwriting
            var currentTheme = $prevThemeInput.val() || '';
            var snapshot = readCurrentSnapshot();
            $prevThemeInput.val(currentTheme !== newTheme ? newTheme : currentTheme);
            // Store previous data as JSON in hidden field so it saves with the form
            var oldSnap = readCurrentSnapshot();
            $prevDataInput.val(JSON.stringify(oldSnap));

            // Fetch preset
            $.post(gstmPresetData.ajaxUrl, {
                action: 'gstm_get_theme_preset',
                nonce:  gstmPresetData.nonce,
                theme:  newTheme
            }, function (res) {
                if (res.success && res.data) {
                    applyPreset(res.data);

                    // Show undo toast
                    var $undo = $('<span class="gstm-undo-link">' + gstmPresetData.i18n.undo + '</span>');
                    var $msg  = $('<span>' + gstmPresetData.i18n.presetApplied + ' </span>');
                    var $toast = $('<div class="gstm-preset-toast gstm-preset-toast--success gstm-preset-toast--undo"></div>')
                        .append($msg).append($undo);

                    $undo.on('click', function () {
                        applyPreset(snapshot);
                        $themeSelect.val(currentTheme).trigger('silent-change');
                        $toast.remove();
                        showToast(gstmPresetData.i18n.reverted, 'info', 3000);
                    });

                    $('body').append($toast);
                    setTimeout(function () { $toast.addClass('gstm-preset-toast--visible'); }, 50);
                    setTimeout(function () {
                        $toast.removeClass('gstm-preset-toast--visible');
                        setTimeout(function () { $toast.remove(); }, 400);
                    }, 8000);

                } else {
                    showToast(gstmPresetData.i18n.error, 'error');
                }
            }, 'json');
        });

        // Reset-to-preset button
        $(document).on('click', '#gstm-reset-to-preset', function (e) {
            e.preventDefault();
            $themeSelect.trigger('change');
        });

        // Revert-to-previous button
        $(document).on('click', '#gstm-revert-to-prev', function (e) {
            e.preventDefault();
            var prevData = $prevDataInput.val();
            if (!prevData) {
                showToast(gstmPresetData.i18n.noPrev, 'info');
                return;
            }
            try {
                var snap = JSON.parse(prevData);
                applyPreset(snap);
                showToast(gstmPresetData.i18n.reverted, 'success');
            } catch (err) {
                showToast(gstmPresetData.i18n.error, 'error');
            }
        });
    });

})(jQuery);
