<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Quotations extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('quotation_model');
    }

    public function index()
    {
        $status = $this->input->get('status', TRUE) ?: '';
        $total_rows = $this->quotation_model->count_quotations($status);

        $this->pagination->initialize([
            'total_rows' => $total_rows,
            'per_page'   => 10,
            'action'     => site_url('admin/quotations'),
            'page_field' => 'page',
            'label'      => 'entries',
        ]);

        $pagination = $this->pagination->get_data();

        $data['title']         = 'Quotation List';
        $data['active']        = 'quotations';
        $data['status_filter'] = $status;
        $data['quotations']    = $this->quotation_model->get_quotations(
            $pagination['per_page'],
            $pagination['offset'],
            $status
        );
        $data = array_merge($data, $pagination);

        $this->render('admin/quotations/index', $data);
    }

    public function view($id)
    {
        $quotation = $this->quotation_model->get_by_id($id);
        if (!$quotation) {
            show_404();
        }

        $data['title']     = 'Quotation ' . $quotation->quotation_no;
        $data['active']    = 'quotations';
        $data['quotation'] = $quotation;

        $this->render('admin/quotations/view', $data);
    }

    public function update_status($id)
    {
        $quotation = $this->quotation_model->get_by_id($id);
        if (!$quotation) {
            show_404();
        }

        $status = $this->input->post('status', TRUE);
        $allowed = ['pending', 'reviewing', 'quoted', 'approved', 'rejected'];
        if (!in_array($status, $allowed, true)) {
            $status = 'pending';
        }

        $quoted_amount = $this->input->post('quoted_amount', TRUE);
        $admin_note    = $this->input->post('admin_note', TRUE);

        $this->quotation_model->update_quotation($id, [
            'status'        => $status,
            'quoted_amount' => ($quoted_amount !== '' && $quoted_amount !== null) ? (float) $quoted_amount : null,
            'admin_note'    => $admin_note,
        ]);

        $this->session->set_flashdata('success', 'Quotation updated successfully.');
        redirect('admin/quotations/view/' . (int) $id);
    }

    public function delete($id)
    {
        if ((int) $this->session->userdata('is_admin') === 1) {
            $this->session->set_flashdata('error', 'আপনার এই কোটেশন ডিলিট করার অনুমতি নেই।');
            redirect('admin/quotations');
            return;
        }

        $this->quotation_model->delete_quotation($id);
        $this->session->set_flashdata('success', 'Quotation deleted successfully.');
        redirect('admin/quotations');
    }
}