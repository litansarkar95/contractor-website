<?php
defined('BASEPATH') OR exit('No direct script access allowed');


class Site_model extends CI_Model
{
   public function settings()
{
    $query = $this->db->get('settings');
    
    if ($query->num_rows() > 0) {
        return $query->row_array(); 
    }
    
    return array();
}
public function update_settings($data)
    {
        $this->db->where('id', 1);
        return $this->db->update('settings', $data);
    }

  

    public function get_active_slides($limit = null)
    {
        $this->db
            ->from('cms_hero_slides')
            ->where('status', 1)
            ->order_by('sort_order', 'ASC')
            ->order_by('id', 'ASC');

        if (!empty($limit) && (int) $limit > 0) {
            $this->db->limit((int) $limit);
        }

        return $this->db->get()->result();
    }

    public function get_active_cards($limit = 4)
    {
        $this->db
            ->from('cms_hero_cards')
            ->where('status', 1)
            ->order_by('sort_order', 'ASC')
            ->order_by('id', 'ASC');

        if (!empty($limit) && (int) $limit > 0) {
            $this->db->limit((int) $limit);
        }

        return $this->db->get()->result();
    }

  public function get_active_gallery($limit = null)
    {
        $this->db
            ->from('gallery_items')
            ->where('status', 1)
            ->order_by('sort_order', 'ASC')
            ->order_by('id', 'ASC');

        if (!empty($limit) && (int) $limit > 0) {
            $this->db->limit((int) $limit);
        }

        return $this->db->get()->result();
    }

    public function get_page_by_slug($slug)
    {
        return $this->db->where('slug', (string) $slug)->where('status', 1)->get('cms_pages')->row();
    }
public function get_page_cards($page_id)
{
    return $this->db
        ->where('page_id', (int) $page_id)
        ->where('status', 1)
        ->order_by('sort_order', 'ASC')
        ->order_by('id', 'ASC')
        ->get('cms_page_cards')
        ->result();
}

public function get_page_highlights($page_id)
{
    return $this->db
        ->where('page_id', (int) $page_id)
        ->where('status', 1)
        ->order_by('sort_order', 'ASC')
        ->order_by('id', 'ASC')
        ->get('cms_page_highlights')
        ->result();
}

    public function get_related_pages($ids = [], $exclude_id = 0)
    {
        if (empty($ids) || !is_array($ids)) {
            return [];
        }

        $clean_ids = array_values(array_unique(array_filter(array_map('intval', $ids))));
        if (empty($clean_ids)) {
            return [];
        }

        $this->db->from("cms_pages")
            ->where_in('id', $clean_ids)
            ->where('status', 1);

        if ((int) $exclude_id > 0) {
            $this->db->where('id !=', (int) $exclude_id);
        }

        return $this->db->get()->result();
    }

    
    public function get_active_clients()
    {
        return $this->db
            ->from('cms_clients')
            ->where('status', 1)
            ->order_by('sort_order', 'ASC')
            ->order_by('id', 'ASC')
            ->get()
            ->result();
    }

    public function get_home_team($limit = null)
    {
        $this->db
            ->from('staff')
            ->where('deleted_at IS NULL', null, false)
            ->where('is_show', 1)
            ->order_by('sort_order', 'ASC')
            ->order_by('id', 'ASC');

        if ($limit !== null) {
            $this->db->limit((int) $limit);
        }

        return $this->db->get()->result();
    }
    
   public function insert_message($data)
{
    return $this->db->insert('contact_messages', $data);
}

       public function get_about()
    {
        $row = $this->db->where('id', 1)->get('cms_about')->row();
        if (!$row) {
            $this->db->insert('cms_about', [
                'id'          => 1,
                'eyebrow'     => 'Who We Are',
                'heading'     => 'A Trusted IT Services Partner',
                'description' => '',
            ]);
            $row = $this->db->where('id', 1)->get('cms_about')->row();
        }
        return $row;
    }
public function get_about_data()
{
    return $this->db
        ->select('a.*, t.image_path AS secondary_image')
        ->from('cms_about AS a')
        ->join(
            '(SELECT image_path FROM cms_about_tabs ORDER BY sort_order DESC, id DESC LIMIT 1) AS t',
            '1 = 1',
            'left',
            false
        )
        ->order_by('a.id', 'ASC')
        ->limit(1)
        ->get()
        ->row();
}

    public function get_about_stats()
    {
        return $this->db
            ->order_by('sort_order', 'ASC')
            ->order_by('id', 'ASC')
            ->get('cms_about_stats')
            ->result();
    }
    public function get_cards($type)
    {
        return $this->db
            ->where('section_type', $type)
            ->order_by('sort_order', 'ASC')
            ->order_by('id', 'ASC')
            ->get('cms_about_cards')
            ->result();
    }

    public function get_expertise()
    {
        return $this->db->order_by('sort_order', 'ASC')->order_by('id', 'ASC')->get('cms_about_expertise')->result();
    }

    public function get_stats()
    {
        return $this->db->order_by('sort_order', 'ASC')->order_by('id', 'ASC')->get('cms_about_stats')->result();
    }

    public function get_tabs()
    {
        return $this->db->order_by('sort_order', 'ASC')->order_by('id', 'ASC')->get('cms_about_tabs')->result();
    }

public function get_page_section_with_cards($slug, $limit = 5)
{
    $page = $this->db
        ->where('slug', (string) $slug)
        ->where('status', 1)
        ->get('cms_pages')
        ->row();

    if (!$page) {
        return ['page' => null, 'cards' => []];
    }

    $this->db->where('page_id', (int) $page->id)
             ->where('status', 1)
             ->order_by('sort_order', 'ASC')
             ->order_by('id', 'ASC');

    if ((int) $limit > 0) {
        $this->db->limit((int) $limit);
    }

    $cards = $this->db->get('cms_page_cards')->result();

    return [
        'page'  => $page,
        'cards' => $cards,
    ];
}

    public function get_active_faqs()
    {
        return $this->db
            ->where('is_active', 1)
            ->order_by('sort_order', 'ASC')
            ->order_by('id', 'ASC')
            ->get('faqs')
            ->result();
    }
}
