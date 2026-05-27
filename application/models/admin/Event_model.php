<?php
class Event_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function get_all_events()
    {
        $this->db->order_by('event_date', 'DESC');
        return $this->db->get('events')->result();
    }

    public function get_event($id)
    {
        return $this->db->get_where('events', ['id' => $id])->row();
    }

    public function add_event($data)
    {
        $data['slug'] = url_title($data['title'], '-', TRUE);
        $data['created_at'] = date('Y-m-d H:i:s');
        log_message('error', "DEBUG EVENT DATA: " . print_r($data, true));
        $this->db->insert('events', $data);
        if ($this->db->error()['code'] != 0) {
            log_message('error', "EVENT INSERT ERROR: " . print_r($this->db->error(), true));
            return false;
        }
        return $this->db->insert_id();
    }

    public function update_event($id, $data)
    {
        if (!empty($data['title'])) {
            $data['slug'] = url_title($data['title'], '-', TRUE);
        }
        return $this->db->update('events', $data, ['id' => $id]);
    }

    public function get_slots_by_event($event_id)
    {
        return $this->db->get_where('event_slots', ['event_id' => $event_id])->result();
    }

    public function add_slot($data)
    {
        $data['slug'] = url_title($data['slot_name'], '-', true);
        $data['created_at'] = date('Y-m-d H:i:s');

        return $this->db->insert('event_slots', $data);
    }

    public function update_slot($id, $data)
    {
        $data['slug'] = url_title($data['slot_name'], '-', true);
        return $this->db->update('event_slots', $data, ['id' => $id]);
    }


    public function delete_slot($id)
    {
        $booked = $this->db->where('slot_id', $id)->count_all_results('bookings');
        if ($booked > 0) return false;

        return $this->db->delete('event_slots', ['id' => $id]);
    }

    public function get_coupons_by_event($event_id)
    {
        return $this->db->get_where('event_coupons', ['event_id' => $event_id])->result();
    }

    public function save_coupons($event_id)
    {
        $existing = $this->get_coupons_by_event($event_id);
        $existing_ids = array_column($existing, 'id');
        $posted_ids = array_filter($this->input->post('coupon_id') ?? []);
        $delete_ids = array_diff($existing_ids, $posted_ids);
        foreach ($delete_ids as $cid) {
            $this->db->delete('event_coupons', ['id' => $cid]);
        }
        $codes = $this->input->post('coupon_code') ?? [];
        foreach ($codes as $k => $code) {
            $data = [
                'event_id'          => $event_id,
                'coupon_code'       => strtoupper($code),
                'discount_type'     => $this->input->post('discount_type')[$k],
                'discount_value'    => $this->input->post('discount_value')[$k],
                'min_tickets'       => $this->input->post('min_tickets')[$k],
                'max_tickets'       => $this->input->post('max_tickets')[$k],   // NEW
                'max_usage_overall' => $this->input->post('max_usage_overall')[$k] ?: null, // NEW (optional)
                'description_line1' => $this->input->post('description_line1')[$k],
                'status'            => $this->input->post('coupon_status')[$k],
            ];
            $cid = $this->input->post('coupon_id')[$k];
            if ($cid) {
                $this->db->update('event_coupons', $data, ['id' => $cid]);
            } else {
                $data['created_at'] = date('Y-m-d H:i:s');
                $this->db->insert('event_coupons', $data);
            }
        }
    }

    public function get_all_coupons_with_event()
    {
        $this->db->select('ec.*, e.title as event_title');
        $this->db->from('event_coupons ec');
        $this->db->join('events e', 'ec.event_id = e.id', 'left');
        $this->db->order_by('ec.created_at', 'DESC');
        return $this->db->get()->result();
    }
}
