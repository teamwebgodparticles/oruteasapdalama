<main id="main" class="main">
    <div class="pagetitle mb-5">
        <h1><?= isset($event) ? 'Edit Event' : 'Add New Event'; ?></h1>
    </div>
    <section class="section">
        <?= form_open_multipart(isset($event) ? 'admin/events/edit/' . $event->id : 'admin/events/add', ['class' => 'row g-3 needs-validation', 'novalidate' => '']); ?>
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Basic Details</h5>
                    <?php if ($this->session->flashdata('error')): ?>
                        <div class="alert alert-danger"><?= $this->session->flashdata('error'); ?></div>
                    <?php endif; ?>
                    <div class="row g-3">
                        <div class="col-12">
                            <label class="form-label">Event Title *</label>
                            <input type="text" class="form-control" name="title"
                                value="<?= set_value('title', $event->title ?? ''); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Venue *</label>
                            <input type="text" class="form-control" name="venue"
                                value="<?= set_value('venue', $event->venue ?? ''); ?>" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Price (₹) *</label>
                            <input type="number" class="form-control" name="price" min="1"
                                value="<?= set_value('price', $event->price ?? ''); ?>" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label">Status *</label>
                            <select name="status" class="form-select">
                                <option value="open" <?= set_select('status', 'open', ($event->status ?? '') == 'open'); ?>>Open</option>
                                <option value="closed" <?= set_select('status', 'closed', ($event->status ?? '') == 'closed'); ?>>Closed</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Event Date *</label>
                            <input type="date" class="form-control" name="event_date"
                                value="<?= set_value('event_date', $event->event_date ?? ''); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Sold Out Image</label>
                            <input type="file" class="form-control" name="sold_out_image">
                            <input type="hidden" name="existing_sold_out_image" value="<?= $event->sold_out_image_url ?? ''; ?>">
                            <?php if (!empty($event->sold_out_image_url)): ?>
                                <img src="<?= base_url($event->sold_out_image_url); ?>" height="60" class="mt-2 border">
                            <?php endif; ?>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label">Finished Image</label>
                            <input type="file" class="form-control" name="finished_image">
                            <input type="hidden" name="existing_finished_image" value="<?= $event->finished_image_url ?? ''; ?>">
                            <?php if (!empty($event->finished_image_url)): ?>
                                <img src="<?= base_url($event->finished_image_url); ?>" height="60" class="mt-2 border">
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Event Slots</h5>
                    <div id="slots-container">
                        <?php
                        $slots = (!empty($event_slots)) ? $event_slots : [null];
                        $i = 0;
                        foreach ($slots as $slot):
                            $sid = $slot->id ?? '';
                            $sname = $slot->slot_name ?? '';
                            $sstart = $slot->start_time ?? '';
                            $send = $slot->end_time ?? '';
                            $scap = $slot->max_capacity ?? '';
                            $simg = $slot->event_img ?? '';
                        ?>
                            <div class="row g-3 mb-3 slot-row border p-3 rounded bg-light">
                                <input type="hidden" name="slot_id[]" value="<?= $sid; ?>">
                                <div class="col-md-3">
                                    <label class="form-label">Slot Name *</label>
                                    <input type="text" class="form-control" name="slot_name[]" value="<?= $sname; ?>" required>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">Start *</label>
                                    <input type="time" class="form-control" name="start_time[]" value="<?= $sstart; ?>" required>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">End *</label>
                                    <input type="time" class="form-control" name="end_time[]" value="<?= $send; ?>" required>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label">Capacity *</label>
                                    <input type="number" class="form-control" name="max_capacity[]" value="<?= $scap; ?>" min="1" required>
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label">Slot Image *</label>
                                    <input type="file" class="form-control" name="slot_img_<?= $i; ?>">
                                    <input type="hidden" name="existing_slot_img[]" value="<?= $simg; ?>">
                                    <?php if ($simg): ?>
                                        <img src="<?= base_url($simg); ?>" height="50" class="mt-1 border">
                                    <?php endif; ?>
                                </div>
                                <div class="col-12 text-end mt-2">
                                    <button type="button" class="btn btn-danger btn-sm remove-slot-btn">Remove</button>
                                </div>
                            </div>
                        <?php $i++;
                        endforeach; ?>
                        <input type="hidden" id="slot_counter" value="<?= $i; ?>">
                    </div>
                    <button type="button" id="add-slot-btn" class="btn btn-success btn-sm mt-2">
                        + Add Slot
                    </button>
                </div>
            </div>
        </div>
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Event Coupons</h5>
                    <div id="coupons-container">
                        <?php if (!empty($event_coupons)): foreach ($event_coupons as $coupon): ?>
                                <div class="row g-3 mb-3 coupon-row border p-3 rounded bg-light">
                                    <input type="hidden" name="coupon_id[]" value="<?= $coupon->id; ?>">
                                    <div class="col-md-3">
                                        <label class="form-label">Code *</label>
                                        <input type="text" class="form-control" name="coupon_code[]" value="<?= $coupon->coupon_code; ?>" required>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">Type *</label>
                                        <select name="discount_type[]" class="form-select">
                                            <option value="Flat" <?= ($coupon->discount_type == 'Flat') ? 'selected' : ''; ?>>Flat</option>
                                            <option value="percentage" <?= ($coupon->discount_type == 'percentage') ? 'selected' : ''; ?>>%</option>
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">Value *</label>
                                        <input type="number" class="form-control" name="discount_value[]" value="<?= $coupon->discount_value; ?>" required>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">Min Tickets *</label>
                                        <input type="number" class="form-control" name="min_tickets[]" min="1"
                                            value="<?= $coupon->min_tickets; ?>" required>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">Max Tickets *</label>
                                        <input type="number" class="form-control" name="max_tickets[]" min="1"
                                            value="<?= $coupon->max_tickets; ?>" required>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="form-label">Max Usage</label>
                                        <input type="number" class="form-control" name="max_usage_overall[]"
                                            value="<?= $coupon->max_usage_overall; ?>">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Description</label>
                                        <input type="text" class="form-control" name="description_line1[]" value="<?= $coupon->description_line1; ?>">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Status *</label>
                                        <select name="coupon_status[]" class="form-select">
                                            <option value="1" <?= ($coupon->status == 1) ? 'selected' : ''; ?>>Active</option>
                                            <option value="0" <?= ($coupon->status == 0) ? 'selected' : ''; ?>>Inactive</option>
                                        </select>
                                    </div>
                                    <div class="col-12 text-end mt-2">
                                        <button type="button" class="btn btn-danger btn-sm remove-coupon-btn">Remove</button>
                                    </div>
                                </div>
                        <?php endforeach;
                        endif; ?>
                    </div>
                    <button type="button" id="add-coupon-btn" class="btn btn-success btn-sm mt-2">
                        + Add Coupon
                    </button>
                </div>
            </div>
        </div>
        <div class="col-lg-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">Content</h5>
                    <div class="mb-3">
                        <label class="form-label">About Event *</label>
                        <textarea class="form-control" name="about_the_event" rows="3" required><?= set_value('about_the_event', $event->about_the_event ?? ''); ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Why You Should Come *</label>
                        <textarea class="form-control" name="why_you_should_come" rows="3" required><?= set_value('why_you_should_come', $event->why_you_should_come ?? ''); ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Evening in a Nutshell *</label>
                        <textarea class="form-control" name="evening_in_a_nutshell" rows="3" required><?= set_value('evening_in_a_nutshell', $event->evening_in_a_nutshell ?? ''); ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Speaker/Listener Info *</label>
                        <textarea class="form-control" name="speaker_or_listener_info" rows="3" required><?= set_value('speaker_or_listener_info', $event->speaker_or_listener_info ?? ''); ?></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Terms & Guidelines *</label>
                        <textarea class="form-control" name="terms_and_guidelines" rows="3" required><?= set_value('terms_and_guidelines', $event->terms_and_guidelines ?? ''); ?></textarea>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-12 text-center mb-5">
            <button type="submit" class="btn btn-primary rounded-pill px-5">Save Event</button>
            <a href="<?= base_url('admin/events'); ?>" class="btn btn-secondary rounded-pill px-4 ms-2">Cancel</a>
        </div>
        <?= form_close(); ?>
    </section>
