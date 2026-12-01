<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cms_work_types extends Admin_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->database();
        $this->load->helper(['url', 'form']);
        $this->load->library(['form_validation', 'session']);
    }

    public function index($type = null, $id = null)
    {
             $data['title']  = 'Our Service';
        $data['active'] = 'cms_service';
        $data['edit_type'] = $type;
        $data['edit_row']  = null;
        $data['edit_items_text'] = '';

        if ($type && $id) {
            $id = (int) $id;
            if ($type === 'service') {
                $row = $this->db->get_where('services', ['id' => $id])->row();
                if ($row) {
                    $data['edit_row'] = $row;
                    $items = $this->db->order_by('sort_order', 'ASC')
                        ->get_where('service_items', ['service_id' => $id])
                        ->result();
                    $titles = array_map(function($i) { return $i->title; }, $items);
                    $data['edit_items_text'] = implode("\n", $titles);
                }
            } elseif ($type === 'equipment') {
                $data['edit_row'] = $this->db->get_where('equipment', ['id' => $id])->row();
            } elseif ($type === 'step') {
                $data['edit_row'] = $this->db->get_where('work_steps', ['id' => $id])->row();
            }
        }

        // Lists
        $services = $this->db->order_by('sort_order', 'ASC')->order_by('id', 'ASC')->get('services')->result();
        foreach ($services as $srv) {
            $srv->items = $this->db->order_by('sort_order', 'ASC')
                ->get_where('service_items', ['service_id' => $srv->id])
                ->result();
        }

        $data['services']  = $services;
        $data['equipment'] = $this->db->order_by('sort_order', 'ASC')->order_by('id', 'ASC')->get('equipment')->result();
        $data['steps']     = $this->db->order_by('sort_order', 'ASC')->order_by('id', 'ASC')->get('work_steps')->result();

        // Combine into unified list for table display
        $rows = [];
        foreach ($data['services'] as $s) {
            $rows[] = (object)[
                'id'        => $s->id,
                'type'      => 'service',
                'type_label'=> 'Service',
                'badge_cls' => 'primary',
                'title'     => $s->title,
                'sub'       => $s->description,
                'meta'      => count($s->items) . ' points',
                'icon'      => $s->icon,
                'image'     => $s->image,
                'sort_order'=> $s->sort_order,
            ];
        }
        foreach ($data['equipment'] as $e) {
            $rows[] = (object)[
                'id'        => $e->id,
                'type'      => 'equipment',
                'type_label'=> 'Equipment',
                'badge_cls' => 'warning',
                'title'     => $e->name,
                'sub'       => $e->work_type,
                'meta'      => 'Qty: ' . $e->qty,
                'icon'      => $e->icon,
                'image'     => '',
                'sort_order'=> $e->sort_order,
            ];
        }
        foreach ($data['steps'] as $st) {
            $rows[] = (object)[
                'id'        => $st->id,
                'type'      => 'step',
                'type_label'=> 'Process Step',
                'badge_cls' => 'success',
                'title'     => $st->step_no . '. ' . $st->title,
                'sub'       => $st->description,
                'meta'      => 'Step #' . $st->step_no,
                'icon'      => '',
                'image'     => '',
                'sort_order'=> $st->sort_order,
            ];
        }

        $data['all_rows'] = $rows;
   $this->render('admin/cms_work_types', $data);
       
    }

    private function _upload_image($field_name)
    {
        if (empty($_FILES[$field_name]['name'])) {
            return null;
        }

        $upload_path = FCPATH . 'uploads/work_types/';
        if (!is_dir($upload_path)) {
            mkdir($upload_path, 0755, true);
        }

        $config = [
            'upload_path'   => $upload_path,
            'allowed_types' => 'jpg|jpeg|png|webp|svg',
            'max_size'      => 2048,
            'encrypt_name'  => TRUE,
        ];

        $this->load->library('upload', $config);
        $this->upload->initialize($config);

        if ($this->upload->do_upload($field_name)) {
            $up = $this->upload->data();
            return 'uploads/work_types/' . $up['file_name'];
        }

        $this->session->set_flashdata('error', $this->upload->display_errors('', ''));
        return false;
    }

    public function save_service($id = null)
    {
        $this->form_validation->set_rules('title', 'Service Title', 'required|trim');
        if (!$this->form_validation->run()) {
            $this->session->set_flashdata('error', validation_errors('<div>', '</div>'));
            redirect('admin/cms_work_types');
        }

        $id = $id ? (int) $id : null;
        $existing = $id ? $this->db->get_where('services', ['id' => $id])->row() : null;

        $uploaded = $this->_upload_image('image_file');
        if ($uploaded === false) {
            redirect('admin/cms_work_types');
        }

        $slug = trim((string) $this->input->post('slug'));
        if ($slug === '') {
            $slug = url_title(convert_accented_characters($this->input->post('title')), '-', TRUE);
            if ($slug === '') {
                $slug = 'service-' . time();
            }
        }

        $payload = [
            'slug'         => $slug,
            'title'        => $this->input->post('title', TRUE),
            'description'  => $this->input->post('description', TRUE),
            'icon'         => $this->input->post('icon', TRUE),
            'image'        => $uploaded ?: ($existing->image ?? ''),
            'project_link' => $this->input->post('project_link', TRUE),
            'bg_soft'      => $this->input->post('bg_soft') ? 1 : 0,
            'img_right'    => $this->input->post('img_right') ? 1 : 0,
            'sort_order'   => (int) $this->input->post('sort_order'),
        ];

        if ($existing) {
            $this->db->where('id', $id)->update('services', $payload);
            $service_id = $id;
            $this->db->where('service_id', $service_id)->delete('service_items');
        } else {
            $this->db->insert('services', $payload);
            $service_id = $this->db->insert_id();
        }

        // Save checklist items (one per line)
        $raw_items = preg_split('/\r\n|\r|\n/', (string) $this->input->post('items_text'));
        $order = 1;
        foreach ($raw_items as $line) {
            $line = trim($line);
            if ($line !== '') {
                $this->db->insert('service_items', [
                    'service_id' => $service_id,
                    'title'      => $line,
                    'sort_order' => $order++,
                ]);
            }
        }

        $this->session->set_flashdata('success', $existing ? 'Service updated.' : 'Service added.');
        redirect('admin/cms_work_types');
    }

    public function save_equipment($id = null)
    {
        $this->form_validation->set_rules('name', 'Equipment Name', 'required|trim');
        $this->form_validation->set_rules('qty', 'Quantity', 'required|trim');
        if (!$this->form_validation->run()) {
            $this->session->set_flashdata('error', validation_errors('<div>', '</div>'));
            redirect('admin/cms_work_types');
        }

        $id = $id ? (int) $id : null;
        $payload = [
            'name'       => $this->input->post('name', TRUE),
            'work_type'  => $this->input->post('work_type', TRUE),
            'qty'        => $this->input->post('qty', TRUE),
            'icon'       => $this->input->post('icon', TRUE),
            'sort_order' => (int) $this->input->post('sort_order'),
        ];

        if ($id) {
            $this->db->where('id', $id)->update('equipment', $payload);
            $this->session->set_flashdata('success', 'Equipment updated.');
        } else {
            $this->db->insert('equipment', $payload);
            $this->session->set_flashdata('success', 'Equipment added.');
        }

        redirect('admin/cms_work_types');
    }

    public function save_step($id = null)
    {
        $this->form_validation->set_rules('step_no', 'Step No', 'required|trim');
        $this->form_validation->set_rules('title', 'Step Title', 'required|trim');
        if (!$this->form_validation->run()) {
            $this->session->set_flashdata('error', validation_errors('<div>', '</div>'));
            redirect('admin/cms_work_types');
        }

        $id = $id ? (int) $id : null;
        $payload = [
            'step_no'     => $this->input->post('step_no', TRUE),
            'title'       => $this->input->post('title', TRUE),
            'description' => $this->input->post('description', TRUE),
            'sort_order'  => (int) $this->input->post('sort_order'),
        ];

        if ($id) {
            $this->db->where('id', $id)->update('work_steps', $payload);
            $this->session->set_flashdata('success', 'Work step updated.');
        } else {
            $this->db->insert('work_steps', $payload);
            $this->session->set_flashdata('success', 'Work step added.');
        }

        redirect('admin/cms_work_types');
    }

    public function delete($type, $id)
    {
        $id = (int) $id;
        if ($type === 'service') {
            $this->db->where('id', $id)->delete('services');
        } elseif ($type === 'equipment') {
            $this->db->where('id', $id)->delete('equipment');
        } elseif ($type === 'step') {
            $this->db->where('id', $id)->delete('work_steps');
        }

        $this->session->set_flashdata('success', 'Item deleted.');
        redirect('admin/cms_work_types');
    }
}