<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Shop_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function create_order($data)
    {
        $this->db->insert('shop_orders', $data);
        return $this->db->insert_id();
    }

    public function add_order_items($order_id, $cart_contents)
    {
        $data = [];
        foreach ($cart_contents as $item) {
            $data[] = [
                'order_id' => $order_id,
                'product_id' => $item['id'],
                'product_name' => $item['name'],
                'quantity' => $item['qty'],
                'price' => $item['price'],
                'subtotal' => $item['subtotal']
            ];
        }
        return $this->db->insert_batch('shop_order_items', $data);
    }

    public function update_payment_status($razorpay_order_id, $payment_id, $status)
    {
        $this->db->where('razorpay_order_id', $razorpay_order_id);
        $this->db->update('shop_orders', [
            'payment_status' => $status,
            'razorpay_payment_id' => $payment_id
        ]);
        return $this->db->affected_rows() > 0;
    }

    public function get_order_by_id($id)
    {
        $this->db->where('id', $id);
        $query = $this->db->get('shop_orders');
        return $query->row();
    }

    public function get_order_items($order_id)
    {
        $this->db->where('order_id', $order_id);
        $query = $this->db->get('shop_order_items');
        return $query->result();
    }
}
