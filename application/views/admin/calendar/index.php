<main id="main" class="main">
    <div class="pagetitle mb-5">
        <h1><?= $page_title; ?></h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard'); ?>">Home</a></li>
                <li class="breadcrumb-item active"><?= $page_title; ?></li>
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
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th>Date and Day</th>
                                    <th>Episode</th>
                                    <th>Topic</th>
                                    <th>Type</th>
                                    <th>Booking</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($calendar as $row): ?>
                                    <tr>
                                        <td><?= $row->event_date; ?>, <?= $row->day; ?></td>
                                        <td><?= $row->episode; ?></td>
                                        <td><?= $row->topic ?: '-'; ?></td>
                                        <td><?= $row->event_type; ?></td>
                                        <td>
                                            <?php if ($row->booking_link): ?>
                                                <a href="<?= $row->booking_link; ?>" target="_blank" class="btn btn-sm btn-outline-info">
                                                    View
                                                </a>
                                            <?php else: ?>
                                                <span class="text-muted">N/A</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="badge <?= $row->status ? 'bg-success' : 'bg-secondary'; ?>">
                                                <?= $row->status ? 'Active' : 'Inactive'; ?>
                                            </span>
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-outline-primary editCalendar"
                                                data-id="<?= $row->id; ?>">
                                                Edit
                                            </button>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<div class="modal fade" id="calendarModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit Calendar</h5>
                <button class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="calendarForm">
                <div class="modal-body">
                    <input type="hidden" name="id" id="cal_id">
                    <div class="row mb-3">
                        <div class="col-md-4">
                            <label>Episode</label>
                            <input type="text" class="form-control" name="episode" id="episode">
                        </div>
                        <div class="col-md-4">
                            <label>Date</label>
                            <input type="text" class="form-control" name="event_date" id="event_date">
                        </div>
                        <div class="col-md-4">
                            <label>Day</label>
                            <select class="form-select" name="day" id="day">
                                <?php foreach (['Sunday', 'Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday'] as $d): ?>
                                    <option value="<?= $d; ?>"><?= $d; ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label>Topic</label>
                        <input type="text" class="form-control" name="topic" id="topic">
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <label>Event Type</label>
                            <select class="form-select" name="event_type" id="event_type">
                                <option>OTS</option>
                                <option>OTS Repeat</option>
                                <option>OTS Night</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label>Status</label>
                            <select class="form-select" name="status" id="status">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>
                    </div>
                    <div class="mt-3">
                        <label>Booking Link</label>
                        <input type="url" class="form-control" name="booking_link" id="booking_link">
                    </div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button class="btn btn-primary" type="submit">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>