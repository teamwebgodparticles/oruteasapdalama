<main id="main" class="main">
    <div class="pagetitle">
        <h1><?= isset($coupon) ? 'Edit Coupon' : 'Add New Coupon'; ?></h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard'); ?>">Home</a></li>
                <li class="breadcrumb-item"><a href="<?= base_url('admin/manage_coupons'); ?>">Manage Coupons</a></li>
                <li class="breadcrumb-item active"><?= isset($coupon) ? 'Edit Coupon' : 'Add New Coupon'; ?></li>
            </ol>
        </nav>
    </div>
    <section class="section">
        <div class="row">
            <div class="col-lg-12 mt-4">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title"><?= isset($coupon) ? 'Update Coupon Details' : 'Enter New Coupon Details'; ?></h5>
                        <?php if ($this->session->flashdata('error')): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <?= $this->session->flashdata('error'); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>
                        <?= validation_errors('<div class="alert alert-danger">', '</div>'); ?>
                        <?= form_open(isset($coupon) ? 'admin/edit_coupon/' . $coupon->id : 'admin/add_coupon', 'class="needs-validation" novalidate'); ?>
                            <div class="row g-3">
                                <div class="col-md-6 mb-3">
                                    <label for="coupon_code" class="form-label">Coupon Code <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" id="coupon_code" name="coupon_code" value="<?= set_value('coupon_code', $coupon->coupon_code ?? ''); ?>" required <?= isset($coupon) ? 'readonly' : ''; ?>>
                                    <div class="invalid-feedback">Please enter a unique coupon code.</div>
                                    <?php if (isset($coupon)): ?><small class="form-text text-muted">Coupon code cannot be changed after creation.</small><?php endif; ?>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="discount_type" class="form-label">Discount Type <span class="text-danger">*</span></label>
                                    <select id="discount_type" name="discount_type" class="form-select" required>
                                        <option value="">Select Type</option>
                                        <option value="flat" <?= set_select('discount_type', 'flat', (isset($coupon) && $coupon->discount_type == 'flat')); ?>>Flat Amount</option>
                                        <option value="percentage" <?= set_select('discount_type', 'percentage', (isset($coupon) && $coupon->discount_type == 'percentage')); ?>>Percentage</option>
                                    </select>
                                    <div class="invalid-feedback">Please select a discount type.</div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="discount_value" class="form-label">Discount Value <span class="text-danger">*</span></label>
                                    <input type="number" step="0.01" class="form-control" id="discount_value" name="discount_value" value="<?= set_value('discount_value', $coupon->discount_value ?? ''); ?>" required min="0.01">
                                    <div class="invalid-feedback">Please enter a valid discount value greater than 0.</div>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label for="min_tickets" class="form-label">Min Tickets <span class="text-danger">*</span></label>
                                    <input type="number" class="form-control" id="min_tickets" name="min_tickets" value="<?= set_value('min_tickets', $coupon->min_tickets ?? '1'); ?>" required min="1">
                                    <div class="invalid-feedback">Please enter minimum 1 ticket.</div>
                                </div>
                                <div class="col-md-3 mb-3">
                                    <label for="max_tickets" class="form-label">Max Tickets (Optional)</label>
                                    <input type="number" class="form-control" id="max_tickets" name="max_tickets" value="<?= set_value('max_tickets', $coupon->max_tickets ?? ''); ?>" min="<?= set_value('min_tickets', $coupon->min_tickets ?? '1'); ?>">
                                    <div class="invalid-feedback">Max tickets must be greater than or equal to min tickets.</div>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="max_usage" class="form-label">Max Usage (Optional)</label>
                                    <input type="number" class="form-control" id="max_usage" name="max_usage" value="<?= set_value('max_usage', $coupon->max_usage ?? ''); ?>" min="0">
                                    <div class="invalid-feedback">Max usage must be a non-negative integer.</div>
                                    <small class="form-text text-muted">Leave empty for unlimited usage.</small>
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="current_usage" class="form-label">Current Usage</label>
                                    <input type="number" class="form-control" id="current_usage" name="current_usage" value="<?= html_escape($coupon->current_usage ?? '0'); ?>" readonly>
                                    <small class="form-text text-muted">This field is automatically updated by the system.</small>
                                </div>
                                <div class="col-12 mb-3">
                                    <label for="description_line1" class="form-label">Description Line 1 (Short)</label>
                                    <input type="text" class="form-control" id="description_line1" name="description_line1" value="<?= set_value('description_line1', $coupon->description_line1 ?? ''); ?>" maxlength="255">
                                </div>
                                <div class="col-12 mb-3">
                                    <label for="description_line2" class="form-label">Description Line 2 (Longer)</label>
                                    <input type="text" class="form-control" id="description_line2" name="description_line2" value="<?= set_value('description_line2', $coupon->description_line2 ?? ''); ?>" maxlength="255">
                                </div>
                                <div class="col-md-6 mb-3">
                                    <label for="status" class="form-label">Status <span class="text-danger">*</span></label>
                                    <select id="status" name="status" class="form-select" required>
                                        <option value="1" <?= set_select('status', '1', (isset($coupon) && $coupon->status == 1)); ?>>Active</option>
                                        <option value="0" <?= set_select('status', '0', (isset($coupon) && $coupon->status == 0)); ?>>Inactive</option>
                                    </select>
                                    <div class="invalid-feedback">Please select a status.</div>
                                </div>

                                <div class="col-12 mb-3 text-center">
                                    <button type="submit" class="btn btn-outline-primary rounded-pill"><?= isset($coupon) ? 'Update Coupon' : 'Add Coupon'; ?></button>
                                    <a href="<?= base_url('admin/coupons'); ?>" class="btn btn-outline-primary rounded-pill ms-2">Cancel</a>
                                </div>
                            </div>
                        <?= form_close(); ?>

                    </div>
                </div>
            </div>
        </div>
    </section>
</main>