<?php
class Orders_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    // Get all orders (list page)
    public function get_all_orders()
    {
        $this->db->order_by('created_at', 'DESC');
        return $this->db->get('shop_orders')->result();
    }

    // Get single order by ID
    public function get_order($order_id)
    {
        return $this->db->get_where('shop_orders', ['id' => $order_id])->row();
    }

    // Get items for an order
    public function get_order_items($order_id)
    {
        return $this->db->get_where('shop_order_items', ['order_id' => $order_id])->result();
    }

    public function update_order_status($order_id, $status)
    {
        return $this->db->where('id', $order_id)
            ->update('shop_orders', [
                'order_status' => $status
            ]);
    }
}
