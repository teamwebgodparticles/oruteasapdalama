const BASE = BASE_URL + 'admin/user/';

$('#addUserBtn').on('click', function () {

    $('#userForm')[0].reset();
    $('#user_id').val('');

    // generate random password
    let password = Math.random().toString(36).slice(-8);
    $('#user_password').val(password);

    loadPermissions([], false);

    $('#userModal').modal('show');
});

$(document).on('click', '.edit-user', function () {

    let userId = $(this).data('id');

    $.get(BASE + 'get_user_ajax/' + userId, function (res) {

        $('#user_id').val(res.user.id);
        $('#user_name').val(res.user.name);
        $('#user_email').val(res.user.email);
        $('#user_phone').val(res.user.phone_number);
        $('#user_role').val(res.user.role);

        // don't overwrite password
        $('#user_password').val('');

        if (res.user.role === 'Super Admin') {
            $('#permission_list').html('<p class="text-success">Full Access (Super Admin)</p>');
        } else {
            loadPermissions(res.permissions, false, res.pages);
        }

        $('#userModal').modal('show');

    }, 'json');
});

function loadPermissions(selected = [], disabled = false, pages = null) {

    if (!pages) {
        $.get(BASE + 'get_user_ajax/0', function (res) {
            renderPermissions(res.pages, selected, disabled);
        }, 'json');
    } else {
        renderPermissions(pages, selected, disabled);
    }
}

function renderPermissions(pages, selected, disabled) {

    let html = '';

    $.each(pages, function (key, label) {

        let checked = selected.includes(key) ? 'checked' : '';
        let dis = disabled ? 'disabled' : '';

        html += `
            <div class="form-check">
                <input class="form-check-input" type="checkbox"
                    name="permissions[]" value="${key}" ${checked} ${dis}>
                <label>${label}</label>
            </div>
        `;
    });

    $('#permission_list').html(html);
}

$('#userForm').on('submit', function (e) {

    e.preventDefault();

    let userId = $('#user_id').val();

    let url = userId
        ? BASE + 'save'
        : BASE + 'create_user';

    $.post(url, $(this).serialize(), function (res) {

        if (res.success) {
            $('#userModal').modal('hide');
            location.reload();
        }

    }, 'json');
});

$(document).on('click', '.toggle-status', function () {

    let btn = $(this);
    let user_id = btn.data('id');

    $.post(BASE + 'toggle_status', { user_id }, function (res) {

        if (res.success) {

            if (res.status === 'active') {
                btn.removeClass('btn-danger').addClass('btn-success').text('Active');
            } else {
                btn.removeClass('btn-success').addClass('btn-danger').text('Inactive');
            }
        }

    }, 'json');
});