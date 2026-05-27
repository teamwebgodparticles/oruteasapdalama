<main id="main" class="main">
    <div class="pagetitle mb-4">
        <h1>Reports</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard'); ?>">Home</a></li>
                <li class="breadcrumb-item active">Attendance Report</li>
            </ol>
        </nav>
    </div>

    <section class="section">
        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Report Filters</h5>

                <form id="filter-form" action="#" class="row g-3">
                    <div class="col-md-6">
                        <label for="event_id" class="form-label">Event</label>
                        <select id="event_id" name="event_id" class="form-select">
                            <option value="">All Events</option>
                            <?php foreach ($events as $event) : ?>
                                <option value="<?= $event->id; ?>" <?= (isset($filters['event_id']) && $filters['event_id'] == $event->id) ? 'selected' : ''; ?>>
                                    <?= html_escape($event->title); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-md-6" id="slot-filter-container" <?php if ($slot_count <= 1) echo 'style="display: none;"'; ?>>
                        <label for="slot_id" class="form-label">Event Slot</label>
                        <select id="slot_id" name="slot_id" class="form-select">
                            <option value="">All Slots</option>
                            <?php foreach ($slots_for_event as $slot) : ?>
                                <option value="<?= $slot->id; ?>" <?= (isset($filters['slot_id']) && $filters['slot_id'] == $slot->id) ? 'selected' : ''; ?>>
                                    <?= html_escape($slot->slot_name); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="col-12 text-end">
                        <a href="<?= base_url('admin/report'); ?>" class="btn btn-secondary">Reset</a>
                        <button type="button" id="filter-button" class="btn btn-primary">Filter</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                <h5 class="card-title">Customize Columns</h5>
                <div class="row">
                    <div class="col-md-3 col-sm-6">
                        <div class="form-check form-switch">
                            <input class="form-check-input col-toggle" type="checkbox" id="toggle-col-booking-id" data-col-index="1" data-col-name="booking_id" checked>
                            <label class="form-check-label" for="toggle-col-booking-id">Booking ID</label>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="form-check form-switch">
                            <input class="form-check-input col-toggle" type="checkbox" id="toggle-col-participant" data-col-index="2" data-col-name="participant_name" checked>
                            <label class="form-check-label" for="toggle-col-participant">Participant Name</label>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="form-check form-switch">
                            <input class="form-check-input col-toggle" type="checkbox" id="toggle-col-phone" data-col-index="3" data-col-name="phone" checked>
                            <label class="form-check-label" for="toggle-col-phone">Phone No</label>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="form-check form-switch">
                            <input class="form-check-input col-toggle" type="checkbox" id="toggle-col-email" data-col-index="4" data-col-name="email" checked>
                            <label class="form-check-label" for="toggle-col-email">Email id</label>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="form-check form-switch">
                            <input class="form-check-input col-toggle" type="checkbox" id="toggle-col-instagram" data-col-index="5" data-col-name="instagram" checked>
                            <label class="form-check-label" for="toggle-col-instagram">Instagram</label>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="form-check form-switch">
                            <input class="form-check-input col-toggle" type="checkbox" id="toggle-col-preference" data-col-index="6" data-col-name="preference" checked>
                            <label class="form-check-label" for="toggle-col-preference">Preference</label>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="form-check form-switch">
                            <input class="form-check-input col-toggle" type="checkbox" id="toggle-col-photo" data-col-index="7" data-col-name="photography">
                            <label class="form-check-label" for="toggle-col-photo">Consent for Photography</label>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="form-check form-switch">
                            <input class="form-check-input col-toggle" type="checkbox" id="toggle-col-video" data-col-index="8" data-col-name="videography">
                            <label class="form-check-label" for="toggle-col-video">Consent for Videography</label>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6" id="slot-toggle-container" <?php if ($slot_count <= 1) echo 'style="display: none;"'; ?>>
                        <div class="form-check form-switch">
                            <input class="form-check-input col-toggle" type="checkbox" id="toggle-col-slot" data-col-index="9" data-col-name="slot" <?php if ($slot_count > 1) echo 'checked'; ?>>
                            <label class="form-check-label" for="toggle-col-slot">Slot</label>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="form-check form-switch">
                            <input class="form-check-input col-toggle" type="checkbox" id="toggle-col-attendance" data-col-index="10" data-col-name="attendance">
                            <label class="form-check-label" for="toggle-col-attendance">Attendance Status</label>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="form-check form-switch">
                            <input class="form-check-input col-toggle" type="checkbox" id="toggle-col-tickets" data-col-index="11" data-col-name="tickets">
                            <label class="form-check-label" for="toggle-col-tickets">Tickets</label>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="form-check form-switch">
                            <input class="form-check-input col-toggle" type="checkbox" id="toggle-col-amount" data-col-index="12" data-col-name="amount">
                            <label class="form-check-label" for="toggle-col-amount">Amount</label>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="form-check form-switch">
                            <input class="form-check-input col-toggle" type="checkbox" id="toggle-col-payment-id" data-col-index="13" data-col-name="payment_id">
                            <label class="form-check-label" for="toggle-col-payment-id">Payment ID</label>
                        </div>
                    </div>
                    <div class="col-md-3 col-sm-6">
                        <div class="form-check form-switch">
                            <input class="form-check-input col-toggle" type="checkbox" id="toggle-col-payment-status" data-col-index="14" data-col-name="payment_status">
                            <label class="form-check-label" for="toggle-col-payment-status">Payment Status</label>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="card" id="results-card">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-center flex-wrap">
                    <h5 class="card-title mb-0">Report Results</h5>

                    <div class="mt-2 mt-md-0">
                        <a href="<?= base_url('admin/report/export_csv'); ?>?<?= http_build_query($filters); ?>"
                            id="export-csv-link"
                            class="btn btn-success btn-sm mb-2 <?= empty($report_data) ? 'd-none' : ''; ?>">
                            <i class="bi bi-file-earmark-excel"></i> Export to CSV
                        </a>
                        <a href="<?= base_url('admin/report/export_pdf'); ?>?<?= http_build_query($filters); ?>"
                            id="export-pdf-link"
                            class="btn btn-danger btn-sm mb-2 ms-2 <?= empty($report_data) ? 'd-none' : ''; ?>">
                            <i class="bi bi-file-earmark-pdf"></i> Export to PDF
                        </a>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-striped table-bordered table-hover report-table">
                        <thead>
                            <tr>
                                <th scope="col">#</th>
                                <th scope="col">Booking ID</th>
                                <th scope="col">Participant Name</th>
                                <th scope="col">Phone No</th>
                                <th scope="col">Email id</th>
                                <th scope="col">Instagram</th>
                                <th scope="col">Preference</th>
                                <th scope="col">Consent for Photography</th>
                                <th scope="col">Consent for Videography</th>
                                <th scope="col">Slot</th>
                                <th scope="col">Attendance Status</th>
                                <th scope="col">Tickets</th>
                                <th scope="col">Amount</th>
                                <th scope="col">Payment ID</th>
                                <th scope="col">Payment Status</th>
                            </tr>
                        </thead>
                        <tbody id="report-table-body">
                            <?php if (!empty($report_data)) : ?>
                                <?php foreach ($report_data as $index => $row) : ?>
                                    <?php
                                    $eventName = $row->event_title ?? 'EVENT';
                                    $char_count = 3;
                                    $prefix = strtoupper(substr($eventName, 0, $char_count));
                                    $display_id = '#OTS' . $prefix . html_escape($row->booking_id);

                                    $status = html_escape(ucfirst($row->payment_status ?? 'N/A'));
                                    $badge_class = 'bg-warning text-dark';
                                    if ($status == 'Success' || $status == 'Paid' || $status == 'Completed') {
                                        $badge_class = 'bg-success';
                                    } else if ($status == 'Pending') {
                                        $badge_class = 'bg-warning text-dark';
                                    } else if ($status == 'Failed') {
                                        $badge_class = 'bg-danger';
                                    }
                                    ?>
                                    <tr>
                                        <th scope="row"><?= $index + 1; ?></th>
                                        <td><?= $display_id; ?></td>

                                        <td><?= html_escape($row->participant_name); ?></td>
                                        <td><?= html_escape($row->participant_number); ?></td>
                                        <td><?= html_escape($row->participant_email); ?></td>
                                        <td><?= html_escape($row->participant_instagram ?? ''); ?></td>
                                        <td><?= html_escape($row->participant_preference ?? 'N/A'); ?></td>

                                        <td><input type="checkbox" <?= ($row->photo_consent == 'yes') ? 'checked' : ''; ?> disabled /></td>
                                        <td><input type="checkbox" <?= ($row->video_consent == 'yes') ? 'checked' : ''; ?> disabled /></td>

                                        <td><?= html_escape($row->slot_name ?? 'N/A'); ?></td>
                                        <td>
                                            <?php if ($row->is_present) : ?>
                                                <span class="badge bg-success">Present</span>
                                            <?php else : ?>
                                                <span class="badge bg-danger">Absent</span>
                                            <?php endif; ?>
                                        </td>
                                        <td><?= html_escape($row->num_tickets); ?></td>

                                        <td><?= html_escape($row->total_price); ?></td>

                                        <td><?= html_escape($row->razorpay_payment_id ?? 'N/A'); ?></td>
                                        <td><span class="badge <?= $badge_class; ?>"><?= $status; ?></span></td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php else : ?>
                                <tr>
                                    <td colspan="15" class="text-center">No records found matching your criteria.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
