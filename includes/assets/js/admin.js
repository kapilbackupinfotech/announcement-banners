jQuery(function ($) {

    // --- Icon Picker Initialization ---
    function initializeIconPicker($element) {
        if (typeof $element.select2 !== 'function') {
            return;
        }

        function formatIcon(icon) {
            if (!icon.id) {
                return icon.text;
            }
            var $icon = $(
                '<span><i class="' + $(icon.element).data('icon') + '"></i> ' + icon.text + '</span>'
            );
            return $icon;
        }
        $element.select2({
            templateResult: formatIcon,
            templateSelection: formatIcon,
            width: '100%'
        });
    }

    initializeIconPicker($('.hbp-icon-picker'));

    // Initialize WordPress Color Picker
    $('.hbp-color-field').wpColorPicker();

    // Initialize Flatpickr for date and time fields
    if (typeof flatpickr !== 'undefined') {
        $('.hbp-datepicker').flatpickr({
            altInput: true,
            altFormat: "F j, Y",
            dateFormat: "Y-m-d",
        });
    }

    // Copy Shortcode on Click
    $('.hbp-copy-shortcode').on('click', function() {
        $(this).select();
        document.execCommand('copy');
        alert('Shortcode copied to clipboard!');
    });

    // Initialize Sorting
    $('#hbp-logo-repeater, #hbp-button-repeater').sortable({
        handle: '.hbp-drag-handle',
        placeholder: 'hbp-sortable-placeholder',
        tolerance: 'pointer'
    });

    // --- Repeater Limits ---
    const logoRepeater = $('#hbp-logo-repeater');
    const buttonRepeater = $('#hbp-button-repeater');
    const addLogoBtn = $('#hbp-add-logo');
    const addButtonBtn = $('#hbp-add-button');
    const logoLimit = 5;
    const buttonLimit = 4;

    function checkRepeaterLimits() {
        if (logoRepeater.find('.hbp-logo-item').length >= logoLimit) {
            addLogoBtn.prop('disabled', true).attr('title', 'Maximum of ' + logoLimit + ' logos reached.');
        } else {
            addLogoBtn.prop('disabled', false).removeAttr('title');
        }

        if (buttonRepeater.find('.hbp-repeater-row').length >= buttonLimit) {
            addButtonBtn.prop('disabled', true).attr('title', 'Maximum of ' + buttonLimit + ' buttons reached.');
        } else {
            addButtonBtn.prop('disabled', false).removeAttr('title');
        }
    }

    checkRepeaterLimits(); // Initial check on page load

    // Repeater Logic
    $('.hbp-add-row').on('click', function() {
        // If the button is disabled, do nothing. This is the primary check.
        if ($(this).is(':disabled')) {
            return;
        }

        const type = $(this).data('target');
        let html = '';
        
        if (type === 'logo') {
            if (logoRepeater.find('.hbp-logo-item').length >= logoLimit) return;
            html = `<div class="hbp-logo-item">
                    <span class="dashicons dashicons-menu hbp-drag-handle" style="position: absolute; bottom: 5px; left: 5px;"></span>
                    <img src="" class="hbp-preview" style="display:none;">
                    <input type="hidden" name="hbp_logos[]" value="">
                    <button type="button" class="button button-small hbp-upload" style="position: absolute; bottom: 5px; right: 5px;" title="Select Image">
                        <span class="dashicons dashicons-edit"></span>
                    </button>
                    <button type="button" class="hbp-remove-row">×</button>
                    </div>`;
        } else if (type === 'button') {
            html = `<div class="hbp-repeater-row hbp-card" style="padding:10px; margin-bottom:10px;">
                    <div class="hbp-flex" style="align-items:center;">
                        <span class="dashicons dashicons-menu hbp-drag-handle"></span>
                        <div class="hbp-field"><label>Text</label><input type="text" name="hbp_btn_text[]" value=""></div>
                        <div class="hbp-field"><label>URL</label><input type="url" name="hbp_btn_url[]" value=""></div>
                        <div class="hbp-field">
                            <label>Icon</label>
                            <select name="hbp_btn_icon[]" class="hbp-icon-picker" data-placeholder="Select an icon" style="width: 100%;">
                                <option value="">No Icon</option>
                                <option value="fas fa-arrow-right" data-icon="fas fa-arrow-right">Arrow Right</option>
                                <option value="fas fa-chevron-right" data-icon="fas fa-chevron-right">Chevron Right</option>
                                <option value="fas fa-check" data-icon="fas fa-check">Check</option>
                                <option value="fas fa-plus" data-icon="fas fa-plus">Plus</option>
                                <option value="fas fa-search" data-icon="fas fa-search">Search</option>
                                <option value="fab fa-wordpress" data-icon="fab fa-wordpress">WordPress</option>
                                <!-- Add more icons as needed -->
                            </select>
                        </div>
                    </div>
                    <div class="hbp-flex">
                        <div class="hbp-field"><label>BG</label><input type="text" name="hbp_btn_bg[]" value="" class="hbp-color-field"></div>
                        <div class="hbp-field"><label>Color</label><input type="text" name="hbp_btn_clr[]" value="" class="hbp-color-field"></div>
                        <div class="hbp-field"><label>Hover BG</label><input type="text" name="hbp_btn_hover_bg[]" value="" class="hbp-color-field"></div>
                        <div class="hbp-field"><label>Hover Color</label><input type="text" name="hbp_btn_hover_clr[]" value="" class="hbp-color-field"></div>
                    </div>
                    <button type="button" class="button hbp-remove-row">Remove Button</button></div>`;
        }

        const $newRow = $(html);
        const $repeater = (type === 'logo') ? $('#hbp-logo-repeater') : $('#hbp-button-repeater');
        $repeater.append($newRow).sortable('refresh');
        if (type === 'button') {
            $newRow.find('.hbp-color-field').wpColorPicker();
            initializeIconPicker($newRow.find('.hbp-icon-picker'));
        }

        checkRepeaterLimits(); // Re-check limits after adding
    });

    $(document).on('click', '.hbp-remove-row', function() {
        $(this).closest('.hbp-logo-item, .hbp-repeater-row').remove();
        checkRepeaterLimits(); // Re-check limits after removing
    });

    $(document).on('click', '.hbp-upload', function (e) {

        e.preventDefault();
        let field = $(this).parent().find('input[name="hbp_logos[]"], input[type="text"]');
        let preview = $(this).parent().find('.hbp-preview');

        let frame = wp.media({
            title: 'Select Banner Image',
            multiple: false
        });

        frame.on('select', function () {

            let attachment =
                frame.state()
                    .get('selection')
                    .first()
                    .toJSON();

            field.val(attachment.url);
            preview.attr('src', attachment.url).show();

        });

        frame.open();
    });

});
