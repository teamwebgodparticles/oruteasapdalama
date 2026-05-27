<?php
defined('BASEPATH') or exit('No direct script access allowed');
require_once FCPATH . 'vendor/autoload.php';
use Dompdf\Dompdf;
use Dompdf\Options;

class Report extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('admin/Report_model');
        $this->load->helper(array('url', 'form', 'download'));
        $this->load->library('form_validation');
    }

    public function index()
    {
        $this->report();
    }

    public function report()
    {
        $data = array_merge($this->common_data);
        $data['title'] = 'Attendance Report';
        $filters = [
            'event_id' => $this->input->get('event_id', TRUE),
            'slot_id'  => $this->input->get('slot_id', TRUE)
        ];
        $filter_data = $this->Report_model->get_filter_data();
        $data['events'] = $filter_data['events'];
        $data['slots_for_event'] = [];
        $data['slot_count'] = 0;
        if (!empty($filters['event_id'])) {
            $data['slots_for_event'] = $this->Report_model->get_slots_for_event($filters['event_id']);
            $data['slot_count'] = count($data['slots_for_event']);
        }
        $data['filters'] = $filters;
        $data['report_data'] = $this->Report_model->get_filtered_report($filters);

        $this->load->view('admin/header', $data);
        $this->load->view('admin/sidemenu', $data);
        $this->load->view('admin/report', $data);
        $this->load->view('admin/footer');
    }
    public function get_slots_by_event($event_id = 0)
    {
        if (!$this->input->is_ajax_request()) exit('No direct script access allowed');

        $event_id = (int)$event_id;
        $slots = $this->Report_model->get_slots_for_event($event_id);

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($slots));
    }

    public function ajax_report()
    {
        if (!$this->input->is_ajax_request()) exit('No direct script access allowed');

        $filters = [
            'event_id' => $this->input->get('event_id', TRUE),
            'slot_id'  => $this->input->get('slot_id', TRUE)
        ];

        $report_data = $this->Report_model->get_filtered_report($filters);

        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode([
                'report_data'   => $report_data,
                'found_records' => !empty($report_data)
            ]));
    }

    public function export_csv()
    {
        $filters = [
            'event_id' => $this->input->get('event_id', TRUE),
            'slot_id'  => $this->input->get('slot_id', TRUE)
        ];
        $cols_visible = $this->input->get('cols', TRUE) ?? [];
        $column_map = $this->_get_column_map();
        $csv_headers = [];
        $active_cols = [];
        $use_all = empty($cols_visible);
        foreach ($column_map as $key => $col) {
            if ($use_all || (isset($cols_visible[$key]) && $cols_visible[$key] == '1')) {
                $csv_headers[] = $col['header'];
                $active_cols[$key] = $col['prop'];
            }
        }
        $report_data = $this->Report_model->get_filtered_report($filters);
        $filename = 'attendance_report_' . date('Y-m-d_His') . '.csv';
        header('Content-Description: File Transfer');
        header('Content-Type: application/csv');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        $output = fopen('php://output', 'w');
        fputcsv($output, $csv_headers);
        foreach ($report_data as $row) {
            $csv_row = [];
            $eventName = $row->event_title ?? 'EVENT';
            $prefix = strtoupper(substr($eventName, 0, 3));
            $display_id = '#OTS' . $prefix . $row->booking_id;
            foreach ($active_cols as $key => $prop) {
                $value = '';
                if ($key == 'booking_id') {
                    $value = $display_id;
                } else if ($key == 'attendance') {
                    $value = (isset($row->is_present) && $row->is_present == 1) ? 'Present' : 'Absent';
                } else if ($key == 'photography') {
                    $value = ($row->photo_consent === 'yes') ? 'Yes' : 'No';
                } else if ($key == 'videography') {
                    $value = ($row->video_consent === 'yes') ? 'Yes' : 'No';
                } else if ($key == 'payment_status') {
                    $value = ucfirst($row->{$prop} ?? 'N/A');
                } else {
                    $value = $row->{$prop} ?? '';
                }

                $csv_row[] = $value;
            }
            fputcsv($output, $csv_row);
        }

        fclose($output);
        exit;
    }

    public function export_pdf()
    {
        $filters = [
            'event_id' => $this->input->get('event_id', TRUE),
            'slot_id'  => $this->input->get('slot_id', TRUE)
        ];
        $cols_visible = $this->input->get('cols', TRUE) ?? [];
        $column_map = $this->_get_column_map();
        $pdf_headers = [];
        $active_cols = [];

        $use_all = empty($cols_visible);

        foreach ($column_map as $key => $col) {
            if ($use_all || (isset($cols_visible[$key]) && $cols_visible[$key] == '1')) {
                $pdf_headers[] = $col['header'];
                $active_cols[$key] = $col['prop'];
            }
        }

        $report_data = $this->Report_model->get_filtered_report($filters);
        $event_title_display = "All Events";
        $slot_name_display = "All Slots";

        if (!empty($filters['event_id'])) {
            $event = $this->db->get_where('events', ['id' => $filters['event_id']])->row();
            if ($event) $event_title_display = html_escape($event->title);
        }
        if (!empty($filters['slot_id'])) {
            $slot = $this->db->get_where('event_slots', ['id' => $filters['slot_id']])->row();
            if ($slot) $slot_name_display = html_escape($slot->slot_name);
        }
        $html = $this->_build_dompdf_html(
            $pdf_headers,
            $active_cols,
            $report_data,
            $event_title_display,
            $slot_name_display
        );

        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        $filename = 'attendance_report_' . date('Ymd_His') . '.pdf';
        $dompdf->stream($filename, ["Attachment" => true]);
    }

    private function _get_column_map()
    {
        return [
            'booking_id'       => ['header' => 'Booking ID', 'prop' => 'booking_id'],
            'participant_name' => ['header' => 'Name', 'prop' => 'participant_name'],
            'phone'            => ['header' => 'Phone', 'prop' => 'participant_number'],
            'email'            => ['header' => 'Email', 'prop' => 'participant_email'],
            'instagram'        => ['header' => 'IG', 'prop' => 'participant_instagram'],
            'preference'       => ['header' => 'Pref', 'prop' => 'participant_preference'],
            'photography'      => ['header' => 'Photo', 'prop' => 'photo_consent'],
            'videography'      => ['header' => 'Video', 'prop' => 'video_consent'],
            'slot'             => ['header' => 'Slot', 'prop' => 'slot_name'],
            'attendance'       => ['header' => 'Status', 'prop' => 'is_present'],
            'tickets'          => ['header' => 'Tkts', 'prop' => 'num_tickets'],
            'amount'           => ['header' => 'Amt', 'prop' => 'total_price'],
            'payment_id'       => ['header' => 'Pay ID', 'prop' => 'razorpay_payment_id'],
            'payment_status'   => ['header' => 'Pay Status', 'prop' => 'payment_status'],
        ];
    }

    private function _build_dompdf_html($headers, $cols, $data, $event_title, $slot_name)
    {
        $logo_path = FCPATH . 'assets/images/logo-dark.png';
        $logo_html = '';
        if (file_exists($logo_path)) {
            $logo_data = base64_encode(file_get_contents($logo_path));
            $logo_html = '<img src="data:image/png;base64,' . $logo_data . '" alt="Logo">';
        }

        $html = '<!DOCTYPE html><html><head><title>Report</title><meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>';
        $html .= '<style>
                @page { margin: 100px 30px; }
                body { font-family: sans-serif; font-size: 9px; }
                .header { position: fixed; top: -80px; left: 0; right: 0; height: 70px; text-align: center; }
                .header img { height: 40px; }
                h1 { margin: 5px 0; font-size: 16px; }
                h3 { margin: 2px 0; font-size: 12px; font-weight: normal; color: #555; }
                table { width: 100%; border-collapse: collapse; margin-top: 10px; table-layout: auto; }
                th, td { border: 1px solid #ccc; padding: 4px; text-align: left; vertical-align: top; word-wrap: break-word; }
                th { background-color: #f2f2f2; font-weight: bold; }
                .text-center { text-align: center; }
                .badge { padding: 2px 4px; border-radius: 3px; color: white; font-size: 8px; }
                .bg-success { background-color: green; }
                .bg-danger { background-color: red; }
            </style></head><body>';

        $html .= '<div class="header">' . $logo_html . '<h1>Attendance Report</h1><h3>Event: ' . $event_title . ' | Slot: ' . $slot_name . '</h3></div>';

        $html .= '<table><thead><tr><th width="3%">#</th>';
        foreach ($headers as $header) {
            $html .= '<th>' . html_escape($header) . '</th>';
        }
        $html .= '</tr></thead><tbody>';

        if (empty($data)) {
            $colspan = count($headers) + 1;
            $html .= '<tr><td colspan="' . $colspan . '" class="text-center">No records found.</td></tr>';
        } else {
            foreach ($data as $index => $row) {
                $html .= '<tr><td>' . ($index + 1) . '</td>';

                $eventName = $row->event_title ?? 'EVENT';
                $prefix = strtoupper(substr($eventName, 0, 3));
                $display_id = '#OTS' . $prefix . $row->booking_id;

                foreach ($cols as $key => $prop) {
                    $val = '';
                    if ($key == 'booking_id') $val = $display_id;
                    else if ($key == 'attendance') {
                        $val = (isset($row->is_present) && $row->is_present == 1) ? '<span class="badge bg-success">Present</span>' : '<span class="badge bg-danger">Absent</span>';
                    } else if ($key == 'photography') $val = ($row->photo_consent === 'yes') ? 'Yes' : 'No';
                    else if ($key == 'videography') $val = ($row->video_consent === 'yes') ? 'Yes' : 'No';
                    else if ($key == 'payment_status') $val = ucfirst($row->{$prop} ?? '');
                    else $val = html_escape($row->{$prop} ?? '');

                    $html .= '<td>' . $val . '</td>';
                }
                $html .= '</tr>';
            }
        }
        $html .= '</tbody></table></body></html>';
        return $html;
    }
}
