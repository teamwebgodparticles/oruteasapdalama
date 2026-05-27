<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Booking_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function get_booking_summary($start_date = null, $end_date = null, $slot_id = null, $event_id = null)
    {
        $this->db->select_sum('final_price', 'total_revenue');
        $this->db->select('COUNT(id) as confirmed_bookings');
        $this->db->select_sum('num_tickets', 'total_tickets_sold');

        $this->db->where('payment_status', 'completed');

        if ($start_date) $this->db->where('DATE(booking_date) >=', $start_date);
        if ($end_date)   $this->db->where('DATE(booking_date) <=', $end_date);

        if (!empty($slot_id)) {
            $this->db->where('slot_id', $slot_id);
        } elseif (!empty($event_id)) {
            $this->db->where('event_id', $event_id);
        }

        return $this->db->get('bookings')->row_array();
    }

    public function get_slot_ticket_counts($slot_id = null, $start_date = null, $end_date = null, $event_id = null)
    {
        $this->db->select('b.slot_id, SUM(b.num_tickets) as total_tickets');
        $this->db->from('bookings b');
        $this->db->where('b.payment_status', 'completed');

        if ($start_date) $this->db->where('DATE(b.booking_date) >=', $start_date);
        if ($end_date)   $this->db->where('DATE(b.booking_date) <=', $end_date);

        if (!empty($slot_id)) {
            $this->db->where('b.slot_id', $slot_id);
        } elseif (!empty($event_id)) {
            $this->db->where('b.event_id', $event_id);
        }

        $this->db->group_by('b.slot_id');
        $query = $this->db->get();
        $counts = [];
        if ($query->result()) {
            foreach ($query->result() as $row) {
                $counts[$row->slot_id] = $row->total_tickets;
            }
        }
        return $counts;
    }

    public function get_all_bookings_for_admin($start_date = null, $end_date = null, $slot_id = null, $event_id = null)
    {
        $this->db->select('
            b.*, 
            e.title as event_title, 
            es.slot_name,
            GROUP_CONCAT(p.name SEPARATOR ",") as participant_names,
            GROUP_CONCAT(p.email SEPARATOR ",") as participant_emails,
            GROUP_CONCAT(p.phone SEPARATOR ",") as participant_numbers
        ');
        $this->db->from('bookings b');
        $this->db->join('events e', 'e.id = b.event_id', 'left');
        $this->db->join('event_slots es', 'es.id = b.slot_id', 'left');
        $this->db->join('participants p', 'p.booking_id = b.id', 'left');

        $this->db->where('b.payment_status', 'completed');

        if ($start_date) $this->db->where('DATE(b.booking_date) >=', $start_date);
        if ($end_date)   $this->db->where('DATE(b.booking_date) <=', $end_date);
        if (!empty($slot_id)) {
            $this->db->where('b.slot_id', $slot_id);
        } elseif (!empty($event_id)) {
            $this->db->where('b.event_id', $event_id);
        }

        $this->db->group_by('b.id');
        $this->db->order_by('b.booking_date', 'DESC');

        return $this->db->get()->result();
    }

    public function get_all_slots()
    {
        $this->db->select('es.*, e.title as event_title');
        $this->db->from('event_slots es');
        $this->db->join('events e', 'e.id = es.event_id');
        $this->db->order_by('es.id', 'DESC');
        return $this->db->get()->result();
    }

    public function get_all_event_titles_for_filter()
    {
        $this->db->select('id, title');
        $this->db->order_by('title', 'ASC');
        return $this->db->get('events')->result();
    }

    public function get_all_bookings_archive($start_date = null, $end_date = null, $event_id = null)
    {
        $this->db->select('
            b.*, e.title as event_title, es.slot_name,
            GROUP_CONCAT(p.name SEPARATOR ",") as participant_names,
            GROUP_CONCAT(p.email SEPARATOR ",") as participant_emails,
            GROUP_CONCAT(p.phone SEPARATOR ",") as participant_numbers
        ');
        $this->db->from('bookings b');
        $this->db->join('events e', 'e.id = b.event_id', 'left');
        $this->db->join('event_slots es', 'es.id = b.slot_id', 'left');
        $this->db->join('participants p', 'p.booking_id = b.id', 'left');

        if ($start_date) $this->db->where('DATE(b.booking_date) >=', $start_date);
        if ($end_date)   $this->db->where('DATE(b.booking_date) <=', $end_date);
        if ($event_id)   $this->db->where('b.event_id', $event_id);

        $this->db->group_by('b.id');
        $this->db->order_by('b.booking_date', 'DESC');
        return $this->db->get()->result();
    }

    public function get_booking_summary_archive($start_date = null, $end_date = null, $event_id = null)
    {
        $this->db->select_sum('final_price', 'total_revenue');
        $this->db->select('COUNT(id) as confirmed_bookings');
        $this->db->select_sum('num_tickets', 'total_tickets_sold');
        $this->db->where('payment_status', 'completed');

        if ($start_date) $this->db->where('DATE(booking_date) >=', $start_date);
        if ($end_date)   $this->db->where('DATE(booking_date) <=', $end_date);
        if ($event_id)   $this->db->where('event_id', $event_id);

        return $this->db->get('bookings')->row_array();
    }

    public function get_bookings_for_pdf($start_date, $end_date, $slot_id, $event_id)
    {
        $this->db->select('
            b.id as booking_id, b.booking_date, b.razorpay_payment_id, b.payment_status, b.num_tickets, b.final_price,
            e.title as event_title, es.slot_name,
            GROUP_CONCAT(p.name SEPARATOR ",") as participant_names,
            GROUP_CONCAT(p.email SEPARATOR ",") as participant_emails,
            GROUP_CONCAT(p.phone SEPARATOR ",") as participant_numbers
        ');

        $this->db->from('bookings b');
        $this->db->join('events e', 'e.id = b.event_id', 'left');
        $this->db->join('event_slots es', 'es.id = b.slot_id', 'left');
        $this->db->join('participants p', 'p.booking_id = b.id', 'left');

        $this->db->where('b.payment_status', 'completed');

        if ($start_date) $this->db->where('DATE(b.booking_date) >=', $start_date);
        if ($end_date)   $this->db->where('DATE(b.booking_date) <=', $end_date);
        if ($slot_id)    $this->db->where('b.slot_id', $slot_id);
        if ($event_id)   $this->db->where('b.event_id', $event_id);

        $this->db->group_by('b.id');
        $this->db->order_by('b.booking_date', 'DESC');

        return $this->db->get()->result();
    }

    public function get_booking_details_for_email($booking_id)
    {
        $this->db->select('
            b.id as booking_id, b.booking_date, b.num_tickets, b.final_price, b.qr_code_filename,
            e.title as event_title, e.event_date, e.venue,
            es.slot_name, es.start_time, es.end_time,
            p.name as participant_name, p.email as participant_email
        ');
        $this->db->from('bookings b');
        $this->db->join('events e', 'e.id = b.event_id');
        $this->db->join('event_slots es', 'es.id = b.slot_id');
        $this->db->join('participants p', 'p.booking_id = b.id');

        $this->db->where('b.id', $booking_id);
        $this->db->limit(1); // Get primary contact
        return $this->db->get()->result();
    }

    public function get_event_slot_details($slot_id)
    {
        $this->db->select('es.slot_name, e.title as event_title');
        $this->db->from('event_slots es');
        $this->db->join('events e', 'e.id = es.event_id');
        $this->db->where('es.id', $slot_id);
        return $this->db->get()->row();
    }

    public function get_event_title_by_id($event_id)
    {
        $this->db->select('title');
        $this->db->where('id', $event_id);
        $result = $this->db->get('events')->row();
        return $result ? $result->title : null;
    }

    public function get_open_events_for_filter()
    {
        $this->db->select('id, title');
        $this->db->from('events');
        $this->db->order_by('id', 'DESC');
        return $this->db->get()->result();
    }

    public function get_slots_by_event($event_id)
    {
        $this->db->select('id, slot_name, start_time, end_time');
        $this->db->from('event_slots');
        $this->db->where('event_id', $event_id);
        $this->db->order_by('start_time', 'ASC');
        return $this->db->get()->result();
    }

    public function get_booking_for_success($booking_id)
    {
        return $this->db
            ->select('
            bookings.*,
            events.title AS event_title,
            events.event_date,
            events.venue,
            slots.slot_name,
            slots.start_time,
            slots.end_time
        ')
            ->from('bookings')
            ->join('events', 'events.id = bookings.event_id')
            ->join('event_slots AS slots', 'slots.id = bookings.slot_id')
            ->where('bookings.id', $booking_id)
            ->get()
            ->row();
    }
}
