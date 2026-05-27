<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Color\Color;

class Direct_booking extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->helper(['url', 'security', 'string']);
        $this->load->library('session');

        $this->load->model('admin/Direct_booking_model');
        $this->load->model('Booking_model');
        $this->load->model('Event_model');
        $this->load->model('User_model');

        require_once FCPATH . 'vendor/autoload.php';
    }

    public function index()
    {
        $data = array_merge($this->common_data);
        $data['title']   = "Direct Booking";
        $data['events'] = $this->Direct_booking_model->get_all_events();

        $this->load->view('admin/header', $data);
        $this->load->view('admin/sidemenu', $data);
        $this->load->view('admin/direct_booking/index', $data);
        $this->load->view('admin/footer');
    }

    public function get_event_details()
    {
        $event_id = $this->input->post('event_id');

        $event   = $this->Event_model->get_event_by_id($event_id);
        $slots   = $this->Direct_booking_model->get_slots($event_id);
        $coupons = $this->Direct_booking_model->get_coupons($event_id);

        if (!$event) {
            echo json_encode(['status' => 0]);
            return;
        }

        echo json_encode([
            'status' => 1,
            'price' => $event->price,
            'slots' => $slots,
            'coupons' => $coupons
        ]);
    }

    public function create()
    {
        $eid   = (int)$this->input->post('event_id');
        $sid   = (int)$this->input->post('slot_id');
        $qty   = (int)$this->input->post('ticket_quantity');
        $ptype = $this->input->post('payment_type');
        $code  = $this->input->post('applied_coupon_code');

        if (!$eid || !$sid || $qty < 1) {
            $this->session->set_flashdata('error', 'Invalid booking.');
            redirect('admin/direct-booking');
        }

        $slot = $this->Direct_booking_model->get_slot_details($eid, $sid);
        $remain = $slot->max_capacity - $slot->tickets_sold_in_slot;
        if ($remain < $qty) {
            $this->session->set_flashdata('error', 'Not enough seats available.');
            redirect('admin/direct-booking');
        }
        $event = $this->Event_model->get_event_by_id($eid);
        $orig = $qty * $event->price;
        $disc = 0;

        if ($code) {
            if ($code === 'COMPLIMENTARY') {
                $disc = $orig;
            } else {
                $c = $this->Event_model->get_coupon_details($code, $eid);
                if ($c) {
                    if ($c->discount_type == 'percentage') {
                        $disc = ($orig * $c->discount_value) / 100;
                    } else {
                        $disc = $c->discount_value * $qty;
                    }
                }
            }
        }
        if ($code) {
            $c = $this->Event_model->get_coupon_details($code, $eid);
            if ($c) {
                if ($c->discount_type == 'percentage')
                    $disc = ($orig * $c->discount_value) / 100;
                else
                    $disc = $c->discount_value * $qty;
            }
        }
        $final = $orig - $disc;

        if ($final < 0) {
            $final = 0;
        }
        $parts = [];
        for ($i = 1; $i <= $qty; $i++) {
            $n = $this->input->post("p_name_$i");
            if (!$n) continue;
            $parts[] = [
                'name' => $n,
                'email' => $this->input->post("p_email_$i"),
                'number' => $this->input->post("p_phone_$i"),
                'preference' => $this->input->post("p_pref_$i"),
                'instagram' => $this->input->post("p_instagram_$i"),
                'photo_ok' => $this->input->post("p_photo_$i") ? 1 : 0,
                'video_ok' => $this->input->post("p_video_$i") ? 1 : 0,
            ];
        }
        $first = $parts[0];
        $user = $this->User_model->get_user_by_email($first['email']);
        $pwd  = null;
        if ($user) {
            $uid = $user->id;
        } else {
            $pwd = random_string('alnum', 8);
            $uid = $this->User_model->create_user([
                'name' => $first['name'],
                'email' => $first['email'],
                'phone' => $first['number'],
                'password' => password_hash($pwd, PASSWORD_DEFAULT),
                'created_at' => date('Y-m-d H:i:s')
            ]);
        }
        $this->db->trans_start();
        $bid = $this->Booking_model->create_booking([
            'event_id' => $eid,
            'slot_id' => $sid,
            'user_id' => $uid,
            'num_tickets' => $qty,
            'original_price' => $orig,
            'discount_amount' => $disc,
            'final_price' => $final,
            'applied_coupon_code' => $code,
            'payment_status' => 'completed',
            'payment_type' => $ptype,
            'booking_date' => date('Y-m-d H:i:s')
        ]);
        $this->Booking_model->save_participants($bid, $parts);
        $this->Booking_model->fulfill_order($bid, $sid, $qty, $code);
        $qr_file = "booking_qr_$bid.png";
        $writer = new PngWriter();
        $qr = QrCode::create(site_url("admin/attendance/$bid"))
            ->setSize(300)
            ->setMargin(10)
            ->setForegroundColor(new Color(0, 0, 0))
            ->setBackgroundColor(new Color(255, 255, 255));
        $writer->write($qr)->saveToFile(FCPATH . "assets/qrcodes/$qr_file");
        $this->db->where('id', $bid)->update('bookings', ['qr_code_filename' => $qr_file]);
        $this->db->trans_complete();
        $this->_send_confirmation_email($bid, $pwd);
        $this->session->set_flashdata('success', 'Booking completed and email sent!');
        redirect('admin/direct-booking');
    }

    private function _send_confirmation_email($booking_id, $new_password = null)
    {
        $data = $this->Booking_model->get_booking_for_success($booking_id);
        $view = [
            'booking' => $data,
            'event' => (object)[
                'title' => $data->event_title,
                'event_date' => $data->event_date,
                'venue' => $data->venue
            ],
            'slot' => (object)[
                'start_time' => $data->start_time,
                'end_time' => $data->end_time,
                'slot_name' => $data->slot_name
            ],
            'participants' => $data->participants,
            'new_user_password' => $new_password
        ];
        $html = $this->load->view('emails/ticket_email', $view, true);
        $qr = FCPATH . 'assets/qrcodes/' . $data->qr_code_filename;
        $this->load->library('gmail_lib');
        $this->gmail_lib->send_email(
            $data->participants[0]->email,
            'Your Ticket - ' . $data->event_title,
            $html,
            $qr
        );
    }

    public function resend_ticket($booking_id)
    {
        $booking_id = (int)$booking_id;
        if (!$booking_id) {
            echo json_encode(['status' => 0, 'message' => 'Invalid booking']);
            return;
        }
        $booking = $this->Booking_model->get_booking_for_success($booking_id);
        if (!$booking) {
            echo json_encode(['status' => 0, 'message' => 'Booking not found']);
            return;
        }
        $this->_send_confirmation_email($booking_id);
        echo json_encode([
            'status' => 1,
            'message' => 'Ticket email sent successfully'
        ]);
    }
}
