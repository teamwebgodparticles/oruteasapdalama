<section class="pt-0 pb-0 top-space-margin h-200px bg-very-light-gray position-relative overflow-hidden">
    <div class="container h-100">
        <div class="row h-100 align-items-center justify-content-center">
            <div class="col-lg-6 col-md-8 position-relative text-center" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 200, "easing": "easeOutQuad" }'>
                <h1 class="alt-font fs-50 fw-600 text-capitalize text-base-color mb-0">Events</h1>
                <ol class="breadcrumb justify-content-center mt-3 mb-0">
                    <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>" class="text-base-color">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Events</li>
                </ol>
            </div>
        </div>
    </div>
</section>

<section class="pt-80px pb-80px position-relative overflow-hidden">
    <div class="container">
        <div class="row row-cols-1 row-cols-lg-3 row-cols-md-2 justify-content-center mb-6 md-mb-50px" 
             data-anime='{ "el": "childs", "translateY": [0, 0], "perspective": [1000,1200], "scale": [1.1, 1], "rotateX": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
            
            <?php if (!empty($rewind_events)): ?>
                <?php foreach ($rewind_events as $row):
                    // Logic variables
                    $today = date('Y-m-d');
                    $is_finished = ($row->event_date < $today) || ($row->status == 'closed');
                    $is_sold_out = (!$is_finished) && ($row->total_sold >= $row->total_capacity);
                    $first_slot = !empty($row->slots) ? $row->slots[0] : null;
                    $slot_slug = $first_slot ? $first_slot->slug : '';
                    
                    // Image logic
                    $display_img = $row->display_image;
                    if ($is_finished && !empty($row->finished_image_url)) {
                        $display_img = $row->finished_image_url;
                    } elseif ($is_sold_out && !empty($row->sold_out_image_url)) {
                        $display_img = $row->sold_out_image_url;
                    }
                ?>
                    <div class="col mb-30px">
                        <div class="services-box-style-03 border border-color-base-color bg-base-color border-radius-20px p-0 overflow-hidden h-100 d-flex flex-column">
                            
                            <div class="position-relative">
                                <img src="<?= base_url($display_img); ?>" alt="<?= html_escape($row->title); ?>" class="w-100">
                            </div>
                            
                            <div class="text-start position-relative p-10px flex-grow-1">
                                <h3 class="fs-22 fw-800 alt-font text-very-light-gray lh-30 mb-5px text-clamp-2" style="min-height: 60px;">
                                    <?= html_escape($row->title); ?>
                                </h3>
                                <p class="second-font text-dark fs-14 mb-0">
                                    <strong>Date and Timings :</strong> <?= date('M jS Y', strtotime($row->event_date)); ?>
                                </p>
                                <p class="second-font text-dark fs-14 mb-0">
                                    <strong>Venue :</strong> <?= html_escape($row->venue); ?>
                                </p>
                            </div>

                            <div class="row p-10px align-items-center mt-auto">
                                <div class="col-6 text-start">
                                    <?php if ($is_finished): ?>
                                        <p class="second-font fs-14 text-red fw-700 mb-0 text-uppercase">
                                            Session Wrapped
                                        </p>
                                    <?php elseif ($is_sold_out): ?>
                                        <p class="second-font fs-14 text-red fw-700 mb-0 text-uppercase">
                                            Tickets Sold Out!
                                        </p>
                                    <?php else: ?>
                                        <p class="second-font fs-15 text-dark fw-600 mb-0">
                                            Start ₹ <?= $row->price; ?>/-
                                        </p>
                                    <?php endif; ?>
                                </div>
                                <div class="col-6 text-end">
                                    <div class="fs-15">
                                        <?php if ($is_finished): ?>
                                            <a href="<?= base_url('gallery'); ?>" class="btn btn-small btn-rounded btn-box-shadow bg-red text-white w-100">
                                                Gallery <i class="fa-solid fa-photo-film ms-1"></i>
                                            </a>
                                        <?php elseif ($is_sold_out): ?>
                                            <button class="btn btn-small btn-rounded btn-box-shadow bg-light-gray text-dark-gray w-100" disabled>
                                                Sold out <i class="feather icon-feather-x-circle ms-1"></i>
                                            </button>
                                        <?php else: ?>
                                            <a href="<?= base_url('booking/' . $row->slug . '/' . $row->active_slot_slug); ?>" class="btn btn-small btn-rounded btn-box-shadow bg-red text-white w-100">
                                                Book Now <i class="feather icon-feather-arrow-right ms-1"></i>
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12">
                    <p class="text-center text-black">No events found.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>