</main>
<template id="coupon-template">
    <div class="row g-3 mb-3 coupon-row border p-3 rounded bg-light">
        <input type="hidden" name="coupon_id[]" value="">
        <div lass="col-md-3">
            <label class="form-label">Code *</label>
            <input type="text" class="form-control" name="coupon_code[]" required>
        </div>
        <div class="col-md-2">
            <label class="form-label">Type *</label>
            <select name="discount_type[]" class="form-select">
                <option value="Flat">Flat</option>
                <option value="percentage">%</option>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label">Value *</label>
            <input type="number" class="form-control" name="discount_value[]" required>
        </div>
        <div class="col-md-2">
            <label class="form-label">Min Tickets *</label>
            <input type="number" class="form-control" name="min_tickets[]" value="1" required>
        </div>
        <div class="col-md-2">
            <label class="form-label">Max Tickets *</label>
            <input type="number" class="form-control" name="max_tickets[]" value="1" required>
        </div>
        <div class="col-md-2">
            <label class="form-label">Max Usage</label>
            <input type="number" class="form-control" name="max_usage_overall[]">
        </div>
        <div class="col-md-3">
            <label class="form-label">Description</label>
            <input type="text" class="form-control" name="description_line1[]">
        </div>
        <div class="col-md-3">
            <label class="form-label">Status *</label>
            <select name="coupon_status[]" class="form-select">
                <option value="1">Active</option>
                <option value="0">Inactive</option>
            </select>
        </div>
        <div class="col-12 text-end mt-2">
            <button type="button" class="btn btn-danger btn-sm remove-coupon-btn">Remove</button>
        </div>
    </div>
