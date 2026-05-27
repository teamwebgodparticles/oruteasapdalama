<div id="snackbar"></div>
<section class="pt-0 pb-0 top-space-margin h-200px bg-very-light-gray position-relative overflow-hidden">
    <div class="container h-100">
        <div class="row h-100 align-items-center justify-content-center">
            <div class="col-lg-6 col-md-8 position-relative text-center">
                <h1 class="alt-font fs-50 fw-600 text-capitalize text-base-color mb-0">Shop</h1>
                <ol class="breadcrumb justify-content-center mt-3 mb-0">
                    <li class="breadcrumb-item"><a href="<?php echo base_url(); ?>" class="text-base-color">Home</a></li>
                    <li class="breadcrumb-item active" aria-current="page">Shop</li>
                </ol>
            </div>
        </div>
    </div>
</section>

<section class="pt-40px pb-40px position-relative overflow-hidden">
    <div class="container" id="cart-section-wrapper">
        <div class="row" id="shop-container"
            data-csrf-name="<?php echo $this->security->get_csrf_token_name(); ?>"
            data-csrf-hash="<?php echo $this->security->get_csrf_hash(); ?>"
            data-add-cart-url="<?php echo site_url('shop/add_to_cart'); ?>"
            data-remove-item-url="<?php echo site_url('shop/remove_item'); ?>"
            data-clear-cart-url="<?php echo site_url('shop/clear_cart'); ?>"
            data-update-qty-url="<?php echo site_url('shop/update_cart_qty'); ?>">
            <?php if (!empty($products)): ?>
                <?php foreach ($products as $product): ?>
                    <div class=" col-12 col-md-6 col-lg-3 mb-30px">
                        <div class="bg-white box-shadow border-radius-6px overflow-hidden h-100 d-flex flex-column">
                            <div class="shop-image position-relative">
                                <img src="<?php echo html_escape($product->thumbnail_url); ?>" alt="<?php echo html_escape($product->name); ?>" class="w-100">
                                <?php if (!empty($product->tag)) : ?>
                                    <span class="lable new"><?php echo html_escape($product->tag); ?></span>
                                <?php endif; ?>
                            </div>
                            <div class="p-20px d-flex flex-column flex-grow-1">
                                <a href="<?php echo site_url('shop/' . $product->slug); ?>">
                                    <h5 class="fs-22 fw-800 alt-font text-very-light-gray lh-30 mb-10px">
                                        <?php echo html_escape($product->name); ?>
                                    </h5>
                                </a>
                                <p class="second-font text-dark fs-14 mb-15px lh-20">
                                    <?php 
                                        $clean_text = strip_tags($product->short_descripition);
                                        if (mb_strlen($clean_text) > 80) {
                                            echo mb_substr($clean_text, 0, 80) . '..';
                                        } else {
                                            echo $clean_text;
                                        }
                                    ?>
                                </p>   
                                <div class="mt-auto d-flex justify-content-between align-items-center">
                                    <?php
                                    $final_price = (!empty($product->special_price) && $product->special_price > 0)
                                        ? $product->special_price
                                        : $product->mrp_price;
                                    ?>
                                    <div class="d-flex flex-column">
                                        <?php if (
                                            !empty($product->special_price) && $product->special_price > 0
                                            && $product->mrp_price > $product->special_price
                                        ): ?>
                                            <del class="fs-13 text-red">
                                                ₹ <?php echo number_format($product->mrp_price); ?>
                                            </del>
                                        <?php endif; ?>
                                        <span class="fs-18 text-dark-gray fw-700">
                                            ₹ <?php echo number_format($final_price); ?>
                                        </span>
                                    </div>
                                    <button type="button"
                                        class="btn btn-small btn-rounded btn-box-shadow bg-red text-white add-to-cart-btn"
                                        data-product-id="<?php echo $product->id; ?>">
                                        Add to Cart
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div class="col-12 text-center">
                    <p>No products available at the moment.</p>
                </div>
            <?php endif; ?>
        </div>
    </div>
</section>

<style>
    .shop-image .lable.new {
        background-color: darkgreen !important;
    }

    .shop-image .lable {
        padding: 4px 10px !important;
        left: 0px !important;
        top: 10px !important;
        font-size: 12px !important;
    }
</style>