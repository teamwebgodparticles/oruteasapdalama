<main id="main" class="main">
    <div class="pagetitle mb-5">
        <h1>Manage Events</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard'); ?>">Home</a></li>
                <li class="breadcrumb-item active">Manage Events</li>
            </ol>
        </nav>
    </div>
    <section class="section">
        <div class="row mb-5">
            <div class="col-lg-12">
                <div class="card mb-0">
                    <div class="card-body p-3 table-container">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="card-title">All Events</h5>
                            <a href="<?= base_url('admin/events/add'); ?>" class="btn btn-outline-primary rounded-pill">Add New Event</a>
                        </div>
                        <?php if (!empty($events)): ?>
                            <table class="table table-hover table-scroll" style="table-layout: fixed;width: 100%;">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Title</th>
                                        <th>Venue</th>
                                        <th>Price</th>
                                        <th>Event Date</th>
                                        <th>Status</th>
                                        <th>Created At</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($events as $event): ?>
                                        <tr>
                                            <td><?= html_escape($event->id); ?></td>
                                            <td><?= html_escape($event->title); ?></td>
                                            <td><?= html_escape($event->venue); ?></td>
                                            <td>₹<?= number_format(html_escape($event->price), 2); ?></td>
                                            <td><?= date('M d, Y', strtotime($event->event_date)); ?></td>
                                            <td><span class="badge <?= ($event->status == 'open') ? 'bg-success' : 'bg-danger'; ?>"><?= ucfirst(html_escape($event->status)); ?></span></td>
                                            <td><?= date('M d, Y H:i A', strtotime($event->created_at)); ?></td>
                                            <td>
                                                <a href="<?= base_url('admin/events/edit/' . $event->id); ?>" class="btn btn-warning btn-sm" title="Edit Event">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        <?php else: ?>
                            <div class="alert alert-info" role="alert">
                                No events found.
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>