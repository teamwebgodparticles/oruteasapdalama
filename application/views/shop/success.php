<div id="snackbar"></div>
<section class="pt-0 pb-0 top-space-margin h-200px bg-very-light-gray position-relative overflow-hidden">
    <div class="container h-100">
        <div class="row h-100 align-items-center justify-content-center">
            <div class="col-lg-6 col-md-8 position-relative text-center">
                <h1 class="alt-font fs-50 fw-600 text-capitalize text-base-color mb-0">Order Confirmed</h1>
                <ol class="breadcrumb justify-content-center mt-3 mb-0">
                    <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>" class="text-base-color">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Order Confirmed</li>
                </ol>
            </div>
        </div>
    </div>
</section>
<section class="pt-5 pb-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 col-md-12 col-lg-8 col-xxl-8">
                <div class="border border-radius-10px p-40px text-center">
                    <div class="mb-30px">
                        <i class="fa-solid fa-check-circle text-green" style="font-size: 80px;"></i>
                    </div>
                    <h2 class="alt-font fs-30 fw-700 text-dark-gray mb-10px">Thank You for Your Order!</h2>
                    <p class="fs-16 text-gray mb-30px">
                        Hi <strong><?php echo html_escape($order->name); ?></strong>, your order has been placed successfully.<br>
                        We have sent a confirmation email to <strong><?php echo html_escape($order->email); ?></strong>.
                    </p>

                    <div class="bg-white p-20px border-radius-6px text-start d-inline-block w-100 max-w-500px mx-auto mb-30px">
                        <div class="row">
                            <div class="col-6 mb-10px">
                                <small class="text-gray d-block">Order ID</small>
                                <strong class="text-dark-gray">#<?php echo $order->id; ?></strong>
                            </div>
                            <div class="col-6 mb-10px text-end">
                                <small class="text-gray d-block">Date</small>
                                <strong class="text-dark-gray"><?php echo date('d M Y', strtotime($order->created_at)); ?></strong>
                            </div>
                            <div class="col-6">
                                <small class="text-gray d-block">Payment Method</small>
                                <strong class="text-dark-gray">Online (Razorpay)</strong>
                            </div>
                            <div class="col-6 text-end">
                                <small class="text-gray d-block">Total Amount</small>
                                <strong class="text-dark-gray fs-18">₹ <?php echo number_format($order->total_amount, 2); ?></strong>
                            </div>
                        </div>
                    </div>

                    <div>
                        <a href="<?php echo base_url('shop'); ?>" class="btn btn-small btn-rounded btn-box-shadow bg-red text-white">Continue Shopping</a>
                        <a href="<?php echo base_url(); ?>" class="btn btn-small btn-rounded btn-transparent-dark-gray border-1 text-dark-gray ms-2">Go Home</a>
                    </div>

                </div>
            </div>
        </div>
    </div>
</section>