document.addEventListener('DOMContentLoaded', function () {

    const form = document.getElementById('member-form');
    if (!form) return;

    const nameInput = document.getElementById('name');
    const emailInput = document.getElementById('otp_email');
    const phoneInput = document.getElementById('phone');
    const payBtn = document.getElementById('payNowBtn');

    payBtn.disabled = true;

    /* ---------------- Validators ---------------- */

    function isValidName(name) {
        return name.trim().length >= 2;
    }

    function isValidEmail(email) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    }

    function isValidIndianPhone(phone) {
        return /^(?:\+91)?[6-9]\d{9}$/.test(phone.trim());
    }

    function validateForm() {
        const valid =
            isValidName(nameInput.value) &&
            isValidEmail(emailInput.value) &&
            isValidIndianPhone(phoneInput.value);

        payBtn.disabled = !valid;
        payBtn.classList.toggle('opacity-50', !valid);

        return valid;
    }

    ['input', 'blur'].forEach(evt => {
        nameInput.addEventListener(evt, validateForm);
        emailInput.addEventListener(evt, validateForm);
        phoneInput.addEventListener(evt, validateForm);
    });

    /* ---------------- Pay Now ---------------- */

    payBtn.addEventListener('click', function (e) {
        e.preventDefault(); // 🔥 CRITICAL FIX

        if (!validateForm()) {
            showToast('Please fill valid Name, Email & Phone', true);
            return;
        }

        payBtn.disabled = true;
        payBtn.innerText = 'Processing...';

        const formData = new FormData(form);

        fetch(MEMBER_CREATE_ORDER_URL, {
            method: 'POST',
            body: formData
        })
            .then(res => res.json())
            .then(res => {

                if (!res.success) {
                    showToast(res.message || 'Unable to proceed', true);
                    resetButton();
                    return;
                }

                const options = {
                    key: res.key,
                    amount: res.amount,
                    currency: 'INR',
                    name: 'Oru Tea Sapdalama',
                    description: 'Membership Registration',
                    order_id: res.order_id,

                    handler: function (response) {

                        // 🔥 Explicit POST to backend
                        const payForm = document.createElement('form');
                        payForm.method = 'POST';
                        payForm.action = MEMBER_PROCESS_PAYMENT_URL;

                        ['razorpay_payment_id', 'razorpay_order_id', 'razorpay_signature']
                            .forEach(k => {
                                const i = document.createElement('input');
                                i.type = 'hidden';
                                i.name = k;
                                i.value = response[k];
                                payForm.appendChild(i);
                            });

                        document.body.appendChild(payForm);
                        payForm.submit();
                    },

                    modal: {
                        ondismiss: function () {
                            resetButton(); // 🔥 IMPORTANT UX FIX
                        }
                    }
                };

                const rzp = new Razorpay(options);
                rzp.open();
            })
            .catch(() => {
                showToast('Server error. Try again.', true);
                resetButton();
            });
    });

    function resetButton() {
        payBtn.disabled = false;
        payBtn.innerText = 'Pay Now';
    }
});


document.addEventListener('DOMContentLoaded', function () {

    const reserveBtn = document.getElementById('otsReserveBtn');
    const normalSection = document.getElementById('normalBookingSection');
    const userTypeRadios = document.querySelectorAll('input[name="user_type"]');
    const otsModal = document.getElementById('otsModal');

    function showNormal() {
        if (normalSection) normalSection.style.display = 'block';
        if (reserveBtn) reserveBtn.style.display = 'none';
    }

    function showOTS() {
        if (normalSection) normalSection.style.display = 'none';
        if (reserveBtn) reserveBtn.style.display = 'block';
    }

    // ✅ Respect backend-rendered state
    const checkedRadio = document.querySelector('input[name="user_type"]:checked');
    if (checkedRadio && checkedRadio.value === 'ots') {
        showOTS();
    } else {
        showNormal();
    }

    // ✅ Booking type toggle
    userTypeRadios.forEach(radio => {
        radio.addEventListener('change', function () {
            if (this.value === 'ots') {
                showOTS();
            } else {
                showNormal();
            }
        });
    });

    // ✅ Reserve button click
    if (reserveBtn) {
        reserveBtn.addEventListener('click', showOTS);
    }

    // ✅ Modal close reset
    if (otsModal) {
        otsModal.addEventListener('hidden.bs.modal', function () {

            const normalRadio = document.querySelector('input[name="user_type"][value="normal"]');

            if (normalRadio && !normalRadio.disabled) {
                normalRadio.checked = true;
                normalRadio.dispatchEvent(new Event('change', { bubbles: true }));
            }

            // reset modal UI
            document.getElementById('emailSection')?.classList.remove('d-none');
            document.getElementById('otpSection')?.classList.add('d-none');
            document.getElementById('preferenceSection')?.classList.add('d-none');
            document.getElementById('otsEmail').value = '';
            document.getElementById('otpInput').value = '';
        });
    }

});

const memberOnly = document.body.dataset.memberOnly === '1';

if (memberOnly) {
    showOTS();
}