</main>
<script>
    document.addEventListener('DOMContentLoaded', function() {

        /* -----------------------------
           CONSTANTS / ELEMENTS
        ------------------------------ */
        const reportTable = document.querySelector('.report-table');
        const allToggles = document.querySelectorAll('.col-toggle');
        const eventSelect = document.getElementById('event_id');
        const slotSelect = document.getElementById('slot_id');

        const baseUrl = '<?= base_url("admin/"); ?>';

        const filterButton = document.getElementById('filter-button');
        const filterForm = document.getElementById('filter-form');
        const tableBody = document.getElementById('report-table-body');

        const exportLink = document.getElementById('export-csv-link');
        const exportPdfLink = document.getElementById('export-pdf-link');
        const resultsCard = document.getElementById('results-card');

        const slotFilterContainer = document.getElementById('slot-filter-container');
        const slotToggleContainer = document.getElementById('slot-toggle-container');
        const slotToggleCheckbox = document.getElementById('toggle-col-slot');

        const slotColumnIndex = slotToggleCheckbox ? slotToggleCheckbox.dataset.colIndex : 9;


        /* -----------------------------
           COLUMN SHOW/HIDE
        ------------------------------ */
        function toggleColumn(index, visible) {
            if (!reportTable) return;

            const col = parseInt(index) + 1;
            const cells = reportTable.querySelectorAll(
                `th:nth-child(${col}), td:nth-child(${col})`
            );

            cells.forEach(cell => {
                cell.style.display = visible ? '' : 'none';
            });
        }

        // Initial state for all toggles
        allToggles.forEach(toggle => {
            toggleColumn(toggle.dataset.colIndex, toggle.checked);

            toggle.addEventListener('change', function() {
                toggleColumn(this.dataset.colIndex, this.checked);
                updateExportLinks();
            });
        });


        /* -----------------------------
           SLOT FILTER VISIBILITY
        ------------------------------ */
        function setSlotVisibility(show) {

            if (show) {
                slotFilterContainer.style.display = '';
                slotToggleContainer.style.display = '';

                slotToggleCheckbox.checked = true;
                toggleColumn(slotColumnIndex, true);

            } else {
                slotFilterContainer.style.display = 'none';
                slotToggleContainer.style.display = 'none';

                slotToggleCheckbox.checked = false;
                toggleColumn(slotColumnIndex, false);

                slotSelect.value = '';
            }
        }


        /* -----------------------------
           EVENT → FETCH SLOTS
        ------------------------------ */
        if (eventSelect && slotSelect) {

            eventSelect.addEventListener('change', function() {

                const eventId = this.value;
                slotSelect.innerHTML = '<option value="">Loading...</option>';

                if (!eventId) {
                    slotSelect.innerHTML = '<option value="">All Slots</option>';
                    setSlotVisibility(false);
                    return;
                }

                fetch(baseUrl + 'report/get_slots_by_event/' + eventId, {
                        method: "GET",
                        headers: {
                            "X-Requested-With": "XMLHttpRequest"
                        }
                    })
                    .then(res => res.json())
                    .then(slots => {

                        slotSelect.innerHTML = '<option value="">All Slots</option>';

                        slots.forEach(slot => {
                            const opt = document.createElement('option');
                            opt.value = slot.id;
                            opt.textContent = slot.slot_name;
                            slotSelect.appendChild(opt);
                        });

                        setSlotVisibility(slots.length > 1);
                    })
                    .catch(err => {
                        console.error("Slot Load Error:", err);
                        slotSelect.innerHTML = '<option value="">Error loading slots</option>';
                        setSlotVisibility(false);
                    });
            });
        }


        /* -----------------------------
           APPLY FILTER
        ------------------------------ */
        if (filterButton) {

            filterButton.addEventListener('click', function() {

                filterButton.disabled = true;
                filterButton.innerHTML =
                    '<span class="spinner-border spinner-border-sm"></span> Filtering...';

                resultsCard.style.opacity = '0.5';

                const params = new URLSearchParams(new FormData(filterForm));

                fetch(baseUrl + 'report/ajax_report?' + params.toString(), {
                        method: 'GET',
                        headers: {
                            'X-Requested-With': 'XMLHttpRequest'
                        }
                    })
                    .then(res => res.json())
                    .then(data => {

                        updateTableBody(data.report_data);

                        if (data.found_records) {
                            updateExportLinks();
                            exportLink.classList.remove('d-none');
                            exportPdfLink.classList.remove('d-none');
                        } else {
                            exportLink.classList.add('d-none');
                            exportPdfLink.classList.add('d-none');
                        }

                        filterButton.disabled = false;
                        filterButton.textContent = 'Filter';
                        resultsCard.style.opacity = '1';
                    })
                    .catch(err => {
                        console.error("Filter Error:", err);
                        tableBody.innerHTML =
                            '<tr><td colspan="15" class="text-center text-danger">Error loading report.</td></tr>';

                        filterButton.disabled = false;
                        filterButton.textContent = 'Filter';
                        resultsCard.style.opacity = '1';
                    });
            });
        }


        /* -----------------------------
           EXPORT LINKS UPDATE
        ------------------------------ */
        function updateExportLinks() {

            const params = new URLSearchParams();
            params.append('event_id', eventSelect.value);
            params.append('slot_id', slotSelect.value);

            allToggles.forEach(toggle => {
                params.append(
                    `cols[${toggle.dataset.colName}]`,
                    toggle.checked ? '1' : '0'
                );
            });

            exportLink.href = baseUrl + 'report/export_csv?' + params.toString();
            exportPdfLink.href = baseUrl + 'report/export_pdf?' + params.toString();
        }


        /* -----------------------------
           UPDATE TABLE BODY
        ------------------------------ */
        function updateTableBody(rows) {
            tableBody.innerHTML = '';

            if (!rows || rows.length === 0) {
                tableBody.innerHTML =
                    '<tr><td colspan="15" class="text-center">No records found.</td></tr>';
                return;
            }

            rows.forEach((row, index) => {

                const eventName = row.event_title || 'EVENT';
                const prefix = eventName.substring(0, 3).toUpperCase();
                const displayID = '#OTS' + prefix + escapeHTML(row.booking_id);

                let status = (row.payment_status || 'N/A');
                status = status.charAt(0).toUpperCase() + status.slice(1);

                let badgeClass = 'bg-warning text-dark';
                if (status === 'Success' || status === 'Paid' || status === 'Completed') badgeClass = 'bg-success';
                else if (status === 'Failed') badgeClass = 'bg-danger';

                const attendanceBadge = row.is_present == 1 ?
                    '<span class="badge bg-success">Present</span>' :
                    '<span class="badge bg-danger">Absent</span>';

                const newRow = `
                <tr>
                    <td>${index + 1}</td>
                    <td>${displayID}</td>
                    <td>${escapeHTML(row.participant_name || 'N/A')}</td>
                    <td>${escapeHTML(row.participant_number || 'N/A')}</td>
                    <td>${escapeHTML(row.participant_email || 'N/A')}</td>
                    <td>${escapeHTML(row.participant_instagram || '')}</td>
                    <td>${escapeHTML(row.participant_preference || 'N/A')}</td>
                    <td><input type="checkbox" ${row.photo_consent === 'yes' ? 'checked' : ''} disabled /></td>
                    <td><input type="checkbox" ${row.video_consent === 'yes' ? 'checked' : ''} disabled /></td>
                    <td>${escapeHTML(row.slot_name || 'N/A')}</td>
                    <td>${attendanceBadge}</td>
                    <td>${escapeHTML(row.num_tickets)}</td>
                    <td>${escapeHTML(row.total_price || '0.00')}</td>
                    <td>${escapeHTML(row.razorpay_payment_id || 'N/A')}</td>
                    <td><span class="badge ${badgeClass}">${status}</span></td>
                </tr>
            `;

                tableBody.insertAdjacentHTML('beforeend', newRow);
            });

            // Re-apply active column visibility
            allToggles.forEach(toggle =>
                toggleColumn(toggle.dataset.colIndex, toggle.checked)
            );
        }


        /* -----------------------------
           SAFE HTML ESCAPE
        ------------------------------ */
        function escapeHTML(str) {
            if (!str) return '';
            return str.toString().replace(/[&<>"']/g, m => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#39;'
            })[m]);
        }

        updateExportLinks();
    });
</script>