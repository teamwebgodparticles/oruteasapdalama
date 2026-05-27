$(document).ready(function () {
    const $form = $('#participants-form');
    if ($form.length) {
        const $paymentButton = $('#make-payment-btn');
        const $requiredInputs = $form.find('.checkout-required');
        let csrfName = $form.data('csrf-name');
        let csrfHash = $form.data('csrf-hash');
        const createOrderUrl = $form.data('create-order-url');
        const processPaymentUrl = $form.data('process-payment-url');
        function checkFormValidity() {
            let isFormValid = true;
            const indianPhoneRegex = /^[6-9]\d{9}$/;

            let emails = [];
            let phones = [];

            // Reset all invalid states
            $requiredInputs.removeClass('is-invalid');

            $form.find('.person-form-section').each(function () {
                const $section = $(this);

                const $emailInput = $section.find('input[type="email"]');
                const $phoneInput = $section.find('.checkout-phone');

                const email = $emailInput.val().trim().toLowerCase();
                const phone = $phoneInput.val().trim();

                // Required validation
                $section.find('.checkout-required').each(function () {
                    const $input = $(this);
                    let isFieldValid = true;

                    if (!$input.val()) {
                        isFormValid = false;
                        isFieldValid = false;
                    }

                    if (isFieldValid && $input.hasClass('checkout-phone')) {
                        if (!indianPhoneRegex.test($input.val())) {
                            isFormValid = false;
                            isFieldValid = false;
                        }
                    }

                    if (!isFieldValid) {
                        $input.addClass('is-invalid');
                    }
                });

                // ✅ Duplicate Email Check
                if (email) {
                    if (emails.includes(email)) {
                        isFormValid = false;
                        $emailInput.addClass('is-invalid');
                        $('#form-errors').text('Duplicate email not allowed.').show();
                    }
                    emails.push(email);
                }

                // ✅ Duplicate Phone Check
                if (phone) {
                    if (phones.includes(phone)) {
                        isFormValid = false;
                        $phoneInput.addClass('is-invalid');
                        $('#form-errors').text('Duplicate phone number not allowed.').show();
                    }
                    phones.push(phone);
                }
            });

            // Hide error if valid
            if (isFormValid) {
                $('#form-errors').hide();
            }

            // Final button control
            $paymentButton.prop('disabled', !isFormValid);
        }
        $requiredInputs.on('keyup change', function () {
            checkFormValidity();
        });
        checkFormValidity();
        $('#make-payment-btn').on('click', function (e) {
            e.preventDefault();
            var $thisButton = $(this);
            $thisButton.text('Please wait...').prop('disabled', true);
            var formData = $form.serialize();
            $.ajax({
                url: createOrderUrl,
                type: 'POST',
                data: formData,
                dataType: 'json',
                // success: function (response) {
                //     csrfHash = response.new_csrf_hash || csrfHash;
                //     if (response.success == true) {
                //         openRazorpayPopup(response);
                //     } else {
                //         $('#form-errors').text(response.message).show();
                //         $thisButton.text('Make Payment');
                //         checkFormValidity();
                //     }
                // },
                success: function (response) {
                    if (response.redirect) {
                        window.location.href = response.redirect;
                        return;
                    }
                    csrfHash = response.new_csrf_hash || csrfHash;
                    if (response.success == true) {
                        openRazorpayPopup(response);
                    } else {
                        $('#form-errors').text(response.message).show();
                        $thisButton.text('Make Payment');
                        checkFormValidity();
                    }
                },
                error: function () {
                    $('#form-errors').text('Could not connect to server. Please try again.').show();
                    $thisButton.text('Make Payment');
                    checkFormValidity();
                }
            });
        });
        function openRazorpayPopup(data) {
            var options = {
                "key": data.key,
                "amount": data.amount,
                "currency": "INR",
                "name": data.display_name,
                "description": data.event_title,
                "image": data.display_image,
                "order_id": data.order_id,
                "handler": function (response) {
                    var form = $('<form>', {
                        'method': 'POST',
                        'action': processPaymentUrl
                    });
                    form.append($('<input>', { 'type': 'hidden', 'name': 'razorpay_payment_id', 'value': response.razorpay_payment_id }));
                    form.append($('<input>', { 'type': 'hidden', 'name': 'razorpay_order_id', 'value': response.razorpay_order_id }));
                    form.append($('<input>', { 'type': 'hidden', 'name': 'razorpay_signature', 'value': response.razorpay_signature }));
                    form.append($('<input>', { 'type': 'hidden', 'name': csrfName, 'value': csrfHash }));
                    $('body').append(form);
                    form.submit();
                },
                "prefill": {
                    "name": data.name,
                    "email": data.email,
                    "contact": data.number
                },
                "theme": {
                    "color": data.theme_color
                }
            };

            var rzp = new Razorpay(options);
            rzp.on('payment.failed', function (response) {
                alert('Payment Failed: ' + response.error.description);
                $('#make-payment-btn').text('Make Payment');
                checkFormValidity();
            });
            rzp.open();
        }
    }
});