if ($('#event-data').length) {
    $(document).ready(function () {
        var eventData = $('#event-data');
        var calcUrl = eventData.data('calculate-price-url');
        var eventId = eventData.data('event-id');
        var basePrice = parseFloat(eventData.data('event-price'));
        var csrfName = eventData.data('csrf-name');
        var csrfHash = eventData.data('csrf-hash');
        var qtyInput = $('#ticket_quantity');
        var maxTicketsAvailable = parseInt(qtyInput.attr('max'));
        var appliedCoupon = null;

        function findBestCoupon(quantity) {
            var bestCouponCode = null;
            var maxDiscount = 0;
            var subtotal = basePrice * quantity;
            $('.coupon-item-display').each(function () {
                var $coupon = $(this);
                var code = $coupon.data('coupon-code');
                var minTickets = parseInt($coupon.data('coupon-min-tickets')) || 1;
                var maxTicketsData = $coupon.data('coupon-max-tickets');
                var maxTickets = maxTicketsData ? parseInt(maxTicketsData) : Infinity;
                var isExhausted = $coupon.data('coupon-globally-exhausted') === true;
                var discountType = $coupon.data('discount-type');
                var discountValue = parseFloat($coupon.data('discount-value'));
                if (!isExhausted && quantity >= minTickets && quantity <= maxTickets) {
                    var currentDiscount = 0;
                    if (discountType === 'percentage') {
                        currentDiscount = (subtotal * discountValue) / 100;
                    } else {
                        currentDiscount = discountValue * quantity;
                    }
                    if (currentDiscount > maxDiscount) {
                        maxDiscount = currentDiscount;
                        bestCouponCode = code;
                    }
                }
            });
            return bestCouponCode;
        }

        function updateCouponAvailability() {
            var currentQty = parseInt(qtyInput.val());
            var anAppAlreadyExists = (appliedCoupon !== null);

            $('.coupon-item-display').each(function () {
                var $coupon = $(this);
                var $button = $coupon.find('.apply-coupon-btn');

                var code = $coupon.data('coupon-code');
                var minTickets = parseInt($coupon.data('coupon-min-tickets')) || 1;
                var maxTicketsData = $coupon.data('coupon-max-tickets');
                var maxTickets = maxTicketsData ? parseInt(maxTicketsData) : Infinity;
                var isExhausted = $coupon.data('coupon-globally-exhausted') === true;

                $coupon.removeClass('coupon-disabled');
                $button.removeClass('applied');

                if (isExhausted) {
                    $button.text('Exhausted').prop('disabled', true);
                    $coupon.addClass('coupon-disabled');

                } else if (anAppAlreadyExists && code === appliedCoupon) {
                    $button.text('Applied').prop('disabled', false).addClass('applied');

                } else if (currentQty < minTickets || currentQty > maxTickets) {
                    $button.text('Apply').prop('disabled', true);

                } else {
                    $button.text('Apply').prop('disabled', false);
                }
            });
        }

        function calculateAndUpdatePrice(callback) {
            var quantity = parseInt(qtyInput.val());
            $('#display_final_price').text('...');
            var postData = {
                event_id: eventId,
                quantity: quantity,
                coupon_code: appliedCoupon,
                base_price: basePrice
            };
            postData[csrfName] = csrfHash;
            $.ajax({
                url: calcUrl,
                type: 'POST',
                data: postData,
                dataType: 'json',
                success: function (response) {
                    csrfHash = response.new_csrf_hash || csrfHash;
                    $('#display_original_total_price').text(response.original_total.toFixed(2));
                    $('#display_final_price').text(response.final_price.toFixed(2));
                    if (response.discount > 0) {
                        $('#discount_badge').show();
                        $('#display_original_total_price').parent().show();
                        $('#discount_message').text(response.message).css('color', 'green');
                    } else {
                        $('#discount_badge').hide();
                        $('#display_original_total_price').parent().hide();
                        if (appliedCoupon && response.message) {
                            $('#discount_badge').show();
                            $('#discount_message').text(response.message).css('color', 'red');
                        }
                    }
                    $('#checkout-quantity').val(quantity);
                    $('#checkout-original-price').val(response.original_total);
                    $('#checkout-final-price').val(response.final_price);
                    $('#checkout-coupon').val(appliedCoupon);
                    if (typeof callback === 'function') {
                        callback();
                    }
                },
                error: function (jqXHR, textStatus, errorThrown) {
                    console.error("AJAX Error: ", textStatus, errorThrown);
                    alert('Error calculating price. Please check console and try again.');
                    $('#display_final_price').text((basePrice * quantity).toFixed(2));
                }
            });
        }

        $('.qty-plus').off('click').on('click', function () {
            var currentQty = parseInt(qtyInput.val());
            if (currentQty < maxTicketsAvailable) {
                var newQty = currentQty + 1;
                qtyInput.val(newQty);
                appliedCoupon = findBestCoupon(newQty);
                calculateAndUpdatePrice();
                updateCouponAvailability();
            }
        });

        $('.qty-minus').off('click').on('click', function () {
            var currentQty = parseInt(qtyInput.val());
            if (currentQty > 1) {
                var newQty = currentQty - 1;
                qtyInput.val(newQty);
                appliedCoupon = findBestCoupon(newQty);
                calculateAndUpdatePrice();
                updateCouponAvailability();
            }
        });

        $('#coupon-list-container').off('click', '.apply-coupon-btn').on('click', '.apply-coupon-btn', function () {
            var $thisButton = $(this);
            var couponCode = $thisButton.data('coupon-code-btn');
            if ($thisButton.hasClass('applied')) {
                appliedCoupon = null;
            } else {
                appliedCoupon = couponCode;
            }
            calculateAndUpdatePrice();
            updateCouponAvailability();
        });

        $('#display_original_total_price').parent().hide();
        $('#discount_badge').hide();

        appliedCoupon = findBestCoupon(parseInt(qtyInput.val()));
        calculateAndUpdatePrice();
        updateCouponAvailability();

        $('#proceedToCheckoutBtn').off('click').on('click', function () {
            calculateAndUpdatePrice(function () {
                $('#checkout-form').submit();
            });
        });
        calculateAndUpdatePrice();
        updateCouponAvailability();
    });

}

$('input[name="user_type"]').on('change', function () {
    if (this.value === 'ots') {
        $('.final-price, .copoun-code, #proceedToCheckoutBtn').hide();
        $('#otsReserveBtn').show();
    } else {
        $('.final-price, .copoun-code, #proceedToCheckoutBtn').show();
        $('#otsReserveBtn').hide();
    }
});
