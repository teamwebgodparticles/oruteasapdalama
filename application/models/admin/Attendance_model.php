<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Attendance_model extends CI_Model
{

    public function get_participants_with_status($booking_id)
    {
        return $this->db
            ->select('participants.id AS participant_id, participants.name, participants.email, participants.phone,
                      attendance.is_present, attendance.marked_at')
            ->from('participants')
            ->join('attendance', 'attendance.participant_id = participants.id AND attendance.booking_id = ' . $booking_id, 'left')
            ->where('participants.booking_id', $booking_id)
            ->get()
            ->result();
    }

    public function is_participant_marked($participant_id)
    {
        return $this->db
            ->where('participant_id', $participant_id)
            ->where('is_present', 1)
            ->get('attendance')
            ->row();
    }

    public function mark_present($booking_id, $participant_id, $admin_id)
    {
        $data = [
            'booking_id' => $booking_id,
            'participant_id' => $participant_id,
            'is_present' => 1,
            'marked_at' => date('Y-m-d H:i:s'),
            'marked_by' => $admin_id
        ];

        return $this->db->insert('attendance', $data);
    }

    public function get_attendance_records($event_id = null)
    {
        $this->db->select('
        b.id as booking_id,
        IFNULL(a.is_present, 0) as is_present,

        p.id as participant_id,
        p.name,
        p.phone as phone_no,
        p.email,
        p.instagram,
        p.preference as participant_preference,

        es.slot_name,
        b.event_id
    ');

        $this->db->from('participants p');

        $this->db->join('bookings b', 'b.id = p.booking_id', 'left');
        $this->db->join('event_slots es', 'es.id = b.slot_id', 'left');

        // ✅ LEFT JOIN attendance
        $this->db->join(
            'attendance a',
            'a.participant_id = p.id AND a.booking_id = p.booking_id',
            'left'
        );

        if (!empty($event_id)) {
            $this->db->where('b.event_id', $event_id);
        }

        $this->db->order_by('p.id', 'DESC');

        return $this->db->get()->result();
    }

    public function get_all_events()
    {
        return $this->db->order_by('id', 'DESC')->get('events')->result();
    }

    public function mark_attendance($booking_id, $participant_id, $admin_id)
    {
        $existing = $this->db->where('participant_id', $participant_id)
            ->where('booking_id', $booking_id)
            ->get('attendance')
            ->row();

        if ($existing) {
            // 🔁 Toggle
            $new_status = ($existing->is_present == 1) ? 0 : 1;

            return $this->db->where('id', $existing->id)
                ->update('attendance', [
                    'is_present' => $new_status,
                    'marked_at' => date('Y-m-d H:i:s'),
                    'marked_by' => $admin_id
                ]);
        } else {
            // 🆕 First time insert
            return $this->db->insert('attendance', [
                'booking_id' => $booking_id,
                'participant_id' => $participant_id,
                'is_present' => 1,
                'marked_at' => date('Y-m-d H:i:s'),
                'marked_by' => $admin_id
            ]);
        }
    }

    public function get_attendance_records_filtered($filters = [])
    {
        $this->db->select('
        p.*, 
        a.is_present,
        b.event_id
    ');

        // ✅ BASE TABLE = participants
        $this->db->from('participants p');

        // Join booking
        $this->db->join('bookings b', 'b.id = p.booking_id');

        // 🔥 LEFT JOIN attendance (KEY FIX)
        $this->db->join('attendance a', 'a.participant_id = p.id AND a.booking_id = p.booking_id', 'left');

        // Event filter
        if (!empty($filters['event_id'])) {
            $this->db->where('b.event_id', $filters['event_id']);
        }

        // 🔥 Attendance filter
        if (!empty($filters['attendance'])) {

            if ($filters['attendance'] == 'present') {
                $this->db->where('a.is_present', 1);
            } elseif ($filters['attendance'] == 'absent') {

                // ✅ include 0 + NULL (not marked)
                $this->db->group_start();
                $this->db->where('a.is_present', 0);
                $this->db->or_where('a.is_present IS NULL', null, false);
                $this->db->group_end();
            }
        }

        return $this->db->get()->result();
    }
}
