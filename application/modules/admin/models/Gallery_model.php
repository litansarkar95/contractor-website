<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Gallery_model extends CI_Model
{
    private $table = 'gallery_items';

    public function count_gallery() {
       
        $this->db->from('gallery_items');
        return $this->db->count_all_results();
    }

    public function get_gallery( $limit, $start) {
         $this->db->select('m.*');
        $this->db->from($this->table . ' AS m');
      
        $this->db->limit($limit, $start);

        $query = $this->db->get();
        return $query->result();
    }


    public function get_all_items()
    {
        return $this->db
            ->order_by('sort_order', 'ASC')
            ->order_by('id', 'DESC')
            ->get($this->table)
            ->result();
    }

    public function get_by_id($id)
    {
        return $this->db->get_where($this->table, ['id' => (int) $id])->row();
    }

    public function insert_item($data)
    {
        return $this->db->insert($this->table, $data);
    }

    public function update_item($id, $data)
    {
        return $this->db
            ->where('id', (int) $id)
            ->update($this->table, $data);
    }

    public function delete_item($id)
    {
        return $this->db
            ->where('id', (int) $id)
            ->delete($this->table);
    }
}