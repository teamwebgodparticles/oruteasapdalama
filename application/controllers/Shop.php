<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Shop extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();

        $this->load->model('Product_model');
        $this->load->model('Shop_model');
        $this->load->model('User_model');

        $this->load->library('cart');
        $this->load->library('razorpay_lib');
        $this->load->library('session');

        $this->load->helper(['url', 'string', 'security']);
    }

    public function index()
    {
        $data['products']   = $this->Product_model->get_all_products();
        $data['cart_count'] = $this->cart->total_items();

        $data['available_coupons'] = $this->_prepare_cart_data();

        $data['pagetitle'] = 'Shop';
        $data['viewpage'] = 'shop/index';

        $this->load->view('welcome_message', array_merge($this->data, $data));
    }

    public function product($slug = null)
    {
        if (!$slug) show_404();

        $product = $this->Product_model->get_product_by_slug($slug);
        if (!$product) show_404();

        $data = [
            'product' => $product,
            'images' => $this->Product_model->get_product_images($product->id),
            'coupon' => $this->Product_model->get_applicable_coupon_for_product($product->id),
            'cart_count' => $this->cart->total_items(),
            'available_coupons' => $this->_prepare_cart_data(),
            'pagetitle' => $product->name,
            'viewpage' => 'shop/product_detail'
        ];

        $this->load->view('welcome_message', array_merge($this->data, $data));
    }

    public function add_to_cart()
    {
        if (!$this->input->is_ajax_request()) exit;

        $product_id = (int)$this->input->post('product_id');
        $quantity   = max(1, (int)$this->input->post('qty'));

        $product = $this->Product_model->get_product_by_id($product_id);

        if (!$product) {
            echo json_encode([
                'status' => 'error',
                'message' => 'Product not found',
                'new_csrf_hash' => $this->security->get_csrf_hash()
            ]);
            return;
        }

        $final_price = ($product->special_price > 0)
            ? $product->special_price
            : $product->mrp_price;

        $this->cart->insert([
            'id'    => $product->id,
            'qty'   => $quantity,
            'price' => $final_price,
            'name'  => preg_replace('/[^a-zA-Z0-9 ]/', '', $product->name),
            'options' => [
                'image' => $product->thumbnail_url,
                'mrp_price' => $product->mrp_price,
                'special_price' => $product->special_price
            ]
        ]);

        echo json_encode($this->_get_cart_response('Added to cart'));
    }

    public function remove_item()
    {
        if (!$this->input->is_ajax_request()) exit;

        $this->cart->update([
            'rowid' => $this->input->post('rowid'),
            'qty' => 0
        ]);

        echo json_encode($this->_get_cart_response('Item removed'));
    }

    public function clear_cart()
    {
        if (!$this->input->is_ajax_request()) exit;

        $this->cart->destroy();
        $this->session->unset_userdata('coupon');

        echo json_encode($this->_get_cart_response('Cart cleared'));
    }

    public function apply_coupon()
    {
        if (!$this->input->is_ajax_request()) exit('No direct access');

        $code       = trim($this->input->post('coupon_code'));
        $cart_total = $this->cart->total();
        $user_id    = $this->session->userdata('user_id');

        $coupon = $this->Product_model->get_by_code($code);

        if (!$coupon) {
            echo json_encode(['status' => 'error', 'message' => 'Invalid coupon']);
            return;
        }

        if ($coupon->start_at && strtotime($coupon->start_at) > time()) {
            echo json_encode(['status' => 'error', 'message' => 'Coupon not active yet']);
            return;
        }

        if ($coupon->end_at && strtotime($coupon->end_at) < time()) {
            echo json_encode(['status' => 'error', 'message' => 'Coupon expired']);
            return;
        }

        if ($cart_total < $coupon->min_cart_value) {
            echo json_encode(['status' => 'error', 'message' => 'Minimum cart total not reached']);
            return;
        }

        if ($coupon->max_cart_value !== null && $cart_total > $coupon->max_cart_value) {
            echo json_encode(['status' => 'error', 'message' => 'Cart total exceeds limit']);
            return;
        }

        if ($coupon->only_for_customer_id && $coupon->only_for_customer_id != $user_id) {
            echo json_encode(['status' => 'error', 'message' => 'Coupon not valid for you']);
            return;
        }

        if (
            $coupon->max_usage_overall !== null &&
            $coupon->usage_count >= $coupon->max_usage_overall
        ) {
            echo json_encode(['status' => 'error', 'message' => 'Coupon usage exhausted']);
            return;
        }

        if ($coupon->max_usage_per_customer !== null && $user_id) {
            $used = $this->Product_model->coupon_usage_by_customer($coupon->id, $user_id);
            if ($used >= $coupon->max_usage_per_customer) {
                echo json_encode(['status' => 'error', 'message' => 'Coupon already used']);
                return;
            }
        }

        if ($coupon->is_product_based && !empty($coupon->product_ids)) {
            $allowed = explode(',', $coupon->product_ids);
            $cart_products = array_column($this->cart->contents(), 'id');
            $matched = array_intersect($allowed, $cart_products);

            if ($coupon->product_scope == 'include' && empty($matched)) {
                echo json_encode(['status' => 'error', 'message' => 'Coupon not valid for selected products']);
                return;
            }

            if ($coupon->product_scope == 'exclude' && !empty($matched)) {
                echo json_encode(['status' => 'error', 'message' => 'Coupon not valid for selected items']);
                return;
            }
        }

        if ($coupon->discount_type == 'percentage') {
            $discount = round(($cart_total * $coupon->discount_value) / 100, 2);
        } else {
            $discount = round($coupon->discount_value, 2);
        }

        $discount = min($discount, $cart_total);

        $this->session->set_userdata('coupon', [
            'id' => $coupon->id,
            'code' => $coupon->code,
            'discount' => $discount
        ]);

        echo json_encode([
            'status' => 'success',
            'discount' => $discount,
            'new_total' => round($cart_total - $discount, 2)
        ]);
    }

    public function checkout()
    {
        if ($this->cart->total_items() <= 0) redirect('shop');

        $subtotal = $this->cart->total();

        $coupon   = $this->session->userdata('coupon');
        $discount = $coupon['discount'] ?? 0;

        $delivery_charge = ($subtotal > 0) ? 100.00 : 0.00;
        $total_amount = ($subtotal - $discount) + $delivery_charge;

        $data['cart_items'] = $this->cart->contents();
        $data['subtotal']   = $subtotal;
        $data['discount']  = $discount;
        $data['coupon']    = $coupon;
        $data['delivery_charge'] = $delivery_charge;
        $data['total_amount']    = $total_amount;

        $user_id = $this->session->userdata('user_id');
        $data['user'] = $user_id ? $this->db->get_where('users', ['id' => $user_id])->row() : null;

        $data['pagetitle'] = 'Checkout';
        $data['viewpage'] = 'shop/checkout';

        $this->load->view('welcome_message', array_merge($this->data, $data));
    }

    public function create_order()
    {
        header('Content-Type: application/json');

        if ($this->cart->total_items() <= 0) {
            echo json_encode(['status' => 'error', 'message' => 'Cart is empty.']);
            return;
        }

        $first_name  = trim($this->input->post('first_name'));
        $last_name   = trim($this->input->post('last_name'));
        $email       = $this->input->post('email');
        $phone       = $this->input->post('phone');
        $full_name   = $first_name . ' ' . $last_name;

        if (!$full_name || !$email || !$phone) {
            echo json_encode(['status' => 'error', 'message' => 'Customer details missing']);
            return;
        }

        $user_id = $this->session->userdata('user_id');
        if (!$user_id) {
            $existing = $this->User_model->get_user_by_email($email);
            if ($existing) {
                $user_id = $existing->id;
                if (empty($existing->phone) && $phone) {
                    $this->User_model->update_user($user_id, ['phone' => $phone]);
                }
            } else {
                $user_id = $this->User_model->create_user([
                    'name'       => $full_name,
                    'email'      => $email,
                    'phone'      => $phone,
                    'password'   => password_hash(random_string('alnum', 8), PASSWORD_DEFAULT),
                    'created_at' => date('Y-m-d H:i:s')
                ]);
            }
        }
        $subtotal = $this->cart->total();
        $delivery = ($subtotal > 0) ? 100 : 0;
        $total = $subtotal + $delivery;
        $order_id = $this->Shop_model->create_order([
            'user_id'          => $user_id,
            'name'             => $full_name,
            'email'            => $email,
            'phone'            => $phone,
            'address'          => $this->input->post('address'),
            'city'             => $this->input->post('city'),
            'state'            => $this->input->post('state'),
            'pincode'          => $this->input->post('pincode'),
            'country'          => 'India',
            'subtotal'         => $subtotal,
            'delivery_charge' => $delivery,
            'total_amount'    => $total,
            'payment_status'  => 'pending'
        ]);
        if (!$order_id) {
            echo json_encode(['status' => 'error', 'message' => 'Database error creating order']);
            return;
        }
        $this->Shop_model->add_order_items($order_id, $this->cart->contents());
        $amount_paise = $total * 100;
        $receipt = 'shop_' . $order_id;
        $razor_order = $this->razorpay_lib->create_order(
            $amount_paise,
            'INR',
            $receipt
        );
        if (!$razor_order) {
            echo json_encode(['status' => 'error', 'message' => 'Razorpay gateway error']);
            return;
        }
        $this->db->where('id', $order_id)
            ->update('shop_orders', ['razorpay_order_id' => $razor_order['id']]);
        echo json_encode([
            'status'   => 'success',
            'razorpay_order_id' => $razor_order['id'],
            'key'      => $this->razorpay_lib->key_id,
            'amount'   => $amount_paise,
            'name'     => $full_name,
            'email'    => $email,
            'contact'  => $phone,
            'new_csrf_hash' => $this->security->get_csrf_hash()
        ]);
    }

    public function process_payment()
    {
        $payment_id  = $this->input->post('razorpay_payment_id');
        $order_id    = $this->input->post('razorpay_order_id');
        $signature   = $this->input->post('razorpay_signature');
        if (!$payment_id || !$order_id || !$signature) {
            $this->session->set_flashdata('error_message', 'Missing payment data');
            redirect('shop/failure');
            return;
        }
        $verified = $this->razorpay_lib->verify_payment_signature_client_side(
            $order_id,
            $payment_id,
            $signature
        );
        if (!$verified) {
            $this->Shop_model->update_payment_status($order_id, null, 'failed');
            $this->session->set_flashdata('error_message', 'Payment verification failed');
            redirect('shop/failure');
            return;
        }
        $internal_id = $this->_fulfill_shop_order($order_id, $payment_id);
        if (!$internal_id) {
            $this->session->set_flashdata('error_message', 'Order already processed or not found');
            redirect('shop/failure');
            return;
        }
        $this->cart->destroy();
        $this->session->set_flashdata('shop_order_id', $internal_id);
        redirect('shop/success');
    }

    private function _fulfill_shop_order($razorpay_order_id, $razorpay_payment_id)
    {
        $order = $this->db->get_where(
            'shop_orders',
            ['razorpay_order_id' => $razorpay_order_id]
        )->row();
        if (!$order) return false;
        if ($order->payment_status == 'completed')
            return $order->id;
        $this->Shop_model->update_payment_status(
            $razorpay_order_id,
            $razorpay_payment_id,
            'completed'
        );
        $this->_send_order_email($order->id);
        return $order->id;
    }

    public function success()
    {
        $order_id = $this->session->flashdata('shop_order_id');
        if (!$order_id && $this->input->get('order_id_ref')) {
            $ref_id = $this->input->get('order_id_ref');
            $user_id = $this->session->userdata('user_id');
            $check = $this->db->get_where('shop_orders', ['id' => $ref_id, 'user_id' => $user_id])->row();
            if ($check) {
                $order_id = $ref_id;
            }
        }
        if (!$order_id) redirect('shop');
        $data['order'] = $this->Shop_model->get_order_by_id($order_id);
        $data['pagetitle'] = 'Order Placed';
        $data['viewpage'] = 'shop/success';
        $this->load->view('welcome_message', array_merge($this->data, $data));
    }

    public function failure()
    {
        $data['error_message'] = $this->session->flashdata('error_message') ?? 'Payment Failed.';
        echo "<h3>Payment Failed</h3><p>{$data['error_message']}</p><a href='" . base_url('shop') . "'>Go back to Shop</a>";
    }

    private function _send_order_email($order_id)
    {
        $this->load->library('gmail_lib');
        $order = $this->Shop_model->get_order_by_id($order_id);
        $items = $this->Shop_model->get_order_items($order_id);
        if (!$order) return;
        $view_data = ['order' => $order, 'items' => $items];
        $html_body = $this->load->view('emails/shop_order_email', $view_data, true);
        $subject = 'Order Confirmed: #' . $order->id;
        $recipient = $order->email;
        $this->gmail_lib->send_email($recipient, $subject, $html_body);
    }

    private function _get_cart_response($message)
    {
        $available_coupons = $this->_prepare_cart_data();
        $cart_html = $this->load->view(
            'shop/cart_items_partial',
            ['available_coupons' => $available_coupons],
            true
        );
        return [
            'status'        => 'success',
            'message'       => $message,
            'cart_count'    => $this->cart->total_items(),
            'cart_html'     => $cart_html,
            'new_csrf_hash' => $this->security->get_csrf_hash()
        ];
    }
}
