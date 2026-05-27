<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Ots_users extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('admin/Ots_User_model');
        $this->load->helper('url');
    }

    public function index()
    {
        $data = array_merge($this->common_data, []);
        $data['page_title'] = 'OTS Participants List';
        $data['users'] = $this->Ots_User_model->get_all_ots_users();

        $this->load->view('admin/header', $data);
        $this->load->view('admin/sidemenu', $data);
        $this->load->view('admin/ots-user/index', $data);
        $this->load->view('admin/footer');
    }


    public function toggle_status_ots_user()
    {
        $user_id = $this->input->post('id');

        if (!$user_id) {
            echo json_encode([
                'success' => false,
                'message' => 'Missing ID'
            ]);
            return;
        }

        // ✅ use 'id'
        $user = $this->db->where('id', $user_id)->get('users')->row();

        if (!$user) {
            echo json_encode([
                'success' => false,
                'message' => 'User not found'
            ]);
            return;
        }

        $new_status = ($user->status == 'active') ? 'inactive' : 'active';

        // ✅ use 'id'
        $this->db->where('id', $user_id)->update('users', [
            'status' => $new_status
        ]);

        echo json_encode([
            'success' => true,
            'status' => $new_status
        ]);
    }

    public function update_user()
    {
        $id = $this->input->post('id');

        if (!$id) {
            echo json_encode(['success' => false, 'message' => 'Missing ID']);
            return;
        }

        $data = [
            'name' => $this->input->post('name'),
            'email' => $this->input->post('email'),
            'phone' => $this->input->post('phone'),
            'contains' => $this->input->post('contains'),
        ];

        $this->db->where('id', $id)->update('users', $data);

        echo json_encode(['success' => true]);
    }
}
