<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Testimonials extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->library(array('form_validation', 'upload'));
     
        $this->load->model('testimonial_model');
    }

    public function index()
    {
        $data = array();
        $data['active'] = "cms_testimonials";
        $data['title']  = "CMS Testimonials List";

        $total_rows = $this->testimonial_model->count_filtered_testimonials();
        $this->pagination->initialize([
            "total_rows" => $total_rows,
            "per_page"   => 10,
            "action"     => base_url("staff/testimonials"),
            "page_field" => "page",
            "label"      => "entries",
        ]);

        $pagination = $this->pagination->get_data();
        $data["allTestimonials"] = $this->testimonial_model->get_testimonials(
            $pagination["per_page"],
            $pagination["offset"]
        );
        $data = array_merge($data, $pagination);

        $this->render('staff/testimonials/index', $data);
    }

    public function create()
    {
        $data = array(
            'active'      => 'cms_testimonials',
            'title'       => 'Add Testimonial',
            'testimonial' => null,
        );
        $this->render('staff/testimonials/form', $data);
    }

    public function store()
    {
        $this->_set_rules();

        if ($this->form_validation->run() === FALSE) {
            $data = array(
                'active'      => 'cms_testimonials',
                'title'       => 'Add Testimonial',
                'testimonial' => null,
            );
            $this->render('staff/testimonials/form', $data);
            return;
        }

        $avatar_path = $this->_resolve_avatar('assets/images/avatar-1.jpg');

        $this->cms_testimonial_model->insert_testimonial(array(
            'employee_name' => $this->input->post('employee_name', TRUE),
            'designation'   => $this->input->post('designation', TRUE),
            'quote_text'    => $this->input->post('quote_text', TRUE),
            'avatar_image'  => $avatar_path,
            'sort_order'    => (int) $this->input->post('sort_order'),
            'is_active'     => (int) $this->input->post('is_active'),
        ));

        redirect('staff/testimonials');
    }

    public function edit($id)
    {
        $item = $this->testimonial_model->get_by_id($id);
        if (!$item) {
            show_404();
        }

        $data = array(
            'active'      => 'cms_testimonials',
            'title'       => 'Edit Testimonial',
            'testimonial' => $item,
        );
        $this->render('staff/testimonials/form', $data);
    }

    public function update($id)
    {
        $item = $this->testimonial_model->get_by_id($id);
        if (!$item) {
            show_404();
        }

        $this->_set_rules();

        if ($this->form_validation->run() === FALSE) {
            $data = array(
                'active'      => 'cms_testimonials',
                'title'       => 'Edit Testimonial',
                'testimonial' => $item,
            );
            $this->render('staff/testimonials/form', $data);
            return;
        }

        $fallback = !empty($item->avatar_image) ? $item->avatar_image : 'assets/images/avatar-1.jpg';
        $avatar_path = $this->_resolve_avatar($fallback);

        $this->testimonial_model->update_testimonial($id, array(
            'employee_name' => $this->input->post('employee_name', TRUE),
            'designation'   => $this->input->post('designation', TRUE),
            'quote_text'    => $this->input->post('quote_text', TRUE),
            'avatar_image'  => $avatar_path,
            'sort_order'    => (int) $this->input->post('sort_order'),
            'is_active'     => (int) $this->input->post('is_active'),
        ));

        redirect('staff/testimonials');
    }

    public function delete($id)
    {
        $item = $this->testimonial_model->get_by_id($id);
        if (!$item) {
            show_404();
        }

        $this->testimonial_model->delete_testimonial($id);
        redirect('staff/testimonials');
    }

    private function _set_rules()
    {
        $this->form_validation->set_rules('employee_name', 'Employee Name', 'required|trim|max_length[150]');
        $this->form_validation->set_rules('designation', 'Designation', 'required|trim|max_length[150]');
        $this->form_validation->set_rules('quote_text', 'Testimonial', 'required|trim');
        $this->form_validation->set_rules('sort_order', 'Sort Order', 'integer');
    }

    private function _resolve_avatar($default_path)
    {
        $manual_path = trim((string) $this->input->post('avatar_image', TRUE));

        if (!empty($_FILES['avatar_file']['name'])) {
            $upload_path = './assets/images/';
            if (!is_dir($upload_path)) {
                @mkdir($upload_path, 0755, TRUE);
            }

            $config = array(
                'upload_path'   => $upload_path,
                'allowed_types' => 'jpg|jpeg|png|webp|gif',
                'max_size'      => 2048,
                'encrypt_name'  => TRUE,
            );

            $this->upload->initialize($config);
            if ($this->upload->do_upload('avatar_file')) {
                $uploaded = $this->upload->data();
                return 'assets/images/' . $uploaded['file_name'];
            }
        }

        return $manual_path !== '' ? $manual_path : $default_path;
    }
}