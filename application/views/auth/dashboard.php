<section class="pt-0 pb-0 top-space-margin h-200px bg-very-light-gray position-relative overflow-hidden">
    <div class="container h-100">
        <div class="row h-100 align-items-center justify-content-center">
            <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center">
                <div>
                    <h2 class="fs-40 fw-800 alt-font text-white lh-50 mb-10px">Dashboard</h2>
                    <div class="text-white">Hello, <?= htmlspecialchars($this->session->userdata('user_name')); ?></div>
                </div>
                <div class="mt-3 mt-md-0">
                    <a href="<?= site_url('logout'); ?>"
                        class="btn btn-medium btn-expand-ltr text-white btn-rounded d-table d-lg-inline-block lg-mb-15px md-mx-auto">
                        <span class="bg-danger"></span> Logout
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="pt-40px pb-40px position-relative overflow-hidden">
    <div class="container">
        <?php if (!empty($is_member)): ?>
            <div class="member pt-20px pb-20px">
                <h4 class="fw-700 text-very-light-gray alt-font mb-20px fs-26">
                    My Membership Card
                </h4>
                <div class="member-card">
                    <img src="<?= base_url('assets/images/logo-white.png'); ?>"
                        class="member-logo"
                        alt="OTS Logo">

                    <div class="member-label">MEMBERSHIP ID</div>
                    <div class="member-id"><?= html_escape($member_id); ?></div>

                    <div class="member-bottom">
                        <div>
                            <div class="member-small">NAME</div>
                            <div class="member-name"><?= strtoupper(html_escape($member_name)); ?></div>
                        </div>

                        <div class="text-end">
                            <div class="member-small">VALID THRU</div>
                            <div class="member-expiry"><?= $member_expiry; ?></div>
                        </div>
                    </div>
                </div>
            </div>
        <?php endif; ?>
        <div class="ticket pt-20px pb-20px">
            <h4 class="fw-700 text-very-light-gray alt-font mb-20px fs-26">
                My Event Tickets</h4>
            <?php if (!empty($my_bookings)): ?>
                <div class="row row-cols-1 row-cols-lg-3 row-cols-md-2">
                    <?php foreach ($my_bookings as $booking): ?>
                        <div class="col mb-20px">
                            <div class="services-box-style-03 border border-color-base-color bg-base-color 
                                    border-radius-20px p-0 overflow-hidden h-100 d-flex flex-column">
                                <div class="position-relative">
                                    <img src="<?= base_url(); ?><?= htmlspecialchars($booking->event_img); ?>"
                                        alt="<?= htmlspecialchars($booking->event_title); ?>"
                                        class="w-100" data-no-retina="">
                                    <span class="badge bg-red position-absolute top-10px right-10px text-white p-10px">
                                        <?= intval($booking->num_tickets ?? count($booking->participants)); ?> Ticket(s)
                                    </span>
                                </div>
                                <div class="text-start position-relative p-20px flex-grow-1 bg-very-light-gray">
                                    <h3 class="fs-22 fw-800 alt-font text-white lh-30 mb-10px text-clamp-2">
                                        <?= htmlspecialchars($booking->event_title); ?>
                                    </h3>
                                    <p class="second-font text-white fs-14 mb-5px">
                                        <strong>Date & Time :</strong>
                                        <?= date('M j, Y', strtotime($booking->event_date)); ?> •
                                        <?= date('h:i A', strtotime($booking->start_time)); ?>
                                    </p>
                                    <p class="second-font text-white fs-14 mb-5px">
                                        <strong>Venue :</strong> <?= htmlspecialchars($booking->venue); ?>
                                    </p>
                                    <p class="second-font text-white fs-14 mb-15px">
                                        <strong>Booking ID :</strong> #<?= htmlspecialchars($booking->id); ?>
                                    </p>
                                    <!-- <h3 class="fs-18 fw-800 alt-font text-very-light-gray lh-30 mb-10px">
                                        Members / Attendees
                                    </h3>
                                    <?php if (!empty($booking->participants)): ?>
                                        <?php foreach ($booking->participants as $p): ?>
                                            <div class="p-10px mb-10px bg-white border-radius-10px box-shadow">
                                                <p class="second-font text-dark fs-14 mb-1">
                                                    <strong>Name:</strong> <?= htmlspecialchars($p->name); ?>
                                                </p>
                                                <p class="second-font text-dark fs-14 mb-1">
                                                    <strong>Phone:</strong> <?= htmlspecialchars($p->phone); ?>
                                                </p>
                                                <p class="second-font text-dark fs-14 mb-1">
                                                    <strong>Email:</strong> <?= htmlspecialchars($p->email); ?>
                                                </p>
                                                <p class="second-font text-dark fs-14 mb-1">
                                                    <strong>Preference:</strong> <?= htmlspecialchars($p->preference); ?>
                                                </p>
                                                <p class="second-font text-dark fs-14 mb-1">
                                                    <strong>Instagram:</strong> <?= htmlspecialchars($p->instagram ?? '-'); ?>
                                                </p>
                                                <?php
                                                $photo = !empty($p->photo_consent) ? ucfirst($p->photo_consent) : null;
                                                $video = !empty($p->video_consent) ? ucfirst($p->video_consent) : null;
                                                ?>

                                                <?php if ($photo || $video): ?>
                                                    <p class="second-font text-dark fs-14 mb-0">
                                                        <strong>Photography / Videography:</strong>
                                                        <?= $photo ?: '-' ?> / <?= $video ?: '-' ?>
                                                    </p>
                                                <?php endif; ?>
                                            </div>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <p class="second-font text-dark fs-14">No member details available.</p>
                                    <?php endif; ?>
                                    <?php if (!empty($booking->amount) || !empty($booking->total_amount)): ?>
                                        <p class="mt-10px fs-16 fw-700 text-success alt-font">
                                            Paid: ₹<?= number_format($booking->amount ?? $booking->total_amount, 2); ?>
                                        </p>
                                    <?php endif; ?> -->
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="alert alert-light text-muted">No event tickets found.</div>
            <?php endif; ?>
        </div>
        <div class="order pt-20px pb-20px">
            <h4 class="fw-700 text-very-light-gray alt-font mb-20px fs-26">
                Your Order History
            </h4>
            <?php if (!empty($my_orders)): ?>
                <div class="row row-cols-1 row-cols-lg-2 row-cols-md-2">
                    <?php foreach ($my_orders as $order): ?>
                        <div class="col mb-20px">
                            <div class="order-box bg-white border rounded-4 shadow-sm p-3 mb-4" style="font-size:14px;">
                                <table class="table table-borderless mb-3 small">
                                    <tr>
                                        <th class="text-muted w-25 fs-13">Order ID</th>
                                        <td>#<?= htmlspecialchars($order->id); ?></td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted fs-13">Order Date</th>
                                        <td><?= date('d M Y', strtotime($order->created_at)); ?></td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted fs-13">Order Status</th>
                                        <td>
                                            <?php
                                            $badgeClass = 'badge bg-secondary';
                                            if ($order->order_status === 'processing') $badgeClass = 'badge bg-warning text-dark';
                                            if ($order->order_status === 'shipped')    $badgeClass = 'badge bg-info text-dark';
                                            if ($order->order_status === 'delivered')  $badgeClass = 'badge bg-success';
                                            if ($order->order_status === 'cancelled')  $badgeClass = 'badge bg-danger';
                                            ?>
                                            <span class="<?= $badgeClass; ?> text-uppercase px-2 py-1" style="font-size:11px;">
                                                <?= htmlspecialchars($order->order_status); ?>
                                            </span>
                                        </td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted fs-13">Payment Status</th>
                                        <td><?= htmlspecialchars(ucfirst($order->payment_status ?? 'N/A')); ?></td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted fs-13">Razorpay Order ID</th>
                                        <td><?= htmlspecialchars($order->razorpay_order_id ?? '-'); ?></td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted fs-13">Razorpay Payment ID</th>
                                        <td><?= htmlspecialchars($order->razorpay_payment_id ?? '-'); ?></td>
                                    </tr>
                                </table>
                                <h6 class="fw-bold fs-16 mt-3 mb-2">Order Items</h6>
                                <div class="table-responsive">
                                    <table class="table table-sm align-middle mb-0" style="font-size:13px;">
                                        <thead class="table-light">
                                            <tr>
                                                <th>Product</th>
                                                <th class="text-center" style="width: 60px;">Qty</th>
                                                <th class="text-end" style="width: 100px;">Price</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if (!empty($order->items)): ?>
                                                <?php foreach ($order->items as $it): ?>
                                                    <tr>
                                                        <td>
                                                            <div class="d-flex align-items-center">
                                                                <?php if (!empty($it->product_image)): ?>
                                                                    <img src="<?= htmlspecialchars($it->product_image); ?>"
                                                                        alt="Product"
                                                                        class="rounded me-2"
                                                                        style="width:42px; height:42px; object-fit:cover;">
                                                                <?php endif; ?>
                                                                <div>
                                                                    <div class="fw-semibold" style="font-size:13px;"><?= htmlspecialchars($it->product_name ?? 'Product'); ?></div>
                                                                    <?php if (!empty($it->product_sku)): ?>
                                                                        <small class="text-muted"><?= htmlspecialchars($it->product_sku); ?></small>
                                                                    <?php endif; ?>
                                                                </div>
                                                            </div>
                                                        </td>

                                                        <td class="text-center"><?= intval($it->qty ?? 1); ?></td>

                                                        <td class="text-end">₹ <?= number_format(floatval($it->price ?? 0), 2); ?></td>
                                                    </tr>
                                                <?php endforeach; ?>
                                            <?php else: ?>
                                                <tr>
                                                    <td colspan="3" class="text-muted text-center small">No items found.</td>
                                                </tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
                                </div>
                                <h6 class="fw-bold fs-16 mt-4 mb-2">Price Summary</h6>
                                <table class="table table-borderless small mb-0">
                                    <tr>
                                        <td class="text-muted">Subtotal</td>
                                        <td class="text-end fw-semibold">₹ <?= number_format(floatval($order->subtotal ?? 0), 2); ?></td>
                                    </tr>
                                    <tr>
                                        <td class="text-muted">Shipping</td>
                                        <td class="text-end fw-semibold">₹ <?= number_format(floatval($order->delivery_charge ?? 0), 2); ?></td>
                                    </tr>
                                    <tr class="border-top">
                                        <td class="fw-bold fs-15 pt-2">Total</td>
                                        <td class="fw-bold fs-15 pt-2 text-end">₹ <?= number_format(floatval($order->total_amount ?? 0), 2); ?></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="alert alert-light">No shop orders found.</div>
            <?php endif; ?>
        </div>
    </div>
