jQuery(function ($) {
    function bpmwShowMessage(type, text) {
        var $box = $('#bpmw-messages');
        $box.removeClass('success error').addClass(type).text(text).show();
    }

    $('#bpmw-form').on('submit', function (e) {
        e.preventDefault();

        var $form = $(this);
        var data = $form.serializeArray();

        data.push({ name: 'action', value: 'bpm_update_prices' });

        bpmwShowMessage('success', BPMW_Settings.i18n.processing);

        $('#bpmw-submit').prop('disabled', true);

        $.ajax({
            url: BPMW_Settings.ajax_url,
            method: 'POST',
            data: data,
        })
            .done(function (response) {
                $('#bpmw-submit').prop('disabled', false);
                if (response && response.success) {
                    bpmwShowMessage('success', response.data.message + ' (' + response.data.updated_count + ')');
                } else {
                    var msg = (response && response.data && response.data.message) ? response.data.message : BPMW_Settings.i18n.error;
                    bpmwShowMessage('error', msg);
                }
            })
            .fail(function () {
                $('#bpmw-submit').prop('disabled', false);
                bpmwShowMessage('error', BPMW_Settings.i18n.error);
            });
    });

    // Init basic select2 if available.
    if ($.fn.select2) {
        $('.bpmw-select2').select2();
    }
});
