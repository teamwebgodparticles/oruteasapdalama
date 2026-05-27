<?php
defined('BASEPATH') or exit('No direct script access allowed');

class User_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }
    public function get_all_users()
    {
        return $this->db->get('admin_users')->result();
    }

    public function get_user($id)
    {
        return $this->db->where('id', $id)->get('admin_users')->row();
    }

    public function get_user_permissions($user_id)
    {
        $rows = $this->db->where('user_id', $user_id)->get('admin_permissions')->result();
        return array_column($rows, 'page_key');
    }
}
