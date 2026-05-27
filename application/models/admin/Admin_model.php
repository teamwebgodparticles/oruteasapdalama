<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Admin_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function authenticate_admin($email, $password)
    {
        $admin = $this->db->where('email', $email)->get('admin_users')->row();

        if (!$admin) return false;

        // ✅ Case 1: hashed password
        if (password_verify($password, $admin->password)) {
            return $admin;
        }

        // ✅ Case 2: plain password (OLD USERS)
        if ($password === $admin->password) {

            // 🔥 upgrade to hashed automatically
            $this->db->where('id', $admin->id)->update('admin_users', [
                'password' => password_hash($password, PASSWORD_DEFAULT)
            ]);

            return $admin;
        }

        return false;
    }

    public function get_admin_user($id)
    {
        $this->db->where('id', $id);
        return $this->db->get('admin_users')->row();
    }

    public function update_admin_user($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('admin_users', $data);
    }

    public function get_admin_user_by_email($email)
    {
        $this->db->where('email', $email);
        return $this->db->get('admin_users')->row();
    }
}
