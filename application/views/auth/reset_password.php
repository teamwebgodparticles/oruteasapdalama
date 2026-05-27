<section class="pt-0 pb-0 top-space-margin h-200px bg-very-light-gray position-relative overflow-hidden">
    <div class="container h-100">
        <div class="row h-100 align-items-center justify-content-center">
            <div class="col-lg-6 col-md-8 position-relative text-center">
                <h1 class="alt-font fs-50 fw-600 text-capitalize text-base-color mb-0">Reset Password</h1>
                <ol class="breadcrumb justify-content-center mt-3 mb-0">
                    <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>" class="text-base-color">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Reset Password</li>
                </ol>
            </div>
        </div>
    </div>
</section>

<section class="pt-40px pb-40px position-relative overflow-hidden">
    <div class="container">
        <div class="row align-items-center justify-content-center">
            <div class="col-12 col-md-6 col-lg-5">

                <div class="bg-white box-shadow border-radius-10px p-40px sm-p-30px"
                    id="reset-container"
                    data-csrf-name="<?php echo $this->security->get_csrf_token_name(); ?>"
                    data-csrf-hash="<?php echo $this->security->get_csrf_hash(); ?>">

                    <h5 class="fw-600 text-dark-gray mb-20px">Set New Password</h5>

                    <form id="reset-form">
                        <input type="hidden" name="token" value="<?php echo $token; ?>">

                        <div class="position-relative form-group mb-20px">
                            <label class="text-dark-gray fw-600 mb-5px fs-14">New Password</label>
                            <span class="form-icon"><i class="fa-solid fa-lock text-very-light-gray"></i></span>
                            <input class="form-control required" type="password" id="new_pass" name="password" placeholder="Enter new password" required />
                        </div>

                        <div class="position-relative form-group mb-20px">
                            <label class="text-dark-gray fw-600 mb-5px fs-14">Confirm Password</label>
                            <span class="form-icon"><i class="fa-solid fa-lock text-very-light-gray"></i></span>
                            <input class="form-control required" type="password" id="confirm_pass" name="confirm_password" placeholder="Re-enter password" required />
                        </div>

                        <div class="text-end mt-30px">
                            <button type="submit" class="btn btn-xl w-100 btn-rounded btn-box-shadow bg-red text-white text-center" id="btn-reset">Update Password</button>
                        </div>
                    </form>

                </div>
            </div>
        </div>
    </div>
</section>

<div id="snackbar"></div>

<script>
    $(document).ready(function() {
        var csrfName = $('#reset-container').data('csrf-name');
        var csrfHash = $('#reset-container').data('csrf-hash');

        function showToast(msg, isError = false) {
            var x = document.getElementById("snackbar");
            x.innerText = msg;
            x.style.backgroundColor = isError ? "#dc3545" : "#28a745";
            x.className = "show";
            setTimeout(function() {
                x.className = x.className.replace("show", "");
            }, 3000);
        }

        $('#reset-form').submit(function(e) {
            e.preventDefault();

            var p1 = $('#new_pass').val();
            var p2 = $('#confirm_pass').val();

            if (p1.length < 6) {
                showToast('Password must be at least 6 characters.', true);
                return;
            }
            if (p1 !== p2) {
                showToast('Passwords do not match.', true);
                return;
            }

            var btn = $('#btn-reset');
            btn.prop('disabled', true).text('Updating...');

            var formData = $(this).serialize();
            formData += '&' + csrfName + '=' + csrfHash;

            $.ajax({
                url: '<?php echo site_url("user/ajax_update_password"); ?>',
                type: 'POST',
                data: formData,
                dataType: 'json',
                success: function(res) {
                    if (res.status == 'success') {
                        showToast(res.message);
                        setTimeout(function() {
                            window.location.href = res.redirect;
                        }, 2000);
                    } else {
                        showToast(res.message, true);
                        btn.prop('disabled', false).text('Update Password');
                    }
                },
                error: function() {
                    btn.prop('disabled', false).text('Update Password');
                    showToast('Server Error.', true);
                }
            });
        });
    });
</script>