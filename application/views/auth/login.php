<section class="pt-0 pb-0 top-space-margin h-200px bg-very-light-gray position-relative overflow-hidden">
    <div class="container h-100">
        <div class="row h-100 align-items-center justify-content-center">
            <div class="col-lg-6 col-md-8 position-relative text-center">
                <h1 class="alt-font fs-50 fw-600 text-capitalize text-base-color mb-0">LOGIN</h1>
                <ol class="breadcrumb justify-content-center mt-3 mb-0">
                    <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>" class="text-base-color">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Login</li>
                </ol>
            </div>
        </div>
    </div>
</section>

<section class="pt-40px pb-40px position-relative overflow-hidden">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-12 col-md-6 col-lg-6 col-xl-6 col-xxl-6">
                <img src="<?= base_url(); ?>assets/images/contact.png" alt="" class="w-100 border-radius-6px">
            </div>
            <div class="col-12 col-md-6 col-lg-6 col-xl-6 col-xxl-6">
                <div id="form-container"
                    data-csrf-name="<?php echo $this->security->get_csrf_token_name(); ?>"
                    data-csrf-hash="<?php echo $this->security->get_csrf_hash(); ?>">
                    <div class="justify-content-center">
                        <div id="otp-login-section" class="login-otp w-100 mx-auto border border-color-base-color border-radius-20px p-20px mb-20px contact-form-style-01 login-form-section">
                            <h5 class="fw-600 text-dark-gray mb-3">OTP Login</h5>
                            <form id="otp-form">
                                <div class="position-relative form-group mb-20px">
                                    <span class="form-icon"><i class="fa-solid fa-envelope text-very-light-gray"></i></span>
                                    <input class="form-control required" type="email" id="otp_email" name="email" placeholder="Enter your Email" required />
                                </div>
                                <div id="otp-group" class="d-none">
                                    <div class="position-relative form-group mb-0">
                                        <span class="form-icon"><i class="fa-solid fa-key text-very-light-gray"></i></span>
                                        <input class="form-control" type="text" id="otp_code" name="otp" placeholder="Enter 6-digit OTP" />
                                    </div>
                                    <div class="text-start mt-2 mb-3">
                                        <button type="button" class="btn btn-link p-0 fs-13" id="resend-otp-btn">Resend OTP</button>
                                    </div>
                                </div>
                                <div class="text-end">
                                    <button type="button" class="btn btn-xl w-100 btn-rounded btn-box-shadow bg-red text-white text-center" id="send-otp-btn">Get OTP</button>
                                    <button type="submit" class="btn btn-xl w-100 btn-rounded btn-box-shadow bg-red text-white text-center d-none" id="verify-otp-btn">Login</button>
                                </div>

                                <div class="text-center mt-3">
                                    <a href="javascript:void(0);" id="show-password-login" class="fs-12 text-dark-gray text-dark-gray-hover fw-500 text-decoration-line-bottom">Password Login</a>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="justify-content-center">
                        <div id="password-login-section" class="login w-100 mx-auto border border-color-base-color border-radius-20px p-20px mb-20px contact-form-style-01 login-form-section d-none">
                            <h5 class="fw-600 text-dark-gray mb-3">Password Login</h5>
                            <form id="password-form">
                                <div class="position-relative form-group mb-20px">
                                    <span class="form-icon"><i class="fa-solid fa-envelope text-very-light-gray"></i></span>
                                    <input class="form-control required" type="email" name="email" placeholder="Enter your Email" required />
                                </div>
                                <div class="position-relative form-group mb-20px">
                                    <span class="form-icon"><i class="fa-solid fa-lock text-very-light-gray"></i></span>
                                    <input class="form-control required" type="password" name="password" placeholder="Enter your password" required />
                                </div>
                                <div class="text-end">
                                    <button class="btn btn-xl w-100 btn-rounded btn-box-shadow bg-red text-white text-center submit-btn" type="submit">Login</button>
                                </div>
                                <div class="text-center mt-3 d-flex justify-content-between">
                                    <a href="javascript:void(0);" id="show-otp-login" class="fs-12 text-dark-gray text-dark-gray-hover fw-500 text-decoration-line-bottom">OTP Login</a>
                                    <a href="javascript:void(0);" id="show-forget-login" class="fs-12 text-dark-gray text-dark-gray-hover fw-500 text-decoration-line-bottom">Forgot Password?</a>
                                </div>
                            </form>
                        </div>
                    </div>

                    <div class="justify-content-center">
                        <div id="forget-password-section" class="forget-password w-100 mx-auto border border-color-base-color border-radius-20px p-20px mb-20px contact-form-style-01 login-form-section d-none">
                            <h5 class="fw-600 text-dark-gray mb-3">Reset Password</h5>
                            <form id="forget-form">
                                <div class="position-relative form-group mb-20px">
                                    <span class="form-icon"><i class="fa-solid fa-envelope text-very-light-gray"></i></span>
                                    <input class="mb-0 form-control text-black required" type="email" name="email" placeholder="Enter your Email" required />
                                </div>
                                <div class="text-end">
                                    <button class="btn btn-xl w-100 btn-rounded btn-box-shadow bg-red text-white text-center submit-btn" type="submit">Send Link</button>
                                </div>
                                <div class="text-center mt-3">
                                    <a href="javascript:void(0);" id="back-to-password-login" class="fs-12 text-dark-gray text-dark-gray-hover fw-500 text-decoration-line-bottom">Back to Login</a>
                                </div>
                            </form>
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>

<div id="snackbar"></div>