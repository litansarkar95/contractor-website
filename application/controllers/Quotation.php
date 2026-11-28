<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Quotation extends Public_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('quotation_model');
    }
    
   public function index()
{

    $site = isset($this->data['site']) ? $this->data['site'] : array();

 
    $data = array(
         'title'       => 'Quotation',
         'hero_slides' => $this->site_model->get_active_slides(),
         'hero_cards'  => $this->site_model->get_active_cards(4),
         'clients'     => $this->site_model->get_active_clients(),
         'team_members'=> $this->site_model->get_home_team(6),
         'gallery_items'  => $this->site_model->get_active_gallery(),
         'page'        => 'careers',
         'site'        => $site 
    );

    $data['content'] = $this->load->view('site/quotation', $data, TRUE);
    $this->load->view('site/layout/master', $data);
}
public function submit_ajax()
    {
        if (!$this->input->is_ajax_request()) {
            show_404();
        }

        $this->form_validation->set_rules('full_name', 'Name', 'trim|required|max_length[120]');
        $this->form_validation->set_rules('email', 'Email', 'trim|required|valid_email|max_length[150]');
        $this->form_validation->set_rules('phone', 'Phone', 'trim|required|max_length[40]');
        $this->form_validation->set_rules('service_type', 'Service', 'trim|required|max_length[100]');
        $this->form_validation->set_rules('requirements', 'Project Details', 'trim|required');

        $csrf_hash = $this->security->get_csrf_hash();

        if ($this->form_validation->run() === FALSE) {
            $this->_json_response([
                'status'    => false,
                'message'   => strip_tags(validation_errors(' ', ' ')),
                'csrf_hash' => $csrf_hash,
            ]);
            return;
        }

        $full_name        = $this->input->post('full_name', TRUE);
        $email            = $this->input->post('email', TRUE);
        $phone            = $this->input->post('phone', TRUE);
        $company_name     = $this->input->post('company_name', TRUE);
        $service_type     = $this->input->post('service_type', TRUE);
        $estimated_budget = $this->input->post('estimated_budget', TRUE);
        $requirements     = $this->input->post('requirements', TRUE);
        $send_channel     = $this->input->post('send_channel', TRUE) ?: 'email';

        $quotation_no = $this->quotation_model->generate_quotation_no();

        $insert_data = [
            'quotation_no'     => $quotation_no,
            'full_name'        => $full_name,
            'company_name'     => $company_name ?: null,
            'email'            => $email,
            'phone'            => $phone,
            'service_type'     => $service_type,
            'project_title'    => $service_type . ($company_name ? ' - ' . $company_name : ''),
            'estimated_budget' => $estimated_budget ?: null,
            'requirements'     => $requirements,
            'admin_note'       => 'Submitted via channel: ' . $send_channel,
            'status'           => 'pending',
        ];

        $saved_id = $this->quotation_model->insert_quotation($insert_data);

        if ($saved_id) {
            $this->_json_response([
                'status'       => true,
                'message'      => 'Your quotation request has been submitted successfully.',
                'quotation_no' => $quotation_no,
                'id'           => $saved_id,
                'csrf_hash'    => $this->security->get_csrf_hash(),
            ]);
        } else {
            $this->_json_response([
                'status'    => false,
                'message'   => 'Failed to save quotation request.',
                'csrf_hash' => $this->security->get_csrf_hash(),
            ]);
        }
    }

    private function _json_response($payload)
    {
        $this->output
            ->set_content_type('application/json', 'utf-8')
            ->set_output(json_encode($payload));
    }

}