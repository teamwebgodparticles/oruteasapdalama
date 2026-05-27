<main id="main" class="main">
    <div class="pagetitle mb-5">
        <h1>Attendance Details</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard'); ?>">Home</a></li>
                <li class="breadcrumb-item active">Attendance</li>
            </ol>
        </nav>
        <form method="GET" action="<?= base_url('admin/attendance/all'); ?>">
            <div class="row mb-3">
                <div class="col-md-4">
                    <label>Event</label>
                    <select name="event_id" class="form-control">
                        <option value="">All Events</option>
                        <?php if (!empty($events)): ?>
                            <?php foreach ($events as $event): ?>
                                <option value="<?= $event->id; ?>"
                                    <?= (isset($selected_event_id) && $selected_event_id == $event->id) ? 'selected' : ''; ?>>
                                    <?= html_escape($event->title); ?>
                                </option>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>

                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary me-2">Filter</button>
                    <a href="<?= base_url('admin/attendance/all'); ?>" class="btn btn-secondary">Reset</a>
                </div>
            </div>
        </form>
    </div>
    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body p-3 table-container">
                        <div class="d-flex justify-content-between align-items-center flex-wrap">
                            <h5 class="card-title mb-0">Report Results</h5>
                            <div class="mt-2 mt-md-0">
                                <a href="<?= base_url('admin/attendance/export_pdf?attendance=present' . (!empty($selected_event_id) ? '&event_id=' . $selected_event_id : '')); ?>"
                                    class="btn btn-success btn-sm">
                                    Present PDF
                                </a>
                                <a href="<?= base_url('admin/attendance/export_pdf?attendance=absent' . (!empty($selected_event_id) ? '&event_id=' . $selected_event_id : '')); ?>"
                                    class="btn btn-danger btn-sm">
                                    Absent PDF
                                </a>
                            </div>
                        </div>
                        <table class="table table-hover table-scroll" style="table-layout: fixed;width: 100%;">
                            <thead>
                                <tr>
                                    <th style="width: 10%;">Booking ID</th>
                                    <th style="width: 20%;">Participant Name</th>
                                    <th style="width: 15%;">Phone No</th>
                                    <th style="width: 20%;">Email id</th>
                                    <th style="width: 20%;">Instagram</th>
                                    <th style="width: 10%;">Preference</th>
                                    <th style="width: 15%;">Slot</th>
                                    <th style="width: 15%;">Attendance Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($attendance_records)): ?>
                                    <?php $s_no = 1; ?>
                                    <?php foreach ($attendance_records as $record): ?>
                                        <tr>
                                            <td><?= html_escape($record->booking_id); ?></td>
                                            <td><?= html_escape($record->name); ?></td>
                                            <td><?= html_escape($record->phone_no); ?></td>
                                            <td><?= html_escape($record->email); ?></td>
                                            <td><?= html_escape($record->instagram); ?></td>
                                            <td><?= html_escape($record->participant_preference); ?></td>
                                            <td><?= html_escape($record->slot_name); ?></td>
                                            <td>
                                                <div class="form-check form-switch">
                                                    <input class="form-check-input toggle-attendance"
                                                        type="checkbox"
                                                        data-participant="<?= $record->participant_id; ?>"
                                                        data-booking="<?= $record->booking_id; ?>"
                                                        id="attendance-<?= $record->participant_id; ?>"
                                                        <?= ($record->is_present == 1) ? 'checked' : ''; ?>>

                                                    <label class="form-check-label"
                                                        for="attendance-<?= $record->participant_id; ?>">
                                                        <?= ($record->is_present == 1) ? 'Present' : 'Absent'; ?>
                                                    </label>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="5" class="text-center">No attendance records found.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>