<section class="pt-0 pb-0 top-space-margin h-200px bg-very-light-gray position-relative overflow-hidden">
    <div class="container h-100">
        <div class="row h-100 align-items-center justify-content-center">
            <div class="col-lg-6 col-md-8 position-relative text-center" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 200, "easing": "easeOutQuad" }'>
                <h1 class="alt-font fs-50 fw-600 text-capitalize text-base-color mb-0">Checkout</h1>
                <ol class="breadcrumb justify-content-center mt-3 mb-0">
                    <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>" class="text-base-color">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Checkout</li>
                </ol>
            </div>
        </div>
    </div>
</section>

<section class="pt-4 pb-4 position-relative overflow-hidden">
    <div class="container">
        <div class="checkout-container bg-white box-shadow border-radius-10px p-20px">
            <div class="row">
                <div class="col-12 col-lg-8">
                    <h2 class="alt-font fs-30 fw-700 mb-4 text-dark-gray text-left">Participant Details</h2>
                    <h4 class="alt-font fs-22 fw-500 text-black"><?php echo html_escape($event_title); ?></h4>
                </div>
                <div class="col-12 col-lg-4">
                    <div class="price-summary border p-10px">
                        <h3 class="alt-font fs-18 text-dark-gray mb-0 fw-600">
                            Total Amount: &#8377; <span id="checkout_final_price"><?php echo number_format($final_price, 2); ?></span> /-
                            <?php $discount_amount = $original_price - $final_price;
                            if ($discount_amount > 0):
                            ?>
                                <del class="fs-16 text-dark-gray ms-2">&#8377;<?php echo number_format($original_price, 2); ?> /-</del>
                            <?php endif; ?>
                        </h3>
                        <?php
                        if (!empty($applied_coupon) && $discount_amount > 0):
                        ?>
                            <p class="fs-14 mb-0 text-black fw-600 mb-0 bg-base-color p-10px">
                                <span class="text-green">Coupon :</span> <?php echo html_escape($applied_coupon); ?>
                                |
                                <span class="text-green">Discount : </span>&#8377;<?php echo number_format($discount_amount, 2); ?>
                            </p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <hr class="m-20px">
            <form id="participants-form"
                data-csrf-name="<?php echo $this->security->get_csrf_token_name(); ?>"
                data-csrf-hash="<?php echo $this->security->get_csrf_hash(); ?>"
                data-create-order-url="<?php echo site_url('checkout/create_order'); ?>"
                data-process-payment-url="<?php echo site_url('checkout/process_payment'); ?>">
                <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">
                <input type="hidden" name="event_id" value="<?php echo $event_id; ?>">
                <input type="hidden" name="selected_slot_id" value="<?php echo $slot_id; ?>">
                <input type="hidden" name="ticket_quantity" value="<?php echo $ticket_quantity; ?>">
                <input type="hidden" name="initial_total_price" value="<?php echo $original_price; ?>">
                <input type="hidden" name="final_total_price" value="<?php echo $final_price; ?>">
                <input type="hidden" name="applied_coupon_code" value="<?php echo $applied_coupon; ?>">
                <div id="participant-forms-container">
                    <?php for ($i = 0; $i < $ticket_quantity; $i++): ?>
                        <div class="person-form-section mb-4 p-3 border rounded">
                            <h4 class="alt-font mb-0 fs-22 fw-500 text-black">Person <?php echo $i + 1; ?></h4>
                            <div class="row ps-20px pe-20px mb-0">
                                <div class="col-12 col-lg-3 mb-0">
                                    <label class="text-dark-gray mb-10px fw-500 fs-15 fw-600">Name<span class="text-red">*</span></label>
                                    <input class="mb-10px form-control checkout-required" type="text" name="participants[<?php echo $i; ?>][name]" placeholder="Enter Name" required>
                                </div>
                                <div class="col-12 col-lg-3 mb-0">
                                    <label class="text-dark-gray mb-10px fw-500 fs-15 fw-600">Email<span class="text-red">*</span></label>
                                    <input class="mb-10px form-control checkout-required" type="email" name="participants[<?php echo $i; ?>][email]" placeholder="Enter email" required>
                                </div>
                                <div class="col-12 col-lg-3 mb-0">
                                    <label class="text-dark-gray mb-10px fw-500 fs-15 fw-600">Phone No<span class="text-red">*</span></label>
                                    <input class="mb-10px form-control checkout-required checkout-phone" type="tel" name="participants[<?php echo $i; ?>][number]" placeholder="Enter 10 Digit Mobile No." required>
                                </div>
                                <div class="col-12 col-lg-3 mb-0">
                                    <label class="text-dark-gray mb-10px fw-500 fs-15 fw-600">
                                        Preference<span class="text-red">*</span>
                                    </label>
                                    <div class="select mb-10px">
                                        <select class="form-control checkout-required"
                                            name="participants[<?php echo $i; ?>][preference]"
                                            aria-label="select-preference" required>
                                            <option value="" selected disabled>Select Preference</option>
                                            <option value="speaker">Speaker</option>
                                            <option value="listener">Listener</option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-12 col-lg-3 mb-0">
                                    <label class="text-dark-gray mb-10px fw-500 fs-15 fw-600">Instagram Account</label>
                                    <input class="mb-10px form-control" type="text" name="participants[<?php echo $i; ?>][instagram]" placeholder="@username">
                                </div>
                                <div class="col-12 col-lg-9 mb-0">
                                    <label class="text-dark-gray mb-10px fw-500 fs-15 fw-600">Consent for Photography and Videography</label>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" name="participants[<?php echo $i; ?>][photo_consent]" id="photo_consent_<?php echo $i; ?>" value="yes">
                                        <label class="form-check-label text-dark-gray fs-13" for="photo_consent_<?php echo $i; ?>">
                                            I agree to be photographed during the event.
                                        </label>
                                    </div>
                                    <div class="form-check form-check-inline">
                                        <input class="form-check-input" type="checkbox" name="participants[<?php echo $i; ?>][video_consent]" id="video_consent_<?php echo $i; ?>" value="yes">
                                        <label class="form-check-label text-dark-gray fs-13" for="video_consent_<?php echo $i; ?>">
                                            I agree to be videographed during the event.
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endfor; ?>
                </div>
                <div id="form-errors" class="alert alert-danger" style="display:none;"></div>
                <div class="d-flex justify-content-end">
                    <button type="button" id="make-payment-btn" class="btn btn-small btn-rounded btn-box-shadow bg-red text-white d-flex align-items-center justify-content-center" disabled>
                        Make Payment
                    </button>
                </div>
            </form>
        </div>
    </div>
</section>