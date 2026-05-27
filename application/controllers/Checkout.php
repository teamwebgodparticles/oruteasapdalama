<?php
defined('BASEPATH') or exit('No direct script access allowed');

use Endroid\QrCode\Color\Color;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;

class Checkout extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->helper('url');
        $this->load->helper('security');
        $this->load->library('session');
        $this->load->model('Booking_model');
        $this->load->model('Event_model');
        $this->load->model('User_model');
        $this->load->helper('name_block');
        $this->load->library('razorpay_lib');
        require_once FCPATH . 'vendor/autoload.php';
    }

    public function index()
    {
        $event_slug      = $this->input->post('event_slug');
        $slot_slug       = $this->input->post('slot_slug');
        $ticket_quantity = (int) $this->input->post('ticket_quantity');
        $redirect_url    = site_url('booking/' . $event_slug . '/' . $slot_slug);
        if (empty($event_slug) || empty($slot_slug) || $ticket_quantity <= 0) {
            redirect(base_url());
        }
        $details = $this->Booking_model->get_booking_details($event_slug, $slot_slug);
        if (! $details) {
            $this->session->set_flashdata('error_message', 'This event could not be found.');
            redirect($redirect_url);
            return;
        }
        if ($details->status == 'closed') {
            $this->session->set_flashdata('error_message', 'This event is no longer available for booking.');
            redirect($redirect_url);
            return;
        }
        if ($details->event_date < date('Y-m-d')) {
            $this->session->set_flashdata('error_message', 'This event has already finished.');
            redirect($redirect_url);
            return;
        }
        $remaining_tickets = $details->max_capacity - $details->tickets_sold_in_slot;
        if ($remaining_tickets <= 0) {
            $this->session->set_flashdata('error_message', 'Sorry, this event is now sold out.');
            redirect($redirect_url);
            return;
        }
        if ($ticket_quantity > $remaining_tickets) {
            $this->session->set_flashdata('error_message', "Sorry, only {$remaining_tickets} ticket(s) are available.");
            redirect($redirect_url);
            return;
        }
        $data['event_id']        = $details->event_id;
        $data['slot_id']         = $details->slot_id;
        $data['event_title']     = $details->title;
        $data['ticket_quantity'] = $ticket_quantity;
        $data['original_price']  = $this->input->post('original_price');
        $data['final_price']     = $this->input->post('final_price');
        $data['applied_coupon']  = $this->input->post('applied_coupon');
        $data['viewpage']        = 'checkout';
        $this->load->view('welcome_message', array_merge($this->data, $data));
    }

    public function create_order()
    {
        header('Content-Type: application/json');
        $event_id     = (int) $this->input->post('event_id');
        $slot_id      = (int) $this->input->post('selected_slot_id');
        $quantity     = (int) $this->input->post('ticket_quantity');
        $coupon_code  = $this->input->post('applied_coupon_code');
        $participants = $this->input->post('participants');

        if (! empty($participants) && is_array($participants)) {
            foreach ($participants as $participant) {
                $email = trim($participant['email']);
                $name  = trim($participant['name']);
                $user  = $this->db
                    ->where('LOWER(email)', strtolower($email))
                    ->get('users')
                    ->row();
                if ($user) {
                    if ($user->status === 'inactive') {
                        echo json_encode([
                            'success'  => false,
                            'redirect' => site_url('error-page'),
                        ]);
                        return;
                    }
                    if (! empty($user->contains)) {

                        $blocked_words = explode(',', strtolower($user->contains));

                        foreach ($blocked_words as $word) {
                            $word = trim($word);

                            if (! empty($word) && strpos(strtolower($name), $word) !== false) {
                                echo json_encode([
                                    'success'  => false,
                                    'redirect' => site_url('error-page'),
                                ]);
                                return;
                            }
                        }
                    }
                }
            }
        }
        $event = $this->Event_model->get_event_by_id($event_id);
        if (! $event) {
            echo json_encode(['success' => false, 'message' => 'Event not found.']);
            return;
        }

        $base_price      = $event->price;
        $original_total  = $base_price * $quantity;
        $final_price     = $original_total;
        $discount_amount = 0;
        if (! empty($coupon_code)) {
            $coupon = $this->Event_model->get_coupon_details($coupon_code, $event_id);
            if ($coupon && $coupon->status == 1 && $quantity >= $coupon->min_tickets && (empty($coupon->max_tickets) || $quantity <= $coupon->max_tickets)) {
                if ($coupon->discount_type == 'percentage') {
                    $discount_amount = ($original_total * $coupon->discount_value) / 100;
                } else {
                    $discount_amount = $coupon->discount_value * $quantity;
                }
                $final_price = $original_total - $discount_amount;
            } else {
                $coupon_code = null;
            }
        }

        $amount_in_paise   = round($final_price * 100);
        $temp_booking_data = [
            'event_id'            => $event_id,
            'slot_id'             => $slot_id,
            'num_tickets'         => $quantity,
            'original_price'      => $original_total,
            'discount_amount'     => $discount_amount,
            'final_price'         => $final_price,
            'applied_coupon_code' => $coupon_code,
            'participants_data'   => json_encode($participants),
            'payment_status'      => 'pending',
            'created_at'          => date('Y-m-d H:i:s'),
        ];
        $temp_booking_id = $this->Booking_model->create_temp_booking($temp_booking_data);
        if (! $temp_booking_id) {
            echo json_encode(['success' => false, 'message' => 'Could not initialize checkout.']);
            return;
        }
        $receipt = 'temp_rcpt_' . $temp_booking_id;
        $notes   = [
            'temp_booking_id' => $temp_booking_id,
            'event_id'        => $event_id,
        ];
        $razorpayOrder = $this->razorpay_lib->create_order($amount_in_paise, 'INR', $receipt, $notes);
        if ($razorpayOrder === false) {
            echo json_encode(['success' => false, 'message' => 'Error creating Razorpay order.']);
            return;
        }
        $order_id = $razorpayOrder['id'];
        $this->db->where('id', $temp_booking_id)->update('temp_bookings', ['razorpay_order_id' => $order_id]);
        $response = [
            'success'  => true,
            'order_id' => $order_id,
            'amount'   => $amount_in_paise,
            'key'      => $this->razorpay_lib->key_id,
        ];

        $response['new_csrf_hash'] = $this->security->get_csrf_hash();
        echo json_encode($response);
    }

    private function _fulfill_booking($order_id, $payment_id)
    {
        $existing_booking = $this->Booking_model->get_booking_by_order_id($order_id);
        if ($existing_booking) {
            return $existing_booking->id;
        }
        $temp_booking = $this->Booking_model->get_temp_booking_by_order_id($order_id);
        if (! $temp_booking) {
            return false;
        }

        $participants     = json_decode($temp_booking->participants_data, true);
        $first_person     = $participants[0];
        $user_id          = null;
        $new_password_raw = null;

        $existing_user = $this->User_model->get_user_by_email($first_person['email']);

        if ($existing_user) {
            $user_id = $existing_user->id;
            if (empty($existing_user->phone)) {
                $this->User_model->update_user($user_id, ['phone' => $first_person['number']]);
            }
        } else {
            $this->load->helper('string');
            $new_password_raw = random_string('alnum', 8);
            $user_data        = [
                'name'       => $first_person['name'],
                'email'      => $first_person['email'],
                'phone'      => $first_person['number'],
                'password'   => password_hash($new_password_raw, PASSWORD_DEFAULT), // Secure Hash
                'created_at' => date('Y-m-d H:i:s'),
            ];

            $user_id = $this->User_model->create_user($user_data);
        }
        $this->db->trans_start();
        $booking_id = $this->Booking_model->create_booking([
            'event_id'            => $temp_booking->event_id,
            'slot_id'             => $temp_booking->slot_id,
            'user_id'             => $user_id,
            'num_tickets'         => $temp_booking->num_tickets,
            'original_price'      => $temp_booking->original_price,
            'discount_amount'     => $temp_booking->discount_amount,
            'final_price'         => $temp_booking->final_price,
            'applied_coupon_code' => $temp_booking->applied_coupon_code,
            'razorpay_order_id'   => $order_id,
            'razorpay_payment_id' => $payment_id,
            'payment_status'      => 'completed',
            'booking_date'        => date('Y-m-d H:i:s'),
        ]);

        $this->Booking_model->save_participants($booking_id, $participants);

        $this->Booking_model->fulfill_order(
            $booking_id,
            $temp_booking->slot_id,
            $temp_booking->num_tickets,
            $temp_booking->applied_coupon_code
        );
        $qr_code_filename = 'booking_qr_' . $booking_id . '.png';
        $qr_code_path     = FCPATH . 'assets/qrcodes/' . $qr_code_filename;
        try {
            $writer = new PngWriter();
            $qrCode = QrCode::create(site_url('admin/attendance/' . $booking_id))
                ->setSize(300)
                ->setMargin(10)
                ->setForegroundColor(new Color(0, 0, 0))
                ->setBackgroundColor(new Color(255, 255, 255));

            $result = $writer->write($qrCode);
            $result->saveToFile($qr_code_path);

            $this->db->where('id', $booking_id)->update('bookings', ['qr_code_filename' => $qr_code_filename]);
        } catch (Exception $e) {
            log_message('error', 'QR Error: ' . $e->getMessage());
        }
        $this->Booking_model->delete_temp_booking($temp_booking->id);

        $this->db->trans_complete();

        if ($this->db->trans_status() === false) {
            return false;
        }
        $this->_send_confirmation_email($booking_id, $new_password_raw);
        return $booking_id;
    }

    public function process_payment()
    {
        $payment_id = $this->input->post('razorpay_payment_id');
        $order_id   = $this->input->post('razorpay_order_id');
        $signature  = $this->input->post('razorpay_signature');

        $is_valid = $this->razorpay_lib->verify_payment_signature_client_side($order_id, $payment_id, $signature);

        if ($is_valid) {
            $booking_id = $this->_fulfill_booking($order_id, $payment_id);
            if ($booking_id) {
                $this->session->set_flashdata('booking_id', $booking_id);
                redirect(site_url('checkout/success'));
            } else {
                $this->session->set_flashdata('error_message', 'Booking already processed or not found.');
                redirect(site_url('checkout/failure'));
            }
        } else {
            $this->session->set_flashdata('error_message', 'Payment signature verification failed.');
            redirect(site_url('checkout/failure'));
        }
    }

    public function webhook_handler()
    {
        $raw_payload       = file_get_contents('php://input');
        $webhook_signature = $_SERVER['HTTP_X_RAZORPAY_SIGNATURE'] ?? '';

        if (! $this->razorpay_lib->verify_webhook_signature($raw_payload, $webhook_signature)) {
            http_response_code(400);
            return;
        }

        $data = json_decode($raw_payload, true);

        if (isset($data['event']) && $data['event'] === 'payment.captured') {
            $payment    = $data['payload']['payment']['entity'];
            $order_id   = $payment['order_id'];
            $payment_id = $payment['id'];

            // 🔐 SAFETY NET: create booking if browser failed
            $this->_fulfill_booking($order_id, $payment_id);
        }

        http_response_code(200);
        echo "OK";
    }

    public function success()
    {
        $booking_id = $this->session->flashdata('booking_id');
        if (empty($booking_id)) {
            redirect(base_url());
        }
        $data['booking_details'] = $this->Booking_model->get_booking_for_success($booking_id);
        if (empty($data['booking_details'])) {
            redirect(base_url());
        }
        $data['viewpage'] = 'booking-success';
        $this->load->view('welcome_message', array_merge($this->data, $data));
    }

    public function failure()
    {
        $data['error_message'] = $this->session->flashdata('error_message') ?? 'Your payment could not be verified. Please contact support if you were charged.';
        $data['viewpage']      = 'payment_failure_view';
        $this->load->view('welcome_message', array_merge($this->data, $data));
    }

    private function _send_confirmation_email($booking_id, $new_password = null)
    {
        $booking_data = $this->Booking_model->get_booking_for_success($booking_id);
        if (! $booking_data) {
            return;
        }

        $view_data = [
            'booking'           => $booking_data,
            'event'             => (object) [
                'title'      => $booking_data->event_title,
                'event_date' => $booking_data->event_date,
                'venue'      => $booking_data->venue,
            ],
            'slot'              => (object) [
                'start_time' => $booking_data->start_time,
                'end_time'   => $booking_data->end_time,
                'slot_name'  => $booking_data->slot_name,
            ],
            'participants'      => $booking_data->participants,
            'new_user_password' => $new_password,
        ];
        $html_body = $this->load->view('emails/ticket_email', $view_data, true);
        $qr_path   = FCPATH . 'assets/qrcodes/' . $booking_data->qr_code_filename;
        $this->load->library('gmail_lib');
        $recipient = $booking_data->participants[0]->email;
        $subject   = 'Your Ticket: ' . $booking_data->event_title;
        $success   = $this->gmail_lib->send_email($recipient, $subject, $html_body, $qr_path);
        if ($success) {
            log_message('info', "Gmail API: Ticket sent to $recipient");
        } else {
            log_message('error', "Gmail API: Failed to send to $recipient");
        }
    }
}