</section>

<style>
    .member-card {
        position: relative;
        width: 100%;
        max-width: 420px;
        aspect-ratio: 1.65 / 1;
        padding: 22px;
        border-radius: 18px;

        background: linear-gradient(135deg,
                #BF953F 0%,
                #FCF6BA 45%,
                #B38728 70%,
                #FBF5B7 100%);

        border: 1px solid #C49835;
        box-shadow: 0 12px 30px rgba(0, 0, 0, 0.25);

        color: #3e2a07;
        font-family: "Courier New", Courier, monospace;

        overflow: hidden;
    }

    /* soft gold shine */
    .member-card::before {
        content: "";
        position: absolute;
        inset: 0;
        background: linear-gradient(120deg,
                rgba(255, 255, 255, 0.15),
                transparent 60%);
        pointer-events: none;
    }

    /* LOGO */
    .member-logo {
        height: 26px;
        display: block;
        margin-bottom: 18px;
        filter: drop-shadow(0 1px 2px rgba(0, 0, 0, 0.35));
    }

    /* LABEL */
    .member-label {
        font-size: 10px;
        letter-spacing: 1.5px;
        font-weight: bold;
        color: #5c4008;
    }

    /* MEMBER ID */
    .member-id {
        font-size: 24px;
        letter-spacing: 3px;
        font-weight: bold;
        margin: 6px 0 22px;
        text-shadow: 1px 1px 0 rgba(255, 255, 255, 0.4);
    }

    /* BOTTOM ROW */
    .member-bottom {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
    }

    /* SMALL LABEL */
    .member-small {
        font-size: 9px;
        letter-spacing: 1px;
        font-weight: bold;
        color: #5c4008;
    }

    /* NAME */
    .member-name {
        font-size: 15px;
        font-weight: bold;
        margin-top: 3px;
        text-transform: uppercase;
        text-shadow: 1px 1px 0 rgba(255, 255, 255, 0.4);
    }

    /* EXPIRY */
    .member-expiry {
        font-size: 15px;
        font-weight: bold;
        margin-top: 3px;
        text-shadow: 1px 1px 0 rgba(255, 255, 255, 0.4);
    }

    /* MOBILE */
    @media (max-width: 480px) {
        .member-card {
            padding: 18px;
        }

        .member-id {
            font-size: 20px;
            letter-spacing: 2px;
        }

        .member-name,
        .member-expiry {
            font-size: 14px;
        }
    }
</style>