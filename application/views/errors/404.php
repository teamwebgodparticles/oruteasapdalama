<section class="pt-0 pb-0 top-space-margin h-200px bg-very-light-gray position-relative overflow-hidden">
    <div class="container h-100">
        <div class="row h-100 align-items-center justify-content-center">
            <div class="col-lg-6 col-md-8 position-relative text-center">
                <h1 class="alt-font fs-50 fw-600 text-capitalize text-base-color mb-0">
                    <?= $pagetitle ?? 'Access Restricted' ?>
                </h1>
                <ol class="breadcrumb justify-content-center mt-3 mb-0">
                    <li class="breadcrumb-item">
                        <a href="<?= base_url(); ?>" class="text-base-color">Home</a>
                    </li>
                    <li class="breadcrumb-item active" aria-current="page">
                        <?= $pagetitle ?? 'Access Restricted' ?>
                    </li>
                </ol>
            </div>
        </div>
    </div>
</section>

<section class="pt-40 pb-40">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6 col-md-8 text-center">
                <div class="mb-20px">
                    <i class="fas fa-exclamation-triangle text-red" style="font-size:60px;"></i>
                </div>
                <h2 class="alt-font fs-30 fw-600 text-dark-gray mb-15px">
                    Booking Not completed
                </h2>
                <p class="text-medium-gray fs-16 mb-20px">
                    We’re sorry, but this booking cannot be completed with the provided details.
                    <br>
                    This may be due to some technical issues.
                </p>
                <p class="text-medium-gray fs-14 mb-25px">
                    If you believe this is a mistake, please contact our support team for assistance.
                </p>
                <div class="d-flex justify-content-center gap-2">
                    <a href="<?= base_url(); ?>" class="btn btn-small btn-rounded btn-box-shadow bg-red text-white">
                        Go to Home
                    </a>
                    <a href="tel:+1234567890" class="align-items-center btn btn-small btn-rounded btn-box-shadow d-flex gap-1">
                        +91 98847 30810
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>