<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Policies extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper('date');
    }

    public function terms_and_conditions()
    {
        $data['pagetitle'] = 'Terms and conditions';
        $data['viewpage'] = 'policies/terms-and-conditions';
        $this->load->view('welcome_message', array_merge($this->data, $data));
    }
    public function  shipping_and_delivery_policy()
    {
        $data['pagetitle'] = 'Shipping & Delivery Policy';
        $data['viewpage'] = 'policies/shipping-and-delivery-policy';
        $this->load->view('welcome_message', array_merge($this->data, $data));
    }
    public function  cancellation_and_refund_policy()
    {
        $data['pagetitle'] = 'Cancellation & Refund Policy';
        $data['viewpage'] = 'policies/cancellation-and-refund-policy';
        $this->load->view('welcome_message', array_merge($this->data, $data));
    }
    public function  privacy_policy()
    {
        $data['pagetitle'] = 'Privacy Policy';
        $data['viewpage'] = 'policies/privacy-policy';
        $this->load->view('welcome_message', array_merge($this->data, $data));
    }
    public function  cookies_policy()
    {
        $data['pagetitle'] = 'Cookies Policy';
        $data['viewpage'] = 'policies/cookies-policy';
        $this->load->view('welcome_message', array_merge($this->data, $data));
    }
    public function  pricing_policy()
    {
        $data['pagetitle'] = 'Pricing Policy';
        $data['viewpage'] = 'policies/pricing-policy';
        $this->load->view('welcome_message', array_merge($this->data, $data));
    }
}
