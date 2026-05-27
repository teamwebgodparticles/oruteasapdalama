<section class="pt-3 pb-2 top-space-margin position-relative overflow-hidden">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-md-12 col-lg-7 col-xxl-7 sm-mb-20px" data-anime='{ "el": "childs", "translateY": [50, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                <div class="mb-20px border-radius-20px overflow-hidden position-relative">
                    <img class="position-relative" src="<?= base_url(); ?><?php echo html_escape($details->event_img); ?>" alt="<?php echo html_escape($details->title); ?>">
                </div>
                <h3 class="fs-30 fw-800 alt-font text-very-light-gray mb-10px">
                    <?php echo html_escape($details->title); ?>
                </h3>
                <?php if (!empty($details->about_the_event)): ?>
                    <h3 class="alt-font fs-22 fw-800 mb-0 text-very-light-gray">
                        About the Event
                    </h3>
                    <div class="text-dark-gray fw-500 fs-16 mb-10px">
                        <?php echo $details->about_the_event; ?>
                    </div>
                <?php endif; ?>
                <?php if (!empty($details->why_you_should_come)): ?>
                    <h3 class="alt-font fs-22 fw-800 mb-10px text-very-light-gray">
                        Why you should come:
                    </h3>
                    <div class="mb-20px">
                        <div style="background-color: #fcf8f0; border-left: 5px solid #ff7b00; padding: 20px;border-radius:20px">
                            <?php if (strpos($details->why_you_should_come, "\n") !== false): ?>
                                <ul class="list-style-04 text-dark-gray fw-500 fs-16 mb-0">
                                    <?php
                                    $items = explode("\n", $details->why_you_should_come);
                                    foreach ($items as $item) {
                                        $trimmed_item = trim($item);
                                        if (!empty($trimmed_item)) {
                                            echo '<li>' . html_escape($trimmed_item) . '</li>';
                                        }
                                    }
                                    ?>
                                </ul>
                            <?php else: ?>
                                <p class="text-dark-gray fw-500 fs-16 mb-0">
                                    <?php echo html_escape($details->why_you_should_come); ?>
                                </p>
                            <?php endif; ?>
                        </div>
                    </div>
                <?php endif; ?>


                <?php if (!empty($details->evening_in_a_nutshell)): ?>
                    <h3 class="alt-font fs-22 fw-800 mb-10px text-very-light-gray">
                        The Evening in a Nutshell
                    </h3>
                    <ul class="list-style-04 text-dark-gray fw-500 fs-16 mb-20px">
                        <?php
                        $nutshell_items = explode("\n", $details->evening_in_a_nutshell);

                        foreach ($nutshell_items as $item) {
                            $trimmed_item = trim($item);
                            if (!empty($trimmed_item)) {
                                echo '<li>' . html_escape($trimmed_item) . '</li>';
                            }
                        }
                        ?>
                    </ul>
                <?php endif; ?>

                <?php if (!empty($details->speaker_or_listener_info)): ?>
                    <h3 class="alt-font fs-22 fw-800 mb-10px text-very-light-gray">
                        Are You a Speaker or a Listener?
                    </h3>
                    <ul class="list-style-04 text-dark-gray fw-500 fs-16 mb-20px">
                        <?php
                        $info_items = explode("\n", $details->speaker_or_listener_info);

                        foreach ($info_items as $item) {
                            $trimmed_item = trim($item);
                            if (!empty($trimmed_item)) {
                                echo '<li>' . html_escape($trimmed_item) . '</li>';
                            }
                        }
                        ?>
                    </ul>
                <?php endif; ?>

                <?php if (!empty($details->terms_and_guidelines)): ?>
                    <h3 class="alt-font fs-22 fw-800 mb-10px text-very-light-gray">
                        Terms & Guidelines:
                    </h3>

                    <ul class="list-style-04 text-dark-gray fw-500 fs-16 mb-20px">
                        <?php
                        $terms_items = explode("\n", $details->terms_and_guidelines);
                        foreach ($terms_items as $item) {
                            $trimmed_item = trim($item);
                            if (!empty($trimmed_item)) {
                                echo '<li>' . html_escape($trimmed_item) . '</li>';
                            }
                        }
                        ?>
                    </ul>
                <?php endif; ?>

            </div>
            <div class="ccol-12 col-md-12 col-lg-5 col-xxl-5 sm-mb-20px text-lg-start text-center bg-white p-20px border-radius-20px">
                <div class=""
                    id="event-data"
                    data-event-id="<?php echo $details->event_id; ?>"
                    data-slot-id="<?php echo $details->slot_id; ?>"
                    data-event-price="<?php echo $details->price; ?>"
                    data-calculate-price-url="<?php echo base_url('booking/calculate_price'); ?>"
                    data-max-tickets-per-booking="10"
                    data-csrf-name="<?php echo $this->security->get_csrf_token_name(); ?>"
                    data-csrf-hash="<?php echo $this->security->get_csrf_hash(); ?>">

                    <h3 class="text-start fs-24 fw-800 alt-font text-very-light-gray mb-5px">
                        <?php echo html_escape($details->title); ?>
                        <span class="primary-font fs-20 fw-600 text-red">(<?php echo html_escape($details->slot_name); ?>)</span>
                    </h3>

                    <div class="notification text-start price second-font my-3 p-20px border-radius-10px">
                        <h3 class="fs-24 text-red mb-0 fw-600">₹
                            <?php echo number_format($details->price, 2); ?> /-
                            <span class="fs-13 text-dark-gray">Per Pass</span>
                        </h3>
                        <?php if ($tickets_available > 0 && $tickets_available <= 10): ?>
                            <p class="fs-13 text-dark-gray mb-0 fw-500">
                                ⚡ Only <?php echo $tickets_available; ?> Pass left – grab yours now!
                            </p>
                        <?php elseif ($tickets_available > 10): ?>
                            <p class="fs-13 text-dark-gray mb-0 fw-500">
                                ⚡ Passes selling fast!
                            </p>
                        <?php else: ?>
                            <p class="fs-13 text-red mb-0 fw-500">
                                Sold Out!
                            </p>
                        <?php endif; ?>
                    </div>

                    <div class="event-details mb-20px text-start">
                        <h4 class="second-font fs-16 alt-font fw-500 text-dark-gray mb-0">
                            <i class="fa-solid fa-location-dot me-5px fs-16 text-very-light-gray"></i>
                            <?php echo html_escape($details->venue); ?>
                        </h4>
