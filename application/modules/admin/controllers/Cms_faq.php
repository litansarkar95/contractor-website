<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cms_faq extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper(array('url', 'form', 'security'));
        $this->load->library('form_validation');
        $this->load->database();
        $this->load->model('Cms_faq_model', 'cms_faq_model');
    }

    public function index()
    {
        $data = array();
        $data['active'] = "cms_faq";
        $data['title']  = "CMS FAQ List";

        $total_rows = $this->cms_faq_model->count_filtered_faqs();
        $this->pagination->initialize([
            "total_rows" => $total_rows,
            "per_page"   => 10,
            "action"     => base_url("admin/cms_faq"),
            "page_field" => "page",
            "label"      => "entries",
        ]);

        $pagination = $this->pagination->get_data();
        $data["allFaqs"] = $this->cms_faq_model->get_faqs(
            $pagination["per_page"],
            $pagination["offset"]
        );
        $data = array_merge($data, $pagination);

        $this->render('admin/cms_faq/index', $data);
    }

    public function create()
    {
        $data = array(
            'active' => 'cms_faq',
            'title'  => 'Add FAQ',
            'faq'    => null,
        );
        $this->render('admin/cms_faq/form', $data);
    }

    public function store()
    {
        $this->_set_rules();

        if ($this->form_validation->run() === FALSE) {
            $data = array(
                'active' => 'cms_faq',
                'title'  => 'Add FAQ',
                'faq'    => null,
            );
            $this->render('admin/cms_faq/form', $data);
            return;
        }

        $this->cms_faq_model->insert_faq($this->_payload());
        redirect('admin/cms_faq');
    }

    public function edit($id)
    {
        $faq = $this->cms_faq_model->get_by_id($id);
        if (!$faq) {
            show_404();
        }

        $data = array(
            'active' => 'cms_faq',
            'title'  => 'Edit FAQ',
            'faq'    => $faq,
        );
        $this->render('admin/cms_faq/form', $data);
    }

    public function update($id)
    {
        $faq = $this->cms_faq_model->get_by_id($id);
        if (!$faq) {
            show_404();
        }

        $this->_set_rules();

        if ($this->form_validation->run() === FALSE) {
            $data = array(
                'active' => 'cms_faq',
                'title'  => 'Edit FAQ',
                'faq'    => $faq,
            );
            $this->render('admin/cms_faq/form', $data);
            return;
        }

        $this->cms_faq_model->update_faq($id, $this->_payload());
        redirect('admin/cms_faq');
    }

    public function delete($id)
    {
        $faq = $this->cms_faq_model->get_by_id($id);
        if (!$faq) {
            show_404();
        }

        $this->cms_faq_model->delete_faq($id);
        redirect('admin/cms_faq');
    }

    private function _set_rules()
    {
        $this->form_validation->set_rules('question', 'Question', 'required|trim|max_length[500]');
        $this->form_validation->set_rules('answer', 'Answer', 'required|trim');
        $this->form_validation->set_rules('sort_order', 'Sort Order', 'integer');
    }

    private function _payload()
    {
        return array(
            'question'   => $this->input->post('question', TRUE),
            'answer'     => $this->input->post('answer', TRUE),
            'sort_order' => (int) $this->input->post('sort_order'),
            'is_active'  => (int) $this->input->post('is_active'),
        );
    }
}