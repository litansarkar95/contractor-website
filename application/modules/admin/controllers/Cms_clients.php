<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cms_clients extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('cms_client_model');
        $this->load->library(['upload', 'form_validation']);
    }

    public function index()
    {
        $data['title']  = 'Our Clients';
        $data['active'] = 'cms_clients';

        $total_rows = $this->cms_client_model->count_clients();
        $this->pagination->initialize([
            'total_rows' => $total_rows,
            'per_page'   => 10,
            'action'     => base_url('admin/cms_clients'),
            'page_field' => 'page',
            'label'      => 'entries',
        ]);

        $pagination      = $this->pagination->get_data();
        $data['clients'] = $this->cms_client_model->get_clients($pagination['per_page'], $pagination['offset']);
        $data            = array_merge($data, $pagination);

        $this->render('admin/clients/index', $data);
    }

    public function create()
    {
        $data['client'] = null;
        $data['title']  = 'Add Client';
        $data['active'] = 'cms_clients';
        $this->render('admin/clients/form', $data);
    }

    public function store()
    {
        $this->form_validation->set_rules('name', 'Client Name', 'trim|required|max_length[150]');
        $this->form_validation->set_rules('sort_order', 'Sort Order', 'trim|integer');

        if ($this->form_validation->run() === FALSE) {
            $data['client'] = null;
            $data['title']  = 'Add Client';
            $data['active'] = 'cms_clients';
            $this->render('admin/clients/form', $data);
            return;
        }

        $logo_path = $this->input->post('logo_image', TRUE);

        if (!empty($_FILES['logo_file']['name'])) {
            $config['upload_path']   = './uploads/clients/';
            $config['allowed_types'] = 'jpg|jpeg|png|webp|svg';
            $config['max_size']      = 4096;
            $config['encrypt_name']  = TRUE;

            $this->upload->initialize($config);
            if ($this->upload->do_upload('logo_file')) {
                $up = $this->upload->data();
                $logo_path = 'uploads/clients/' . $up['file_name'];
            } else {
                $this->session->set_flashdata('error', $this->upload->display_errors('', ''));
                redirect('admin/cms_clients/create');
            }
        }

        if (empty($logo_path)) {
            $this->session->set_flashdata('error', 'Please upload a client logo or enter an image path.');
            redirect('admin/cms_clients/create');
        }

        $data = [
            'name'        => $this->input->post('name', TRUE),
            'logo_image'  => $logo_path,
            'website_url' => $this->input->post('website_url', TRUE) ?: null,
            'sort_order'  => (int) $this->input->post('sort_order', TRUE),
            'status'      => (int) $this->input->post('status', TRUE),
        ];

        $saved = $this->cms_client_model->insert_client($data);
        if ($saved) {
            $this->session->set_flashdata('success', 'Client added successfully.');
            redirect('admin/cms_clients');
        } else {
            $db_err = $this->db->error();
            $this->session->set_flashdata('error', 'Save হয়নি! কারণ: ' . ($db_err['message'] ?? 'Database error'));
            redirect('admin/cms_clients/create');
        }
    }

    public function edit($id)
    {
        $client = $this->cms_client_model->get_client_by_id($id);
        if (!$client) {
            show_404();
        }

        $data['client'] = $client;
        $data['title']  = 'Edit Client';
        $data['active'] = 'cms_clients';
        $this->render('admin/clients/form', $data);
    }

    public function update($id)
    {
        $client = $this->cms_client_model->get_client_by_id($id);
        if (!$client) {
            show_404();
        }

        $this->form_validation->set_rules('name', 'Client Name', 'trim|required|max_length[150]');
        $this->form_validation->set_rules('sort_order', 'Sort Order', 'trim|integer');

        if ($this->form_validation->run() === FALSE) {
            $data['client'] = $client;
            $data['title']  = 'Edit Client';
            $data['active'] = 'cms_clients';
            $this->render('admin/clients/form', $data);
            return;
        }

        $logo_path         = $this->input->post('logo_image', TRUE);
        $new_file_uploaded = false;

        if (!empty($_FILES['logo_file']['name'])) {
            $config['upload_path']   = './uploads/clients/';
            $config['allowed_types'] = 'jpg|jpeg|png|webp|svg';
            $config['max_size']      = 4096;
            $config['encrypt_name']  = TRUE;

            $this->upload->initialize($config);
            if ($this->upload->do_upload('logo_file')) {
                $up = $this->upload->data();
                $logo_path = 'uploads/clients/' . $up['file_name'];
                $new_file_uploaded = true;
            } else {
                $this->session->set_flashdata('error', $this->upload->display_errors('', ''));
                redirect('admin/cms_clients/edit/' . $id);
            }
        }

        if (empty($logo_path)) {
            $logo_path = $client->logo_image;
        } elseif ($new_file_uploaded && !empty($client->logo_image) && $client->logo_image !== $logo_path) {
            $this->_delete_local_file($client->logo_image);
        }

        $data = [
            'name'        => $this->input->post('name', TRUE),
            'logo_image'  => $logo_path,
            'website_url' => $this->input->post('website_url', TRUE) ?: null,
            'sort_order'  => (int) $this->input->post('sort_order', TRUE),
            'status'      => (int) $this->input->post('status', TRUE),
        ];

        $updated = $this->cms_client_model->update_client($id, $data);
        if ($updated) {
            $this->session->set_flashdata('success', 'Client updated successfully.');
            redirect('admin/cms_clients');
        } else {
            $db_err = $this->db->error();
            $this->session->set_flashdata('error', 'Update হয়নি! কারণ: ' . ($db_err['message'] ?? 'Database error'));
            redirect('admin/cms_clients/edit/' . $id);
        }
    }

    public function delete($id)
    {
        $client = $this->cms_client_model->get_client_by_id($id);
        if (!$client) {
            show_404();
        }

        if (!empty($client->logo_image)) {
            $this->_delete_local_file($client->logo_image);
        }

        $this->cms_client_model->delete_client($id);
        $this->session->set_flashdata('success', 'Client and logo deleted successfully.');
        redirect('admin/cms_clients');
    }

    private function _delete_local_file($relative_path)
    {
        $path = trim((string) $relative_path);
        if ($path === '' || preg_match('/^(https?:\/\/|\/\/)/i', $path)) {
            return;
        }

        $clean_path = ltrim(str_replace(['..', '\\'], ['', '/'], $path), '/');
        $full_path  = FCPATH . $clean_path;

        if (is_file($full_path) && file_exists($full_path)) {
            @unlink($full_path);
        }
    }
}