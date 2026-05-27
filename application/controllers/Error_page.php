<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Error_page extends MY_Controller
{
    public function index()
    {
        $data['pagetitle'] = '404 Not Found';
        $data['viewpage']  = 'errors/404';
        $this->load->view('welcome_message', array_merge($this->data, $data));
    }
}
