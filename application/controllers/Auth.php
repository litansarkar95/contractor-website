<?php
defined('BASEPATH') OR exit('No direct script access allowed');


class Auth extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->helper(array('url', 'form'));
        $this->load->library(array('session', 'form_validation', 'auth_lib'));
    }

    // -----------------------------------------------------------------
    public function login()
    {
        $current = $this->auth_lib->user();
        if ($current)
        {
            redirect($current->user_type === 'staff' ? 'admin' : 'account');
        }

        $data = array(
            'error' => '',
            'info'  => $this->input->get('out') ? 'You have successfully logged out.' : '',
        );

        if ($this->input->method() === 'post')
        {
            $this->form_validation->set_rules('login', 'Email / Mobile / Username', 'trim|required|max_length[190]');
            $this->form_validation->set_rules('password', 'Password', 'required|max_length[200]');

            if ($this->form_validation->run())
            {
                list($ok, $error) = $this->auth_lib->attempt(
                    $this->input->post('login'),
                    $this->input->post('password')
                );

                if ($ok)
                {
                    $user = $this->auth_lib->user();
                    if ((int) $user->must_change_password === 1)
                    {
                        redirect('change-password');
                    }
                    // Staff -> Admin, Customer -> Account Page
                    redirect($user->user_type === 'staff' ? $this->return_path() : 'account');
                }
                $data['error'] = $error;
            }
            else
            {
                $data['error'] = implode(' ', $this->form_validation->error_array());
            }
        }

        $this->load->view('auth/login', $data);
    }


    public function logout()
    {
        if ($this->input->method() !== 'post')
        {
            redirect();
        }
        $this->auth_lib->logout();
        redirect('login?out=1');
    }

    public function change_password()
    {
        $user = $this->auth_lib->user();
        if ( ! $user)
        {
            redirect('login');
        }
        $this->load->model('user_model');

        $data = array('error' => '', 'forced' => ((int) $user->must_change_password === 1));

        if ($this->input->method() === 'post')
        {
            $this->form_validation->set_rules('current_password', 'Current Password', 'required');
            $this->form_validation->set_rules('new_password', 'New Password', 'required|max_length[200]|strong_password');
            $this->form_validation->set_rules('confirm_password', 'Confirm Password', 'required|matches[new_password]');

            if ($this->form_validation->run())
            {
                $current = $this->input->post('current_password');
                $new     = $this->input->post('new_password');
                $hash    = $this->user_model->get_password_hash($user->id);

                if ( ! password_verify($current, $hash))
                {
                    $data['error'] = 'The current password is incorrect.';
                }
                elseif (password_verify($new, $hash))
                {
                    $data['error'] = 'The new password must be different from the current one.';
                }
                else
                {
                    $this->user_model->update_password($user->id, $this->auth_lib->hash($new), 0);
                    $this->session->sess_regenerate(TRUE);
                    $this->load->model('audit_model');
                    $this->audit_model->log($user->id, 'password_changed', 'login_credential', $user->id);
                    $this->session->set_flashdata('success', 'Password has been successfully changed.');
                    redirect($user->user_type === 'staff' ? 'admin' : 'account');
                }
            }
            else
            {
                $data['error'] = implode(' ', $this->form_validation->error_array());
            }
        }

        $this->load->view('auth/change_password', $data);
    }
    protected function return_path()
    {
        $ret = $this->session->userdata('return_to');
        $this->session->unset_userdata('return_to');

        if (is_string($ret) && preg_match('#^admin(/[A-Za-z0-9_\-]+)*$#', $ret))
        {
            return $ret;
        }
        return 'admin';
    }
}