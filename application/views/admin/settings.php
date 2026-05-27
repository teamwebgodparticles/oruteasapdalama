<main id="main" class="main">
    <div class="pagetitle mb-5">
        <h1>Settings</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="<?= base_url('admin/dashboard'); ?>">Home</a></li>
                <li class="breadcrumb-item active">Settings</li>
            </ol>
        </nav>
    </div>
    <section class="section">
        <div class="row">
            <div class="col-lg-8">
                <div class="card">
                    <div class="card-body">
                        <h5 class="card-title">Update Your Profile</h5>
                        <?php if ($this->session->flashdata('success')): ?>
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                <?= $this->session->flashdata('success'); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>

                        <?php if ($this->session->flashdata('error')): ?>
                            <div class="alert alert-danger alert-dismissible fade show" role="alert">
                                <?= $this->session->flashdata('error'); ?>
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        <?php endif; ?>
                        <?= form_open_multipart('admin/update_settings', ['class' => 'row g-3']); ?>

                            <div class="col-md-12">
                                <label for="inputName" class="form-label">Name</label>
                                <input type="text" class="form-control" id="inputName" name="name" value="<?= set_value('name', $admin_user->name ?? ''); ?>">
                                <?= form_error('name', '<div class="text-danger small mt-1">', '</div>'); ?>
                            </div>
                            <div class="col-md-12">
                                <label for="inputEmail" class="form-label">Email</label>
                                <input type="email" class="form-control" id="inputEmail" name="email" value="<?= set_value('email', $admin_user->email ?? ''); ?>">
                                <?= form_error('email', '<div class="text-danger small mt-1">', '</div>'); ?>
                            </div>
                            <div class="col-md-12">
                                <label for="inputPhone" class="form-label">Phone Number</label>
                                <input type="text" class="form-control" id="inputPhone" name="phone_number" value="<?= set_value('phone_number', $admin_user->phone_number ?? ''); ?>">
                                <?= form_error('phone_number', '<div class="text-danger small mt-1">', '</div>'); ?>
                            </div>

                            <div class="col-md-12">
                                <label for="currentPassword" class="form-label">Current Password</label>
                                <input type="password" class="form-control" id="currentPassword" name="current_password">
                                <small class="form-text text-muted">Required only if you are changing your password.</small>
                                <?= form_error('current_password', '<div class="text-danger small mt-1">', '</div>'); ?>
                            </div>

                            <div class="col-md-6">
                                <label for="newPassword" class="form-label">New Password</label>
                                <input type="password" class="form-control" id="newPassword" name="new_password">
                                <small class="form-text text-muted">Leave blank if you don't want to change password.</small>
                                <?= form_error('new_password', '<div class="text-danger small mt-1">', '</div>'); ?>
                            </div>
                            <div class="col-md-6">
                                <label for="confirmNewPassword" class="form-label">Confirm New Password</label>
                                <input type="password" class="form-control" id="confirmNewPassword" name="confirm_new_password">
                                <?= form_error('confirm_new_password', '<div class="text-danger small mt-1">', '</div>'); ?>
                            </div>

                            <div class="col-md-12">
                                <label for="profilePic" class="form-label">Profile Picture</label>
                                <input class="form-control" type="file" id="profilePic" name="profile_pic">
                                <?php if (!empty($admin_user->profile_pic)): ?>
                                    <div class="mt-2">
                                        <img src="<?= base_url($admin_user->profile_pic); ?>" alt="Profile Picture" class="img-thumbnail" style="max-width: 150px; height: auto; border-radius: 8px;">
                                        <small class="form-text text-muted d-block mt-1">Current Profile Picture</small>
                                    </div>
                                <?php endif; ?>
                                <small class="form-text text-muted">Max file size: 2MB. Allowed types: jpg, jpeg, png, gif. **Image must be 1:1 ratio (square).**</small>
                                <?= form_error('profile_pic', '<div class="text-danger small mt-1">', '</div>'); ?>
                            </div>

                            <div class="col-12 mt-4">
                                <button type="submit" class="btn btn-primary">Save Changes</button>
                            </div>
                        <?= form_close(); ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
</main>