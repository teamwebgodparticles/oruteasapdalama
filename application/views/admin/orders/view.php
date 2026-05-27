<main id="main" class="main">

    <div class="pagetitle">
        <h1 class="fw-bold">Order #<?= $order->id; ?></h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard'); ?>">Home</a></li>
                <li class="breadcrumb-item"><a href="<?= base_url('admin/orders'); ?>">Orders</a></li>
                <li class="breadcrumb-item active">Order #<?= $order->id; ?></li>
            </ol>
        </nav>
    </div>

    <section class="section">

        <div class="row g-4">

            <!-- LEFT COLUMN -->
            <div class="col-lg-8">

                <!-- ORDER SUMMARY -->
                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">

                        <h4 class="fw-bold mb-4">Order Summary</h4>

                        <div class="row">

                            <!-- Customer Details -->
                            <div class="col-md-6 mb-4">
                                <h6 class="text-uppercase text-muted fw-600 mb-2">Customer Details</h6>
                                <p class="mb-1"><strong>Name:</strong> <?= html_escape($order->name); ?></p>
                                <p class="mb-1"><strong>Email:</strong> <?= html_escape($order->email); ?></p>
                                <p class="mb-1"><strong>Phone:</strong> <?= html_escape($order->phone); ?></p>

                                <p class="mb-0">
                                    <strong>Address:</strong><br>
                                    <?= nl2br(html_escape($order->address)); ?><br>
                                    <?= html_escape($order->city); ?>,
                                    <?= html_escape($order->state); ?>,
                                    <?= html_escape($order->country); ?> -
                                    <?= html_escape($order->pincode); ?>
                                </p>
                            </div>

                            <!-- Payment Details -->
                            <div class="col-md-6 mb-4">
                                <h6 class="text-uppercase text-muted fw-600 mb-2">Payment</h6>

                                <p class="mb-1">
                                    <strong>Total Amount:</strong>
                                    <span class="fw-bold text-primary">₹<?= number_format($order->total_amount, 2); ?></span>
                                </p>

                                <p class="mb-1">
                                    <strong>Payment Status:</strong>
                                    <?php if ($order->payment_status == 'completed'): ?>
                                        <span class="badge bg-success">Completed</span>
                                    <?php elseif ($order->payment_status == 'failed'): ?>
                                        <span class="badge bg-danger">Failed</span>
                                    <?php else: ?>
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    <?php endif; ?>
                                </p>

                                <p class="mb-1">
                                    <strong>Order Status:</strong>
                                    <span class="badge bg-info"><?= ucfirst($order->order_status); ?></span>
                                </p>

                                <p class="mb-0"><strong>Order Date:</strong>
                                    <?= date('d M Y, h:i A', strtotime($order->created_at)); ?></p>
                            </div>

                        </div>

                    </div>
                </div>

                <!-- ORDER ITEMS -->
                <div class="card border-0 shadow-sm mt-4">
                    <div class="card-body p-4">

                        <h4 class="fw-bold mb-3">Order Items</h4>

                        <table class="table align-middle table-hover">
                            <thead class="table-light">
                                <tr>
                                    <th style="width:50%">Product</th>
                                    <th class="text-center">Qty</th>
                                    <th class="text-end">Price</th>
                                    <th class="text-end">Subtotal</th>
                                </tr>
                            </thead>

                            <tbody>

                                <?php foreach ($items as $item): ?>

                                    <?php
                                    $thumb = $this->db->get_where('product_images', [
                                        'product_id' => $item->product_id,
                                        'is_thumbnail' => 1
                                    ])->row();

                                    $thumb_url = $thumb ? base_url($thumb->image_url) : base_url('assets/no-image.png');
                                    ?>

                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <img src="<?= $thumb_url; ?>" class="rounded border me-3"
                                                    width="55" height="55" style="object-fit:cover;">
                                                <div><?= html_escape($item->product_name); ?></div>
                                            </div>
                                        </td>

                                        <td class="text-center"><?= $item->quantity; ?></td>
                                        <td class="text-end">₹<?= number_format($item->price, 2); ?></td>
                                        <td class="text-end fw-bold">₹<?= number_format($item->subtotal, 2); ?></td>
                                    </tr>

                                <?php endforeach; ?>

                            </tbody>
                        </table>

                        <hr>

                        <!-- Total Calculation -->
                        <div class="d-flex justify-content-end">
                            <table class="table w-auto mb-0">
                                <tr>
                                    <th class="text-end pe-4">Subtotal:</th>
                                    <td class="text-end">₹<?= number_format($order->total_amount, 2); ?></td>
                                </tr>
                                <tr>
                                    <th class="text-end pe-4">Final Amount:</th>
                                    <td class="text-end fw-bold text-primary">
                                        ₹<?= number_format($order->total_amount, 2); ?>
                                    </td>
                                </tr>
                            </table>
                        </div>

                    </div>
                </div>

            </div>

            <!-- RIGHT COLUMN -->
            <div class="col-lg-4">

                <!-- ACTIONS -->
                <div class="card border-0 shadow-sm">
                    <div class="card-body text-center p-4">

                        <h5 class="fw-bold mb-3">Order Actions</h5>

                        <button class="btn btn-primary w-100 mb-2" id="updateStatusBtn">Update Order Status</button>

                        <a href="<?= base_url('admin/orders/invoice/' . $order->id); ?>"
                            class="btn btn-outline-primary w-100">
                            Download Invoice
                        </a>
                    </div>
                </div>

                <!-- STATUS SUMMARY -->
                <div class="card border-0 shadow-sm mt-4">
                    <div class="card-body p-4">

                        <h5 class="fw-bold mb-3">Status Summary</h5>

                        <p class="mb-1"><strong>Payment:</strong> <?= ucfirst($order->payment_status); ?></p>
                        <p class="mb-1"><strong>Order:</strong> <?= ucfirst($order->order_status); ?></p>
                        <p class="mb-0"><strong>Created:</strong>
                            <?= date('d M Y, h:i A', strtotime($order->created_at)); ?>
                        </p>

                    </div>
                </div>

            </div>

        </div>

    </section>

</main>
<!-- Update Status Modal -->
<div class="modal fade" id="orderStatusModal" tabindex="-1">
    <div class="modal-dialog">
        <form id="updateStatusForm" class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title fw-bold">Update Order Status</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">

                <label class="form-label fw-600">Select New Status</label>
                <select name="order_status" class="form-select" required>
                    <option value="processing">Processing</option>
                    <option value="shipped">Shipped</option>
                    <option value="delivered">Delivered</option>
                    <option value="cancelled">Cancelled</option>
                </select>

                <input type="hidden" name="order_id" value="<?= $order->id; ?>">

            </div>

            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Update</button>
            </div>

        </form>
    </div>
</div>

<script>
    document.getElementById("updateStatusBtn").addEventListener("click", function() {
        let modal = new bootstrap.Modal(document.getElementById("orderStatusModal"));
        modal.show();
    });

    // Submit form AJAX
    document.getElementById("updateStatusForm").addEventListener("submit", function(e) {
        e.preventDefault();

        fetch("<?= base_url('admin/orders/update_status'); ?>", {
                method: "POST",
                body: new FormData(this)
            })
            .then(res => res.json())
            .then(data => {
                if (data.status == "success") {
                    alert("Order status updated!");
                    location.reload();
                } else {
                    alert("Error updating status");
                }
            });
    });
</script>


<style>
    .table td,
    .table th {
        vertical-align: middle;
    }
</style>