<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/** পাবলিক সাইটের কন্ট্রোলারগুলোর বেস: মেনু লোড করে দেয় */
class Public_Controller extends CI_Controller
{
    protected $data = array();

    public function __construct()
    {
        parent::__construct();
        $this->load->helper(array('url', 'form', 'site'));
      //  $this->load->model(array('menu_model', 'site_model'));
        $this->data['site']  = $this->site_model->settings();
       // $this->data['socials'] = $this->site_model->social_links();
        $this->data['menus'] = array(
           // 'header'       => $this->menu_model->get_tree('header'),
           // 'footer_links' => $this->menu_model->get_tree('footer_links'),
           // 'footer_works' => $this->menu_model->get_tree('footer_works'),
        );
    }
}

class Admin_Controller extends CI_Controller
{
    protected $data = array();
    protected $user;

    public function __construct()
    {
        parent::__construct();
        $this->load->helper(array('url', 'form'));
        $this->load->library(array('session', 'form_validation', 'auth_lib'));
        $this->load->model('audit_model');

        $this->user = $this->auth_lib->user();

        if ( ! $this->user)
        {
            if ($this->input->method() === 'get')
            {
                $this->session->set_userdata('return_to', trim($this->uri->uri_string(), '/'));
            }
            redirect('login');
        }

        if ($this->user->user_type !== 'staff')
        {
            show_error('এই অংশ শুধু স্টাফের জন্য।', 403, '403 নিষিদ্ধ');
        }

        if ((int) $this->user->must_change_password === 1)
        {
            $this->session->set_flashdata('error', 'চালিয়ে যেতে আগে পাসওয়ার্ড বদলান।');
            redirect('change-password');
        }

        $this->data['user'] = $this->user;
    }

    protected function require_permission($perm)
    {
        if ( ! $this->auth_lib->can($perm))
        {
            show_error('এই কাজের অনুমতি আপনার নেই।', 403, '403 নিষিদ্ধ');
        }
    }

    protected function render($view, $data = array())
    {
        $data['content'] = $this->load->view($view, $data, TRUE);
        $this->load->view('layout/master', $data);
    }

    /** $type = success | error | warning */
    protected function flash($type, $message)
    {
        $this->session->set_flashdata($type, $message);
    }

    protected function audit($action, $entity_type = NULL, $entity_id = NULL, $old = NULL, $new = NULL)
    {
        $this->audit_model->log($this->user->id, $action, $entity_type, $entity_id, $old, $new);
    }
}
