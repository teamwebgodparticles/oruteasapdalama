<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Auth extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper(['url', 'form', 'html']);
        $this->load->library(['session', 'form_validation']);
        $this->load->model('admin/Admin_model');
    }

    public function index()
    {
        $this->login();
    }

    public function login()
    {
        if ($this->session->userdata('admin_logged_in')) {
            redirect('admin/dashboard');
        }

        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('password', 'Password', 'required');
        $data = array(
            'admin_name' => null,
            'admin_email' => null,
            'admin_role' => null,
            'admin_profile_pic' => null
        );

        if ($this->form_validation->run() == FALSE) {
            $this->load->view('admin/header', $data);
            $this->load->view('admin/login');
            $this->load->view('admin/footer', $data);
        } else {
            $email = $this->input->post('email');
            $password = $this->input->post('password');
            $admin_user = $this->Admin_model->authenticate_admin($email, $password);
            if ($admin_user) {
                $session_data = array(
                    'admin_id' => $admin_user->id,
                    'admin_email' => $admin_user->email,
                    'admin_name' => $admin_user->name,
                    'admin_logged_in' => TRUE,
                    'admin_role' => $admin_user->role,
                    'admin_profile_pic' => $admin_user->profile_pic
                );
                $this->session->set_userdata($session_data);
                $this->session->set_flashdata('success', 'You have been successfully logged in!');

                redirect('admin/dashboard');
            } else {
                $this->session->set_flashdata('error', 'Invalid email or password.');
                redirect('admin/login');
            }
        }
    }

    public function logout()
    {
        $this->session->unset_userdata('admin_logged_in');
        $this->session->sess_destroy();
        redirect('admin/login');
    }

    public function access_denied()
    {
        $data['page_title'] = 'User Management';
        $this->load->view('admin/header', $data);
        $this->load->view('admin/sidemenu', $data);
        $this->load->view('admin/access-denied', $data);
        $this->load->view('admin/footer');
    }
}
