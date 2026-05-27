<main id="main" class="main">
    <div class="pagetitle mb-5">
        <h1>Bookings Details</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard'); ?>">Home</a></li>
                <li class="breadcrumb-item active">Bookings</li>
            </ol>
        </nav>
    </div>
    <section class="section dashboard">
        <div class="row mb-5">
            <div class="col-lg-12">
                <div class="card mb-0">
                    <div class="card-body p-4">
                        <h5 class="card-title p-0">Filter Bookings</h5>
                        <form class="row g-3" method="GET" action="<?= base_url('admin/bookings'); ?>">
                            <div class="col-md-2">
                                <label for="start_date" class="form-label">Start Date</label>
                                <input type="date" class="form-control" id="start_date" name="start_date" value="<?= html_escape($selected_start_date); ?>">
                            </div>
                            <div class="col-md-2">
                                <label for="end_date" class="form-label">End Date</label>
                                <input type="date" class="form-control" id="end_date" name="end_date" value="<?= html_escape($selected_end_date); ?>">
                            </div>
                            <div class="col-md-3">
                                <label for="event_id" class="form-label">Event</label>
                                <select id="event_dropdown" name="event_id" class="form-select">
                                    <option value="">Select Event</option>
                                    <?php if (!empty($open_events)): ?>
                                        <?php foreach ($open_events as $event): ?>
                                            <option value="<?= html_escape($event->id); ?>"
                                                <?= ($selected_event_id == $event->id) ? 'selected' : ''; ?>>
                                                <?= html_escape($event->title); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="slot_id" class="form-label">Slot</label>
                                <select id="slot_dropdown" name="slot_id" class="form-select">
                                    <option value="">Select Event First</option>
                                </select>
                            </div>
                            <div class="col-md-2 d-flex align-items-end">
                                <button type="submit" class="btn btn-outline-primary me-2 w-100">Filter</button>
                                <a href="<?= base_url('admin/bookings'); ?>" class="btn btn-outline-secondary w-100">Clear</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-xxl-3 col-md-3">
                <div class="card info-card revenue-card mb-5 pb-0">
                    <div class="card-body p-4">
                        <h5 class="card-title fs-6 p-0 mb-2">Total Revenue</h5>
                        <div class="d-flex align-items-center">
                            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                <i class="bi bi-currency-rupee fs-4"></i>
                            </div>
                            <div class="ps-3">
                                <h6 class="fs-4">₹<?= number_format(html_escape($total_revenue), 2); ?></h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-xxl-3 col-md-3">
                <div class="card info-card sales-card mb-5 pb-0">
                    <div class="card-body p-3 py-4">
                        <h5 class="card-title fs-6 p-0 mb-2">Total Tickets Sold</h5>
                        <div class="d-flex align-items-center">
                            <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                <i class="bi bi-ticket-perforated-fill fs-4"></i>
                            </div>
                            <div class="ps-3">
                                <h6 class="fs-4"><?= html_escape($total_tickets_sold); ?> Sold</h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php if (!empty($selected_event_id) && !empty($all_slots)): ?>
                <?php foreach ($all_slots as $slot): ?>
                    <?php if ($slot->event_id == $selected_event_id):
                        $count = isset($slot_ticket_counts[$slot->id]) ? $slot_ticket_counts[$slot->id] : 0;
                    ?>
                        <div class="col-xxl-3 col-md-3">
                            <div class="card info-card customers-card mb-5 pb-0">
                                <div class="card-body p-3 py-4">
                                    <h5 class="card-title fs-6 p-0 mb-2">
                                        <?= html_escape($slot->slot_name); ?>
                                    </h5>
                                    <div class="d-flex align-items-center">
                                        <div class="card-icon rounded-circle d-flex align-items-center justify-content-center bg-light text-primary">
                                            <i class="bi bi-calendar-check fs-4"></i>
                                        </div>
                                        <div class="ps-3">
                                            <h6 class="fs-4">
                                                <?= $count; ?> <span class="text-muted fw-light fs-6">/ <?= $slot->max_capacity; ?></span>
                                            </h6>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    <?php endif; ?>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </section>
    <section class="section">
        <div class="row">
            <div class="col-lg-12">
                <div class="d-flex justify-content-end mb-3">
                    <a href="#" id="downloadPdfBtn" class="btn btn-primary me-3" target="_blank">
                        <i class="bi bi-file-earmark-pdf me-2"></i> Download PDF
                    </a>
                    <a href="#" id="downloadExcelBtn" class="btn btn-success" target="_blank">
                        <i class="bi bi-file-earmark-excel me-2"></i> Download CSV
                    </a>
                </div>
                <div class="card">
                    <div class="card-body p-3 table-container">
                        <?php if (!empty($all_bookings)): ?>
                            <table class="table table-hover table-scroll">
                                <thead>
                                    <tr>
                                        <th style="width: 10%;">Booking ID</th>
                                        <th style="width: 15%;">Attendees</th>
                                        <th style="width: 10%;">Ph No</th>
                                        <th style="width: 15%;">Mail id</th>
                                        <th style="width: 20%;">Date & Time</th>
                                        <th style="width: 10%;">Slot</th>
                                        <th style="width: 5%;">Tickets</th>
                                        <th style="width: 10%;">Amount</th>
                                        <th style="width: 15%;">Payment</th>
                                        <th style="width: 10%;">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($all_bookings as $booking): ?>
                                        <?php
                                        $eventName = html_escape($booking->event_title);
                                        $prefix = strtoupper(substr($eventName, 0, 3));
                                        $display_id = $prefix . $booking->id;
                                        ?>
                                        <tr>
                                            <td style="font-family: 'roboto';">#OTS<?= $display_id; ?></td>

                                            <td>
                                                <?php
                                                $names   = !empty($booking->participant_names) ? explode(',', $booking->participant_names) : [];
                                                $emails  = !empty($booking->participant_emails) ? explode(',', $booking->participant_emails) : [];
                                                $numbers = !empty($booking->participant_numbers) ? explode(',', $booking->participant_numbers) : [];

                                                $main_name = $names[0] ?? 'N/A';

                                                echo html_escape($main_name);

                                                if (count($names) > 1):

                                                    $payload = json_encode([
                                                        'names'   => $names,
                                                        'emails'  => $emails,
                                                        'numbers' => $numbers
                                                    ]);
                                                ?>
                                                    <span
                                                        class="badge text-primary fs-6 p-0 ps-1 expand-attendees"
                                                        style="cursor:pointer;font-size:11px"
                                                        data-participants='<?= htmlspecialchars($payload, ENT_QUOTES, 'UTF-8'); ?>'
                                                        data-booking-id="<?= $booking->id ?>">
                                                        +<?= count($names) - 1 ?>
                                                    </span>
                                                <?php endif; ?>
                                            </td>

                                            <td><?= html_escape($numbers[0] ?? 'N/A'); ?></td>
                                            <td><?= html_escape($emails[0] ?? 'N/A'); ?></td>
                                            <td>
                                                <?= date('M d, Y', strtotime($booking->booking_date)); ?><br>
                                                <small><?= date('h:i A', strtotime($booking->booking_date)); ?></small>
                                            </td>
                                            <td><?= html_escape(preg_replace('/slot\s*/i', '', $booking->slot_name)); ?></td>
                                            <td><?= html_escape($booking->num_tickets); ?></td>
                                            <td>₹<?= number_format($booking->final_price, 2); ?></td>
                                            <td>
                                                <span class="badge bg-success"><?= ucfirst(html_escape($booking->payment_status)); ?></span>
                                                <br><small style="font-size:10px"><?= html_escape($booking->razorpay_payment_id); ?></small>
                                            </td>
                                            <td>
                                                <button
                                                    class="btn btn-sm btn-outline-primary send-ticket-btn"
                                                    data-id="<?= $booking->id ?>">
                                                    <i class="bi bi-envelope"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <div class="alert alert-warning text-center p-4" role="alert">
                                No completed bookings found for the selected filters.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<script>
    document.addEventListener('DOMContentLoaded', function() {

        // --- ELEMENTS ---
        const downloadPdfBtn = document.getElementById('downloadPdfBtn');
        const downloadExcelBtn = document.getElementById('downloadExcelBtn');

        const startDateInput = document.getElementById('start_date');
        const endDateInput = document.getElementById('end_date');

        // Note: IDs updated to match the new HTML structure
        const eventSelect = document.getElementById('event_dropdown');
        const slotSelect = document.getElementById('slot_dropdown');

        // Get PHP value of currently selected slot (to pre-select after AJAX)
        const currentSelectedSlot = "<?= $selected_slot_id ?>";


        // --- PART 1: DEPENDENT DROPDOWN LOGIC (Event -> Slot) ---

        function fetchSlots(eventId) {
            // Reset slot dropdown
            slotSelect.innerHTML = '<option value="">All Slots</option>';
            slotSelect.disabled = true;

            if (!eventId) {
                slotSelect.innerHTML = '<option value="">Select Event First</option>';
                updateDownloadLinks(); // Update links even if empty
                return;
            }

            const url = '<?= base_url("admin/bookings/get_event_slots"); ?>?event_id=' + eventId;

            fetch(url, {
                    method: 'GET',
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest' // <--- THIS LINE IS CRITICAL FOR CODEIGNITER
                    }
                }).then(response => response.json())
                .then(data => {
                    slotSelect.innerHTML = '<option value="">All Slots</option>';

                    if (data.status === 'success' && data.slots.length > 0) {
                        data.slots.forEach(slot => {
                            const option = document.createElement('option');
                            option.value = slot.id;
                            option.textContent = slot.slot_name; // Adjust if your JSON uses different keys

                            // Pre-select if it matches PHP value (e.g. after filter form submit)
                            if (slot.id == currentSelectedSlot) {
                                option.selected = true;
                            }

                            slotSelect.appendChild(option);
                        });
                        slotSelect.disabled = false;
                    } else {
                        slotSelect.innerHTML = '<option value="">No slots found</option>';
                    }

                    // Important: Update download links after slots are loaded/changed
                    updateDownloadLinks();
                })
                .catch(error => {
                    console.error('Error fetching slots:', error);
                    slotSelect.innerHTML = '<option value="">Error loading slots</option>';
                });
        }


        // --- PART 2: DOWNLOAD LINK UPDATER ---

        function updateDownloadLinks() {
            const params = new URLSearchParams();

            // Add filters if they have values
            if (startDateInput.value) params.append('start_date', startDateInput.value);
            if (endDateInput.value) params.append('end_date', endDateInput.value);
            if (slotSelect.value) params.append('slot_id', slotSelect.value);
            if (eventSelect.value) params.append('event_id', eventSelect.value);

            const queryString = params.toString();

            // Update hrefs
            if (downloadPdfBtn) downloadPdfBtn.href = '<?= base_url("admin/bookings/pdf"); ?>?' + queryString;
            if (downloadExcelBtn) downloadExcelBtn.href = '<?= base_url("admin/bookings/csv"); ?>?' + queryString;
        }


        // --- PART 3: EVENT LISTENERS ---

        // When Event changes: Fetch new slots -> Update Links
        eventSelect.addEventListener('change', function() {
            fetchSlots(this.value);
            // Note: updateDownloadLinks is called inside fetchSlots to ensure timing is correct
        });

        // When other inputs change: Just update links
        startDateInput.addEventListener('change', updateDownloadLinks);
        endDateInput.addEventListener('change', updateDownloadLinks);
        slotSelect.addEventListener('change', updateDownloadLinks);


        // --- PART 4: INITIALIZATION ---

        // Run on page load to handle pre-selected values (e.g. after hitting "Filter")
        if (eventSelect.value) {
            fetchSlots(eventSelect.value);
        } else {
            // If no event selected, just update links with empty filters
            updateDownloadLinks();
        }

    });
