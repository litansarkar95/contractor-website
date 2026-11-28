<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Gallery extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('gallery_model');
        $this->load->library(['form_validation', 'upload']);
    }
 public function index()
    {
         $data['title']     = 'Gallery';
         $data['active']     = 'gallery';
          $total_rows = $this->gallery_model->count_gallery();

    $this->pagination->initialize([
        "total_rows" => $total_rows,
        "per_page"   => 10,
        "action"     => base_url("admin/gallery"),
        "page_field" => "page",
        "label"      => "entries",
    ]);
    $pagination = $this->pagination->get_data();

    $data["allPdt"] = $this->gallery_model->get_gallery(
        $pagination["per_page"], 
        $pagination["offset"],
   
    );
    
    $data = array_merge($data, $pagination);
    $this->render('admin/gallery/index', $data);
    }
    // public function index()
    // {
    //     $data['gallery_items'] = $this->Gallery_model->get_active_items();
    //     $this->load->view('home_gallery_view', $data);
    // }


       public function create()
    {
        $data['page']     = null;
        $data['title']     = 'Create Gallery';
        $data['active']     = 'gallery';
        $this->render('admin/gallery/form', $data);
      
    }

    // Insert new item
    public function store()
    {
        $this->form_validation->set_rules('title', 'Title', 'required|trim|max_length[150]');
        $this->form_validation->set_rules('sort_order', 'Sort Order', 'trim|integer');

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', strip_tags(validation_errors()));
            redirect('gallery/create');
        }

        $upload_result = $this->do_upload_image();
        if (!$upload_result['status']) {
            $this->session->set_flashdata('error', $upload_result['error']);
            redirect('gallery/create');
        }

        $data = [
            'title'      => $this->input->post('title', TRUE),
            'image_path' => 'uploads/gallery/' . $upload_result['file_name'],
            'sort_order' => (int) $this->input->post('sort_order', TRUE),
            'status'     => $this->input->post('status') ? 1 : 0
        ];

        if ($this->gallery_model->insert_item($data)) {
            $this->session->set_flashdata('success', 'Gallery item created successfully.');
        } else {
            $this->session->set_flashdata('error', 'Failed to create gallery item.');
        }

        redirect('admin/gallery');
    }

   
    public function edit($id)
    {
        $page = $this->gallery_model->get_by_id($id);
        if (!$page) {
            show_404();
        }
        $data['title']      = 'Create Gallery';
        $data['active']     = 'gallery';
        $data['page']       = $page;
        $this->render('admin/gallery/form', $data);
    }

    // Update existing item
    public function update($id)
    {
        $item = $this->gallery_model->get_by_id($id);
        if (!$item) {
            show_404();
        }

        $this->form_validation->set_rules('title', 'Title', 'required|trim|max_length[150]');
        $this->form_validation->set_rules('sort_order', 'Sort Order', 'trim|integer');

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', strip_tags(validation_errors()));
            redirect('gallery/edit/' . $id);
        }

        $image_path = $item->image_path;
        if (!empty($_FILES['image']['name'])) {
            $upload_result = $this->do_upload_image();
            if (!$upload_result['status']) {
                $this->session->set_flashdata('error', $upload_result['error']);
                redirect('gallery/edit/' . $id);
            }

            if (!empty($item->image_path) && file_exists(FCPATH . $item->image_path)) {
                @unlink(FCPATH . $item->image_path);
            }
            $image_path = 'uploads/gallery/' . $upload_result['file_name'];
        }

        $data = [
            'title'      => $this->input->post('title', TRUE),
            'image_path' => $image_path,
            'sort_order' => (int) $this->input->post('sort_order', TRUE),
            'status'     => $this->input->post('status') ? 1 : 0
        ];

        if ($this->gallery_model->update_item($id, $data)) {
            $this->session->set_flashdata('success', 'Gallery item updated successfully.');
        } else {
            $this->session->set_flashdata('error', 'Failed to update gallery item.');
        }

        redirect('admin/gallery');
    }


    public function delete($id)
    {
        $item = $this->gallery_model->get_by_id($id);
        if (!$item) {
            show_404();
        }

        if ($this->gallery_model->delete_item($id)) {
            if (!empty($item->image_path) && file_exists(FCPATH . $item->image_path)) {
                @unlink(FCPATH . $item->image_path);
            }
            $this->session->set_flashdata('success', 'Gallery item deleted successfully.');
        } else {
            $this->session->set_flashdata('error', 'Failed to delete gallery item.');
        }

        redirect('admin/gallery');
    }

    private function do_upload_image()
    {
        $upload_path = FCPATH . 'uploads/gallery/';
        if (!is_dir($upload_path)) {
            mkdir($upload_path, 0755, TRUE);
        }

        $config = [
            'upload_path'   => $upload_path,
            'allowed_types' => 'jpg|jpeg|png|webp',
            'max_size'      => 4096, // 4MB
            'encrypt_name'  => TRUE
        ];

        $this->upload->initialize($config);

        if (!$this->upload->do_upload('image')) {
            return [
                'status' => FALSE,
                'error'  => $this->upload->display_errors('', '')
            ];
        }

        $upload_data = $this->upload->data();
        return [
            'status'    => TRUE,
            'file_name' => $upload_data['file_name']
        ];
    }
}