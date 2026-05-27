<main id="main" class="main">
    <div class="pagetitle mb-5">
        <h1><?= isset($page_title) ? $page_title : 'Users'; ?></h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard'); ?>">Home</a></li>
                <li class="breadcrumb-item active"><?= isset($page_title) ? $page_title : 'Users'; ?></li>
            </ol>
        </nav>
    </div>
    <section class="section">
        <div class="row mb-5">
            <div class="col-lg-12">
                <div class="card mb-0">
                    <div class="card-body p-3 table-container">
                        <table id="searchOnlyTable" class="table table-hover">
                            <thead>
                                <tr>
                                    <th>S.No</th>
                                    <th>User ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Phone</th>
                                    <th>Block / Unblock</th>
                                    <th>Words Contain</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (!empty($users)): ?>
                                    <?php foreach ($users as $user): ?>
                                        <tr>
                                            <td><?= $user->id; ?></td>
                                            <td><?= !empty($user->member_id) ? $user->member_id : 'Non Member'; ?></td>
                                            <td><?= $user->name; ?></td>
                                            <td><?= $user->email; ?></td>
                                            <td><?= $user->phone; ?></td>
<td>
    <div class="d-flex align-items-center gap-2">
        <div class="form-check form-switch m-0">
            <input class="form-check-input toggle-status-ots-user"
                type="checkbox"
                data-id="<?= $user->id; ?>"
                id="status-<?= $user->id; ?>"
                <?= ($user->status == 'active') ? 'checked' : ''; ?>>
        </div>

        <span class="fw-600">
            <?= ($user->status == 'active') ? 'Unblocked' : 'Blocked'; ?>
        </span>
    </div>
</td>                                            <td><?= !empty($user->contains) ? $user->contains : 'Null'; ?></td>
                                            <td>
                                                <button class="btn btn-sm edit-user"
                                                    data-id="<?= $user->id; ?>"
                                                    data-name="<?= $user->name; ?>"
                                                    data-email="<?= $user->email; ?>"
                                                    data-phone="<?= $user->phone; ?>"
                                                    data-contains="<?= htmlspecialchars($user->contains); ?>">
                                                    <i class="bi bi-pencil-square"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>

<!-- Edit User Modal -->
<div class="modal fade" id="editUserModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <div class="modal-body">
                <form id="editUserForm">
                    <input type="hidden" id="edit_user_id">

                    <div class="mb-3">
                        <label>Name</label>
                        <input type="text" class="form-control" id="edit_name" required>
                    </div>

                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" class="form-control" id="edit_email" required>
                    </div>

                    <div class="mb-3">
                        <label>Phone</label>
                        <input type="text" class="form-control" id="edit_phone">
                    </div>

                    <div class="mb-3">
                        <label>Contains</label>
                        <textarea class="form-control" id="edit_contains"></textarea>
                    </div>
                </form>
            </div>

            <div class="modal-footer">
                <button class="btn btn-primary" id="updateUserBtn">Update</button>
            </div>
        </div>
    </div>
</div>