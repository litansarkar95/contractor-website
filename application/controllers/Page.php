<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Page extends Public_Controller
{
    public function __construct()
    {
        parent::__construct();
    }

    // public function detail($slug = '')
    // {
    //   $site = isset($this->data['site']) ? $this->data['site'] : array();
    //     if (empty($slug)) {
    //         show_404();
    //     }

    //     $page = $this->site_model->get_page_by_slug($slug);
    //     if (!$page) {
    //         show_404();
    //     }

    //     $gallery_images = [];
    //     if (!empty($page->gallery_images)) {
    //         $decoded_g = json_decode($page->gallery_images, true);
    //         if (is_array($decoded_g)) {
    //             $gallery_images = $decoded_g;
    //         }
    //     }

    //     $related_ids = [];
    //     if (!empty($page->related_page_ids)) {
    //         $decoded_r = json_decode($page->related_page_ids, true);
    //         if (is_array($decoded_r)) {
    //             $related_ids = $decoded_r;
    //         }
    //     }
       

    //     $data['title']           = $page->title;
    //     $data['page']           = $page;
    //     $data['site']           = $site;
    //     $data['gallery_images'] = $gallery_images;
    //     $data['related_pages']  = $this->site_model->get_related_pages($related_ids, $page->id);
    //     $data['content'] = $this->load->view('site/page_details', $data, TRUE);
    //     $this->load->view('site/layout/master', $data);
     
    // }

   public function detail($slug = '')
{
    $site = isset($this->data['site']) ?$this->data['site'] : [];
    if (empty($slug)) {
        show_404();
    }

    $page = $this->site_model->get_page_by_slug($slug);
    if (!$page) {
        show_404();
    }

    $gallery_images = [];
    if (!empty($page->gallery_images)) {
        $decoded_g = json_decode($page->gallery_images, true);
        if (is_array($decoded_g)) {
            $gallery_images =$decoded_g;
        }
    }

    $related_ids = [];
    if (!empty($page->related_page_ids)) {
        $decoded_r = json_decode($page->related_page_ids, true);
        if (is_array($decoded_r)) {
            $related_ids = array_map('intval',$decoded_r);
        }
    }

    $page_cards =$this->site_model->get_page_cards($page->id);$page_highlights = $this->site_model->get_page_highlights($page->id);

    $data['title']           =$page->title;
    $data['page']            =$page;
    $data['site']            =$site;
    $data['gallery_images']  =$gallery_images;
    $data['related_pages']   =$this->site_model->get_related_pages($related_ids,$page->id);
    $data['page_cards']      =$page_cards;
    $data['page_highlights'] =$page_highlights;

  
    $view_name = !empty($page_cards) ? 'site/page_service' : 'site/page_details';
    $data['content'] =$this->load->view($view_name,$data, TRUE);
    $this->load->view('site/layout/master',$data);
}
}