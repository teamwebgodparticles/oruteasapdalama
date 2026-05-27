<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Coupons extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('admin/Event_model');
        $this->load->helper('url');
        $this->load->library('session');
    }

    public function index()
    {
        $data = array_merge($this->common_data, []);
        $data['page_title'] = 'Manage Coupons';
        $data['coupons'] = $this->Event_model->get_all_coupons_with_event();
        $this->load->view('admin/header', $data);
        $this->load->view('admin/sidemenu', $data);
        $this->load->view('admin/coupons/index', $data);
        $this->load->view('admin/footer');
    }

    public function delete($id = null)
    {
        if (!$id) {
            $this->session->set_flashdata('error', 'Invalid coupon ID.');
            redirect('admin/coupons');
        }

        if ($this->Event_model->delete_coupon($id)) {
            $this->session->set_flashdata('success', 'Coupon deleted.');
        } else {
            $this->session->set_flashdata('error', 'Failed to delete coupon.');
        }
        redirect('admin/coupons');
    }
}
