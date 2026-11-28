<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cms_menu extends Admin_Controller {

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Cms_menu_model', 'menu_model');

    }

public function index()
{



    $data = array();
    $data['active'] = "cms_menu";
    $data['title'] = "CMS Menu List"; 


    $total_rows = $this->menu_model->count_filtered_menus();

    $this->pagination->initialize([
        "total_rows" => $total_rows,
        "per_page"   => 10,
        "action"     => base_url("cardManagement/fieldSettings/list"),
        "page_field" => "page",
        "label"      => "entries",
    ]);
    $pagination = $this->pagination->get_data();

    $data["allPdt"] = $this->menu_model->get_menus(
        $pagination["per_page"], 
        $pagination["offset"],
   
    );
    
    $data = array_merge($data, $pagination);
     $this->render('admin/cms_menu/index', $data);

}
  
    public function create()
    {

        if ($this->input->method() === 'post') {
            $this->_set_rules();

            if ($this->form_validation->run() === TRUE) {
                $payload = $this->_prepare_payload();

                $insert_id = $this->menu_model->insert($payload);
                if ($insert_id) {
                    $this->session->set_flashdata('success', 'Menu  created successfully.');
                    redirect('admin/cms_menu');
                } else {
                    $this->session->set_flashdata('error', 'Failed to create menu .');
                }
            }
        }

        $data = [
            'title'          => 'Create New Menu',
            'active'         => 'cms_menu',
            'mode'           => 'create',
            'menu'           => null,
            'parent_options' => $this->menu_model->get_parent_options(),
            'pages'          => $this->menu_model->get_active_pages(),
        ];
    $this->render('admin/cms_menu/form', $data);
  
    }

    public function edit($id = 0)
    {
        $menu = $this->menu_model->get_by_id($id);
        if (!$menu) {
            show_404();
        }

        $data = [
            'title'          => 'Edit Menu',
            'active'         => 'cms_menu',
            'mode'           => 'edit',
            'menu'           => $menu,
            'parent_options' => $this->menu_model->get_parent_options($id),
            'pages'          => $this->menu_model->get_active_pages(),
        ];

       $this->render('admin/cms_menu/form', $data);
    }


    public function update($id = 0)
    {
        if ($this->input->method() !== 'post') {
            redirect('cms_menu');
        }

        $menu = $this->menu_model->get_by_id($id);
        if (!$menu) {
            show_404();
        }

        $this->_set_rules();

        if ($this->form_validation->run() === FALSE) {
            $data = [
                'title'          => 'Edit Menu',
                'active'         => 'cms_menu',
                'mode'           => 'edit',
                'menu'           => $menu,
                'parent_options' => $this->menu_model->get_parent_options($id),
                'pages'          => $this->menu_model->get_active_pages(),
            ];
            $this->render('admin/cms_menu/form', $data);
            return;
        }

        $payload = $this->_prepare_payload($menu);

        if ($this->menu_model->update($id, $payload)) {
            $this->session->set_flashdata('success', 'Menu item updated successfully.');
        } else {
            $this->session->set_flashdata('error', 'Failed to update menu item.');
        }

        redirect('admin/cms_menu');
    }

   
    public function delete($id = 0)
    {
       

        $menu = $this->menu_model->get_by_id($id);
        if (!$menu) {
            $this->session->set_flashdata('error', 'Menu item not found.');
            redirect('admin/cms_menu');
        }

        if ($this->menu_model->delete($id)) {
            if (!empty($menu->image_url) && file_exists(FCPATH . $menu->image_url)) {
                @unlink(FCPATH . $menu->image_url);
            }
            $this->session->set_flashdata('success', 'Menu item deleted successfully.');
        } else {
            $this->session->set_flashdata('error', 'Unable to delete menu item.');
        }

        redirect('admin/cms_menu');
    }

    private function _set_rules()
    {
        $this->form_validation->set_rules('title', 'Menu Title', 'required|trim|min_length[2]|max_length[150]');
        $this->form_validation->set_rules('location', 'Location', 'required|in_list[header,footer,sidebar,mobile]');
        $this->form_validation->set_rules('parent_id', 'Parent Menu', 'trim|integer');
        $this->form_validation->set_rules('page_id', 'Linked Page', 'trim|integer');
        $this->form_validation->set_rules('url', 'URL', 'trim|max_length[255]');
        $this->form_validation->set_rules('icon', 'Icon', 'trim|max_length[80]');
        $this->form_validation->set_rules('target', 'Target', 'required|in_list[_self,_blank]');
        $this->form_validation->set_rules('sort_order', 'Sort Order', 'trim|integer');
        $this->form_validation->set_rules('status', 'Status', 'required|in_list[0,1]');
    }


    private function _prepare_payload($existing = null)
    {
        $parent_id = $this->input->post('parent_id', TRUE);
        $page_id   = $this->input->post('page_id', TRUE);
        $url       = $this->input->post('url', TRUE);

        if (!empty($page_id)) {
            $page_row = $this->db->select('slug')->get_where('cms_pages', ['id' => (int) $page_id])->row();
            if ($page_row) {
                $url = 'page/' . $page_row->slug;
            }
        } elseif ($url === '' || $url === null) {
            $url = '#';
        }

        $image_url = $existing ? $existing->image_url : null;

        if (!empty($_FILES['image_file']['name'])) {
            $upload_path = FCPATH . 'uploads/cms_menu/';
            if (!is_dir($upload_path)) {
                mkdir($upload_path, 0755, true);
            }

            $config = [
                'upload_path'   => $upload_path,
                'allowed_types' => 'jpg|jpeg|png|webp|svg',
                'max_size'      => 2048,
                'encrypt_name'  => TRUE,
            ];
            $this->upload->initialize($config);

            if ($this->upload->do_upload('image_file')) {
                $uploaded = $this->upload->data();
                $image_url = 'uploads/cms_menu/' . $uploaded['file_name'];

                if ($existing && !empty($existing->image_url) && file_exists(FCPATH . $existing->image_url)) {
                    @unlink(FCPATH . $existing->image_url);
                }
            } else {
                $this->session->set_flashdata('error', $this->upload->display_errors('', ''));
            }
        }

        return [
            'parent_id'    => !empty($parent_id) ? (int) $parent_id : null,
            'location'     => $this->input->post('location', TRUE),
            'title'        => $this->input->post('title', TRUE),
            'url'          => $url,
            'page_id'      => !empty($page_id) ? (int) $page_id : null,
            'icon'         => $this->input->post('icon', TRUE) ?: null,
            'image_url'    => $image_url,
            'target'       => $this->input->post('target', TRUE) ?: '_self',
            'is_fixed_url' => $this->input->post('is_fixed_url') ? 1 : 0,
            'status'       => (int) $this->input->post('status', TRUE),
            'sort_order'   => (int) ($this->input->post('sort_order', TRUE) ?: 0),
        ];
    }
}