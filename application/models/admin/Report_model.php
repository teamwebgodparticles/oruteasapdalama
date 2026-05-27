<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Report_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function get_filter_data()
    {
        $data['events'] = $this->db->order_by('event_date', 'DESC')->get('events')->result();
        return $data;
    }

    public function get_slots_for_event($event_id)
    {
        if (empty($event_id)) {
            return [];
        }
        $this->db->where('event_id', $event_id);
        $this->db->order_by('start_time', 'ASC');
        $query = $this->db->get('event_slots');
        return $query->result();
    }

    public function get_filtered_report($filters = [])
    {
        $this->db->select('
            p.name AS participant_name, 
            p.email AS participant_email, 
            p.phone AS participant_number, 
            p.preference AS participant_preference, 
            p.instagram AS participant_instagram, 
            p.photo_consent, 
            p.video_consent,
            
            e.title AS event_title, 
            e.event_date, 
            
            es.slot_name, 
            
            b.id AS booking_id, 
            b.payment_status, 
            b.num_tickets, 
            b.final_price AS total_price, 
            b.razorpay_payment_id, 
            
            att.is_present, 
            att.marked_at
        ');
        $this->db->from('participants AS p');
        $this->db->join('bookings AS b', 'b.id = p.booking_id');
        $this->db->join('events AS e', 'e.id = b.event_id');
        $this->db->join('event_slots AS es', 'es.id = b.slot_id', 'left');
        $this->db->join('attendance AS att', 'att.participant_id = p.id AND att.booking_id = b.id', 'left');
        if (!empty($filters['event_id'])) {
            $this->db->where('b.event_id', $filters['event_id']);
        }
        if (!empty($filters['slot_id'])) {
            $this->db->where('b.slot_id', $filters['slot_id']);
        }
        $this->db->where('b.payment_status', 'completed');
        $this->db->order_by('p.name', 'ASC');
        $query = $this->db->get();
        return $query->result();
    }
}
