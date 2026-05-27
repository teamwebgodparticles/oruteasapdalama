<main id="main" class="main">
    <div class="pagetitle mb-5">
        <h1>Manage Coupons</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard'); ?>">Home</a></li>
                <li class="breadcrumb-item active">Manage Coupons</li>
            </ol>
        </nav>
    </div>
    <section class="section">
        <?php if ($this->session->flashdata('success')): ?>
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                <?= $this->session->flashdata('success'); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>

        <?php if ($this->session->flashdata('error')): ?>
            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                <?= $this->session->flashdata('error'); ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        <?php endif; ?>
        <div class="row mb-5">
            <div class="col-lg-12">
                <div class="card mb-0">
                    <div class="card-body p-3 table-container">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="card-title">Coupons</h5>
                            <a href="<?= base_url('admin/events'); ?>" class="btn btn-outline-primary rounded-pill">Add Coupon (Inside Event)</a>
                        </div>
                        <?php if (!empty($coupons)): ?>
                            <table class="table table-hover table-scroll" style="table-layout: fixed;width: 100%;">
                                <thead>
                                    <tr>
                                        <th>Code</th>
                                        <th>Event</th>
                                        <th>Used</th>
                                        <th class="text-center" style="width:80px;">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($coupons as $c): ?>
                                        <tr>
                                            <td class="fw-bold"><?= html_escape($c->coupon_code); ?></td>
                                            <td><?= html_escape($c->event_title ?? '—'); ?></td>
                                            <td><?= (int) ($c->current_usage ?? 0); ?></td>
                                            <td class="text-center">
                                                <a href="<?= base_url('admin/events/edit/' . ($c->event_id ?? 0)); ?>"
                                                    class="btn btn-sm btn-outline-primary" title="View Event">
                                                    <i class="bi bi-eye"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <div class="alert alert-info" role="alert">
                                No coupons found
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<style>
    .table td,
    .table th {
        vertical-align: middle;
    }

    .table-hover tbody tr:hover {
        background-color: #f8f9fb;
    }
</style>