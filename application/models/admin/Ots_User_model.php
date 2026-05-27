<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Ots_User_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function get_all_ots_users()
    {
        return $this->db->get('users')->result();
    }

    public function get_ots_user($id)
    {
        return $this->db->where('id', $id)->get('users')->row();
    }
}
