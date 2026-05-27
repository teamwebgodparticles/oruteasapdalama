<?php
defined('BASEPATH') or exit('No direct script access allowed');


$route['error-page'] = 'error_page/index';

$route['admin'] = 'admin/dashboard/index';
$route['admin/login']  = 'admin/Auth/login';
$route['admin/logout'] = 'admin/Auth/logout';
$route['admin/dashboard'] = 'admin/dashboard/index';

$route['admin/access-denied'] = 'admin/auth/access_denied';


$route['admin/bookings'] = 'admin/bookings/index';
$route['admin/bookings/pdf'] = 'admin/bookings/download_pdf';
$route['admin/bookings/csv'] = 'admin/bookings/download_csv';


$route['admin/report'] = 'admin/report/report';

$route['admin/events'] = 'admin/events/index';
$route['admin/events/add'] = 'admin/events/add';
$route['admin/events/edit/(:num)'] = 'admin/events/edit/$1';
$route['admin/events/delete/(:num)'] = 'admin/events/delete/$1';

$route['admin/events/coupons/(:num)'] = 'admin/events/coupons/$1';
$route['admin/events/save_coupon/(:num)'] = 'admin/events/save_coupon/$1';
$route['admin/events/update_coupon/(:num)/(:num)'] = 'admin/events/save_coupon/$1/$2';
$route['admin/events/delete_coupon/(:num)/(:num)'] = 'admin/events/delete_coupon/$1/$2';

$route['admin/direct-booking'] = 'admin/Direct_booking/index';
$route['admin/direct-booking/get_slots'] = 'admin/Direct_booking/get_slots_by_event';
$route['admin/direct-booking/save'] = 'admin/Direct_booking/save_booking';


$route['admin/orders'] = 'admin/orders/index';
$route['admin/orders/invoice/(:num)'] = 'admin/orders/download_invoice/$1';

$route['admin/scanner'] = 'admin/settings/scanner';

$route['admin/attendance/list'] = 'admin/attendance/all/';
$route['admin/attendance/(:num)'] = 'admin/attendance/index/$1';
$route['admin/attendance/mark_present'] = 'admin/attendance/mark_present';

$route['admin/bookings/resend-ticket/(:num)'] = 'admin/direct_booking/resend_ticket/$1';

$route['admin/ots-2026-calendar'] = 'admin/calendar/index';

$route['booking/(:any)/(:any)'] = 'booking/index/$1/$2';
$route['checkout'] = 'checkout/index';
$route['checkout/create_order'] = 'checkout/create_order';
$route['checkout/process_payment'] = 'checkout/process_payment';

$route['login'] = 'user/login';
$route['logout'] = 'user/logout';
$route['dashboard'] = 'user/dashboard';


$route['shop']                 = 'shop/index';
$route['shop/checkout']        = 'shop/checkout';
$route['shop/create_order']    = 'shop/create_order';
$route['shop/process_payment'] = 'shop/process_payment';
$route['shop/success']         = 'shop/success';
$route['shop/failure']         = 'shop/failure';
$route['shop/add_to_cart']     = 'shop/add_to_cart';
$route['shop/remove_item']     = 'shop/remove_item';
$route['shop/clear_cart']      = 'shop/clear_cart';
$route['shop/webhook']         = 'shop/webhook_handler';
$route['shop/(:any)']          = 'shop/product/$1';


$route['membership-registration'] = 'members/members';


$route['default_controller'] = 'welcome';

$route['terms-and-conditions'] = 'Policies/terms_and_conditions';
$route['shipping-and-delivery-policy'] = 'Policies/shipping_and_delivery_policy';
$route['cancellation-and-refund-policy'] = 'Policies/cancellation_and_refund_policy';
$route['privacy-policy'] = 'Policies/privacy_policy';
$route['cookies-policy'] = 'Policies/cookies_policy';
$route['pricing-policy'] = 'Policies/pricing_policy';

$route['(:any)'] = 'welcome/$1';
$route['404_override'] = '';
$route['translate_uri_dashes'] = TRUE;
