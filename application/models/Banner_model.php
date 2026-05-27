<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Banner_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function get_all_banners()
    {
        $this->db->select('event_slots.*, event_slots.slug AS slot_slug, events.slug AS event_slug, events.event_date, events.title');
        $this->db->from('event_slots');
        $this->db->join('events', 'event_slots.event_id = events.id');
        $this->db->order_by('event_slots.id', 'DESC');
        $query = $this->db->get();
        return $query->result();
    }
}
