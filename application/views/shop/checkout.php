<div id="snackbar"></div>
<section class="pt-0 pb-0 top-space-margin h-200px bg-very-light-gray position-relative overflow-hidden">
    <div class="container h-100">
        <div class="row h-100 align-items-center justify-content-center">
            <div class="col-lg-6 col-md-8 position-relative text-center">
                <h1 class="alt-font fs-50 fw-600 text-capitalize text-base-color mb-0">Checkout</h1>
                <ol class="breadcrumb justify-content-center mt-3 mb-0">
                    <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>" class="text-base-color">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Checkout</li>
                </ol>
            </div>
        </div>
    </div>
</section>
<section class="pt-40px pb-40px position-relative overflow-hidden">
    <div class="container">
        <div id="checkout-container"
            data-csrf-name="<?= $this->security->get_csrf_token_name(); ?>"
            data-csrf-hash="<?= $this->security->get_csrf_hash(); ?>"
            data-create-order-url="<?= site_url('shop/create_order'); ?>"
            data-process-payment-url="<?= site_url('shop/process_payment'); ?>">
            <div class="row">
                <div class="col-lg-8">
                    <h4 class="alt-font fs-30 fw-800 text-very-light-gray mb-30px">Billing and Shipping Details</h4>
                    <form id="shop-checkout-form">
                        <?php
                        $full_name = $user->name ?? '';
                        $parts = explode(' ', $full_name, 2);
                        $fname_val = $parts[0] ?? '';
                        $lname_val = $parts[1] ?? '';
                        ?>
                        <div class="row">
                            <div class="col-12 col-md-6 mb-20px">
                                <label class="mb-10px">First Name <span class="text-red">*</span></label>
                                <input class="border-radius-4px input-small required" type="text" name="first_name" value="<?php echo $fname_val; ?>" required>
                            </div>
                            <div class="col-12 col-md-6 mb-20px">
                                <label class="mb-10px">Last Name <span class="text-red">*</span></label>
                                <input class="border-radius-4px input-small required" type="text" name="last_name" value="<?php echo $lname_val; ?>" required>
                            </div>

                            <div class="col-12 col-md-6 mb-20px">
                                <label class="mb-10px">Phone Number <span class="text-red">*</span></label>
                                <input class="border-radius-4px input-small required checkout-phone" type="tel" name="phone" value="<?php echo $user->phone ?? ''; ?>" maxlength="10" required>
                            </div>
                            <div class="col-12 col-md-6 mb-20px">
                                <label class="mb-10px">Email Address <span class="text-red">*</span></label>
                                <input class="border-radius-4px input-small required" type="email" name="email" value="<?php echo $user->email ?? ''; ?>" required>
                            </div>

                            <div class="col-12 col-md-12 mb-20px">
                                <label class="mb-10px">Complete Address <span class="text-red">*</span></label>
                                <textarea class="border-radius-4px input-small mb-20px required" name="address" rows="3" placeholder="House number, street name, area" required></textarea>
                            </div>

                            <div class="col-12 col-md-6 mb-20px">
                                <label class="mb-10px">Town / City <span class="text-red">*</span></label>
                                <input class="border-radius-4px input-small required" type="text" name="city" required>
                            </div>
                            <div class="col-12 col-md-6 mb-20px">
                                <label class="mb-10px">State <span class="text-red">*</span></label>
                                <input class="border-radius-4px input-small required" type="text" name="state" required>
                            </div>

                            <div class="col-12 col-md-6 mb-20px">
                                <label class="mb-10px">Pincode <span class="text-red">*</span></label>
                                <input class="border-radius-4px input-small required" type="text" name="pincode" maxlength="6" required>
                            </div>
                            <div class="col-12 col-md-6 mb-20px">
                                <label class="mb-10px">Country</label>
                                <input class="border-radius-4px input-small bg-light-gray" type="text" name="country" value="India" readonly>
                            </div>
                        </div>
                    </form>
                </div>
                <div class="col-lg-4">
                    <div class="bg-base-color border-radius-6px p-20px your-order-box">
                        <span class="fs-26 alt-font fw-600 text-dark-gray mb-5px d-block">Your order</span>
                        <table class="w-100 total-price-table your-order-table">
                            <tbody>
                                <tr>
                                    <th class="w-60 lg-w-55 xs-w-50 fw-600 text-dark-gray alt-font">Product</th>
                                    <td class="fw-600 text-dark-gray alt-font text-end">Total</td>
                                </tr>
                                <?php foreach ($cart_items as $item): ?>
                                    <tr>
                                        <td>
                                            <p class="fw-500 mb-0">
                                                <?= html_escape($item['name']); ?>
                                                <span class="text-medium-gray fs-13">x <?= $item['qty']; ?></span>
                                            </p>
                                        </td>
                                        <td class="text-end">
                                            ₹<?= number_format($item['subtotal']); ?>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                                <tr>
                                    <th>Subtotal</th>
                                    <td class="text-end">
                                        ₹<?= number_format($subtotal); ?>
                                    </td>
                                </tr>
                                <?php if (!empty($discount)): ?>
                                    <tr class="discount">
                                        <th>
                                            Coupon Discount
                                            <?php if (!empty($coupon['code'])): ?>
                                                (<?= html_escape($coupon['code']); ?>)
                                            <?php endif; ?>
                                        </th>
                                        <td class="text-end text-success">
                                            - ₹<?= number_format($discount); ?>
                                        </td>
                                    </tr>
                                <?php endif; ?>
                                <tr>
                                    <th>Shipping</th>
                                    <td class="text-end">
                                        ₹<?= number_format($delivery_charge); ?>
                                    </td>
                                </tr>
                                <tr>
                                    <th>Total</th>
                                    <td class="text-end">
                                        <h6 class="fw-700 mb-0">
                                            ₹<?= number_format($total_amount); ?>
                                        </h6>
                                    </td>
                                </tr>

                            </tbody>
                        </table>
                        <label class="mb-5px mt-20px">
                            <input class="d-inline w-auto me-5px mb-0 p-0" type="radio" name="payment-option" checked>
                            <span class="d-inline-block text-dark-gray fw-500">Razorpay </span>
                        </label>
                        <p class="fs-14 lh-26 mt-10px">
                            Your personal data will be used to process your order, support your experience throughout this website, and for other purposes described in our <a class="text-decoration-line-bottom text-dark-gray fw-500" href="#">privacy policy.</a>
                        </p>
                        <div class="position-relative terms-condition-box text-start d-flex align-items-center mb-20px">
                            <label>
                                <input type="checkbox" name="terms_condition" id="terms_condition3" value="1" class="terms-condition check-box align-middle">
                                <span class="box fs-14 lh-24">I have agree to the website <a href="<?= base_url('terms-and-conditions'); ?>" class="text-decoration-line-bottom nav-link d-inline">terms and conditions.</a></span>
                            </label>
                        </div>
                        <button type="button" id="place-order-btn" class="btn btn-small btn-rounded btn-box-shadow bg-red text-white mt-10px w-100">
                            Place order
                        </button>
                        <div id="shop-error-msg" class="text-red fs-14 mt-2 text-center" style="display:none; font-weight: 600;"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<style>
    .is-invalid {
        border: 1px solid #dc3545 !important;
    }

    .your-order-box .total-price-table th,
    .your-order-box .total-price-table td {
        border-bottom: 1px solid #e4e4e4;
        padding: 15px 0;
    }

    .your-order-box .total-price-table tr:last-child th,
    .your-order-box .total-price-table tr:last-child td {
        border-bottom: 0;
    }
</style>