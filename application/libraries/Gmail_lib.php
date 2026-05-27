<?php
defined('BASEPATH') or exit('No direct script access allowed');

require_once FCPATH . 'vendor/autoload.php';

class Gmail_lib
{
    protected $CI;
    protected $client;
    protected $service;
    protected $email_address;

    public function __construct()
    {
        $this->CI = &get_instance();
        $this->CI->config->load('gmail', TRUE);
        $config = $this->CI->config->item('gmail');

        $this->email_address = $config['gmail_email'];

        $this->client = new Google_Client();
        $this->client->setClientId($config['gmail_client_id']);
        $this->client->setClientSecret($config['gmail_client_secret']);
        $this->client->refreshToken($config['gmail_refresh_token']);

        $this->client->setHttpClient(new \GuzzleHttp\Client(['verify' => false]));

        $this->service = new Google_Service_Gmail($this->client);
    }

    public function send_email($to, $subject, $html_body, $qr_code_path = null)
    {
        try {
            $strRawMessage = $this->create_mime_message($to, $subject, $html_body, $qr_code_path);

            $msg = new Google_Service_Gmail_Message();
            $msg->setRaw($strRawMessage);

            $this->service->users_messages->send('me', $msg);
            return true;
        } catch (Exception $e) {
            log_message('error', 'Gmail API Error: ' . $e->getMessage());
            return false;
        }
    }

    private function create_mime_message($to, $subject, $html_body, $qr_code_path)
    {
        $boundary = "----=_NextPart_" . md5(time());
        $headers  = "From: Oru Tea Sapdalama <{$this->email_address}>\r\n";
        $headers .= "To: <{$to}>\r\n";
        $headers .= "Subject: =?utf-8?B?" . base64_encode($subject) . "?=\r\n";
        $headers .= "MIME-Version: 1.0\r\n";
        $headers .= "Content-Type: multipart/related; boundary=\"{$boundary}\"\r\n\r\n";
        $message  = "--{$boundary}\r\n";
        $message .= "Content-Type: text/html; charset=UTF-8\r\n";
        $message .= "Content-Transfer-Encoding: base64\r\n\r\n";
        $message .= chunk_split(base64_encode($html_body)) . "\r\n";
        if ($qr_code_path && file_exists($qr_code_path)) {
            $image_data = file_get_contents($qr_code_path);
            $base64_image = chunk_split(base64_encode($image_data));
            $message .= "--{$boundary}\r\n";
            $message .= "Content-Type: image/png; name=\"qr_code.png\"\r\n";
            $message .= "Content-Transfer-Encoding: base64\r\n";
            $message .= "Content-ID: <qr_code_image>\r\n";
            $message .= "Content-Disposition: inline; filename=\"qr_code.png\"\r\n\r\n";
            $message .= $base64_image . "\r\n";
        }
        $message .= "--{$boundary}--";
        return str_replace(['+', '/', '='], ['-', '_', ''], base64_encode($headers . $message));
    }
}
