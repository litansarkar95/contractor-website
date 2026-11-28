<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Staff_model extends CI_Model
{
    private $table = 'staff';
    private $cred_table = 'login_credential';

 

    public function count_staff()
    {
        return $this->db
            ->from($this->table)
            ->where('deleted_at IS NULL', null, false)
            ->count_all_results();
    }

  public function get_staff($limit, $offset)
{
    return $this->db
        ->select('s.*, lc.username, lc.role_id, lc.is_active AS login_active, r.name AS role_name')
        ->from($this->table . ' AS s')
        ->join(
            $this->cred_table . ' AS lc',
            "lc.user_type = 'staff' AND lc.user_id = s.id AND lc.deleted_at IS NULL",
            'left'
        )
        ->join('roles AS r', 'r.id = lc.role_id', 'left')
        ->where('s.deleted_at IS NULL', null, false)
        ->order_by('s.sort_order', 'ASC')
        ->order_by('s.id', 'DESC')
        ->limit((int) $limit, (int) $offset)
        ->get()
        ->result();
}
public function delete_staff_credential($staff_id)
{
    return $this->db
        ->where('user_type', 'staff')
        ->where('user_id', (int) $staff_id)
        ->delete($this->cred_table);
}
    public function get_staff_by_id($id)
    {
        return $this->db
            ->from($this->table)
            ->where('id', (int) $id)
            ->where('deleted_at IS NULL', null, false)
            ->get()
            ->row();
    }

    public function insert_staff($data)
    {
        $ok = $this->db->insert($this->table, $data);
        if (!$ok) {
            return false;
        }
        $id = (int) $this->db->insert_id();
        return $id > 0 ? $id : true;
    }

    public function update_staff($id, $data)
    {
        return $this->db
            ->where('id', (int) $id)
            ->where('deleted_at IS NULL', null, false)
            ->update($this->table, $data);
    }

    public function toggle_show($id, $is_show)
    {
        return $this->db
            ->where('id', (int) $id)
            ->where('deleted_at IS NULL', null, false)
            ->update($this->table, ['is_show' => (int) $is_show ? 1 : 0]);
    }

    public function delete_staff($id)
    {
        return $this->db
            ->where('id', (int) $id)
            ->where('deleted_at IS NULL', null, false)
            ->update($this->table, [
                'is_show'    => 0,
                'deleted_at' => date('Y-m-d H:i:s'),
            ]);
    }

    public function get_credential_by_staff($staff_id)
    {
        return $this->db
            ->from($this->cred_table)
            ->where('user_type', 'staff')
            ->where('user_id', (int) $staff_id)
            ->where('deleted_at IS NULL', null, false)
            ->get()
            ->row();
    }

    public function generate_unique_username($base_name, $exclude_credential_id = 0)
    {
        $clean = strtolower((string) $base_name);
        $clean = str_replace('@', '.', $clean);
        $clean = preg_replace('/[^a-z0-9._-]/', '_', $clean);
        $clean = preg_replace('/[_.-]{2,}/', '_', trim($clean, '._-'));

        if ($clean === '' || preg_match('/^01\d{8,12}$/', $clean) || preg_match('/^\d+$/', $clean)) {
            $clean = 'staff_' . ($clean !== '' ? $clean : 'user');
        }

        $clean     = substr($clean, 0, 50);
        $candidate = $clean;
        $counter   = 1;

        while ($this->_username_exists($candidate, $exclude_credential_id)) {
            $suffix    = '_' . $counter;
            $candidate = substr($clean, 0, 60 - strlen($suffix)) . $suffix;
            $counter++;
        }

        return $candidate;
    }

    private function _username_exists($username, $exclude_id = 0)
    {
        $this->db->where('username', $username);
        if ((int) $exclude_id > 0) {
            $this->db->where('id !=', (int) $exclude_id);
        }
        return $this->db->count_all_results($this->cred_table) > 0;
    }

    public function upsert_staff_credential($staff_id, array $cred_data)
    {
        $staff_id = (int) $staff_id;
        $existing = $this->get_credential_by_staff($staff_id);

        if ($existing) {
            return $this->db
                ->where('id', (int) $existing->id)
                ->update($this->cred_table, $cred_data);
        }

        $cred_data['user_type'] = 'staff';
        $cred_data['user_id']   = $staff_id;
        return $this->db->insert($this->cred_table, $cred_data);
    }

    public function soft_delete_staff_credential($staff_id)
    {
        return $this->db
            ->where('user_type', 'staff')
            ->where('user_id', (int) $staff_id)
            ->where('deleted_at IS NULL', null, false)
            ->update($this->cred_table, [
                'is_active'  => 0,
                'deleted_at' => date('Y-m-d H:i:s'),
            ]);
    }

    public function get_staff_roles()
{
    if (!$this->db->table_exists('roles')) {
        return [];
    }

    return $this->db
        ->from('roles')
        ->where('user_type', 'staff')
        ->order_by('id', 'ASC')
        ->get()
        ->result();
}
}