<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Cms_faq_model extends CI_Model
{
    public function count_filtered_faqs()
    {
        $this->db->from('faqs');
        return $this->db->count_all_results();
    }

    public function get_faqs($limit, $start)
    {
        $this->db->from('faqs');
        $this->db->order_by('sort_order', 'ASC');
        $this->db->order_by('id', 'ASC');
        $this->db->limit($limit, $start);
        return $this->db->get()->result();
    }



    public function get_by_id($id)
    {
        return $this->db->get_where('faqs', array('id' => (int) $id))->row();
    }

    public function insert_faq($data)
    {
        return $this->db->insert('faqs', $data);
    }

    public function update_faq($id, $data)
    {
        return $this->db->where('id', (int) $id)->update('faqs', $data);
    }

    public function delete_faq($id)
    {
        return $this->db->where('id', (int) $id)->delete('faqs');
    }
}