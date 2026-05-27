<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Content_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function get_content_items($type, $search = null)
    {
        $this->db->where('type', $type);
        $this->db->order_by('published_date', 'DESC');

        if ($search !== null && !empty($search)) {
            $this->db->like('title', $search);
        }

        $query = $this->db->get('news_and_articles');
        return $query->result();
    }

    public function count_content_items($type, $search = null)
    {
        $this->db->where('type', $type);
        if ($search !== null && !empty($search)) {
            $this->db->like('title', $search);
        }
        return $this->db->count_all_results('news_and_articles');
    }

    public function get_all_active_videos()
    {
        $this->db->where('status', '1');
        $this->db->order_by('created_at', 'DESC');
        $query = $this->db->get('video');
        return $query->result();
    }

    public function get_limited_active_videos($limit, $offset = 0)
    {
        $this->db->where('status', '1');
        $this->db->order_by('created_at', 'DESC');
        $this->db->limit($limit, $offset);
        $query = $this->db->get('video');
        return $query->result();
    }

    public function get_gallery_images($limit = 15, $status = 1)
    {
        if ($status !== null) {
            $this->db->where('status', $status);
        }
        $this->db->order_by('RAND()');
        $this->db->limit($limit);
        $query = $this->db->get('event_galleries');
        return $query->result();
    }

    public function get_unique_event_titles()
    {
        $this->db->select('event_title');
        $this->db->distinct();
        $this->db->where('status', 1);
        $this->db->order_by('event_title', 'ASC');
        $query = $this->db->get('event_galleries');
        return $query->result_array();
    }

    public function get_all_gallery_images()
    {
        $this->db->where('status', 1);
        $this->db->order_by('event_title', 'ASC');
        $this->db->order_by('id', 'ASC');
        $query = $this->db->get('event_galleries');
        return $query->result();
    }
}
