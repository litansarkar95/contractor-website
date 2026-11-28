<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cms_legal extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
         $this->load->model('cms_client_model');
        $this->load->library(['upload', 'form_validation']);
    }

   public function index()
{
    $data = array();
    $data['active'] = "cms_legal";
    $data['title']  = "CMS Legal Documents List";

    $total_rows = $this->cms_client_model->count_filtered_docs();
    $this->pagination->initialize([
        "total_rows" => $total_rows,
        "per_page"   => 10,
        "action"     => base_url("admin/cms_legal"),
        "page_field" => "page",
        "label"      => "entries",
    ]);

    $pagination = $this->pagination->get_data();
    $data["allDocs"] = $this->cms_client_model->get_docs(
        $pagination["per_page"],
        $pagination["offset"]
    );
    $data = array_merge($data, $pagination);

    $this->render('admin/cms_legal/index', $data);
}

    public function create()
    {
            $data = array();
        $data['active'] = "cms_legal";
        $data['title']  = "CMS Legal Documents List";
        $data['doc'] = null;
        $data['sections'] = array();
         $this->render('admin/cms_legal/form', $data);
       
    }

    public function store()
    {
        $this->_set_rules();

        if ($this->form_validation->run() === FALSE) {
            $data['doc'] = null;
            $data['sections'] = $this->_post_sections_to_objects();
            $this->load->view('admin/cms_legal/form', $data);
            return;
        }

        $banner_path = $this->_resolve_banner_image('images/banner-legal.jpg');

        $doc_data = array(
            'slug'         => url_title($this->input->post('slug', TRUE), '-', TRUE),
            'title'        => $this->input->post('title', TRUE),
            'subtitle'     => $this->input->post('subtitle', TRUE),
            'banner_image' => $banner_path,
            'last_updated' => $this->input->post('last_updated', TRUE),
            'is_active'    => (int) $this->input->post('is_active')
        );

        $this->db->insert('legal_documents', $doc_data);
        $doc_id = (int) $this->db->insert_id();

        $this->_save_sections($doc_id, $this->input->post('sections'));

        redirect('admin/cms_legal');
    }

    public function edit($id)
    {
         $data = array();
        $data['active'] = "cms_legal";
        $data['title']  = "CMS Legal Documents List";

  
        $id = (int) $id;
        $doc = $this->db->get_where('legal_documents', array('id' => $id))->row();
        if (!$doc) {
            show_404();
        }

        $sections = $this->db
            ->where('document_id', $id)
            ->order_by('section_number', 'ASC')
            ->get('legal_sections')
            ->result();

        $data['doc'] = $doc;
        $data['sections'] = $sections;
        $this->render('admin/cms_legal/form', $data);
    }

    public function update($id)
    {
        $id = (int) $id;
        $doc = $this->db->get_where('legal_documents', array('id' => $id))->row();
        if (!$doc) {
            show_404();
        }

        $this->_set_rules();

        if ($this->form_validation->run() === FALSE) {
            $data['doc'] = $doc;
            $data['sections'] = $this->_post_sections_to_objects();
            $this->load->view('admin/cms_legal/form', $data);
            return;
        }

        $fallback = !empty($doc->banner_image) ? $doc->banner_image : 'images/banner-legal.jpg';
        $banner_path = $this->_resolve_banner_image($fallback);

        $doc_data = array(
            'slug'         => url_title($this->input->post('slug', TRUE), '-', TRUE),
            'title'        => $this->input->post('title', TRUE),
            'subtitle'     => $this->input->post('subtitle', TRUE),
            'banner_image' => $banner_path,
            'last_updated' => $this->input->post('last_updated', TRUE),
            'is_active'    => (int) $this->input->post('is_active')
        );

        $this->db->where('id', $id)->update('legal_documents', $doc_data);

        // পুরনো সেকশন মুছে নতুনগুলো সেভ করা
        $this->db->where('document_id', $id)->delete('legal_sections');
        $this->_save_sections($id, $this->input->post('sections'));

        redirect('admin/cms_legal');
    }

    private function _set_rules()
    {
        $this->form_validation->set_rules('title', 'Document Title', 'required|trim|max_length[255]');
        $this->form_validation->set_rules('slug', 'Slug', 'required|trim|max_length[100]');
        $this->form_validation->set_rules('last_updated', 'Last Updated Date', 'required|trim');
    }

    private function _resolve_banner_image($default_path)
    {
        $manual_path = trim((string) $this->input->post('banner_image', TRUE));

        if (!empty($_FILES['banner_file']['name'])) {
            $upload_path = './images/';
            if (!is_dir($upload_path)) {
                @mkdir($upload_path, 0755, TRUE);
            }

            $config = array(
                'upload_path'   => $upload_path,
                'allowed_types' => 'jpg|jpeg|png|webp|gif',
                'max_size'      => 2048,
                'encrypt_name'  => TRUE
            );

            $this->upload->initialize($config);
            if ($this->upload->do_upload('banner_file')) {
                $uploaded = $this->upload->data();
                return 'images/' . $uploaded['file_name'];
            }
        }

        return $manual_path !== '' ? $manual_path : $default_path;
    }

    private function _save_sections($doc_id, $sections)
    {
        if (!is_array($sections)) {
            return;
        }

        foreach ($sections as $sec) {
            $heading = trim((string) ($sec['heading'] ?? ''));
            if ($heading === '') {
                continue;
            }

            $body_html = trim((string) ($sec['body_html'] ?? ''));
            $raw_lines = preg_split('/\r\n|\r|\n/', (string) ($sec['bullet_lines'] ?? ''));
            $bullets = array_values(array_filter(array_map('trim', $raw_lines), function ($v) {
                return $v !== '';
            }));

            $this->db->insert('legal_sections', array(
                'document_id'    => (int) $doc_id,
                'section_number' => (int) ($sec['section_number'] ?? 1),
                'heading'        => $heading,
                'body_html'      => $body_html !== '' ? $body_html : NULL,
                'bullet_points'  => !empty($bullets) ? json_encode($bullets, JSON_UNESCAPED_UNICODE) : NULL
            ));
        }
    }

    private function _post_sections_to_objects()
    {
        $sections = $this->input->post('sections');
        $out = array();
        if (is_array($sections)) {
            foreach ($sections as $sec) {
                $out[] = (object) $sec;
            }
        }
        return $out;
    }
}