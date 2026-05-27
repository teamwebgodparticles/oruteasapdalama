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
        <div class="row mb-5">
            <div class="col-lg-12">
                <div class="card mb-0">
                    <div class="card-body p-3 table-container">
                        <div class="d-flex justify-content-between align-items-center">
                            <h5 class="card-title">User Details</h5>
                            <button id="addUserBtn" class="btn btn-outline-primary rounded-pill">Add User</button>
                        </div>
                        <table class="table table-hover">
                            <thead>
                                <tr>
                                    <th>S.No</th>
                                    <th>User ID</th>
                                    <th>Name</th>
                                    <th>Email</th>
                                    <th>Role</th>
                                    <th>Status</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($users as $user): ?>
                                    <tr>
                                        <td><?= $user->id; ?></td>
                                        <td><?= $user->user_id; ?></td>
                                        <td><?= $user->name; ?></td>
                                        <td><?= $user->email; ?></td>
                                        <td><?= $user->role; ?></td>
                                        <td>
                                            <button class="btn btn-sm toggle-status 
                                                <?= ($user->status == 'active') ? 'btn-success' : 'btn-danger'; ?>"
                                                data-id="<?= $user->id; ?>">
                                                <?= ucfirst($user->status); ?>
                                            </button>
                                        </td>
                                        <td>
                                            <button class="btn btn-sm btn-primary edit-user" data-id="<?= $user->id; ?>">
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

<div class="modal fade" id="userModal">
    <div class="modal-dialog">
        <div class="modal-content">
            <form id="userForm">
                <div class="modal-body">
                    <input type="hidden" name="user_id" id="user_id">
                    <label>Name</label>
                    <input type="text" name="name" id="user_name" class="form-control mb-2" required>
                    <label>Email</label>
                    <input type="email" name="email" id="user_email" class="form-control mb-2" required>
                    <label>Password</label>
                    <input type="text" name="password" id="user_password" class="form-control mb-2">
                    <label>Phone</label>
                    <input type="text" name="phone" id="user_phone" class="form-control mb-2">
                    <label>Role</label>
                    <select name="role" id="user_role" class="form-control mb-2">
                        <option value="Admin">Admin</option>
                        <option value="Manager">Manager</option>
                    </select>
                    <hr>
                    <h6>Permissions</h6>
                    <div id="permission_list"></div>
                </div>
                <div class="modal-footer">
                    <button class="btn btn-success">Save</button>
                </div>
            </form>
        </div>
    </div>
</div>