<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cms_hero extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('cms_hero_model');
       $this->load->library(['form_validation', 'upload', 'session']);
       $this->load->helper(['url', 'form']);
    }
public function index()
{



    $data = array();
    $data['active'] = "cms_hero";
    $data['title'] = "CMS Hero List"; 


    $total_rows = $this->cms_hero_model->count_filtered_hero();

    $this->pagination->initialize([
        "total_rows" => $total_rows,
        "per_page"   => 10,
        "action"     => base_url("admin/cms_hero"),
        "page_field" => "page",
        "label"      => "entries",
    ]);
    $pagination = $this->pagination->get_data();

    $data["allPdt"] = $this->cms_hero_model->get_hero(
        $pagination["per_page"], 
        $pagination["offset"]
    );
    
    $data = array_merge($data, $pagination);
    
     $this->render('admin/hero/index', $data);

}

    public function create()
    {
        $data['active']  = 'cms_hero';
        $data['title'] = "Create CMS Hero ";
        $this->render('admin/hero/form', $data);
      
    }

 
    public function store_slide()
    {
        $this->form_validation->set_rules('heading_hl', 'Heading Highlight', 'required|trim|max_length[160]');
        $this->form_validation->set_rules('sort_order', 'Sort Order', 'trim|integer');
       
        if ($this->form_validation->run() === FALSE) {
            $data['slide'] = null;
            $this->create();
            return;
        }

        $image_path = $this->input->post('image_url', TRUE);

        if (!empty($_FILES['image_file']['name'])) {
            $config['upload_path']   = './uploads/hero/';
            $config['allowed_types'] = 'jpg|jpeg|png|webp';
            $config['max_size']      = 14096;
            $config['encrypt_name']  = TRUE;

            $this->upload->initialize($config);

            if ($this->upload->do_upload('image_file')) {
                $upload_data = $this->upload->data();
                $image_path  = 'uploads/hero/' . $upload_data['file_name'];
            } else {
                $this->session->set_flashdata('error', $this->upload->display_errors('', ''));
                redirect('admin/cms_hero/create_slide');
            }
        }

        $data = [
            'tag'            => $this->input->post('tag', TRUE),
            'heading_before' => $this->input->post('heading_before', TRUE),
            'heading_hl'     => $this->input->post('heading_hl', TRUE),
            'heading_after'  => $this->input->post('heading_after', TRUE),
            'description'    => $this->input->post('description', TRUE),
            'image_url'      => $image_path,
            'button_text'    => $this->input->post('button_text', TRUE),
            'button_url'     => $this->input->post('button_url', TRUE),
            'sort_order'     => (int) $this->input->post('sort_order', TRUE),
            'status'         => (int) $this->input->post('status', TRUE),
        ];

        $this->cms_hero_model->insert_slide($data);
        $this->session->set_flashdata('success', 'Slide created successfully.');
        redirect('admin/cms_hero');
    }

    public function edit_slide($id)
    {
        $slide = $this->cms_hero_model->get_slide($id);
        if (!$slide) {
            show_404();
        }

        $data['slide'] = $slide;
       $data['active']  = 'cms_hero';
        $data['title'] = "Edit CMS Hero ";
        $this->render('admin/hero/form', $data);
    }

    public function update($id)
    {
        $slide = $this->cms_hero_model->get_slide($id);
        if (!$slide) {
            show_404();
        }

        $this->form_validation->set_rules('heading_hl', 'Heading Highlight', 'trim|max_length[160]');
        $this->form_validation->set_rules('sort_order', 'Sort Order', 'trim|integer');

        if ($this->form_validation->run() === FALSE) {
            $data['slide'] = $slide;
            $this->create();
            return;
        }

        $image_path = $this->input->post('image_url', TRUE);
        if (empty($image_path)) {
            $image_path = $slide->image_url;
        }

        if (!empty($_FILES['image_file']['name'])) {
            $config['upload_path']   = './uploads/hero/';
            $config['allowed_types'] = 'jpg|jpeg|png|webp';
            $config['max_size']      = 14096;
            $config['encrypt_name']  = TRUE;

            $this->upload->initialize($config);

            if ($this->upload->do_upload('image_file')) {
                $upload_data = $this->upload->data();
                $image_path  = 'uploads/hero/' . $upload_data['file_name'];
            } else {
                $this->session->set_flashdata('error', $this->upload->display_errors('', ''));
                redirect('admin/cms_hero/edit_slide/' . $id);
            }
        }

        $data = [
            'tag'            => $this->input->post('tag', TRUE),
            'heading_before' => $this->input->post('heading_before', TRUE),
            'heading_hl'     => $this->input->post('heading_hl', TRUE),
            'heading_after'  => $this->input->post('heading_after', TRUE),
            'description'    => $this->input->post('description', TRUE),
            'image_url'      => $image_path,
            'button_text'    => $this->input->post('button_text', TRUE),
            'button_url'     => $this->input->post('button_url', TRUE),
            'sort_order'     => (int) $this->input->post('sort_order', TRUE),
            'status'         => (int) $this->input->post('status', TRUE),
        ];

        $this->cms_hero_model->update_slide($id, $data);
        $this->session->set_flashdata('success', 'Slide updated successfully.');
        redirect('admin/cms_hero');
    }

    public function delete_slide($id)
    {
        $this->cms_hero_model->delete_slide($id);
        $this->session->set_flashdata('success', 'Slide deleted successfully.');
        redirect('admin/cms_hero');
    }

    public function card()
{



    $data = array();
    $data['active'] = "cms_hero_card";
    $data['title'] = " Hero Card List"; 


    $total_rows = $this->cms_hero_model->count_hero_card();

    $this->pagination->initialize([
        "total_rows" => $total_rows,
        "per_page"   => 10,
        "action"     => base_url("admin/cms_hero"),
        "page_field" => "page",
        "label"      => "entries",
    ]);
    $pagination = $this->pagination->get_data();

    $data["allPdt"] = $this->cms_hero_model->get_hero_card(
        $pagination["per_page"], 
        $pagination["offset"]
    );
    
    $data = array_merge($data, $pagination);
    
     $this->render('admin/hero/card_index', $data);

}


    public function create_card()
    {
            $data = array();
            $data['active'] = "cms_hero_card";
            $data['title'] = "Create Hero Card"; 
            $data['card'] = null;
            $this->render('admin/hero/card_form', $data);
 
    }

    public function store_card()
    {
        $this->form_validation->set_rules('title', 'Title', 'trim|required');

        if ($this->form_validation->run() === FALSE) {
            $data['card'] = null;
            $this->create_card();
            return;
        }

        $data = [
            'title'          => $this->input->post('title', TRUE),
            'badge_text'     => $this->input->post('badge_text', TRUE),
            'icon'           => $this->input->post('icon', TRUE),
            'url'            => $this->input->post('url', TRUE),
            'is_active_card' => (int) $this->input->post('is_active_card', TRUE),
            'sort_order'     => (int) $this->input->post('sort_order', TRUE),
            'status'         => (int) $this->input->post('status', TRUE),
        ];

        $this->cms_hero_model->insert_card($data);
        $this->session->set_flashdata('success', 'Card created successfully.');
        redirect('admin/cms_hero/card');
    }

    public function edit_card($id)
    {
        $data = array();
        $card = $this->cms_hero_model->get_card_by_id($id);
        if (!$card) {
            show_404();
        }

            $data['card'] = $card;
         
            $data['active'] = "cms_hero_card";
            $data['title'] = "Edit Hero Card"; 
            $this->render('admin/hero/card_form', $data);
    }

    public function update_card($id)
    {
        $card = $this->cms_hero_model->get_card_by_id($id);
        if (!$card) {
            show_404();
        }

        $this->form_validation->set_rules('title', 'Title', 'trim|required');

        if ($this->form_validation->run() === FALSE) {
            $data['card'] = $card;
             $data['active'] = "cms_hero_card";
            $data['title'] = "Edit Hero Card"; 
            $this->render('admin/hero/card_form', $data);
            return;
        }

        $data = [
            'title'          => $this->input->post('title', TRUE),
            'badge_text'     => $this->input->post('badge_text', TRUE),
            'icon'           => $this->input->post('icon', TRUE),
            'url'            => $this->input->post('url', TRUE),
            'is_active_card' => (int) $this->input->post('is_active_card', TRUE),
            'sort_order'     => (int) $this->input->post('sort_order', TRUE),
            'status'         => (int) $this->input->post('status', TRUE),
        ];

        $this->cms_hero_model->update_card($id, $data);
        $this->session->set_flashdata('success', 'Card updated successfully.');
        redirect('admin/cms_hero/card');
    }

    public function delete_card($id)
    {
        $this->cms_hero_model->delete_card($id);
        $this->session->set_flashdata('success', 'Card deleted successfully.');
        redirect('admin/cms_hero/card');
    }
}