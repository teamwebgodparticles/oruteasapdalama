<section class="pt-2 pb-2 top-space-margin for-phone">
    <div class="container-fluid p-0">
        <div class="row align-items-center">
            <div class="col-12 col-md-12">
                <div class="outside-box-right-20 outside-box-left-20 sm-outside-box-left-0 sm-outside-box-right-0" data-anime='{ "translateX": [40, 0], "opacity": [0,1], "duration": 800, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>

                    <?php
                    // --- STEP 1: FIND THE INDEX OF THE FIRST ACTIVE EVENT ---
                    $start_index = 0;
                    $slide_counter = 0;
                    $found_active = false;
                    $todayDateTime = date('Y-m-d H:i:s');

                    if (!empty($banners) && is_array($banners)) {
                        foreach ($banners as $banner) {
                            // Skip invalid banners (same logic as display loop to keep count accurate)
                            if (!$banner || empty($banner->event_date) || empty($banner->end_time) || empty($banner->start_time)) {
                                continue;
                            }

                            $slotEndDateTime = $banner->event_date . ' ' . $banner->end_time;

                            // If this event is NOT finished, we found our starting point
                            if ($slotEndDateTime >= $todayDateTime) {
                                $start_index = $slide_counter;
                                $found_active = true;
                                break; // Stop loop, we found the center slide
                            }
                            $slide_counter++;
                        }

                        // Fallback: If ALL events are finished, start at the very last one
                        if (!$found_active && $slide_counter > 0) {
                            $start_index = $slide_counter - 1;
                        }
                    }
                    ?>

                    <div class="swiper base-color" data-slider-options='{ "initialSlide": <?= $start_index; ?>, "centeredSlides": true, "slidesPerView": 1, "spaceBetween": 25, "loop": true, "autoplay": { "delay": 300000, "disableOnInteraction": false }, "keyboard": { "enabled": true, "onlyInViewport": true }, "breakpoints": { "992": { "slidesPerView": 4 }, "768": { "slidesPerView": 2 }, "320": { "slidesPerView": 1 } }, "effect": "slide" }'>
                        <div class="swiper-wrapper">
                            <?php
                            // --- STEP 3: DISPLAY LOOP (Standard) ---
                            if (!empty($banners)) {
                                foreach ($banners as $banner):
                                    if (!$banner) continue;

                                    if (empty($banner->event_date) || empty($banner->end_time) || empty($banner->start_time)) {
                                        continue;
                                    }

                                    // Recalculate status for display
                                    $slotEndDateTime = $banner->event_date . ' ' . $banner->end_time;
                                    $tickets  = isset($banner->tickets_sold_in_slot) ? (int)$banner->tickets_sold_in_slot : 0;
                                    $capacity = isset($banner->max_capacity) ? (int)$banner->max_capacity : 0;
                                    $event_finished = ($slotEndDateTime < $todayDateTime);
                                    $slot_full      = ($tickets >= $capacity);
                            ?>
                                    <div class="swiper-slide">
                                        <div class="interactive-banner-style-09 position-relative overflow-hidden">
                                            <img class="w-100 border-radius-10px"
                                                src="<?= html_escape($banner->event_img); ?>"
                                                alt="Event Banner" />
                                            <div class="image-content h-100 w-100 p-10 text-center d-flex justify-content-end align-items-end flex-column">
                                                <div class="w-100">
                                                    <?php if ($event_finished): ?>
                                                        <button class="btn btn-small btn-rounded btn-box-shadow bg-danger text-white" disabled>
                                                            Event Finished
                                                        </button>
                                                    <?php elseif ($slot_full): ?>
                                                        <button class="btn btn-small btn-rounded btn-box-shadow bg-danger text-dark-gray" disabled>
                                                            Sold Out
                                                        </button>
                                                    <?php else: ?>
                                                        <a href="<?= base_url('booking/' . $banner->event_slug . '/' . $banner->slot_slug); ?>"
                                                            class="btn btn-small btn-rounded btn-box-shadow bg-white text-black">
                                                            Book Now
                                                        </a>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php
                                endforeach;
                            } else {
                                ?>
                                <div class="swiper-slide">
                                    <p>No banners available.</p>
                                </div>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
if (!empty($events)) :
    foreach ($events as $event) :

        $current_slot = null;
        $is_sold_out = true;

        if (!empty($event->slots)) {
            foreach ($event->slots as $slot) {
                if ($slot->tickets_sold_in_slot < $slot->max_capacity) {
                    $current_slot = $slot;
                    $is_sold_out = false;
                    break;
                }
            }
            if ($current_slot === null) {
                $current_slot = $event->slots[0];
                $is_sold_out = true;
            }
        }
        if ($current_slot === null) {
            continue;
        }
?>
        <section class="pt-4 pb-4 position-relative overflow-hidden top-space-margin-for-phone">
            <div class="container">
                <div class="row align-items-center justify-content-center">
                    <div class="col-12 col-md-12 col-lg-6 col-xxl-6 sm-mb-20px">
                        <img class="position-relative z-index-9 md-mb-20px" src="<?php echo html_escape($current_slot->event_img); ?>" alt="<?php echo html_escape($event->title); ?>">
                    </div>
                    <div class="col-12 col-md-12 col-lg-6 col-xxl-6" data-anime='{ "el": "childs", "translateY": [50, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 300, "easing": "easeOutQuad" }'>
                        <div class="event-title mb-20px">
                            <h3 class="alt-font fs-30 fw-800 text-very-light-gray">
                                <?php echo html_escape($event->title); ?>
                                <?php if (count($event->slots) > 1) : ?>
                                    <span class="fs-20 text-red">(<?php echo html_escape($current_slot->slot_name); ?>)</span>
                                <?php endif; ?>
                                <?php if ($is_sold_out) : ?>
                                    <span class="fs-20 text-red">(Sold Out)</span>
                                <?php endif; ?>
                            </h3>
                        </div>
                        <div class="event-details mb-20px">
                            <h3 class="alt-font fs-22 lh-20 fw-800 text-very-light-gray mb-10px">
                                Event Details
                            </h3>
                            <p class="second-font fs-16 fw-500 text-dark-gray mb-10px">
                                <i class="fa-solid fa-location-dot me-5px fs-16 text-very-light-gray"></i>Venue:
                                <?php echo html_escape($event->venue); ?>
                            </p>
                            <p class="second-font fs-16 fw-500 text-dark-gray">
                                <i class="fa-solid fa-calendar-alt me-5px fs-16 text-very-light-gray"></i>Date & Time:
                                <?php echo date('M jS Y', strtotime($event->event_date)); ?>,
                                <?php echo date('g:i A', strtotime($current_slot->start_time)); ?> - <?php echo date('g:i A', strtotime($current_slot->end_time)); ?>
                            </p>
                        </div>
                        <div class="about-event mb-40px">
                            <h3 class="alt-font fs-22 fw-800 text-very-light-gray lh-20 mb-10px">
                                About the Event
                            </h3>
                            <p class="text-dark-gray fw-500 fs-16">
                                <?php
                                $clean_text = strip_tags($event->about_the_event);
                                echo (mb_strlen($clean_text) > 150) ? mb_substr($clean_text, 0, 150) . '...' : $clean_text;
                                ?>
                            </p>
                        </div>
                        <div class="row d-flex align-items-center justify-content-between">
                            <div class="col-md-5">
                                <?php if ($is_sold_out) : ?>
                                    <button class="btn btn-small btn-rounded btn-box-shadow bg-light-gray text-dark-gray" disabled>
                                        Sold Out
                                        <i class="fas fa-times-circle"></i>
                                    </button>
                                <?php else : ?>
                                    <a href="<?php echo base_url('booking/' . html_escape($event->slug) . '/' . html_escape($current_slot->slug)); ?>" class="btn btn-small btn-rounded btn-box-shadow bg-red text-white">
                                        Book Now
                                        <i class="feather icon-feather-arrow-right"></i>
                                    </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    <?php endforeach;
else : ?>
    <section class="pt-40px pb-40px top-space-margin-for-phone">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-12 text-center">
                    <h3 class="fs-40 fw-800 alt-font text-very-light-gray">No upcoming events.</h3>
                    <p class="text-dark-gray">Please check back soon!</p>
                </div>
            </div>
        </div>
    </section>
<?php endif; ?>


<section class="pt-40px pb-40px position-relative overflow-hidden">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-12 col-md-12 col-lg-6 col-xxl-4" data-anime='{ "el": "childs", "translateY": [50, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 200, "easing": "easeOutQuad" }'>
                <h3 class="fs-40 fw-800 alt-font text-very-light-gray lh-50 text-uppercase mb-5px">LET’S START<br>WITH A STORY?</h3>
                <img src="<?= base_url(); ?>assets/images/about.png" alt="" class="w-100">
            </div>
            <div class="col-12 col-md-12 col-lg-6 col-xxl-8" data-anime='{ "el": "childs", "translateY": [50, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 200, "easing": "easeOutQuad" }'>
                <h3 class="fs-26 fw-800 alt-font text-very-light-gray mb-10px">
                    “Oru Tea Sapdalama?” is no longer just an event — it’s an experience.
                </h3>
                <p class="fs-18 fw-400 xs-fs-16 mb-10px text-medium-gray">
                    What began as a tiny experiment by Ezhuthupizhai Publications has now grown into a warm, soul-stirring community where stories aren’t just told, they’re felt.
                </p>
                <p class="fs-18 fw-400 xs-fs-16 mb-10px text-medium-gray">
                    From heartfelt confessions and childhood memories to raw truths, sibling nostalgia, and tiny everyday joys — every OTS evening is a little universe of emotions.
                </p>
                <p class="fs-18 fw-400 xs-fs-16 mb-10px text-medium-gray">
                    OTS has now evolved into:
                </p>
                <ul class="list-style-04 text-dark-gray fw-500 fs-16 mb-10px">
                    <li><strong>A safe space</strong> where people share real stories with comfort.</li>
                    <li><strong>A creative haven</strong> for readers, writers, introverts, and storytellers.</li>
                    <li><strong>A memory-making circle,</strong> with postcards, placards, handwritten notes, and symbolic moments unique to every chapter.</li>
                </ul>
                <p class="fs-18 fw-400 xs-fs-16 mb-10px text-medium-gray">
                    Every edition has its own theme, its own heartbeat, and its own set of unforgettable stories. And with every passing month, OTS has shaped itself into a living archive of human experiences, one cup of tea at a time.
                </p>
            </div>
        </div>
    </div>
</section>

<section class="pt-40px pb-40px position-relative overflow-hidden">
    <div class="container">
        <div class="row justify-content-center mb-3 sm-mb-30px">
            <div class="col-xxl-12 text-center" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 200, "easing": "easeOutQuad" }'>
                <h3 class="fs-40 fw-800 alt-font text-very-light-gray lh-50 text-uppercase mb-5px">A Sneak Peak Into Our Experience</h3>
                <p class="fs-20 fw-500 text-medium-gray mb-0">
                    Events <i class="fa-solid fa-backward"></i> Rewind
                </p>
            </div>
        </div>
        <div class="row align-items-center">
            <div class="col-12 position-relative swiper-light-pagination">
                <div class="swiper" data-slider-options='{ "slidesPerView": 1, "spaceBetween": 30, "loop": true, "autoplay": false, "pagination": { "el": ".swiper-pagination-bullets-03", "clickable": true, "dynamicBullets": false }, "navigation": { "nextEl": ".slider-one-slide-next-02", "prevEl": ".slider-one-slide-prev-02" }, "keyboard": { "enabled": true, "onlyInViewport": true }, "breakpoints": { "992": { "slidesPerView": 3 }, "768": { "slidesPerView": 2 }, "480": { "slidesPerView": 2 }, "320": { "slidesPerView": 1 } }, "effect": "slide" }'>
                    <div class="swiper-wrapper align-items-center">
                        <?php if (!empty($rewind_events)): ?>
                            <?php foreach ($rewind_events as $row):
                                $today = date('Y-m-d');
                                $is_finished = ($row->event_date < $today) || ($row->status == 'closed');
                                $is_sold_out = (!$is_finished) && ($row->total_sold >= $row->total_capacity);
                                $first_slot = !empty($row->slots) ? $row->slots[0] : null;
                                $slot_slug = $first_slot ? $first_slot->slug : '';
                                $display_img = $row->display_image;
                                if ($is_finished && !empty($row->finished_image_url)) {
                                    $display_img = $row->finished_image_url;
                                } elseif ($is_sold_out && !empty($row->sold_out_image_url)) {
                                    $display_img = $row->sold_out_image_url;
                                }
                            ?>
                                <div class="swiper-slide">
                                    <div class="services-box-style-03 border border-color-base-color bg-base-color border-radius-20px p-0 overflow-hidden">
                                        <div class="position-relative">
                                            <img src="<?= base_url($display_img); ?>" alt="<?= html_escape($row->title); ?>" class="w-100">
                                        </div>
                                        <div class="text-start position-relative p-10px">
                                            <h3 class="fs-22 fw-800 alt-font text-very-light-gray lh-30 mb-5px">
                                                <?= html_escape($row->title); ?>
                                            </h3>
                                            <p class="second-font text-dark fs-14 mb-0">
                                                <strong>Date and Timings :</strong> <?= date('M jS Y', strtotime($row->event_date)); ?>
                                            </p>
                                            <p class="second-font text-dark fs-14 mb-0">
                                                <strong>Venue :</strong> <?= html_escape($row->venue); ?>
                                            </p>
                                        </div>
                                        <div class="row p-10px align-items-center">
                                            <div class="col-6 text-start">
                                                <?php if ($is_finished): ?>
                                                    <p class="second-font fs-14 text-red fw-700 mb-0 text-uppercase">
                                                        Event Finished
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
                            <div class="swiper-slide">
                                <p class="text-center text-white">No events found.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<section class="pt-40px pb-40px position-relative overflow-hidden">
    <div class="container">
        <div class="row justify-content-center mb-3 sm-mb-30px">
            <div class="col-xxl-12 text-center" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 200, "easing": "easeOutQuad" }'>
                <h3 class="fs-40 fw-800 alt-font text-very-light-gray lh-50 text-uppercase mb-5px">JOURNEY IN FRAMES</h3>
                <p class="fs-20 fw-500 text-medium-gray mb-0">
                    Frames that still hold the stories shared.
                </p>
            </div>
        </div>
    </div>
    <div class="container-fluid">
        <div class="row">
            <div class="col-12 filter-content">
                <ul class="portfolio-simple portfolio-wrapper grid-loading grid grid-4col xxl-grid-5col xl-grid-4col lg-grid-3col md-grid-2col sm-grid-2col xs-grid-1col gutter-large text-center">
                    <li class="grid-sizer"></li>
                    <?php foreach ($gallery_images as $image): ?>
                        <li class="grid-item web digital branding transition-inner-all">
                            <div class="portfolio-box">
                                <div class="portfolio-image bg-medium-gray border-radius-4px">
                                    <img src="<?php echo htmlspecialchars($image->gallery_url); ?>" alt="" />
                                    <div class="portfolio-hover d-flex justify-content-center flex-column p-35px">
                                        <div class="portfolio-icon d-flex flex-row justify-content-center align-items-center">
                                            <a href="<?php echo htmlspecialchars($image->gallery_url); ?>" data-group="portfolio-items" title="Lightbox gallery image title..." class="d-flex flex-column justify-content-center text-dark-gray text-dark-gray-hover rounded-circle bg-white w-55px h-55px rounded-circle box-shadow-large move-bottom-top">
                                                <i class="feather icon-feather-search fw-600" aria-hidden="true"></i>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>
