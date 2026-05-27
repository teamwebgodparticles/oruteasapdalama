<main id="main" class="main">

    <div class="pagetitle">
        <h1 class="fw-bold">Manage Orders</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard'); ?>">Home</a></li>
                <li class="breadcrumb-item active">Orders</li>
            </ol>
        </nav>
    </div>

    <section class="section">

        <div class="card shadow-sm border-0">
            <div class="card-body p-4">

                <h5 class="card-title">Orders</h5>

                <?php if (!empty($orders)): ?>
                    <div class="table-responsive">
                        <table class="table table-hover table-bordered align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th>ID</th>
                                    <th>Customer</th>
                                    <th>Phone</th>
                                    <th>Email</th>
                                    <th>Total Amount</th>
                                    <th>Payment Status</th>
                                    <th>Order Status</th>
                                    <th>Created At</th>
                                    <th class="text-center">Actions</th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php foreach ($orders as $o): ?>
                                    <tr>
                                        <td>#<?= $o->id; ?></td>
                                        <td><?= html_escape($o->name); ?></td>
                                        <td><?= html_escape($o->phone); ?></td>
                                        <td><?= html_escape($o->email); ?></td>

                                        <td>
                                            ₹ <?= number_format($o->total_amount, 2); ?>
                                        </td>

                                        <td>
                                            <?php if ($o->payment_status == 'completed'): ?>
                                                <span class="badge bg-success">Paid</span>
                                            <?php elseif ($o->payment_status == 'failed'): ?>
                                                <span class="badge bg-danger">Failed</span>
                                            <?php else: ?>
                                                <span class="badge bg-warning text-dark">Pending</span>
                                            <?php endif; ?>
                                        </td>

                                        <td>
                                            <span class="badge bg-info"><?= ucfirst($o->order_status); ?></span>
                                        </td>

                                        <td><?= date('d M Y, h:i A', strtotime($o->created_at)); ?></td>

                                        <td class="text-center">
                                            <a href="<?= base_url('admin/orders/view/' . $o->id); ?>"
                                                class="btn btn-sm btn-outline-primary">
                                                View
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>

                        </table>
                    </div>
                <?php else: ?>
                    <div class="alert alert-info">No orders found.</div>
                <?php endif; ?>

            </div>
        </div>

    </section>

</main>