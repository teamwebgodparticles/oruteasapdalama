<section class="pt-0 pb-0 top-space-margin h-200px bg-very-light-gray position-relative overflow-hidden">
    <div class="container h-100">
        <div class="row h-100 align-items-center justify-content-center">
            <div class="col-lg-6 col-md-8 position-relative text-center" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 200, "easing": "easeOutQuad" }'>
                <h1 class="alt-font fs-50 fw-600 text-capitalize text-base-color mb-0">Gallery</h1>
                <ol class="breadcrumb justify-content-center mt-3 mb-0">
                    <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>" class="text-base-color">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Gallery</li>
                </ol>
            </div>
        </div>
    </div>
</section>
<section class="pt-80px pb-80px position-relative overflow-hidden">
    <div class="container-fluid">
        <div class="row" data-anime='{ "el": "childs", "translateY": [0, 0], "opacity": [0,1], "duration": 1200, "delay": 150, "staggervalue": 300, "easing": "easeOutQuad" }'>
            <div class="col-xl-12 col-lg-12 col-md-12 md-mb-30px sm-mb-20px">
                <div class="d-flex justify-content-end w-100">
                    <div class="select" style="min-width: 250px;"> <select id="eventFilterSelect" class="form-control border-radius-4px border-color-white box-shadow-double-large" name="select" aria-label="select-event" style="background-image: none;">
                            <option value="*">All Events</option>
                            <?php if (!empty($event_titles)): ?>
                                <?php foreach ($event_titles as $event): ?>
                                    <?php
                                    $filter_class = str_replace([' ', '-', '.'], '', strtolower($event['event_title']));
                                    $display_title = ucwords(str_replace('-', ' ', $event['event_title']));
                                    ?>
                                    <option value=".<?php echo htmlspecialchars($filter_class); ?>">
                                        <?php echo htmlspecialchars($display_title); ?>
                                    </option>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </select>
                        <div class="btn-select-arrow"></div>
                    </div>
                </div>
            </div>
            <div class="col-xl-12 col-lg-12 col-md-12">
                <div class="filter-content">
                    <ul class="portfolio-simple portfolio-wrapper grid-loading grid grid-3col xxl-grid-3col xl-grid-3col lg-grid-3col md-grid-2col sm-grid-2col xs-grid-1col gutter-large text-center">
                        <li class="grid-sizer"></li>
                        <?php foreach ($gallery_images as $image): ?>
                            <?php
                            $item_class = str_replace([' ', '-', '.'], '', strtolower($image->event_title));
                            ?>
                            <li class="grid-item <?php echo htmlspecialchars($item_class); ?> transition-inner-all">
                                <div class="portfolio-box">
                                    <div class="portfolio-image bg-medium-gray border-radius-4px">
                                        <img src="<?php echo htmlspecialchars($image->gallery_url); ?>" alt="<?php echo htmlspecialchars($image->event_title); ?>" class="img-fluid" />
                                    </div>
                                </div>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
