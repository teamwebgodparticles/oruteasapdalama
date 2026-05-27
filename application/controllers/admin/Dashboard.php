<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('admin/Dashboard_model');
        if (!$this->session->userdata('admin_logged_in')) {
            redirect('admin/login');
        }
    }

    public function index()
    {
        $data = isset($this->common_data) ? $this->common_data : [];

        $from_date = $this->input->get('from_date');
        $to_date   = $this->input->get('to_date');

        // Apply filter only when both dates exist
        if (!empty($from_date) && !empty($to_date)) {
            $data['stats'] = $this->Dashboard_model->get_dashboard_stats($from_date, $to_date);
            $data['is_filtered'] = true;
        } else {
            $data['stats'] = $this->Dashboard_model->get_dashboard_stats();
            $data['is_filtered'] = false;
        }

        $data['current_event_tickets'] = $this->Dashboard_model->get_current_live_events_tickets();
        $data['bookings_per_event'] = $this->Dashboard_model->get_bookings_per_event();
        $data['revenue_per_event']  = $this->Dashboard_model->get_revenue_per_event();
        $data['daily_bookings']     = $this->Dashboard_model->get_daily_bookings();
        $data['daily_revenue']      = $this->Dashboard_model->get_daily_revenue();

        $this->load->view('admin/header', $data);
        $this->load->view('admin/sidemenu', $data);
        $this->load->view('admin/dashboard', $data);
        $this->load->view('admin/footer');
    }
}
