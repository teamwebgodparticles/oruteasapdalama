<?php
defined('BASEPATH') or exit('No direct script access allowed');

class MY_Controller extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->model('Product_model');
        $this->load->library('cart');
        $this->load->library('session');
        $this->data['available_coupons'] = $this->_prepare_cart_data();
    }

    protected function _prepare_cart_data()
    {
        $cart_items = $this->cart->contents();
        $cart_total = $this->cart->total();
        $user_id    = $this->session->userdata('user_id');

        $available_coupons = $this->Product_model->get_available_coupons_for_cart(
            $cart_items,
            $user_id,
            $cart_total
        );

        if (!$this->session->userdata('coupon') && !empty($available_coupons)) {

            $best = $available_coupons[0];

            if ($best->discount_type == 'percentage') {
                $discount = ($cart_total * $best->discount_value) / 100;
            } else {
                $discount = $best->discount_value;
            }

            $discount = min($discount, $cart_total);

            $this->session->set_userdata('coupon', [
                'id'       => $best->id,
                'code'     => $best->code,
                'discount' => round($discount, 2)
            ]);
        }

        return $available_coupons;
    }
}

class Admin_Controller extends MY_Controller
{
    protected $common_data = [];

    public function __construct()
    {
        parent::__construct();
        $this->load->helper(['url', 'form', 'html']);
        $this->load->library(['session', 'form_validation', 'upload']);
        $this->load->model('admin/Admin_model');
        if (!$this->session->userdata('admin_logged_in')) {
            redirect('admin/auth/login');
        }
        $this->common_data = array(
            'admin_name' => $this->session->userdata('admin_name'),
            'admin_email' => $this->session->userdata('admin_email'),
            'admin_role' => $this->session->userdata('admin_role'),
            'admin_profile_pic' => $this->session->userdata('admin_profile_pic')
        );
        $this->auto_check_permission();
    }

    private function auto_check_permission()
    {
        $role = $this->session->userdata('admin_role');

        if ($role === 'Super Admin') {
            return;
        }

        $uri = $this->uri->uri_string();

        $page_key = str_replace('admin/', '', $uri);
        $page_key = strtok($page_key, '?');

        $this->config->load('admin_pages');
        $allowed_pages = $this->config->item('admin_pages');

        if (!array_key_exists($page_key, $allowed_pages)) {
            return;
        }

        $user_id = $this->session->userdata('admin_id');

        $hasAccess = $this->db
            ->where('user_id', $user_id)
            ->where('page_key', $page_key)
            ->get('admin_permissions')
            ->row();

        if (!$hasAccess) {
            redirect('admin/access-denied');
            exit;
        }
    }
}