</template>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        let slotIndex = parseInt(document.getElementById('slot_counter').value);
        const slotsContainer = document.getElementById('slots-container');
        document.getElementById('add-slot-btn').addEventListener('click', function() {
            let html = `
            <div class="row g-3 mb-3 slot-row border p-3 rounded bg-light">
                <input type="hidden" name="slot_id[]" value="">
                <div class="col-md-3">
                    <label class="form-label">Slot Name *</label>
                    <input type="text" class="form-control" name="slot_name[]" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Start *</label>
                    <input type="time" class="form-control" name="start_time[]" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">End *</label>
                    <input type="time" class="form-control" name="end_time[]" required>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Capacity *</label>
                    <input type="number" class="form-control" name="max_capacity[]" min="1" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Slot Image *</label>
                    <input type="file" class="form-control" name="slot_img_${slotIndex}" required>
                    <input type="hidden" name="existing_slot_img[]" value="">
                </div>
                <div class="col-12 text-end mt-2">
                    <button type="button" class="btn btn-danger btn-sm remove-slot-btn">Remove</button>
                </div>
            </div>`;
            slotsContainer.insertAdjacentHTML('beforeend', html);
            slotIndex++;
        });
        slotsContainer.addEventListener('click', function(e) {
            if (e.target.closest('.remove-slot-btn')) {
                e.target.closest('.slot-row').remove();
            }
        });
        const couponsContainer = document.getElementById('coupons-container');
        document.getElementById('add-coupon-btn').addEventListener('click', function() {
            couponsContainer.insertAdjacentHTML('beforeend',
                document.getElementById('coupon-template').innerHTML
            );
        });
        couponsContainer.addEventListener('click', function(e) {
            if (e.target.closest('.remove-coupon-btn')) {
                e.target.closest('.coupon-row').remove();
            }
        });
    });
</script>