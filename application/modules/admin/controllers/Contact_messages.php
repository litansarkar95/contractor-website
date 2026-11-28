<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Contact_messages extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('contact_message_model');
    }

    public function index()
    {
        $status = $this->input->get('status', TRUE) ?: '';
        $search = $this->input->get('q', TRUE) ?: '';

        $total_rows = $this->contact_message_model->count_messages($status, $search);

        $this->pagination->initialize([
            'total_rows' => $total_rows,
            'per_page'   => 10,
            'action'     => site_url('admin/contact_messages'),
            'page_field' => 'page',
            'label'      => 'entries',
        ]);

        $pagination = $this->pagination->get_data();

        $data['title']         = 'Contact Messages';
        $data['active']        = 'contact_messages';
        $data['status_filter'] = $status;
        $data['search_query']  = $search;
        $data['messages']      = $this->contact_message_model->get_messages(
            $pagination['per_page'],
            $pagination['offset'],
            $status,
            $search
        );
        $data = array_merge($data, $pagination);

        $this->render('admin/contact_messages/index', $data);
    }

    public function view($id)
    {
        $msg = $this->contact_message_model->get_by_id($id);
        if (!$msg) {
            show_404();
        }

        // প্রথমবার ওপেন করলে unread থেকে read হবে
        $this->contact_message_model->mark_as_read_if_unread($id);
        $msg = $this->contact_message_model->get_by_id($id);

        $data['title']   = 'Message from ' . $msg->name;
        $data['active']  = 'contact_messages';
        $data['message'] = $msg;

        $this->render('admin/contact_messages/view', $data);
    }

    public function update_status($id)
    {
        $msg = $this->contact_message_model->get_by_id($id);
        if (!$msg) {
            show_404();
        }

        $status = $this->input->post('status', TRUE);
        $allowed = ['unread', 'read', 'replied'];
        if (!in_array($status, $allowed, true)) {
            $status = 'read';
        }

        $this->contact_message_model->update_message($id, [
            'status' => $status,
        ]);

        $this->session->set_flashdata('success', 'Message status updated to ' . ucfirst($status) . '.');
        redirect('admin/contact_messages/view/' . (int) $id);
    }

    public function delete($id)
    {
        if ((int) $this->session->userdata('is_admin') === 1) {
            $this->session->set_flashdata('error', 'আপনার এই মেসেজ ডিলিট করার অনুমতি নেই।');
            redirect('admin/contact_messages');
            return;
        }

        $msg = $this->contact_message_model->get_by_id($id);
        if (!$msg) {
            show_404();
        }

        $this->contact_message_model->delete_message($id);
        $this->session->set_flashdata('success', 'Contact message deleted successfully.');
        redirect('admin/contact_messages');
    }
}