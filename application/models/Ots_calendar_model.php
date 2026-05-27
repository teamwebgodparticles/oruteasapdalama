<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Ots_calendar_model extends CI_Model
{
    public function get_ots_2026_calendar()
    {
        return $this->db
            ->where('status', 1)
            ->order_by('id', 'ASC')
            ->get('ots_2026_calendar')
            ->result();
    }

    public function get_all()
    {
        return $this->db
            ->order_by('id', 'ASC')
            ->get('ots_2026_calendar')
            ->result();
    }

    public function get_by_id($id)
    {
        return $this->db
            ->where('id', $id)
            ->get('ots_2026_calendar')
            ->row();
    }

    public function update_calendar($id, $data)
    {
        return $this->db
            ->where('id', $id)
            ->update('ots_2026_calendar', $data);
    }
}
