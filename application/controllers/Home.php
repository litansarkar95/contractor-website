<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Home extends Public_Controller
{
   public function index()
{

    $site = isset($this->data['site']) ? $this->data['site'] : array();
    $semicon_data  = $this->site_model->get_page_section_with_cards('semicon-services', 5);
    $embedded_data = $this->site_model->get_page_section_with_cards('embedded-services', 5);

    $semicon_page   = $semicon_data['page'];
    $semicon_cards  = $semicon_data['cards'];

    $embedded_page  = $embedded_data['page'];
    $embedded_cards = $embedded_data['cards'];

   

    $data = array(
         'title'               => 'Home',
         'description'         => isset($site['short_description']) ? $site['short_description'] : '',
         'hero_slides'         => $this->site_model->get_active_slides(),
         'hero_cards'          => $this->site_model->get_active_cards(4),
         'clients'             => $this->site_model->get_active_clients(),
         'team_members'        => $this->site_model->get_home_team(6),
         'about'               => $this->site_model->get_about_data(),
         'stats'               => $this->site_model->get_about_stats(),
         'project_categories'  => $this->site_model->get_active_categories(),
         //'foundation_cards'    => $this->site_model->get_cards_by_section('foundation'),
         //'process_cards'       => $this->site_model->get_cards_by_section('process'),
         'projects'            => $this->site_model->get_active_projects(6),
         'journey_items'       => $this->site_model->get_journey_items(),
         'photos'              => $this->db->order_by('sort_order', 'ASC')->get('gallery_items')->result(),
         'semicon_page'        => $semicon_page,
         'semicon_cards'       => $semicon_cards,
         'embedded_page'       => $embedded_page,
         'embedded_cards'      => $embedded_cards,
         'page'                => 'home',
         'site'        => $site 
    );

    $data['content'] = $this->load->view('site/home', $data, TRUE);
    $this->load->view('site/layout/master', $data);
}


   public function team()
{

    $site = isset($this->data['site']) ? $this->data['site'] : array();

 
    $data = array(
         'title'       => isset($site['title']) ? $site['title'] : 'Team',
         'description' => isset($site['short_description']) ? $site['short_description'] : '',
         'team_members'=> $this->site_model->get_home_team(120),
         'about'       => $this->site_model->get_about(),
         'page'        => 'team',
         'site'        => $site 
    );

    $data['content'] = $this->load->view('site/team', $data, TRUE);
    $this->load->view('site/layout/master', $data);
}




public function legal($slug = 'terms-and-conditions')
{
     $site = isset($this->data['site']) ? $this->data['site'] : array();

    $slug = url_title($slug, '-', TRUE);

    $doc = $this->db
        ->get_where('legal_documents', array('slug' => $slug, 'is_active' => 1))
        ->row();

    if (!$doc) {
        show_404();
    }

    $sections = $this->db
        ->where('document_id', $doc->id)
        ->order_by('section_number', 'ASC')
        ->get('legal_sections')
        ->result();

    $data = array(
        'title'    => $doc->title,
        'active'   => $slug,
        'doc'      => $doc,
        'sections' => $sections,
        'site'        => $site 
    );

    $data['content'] = $this->load->view('site/legal_view', $data, TRUE);
    $this->load->view('site/layout/master', $data);
   
}

public function faq()
{
     $site = isset($this->data['site']) ? $this->data['site'] : array();

    $data = array(
        'title'  => 'FAQ',
        'active' => 'faq',
        'faqs'   => $this->site_model->get_active_faqs(),
         'site'        => $site 
    );

    $data['content'] = $this->load->view('site/faq_view', $data, TRUE);
    $this->load->view('site/layout/master', $data);
   
}
}
