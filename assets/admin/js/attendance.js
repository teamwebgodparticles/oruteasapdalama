$(document).on('change', '.toggle-attendance', function () {
    let $toggle = $(this);
    let participant_id = $toggle.data('participant');
    let booking_id = $toggle.data('booking');
    let is_present = $toggle.is(':checked') ? 1 : 0;

    $toggle.prop('disabled', true);

    $.ajax({
        url: markAttendanceUrl,
        type: "POST",
        data: {
            participant_id: participant_id,
            booking_id: booking_id,
            is_present: is_present
        },
        dataType: "json",
        success: function (res) {
            let label = $toggle.closest('.form-check').find('.form-check-label');

            if (res.success) {
                label.text(is_present ? 'Present' : 'Absent');
            } else {
                alert(res.message);
                $toggle.prop('checked', !is_present);
            }
        },
        error: function () {
            alert('Something went wrong');
            $toggle.prop('checked', !is_present);
        },
        complete: function () {
            $toggle.prop('disabled', false);
        }
    });
});