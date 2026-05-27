<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Calendar extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Ots_calendar_model');
        $this->load->helper('url');
    }

    public function index()
    {
        $data = array_merge($this->common_data, []);
        $data['page_title'] = 'OTS 2026 Calendar';
        $data['calendar'] = $this->Ots_calendar_model->get_all();

        $this->load->view('admin/header', $data);
        $this->load->view('admin/sidemenu', $data);
        $this->load->view('admin/calendar/index', $data);
        $this->load->view('admin/footer');
    }

    public function get_calendar_row()
    {
        $id = $this->input->post('id');
        echo json_encode($this->Ots_calendar_model->get_by_id($id));
    }

    public function update_ajax()
    {
        $id = $this->input->post('id');

        $updateData = [
            'episode'      => $this->input->post('episode'),
            'event_date'   => $this->input->post('event_date'),
            'day'          => $this->input->post('day'),
            'topic'        => $this->input->post('topic'),
            'event_type'   => $this->input->post('event_type'),
            'booking_link' => $this->input->post('booking_link'),
            'status'       => $this->input->post('status'),
        ];

        $this->Ots_calendar_model->update_calendar($id, $updateData);
        echo json_encode(['success' => true]);
    }
}
