<?php
defined('BASEPATH') or exit('No direct script access allowed');

require_once FCPATH . 'vendor/autoload.php';


use Dompdf\Dompdf;
use Dompdf\Options;

class Bookings extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('admin/Booking_model');
    }

    public function index()
    {
        $data = array_merge($this->common_data, []);
        $start_date = $this->input->get('start_date') ?: null;
        $end_date   = $this->input->get('end_date') ?: null;
        $slot_id    = $this->input->get('slot_id') ?: null;
        $event_id   = $this->input->get('event_id') ?: null;
        $data['open_events'] = $this->Booking_model->get_open_events_for_filter();
        if (!$start_date && !$end_date && !$slot_id && !$event_id) {
            if (!empty($data['open_events'])) {
                $event_id = $data['open_events'][0]->id; // first active event
            }
        }
        $data['selected_start_date'] = $start_date;
        $data['selected_end_date']   = $end_date;
        $data['selected_slot_id']    = $slot_id;
        $data['selected_event_id']   = $event_id;
        $summary = $this->Booking_model->get_booking_summary($start_date, $end_date, $slot_id, $event_id);
        $data['total_revenue']      = $summary['total_revenue'] ?? 0;
        $data['confirmed_bookings'] = $summary['confirmed_bookings'] ?? 0;
        $data['total_tickets_sold'] = $summary['total_tickets_sold'] ?? 0;
        $data['slot_ticket_counts'] = $this->Booking_model
            ->get_slot_ticket_counts($slot_id, $start_date, $end_date, $event_id);
        $data['all_bookings'] = $this->Booking_model
            ->get_all_bookings_for_admin($start_date, $end_date, $slot_id, $event_id);
        $data['all_slots'] = $this->Booking_model->get_all_slots();
        $this->load->view('admin/header', $data);
        $this->load->view('admin/sidemenu', $data);
        $this->load->view('admin/bookings', $data);
        $this->load->view('admin/footer');
    }
    
    public function archive()
    {
        $data = array_merge($this->common_data, []);
        $start_date = $this->input->get('start_date');
        $end_date   = $this->input->get('end_date');
        $event_id   = $this->input->get('event_id');
        $data['selected_start_date'] = $start_date;
        $data['selected_end_date']   = $end_date;
        $data['selected_event_id']   = $event_id;
        $data['all_events_for_filter'] = $this->Booking_model->get_all_event_titles_for_filter();
        $data['all_archive_bookings']  = $this->Booking_model->get_all_bookings_archive($start_date, $end_date, $event_id);
        $archive_summary = $this->Booking_model->get_booking_summary_archive($start_date, $end_date, $event_id);
        $data['total_revenue_archive']      = $archive_summary['total_revenue'];
        $data['confirmed_bookings_archive'] = $archive_summary['confirmed_bookings'];
        $data['total_tickets_sold_archive'] = $archive_summary['total_tickets_sold'];
        $this->load->view('admin/header', $data);
        $this->load->view('admin/sidemenu', $data);
        $this->load->view('admin/all-bookings-archive', $data);
        $this->load->view('admin/footer');
    }

    public function download_pdf()
    {
        $start_date = $this->input->get('start_date', TRUE);
        $end_date   = $this->input->get('end_date', TRUE);
        $slot_id    = $this->input->get('slot_id', TRUE);
        $event_id   = $this->input->get('event_id', TRUE);

        $bookings_records = $this->Booking_model->get_bookings_for_pdf($start_date, $end_date, $slot_id, $event_id);

        $event_title_display = "All Events";
        $slot_name_display   = "All Slots";

        if (!empty($slot_id)) {
            $slot_details = $this->Booking_model->get_event_slot_details($slot_id);
            if ($slot_details) {
                $event_title_display = html_escape($slot_details->event_title);
                $slot_name_display   = html_escape($slot_details->slot_name);
            }
        } elseif (!empty($event_id)) {
            $title = $this->Booking_model->get_event_title_by_id($event_id);
            if ($title) $event_title_display = html_escape($title);
        }

        $html = $this->_generate_pdf_html($bookings_records, $event_title_display, $slot_name_display);

        $options = new Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);

        $dompdf = new Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'landscape');
        $dompdf->render();

        $dompdf->stream('bookings_report_' . date('Ymd_His') . '.pdf', ["Attachment" => true]);
    }

    public function download_csv()
    {
        $start_date = $this->input->get('start_date', TRUE);
        $end_date   = $this->input->get('end_date', TRUE);
        $slot_id    = $this->input->get('slot_id', TRUE);
        $event_id   = $this->input->get('event_id', TRUE);

        // FIX: Changed from Admin_model to Booking_model
        $bookings = $this->Booking_model->get_bookings_for_pdf($start_date, $end_date, $slot_id, $event_id);

        header('Content-Type: text/csv');
        header('Content-Disposition: attachment; filename="bookings_report_' . date('Ymd_His') . '.csv"');

        $fp = fopen('php://output', 'w');
        fputcsv($fp, ['S.No', 'Booking ID', 'Name', 'Phone', 'Email', 'Slot', 'Event Title', 'Remarks']);

        $sn = 1;
        if (!empty($bookings)) {
            foreach ($bookings as $b) {
                $names  = explode(',', $b->participant_names);
                $emails = explode(',', $b->participant_emails);
                $phones = explode(',', $b->participant_numbers);

                $slot_num = preg_replace('/slot\s*/i', '', $b->slot_name ?? '');
                $book_id  = '#OTS' . strtoupper(substr($b->event_title, 0, 3)) . $b->booking_id;

                foreach ($names as $k => $name) {
                    fputcsv($fp, [
                        $sn++,
                        ($k === 0) ? $book_id : '',
                        $name,
                        $phones[$k] ?? 'N/A',
                        $emails[$k] ?? 'N/A',
                        ($k === 0) ? $slot_num : '',
                        $b->event_title ?? 'N/A',
                        ''
                    ]);
                }
            }
        } else {
            fputcsv($fp, ['No bookings found.', '', '', '', '', '', '', '']);
        }
        fclose($fp);
        exit();
    }

    private function _generate_pdf_html($records, $event_title, $slot_name)
    {
        ob_start();
?>
        <!DOCTYPE html>
        <html>

        <head>
            <title>Bookings Report</title>
            <style>
                body {
                    font-family: Verdana, sans-serif;
                    font-size: 13px;
                    margin-top: 20px;
                }

                .header {
                    text-align: center;
                    margin-bottom: 20px;
                }

                .header img {
                    height: 50px;
                }

                table {
                    width: 100%;
                    border-collapse: collapse;
                    margin-top: 20px;
                }

                th,
                td {
                    border-bottom: 1px solid #ccc;
                    padding: 8px;
                    text-align: left;
                }

                th {
                    background-color: #f2f2f2;
                }
            </style>
        </head>

        <body>
            <div class="header">
                <img src="https://www.oruteasapdalama.com/assets/images/logo-dark.png">
                <h3>Bookings Report</h3>
                <p>Event: <?= $event_title ?> | Slot: <?= $slot_name ?></p>
            </div>
            <table>
                <thead>
                    <tr>
                        <th>S.No</th>
                        <th>Booking ID</th>
                        <th>Name</th>
                        <th>Phone</th>
                        <th>Email</th>
                        <th>Slot</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($records)): ?>
                        <tr>
                            <td colspan="6" style="text-align:center">No bookings found.</td>
                        </tr>
                        <?php else:
                        $sn = 1;
                        foreach ($records as $b):
                            $names = explode(',', $b->participant_names);
                            $phones = explode(',', $b->participant_numbers);
                            $emails = explode(',', $b->participant_emails);
                            $disp_id = '#OTS' . strtoupper(substr($b->event_title, 0, 3)) . $b->booking_id;
                            $slot_num = preg_replace('/slot\s*/i', '', $b->slot_name ?? '');

                            foreach ($names as $k => $name):
                        ?>
                                <tr>
                                    <td><?= $sn++ ?></td>
                                    <td><?= ($k === 0) ? $disp_id : '' ?></td>
                                    <td><?= htmlspecialchars($name) ?></td>
                                    <td><?= htmlspecialchars($phones[$k] ?? '') ?></td>
                                    <td><?= htmlspecialchars($emails[$k] ?? '') ?></td>
                                    <td><?= ($k === 0) ? $slot_num : '' ?></td>
                                </tr>
                    <?php endforeach;
                        endforeach;
                    endif; ?>
                </tbody>
            </table>
        </body>

        </html>
<?php
        return ob_get_clean();
    }

    public function get_event_slots()
    {
        if (!$this->input->is_ajax_request()) {
            exit('No direct script access allowed');
        }

        $event_id = $this->input->get('event_id');

        if ($event_id) {
            $slots = $this->Booking_model->get_slots_by_event($event_id);
            echo json_encode(['status' => 'success', 'slots' => $slots]);
        } else {
            echo json_encode(['status' => 'error', 'slots' => []]);
        }
    }
}
