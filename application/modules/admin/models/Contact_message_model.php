<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Contact_message_model extends CI_Model
{
    private $table = 'contact_messages';

    public function count_messages($status = '', $search = '')
    {
        $this->_apply_filters($status, $search);
        return (int) $this->db->count_all_results($this->table);
    }

    public function get_messages($limit, $offset, $status = '', $search = '')
    {
        $this->_apply_filters($status, $search);
        return $this->db
            ->order_by('id', 'DESC')
            ->limit((int) $limit, (int) $offset)
            ->get($this->table)
            ->result();
    }

    public function get_by_id($id)
    {
        return $this->db->where('id', (int) $id)->get($this->table)->row();
    }

    public function mark_as_read_if_unread($id)
    {
        $row = $this->get_by_id($id);
        if ($row && $row->status === 'unread') {
            $this->db->where('id', (int) $id)->update($this->table, ['status' => 'read']);
        }
    }

    public function update_message($id, $data)
    {
        return $this->db->where('id', (int) $id)->update($this->table, $data);
    }

    public function delete_message($id)
    {
        return $this->db->where('id', (int) $id)->delete($this->table);
    }

    private function _apply_filters($status = '', $search = '')
    {
        if (!empty($status) && in_array($status, ['unread', 'read', 'replied'], true)) {
            $this->db->where('status', $status);
        }

        $term = trim((string) $search);
        if ($term !== '') {
            $this->db->group_start()
                ->like('name', $term)
                ->or_like('email', $term)
                ->or_like('phone', $term)
                ->or_like('subject', $term)
                ->or_like('message', $term)
                ->group_end();
        }
    }
}