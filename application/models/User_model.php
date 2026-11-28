<?php
defined('BASEPATH') OR exit('No direct script access allowed');


class User_model extends CI_Model
{
    public function get_by_login($type, $value)
    {
        $col = array('email' => 'email', 'phone' => 'phone_no', 'username' => 'username');
        if ( ! isset($col[$type]))
        {
            return NULL;
        }
        $sql = "SELECT c.id, c.user_type, c.user_id, c.password_hash, c.must_change_password,
                       c.failed_login_count, c.locked_until, c.is_active,
                       (c.locked_until IS NOT NULL AND c.locked_until > NOW())  AS is_locked,
                       (c.locked_until IS NOT NULL AND c.locked_until <= NOW()) AS lock_expired,
                       GREATEST(CEIL(TIMESTAMPDIFF(SECOND, NOW(), c.locked_until) / 60), 1) AS lock_minutes_left
                FROM login_credential c
                WHERE c." . $col[$type] . " = ? AND c.deleted_at IS NULL LIMIT 1";
        return $this->db->query($sql, array($value))->row();
    }

    public function get_active($id)
    {
        $sql = "SELECT c.id, c.user_type, c.user_id AS profile_id, c.role_id, c.username, c.email, c.phone_no,
                       c.must_change_password,
                       r.slug AS role_slug, r.name AS role_name,
                       COALESCE(s.full_name, cu.full_name) AS full_name
                FROM login_credential c
                JOIN roles r ON r.id = c.role_id
                LEFT JOIN staff     s  ON c.user_type = 'staff'    AND s.id  = c.user_id AND s.deleted_at  IS NULL
                LEFT JOIN customers cu ON c.user_type = 'customer' AND cu.id = c.user_id AND cu.deleted_at IS NULL
                WHERE c.id = ? AND c.is_active = 1 AND c.deleted_at IS NULL
                  AND COALESCE(s.id, cu.id) IS NOT NULL
                LIMIT 1";
        return $this->db->query($sql, array((int) $id))->row();
    }

    public function permission_codes($role_id)
    {
        $sql = "SELECT p.code FROM role_permissions rp JOIN permissions p ON p.id = rp.permission_id WHERE rp.role_id = ?";
        $codes = array();
        foreach ($this->db->query($sql, array((int) $role_id))->result() as $r)
        {
            $codes[] = $r->code;
        }
        return $codes;
    }

    public function get_password_hash($id)
    {
        $row = $this->db->select('password_hash')->where('id', (int) $id)->get('login_credential')->row();
        return $row ? $row->password_hash : '';
    }

    public function record_failure($row, $max, $lock_minutes)
    {
        $count = ($row->lock_expired ? 0 : (int) $row->failed_login_count) + 1;
        if ($count >= $max)
        {
            $this->db->query("UPDATE login_credential SET failed_login_count = 0, locked_until = DATE_ADD(NOW(), INTERVAL ? MINUTE) WHERE id = ?",
                array((int) $lock_minutes, (int) $row->id));
            return TRUE;
        }
        $this->db->where('id', (int) $row->id)->update('login_credential', array('failed_login_count' => $count, 'locked_until' => NULL));
        return FALSE;
    }

    public function record_success($id, $ip)
    {
        $this->db->where('id', (int) $id)->update('login_credential', array(
            'failed_login_count' => 0,
            'locked_until'       => NULL,
            'last_login_at'      => date('Y-m-d H:i:s'),
            'last_login_ip'      => substr($ip, 0, 45),
        ));
    }

    public function update_password($id, $hash, $must_change = 0)
    {
        $this->db->where('id', (int) $id)->update('login_credential', array(
            'password_hash'        => $hash,
            'must_change_password' => (int) $must_change,
        ));
    }
}
