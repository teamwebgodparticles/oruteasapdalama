<header id="header" class="header fixed-top d-flex align-items-center bg-second-color">
    <div class="d-flex align-items-center justify-content-between">
        <a href="<?= base_url(); ?>admin/dashboard" class="logo d-flex align-items-center">
            <img src="<?= base_url(); ?>assets/images/logo-white.png" alt="">
        </a>
        <i class="bi bi-list toggle-sidebar-btn text-base-color"></i>
    </div>
    <nav class="header-nav ms-auto">
        <ul class="d-flex align-items-center">
            <li class="nav-item dropdown pe-3">
                <a class="nav-link nav-profile d-flex align-items-center pe-0" href="#" data-bs-toggle="dropdown">
                    <img src="<?= (isset($admin_profile_pic) && $admin_profile_pic) ? base_url($admin_profile_pic) : base_url('assets/admin/images/profile/default-profile.png'); ?>" alt="Profile" class="rounded-circle border">
                    <span class="d-none d-md-block dropdown-toggle ps-2 text-base-color"><?= isset($admin_name) ? $admin_name : 'Admin User'; ?></span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end dropdown-menu-arrow profile">
                    <li class="dropdown-header">
                        <h6><?= isset($admin_name) ? $admin_name : 'Admin User'; ?></h6>
                        <span><?= isset($admin_role) ? $admin_role : 'Administrator'; ?></span>
                    </li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>
                    <li>
                        <a class="dropdown-item d-flex align-items-center" href="javascript:void(0)">
                            <i class="bi bi-gear"></i>
                            <span>Account Settings</span>
                        </a>
                    </li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>
                    <li>
                        <a class="dropdown-item d-flex align-items-center" href="<?= base_url(''); ?>" target="_blank">
                            <i class="bi bi-browser-chrome"></i>
                            <span>Website</span>
                        </a>
                    </li>
                    <li>
                        <hr class="dropdown-divider">
                    </li>
                    <li>
                        <a class="dropdown-item d-flex align-items-center" href="<?= base_url('admin/logout'); ?>">
                            <i class="bi bi-box-arrow-right"></i>
                            <span>Sign Out</span>
                        </a>
                    </li>
                </ul>
            </li>
        </ul>
    </nav>
</header>

