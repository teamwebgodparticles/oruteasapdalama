<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Settings extends Admin_Controller
{
    public function index()
    {
        // ... Copy public function settings() ...
    }

    public function update()
    {
        // ... Copy update_settings() ...
    }

    public function verify_current_password($password)
    {
        // ... Copy verify_current_password callback ...
    }

    public function scanner()
    {
        $data = array_merge($this->common_data);

        $this->load->view('admin/header', $data);
        $this->load->view('admin/sidemenu', $data);
        $this->load->view('admin/scanner', $data);
        $this->load->view('admin/footer');
    }
}
