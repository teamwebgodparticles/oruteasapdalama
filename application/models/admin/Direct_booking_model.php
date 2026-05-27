<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Direct_booking_model extends CI_Model
{
    // Upcoming events that have slots
    public function get_all_events()
    {
        $today = date('Y-m-d');

        return $this->db
            ->select('e.*')
            ->from('events e')
            ->join('event_slots s', 's.event_id = e.id', 'INNER')
            ->where('e.event_date >=', $today)
            ->group_by('e.id')
            ->order_by('e.event_date', 'ASC')
            ->get()->result();
    }

    public function get_slots($event_id)
    {
        return $this->db
            ->where('event_id', $event_id)
            ->where('status', 1)
            ->get('event_slots')->result();
    }

    public function get_coupons($event_id)
    {
        return $this->db
            ->where('event_id', $event_id)
            ->where('status', 1)
            ->group_start()
            ->where('max_usage_overall IS NULL')
            ->or_where('current_usage < max_usage_overall')
            ->group_end()
            ->get('event_coupons')
            ->result();
    }

    public function get_slot_details($event_id, $slot_id)
    {
        return $this->db
            ->select('e.event_date, s.max_capacity, s.tickets_sold_in_slot')
            ->from('event_slots s')
            ->join('events e', 'e.id=s.event_id')
            ->where('e.id', $event_id)
            ->where('s.id', $slot_id)
            ->get()->row();
    }
}
