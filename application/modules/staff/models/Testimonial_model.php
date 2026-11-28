<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Testimonial_model extends CI_Model
{
    public function count_filtered_testimonials()
    {
        $this->db->from('employee_testimonials');
        return $this->db->count_all_results();
    }

    public function get_testimonials($limit, $start)
    {
        $this->db->from('employee_testimonials');
        $this->db->order_by('sort_order', 'ASC');
        $this->db->order_by('id', 'ASC');
        $this->db->limit($limit, $start);
        return $this->db->get()->result();
    }

    public function get_active_testimonials()
    {
        return $this->db
            ->where('is_active', 1)
            ->order_by('sort_order', 'ASC')
            ->order_by('id', 'ASC')
            ->get('employee_testimonials')
            ->result();
    }

    public function get_by_id($id)
    {
        return $this->db->get_where('employee_testimonials', array('id' => (int) $id))->row();
    }

    public function insert_testimonial($data)
    {
        return $this->db->insert('employee_testimonials', $data);
    }

    public function update_testimonial($id, $data)
    {
        return $this->db->where('id', (int) $id)->update('employee_testimonials', $data);
    }

    public function delete_testimonial($id)
    {
        return $this->db->where('id', (int) $id)->delete('employee_testimonials');
    }
}