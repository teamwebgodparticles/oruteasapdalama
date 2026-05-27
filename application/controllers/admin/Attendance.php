<?php
defined('BASEPATH') or exit('No direct script access allowed');
require_once FCPATH . 'vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

class Attendance extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();

        $this->load->helper(['url', 'security']);
        $this->load->library('session');
        $this->load->model('admin/Attendance_model');
        $this->load->model('admin/Booking_model');
    }

    // 🔹 Single booking attendance
    public function index($booking_id = null)
    {
        if (!$booking_id) {
            show_404();
        }

        $data['booking'] = $this->Booking_model->get_booking_for_success($booking_id);

        if (!$data['booking']) {
            show_error("Invalid Booking ID");
        }

        $data['participants'] = $this->Attendance_model->get_participants_with_status($booking_id);
        $data['booking_id'] = $booking_id;

        $this->load->view('admin/attendance', $data);
    }

    // 🔹 All attendance list
    public function all()
    {
        $data = array_merge($this->common_data, []);

        $event_id = $this->input->get('event_id');

        $data['attendance_records'] = $this->Attendance_model->get_attendance_records($event_id);
        $data['events'] = $this->Attendance_model->get_all_events();
        $data['selected_event_id'] = $event_id;

        $this->load->view('admin/header', $data);
        $this->load->view('admin/sidemenu', $data);
        $this->load->view('admin/attendance_list', $data);
        $this->load->view('admin/footer');
    }

    // 🔹 Toggle attendance (AJAX)
    public function mark_attendance()
    {
        $participant_id = $this->input->post('participant_id');
        $booking_id     = $this->input->post('booking_id');
        $is_present     = $this->input->post('is_present');
        $admin_id       = $this->session->userdata('admin_id');

        if (!$participant_id || !$booking_id) {
            echo json_encode(['success' => false]);
            return;
        }

        $saved = $this->Attendance_model->mark_attendance(
            $booking_id,
            $participant_id,
            $admin_id,
            $is_present
        );

        echo json_encode([
            'success' => $saved ? true : false
        ]);
    }

    // 🔥 PDF Export (FINAL)
    public function export_pdf()
    {
        $filters = [
            'event_id' => $this->input->get('event_id', TRUE),
            'slot_id'  => $this->input->get('slot_id', TRUE),
            'attendance' => $this->input->get('attendance', TRUE)
        ];

        $cols_visible = $this->input->get('cols', TRUE) ?? [];
        $column_map   = $this->_get_column_map();

        $pdf_headers = [];
        $active_cols = [];

        $use_all = empty($cols_visible);

        foreach ($column_map as $key => $col) {
            if ($use_all || (isset($cols_visible[$key]) && $cols_visible[$key] == '1')) {
                $pdf_headers[] = $col['header'];
                $active_cols[$key] = $col['prop'];
            }
        }

        $report_data = $this->Attendance_model->get_attendance_records_filtered($filters);

        // 🔹 Event & Slot Name
        $event_title_display = "All Events";
        $slot_name_display   = "All Slots";

        if (!empty($filters['event_id'])) {
            $event = $this->db->get_where('events', ['id' => $filters['event_id']])->row();
            if ($event) $event_title_display = html_escape($event->title);
        }

        if (!empty($filters['slot_id'])) {
            $slot = $this->db->get_where('event_slots', ['id' => $filters['slot_id']])->row();
            if ($slot) $slot_name_display = html_escape($slot->slot_name);
        }

        // 🔹 Build HTML
        $html = $this->_build_dompdf_html(
            $pdf_headers,
            $active_cols,
            $report_data,
            $event_title_display,
            $slot_name_display
        );

        // 🔹 Dompdf setup
        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        // 🔥 Fix blank PDF issue
        if (ob_get_length()) {
            ob_end_clean();
        }

        $filename = 'attendance_report_' . date('Ymd_His') . '.pdf';
        $dompdf->stream($filename, ["Attachment" => true]);

        exit;
    }

    // 🔹 Column mapping
    private function _get_column_map()
    {
        return [
            'booking_id' => ['header' => 'Booking ID', 'prop' => 'booking_id'],
            'name'       => ['header' => 'Name', 'prop' => 'name'],
            'phone'      => ['header' => 'Phone', 'prop' => 'phone_no'],
            'email'      => ['header' => 'Email', 'prop' => 'email'],
            'instagram'  => ['header' => 'Instagram', 'prop' => 'instagram'],
            'preference' => ['header' => 'Preference', 'prop' => 'preference'],
            'attendance' => ['header' => 'Attendance', 'prop' => 'is_present'],
        ];
    }

    private function _build_dompdf_html($headers, $cols, $data, $event_title, $slot_name)
    {
        // ✅ Logo (base64 - best for Dompdf)
        $logo_path = FCPATH . 'assets/images/logo-dark.png';
        $logo_html = '';

        if (file_exists($logo_path)) {
            $logo_data = base64_encode(file_get_contents($logo_path));
            $logo_html = '<img src="data:image/png;base64,' . $logo_data . '" alt="Logo">';
        }

        // ✅ Start HTML
        $html = '<!DOCTYPE html>
    <html>
    <head>
        <meta charset="utf-8">
        <title>Attendance Report</title>

        <style>
            @page { margin: 100px 30px; }

            body {
                font-family: sans-serif;
                font-size: 9px;
            }

            .header {
                position: fixed;
                top: -80px;
                left: 0;
                right: 0;
                height: 70px;
                text-align: center;
            }

            .header img {
                height: 40px;
            }

            h1 {
                margin: 5px 0;
                font-size: 16px;
            }

            h3 {
                margin: 2px 0;
                font-size: 12px;
                font-weight: normal;
                color: #555;
            }

            table {
                width: 100%;
                border-collapse: collapse;
                margin-top: 10px;
                table-layout: auto;
            }

            th, td {
                border: 1px solid #ccc;
                padding: 4px;
                text-align: left;
                vertical-align: top;
                word-wrap: break-word;
            }

            th {
                background-color: #f2f2f2;
                font-weight: bold;
            }

            .text-center {
                text-align: center;
            }

            .badge {
                padding: 2px 4px;
                border-radius: 3px;
                color: white;
                font-size: 8px;
            }

            .bg-success { background-color: green; }
            .bg-danger { background-color: red; }
        </style>
    </head>

    <body>

    <!-- HEADER -->
    <div class="header">
        ' . $logo_html . '
        <h1>Attendance Report</h1>
        <h3>Event: ' . $event_title . ' | Slot: ' . $slot_name . '</h3>
    </div>

    <!-- TABLE -->
    <table>
        <thead>
            <tr>
                <th width="3%">#</th>';

        // Headers
        foreach ($headers as $header) {
            $html .= '<th>' . html_escape($header) . '</th>';
        }

        $html .= '</tr></thead><tbody>';

        // No data
        if (empty($data)) {
            $colspan = count($headers) + 1;
            $html .= '<tr>
            <td colspan="' . $colspan . '" class="text-center">No records found.</td>
        </tr>';
        } else {

            foreach ($data as $index => $row) {

                $html .= '<tr>
                <td>' . ($index + 1) . '</td>';

                // Booking display format
                $eventName = $row->event_title ?? 'EVENT';
                $prefix = strtoupper(substr($eventName, 0, 3));
                $display_id = '#OTS' . $prefix . $row->booking_id;

                foreach ($cols as $key => $prop) {

                    if ($key == 'booking_id') {
                        $val = $display_id;
                    } else if ($key == 'attendance') {
                        $val = ($row->is_present == 1)
                            ? '<span class="badge bg-success">Present</span>'
                            : '<span class="badge bg-danger">Absent</span>';
                    } else if ($key == 'phone') {
                        $val = html_escape($row->phone_no ?? '');
                    } else if ($key == 'instagram') {
                        $val = html_escape($row->instagram ?? '');
                    } else if ($key == 'preference') {
                        $val = ucfirst(html_escape($row->preference ?? ''));
                    } else {
                        $val = html_escape($row->{$prop} ?? '');
                    }

                    $html .= '<td>' . $val . '</td>';
                }

                $html .= '</tr>';
            }
        }

        $html .= '
        </tbody>
    </table>

    </body>
    </html>';

        return $html;
    }
}
