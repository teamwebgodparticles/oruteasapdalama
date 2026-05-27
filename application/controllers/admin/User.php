<?php
defined('BASEPATH') or exit('No direct script access allowed');

class User extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('admin/User_model');
        $this->load->helper('url');
    }

    public function index()
    {
        $data = array_merge($this->common_data, []);
        $data['page_title'] = 'User Management';
        $data['users'] = $this->User_model->get_all_users();

        $this->load->view('admin/header', $data);
        $this->load->view('admin/sidemenu', $data);
        $this->load->view('admin/user/index', $data);
        $this->load->view('admin/footer');
    }

    public function get_user_ajax($id)
    {
        $this->config->load('admin_pages');

        echo json_encode([
            'user' => $this->User_model->get_user($id),
            'pages' => $this->config->item('admin_pages'),
            'permissions' => $this->User_model->get_user_permissions($id)
        ]);
    }

    public function edit($id = null)
    {
        $this->config->load('admin_pages');
        $pages = $this->config->item('admin_pages');

        $data['pages'] = $pages;
        $data['user'] = $this->User_model->get_user($id);
        $data['permissions'] = $this->User_model->get_user_permissions($id);

        $this->load->view('admin/header', $data);
        $this->load->view('admin/sidemenu', $data);
        $this->load->view('admin/user/form', $data);
        $this->load->view('admin/footer');
    }

    public function create_user()
    {
        $name  = $this->input->post('name');
        $email = $this->input->post('email');
        $phone = $this->input->post('phone');
        $role  = $this->input->post('role');
        $last = $this->db->order_by('id', 'DESC')->get('admin_users')->row();
        $next_id = $last ? $last->id + 1 : 1;
        $user_code = 'OTS-TM-' . str_pad($next_id, 3, '0', STR_PAD_LEFT);
        $this->db->insert('admin_users', [
            'user_id' => $user_code,
            'name' => $name,
            'email' => $email,
            'phone_number' => $phone,
            'role' => $role,
            'password' => password_hash($this->input->post('password'), PASSWORD_DEFAULT),
            'status' => 'active'
        ]);

        echo json_encode(['success' => true]);
    }

    public function save()
    {
        $user_id = $this->input->post('user_id');
        $permissions = $this->input->post('permissions');

        $updateData = [
            'name' => trim($this->input->post('name')),
            'email' => trim($this->input->post('email')),
            'phone_number' => trim($this->input->post('phone')),
            'role' => $this->input->post('role')
        ];

        $password = $this->input->post('password');
        if (!empty($password)) {
            $updateData['password'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $this->db->where('id', $user_id)->update('admin_users', $updateData);

        $user = $this->User_model->get_user($user_id);

        if ($user->role !== 'Super Admin') {
            $this->db->where('user_id', $user_id)->delete('admin_permissions');
            if (!empty($permissions)) {
                foreach ($permissions as $page) {
                    $this->db->insert('admin_permissions', [
                        'user_id' => $user_id,
                        'page_key' => $page
                    ]);
                }
            }
        }

        echo json_encode(['success' => true]);
    }

    public function toggle_status()
    {
        $user_id = $this->input->post('user_id');
        $user = $this->User_model->get_user($user_id);
        $new_status = ($user->status == 'active') ? 'inactive' : 'active';
        $this->db->where('id', $user_id)->update('admin_users', [
            'status' => $new_status
        ]);
        echo json_encode([
            'success' => true,
            'status' => $new_status
        ]);
    }
}
