<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Error_page extends Public_Controller
{
    public function not_found()
    {
   $site = isset($this->data['site']) ? $this->data['site'] : array();
      $this->output->set_status_header('404'); 
 
    $data = array(
         'title'       => isset($site['title']) ? $site['title'] : 'Home',
         'description' => isset($site['short_description']) ? $site['short_description'] : '',
         'hero_slides' => $this->site_model->get_active_slides(),
         'hero_cards'  => $this->site_model->get_active_cards(4),
         'clients'     => $this->site_model->get_active_clients(),
         'team_members'=> $this->site_model->get_home_team(6),
         'about'       => $this->site_model->get_about(),
         'page'        => 'home',
         'site'        => $site 
    );

    $data['content'] = $this->load->view('errors/custom_404', $data, TRUE);
    $this->load->view('errors/custom_404', $data);
       
    }
}