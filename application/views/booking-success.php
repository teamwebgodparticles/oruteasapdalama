<section class="pt-0 pb-0 top-space-margin h-200px bg-very-light-gray position-relative overflow-hidden">
    <div class="container h-100">
        <div class="row h-100 align-items-center justify-content-center">
            <div class="col-lg-6 col-md-8 position-relative text-center">
                <h1 class="alt-font fs-50 fw-600 text-capitalize text-base-color mb-0">Booking Confirmed!</h1>
                <ol class="breadcrumb justify-content-center mt-3 mb-0">
                    <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>" class="text-base-color">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Success</li>
                </ol>
            </div>
        </div>
    </div>
</section>

<section class="pt-4 pb-4 position-relative overflow-hidden">
    <div class="container">
        <div class="box-shadow-quadruple-large overflow-hidden w-800px sm-w-100 mx-auto bg-spring-wood">
            <div class="row g-0 justify-content-center align-items-center services-box-style-02 overflow-hidden">
                <div class="col-12 col-xl-6 services-box-img h-100">
                    <img src="<?= base_url(); ?><?php echo html_escape($booking_details->event_img); ?>" alt="<?php echo html_escape($booking_details->event_title); ?>" data-no-retina="">
                </div>
                <div class="col-12 col-xl-6 h-100 d-flex flex-column">
                    <div class="p-20px">
                        <p class="alt-font fs-20 fw-600 text-dark-gray mb-10px"><?php echo html_escape($booking_details->event_title); ?></p>
                        <p class="text-black fs-14 mb-10px"><strong>No of Tickets :</strong> <?php echo $booking_details->num_tickets; ?></p>
                        <p class="text-black fs-14 mb-10px"><strong>Slot :</strong> <?php echo html_escape($booking_details->slot_name); ?></p>
                        <p class="text-black fs-14 mb-10px">
                            <strong>Timing :</strong>
                            <?php echo date('F j, Y', strtotime($booking_details->event_date)); ?> | <?php echo date('h:i A', strtotime($booking_details->start_time)); ?> - <?php echo date('h:i A', strtotime($booking_details->end_time)); ?>
                        </p>
                        <p class="text-black fs-14 mb-0">
                            <strong>Venue :</strong>
                            <?php echo html_escape($booking_details->venue); ?>
                        </p>
                    </div>
                </div>
                <div class="col-12 col-xl-6 services-box-img h-100 d-flex flex-column align-items-center align-items-md-start">
                    <?php if (!empty($booking_details->qr_code_filename)): ?>
                        <img src="<?php echo base_url('assets/qrcodes/' . $booking_details->qr_code_filename); ?>" alt="QR Code for Booking ID <?php echo $booking_details->id; ?>" class="w-150px h-150px mb-20px border" data-no-retina="">
                        <p class="text-black fs-14 mb-0 fw-600">Get your ticket scanned at the entrance</p>
                    <?php endif; ?>
                </div>
                <div class="col-12 col-xl-6 p-20px bg-white">
                    <p class="fs-20 fw-600 text-dark-gray mb-0">Booking Details</p>
                    <p class="fs-20 fw-600 text-dark-gray mb-0">Your booking is confirmed</p>
                    <table class="table table-hover table-bordered fw-600">
                        <tbody>
                            <tr>
                                <td class="text-black fs-14 mb-0">Ticket ID</td>
                                <td class="text-black fs-14 mb-0"><?php echo $booking_details->id; ?></td>
                            </tr>
                            <tr>
                                <td class="text-black fs-14 mb-0">Booking Date</td>
                                <td class="text-black fs-14 mb-0"><?php echo date('jS F Y', strtotime($booking_details->booking_date)); ?></td>
                            </tr>
                            <tr>
                                <td class="text-black fs-14 mb-0">Booking Time</td>
                                <td class="text-black fs-14 mb-0"><?php echo date('h:i A', strtotime($booking_details->booking_date)); ?></td>
                            </tr>
                            <tr>
                                <td class="text-black fs-14 mb-0">Payment Method</td>
                                <td class="text-black fs-14 mb-0">Online (Razorpay)</td>
                            </tr>
                            <tr>
                                <td class="text-black fs-14 mb-0">Payment Status</td>
                                <td class="text-black fs-14 mb-0"><?php echo ucfirst($booking_details->payment_status); ?></td>
                            </tr>
                            <tr>
                                <td class="text-black fs-14 mb-0">Total Amount</td>
                                <td class="text-black fs-14 mb-0">₹ <?php echo number_format($booking_details->final_price, 2); ?></td>
                            </tr>
                        </tbody>
                    </table>
                </div>
                <div class="col-12 col-xl-12 p-20px bg-white">
                    <p class="fs-18 fw-600 text-dark-gray mb-10px">Participant(s) Details:</p>
                    <ul class="list-group list-group-flush mt-0 mb-10px">
                        <?php foreach ($booking_details->participants as $index => $person): ?>
                            <li class="list-group-item fs-14 text-black p-0">
                                <strong>Participant <?php echo $index + 1; ?>:</strong> <?php echo html_escape($person->name); ?> (<?php echo html_escape($person->email); ?>)
                                <br> <em><strong>Preference:</strong> <?php echo ucfirst($person->preference); ?></em>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <p class="fs-18 fw-600 text-dark-gray mb-10px">An email with your ticket details has been sent to <strong><?php echo html_escape($booking_details->participants[0]->email); ?></strong>.</p>
                    <a href="<?php echo base_url(); ?>" class="btn btn-small btn-rounded btn-box-shadow bg-red text-white">
                        Back to Home
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>