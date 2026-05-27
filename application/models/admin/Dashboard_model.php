<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Dashboard_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function get_dashboard_stats($from_date = null, $to_date = null)
    {
        // -------------------------
        // Event revenue
        // -------------------------
        $this->db->select_sum('final_price');
        $this->db->where('payment_status', 'completed');

        if ($from_date && $to_date) {
            $this->db->where('DATE(booking_date) >=', $from_date);
            $this->db->where('DATE(booking_date) <=', $to_date);
        }

        $event_rev_query = $this->db->get('bookings');
        $event_revenue = $event_rev_query->row()->final_price ?? 0;

        // -------------------------
        // Shop revenue
        // -------------------------
        $this->db->select_sum('total_amount');
        $this->db->where('payment_status', 'completed');

        if ($from_date && $to_date) {
            $this->db->where('DATE(created_at) >=', $from_date);
            $this->db->where('DATE(created_at) <=', $to_date);
        }

        $shop_rev_query = $this->db->get('shop_orders');
        $shop_revenue = $shop_rev_query->row()->total_amount ?? 0;

        // -------------------------
        // Active Regular Users
        // -------------------------
        $this->db->where('status', 'active');
        $this->db->where('user_type', 'normal');

        if ($from_date && $to_date) {
            $this->db->where('DATE(created_at) >=', $from_date);
            $this->db->where('DATE(created_at) <=', $to_date);
        }

        $active_regular_users = $this->db->count_all_results('users');

        // -------------------------
        // Member Users
        // -------------------------
        $this->db->where('status', 'active');
        $this->db->where('user_type', 'member');

        if ($from_date && $to_date) {
            $this->db->where('DATE(created_at) >=', $from_date);
            $this->db->where('DATE(created_at) <=', $to_date);
        }

        $member_users = $this->db->count_all_results('users');

        return (object) [
            'total_revenue'         => $event_revenue + $shop_revenue,
            'event_revenue'         => $event_revenue,
            'shop_revenue'          => $shop_revenue,
            'active_regular_users'  => $active_regular_users,
            'member_users'          => $member_users
        ];
    }

    public function get_current_event_tickets_sold()
    {
        $today = date('Y-m-d');
        $this->db->select('id, title, event_date');
        $this->db->from('events');
        $this->db->where('event_date >=', $today);
        $this->db->where('status', 'open');
        $this->db->order_by('event_date', 'ASC');
        $this->db->limit(1);
        $event = $this->db->get()->row();

        if ($event) {
            $this->db->select_sum('max_capacity');
            $this->db->select_sum('tickets_sold_in_slot');
            $this->db->where('event_id', $event->id);
            $slots = $this->db->get('event_slots')->row();

            $capacity = $slots->max_capacity ?? 0;
            $sold = $slots->tickets_sold_in_slot ?? 0;
            $percentage = ($capacity > 0) ? round(($sold / $capacity) * 100, 1) : 0;

            return [
                'event_title' => $event->title,
                'total_sold'  => $sold,
                'capacity'    => $capacity,
                'percentage'  => $percentage
            ];
        }

        return [
            'event_title' => 'No Active Events',
            'total_sold'  => 0,
            'capacity'    => 0,
            'percentage'  => 0
        ];
    }

    public function get_bookings_per_event()
    {
        $this->db->select('e.title as event_title, COUNT(b.id) as booking_count');
        $this->db->from('events e');
        $this->db->join('bookings b', 'b.event_id = e.id', 'left');
        $this->db->where('b.payment_status', 'completed');
        $this->db->group_by('e.id');
        $this->db->order_by('booking_count', 'DESC');
        $this->db->limit(5);
        return $this->db->get()->result_array();
    }

    public function get_revenue_per_event()
    {
        $this->db->select('e.title as event_title, SUM(b.final_price) as total_revenue');
        $this->db->from('events e');
        $this->db->join('bookings b', 'b.event_id = e.id', 'left');
        $this->db->where('b.payment_status', 'completed');
        $this->db->group_by('e.id');
        $this->db->order_by('total_revenue', 'DESC');
        $this->db->limit(5);
        return $this->db->get()->result_array();
    }

    public function get_daily_bookings()
    {
        $this->db->select('DATE(booking_date) as booking_day, COUNT(id) as count');
        $this->db->where('payment_status', 'completed');
        $this->db->where('booking_date >=', date('Y-m-d', strtotime('-30 days')));
        $this->db->group_by('booking_day');
        $events = $this->db->get('bookings')->result_array();
        $this->db->select('DATE(created_at) as booking_day, COUNT(id) as count');
        $this->db->where('payment_status', 'completed');
        $this->db->where('created_at >=', date('Y-m-d', strtotime('-30 days')));
        $this->db->group_by('booking_day');
        $shop = $this->db->get('shop_orders')->result_array();
        return $this->_merge_daily_data($events, $shop, 'count');
    }

    public function get_daily_revenue()
    {
        $this->db->select('DATE(booking_date) as booking_day, SUM(final_price) as total_revenue');
        $this->db->where('payment_status', 'completed');
        $this->db->where('booking_date >=', date('Y-m-d', strtotime('-30 days')));
        $this->db->group_by('booking_day');
        $events = $this->db->get('bookings')->result_array();
        $this->db->select('DATE(created_at) as booking_day, SUM(total_amount) as total_revenue');
        $this->db->where('payment_status', 'completed');
        $this->db->where('created_at >=', date('Y-m-d', strtotime('-30 days')));
        $this->db->group_by('booking_day');
        $shop = $this->db->get('shop_orders')->result_array();
        return $this->_merge_daily_data($events, $shop, 'total_revenue');
    }

    private function _merge_daily_data($events, $shop, $key)
    {
        $merged = [];
        for ($i = 29; $i >= 0; $i--) {
            $date = date('Y-m-d', strtotime("-$i days"));
            $merged[$date] = 0;
        }
        foreach ($events as $row) {
            if (isset($merged[$row['booking_day']])) {
                $merged[$row['booking_day']] += $row[$key];
            }
        }
        foreach ($shop as $row) {
            if (isset($merged[$row['booking_day']])) {
                $merged[$row['booking_day']] += $row[$key];
            }
        }
        $final_data = [];
        foreach ($merged as $date => $value) {
            $final_data[] = ['booking_day' => $date, ($key == 'count' ? 'booking_count' : 'total_revenue') => $value];
        }
        return $final_data;
    }
    
    public function get_current_live_events_tickets()
{
    $today = date('Y-m-d');

    // Get all open upcoming events
    $this->db->select('id, title, event_date');
    $this->db->from('events');
    $this->db->where('event_date >=', $today);
    $this->db->where('status', 'open');
    $this->db->order_by('event_date', 'ASC');

    $events = $this->db->get()->result();

    $final_data = [];

    foreach ($events as $event) {

        // Get slot capacity + sold tickets
        $this->db->select_sum('max_capacity');
        $this->db->select_sum('tickets_sold_in_slot');
        $this->db->where('event_id', $event->id);

        $slots = $this->db->get('event_slots')->row();

        $capacity = $slots->max_capacity ?? 0;
        $sold     = $slots->tickets_sold_in_slot ?? 0;

        $percentage = ($capacity > 0)
            ? round(($sold / $capacity) * 100, 1)
            : 0;

        $final_data[] = [
            'event_title' => $event->title,
            'event_date'  => $event->event_date,
            'total_sold'  => $sold,
            'capacity'    => $capacity,
            'percentage'  => $percentage
        ];
    }

    return $final_data;
}
}