</script>
<script>
    document.addEventListener('DOMContentLoaded', () => {

        document.addEventListener('click', e => {

            const badge = e.target.closest('.expand-attendees');
            if (!badge) return;

            const currentRow = badge.closest('tr');
            const bookingId = badge.dataset.bookingId;

            // Toggle existing row
            const existing = document.querySelector('.participant-row[data-parent="' + bookingId + '"]');
            if (existing) {
                existing.remove();
                return;
            }

            // Parse participant data
            const data = JSON.parse(badge.dataset.participants);

            // Close other expanded rows
            document.querySelectorAll('.participant-row').forEach(r => r.remove());

            let rowsHtml = '';

            data.names.forEach((name, i) => {

                rowsHtml += `
                <tr>
                    <td>${i + 1}</td>
                    <td>${name}</td>
                    <td>${data.numbers[i] || 'N/A'}</td>
                    <td>${data.emails[i] || 'N/A'}</td>
                </tr>
            `;
            });

            // Build expandable row
            const expandRow = `
            <tr class="participant-row bg-light" data-parent="${bookingId}">
                <td colspan="9">
                    <div class="p-2">

                        <strong>Participants</strong>

                        <table class="table table-sm table-bordered mt-2 mb-0">
                            <thead class="table-secondary">
                                <tr>
                                    <th>#</th>
                                    <th>Name</th>
                                    <th>Phone</th>
                                    <th>Email</th>
                                </tr>
                            </thead>
                            <tbody>
                                ${rowsHtml}
                            </tbody>
                        </table>

                    </div>
                </td>
            </tr>
        `;

            // Inject directly below booking row
            currentRow.insertAdjacentHTML('afterend', expandRow);

        });

    });
</script>
<style>
    .expand-attendees {
        border-radius: 10px;
    }

    .participant-row {
        animation: fadeIn .2s ease;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
        }

        to {
            opacity: 1;
        }
    }

    .table-sm th,
    .table-sm td {
        font-size: 12px;
    }
</style>