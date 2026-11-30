<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Projects extends Public_Controller
{
    public function __construct()
    {
        parent::__construct();
 
        $this->load->helper(['url', 'security', 'text']);
    }

    public function details($slug = '')
    {
        $slug = trim((string) $slug);
        if ($slug === '') {
            show_404();
        }

       $project = $this->site_model->get_project_by_slug($slug);
        if (!$project) {
            show_404();
        }
         $site = isset($this->data['site']) ? $this->data['site'] : array();

        $data['title']            = $project->title . ' - বিস্তারিত';
        $data['project']          = $project;
        $data['site']             = $site;
        $data['related_projects'] = $this->site_model->get_related_projects(
            $project->category_id,
            $project->id,
            3
        );
    $data['content'] = $this->load->view('site/project_details', $data, TRUE);
    $this->load->view('site/layout/master', $data);
     
    }
}