<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Gallery extends Public_Controller
{
   public function index()
{

    $site = isset($this->data['site']) ? $this->data['site'] : array();

 
    $data = array(
         'title'       => 'Photo Gallery',
         'hero_slides' => $this->site_model->get_active_slides(),
         'hero_cards'  => $this->site_model->get_active_cards(4),
         'clients'     => $this->site_model->get_active_clients(),
         'team_members'=> $this->site_model->get_home_team(6),
         'gallery_items'  => $this->site_model->get_active_gallery(),
         'page'        => 'careers',
         'site'        => $site 
    );

    $data['content'] = $this->load->view('site/gallery', $data, TRUE);
    $this->load->view('site/layout/master', $data);
}


}