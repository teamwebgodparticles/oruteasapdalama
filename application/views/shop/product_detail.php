<section class="pt-3 pb-3 top-space-margin position-relative overflow-hidden">
    <div class="container">
        <div class="row">
            <div class="col-12 col-lg-7 pe-50px md-pe-15px md-mb-40px">
                <div class="row overflow-hidden position-relative">
                    <div class="col-12 col-lg-10 position-relative order-lg-2 product-image p-0">
                        <div class="swiper product-image-slider"
                            data-slider-options='{ 
                                "spaceBetween": 10, 
                                "loop": true,
                                "autoplay": { "delay": 3000, "disableOnInteraction": false },
                                "watchOverflow": true,
                                "navigation": { 
                                    "nextEl": ".slider-product-next", 
                                    "prevEl": ".slider-product-prev" 
                                },
                                "thumbs": { 
                                    "swiper": { 
                                        "el": ".product-image-thumb", 
                                        "slidesPerView": "auto", 
                                        "spaceBetween": 15, 
                                        "direction": "vertical",
                                        "navigation": { 
                                            "nextEl": ".swiper-thumb-next", 
                                            "prevEl": ".swiper-thumb-prev" 
                                        }
                                    }
                                }
                            }'
                            data-thumb-slider-md-direction="horizontal">
                            <div class="swiper-wrapper">
                                <?php foreach ($images as $img): ?>
                                    <div class="swiper-slide gallery-box sm-p-10px">
                                        <a href="<?php echo base_url($img->image_url); ?>" data-group="lightbox-gallery">
                                            <img class="w-100 border-radius-20px border overflow-hidden"
                                                src="<?php echo base_url($img->image_url); ?>"
                                                alt="<?php echo html_escape($product->name); ?>">
                                        </a>
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-12 col-lg-2 order-lg-1 position-relative single-product-thumb">
                        <div class="swiper-container product-image-thumb slider-vertical">
                            <div class="swiper-wrapper">
                                <?php foreach ($images as $img): ?>
                                    <div class="swiper-slide w-80px h-80px">
                                        <img class="w-80px h-80px overflow-hidden"
                                            src="<?php echo base_url($img->image_url); ?>"
                                            alt="<?php echo html_escape($product->name); ?>">
                                    </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-12 col-lg-5 product-info">
                <?php if (!empty($product->tag)) : ?>
                    <span class="lable"><?php echo html_escape($product->tag); ?></span>
                <?php endif; ?>
                <h4 class="alt-font fs-30 fw-800 text-very-light-gray mt-10px">
                    <?php echo html_escape($product->name); ?>
                </h4>
                
                <p class="fs-18">
                    <?php echo $product->short_descripition; ?>
                </p>
                <?php
                $final_price = (!empty($product->special_price) && $product->special_price > 0)
                    ? $product->special_price
                    : $product->mrp_price;
                ?>
                <div class="d-flex align-items-center flex-wrap mb-20px position-relative justify-content-between"
                    id="shop-container"
                    data-csrf-name="<?php echo $this->security->get_csrf_token_name(); ?>"
                    data-csrf-hash="<?php echo $this->security->get_csrf_hash(); ?>"
                    data-add-cart-url="<?php echo site_url('shop/add_to_cart'); ?>"
                    data-remove-item-url="<?php echo site_url('shop/remove_item'); ?>"
                    data-clear-cart-url="<?php echo site_url('shop/clear_cart'); ?>"
                    data-update-qty-url="<?php echo site_url('shop/update_cart_qty'); ?>">
                    <div class="price-section me-4">
                        <?php if (!empty($product->special_price) && $product->special_price > 0 && $product->mrp_price > $product->special_price): ?>
                            <del class="fs-16 text-red">
                                ₹ <?php echo number_format($product->mrp_price); ?>
                            </del>
                        <?php endif; ?>
                        <span class="fs-22 fw-700 text-dark">
                            ₹ <?php echo number_format($final_price); ?>
                        </span>
                    </div>
                    <div class="quantity qty-wrapper me-20px">
                        <button type="button" class="qty-minus-custom">−</button>
                        <input
                            class="qty-text"
                            type="text"
                            id="qty_<?php echo $product->id; ?>"
                            value="1"
                            data-product-id="<?php echo $product->id; ?>"
                            aria-label="Quantity">
                        <button type="button" class="qty-plus-custom">+</button>
                    </div>
                    <button type="button"
                        class="btn btn-small btn-rounded btn-box-shadow bg-red text-white add-to-cart-btn"
                        data-product-id="<?php echo $product->id; ?>">
                        Add to cart
                    </button>
                </div>
                <?php if (!empty($coupon)): ?>
                    <div class="mt-3">
                        <div class="bg-black pt-1 pb-1 rounded">
                            <div class="d-flex justify-content-between text-white ps-1 pe-1">
                                <p class="mb-1">Offers.</p>
                                <p class="mb-1">Powered by OTS.</p>
                            </div>
                            <div class="icon-bx-wraper style-4 bg-white p-1 ms-1 me-1 rounded">
                                <div class="icon-content p-1 w-100">
                                    <h6 class="dz-title fs-5 mb-0 fw-bold text-center">
                                        Save
                                        <span style="font-weight:bold;color:green;">
                                            <?php
                                            if ($coupon->discount_type == 'percentage') {
                                                echo $coupon->discount_value . '%';
                                            } else {
                                                echo '₹' . number_format($coupon->discount_value);
                                            }
                                            ?>
                                        </span>
                                        instantly!
                                        Apply coupon code
                                        <span style="font-weight:bold;color:red;">
                                            <?php echo $coupon->code; ?>
                                        </span>
                                        at checkout.
                                    </h6>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</section>

<!-- DESCRIPTION SECTION -->
<section class="pt-3 pb-3 position-relative overflow-hidden" style="background-color: #eaeaea;">
    <div class="container">
        <div class="row align-items-start justify-content-center">
            <div class="col-lg-10">
                <h5 class="alt-font fs-24 fw-800 text-very-light-gray mb-10px">Description</h5>
                <?php echo $product->description; ?>
            </div>
        </div>
    </div>
</section>

<style>
    .quantity button.qty-plus-custom {
        right: 15px;
        left: auto;
    }

    .lable {
        background-color: darkgreen !important;
        color: var(--white);
        padding: 4px 10px !important;
        font-size: 12px !important;
        text-transform: uppercase !important;
        font-weight: 700 !important;
        line-height: 21px !important;
        border-radius: 2px !important;
    }
</style>