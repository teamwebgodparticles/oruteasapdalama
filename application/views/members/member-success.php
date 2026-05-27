<section class="pt-0 pb-0 top-space-margin h-200px bg-very-light-gray position-relative overflow-hidden">
    <div class="container h-100">
        <div class="row h-100 align-items-center justify-content-center">
            <div class="col-lg-6 col-md-8 position-relative text-center">
                <h1 class="alt-font fs-50 fw-600 text-capitalize text-base-color mb-0">Registration success</h1>
                <ol class="breadcrumb justify-content-center mt-3 mb-0">
                    <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>" class="text-base-color">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Success</li>
                </ol>
            </div>
        </div>
    </div>
</section>

<section class="pt-80px pb-80px">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-md-12 col-lg-8 col-xxl-8 text-center">
                <div class="bg-white p-40px border-radius-10px box-shadow">
                    <i class="fa-solid fa-circle-check text-success fs-80 mb-20px"></i>
                    <h3 class="fs-40 fw-600 text-dark-gray mb-10px">
                        Membership Successful 🎉
                    </h3>
                    <p class="mb-20px">
                        Welcome to <strong>Oru Tea Sapdalama</strong> community!
                    </p>
                    <div class="border p-20px border-radius-6px bg-very-light-gray mb-20px">
                        <h6 class="fw-600 mb-5px text-white">Your Member ID</h6>
                        <span class="fs-24 fw-700 text-white alt-font">
                            <?= $member_id; ?>
                        </span>
                    </div>
                    <p class="text-muted fs-14">
                        Please save this Member ID for future reference.
                    </p>
                    <a href="<?= base_url(); ?>" class="btn btn-small btn-rounded btn-box-shadow bg-red text-white">
                        Go to Home <i class="feather icon-feather-home"></i>
                    </a>
                    <a href="<?= base_url(); ?>login" class="btn btn-small btn-rounded btn-box-shadow bg-red text-white">
                        Login <i class="feather icon-feather-log-in"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>