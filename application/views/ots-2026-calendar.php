<section class="pt-0 pb-0 top-space-margin h-200px bg-very-light-gray position-relative overflow-hidden">
    <div class="container h-100">
        <div class="row h-100 align-items-center justify-content-center">
            <div class="col-lg-6 col-md-8 position-relative text-center" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 200, "easing": "easeOutQuad" }'>
                <h1 class="alt-font fs-50 fw-600 text-capitalize text-base-color mb-0">OTS 2026 Calendar</h1>
                <ol class="breadcrumb justify-content-center mt-3 mb-0">
                    <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>" class="text-base-color">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">OTS 2026 Calendar</li>
                </ol>
            </div>
        </div>
    </div>
</section>


<section class="pt-40px pb-40px position-relative overflow-hidden">
    <div class="container">
        <div class="row align-items-center justify-content-center">
            <h3 class="fs-40 fw-800 alt-font text-very-light-gray lh-50 text-uppercase mb-20px">
                Oru Tea Sapdalama – 2026 Event Calendar
            </h3>
            <div class="col-12" data-anime='{ "el": "childs", "translateY": [50, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 200, "easing": "easeOutQuad" }'>
                <h3 class="alt-font fs-22 fw-800 mb-0 text-very-light-gray">
                    Why We’re Sharing This With You
                </h3>
                <p class="fs-18 fw-400 xs-fs-16 mb-20px text-medium-gray">
                    At Oru Tea Sapdalama, the stories are never just on the mic —<br>
                    they’re in the pauses, the eye contact, the laughter,<br>
                    the way someone says, “I’ve never told this to anyone before…”
                </p>
                <p class="fs-18 fw-400 xs-fs-16 mb-20px text-medium-gray">
                    OTS has grown into a community because <strong>you showed up.</strong><br>
                    Month after month, weekend after weekend, you walked in, pulled a chair, held space for someone, and let someone hold space for you.
                </p>
                <p class="fs-18 fw-400 xs-fs-16 mb-20px text-medium-gray">
                    This year, we wanted to give you something - <strong>clarity. predictability. a promise.</strong>
                </p>
                <p class="fs-18 fw-400 xs-fs-16 mb-20px text-medium-gray">
                    A full-year calendar that lets you plan your weekends around the one place that never rushes you, never judges you, and always welcomes you back like nothing has changed.
                </p>
                <p class="fs-18 fw-400 xs-fs-16 mb-20px text-medium-gray">
                    We’re releasing this calendar because:
                </p>
                <ul class="list-style-04 text-dark-gray fw-500 fs-16 mb-0">
                    <li>We want you to <strong>make room for OTS,</strong> not squeeze it in.</li>
                    <li>We want you to <strong>come as often as you can</strong></li>
                    <li>We want you to feel like you <strong>belong here</strong></li>
                    <li>We want OTS to be your <strong>pause,</strong> your slow-down moment.</li>
                    <li>We want you to know that <strong>we'll be here — consistently, gently, every single month.</strong></li>
                </ul>
                <p class="fs-18 fw-400 xs-fs-16 mb-20px text-medium-gray">
                    Save these dates. Circle them. Mark them.
                    Let them sit in your mind the way a warm cup sits between your palms.
                </p>
                <p class="fs-18 fw-400 xs-fs-16 mb-20px text-medium-gray">
                    Here’s to a year of conversations that stay long after the tea cools.
                </p>
            </div>
        </div>
    </div>
</section>

<section class="pt-40px pb-40px position-relative overflow-hidden">
    <div class="container">
        <div class="row align-items-center justify-content-center">
            <h3 class="fs-40 fw-800 alt-font text-very-light-gray lh-50 text-uppercase mb-20px">
                OTS 2026 Event Calendar
            </h3>
            <div class="col-12"
                data-anime='{ "el": "childs", "translateY": [50, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 200, "easing": "easeOutQuad" }'>
                <table class="table table-bordered table-striped">
                    <thead class="table-dark align-middle">
                        <tr>
                            <th>Date and Day</th>
                            <th>Episode</th>
                            <th>Topic</th>
                            <th>Type</th>
                            <th>Book Now</th>
                        </tr>
                    </thead>
                    <tbody class="align-middle">
                        <?php if (!empty($calendar)) : ?>
                            <?php foreach ($calendar as $row) : ?>
                                <tr>
                                    <td data-label="Date/Day"><?= $row->event_date; ?>, <?= $row->day; ?></td>
                                    <td data-label="Episode"><?= $row->episode; ?></td>
                                    <td data-label="Topic"><?= !empty($row->topic) ? $row->topic : '-'; ?></td>
                                    <td data-label="Type"><?= $row->event_type; ?></td>
                                    <td data-label="Action" class="text-end-mobile">
                                        <?php if (!empty($row->booking_link)) : ?>
                                            <a href="<?= $row->booking_link; ?>" class="btn btn-small btn-rounded btn-box-shadow bg-red text-white" target="_blank">Book Now</a>
                                        <?php else : ?>
                                            <button class="btn btn-small btn-rounded btn-box-shadow bg-dark gray text-white" disabled>Coming Soon</button>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        <?php else : ?>
                            <tr>
                                <td colspan="5" class="text-center">No events found</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>


<section class="pt-40px pb-40px position-relative overflow-hidden">
    <div class="container">
        <div class="row align-items-center justify-content-center">
            <h3 class="fs-40 fw-800 alt-font text-very-light-gray lh-50 text-uppercase mb-20px">
                Terms & Conditions
            </h3>
            <div class="col-12" data-anime='{ "el": "childs", "translateY": [50, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 200, "easing": "easeOutQuad" }'>
                <ul class="list-style-04 text-dark-gray fw-500 fs-16 mb-0">
                    <li>Event dates are subject to change and timings may be adjusted.</li>
                    <li>Event formats may vary and venues may change across events</li>
                    <li>Membership inclusions may vary by event type</li>
                    <li>Special editions may not be part of regular membership</li>
                    <li>Registrations and memberships are non-transferable</li>
                    <li>Photography and videography may be done during events</li>
                    <li>OTS reserves the right to deny entry in case of misconduct</li>
                    <li>All updates will be shared via official OTS channels</li>
                </ul>
            </div>
        </div>
    </div>
</section>

<style>
    @media screen and (max-width: 768px) {

        .table thead {
            display: none;
        }

        .table tbody tr {
            display: block;
            margin-bottom: 20px;
            border: 1px solid #e0e0e0;
            border-radius: 10px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            background: #fff;
            padding: 0;
        }

        .table tbody td {
            display: flex;
            justify-content: space-between;
            align-items: center;
            border: none;
            border-bottom: 1px solid #f0f0f0;
            padding: 12px 15px;
            text-align: right;
        }

        .table tbody td:last-child {
            border-bottom: none;
            padding-top: 15px;
            padding-bottom: 15px;
        }

        .table tbody td::before {
            content: attr(data-label);
            font-weight: bold;
            color: #333;
            text-transform: uppercase;
            font-size: 0.85rem;
            margin-right: 20px;
            text-align: left;
        }

        .table tbody td br {
            display: none;
        }
    }
</style>