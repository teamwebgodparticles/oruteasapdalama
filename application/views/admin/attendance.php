<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attendance - Booking #<?= $booking_id ?></title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --primary-gradient: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%);
            --deep-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            --text-dark: #2d3748;
            --text-muted: #718096;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f8f9fa;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
        }

        /* --- Navbar --- */
        .navbar-custom {
            background: transparent;
            position: absolute;
            top: 0;
            width: 100%;
            z-index: 10;
            padding: 20px 0;
        }

        .navbar-brand {
            color: white !important;
            font-weight: 700;
            font-size: 1.5rem;
            text-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        /* --- Hero Header --- */
        .hero-header {
            background: var(--deep-gradient);
            padding: 140px 0 100px 0;
            color: white;
            border-radius: 0 0 40px 40px;
            box-shadow: 0 10px 30px rgba(118, 75, 162, 0.2);
            position: relative;
            overflow: hidden;
        }

        .bg-circle {
            position: absolute;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 50%;
        }

        .c-1 { width: 300px; height: 300px; top: -100px; right: -50px; }
        .c-2 { width: 150px; height: 150px; bottom: 20px; left: 10%; }

        .booking-tag {
            background: rgba(255, 255, 255, 0.25);
            backdrop-filter: blur(4px);
            padding: 5px 16px;
            border-radius: 50px;
            font-size: 0.9rem;
            font-weight: 500;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .stat-box {
            background: rgba(0, 0, 0, 0.2);
            padding: 10px 24px;
            border-radius: 12px;
            text-align: center;
            border: 1px solid rgba(255, 255, 255, 0.1);
            min-width: 120px;
        }

        .stat-box h4 { margin: 0; font-weight: 700; font-size: 1.5rem; }
        .stat-box span { font-size: 0.85rem; opacity: 0.9; font-weight: 400; }

        /* --- Main Content --- */
        .main-content {
            flex: 1;
            margin-top: -70px;
            padding-bottom: 60px;
        }

        .card-shadow {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.06);
            border: none;
            overflow: hidden;
        }

        .table-custom {
            width: 100%;
            border-collapse: collapse;
        }

        .table-custom thead {
            background-color: #f8fafc;
            border-bottom: 2px solid #edf2f7;
        }

        .table-custom th {
            padding: 20px;
            font-weight: 600;
            color: #a0aec0;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 1px;
        }

        .table-custom td {
            padding: 20px;
            vertical-align: middle;
            border-bottom: 1px solid #f1f5f9;
            color: var(--text-dark);
        }

        /* Avatar styling */
        .avatar-box {
            width: 48px;
            height: 48px;
            background: #e2e8f0;
            color: #4a5568;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 1.1rem;
            margin-right: 16px;
            flex-shrink: 0; /* Prevents avatar shrinking on mobile */
        }

        /* Buttons */
        .btn-mark-present {
            background: var(--deep-gradient);
            border: none;
            color: white;
            padding: 10px 24px;
            border-radius: 10px;
            font-weight: 500;
            font-size: 0.9rem;
            box-shadow: 0 4px 10px rgba(102, 126, 234, 0.4);
            transition: all 0.3s;
            white-space: nowrap;
        }

        .badge-status {
            padding: 8px 16px;
            border-radius: 30px;
            font-size: 0.85rem;
            font-weight: 600;
        }

        .bg-light-success { background: #d1fae5; color: #065f46; }
        .bg-light-warning { background: #fef3c7; color: #92400e; }

        .footer {
            background: #fff;
            padding: 25px 0;
            text-align: center;
            border-top: 1px solid #edf2f7;
            color: var(--text-muted);
            font-size: 0.9rem;
        }

        /* =========================================
           MOBILE RESPONSIVE STYLES 
           ========================================= */
        @media (max-width: 768px) {
            /* 1. Adjust Header Height */
            .hero-header {
                padding: 100px 0 60px 0;
                border-radius: 0 0 30px 30px;
            }
            .hero-header h1 {
                font-size: 1.8rem;
            }

            /* 2. Adjust Main Content Spacing */
            .main-content {
                margin-top: -30px;
            }

            /* 3. Transform Table to Cards */
            .table-custom, .table-custom tbody, .table-custom tr, .table-custom td {
                display: block;
                width: 100%;
            }

            /* Hide Table Header */
            .table-custom thead {
                display: none;
            }

            /* Style the "Rows" as Cards */
            .table-custom tr {
                background: #fff;
                margin-bottom: 15px;
                border-bottom: 1px solid #edf2f7;
                padding-bottom: 10px;
            }
            
            /* Remove default padding/borders from cells */
            .table-custom td {
                padding: 10px 20px;
                border: none;
                text-align: left;
                width: 100% !important; /* Override inline styles */
            }

            /* Adjust Avatar Area */
            .table-custom td:first-child {
                padding-top: 20px;
            }

            /* Stack specific elements or create flex layout within the card */
            /* Force the Action and Status to be a footer-like row */
            .mobile-flex-row {
                display: flex;
                justify-content: space-between;
                align-items: center;
                border-top: 1px solid #f1f5f9;
                padding-top: 15px !important;
                margin-top: 5px;
            }
        }
    </style>
</head>

<body>
    <header class="hero-header">
        <div class="bg-circle c-1"></div>
        <div class="bg-circle c-2"></div>

        <div class="container position-relative">
            <div class="row align-items-center">
                <div class="col-lg-8 mb-4 mb-lg-0 text-center text-lg-start">
                    <h1 class="fw-bold mb-2">Attendance Sheet</h1>
                    <div class="d-flex align-items-center justify-content-center justify-content-lg-start gap-3 flex-wrap">
                        <span class="booking-tag">
                            <i class="fa-regular fa-bookmark me-1"></i> #<?= $booking_id ?>
                        </span>
                        <span class="opacity-75">
                            <i class="fa-regular fa-calendar me-1"></i> <?= date('M j, Y') ?>
                        </span>
                    </div>
                </div>

                <div class="col-lg-4 d-flex justify-content-center justify-content-lg-end gap-3">
                    <div class="stat-box">
                        <h4><?= count($participants) ?></h4>
                        <span>Total</span>
                    </div>
                    <div class="stat-box" style="background: rgba(72, 187, 120, 0.25); border-color: #48bb78;">
                        <h4 id="header-count-present"><?= count(array_filter($participants, fn($p) => $p->is_present == 1)) ?></h4>
                        <span>Present</span>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <main class="main-content container">
        <div class="card card-shadow">
            <div class="table-responsive-none"> <table class="table-custom">
                    <thead>
                        <tr>
                            <th style="width: 35%; padding-left: 30px;">Participant</th>
                            <th style="width: 25%;">Phone</th>
                            <th style="width: 15%; text-align: center;">Status</th>
                            <th style="width: 25%; text-align: right; padding-right: 30px;">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($participants as $p):
                            $initials = strtoupper(substr($p->name, 0, 1));
                        ?>
                            <tr id="row_<?= $p->participant_id ?>">
                                <td style="padding-left: 30px;">
                                    <div class="d-flex align-items-center">
                                        <div class="avatar-box"><?= $initials ?></div>
                                        <div style="min-width: 0;"> <h6 class="mb-0 fw-bold text-dark text-truncate"><?= $p->name ?></h6>
                                            <small class="text-muted text-truncate d-block"><?= $p->email ?></small>
                                        </div>
                                    </div>
                                </td>

                                <td>
                                    <span class="text-dark fw-medium">
                                        <i class="fa-solid fa-phone text-muted me-2" style="font-size: 0.8rem;"></i>
                                        <?= $p->phone ?>
                                    </span>
                                </td>

                                <td class="text-center mobile-align-left" id="status_cell_<?= $p->participant_id ?>">
                                    <span class="d-md-none text-muted small text-uppercase fw-bold me-2">Status:</span>
                                    
                                    <?php if ($p->is_present == 1): ?>
                                        <span class="badge-status bg-light-success">Present</span>
                                    <?php else: ?>
                                        <span class="badge-status bg-light-warning">Pending</span>
                                    <?php endif; ?>
                                </td>

                                <td class="text-end mobile-align-right" style="padding-right: 30px;">
                                    <div id="action_cell_<?= $p->participant_id ?>">
                                        <?php if ($p->is_present == 1): ?>
                                            <button class="btn btn-sm btn-outline-success disabled border-0 fw-bold w-100-mobile" disabled>
                                                <i class="fa-solid fa-check-circle me-1"></i> Verified
                                            </button>
                                        <?php else: ?>
                                            <button class="btn-mark-present w-100-mobile"
                                                onclick="markPresent(<?= $booking_id ?>, <?= $p->participant_id ?>)">
                                                Mark Present
                                            </button>
                                        <?php endif; ?>
                                    </div>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <footer class="footer">
        <div class="container">
            <p class="mb-0">&copy; <?= date('Y') ?> Monumental Admin System. All rights reserved.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <style>
        @media (max-width: 768px) {
            /* Align Status to left on mobile */
            .mobile-align-left {
                text-align: left !important;
                display: flex !important; /* Flex to align label and badge */
                align-items: center;
                border-bottom: none !important; /* Remove separation between status and action */
                padding-bottom: 5px !important;
            }

            /* Action button container full width or right aligned */
            .mobile-align-right {
                text-align: left !important; /* Reset from right */
                padding-top: 5px !important;
                padding-bottom: 20px !important;
            }

            /* Make buttons full width on mobile for easier tapping */
            .w-100-mobile {
                width: 100%;
                display: block;
                margin-top: 5px;
            }
        }
    </style>

    <script>
        function markPresent(booking_id, participant_id) {
            let btnContainer = document.querySelector(`#action_cell_${participant_id}`);
            let btn = btnContainer.querySelector('button');
            let oldText = btn.innerHTML;

            btn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i>';
            btn.style.opacity = '0.7';

            fetch("<?= site_url('admin/attendance/mark_present') ?>", {
                    method: "POST",
                    headers: { "Content-Type": "application/x-www-form-urlencoded" },
                    body: "booking_id=" + booking_id + "&participant_id=" + participant_id
                })
                .then(res => res.json())
                .then(data => {
                    if (data.success) {
                        showToast(data.message, "success");

                        // Update Status Column
                        document.getElementById("status_cell_" + participant_id).innerHTML =
                            '<span class="d-md-none text-muted small text-uppercase fw-bold me-2">Status:</span><span class="badge-status bg-light-success">Present</span>';

                        // Update Action Column
                        btnContainer.innerHTML = `
                            <button class="btn btn-sm btn-outline-success disabled border-0 fw-bold w-100-mobile" disabled>
                                <i class="fa-solid fa-check-circle me-1"></i> Verified
                            </button>
                        `;

                        // Update Header Count
                        let countEl = document.getElementById('header-count-present');
                        countEl.innerText = parseInt(countEl.innerText) + 1;

                    } else {
                        showToast(data.message, "danger");
                        btn.innerHTML = oldText;
                        btn.style.opacity = '1';
                    }
                })
                .catch(err => {
                    console.error(err);
                    btn.innerHTML = oldText;
                    btn.style.opacity = '1';
                    showToast("Connection Error", "danger");
                });
        }

        function showToast(message, type) {
            let bgClass = type === 'success' ? '#10b981' : '#ef4444';
            let toastDiv = document.createElement("div");

            toastDiv.style.cssText = `
            position: fixed; bottom: 30px; right: 30px;
            background: ${bgClass}; color: white;
            padding: 14px 24px; border-radius: 12px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.15);
            z-index: 9999; font-weight: 500; font-size: 15px;
            display: flex; align-items: center; gap: 12px;
            animation: slideUp 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275) forwards;
        `;
            // Mobile Toast Adjustment
            if(window.innerWidth < 768) {
                toastDiv.style.left = "20px";
                toastDiv.style.right = "20px";
                toastDiv.style.bottom = "20px";
                toastDiv.style.justifyContent = "center";
            }

            let icon = type === 'success' ? '<i class="fa-solid fa-check"></i>' : '<i class="fa-solid fa-triangle-exclamation"></i>';
            toastDiv.innerHTML = `${icon} <span>${message}</span>`;

            document.body.appendChild(toastDiv);

            setTimeout(() => {
                toastDiv.style.opacity = '0';
                toastDiv.style.transform = 'translateY(20px)';
                setTimeout(() => toastDiv.remove(), 400);
            }, 3500);
        }

        const styleSheet = document.createElement("style");
        styleSheet.innerText = `
        @keyframes slideUp {
            from { transform: translateY(30px); opacity: 0; }
            to { transform: translateY(0); opacity: 1; }
        }
    `;
        document.head.appendChild(styleSheet);
    </script>
</body>

</html>