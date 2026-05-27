const BASE_OTS_USER = BASE_URL + 'admin/ots_users/';

$(document).on('change', '.toggle-status-ots-user', function () {

    let checkbox = $(this);
    let user_id = checkbox.data('id');
    let label = checkbox.next('label');

    $.post(BASE_OTS_USER + 'toggle_status_ots_user', { id: user_id }, function (res) {

        if (res.success) {

            if (res.status === 'active') {
                checkbox.prop('checked', true);
                label.text('Active');
            } else {
                checkbox.prop('checked', false);
                label.text('Inactive');
            }

        } else {
            // revert if failed
            checkbox.prop('checked', !checkbox.prop('checked'));
            alert(res.message || 'Something went wrong');
        }

    }, 'json');

});

$(document).on('click', '.edit-user', function () {

    let btn = $(this);

    $('#edit_user_id').val(btn.data('id'));
    $('#edit_name').val(btn.data('name'));
    $('#edit_email').val(btn.data('email'));
    $('#edit_phone').val(btn.data('phone'));
    $('#edit_contains').val(btn.data('contains'));

    $('#editUserModal').modal('show');
});

$('#updateUserBtn').on('click', function () {

    let data = {
        id: $('#edit_user_id').val(),
        name: $('#edit_name').val(),
        email: $('#edit_email').val(),
        phone: $('#edit_phone').val(),
        contains: $('#edit_contains').val()
    };

    $.post(BASE_OTS_USER + 'update_user', data, function (res) {

        if (res.success) {
            location.reload(); // simple refresh
        } else {
            alert(res.message || 'Update failed');
        }

    }, 'json');
});