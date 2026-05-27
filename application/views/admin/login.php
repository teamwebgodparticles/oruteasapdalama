<main class="login-wrapper bg-second-color"
    style="background-image: url('<?= base_url('assets/images/pattern.png'); ?>');">
    <div class="container-fluid h-100">
        <div class="row h-100 g-0">
            <div class="col-12 col-md-12 col-lg-6 col-xxl-6 d-none d-xl-block login-bg"></div>
            <div class="col-12 col-md-12 col-lg-6 col-xxl-6 d-flex align-items-center justify-content-center">
                <div class="card rounded-3 bg-second-color border p-5" style="width: 80%;">
                    <div class="mb-4 text-center">
                        <img src="<?= base_url('assets/images/logo-white.png'); ?>"
                            alt="Logo"
                            class="img-fluid"
                            style="max-width: 200px;">
                    </div>
                    <div class="card-body p-1">
                        <h5 class="text-center my-2 fs-4 text-base-color">
                            Login to Admin Account
                        </h5>
                        <p class="text-center text-white small">
                            Enter your email & password to login
                        </p>
                        <?= form_open('admin/login', ['class' => 'row g-3 needs-validation', 'novalidate' => '']) ?>
                        <div class="col-12 mb-3">
                            <label class="form-label text-white">Email</label>
                            <input type="email"
                                name="email"
                                class="form-control"
                                value="<?= set_value('email') ?>"
                                required>
                            <?= form_error('email', '<div class="text-danger small mt-1">', '</div>') ?>
                        </div>
                        <div class="col-12 mb-3">
                            <label class="form-label text-white">Password</label>
                            <input type="password"
                                name="password"
                                class="form-control"
                                required>
                            <?= form_error('password', '<div class="text-danger small mt-1">', '</div>') ?>
                        </div>
                        <div class="col-12 d-grid">
                            <button class="btn btn-warning btn-lg" type="submit">
                                Login
                            </button>
                        </div>
                        <?= form_close() ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</main>
<style>
    .login-wrapper {
        height: 100vh;
        background-repeat: repeat;
    }

    .login-bg {
        height: 100%;
        background-image: url("<?= base_url('assets/admin/images/login-bg.png'); ?>");
        background-size: cover;
        background-position: center;
        border-radius: 15px;
    }
</style>