</section>


<section class="pt-40px pb-40px position-relative overflow-hidden">
    <div class="container">
        <div class="row justify-content-center mb-3 sm-mb-30px">
            <div class="col-xxl-12 text-center" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 200, "easing": "easeOutQuad" }'>
                <h3 class="fs-40 fw-800 alt-font text-very-light-gray lh-50 text-uppercase mb-5px">Where stories turned into memories</h3>
            </div>
        </div>
        <div class="row align-items-center">
            <div class="col-12 position-relative swiper-light-pagination">
                <div class="swiper" data-slider-options='{ "slidesPerView": 1, "spaceBetween": 30, "loop": true, "autoplay": false, "pagination": { "el": ".swiper-pagination-bullets-03", "clickable": true, "dynamicBullets": false }, "navigation": { "nextEl": ".slider-one-slide-next-02", "prevEl": ".slider-one-slide-prev-02" }, "keyboard": { "enabled": true, "onlyInViewport": true }, "breakpoints": { "992": { "slidesPerView": 3 }, "768": { "slidesPerView": 2 }, "480": { "slidesPerView": 2 }, "320": { "slidesPerView": 1 } }, "effect": "slide" }'>
                    <div class="swiper-wrapper align-items-center">
                        <?php if (!empty($reels)): ?>
                            <?php foreach ($reels as $reel): ?>
                                <div class="swiper-slide">
                                    <div class="video-wrapper">
                                        <div class="video-container">
                                            <video controls muted loop playsinline class="responsive-video"
                                                poster="<?= base_url(); ?><?= $reel->thumbnail_image; ?>">
                                                <source src="<?= base_url(); ?><?= $reel->video_url; ?>" type="video/mp4">
                                                <p>Your browser does not support the video tag. Please update your browser.</p>
                                            </video>
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="swiper-slide text-center">
                                <p>No reels available at the moment.</p>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
                <div class="slider-one-slide-prev-02 bg-red border border-2 border-color-transparent-white-very-light h-50px w-50px swiper-button-prev slider-navigation-style-03"><i class="fa-solid fa-arrow-left text-white"></i></div>
                <div class="slider-one-slide-next-02 bg-red border border-2 border-color-transparent-white-very-light h-50px w-50px swiper-button-next slider-navigation-style-03"><i class="fa-solid fa-arrow-right text-white"></i></div>
            </div>
        </div>
    </div>
</section>