<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cms_client_model extends CI_Model
{
    private $table = 'cms_clients';


    public function count_clients()
    {
        return $this->db->count_all($this->table);
    }

    public function get_clients($limit, $offset)
    {
        return $this->db
            ->from($this->table)
            ->order_by('sort_order', 'ASC')
            ->order_by('id', 'ASC')
            ->limit((int) $limit, (int) $offset)
            ->get()
            ->result();
    }

    public function get_client_by_id($id)
    {
        return $this->db
            ->where('id', (int) $id)
            ->get($this->table)
            ->row();
    }

    public function insert_client($data)
    {
        $ok = $this->db->insert($this->table, $data);
        if (!$ok) {
            return false;
        }
        $id = (int) $this->db->insert_id();
        return $id > 0 ? $id : true;
    }

    public function update_client($id, $data)
    {
        return $this->db
            ->where('id', (int) $id)
            ->update($this->table, $data);
    }

    public function delete_client($id)
    {
        return $this->db
            ->where('id', (int) $id)
            ->delete($this->table);
    }


    public function count_filtered_docs()
{
    $this->db->from('legal_documents');
    return $this->db->count_all_results();
}

public function get_docs($limit, $start)
{
    $this->db->select('d.*, COUNT(s.id) AS total_sections');
    $this->db->from('legal_documents AS d');
    $this->db->join('legal_sections AS s', 's.document_id = d.id', 'left');
    $this->db->group_by('d.id');
    $this->db->order_by('d.id', 'DESC');
    $this->db->limit($limit, $start);
    $query = $this->db->get();
    return $query->result();
}
}