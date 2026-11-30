<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cms_projects extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('cms_project_model');
        $this->load->library(['upload', 'form_validation']);
        $this->load->helper(['url', 'form', 'security', 'text']);
    }

    public function index()
    {
        $data['title']  = 'Our Projects';
        $data['active'] = 'cms_projects';

        $total_rows = $this->cms_project_model->count_projects();
        $this->pagination->initialize([
            'total_rows' => $total_rows,
            'per_page'   => 10,
            'action'     => base_url('admin/cms_projects'),
            'page_field' => 'page',
            'label'      => 'entries',
        ]);

        $pagination       = $this->pagination->get_data();
        $data['projects'] = $this->cms_project_model->get_projects($pagination['per_page'], $pagination['offset']);
        $data             = array_merge($data, $pagination);

        $this->render('admin/projects/index', $data);
    }

    public function create()
    {
        $data['project']    = null;
        $data['categories'] = $this->cms_project_model->get_active_categories();
        $data['title']      = 'Add Project';
        $data['active']     = 'cms_projects';
        $this->render('admin/projects/form', $data);
    }

    public function store()
    {
        $this->_set_rules();

        if ($this->form_validation->run() === FALSE) {
            $data['project']    = null;
            $data['categories'] = $this->cms_project_model->get_active_categories();
            $data['title']      = 'Add Project';
            $data['active']     = 'cms_projects';
            $this->render('admin/projects/form', $data);
            return;
        }

        $main_upload = $this->_upload_single_image('image_file', null);
        if ($main_upload === FALSE) {
            redirect('admin/cms_projects/create');
        }

        $gallery_upload = $this->_upload_gallery_images('gallery_files', null);
        if ($gallery_upload === FALSE) {
            if ($main_upload['uploaded'] && !empty($main_upload['path'])) {
                $this->_delete_local_file($main_upload['path']);
            }
            redirect('admin/cms_projects/create');
        }

        $payload = $this->_build_payload($main_upload['path'], $gallery_upload['data']);
        $saved   = $this->cms_project_model->insert_project($payload);

        if ($saved) {
            $this->session->set_flashdata('success', 'Project added successfully.');
            redirect('admin/cms_projects');
        } else {
            $db_err = $this->db->error();
            $this->session->set_flashdata('error', 'Save হয়নি! কারণ: ' . ($db_err['message'] ?? 'Database error'));
            redirect('admin/cms_projects/create');
        }
    }

    public function edit($id)
    {
        $project = $this->cms_project_model->get_project_by_id($id);
        if (!$project) {
            show_404();
        }

        $data['project']    = $project;
        $data['categories'] = $this->cms_project_model->get_active_categories();
        $data['title']      = 'Edit Project';
        $data['active']     = 'cms_projects';
        $this->render('admin/projects/form', $data);
    }

    public function update($id)
    {
        $project = $this->cms_project_model->get_project_by_id($id);
        if (!$project) {
            show_404();
        }

        $this->_set_rules();

        if ($this->form_validation->run() === FALSE) {
            $data['project']    = $project;
            $data['categories'] = $this->cms_project_model->get_active_categories();
            $data['title']      = 'Edit Project';
            $data['active']     = 'cms_projects';
            $this->render('admin/projects/form', $data);
            return;
        }

        $main_upload = $this->_upload_single_image('image_file', $project->image);
        if ($main_upload === FALSE) {
            redirect('admin/cms_projects/edit/' . $id);
        }

        $gallery_upload = $this->_upload_gallery_images('gallery_files', $project->gallery_images ?? null);
        if ($gallery_upload === FALSE) {
            if ($main_upload['uploaded'] && !empty($main_upload['path']) && $main_upload['path'] !== $project->image) {
                $this->_delete_local_file($main_upload['path']);
            }
            redirect('admin/cms_projects/edit/' . $id);
        }

        if ($main_upload['uploaded'] && !empty($project->image) && $project->image !== $main_upload['path']) {
            $this->_delete_local_file($project->image);
        }

        if ($gallery_upload['uploaded'] && !empty($project->gallery_images)) {
            $this->_delete_gallery_files($project->gallery_images);
        }

        $payload = $this->_build_payload($main_upload['path'], $gallery_upload['data'], $id);
        $updated = $this->cms_project_model->update_project($id, $payload);

        if ($updated) {
            $this->session->set_flashdata('success', 'Project updated successfully.');
            redirect('admin/cms_projects');
        } else {
            $db_err = $this->db->error();
            $this->session->set_flashdata('error', 'Update হয়নি! কারণ: ' . ($db_err['message'] ?? 'Database error'));
            redirect('admin/cms_projects/edit/' . $id);
        }
    }

    public function delete($id)
    {
        $project = $this->cms_project_model->get_project_by_id($id);
        if (!$project) {
            show_404();
        }

        if (!empty($project->image)) {
            $this->_delete_local_file($project->image);
        }

        if (!empty($project->gallery_images)) {
            $this->_delete_gallery_files($project->gallery_images);
        }

        $this->cms_project_model->delete_project($id);
        $this->session->set_flashdata('success', 'Project and images deleted successfully.');
        redirect('admin/cms_projects');
    }

    public function _check_valid_category($category_id)
    {
        if (!$this->cms_project_model->category_exists($category_id)) {
            $this->form_validation->set_message('_check_valid_category', 'Please select a valid {field}.');
            return FALSE;
        }
        return TRUE;
    }

    private function _build_payload($image_path, $gallery_json, $exclude_id = null)
    {
        $title  = $this->input->post('title', TRUE);
        $status = $this->input->post('status', TRUE) === 'done' ? 'done' : 'running';
        $prog   = $this->input->post('progress', TRUE);

        return [
            'category_id'       => (int) $this->input->post('category_id', TRUE),
            'title'             => $title,
            'slug'              => $this->_make_unique_slug($title, $this->input->post('slug', TRUE), $exclude_id),
            'short_description' => $this->input->post('short_description', TRUE) ?: null,
            'description'       => $this->input->post('description', FALSE) ?: null,
            'highlights'        => $this->input->post('highlights', TRUE) ?: null,
            'image'             => $image_path,
            'gallery_images'    => $gallery_json,
            'status'            => $status,
            'client'            => $this->input->post('client', TRUE),
            'location'          => $this->input->post('location', TRUE),
            'quantity'          => $this->input->post('quantity', TRUE),
            'contract_value'    => $this->input->post('contract_value', TRUE),
            'duration'          => $this->input->post('duration', TRUE),
            'progress'          => ($status === 'running' && $prog !== '' && $prog !== null)
                ? max(0, min(100, (int) $prog))
                : null,
            'sort_order'        => (int) $this->input->post('sort_order', TRUE),
            'is_active'         => (int) $this->input->post('is_active', TRUE),
        ];
    }

    private function _set_rules()
    {
        $this->form_validation->set_rules('title', 'Project Title', 'trim|required|max_length[255]');
        $this->form_validation->set_rules('category_id', 'Category', 'trim|required|integer|callback__check_valid_category');
        $this->form_validation->set_rules('status', 'Project Status', 'trim|required|in_list[done,running]');
        $this->form_validation->set_rules('client', 'Client', 'trim|required|max_length[150]');
        $this->form_validation->set_rules('location', 'Location', 'trim|required|max_length[150]');
        $this->form_validation->set_rules('quantity', 'Quantity', 'trim|required|max_length[100]');
        $this->form_validation->set_rules('contract_value', 'Contract Value', 'trim|required|max_length[100]');
        $this->form_validation->set_rules('duration', 'Duration', 'trim|required|max_length[100]');
        $this->form_validation->set_rules('progress', 'Progress', 'trim|integer|greater_than_equal_to[0]|less_than_equal_to[100]');
        $this->form_validation->set_rules('sort_order', 'Sort Order', 'trim|integer');
    }

    private function _upload_single_image($field_name, $existing_path)
    {
        if (empty($_FILES[$field_name]['name'])) {
            return [
                'path'     => $existing_path,
                'uploaded' => false,
            ];
        }

        $upload_dir = './uploads/projects/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, TRUE);
        }

        $this->upload->initialize([
            'upload_path'   => $upload_dir,
            'allowed_types' => 'jpg|jpeg|png|webp|svg',
            'max_size'      => 4096,
            'encrypt_name'  => TRUE,
        ]);

        if (!$this->upload->do_upload($field_name)) {
            $this->session->set_flashdata('error', $this->upload->display_errors('', ''));
            return FALSE;
        }

        $up = $this->upload->data();
        return [
            'path'     => 'uploads/projects/' . $up['file_name'],
            'uploaded' => true,
        ];
    }

    private function _upload_gallery_images($field_name, $existing_gallery)
    {
        if (empty($_FILES[$field_name]['name']) || !is_array($_FILES[$field_name]['name'])) {
            return [
                'data'     => $existing_gallery,
                'uploaded' => false,
            ];
        }

        $has_any_file = false;
        foreach ($_FILES[$field_name]['name'] as $fname) {
            if (!empty($fname)) {
                $has_any_file = true;
                break;
            }
        }

        if (!$has_any_file) {
            return [
                'data'     => $existing_gallery,
                'uploaded' => false,
            ];
        }

        $upload_dir = './uploads/projects/gallery/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, TRUE);
        }

        $saved_paths = [];
        $files = $_FILES[$field_name];
        $count = count($files['name']);

        for ($i = 0; $i < $count; $i++) {
            if (empty($files['name'][$i])) {
                continue;
            }

            $_FILES['single_gallery_item'] = [
                'name'     => $files['name'][$i],
                'type'     => $files['type'][$i],
                'tmp_name' => $files['tmp_name'][$i],
                'error'    => $files['error'][$i],
                'size'     => $files['size'][$i],
            ];

            $this->upload->initialize([
                'upload_path'   => $upload_dir,
                'allowed_types' => 'jpg|jpeg|png|webp|svg',
                'max_size'      => 4096,
                'encrypt_name'  => TRUE,
            ]);

            if (!$this->upload->do_upload('single_gallery_item')) {
                foreach ($saved_paths as $p) {
                    $this->_delete_local_file($p);
                }
                unset($_FILES['single_gallery_item']);
                $this->session->set_flashdata('error', $this->upload->display_errors('', ''));
                return FALSE;
            }

            $up = $this->upload->data();
            $saved_paths[] = 'uploads/projects/gallery/' . $up['file_name'];
        }

        unset($_FILES['single_gallery_item']);

        if (empty($saved_paths)) {
            return [
                'data'     => $existing_gallery,
                'uploaded' => false,
            ];
        }

        return [
            'data'     => json_encode($saved_paths),
            'uploaded' => true,
        ];
    }

    private function _delete_gallery_files($gallery_data)
    {
        if (empty($gallery_data)) {
            return;
        }

        $decoded = json_decode($gallery_data, TRUE);
        $items   = is_array($decoded) ? $decoded : explode(',', (string) $gallery_data);

        foreach ($items as $path) {
            $this->_delete_local_file($path);
        }
    }

private function _make_unique_slug($title, $custom_slug = '', $exclude_id = null)
{
    $raw = trim((string) $custom_slug);


    if ($raw !== '') {
        $slug = url_title(convert_accented_characters($raw), '-', TRUE);
        if ($slug !== '') {
            $candidate = $slug;
            $counter   = 1;
            while ($this->cms_project_model->slug_exists($candidate, $exclude_id)) {
                $candidate = $slug . '-' . $counter;
                $counter++;
            }
            return $candidate;
        }
    }


    $ascii_part = preg_replace('/[^a-zA-Z0-9]+/', '-', (string) $title);
    $ascii_slug = trim(strtolower((string) $ascii_part), '-');

    do {
        $code = (string) random_int(100000, 999999);
        $candidate = ($ascii_slug !== '') ? ($ascii_slug . '-' . $code) : $code;
    } while ($this->cms_project_model->slug_exists($candidate, $exclude_id));

    return $candidate;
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