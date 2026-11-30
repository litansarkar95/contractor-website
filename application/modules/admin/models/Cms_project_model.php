<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cms_project_model extends CI_Model
{
    private $table = 'cms_projects';
    private $cat_table = 'cms_project_categories';
 
    public function get_active_categories()
    {
        return $this->db
            ->where('status', 1)
            ->order_by('sort_order', 'ASC')
            ->order_by('id', 'ASC')
            ->get($this->cat_table)
            ->result();
    }

    public function category_exists($category_id)
    {
        return $this->db
            ->where('id', (int) $category_id)
            ->where('status', 1)
            ->count_all_results($this->cat_table) > 0;
    }

    public function count_projects()
    {
        return $this->db->count_all($this->table);
    }

    public function get_projects($limit, $offset)
    {
        return $this->db
            ->select('p.*, c.name AS category_name')
            ->from($this->table . ' p')
            ->join($this->cat_table . ' c', 'c.id = p.category_id', 'left')
            ->order_by('p.sort_order', 'ASC')
            ->order_by('p.id', 'DESC')
            ->limit((int) $limit, (int) $offset)
            ->get()
            ->result();
    }

    public function get_project_by_id($id)
    {
        return $this->db
            ->where('id', (int) $id)
            ->get($this->table)
            ->row();
    }

    public function slug_exists($slug, $exclude_id = null)
    {
        $this->db->where('slug', $slug);
        if ($exclude_id !== null) {
            $this->db->where('id !=', (int) $exclude_id);
        }
        return $this->db->count_all_results($this->table) > 0;
    }

    public function insert_project($data)
    {
        $data['created_at'] = date('Y-m-d H:i:s');
        return $this->db->insert($this->table, $data);
    }

    public function update_project($id, $data)
    {
        $data['updated_at'] = date('Y-m-d H:i:s');
        return $this->db
            ->where('id', (int) $id)
            ->update($this->table, $data);
    }

    public function delete_project($id)
    {
        return $this->db
            ->where('id', (int) $id)
            ->delete($this->table);
    }
}