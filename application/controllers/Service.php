<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Service extends Public_Controller
{
   public function index()
{

    $site = isset($this->data['site']) ? $this->data['site'] : array();
 
 $services = $this->db
            ->order_by('sort_order', 'ASC')
            ->order_by('id', 'ASC')
            ->get('services')
            ->result();

        foreach ($services as $srv) {
            $srv->items = $this->db
                ->order_by('sort_order', 'ASC')
                ->order_by('id', 'ASC')
                ->get_where('service_items', ['service_id' => $srv->id])
                ->result();
        }

        // ২. যন্ত্রপাতি
        $equipment = $this->db
            ->order_by('sort_order', 'ASC')
            ->order_by('id', 'ASC')
            ->get('equipment')
            ->result();

        // ৩. কাজের প্রক্রিয়া
        $steps = $this->db
            ->order_by('sort_order', 'ASC')
            ->order_by('id', 'ASC')
            ->get('work_steps')
            ->result();
    $data = array(
         'title'       => 'About Us',
         'description' => isset($site['short_description']) ? $site['short_description'] : '',
        'services'  => $services,
         'equipment' => $equipment,
            'steps'     => $steps,
         'page'        => 'about',
         'site'        => $site 
    );

    $data['content'] = $this->load->view('site/service', $data, TRUE);
    $this->load->view('site/layout/master', $data);
}


}