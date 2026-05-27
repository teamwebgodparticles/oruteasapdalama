<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Events extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('admin/Event_model');
        $this->load->library('upload');
        $this->load->helper('file');
    }

    public function index()
    {
        $data = array_merge($this->common_data, []);
        $data['events'] = $this->Event_model->get_all_events();
        $data['page_title'] = 'Manage Events';

        $this->load->view('admin/header', $data);
        $this->load->view('admin/sidemenu', $data);
        $this->load->view('admin/events/index', $data);
        $this->load->view('admin/footer');
    }

    public function add()
    {
        $this->_handle_form();
    }

    public function edit($id)
    {
        if (!$id) show_404();
        $this->_handle_form($id);
    }

    private function _handle_form($id = null)
    {
        $data = array_merge($this->common_data, []);
        $is_edit = ($id !== null);

        $data['event']         = $is_edit ? $this->Event_model->get_event($id) : null;
        $data['event_slots']   = $is_edit ? $this->Event_model->get_slots_by_event($id) : [];
        $data['event_coupons'] = $is_edit ? $this->Event_model->get_coupons_by_event($id) : [];

        if ($is_edit && !$data['event']) {
            $this->session->set_flashdata('error', 'Event not found.');
            redirect('admin/events');
        }

        $this->_set_validation_rules();

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('admin/header', $data);
            $this->load->view('admin/sidemenu', $data);
            $this->load->view('admin/events/form', $data);
            $this->load->view('admin/footer');
        } else {
            $this->_process_save($id);
        }
    }

    private function _set_validation_rules()
    {
        $this->form_validation->set_rules('title', 'Title', 'required|trim');
        $this->form_validation->set_rules('venue', 'Venue', 'required|trim');
        $this->form_validation->set_rules('price', 'Price', 'required|numeric');
        $this->form_validation->set_rules('event_date', 'Event Date', 'required');
        $this->form_validation->set_rules('status', 'Status', 'required');

        if ($this->input->post('slot_name')) {
            foreach ($this->input->post('slot_name') as $k => $v) {
                $this->form_validation->set_rules("slot_name[$k]", "Slot Name", "required");
                $this->form_validation->set_rules("max_capacity[$k]", "Capacity", "required|numeric");
            }
        }
    }

    private function _process_save($event_id = null)
    {
        $this->db->trans_begin();
        $sold_out_img = $this->_upload_image('sold_out_image', 'assets/images/events/sold-out/');
        $finished_img = $this->_upload_image('finished_image', 'assets/images/events/finished/');
        if (!$sold_out_img)
            $sold_out_img = $this->input->post('existing_sold_out_image');
        if (!$finished_img)
            $finished_img = $this->input->post('existing_finished_image');
        $event_data = [
            'title'        => $this->input->post('title'),
            'venue'        => $this->input->post('venue'),
            'price'        => $this->input->post('price'),
            'status'       => $this->input->post('status'),
            'event_date'   => $this->input->post('event_date'),
            'sold_out_image_url'   => $sold_out_img,
            'finished_image_url'   => $finished_img,
            'about_the_event'      => $this->input->post('about_the_event'),
            'why_you_should_come'  => $this->input->post('why_you_should_come'),
            'evening_in_a_nutshell' => $this->input->post('evening_in_a_nutshell'),
            'speaker_or_listener_info' => $this->input->post('speaker_or_listener_info'),
            'terms_and_guidelines' => $this->input->post('terms_and_guidelines'),
        ];
        if ($event_id) {
            $this->Event_model->update_event($event_id, $event_data);
        } else {
            $event_id = $this->Event_model->add_event($event_data);

            if (!$event_id) {
                $this->db->trans_rollback();
                $this->session->set_flashdata('error', 'Failed to save event.');
                redirect('admin/events');
            }
        }
        $existing_slots = $this->Event_model->get_slots_by_event($event_id);
        $existing_ids   = array_column($existing_slots, 'id');
        $posted_ids     = array_filter($this->input->post('slot_id') ?? []);
        $to_delete      = array_diff($existing_ids, $posted_ids);
        foreach ($to_delete as $delete_id) {
            if (!$this->Event_model->delete_slot($delete_id)) {
                $this->db->trans_rollback();
                $this->session->set_flashdata('error', "Cannot delete a slot that has bookings.");
                redirect('admin/events/edit/' . $event_id);
            }
        }
        $slot_names = $this->input->post('slot_name') ?? [];
        $existing_images = $this->input->post('existing_slot_img') ?? [];
        foreach ($slot_names as $k => $val) {
            $field_name = 'slot_img_' . $k;

            $slot_img = $this->_upload_image($field_name, 'assets/images/events/slots/');
            if (!$slot_img)
                $slot_img = $existing_images[$k] ?? null;

            $slot_data = [
                'event_id'     => $event_id,
                'slot_name'    => $this->input->post('slot_name')[$k],
                'start_time'   => $this->input->post('start_time')[$k],
                'end_time'     => $this->input->post('end_time')[$k],
                'max_capacity' => $this->input->post('max_capacity')[$k],
                'event_img'    => $slot_img,
            ];

            $sid = $this->input->post('slot_id')[$k];

            if ($sid) {
                $this->Event_model->update_slot($sid, $slot_data);
            } else {
                $slot_data['tickets_sold_in_slot'] = 0;
                $this->Event_model->add_slot($slot_data);
            }
        }
        $this->Event_model->save_coupons($event_id);
        if ($this->db->trans_status() === FALSE) {
            $this->db->trans_rollback();
            $this->session->set_flashdata('error', 'Database error occurred.');
        } else {
            $this->db->trans_commit();
            $this->session->set_flashdata('success', 'Event saved successfully.');
        }
        redirect('admin/events');
    }

    private function _upload_image($field_name, $folder)
    {
        if (empty($_FILES[$field_name]['name'])) return null;
        $absolute = FCPATH . $folder;
        if (!is_dir($absolute)) {
            mkdir($absolute, 0777, true);
        }
        $config['upload_path']   = $absolute;
        $config['allowed_types'] = 'jpg|jpeg|png|gif|webp';
        $config['encrypt_name']  = TRUE;
        $this->upload->initialize($config);
        if ($this->upload->do_upload($field_name)) {
            $data = $this->upload->data();
            return $folder . $data['file_name'];
        } else {
            return null;
        }
    }
}
