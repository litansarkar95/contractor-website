<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Contact extends Public_Controller
{
    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        $site = isset($this->data['site']) ? $this->data['site'] : [];
        $data = [
            'title'   => 'Contact Us',
            'about'   => $this->site_model->get_about(),
            'page'    => 'contact',
            'site'    => $site,
        ];
        $data['content'] = $this->load->view('site/contact', $data, TRUE);
        $this->load->view('site/layout/master', $data);
    }

    public function send()
    {
        if (!$this->input->is_ajax_request()) {
            show_404();
        }

        $this->form_validation->set_rules('name', 'Name', 'required|trim|max_length[120]');
        $this->form_validation->set_rules('email', 'Email', 'required|trim|valid_email|max_length[150]');
        $this->form_validation->set_rules('phone', 'Phone', 'trim|max_length[40]');
        $this->form_validation->set_rules('subject', 'Subject', 'trim|max_length[200]');
        $this->form_validation->set_rules('message', 'Message', 'required|trim');
        $this->form_validation->set_rules('send_channel', 'Channel', 'trim|in_list[email,wa]');

        if ($this->form_validation->run() === FALSE) {
            return $this->output
                ->set_content_type('application/json', 'utf-8')
                ->set_output(json_encode([
                    'status'    => 'error',
                    'message'   => trim(strip_tags(validation_errors(' ', ' '))),
                    'csrf_hash' => $this->security->get_csrf_hash(),
                ]));
        }

        $channel = $this->input->post('send_channel', TRUE) ?: 'email';
        $data = [
            'name'         => $this->input->post('name', TRUE),
            'email'        => $this->input->post('email', TRUE),
            'phone'        => $this->input->post('phone', TRUE) ?: null,
            'subject'      => $this->input->post('subject', TRUE) ?: 'Contact Message',
            'message'      => $this->input->post('message', TRUE),
            'send_channel' => $channel,
            'status'       => 'unread',
        ];

        if ($this->site_model->insert_message($data)) {
            return $this->output
                ->set_content_type('application/json', 'utf-8')
                ->set_output(json_encode([
                    'status'    => 'success',
                    'message'   => 'Your message has been sent and saved successfully.',
                    'channel'   => $channel,
                    'data'      => $data,
                    'csrf_hash' => $this->security->get_csrf_hash(),
                ]));
        }

        return $this->output
            ->set_content_type('application/json', 'utf-8')
            ->set_output(json_encode([
                'status'    => 'error',
                'message'   => 'Could not save the message to the server. Please try again.',
                'csrf_hash' => $this->security->get_csrf_hash(),
            ]));
    }
}