<?php
defined('BASEPATH') or exit('No direct script access allowed');

class User_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function get_user_by_email($email)
    {
        $this->db->where('email', $email);
        return $this->db->get('users')->row();
    }

    public function create_user($data)
    {
        $this->db->insert('users', $data);
        return $this->db->insert_id();
    }

    public function update_user($user_id, $data)
    {
        $this->db->where('id', $user_id);
        return $this->db->update('users', $data);
    }

    public function verify_user($email, $password)
    {
        $this->db->where('email', $email);
        $user = $this->db->get('users')->row();

        if ($user) {
            if (password_verify($password, $user->password)) {
                unset($user->password);
                return $user;
            }
        }
        return false;
    }

    public function set_otp($email, $otp)
    {
        $this->db->where('email', $email);
        $expiry = date('Y-m-d H:i:s', strtotime('+10 minutes'));
        return $this->db->update('users', ['otp' => $otp, 'otp_expiry' => $expiry]);
    }

    public function verify_otp_login($email, $otp)
    {
        $this->db->where('email', $email);
        $this->db->where('otp', $otp);
        $this->db->where('otp_expiry >=', date('Y-m-d H:i:s'));
        $user = $this->db->get('users')->row();

        if ($user) {
            $this->db->where('id', $user->id);
            $this->db->update('users', ['otp' => null, 'otp_expiry' => null]);
            return $user;
        }
        return false;
    }

    public function verify_password_login($email, $password)
    {
        $user = $this->get_user_by_email($email);
        if ($user && password_verify($password, $user->password)) {
            return $user;
        }
        return false;
    }

    public function set_reset_token($email, $token)
    {
        $this->db->where('email', $email);
        $expiry = date('Y-m-d H:i:s', strtotime('+1 hour'));
        return $this->db->update('users', ['reset_token' => $token, 'reset_expiry' => $expiry]);
    }

    public function get_user_by_reset_token($token)
    {
        $this->db->where('reset_token', $token);
        $this->db->where('reset_expiry >=', date('Y-m-d H:i:s'));
        return $this->db->get('users')->row();
    }

    public function update_password($user_id, $new_password)
    {
        $data = [
            'password' => password_hash($new_password, PASSWORD_DEFAULT),
            'reset_token' => null,
            'reset_expiry' => null
        ];
        $this->db->where('id', $user_id);
        return $this->db->update('users', $data);
    }

    public function get_user_orders($user_id)
    {
        $this->db->where('user_id', $user_id);
        $this->db->where('payment_status', 'completed');
        $this->db->order_by('created_at', 'DESC');
        return $this->db->get('shop_orders')->result();
    }

    public function get_order_items($order_id)
    {
        $this->db->where('order_id', $order_id);
        return $this->db->get('shop_order_items')->result();
    }

    public function insert($data)
    {
        return $this->db->insert('users', $data);
    }

    public function get_user_by_email_or_phone($email, $phone)
    {
        return $this->db
            ->where('email', $email)
            ->or_where('phone', $phone)
            ->get('users')
            ->result();
    }

    public function get_user_by_email_member($email)
    {
        return $this->db
            ->where('LOWER(email)', strtolower($email))
            ->where('user_type', 'member')
            ->limit(1)
            ->get('users')
            ->row();
    }

    public function get_user_by_phone($phone)
    {
        $phone = preg_replace('/\D/', '', $phone);
        $phone = substr($phone, -10);

        return $this->db
            ->where("RIGHT(phone,10) =", $phone, false)
            ->where('user_type', 'member')  
            ->limit(1)
            ->get('users')
            ->row();
    }

    public function get_user_by_id($user_id)
    {
        return $this->db
            ->where('id', $user_id)
            ->limit(1)
            ->get('users')
            ->row();
    }
}