<aside id="sidebar" class="sidebar bg-second-color">
    <?php
    $current_url = uri_string();
    $booking_active = (
        strpos($current_url, 'admin/bookings') !== false ||
        strpos($current_url, 'admin/attendance') !== false ||
        strpos($current_url, 'admin/direct-booking') !== false ||
        strpos($current_url, 'admin/report') !== false
    );
    $events_active = (
        strpos($current_url, 'admin/events') !== false ||
        strpos($current_url, 'admin/coupons') !== false ||
        strpos($current_url, 'admin/ots-2026-calendar') !== false
    );
    $shop_active = strpos($current_url, 'admin/orders') !== false;
    ?>
    <ul class="sidebar-nav" id="sidebar-nav">
        <li class="nav-item">
            <a class="nav-link text-second-color collapsed" href="javascript:void(0)" data-page="dashboard">
                <i class="bi bi-grid text-second-color me-2"></i>
                <span>Scanner</span>
            </a>
        </li>
        <li class="nav-heading text-base-color">Dashboard</li>
        <li class="nav-item">
            <a class="nav-link text-second-color <?= $current_url == 'admin/dashboard' ? 'active' : 'collapsed'; ?>"
                href="<?= base_url('admin/dashboard'); ?>">
                <i class="bi bi-grid text-second-color me-2"></i>
                <span>Dashboard</span>
            </a>
        </li>
        <li class="nav-heading text-base-color">Bookings</li>
        <li class="nav-item">
            <a class="nav-link text-second-color <?= $booking_active ? '' : 'collapsed'; ?>"
                data-bs-target="#booking-nav"
                data-bs-toggle="collapse"
                href="#">
                <i class="bi bi-calendar-event text-second-color me-2"></i>
                <span>Booking details</span>
                <i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="booking-nav"
                class="nav-content collapse <?= $booking_active ? 'show' : ''; ?>"
                data-bs-parent="#sidebar-nav">
                <li>
                    <a href="<?= base_url('admin/bookings') ?>"
                        class="<?= strpos($current_url, 'admin/bookings') !== false ? 'active' : ''; ?>">
                        <i class="bi bi-box-arrow-up-right"></i>
                        <span>Current Event Bookings</span>
                    </a>
                </li>
                <li>
                    <a href="<?= base_url('admin/attendance/list') ?>"
                        class="<?= strpos($current_url, 'admin/attendance') !== false ? 'active' : ''; ?>">
                        <i class="bi bi-box-arrow-up-right"></i>
                        <span>Attendance</span>
                    </a>
                </li>
                <li>
                    <a href="<?= base_url('admin/direct-booking') ?>"
                        class="<?= strpos($current_url, 'admin/direct-booking') !== false ? 'active' : ''; ?>">
                        <i class="bi bi-box-arrow-up-right"></i>
                        <span>Direct Booking</span>
                    </a>
                </li>
                <li>
                    <a href="<?= base_url('admin/report') ?>"
                        class="<?= strpos($current_url, 'admin/report') !== false ? 'active' : ''; ?>">
                        <i class="bi bi-box-arrow-up-right"></i>
                        <span>Report</span>
                    </a>
                </li>
            </ul>
        </li>
        <li class="nav-heading text-base-color">Website Update</li>
        <li class="nav-item">
            <a class="nav-link text-second-color <?= $events_active ? '' : 'collapsed'; ?>"
                data-bs-target="#events-nav"
                data-bs-toggle="collapse"
                href="#">
                <i class="bi bi-calendar-event text-second-color me-2"></i>
                <span>Website Update</span>
                <i class="bi bi-chevron-down ms-auto"></i>
            </a>
            <ul id="events-nav"
                class="nav-content collapse <?= $events_active ? 'show' : ''; ?>"
                data-bs-parent="#sidebar-nav">
                <li>
                    <a href="<?= base_url('admin/events'); ?>"
                        class="<?= strpos($current_url, 'admin/events') !== false ? 'active' : ''; ?>">
                        <i class="bi bi-box-arrow-up-right"></i>
                        <span>Events</span>
                    </a>
                </li>
                <li>
                    <a href="<?= base_url('admin/coupons') ?>"
                        class="<?= strpos($current_url, 'admin/coupons') !== false ? 'active' : ''; ?>">
                        <i class="bi bi-box-arrow-up-right"></i>
                        <span>Coupons</span>
                    </a>
                </li>
                <li>
                    <a href="<?= base_url('admin/ots-2026-calendar') ?>"
                        class="<?= strpos($current_url, 'admin/ots-2026-calendar') !== false ? 'active' : ''; ?>">
                        <i class="bi bi-box-arrow-up-right"></i>
                        <span>OTS 2026 Calendar</span>
                    </a>
                </li>
                <li>
                    <a href="javascript:void(0)">
                        <i class="bi bi-box-arrow-up-right"></i>
                        <span>Membership Page <span class="text-danger">(upcoming)</span></span>
                    </a>
                </li>
            </ul>
        </li>
        <li class="nav-heading text-base-color">Shop</li>
        <li class="nav-item">
            <a class="nav-link text-second-color <?= $shop_active ? '' : 'collapsed'; ?>"
                data-bs-target="#shop-nav"
                data-bs-toggle="collapse"
                href="#">
                <i class="bi bi-calendar-event text-second-color me-2"></i>
                <span>Shop</span>
                <i class="bi bi-chevron-down ms-auto"></i>
            </a>

            <ul id="shop-nav"
                class="nav-content collapse <?= $shop_active ? 'show' : ''; ?>"
                data-bs-parent="#sidebar-nav">

                <li>
                    <a href="<?= base_url('admin/orders'); ?>"
                        class="<?= strpos($current_url, 'admin/orders') !== false ? 'active' : ''; ?>">
                        <i class="bi bi-box-arrow-up-right"></i>
                        <span>Orders</span>
                    </a>
                </li>

            </ul>
        </li>
        <li class="nav-heading text-base-color">OTS Participants</li>
        <li class="nav-item">
            <a class="nav-link text-second-color" href="<?= base_url('admin/ots-users'); ?>">
                <i class="bi bi-box-arrow-right text-second-color me-2"></i>
                <span>All Participants</span>
            </a>
        </li>
        <li class="nav-heading text-base-color">User Management</li>
        <li class="nav-item">
            <a class="nav-link text-second-color" href="<?= base_url('admin/user'); ?>">
                <i class="bi bi-box-arrow-right text-second-color me-2"></i>
                <span>All Users</span>
            </a>
        </li>
        <li class="nav-heading text-base-color">Account</li>
        <li class="nav-item">
            <a class="nav-link text-second-color" href="<?= base_url('admin/logout'); ?>">
                <i class="bi bi-box-arrow-right text-second-color me-2"></i>
                <span>Sign Out</span>
            </a>
        </li>
    </ul>
</aside>