<h4 class="second-font fs-16 alt-font fw-500 text-dark-gray mb-0">
    <i class="fa-solid fa-calendar-alt me-5px fs-16 text-very-light-gray"></i>
    <?php echo date('l, M jS Y', strtotime($details->event_date)); ?>
</h4>
                        <h4 class="second-font fs-16 alt-font fw-500 text-dark-gray mb-0">
                            <i class="fa-solid fa-clock me-5px fs-16 text-very-light-gray"></i>
                            Time : <?php echo date('g:i A', strtotime($details->start_time)); ?> - <?php echo date('g:i A', strtotime($details->end_time)); ?>
                        </h4>
                    </div>

                    <div class="map-widget mb-20px text-start">
                        <h3 class="fs-22 fw-800 alt-font text-very-light-gray lh-30 mb-20px">
                            Find Us on Google Maps</h3>
                        <iframe
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3887.4175358708785!2d80.2513735!3d13.009061899999999!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3a52674518fd4e85%3A0xdef16c9afbfe8db6!2sOru%20Tea%20Sapdalama!5e0!3m2!1sen!2sin!4v1756993845852!5m2!1sen!2sin"
                            width="100%"
                            height="100"
                            style="border:0; border-radius:10px;"
                            allowfullscreen=""
                            loading="lazy"
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>

                    <?php
                    $today = date('Y-m-d');
                    $is_event_finished = ($details->event_date < $today);
                    $is_sold_out = ($tickets_available <= 0);
                    $is_closed = ($details->status == 'closed');
                    if ($is_event_finished):
                    ?>
                        <div class="notification border-radius-10px">
                            <div class="sold-out-message text-center p-10px border-radius-5px">
                                <p class="alt-text fs-20 fw-500 text-red">
                                    The event has successfully concluded. Thank you for your interest and support! Stay tuned for our upcoming events!
                                </p>
                            </div>
                        </div>

                    <?php elseif ($is_sold_out): ?>
                        <div class="notification border-radius-10px">
                            <div class="sold-out-message text-center p-10px border-radius-5px">
                                <p class="alt-text fs-20 fw-500 text-red">
                                    Event Sold Out! Unfortunately, this event is sold out. Please check back later for updates or consider attending another event.
                                </p>
                            </div>
                        </div>

                    <?php elseif ($is_closed): ?>
                        <div class="notification border-radius-10px">
                            <div class="sold-out-message text-center p-10px border-radius-5px">
                                <p class="alt-text fs-20 fw-500 text-red">
                                    Bookings for this event are temporarily closed. Please check back later.
                                </p>
                            </div>
                        </div>
                    <?php else: ?>
                        <div class="countdown-wrapper mb-20px border-radius-10px">
                            <div class="countdown-style-01 p-10px z-index-9 d-inline">
                                <p class="text-black text-center fs-18 fw-500">
                                    <img src="<?php echo base_url('assets/images/icons/hourglass.gif'); ?>" class="w-30px" />
                                    Event Starts in
                                </p>
                                <div data-enddate="<?php echo date('Y/m/d H:i:s', strtotime($details->event_date . ' ' . $details->start_time)); ?>" class="countdown justify-content-center"></div>
                            </div>
                        </div>
                        <div class="booking-type-wrapper mb-20px">
                            <p class="fw-600 text-dark-gray alt-font mb-10px">Booking Type</p>
                            <?php if ($member_only_window): ?>
                                <div class="card border-warning mb-3 shadow-sm">
                                    <div class="card-header bg-warning text-dark border-warning d-flex align-items-center">
                                        <span class="me-2">
                                            <i class="fa-solid fa-unlock"></i>
                                        </span>
                                        <span class="fw-bold">Exclusive Access</span>
                                    </div>
                                    <div class="card-body p-0">
                                        <div class="p-3 bg-light small border-bottom fs-22 text-very-light-gray">
                                            This event is open only for OTS Members for the first 24 hours.
                                        </div>
                                        <div class="list-group list-group-flush">
                                            <label class="list-group-item list-group-item-action d-flex align-items-center p-3" style="cursor: pointer; background-color: #fffbf0;">
                                                <input class="form-check-input me-3 d-none" type="radio" name="user_type" value="ots" checked>
                                                <div class="flex-grow-1">
                                                    <div class="fw-600 fs-26 text-very-light-gray">OTS Member</div>
                                                    <div class="small text-muted">Priority Access Applied</div>
                                                </div>
                                            </label>
                                        </div>
                                    </div>
                                </div> <?php else: ?>
                                <div class="booking-toggle">
                                    <label class="booking-option">
                                        <input type="radio" name="user_type" value="normal" checked>
                                        <span class="custom-radio"></span>
                                        <span class="label-text">Regulars</span>
                                    </label>
                                    <!--<label class="booking-option">-->
                                    <!--    <input type="radio" name="user_type" value="ots">-->
                                    <!--    <span class="custom-radio"></span>-->
                                    <!--    <span class="label-text">Members</span>-->
                                    <!--</label>-->
                                </div>
                            <?php endif; ?>
                        </div>
                        <button id="otsReserveBtn"
                            class="btn btn-small btn-rounded btn-box-shadow bg-red text-white w-100"
                            data-bs-toggle="modal"
                            data-bs-target="#otsModal"
                            <?php if (!$member_only_window): ?>style="display:none;" <?php endif; ?>>
                            Reserve Your Seat (OTS Member)
                        </button>
                        <div class="modal fade" id="otsModal" tabindex="-1" aria-hidden="true">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="text-start fs-24 fw-800 alt-font text-very-light-gray mb-5px">
                                            OTS Member Verification
                                        </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <div id="emailSection" class="mb-20px">
                                            <label class="fw-600 d-block text-dark-gray alt-font mb-10px">Registered Email</label>
                                            <input type="email" id="otsEmail"
                                                class="form-control mb-15px"
                                                placeholder="Enter registered email">
                                            <button id="sendOtpBtn"
                                                class="btn btn-small btn-rounded btn-box-shadow bg-red text-white w-100">
                                                Send OTP
                                            </button>
                                        </div>
                                        <div id="otpSection" class="d-none">
                                            <label class="fw-600 d-block text-dark-gray alt-font mb-10px">
                                                Enter OTP
                                            </label>
                                            <div class="otp-wrapper mb-15px">
                                                <input type="text" class="otp-input" maxlength="1" inputmode="numeric" autocomplete="one-time-code" />
                                                <input type="text" class="otp-input" maxlength="1" inputmode="numeric" />
                                                <input type="text" class="otp-input" maxlength="1" inputmode="numeric" />
                                                <input type="text" class="otp-input" maxlength="1" inputmode="numeric" />
                                                <input type="text" class="otp-input" maxlength="1" inputmode="numeric" />
                                                <input type="text" class="otp-input" maxlength="1" inputmode="numeric" />
                                            </div>
                                            <input type="hidden" id="otpInput">
                                            <button id="verifyOtpBtn"
                                                class="btn btn-small btn-rounded btn-box-shadow bg-red text-white w-100">
                                                Verify OTP
                                            </button>
                                        </div>
                                        <div id="preferenceSection" class="d-none">
                                            <p class="fw-600 d-block text-dark-gray alt-font mb-10px">
                                                Choose Your Preference
                                            </p>
                                            <div class="preference-box mb-15px">
                                                <label class="preference-option me-15px">
                                                    <input type="radio" name="preference" value="listener" checked>
                                                    <span>Listener</span>
                                                </label>

                                                <label class="preference-option">
                                                    <input type="radio" name="preference" value="speaker">
                                                    <span>Speaker</span>
                                                </label>
                                            </div>
                                            <button id="confirmOtsBookingBtn"
                                                class="btn btn-small btn-rounded btn-box-shadow bg-red text-white w-100">
                                                Confirm Booking
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div id="normalBookingSection"
                            <?php if ($member_only_window): ?>style="display:none;" <?php endif; ?>>

                            <div class="final-price mb-20px">
                                <p class="fw-600 text-dark-gray alt-font mb-10px">Quantity</p>
                                <div class="row align-items-center mb-20px">
                                    <div class="col-12 col-md-8 d-flex align-items-center justify-content-center justify-content-md-start">
                                        <div class="quantity me-15px">
                                            <button type="button" class="qty-minus">-</button>
                                            <input class="qty-text" type="text" id="ticket_quantity" value="1"
                                                min="1" max="<?php echo $tickets_available; ?>"
                                                aria-label="ticket quantity input">
                                            <button type="button" class="qty-plus">+</button>
                                        </div>
                                        <div>
                                            <h6 class="fs-20 fw-700 mb-0 text-red alt-font">
                                                ₹ <span id="display_final_price"></span> /-
                                                <del class="fs-13 text-black">
                                                    <span id="display_original_total_price"></span>
                                                </del>
                                            </h6>
                                            <p class="fs-20 mb-0 bg-white text-black fw-600 text-center border-radius-5px border border-success border-dotted"
                                                id="discount_badge" style="display:none;">
                                                <span id="discount_message"></span>
                                            </p>
                                        </div>
                                    </div>
                                    <form action="<?php echo site_url('checkout'); ?>" method="POST" id="checkout-form" style="display: none;">
                                        <input type="hidden" name="<?php echo $this->security->get_csrf_token_name(); ?>" value="<?php echo $this->security->get_csrf_hash(); ?>">

                                        <input type="hidden" name="event_slug" value="<?php echo $details->event_slug; ?>">
                                        <input type="hidden" name="slot_slug" value="<?php echo $details->slot_slug; ?>">

                                        <input type="hidden" name="event_id" value="<?php echo $details->event_id; ?>">
                                        <input type="hidden" name="slot_id" value="<?php echo $details->slot_id; ?>">
                                        <input type="hidden" name="event_title" value="<?php echo html_escape($details->title); ?>">
                                        <input type="hidden" name="ticket_quantity" id="checkout-quantity">
                                        <input type="hidden" name="original_price" id="checkout-original-price">
                                        <input type="hidden" name="final_price" id="checkout-final-price">
                                        <input type="hidden" name="applied_coupon" id="checkout-coupon">
                                    </form>
                                    <div class="col-12 col-md-4 text-md-end text-center mt-3 mt-md-0">
                                        <button type="button" id="proceedToCheckoutBtn"
                                            class="btn btn-small btn-rounded btn-box-shadow bg-red text-white">
                                            Checkout
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="copoun-code mb-20px" id="coupons_section">
                                <p class="fw-600 text-dark-gray alt-font mb-10px"> Available Coupons</p>
                                <div id="coupon-list-container">
                                    <?php if (!empty($coupons)): ?>
                                        <?php foreach ($coupons as $coupon):
                                            $is_exhausted = ($coupon->max_usage_overall !== null && $coupon->current_usage >= $coupon->max_usage_overall);
                                            $button_text = $is_exhausted ? 'Exhausted' : 'Apply';
                                        ?>
                                            <div class="coupon-item-display coupon mb-20px sm-p-10px <?php if ($is_exhausted) echo 'coupon-disabled'; ?>"
                                                id="coupon-<?php echo html_escape($coupon->coupon_code); ?>"
                                                data-coupon-code="<?php echo html_escape($coupon->coupon_code); ?>"
                                                data-coupon-min-tickets="<?php echo $coupon->min_tickets; ?>"
                                                data-coupon-max-tickets="<?php echo $coupon->max_tickets; ?>"
                                                data-coupon-globally-exhausted="<?php echo $is_exhausted ? 'true' : 'false'; ?>"
                                                data-discount-type="<?php echo $coupon->discount_type; ?>"
                                                data-discount-value="<?php echo $coupon->discount_value; ?>">
                                                <div class="left">
                                                    <div>Coupon</div>
                                                </div>
                                                <div class="center p-30px sm-p-10px">
                                                    <div>
                                                        <h2 class="text-medium-gray fs-13 mb-0 fw-600 lh-20"><?php echo html_escape($coupon->description_line1); ?></h2>
                                                        <p class="fs-18 text-base-color mt-5px mb-5px fw-500 lh-20 bg-very-light-gray p-10px"><strong><?php echo html_escape($coupon->coupon_code); ?></strong></p>
                                                    </div>
                                                </div>
                                                <div class="right">
                                                    <button type="button" class="apply-coupon-btn btn btn-rounded bg-red text-white" style="font-size: 10px;"
                                                        data-coupon-code-btn="<?php echo html_escape($coupon->coupon_code); ?>"
                                                        <?php if ($is_exhausted) echo 'disabled'; ?>>
                                                        <?php echo $button_text; ?>
                                                    </button>
                                                </div>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <p class="text-dark-gray">No coupons available for this event.</p>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                    <div class="instagram-widget text-center mt-4 p-3 border rounded">
                        <a href="https://www.instagram.com/oruteasapdalama/" target="_blank">
                            <img src="<?php echo base_url('assets/images/icons/instagram.png'); ?>" alt="Instagram" width="40" />
                        </a>
                        <p class="mt-2 mb-0">Follow us on <br><strong>Instagram</strong></p>
                        <a href="https://www.instagram.com/oruteasapdalama/" target="_blank" class="btn btn-sm btn-instagram mt-2">
                            <i class="fab fa-instagram"></i> Follow
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<div id="snackbar"></div>