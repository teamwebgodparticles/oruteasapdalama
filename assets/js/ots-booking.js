$(document).ready(function () {

    $('input[name="user_type"]').on('change', function () {
        if (this.value === 'ots') {
            $('.final-price, .copoun-code, #proceedToCheckoutBtn').hide();
            $('#otsReserveBtn').show();
        } else {
            $('.final-price, .copoun-code, #proceedToCheckoutBtn').show();
            $('#otsReserveBtn').hide();
        }
    });

    $('#otsModal').on('shown.bs.modal', function () {
        $('#emailSection').show();
        $('#otpSection, #preferenceSection').addClass('d-none');
        $('#otsEmail, #otpInput').val('');
    });

    $('#sendOtpBtn').on('click', function () {

        let email = $('#otsEmail').val().trim();
        if (!email) {
            showToast('Enter registered email', true);
            return;
        }

        $.post(BASE_URL + 'booking/send_otp', {
            email: email,
            [CSRF_NAME]: CSRF_HASH
        }, function (res) {

            CSRF_HASH = res.new_csrf_hash || CSRF_HASH;

            if (res.success) {
                showToast('OTP sent to your email');
                $('#otpSection').removeClass('d-none');
                $('#preferenceSection').addClass('d-none');
            } else {
                showToast(res.message || 'Unable to send OTP', true);
            }
        }, 'json').fail(function () {
            showToast('Server error while sending OTP', true);
        });
    });

    $(document).on('input', '.otp-input', function () {
        this.value = this.value.replace(/[^0-9]/g, '');
        if (this.value && $(this).next('.otp-input').length) {
            $(this).next('.otp-input').focus();
        }

        let otp = '';
        $('.otp-input').each(function () {
            otp += $(this).val();
        });
        $('#otpInput').val(otp);
    });

    $(document).on('keydown', '.otp-input', function (e) {
        if (e.key === 'Backspace' && !this.value && $(this).prev('.otp-input').length) {
            $(this).prev('.otp-input').focus();
        }
    });

    $('#verifyOtpBtn').on('click', function () {

        let otp = $('#otpInput').val().trim();
        if (!otp) {
            showToast('Enter OTP', true);
            return;
        }

        $.post(BASE_URL + 'booking/verify_otp_and_reserve', {
            otp: otp,
            event_id: $('#event-data').data('event-id'),
            slot_id: $('#event-data').data('slot-id'),
            [CSRF_NAME]: CSRF_HASH
        }, function (res) {

            CSRF_HASH = res.new_csrf_hash || CSRF_HASH;

            if (res.success && res.next_step === 'collect_preference') {
                showToast('OTP verified');
                $('#otpSection').addClass('d-none');
                $('#preferenceSection').removeClass('d-none');
            } else {
                showToast(res.message || 'OTP verification failed', true);
            }
        }, 'json').fail(function () {
            showToast('Server error during OTP verification', true);
        });
    });

    $('#confirmOtsBookingBtn').on('click', function () {

        let preference = $('input[name="preference"]:checked').val();
        if (!preference) {
            showToast('Please select preference', true);
            return;
        }

        $.post(BASE_URL + 'booking/confirm_ots_booking', {
            preference: preference,
            event_id: $('#event-data').data('event-id'),
            slot_id: $('#event-data').data('slot-id'),
            [CSRF_NAME]: CSRF_HASH
        }, function (res) {

            CSRF_HASH = res.new_csrf_hash || CSRF_HASH;

            if (res.success && res.redirect) {
                showToast('Booking confirmed!');
                setTimeout(() => {
                    window.location.href = res.redirect;
                }, 1200);
            } else {
                showToast(res.message || 'Unable to confirm booking', true);
            }
        }, 'json').fail(function () {
            showToast('Server error while confirming booking', true);
        });
    });

});



document.addEventListener("DOMContentLoaded", function () {
    const inputs = document.querySelectorAll(".otp-input");
    const hiddenInput = document.getElementById("otpInput");
    inputs.forEach((input, index) => {
        input.addEventListener("input", (e) => {
            const val = e.target.value;
            if (isNaN(val)) {
                e.target.value = "";
                return;
            }
            if (val !== "") {
                if (index < inputs.length - 1) {
                    inputs[index + 1].focus();
                }
            }
            updateHiddenInput();
        });
        input.addEventListener("keydown", (e) => {
            if (e.key === "Backspace") {
                if (input.value === "" && index > 0) {
                    inputs[index - 1].focus();
                }
                else { inputs[index].value = ""; }
                setTimeout(updateHiddenInput, 10);
            }
        });
        input.addEventListener("paste", (e) => {
            e.preventDefault();
            const pasteData = (e.clipboardData || window.clipboardData).getData("text");
            const numbers = pasteData.replace(/\D/g, "");

            if (!numbers) return;
            for (let i = 0; i < numbers.length; i++) {
                let targetIndex = index + i;

                if (targetIndex < inputs.length) {
                    inputs[targetIndex].value = numbers[i];
                    inputs[targetIndex].focus();
                }
            }
            updateHiddenInput();
        });
    });
    function updateHiddenInput() {
        let otp = "";
        inputs.forEach((input) => {
            otp += input.value;
        });
        if (hiddenInput) hiddenInput.value = otp;
    }
});