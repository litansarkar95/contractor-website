<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cms_menu_model extends CI_Model {

    private $table = 'cms_menu';

    public function __construct()
    {
        parent::__construct();
    }



  public function count_filtered_menus() {
       
        $this->db->from('cms_menu');
        return $this->db->count_all_results();
    }

    public function get_menus( $limit, $start) {
 
        
      
$this->db->select('m.*, p.title AS page_title, parent.title AS parent_title');
        $this->db->from($this->table . ' AS m');
        $this->db->join('cms_pages AS p', 'p.id = m.page_id', 'left');
        $this->db->join('cms_menu AS parent', 'parent.id = m.parent_id', 'left');
        $this->db->order_by('m.location', 'ASC');
        $this->db->order_by('m.sort_order', 'ASC');
      
        $this->db->limit($limit, $start);

        $query = $this->db->get();
        return $query->result();
    }

  
 
    public function get_parent_options($exclude_id = null)
    {
        $this->db->select('id, title, location');
        $this->db->from($this->table);
        if (!empty($exclude_id)) {
            $this->db->where('id !=', (int) $exclude_id);
        }
        $this->db->order_by('location', 'ASC');
        $this->db->order_by('sort_order', 'ASC');
        $this->db->order_by('title', 'ASC');
        return $this->db->get()->result();
    }

  
    public function get_active_pages()
    {
        $this->db->select('id, title, slug');
        $this->db->from('cms_pages');
        $this->db->where('status', 1);
        $this->db->where('deleted_at IS NULL', null, false);
        $this->db->order_by('title', 'ASC');
        return $this->db->get()->result();
    }

    public function get_by_id($id)
    {
        return $this->db->get_where($this->table, ['id' => (int) $id])->row();
    }

    public function insert($data)
    {
        $data['created_at'] = date('Y-m-d H:i:s');
        $data['updated_at'] = date('Y-m-d H:i:s');

        if ($this->db->insert($this->table, $data)) {
            return $this->db->insert_id();
        }
        return false;
    }

  
    public function update($id, $data)
    {
        $data['updated_at'] = date('Y-m-d H:i:s');
        $this->db->where('id', (int) $id);
        return $this->db->update($this->table, $data);
    }

 
    public function delete($id)
    {
        $this->db->where('id', (int) $id);
        return $this->db->delete($this->table);
    }
}