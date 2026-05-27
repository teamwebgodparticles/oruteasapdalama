<main id="main" class="main">
    <div class="pagetitle mb-5">
        <h1>Dashboard</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard'); ?>">Home</a></li>
                <li class="breadcrumb-item active">Dashboard</li>
            </ol>
        </nav>
    </div>
    <section class="section dashboard">
        <div class="row justify-content-center">
            <?php if (!empty($current_event_tickets) && is_array($current_event_tickets)) : ?>
                <?php foreach ($current_event_tickets as $event) : ?>
                    <div class="col-lg-6 col-12 mb-4">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body p-4">
                                <div class="d-flex justify-content-between align-items-start mb-3">
                                    <div>
                                        <span class="badge bg-light text-primary mb-2">LIVE EVENT</span>
                                        <h5 class="fw-bold fs-5 mb-0">
                                            <?= html_escape($event['event_title'] ?? ''); ?>
                                        </h5>
                                        <small class="text-muted">
                                            <i class="bi bi-calendar-event me-1"></i>

                                            <?= !empty($event['event_date'])
                                                ? date('d M Y', strtotime($event['event_date']))
                                                : ''; ?>
                                        </small>
                                    </div>
                                    <div class="card-icon rounded-circle bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center" style="width: 48px; height: 48px;">
                                        <i class="bi bi-ticket-perforated-fill fs-4"></i>
                                    </div>
                                </div>
                                <div class="row align-items-end mb-2">
                                    <div class="col-6">
                                        <h3 class="fw-bold mb-0">
                                            <?= $event['total_sold'] ?? 0; ?>
                                        </h3>
                                        <small class="text-muted">Tickets Sold</small>
                                    </div>
                                    <div class="col-6 text-end">
                                        <h4 class="fw-bold mb-0">
                                            <?= $event['capacity'] ?? 0; ?>
                                        </h4>
                                        <small class="text-muted">Total Capacity</small>
                                    </div>
                                </div>
                                <div class="progress rounded-pill" style="height: 10px;">
                                    <div class="progress-bar bg-primary"
                                        style="width: <?= $event['percentage'] ?? 0; ?>%">
                                    </div>
                                </div>
                                <div class="mt-2 text-end">
                                    <span class="badge bg-success-light text-success">
                                        <?= $event['percentage'] ?? 0; ?>% Filled
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else : ?>
                <div class="col-12">
                    <div class="alert alert-info">No Live Events Found</div>
                </div>
            <?php endif; ?>
            <div class="row mb-3">
                <div class="col-12">
                    <form method="get" class="row g-2 align-items-end">
                        <div class="col-md-3">
                            <label class="form-label">From Date</label>
                            <input type="date" name="from_date"
                                value="<?= $this->input->get('from_date'); ?>"
                                class="form-control">
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">To Date</label>
                            <input type="date" name="to_date"
                                value="<?= $this->input->get('to_date'); ?>"
                                class="form-control">
                        </div>
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-primary">
                                Filter
                            </button>
                            <?php if (!empty($is_filtered)): ?>
                                <a href="<?= base_url('admin/dashboard'); ?>" class="btn btn-secondary">
                                    Reset
                                </a>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
            </div>
            <div class="col-lg-12">
                <div class="row">
                    <div class="col-xxl-4 col-md-6">
                        <div class="card info-card revenue-card">
                            <div class="card-body">
                                <h5 class="card-title">Total Revenue</h5>
                                <div class="d-flex align-items-center">
                                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                        <i class="bi bi-currency-rupee"></i>
                                    </div>
                                    <div class="ps-3">
                                        <h6>₹<?= number_format($stats->total_revenue, 2); ?></h6>
                                        <span class="text-muted small pt-2 ps-1">
                                            <?= !empty($is_filtered) ? 'Filtered Result' : 'All Time'; ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xxl-4 col-md-6">
                        <div class="card info-card customers-card">
                            <div class="card-body">
                                <h5 class="card-title">Active Regular Users</h5>
                                <div class="d-flex align-items-center">
                                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                        <i class="bi bi-person"></i>
                                    </div>
                                    <div class="ps-3">
                                        <h6><?= number_format($stats->active_regular_users); ?></h6>
                                        <span class="text-muted small pt-2 ps-1">
                                            <?= !empty($is_filtered) ? 'Filtered Result' : 'Active Accounts'; ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-xxl-4 col-md-6">
                        <div class="card info-card events-card">
                            <div class="card-body">
                                <h5 class="card-title">Member Users</h5>
                                <div class="d-flex align-items-center">
                                    <div class="card-icon rounded-circle d-flex align-items-center justify-content-center">
                                        <i class="bi bi-people"></i>
                                    </div>
                                    <div class="ps-3">
                                        <h6><?= number_format($stats->member_users); ?></h6>
                                        <span class="text-muted small pt-2 ps-1">
                                            <?= !empty($is_filtered) ? 'Filtered Result' : 'Members'; ?>
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-12">
                <div class="row">
                    <div class="col-lg-6">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Daily Revenue <span>| Last 30 Days</span></h5>
                                <canvas id="dailyRevenueChart" style="max-height: 350px;"></canvas>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Daily Transactions <span>| Last 30 Days</span></h5>
                                <canvas id="dailyBookingsChart" style="max-height: 350px;"></canvas>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Revenue per Event</h5>
                                <canvas id="revenuePerEventChart" style="max-height: 350px;"></canvas>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="card">
                            <div class="card-body">
                                <h5 class="card-title">Bookings per Event</h5>
                                <canvas id="bookingsPerEventChart" style="max-height: 350px;"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    document.addEventListener("DOMContentLoaded", () => {
        const bookingsPerEventData = <?= json_encode($bookings_per_event); ?>;
        const revenuePerEventData = <?= json_encode($revenue_per_event); ?>;
        const dailyBookingsData = <?= json_encode($daily_bookings); ?>;
        const dailyRevenueData = <?= json_encode($daily_revenue); ?>;

        // 1. Bookings Per Event (Bar)
        if (document.getElementById('bookingsPerEventChart')) {
            new Chart(document.getElementById('bookingsPerEventChart'), {
                type: 'bar',
                data: {
                    labels: bookingsPerEventData.map(row => row.event_title),
                    datasets: [{
                        label: 'Tickets Sold',
                        data: bookingsPerEventData.map(row => row.booking_count),
                        backgroundColor: 'rgba(54, 162, 235, 0.6)',
                        borderColor: 'rgba(54, 162, 235, 1)',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false
                }
            });
        }

        // 2. Revenue Per Event (Bar)
        if (document.getElementById('revenuePerEventChart')) {
            new Chart(document.getElementById('revenuePerEventChart'), {
                type: 'bar',
                data: {
                    labels: revenuePerEventData.map(row => row.event_title),
                    datasets: [{
                        label: 'Revenue (₹)',
                        data: revenuePerEventData.map(row => row.total_revenue),
                        backgroundColor: 'rgba(255, 99, 132, 0.6)',
                        borderColor: 'rgba(255, 99, 132, 1)',
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false
                }
            });
        }

        // 3. Daily Activity (Line)
        if (document.getElementById('dailyBookingsChart')) {
            new Chart(document.getElementById('dailyBookingsChart'), {
                type: 'line',
                data: {
                    labels: dailyBookingsData.map(row => row.booking_day),
                    datasets: [{
                        label: 'Total Transactions (Event + Shop)',
                        data: dailyBookingsData.map(row => row.booking_count),
                        fill: true,
                        borderColor: 'rgb(75, 192, 192)',
                        backgroundColor: 'rgba(75, 192, 192, 0.1)',
                        tension: 0.3
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false
                }
            });
        }

        // 4. Daily Revenue (Line)
        if (document.getElementById('dailyRevenueChart')) {
            new Chart(document.getElementById('dailyRevenueChart'), {
                type: 'line',
                data: {
                    labels: dailyRevenueData.map(row => row.booking_day),
                    datasets: [{
                        label: 'Total Revenue (₹)',
                        data: dailyRevenueData.map(row => row.total_revenue),
                        fill: true,
                        borderColor: 'rgb(153, 102, 255)',
                        backgroundColor: 'rgba(153, 102, 255, 0.1)',
                        tension: 0.3
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false
                }
            });
        }
    });
</script>
