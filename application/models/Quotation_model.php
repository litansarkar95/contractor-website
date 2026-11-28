<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Quotation_model extends CI_Model
{
    private $table = 'quotations';

    public function generate_quotation_no()
    {
        $year = date('Y');
        $prefix = 'QT-' . $year . '-';

        $last = $this->db
            ->like('quotation_no', $prefix, 'after')
            ->order_by('id', 'DESC')
            ->limit(1)
            ->get($this->table)
            ->row();

        $next_num = 1;
        if ($last && preg_match('/(\d+)$/', $last->quotation_no, $m)) {
            $next_num = ((int) $m[1]) + 1;
        }

        return $prefix . str_pad((string) $next_num, 4, '0', STR_PAD_LEFT);
    }

    public function insert_quotation($data)
    {
        $ok = $this->db->insert($this->table, $data);
        if (!$ok) {
            return false;
        }
        return (int) $this->db->insert_id();
    }

    public function count_quotations($status = '')
    {
        if (!empty($status)) {
            $this->db->where('status', $status);
        }
        return (int) $this->db->count_all_results($this->table);
    }

    public function get_quotations($limit, $offset, $status = '')
    {
        if (!empty($status)) {
            $this->db->where('status', $status);
        }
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

    public function update_quotation($id, $data)
    {
        return $this->db->where('id', (int) $id)->update($this->table, $data);
    }

    public function delete_quotation($id)
    {
        return $this->db->where('id', (int) $id)->delete($this->table);
    }
}