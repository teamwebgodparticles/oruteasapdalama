<main id="main" class="main bg-light">
    <div class="pagetitle mb-4">
        <h1>Direct Booking</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard'); ?>">Home</a></li>
                <li class="breadcrumb-item active">Direct Booking</li>
            </ol>
        </nav>
    </div>

    <?php if ($this->session->flashdata('success')): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <?= $this->session->flashdata('success'); ?>
            <button class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if ($this->session->flashdata('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?= $this->session->flashdata('error'); ?>
            <button class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <section class="section">
        <form id="directBookingForm" method="post" action="<?= base_url('admin/direct-booking/create'); ?>">
            <input type="hidden" name="applied_coupon_code" id="applied_coupon_code">
            <input type="hidden" name="final_amount" id="final_amount" value="0">
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white py-3 border-bottom">
                            <h5 class="card-title mb-0 fw-bold text-dark p-0">
                                <i class="bi bi-sliders me-2"></i>Booking Details
                            </h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="row g-3 mb-4">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold text-secondary small text-uppercase">Select Event</label>
                                    <select id="event_id" name="event_id" class="form-select" required>
                                        <option value="">-- Choose Event --</option>
                                        <?php foreach ($events as $e): ?>
                                            <option value="<?= $e->id; ?>"><?= html_escape($e->title); ?></option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="col-md-6" id="slot-box" style="display:none;">
                                    <label class="form-label fw-semibold text-secondary small text-uppercase">Select Slot</label>
                                    <select id="slot_id" name="slot_id" class="form-select" required>
                                        <option value="">-- Choose Slot --</option>
                                    </select>
                                </div>
                            </div>
                            <div class="row g-3">
                                <div class="col-12">
                                    <div class="text-center border rounded p-3 mb-4">
                                        <div class="small text-uppercase text-muted mb-1">
                                            Tickets Available
                                        </div>
                                        <h2 id="availableTickets" class="fw-bold text-success mb-0">
                                            --
                                        </h2>
                                        <small id="slotNameLabel" class="text-muted"></small>
                                    </div>
                                </div>
                            </div>
                            <div class="row g-3">
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold text-secondary small text-uppercase">Ticket Quantity</label>
                                    <div class="d-flex align-items-center bg-light rounded border px-3 py-2">
                                        <button type="button" class="btn btn-white shadow-sm text-danger border p-0 d-flex align-items-center justify-content-center"
                                            id="qty-minus" style="width: 32px; height: 32px;">
                                            <i class="bi bi-dash"></i>
                                        </button>
                                        <input type="text" class="form-control text-center border-0 bg-transparent fw-bold fs-4 text-dark mx-2 p-0"
                                            id="ticket_quantity"
                                            name="ticket_quantity"
                                            value="1" readonly>
                                        <button type="button" class="btn btn-primary shadow-sm text-white border-0 p-0 d-flex align-items-center justify-content-center"
                                            id="qty-plus" style="width: 32px; height: 32px;">
                                            <i class="bi bi-plus"></i>
                                        </button>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-semibold text-secondary small text-uppercase">Apply Coupon</label>
                                    <select id="coupon_code" name="applied_coupon_code" class="form-select">
                                        <option value="">-- No Coupon --</option>
                                    </select>
                                    <small class="text-success fst-italic mt-1 d-block" id="coupon_desc"></small>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="card border-0 shadow-sm mb-4">
                        <div class="card-header bg-white py-3 border-bottom">
                            <h5 class="card-title mb-0 fw-bold text-dark p-0">
                                <i class="bi bi-people me-2"></i>Participant Details
                            </h5>
                        </div>
                        <div class="card-body p-4">
                            <div id="participant-form-wrapper" class="mb-2">
                                <small>Please select an event to load the participant form.</small>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card border-0 shadow-sm sticky-top" style="top: 20px; z-index: 10;">
                        <div class="card-header bg-second-color py-3">
                            <h5 class="mb-0 fw-bold text-white">
                                <i class="bi bi-receipt me-2 text-white"></i>Booking Summary
                            </h5>
                        </div>
                        <div class="card-body p-4">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="text-dark">Ticket Price</span>
                                <span class="fw-semibold">₹ <span id="base_price">0.00</span></span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="text-success">Discount</span>
                                <span class="fw-bold text-success">- ₹ <span id="discount_amt">0.00</span></span>
                            </div>
                            <hr class="my-3">
                            <div class="d-flex justify-content-between align-items-center mb-4">
                                <span class="fw-bold fs-5 text-dark">Total Pay</span>
                                <span class="fw-bold fs-4 text-primary">₹ <span id="calculated_price">0.00</span></span>
                            </div>
                            <div class="mb-3">
                                <label class="form-label fw-semibold text-secondary small text-uppercase">
                                    Payment Type
                                </label>
                                <select id="payment_type" name="payment_type" class="form-select" required>
                                    <option value="cash">Cash</option>
                                    <option value="upi">UPI</option>
                                </select>
                            </div>
                            <button type="submit"
                                id="saveBooking"
                                class="btn btn-outline-primary w-100">
                                Confirm Booking
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </section>
</main>

<script>
    document.addEventListener("DOMContentLoaded", function() {

        const submitBtn = document.getElementById('saveBooking');

        let baseURL = "<?= base_url('admin/direct-booking'); ?>";
        let ticket_price = 0;
        let discount = 0;
        let selectedRemaining = 0;

        const eventSelect = document.getElementById('event_id');
        const slotBox = document.getElementById('slot-box');
        const slotSelect = document.getElementById('slot_id');
        const qtyInput = document.getElementById('ticket_quantity');
        const plusBtn = document.getElementById('qty-plus');
        const minusBtn = document.getElementById('qty-minus');
        const basePriceSpan = document.getElementById('base_price');
        const discountSpan = document.getElementById('discount_amt');
        const finalPriceSpan = document.getElementById('calculated_price');
        const finalAmountInput = document.getElementById('final_amount');
        const couponSelect = document.getElementById('coupon_code');
        const couponDesc = document.getElementById('coupon_desc');
        const participantWrap = document.getElementById('participant-form-wrapper');

        const availableTicketsEl = document.getElementById('availableTickets');
        const slotNameLabel = document.getElementById('slotNameLabel');

        /* ----------------------------------
           EVENT CHANGE → LOAD PRICE/SLOTS/COUPONS
        ---------------------------------- */
        eventSelect.addEventListener('change', function() {

            let eventId = this.value;

            if (!eventId) {
                slotBox.style.display = "none";
                ticket_price = 0;
                discount = 0;

                basePriceSpan.textContent = "0.00";
                discountSpan.textContent = "0.00";
                finalPriceSpan.textContent = "0.00";
                finalAmountInput.value = 0;

                couponSelect.innerHTML = '<option value="">-- Select Coupon --</option>';
                couponDesc.textContent = '';

                availableTicketsEl.textContent = '--';
                slotNameLabel.textContent = '';
                return;
            }

            fetch(baseURL + "/get_event_details", {
                    method: "POST",
                    headers: {
                        "X-Requested-With": "XMLHttpRequest",
                        "Content-Type": "application/x-www-form-urlencoded"
                    },
                    body: new URLSearchParams({
                        event_id: eventId
                    })
                })
                .then(res => res.json())
                .then(data => {

                    if (!data.status) {
                        alert(data.msg || 'Something went wrong');
                        return;
                    }

                    /* Price */
                    ticket_price = parseFloat(data.price || 0);
                    basePriceSpan.textContent = ticket_price.toFixed(2);

                    /* Slots */
                    slotSelect.innerHTML = '<option value="">-- Select Slot --</option>';

                    (data.slots || []).forEach(slot => {

                        let maxCap = parseInt(slot.max_capacity) || 0;
                        let sold = parseInt(slot.tickets_sold_in_slot) || 0;
                        let remaining = maxCap - sold;
                        if (remaining < 0) remaining = 0;

                        slotSelect.innerHTML += `
                        <option
                            value="${slot.id}"
                            data-remaining="${remaining}"
                            data-name="${slot.slot_name}">
                            ${slot.slot_name} (${remaining} left)
                        </option>`;
                    });

                    slotBox.style.display = (data.slots && data.slots.length) ? "block" : "none";

                    /* Coupons */
                    couponSelect.innerHTML = `
    <option value="">-- Select Coupon --</option>
    <option value="COMPLIMENTARY" 
        data-type="FREE"
        data-val="0"
        data-desc="Complimentary Pass (Free Entry)">
        Complimentary Pass
    </option>
`;
                    (data.coupons || []).forEach(c => {
                        couponSelect.innerHTML += `
    <option 
        value="${c.coupon_code}"
        data-type="${c.discount_type}"
        data-val="${c.discount_value}"
        data-desc="${c.description_line1 || ''}">
        ${c.coupon_code}
    </option>`;
                    });
                    discount = 0;
                    couponDesc.textContent = '';

                    updatePrice();
                });
        });



        /* ----------------------------------
           SLOT CHANGE → UPDATE AVAILABLE TICKETS CARD
        ---------------------------------- */
        slotSelect.addEventListener('change', function() {

            let opt = this.selectedOptions[0];
            if (!opt) return;

            selectedRemaining = parseInt(opt.dataset.remaining) || 0;
            let name = opt.dataset.name || '';

            // Update display
            if (selectedRemaining <= 0) {

                availableTicketsEl.textContent = "SOLD OUT";
                slotNameLabel.textContent = name;

                availableTicketsEl.classList.remove('text-success');
                availableTicketsEl.classList.add('text-danger');

                // Disable interactions
                plusBtn.disabled = true;
                minusBtn.disabled = true;
                couponSelect.disabled = true;
                submitBtn.disabled = true;

                // Reset qty to 0
                qtyInput.value = 0;

                updatePrice();
                return;

            } else {

                availableTicketsEl.textContent = selectedRemaining;
                slotNameLabel.textContent = name;

                availableTicketsEl.classList.remove('text-danger');
                availableTicketsEl.classList.add('text-success');

                // Enable interactions
                plusBtn.disabled = false;
                minusBtn.disabled = false;
                couponSelect.disabled = false;
                submitBtn.disabled = false;

                // Set qty back to 1 if previously zero
                if (parseInt(qtyInput.value) < 1) {
                    qtyInput.value = 1;
                }
            }

            // If chosen qty > availability, clamp it
            let qty = parseInt(qtyInput.value) || 1;

            if (qty > selectedRemaining) {
                qty = selectedRemaining;
                qtyInput.value = qty;
            }

            updatePrice();
        });

        /* ----------------------------------
            QUANTITY BUTTONS
        ---------------------------------- */
        plusBtn.addEventListener('click', function() {
            let qty = parseInt(qtyInput.value) || 1;
            if (selectedRemaining <= 0) return;
            if (qty >= selectedRemaining) return;
            qty++;
            qtyInput.value = qty;
            updatePrice();
        });

        minusBtn.addEventListener('click', function() {

            let qty = parseInt(qtyInput.value) || 1;

            if (qty > 1) {
                qty--;
                qtyInput.value = qty;
                updatePrice();
            }
        });



        /* ----------------------------------
           COUPON CHANGE
        ---------------------------------- */
        couponSelect.addEventListener('change', function() {

            let opt = this.selectedOptions[0];

            if (!opt || !opt.dataset.val) {
                discount = 0;
                couponDesc.textContent = '';
                updatePrice();
                return;
            }

            let type = opt.dataset.type;
            let val = parseFloat(opt.dataset.val || 0);

            let qty = parseInt(qtyInput.value) || 1;
            let subTotal = ticket_price * qty;

            if (opt.value === 'COMPLIMENTARY' || type === 'FREE') {
                discount = subTotal; // FULL FREE
            } else if (type === 'Flat') {
                discount = val;
            } else {
                discount = (subTotal * val) / 100;
            }

            if (discount > subTotal)
                discount = subTotal;

            couponDesc.textContent = opt.dataset.desc || '';

            updatePrice();
        });



        /* ----------------------------------
            UPDATE PRICE + PARTICIPANTS
        ---------------------------------- */
        function updatePrice() {

            let qty = parseInt(qtyInput.value) || 1;
            let subTotal = ticket_price * qty;

            if (discount > subTotal)
                discount = subTotal;

            let finalAmt = subTotal - discount;

            discountSpan.textContent = discount.toFixed(2);
            finalPriceSpan.textContent = finalAmt.toFixed(2);
            finalAmountInput.value = finalAmt.toFixed(2);

            updateParticipantForms(qty);
        }



        /* ----------------------------------
            PARTICIPANTS
        ---------------------------------- */

        function updateParticipantForms(count) {
            participantWrap.innerHTML = "";

            for (let i = 1; i <= count; i++) {
                participantWrap.innerHTML += participantFormHTML(i, i === 1);
            }
        }

        function participantFormHTML(i, isPrimary) {

            let nameField = isPrimary ? 'p_name_1' : `p_name_${i}`;
            let emailField = isPrimary ? 'p_email_1' : `p_email_${i}`;
            let phoneField = isPrimary ? 'p_phone_1' : `p_phone_${i}`;
            let prefField = isPrimary ? 'p_pref_1' : `p_pref_${i}`;
            let instaField = isPrimary ? 'p_instagram_1' : `p_instagram_${i}`;
            let photoField = isPrimary ? 'p_photo_1' : `p_photo_${i}`;
            let videoField = isPrimary ? 'p_video_1' : `p_video_${i}`;

            return `
            <div class="border rounded p-3 mb-3">
                <h5>Participant ${i} ${isPrimary ? '(Primary)' : ''}</h5>
                <div class="row g-3">

                    <div class="col-md-4">
                        <input type="text" class="form-control" name="${nameField}" placeholder="Name" required>
                    </div>

                    <div class="col-md-4">
                        <input type="email" class="form-control" name="${emailField}" placeholder="Email">
                    </div>

                    <div class="col-md-4">
                        <input type="text" class="form-control" name="${phoneField}" placeholder="Phone" required>
                    </div>

                    <div class="col-md-4">
                        <select class="form-select" name="${prefField}">
                            <option value="speaker">Speaker</option>
                            <option value="listener" selected>Listener</option>
                        </select>
                    </div>

                    <div class="col-md-4">
                        <input type="text" class="form-control" name="${instaField}" placeholder="Instagram">
                    </div>

                    <div class="col-md-4">
                        <label>
                            <input type="checkbox" name="${photoField}"> Photography
                        </label>

                        <label class="ms-2">
                            <input type="checkbox" name="${videoField}"> Videography
                        </label>
                    </div>

                </div>
            </div>`;
        }
        updateParticipantForms(1);
        updatePrice();

    });
    document.getElementById('directBookingForm').addEventListener('submit', function(e) {

        if (selectedRemaining <= 0) {
            e.preventDefault();
            alert("This slot is SOLD OUT.");
            return false;
        }

    });
</script>