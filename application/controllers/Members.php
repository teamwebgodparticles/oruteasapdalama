<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Razorpay\Api\Api;

class Members extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library(['session', 'razorpay_lib']);
        $this->load->helper(['url', 'security']);
        $this->load->model('User_model');
        $this->load->database();
    }

    public function members()
    {
        $data['pagetitle'] = 'Members Registration';
        $data['viewpage']  = 'members/registration';
        $this->load->view('welcome_message', array_merge($this->data, $data));
    }

    public function create_order()
    {
        header('Content-Type: application/json');
        $name  = trim($this->input->post('name', true));
        $email = trim($this->input->post('email', true));
        $phone = trim($this->input->post('phone', true));
        $insta = trim($this->input->post('instagram_id', true));
        if ($name === '' || $email === '' || $phone === '') {
            echo json_encode([
                'success' => false,
                'message' => 'Name, Email and Phone are required'
            ]);
            return;
        }
        $phone = preg_replace('/^\+91/', '', $phone);
        if (!preg_match('/^[6-9]\d{9}$/', $phone)) {
            echo json_encode([
                'success' => false,
                'message' => 'Invalid phone number'
            ]);
            return;
        }
        $emailUser = $this->User_model->get_user_by_email($email);
        $phoneUser = $this->User_model->get_user_by_phone($phone);
        if (
            ($emailUser && ($emailUser->user_type === 'member' || !empty($emailUser->member_id))) &&
            ($phoneUser && ($phoneUser->user_type === 'member' || !empty($phoneUser->member_id)))
        ) {
            echo json_encode([
                'success' => false,
                'message' => 'Email and phone number are already registered'
            ]);
            return;
        }
        if ($emailUser && ($emailUser->user_type === 'member' || !empty($emailUser->member_id))) {
            echo json_encode([
                'success' => false,
                'message' => 'Email is already registered'
            ]);
            return;
        }
        if ($phoneUser && ($phoneUser->user_type === 'member' || !empty($phoneUser->member_id))) {
            echo json_encode([
                'success' => false,
                'message' => 'Phone number is already registered'
            ]);
            return;
        }
        $this->db->insert('temp_members', [
            'name'           => $name,
            'email'          => $email,
            'phone'          => $phone,
            'instagram_id'   => $insta ?: null,
            'payment_status' => 'pending'
        ]);
        $temp_id = $this->db->insert_id();
        $amount_paise = 5000 * 100;
        $order = $this->razorpay_lib->create_order(
            $amount_paise,
            'INR',
            'member_' . $temp_id,
            ['temp_member_id' => $temp_id]
        );
        if (!$order) {
            echo json_encode([
                'success' => false,
                'message' => 'Order creation failed'
            ]);
            return;
        }
        $this->db->where('id', $temp_id)
            ->update('temp_members', [
                'razorpay_order_id' => $order['id']
            ]);
        $this->session->set_userdata('last_order_id', $order['id']);
        echo json_encode([
            'success'  => true,
            'order_id' => $order['id'],
            'amount'   => $amount_paise,
            'key'      => $this->razorpay_lib->key_id
        ]);
    }

    private function generate_member_id($user_id)
    {
        $year = date('y');
        return 'OTSM' . $year . $user_id;
    }

    public function process_payment()
    {
        $order_id = $this->input->post('razorpay_order_id');
        if (!$order_id) {
            $order_id = $this->session->userdata('last_order_id');
        }
        if (!$order_id) {
            redirect(base_url());
            return;
        }
        $temp = $this->db->get_where('temp_members', [
            'razorpay_order_id' => $order_id
        ])->row();
        if (!$temp) {
            redirect(base_url());
            return;
        }
        for ($i = 0; $i < 3; $i++) {
            $user = $this->User_model->get_user_by_email($temp->email);
            if ($user && !empty($user->member_id)) break;
            sleep(1);
        }
        if (!$user || empty($user->member_id)) {
            redirect(base_url());
            return;
        }
        $signature = $this->input->post('razorpay_signature');
        $this->db->where('razorpay_order_id', $order_id)
            ->update('member_payments', [
                'razorpay_signature' => $signature
            ]);

        $this->session->set_flashdata('member_id', $user->member_id);
        redirect('members/success');
    }

    public function razorpay_webhook()
    {
        $payload   = file_get_contents('php://input');
        $signature = $_SERVER['HTTP_X_RAZORPAY_SIGNATURE'] ?? '';
        $razorpay = $this->config->item('razorpay');
        $secret   = $razorpay['razorpay_webhook_secret'] ?? '';
        $expected = hash_hmac('sha256', $payload, $secret);
        if (!hash_equals($expected, $signature)) {
            http_response_code(403);
            exit;
        }
        $data = json_decode($payload, true);
        if ($data['event'] !== 'payment.captured') {
            echo json_encode(['status' => 'ignored']);
            return;
        }
        $payment  = $data['payload']['payment']['entity'];
        $order_id = $payment['order_id'];
        $exists = $this->db->where('razorpay_payment_id', $payment['id'])
            ->get('member_payments')->row();

        if ($exists) {
            echo json_encode(['status' => 'duplicate']);
            return;
        }
        $temp = $this->db->get_where('temp_members', [
            'razorpay_order_id' => $order_id
        ])->row();
        if (!$temp) {
            echo json_encode(['status' => 'temp_missing']);
            return;
        }
        $user = $this->User_model->get_user_by_email($temp->email);
        if ($user) {
            $user_id   = $user->id;
            $member_id = $user->member_id ?: $this->generate_member_id($user_id);
        } else {
            $user_id = $this->User_model->create_user([
                'name'      => $temp->name,
                'email'     => $temp->email,
                'phone'     => $temp->phone,
                'password'  => password_hash('member@123', PASSWORD_DEFAULT),
                'status'    => 'active',
                'user_type' => 'member'
            ]);
            $member_id = $this->generate_member_id($user_id);
        }
        $this->User_model->update_user($user_id, [
            'member_id' => $member_id,
            'user_type' => 'member'
        ]);
        $amount_paise  = (int) $payment['amount'];
        $amount_rupees = $amount_paise / 100;

        $this->db->insert('member_payments', [
            'user_id'             => $user_id,
            'temp_member_id'      => $temp->id,
            'razorpay_order_id'   => $order_id,
            'razorpay_payment_id' => $payment['id'],
            'amount'              => $amount_paise,
            'amount_rupees'       => $amount_rupees,
            'currency'            => $payment['currency'],
            'status'              => 'paid',
            'payload'             => json_encode($data),
            'created_at'          => date('Y-m-d H:i:s')
        ]);

        $this->db->where('id', $temp->id)
            ->update('temp_members', ['payment_status' => 'completed']);
        $this->_send_membership_success_email(
            (object)[
                'name'  => $temp->name,
                'email' => $temp->email
            ],
            $member_id
        );

        echo json_encode(['status' => 'ok']);
    }

    public function success()
    {
        $member_id = $this->session->flashdata('member_id');

        if (!$member_id) {
            redirect(base_url());
            return;
        }

        $data['member_id'] = $member_id;
        $data['viewpage']  = 'members/member-success';

        $this->load->view('welcome_message', array_merge($this->data, $data));
    }

    private function _send_membership_success_email($user, $member_id)
    {
        $view_data = [
            'user'      => $user,
            'member_id' => $member_id,
            'expiry_date' => date('m/y', strtotime('+1 year'))
        ];

        $html_body = $this->load->view(
            'emails/membership_success_email',
            $view_data,
            true
        );

        $this->load->library('gmail_lib');

        $this->gmail_lib->send_email(
            $user->email,
            'Welcome to OTS Membership 🎉',
            $html_body
        );
    }
}
