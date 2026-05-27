<?php
defined('BASEPATH') or exit('No direct script access allowed');

require_once FCPATH . 'vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

class Orders extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('admin/Orders_model');
    }

    // LIST PAGE
    public function index()
    {
        $data = array_merge($this->common_data, []);
        $data['orders'] = $this->Orders_model->get_all_orders();
        $data['page_title'] = 'Manage Orders';

        $this->load->view('admin/header', $data);
        $this->load->view('admin/sidemenu', $data);
        $this->load->view('admin/orders/index', $data);
        $this->load->view('admin/footer');
    }

    // VIEW ORDER PAGE
    public function view($order_id)
    {
        $order = $this->Orders_model->get_order($order_id);

        if (!$order) {
            show_404();
        }

        $data = array_merge($this->common_data, []);
        $data['order'] = $order;
        $data['items'] = $this->Orders_model->get_order_items($order_id);
        $data['page_title'] = 'View Order';

        $this->load->view('admin/header', $data);
        $this->load->view('admin/sidemenu', $data);
        $this->load->view('admin/orders/view', $data);
        $this->load->view('admin/footer');
    }

    public function update_status()
    {
        $order_id = $this->input->post('order_id');
        $order_status = $this->input->post('order_status');

        if (!$order_id || !$order_status) {
            echo json_encode(["status" => "error"]);
            return;
        }

        $updated = $this->Orders_model->update_order_status($order_id, $order_status);

        if ($updated) {
            echo json_encode(["status" => "success"]);
        } else {
            echo json_encode(["status" => "error"]);
        }
    }

    public function download_invoice($order_id)
    {
        $this->load->model('admin/Orders_model');

        // BASE64 Logo
        $logo_path = FCPATH . 'assets/images/logo-white.png';
        if (file_exists($logo_path)) {
            $logo_data = base64_encode(file_get_contents($logo_path));
            $logo_base64 = 'data:image/png;base64,' . $logo_data;
        } else {
            $logo_base64 = '';
        }

        $order = $this->Orders_model->get_order($order_id);
        $items = $this->Orders_model->get_order_items($order_id);

        if (!$order) {
            show_error("Invalid Order ID");
        }

        // Load DOMPDF
        require_once FCPATH . 'vendor/autoload.php';

        // Use IMPORTED classes (correct)
        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);

        $dompdf = new Dompdf($options);

        // Load View
        $html = $this->load->view('admin/orders/invoice_pdf', [
            'order' => $order,
            'items' => $items,
            'logo_base64' => $logo_base64
        ], true);

        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $dompdf->stream("Invoice-Order-{$order_id}.pdf", ["Attachment" => 1]);
    }
}
