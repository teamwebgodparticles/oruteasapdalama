<main id="main" class="main">
    <div class="pagetitle mb-5">
        <h1>Attendance Details</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard'); ?>">Home</a></li>
                <li class="breadcrumb-item active">Attendance</li>
            </ol>
        </nav>
    </div>
    <section class="section dashboard">
        <div class="row mb-5">
            <div class="col-lg-12">
                <div class="card mb-0">
                    <div class="card-body p-4">
                        <h5 class="card-title p-0">Filter Event</h5>
                        <form class="row g-3" method="GET" action="<?= base_url('admin/attendance_details'); ?>">
                            <div class="col-md-4">
                                <label for="event_id" class="form-label">Event Name</label>
                                <select id="event_id" name="event_id" class="form-select">
                                    <option value="">All Events</option>
                                    <?php if (!empty($events)): ?>
                                        <?php foreach ($events as $event): ?>
                                            <option value="<?= html_escape($event->id); ?>" <?= ($selected_event_id == $event->id) ? 'selected' : ''; ?>>
                                                <?= html_escape($event->title); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                            <div class="col-md-4">
                                <label for="slot_id" class="form-label">Event Slot</label>
                                <select id="slot_id" name="slot_id" class="form-select">
                                    <option value="">All Slots</option>
                                    <?php if (!empty($slots)): ?>
                                        <?php foreach ($slots as $slot): ?>
                                            <option value="<?= html_escape($slot->id); ?>" <?= ($selected_slot_id == $slot->id) ? 'selected' : ''; ?>>
                                                <?= html_escape($slot->name); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                            <div class="col-md-4 d-flex align-items-end">
                                <button type="submit" class="btn btn-outline-primary me-2">Filter</button>
                                <a href="<?= base_url('admin/attendance_details'); ?>" class="btn btn-outline-secondary">Clear Filter</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </section>
    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="card">
                    <div class="card-body p-3 table-container">
                        <div class="d-flex justify-content-between">
                            <h5 class="card-title p-2 mb-2">Attendance Records</h5>
                            <?php
                            $pdf_download_url = base_url('admin/download_attendance_pdf');
                            if (!empty($selected_event_id)) {
                                $pdf_download_url .= '?event_id=' . html_escape($selected_event_id);
                            }
                            ?>
                            <a href="<?= $pdf_download_url; ?>" class="btn btn-outline-primary bg-second-color text-white p-2 mb-2">Download PDF</a>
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
                                                <?php if ($record->is_present === '1'): ?>
                                                    <span class="badge bg-success">Present</span>
                                                <?php elseif ($record->is_present === '0'): ?>
                                                    <span class="badge bg-danger">Absent</span>
                                                <?php else: ?>
                                                    <span class="badge bg-warning text-dark">Not Marked</span>
                                                <?php endif; ?>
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