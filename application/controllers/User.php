<?php
defined('BASEPATH') or exit('No direct script access allowed');

class User extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->library(['session', 'gmail_lib']);
        $this->load->helper(['url', 'security', 'string']);
        $this->load->model('User_model');
        $this->load->model('Booking_model');
    }

    public function login()
    {
        if ($this->session->userdata('user_id')) {
            redirect('dashboard');
        }
        $data['pagetitle'] = 'Login';
        $data['viewpage'] = 'auth/login';
        $this->load->view('welcome_message', array_merge($this->data, $data));
    }

    public function ajax_send_otp()
    {
        $email = $this->input->post('email');
        $user = $this->User_model->get_user_by_email($email);
        if ($user) {
            $otp = random_string('numeric', 6);
            $this->User_model->set_otp($email, $otp);

            $subject = "Your Login OTP";
            $body = "<p>Your OTP is: <strong>$otp</strong></p>";
            $this->gmail_lib->send_email($email, $subject, $body);

            echo json_encode(['status' => 'success', 'message' => 'OTP sent successfully.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Email not registered.']);
        }
    }

    public function ajax_verify_otp()
    {
        $email = $this->input->post('email');
        $otp = $this->input->post('otp');
        $user = $this->User_model->verify_otp_login($email, $otp);
        if ($user) {
            $this->_set_session($user);
            echo json_encode(['status' => 'success', 'redirect' => site_url('dashboard')]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Invalid OTP.']);
        }
    }

    public function ajax_password_login()
    {
        $email = $this->input->post('email');
        $password = $this->input->post('password');
        $user = $this->User_model->verify_password_login($email, $password);
        if ($user) {
            $this->_set_session($user);
            echo json_encode(['status' => 'success', 'redirect' => site_url('dashboard')]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Invalid credentials.']);
        }
    }

    public function ajax_forgot_password()
    {
        $email = $this->input->post('email');
        $user = $this->User_model->get_user_by_email($email);
        if ($user) {
            $token = bin2hex(random_bytes(32));
            $this->User_model->set_reset_token($email, $token);
            echo json_encode(['status' => 'success', 'message' => 'Reset link sent.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Email not found.']);
        }
    }

    private function _set_session($user)
    {
        $this->session->set_userdata([
            'user_id' => $user->id,
            'user_email' => $user->email,
            'user_name' => $user->name,
            'logged_in' => TRUE
        ]);
    }

    public function dashboard()
    {
        if (!$this->session->userdata('user_id')) redirect('user/login');
        $user_id = $this->session->userdata('user_id');

        $my_bookings = $this->Booking_model->get_user_bookings($user_id);

        $detailed_bookings = [];
        if (!empty($my_bookings)) {
            foreach ($my_bookings as $b) {
                $full = $this->Booking_model->get_booking_for_success($b->id);
                if ($full) $detailed_bookings[] = $full;
                else $detailed_bookings[] = $b;
            }
        }
        $my_orders = $this->User_model->get_user_orders($user_id);
        $detailed_orders = [];
        if (!empty($my_orders)) {
            foreach ($my_orders as $o) {
                $items = [];
                if (method_exists($this->User_model, 'get_order_items')) {
                    $items = $this->User_model->get_order_items($o->id);
                }
                $o->subtotal = isset($o->subtotal) ? floatval($o->subtotal) : floatval($o->total_amount);
                $o->delivery_charge = isset($o->delivery_charge) ? floatval($o->delivery_charge) : 0.00;
                $o->items = $items;
                $detailed_orders[] = $o;
            }
        }

        $user = $this->User_model->get_user_by_id($user_id);

        $data['is_member']  = ($user && $user->user_type === 'member' && !empty($user->member_id));
        $data['member_id']  = $user->member_id ?? null;
        $data['member_name'] = $user->name ?? null;

        /* optional expiry – 1 year from created */
        $data['member_expiry'] = $user
            ? date('m/y', strtotime($user->created_at . ' +1 year'))
            : null;

        $data['my_bookings'] = $detailed_bookings;
        $data['my_orders'] = $detailed_orders;
        $data['viewpage'] = 'auth/dashboard';
        $this->load->view('welcome_message', array_merge($this->data, $data));
    }

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('user/login');
    }

    public function reset_password($token = null)
    {
        if (empty($token)) {
            show_404();
        }
        $user = $this->User_model->get_user_by_reset_token($token);
        if (!$user) {
            $data['pagetitle'] = 'Invalid Link';
            $data['viewpage'] = 'auth/reset_error';
        } else {
            $data['token'] = $token;
            $data['pagetitle'] = 'Reset Password';
            $data['viewpage'] = 'auth/reset_password';
        }
        $this->load->view('welcome_message', array_merge($this->data, $data));
    }
    public function ajax_update_password()
    {
        if (!$this->input->is_ajax_request()) exit('No direct script access');

        $token = $this->input->post('token');
        $password = $this->input->post('password');
        $confirm_password = $this->input->post('confirm_password');

        if ($password !== $confirm_password) {
            echo json_encode(['status' => 'error', 'message' => 'Passwords do not match.']);
            return;
        }
        $user = $this->User_model->get_user_by_reset_token($token);
        if ($user) {
            $this->User_model->update_password($user->id, $password);
            echo json_encode(['status' => 'success', 'message' => 'Password updated! Redirecting to login...', 'redirect' => site_url('user/login')]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Link expired or invalid.']);
        }
    }
}
