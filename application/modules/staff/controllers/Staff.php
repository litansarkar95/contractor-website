<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Staff extends Admin_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Staff_model');
        $this->load->library(['upload', 'form_validation']);
    }

    public function index()
    {
        $data['title']  = 'Staff Management';
        $data['active'] = 'staff';

        $total_rows = $this->Staff_model->count_staff();
        $this->pagination->initialize([
            'total_rows' => $total_rows,
            'per_page'   => 10,
            'action'     => base_url('staff'),
            'page_field' => 'page',
            'label'      => 'entries',
        ]);

        $pagination    = $this->pagination->get_data();
        $data['staff'] = $this->Staff_model->get_staff($pagination['per_page'], $pagination['offset']);
        $data          = array_merge($data, $pagination);

        $this->render('staff/index', $data);
    }

    public function create()
    {
        $data['row']    = null;
        $data['cred']   = null;
        $data['roles']  = $this->Staff_model->get_staff_roles();
        $data['title']  = 'Add Staff';
        $data['active'] = 'create_staff';
        $this->render('staff/form', $data);
    }

    public function store()
    {
        $this->form_validation->set_rules('full_name', 'Full Name', 'trim|required|max_length[120]');
        $this->form_validation->set_rules('username', 'Username', 'trim|required|min_length[3]|max_length[60]');
        $this->form_validation->set_rules('designation', 'Designation', 'trim|max_length[100]');
        $this->form_validation->set_rules('mobile_number', 'Mobile Number', 'trim|max_length[30]');
        $this->form_validation->set_rules('email', 'Email', 'trim|valid_email|max_length[150]');
        $this->form_validation->set_rules('sort_order', 'Sort Order', 'trim|integer');
        $this->form_validation->set_rules('role_id', 'Role ID', 'trim|required|integer');

        if ($this->form_validation->run() === FALSE) {
            $data['row']    = null;
            $data['cred']   = null;
            $data['roles']  = $this->Staff_model->get_staff_roles();
            $data['title']  = 'Add Staff';
            $data['active'] = 'create_staff';
            $this->render('staff/form', $data);
            return;
        }

        $avatar_path = null;
        if (!empty($_FILES['avatar_file']['name'])) {
            $config['upload_path']   = './uploads/staff/';
            $config['allowed_types'] = 'jpg|jpeg|png|webp';
            $config['max_size']      = 5120;
            $config['encrypt_name']  = TRUE;

            $this->upload->initialize($config);
            if ($this->upload->do_upload('avatar_file')) {
                $up = $this->upload->data();
                $avatar_path = 'uploads/staff/' . $up['file_name'];
            } else {
                $this->session->set_flashdata('error', $this->upload->display_errors('', ''));
                redirect('staff/create');
            }
        }

        $phone_norm = $this->_normalize_bd_phone($this->input->post('mobile_number', TRUE));
        $email_norm = strtolower(trim((string) $this->input->post('email', TRUE)));

        $data = [
            'full_name'     => $this->input->post('full_name', TRUE),
            'designation'   => $this->input->post('designation', TRUE) ?: null,
            'mobile_number' => $phone_norm,
            'email'         => $email_norm ?: null,
            'linkedin_url'  => $this->input->post('linkedin_url', TRUE) ?: null,
            'facebook_url'  => $this->input->post('facebook_url', TRUE) ?: null,
            'bio'           => $this->input->post('bio', TRUE) ?: null,
            'avatar_path'   => $avatar_path,
            'sort_order'    => (int) $this->input->post('sort_order', TRUE),
            'is_show'       => (int) $this->input->post('is_show', TRUE) ? 1 : 0,
        ];

        $staff_id = $this->Staff_model->insert_staff($data);
        if ($staff_id) {
            $raw_user   = $this->input->post('username', TRUE);
            $username   = $this->Staff_model->generate_unique_username($raw_user);
            $raw_pass   = $this->input->post('password', FALSE);
            $plain_pass = !empty($raw_pass) ? $raw_pass : ($phone_norm ?: '123456');

            $this->Staff_model->upsert_staff_credential((int) $staff_id, [
                'role_id'              => (int) $this->input->post('role_id', TRUE),
                'username'             => $username,
                'email'                => $email_norm ?: null,
                'phone_no'             => $phone_norm,
                'password_hash'        => password_hash($plain_pass, PASSWORD_BCRYPT),
                'must_change_password' => 1,
                'is_active'            => (int) ($this->input->post('is_active', TRUE) ?? 1),
            ]);

            $this->session->set_flashdata('success', 'Staff and login account created successfully.');
            redirect('staff');
        } else {
            $db_err = $this->db->error();
            $this->session->set_flashdata('error', 'Save হয়নি! কারণ: ' . ($db_err['message'] ?? 'Database error'));
            redirect('staff/create');
        }
    }

    public function edit($id)
    {
        $row = $this->Staff_model->get_staff_by_id($id);
        if (!$row) {
            show_404();
        }

        $data['row']    = $row;
        $data['cred']   = $this->Staff_model->get_credential_by_staff($id);
        $data['roles']  = $this->Staff_model->get_staff_roles();
        $data['title']  = 'Edit Staff';
        $data['active'] = 'staff';
        $this->render('staff/form', $data);
    }

    public function update($id)
    {
        $row = $this->Staff_model->get_staff_by_id($id);
        if (!$row) {
            show_404();
        }

        $this->form_validation->set_rules('full_name', 'Full Name', 'trim|required|max_length[120]');
        $this->form_validation->set_rules('username', 'Username', 'trim|required|min_length[3]|max_length[60]');
        $this->form_validation->set_rules('designation', 'Designation', 'trim|max_length[100]');
        $this->form_validation->set_rules('mobile_number', 'Mobile Number', 'trim|max_length[30]');
        $this->form_validation->set_rules('email', 'Email', 'trim|valid_email|max_length[150]');
        $this->form_validation->set_rules('sort_order', 'Sort Order', 'trim|integer');
        $this->form_validation->set_rules('role_id', 'Role ID', 'trim|required|integer');

        if ($this->form_validation->run() === FALSE) {
            $data['row']    = $row;
            $data['cred']   = $this->Staff_model->get_credential_by_staff($id);
            $data['roles']  = $this->Staff_model->get_staff_roles();
            $data['title']  = 'Edit Staff';
            $data['active'] = 'staff';
            $this->render('staff/form', $data);
            return;
        }

        $avatar_path       = $row->avatar_path;
        $new_file_uploaded = false;

        if (!empty($_FILES['avatar_file']['name'])) {
            $config['upload_path']   = './uploads/staff/';
            $config['allowed_types'] = 'jpg|jpeg|png|webp';
            $config['max_size']      = 5120;
            $config['encrypt_name']  = TRUE;

            $this->upload->initialize($config);
            if ($this->upload->do_upload('avatar_file')) {
                $up = $this->upload->data();
                $avatar_path = 'uploads/staff/' . $up['file_name'];
                $new_file_uploaded = true;
            } else {
                $this->session->set_flashdata('error', $this->upload->display_errors('', ''));
                redirect('staff/edit/' . $id);
            }
        }

        if ($new_file_uploaded && !empty($row->avatar_path) && $row->avatar_path !== $avatar_path) {
            $this->_delete_local_file($row->avatar_path);
        }

        $phone_norm = $this->_normalize_bd_phone($this->input->post('mobile_number', TRUE));
        $email_norm = strtolower(trim((string) $this->input->post('email', TRUE)));

        $data = [
            'full_name'     => $this->input->post('full_name', TRUE),
            'designation'   => $this->input->post('designation', TRUE) ?: null,
            'mobile_number' => $phone_norm,
            'email'         => $email_norm ?: null,
            'linkedin_url'  => $this->input->post('linkedin_url', TRUE) ?: null,
            'facebook_url'  => $this->input->post('facebook_url', TRUE) ?: null,
            'bio'           => $this->input->post('bio', TRUE) ?: null,
            'avatar_path'   => $avatar_path ?: null,
            'sort_order'    => (int) $this->input->post('sort_order', TRUE),
            'is_show'       => (int) $this->input->post('is_show', TRUE) ? 1 : 0,
        ];

        $updated = $this->Staff_model->update_staff($id, $data);
        if ($updated) {
            $existing_cred = $this->Staff_model->get_credential_by_staff($id);
            $raw_user      = $this->input->post('username', TRUE);
            $username      = $this->Staff_model->generate_unique_username($raw_user, $existing_cred->id ?? 0);

            $cred_data = [
                'role_id'   => (int) $this->input->post('role_id', TRUE),
                'username'  => $username,
                'email'     => $email_norm ?: null,
                'phone_no'  => $phone_norm,
                'is_active' => (int) ($this->input->post('is_active', TRUE) ?? ($existing_cred->is_active ?? 1)),
            ];

       
                $new_pass = $this->input->post('password', FALSE);
                if (!empty($new_pass)) {
                    $cred_data['password_hash'] = $this->auth_lib->hash($new_pass);
                } elseif (!$existing_cred) {
                    $cred_data['password_hash'] = $this->auth_lib->hash($phone_norm ?: '123456');
                }

            $this->Staff_model->upsert_staff_credential($id, $cred_data);

            $this->session->set_flashdata('success', 'Staff and login account updated successfully.');
            redirect('staff');
        } else {
            $db_err = $this->db->error();
            $this->session->set_flashdata('error', 'Update হয়নি! কারণ: ' . ($db_err['message'] ?? 'Database error'));
            redirect('staff/edit/' . $id);
        }
    }

    public function toggle_show($id)
    {
        $row = $this->Staff_model->get_staff_by_id($id);
        if (!$row) {
            show_404();
        }

        $next_state = ((int) $row->is_show === 1) ? 0 : 1;
        $this->Staff_model->toggle_show($id, $next_state);
        $this->session->set_flashdata('success', $next_state === 1 ? 'Staff shown on Home Page.' : 'Staff hidden from Home Page.');
        redirect('staff');
    }

    public function delete($id)
    {
        $row = $this->Staff_model->get_staff_by_id($id);
        if (!$row) {
            show_404();
        }

        if (!empty($row->avatar_path)) {
            $this->_delete_local_file($row->avatar_path);
        }

        // login_credential টেবিল থেকে সরাসরি ডিলিট
        $this->Staff_model->delete_staff_credential($id);
        $this->Staff_model->delete_staff($id);

        $this->session->set_flashdata('success', 'Staff and login credential deleted successfully.');
        redirect('staff');
    }

    private function _normalize_bd_phone($phone)
    {
        $digits = preg_replace('/\D+/', '', (string) $phone);
        if ($digits === '') {
            return null;
        }
        if (strpos($digits, '880') === 0 && strlen($digits) === 13) {
            $digits = substr($digits, 2);
        }
        return $digits !== '' ? substr($digits, 0, 20) : null;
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