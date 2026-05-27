<section class="pt-0 pb-0 top-space-margin h-200px bg-very-light-gray position-relative overflow-hidden">
    <div class="container h-100">
        <div class="row h-100 align-items-center justify-content-center">
            <div class="col-lg-6 col-md-8 position-relative text-center" data-anime='{ "el": "childs", "translateY": [30, 0], "opacity": [0,1], "duration": 600, "delay": 0, "staggervalue": 200, "easing": "easeOutQuad" }'>
                <h1 class="alt-font fs-50 fw-600 text-capitalize text-base-color mb-0">News and Articles</h1>
                <ol class="breadcrumb justify-content-center mt-3 mb-0">
                    <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>" class="text-base-color">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">News and Articles</li>
                </ol>
            </div>
        </div>
    </div>
</section>

<section class="pt-80px pb-80px position-relative overflow-hidden">
    <div class="container">
        <div class="row justify-content-center align-items-center">
            <div class="section-header">
                <div class="line"></div>
                <div class="news-badge">News</div>
                <div class="line"></div>
            </div>
            <?php if (!empty($news_items)): ?>
                <?php foreach ($news_items as $news): ?>
                    <div class="col-12 col-xl-6">
                        <div class="portfolio-box bg-white p-10px mb-20px">
                            <div class="portfolio-image bg-medium-gray border-radius-4px">
                                <img src="<?php echo base_url(); ?><?= $news->image_url; ?>" alt="<?php echo htmlspecialchars($news->title); ?>" class="img-fluid" />
                                <div class="portfolio-hover d-flex justify-content-center flex-column p-35px">
                                    <div class="portfolio-icon d-flex flex-row justify-content-center align-items-center">
                                        <a href="<?php echo base_url(); ?><?= $news->image_url; ?>" data-group="portfolio-items">
                                            <i class="feather icon-feather-search fw-600 text-white border-radius-50px bg-red p-10px" aria-hidden="true"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <p class="pt-10px pb-10px text-center alt-font fs-18 fw-600 text-black">
                                <?php echo htmlspecialchars($news->title); ?>
                                <br><small class="text-muted">Published: <?php echo date('F j, Y', strtotime($news->published_date)); ?></small>
                            </p>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center mt-4">
                    <p>No news items found<?php echo !empty($news_search_query) ? ' for your search "' . htmlspecialchars($news_search_query) . '"' : ''; ?>.</p>
                </div>
            <?php endif; ?>

        </div>
    </div>
    <div class="container">
        <div class="row justify-content-center align-items-center">
            <div class="section-header">
                <div class="line"></div>
                <div class="news-badge">Articles</div>
                <div class="line"></div>
            </div>
            <?php if (!empty($articles_items)): ?>
                <?php foreach ($articles_items as $article): ?>
                    <div class="col-12 col-xl-6">
                        <div class="portfolio-box bg-white p-10px mb-20px">
                            <div class="portfolio-image bg-medium-gray border-radius-4px">
                                <img src="<?php echo base_url(); ?><?= $article->image_url; ?>" alt="<?php echo htmlspecialchars($article->title); ?>" class="img-fluid" />
                                <div class="portfolio-hover d-flex justify-content-center flex-column p-35px">
                                    <div class="portfolio-icon d-flex flex-row justify-content-center align-items-center">
                                        <a href="<?php echo base_url(); ?><?= $article->image_url; ?>" data-group="portfolio-items">
                                            <i class="feather icon-feather-search fw-600 text-white border-radius-50px bg-red p-10px" aria-hidden="true"></i>
                                        </a>
                                    </div>
                                </div>
                            </div>
                            <div class="text-center justify-content-center align-items-center">
                                <p class="pt-10px pb-10px text-center alt-font fs-20 fw-600 text-black mb-10px">
                                    <?php echo htmlspecialchars($article->title); ?>
                                    <br><small class="text-muted">Published: <?php echo date('F j, Y', strtotime($article->published_date)); ?></small>
                                </p>
                                <?php if (!empty($article->external_url)): ?>
                                    <a class="text-primary text-center m-0 text-decoration-underline" href="<?php echo htmlspecialchars($article->external_url); ?>" target="_blank">Click to read full article</a>
                                <?php else: ?>
                                    <p class="text-black text-center m-0">Link not available.</p>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center mt-4">
                    <p>No articles found<?php echo !empty($articles_search_query) ? ' for your search "' . htmlspecialchars($articles_search_query) . '"' : ''; ?>.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>