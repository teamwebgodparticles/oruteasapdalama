<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Color\Color;

class Booking extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Booking_model');
        $this->load->model('Event_model');
        $this->load->model('User_model');
        $this->load->helper(['url', 'security']);
        $this->load->library('session');
        require_once FCPATH . 'vendor/autoload.php';
    }

    public function index($event_slug = null, $slot_slug = null)
    {
        if (empty($event_slug) || empty($slot_slug)) {
            show_404();
            return;
        }

        $details = $this->Booking_model->get_booking_details($event_slug, $slot_slug);
        if (empty($details)) {
            show_404();
            return;
        }

        // 🔐 Member-only window logic (first 24 hours)
        $createdAt   = strtotime($details->created_at);
        $now         = time();
        $member_only = ($now <= ($createdAt + (24 * 60 * 60)));

        $data['details']            = $details;
        $data['member_only_window'] = $member_only; // 👈 IMPORTANT
        $data['coupons']            = $this->Event_model->get_event_coupons($details->event_id);
        $data['tickets_available']  = $details->max_capacity - $details->tickets_sold_in_slot;
        $data['viewpage']           = 'event-booking';

        $this->load->view('welcome_message', array_merge($this->data, $data));
    }

    public function calculate_price()
    {
        header('Content-Type: application/json');

        $event_id = (int)$this->input->post('event_id');
        $quantity = (int)$this->input->post('quantity');
        $coupon_code = $this->input->post('coupon_code');
        $base_price = (float)$this->input->post('base_price');

        $original_total = $base_price * $quantity;
        $final_price = $original_total;
        $discount = 0;
        $message = '';

        if (!empty($coupon_code)) {
            $coupon = $this->Event_model->get_coupon_details($coupon_code, $event_id);

            if ($coupon) {
                if ($coupon->max_usage_overall !== null && $coupon->current_usage >= $coupon->max_usage_overall) {
                    $message = 'Coupon limit reached.';
                } elseif ($coupon->min_tickets !== null && $quantity < $coupon->min_tickets) {
                    $message = "Min {$coupon->min_tickets} tickets required.";
                } elseif ($coupon->max_tickets !== null && $quantity > $coupon->max_tickets) {
                    $message = "Max {$coupon->max_tickets} tickets allowed.";
                } else {
                    if ($coupon->discount_type === 'percentage') {
                        $discount = ($original_total * $coupon->discount_value) / 100;
                    } else {
                        $discount = $coupon->discount_value * $quantity;
                    }
                    $final_price = $original_total - $discount;
                    $message = $coupon->coupon_code;
                }
            } else {
                $message = 'Invalid coupon code.';
            }
        }

        echo json_encode([
            'original_total' => $original_total,
            'final_price'    => $final_price,
            'discount'       => $discount,
            'message'        => $message,
            'new_csrf_hash'  => $this->security->get_csrf_hash()
        ]);
    }

    public function send_otp()
    {
        header('Content-Type: application/json');

        $email = trim($this->input->post('email'));
        $member = $this->User_model->get_user_by_email_member($email);

        if (!$member) {
            echo json_encode([
                'success' => false,
                'message' => 'Membership not registered',
                'new_csrf_hash' => $this->security->get_csrf_hash()
            ]);
            return;
        }

        $otp = rand(100000, 999999);

        $this->session->set_userdata([
            'ots_otp' => $otp,
            'ots_email' => $email,
            'ots_otp_time' => time()
        ]);

        $this->_send_otp_email($email, $otp);

        echo json_encode([
            'success' => true,
            'message' => 'OTP sent successfully',
            'new_csrf_hash' => $this->security->get_csrf_hash()
        ]);
    }


    public function verify_otp_and_reserve()
    {
        header('Content-Type: application/json');

        $otp      = $this->input->post('otp');
        $event_id = (int)$this->input->post('event_id');
        $slot_id  = (int)$this->input->post('slot_id');
        if (
            !$this->session->userdata('ots_otp') ||
            $otp != $this->session->userdata('ots_otp')
        ) {
            echo json_encode([
                'success'        => false,
                'message'        => 'Invalid OTP',
                'next_step'      => null,
                'redirect'       => null,
                'new_csrf_hash'  => $this->security->get_csrf_hash()
            ]);
            return;
        }
        if ((time() - $this->session->userdata('ots_otp_time')) > 300) {
            echo json_encode([
                'success'        => false,
                'message'        => 'OTP expired',
                'next_step'      => null,
                'redirect'       => null,
                'new_csrf_hash'  => $this->security->get_csrf_hash()
            ]);
            return;
        }
        echo json_encode([
            'success'        => true,
            'message'        => 'OTP verified',
            'next_step'      => 'collect_preference',
            'redirect'       => null,
            'new_csrf_hash'  => $this->security->get_csrf_hash()
        ]);
    }

    public function confirm_ots_booking()
    {
        header('Content-Type: application/json');

        $event_id   = (int)$this->input->post('event_id');
        $slot_id    = (int)$this->input->post('slot_id');
        $preference = trim($this->input->post('preference'));

        if ($preference === '') {
            echo json_encode([
                'success' => false,
                'message' => 'Preference is required',
                'new_csrf_hash' => $this->security->get_csrf_hash()
            ]);
            return;
        }

        $user = $this->User_model->get_user_by_email_member(
            $this->session->userdata('ots_email')
        );

        if (!$user || empty($user->phone)) {
            echo json_encode([
                'success' => false,
                'message' => 'Phone number missing. Please contact support.'
            ]);
            return;
        }

        if ($this->Booking_model->has_member_booked_event($user->id, $event_id)) {
            echo json_encode([
                'success' => false,
                'message' => 'You have already booked this event.',
                'new_csrf_hash' => $this->security->get_csrf_hash()
            ]);
            return;
        }

        $booking_id = $this->_create_ots_booking(
            $user,
            $event_id,
            $slot_id,
            $preference
        );

        if (!$booking_id) {
            echo json_encode([
                'success' => false,
                'message' => 'Unable to reserve seat'
            ]);
            return;
        }

        $this->_send_confirmation_email($booking_id);
        $this->session->set_flashdata('booking_id', $booking_id);

        echo json_encode([
            'success'  => true,
            'message' => 'Booking confirmed',
            'redirect' => site_url('checkout/success')
        ]);
    }

    private function _create_ots_booking($user, $event_id, $slot_id, $preference)
    {
        $this->db->trans_start();
        if (empty($user->phone)) {
            log_message('error', 'OTS booking blocked: phone missing for user ' . $user->email);
            return false;
        }

        $booking_id = $this->Booking_model->create_booking([
            'event_id'        => $event_id,
            'slot_id'         => $slot_id,
            'user_id'         => $user->id,
            'num_tickets'     => 1,
            'original_price'  => 0,
            'discount_amount' => 0,
            'final_price'     => 0,
            'payment_status'  => 'completed',
            'booking_type'    => 'OTS Member',
            'booking_date'    => date('Y-m-d H:i:s')
        ]);

        $this->Booking_model->save_participants($booking_id, [[
            'name'           => $user->name,
            'email'          => $user->email,
            'number'         => $user->phone,
            'instagram'      => null,
            'photo_consent'  => 'no',
            'video_consent'  => 'no',
            'preference'     => $preference
        ]]);

        $this->Booking_model->fulfill_order($booking_id, $slot_id, 1, null);
        $this->_generate_qr_code($booking_id);
        $this->db->trans_complete();
        return $this->db->trans_status() ? $booking_id : false;
    }



    private function _send_otp_email($email, $otp)
    {
        $this->load->library('gmail_lib');
        $this->gmail_lib->send_email(
            $email,
            'Your OTP - OTS Event Booking',
            "<h3>Your OTP is: {$otp}</h3><p>Valid for 5 minutes</p>"
        );
    }
    private function _send_confirmation_email($booking_id)
    {
        $booking_data = $this->Booking_model->get_booking_for_success($booking_id);
        if (!$booking_data) {
            log_message('error', 'Booking data missing for email. Booking ID: ' . $booking_id);
            return;
        }
        if (empty($booking_data->participants) || !is_array($booking_data->participants)) {
            log_message('error', 'Participants missing for booking ID: ' . $booking_id);
            return;
        }

        $view_data = [
            'booking'      => $booking_data,
            'participants' => $booking_data->participants,
            'event' => (object) [
                'title'      => $booking_data->event_title,
                'event_date' => $booking_data->event_date,
                'venue'      => $booking_data->venue
            ],
            'slot' => (object) [
                'slot_name'  => $booking_data->slot_name,
                'start_time' => $booking_data->start_time,
                'end_time'   => $booking_data->end_time
            ]
        ];
        $html_body = $this->load->view('emails/ticket_email', $view_data, true);
        $qr_path = null;
        if (!empty($booking_data->qr_code_filename)) {
            $path = FCPATH . 'assets/qrcodes/' . $booking_data->qr_code_filename;
            if (is_file($path)) {
                $qr_path = $path;
            }
        }
        $recipient = $booking_data->participants[0]->email ?? null;
        if (!$recipient) {
            log_message('error', 'Recipient email missing for booking ID: ' . $booking_id);
            return;
        }

        $this->load->library('gmail_lib');
        $this->gmail_lib->send_email(
            $recipient,
            'Your Ticket: ' . $booking_data->event_title,
            $html_body,
            $qr_path
        );
    }

    private function _generate_qr_code($booking_id)
    {
        $file = 'booking_qr_' . $booking_id . '.png';
        $path = FCPATH . 'assets/qrcodes/' . $file;
        $writer = new PngWriter();
        $qr = QrCode::create(site_url('admin/attendance/' . $booking_id))
            ->setSize(300)
            ->setMargin(10)
            ->setForegroundColor(new Color(0, 0, 0))
            ->setBackgroundColor(new Color(255, 255, 255));

        $writer->write($qr)->saveToFile($path);
        $this->db->where('id', $booking_id)->update('bookings', ['qr_code_filename' => $file]);
    }
}
