<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Cms_pages extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('cms_page_model');
        $this->load->library('upload');
    }

    public function index()
    {
        $data['title'] = 'CMS Pages';
        $data['active'] = 'cms_pages';
        $total_rows = $this->cms_page_model->count_pages();
        $this->pagination->initialize([
            "total_rows" => $total_rows,
            "per_page"   => 10,
            "action"     => base_url("admin/cms_pages"),
            "page_field" => "page",
            "label"      => "entries",
        ]);
        $pagination = $this->pagination->get_data();
        $data["allPdt"] = $this->cms_page_model->get_pages(
            $pagination["per_page"],
            $pagination["offset"]
        );
        $data = array_merge($data, $pagination);
        $this->render('admin/pages/index', $data);
    }

    public function create()
    {
        $data['page'] = null;
        $data['page_cards'] = [];
        $data['page_highlights'] = [];
        $data['title'] = 'Create New Page';
        $data['active'] = 'cms_pages';
        $data['all_pages'] = $this->cms_page_model->get_all_pages();
        $this->render('admin/pages/form', $data);
    }

    public function store()
    {
        $this->form_validation->set_rules('title', 'Title', 'trim|required|max_length[255]');
        $this->form_validation->set_rules('slug', 'Slug', 'trim|max_length[255]');

        if ($this->form_validation->run() === FALSE) {
            $data['page'] = null;
            $data['page_cards'] = [];
            $data['page_highlights'] = [];
            $data['title'] = 'Create New Page';
            $data['active'] = 'cms_pages';
            $data['all_pages'] = $this->cms_page_model->get_all_pages();
            $this->render('admin/pages/form', $data);
            return;
        }

        $title = $this->input->post('title', TRUE);
        $raw_slug = $this->input->post('slug', TRUE);
        $slug = $this->cms_page_model->generate_unique_slug(!empty($raw_slug) ? $raw_slug : $title);

        $banner_image = $this->_upload_single_file('banner_file', './uploads/pages/', 'uploads/pages/', 'jpg|jpeg|png|webp', 5120, 'admin/cms_pages/create');
        $file_path    = $this->_upload_single_file('attachment_file', './uploads/pages/files/', 'uploads/pages/files/', 'pdf|doc|docx|xls|xlsx|ppt|pptx|zip', 10240, 'admin/cms_pages/create');
        $gallery_list = $this->_upload_gallery_files();

        $related_ids = $this->input->post('related_page_ids', TRUE);
        $related_ids = is_array($related_ids) ? array_values(array_map('intval', $related_ids)) : [];

        $page_data = [
            'title'            => $title,
            'subtitle'         => $this->input->post('subtitle', TRUE),
            'slug'             => $slug,
            'category_name'    => $this->input->post('category_name', TRUE),
            'author_name'      => $this->input->post('author_name', TRUE),
            'banner_image'     => $banner_image,
            'content_title'    => $this->input->post('content_title', TRUE),
            'content'          => $this->input->post('content', FALSE),
            'gallery_images'   => !empty($gallery_list) ? json_encode($gallery_list) : null,
            'file'             => $file_path,
            'related_position' => $this->input->post('related_position', TRUE) ?: 'none',
            'related_page_ids' => !empty($related_ids) ? json_encode($related_ids) : null,
            'status'           => (int) $this->input->post('status', TRUE),
        ];

        $saved = $this->cms_page_model->insert_page_with_items(
            $page_data,
            $this->_collect_cards_from_post(),
            $this->_collect_highlights_from_post()
        );

        if ($saved) {
            $this->session->set_flashdata('success', 'Page inserted successfully.');
            redirect('admin/cms_pages');
        }

        $db_err = $this->db->error();
        $this->session->set_flashdata('error', 'Save হয়নি! কারণ: ' . ($db_err['message'] ?? 'Database insert failed.'));
        redirect('admin/cms_pages/create');
    }

    public function edit($id)
    {
        $page = $this->cms_page_model->get_page_by_id($id);
        if (!$page) {
            show_404();
        }
        $data['page'] = $page;
        $data['page_cards'] = $this->cms_page_model->get_cards_by_page_id($id);
        $data['page_highlights'] = $this->cms_page_model->get_highlights_by_page_id($id);
        $data['all_pages'] = $this->cms_page_model->get_all_pages();
        $data['title'] = 'Edit Page';
        $data['active'] = 'cms_pages';
        $this->render('admin/pages/form', $data);
    }

    public function update($id)
    {
        $page = $this->cms_page_model->get_page_by_id($id);
        if (!$page) {
            show_404();
        }

        $this->form_validation->set_rules('title', 'Title', 'trim|required|max_length[255]');
        $this->form_validation->set_rules('slug', 'Slug', 'trim|max_length[255]');

        if ($this->form_validation->run() === FALSE) {
            $data['page'] = $page;
            $data['page_cards'] = $this->cms_page_model->get_cards_by_page_id($id);
            $data['page_highlights'] = $this->cms_page_model->get_highlights_by_page_id($id);
            $data['all_pages'] = $this->cms_page_model->get_all_pages();
            $data['title'] = 'Edit Page';
            $data['active'] = 'cms_pages';
            $this->render('admin/pages/form', $data);
            return;
        }

        $title = $this->input->post('title', TRUE);
        $raw_slug = $this->input->post('slug', TRUE);
        $slug = $this->cms_page_model->generate_unique_slug(!empty($raw_slug) ? $raw_slug : $title, $id);

        // Banner
        $banner_image = $page->banner_image;
        $new_banner = $this->_upload_single_file('banner_file', './uploads/pages/', 'uploads/pages/', 'jpg|jpeg|png|webp', 5120, 'admin/cms_pages/edit/' . $id);
        if (!empty($new_banner)) {
            if (!empty($page->banner_image)) {
                $this->_delete_local_file($page->banner_image);
            }
            $banner_image = $new_banner;
        }

        // Attachment
        $file_path = $page->file;
        $new_file = $this->_upload_single_file('attachment_file', './uploads/pages/files/', 'uploads/pages/files/', 'pdf|doc|docx|xls|xlsx|ppt|pptx|zip', 10240, 'admin/cms_pages/edit/' . $id);
        if (!empty($new_file)) {
            if (!empty($page->file)) {
                $this->_delete_local_file($page->file);
            }
            $file_path = $new_file;
        }

        // Gallery (নতুন ফাইল দিলে পুরনোটি রিপ্লেস হবে, না দিলে পুরনোটিই থাকবে)
        $old_gallery = [];
        if (!empty($page->gallery_images)) {
            $decoded_old = json_decode($page->gallery_images, true);
            if (is_array($decoded_old)) {
                $old_gallery = $decoded_old;
            }
        }
        $new_gallery = $this->_upload_gallery_files();
        if (!empty($new_gallery)) {
            foreach ($old_gallery as $old_img) {
                $this->_delete_local_file($old_img);
            }
            $gallery_list = $new_gallery;
        } else {
            $gallery_list = $old_gallery;
        }

        $related_ids = $this->input->post('related_page_ids', TRUE);
        $related_ids = is_array($related_ids) ? array_values(array_map('intval', $related_ids)) : [];

        $page_data = [
            'title'            => $title,
            'subtitle'         => $this->input->post('subtitle', TRUE),
            'slug'             => $slug,
            'category_name'    => $this->input->post('category_name', TRUE),
            'author_name'      => $this->input->post('author_name', TRUE),
            'banner_image'     => $banner_image,
            'content_title'    => $this->input->post('content_title', TRUE),
            'content'          => $this->input->post('content', FALSE),
            'gallery_images'   => !empty($gallery_list) ? json_encode($gallery_list) : null,
            'file'             => $file_path,
            'related_position' => $this->input->post('related_position', TRUE) ?: 'none',
            'related_page_ids' => !empty($related_ids) ? json_encode($related_ids) : null,
            'status'           => (int) $this->input->post('status', TRUE),
        ];

        $this->cms_page_model->update_page_with_items(
            $id,
            $page_data,
            $this->_collect_cards_from_post(),
            $this->_collect_highlights_from_post()
        );

        $this->session->set_flashdata('success', 'Page updated successfully.');
        redirect('admin/cms_pages');
    }

    public function delete($id)
    {
        $page = $this->cms_page_model->get_page_by_id($id);
        if (!$page) {
            show_404();
        }

        if (!empty($page->banner_image)) {
            $this->_delete_local_file($page->banner_image);
        }
        if (!empty($page->file)) {
            $this->_delete_local_file($page->file);
        }
        if (!empty($page->gallery_images)) {
            $gallery_arr = json_decode($page->gallery_images, true);
            if (is_array($gallery_arr)) {
                foreach ($gallery_arr as $g_img) {
                    $this->_delete_local_file($g_img);
                }
            }
        }

        $this->cms_page_model->delete_page($id);
        $this->session->set_flashdata('success', 'Page and related files deleted successfully.');
        redirect('admin/cms_pages');
    }

    private function _upload_single_file($field, $upload_path, $db_prefix, $allowed_types, $max_size, $redirect_to)
    {
        if (empty($_FILES[$field]['name'])) {
            return null;
        }
        if (!is_dir($upload_path)) {
            @mkdir($upload_path, 0755, true);
        }
        $config = [
            'upload_path'   => $upload_path,
            'allowed_types' => $allowed_types,
            'max_size'      => $max_size,
            'encrypt_name'  => TRUE,
        ];
        $this->upload->initialize($config);
        if ($this->upload->do_upload($field)) {
            $up = $this->upload->data();
            return rtrim($db_prefix, '/') . '/' . $up['file_name'];
        }
        $this->session->set_flashdata('error', $this->upload->display_errors('', ''));
        redirect($redirect_to);
        return null;
    }

    private function _upload_gallery_files()
    {
        if (empty($_FILES['gallery_files']['name'][0])) {
            return [];
        }
        $upload_path = './uploads/pages/gallery/';
        if (!is_dir($upload_path)) {
            @mkdir($upload_path, 0755, true);
        }
        $uploaded = [];
        $count = count($_FILES['gallery_files']['name']);
        for ($i = 0; $i < $count; $i++) {
            if (empty($_FILES['gallery_files']['name'][$i])) {
                continue;
            }
            $_FILES['single_gallery'] = [
                'name'     => $_FILES['gallery_files']['name'][$i],
                'type'     => $_FILES['gallery_files']['type'][$i],
                'tmp_name' => $_FILES['gallery_files']['tmp_name'][$i],
                'error'    => $_FILES['gallery_files']['error'][$i],
                'size'     => $_FILES['gallery_files']['size'][$i],
            ];
            $this->upload->initialize([
                'upload_path'   => $upload_path,
                'allowed_types' => 'jpg|jpeg|png|webp',
                'max_size'      => 5120,
                'encrypt_name'  => TRUE,
            ]);
            if ($this->upload->do_upload('single_gallery')) {
                $up = $this->upload->data();
                $uploaded[] = 'uploads/pages/gallery/' . $up['file_name'];
            }
        }
        return $uploaded;
    }

    private function _collect_cards_from_post()
    {
        $titles = $this->input->post('card_title', TRUE);
        if (!is_array($titles)) {
            return [];
        }
        $icons = $this->input->post('card_icon', TRUE) ?: [];
        $descs = $this->input->post('card_description', TRUE) ?: [];
        $urls  = $this->input->post('card_link_url', TRUE) ?: [];

        $rows = [];
        foreach ($titles as $i => $title) {
            $t = trim((string) $title);
            $d = trim((string) ($descs[$i] ?? ''));
            if ($t === '' && $d === '') {
                continue;
            }
            $rows[] = [
                'icon'        => trim((string) ($icons[$i] ?? 'bi-check2-square')) ?: 'bi-check2-square',
                'title'       => $t,
                'description' => $d,
                'link_url'    => trim((string) ($urls[$i] ?? '')) ?: '',
            ];
        }
        return $rows;
    }

    private function _collect_highlights_from_post()
    {
        $texts = $this->input->post('highlight_text', TRUE);
        if (!is_array($texts)) {
            return [];
        }
        $icons = $this->input->post('highlight_icon', TRUE) ?: [];

        $rows = [];
        foreach ($texts as $i => $txt) {
            $p = trim((string) $txt);
            if ($p === '') {
                continue;
            }
            $rows[] = [
                'icon'       => trim((string) ($icons[$i] ?? 'bi-check-circle-fill')) ?: 'bi-check-circle-fill',
                'point_text' => $p,
            ];
        }
        return $rows;
    }

    private function _delete_local_file($relative_path)
    {
        $path = trim((string) $relative_path);
        if ($path === '' || preg_match('/^(https?:\/\/|\/\/)/i', $path)) {
            return;
        }
        $clean_path = ltrim(str_replace(['..', '\\'], ['', '/'], $path), '/');
        $full_path = FCPATH . $clean_path;
        if (is_file($full_path) && file_exists($full_path)) {
            @unlink($full_path);
        }
    }
}