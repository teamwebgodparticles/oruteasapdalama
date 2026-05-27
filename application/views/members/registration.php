<section class="pt-0 pb-0 top-space-margin h-200px bg-very-light-gray position-relative overflow-hidden">
    <div class="container h-100">
        <div class="row h-100 align-items-center justify-content-center">
            <div class="col-lg-6 col-md-8 position-relative text-center">
                <h1 class="alt-font fs-50 fw-600 text-capitalize text-base-color mb-0">OTS Membership Registration</h1>
                <ol class="breadcrumb justify-content-center mt-3 mb-0">
                    <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>" class="text-base-color">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Membership Registration</li>
                </ol>
            </div>
        </div>
    </div>
</section>

<section class="pt-40px pb-40px position-relative overflow-hidden">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-md-12 col-lg-6 col-xxl-6 sm-mb-20px" data-anime='{ "el": "childs", "translateY": [50, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 200, "easing": "easeOutQuad" }'>
                <h3 class="fs-30 fw-800 alt-font text-very-light-gray lh-50 mb-20px">
                    Your OTS Membership is now open.
                </h3>
                <p class="fs-18 fw-400 xs-fs-16 mb-20px text-medium-gray">
                    Oru Tea Sapdalama (OTS) has grown into a consistent space for stories, conversations and community. Many of you return for every event, so we're introducing the <strong>OTS Membership</strong> to make that experience smoother and more connected.
                </p>
                <p class="fs-18 fw-400 xs-fs-16 mb-20px text-medium-gray">
                    The membership allows you to attend all OTS events priced at <strong>₹499</strong> through a <strong>one-time annual registration,</strong> instead of booking tickets for each event individually. It's designed for people who don't want to miss a single edition.
                </p>
                <p class="fs-18 fw-400 xs-fs-16 mb-20px text-medium-gray">
                    As a member, you get <strong>early access, priority entry,</strong> and a few member-exclusive privileges that make your participation easier and more personal.
                </p>
                <p class="fs-18 fw-400 xs-fs-16 mb-20px text-medium-gray">
                    Membership Includes:
                </p>
                <ul class="list-style-04 text-dark-gray fw-500 fs-16 mb-0">
                    <li><strong>24-hour</strong> early access to every event registration</li>
                    <li>A <strong>locked-in, lower event price</strong> throughout the year</li>
                    <li><strong>Digital or physical OTS Member Card</strong></li>
                    <li><strong>Member-only updates,</strong> themes, and announcements before they go public</li>
                    <li>The ability to <strong>vote on story topics</strong> and influence event themes</li>
                    <li><strong>Priority access for volunteering</strong> and behind-the-scenes involvement</li>
                    <li>OTS membership is non-transferable and may not be shared or resold.</li>
                    <li>No refunds or exchanges will be provided for partial or non-usage of the membership</li>
                    <li>The management reserves the right to amend the terms or revoke membership in cases of misconduct or undesirable behaviour.</li>

                </ul>
                <h3 class="fs-30 fw-800 alt-font text-very-light-gray lh-50 mb-20px">
                    Ready to join the circle?
                </h3>
            </div>
            <div class="col-12 col-md-12 col-lg-6 col-xxl-6">
                <div id="form-container">
                    <div class="">
                        <p class="fs-18 fw-400 xs-fs-16 mb-20px text-medium-gray">
                            <strong>Register below and step into a full year of stories, tea, and front-row access.</strong>
                        </p>
                        <div id="" class="w-100 mx-auto border border-color-base-color border-radius-20px p-20px mb-20px contact-form-style-01 login-form-section">
                            <h5 class="fw-600 text-dark-gray mb-3 fs-30">OTS Membership Registration</h5>
                            <form id="member-form">
                                <input type="hidden"
                                    name="<?= $this->security->get_csrf_token_name(); ?>"
                                    value="<?= $this->security->get_csrf_hash(); ?>">
                                <div class="position-relative form-group mb-20px">
                                    <span class="form-icon"><i class="fa-solid fa-user text-very-light-gray"></i></span>
                                    <input class="form-control required" type="text" id="name" name="name" placeholder="Enter your Name" required />
                                </div>
                                <div class="position-relative form-group mb-20px">
                                    <span class="form-icon"><i class="fa-solid fa-phone text-very-light-gray"></i></span>
                                    <input class="form-control required"
                                        type="tel"
                                        id="phone"
                                        name="phone"
                                        placeholder="Enter your Phone Number"
                                        pattern="[0-9]{10}"
                                        maxlength="10"
                                        required />
                                </div>
                                <div class="position-relative form-group mb-20px">
                                    <span class="form-icon"><i class="fa-solid fa-envelope text-very-light-gray"></i></span>
                                    <input class="form-control required" type="email" id="otp_email" name="email" placeholder="Enter your Email" required />
                                </div>
                                <div class="position-relative form-group mb-20px">
                                    <span class="form-icon"><i class="fa-brands fa-square-instagram text-very-light-gray"></i></span>
                                    <input class="form-control" type="text" id="instagram_id" name="instagram_id" placeholder="Enter your Instagram ID" />
                                </div>
                                <div class="d-flex align-items-center p-3 mb-4 bg-white rounded shadow-sm border-start border-5 border-color-very-light-gray">
                                    <div class="me-3 text-danger">
                                        <i class="fa-solid fa-receipt fa-2x"></i>
                                    </div>
                                    <div class="flex-grow-1">
                                        <h6 class="mb-0 fw-600">Amount Payable</h6>
                                    </div>
                                    <div class="text-end">
                                        <span class="fs-2 fw-900 text-dark alt-font">
                                            ₹ 5,000/-
                                        </span>
                                    </div>
                                </div>
                                <div class="text-end">
                                    <button type="button"
                                        id="payNowBtn"
                                        disabled
                                        class="btn btn-xl w-100 btn-rounded btn-box-shadow bg-red text-white opacity-50">
                                        Pay Now
                                    </button>
                                </div>
                            </form>
                            <p class="fs-13 fw-400 xs-fs-16 mb-0 text-danger text-center mt-3">
                                Your membership is valid for one year from the date of joining.
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
<div id="snackbar"></div>