<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Settings extends Admin_Controller { // Assuming you use MY_Controller

    public function __construct()
    {
        parent::__construct();
        $this->load->model('site_model');
        $this->load->library('form_validation');
        $this->load->helper(array('form', 'url'));
    }

    public function index()
    {
        $data['settings'] = $this->site_model->settings();
        $data['title']    = 'Website Settings';
        $data['active']   = 'settings';

        if ($this->input->method() === 'post')
        {
            // Set validation rules
            $this->form_validation->set_rules('title', 'Website Title', 'required|max_length[255]');
            $this->form_validation->set_rules('name', 'Company Name (English)', 'required|max_length[300]');
            $this->form_validation->set_rules('email', 'Email', 'required|valid_email|max_length[255]');
            $this->form_validation->set_rules('phone', 'Phone', 'required|max_length[255]');

            if ($this->form_validation->run() === TRUE)
            {
                $update_data = array(
                    'title'             => $this->input->post('title'),
                    'name'              => $this->input->post('name'),
                    'name_bn'           => $this->input->post('name_bn'),
                    'short_description' => $this->input->post('short_description'),
                    'address'           => $this->input->post('address'),
                    'email'             => $this->input->post('email'),
                    'phone'             => $this->input->post('phone'),
                    'whatsapp'          => $this->input->post('whatsapp'),
                    'office_hours'      => $this->input->post('office_hours'),
                    'facebook'          => $this->input->post('facebook'),
                    'twitter'           => $this->input->post('twitter'),
                    'linkedin'          => $this->input->post('linkedin'),
                    'instagram'         => $this->input->post('instagram'),
                    'youtube'           => $this->input->post('youtube'),
                    'currency_icon'     => $this->input->post('currency_icon'),
                    'map'               => $this->input->post('map'),
                    'timezone'          => $this->input->post('timezone'),
                );

                if ($this->site_model->update_settings($update_data))
                {
                    $this->session->set_flashdata('success', 'Settings updated successfully.');
                }
                else
                {
                    $this->session->set_flashdata('error', 'Failed to update settings.');
                }

                redirect('admin/settings');
            }
        }
        $this->render('admin/settings/edit', $data);
      
      
    }
}