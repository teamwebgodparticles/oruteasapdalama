<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Event_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function get_upcoming_events_with_slots()
    {
        $today = date('Y-m-d');
        $this->db->from('events');
        $this->db->where('status', 'open');
        $this->db->where('event_date >=', $today);
        $this->db->order_by('event_date', 'ASC');
        $events = $this->db->get()->result();
        if (!empty($events)) {
            foreach ($events as $event) {
                $this->db->from('event_slots');
                $this->db->where('event_id', $event->id);
                $this->db->order_by('start_time', 'ASC');
                $event->slots = $this->db->get()->result();
            }
        }
        return $events;
    }

    public function get_event_coupons($event_id)
    {
        $this->db->from('event_coupons');

        $this->db->where('event_id', $event_id);
        $this->db->where('status', 1);

        $query = $this->db->get();
        return $query->result();
    }

    public function get_coupon_details($coupon_code, $event_id)
    {
        $this->db->from('event_coupons');
        $this->db->where('coupon_code', $coupon_code);
        $this->db->where('event_id', $event_id);
        $this->db->where('status', 1);

        $query = $this->db->get();
        return $query->row();
    }

    public function get_event_by_id($event_id)
    {
        $this->db->where('id', $event_id);
        return $this->db->get('events')->row();
    }

    public function get_all_events_for_rewind()
    {
        $this->db->from('events');
        $this->db->order_by('event_date', 'DESC');
        $events = $this->db->get()->result();

        if (!empty($events)) {
            foreach ($events as $event) {
                $this->db->from('event_slots');
                $this->db->where('event_id', $event->id);
                $this->db->order_by('start_time', 'ASC');
                $slots = $this->db->get()->result();
                $event->slots = $slots;
                $total_capacity = 0;
                $total_sold = 0;
                $active_slot = null;
                if (!empty($slots)) {
                    foreach ($slots as $slot) {
                        $total_capacity += $slot->max_capacity;
                        $total_sold += $slot->tickets_sold_in_slot;
                        if ($active_slot === null && $slot->tickets_sold_in_slot < $slot->max_capacity) {
                            $active_slot = $slot;
                        }
                    }
                    if ($active_slot === null) {
                        $active_slot = $slots[0];
                    }
                }

                $event->total_capacity = $total_capacity;
                $event->total_sold = $total_sold;
                $event->display_image = $active_slot ? $active_slot->event_img : '';
                $event->active_slot_slug = $active_slot ? $active_slot->slug : '';
            }
        }
        return $events;
    }
}
