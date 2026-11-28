<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Cms_about extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('cms_about_model');
        $this->load->library('upload');
    }

    public function index()
    {
        $data['title']      = 'Manage About Page';
        $data['active']     = 'cms_about';
        $data['about']      = $this->cms_about_model->get_about();
        $data['foundation'] = $this->cms_about_model->get_cards('foundation');
        $data['process']    = $this->cms_about_model->get_cards('process');
        $data['expertise']  = $this->cms_about_model->get_expertise();
        $data['stats']      = $this->cms_about_model->get_stats();
        $data['tabs']       = $this->cms_about_model->get_tabs();

        $this->render('admin/about/form', $data);
    }

    public function update()
    {
        $about = $this->cms_about_model->get_about();

        $this->form_validation->set_rules('heading', 'Heading', 'trim|required|max_length[200]');
        if ($this->form_validation->run() === FALSE) {
            $this->index();
            return;
        }

        // Main About Image Upload
        $image_path = $about->image_path;
        if (!empty($_FILES['about_image']['name'])) {
            $uploaded = $this->_upload_image('about_image');
            if ($uploaded) {
                $this->_delete_local_file($about->image_path);
                $image_path = $uploaded;
            }
        }

        $about_data = [
            'eyebrow'            => $this->input->post('eyebrow', TRUE),
            'heading'            => $this->input->post('heading', TRUE),
            'description'        => $this->input->post('description', FALSE),
            'tick_points'        => $this->input->post('tick_points', TRUE),
            'image_path'         => $image_path,
            'primary_btn_text'   => $this->input->post('primary_btn_text', TRUE),
            'primary_btn_url'    => $this->input->post('primary_btn_url', TRUE),
            'secondary_btn_text' => $this->input->post('secondary_btn_text', TRUE),
            'secondary_btn_url'  => $this->input->post('secondary_btn_url', TRUE),
            'foundation_eyebrow' => $this->input->post('foundation_eyebrow', TRUE),
            'foundation_heading' => $this->input->post('foundation_heading', TRUE),
            'expertise_eyebrow'  => $this->input->post('expertise_eyebrow', TRUE),
            'expertise_heading'  => $this->input->post('expertise_heading', TRUE),
            'process_eyebrow'    => $this->input->post('process_eyebrow', TRUE),
            'process_heading'    => $this->input->post('process_heading', TRUE),
            'journey_heading'    => $this->input->post('journey_heading', TRUE),
            'journey_tagline'    => $this->input->post('journey_tagline', TRUE),
            'why_eyebrow'        => $this->input->post('why_eyebrow', TRUE),
            'why_heading'        => $this->input->post('why_heading', TRUE),
            'why_subtitle'       => $this->input->post('why_subtitle', TRUE),
        ];

        $foundation = $this->_collect_cards('f_icon', 'f_title', 'f_desc', 'bi-eye');
        $process    = $this->_collect_cards('p_icon', 'p_title', 'p_desc', 'bi-search');
        $expertise  = $this->_collect_expertise();
        $stats      = $this->_collect_stats();
        $tabs       = $this->_collect_tabs();

        $ok = $this->cms_about_model->update_all($about_data, $foundation, $process, $expertise, $stats, $tabs);

        if ($ok) {
            $this->session->set_flashdata('success', 'About page updated successfully.');
        } else {
            $this->session->set_flashdata('error', 'Failed to update About page.');
        }
        redirect('admin/cms_about');
    }

    private function _collect_cards($icon_f, $title_f, $desc_f, $default_icon)
    {
        $titles = $this->input->post($title_f, TRUE);
        if (!is_array($titles)) return [];
        $icons = $this->input->post($icon_f, TRUE) ?: [];
        $descs = $this->input->post($desc_f, TRUE) ?: [];

        $rows = [];
        foreach ($titles as $i => $t) {
            $title = trim((string) $t);
            $desc  = trim((string) ($descs[$i] ?? ''));
            if ($title === '' && $desc === '') continue;
            $rows[] = [
                'icon'        => trim((string) ($icons[$i] ?? $default_icon)) ?: $default_icon,
                'title'       => $title,
                'description' => $desc,
            ];
        }
        return $rows;
    }

    private function _collect_expertise()
    {
        $cats = $this->input->post('exp_category', TRUE);
        if (!is_array($cats)) return [];
        $icons = $this->input->post('exp_icon', TRUE) ?: [];
        $chips = $this->input->post('exp_chips', TRUE) ?: [];

        $rows = [];
        foreach ($cats as $i => $c) {
            $cat = trim((string) $c);
            if ($cat === '') continue;
            $rows[] = [
                'icon'           => trim((string) ($icons[$i] ?? 'bi-code-slash')) ?: 'bi-code-slash',
                'category_title' => $cat,
                'tech_chips'     => trim((string) ($chips[$i] ?? '')),
            ];
        }
        return $rows;
    }

    private function _collect_stats()
    {
        $labels = $this->input->post('stat_label', TRUE);
        if (!is_array($labels)) return [];
        $froms = $this->input->post('stat_from', TRUE) ?: [];
        $tos   = $this->input->post('stat_to', TRUE) ?: [];
        $sufs  = $this->input->post('stat_suffix', TRUE) ?: [];

        $rows = [];
        foreach ($labels as $i => $lbl) {
            $label = trim((string) $lbl);
            if ($label === '') continue;
            $rows[] = [
                'count_from' => (int) ($froms[$i] ?? 0),
                'count_to'   => (int) ($tos[$i] ?? 0),
                'suffix'     => trim((string) ($sufs[$i] ?? '')),
                'label'      => $label,
            ];
        }
        return $rows;
    }

    private function _collect_tabs()
    {
        $tab_titles = $this->input->post('tab_title', TRUE);
        if (!is_array($tab_titles)) return [];
        $eyebrows   = $this->input->post('tab_eyebrow', TRUE) ?: [];
        $headings   = $this->input->post('tab_heading', TRUE) ?: [];
        $descs      = $this->input->post('tab_description', FALSE) ?: [];
        $old_images = $this->input->post('tab_old_image', TRUE) ?: [];
        $btn_texts  = $this->input->post('tab_btn_text', TRUE) ?: [];
        $btn_urls   = $this->input->post('tab_btn_url', TRUE) ?: [];

        $rows = [];
        foreach ($tab_titles as $i => $tt) {
            $tab_title = trim((string) $tt);
            if ($tab_title === '') continue;

            $img_path = trim((string) ($old_images[$i] ?? ''));
            if (!empty($_FILES['tab_image']['name'][$i])) {
                $_FILES['single_tab_img'] = [
                    'name'     => $_FILES['tab_image']['name'][$i],
                    'type'     => $_FILES['tab_image']['type'][$i],
                    'tmp_name' => $_FILES['tab_image']['tmp_name'][$i],
                    'error'    => $_FILES['tab_image']['error'][$i],
                    'size'     => $_FILES['tab_image']['size'][$i],
                ];
                $new_img = $this->_upload_image('single_tab_img');
                if ($new_img) {
                    if ($img_path !== '') {
                        $this->_delete_local_file($img_path);
                    }
                    $img_path = $new_img;
                }
            }

            $rows[] = [
                'tab_title'   => $tab_title,
                'eyebrow'     => trim((string) ($eyebrows[$i] ?? '')),
                'heading'     => trim((string) ($headings[$i] ?? '')),
                'description' => trim((string) ($descs[$i] ?? '')),
                'image_path'  => $img_path,
                'btn_text'    => trim((string) ($btn_texts[$i] ?? 'About Us')),
                'btn_url'     => trim((string) ($btn_urls[$i] ?? 'about')),
            ];
        }
        return $rows;
    }

    private function _upload_image($field)
    {
        $path = './uploads/about/';
        if (!is_dir($path)) {
            @mkdir($path, 0755, true);
        }
        $this->upload->initialize([
            'upload_path'   => $path,
            'allowed_types' => 'jpg|jpeg|png|webp',
            'max_size'      => 5120,
            'encrypt_name'  => TRUE,
        ]);
        if ($this->upload->do_upload($field)) {
            $up = $this->upload->data();
            return 'uploads/about/' . $up['file_name'];
        }
        return null;
    }

    private function _delete_local_file($relative_path)
    {
        $path = trim((string) $relative_path);
        if ($path === '' || strpos($path, 'uploads/') !== 0) {
            return;
        }
        $full = FCPATH . ltrim(str_replace(['..', '\\'], ['', '/'], $path), '/');
        if (is_file($full)) {
            @unlink($full);
        }
    }
}