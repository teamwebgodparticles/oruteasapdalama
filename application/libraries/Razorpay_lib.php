<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// This line loads all the composer packages
require_once FCPATH . 'vendor/autoload.php';

use Razorpay\Api\Api;
use Razorpay\Api\Errors\BadRequestError;

class Razorpay_lib {

    protected $CI;
    public $api;
    public $key_id;
    public $key_secret;
    public $display_name;
    public $display_description;
    public $display_image;
    public $theme_color;
    public $webhook_secret;

    public function __construct()
    {
        $this->CI =& get_instance();
        $this->CI->config->load('razorpay', TRUE);

        $razorpay_config = $this->CI->config->item('razorpay');

        $this->key_id = $razorpay_config['razorpay_key_id'];
        $this->key_secret = $razorpay_config['razorpay_key_secret'];
        $this->display_name = $razorpay_config['razorpay_display_name'];
        $this->display_description = $razorpay_config['razorpay_display_description'];
        $this->display_image = $razorpay_config['razorpay_display_image'];
        $this->theme_color = $razorpay_config['razorpay_theme_color'];
        $this->webhook_secret = $razorpay_config['razorpay_webhook_secret'] ?? null;

        try {
            $this->api = new Api($this->key_id, $this->key_secret);
        } catch (Exception $e) {
            log_message('error', 'Razorpay API initialization failed: ' . $e->getMessage());
            $this->api = null;
        }
    }

    public function create_order($amount, $currency = 'INR', $receipt = null, $notes = [])
    {
        if (!$this->api) {
            log_message('error', 'Razorpay API not initialized. Cannot create order.');
            return false;
        }
        try {
            $order = $this->api->order->create([
                'receipt' => $receipt,
                'amount' => $amount,
                'currency' => $currency,
                'notes' => $notes
            ]);
            return $order;
        } catch (BadRequestError $e) {
            log_message('error', 'Razorpay Order Creation Failed (Bad Request): ' . $e->getMessage());
            return false;
        } catch (Exception $e) {
            log_message('error', 'Razorpay Order Creation Failed (Generic Error): ' . $e->getMessage());
            return false;
        }
    }

    public function verify_payment_signature_client_side($razorpay_order_id, $razorpay_payment_id, $razorpay_signature)
    {
        if (!$this->api) {
            log_message('error', 'Razorpay API not initialized. Cannot verify client-side payment.');
            return false;
        }

        try {
            $attributes = array(
                'razorpay_order_id' => $razorpay_order_id,
                'razorpay_payment_id' => $razorpay_payment_id,
                'razorpay_signature' => $razorpay_signature
            );
            $this->api->utility->verifyPaymentSignature($attributes);
            log_message('info', 'RazorpayLib: Client-side payment signature verified successfully.');
            return true;
        } catch (BadRequestError $e) {
            log_message('error', 'RazorpayLib: Client-side Payment Signature Verification Failed (Bad Request Error): ' . $e->getMessage());
            return false;
        } catch (Exception $e) {
            log_message('error', 'RazorpayLib: Client-side Payment Signature Verification Failed (Generic Error): ' . $e->getMessage());
            return false;
        }
    }

    public function fetch_order($order_id)
    {
        if (!$this->api) {
            log_message('error', 'Razorpay API not initialized. Cannot fetch order.');
            return false;
        }
        try {
            $order = $this->api->order->fetch($order_id);
            return $order;
        } catch (Exception $e) {
            log_message('error', 'Razorpay Order fetch failed for ID ' . $order_id . ': ' . $e->getMessage());
            return false;
        }
    }

    public function verify_webhook_signature($raw_webhook_payload, $razorpay_signature)
    {
        if (!$this->api) {
            log_message('error', 'RazorpayLib: API not initialized for webhook verification.');
            return false;
        }

        if (empty($this->webhook_secret)) {
            log_message('error', 'RazorpayLib: Webhook secret not configured. Cannot verify webhook signature.');
            return false;
        }

        if (empty($raw_webhook_payload) || empty($razorpay_signature)) {
            log_message('error', 'RazorpayLib: Missing raw payload or signature for webhook verification.');
            return false;
        }

        try {
            $this->api->utility->verifyWebhookSignature($raw_webhook_payload, $razorpay_signature, $this->webhook_secret);
            log_message('info', 'RazorpayLib: Webhook signature verified successfully.');
            return true;
        } catch (BadRequestError $e) {
            log_message('error', 'RazorpayLib: Webhook Signature Verification Failed (Bad Request Error): ' . $e->getMessage());
            return false;
        } catch (Exception $e) {
            log_message('error', 'RazorpayLib: Webhook Signature Verification Failed (Generic Error): ' . $e->getMessage());
            return false;
        }
    }

    public function fetch_payment($payment_id)
    {
        if (!$this->api) {
            log_message('error', 'Razorpay API not initialized. Cannot fetch payment.');
            return false;
        }
        try {
            $payment = $this->api->payment->fetch($payment_id);
            return $payment;
        } catch (Exception $e) {
            log_message('error', 'Razorpay Fetch Payment Failed: ' . $e->getMessage());
            return false;
        }
    }
}