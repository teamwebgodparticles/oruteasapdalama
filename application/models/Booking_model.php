<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Booking_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function get_booking_details($event_slug, $slot_slug)
    {
        $this->db->select(
            'events.id as event_id, events.title, events.price, events.event_date, events.venue, events.slug as event_slug, events.created_at,' .
                'events.about_the_event, events.why_you_should_come, events.evening_in_a_nutshell, ' .
                'events.speaker_or_listener_info, events.terms_and_guidelines, ' .
                'events.status, ' .
                'event_slots.id as slot_id, event_slots.slot_name, event_slots.start_time, event_slots.end_time, ' .
                'event_slots.max_capacity, event_slots.tickets_sold_in_slot, event_slots.slug as slot_slug, ' .
                'event_slots.event_img'
        );
        $this->db->from('events');
        $this->db->join('event_slots', 'event_slots.event_id = events.id');
        $this->db->where('events.slug', $event_slug);
        $this->db->where('event_slots.slug', $slot_slug);

        $query = $this->db->get();
        return $query->row();
    }

    public function create_booking($data)
    {
        $this->db->insert('bookings', $data);
        return $this->db->insert_id();
    }

    public function save_participants($booking_id, $participants)
    {
        $data_batch = [];
        foreach ($participants as $person) {
            $data_batch[] = [
                'booking_id' => $booking_id,
                'name' => $person['name'],
                'email' => $person['email'],
                'phone' => $person['number'],
                'preference' => $person['preference'],
                'instagram' => $person['instagram'] ?? null,
                'photo_consent' => $person['photo_consent'] ?? 'no',
                'video_consent' => $person['video_consent'] ?? 'no'
            ];
        }

        if (empty($data_batch)) {
            return false;
        }

        return $this->db->insert_batch('participants', $data_batch);
    }

    public function get_booking_by_order_id($order_id)
    {
        $this->db->where('razorpay_order_id', $order_id);
        return $this->db->get('bookings')->row();
    }

    public function update_booking_status($order_id, $payment_id, $status = 'completed')
    {
        $this->db->where('razorpay_order_id', $order_id);
        $this->db->update('bookings', [
            'payment_status' => $status,
            'razorpay_payment_id' => $payment_id
        ]);
        return $this->db->affected_rows() > 0;
    }

    public function fulfill_order($booking_id, $slot_id, $num_tickets, $coupon_code)
    {
        $this->db->trans_start();
        if ($slot_id) {
            $this->db->set('tickets_sold_in_slot', 'tickets_sold_in_slot + ' . (int)$num_tickets, FALSE);
            $this->db->where('id', $slot_id);
            $this->db->update('event_slots');
        }
        if ($coupon_code) {
            $this->db->set('current_usage', 'current_usage + 1', FALSE);
            $this->db->where('coupon_code', $coupon_code);
            $this->db->update('event_coupons');
        }
        $this->db->trans_complete();
        return $this->db->trans_status();
    }

    public function get_booking_for_success($booking_id)
    {
        $this->db->select(
            'b.*, e.title as event_title, e.event_date, e.venue, ' .
                'es.slot_name, es.start_time, es.end_time, ' .
                'es.event_img'
        );
        $this->db->from('bookings b');
        $this->db->join('events e', 'e.id = b.event_id');
        $this->db->join('event_slots es', 'es.id = b.slot_id', 'left');
        $this->db->where('b.id', $booking_id);
        $booking = $this->db->get()->row();
        if ($booking) {
            $this->db->where('booking_id', $booking_id);
            $booking->participants = $this->db->get('participants')->result();
        }
        return $booking;
    }

    public function create_temp_booking($data)
    {
        $this->db->insert('temp_bookings', $data);
        return $this->db->insert_id();
    }

    public function get_temp_booking_by_order_id($order_id)
    {
        $this->db->where('razorpay_order_id', $order_id);
        return $this->db->get('temp_bookings')->row();
    }

    public function delete_temp_booking($temp_booking_id)
    {
        $this->db->where('id', $temp_booking_id);
        $this->db->delete('temp_bookings');
    }

    public function get_user_bookings($user_id)
    {
        $this->db->select('b.*, e.title as event_title, e.event_date, e.venue, es.slot_name, es.start_time, es.end_time, es.event_img');
        $this->db->from('bookings b');
        $this->db->join('events e', 'e.id = b.event_id');
        $this->db->join('event_slots es', 'es.id = b.slot_id', 'left');
        $this->db->where('b.user_id', $user_id);
        $this->db->where('b.payment_status', 'completed');
        $this->db->order_by('b.booking_date', 'DESC');

        $query = $this->db->get();
        return $query->result();
    }

    public function has_member_booked_event($user_id, $event_id)
    {
        return $this->db
            ->where('user_id', $user_id)
            ->where('event_id', $event_id)
            ->where('payment_status', 'completed')
            ->where('booking_type', 'OTS Member')
            ->limit(1)
            ->get('bookings')
            ->num_rows() > 0;
    }
}
