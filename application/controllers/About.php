<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class About extends Public_Controller
{
   public function index()
{

    $site = isset($this->data['site']) ? $this->data['site'] : array();

 
    $data = array(
         'title'       => 'About Us',
         'description' => isset($site['short_description']) ? $site['short_description'] : '',
         'hero_slides' => $this->site_model->get_active_slides(),
         'hero_cards'  => $this->site_model->get_active_cards(4),
         'clients'     => $this->site_model->get_active_clients(),
         'team_members'=> $this->site_model->get_home_team(6),
        'about'               => $this->site_model->get_about_data(),
         'stats'               => $this->site_model->get_about_stats(),
         'foundation'  => $this->site_model->get_cards('foundation'),
         'process'     => $this->site_model->get_cards('process'),
         'expertise'   => $this->site_model->get_expertise(),
         'journey_items' => $this->site_model->get_journey_items(),
         'stats'       => $this->site_model->get_stats(),
         'tabs'        => $this->site_model->get_tabs(),
         'page'        => 'about',
         'site'        => $site 
    );

    $data['content'] = $this->load->view('site/about-us', $data, TRUE);
    $this->load->view('site/layout/master', $data);
}


}