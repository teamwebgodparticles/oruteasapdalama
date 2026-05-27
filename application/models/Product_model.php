<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Product_model extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }
    public function get_all_products()
    {
        $this->db->select('p.*, pi.image_url as thumbnail_url');
        $this->db->from('products p');
        $this->db->join('product_images pi', 'pi.product_id = p.id AND pi.is_thumbnail = 1', 'left');
        $this->db->where('p.status', 'active');
        $this->db->order_by('p.id', 'ASC');
        $query = $this->db->get();
        return $query->result();
    }

    public function get_product_by_slug($slug)
    {
        $this->db->select('p.*, pi.image_url as thumbnail_url');
        $this->db->from('products p');
        $this->db->join('product_images pi', 'pi.product_id = p.id AND pi.is_thumbnail = 1', 'left');
        $this->db->where('p.slug', $slug);
        $this->db->where('p.status', 'active');
        return $this->db->get()->row();
    }

    public function get_product_images($product_id)
    {
        return $this->db
            ->where('product_id', $product_id)
            ->where('status', 'active')
            ->order_by('sort_order', 'ASC')
            ->get('product_images')
            ->result();
    }

    public function get_product_by_id($id)
    {
        $this->db->select('p.*, pi.image_url as thumbnail_url');
        $this->db->from('products p');
        $this->db->join('product_images pi', 'pi.product_id = p.id AND pi.is_thumbnail = 1', 'left');
        $this->db->where('p.id', $id);
        return $this->db->get()->row();
    }

    public function get_by_code($code)
    {
        return $this->db
            ->where('code', $code)
            ->where('status', 'active')
            ->get('coupons')
            ->row();
    }

    public function coupon_usage_count($coupon_id)
    {
        return $this->db
            ->where('coupon_id', $coupon_id)
            ->count_all_results('coupon_usage');
    }

    public function coupon_usage_by_customer($coupon_id, $customer_id)
    {
        return $this->db
            ->where('coupon_id', $coupon_id)
            ->where('customer_id', $customer_id)
            ->count_all_results('coupon_usage');
    }

    public function log_coupon_usage($coupon_id, $customer_id, $order_id)
    {
        $this->db->insert('coupon_usage', [
            'coupon_id'   => $coupon_id,
            'customer_id' => $customer_id,
            'order_id'   => $order_id
        ]);

        $this->db->set('usage_count', 'usage_count+1', false)
            ->where('id', $coupon_id)
            ->update('coupons');
    }
    public function get_applicable_coupon_for_product($product_id)
    {
        $now = date('Y-m-d H:i:s');

        $this->db->where('status', 'active');
        $this->db->group_start();
        $this->db->where('start_at IS NULL', null, false);
        $this->db->or_where('start_at <=', $now);
        $this->db->group_end();

        $this->db->group_start();
        $this->db->where('end_at IS NULL', null, false);
        $this->db->or_where('end_at >=', $now);
        $this->db->group_end();

        // match cart wide or product coupons
        $this->db->group_start();
        $this->db->where('is_product_based', 0);
        $this->db->or_group_start();
        $this->db->where('is_product_based', 1);
        $this->db->where("FIND_IN_SET($product_id, product_ids) >", 0, false);
        $this->db->where('product_scope', 'include');
        $this->db->group_end();
        $this->db->group_end();

        $this->db->limit(1);

        return $this->db->get('coupons')->row();
    }

    public function get_available_coupons_for_cart($cart_items, $user_id, $cart_total)
    {
        $now = date('Y-m-d H:i:s');

        // Base query: active + within date + cart value rules
        $this->db->from('coupons');
        $this->db->where('status', 'active');

        // Start date
        $this->db->group_start();
        $this->db->where('start_at IS NULL', null, false);
        $this->db->or_where('start_at <=', $now);
        $this->db->group_end();

        // End date
        $this->db->group_start();
        $this->db->where('end_at IS NULL', null, false);
        $this->db->or_where('end_at >=', $now);
        $this->db->group_end();

        // Cart value conditions
        $this->db->where('min_cart_value <=', $cart_total);
        $this->db->group_start();
        $this->db->where('max_cart_value IS NULL', null, false);
        $this->db->or_where('max_cart_value >=', $cart_total);
        $this->db->group_end();

        // Customer restriction (NULL or matches current user)
        $this->db->group_start();
        $this->db->where('only_for_customer_id IS NULL', null, false);
        if ($user_id) {
            $this->db->or_where('only_for_customer_id', $user_id);
        }
        $this->db->group_end();

        $query   = $this->db->get();
        $coupons = $query->result();

        if (empty($coupons)) {
            return [];
        }

        $cart_product_ids = array_column($cart_items, 'id');
        $valid = [];

        foreach ($coupons as $c) {
            // Overall usage
            if ($c->max_usage_overall !== null && $c->usage_count >= $c->max_usage_overall) {
                continue;
            }

            // Per-customer usage
            if ($c->max_usage_per_customer !== null && $user_id) {
                $used = $this->coupon_usage_by_customer($c->id, $user_id);
                if ($used >= $c->max_usage_per_customer) {
                    continue;
                }
            }

            // Product-based conditions
            if ($c->is_product_based && !empty($c->product_ids)) {
                $allowed = array_map('trim', explode(',', $c->product_ids));
                $matched = array_intersect($allowed, $cart_product_ids);

                if ($c->product_scope === 'include' && empty($matched)) {
                    continue;
                }

                if ($c->product_scope === 'exclude' && !empty($matched)) {
                    continue;
                }
            }

            $valid[] = $c;
        }

        return $valid;
    }
}
