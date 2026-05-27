$(document).ready(function () {

    /* ======================================================
       GLOBAL CONFIG
    ====================================================== */
    var configContainer = $('#global-cart-config');
    if (configContainer.length === 0) configContainer = $('#shop-container');
    if (configContainer.length === 0) return;

    var csrfName = configContainer.data('csrf-name');
    var csrfHash = configContainer.data('csrf-hash');

    var addCartUrl = configContainer.data('add-cart-url');
    var removeUrl = configContainer.data('remove-item-url');
    var clearUrl = configContainer.data('clear-cart-url');


    /* ======================================================
       TOAST
    ====================================================== */
    function showToast(msg, isError = false) {

        var x = document.getElementById("snackbar");

        if (!x) {
            $('body').append('<div id="snackbar"></div>');
            x = document.getElementById("snackbar");
        }

        x.innerText = msg;
        x.style.backgroundColor = isError ? "#dc3545" : "#28a745";
        x.className = "show";

        setTimeout(function () {
            x.className = x.className.replace("show", "");
        }, 3000);
    }


    /* ======================================================
       CART UI UPDATE
    ====================================================== */
    function updateCartUI(res) {

        csrfHash = res.new_csrf_hash;

        if (res.cart_html) {
            $('#cartBodyContent').html(res.cart_html);
        }

        if (res.cart_count !== undefined) {
            $('.cart-count').text(res.cart_count);
        }

        var el = document.getElementById("cartCanvas");
        if (el) {
            var off = bootstrap.Offcanvas.getInstance(el) || new bootstrap.Offcanvas(el);
            off.show();
        }
    }


    /* ======================================================
       QUANTITY CONTROLS (CLEAN — NO THEME CONFLICT)
    ====================================================== */

    $(document).on('click', '.qty-plus-custom', function (e) {

        e.preventDefault();

        let $input = $(this).siblings('.qty-text');

        let val = parseInt($input.val(), 10);
        if (isNaN(val) || val < 1) val = 1;

        $input.val(val + 1);
    });


    $(document).on('click', '.qty-minus-custom', function (e) {

        e.preventDefault();

        let $input = $(this).siblings('.qty-text');

        let val = parseInt($input.val(), 10);
        if (isNaN(val) || val <= 1) val = 1;
        else val--;

        $input.val(val);
    });

    /* ======================================================
       ADD TO CART
    ====================================================== */
    $(document)
        .off('click.addcart', '.add-to-cart-btn')
        .on('click.addcart', '.add-to-cart-btn', function (e) {
            e.preventDefault();

            let btn = $(this);
            let productId = btn.data('product-id');
            let originalText = btn.text();

            let qtyInput = $('#qty_' + productId);
            let qty = parseInt(qtyInput.val(), 10) || 1;

            if (qty < 1) qty = 1;

            btn.prop('disabled', true).text('Adding...');

            $.ajax({
                url: addCartUrl,
                type: 'POST',
                dataType: 'json',
                data: {
                    product_id: productId,
                    qty: qty,
                    [csrfName]: csrfHash
                },

                success: function (res) {

                    if (res.status === 'success') {
                        updateCartUI(res);
                        showToast(res.message);
                    } else {
                        showToast(res.message, true);
                        csrfHash = res.new_csrf_hash;
                    }

                    btn.prop('disabled', false).text(originalText);
                },

                error: function () {
                    showToast("Server Error. Try again", true);
                    btn.prop('disabled', false).text(originalText);
                }
            });

        });



    /* ======================================================
       REMOVE ITEM
    ====================================================== */
    $(document)
        .off('click.remove', '.remove-cart-item')
        .on('click.remove', '.remove-cart-item', function () {

            let rowid = $(this).data('rowid');

            $.ajax({
                url: removeUrl,
                type: 'POST',
                dataType: 'json',
                data: {
                    rowid: rowid,
                    [csrfName]: csrfHash
                },

                success: function (res) {
                    updateCartUI(res);
                    showToast("Item removed");
                }
            });

        });



    /* ======================================================
       CLEAR CART
    ====================================================== */
    $(document)
        .off('click.clear', '.clear-cart-btn')
        .on('click.clear', '.clear-cart-btn', function () {

            $.ajax({
                url: clearUrl,
                type: 'POST',
                dataType: 'json',
                data: {
                    [csrfName]: csrfHash
                },

                success: function (res) {
                    if (res.status === 'success') {
                        updateCartUI(res);
                        showToast(res.message);
                    }
                }
            });

        });



    /* ======================================================
       CHECKOUT + RAZORPAY PAYMENT
    ====================================================== */
    if ($('#checkout-container').length) {

        console.log("Shop Checkout JS Loaded");

        var container = $('#checkout-container');

        var checkoutCsrfName = container.data('csrf-name');
        var checkoutCsrfHash = container.data('csrf-hash');

        var createOrderUrl = container.data('create-order-url');
        var processPaymentUrl = container.data('process-payment-url');

        $('#place-order-btn').on('click', function () {

            console.log("Place Order Clicked");

            var btn = $(this);
            var form = $('#shop-checkout-form');
            var isValid = true;

            // FORM VALIDATION
            form.find('.required').each(function () {

                if ($(this).val().trim() === '') {
                    $(this).addClass('is-invalid');
                    isValid = false;
                } else {
                    $(this).removeClass('is-invalid');
                }

            });

            if (!isValid) {
                $('#shop-error-msg')
                    .text('Please fill in all required fields.')
                    .show();
                return;
            }

            btn.prop('disabled', true).text('Processing...');
            $('#shop-error-msg').hide();

            var formData = form.serialize();
            formData += '&' + checkoutCsrfName + '=' + checkoutCsrfHash;

            // CREATE RAZORPAY ORDER
            $.ajax({

                url: createOrderUrl,
                type: 'POST',
                data: formData,
                dataType: 'json',

                success: function (res) {

                    console.log("Checkout AJAX Success:", res);

                    checkoutCsrfHash = res.new_csrf_hash;

                    if (res.status !== 'success') {

                        $('#shop-error-msg')
                            .text(res.message || "Error creating payment.")
                            .show();

                        btn.prop('disabled', false).text('Place Order & Pay');
                        return;
                    }

                    try {

                        // 👉 Get customer values from form
                        var name = form.find('input[name="first_name"]').val() + ' ' +
                            form.find('input[name="last_name"]').val();

                        var email = form.find('input[name="email"]').val();
                        var phone = form.find('input[name="phone"]').val();

                        var options = {

                            key: res.key,
                            amount: res.amount,
                            currency: "INR",
                            name: "Oru Tea Sapdalama",
                            description: "Shop Order",
                            order_id: res.razorpay_order_id,

                            prefill: {
                                name: name,
                                email: email,
                                contact: phone
                            },

                            handler: function (response) {

                                // SUBMIT PAYMENT DATA TO VERIFY ENDPOINT
                                var payForm = $('<form>', {
                                    method: 'POST',
                                    action: processPaymentUrl   // 🔥 shop/verify_payment
                                });

                                payForm.append('<input type="hidden" name="razorpay_payment_id" value="' + response.razorpay_payment_id + '">');
                                payForm.append('<input type="hidden" name="razorpay_order_id" value="' + response.razorpay_order_id + '">');
                                payForm.append('<input type="hidden" name="razorpay_signature" value="' + response.razorpay_signature + '">');

                                payForm.append('<input type="hidden" name="' + checkoutCsrfName + '" value="' + checkoutCsrfHash + '">');

                                $('body').append(payForm);
                                payForm.submit();

                            },

                            theme: { color: "#4B2533" }
                        };

                        var rzp = new Razorpay(options);

                        rzp.on('payment.failed', function (response) {

                            console.error("Payment Failed", response.error);

                            alert('Payment Failed: ' + response.error.description);

                            btn.prop('disabled', false).text('Place Order & Pay');

                        });

                        rzp.open();

                    }
                    catch (e) {

                        console.error("Razorpay Init Error:", e);
                        alert("Error initializing Razorpay.");

                        btn.prop('disabled', false).text('Place Order & Pay');

                    }
                },

                error: function () {

                    console.error("Checkout AJAX Error");

                    $('#shop-error-msg')
                        .text('Server error. Please try again.')
                        .show();

                    btn.prop('disabled', false).text('Place Order & Pay');
                }
            });

        });

    }
});
