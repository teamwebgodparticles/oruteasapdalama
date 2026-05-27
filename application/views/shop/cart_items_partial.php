<?php if ($this->cart->total_items() > 0): ?>
    <ul class="list-unstyled flex-grow-1 overflow-auto" style="max-height: 70vh;">
        <?php foreach ($this->cart->contents() as $items): ?>
            <li class="d-flex align-items-center mb-3 pb-3 border-bottom">
                <div class="flex-shrink-0 me-3">
                    <img src="<?= base_url($items['options']['image']); ?>" class="rounded"
                        style="width: 70px; height: 70px; object-fit: cover;">
                </div>
                <div class="flex-grow-1">
                    <h6 class="mb-1 alt-font text-dark-gray" style="font-size: 15px; line-height:1.2;">
                        <?= $items['name']; ?>
                    </h6>
                    <small class="text-muted d-block mb-1">
                        <?= $items['qty']; ?> x ₹<?= number_format($items['price']); ?>
                    </small>
                </div>
                <a href="javascript:void(0);" class="remove-cart-item text-danger ms-2"
                    data-rowid="<?= $items['rowid']; ?>">
                    <i class="feather icon-feather-x-circle fs-18"></i>
                </a>
            </li>
        <?php endforeach; ?>
    </ul>
    <?php
    $coupon       = $this->session->userdata('coupon');
    $applied_code = $coupon['code'] ?? null;
    ?>
    <?php if (!empty($available_coupons)): ?>
        <div class="copoun mt-2">
            <h6 class="text-dark-gray alt-font mb-1 fs-20">Available Coupons For You</h6>
            <div class="col-12 col-md-12 col-lg-12">
                <?php foreach ($available_coupons as $c): ?>
                    <?php $is_applied = (!empty($applied_code) && trim($applied_code) === trim($c->code)); ?>
                    <div class="mb-3">
                        <div class="coupon">
                            <div class="left">
                                <div class="bg-black rounded-circle d-flex align-items-center justify-content-center">
                                    <i class="fa-solid fa-percent p-5px" style="color:#FFD43B;"></i>
                                </div>
                            </div>
                            <div class="center">
                                <div class="p-4">
                                    <h2 class="fs-20 lh-20 mb-10px">
                                        <?= html_escape($c->code); ?>
                                    </h2>
                                    <small class="fs-13 lh-20 d-block mb-1">
                                        <?php
                                        if ($c->discount_type === 'percentage') {
                                            echo 'Use code: ' . html_escape($c->code) .
                                                ' and get ' . (float)$c->discount_value . '% off';
                                        } else {
                                            echo 'Use code: ' . html_escape($c->code) .
                                                ' and get ₹' . number_format($c->discount_value) . ' off';
                                        }
                                        ?>
                                    </small>
                                </div>
                            </div>
                            <div class="right">
                                <button class="btn btn-rounded btn-box-shadow px-10px py-5px bg-red text-white" style="font-size: 11px;" disabled>
                                    Applied
                                </button>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    <?php endif; ?>
    <div class="mt-auto pt-3 border-top">
        <?php
        $subtotal = $this->cart->total();
        $shipping = 100;
        $discount = $coupon['discount'] ?? 0;
        $total = ($subtotal - $discount) + $shipping;
        ?>
        <div class="d-flex justify-content-between mb-2 alt-font">
            <span class="text-muted">Subtotal:</span>
            <span class="fw-600">₹<?= number_format($subtotal); ?></span>
        </div>
        <?php if (!empty($discount)): ?>
            <div class="d-flex justify-content-between mb-2 alt-font text-success">
                <span class="text-muted">
                    Coupon Discount
                    <?php if (!empty($coupon['code'])): ?>
                        (<?= html_escape($coupon['code']); ?>)
                    <?php endif; ?>
                    :
                </span>
                <span class="fw-600">- ₹<?= number_format($discount); ?></span>
            </div>
        <?php endif; ?>
        <div class="d-flex justify-content-between mb-2 alt-font">
            <span class="text-muted">Shipping:</span>
            <span class="fw-600">₹<?= number_format($shipping); ?></span>
        </div>
        <div class="d-flex justify-content-between mb-4 alt-font">
            <span class="fs-18 fw-700 text-dark-gray">Total:</span>
            <span class="fs-18 fw-700 text-dark-gray">
                ₹<?= number_format($total); ?>
            </span>
        </div>
        <div class="d-grid gap-2">
            <a href="<?= base_url('shop/checkout'); ?>" class="btn btn-medium btn-box-shadow bg-red text-white">
                Checkout Now
            </a>
            <a href="javascript:void(0);" class="btn btn-medium btn-transparent-dark-gray border border-1 clear-cart-btn">
                Clear Cart
            </a>
        </div>
    </div>
<?php else: ?>
    <div class="d-flex flex-column align-items-center justify-content-center h-100 text-center">
        <i class="feather icon-feather-shopping-cart fs-50 text-gray mb-3 opacity-5"></i>
        <h6 class="text-dark-gray alt-font mb-1">Your cart is empty</h6>
        <p class="mb-4 text-muted small">Looks like you haven't added anything yet.</p>
        <a href="<?= base_url('shop'); ?>" class="btn btn-small btn-rounded btn-box-shadow bg-red text-white">
            Start Shopping
        </a>
    </div>
<?php endif; ?>